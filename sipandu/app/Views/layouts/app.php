<?php
$u = Auth::user();
$cur = rtrim(substr(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), strlen(base_path())), '/') ?: '/';
$menu = [[Auth::home($u['role']), 'Dashboard']];
if (Auth::isPelapor()) array_push($menu, ['/laporan/buat', 'Buat laporan'], ['/laporan', 'Laporan saya']);
if ($u['role'] === 'petugas') array_push($menu, ['/laporan', 'Laporan']);
if ($u['role'] === 'admin') array_push($menu, ['/laporan', 'Laporan'], ['/admin/pengguna', 'Pengguna'], ['/admin/data/lokasi', 'Ruangan'], ['/admin/data/jenis', 'Jenis fasilitas'], ['/admin/data/kategori-lokasi', 'Kategori lokasi'],
    ['/admin/data/kategori-kerusakan', 'Kategori kerusakan'], ['/admin/data/status', 'Status'], ['/admin/data/fasilitas', 'Inventaris (opsional)'], ['/admin/aktivitas', 'Aktivitas']);
$menu[] = ['/akun', 'Akun saya'];
?><!doctype html>
<html lang="id">
<head><?php partial('head', ['title' => $title ?? null]) ?></head>
<body class="app role-<?= Auth::isPelapor() ? 'pelapor' : e($u['role']) ?>" x-data="{drawer:false}" @keydown.escape.window="drawer=false">
<a class="skip" href="#konten">Lewati ke konten</a>
<header class="topbar no-print"><?php partial('brand') ?><button type="button" class="btn btn-ghost" @click="drawer=!drawer" :aria-expanded="drawer" aria-controls="sidebar">Menu</button></header>
<div class="backdrop no-print" x-show="drawer" x-cloak @click="drawer=false" x-transition.opacity></div>
<aside class="sidebar no-print" id="sidebar" :class="drawer && 'is-open'">
  <?php partial('brand') ?>
  <p class="role-tag"><?= ['admin' => 'Panel Admin', 'petugas' => 'Ruang Kerja Petugas'][$u['role']] ?? 'Portal Pelapor' ?></p>
  <nav aria-label="Menu utama">
    <?php foreach ($menu as [$href, $label]): ?>
      <a href="<?= url($href) ?>" <?= $cur === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach ?>
  </nav>
  <div class="mt-auto border-t border-white/15 pt-4">
    <p class="font-semibold text-sand"><?= e($u['nama']) ?></p>
    <p class="text-sm"><?= e(role_label($u['role'])) ?> · <?= e($u['id_pengguna']) ?></p>
    <form method="post" action="<?= url('/logout') ?>" class="mt-3"><?= Csrf::field() ?><button class="btn btn-sand w-full">Keluar</button></form>
  </div>
</aside>
<main class="main page" id="konten">
  <h1 class="h1"><?= e($title ?? '') ?></h1>
  <?= $content ?>
</main>
<?php partial('toasts') ?>
</body>
</html>
