<footer class="footer no-print">
  <div class="wrap grid gap-8 md:grid-cols-[2fr_1fr_1fr]">
    <div>
      <p class="font-display text-2xl font-bold text-sand">SIPANDU</p>
      <p class="mt-3 max-w-md">SIPANDU hadir untuk membantu civitas akademika menyampaikan laporan fasilitas dengan lebih mudah, memantau proses penanganan secara transparan, dan bersama-sama menjaga lingkungan kampus yang nyaman.</p>
      <img class="mt-5 rounded-lg bg-white p-1" src="<?= asset('img/logo-universitas.svg') ?>" alt="Tempat logo universitas" width="120" height="40">
    </div>
    <nav aria-label="Tautan footer">
      <p class="footer-title">Navigasi</p>
      <a href="<?= url('/') ?>">Beranda</a><a href="<?= url('/') ?>#tentang">Tentang SIPANDU</a><a href="<?= url('/') ?>#alur">Alur Pelaporan</a><a href="<?= url('/login') ?>">Login</a><a href="<?= url('/daftar') ?>">Daftar</a>
    </nav>
    <div>
      <p class="footer-title">Universitas</p>
      <p>Portal pelaporan fasilitas untuk lingkungan <a class="inline underline" href="https://universitasdumai.ac.id/" target="_blank" rel="noopener noreferrer">Universitas Dumai</a>.</p>
      <a class="underline" href="https://universitasdumai.ac.id/" target="_blank" rel="noopener noreferrer">Kunjungi Website Universitas Dumai</a>
    </div>
  </div>
  <p class="wrap mt-8 border-t border-white/15 pt-5 text-sm">© <?= date('Y') ?> SIPANDU</p>
</footer>
