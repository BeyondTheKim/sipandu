<?php
// [metode, pola, [Controller, aksi], hak akses: null = publik, 'guest' = belum login, array = role]
$P = Auth::PELAPOR;
$A = ['admin'];
$PT = ['petugas'];
$S = ['admin', 'petugas'];
$ALL = [...$P, ...$S];

$routes = [
    ['GET',  '/', [PublicController::class, 'home'], null],
    ['GET',  '/login', [AuthController::class, 'loginForm'], 'guest'],
    ['POST', '/login', [AuthController::class, 'login'], 'guest'],
    ['GET',  '/daftar', [AuthController::class, 'registerForm'], 'guest'],
    ['POST', '/daftar', [AuthController::class, 'register'], 'guest'],
    ['POST', '/logout', [AuthController::class, 'logout'], $ALL],
    ['GET',  '/akun', [AuthController::class, 'account'], $ALL],
    ['POST', '/akun', [AuthController::class, 'updatePassword'], $ALL],

    ['GET',  '/pelapor', [DashboardController::class, 'pelapor'], $P],
    ['GET',  '/petugas', [DashboardController::class, 'petugas'], $PT],
    ['GET',  '/admin', [DashboardController::class, 'admin'], $A],

    ['GET',  '/laporan', [ReportController::class, 'index'], $ALL],
    ['GET',  '/laporan/buat', [ReportController::class, 'create'], $P],
    ['POST', '/laporan/buat', [ReportController::class, 'store'], $P],
    ['GET',  '/laporan/ekspor', [ReportController::class, 'export'], $A],
    ['GET',  '/laporan/rekap', [ReportController::class, 'printList'], $S],
    ['GET',  '/laporan/{id}', [ReportController::class, 'show'], $ALL],
    ['GET',  '/laporan/{id}/terkirim', [ReportController::class, 'sent'], $P],
    ['GET',  '/laporan/{id}/foto', [ReportController::class, 'photo'], $ALL],
    ['GET',  '/laporan/{id}/cetak', [ReportController::class, 'print'], $ALL],
    ['GET',  '/laporan/{id}/ubah', [ReportController::class, 'edit'], $P],
    ['POST', '/laporan/{id}/ubah', [ReportController::class, 'update'], $P],
    ['POST', '/laporan/{id}/status', [ReportController::class, 'status'], $S],
    ['POST', '/laporan/{id}/tanggapan', [ReportController::class, 'respond'], $S],

    ['GET',  '/admin/pengguna', [UserController::class, 'index'], $A],
    ['GET',  '/admin/pengguna/baru', [UserController::class, 'create'], $A],
    ['POST', '/admin/pengguna/baru', [UserController::class, 'store'], $A],
    ['GET',  '/admin/pengguna/{uid}', [UserController::class, 'edit'], $A],
    ['POST', '/admin/pengguna/{uid}', [UserController::class, 'update'], $A],
    ['GET',  '/admin/data/{tipe}', [MasterController::class, 'index'], $A],
    ['POST', '/admin/data/{tipe}', [MasterController::class, 'store'], $A],
    ['POST', '/admin/data/{tipe}/{id}', [MasterController::class, 'update'], $A],
    ['POST', '/admin/data/{tipe}/{id}/hapus', [MasterController::class, 'destroy'], $A],
    ['GET',  '/admin/aktivitas', [DashboardController::class, 'activity'], $A],
];
