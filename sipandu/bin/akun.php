<?php
// Kelola akun dari terminal: php bin/akun.php daftar | buat <role> <email> "<nama>" | reset <email>
if (PHP_SAPI !== 'cli') exit;
require dirname(__DIR__) . '/app/bootstrap.php';

function tanya_password(): string
{
    fwrite(STDOUT, 'Password baru (min. 8, huruf + angka): ');
    $tty = function_exists('posix_isatty') && posix_isatty(STDIN);
    if ($tty) shell_exec('stty -echo');
    $pw = rtrim((string)fgets(STDIN), "\r\n");
    if ($tty) shell_exec('stty echo');
    fwrite(STDOUT, "\n");
    $err = [];
    Validate::password($err, $pw);
    if ($err) { fwrite(STDERR, $err['password'] . "\n"); exit(1); }
    return password_hash($pw, PASSWORD_DEFAULT);
}

$cmd = $argv[1] ?? '';
if ($cmd === 'daftar') {
    foreach (Db::all('SELECT id_pengguna, email, role, password FROM pengguna ORDER BY id_pengguna') as $u) {
        printf("%-6s %-35s %-20s %s\n", $u['id_pengguna'], $u['email'], $u['role'], password_get_info($u['password'])['algo'] === null ? 'PERLU RESET (belum di-hash)' : 'aman');
    }
} elseif ($cmd === 'buat' && count($argv) === 5) {
    [, , $role, $email, $nama] = $argv;
    $email = mb_strtolower($email);
    $err = [];
    Validate::email($err, $email);
    Validate::text($err, 'nama', $nama, 60, true, 'Nama');
    if (!in_array($role, ['mahasiswa', 'dosen', 'tenaga_kependidikan', 'admin', 'petugas'], true)) $err['role'] = 'Role tidak valid.';
    if (Db::value('SELECT 1 FROM pengguna WHERE email = ?', [$email])) $err['email2'] = 'Email sudah terdaftar.';
    if ($err) { fwrite(STDERR, implode("\n", $err) . "\n"); exit(1); }
    Db::run("INSERT INTO pengguna (id_pengguna, nama, email, password, role) VALUES ('', ?, ?, ?, ?)", [$nama, $email, tanya_password(), $role]);
    echo "Akun $role dibuat: $email\n";
} elseif ($cmd === 'reset' && isset($argv[2])) {
    $id = Db::value('SELECT id_pengguna FROM pengguna WHERE email = ?', [$argv[2]]);
    if (!$id) { fwrite(STDERR, "Email tidak ditemukan.\n"); exit(1); }
    Db::run('UPDATE pengguna SET password = ? WHERE id_pengguna = ?', [tanya_password(), $id]);
    echo "Password $argv[2] sudah diganti.\n";
} else {
    echo "Pemakaian:\n  php bin/akun.php daftar\n  php bin/akun.php buat <role> <email> \"<nama>\"\n  php bin/akun.php reset <email>\n";
}
