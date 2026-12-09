<main class="center"><div class="card max-w-md text-center">
  <p class="font-display text-6xl font-bold text-forest"><?= (int)$code ?></p>
  <h1 class="h2 mt-2"><?= e($title) ?></h1>
  <p class="mt-2 text-muted"><?= e($message) ?></p>
  <a class="btn btn-primary mt-5" href="<?= url('/') ?>">Ke beranda</a>
</div></main>
