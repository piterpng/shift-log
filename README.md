# Shift Log

Aplikasi web untuk handover shift dan pencatatan kendala harian. Aplikasi berjalan dengan Laravel, Livewire, Tailwind CSS, MySQL, dan Docker Compose.

## Menjalankan secara lokal

### Prasyarat

- Docker Engine dengan Docker Compose v2
- Git (untuk mengambil repository)

PHP, Composer, dan Node.js tidak perlu dipasang di komputer host; layanan Docker menyediakan dependency tersebut.

### Setup pertama kali

Jalankan perintah dari direktori proyek:

```sh
cp .env.example .env
```

Buka `.env` dan isi `INITIAL_ADMIN_EMAIL` serta `INITIAL_ADMIN_PASSWORD`. Password ini digunakan untuk login admin awal. `INITIAL_ADMIN_NAME` boleh diubah; nilai awalnya `Administrator`. Jika email atau password kosong, seeder tidak akan membuat akun admin.

Bangun dan jalankan layanan:

```sh
docker compose up -d --build
```

Buat application key, lalu siapkan database dan data awal:

```sh
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

Buka aplikasi di [http://localhost:8080](http://localhost:8080) dan masuk dengan email serta password admin yang diatur pada `.env`.

Compose menjalankan layanan `app` (Laravel/PHP-FPM), `web` (Nginx), `db` (MySQL), dan `assets` (Vite). Dependency Composer dan Node dipasang oleh container saat startup. Port default host adalah `8080` untuk aplikasi, `5173` untuk Vite, dan `3307` untuk MySQL; sesuaikan variabel `APP_PORT`, `VITE_PORT`, atau `DB_FORWARD_PORT` di `.env` jika port tersebut sudah digunakan.

### Menjalankan kembali

Setelah setup pertama kali, jalankan:

```sh
docker compose up -d
```

### Perintah berguna

```sh
docker compose ps                 # status layanan
docker compose logs -f app web db # ikuti log aplikasi, Nginx, dan database
docker compose exec app php artisan migrate
docker compose down               # hentikan container; data database tetap tersimpan
```

Data MySQL disimpan dalam Docker volume bernama `mysql_data` dan tetap ada setelah `docker compose down`. Untuk menghapus volume dan seluruh data lokal secara permanen:

```sh
docker compose down -v
```

## Konfigurasi

Konfigurasi lokal disimpan dalam `.env`, yang tidak dilacak Git. `.env.example` berisi nilai awal development. Compose mengatur host database internal ke `db`; gunakan nilai itu untuk koneksi aplikasi di dalam container. Kredensial di contoh hanya untuk development lokal dan harus diganti sebelum lingkungan dipakai bersama atau dipublikasikan.

Zona waktu aplikasi adalah `Asia/Jakarta`. Untuk kebutuhan development, Vite dijalankan dalam mode hot reload pada port `5173`.

## Pemecahan masalah

- **Aplikasi tidak dapat terhubung ke database:** tunggu sampai container `db` sehat dengan `docker compose ps`, lalu cek `docker compose logs db`.
- **Halaman meminta application key:** jalankan `docker compose exec app php artisan key:generate`.
- **Port host sudah digunakan:** ubah nilai port terkait di `.env`, lalu jalankan ulang `docker compose up -d`.
- **Mengubah dependency Composer atau npm:** jalankan ulang `docker compose up -d --build` agar container memperbarui dependency.

## Status

Petunjuk ini mencakup setup dan penggunaan development lokal. Deployment production belum dikonfigurasi.
