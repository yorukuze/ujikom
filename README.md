1. Jalankan cache clear di folder baru (opsional, disarankan):
cd C:\laragon\www\toko_fabian
php artisan optimize:clear
(Menghapus cache view/config jika ada path lama yang tersimpan.)
2. Database MySQL (db_toko) — tergantung pakai MySQL mana:
- Tetap pakai MySQL XAMPP (yang sekarang sudah jalan): langsung jalan, tidak perlu migrate ulang karena .env sudah mengarah ke 127.0.0.1:3306 (db_toko).
- Pindah ke MySQL Laragon:
1. Matikan MySQL XAMPP dulu (biar tidak bentrok port 3306).
2. Nyalakan MySQL di Laragon.
3. Buat database db_toko di phpMyAdmin / HeidiSQL / terminal Laragon, lalu jalankan:
php artisan migrate
3. Cara membukanya:
- Pakai php artisan serve --port=8001 (atau php artisan serve jika server website-citra di port 8000 sudah dimatikan).
- Atau kalau mau pakai domain otomatis Laragon (http://toko_fabian.test), cukup Stop → Start All di aplikasi Laragon agar vhost-nya terbaca.

Jika nanti pindah ke MySQL Laragon atau ke PC lain, ada 2 cara:
1. Cara standar Laravel (tanpa file .sql — sesuai Soal #2 & #3):
Buat database kosong bernama db_toko di MySQL tujuan, lalu jalankan di folder project:
php artisan migrate
(Tabel terbentuk otomatis, data produk mulai kosong lagi.)
2. Jika ingin membawa data produk yang sudah ada (pakai file .sql):
- Export dari MySQL XAMPP:
C:\xampp\mysql\bin\mysqldump.exe -u root db_toko > db_toko.sql
- Import ke MySQL tujuan (setelah buat database db_toko):
mysql -u root db_toko < db_toko.sql
(Atau lewat menu Export / Import di phpMyAdmin / HeidiSQL.)