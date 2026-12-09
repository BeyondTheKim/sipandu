<?php
final class Reports
{
    /** Alur status berdasarkan id data referensi: 1 Menunggu, 2 Diverifikasi, 3 Diproses, 4 Selesai, 5 Ditolak. */
    public const FLOW = [1 => [2, 5], 2 => [3, 5], 3 => [4, 5], 4 => [], 5 => []];

    private const SORT = [
        'terbaru' => 'v.tanggal_lapor DESC, v.id_pengaduan DESC',
        'terlama' => 'v.tanggal_lapor ASC, v.id_pengaduan ASC',
        'status' => 'p.id_status ASC, v.tanggal_lapor DESC',
        // ENUM diurutkan menurut posisi: darurat paling atas, belum diisi paling bawah.
        'urgensi' => 'p.urgensi DESC, v.tanggal_lapor ASC',
        'fasilitas' => 'v.nama_fasilitas ASC, v.tanggal_lapor DESC',
    ];

    /** Pelapor selalu dibatasi ke laporan miliknya (anti-IDOR). */
    private static function where(array $f, array $user): array
    {
        $w = [];
        $p = [];
        if (in_array($user['role'], Auth::PELAPOR, true)) { $w[] = 'v.id_pengguna = ?'; $p[] = $user['id_pengguna']; }
        if (ctype_digit($f['status'])) { $w[] = 'p.id_status = ?'; $p[] = (int)$f['status']; }
        if ($f['status'] === 'aktif') $w[] = 'p.id_status IN (1,2,3)';
        if (ctype_digit($f['kategori'])) { $w[] = 'p.id_kategori_kerusakan = ?'; $p[] = (int)$f['kategori']; }
        if (isset(URGENSI[$f['urgensi']])) { $w[] = 'p.urgensi = ?'; $p[] = $f['urgensi']; }
        if (valid_date($f['dari'])) { $w[] = 'v.tanggal_lapor >= ?'; $p[] = $f['dari'] . ' 00:00:00'; }
        if (valid_date($f['sampai'])) { $w[] = 'v.tanggal_lapor <= ?'; $p[] = $f['sampai'] . ' 23:59:59'; }
        if ($f['q'] !== '') {
            $like = '%' . addcslashes(mb_substr($f['q'], 0, 80), '%_\\') . '%';
            $cols = ['v.kode_pengaduan', 'v.nama_fasilitas', 'v.nama_lokasi', 'v.detail_ruangan', 'v.deskripsi'];
            if (!in_array($user['role'], Auth::PELAPOR, true)) $cols[] = 'v.nama_pelapor';
            $w[] = '(' . implode(' OR ', array_map(fn($c) => "$c LIKE ?", $cols)) . ')';
            array_push($p, ...array_fill(0, count($cols), $like));
        }
        return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $p];
    }

    public static function filters(): array
    {
        $f = [];
        foreach (['q', 'status', 'kategori', 'urgensi', 'dari', 'sampai', 'urut'] as $k) $f[$k] = query($k);
        if (!isset(self::SORT[$f['urut']])) $f['urut'] = 'terbaru';
        return $f;
    }

    public static function search(array $f, array $user, int $limit, int $offset = 0): array
    {
        [$where, $p] = self::where($f, $user);
        $from = ' FROM v_detail_pengaduan v JOIN pengaduan p ON p.id_pengaduan = v.id_pengaduan';
        $total = (int)Db::value('SELECT COUNT(*)' . $from . $where, $p);
        $order = self::SORT[$f['urut']];
        $rows = Db::all("SELECT v.*, p.id_status$from$where ORDER BY $order LIMIT " . (int)$limit . ' OFFSET ' . (int)$offset, $p);
        return [$rows, $total];
    }

    /** 404 untuk laporan milik orang lain agar keberadaannya tidak terungkap. */
    public static function findFor(int $id, array $user): array
    {
        $r = Db::one('SELECT v.*, p.id_status, p.id_lokasi, p.id_jenis, p.id_kategori_kerusakan, l.id_kategori_lokasi
            FROM v_detail_pengaduan v
            JOIN pengaduan p ON p.id_pengaduan = v.id_pengaduan
            JOIN lokasi l ON l.id_lokasi = p.id_lokasi
            WHERE v.id_pengaduan = ?', [$id]);
        if (!$r || (in_array($user['role'], Auth::PELAPOR, true) && $r['id_pengguna'] !== $user['id_pengguna'])) abort(404, 'Laporan tidak ditemukan.');
        return $r;
    }

    public static function history(int $id): array
    {
        return Db::all('SELECT r.*, s.nama_status, u.nama, u.role FROM riwayat_status r
            JOIN status_pengaduan s ON s.id_status = r.id_status
            LEFT JOIN pengguna u ON u.id_pengguna = r.id_pengguna
            WHERE r.id_pengaduan = ? ORDER BY r.tanggal_perubahan, r.id_riwayat', [$id]);
    }

    public static function responses(int $id): array
    {
        return Db::all('SELECT t.*, u.nama, u.role FROM tanggapan t JOIN pengguna u ON u.id_pengguna = t.id_pengguna
            WHERE t.id_pengaduan = ? ORDER BY t.tanggal_tanggapan, t.id_tanggapan', [$id]);
    }

    public static function recap(): array
    {
        return Db::all('SELECT id_status, nama_status, jumlah_pengaduan FROM v_rekap_pengaduan ORDER BY id_status');
    }
}
