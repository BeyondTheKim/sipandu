<div class="grid gap-6 xl:grid-cols-2">
  <section class="card"><h2 class="h2 mb-3">Riwayat status (50 terakhir)</h2>
    <?php if (!$status): ?><p class="empty">Belum ada aktivitas.</p><?php endif ?>
    <ul class="divide-y divide-black/10"><?php foreach ($status as $s): ?><li class="py-2"><a class="link" href="<?= url('/laporan/' . (int)$s['id_pengaduan']) ?>"><?= e($s['kode_pengaduan']) ?></a> <?= badge($s['nama_status']) ?><br><small><?= tanggal($s['waktu']) ?> · <?= e($s['nama'] ?: 'Sistem') ?></small></li><?php endforeach ?></ul>
  </section>
  <section class="card"><h2 class="h2 mb-3">Log tindakan admin & petugas</h2>
    <?php if (!$log): ?><p class="empty">Belum ada catatan.</p><?php endif ?>
    <ul class="divide-y divide-black/10"><?php foreach ($log as $line): [$w, $who, $act] = array_pad(explode("\t", $line, 3), 3, ''); ?><li class="py-2"><?= e($act) ?><br><small><?= tanggal($w) ?> · <?= e($who) ?></small></li><?php endforeach ?></ul>
  </section>
</div>
