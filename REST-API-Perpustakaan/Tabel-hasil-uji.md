# Hasil pengujian REST API

Tanggal pengujian manual: 13 Desember 2026 (WITA). Hasil aktual berdasarkan tangkapan layar praktikum bukan hasil eksekusi ulang koleksi otomatis.

## Postman

| No. | Skenario | Hasil diharapkan | Hasil aktual | Kesimpulan |
|---|---|---|---|---|
|01|GET detail buku ID 1|200 dan data buku ID 1|200 OK; Dasar Pemrograman, Bayu, 2023 (40 ms)|Lulus|
|02|GET semua buku|200 dan daftar buku|200 OK; 3 buku (75 ms)|Lulus|
|03|GET semua anggota|200 dan daftar anggota|200 OK; Putra, Agus, Putri (48 ms)|Lulus|
|04|GET semua peminjaman|200 dan daftar peminjaman|200 OK; 3 peminjaman (40 ms)|Lulus|
|05|GET riwayat anggota ID 1|200 dan riwayat Putra|200 OK; 2 peminjaman, ID 1 dan 3 (10 ms)|Lulus|
|06|GET buku ID 999|404 dan pesan tidak ditemukan|404 Not Found; Data tidak ditemukan (22 ms)|Lulus|
|07|POST buku judul kosong|400 dan pesan validasi|400 Bad Request; judul wajib diisi (19 ms)|Lulus|
|08|POST buku tahun 25|422 dan pesan validasi tahun|422 Unprocessable Entity; Tahun harus 4 digit dan sesuai rentang YEAR MySQL (6 ms)|Lulus|
|09|GET tanpa API key|401 dan pesan autentikasi|401 Unauthorized; API key tidak valid (39 ms)|Lulus|
|10|PATCH tidak didukung|405 dan pesan metode|405 Method Not Allowed; Method tidak diizinkan (6 ms)|Lulus|
|11|POST tambah buku|201 dan ID buku baru|201 Created; id 4, Data dibuat (50 ms)|Lulus|
|12|PUT ubah buku ID 4|200 dan pesan berhasil|200 OK; Data diubah (13 ms)|Lulus|
|13|DELETE buku ID 4|200 dan pesan berhasil|200 OK; Data dihapus (30 ms)|Lulus|

Bukti tambahan: setelah POST, phpMyAdmin menunjukkan empat buku termasuk buku uji ID 4. Setelah DELETE, tabel kembali berisi tiga buku awal. Status 4xx merupakan hasil yang benar pada skenario negatif. ID buku baru dapat berubah apabila pengujian diulang.

## cURL

| Skenario | Hasil diharapkan | Hasil aktual |
|---|---|---|
|GET semua buku dengan API key|200 dan daftar buku JSON|200 OK; tiga buku (21:15:54 WITA)|
|GET buku ID 999 dengan API key|404 dan pesan error JSON|404 Not Found; Data tidak ditemukan (21:16:43 WITA)|
|GET semua buku tanpa API key|401 dan pesan error JSON|401 Unauthorized; API key tidak valid (21:17:02 WITA)|

[Bukti screenshot aktual tiga pengujian](bukti-pengujian/curl-3-skenario.png).

Kesimpulan: 13 skenario manual Postman serta tiga skenario ulang cURL memberikan respons sesuai harapan. Tidak semua operasi pada setiap resource telah diuji.
