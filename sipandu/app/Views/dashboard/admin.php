<section class="hello hello-admin">
  <div><p class="h2">Pusat kendali SIPANDU</p><p class="mt-1">Laporan aktif menurut urgensi:</p>
    <p class="mt-3 flex flex-wrap gap-3"><?php foreach (array_reverse(URGENSI, true) as $k => $l): ?><a class="badge urg-<?= $k ?>" href="<?= url('/laporan', ['urgensi' => $k, 'status' => 'aktif']) ?>"><?= $l ?>: <?= (int)($urgensi[$k] ?? 0) ?></a><?php endforeach ?></p></div>
  <img src="<?= asset('maskot/cetak.webp') ?>" alt="" width="900" height="900">
</section>
<?php partial('stats', ['counts' => $counts]); $all = array_sum(array_column($counts, 'jumlah_pengaduan')); $max = max(1, max($months)); ?>
<p class="mb-5 text-muted"><?= (int)$totalUser ?> pengguna terdaftar</p>
<div class="mb-6 grid gap-6 lg:grid-cols-2">
  <section class="card"><h2 class="h2">Tren 6 bulan</h2>
    <?php if (!array_sum($months)): ?><p class="empty">Belum ada laporan pada periode ini.</p><?php else: ?>
    <ul class="bars">
      <?php foreach ($months as $m => $n): ?><li><b><?= $n ?></b><i style="height:<?= round($n / $max * 100) ?>%"></i><span><?= e(substr(tanggal("$m-01", false), 2)) ?></span></li><?php endforeach ?>
    </ul><?php endif ?>
  </section>
  <section class="card"><h2 class="h2 mb-3">Distribusi status</h2>
    <?php if (!$all): ?><p class="empty">Belum ada data.</p><?php else: foreach ($counts as $c): $pct = round($c['jumlah_pengaduan'] / $all * 100); ?>
      <div class="mb-3"><div class="flex justify-between text-sm"><span><?= e($c['nama_status']) ?></span><span><?= (int)$c['jumlah_pengaduan'] ?> (<?= $pct ?>%)</span></div><div class="meter"><i style="width:<?= $pct ?>%"></i></div></div>
    <?php endforeach; endif ?>
  </section>
</div>
<section class="card"><div class="mb-3 flex flex-wrap justify-between gap-3"><h2 class="h2">Laporan terbaru</h2><a class="btn btn-ghost" href="<?= url('/laporan') ?>">Semua laporan</a></div><?php partial('table', ['rows' => $rows]) ?></section>
