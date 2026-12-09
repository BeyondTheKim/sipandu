<?php
final class Session
{
    public static function start(): void
    {
        $https = Env::get('SESSION_SECURE') === 'true' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        ini_set('session.use_strict_mode', '1');
        session_name('sipandu_session');
        session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
        session_start();
        // Keluar otomatis setelah 2 jam tidak aktif.
        if (isset($_SESSION['_seen']) && time() - $_SESSION['_seen'] > 7200) {
            $_SESSION = [];
            session_regenerate_id(true);
        }
        $_SESSION['_seen'] = time();
    }

    public static function headers(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('Referrer-Policy: same-origin');
        header('Cache-Control: no-store');
        // 'unsafe-eval' dibutuhkan Alpine.js; semua skrip tetap hanya dari server sendiri.
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
    }
}

final class Csrf
{
    public static function token(): string { return $_SESSION['_token'] ??= bin2hex(random_bytes(32)); }
    public static function field(): string { return '<input type="hidden" name="_token" value="' . self::token() . '">'; }
    public static function check(): void
    {
        $t = $_POST['_token'] ?? '';
        if (!is_string($t) || !hash_equals(self::token(), $t)) abort(403, 'Muat ulang halaman lalu kirim kembali formulir.');
    }
}

/** Pembatas percobaan berbasis berkas (tanpa perubahan skema database). */
final class RateLimiter
{
    public static function hit(string $key, int $max, int $seconds): bool
    {
        $f = ROOT . '/storage/ratelimit/' . hash('sha256', $key);
        $h = fopen($f, 'c+');
        if (!$h) throw new RuntimeException('Folder storage/ratelimit tidak dapat ditulis.');
        flock($h, LOCK_EX);
        $now = time();
        $hits = array_values(array_filter(json_decode(stream_get_contents($h) ?: '[]', true) ?: [], fn($t) => $t > $now - $seconds));
        $ok = count($hits) < $max;
        if ($ok) $hits[] = $now;
        ftruncate($h, 0);
        rewind($h);
        fwrite($h, json_encode($hits));
        flock($h, LOCK_UN);
        fclose($h);
        return $ok;
    }

    public static function clear(string $key): void { @unlink(ROOT . '/storage/ratelimit/' . hash('sha256', $key)); }
}

final class Auth
{
    public const PELAPOR = ['mahasiswa', 'dosen', 'tenaga_kependidikan'];
    private static array|null|false $user = false;

    /** Data pengguna dibaca ulang dari database tiap request agar perubahan role/password langsung berlaku. */
    public static function user(): ?array
    {
        if (self::$user !== false) return self::$user;
        $id = $_SESSION['uid'] ?? null;
        if (!$id) return self::$user = null;
        $u = Db::one('SELECT id_pengguna, nama, email, no_hp, password, role, tanggal_daftar FROM pengguna WHERE id_pengguna = ?', [$id]);
        if (!$u || !hash_equals($_SESSION['fp'] ?? '', hash('sha256', $u['password']))) {
            unset($_SESSION['uid'], $_SESSION['fp']);
            return self::$user = null;
        }
        unset($u['password']);
        return self::$user = $u;
    }

    public static function login(string $id, string $hash): void
    {
        session_regenerate_id(true);
        $_SESSION['uid'] = $id;
        $_SESSION['fp'] = hash('sha256', $hash);
        unset($_SESSION['_token']);
        self::$user = false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        self::$user = null;
    }

    public static function home(string $role): string
    {
        return match ($role) { 'admin' => '/admin', 'petugas' => '/petugas', default => '/pelapor' };
    }

    public static function isPelapor(): bool { return in_array(self::user()['role'] ?? '', self::PELAPOR, true); }
    public static function isStaf(): bool { return in_array(self::user()['role'] ?? '', ['admin', 'petugas'], true); }

    public static function require(array $roles): void
    {
        $u = self::user();
        if (!$u) {
            flash('info', 'Silakan masuk terlebih dahulu.');
            redirect('/login');
        }
        if (!in_array($u['role'], $roles, true)) abort(403, 'Akun Anda tidak memiliki izin untuk halaman ini.');
    }
}
