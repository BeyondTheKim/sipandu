<?php
/** CRUD data referensi. Nama tabel/kolom hanya berasal dari konfigurasi ini, tidak dari request. */
final class MasterController
{
    private function config(string $type): array
    {
        $all = [
            'fasilitas' => ['title' => 'Inventaris (opsional)', 'table' => 'fasilitas', 'pk' => 'id_fasilitas', 'order' => 'kode_fasilitas', 'fields' => [
                'kode_fasilitas' => ['Kode', 'text', 20, true],
                'nama_fasilitas' => ['Nama fasilitas', 'text', 60, true],
                'id_jenis' => ['Jenis', 'ref', ['jenis_fasilitas', 'id_jenis', 'nama_jenis'], true],
                'id_lokasi' => ['Lokasi', 'ref', ['lokasi', 'id_lokasi', 'nama_lokasi'], true],
                'kondisi' => ['Kondisi', 'enum', ['baik', 'rusak', 'perbaikan'], true],
                'keterangan' => ['Keterangan', 'text', 150, false],
            ], 'used' => [['pengaduan', 'id_fasilitas']]],
            'lokasi' => ['title' => 'Lokasi', 'table' => 'lokasi', 'pk' => 'id_lokasi', 'order' => 'nama_lokasi', 'fields' => [
                'nama_lokasi' => ['Nama lokasi', 'text', 60, true],
                'id_kategori_lokasi' => ['Kategori lokasi', 'ref', ['kategori_lokasi', 'id_kategori_lokasi', 'nama_kategori'], true],
                'keterangan' => ['Keterangan', 'text', 150, false],
            ], 'used' => [['fasilitas', 'id_lokasi'], ['pengaduan', 'id_lokasi']]],
            'jenis' => ['title' => 'Jenis fasilitas', 'table' => 'jenis_fasilitas', 'pk' => 'id_jenis', 'order' => 'nama_jenis', 'fields' => [
                'nama_jenis' => ['Nama jenis', 'text', 40, true],
            ], 'used' => [['fasilitas', 'id_jenis'], ['pengaduan', 'id_jenis']]],
            'kategori-lokasi' => ['title' => 'Kategori lokasi', 'table' => 'kategori_lokasi', 'pk' => 'id_kategori_lokasi', 'order' => 'nama_kategori', 'fields' => [
                'nama_kategori' => ['Nama kategori', 'text', 50, true],
            ], 'used' => [['lokasi', 'id_kategori_lokasi']]],
            'kategori-kerusakan' => ['title' => 'Kategori kerusakan', 'table' => 'kategori_kerusakan', 'pk' => 'id_kategori_kerusakan', 'order' => 'nama_kerusakan', 'fields' => [
                'nama_kerusakan' => ['Nama kerusakan', 'text', 40, true],
            ], 'used' => [['pengaduan', 'id_kategori_kerusakan']]],
            // Alur aplikasi bergantung pada id status, jadi hanya dapat dilihat.
            'status' => ['title' => 'Status pengaduan', 'table' => 'status_pengaduan', 'pk' => 'id_status', 'order' => 'id_status', 'readonly' => true, 'fields' => [
                'nama_status' => ['Nama status', 'text', 30, true],
            ], 'used' => []],
        ];
        return $all[$type] ?? abort(404);
    }

    public function index(string $type): void
    {
        $c = $this->config($type);
        $options = [];
        foreach ($c['fields'] as $k => [$label, $kind, $arg]) {
            if ($kind === 'ref') {
                [$t, $id, $name] = $arg;
                $options[$k] = array_column(Db::all("SELECT $id, $name FROM $t ORDER BY $name"), $name, $id);
            } elseif ($kind === 'enum') $options[$k] = array_combine($arg, array_map('ucfirst', $arg));
        }
        $q = mb_substr(query('q'), 0, 60);
        $where = ''; $p = [];
        if ($q !== '') {
            $cols = array_keys(array_filter($c['fields'], fn($f) => $f[1] === 'text'));
            $where = ' WHERE ' . implode(' OR ', array_map(fn($x) => "$x LIKE ?", $cols));
            $p = array_fill(0, count($cols), '%' . addcslashes($q, '%_\\') . '%');
        }
        $total = (int)Db::value("SELECT COUNT(*) FROM {$c['table']}$where", $p);
        $pages = max(1, (int)ceil($total / 15));
        $page = max(1, min($pages, (int)query('hal', '1')));
        $rows = Db::all("SELECT * FROM {$c['table']}$where ORDER BY {$c['order']} LIMIT 15 OFFSET " . (($page - 1) * 15), $p);
        $edit = ctype_digit(query('ubah')) && empty($c['readonly']) ? Db::one("SELECT * FROM {$c['table']} WHERE {$c['pk']} = ?", [query('ubah')]) : null;
        view('admin/master', ['title' => $c['title'], 'type' => $type, 'c' => $c, 'rows' => $rows, 'options' => $options, 'edit' => $edit, 'q' => $q, 'page' => $page, 'pages' => $pages, 'total' => $total]);
    }

    private function validated(array $c, string $back): array
    {
        $err = []; $data = [];
        foreach ($c['fields'] as $k => [$label, $kind, $arg, $required]) {
            $v = input($k);
            if ($kind === 'text') Validate::text($err, $k, $v, $arg, $required, $label);
            elseif ($kind === 'enum' && !in_array($v, $arg, true)) $err[$k] = "$label tidak valid.";
            elseif ($kind === 'ref' && (!ctype_digit($v) || !Db::value("SELECT 1 FROM {$arg[0]} WHERE {$arg[1]} = ?", [$v]))) $err[$k] = "Pilih $label yang tersedia.";
            $data[$k] = $v === '' && !$required ? null : $v;
        }
        if ($err) back_with($err, $back);
        return $data;
    }

    private function writable(string $type): array
    {
        $c = $this->config($type);
        if (!empty($c['readonly'])) abort(403, 'Data ini hanya dapat dilihat.');
        return $c;
    }

    private function save(string $type, ?int $id): void
    {
        $c = $this->writable($type);
        $back = "/admin/data/$type" . ($id ? "?ubah=$id" : '');
        $data = $this->validated($c, $back);
        $cols = array_keys($data);
        try {
            if ($id) Db::run("UPDATE {$c['table']} SET " . implode(', ', array_map(fn($x) => "$x = ?", $cols)) . " WHERE {$c['pk']} = ?", [...array_values($data), $id]);
            else Db::run("INSERT INTO {$c['table']} (" . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')', array_values($data));
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            back_with([$cols[0] => 'Data bentrok: nilai ini sudah dipakai.'], $back);
        }
        audit(($id ? 'Ubah ' : 'Tambah ') . $c['title'] . ': ' . reset($data));
        flash('success', 'Data disimpan.');
        redirect("/admin/data/$type");
    }

    public function store(string $type): void { $this->save($type, null); }
    public function update(string $type, string $id): void { $this->save($type, (int)$id); }

    public function destroy(string $type, string $id): void
    {
        $c = $this->writable($type);
        foreach ($c['used'] as [$t, $col]) {
            if (Db::value("SELECT 1 FROM $t WHERE $col = ? LIMIT 1", [$id])) {
                flash('error', 'Data tidak dapat dihapus karena masih dipakai data lain.');
                redirect("/admin/data/$type");
            }
        }
        try {
            Db::run("DELETE FROM {$c['table']} WHERE {$c['pk']} = ?", [$id]);
            audit("Hapus {$c['title']} id $id");
            flash('success', 'Data dihapus.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            flash('error', 'Data tidak dapat dihapus karena masih dipakai data lain.');
        }
        redirect("/admin/data/$type");
    }
}
