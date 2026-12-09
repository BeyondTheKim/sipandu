<?php $action = $report ? '/laporan/' . (int)$report['id_pengaduan'] . '/ubah' : '/laporan/buat';
$val = fn(string $k) => old($k, $report[$k] ?? ''); ?>
<div class="form-layout">
<form method="post" action="<?= url($action) ?>" enctype="multipart/form-data" class="card form" data-loading x-data="photoPreview" data-max="<?= Upload::maxBytes() ?>">
  <?= Csrf::field() ?>
  <h2 class="step-title"><span>1</span> Di mana?</h2>
  <label for="id_kategori_lokasi">Jenis lokasi</label>
  <select id="id_kategori_lokasi" name="id_kategori_lokasi" required><option value="">Pilih jenis lokasi</option><?php foreach ($jenisLokasi as $x): ?><option value="<?= (int)$x['id_kategori_lokasi'] ?>" <?= $val('id_kategori_lokasi') === (string)$x['id_kategori_lokasi'] ? 'selected' : '' ?>><?= e($x['nama_kategori']) ?></option><?php endforeach ?></select><?= error('id_kategori_lokasi') ?>
  <label for="id_lokasi">Ruangan</label>
  <select id="id_lokasi" name="id_lokasi" required data-depends="id_kategori_lokasi"><option value="">Pilih ruangan</option><?php foreach ($ruangan as $x): ?><option value="<?= (int)$x['id_lokasi'] ?>" data-parent="<?= (int)$x['id_kategori_lokasi'] ?>" <?= $val('id_lokasi') === (string)$x['id_lokasi'] ? 'selected' : '' ?>><?= e($x['nama_lokasi']) ?></option><?php endforeach ?></select><?= error('id_lokasi') ?>
  <label for="detail_ruangan">Detail ruangan (opsional)</label>
  <input id="detail_ruangan" name="detail_ruangan" maxlength="100" placeholder="Contoh: AC sebelah jendela, komputer nomor 7" value="<?= e($val('detail_ruangan')) ?>"><?= error('detail_ruangan') ?>

  <h2 class="step-title"><span>2</span> Apa yang rusak?</h2>
  <label for="id_jenis">Fasilitas yang rusak</label>
  <select id="id_jenis" name="id_jenis" required><option value="">Pilih fasilitas</option><?php foreach ($jenis as $x): ?><option value="<?= (int)$x['id_jenis'] ?>" <?= $val('id_jenis') === (string)$x['id_jenis'] ? 'selected' : '' ?>><?= e($x['nama_jenis']) ?></option><?php endforeach ?></select><?= error('id_jenis') ?>
  <label for="id_kategori_kerusakan">Kategori kerusakan</label>
  <select id="id_kategori_kerusakan" name="id_kategori_kerusakan" required><option value="">Pilih kategori</option><?php foreach ($kategori as $k): ?><option value="<?= (int)$k['id_kategori_kerusakan'] ?>" <?= $val('id_kategori_kerusakan') === (string)$k['id_kategori_kerusakan'] ? 'selected' : '' ?>><?= e($k['nama_kerusakan']) ?></option><?php endforeach ?></select><?= error('id_kategori_kerusakan') ?>
  <fieldset class="pick pick-4"><legend>Tingkat urgensi</legend>
    <?php foreach (['rendah' => 'Masih bisa dipakai', 'sedang' => 'Mengganggu', 'tinggi' => 'Tidak bisa dipakai', 'darurat' => 'Membahayakan'] as $u => $arti): ?>
      <label><input type="radio" name="urgensi" value="<?= $u ?>" required <?= $val('urgensi') === $u ? 'checked' : '' ?>><span><b><?= URGENSI[$u] ?></b><small><?= $arti ?></small></span></label>
    <?php endforeach ?>
  </fieldset><?= error('urgensi') ?>

  <h2 class="step-title"><span>3</span> Ceritakan</h2>
  <label for="deskripsi">Deskripsi kerusakan</label>
  <textarea id="deskripsi" name="deskripsi" rows="5" required placeholder="Apa yang rusak, sejak kapan, dan dampaknya."><?= e($val('deskripsi')) ?></textarea><?= error('deskripsi') ?>
  <label for="foto">Foto (opsional)</label>
  <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" @change="pick($event)">
  <small>JPG, PNG, atau WEBP, maksimal <?= Upload::maxBytes() / 1048576 ?> MB.<?= !empty($report['foto']) ? ' Kosongkan untuk mempertahankan foto lama.' : '' ?></small><?= error('foto') ?>
  <p class="err" x-show="msg" x-text="msg" x-cloak></p>
  <img class="preview" x-show="src" x-cloak :src="src" alt="Pratinjau foto">
  <button class="btn btn-primary btn-lg"><?= $report ? 'Simpan perubahan' : 'Kirim laporan' ?></button>
</form>
<img class="form-mascot" src="<?= asset('maskot/dashboard.webp') ?>" alt="" width="900" height="900">
</div>
