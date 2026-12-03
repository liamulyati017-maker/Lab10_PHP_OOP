# Lab10Web — Praktikum 10: PHP OOP dan Framework Modular

**Nama:** _(Lia Mulyati)_  
**NIM:** _(312510167)_  
**Kelas:** _(I251D)_

## 1. Deskripsi Project
Aplikasi CRUD **artikel, kategori, dan user** berbasis PHP OOP dengan struktur modular:
class library (`Form`, `Database`), front controller (`index.php`), routing whitelist,
template bersama, dan URL rewrite lewat `.htaccess`.

## 2. Kebutuhan Perangkat
- XAMPP / Laragon (Apache dengan `mod_rewrite`, PHP 8.0+ dengan `mysqli` dan `mbstring`)
- MySQL / MariaDB
- Browser dan Visual Studio Code

## 3. Instalasi
1. Letakkan repository di `htdocs` (XAMPP) atau `www` (Laragon) dengan nama folder `Lab10Web`.
2. Jalankan Apache dan MySQL.
3. Impor `04_tugas_integrasi_modular/database.sql` lewat phpMyAdmin (tab **Import**). File ini sudah mencakup tabel untuk Latihan 3.
4. Buka halaman berikut:

| Bagian | Alamat (awalan `http://localhost/Lab10Web/`) |
|---|---|
| Latihan 1 | `01_latihan1_oop/mobil.php`, `mahasiswa.php`, `produk.php` |
| Latihan 2 | `02_latihan2_form/form_input.php` |
| Latihan 3 | `03_latihan3_database/test_koneksi.php`, `latihan_database.php`, `tambah_user.php` |
| Tugas integrasi | `04_tugas_integrasi_modular/` |

Jika nama folder diubah, sesuaikan `RewriteBase` pada `04_tugas_integrasi_modular/.htaccess`.

## 4. Konfigurasi Database
Atur `config.php` di folder `03_latihan3_database` dan `04_tugas_integrasi_modular` (bawaan: host `localhost`, user `root`, password kosong, database `latihan_oop`).

| Tabel | Kolom |
|---|---|
| `users` | id, nama, email (unik) |
| `kategori` | id, nama (unik) |
| `artikel` | id, judul, kategori_id (FK), status, tag, isi, dibuat |

## 5. Struktur Folder
```
Lab10Web/
├── 01_latihan1_oop/           # class Mobil, Mahasiswa, Produk
├── 02_latihan2_form/          # class Form, form input, penerima POST
│   ├── class/Form.php
│   ├── form_input.php
│   └── proses_form.php
├── 03_latihan3_database/      # class Database, integrasi Form + Database
│   ├── class/                 # Database.php, Form.php
│   ├── config.php
│   ├── database.sql
│   ├── test_koneksi.php
│   ├── latihan_database.php
│   └── tambah_user.php
├── 04_tugas_integrasi_modular/
│   ├── .htaccess
│   ├── config.php
│   ├── database.sql
│   ├── functions.php          # fungsi bantu (escape, redirect, token)
│   ├── index.php              # front controller + router
│   ├── assets/style.css
│   ├── class/                 # Database.php, Form.php
│   ├── module/                # artikel/, kategori/, user/
│   └── template/              # header, sidebar, footer
└── README.md
```

<img width="112" height="363" alt="image" src="https://github.com/user-attachments/assets/6a42fd37-9221-40c6-95a6-adb0d808cd3e" />

Setiap folder latihan juga berisi folder `screenshots/` dan dapat dijalankan sendiri.

## 6. Daftar Route
Awalan: `http://localhost/Lab10Web/04_tugas_integrasi_modular/`

| Route | Fungsi |
|---|---|
| `artikel/index` (default) | Daftar artikel |
| `artikel/tambah` | Tambah artikel |
| `artikel/ubah?id=N` | Ubah artikel |
| `artikel/hapus` (POST) | Hapus artikel |
| `kategori/index`, `tambah`, `ubah?id=N`, `hapus` | CRUD kategori |
| `user/index`, `tambah`, `ubah?id=N`, `hapus` | CRUD user |
| selain di atas | 404 |

## 7. Langkah Pengujian
| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `mobil.php`, `mahasiswa.php`, `produk.php` | Object menampilkan data masing-masing |
| 2 | Isi `form_input.php`, centang beberapa hobi | Semua nilai tampil, password disembunyikan |
| 3 | Buka `test_koneksi.php` | "Koneksi database berhasil." |
| 4 | Tambah, ubah, hapus artikel/kategori/user | Pesan berhasil dan tabel berubah |
| 5 | Simpan judul berisi spasi saja | Muncul pesan error, input lain tidak hilang |
| 6 | Input `Belajar "OOP" & O'Reilly <script>` | Tersimpan dan tampil sebagai teks biasa |
| 7 | Hapus kategori yang dipakai artikel | Ditolak dengan pesan |
| 8 | Buka `admin/rahasia` | Halaman 404 |

## 8. Screenshot

## Latihan 1
### Class Mobil
![Class Mobil](01_latihan1_oop/screenshots/01-class-mobil.png)
### Mahasiswa.PHP
<img width="449" height="318" alt="Screenshot 2026-12-02 181334" src="https://github.com/user-attachments/assets/dbf27fa3-ce7c-495f-b75d-44b467dff379" />

### Pengayaan Produk
<img width="268" height="197" alt="Screenshot 2026-12-02 181443" src="https://github.com/user-attachments/assets/7f3322fb-49af-4f63-85af-1d2130286615" />

## Latihan 2
### Class Form
![Class Form](02_latihan2_form/screenshots/02-class-form.png)
### Penggunaan Form
![Penggunaan Form](02_latihan2_form/screenshots/03-penggunaan-form.png)

## Latihan 3
### Koneksi Database
![Koneksi](03_latihan3_database/screenshots/04-koneksi.png)
<img width="350" height="171" alt="Screenshot 2026-12-02 181728" src="https://github.com/user-attachments/assets/4982339a-c1ec-4abe-99ec-756bd5c48fee" />

### Struktur Direktori
Lihat bagian 5.
### Template dan Routing
![Template](04_tugas_integrasi_modular/screenshots/05-template-routing.png)
![404](04_tugas_integrasi_modular/screenshots/06-routing-404.png)
### Pengujian CRUD
![Tambah](04_tugas_integrasi_modular/screenshots/07-crud-tambah.png)
![Form ubah](04_tugas_integrasi_modular/screenshots/08-form-ubah.png)
![Setelah ubah](04_tugas_integrasi_modular/screenshots/09-crud-ubah.png)
![Hapus](04_tugas_integrasi_modular/screenshots/10-crud-hapus.png)
### Latihan dan Pengayaan
![Latihan 1](01_latihan1_oop/screenshots/latihan1-mahasiswa.png)
![Latihan 3](03_latihan3_database/screenshots/latihan3-database.png)
![Produk](01_latihan1_oop/screenshots/pengayaan-produk.png)
![Validasi](04_tugas_integrasi_modular/screenshots/validasi-artikel.png)

## 9. Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| Redirect gagal jika HTML header sudah tercetak | Output modul ditampung dengan `ob_start()`, template dicetak sesudahnya |
| `required` pada checkbox mewajibkan semua kotak | Atribut tidak dipasang pada checkbox; bila wajib, dicek di server |
| Kategori yang dipakai artikel tidak bisa dihapus (foreign key) | Error ditangkap dan ditampilkan sebagai pesan |
| Link rusak jika nama folder berbeda | Link aplikasi dibentuk dari `BASE_URL` otomatis |
| File `.sql` bisa diunduh lewat browser | Akses ditolak lewat `.htaccess` |

## 10. Jawaban Pertanyaan Pemahaman
1. Jelaskan perbedaan class dan object dengan contoh. 
2. Apa fungsi constructor dan kapan __construct() dijalankan? 
3. Jelaskan perbedaan public, private, dan protected. 
4. Apa fungsi $this di dalam method class? 
5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka? 
6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form. 
7. Apa tanggung jawab class Database? 
8. Mengapa konfigurasi koneksi dipisahkan dari class Database? 
9. Apa perbedaan module dan template? 
10. Apa fungsi index.php sebagai front controller? 
11. Bagaimana .htaccess meneruskan URL ke index.php? 
12. Mengapa router perlu whitelist route? 
13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya? 
14. Jelaskan alur request browser hingga konten modul ditampilkan.
### Jawaban
1. **Class vs object.** Class adalah cetak biru; object adalah wujud nyata (instance) dari class. `Mobil` adalah class, `$mobilA = new Mobil()` adalah object.
2. **Constructor** mengisi nilai awal atau menyiapkan object. `__construct()` dijalankan otomatis saat object dibuat dengan `new`.
3. **public** dapat diakses dari mana saja; **private** hanya dari dalam class yang mendeklarasikannya; **protected** dari class itu dan turunannya.
4. **`$this`** menunjuk object yang sedang menjalankan method, misalnya `$this->warna`.
5. File class hanya berisi **deklarasi**. Tidak ada output sampai object dibuat dan method yang mencetak dipanggil.
6. `require_once` file Form → `new Form(action, teksTombol)` → `addField()` untuk tiap input → `displayForm()` mencetak HTML.
7. **Class Database** mengelola koneksi dan operasi data (baca, tambah, ubah, hapus).
8. Konfigurasi dipisahkan agar pengaturan server dapat diganti tanpa mengubah kode class, dan kredensial lebih mudah dijaga agar tidak ikut tersebar.
9. **Module** berisi logika dan konten suatu fitur; **template** berisi layout bersama (header, sidebar, footer).
10. **`index.php`** menjadi satu pintu masuk: memuat class, membaca URL, memilih route, dan membungkus hasil dengan template.
11. `.htaccess` memakai `mod_rewrite`: jika URL bukan file atau folder asli, request diteruskan ke `index.php/$1`, lalu path dibaca dari `PATH_INFO`.
12. **Whitelist route** memastikan hanya file yang terdaftar yang bisa dipanggil, sehingga URL tidak bisa dipakai memuat file sembarangan.
13. **SQL injection** terjadi ketika input digabungkan ke string SQL sehingga ikut dianggap perintah; data bisa dicuri, diubah, atau dihapus. Prepared statement mengirim perintah dan nilai secara terpisah, sehingga input diperlakukan sebagai data. Nama tabel/kolom tidak bisa dijadikan parameter, jadi harus dibatasi di kode.
14. Browser mengirim request → Apache menerapkan rewrite → `index.php` membaca `PATH_INFO` dan mencocokkan whitelist → modul dijalankan (memakai Form dan Database) → hasilnya dibungkus header, sidebar, footer → HTML dikirim ke browser.
