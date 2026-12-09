<?php $total = array_sum(array_column($counts, 'jumlah_pengaduan')); ?>
<div class="stats">
  <a class="stat stat-main" href="<?= url('/laporan') ?>"><span>Total laporan</span><strong data-count="<?= (int)$total ?>"><?= (int)$total ?></strong></a>
  <?php foreach ($counts as $c): ?>
    <a class="stat" href="<?= e(url('/laporan', ['status' => $c['id_status']])) ?>"><span><?= e($c['nama_status']) ?></span><strong data-count="<?= (int)$c['jumlah_pengaduan'] ?>"><?= (int)$c['jumlah_pengaduan'] ?></strong></a>
  <?php endforeach ?>
</div>
