<!doctype html>
<html lang="id">
<head><?php partial('head', ['title' => $title]) ?></head>
<body class="print-page">
  <div class="print-actions no-print"><button type="button" class="btn btn-primary" data-print>Cetak</button><a class="btn btn-ghost" href="<?= url('/laporan') ?>">Kembali</a></div>
  <article class="sheet">
    <header class="flex items-center justify-between gap-4 border-b-2 border-forest pb-4">
      <div><p class="font-display text-3xl font-bold text-forest">SIPANDU</p><p>Sistem Pengaduan Fasilitas Universitas Dumai</p><p class="text-sm text-muted">Dicetak <?= tanggal(date('Y-m-d H:i:s')) ?></p></div>
      <img src="<?= asset('maskot/cetak.webp') ?>" alt="Maskot SIPANDU membawa daftar periksa" width="170" height="170">
    </header>
    <?= $content ?>
  </article>
</body>
</html>
