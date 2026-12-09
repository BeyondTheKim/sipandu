-- REVISI SIPANDU: pelapor memilih lokasi, jenis fasilitas, dan urgensi sendiri.
-- Jalankan SATU KALI pada database yang sudah ada (setelah 02_diperbaiki.sql). BACKUP dulu.
-- Tidak menghapus data. Trigger tidak diubah.
SET NAMES utf8mb4;

ALTER TABLE pengaduan
  MODIFY id_fasilitas INT NULL,
  ADD COLUMN id_lokasi INT NULL AFTER id_fasilitas,
  ADD COLUMN detail_ruangan VARCHAR(100) NULL AFTER id_lokasi,
  ADD COLUMN id_jenis INT NULL AFTER detail_ruangan,
  ADD COLUMN urgensi ENUM('rendah','sedang','tinggi','darurat') NULL AFTER id_kategori_kerusakan;

-- Laporan lama: ambil lokasi dan jenis dari fasilitasnya. Urgensi lama dibiarkan kosong.
UPDATE pengaduan p JOIN fasilitas f ON f.id_fasilitas = p.id_fasilitas
  SET p.id_lokasi = f.id_lokasi, p.id_jenis = f.id_jenis;

ALTER TABLE pengaduan
  ADD CONSTRAINT pengaduan_ibfk_5 FOREIGN KEY (id_lokasi) REFERENCES lokasi (id_lokasi),
  ADD CONSTRAINT pengaduan_ibfk_6 FOREIGN KEY (id_jenis) REFERENCES jenis_fasilitas (id_jenis);

INSERT INTO jenis_fasilitas (nama_jenis)
  SELECT 'TV' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM jenis_fasilitas WHERE nama_jenis = 'TV');

CREATE OR REPLACE VIEW v_detail_pengaduan AS
SELECT p.id_pengaduan, p.kode_pengaduan, u.id_pengguna,
       u.nama AS nama_pelapor, u.email AS email_pelapor, u.no_hp AS no_hp_pelapor,
       COALESCE(f.nama_fasilitas, j.nama_jenis) AS nama_fasilitas,
       j.nama_jenis, l.nama_lokasi, kk.nama_kerusakan, p.deskripsi, p.foto,
       s.nama_status, p.tanggal_lapor,
       kl.nama_kategori, p.detail_ruangan, p.urgensi
FROM pengaduan p
JOIN pengguna u ON p.id_pengguna = u.id_pengguna
LEFT JOIN fasilitas f ON p.id_fasilitas = f.id_fasilitas
JOIN jenis_fasilitas j ON p.id_jenis = j.id_jenis
JOIN lokasi l ON p.id_lokasi = l.id_lokasi
JOIN kategori_lokasi kl ON l.id_kategori_lokasi = kl.id_kategori_lokasi
JOIN kategori_kerusakan kk ON p.id_kategori_kerusakan = kk.id_kategori_kerusakan
JOIN status_pengaduan s ON p.id_status = s.id_status;
