# Setup Railway — Shift Log

Deployment memakai Railway Infrastructure as Code (IaC) di `.railway/railway.ts`. File ini mendefinisikan service aplikasi dari repository `piterpng/shift-log` branch `railway`, service MySQL 8.4, variable koneksi, migration/seeder pre-deploy, dan healthcheck `/up`. Image production terpisah dari Docker development.

## Prasyarat akun

1. Buat project bernama **Shift Log** dan environment di Railway.
2. Buat **Shared Variables** pada environment untuk `APP_KEY`, `INITIAL_ADMIN_EMAIL`, dan `INITIAL_ADMIN_PASSWORD`. Buat `APP_KEY` dengan `docker compose exec app php artisan key:generate --show`, lalu simpan nilainya di Railway, bukan di repository. Buat password Admin awal yang kuat dan simpan di password manager.
3. Push perubahan setup ini ke branch `railway` di GitHub sebelum membuat service agar Railway mengambil Dockerfile dan file IaC yang baru.
4. Railway CLI dan npm package `railway` diperlukan untuk membaca/menerapkan file IaC. Pasang [Railway CLI](https://docs.railway.com/cli), lalu jalankan `npm install` dan login ke Railway. Jalankan dari root repository:

   ```sh
   railway login
   railway link
   railway config plan
   railway config apply
   ```

   Tinjau rencana sebelum `apply`; konfigurasi akan membuat service MySQL dan aplikasi. CLI IaC mengevaluasi konfigurasi dan menampilkan perubahan sebelum menerapkannya.

## Setelah service dibuat

1. Pada service **Shift Log**, pasang Railway Volume dengan mount path `/data`. Aplikasi menyimpan foto privat di `/data/private`; pasang volume sebelum pengguna mulai mengunggah foto.
2. Generate domain publik Railway untuk service aplikasi, lalu set service variable `APP_URL` ke URL HTTPS yang dihasilkan. `APP_URL` dipertahankan oleh IaC saat konfigurasi diterapkan ulang.
3. Pastikan Shared Variables tersedia pada environment sebelum deploy pertama. GitHub source akan membangun `Dockerfile.railway` dan menjalankan pre-deploy migration/seeder.
4. Setelah deploy aktif, pastikan healthcheck `/up` berhasil dan login menggunakan akun Admin awal.
5. Aktifkan backup database dari pengaturan service MySQL.

Foto membutuhkan volume persisten selain database. Domain, Shared Variables, volume, dan backup harus dibuat pada akun Railway; semuanya tidak disimpan sebagai nilai rahasia di repository.
