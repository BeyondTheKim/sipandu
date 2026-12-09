<?php $id = (int)$r['id_pengaduan']; $m = maskot_status($r['nama_status'], $r['nama_kerusakan']); $staf = Auth::isStaf(); ?>
<div class="mb-5 flex flex-wrap items-center gap-3">
  <strong class="font-display text-xl"><?= e($r['kode_pengaduan']) ?></strong> <?= badge($r['nama_status']) ?> <?= urgensi_badge($r['urgensi']) ?>
  <span class="flex-1"></span>
  <?php if (!$staf && (int)$r['id_status'] === 1): ?><a class="btn btn-ghost" href="<?= url("/laporan/$id/ubah") ?>">Ubah laporan</a><?php endif ?>
  <a class="btn btn-ghost" href="<?= url("/laporan/$id/cetak") ?>">Cetak</a>
</div>
<div class="grid items-start gap-6 xl:grid-cols-[1.6fr_1fr]">
  <div class="grid gap-6">
    <section class="card">
      <dl class="meta">
        <?php if ($staf || $r['id_pengguna'] === Auth::user()['id_pengguna']): ?><dt>Pelapor</dt><dd><?= e($r['nama_pelapor']) ?><br><small><?= e($r['email_pelapor']) ?><?= $r['no_hp_pelapor'] ? ' · ' . e($r['no_hp_pelapor']) : '' ?></small></dd><?php endif ?>
        <dt>Jenis lokasi</dt><dd><?= e($r['nama_kategori']) ?></dd>
        <dt>Ruangan</dt><dd><?= e($r['nama_lokasi']) ?></dd>
        <dt>Detail ruangan</dt><dd><?= e($r['detail_ruangan'] ?: '-') ?></dd>
        <dt>Fasilitas rusak</dt><dd><?= e($r['nama_fasilitas']) ?></dd>
        <dt>Kerusakan</dt><dd><?= e($r['nama_kerusakan']) ?></dd>
        <dt>Urgensi</dt><dd><?= urgensi_badge($r['urgensi']) ?></dd>
        <dt>Tanggal lapor</dt><dd><?= tanggal($r['tanggal_lapor']) ?></dd>
        <dt>Deskripsi</dt><dd class="whitespace-pre-line"><?= e($r['deskripsi']) ?></dd>
      </dl>
      <?php if ($r['foto']): ?><a class="skeleton mt-4" href="<?= url("/laporan/$id/foto") ?>" target="_blank" rel="noopener"><img src="<?= url("/laporan/$id/foto") ?>" alt="Foto kerusakan <?= e($r['nama_fasilitas']) ?>"></a><?php else: ?><p class="mt-4 text-muted">Tidak ada foto.</p><?php endif ?>
    </section>
    <section class="card"><h2 class="h2 mb-3">Tanggapan</h2>
      <?php if (!$responses): ?><p class="empty">Belum ada tanggapan.</p><?php endif ?>
      <?php foreach ($responses as $t): ?><div class="reply"><p><strong><?= e($t['nama']) ?></strong> <small><?= e(role_label($t['role'])) ?> · <?= tanggal($t['tanggal_tanggapan']) ?></small></p><p class="whitespace-pre-line"><?= e($t['isi_tanggapan']) ?></p></div><?php endforeach ?>
      <?php if ($staf): ?>
        <form method="post" action="<?= url("/laporan/$id/tanggapan") ?>" class="form mt-4" data-loading><?= Csrf::field() ?>
          <label for="balas">Tambah tanggapan</label><textarea id="balas" name="isi_tanggapan" rows="3" required></textarea>
          <button class="btn btn-primary">Kirim tanggapan</button></form>
      <?php endif ?>
    </section>
  </div>
  <div class="grid gap-6">
    <?php if ($m): ?><figure class="mascot-status"><img src="<?= asset("maskot/$m.webp") ?>" alt="Ilustrasi status <?= e($r['nama_status']) ?>" width="900" height="900"></figure><?php endif ?>
    <?php if ($staf && $next): ?>
      <form method="post" action="<?= url("/laporan/$id/status") ?>" class="card form" x-data="{to:'<?= (int)$next[0]['id_status'] ?>', ask:false}" x-ref="f" @submit="if(!ask){$event.preventDefault(); if($refs.f.reportValidity()) ask=true}">
        <h2 class="h2">Ubah status</h2><?= Csrf::field() ?>
        <input type="hidden" name="status_sekarang" value="<?= (int)$r['id_status'] ?>">
        <label for="id_status">Status berikutnya</label>
        <select id="id_status" name="id_status" x-model="to"><?php foreach ($next as $n): ?><option value="<?= (int)$n['id_status'] ?>"><?= e($n['nama_status']) ?></option><?php endforeach ?></select>
        <label for="cat">Tanggapan <span x-text="to==='5' ? '(wajib: alasan penolakan)' : '(opsional)'"></span></label>
        <textarea id="cat" name="isi_tanggapan" rows="3" :required="to==='5'"></textarea><?= error('isi_tanggapan') ?>
        <button class="btn btn-primary">Simpan status</button>
        <div class="modal" x-show="ask" x-cloak @keydown.escape.window="ask=false" role="dialog" aria-modal="true" aria-labelledby="konfirm">
          <div><p id="konfirm" class="h2">Ubah status laporan?</p><p class="my-3">Perubahan tercatat di riwayat dan tidak dapat dibatalkan.</p><button class="btn btn-primary">Ya, ubah</button> <button type="button" class="btn btn-ghost" @click="ask=false">Batal</button></div>
        </div>
      </form>
    <?php endif ?>
    <section class="card"><h2 class="h2 mb-3">Riwayat status</h2>
      <ol class="timeline"><?php foreach ($history as $h): ?><li><?= badge($h['nama_status']) ?><small><?= tanggal($h['tanggal_perubahan']) ?></small>
        <p class="text-sm"><?= $h['id_pengguna'] ? 'Oleh ' . e($staf ? $h['nama'] . ' (' . role_label($h['role']) . ')' : role_label($h['role'])) : e($h['catatan'] ?: 'Tercatat oleh sistem') ?></p></li><?php endforeach ?></ol>
    </section>
  </div>
</div>
