<section class="hello hello-petugas">
  <div><p class="h2">Halo, <?= e(Auth::user()['nama']) ?>.</p><p class="mt-1"><?= (int)$total ?> laporan menunggu penanganan. Mulai dari yang paling urgen.</p></div>
  <img src="<?= asset('maskot/diproses-lainnya.webp') ?>" alt="" width="900" height="900">
</section>
<?php partial('stats', ['counts' => $counts]) ?>
<div class="grid gap-6 xl:grid-cols-[2.4fr_1fr]">
  <section class="card"><h2 class="h2">Antrean penanganan (<?= (int)$total ?>)</h2><p class="mb-3 text-muted">Laporan Menunggu, Diverifikasi, dan Diproses; paling urgen di atas.</p>
    <?php partial('table', ['rows' => $queue, 'empty' => 'Tidak ada laporan yang perlu ditangani.']) ?>
    <?php if ($total > count($queue)): ?><a class="btn btn-ghost mt-4" href="<?= url('/laporan', ['status' => 'aktif', 'urut' => 'urgensi']) ?>">Lihat semua antrean</a><?php endif ?>
  </section>
  <section class="card"><h2 class="h2 mb-3">Riwayat penanganan saya</h2>
    <?php if (!$mine): ?><p class="empty">Belum ada perubahan status oleh Anda.</p><?php endif ?>
    <ul class="divide-y divide-black/10"><?php foreach ($mine as $m): ?><li class="py-3"><a class="link" href="<?= url('/laporan/' . (int)$m['id_pengaduan']) ?>"><?= e($m['kode_pengaduan']) ?></a> <?= badge($m['nama_status']) ?><br><small><?= tanggal($m['tanggal_perubahan']) ?></small></li><?php endforeach ?></ul>
  </section>
</div>
