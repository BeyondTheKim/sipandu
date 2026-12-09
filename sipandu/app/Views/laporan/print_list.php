<h1 class="h2 mt-5">Rekap laporan</h1>
<p>Seluruh data per status: <?php foreach ($counts as $c): ?><?= e($c['nama_status']) ?> <?= (int)$c['jumlah_pengaduan'] ?>; <?php endforeach ?></p>
<p>Daftar sesuai filter: <?= (int)$total ?> laporan<?= $total > count($rows) ? ' (ditampilkan ' . count($rows) . ' pertama)' : '' ?>.</p>
<table class="plain mt-3"><thead><tr><th>Kode</th><th>Tanggal</th><th>Fasilitas / lokasi</th><th>Pelapor</th><th>Urgensi</th><th>Status</th></tr></thead>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['kode_pengaduan']) ?></td><td><?= tanggal($r['tanggal_lapor'], false) ?></td><td><?= e($r['nama_fasilitas'] . ' / ' . $r['nama_lokasi']) ?></td><td><?= e($r['nama_pelapor']) ?></td><td><?= e(URGENSI[$r['urgensi']] ?? '-') ?></td><td><?= e($r['nama_status']) ?></td></tr><?php endforeach ?></table>
<?php if (!$rows): ?><p>Tidak ada data.</p><?php endif ?>
