<main class="center">
  <form method="post" action="<?= url('/daftar') ?>" class="card form w-full max-w-lg" data-loading>
    <?php partial('brand') ?>
    <h1 class="h1">Daftar akun pelapor</h1>
    <?= Csrf::field() ?>
    <fieldset class="pick pick-3"><legend>Daftar sebagai</legend>
      <?php foreach (Auth::PELAPOR as $x): ?><label><input type="radio" name="role" value="<?= $x ?>" required <?= old('role') === $x ? 'checked' : '' ?>><span><?= role_label($x) ?></span></label><?php endforeach ?>
    </fieldset><?= error('role') ?>
    <label for="nama">Nama lengkap</label><input id="nama" name="nama" maxlength="60" required autocomplete="name" value="<?= e(old('nama')) ?>"><?= error('nama') ?>
    <label for="email">Email</label><input id="email" name="email" type="email" maxlength="50" required autocomplete="email" value="<?= e(old('email')) ?>"><?= error('email') ?>
    <label for="no_hp">Nomor HP (opsional)</label><input id="no_hp" name="no_hp" type="tel" maxlength="15" autocomplete="tel" value="<?= e(old('no_hp')) ?>"><?= error('no_hp') ?>
    <label for="password">Password</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"><small>Minimal 8 karakter, berisi huruf dan angka.</small><?= error('password') ?>
    <label for="pc">Konfirmasi password</label><input id="pc" name="password_confirmation" type="password" required autocomplete="new-password"><?= error('password_confirmation') ?>
    <button class="btn btn-primary btn-lg">Daftar</button>
    <p>Sudah punya akun? <a class="link" href="<?= url('/login') ?>">Masuk</a></p>
  </form>
</main>
