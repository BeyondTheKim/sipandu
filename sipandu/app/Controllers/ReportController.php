<?php
final class ReportController
{
    private const PER_PAGE = 10;

    private function refs(): array
    {
        return [
            'statuses' => Db::all('SELECT id_status, nama_status FROM status_pengaduan ORDER BY id_status'),
            'kategori' => Db::all('SELECT id_kategori_kerusakan, nama_kerusakan FROM kategori_kerusakan ORDER BY id_kategori_kerusakan'),
        ];
    }

    public function index(): void
    {
        $f = Reports::filters();
        $page = max(1, min(100000, (int)query('hal', '1')));
        [$rows, $total] = Reports::search($f, Auth::user(), self::PER_PAGE, ($page - 1) * self::PER_PAGE);
        $pages = max(1, (int)ceil($total / self::PER_PAGE));
        if ($page > $pages) redirect('/laporan', $f + ['hal' => $pages]);
        view('laporan/index', ['title' => Auth::isPelapor() ? 'Laporan saya' : 'Semua laporan', 'rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages, 'f' => $f] + $this->refs());
    }

    private function formData(?array $report): array
    {
        return ['report' => $report,
            'jenisLokasi' => Db::all('SELECT id_kategori_lokasi, nama_kategori FROM kategori_lokasi ORDER BY id_kategori_lokasi'),
            'ruangan' => Db::all('SELECT id_lokasi, id_kategori_lokasi, nama_lokasi FROM lokasi ORDER BY id_lokasi'),
            'jenis' => Db::all("SELECT id_jenis, nama_jenis FROM jenis_fasilitas ORDER BY nama_jenis = 'Lainnya', nama_jenis")] + $this->refs();
    }

    public function create(): void
    {
        view('laporan/form', ['title' => 'Buat laporan'] + $this->formData(null));
    }

    /** Semua pilihan berasal dari pelapor; server hanya memeriksa keabsahannya. */
    private function validateForm(array &$err): array
    {
        $d = [];
        foreach (['id_kategori_lokasi', 'id_lokasi', 'detail_ruangan', 'id_jenis', 'id_kategori_kerusakan', 'urgensi', 'deskripsi'] as $k) $d[$k] = input($k);
        $ada = fn(string $sql, string $v) => ctype_digit($v) && Db::value($sql, [$v]);
        if (!$ada('SELECT 1 FROM kategori_lokasi WHERE id_kategori_lokasi = ?', $d['id_kategori_lokasi'])) $err['id_kategori_lokasi'] = 'Pilih jenis lokasi.';
        $kat = ctype_digit($d['id_lokasi']) ? Db::value('SELECT id_kategori_lokasi FROM lokasi WHERE id_lokasi = ?', [$d['id_lokasi']]) : false;
        if ($kat === false || (string)$kat !== $d['id_kategori_lokasi']) $err['id_lokasi'] = 'Pilih ruangan sesuai jenis lokasi.';
        Validate::text($err, 'detail_ruangan', $d['detail_ruangan'], 100, false, 'Detail ruangan');
        if (!$ada('SELECT 1 FROM jenis_fasilitas WHERE id_jenis = ?', $d['id_jenis'])) $err['id_jenis'] = 'Pilih fasilitas yang rusak.';
        if (!$ada('SELECT 1 FROM kategori_kerusakan WHERE id_kategori_kerusakan = ?', $d['id_kategori_kerusakan'])) $err['id_kategori_kerusakan'] = 'Pilih kategori kerusakan.';
        if (!isset(URGENSI[$d['urgensi']])) $err['urgensi'] = 'Pilih tingkat urgensi.';
        Validate::text($err, 'deskripsi', $d['deskripsi'], 0, true, 'Deskripsi');
        return $d;
    }

    public function store(): void
    {
        $uid = Auth::user()['id_pengguna'];
        if (!RateLimiter::hit("lapor|$uid", 20, 3600)) back_with(['deskripsi' => 'Batas pengiriman laporan tercapai. Coba lagi nanti.'], '/laporan/buat');
        $err = [];
        $d = $this->validateForm($err);
        $foto = Upload::foto($err);
        if ($err) back_with($err, '/laporan/buat');
        try {
            // kode_pengaduan, status, dan riwayat awal diurus database (default + trigger).
            Db::run('INSERT INTO pengaduan (id_pengguna, id_lokasi, detail_ruangan, id_jenis, id_kategori_kerusakan, urgensi, deskripsi, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$uid, $d['id_lokasi'], $d['detail_ruangan'] ?: null, $d['id_jenis'], $d['id_kategori_kerusakan'], $d['urgensi'], $d['deskripsi'], $foto]);
        } catch (Throwable $e) {
            Upload::delete($foto);
            throw $e;
        }
        redirect('/laporan/' . (int)Db::pdo()->lastInsertId() . '/terkirim');
    }

    public function sent(string $id): void
    {
        view('laporan/sent', ['title' => 'Laporan terkirim', 'r' => Reports::findFor((int)$id, Auth::user())]);
    }

    public function show(string $id): void
    {
        $r = Reports::findFor((int)$id, Auth::user());
        $next = [];
        if (Auth::isStaf() && ($ids = Reports::FLOW[$r['id_status']] ?? [])) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            $next = Db::all("SELECT id_status, nama_status FROM status_pengaduan WHERE id_status IN ($in) ORDER BY id_status", $ids);
        }
        view('laporan/show', ['title' => 'Detail laporan', 'r' => $r, 'next' => $next,
            'history' => Reports::history((int)$id), 'responses' => Reports::responses((int)$id)]);
    }

    public function edit(string $id): void
    {
        $r = Reports::findFor((int)$id, Auth::user());
        if ((int)$r['id_status'] !== 1) { flash('error', 'Laporan yang sudah diverifikasi tidak dapat diubah.'); redirect("/laporan/$id"); }
        view('laporan/form', ['title' => 'Ubah laporan'] + $this->formData($r));
    }

    public function update(string $id): void
    {
        $r = Reports::findFor((int)$id, Auth::user());
        $err = [];
        $d = $this->validateForm($err);
        $foto = Upload::foto($err);
        if ($err) back_with($err, "/laporan/$id/ubah");
        // Syarat id_status = 1 ada di query agar tidak balapan dengan verifikasi petugas.
        $ok = Db::tx(function () use ($id, $d, $foto) {
            if ((int)Db::value('SELECT id_status FROM pengaduan WHERE id_pengaduan = ? FOR UPDATE', [$id]) !== 1) return false;
            // Inventaris lama dilepas karena pilihan lokasi/jenis kini dari pelapor.
            Db::run('UPDATE pengaduan SET id_fasilitas = NULL, id_lokasi = ?, detail_ruangan = ?, id_jenis = ?, id_kategori_kerusakan = ?, urgensi = ?, deskripsi = ?, foto = COALESCE(?, foto) WHERE id_pengaduan = ?',
                [$d['id_lokasi'], $d['detail_ruangan'] ?: null, $d['id_jenis'], $d['id_kategori_kerusakan'], $d['urgensi'], $d['deskripsi'], $foto, $id]);
            return true;
        });
        if (!$ok) { Upload::delete($foto); flash('error', 'Laporan sudah diverifikasi sehingga tidak dapat diubah.'); redirect("/laporan/$id"); }
        if ($foto) Upload::delete($r['foto']);
        flash('success', 'Perubahan laporan disimpan.');
        redirect("/laporan/$id");
    }

    public function status(string $id): void
    {
        $user = Auth::user();
        Reports::findFor((int)$id, $user);
        $to = (int)input('id_status');
        $from = (int)input('status_sekarang');
        $note = input('isi_tanggapan');
        $err = [];
        if ($to === 5 && $note === '') $err['isi_tanggapan'] = 'Alasan penolakan wajib diisi.';
        else Validate::text($err, 'isi_tanggapan', $note, 0, false, 'Tanggapan');
        if ($err) back_with($err, "/laporan/$id");

        $ok = Db::tx(function () use ($id, $to, $from, $note, $user) {
            $current = (int)Db::value('SELECT id_status FROM pengaduan WHERE id_pengaduan = ? FOR UPDATE', [$id]);
            if ($current !== $from || !in_array($to, Reports::FLOW[$current] ?? [], true)) return false;
            // Dibaca oleh trg_update_status pada koneksi yang sama.
            Db::run('SET @id_pengguna_aktif = ?', [$user['id_pengguna']]);
            try {
                Db::run('UPDATE pengaduan SET id_status = ? WHERE id_pengaduan = ?', [$to, $id]);
            } finally {
                Db::run('SET @id_pengguna_aktif = NULL');
            }
            if ($note !== '') Db::run('INSERT INTO tanggapan (id_pengaduan, id_pengguna, isi_tanggapan) VALUES (?, ?, ?)', [$id, $user['id_pengguna'], $note]);
            return true;
        });
        flash($ok ? 'success' : 'error', $ok ? 'Status laporan diperbarui.' : 'Perubahan status tidak sesuai alur atau laporan sudah diubah orang lain.');
        redirect("/laporan/$id");
    }

    public function respond(string $id): void
    {
        $user = Auth::user();
        Reports::findFor((int)$id, $user);
        $text = input('isi_tanggapan');
        $err = [];
        Validate::text($err, 'isi_tanggapan', $text, 0, true, 'Tanggapan');
        if ($err) back_with($err, "/laporan/$id");
        Db::run('INSERT INTO tanggapan (id_pengaduan, id_pengguna, isi_tanggapan) VALUES (?, ?, ?)', [$id, $user['id_pengguna'], $text]);
        flash('success', 'Tanggapan terkirim.');
        redirect("/laporan/$id");
    }

    public function photo(string $id): void
    {
        $r = Reports::findFor((int)$id, Auth::user());
        $rel = (string)$r['foto'];
        if (!preg_match('#^pengaduan/[A-Za-z0-9_-]+\.(jpe?g|png|webp)$#i', $rel, $m)) abort(404);
        $file = ROOT . '/storage/uploads/' . $rel;
        if (!is_file($file)) abort(404);
        $ext = strtolower($m[1]);
        header('Content-Type: image/' . ($ext === 'jpg' ? 'jpeg' : $ext));
        header('Content-Length: ' . filesize($file));
        header('Content-Disposition: inline');
        readfile($file);
        exit;
    }

    public function print(string $id): void
    {
        $r = Reports::findFor((int)$id, Auth::user());
        view('laporan/print', ['title' => 'Cetak ' . $r['kode_pengaduan'], 'r' => $r,
            'history' => Reports::history((int)$id), 'responses' => Reports::responses((int)$id)], 'print');
    }

    public function printList(): void
    {
        [$rows, $total] = Reports::search(Reports::filters(), Auth::user(), 500);
        view('laporan/print_list', ['title' => 'Rekap laporan', 'rows' => $rows, 'total' => $total, 'counts' => Reports::recap()], 'print');
    }

    public function export(): void
    {
        [$rows] = Reports::search(Reports::filters(), Auth::user(), 10000);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="sipandu-laporan-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        $cols = ['kode_pengaduan' => 'Kode', 'tanggal_lapor' => 'Tanggal', 'nama_pelapor' => 'Pelapor', 'email_pelapor' => 'Email',
            'nama_jenis' => 'Fasilitas', 'nama_kategori' => 'Jenis lokasi', 'nama_lokasi' => 'Ruangan', 'detail_ruangan' => 'Detail ruangan', 'urgensi' => 'Urgensi', 'nama_kerusakan' => 'Kerusakan', 'nama_status' => 'Status', 'deskripsi' => 'Deskripsi'];
        fputcsv($out, array_values($cols), ',', '"', '');
        foreach ($rows as $r) {
            // Cegah CSV/formula injection di spreadsheet.
            fputcsv($out, array_map(fn($k) => preg_match('/^[=+\-@\t\r]/', (string)$r[$k]) ? "'" . $r[$k] : $r[$k], array_keys($cols)), ',', '"', '');
        }
        audit('Ekspor CSV ' . count($rows) . ' laporan');
        exit;
    }
}
