<?php
declare(strict_types=1);

// Server bawaan PHP (php -S): biarkan berkas statis dilayani langsung.
if (PHP_SAPI === 'cli-server') {
    $p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($p !== '/' && !str_ends_with($p, '.php') && is_file(__DIR__ . $p)) return false;
}

require dirname(__DIR__) . '/app/bootstrap.php';

try {
    Session::start();
    Session::headers();
    require ROOT . '/config/routes.php';

    $method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $base = base_path();
    if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
    $path = '/' . trim(preg_replace('#^/index\.php#', '', $path), '/');

    foreach ($routes as [$m, $pattern, $handler, $roles]) {
        $regex = '#^' . str_replace(['{id}', '{tipe}', '{uid}'], ['(\d{1,9})', '([a-z-]+)', '([A-Za-z0-9]{1,10})'], $pattern) . '$#';
        if ($m !== $method || !preg_match($regex, $path, $args)) continue;
        array_shift($args);

        if ($roles === 'guest') {
            if ($u = Auth::user()) redirect(Auth::home($u['role']));
        } elseif ($roles !== null) {
            Auth::require($roles);
        }
        if ($method === 'POST') {
            if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
                flash('error', 'Unggahan terlalu besar. Perkecil ukuran foto lalu coba lagi.');
                redirect($path);
            }
            Csrf::check();
        }
        [$class, $action] = $handler;
        (new $class)->$action(...$args);
        // Pesan form hanya berlaku untuk satu tampilan.
        if ($method === 'GET') unset($_SESSION['_errors'], $_SESSION['_old']);
        exit;
    }
    abort(404);
} catch (Throwable $e) {
    error_log((string)$e);
    if (Env::get('APP_DEBUG') === 'true') { http_response_code(500); echo '<pre>' . htmlspecialchars((string)$e) . '</pre>'; exit; }
    http_response_code(500);
    echo '<!doctype html><meta charset="utf-8"><title>Terjadi kesalahan</title><p>Terjadi kesalahan pada server. Silakan coba lagi nanti.</p>';
}
