<?php $u = Auth::user(); ?>
<div class="grid gap-6 lg:grid-cols-2">
  <dl class="card meta"><dt>ID</dt><dd><?= e($u['id_pengguna']) ?></dd><dt>Nama</dt><dd><?= e($u['nama']) ?></dd><dt>Email</dt><dd><?= e($u['email']) ?></dd><dt>Nomor HP</dt><dd><?= e($u['no_hp'] ?: '-') ?></dd><dt>Role</dt><dd><?= e(role_label($u['role'])) ?></dd></dl>
  <form method="post" action="<?= url('/akun') ?>" class="card form" data-loading>
    <h2 class="h2">Ganti password</h2><?= Csrf::field() ?>
    <label for="pl">Password lama</label><input id="pl" name="password_lama" type="password" required autocomplete="current-password"><?= error('password_lama') ?>
    <label for="pb">Password baru</label><input id="pb" name="password" type="password" required minlength="8" autocomplete="new-password"><?= error('password') ?>
    <label for="pk">Konfirmasi password baru</label><input id="pk" name="password_confirmation" type="password" required autocomplete="new-password"><?= error('password_confirmation') ?>
    <button class="btn btn-primary">Simpan</button>
  </form>
</div>
