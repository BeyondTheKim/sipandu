<?php
final class AuthController
{
    public function loginForm(): void { view('auth/login', ['title' => 'Masuk'], 'bare'); }
    public function registerForm(): void { view('auth/register', ['title' => 'Daftar'], 'bare'); }

    public function login(): void
    {
        $email = mb_strtolower(input('email'));
        $pw = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $key = "login|$ip|$email";
        if (!RateLimiter::hit("login-ip|$ip", 30, 300) || !RateLimiter::hit($key, 5, 300)) {
            back_with(['email' => 'Terlalu banyak percobaan. Coba lagi dalam 5 menit.'], '/login');
        }
        $u = $email !== '' && mb_strlen($email) <= 50
            ? Db::one('SELECT id_pengguna, password, role FROM pengguna WHERE email = ?', [$email]) : null;
        // Hash tiruan menyamakan waktu respons untuk email yang tidak terdaftar.
        $hash = $u['password'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        // password_verify menolak password lama yang masih teks biasa.
        if (!password_verify($pw, $hash) || !$u) back_with(['email' => 'Email atau password tidak sesuai.'], '/login');

        RateLimiter::clear($key);
        if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
            $u['password'] = password_hash($pw, PASSWORD_DEFAULT);
            Db::run('UPDATE pengguna SET password = ? WHERE id_pengguna = ?', [$u['password'], $u['id_pengguna']]);
        }
        Auth::login($u['id_pengguna'], $u['password']);
        redirect(Auth::home($u['role']));
    }

    public function register(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if (!RateLimiter::hit("daftar|$ip", 10, 3600)) back_with(['email' => 'Terlalu banyak pendaftaran dari jaringan ini. Coba lagi nanti.'], '/daftar');

        $nama = input('nama');
        $email = mb_strtolower(input('email'));
        $hp = input('no_hp');
        $pw = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
        $role = input('role');
        $err = [];
        // Hanya tiga peran pelapor; admin/petugas tidak pernah bisa didaftarkan publik.
        if (!in_array($role, Auth::PELAPOR, true)) $err['role'] = 'Pilih Anda mendaftar sebagai apa.';
        Validate::text($err, 'nama', $nama, 60, true, 'Nama');
        Validate::email($err, $email);
        Validate::phone($err, $hp);
        Validate::password($err, $pw, (string)($_POST['password_confirmation'] ?? ''));
        $gagal = 'Pendaftaran tidak dapat diproses dengan email ini. Jika sudah punya akun, silakan masuk.';
        if (!$err && Db::value('SELECT 1 FROM pengguna WHERE email = ?', [$email])) $err['email'] = $gagal;
        if ($err) back_with($err, '/daftar');

        try {
            // id_pengguna kosong → diisi trigger trg_id_pengguna. Role dibatasi server.
            Db::run("INSERT INTO pengguna (id_pengguna, nama, email, no_hp, password, role) VALUES ('', ?, ?, ?, ?, ?)",
                [$nama, $email, $hp ?: null, password_hash($pw, PASSWORD_DEFAULT), $role]);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
            back_with(['email' => $gagal], '/daftar');
        }
        flash('success', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Anda sudah keluar.');
        redirect('/login');
    }

    public function account(): void { view('auth/account', ['title' => 'Akun saya']); }

    public function updatePassword(): void
    {
        $id = Auth::user()['id_pengguna'];
        if (!RateLimiter::hit("pw|$id", 5, 300)) back_with(['password_lama' => 'Terlalu banyak percobaan. Coba lagi nanti.'], '/akun');
        $err = [];
        $hash = (string)Db::value('SELECT password FROM pengguna WHERE id_pengguna = ?', [$id]);
        if (!password_verify((string)($_POST['password_lama'] ?? ''), $hash)) $err['password_lama'] = 'Password lama tidak sesuai.';
        $pw = (string)($_POST['password'] ?? '');
        Validate::password($err, $pw, (string)($_POST['password_confirmation'] ?? ''));
        if ($err) back_with($err, '/akun');
        $new = password_hash($pw, PASSWORD_DEFAULT);
        Db::run('UPDATE pengguna SET password = ? WHERE id_pengguna = ?', [$new, $id]);
        Auth::login($id, $new);
        flash('success', 'Password berhasil diganti.');
        redirect('/akun');
    }
}
