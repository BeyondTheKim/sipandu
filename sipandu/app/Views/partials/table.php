<?php if (!$rows): ?>
  <div class="empty"><p class="font-semibold">Belum ada laporan.</p><p><?= e($empty ?? 'Data akan tampil di sini setelah laporan dibuat.') ?></p></div>
<?php else: $staf = Auth::isStaf(); ?>
<table class="table">
  <thead><tr><th>Kode</th><th>Fasilitas</th><?php if ($staf): ?><th>Pelapor</th><?php endif ?><th>Kerusakan</th><th>Urgensi</th><th>Tanggal</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Kode"><a class="link" href="<?= url('/laporan/' . (int)$r['id_pengaduan']) ?>"><?= e($r['kode_pengaduan']) ?></a></td>
      <td data-label="Fasilitas"><span><?= e($r['nama_fasilitas']) ?><small><?= e($r['nama_lokasi']) ?></small></span></td>
      <?php if ($staf): ?><td data-label="Pelapor"><?= e($r['nama_pelapor']) ?></td><?php endif ?>
      <td data-label="Kerusakan"><?= e($r['nama_kerusakan']) ?></td>
      <td data-label="Urgensi"><?= urgensi_badge($r['urgensi']) ?></td>
      <td data-label="Tanggal"><?= tanggal($r['tanggal_lapor'], false) ?></td>
      <td data-label="Status"><?= badge($r['nama_status']) ?></td>
    </tr>
  <?php endforeach ?>
  </tbody>
</table>
<?php endif ?>
