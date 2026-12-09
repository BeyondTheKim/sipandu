<section class="hello">
  <div><p class="h2">Halo, <?= e(Auth::user()['nama']) ?>.</p><p class="mt-1">Ada fasilitas yang bermasalah? Sampaikan di sini.</p><a class="btn btn-primary mt-4" href="<?= url('/laporan/buat') ?>">Buat Laporan</a></div>
  <img src="<?= asset('maskot/dashboard.webp') ?>" alt="" width="900" height="900">
</section>
<?php partial('stats', ['counts' => $counts]) ?>
<div class="grid gap-6 xl:grid-cols-[2fr_1fr]">
  <section class="card"><h2 class="h2 mb-3">Laporan terbaru</h2><?php partial('table', ['rows' => $rows, 'empty' => 'Anda belum pernah membuat laporan.']) ?></section>
  <section class="card"><h2 class="h2 mb-3">Notifikasi status</h2>
    <?php if (!$notif): ?><p class="empty">Belum ada perubahan status.</p><?php endif ?>
    <ul class="divide-y divide-black/10">
      <?php foreach ($notif as $n): ?>
        <li class="py-3"><a class="link" href="<?= url('/laporan/' . (int)$n['id_pengaduan']) ?>"><?= e($n['kode_pengaduan']) ?></a>
          <?php if ($n['id_riwayat'] > $seen): ?><span class="new">Baru</span><?php endif ?>
          <p>Status menjadi <?= badge($n['nama_status']) ?></p><small><?= tanggal($n['tanggal_perubahan']) ?></small></li>
      <?php endforeach ?>
    </ul>
  </section>
</div>
