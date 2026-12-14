# Panduan Memahami SIMBUG dari Nol

Cara pakai: buka file ini berdampingan dengan folder `simbug/` di editor (misalnya VS Code). Setiap bagian menyebut nama file yang harus Anda buka. Baca urut, jangan loncat.

---

## Bagian 1. Gambaran besar

SIMBUG adalah web untuk mencatat kunjungan gym kampus.

- **Pengunjung** (mahasiswa/staf) login, lalu menekan tombol **Check-in**.
- **Admin** (petugas) login, lalu melihat statistik, mengelola data pengunjung, dan melihat riwayat kunjungan.

Tiga hal membentuk aplikasi ini:

| Bagian | Tugas | Contoh di SIMBUG |
|---|---|---|
| Tampilan (client) | Apa yang dilihat dan diklik pengguna | HTML + Bootstrap |
| Logika (server) | Memproses permintaan, memutuskan apa yang ditampilkan | PHP |
| Penyimpanan | Menyimpan data permanen | MySQL |

---

## Bagian 2. Konsep dasar yang wajib dipahami

### 2.1 Client dan server
- **Client** = browser Anda (Chrome dll).
- **Server** = komputer yang menjalankan PHP dan MySQL. Saat belajar, server-nya adalah XAMPP/Laragon di laptop Anda sendiri (alamat `localhost`).

### 2.2 Request dan response
Setiap klik link atau tombol Kirim memicu siklus ini:

1. Browser mengirim **request** ke server (misalnya "tolong buka `admin/?page=pengunjung`").
2. Server menjalankan file PHP yang sesuai. PHP bisa bertanya ke MySQL.
3. PHP menghasilkan teks HTML.
4. Server mengirim HTML itu sebagai **response**. Browser menampilkannya.

Penting: browser **tidak pernah melihat kode PHP**. Ia hanya menerima HTML hasilnya.

### 2.3 GET dan POST
- **GET**: data ikut di alamat URL. Contoh `./?page=edit-pengunjung&id=5`. Dipakai untuk membuka halaman atau mencari. Dibaca di PHP dengan `$_GET['id']`.
- **POST**: data dikirim tersembunyi lewat form. Dipakai untuk mengubah data (simpan, hapus, login). Dibaca dengan `$_POST['nama']`.

Aturan praktis: **membaca = GET, mengubah = POST**.

### 2.4 Session
HTTP itu pelupa. Setiap request dianggap orang baru. Agar server ingat Anda sudah login, dipakai **session**:

- `session_start()` memberi pengunjung sebuah "tiket" (cookie) dan menyediakan penyimpanan di server: array `$_SESSION`.
- Saat login berhasil, kita isi `$_SESSION['admin'] = true`.
- Di setiap halaman admin, kita cek: kalau `$_SESSION['admin']` tidak ada, tendang ke halaman login.

### 2.5 Database dan SQL
Database berisi **tabel** (seperti sheet Excel). Satu baris = satu data. SQL adalah bahasa untuk bertanya/mengubah:

```sql
SELECT * FROM users WHERE role='pengunjung';   -- baca
INSERT INTO users (...) VALUES (...);          -- tambah
UPDATE users SET nama='Budi' WHERE id=3;       -- ubah
DELETE FROM users WHERE id=3;                  -- hapus
```

Empat operasi itu disebut **CRUD** (Create, Read, Update, Delete). Hampir semua aplikasi web hanyalah CRUD yang dibungkus tampilan.

---

## Bagian 3. Peta folder

```
simbug/
├── index.php          Halaman login (pintu masuk)
├── logout.php         Hapus session, balik ke login
├── config.php         Class Database (milik dosen, WAJIB dipakai)
├── fungsi.php         Fungsi bantu: h(), q(), pindah(), flash(), page_open()
├── database.sql       Skema tabel + data contoh
├── assets/            CSS/JS AdminLTE (Bootstrap 5), gambar
├── admin/
│   ├── index.php      Kerangka layout admin + cek login admin
│   ├── route.php      Penentu halaman mana yang dimuat
│   ├── dashboard.php  Statistik
│   ├── pengunjung.php         Daftar pengunjung (Read)
│   ├── form-pengunjung.php    Tambah & ubah (Create, Update)
│   ├── delete-pengunjung.php  Hapus (Delete)
│   ├── kunjungan.php          Daftar kunjungan + filter tanggal
│   └── delete-kunjungan.php   Hapus kunjungan
└── pengunjung/
    ├── index.php      Kerangka layout pengunjung + cek login
    ├── route.php      Penentu halaman
    ├── dashboard.php  Tombol Check-in
    └── riwayat.php    Riwayat kunjungan sendiri
```

Pola yang berulang: **satu folder per peran**, di dalamnya `index.php` (kerangka) + `route.php` (pengarah) + file per halaman.

---

## Bagian 4. Database SIMBUG

Buka `database.sql`. Ada dua tabel.

**users**: semua akun (admin dan pengunjung).

| Kolom | Arti |
|---|---|
| id | Nomor unik otomatis |
| user | Username (unik, tidak boleh kembar) |
| pass | Password yang sudah di-hash dengan MD5 (32 karakter) |
| nama | Nama lengkap |
| role | `admin` atau `pengunjung` |
| jenis | `mahasiswa` atau `staf` |

**kunjungan**: satu baris tiap check-in.

| Kolom | Arti |
|---|---|
| id | Nomor unik |
| id_user | Siapa yang datang (menunjuk ke `users.id`) |
| waktu_masuk | Tanggal dan jam check-in |

`id_user` adalah **foreign key**: ia harus cocok dengan sebuah `users.id`. Ada aturan `ON DELETE CASCADE`: jika sebuah user dihapus, semua kunjungannya ikut terhapus otomatis, sehingga tidak ada data yatim.

Hubungan: satu user bisa punya banyak kunjungan (**one-to-many**).

---

## Bagian 5. Class Database (config.php)

Ini kode dari dosen. Ia membungkus koneksi MySQL (lewat PDO) menjadi method yang mudah dipakai. Objeknya dibuat dengan `$db = new Database();`.

| Method | Fungsi | Contoh di SIMBUG |
|---|---|---|
| `show($tabel)` | Ambil semua baris | (tersedia) |
| `get($tabel, $where)` | Ambil satu baris | `$db->get("users", ['id'=>$id, 'role'=>'pengunjung'])` |
| `getWhere($tabel, $where)` | Ambil banyak baris dengan syarat | (tersedia) |
| `countWhere($tabel, $where)` | Hitung baris | `$db->countWhere("users", ['role'=>'pengunjung'])` |
| `insert($tabel, $data)` | Tambah baris | `$db->insert("kunjungan", [...])` |
| `save($tabel, $set, $where)` | Ubah baris (UPDATE) | `$db->save("users", [...], ['id'=>$id])` |
| `del($tabel, $where)` | Hapus baris | `$db->del("kunjungan", ['id'=>$id])` |
| `sql($sql)` | SQL bebas tanpa parameter | statistik dashboard |
| `sqlp($sql, $params)` | SQL bebas dengan parameter `?` (aman) | login, pencarian, filter |

Parameter `$where` berbentuk array: `['kolom' => nilai]`. Banyak syarat digabung dengan AND.

Perbedaan penting:
- `insert` dan `sqlp` memakai **prepared statement**. Nilai dikirim terpisah dari perintah SQL, jadi aman.
- `get`, `getWhere`, `countWhere`, `save`, `del` **menyambung string** SQL. Aman hanya jika nilainya sudah dibersihkan. Lihat Bagian 12.

---

## Bagian 6. Alur 1: Login (`index.php` di root)

Urutan kejadian saat Anda menekan tombol Masuk:

1. Form login memakai `method="post"` dengan field `tuser`, `tpass`, dan tombol bernama `clogin`.
2. PHP mengecek `if(isset($_POST['clogin']))`. Jika form belum dikirim, bagian ini dilewati dan hanya form yang tampil.
3. PHP menjalankan:
   ```php
   $r = $db->sqlp("select * from users where user=? and pass=? limit 1",
                  [trim($_POST['tuser']), md5($_POST['tpass'])]);
   ```
   Password yang diketik di-hash dengan `md5()` lalu dibandingkan dengan hash di database. Tanda `?` diisi aman oleh `sqlp`.
4. Jika `count($r) > 0`, akun ada. PHP menyimpan ke session: `id_user`, `user`, `nama`.
5. Lalu dilihat `role`:
   - `admin` → `$_SESSION['admin']=true` → `header("location: ./admin/")`
   - `pengunjung` → `$_SESSION['pengunjung']=true` → `header("location: ./pengunjung/")`
6. Jika tidak cocok, muncul alert "Username atau Password Salah".

`header("location: ...")` memerintahkan browser pindah halaman. Di sini boleh dipakai karena belum ada HTML yang tampil.

---

## Bagian 7. Alur 2: Kerangka halaman (`admin/index.php`) dan penentu halaman (`route.php`)

Setiap kali Anda membuka sesuatu di dalam `admin/`, yang pertama jalan adalah `admin/index.php`. Isinya berurutan:

1. `session_start()`
2. **Penjaga pintu**:
   ```php
   if(!isset($_SESSION['admin'])){ header("location: ../"); exit; }
   ```
   Siapa pun tanpa session admin dilempar ke login. `exit` menghentikan PHP agar sisa halaman tidak bocor.
3. `require_once '../config.php'` dan `'../fungsi.php'`, lalu `$db = new Database();`.
4. HTML kerangka: bagian atas (navbar), sidebar (menu), lalu di tengah:
   ```php
   <?php require_once "route.php"; ?>
   ```
5. Footer.

`route.php` membaca `?page=` dari URL dan memilih file isi:

```php
$p = isset($_GET['page']) ? $_GET['page'] : '';
switch ($p) {
  case 'pengunjung': require_once 'pengunjung.php'; break;
  ...
  default: require_once 'dashboard.php';
}
```

Jadi URL `admin/?page=pengunjung` → kerangka tetap, isi tengah diganti `pengunjung.php`. Itu sebabnya sidebar dan navbar tidak perlu ditulis ulang di tiap halaman. Pola ini disebut **routing sederhana**.

Pengunjung memakai pola sama di folder `pengunjung/`, dengan penjaga `$_SESSION['pengunjung']`.

---

## Bagian 8. Alur 3: Menampilkan daftar (Read) — `admin/pengunjung.php`

1. Ambil kata kunci pencarian: `$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';`. Pencarian memakai GET karena hanya membaca.
2. Jika kosong, ambil semua pengunjung dengan `$db->sql(...)`. Jika ada kata kunci, pakai `sqlp` dengan `LIKE ?` dan nilai `"%$cari%"`.
3. Query juga menghitung jumlah kunjungan tiap orang lewat subquery `(select count(*) from kunjungan k where k.id_user=u.id)`.
4. `foreach ($data as $d)` mengulang baris tabel HTML sebanyak datanya. `<?=h($d['nama']);?>` mencetak nilai.
5. Tombol Edit adalah link GET ke `?page=edit-pengunjung&id=...`. Tombol Hapus adalah form POST kecil.

`page_open("Data Pengunjung")` dan `page_close()` (di `fungsi.php`) mencetak pembungkus judul dan container supaya tiap halaman seragam.

---

## Bagian 9. Alur 4: Tambah dan Ubah (Create, Update) — `admin/form-pengunjung.php`

Satu file melayani dua mode.

1. Penentuan mode: `$edit = ($_GET['page']=='edit-pengunjung' && $id>0);`. Alamat `tambah-pengunjung` berarti tambah, `edit-pengunjung&id=5` berarti ubah.
2. Mode ubah: ambil data lama dengan `$db->get(...)` untuk mengisi form. Jika tidak ketemu, kembali ke daftar.
3. Saat form dikirim (`isset($_POST['csimpan'])`), jalankan **validasi** berurutan:
   - nama dan username tidak boleh kosong,
   - password minimal 6 karakter (saat tambah),
   - username tidak boleh kembar. Dicek dengan `sqlp("select id from users where user=? and id<>?", ...)`. Bagian `id<>?` agar saat mengubah diri sendiri tidak dianggap kembar.
4. Jika lolos validasi:
   - **Tambah**: `$db->insert("users", [...])` dengan password `md5()`.
   - **Ubah**: `$db->save("users", $set, ['id'=>$id])`. Password hanya diganti jika kolomnya diisi.
5. `flash("pesan")` menyimpan pesan di session, `pindah(...)` memindahkan ke daftar, dan di halaman berikutnya pesan tampil sebagai alert Bootstrap sekali saja lalu dihapus.
6. Jika gagal validasi, form tampil lagi dengan isian terakhir dan pesan error merah.

Kenapa `pindah()` bukan `header()`? Saat `form-pengunjung.php` dijalankan, `index.php` sudah mencetak HTML kerangka. `header()` setelah ada output akan error ("headers already sent"). Jadi `pindah()` mencetak sedikit JavaScript `window.location.href` sebagai gantinya.

---

## Bagian 10. Alur 5: Hapus (Delete) — `admin/delete-pengunjung.php`

1. Tombol Hapus ada di dalam `<form method="post">` dengan `onsubmit="return confirm(...)"`. Jika Anda menekan Batal di kotak konfirmasi, form tidak terkirim.
2. File hapus mengecek `$_SERVER['REQUEST_METHOD']=='POST'`. Dengan begitu membuka alamat hapus lewat URL biasa (GET) tidak menghapus apa pun.
3. `(int)$_POST['id']` memaksa id menjadi angka.
4. `$db->del("users", ['id'=>$id, 'role'=>'pengunjung'])`. Syarat `role` mencegah admin terhapus lewat akal-akalan.
5. Karena `ON DELETE CASCADE`, kunjungan orang itu ikut hilang.
6. `flash` + `pindah` kembali ke daftar.

---

## Bagian 11. Alur 6: Check-in (`pengunjung/dashboard.php`)

Inilah fitur inti aplikasi.

1. `$idu = (int)$_SESSION['id_user'];` siapa yang sedang login.
2. Saat tombol Check-in ditekan (`isset($_POST['ccheckin'])`):
   - Cek apakah hari ini sudah check-in:
     `select id from kunjungan where id_user=? and date(waktu_masuk)=?`
   - Jika sudah: pesan kuning "sudah check-in".
   - Jika belum: `$db->insert("kunjungan", ['id_user'=>$idu, 'waktu_masuk'=>date('Y-m-d H:i:s')])`.
3. `pindah("./")` agar halaman dimuat ulang. Tujuannya mencegah check-in ganda jika pengguna menekan refresh.
4. Tampilan: jika sudah check-in hari ini, tampil kotak hijau dengan jamnya. Jika belum, tampil tombol.
5. Dua kotak angka (kunjungan bulan ini dan total) dihitung lewat query.

Waktu diambil dari PHP (`date(...)`) dengan zona `Asia/Jakarta` yang diset di `index.php`, supaya jam konsisten dan tidak bergantung zona waktu MySQL.

---

## Bagian 12. Alur 7: Dashboard statistik (`admin/dashboard.php`)

Semua angka dihitung **saat halaman dibuka** lewat query. Inilah yang dimaksud "otomatis" (bukan real-time yang terus bergerak tanpa refresh).

| Angka | Cara hitung |
|---|---|
| Total pengunjung | `countWhere("users", ['role'=>'pengunjung'])` |
| Hari ini | `count(*)` dengan `date(waktu_masuk) = hari ini` |
| Bulan ini | `date_format(waktu_masuk,'%Y-%m') = bulan ini` |
| Jam tersibuk | `group by hour(waktu_masuk)`, ambil jam dengan jumlah terbesar |
| Grafik 7 hari | Satu query `group by date(waktu_masuk)`, lalu loop 7 hari ke belakang. Hari tanpa data bernilai 0 |

Grafik dibuat dari **progress bar Bootstrap**. Lebar batang = `nilai / nilai_terbesar * 100` persen. Tidak ada library grafik.

---

## Bagian 13. Keamanan: yang harus Anda pahami

### 13.1 SQL Injection
Jika input pengguna disambung langsung ke SQL, penyerang bisa menyisipkan perintah. Contoh: mengetik `' OR '1'='1` di kolom username.

Pertahanan:
- `sqlp` dan `insert` memakai `?` (prepared statement). Nilai tidak pernah dianggap perintah.
- Untuk `save`/`get`/`del` yang menyambung string: id dipaksa angka dengan `(int)`, teks dibersihkan dengan `q()` (`addslashes`).
- Aturan emas: **semua input pengguna yang berupa teks bebas lewatkan `sqlp`**.

### 13.2 XSS
Jika nama di database berisi `<script>...</script>` dan dicetak mentah, script itu jalan di browser orang lain. Pertahanan: semua nilai dicetak lewat `h()` (`htmlspecialchars`), yang mengubah `<` menjadi teks biasa.

### 13.3 Password
MD5 itu lemah dan sudah usang untuk produksi. Di tugas ini dosen mengikuti pola template. Jika ditanya: jawab bahwa idealnya memakai `password_hash()` dan `password_verify()` bawaan PHP.

### 13.4 Akses
Setiap folder peran punya penjaga session di `index.php`. Admin tidak bisa dibuka pengunjung, dan sebaliknya.

### 13.5 Rahasia di GitHub
`config.php` berisi password database dan masuk `.gitignore`. Yang diunggah `config.example.php`.

---

## Bagian 14. Bootstrap: bagian yang dipakai

Bootstrap adalah kumpulan class CSS siap pakai. Anda menulis nama class, bukan CSS.

| Class | Fungsi |
|---|---|
| `container-fluid`, `row`, `col-md-3` | **Grid** 12 kolom. `col-md-3` = 3 dari 12 kolom (seperempat lebar) di layar sedang ke atas, lalu menumpuk di HP |
| `card`, `card-header`, `card-body` | Kotak berbingkai |
| `table table-hover table-striped` | Tabel bergaris selang-seling, menyala saat di-hover |
| `form-control`, `form-select`, `form-label` | Input, dropdown, label |
| `btn btn-primary / success / danger / warning` | Tombol berwarna |
| `alert alert-success / danger / warning` | Kotak pesan |
| `progress`, `progress-bar` | Batang (dipakai sebagai grafik) |
| `d-flex`, `ms-2`, `mb-3` | Utilitas: susun menyamping, margin kiri, margin bawah |
| `table-responsive` | Tabel bisa digeser di layar kecil |

AdminLTE adalah template di atas Bootstrap yang menyediakan sidebar, navbar, dan `small-box` (kotak angka berwarna). JavaScript Bootstrap menangani alert yang bisa ditutup dan menu dropdown.

---

## Bagian 15. Jalur satu klik, dari awal sampai akhir

Contoh: admin menekan **Tambah** lalu menyimpan pengunjung baru.

1. Klik link `./?page=tambah-pengunjung` (GET).
2. `admin/index.php` jalan: cek session admin OK, buat `$db`, cetak kerangka.
3. `route.php` membaca `page=tambah-pengunjung` → memuat `form-pengunjung.php`.
4. Karena belum ada POST, hanya form kosong yang tampil.
5. Admin mengisi dan menekan Simpan (POST ke halaman yang sama).
6. `index.php` jalan lagi, `route.php` memuat file yang sama, kali ini `isset($_POST['csimpan'])` benar.
7. Validasi lolos → `$db->insert(...)` menjalankan INSERT di MySQL.
8. `flash("berhasil")` + `pindah("./?page=pengunjung")`.
9. Daftar tampil, data baru ada di tabel, alert hijau muncul sekali.

Jika Anda bisa menceritakan sembilan langkah ini tanpa melihat catatan, Anda sudah paham inti aplikasinya.

---

## Bagian 16. Latihan bertahap

Lakukan dengan menjalankan aplikasinya. Satu latihan, satu pemahaman.

1. **Lihat**: login admin, buka tiap menu, bandingkan dengan file-nya.
2. **Ganti teks**: ubah judul "Data Pengunjung" jadi "Anggota Gym" di `pengunjung.php` dan `route.php`/sidebar.
3. **Ganti warna**: ubah `btn-primary` jadi `btn-info`. Lihat efeknya.
4. **Tambah kolom**: tambah `no_induk` di tabel `users` (phpMyAdmin), lalu tampilkan di daftar dan form.
5. **Tambah syarat**: di check-in, tolak sebelum jam 06:00.
6. **Rusak sengaja**: hapus `h()` pada satu nama, simpan nama `<b>tebal</b>`, lihat hasilnya. Pulihkan lagi.
7. **Fitur baru kecil**: tambah halaman `profil` di folder pengunjung (file baru + satu `case` di `route.php` + satu menu di sidebar).

Latihan 7 membuktikan Anda paham pola route.

---

## Bagian 17. Pertanyaan yang mungkin ditanyakan dosen

**Apa bedanya `$_GET` dan `$_POST`?** Lihat 2.3.

**Kenapa pakai `sqlp` di login?** Agar input username tidak bisa disisipi SQL. Lihat 13.1.

**Bagaimana halaman admin dilindungi?** Session dicek di `admin/index.php`; tanpa session admin dialihkan ke login.

**Apa fungsi `route.php`?** Memilih file isi berdasarkan `?page=`, sehingga kerangka tidak diulang.

**Kenapa pakai `pindah()`, bukan `header()`?** HTML sudah tampil, `header()` akan error.

**Bagaimana mencegah check-in ganda?** Query cek per hari sebelum insert, plus redirect setelah POST.

**Apa itu foreign key dan CASCADE?** Lihat Bagian 4.

**Bagaimana statistik dihitung?** Query agregat (`count`, `group by`) saat halaman dibuka. Lihat Bagian 12.

**Apa kelemahan sistem ini?** MD5 lemah, tidak ada proteksi CSRF, tidak ada batas percobaan login, check-in bisa dilakukan dari mana saja (tidak diverifikasi lokasi). Menyebut kelemahan sendiri menunjukkan Anda paham.

---

## Bagian 18. Urutan belajar yang disarankan (sisa waktu pendek)

1. Baca Bagian 2, 3, 4 (konsep dan peta). Sekitar 1 jam.
2. Jalankan aplikasi, ikuti Bagian 15 sambil membuka file. Sekitar 1 jam.
3. Baca Bagian 5 sampai 12 satu per satu, buka file yang disebut. Sekitar 2 jam.
4. Latihan 2 sampai 5 di Bagian 16. Sekitar 2 jam.
5. Bagian 13 dan 17 sehari sebelum demo.

Kalau ada kode yang tidak jelas, salin potongannya ke chat dan tanyakan baris per baris.
