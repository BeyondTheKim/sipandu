<form method="post" action="<?= url('/admin/pengguna/' . ($u ? rawurlencode($u['id_pengguna']) : 'baru')) ?>" class="card form max-w-xl" data-loading>
  <?= Csrf::field() ?>
  <label for="nama">Nama</label><input id="nama" name="nama" maxlength="60" required value="<?= e(old('nama', $u['nama'] ?? '')) ?>"><?= error('nama') ?>
  <label for="email">Email</label><input id="email" name="email" type="email" maxlength="50" required value="<?= e(old('email', $u['email'] ?? '')) ?>"><?= error('email') ?>
  <label for="no_hp">Nomor HP (opsional)</label><input id="no_hp" name="no_hp" maxlength="15" value="<?= e(old('no_hp', $u['no_hp'] ?? '')) ?>"><?= error('no_hp') ?>
  <label for="role">Role</label><select id="role" name="role"><?php $sel = old('role', $u['role'] ?? 'mahasiswa'); foreach ($roles as $x): ?><option value="<?= $x ?>" <?= $sel === $x ? 'selected' : '' ?>><?= role_label($x) ?></option><?php endforeach ?></select><?= error('role') ?>
  <label for="password"><?= $u ? 'Password baru (kosongkan bila tidak diganti)' : 'Password awal' ?></label><input id="password" name="password" type="password" autocomplete="new-password" <?= $u ? '' : 'required' ?>><?= error('password') ?>
  <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a class="btn btn-ghost" href="<?= url('/admin/pengguna') ?>">Batal</a></div>
</form>
