"""Uji end-to-end. HANYA untuk database uji kosong (hasil impor 02_diperbaiki.sql lalu 03_revisi.sql).
Jalankan dari folder proyek: python3 tests/uji_e2e.py http://127.0.0.1:8000 <nama_db>
Butuh: pip install requests pillow, perintah `mysql` dengan akses ke database uji."""
import io, re, subprocess, sys, requests
from PIL import Image

BASE, DB = sys.argv[1].rstrip('/'), sys.argv[2]
if 'uji' not in DB: sys.exit('Nama database harus mengandung "uji".')
PW = 'Rahasia123'
hasil = []

def sql(q): return subprocess.check_output(['mysql', '-N', '-B', DB, '-e', q], text=True).strip()
def cek(nama, ok):
    hasil.append(ok); print(('LULUS ' if ok else 'GAGAL ') + nama)
def token(s, path):
    return re.search(r'name="_token" value="(\w+)"', s.get(BASE + path).text).group(1)
def post(s, path, data, form=None, **kw):
    data = dict(data, _token=token(s, form or path))
    return s.post(BASE + path, data=data, allow_redirects=False, **kw)
def loc(r): return r.headers.get('Location', '')
def login(email, pw=PW):
    s = requests.Session(); s.trust_env = False
    return s, post(s, '/login', {'email': email, 'password': pw})
def gambar():
    b = io.BytesIO(); Image.new('RGB', (40, 30), 'green').save(b, 'PNG'); return b.getvalue()

anon = requests.Session(); anon.trust_env = False
cek('beranda tampil', anon.get(BASE + '/').status_code == 200)
cek('halaman terlindungi mengalihkan ke login', loc(anon.get(BASE + '/admin', allow_redirects=False)).endswith('/login'))
cek('POST tanpa token CSRF ditolak', anon.post(BASE + '/login', data={'email': 'a@b.com'}).status_code == 403)

reg = {'nama': 'Mahasiswa Uji', 'email': 'uji1@example.com', 'no_hp': '081200000001', 'password': PW, 'password_confirmation': PW, 'role': 'mahasiswa'}
for jahat in ('admin', 'petugas', ''):
    post(anon, '/daftar', dict(reg, email='jahat@example.com', role=jahat))
cek('publik tidak bisa daftar admin/petugas/tanpa peran', sql("select count(*) from pengguna where email='jahat@example.com'") == '0')
for peran in ('dosen', 'tenaga_kependidikan'):
    post(anon, '/daftar', dict(reg, email=peran[:5] + '@example.com', role=peran))
    cek('daftar sebagai ' + peran, sql(f"select role from pengguna where email='{peran[:5]}@example.com'") == peran)
cek('registrasi email biasa', loc(post(anon, '/daftar', reg)).endswith('/login'))
cek('role pilihan tersimpan + ID dari trigger', sql("select role, id_pengguna regexp '^P[0-9]{3}$' from pengguna where email='uji1@example.com'") == 'mahasiswa\t1')
cek('password di-hash', sql("select password like '$2y$%' from pengguna where email='uji1@example.com'") == '1')
cek('email duplikat ditolak', loc(post(anon, '/daftar', reg)).endswith('/daftar') and sql("select count(*) from pengguna where email='uji1@example.com'") == '1')
cek('password lemah ditolak', loc(post(anon, '/daftar', dict(reg, email='x@example.com', password='abc', password_confirmation='abc'))).endswith('/daftar'))
post(anon, '/daftar', dict(reg, email='uji2@example.com', nama='<script>alert(1)</script>'))

cek('login salah ditolak', loc(login('uji1@example.com', 'salah12345')[1]).endswith('/login'))
cek('password lama teks biasa tidak bisa dipakai', loc(login('difa@gmail.com', 'kucingcomel1')[1]).endswith('/login'))
for role, mail in (('admin', 'admin@example.com'), ('petugas', 'petugas@example.com')):
    subprocess.run(['php', 'bin/akun.php', 'buat', role, mail, role.title() + ' Uji'], input=PW + '\n', text=True, check=True, capture_output=True)

m1, r = login('uji1@example.com'); cek('redirect mahasiswa', loc(r).endswith('/pelapor'))
m2, _ = login('uji2@example.com')
ad, r = login('admin@example.com'); cek('redirect admin', loc(r).endswith('/admin'))
pt, r = login('petugas@example.com'); cek('redirect petugas', loc(r).endswith('/petugas'))

for nama, s, path in (('mahasiswa->admin', m1, '/admin'), ('mahasiswa->petugas', m1, '/petugas'), ('petugas->admin', pt, '/admin'),
                      ('petugas->pengguna', pt, '/admin/pengguna'), ('admin->pelapor', ad, '/pelapor'), ('admin->buat laporan', ad, '/laporan/buat'), ('mahasiswa->ekspor', m1, '/laporan/ekspor')):
    cek('403 ' + nama, s.get(BASE + path).status_code == 403)

post(ad, '/admin/data/jenis', {'nama_jenis': 'x' * 41})
cek('batas panjang kolom divalidasi', sql('select count(*) from jenis_fasilitas') == '23')
isi = {'id_kategori_lokasi': '1', 'id_lokasi': '1', 'detail_ruangan': 'Sebelah jendela', 'id_jenis': '1', 'urgensi': 'tinggi', 'id_kategori_kerusakan': '1', 'deskripsi': 'AC tidak dingin <b>sejak Senin</b>', 'id_pengguna': 'P001'}
r = post(m1, '/laporan/buat', isi, files={'foto': ('ac.png', gambar(), 'image/png')})
cek('laporan tersimpan', loc(r).endswith('/terkirim'))
rid = sql('select max(id_pengaduan) from pengaduan')
cek('pemilik diambil dari sesi', sql(f"select u.email from pengaduan p join pengguna u using(id_pengguna) where id_pengaduan={rid}") == 'uji1@example.com')
cek('kode otomatis dari trigger', sql(f"select kode_pengaduan regexp '^PGD-[0-9]{{6}}-[0-9A-F]{{8}}$' from pengaduan where id_pengaduan={rid}") == '1')
cek('tepat satu riwayat awal', sql(f'select count(*) from riwayat_status where id_pengaduan={rid}') == '1')
cek('pilihan pelapor tersimpan', sql(f'select id_lokasi, id_jenis, urgensi, detail_ruangan, id_fasilitas from pengaduan where id_pengaduan={rid}') == '1\t1\ttinggi\tSebelah jendela\tNULL')
post(ad, '/admin/data/jenis/1/hapus', {}, form='/admin/data/jenis')
cek('data terpakai tidak bisa dihapus', sql('select count(*) from jenis_fasilitas where id_jenis=1') == '1')
cek('path foto acak dan relatif', bool(re.fullmatch(r'pengaduan/[0-9a-f]{32}\.png', sql(f'select foto from pengaduan where id_pengaduan={rid}'))))
n = sql('select count(*) from pengaduan')
post(m1, '/laporan/buat', isi, files={'foto': ('shell.png', b'<?php echo 1; ?>', 'image/png')})
post(m1, '/laporan/buat', isi, files={'foto': ('ac.php', gambar(), 'image/png')})
post(m1, '/laporan/buat', isi, files={'foto': ('big.png', gambar() + b'0' * 2_200_000, 'image/png')})
for salah in ({'id_lokasi': '999'}, {'id_lokasi': '18'}, {'urgensi': ''}, {'urgensi': 'gawat'}, {'id_jenis': '999'}, {'detail_ruangan': 'x' * 101}):
    post(m1, '/laporan/buat', dict(isi, **salah))
cek('foto palsu/ekstensi salah/terlalu besar/lokasi tak cocok/urgensi salah ditolak', sql('select count(*) from pengaduan') == n)

hal = m1.get(f'{BASE}/laporan/{rid}').text
cek('output di-escape', '<b>sejak' not in hal and '&lt;b&gt;sejak' in hal)
cek('pemilik melihat foto', m1.get(f'{BASE}/laporan/{rid}/foto').headers.get('Content-Type') == 'image/png')
for suf in ('', '/foto', '/cetak', '/ubah', '/terkirim'):
    cek(f'IDOR ditolak {suf or "/detail"}', m2.get(f'{BASE}/laporan/{rid}{suf}').status_code == 404)
cek('daftar hanya milik sendiri', '>0 laporan' in m2.get(BASE + '/laporan?q=AC').text.replace('<p>', '>'))
cek('mahasiswa tidak bisa ubah status', post(m1, f'/laporan/{rid}/status', {'id_status': '4', 'status_sekarang': '1'}, form='/akun').status_code == 403)

post(m1, f'/laporan/{rid}/ubah', dict(isi, deskripsi='AC mati total'))
cek('pelapor mengubah laporan saat Menunggu', sql(f'select deskripsi from pengaduan where id_pengaduan={rid}') == 'AC mati total')

def ubah(dari, ke, cat=''): return post(pt, f'/laporan/{rid}/status', {'id_status': ke, 'status_sekarang': dari, 'isi_tanggapan': cat}, form=f'/laporan/{rid}')
def st(): return sql(f'select id_status from pengaduan where id_pengaduan={rid}')
ubah('1', '4'); cek('lompat status ditolak', st() == '1')
ubah('1', '5'); cek('tolak tanpa alasan ditolak', st() == '1')
ubah('1', '2'); cek('verifikasi berhasil', st() == '2')
pid = sql("select id_pengguna from pengguna where email='petugas@example.com'")
cek('trigger mencatat pelaku', sql(f'select id_pengguna from riwayat_status where id_pengaduan={rid} order by id_riwayat desc limit 1') == pid)
cek('riwayat bertambah satu', sql(f'select count(*) from riwayat_status where id_pengaduan={rid}') == '2')
post(pt, f'/laporan/{rid}/tanggapan', {'isi_tanggapan': 'Teknisi dijadwalkan'}, form=f'/laporan/{rid}')
cek('tanggapan tersimpan atas nama petugas', sql(f'select id_pengguna from tanggapan where id_pengaduan={rid}') == pid)
post(m1, f'/laporan/{rid}/ubah', dict(isi, deskripsi='diubah lagi'), form='/akun')
cek('tidak bisa diubah setelah diverifikasi', sql(f'select deskripsi from pengaduan where id_pengaduan={rid}') == 'AC mati total')
cek('notifikasi pelapor', 'Baru' in m1.get(BASE + '/pelapor').text)
ubah('2', '3'); ubah('3', '4', 'Sudah diperbaiki'); cek('alur sampai Selesai', st() == '4')
ubah('4', '5', 'x'); cek('status final terkunci', st() == '4')
cek('v_rekap_pengaduan benar', sql("select jumlah_pengaduan from v_rekap_pengaduan where id_status=4") == '1')
cek('view detail gabungan', sql(f'select nama_lokasi, nama_status from v_detail_pengaduan where id_pengaduan={rid}') == 'Lokal 2.1\tSelesai')

for i in range(11): post(m1, '/laporan/buat', dict(isi, deskripsi=f'=HYPERLINK({i})', urgensi='darurat' if i == 5 else 'rendah'))
cek('filter urgensi', '<p>1 laporan' in m1.get(BASE + '/laporan?urgensi=darurat').text)
q = pt.get(BASE + '/petugas').text
cek('antrean petugas: darurat paling atas', q.index('badge urg-darurat') < q.index('badge urg-rendah'))
cek('pagination halaman 2', 'Halaman 2 dari 2' in m1.get(BASE + '/laporan?hal=2').text)
cek('filter status', '<p>1 laporan' in m1.get(BASE + '/laporan?status=4').text)
cek('filter tanggal', '<p>0 laporan' in m1.get(BASE + '/laporan?sampai=2000-01-01').text)
cek('input filter berbahaya aman', ad.get(BASE + "/laporan?q=%27%20OR%201%3D1--&urut=DROP&status[]=1").status_code == 200)
csv = ad.get(BASE + '/laporan/ekspor').text
cek('CSV admin + anti formula injection', "'=HYPERLINK" in csv)

for p in ('/admin', '/admin/pengguna', '/admin/pengguna/baru', '/admin/pengguna/P001', '/admin/aktivitas', '/akun', '/laporan/rekap', f'/laporan/{rid}/cetak', '/laporan', f'/laporan/{rid}') + tuple('/admin/data/' + t for t in ('fasilitas', 'lokasi', 'jenis', 'kategori-lokasi', 'kategori-kerusakan', 'status')):
    r = ad.get(BASE + p); cek('admin 200 ' + p, r.status_code == 200 and not re.search(r'Warning:|Fatal error|Notice:|Deprecated:', r.text))
for p in ('/petugas',): cek('petugas 200 ' + p, pt.get(BASE + p).status_code == 200)
cek('XSS nama di-escape', '<script>alert' not in ad.get(BASE + '/admin/pengguna').text)
cek('password lama tidak pernah ditampilkan', 'kucingcomel' not in ad.get(BASE + '/admin/pengguna').text + ad.get(BASE + '/admin/pengguna/P001').text)

uid2 = sql("select id_pengguna from pengguna where email='uji2@example.com'")
post(ad, f'/admin/pengguna/{uid2}', {'nama': 'Dosen Uji', 'email': 'uji2@example.com', 'no_hp': '', 'role': 'dosen', 'password': ''})
cek('admin mengubah role', 'Dashboard Dosen' in m2.get(BASE + '/pelapor').text)
aid = sql("select id_pengguna from pengguna where email='admin@example.com'")
post(ad, f'/admin/pengguna/{aid}', {'nama': 'A', 'email': 'admin@example.com', 'role': 'mahasiswa'})
cek('admin tidak bisa menurunkan diri', sql(f"select role from pengguna where id_pengguna='{aid}'") == 'admin')

post(m1, '/logout', {}, form='/akun')
cek('logout', loc(m1.get(BASE + '/pelapor', allow_redirects=False)).endswith('/login'))
for _ in range(6): s, r = login('target@example.com', 'salah12345')
cek('rate limit login', 'Terlalu banyak' in s.get(BASE + '/login').text)

print(f'\n{sum(hasil)}/{len(hasil)} lulus'); sys.exit(0 if all(hasil) else 1)
