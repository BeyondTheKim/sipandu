<?php
final class PublicController
{
    public function home(): void
    {
        view('publik/home', [
            'kerusakan' => Db::all('SELECT nama_kerusakan FROM kategori_kerusakan ORDER BY id_kategori_kerusakan'),
            'lokasi' => Db::all('SELECT k.nama_kategori, COUNT(l.id_lokasi) jumlah FROM kategori_lokasi k
                LEFT JOIN lokasi l ON l.id_kategori_lokasi = k.id_kategori_lokasi
                GROUP BY k.id_kategori_lokasi, k.nama_kategori ORDER BY k.id_kategori_lokasi'),
            'rekap' => Reports::recap(),
        ], 'public');
    }
}
