# REST API Sistem Perpustakaan

Latihan Web Service – Pertemuan 9 dan 10. PHP, PDO, MySQL/MariaDB, JSON, API key, Postman dan cURL.

## Instalasi
1. Jalankan Apache dan MySQL di XAMPP.
2. Buat database `db_perpustakaan` di phpMyAdmin, lalu impor `db_perpustakaan.sql` (gunakan database baru/kosong).
3. Salin folder `api` ke `C:\xampp\htdocs` tanpa menimpa proyek lain.
4. Pengaturan database berada di `api/config/Database.php`. Default untuk latihan: localhost, root, password kosong.
5. Base URL: `http://localhost/api`. Header autentikasi: `X-API-Key: abc123` (kunci contoh lokal, bukan kredensial produksi).

## Rancangan endpoint
| Resource | Metode | URL relatif terhadap base URL | Aksi |
|---|---|---|---|
| buku | GET | `/buku.php` | Melihat semua data buku |
| buku | GET | `/buku.php?id={id}` | Melihat detail data buku |
| buku | POST | `/buku.php` | Menambah data buku |
| buku | PUT | `/buku.php?id={id}` | Mengubah data buku |
| buku | DELETE | `/buku.php?id={id}` | Menghapus data buku |
| anggota | GET | `/anggota.php` | Melihat semua data anggota |
| anggota | GET | `/anggota.php?id={id}` | Melihat detail data anggota |
| anggota | POST | `/anggota.php` | Menambah data anggota |
| anggota | PUT | `/anggota.php?id={id}` | Mengubah data anggota |
| anggota | DELETE | `/anggota.php?id={id}` | Menghapus data anggota |
| peminjaman | GET | `/peminjaman.php` | Melihat semua data peminjaman |
| peminjaman | GET | `/peminjaman.php?id={id}` | Melihat detail data peminjaman |
| peminjaman | POST | `/peminjaman.php` | Menambah data peminjaman |
| peminjaman | PUT | `/peminjaman.php?id={id}` | Mengubah data peminjaman |
| peminjaman | DELETE | `/peminjaman.php?id={id}` | Menghapus data peminjaman |
| peminjaman | GET | `/peminjaman.php?anggota_id={id}` | Melihat riwayat peminjaman anggota tertentu |

## Pengujian
- Impor koleksi Postman yang disertakan, dengan variabel base_url dan api_key sesuai instalasi. Koleksi disusun ulang agar dapat mengulangi 13 skenario manual; skrip tes otomatis disertakan tetapi belum dijalankan ulang sebagai Collection Runner.
- Jalankan 01–13 secara berurutan. Request 11 membuat buku baru dan menyimpan ID dinamis; request 12 dan 13 menggunakan ID tersebut. Jangan mengubah/menghapus buku awal.
- Pengujian cURL: jalankan perintah di `uji-curl.ps1` atau jalankan skrip melalui PowerShell.
- Lihat [tabel hasil pengujian aktual](Tabel-hasil-uji.md) dan [bukti tiga skenario cURL](bukti-pengujian/curl-3-skenario.png).

