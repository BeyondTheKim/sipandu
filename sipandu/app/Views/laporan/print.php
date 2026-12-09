<h1 class="h2 mt-5"><?= e($r['kode_pengaduan']) ?> — <?= e($r['nama_status']) ?></h1>
<dl class="meta mt-3">
  <dt>Pelapor</dt><dd><?= e($r['nama_pelapor']) ?> · <?= e($r['email_pelapor']) ?></dd>
  <dt>Jenis lokasi</dt><dd><?= e($r['nama_kategori']) ?></dd>
  <dt>Ruangan</dt><dd><?= e($r['nama_lokasi']) ?><?= $r['detail_ruangan'] ? ' — ' . e($r['detail_ruangan']) : '' ?></dd>
  <dt>Fasilitas rusak</dt><dd><?= e($r['nama_fasilitas']) ?></dd>
  <dt>Urgensi</dt><dd><?= e(URGENSI[$r['urgensi']] ?? 'Belum diisi') ?></dd>
  <dt>Kerusakan</dt><dd><?= e($r['nama_kerusakan']) ?></dd>
  <dt>Tanggal lapor</dt><dd><?= tanggal($r['tanggal_lapor']) ?></dd>
  <dt>Deskripsi</dt><dd class="whitespace-pre-line"><?= e($r['deskripsi']) ?></dd>
</dl>
<?php if ($r['foto']): ?><img class="print-photo" src="<?= url('/laporan/' . (int)$r['id_pengaduan'] . '/foto') ?>" alt="Foto kerusakan"><?php endif ?>
<h2 class="h2 mt-6">Riwayat status</h2>
<table class="plain"><?php foreach ($history as $h): ?><tr><td><?= tanggal($h['tanggal_perubahan']) ?></td><td><?= e($h['nama_status']) ?></td><td><?= $h['role'] ? e(role_label($h['role'])) : 'Sistem' ?></td></tr><?php endforeach ?></table>
<h2 class="h2 mt-6">Tanggapan</h2>
<?php if (!$responses): ?><p>Belum ada tanggapan.</p><?php endif ?>
<?php foreach ($responses as $t): ?><div class="reply"><small><?= e($t['nama']) ?> · <?= tanggal($t['tanggal_tanggapan']) ?></small><p class="whitespace-pre-line"><?= e($t['isi_tanggapan']) ?></p></div><?php endforeach ?>
