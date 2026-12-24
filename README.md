# PRAKTIKUM 13 – PAGINATION DAN AJAX
## Aplikasi Manajemen Artikel (Lab12Artikel)
Nama: Alfi Iftihal Nurul Afiat
Nim: 312510041
Kelas: I251D

### 1. Tujuan
Praktikum ini bertujuan menerapkan fitur pagination dan pencarian artikel secara asynchronous menggunakan Fetch API pada aplikasi Manajemen Artikel (Lab12Artikel).

### 2. Teknologi yang Digunakan
- PHP
- MySQL dan MySQLi
- HTML
- CSS
- JavaScript
- Fetch API

Database yang digunakan adalah `db_lab12_artikel` dengan tabel `artikel`.

### 3. File yang Digunakan
- `api/artikel-list.php` : Endpoint untuk mengambil data artikel, pencarian, dan pagination.
- `module/artikel/index.php` : Halaman daftar artikel.
- `assets/js/artikel-list.js` : Mengatur pengambilan data menggunakan Fetch API, pencarian, dan pagination.
- `assets/css/style.css` : Mengatur tampilan pencarian dan tombol pagination.
- `class/Database.php` : Mengatur koneksi database menggunakan MySQLi.

### 4. Cara Kerja Pagination dan AJAX
Endpoint `artikel-list.php` menerima dua parameter, yaitu:
- `q` untuk mencari artikel berdasarkan judul atau isi.
- `page` untuk menentukan halaman yang ditampilkan.

Jumlah artikel yang ditampilkan dibatasi sebanyak 10 artikel per halaman. Data diurutkan berdasarkan `id_artikel` secara menurun.

JavaScript menggunakan Fetch API untuk mengambil data dari server tanpa memuat ulang seluruh halaman. Fitur pencarian menggunakan debounce sekitar 350 milidetik. Ketika kata kunci pencarian berubah, halaman otomatis kembali ke halaman pertama.

Data artikel ditampilkan menggunakan `textContent` agar isi artikel diperlakukan sebagai teks.

### 5. Hasil Implementasi
Hasil implementasi pada aplikasi:
- Daftar artikel berhasil ditampilkan melalui Fetch API.
- Jumlah artikel yang diuji sebanyak 11 artikel.
- Halaman pertama menampilkan 10 artikel.
- Halaman kedua menampilkan 1 artikel.
- Tombol Sebelumnya dan Berikutnya berfungsi.
- Pencarian berdasarkan judul dan isi artikel berhasil.
- Pencarian tanpa hasil menampilkan pesan artikel tidak ditemukan.
- Ketika kolom pencarian dikosongkan, seluruh daftar artikel kembali ditampilkan.
- Sistem dapat menangani kegagalan request API dengan menampilkan pesan kesalahan.

### 6. Hasil Pengujian AJAX

| Kode | Skenario Pengujian | Hasil | Status |
|---|---|---|---|
| AJ-01 | Menampilkan maksimal 10 artikel pada halaman pertama | 10 artikel tampil dari 11 artikel | PASS |
| AJ-02 | Berpindah ke halaman berikutnya | Halaman kedua menampilkan 1 artikel | PASS |
| AJ-03 | Kembali ke halaman sebelumnya | Kembali ke halaman pertama | PASS |
| AJ-04 | Pencarian dengan kata kunci yang sesuai | Pencarian "api" menghasilkan 3 artikel | PASS |
| AJ-05 | Pencarian dengan kata kunci yang tidak sesuai | Menampilkan 0 artikel dan pesan tidak ditemukan | PASS |
| AJ-06 | Mengubah pencarian saat berada di halaman terakhir | Halaman otomatis kembali ke halaman pertama | PASS |
| AJ-07 | Mengosongkan kolom pencarian | Seluruh artikel kembali ditampilkan | PASS |
| AJ-08 | Menguji kegagalan request API | HTTP 404 ditangani dan pesan kesalahan ditampilkan | PASS |

### 7. Dokumentasi Pengujian
Dokumentasi pengujian dilakukan melalui screenshot browser yang menunjukkan:
1. Respons JSON dari endpoint `artikel-list.php`.
2. Tampilan halaman daftar artikel.
3. Hasil pencarian artikel.
4. Hasil pencarian tanpa kecocokan.
5. Tampilan pagination halaman pertama.
6. Tampilan pagination halaman kedua.
7. Pengujian tombol Sebelumnya.
8. Pengujian pencarian dari halaman terakhir.
9. Pengujian kegagalan request dengan HTTP 404.
10. Respons API setelah URL dikembalikan ke kondisi normal.

### 8. Kesimpulan
Berdasarkan hasil implementasi dan pengujian, fitur pagination dan pencarian AJAX pada aplikasi Manajemen Artikel (Lab12Artikel) berhasil diterapkan. Sistem mampu menampilkan artikel maksimal 10 data per halaman, melakukan pencarian berdasarkan judul dan isi artikel, serta berpindah halaman tanpa memuat ulang seluruh halaman.

Seluruh delapan skenario pengujian AJAX, yaitu AJ-01 sampai AJ-08, memperoleh hasil PASS. Setelah pengujian kegagalan request, URL endpoint dikembalikan ke `artikel-list.php` dan API kembali memberikan respons berhasil.

**Status: Pagination dan AJAX berhasil diterapkan dan diuji.**
