<form method="get" action="<?= url('/laporan') ?>" class="card filters">
  <label>Cari<input name="q" value="<?= e($f['q']) ?>" placeholder="Kode, fasilitas, lokasi…" maxlength="80"></label>
  <label>Status<select name="status"><option value="">Semua</option><option value="aktif" <?= $f['status'] === 'aktif' ? 'selected' : '' ?>>Belum selesai</option><?php foreach ($statuses as $s): ?><option value="<?= (int)$s['id_status'] ?>" <?= $f['status'] === (string)$s['id_status'] ? 'selected' : '' ?>><?= e($s['nama_status']) ?></option><?php endforeach ?></select></label>
  <label>Kategori<select name="kategori"><option value="">Semua</option><?php foreach ($kategori as $k): ?><option value="<?= (int)$k['id_kategori_kerusakan'] ?>" <?= $f['kategori'] === (string)$k['id_kategori_kerusakan'] ? 'selected' : '' ?>><?= e($k['nama_kerusakan']) ?></option><?php endforeach ?></select></label>
  <label>Urgensi<select name="urgensi"><option value="">Semua</option><?php foreach (URGENSI as $v => $l): ?><option value="<?= $v ?>" <?= $f['urgensi'] === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></label>
  <label>Dari<input type="date" name="dari" value="<?= e($f['dari']) ?>"></label>
  <label>Sampai<input type="date" name="sampai" value="<?= e($f['sampai']) ?>"></label>
  <label>Urutkan<select name="urut"><?php foreach (['terbaru' => 'Terbaru', 'terlama' => 'Terlama', 'urgensi' => 'Paling urgen', 'status' => 'Status', 'fasilitas' => 'Fasilitas'] as $v => $l): ?><option value="<?= $v ?>" <?= $f['urut'] === $v ? 'selected' : '' ?>><?= $l ?></option><?php endforeach ?></select></label>
  <div class="flex items-end gap-2"><button class="btn btn-primary">Terapkan</button><a class="btn btn-ghost" href="<?= url('/laporan') ?>">Reset</a></div>
</form>
<section class="card">
  <div class="mb-3 flex flex-wrap items-center justify-between gap-3"><p><?= (int)$total ?> laporan</p>
    <?php if (Auth::isStaf()): ?><div class="flex gap-2"><a class="btn btn-ghost" href="<?= e(url('/laporan/rekap', $f)) ?>">Cetak daftar</a><?php if (Auth::user()['role'] === 'admin'): ?><a class="btn btn-ghost" href="<?= e(url('/laporan/ekspor', $f)) ?>">Ekspor CSV</a><?php endif ?></div><?php endif ?>
  </div>
  <?php partial('table', ['rows' => $rows, 'empty' => 'Tidak ada laporan yang cocok dengan filter.']) ?>
  <?php partial('pagination', ['page' => $page, 'pages' => $pages, 'path' => '/laporan', 'params' => $f]) ?>
</section>
