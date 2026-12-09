<!doctype html>
<html lang="id">
<head><?php partial('head') ?>
<?php foreach (['gsap.min', 'ScrollTrigger.min', 'lenis.min'] as $s): ?><script defer src="<?= asset("vendor/$s.js") ?>"></script><?php endforeach ?>
</head>
<body class="page" data-landing>
<a class="skip" href="#konten">Lewati ke konten</a>
<header class="navbar" x-data="{open:false}">
  <div class="wrap flex flex-wrap items-center justify-between gap-3 py-3">
    <?php partial('brand') ?>
    <button type="button" class="btn btn-ghost md:hidden" @click="open=!open" :aria-expanded="open">Menu</button>
    <nav class="navlinks" :class="open && 'is-open'" aria-label="Navigasi utama">
      <a href="<?= url('/') ?>">Beranda</a><a href="#tentang">Tentang SIPANDU</a><a href="#alur">Alur Pelaporan</a>
      <?php if ($u = Auth::user()): ?><a class="btn btn-primary" href="<?= url(Auth::home($u['role'])) ?>">Dashboard</a>
      <?php else: ?><a href="<?= url('/login') ?>">Login</a><a class="btn btn-primary" href="<?= url('/daftar') ?>">Daftar</a><?php endif ?>
    </nav>
  </div>
</header>
<main id="konten"><?= $content ?></main>
<?php partial('footer') ?>
<?php partial('toasts') ?>
</body>
</html>
