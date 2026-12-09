<main class="auth">
  <section class="auth-art"><?php partial('brand') ?>
    <img src="<?= asset('maskot/login.webp') ?>" alt="Maskot SIPANDU menyambut Anda" width="900" height="900">
    <p class="font-display text-xl">Peduli Fasilitas, Wujudkan Kampus Berkualitas</p>
  </section>
  <section class="auth-form">
    <form method="post" action="<?= url('/login') ?>" class="form" data-loading x-data="{show:false}">
      <h1 class="h1">Masuk</h1>
      <?= Csrf::field() ?>
      <label for="email">Email</label>
      <input id="email" name="email" type="email" maxlength="50" required autocomplete="username" value="<?= e(old('email')) ?>">
      <?= error('email') ?>
      <label for="password">Password</label>
      <div class="flex gap-2">
        <input id="password" name="password" type="password" :type="show ? 'text' : 'password'" required autocomplete="current-password">
        <button type="button" class="btn btn-ghost" @click="show=!show" :aria-pressed="show" x-text="show ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</button>
      </div>
      <button class="btn btn-primary btn-lg">Masuk</button>
      <p>Belum punya akun? <a class="link" href="<?= url('/daftar') ?>">Daftar</a></p>
      <p><a class="link" href="<?= url('/') ?>">Kembali ke beranda</a></p>
    </form>
  </section>
</main>
