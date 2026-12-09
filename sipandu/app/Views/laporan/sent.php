<div class="card mx-auto max-w-xl text-center">
  <img class="mx-auto h-auto w-full max-w-sm" src="<?= asset('maskot/terkirim.webp') ?>" alt="Maskot SIPANDU memegang hati" width="900" height="900">
  <h2 class="h2">Laporan Anda sudah diterima</h2>
  <p class="mt-2">Kode pengaduan</p><p class="font-display text-2xl font-bold text-forest"><?= e($r['kode_pengaduan']) ?></p>
  <div class="mt-5 flex flex-wrap justify-center gap-3"><a class="btn btn-primary" href="<?= url('/laporan/' . (int)$r['id_pengaduan']) ?>">Pantau laporan</a><a class="btn btn-ghost" href="<?= url('/pelapor') ?>">Ke dashboard</a></div>
</div>
