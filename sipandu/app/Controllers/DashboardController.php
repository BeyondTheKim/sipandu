<?php
final class DashboardController
{
    private function noFilter(array $over = []): array
    {
        return $over + ['q' => '', 'status' => '', 'kategori' => '', 'urgensi' => '', 'dari' => '', 'sampai' => '', 'urut' => 'terbaru'];
    }

    public function pelapor(): void
    {
        $u = Auth::user();
        $counts = Db::all('SELECT s.id_status, s.nama_status, COUNT(p.id_pengaduan) jumlah_pengaduan FROM status_pengaduan s
            LEFT JOIN pengaduan p ON p.id_status = s.id_status AND p.id_pengguna = ?
            GROUP BY s.id_status, s.nama_status ORDER BY s.id_status', [$u['id_pengguna']]);
        [$rows] = Reports::search($this->noFilter(), $u, 5);

        // Notifikasi = perubahan status oleh petugas/admin; penanda "sudah dilihat" disimpan di cookie.
        $notif = Db::all('SELECT r.id_riwayat, r.id_pengaduan, r.tanggal_perubahan, s.nama_status, p.kode_pengaduan
            FROM riwayat_status r JOIN pengaduan p ON p.id_pengaduan = r.id_pengaduan
            JOIN status_pengaduan s ON s.id_status = r.id_status
            WHERE p.id_pengguna = ? AND r.id_pengguna IS NOT NULL
            ORDER BY r.id_riwayat DESC LIMIT 6', [$u['id_pengguna']]);
        $cookie = 'sipandu_seen_' . $u['id_pengguna'];
        $seen = (int)($_COOKIE[$cookie] ?? 0);
        if ($notif) setcookie($cookie, (string)$notif[0]['id_riwayat'], ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);

        view('dashboard/pelapor', ['title' => 'Dashboard ' . role_label($u['role']), 'counts' => $counts, 'rows' => $rows, 'notif' => $notif, 'seen' => $seen]);
    }

    public function petugas(): void
    {
        $u = Auth::user();
        [$queue, $total] = Reports::search($this->noFilter(['status' => 'aktif', 'urut' => 'urgensi']), $u, 10);
        $mine = Db::all('SELECT r.tanggal_perubahan, r.id_pengaduan, s.nama_status, p.kode_pengaduan FROM riwayat_status r
            JOIN pengaduan p ON p.id_pengaduan = r.id_pengaduan JOIN status_pengaduan s ON s.id_status = r.id_status
            WHERE r.id_pengguna = ? ORDER BY r.id_riwayat DESC LIMIT 8', [$u['id_pengguna']]);
        view('dashboard/petugas', ['title' => 'Dashboard Petugas', 'counts' => Reports::recap(), 'queue' => $queue, 'total' => $total, 'mine' => $mine]);
    }

    public function admin(): void
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) $months[date('Y-m', strtotime(date('Y-m-01') . " -$i month"))] = 0;
        foreach (Db::all("SELECT DATE_FORMAT(tanggal_lapor, '%Y-%m') bulan, COUNT(*) jumlah FROM v_detail_pengaduan
            WHERE tanggal_lapor >= ? GROUP BY bulan", [array_key_first($months) . '-01']) as $r) {
            if (isset($months[$r['bulan']])) $months[$r['bulan']] = (int)$r['jumlah'];
        }
        [$rows] = Reports::search($this->noFilter(), Auth::user(), 6);
        view('dashboard/admin', [
            'title' => 'Dashboard Admin',
            'counts' => Reports::recap(),
            'months' => $months,
            'rows' => $rows,
            'totalUser' => (int)Db::value('SELECT COUNT(*) FROM pengguna'),
            'urgensi' => array_column(Db::all('SELECT urgensi, COUNT(*) n FROM pengaduan WHERE id_status IN (1,2,3) AND urgensi IS NOT NULL GROUP BY urgensi'), 'n', 'urgensi'),
        ]);
    }

    public function activity(): void
    {
        $status = Db::all('SELECT r.tanggal_perubahan waktu, r.id_pengaduan, p.kode_pengaduan, s.nama_status, u.nama
            FROM riwayat_status r JOIN pengaduan p ON p.id_pengaduan = r.id_pengaduan
            JOIN status_pengaduan s ON s.id_status = r.id_status LEFT JOIN pengguna u ON u.id_pengguna = r.id_pengguna
            ORDER BY r.id_riwayat DESC LIMIT 50');
        $file = ROOT . '/storage/logs/audit.log';
        $log = is_file($file) ? array_reverse(array_slice(file($file, FILE_IGNORE_NEW_LINES), -50)) : [];
        view('admin/activity', ['title' => 'Aktivitas', 'status' => $status, 'log' => $log]);
    }
}
