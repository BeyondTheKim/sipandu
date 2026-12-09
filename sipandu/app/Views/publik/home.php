<section class="wrap grid items-center gap-10 py-12 md:grid-cols-[1.15fr_.85fr] md:py-20">
  <div>
    <p class="eyebrow">Portal pelaporan fasilitas untuk lingkungan Universitas Dumai</p>
    <h1 class="hero-title">Peduli Fasilitas, Wujudkan Kampus Berkualitas</h1>
    <p class="mt-5 max-w-xl text-lg">Laporkan kerusakan ruang kelas, laboratorium, fasilitas umum, listrik, perangkat elektronik, hingga jaringan internet, lalu pantau penanganannya.</p>
    <div class="mt-7 flex flex-wrap gap-3"><a class="btn btn-primary btn-lg" href="<?= url('/laporan/buat') ?>">Buat Laporan</a><a class="btn btn-ghost btn-lg" href="#alur">Lihat alurnya</a></div>
  </div>
  <figure class="mascot-hero"><img src="<?= asset('maskot/dashboard.webp') ?>" alt="Maskot SIPANDU membawa pengeras suara" width="720" height="720"></figure>
</section>

<section id="tentang" class="band"><div class="wrap">
  <h2 class="h-section reveal">Tentang SIPANDU</h2>
  <div class="mt-8 grid gap-5 md:grid-cols-3">
    <?php foreach ([['Cepat', 'Pilih sendiri ruangan, barang yang rusak, dan tingkat urgensinya.'], ['Transparan', 'Setiap perubahan status tercatat dengan waktu dan dapat Anda lihat.'], ['Terintegrasi', 'Pelapor, petugas, dan admin bekerja pada data yang sama.']] as [$h, $p]): ?>
      <div class="card reveal"><h3 class="h2"><?= $h ?></h3><p class="mt-2"><?= $p ?></p></div>
    <?php endforeach ?>
  </div>
</div></section>

<section id="alur" class="wrap py-16">
  <h2 class="h-section reveal">Alur Pelaporan</h2>
  <ol class="steps">
    <?php foreach ([['Masuk atau daftar', 'Gunakan email aktif Anda.'], ['Kirim laporan', 'Pilih ruangan dan barang, tentukan urgensi, lalu jelaskan kerusakannya.'], ['Diverifikasi & diproses', 'Petugas memeriksa lalu menangani laporan.'], ['Pantau hasil', 'Lihat status akhir dan tanggapan petugas.']] as $i => [$h, $p]): ?>
      <li class="reveal"><span><?= $i + 1 ?></span><h3 class="font-semibold"><?= $h ?></h3><p><?= $p ?></p></li>
    <?php endforeach ?>
  </ol>
</section>

<section class="band"><div class="wrap grid gap-10 md:grid-cols-2">
  <div class="reveal"><h2 class="h-section">Kategori kerusakan</h2>
    <ul class="chips"><?php foreach ($kerusakan as $k): ?><li><?= e($k['nama_kerusakan']) ?></li><?php endforeach ?></ul></div>
  <div class="reveal"><h2 class="h-section">Area kampus</h2>
    <ul class="mt-6 divide-y divide-forest/15"><?php foreach ($lokasi as $l): ?><li class="flex justify-between gap-4 py-3"><span><?= e($l['nama_kategori']) ?></span><strong><?= (int)$l['jumlah'] ?> lokasi</strong></li><?php endforeach ?></ul></div>
</div></section>

<section class="wrap py-16">
  <h2 class="h-section reveal">Transparansi status</h2>
  <p class="mt-3">Menunggu → Diverifikasi → Diproses → Selesai atau Ditolak. Angka berikut dihitung langsung dari database.</p>
  <div class="stats mt-8"><?php foreach ($rekap as $c): ?><div class="stat"><span><?= e($c['nama_status']) ?></span><strong data-count="<?= (int)$c['jumlah_pengaduan'] ?>"><?= (int)$c['jumlah_pengaduan'] ?></strong></div><?php endforeach ?></div>
</section>

<section class="wrap pb-16">
  <h2 class="h-section reveal">Pertanyaan umum</h2>
  <div class="mt-6 max-w-3xl">
    <?php foreach ([['Siapa yang bisa melapor?', 'Mahasiswa, dosen, dan tenaga kependidikan. Pilih peran Anda saat mendaftar.'], ['Apakah harus memakai email kampus?', 'Tidak. Email aktif apa pun dapat digunakan.'], ['Apakah foto wajib?', 'Tidak, tetapi foto membantu petugas memahami kerusakan.'], ['Bisakah laporan diubah?', 'Bisa, selama statusnya masih Menunggu.'], ['Lupa password?', 'Hubungi admin untuk mengatur ulang password.']] as [$q, $a]): ?>
      <details class="faq"><summary><?= $q ?></summary><p><?= $a ?></p></details>
    <?php endforeach ?>
  </div>
  <div class="cta reveal"><h2 class="h-section">Menemukan fasilitas yang rusak?</h2><a class="btn btn-primary btn-lg" href="<?= url('/laporan/buat') ?>">Buat Laporan</a></div>
</section>
