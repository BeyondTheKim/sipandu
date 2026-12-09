# SIPANDU — Peduli Fasilitas, Wujudkan Kampus Berkualitas

Portal pelaporan fasilitas untuk lingkungan Universitas Dumai.

## Stack
PHP native berstruktur MVC (tanpa Composer), PDO, MySQL 8, Tailwind CSS (sudah dikompilasi), Alpine.js, GSAP, Lenis.
Prompt memprioritaskan Laravel; Laravel tidak dipakai karena paketnya tidak dapat diunduh di lingkungan pembuatan.

## Kebutuhan
- PHP 8.1+ dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo` (diuji pada PHP 8.3; belum diuji pada 8.1)
- MySQL 8.0 (diuji pada 8.0.46). MariaDB tidak didukung: dump memakai collation `utf8mb4_0900_ai_ci`.
- Apache dengan `mod_rewrite` dan `AllowOverride All`, atau server bawaan PHP untuk pengembangan
- Node.js tidak diperlukan untuk menjalankan aplikasi

## 1. Database
**Penting:** `database/01_asli.sql` (salinan persis file Anda) gagal diimpor di baris view `v_rekap_pengaduan`:

    GROUP BY `s`.`id_status`, `s`.`nama_status``nama_status`

Impor berhenti di situ, sehingga primary key, foreign key, unique key, dan AUTO_INCREMENT **tidak terbentuk**.
`database/02_diperbaiki.sql` hanya mengubah bagian itu menjadi `... `s`.`nama_status``. Tidak ada perubahan lain.
Setujui perbaikan ini sebelum memakainya.

Untuk database baru (nama: `db_pelaporan_fasilitas_kampus`, kosong): buat database utf8mb4, lalu impor `02_diperbaiki.sql`
lewat phpMyAdmin atau `mysql -u root -p db_pelaporan_fasilitas_kampus < database/02_diperbaiki.sql`.

Jika database sudah ada: **backup dulu**, jangan diimpor ulang. Periksa dengan `SHOW CREATE TABLE pengaduan;`
dan `SHOW FULL TABLES;` bahwa key, AUTO_INCREMENT, dan ketiga view memang ada.

## 2. Konfigurasi
Salin `.env.example` menjadi `.env`, isi `DB_USERNAME` dan `DB_PASSWORD`. Jangan commit `.env`.

## 3. Menjalankan
- Pengembangan: `php -S localhost:8000 -t public public/index.php` lalu buka http://localhost:8000
- XAMPP/Laragon: salin folder `sipandu` ke `htdocs`/`www`, buka http://localhost/sipandu/

## 4. Akun admin & petugas
    php bin/akun.php buat admin admin@domain.com "Nama Admin"
    php bin/akun.php buat petugas petugas@domain.com "Nama Petugas"

Password diketik saat diminta (di Windows akan terlihat di layar). Perintah lain: `daftar`, `reset <email>`.

Dua akun contoh di dump (difa@gmail.com, andi@yahoo.com) masih berpassword teks biasa dan **tidak bisa login**
sampai direset: `php bin/akun.php reset difa@gmail.com`. Pakai password baru, bukan yang lama.

## 5. Revisi database (wajib)
Setelah `02_diperbaiki.sql`, backup lalu impor `database/03_revisi.sql` **satu kali**. File ini menambah kolom
`id_lokasi`, `detail_ruangan`, `id_jenis`, `urgensi` pada `pengaduan`, membuat `id_fasilitas` boleh kosong,
menambah jenis `TV`, dan memperbarui view `v_detail_pengaduan`. Aplikasi tidak berjalan tanpa revisi ini.
Pelapor memilih lokasi dan jenis fasilitas sendiri, jadi tabel `fasilitas` tidak perlu diisi (menu Inventaris opsional).

## 6. Foto
Disimpan di `storage/uploads/pengaduan/` (di luar `public/`, tidak perlu storage link) dan hanya disajikan setelah cek hak akses.
Folder `storage/` harus dapat ditulis server web. Batas ukuran: `UPLOAD_MAX_MB` (default 2); jika dinaikkan,
naikkan juga `upload_max_filesize` dan `post_max_size` di php.ini.

## Matriks hak akses
| Fitur | Mahasiswa/Dosen/Tendik | Petugas | Admin |
|---|---|---|---|
| Buat laporan; ubah saat Menunggu | milik sendiri | – | – |
| Lihat/cetak laporan | milik sendiri | semua | semua |
| Ubah status, tanggapan | – | ya | ya |
| Cetak daftar | – | ya | ya |
| Ekspor CSV, pengguna, data referensi, aktivitas | – | – | ya |

Alur status: Menunggu → Diverifikasi → Diproses → Selesai; Ditolak dapat dipilih dari tiga status pertama (alasan wajib).

## Struktur
    app/Core         koneksi, keamanan, validasi, query laporan
    app/Controllers  logika per fitur
    app/Views        tampilan
    config/routes.php  rute + role yang diizinkan
    public/          front controller dan aset (maskot asli di assets/maskot/asli)
    bin/akun.php     kelola akun
    resources/       sumber Tailwind
    tests/uji_e2e.py uji otomatis (hanya untuk database uji kosong)

Ubah gaya: `npx tailwindcss@3 -c resources/tailwind.config.js -i resources/app.css -o public/assets/css/app.css --minify`
Logo universitas: ganti `public/assets/img/logo-universitas.svg` dengan file resmi.

## Checklist sebelum hosting
- [ ] Document root diarahkan ke `public/` (disarankan)
- [ ] HTTPS aktif dan `SESSION_SECURE=true`
- [ ] `APP_DEBUG=false`
- [ ] User MySQL khusus dengan hak SELECT, INSERT, UPDATE, DELETE saja untuk aplikasi
- [ ] View memakai `DEFINER=root@localhost`; di shared hosting definer mungkin perlu disesuaikan saat impor
- [ ] Impor trigger diizinkan oleh hosting
- [ ] Semua password contoh sudah direset
- [ ] Backup database dan folder `storage/uploads` terjadwal
- [ ] `https://domain/.env` menghasilkan 403/404
- [ ] Folder `tests/` dihapus di server produksi
- [ ] Izin pemakaian nama Universitas Dumai dikonfirmasi

## Keterbatasan
- Tidak ada ekspor PDF; gunakan Cetak → Simpan sebagai PDF di browser.
- Tidak ada lupa password mandiri atau email notifikasi. Notifikasi hanya di dashboard; penanda "Baru" disimpan di cookie.
- Peran mahasiswa/dosen/tendik dipilih sendiri saat daftar dan tidak diverifikasi; email apa pun diterima.
- Urgensi ditentukan pelapor, jadi petugas perlu menilai ulang di lapangan.
- Fitur ubah kondisi fasilitas dihapus karena laporan tidak lagi menunjuk unit inventaris.
- Trigger `trg_id_pengguna` memakai `LPAD(...,3,'0')`: setelah P999, ID terpotong dan bentrok. Perlu persetujuan untuk diubah.
- Catatan riwayat dari `trg_update_status` hanya berisi ID status; aplikasi menampilkan nama status dan pelaku.
- Log tindakan admin disimpan di berkas `storage/logs/audit.log`, bukan di database.
- Latar putih maskot dihapus secara otomatis; file asli tetap ada di `public/assets/maskot/asli`.
- Pembatas percobaan login berbasis berkas (satu server).
- Belum diuji: XAMPP/Windows, PHP 8.1, hosting sungguhan, browser selain Chromium, pembaca layar.
