<?php
function e(mixed $v): string { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_path(): string
{
    $configured = Env::get('APP_BASE_PATH');
    if ($configured !== '') return rtrim($configured, '/');
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    if (PHP_SAPI === 'cli-server') return '';
    // Jika diakses lewat .htaccess di root proyek, "/public" tidak muncul di URL.
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (str_ends_with($dir, '/public') && !str_starts_with($uri, $dir)) $dir = substr($dir, 0, -7);
    return $dir;
}

function url(string $path = '/', array $query = []): string
{
    $query = array_filter($query, fn($v) => $v !== '' && $v !== null);
    return base_path() . $path . ($query ? '?' . http_build_query($query) : '');
}

function asset(string $path): string
{
    $file = ROOT . '/public/assets/' . $path;
    return base_path() . '/assets/' . $path . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function redirect(string $path, array $query = []): never
{
    header('Location: ' . url($path, $query), true, 303);
    exit;
}

function view(string $name, array $data = [], ?string $layout = 'app'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . "/app/Views/$name.php";
    $content = ob_get_clean();
    if ($layout) require ROOT . "/app/Views/layouts/$layout.php";
    else echo $content;
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT . "/app/Views/partials/$name.php";
}

/** Input teks: array dari request ditolak (dianggap kosong). */
function input(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function query(string $key, string $default = ''): string
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? trim($v) : $default;
}

function flash(string $type, string $msg): void { $_SESSION['_flash'][] = [$type, $msg]; }
function take_flash(): array { $f = $_SESSION['_flash'] ?? []; unset($_SESSION['_flash']); return $f; }

function old(string $key, mixed $default = ''): string { return (string)($_SESSION['_old'][$key] ?? $default); }
function error(string $key): string
{
    $m = $_SESSION['_errors'][$key] ?? null;
    return $m ? '<p class="err" id="err-' . e($key) . '">' . e($m) . '</p>' : '';
}

/** Kembali ke form dengan pesan kesalahan; password tidak pernah disimpan. */
function back_with(array $errors, string $path): never
{
    $_SESSION['_errors'] = $errors;
    $_SESSION['_old'] = array_filter($_POST, fn($v, $k) => is_string($v) && !str_contains($k, 'password') && $k !== '_token', ARRAY_FILTER_USE_BOTH);
    redirect($path);
}

function abort(int $code, string $message = ''): never
{
    http_response_code($code);
    $titles = [403 => 'Akses ditolak', 404 => 'Halaman tidak ditemukan', 429 => 'Terlalu banyak percobaan', 500 => 'Terjadi kesalahan'];
    view('errors/error', ['code' => $code, 'title' => $titles[$code] ?? 'Kesalahan', 'message' => $message], 'bare');
    exit;
}

function tanggal(?string $d, bool $jam = true): string
{
    if (!$d) return '-';
    $bln = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t) . ($jam ? ', ' . date('H.i', $t) : '');
}

function role_label(string $r): string
{
    return ['mahasiswa' => 'Mahasiswa', 'dosen' => 'Dosen', 'tenaga_kependidikan' => 'Tenaga Kependidikan', 'admin' => 'Admin', 'petugas' => 'Petugas'][$r] ?? $r;
}

const URGENSI = ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi', 'darurat' => 'Darurat'];

function urgensi_badge(?string $u): string
{
    return isset(URGENSI[$u]) ? '<span class="badge urg-' . $u . '">' . URGENSI[$u] . '</span>' : '<span class="text-muted">Belum diisi</span>';
}

function badge(string $status): string
{
    return '<span class="badge badge-' . e(strtolower($status)) . '">' . e($status) . '</span>';
}

/** Maskot sesuai status; saat Diproses dibedakan menurut kategori kerusakan. */
function maskot_status(string $status, string $kerusakan = ''): ?string
{
    return match ($status) {
        'Menunggu' => 'menunggu',
        'Diproses' => preg_match('/listrik|elektronik|jaringan/i', $kerusakan) ? 'diproses-listrik' : 'diproses-lainnya',
        'Selesai' => 'selesai',
        'Ditolak' => 'ditolak',
        default => null, // "Diverifikasi" tidak punya aset khusus
    };
}

function valid_date(string $d): bool
{
    $x = DateTime::createFromFormat('!Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}

function audit(string $action): void
{
    $who = Auth::user()['id_pengguna'] ?? '-';
    @file_put_contents(ROOT . '/storage/logs/audit.log',
        date('Y-m-d H:i:s') . "\t" . $who . "\t" . str_replace(["\r", "\n", "\t"], ' ', $action) . "\n",
        FILE_APPEND | LOCK_EX);
}
