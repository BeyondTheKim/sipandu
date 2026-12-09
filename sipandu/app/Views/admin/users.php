<form method="get" action="<?= url('/admin/pengguna') ?>" class="card filters">
  <label>Cari<input name="q" value="<?= e($q) ?>" maxlength="60"></label>
  <label>Role<select name="role"><option value="">Semua</option><?php foreach ($roles as $x): ?><option value="<?= $x ?>" <?= $role === $x ? 'selected' : '' ?>><?= role_label($x) ?></option><?php endforeach ?></select></label>
  <div class="flex items-end gap-2"><button class="btn btn-primary">Terapkan</button><a class="btn btn-ghost" href="<?= url('/admin/pengguna/baru') ?>">Tambah akun</a></div>
</form>
<section class="card">
  <p class="mb-2 text-muted"><?= (int)$total ?> akun</p>
  <?php if (!$rows): ?><p class="empty">Tidak ada akun.</p><?php else: ?>
  <table class="table"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Daftar</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?><tr><td data-label="ID"><?= e($r['id_pengguna']) ?></td><td data-label="Nama"><span><?= e($r['nama']) ?><?php if ($r['perlu_reset']): ?><small class="danger">Perlu reset password</small><?php endif ?></span></td><td data-label="Email"><?= e($r['email']) ?></td><td data-label="Role"><?= role_label($r['role']) ?></td><td data-label="Daftar"><?= tanggal($r['tanggal_daftar'], false) ?></td><td data-label="Aksi"><a class="link" href="<?= url('/admin/pengguna/' . rawurlencode($r['id_pengguna'])) ?>">Ubah</a></td></tr><?php endforeach ?>
  </tbody></table><?php endif ?>
  <?php partial('pagination', ['page' => $page, 'pages' => $pages, 'path' => '/admin/pengguna', 'params' => ['q' => $q, 'role' => $role]]) ?>
</section>
