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

================================================================

APP_NAME="Aplikasi Toko"
APP_ENV=local
APP_KEY=base64:Nn5mhk3ZjQTFvU89fsw5Vpo1ZNQZMWZtYleRTMoFIKI=
APP_DEBUG=true
APP_URL=http://localhost

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

APP_MAINTENANCE_DRIVER=file
# APP_MAINTENANCE_STORE=database

PHP_CLI_SERVER_WORKERS=4

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_toko
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
# CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_SCHEME=null
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

===============================================

Clear-History
Clear-Content (Get-PSReadLineOption).HistorySavePath
