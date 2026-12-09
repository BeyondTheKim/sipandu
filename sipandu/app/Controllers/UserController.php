<?php
final class UserController
{
    private const ROLES = ['mahasiswa', 'dosen', 'tenaga_kependidikan', 'admin', 'petugas'];

    public function index(): void
    {
        $q = mb_substr(query('q'), 0, 60);
        $role = query('role');
        $w = []; $p = [];
        if ($q !== '') { $w[] = '(id_pengguna LIKE ? OR nama LIKE ? OR email LIKE ?)'; array_push($p, ...array_fill(0, 3, '%' . addcslashes($q, '%_\\') . '%')); }
        if (in_array($role, self::ROLES, true)) { $w[] = 'role = ?'; $p[] = $role; }
        $where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
        $total = (int)Db::value("SELECT COUNT(*) FROM pengguna$where", $p);
        $pages = max(1, (int)ceil($total / 15));
        $page = max(1, min($pages, (int)query('hal', '1')));
        $rows = Db::all("SELECT id_pengguna, nama, email, no_hp, role, tanggal_daftar, password FROM pengguna$where ORDER BY tanggal_daftar DESC, id_pengguna DESC LIMIT 15 OFFSET " . (($page - 1) * 15), $p);
        // Hanya status "perlu reset" yang diteruskan ke tampilan, bukan nilai password.
        foreach ($rows as &$r) { $r['perlu_reset'] = password_get_info($r['password'])['algo'] === null; unset($r['password']); }
        view('admin/users', ['title' => 'Pengguna', 'rows' => $rows, 'q' => $q, 'role' => $role, 'roles' => self::ROLES, 'page' => $page, 'pages' => $pages, 'total' => $total]);
    }

    public function create(): void { view('admin/user_form', ['title' => 'Tambah akun', 'u' => null, 'roles' => self::ROLES]); }

    public function edit(string $id): void
    {
        $u = Db::one('SELECT id_pengguna, nama, email, no_hp, role FROM pengguna WHERE id_pengguna = ?', [$id]) ?? abort(404);
        view('admin/user_form', ['title' => 'Ubah akun', 'u' => $u, 'roles' => self::ROLES]);
    }

    private function save(?array $existing): void
    {
        $back = '/admin/pengguna/' . ($existing['id_pengguna'] ?? 'baru');
        $d = ['nama' => input('nama'), 'email' => mb_strtolower(input('email')), 'no_hp' => input('no_hp'), 'role' => input('role')];
        $pw = (string)($_POST['password'] ?? '');
        $err = [];
        Validate::text($err, 'nama', $d['nama'], 60, true, 'Nama');
        Validate::email($err, $d['email']);
        Validate::phone($err, $d['no_hp']);
        if (!in_array($d['role'], self::ROLES, true)) $err['role'] = 'Role tidak valid.';
        if (!$existing || $pw !== '') Validate::password($err, $pw);
        if ($existing && $existing['id_pengguna'] === Auth::user()['id_pengguna'] && $d['role'] !== 'admin') $err['role'] = 'Anda tidak dapat menurunkan role akun sendiri.';
        if (!$err && Db::value('SELECT 1 FROM pengguna WHERE email = ? AND id_pengguna <> ?', [$d['email'], $existing['id_pengguna'] ?? ''])) $err['email'] = 'Email sudah dipakai akun lain.';
        if ($err) back_with($err, $back);

        $hp = $d['no_hp'] ?: null;
        if ($existing) {
            Db::run('UPDATE pengguna SET nama = ?, email = ?, no_hp = ?, role = ? WHERE id_pengguna = ?', [$d['nama'], $d['email'], $hp, $d['role'], $existing['id_pengguna']]);
            if ($pw !== '') {
                $hash = password_hash($pw, PASSWORD_DEFAULT);
                Db::run('UPDATE pengguna SET password = ? WHERE id_pengguna = ?', [$hash, $existing['id_pengguna']]);
                if ($existing['id_pengguna'] === Auth::user()['id_pengguna']) Auth::login($existing['id_pengguna'], $hash);
            }
            audit("Ubah akun {$existing['id_pengguna']} (role {$existing['role']} -> {$d['role']})" . ($pw !== '' ? ', reset password' : ''));
        } else {
            Db::run("INSERT INTO pengguna (id_pengguna, nama, email, no_hp, password, role) VALUES ('', ?, ?, ?, ?, ?)",
                [$d['nama'], $d['email'], $hp, password_hash($pw, PASSWORD_DEFAULT), $d['role']]);
            audit("Tambah akun {$d['email']} ({$d['role']})");
        }
        flash('success', 'Akun disimpan.');
        redirect('/admin/pengguna');
    }

    public function store(): void { $this->save(null); }
    public function update(string $id): void
    {
        $this->save(Db::one('SELECT id_pengguna, role FROM pengguna WHERE id_pengguna = ?', [$id]) ?? abort(404));
    }
}
