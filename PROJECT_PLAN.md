# Project Plan — Aplikasi Handover Shift & Log Kendala Harian

Dokumen ini adalah sumber utama spesifikasi, rancangan teknis awal, status proyek, dan rencana pengerjaan. Spesifikasi fungsional pada bagian 2 mengikuti kebutuhan yang telah ditetapkan pengguna dan tidak boleh dikurangi tanpa alasan serta persetujuan pengguna. Semua keputusan yang belum diketahui ditandai **BELUM DITENTUKAN**.

## 1. Deskripsi dan tujuan

Aplikasi web **Handover Shift & Log Kendala Harian** membantu tim mencatat informasi operasional, melakukan serah terima antarshift, serta memantau kendala dan tindak lanjut dalam satu tempat. Aplikasi diharapkan memudahkan kesinambungan pekerjaan antarshift, pencarian riwayat, penetapan penanggung jawab, dan pemantauan penyelesaian kendala.

## 2. Spesifikasi fungsional yang ditetapkan

### 2.1 Dashboard

- Menampilkan total kendala hari ini.
- Menampilkan jumlah kendala berdasarkan status.
- Menampilkan aktivitas handover terbaru.
- Menampilkan kendala yang membutuhkan tindak lanjut.

### 2.2 Handover Shift

- Membuat catatan serah terima antarshift.
- Memilih shift asal dan shift tujuan.
- Mencatat pekerjaan yang sudah dilakukan.
- Mencatat pekerjaan yang belum selesai.
- Menghubungkan beberapa kendala yang masih dalam proses ke catatan handover.
- Melihat riwayat handover.

### 2.3 Log Kendala

- Membuat, melihat, mengubah, dan menghapus catatan kendala.
- Menyimpan judul dan deskripsi kendala.
- Menentukan kategori dan tingkat prioritas.
- Mencatat tanggal dan waktu kejadian.
- Mencatat pelapor kendala.
- Menambahkan dan melihat maksimal lima foto per kendala (JPEG, PNG, WebP; maksimal 5 MB per foto) melalui penyimpanan privat yang hanya dapat diakses pengguna terautentikasi.
- Membatalkan foto yang baru dipilih, mengganti atau menghapus foto tersimpan saat edit, melihat kendala yang diarsipkan, dan memulihkan kendala arsip oleh Admin.

### 2.4 Monitoring Progres

- Mengelola status kendala: **Open**, **In Progress**, **Resolved**.
- Menentukan penanggung jawab.
- Menambahkan catatan tindak lanjut.
- Menyimpan riwayat perubahan status dan progres.

### 2.5 Riwayat dan Filter

- Filter berdasarkan tanggal.
- Filter berdasarkan shift.
- Filter berdasarkan status.
- Filter berdasarkan prioritas.
- Pencarian berdasarkan judul kendala.

### 2.6 Manajemen Pengguna

- Login dan logout.
- Mengelola data pengguna.
- Role **Admin** dan **Staff**.
- Mengatur hak akses berdasarkan role.

## 3. Tech stack dan batas arsitektur

- Backend: Laravel.
- Frontend: Laravel Blade + Livewire.
- Styling: Tailwind CSS.
- Database: MySQL.
- Containerization: Docker + Docker Compose.
- Version control: Git & GitHub.
- Bentuk aplikasi: satu project Laravel dengan arsitektur monolitik. Tidak ada project frontend terpisah.
- Gunakan Docker untuk kebutuhan development agar environment konsisten dan tidak bergantung pada instalasi dependency langsung di sistem operasi.
- Compose minimal mengatur Laravel Application (PHP), Web Server (Nginx), dan MySQL.
- Konfigurasi mendukung development lokal, persistent database memakai Docker Volume, serta konfigurasi environment melalui `.env`.
- Pendekatan harus sederhana, modular, mudah dipelihara, mengikuti praktik Laravel, dan tidak menambahkan teknologi/package yang tidak diperlukan.
- Konfigurasi development dan production dipisahkan bila diperlukan; hindari konfigurasi yang hanya bekerja pada satu komputer.

## 4. Rancangan arsitektur awal

### 4.1 Komponen dan tanggung jawab

- **Browser pengguna**: mengakses UI server-rendered, mengirim form dan interaksi Livewire.
- **Nginx**: menerima HTTP, melayani aset publik, meneruskan request PHP ke PHP-FPM pada container aplikasi.
- **Laravel/PHP-FPM**: routing, autentikasi, validasi, authorization, logika aplikasi, Blade, dan endpoint Livewire. Monolit tunggal.
- **Livewire**: menangani interaksi dinamis melalui request HTTP ke Laravel; tidak menjadi aplikasi frontend terpisah.
- **MySQL**: menyimpan pengguna, shift, kendala, handover, dan riwayat progres.
- **Docker Compose**: mengorkestrasi layanan development, network internal, konfigurasi environment, dan volume database.

### 4.2 Diagram arsitektur

```mermaid
flowchart LR
    U[Browser pengguna] -->|HTTP / interaksi Livewire| N[Nginx]
    N -->|FastCGI| A[Laravel monolitik / PHP-FPM + Blade + Livewire]
    A -->|koneksi MySQL pada network internal| D[(MySQL)]
    C[Docker Compose] -. mengelola .-> N
    C -. mengelola .-> A
    C -. mengelola .-> D
    V[(Docker Volume persisten)] --- D
```

### 4.3 Alur komunikasi

1. Pengguna mengirim request halaman/form dari browser ke Nginx.
2. Nginx melayani file publik bila sesuai; request aplikasi diteruskan ke PHP-FPM Laravel.
3. Laravel menjalankan route, autentikasi, validasi, authorization, dan logika aplikasi, lalu merender Blade.
4. Interaksi Livewire mengirim request HTTP ke Laravel dan memperbarui bagian UI tanpa aplikasi frontend terpisah.
5. Laravel membaca/menulis data melalui koneksi internal ke MySQL.
6. Data MySQL berada pada Docker Volume agar tetap tersedia ketika container dihentikan atau dibuat ulang.

### 4.4 Konfigurasi environment

- Nilai lokal disediakan melalui `.env`; file rahasia lokal tidak dimasukkan ke version control.
- Repository menyediakan `.env.example` tanpa credential rahasia. Parameter database Laravel harus konsisten dengan kredensial/service MySQL di Compose.
- **BELUM DITENTUKAN**: daftar variabel final, nilai default development, secret aplikasi, kebijakan `.env` untuk deployment, dan strategi secret production.
- Jangan menaruh credential tetap di image atau source code. Compose mengambil konfigurasi dari environment/file environment yang sesuai.

## 5. Rancangan database awal

Desain ini mencakup kebutuhan yang telah ditentukan. Nama field dan beberapa kebijakan bisnis adalah usulan rancangan dan belum menjadi keputusan final; detail yang belum ditetapkan ditandai demikian. Persetujuan mulai implementasi telah diberikan, tetapi tetap dilaksanakan bertahap.

### 5.1 Entitas/tabel

#### `users`

- `id` — primary key.
- `name`, `email` (unik), `password`, `role` (`admin`/`staff`), `is_active`, timestamps.
- Akun dibuat oleh Admin; pendaftaran publik dimatikan. Pengguna dinonaktifkan alih-alih dihapus agar relasi historis tetap utuh.
- Harus selalu ada setidaknya satu Admin aktif. Akun awal dibuat dari environment melalui seeder; tanpa nilai password awal tidak ada credential default.

#### `shifts`

- `id` — primary key.
- `name`, `code`, `starts_at`, `ends_at`, `is_active`.
- timestamps.
- Seed awal: Pagi (07:00–15:00), Sore (15:00–23:00), Malam (23:00–07:00) pada zona waktu Asia/Jakarta. Shift dikelola sebagai katalog awal yang tidak dihapus; jadwal tidak mendefinisikan roster pengguna.

#### `categories`

- `id` — primary key.
- `name`, `slug`, `is_active`.
- timestamps.
- Kategori seed tetap: Perangkat, Jaringan, Sistem/Aplikasi, Proses Operasional, Keselamatan, Lainnya. Katalog tidak dapat dihapus dari UI agar laporan lama tetap konsisten.

#### `issues`

- `id` — primary key.
- `title`, `description`.
- `category_id` — foreign key ke `categories.id`.
- `priority` — `low`, `medium`, `high`, atau `critical` (label UI: Rendah, Sedang, Tinggi, Kritis).
- `status` — `open`, `in_progress`, `resolved`.
- `occurred_at` — tanggal/waktu kejadian.
- `reporter_id` — foreign key ke `users.id` sebagai pelapor.
- `assignee_id` — foreign key nullable ke `users.id` sebagai penanggung jawab.
- `shift_id` — foreign key wajib ke `shifts.id`; pelapor diisi dari pengguna login, waktu kejadian default ke waktu sekarang di Asia/Jakarta.
- timestamps dan `deleted_at` untuk penghapusan lunak oleh Admin; Staff tidak menghapus atau mengubah detail inti setelah kendala dibuat.

#### `handovers`

- `id` — primary key.
- `from_shift_id`, `to_shift_id` — foreign key ke `shifts.id`.
- `performed_work` — pekerjaan yang sudah dilakukan.
- `unfinished_work` — pekerjaan yang belum selesai.
- `created_by` — foreign key ke `users.id`.
- `handed_over_at` — waktu serah terima.
- timestamps.
- waktu default ke waktu sekarang di Asia/Jakarta; shift asal dan tujuan harus berbeda. Handover bersifat append-only, tanpa mekanisme tanda terima.

#### `handover_issue` (tabel pivot)

- `handover_id` — foreign key ke `handovers.id`.
- `issue_id` — foreign key ke `issues.id`.
- Primary key komposit (`handover_id`, `issue_id`) untuk mencegah tautan ganda.
- Hanya kendala yang belum Resolved yang dapat ditautkan. Tautan tidak diubah setelah handover dibuat.

#### `issue_updates`

- `id` — primary key.
- `issue_id` — foreign key ke `issues.id`.
- `user_id` — foreign key ke `users.id` sebagai pencatat.
- `status` — status saat catatan dibuat (`open`, `in_progress`, `resolved`), menjadi snapshot status setelah progres.
- `note` — catatan tindak lanjut wajib; status awal otomatis tercatat saat issue dibuat.
- timestamps; histori append-only tanpa edit/hapus.

### 5.2 Primary key, foreign key, dan relasi

- Seluruh tabel utama memakai `id` sebagai primary key, kecuali pilihan composite key pada pivot.
- `categories` 1 — banyak `issues`.
- `users` 1 — banyak `issues` sebagai reporter; `users` 1 — banyak `issues` sebagai assignee (nullable).
- `shifts` 1 — banyak `issues`; setiap kendala wajib memiliki shift.
- `users` 1 — banyak `handovers` sebagai pembuat.
- `shifts` 1 — banyak `handovers` sebagai shift asal; dan 1 — banyak sebagai shift tujuan.
- `handovers` banyak — banyak `issues` melalui `handover_issue`.
- `issues` 1 — banyak `issue_updates`; `users` 1 — banyak `issue_updates` sebagai pencatat.
- Terapkan index pada foreign key dan kolom yang mendukung filter/pencarian (misalnya `occurred_at`, `status`, `priority`, dan judul sesuai strategi pencarian). Detail index ditetapkan saat implementasi setelah versi/database dan pola query dipastikan.
- Foreign key ke user/kategori/shift memakai restrict untuk mempertahankan histori. Issue memakai soft delete. Handover dan issue update tidak dapat dihapus dari aplikasi; relasi pivot hanya hilang bila parent dihapus secara fisik melalui maintenance.

### 5.3 ERD

```mermaid
erDiagram
    USERS ||--o{ ISSUES : reports
    USERS o|--o{ ISSUES : assigned_to
    CATEGORIES ||--o{ ISSUES : categorizes
    SHIFTS ||--o{ ISSUES : relates_to
    USERS ||--o{ HANDOVERS : creates
    SHIFTS ||--o{ HANDOVERS : from_shift
    SHIFTS ||--o{ HANDOVERS : to_shift
    HANDOVERS ||--o{ HANDOVER_ISSUE : includes
    ISSUES ||--o{ HANDOVER_ISSUE : linked_to
    ISSUES ||--o{ ISSUE_UPDATES : has_history
    USERS ||--o{ ISSUE_UPDATES : records

    USERS {
      bigint id PK
      string name
      string email UK
      string role
      boolean is_active
    }
    SHIFTS {
      bigint id PK
      string name
      string code
      time starts_at
      time ends_at
      boolean is_active
    }
    CATEGORIES {
      bigint id PK
      string name
      string slug
      boolean is_active
    }
    ISSUES {
      bigint id PK
      string title
      text description
      bigint category_id FK
      string priority
      string status
      datetime occurred_at
      bigint reporter_id FK
      bigint assignee_id FK
      bigint shift_id FK
      datetime deleted_at
    }
    HANDOVERS {
      bigint id PK
      bigint from_shift_id FK
      bigint to_shift_id FK
      text performed_work
      text unfinished_work
      bigint created_by FK
      datetime handed_over_at
    }
    HANDOVER_ISSUE {
      bigint handover_id PK, FK
      bigint issue_id PK, FK
    }
    ISSUE_UPDATES {
      bigint id PK
      bigint issue_id FK
      bigint user_id FK
      string status
      text note
    }
```

### 5.4 Alasan desain

- Entitas kategori dan shift dipisah agar metadata tidak diduplikasi dan dapat digunakan untuk filter serta referensi.
- Relasi many-to-many handover-kendala diperlukan karena satu handover dapat memuat beberapa kendala dan satu kendala dapat muncul pada riwayat beberapa handover.
- `issue_updates` menyimpan catatan progres dan status dari waktu ke waktu, sementara `issues.status` menyajikan status terkini secara efisien.
- Reporter, assignee, pembuat handover, dan pencatat update merujuk pada `users`, sehingga akuntabilitas tercatat.
- Daftar status dan prioritas tetap dibatasi oleh enum aplikasi. Shift/kategori berasal dari seed; riwayat dipertahankan dengan akun nonaktif dan soft delete kendala.

## 6. Rancangan struktur project Laravel

Struktur target dan implementasi aktual kini berdekatan; komponen domain berikut sudah dibuat di repository.

```text
.
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Controller tipis bila route HTTP memerlukannya
│   │   ├── Middleware/           # Middleware aplikasi/role bila diperlukan
│   │   └── Requests/             # Validasi request non-Livewire bila diperlukan
│   ├── Livewire/
│   │   ├── Dashboard/            # Komponen dashboard
│   │   ├── Issues/               # Daftar, form, detail, progres kendala
│   │   ├── Handovers/            # Form dan riwayat handover
│   │   └── Users/                # Pengelolaan pengguna
│   ├── Models/                   # User, Shift, Category, Issue, Handover, IssueUpdate
│   ├── Policies/                 # Authorization per model
│   └── Services/                 # Logika lintas model hanya jika memang diperlukan
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── docker/
│   └── nginx/                    # Konfigurasi virtual host Nginx
├── public/
├── resources/views/
│   ├── components/               # Komponen Blade bersama
│   ├── layouts/                  # Layout aplikasi/auth
│   ├── livewire/                 # View pasangan komponen Livewire
│   └── pages/                    # Halaman Blade bila diperlukan
├── routes/                       # web.php, console.php sesuai kebutuhan Laravel
├── tests/                        # Feature/unit tests (rencana)
├── Dockerfile
├── docker-compose.yml
├── .env.example
└── PROJECT_PLAN.md
```

### 6.1 Pembagian tanggung jawab

- **Model**: relasi Eloquent, casts, dan aturan data yang melekat pada entitas.
- **Controller**: tipis, untuk endpoint konvensional yang tidak ditangani komponen Livewire.
- **Livewire Component**: state dan aksi UI interaktif, validasi yang dekat dengan interaksi, pemanggilan policy/service.
- **Service**: hanya untuk alur aplikasi yang digunakan ulang atau logika lintas entitas; jangan membuat lapisan service tanpa kebutuhan.
- **View Blade**: markup/layout; view Livewire berpasangan dengan komponennya; Tailwind untuk styling.
- **Policy**: aturan akses per resource. Middleware `auth` melindungi area login; role/policy membatasi aksi Admin dan Staff.
- **Migration**: satu perubahan skema per migration dengan foreign key/index yang sesuai.
- **Seeder**: data awal yang memang disetujui, misalnya role/kategori/shift bila katalog awal telah ditentukan; jangan menanam credential produksi.
- Matriks kemampuan Admin/Staff mengikuti keputusan bagian 11. Autentikasi memakai starter kit Livewire resmi Laravel, Laravel Fortify, middleware akun aktif, dan policy.

### 6.2 Standar penamaan

- Tabel database: snake_case, plural (`issues`, `issue_updates`); pivot menggunakan nama relasi yang konsisten.
- Kolom database: snake_case; foreign key `{entity}_id`.
- Model/class PHP: StudlyCase singular (`Issue`, `IssueUpdate`); namespace mengikuti direktori.
- Controller: `{Entity}Controller`; Livewire component: nama domain yang jelas, misalnya `Issues/IssueIndex`.
- Method PHP: camelCase; migration mengikuti format timestamp Laravel dan deskripsi perubahan.
- View: Blade `.blade.php`, direktori snake/lowercase yang konsisten.
- Route memakai nama resource Laravel (mis. `issues.index`, `handovers.index`); branch awal `main`. Remote GitHub dan aturan commit **BELUM DITENTUKAN**.

## 7. Rancangan Docker environment (konseptual)

Dockerfile, Compose, dan konfigurasi Nginx telah dibuat dan diverifikasi melalui build/startup container.

### 7.1 Kompatibilitas versi

- PHP: **8.4**, dipilih dan disetujui pengguna; runtime memakai image `php:8.4-fpm-bookworm`.
- Laravel: **13.x**, dipilih dan disetujui pengguna; scaffold saat ini menggunakan `laravel/framework` 13.45.0.
- MySQL: **8.4 LTS**, dipilih dan disetujui pengguna; Compose memakai image `mysql:8.4`.
- Nginx: image resmi `nginx:1-alpine` untuk development.
- Node: image `node:24-alpine` untuk menjalankan Vite/Tailwind dalam container `assets`.
- Autentikasi: starter kit Livewire resmi Laravel, disetujui pengguna; scaffold menggunakan Livewire 4 dan Laravel Fortify.

### 7.2 Komponen konfigurasi

- **Dockerfile aplikasi**: image PHP-FPM; memasang ekstensi PHP yang diperlukan Laravel/MySQL; menyalin source dan dependency di dalam image. Dependency development dijalankan melalui container, bukan diwajibkan pada host.
- **Nginx**: document root ke `public/`; aturan fallback Laravel ke `index.php`; meneruskan PHP ke service aplikasi melalui FastCGI.
- **Compose services**: `app` (PHP/Laravel), `web` (Nginx), `db` (MySQL), dan `assets` (Node/Vite untuk hot reload Tailwind/Livewire pada development). Tiga service utama tetap app, web, dan db.
- **Volume**: volume bernama untuk data MySQL, vendor Composer, storage Laravel, cache bootstrap, dan `node_modules`; source code di-bind mount untuk workflow development lokal. Volume `app_vendor` dibagikan read-only ke service assets agar Vite dapat me-resolve stylesheet Flux dan menunggu autoloader Composer tersedia.
- **Network**: network Compose internal untuk komunikasi `web`–`app`–`db`; aplikasi mengakses MySQL dengan nama service, bukan `localhost`.
- **Environment**: parameter dibaca dari `.env`/`.env.example`; `DB_HOST` mengarah ke nama service database. Credential development tetap dapat diganti lokal dan tidak disimpan sebagai secret repository. Service Vite bind ke `0.0.0.0` di container, tetapi `server.origin` harus menunjuk ke alamat browser `http://localhost:5173`, bukan alamat bind container.
- **Port development**: HTTP `8080`, Vite `5173`, dan MySQL `3307` pada host; nilai dapat diubah melalui `.env`.
- **Production Railway**: aplikasi pada project `noble-contentment`, environment `production`, service `Shift Log`, dan database MySQL sudah dibuat melalui IaC. Service mengambil kode dari branch `railway`, memakai Dockerfile production, domain `https://shift-log-production-7febe140.up.railway.app`, healthcheck `/up` dan halaman `/login` berhasil (HTTP 200), URL aset CSS/JS menggunakan HTTPS dan merespons HTTP 200, migration/seeder pre-deploy berjalan, dan volume foto `/data` sebesar 500 MB terpasang. Login Admin berhasil mengarah ke `/dashboard`; password bootstrap sudah dihapus dari variable Railway. Status backup database belum diverifikasi. Suite test tidak dijalankan.

### 7.3 Perintah operasional yang direncanakan

Perintah operasional development:

```sh
docker compose up -d --build       # bangun dan jalankan development
docker compose ps                 # lihat status layanan
docker compose logs -f app web db  # ikuti log layanan
cp .env.example .env              # buat konfigurasi lokal; isi APP_KEY sebelum digunakan
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose down               # hentikan dan hapus container/network
docker compose down -v             # hapus juga volume; data database akan terhapus
```

## 8. Tahapan pengerjaan yang disepakati

Kerjakan berurutan dan pastikan tahap sebelumnya berjalan baik sebelum lanjut:

1. Inisialisasi project dan Docker.
2. Konfigurasi database.
3. Authentication dan authorization.
4. Manajemen pengguna.
5. Modul log kendala.
6. Modul handover shift.
7. Monitoring progres dan riwayat tindak lanjut.
8. Dashboard.
9. Filter dan pencarian.
10. Testing dan deployment.

Tahap verifikasi lokal dilakukan pada akhir tiap tahap melalui status container, route, dan akses halaman autentikasi. Suite pengujian otomatis belum dijalankan. Strategi deployment dan target hosting **BELUM DITENTUKAN** karena lingkungan target belum disediakan.

## 9. Aturan dan batasan implementasi

- Jangan mulai coding atau implementasi sebelum persetujuan eksplisit atas rancangan diberikan pengguna.
- Sebelum persetujuan: hanya pekerjaan perancangan/dokumentasi yang diminta; jangan mengubah kode/konfigurasi, install dependency, menjalankan Composer/NPM inisialisasi, membuat Dockerfile/Compose, migration/source code, atau menjalankan Docker.
- Setelah persetujuan, implementasikan bertahap sesuai bagian 8; jangan melompat dan verifikasi kondisi tahap sebelum maju.
- Jangan mengurangi/mengubah ruang lingkup fitur yang ditetapkan. Bila ada konflik atau keputusan produk yang berdampak, jelaskan dan minta persetujuan.
- Jangan mengulang setup yang sudah selesai; periksa kondisi aktual repository/container sebelum tindakan.
- Gunakan monolit Laravel, Blade + Livewire, Tailwind, MySQL, dan Docker sesuai stack. Hindari frontend terpisah, package atau teknologi tambahan yang tidak diperlukan.
- Jangan menganggap detail berstatus **BELUM DITENTUKAN** sebagai keputusan. Perbarui dokumentasi saat keputusan disepakati.
- Rahasia tidak dimasukkan ke Git. Gunakan `.env` lokal dan `.env.example` tanpa nilai rahasia.
- Keputusan operasional yang berpotensi menghapus data (misalnya menghapus volume) harus dinyatakan dengan jelas sebelum tindakan.

## 10. Kondisi proyek saat dokumentasi ini dibuat

Pemeriksaan aktual dilakukan pada **2026-12-07** di `/home/piter/uvers/shift-log`.

| Area | Status | Bukti/keterangan |
|---|---|---|
| Repository Git | **Sebagian** | Repository lokal diinisialisasi dengan branch `main`; belum ada commit atau remote GitHub. Remote URL belum diketahui. |
| Scaffold Laravel 13 | **Selesai** | Scaffold dibuat dengan installer resmi dan starter kit Livewire; framework 13.45.0, Livewire 4, Fortify, dan dependency tersedia melalui container. |
| Dokumentasi `AGENTS.md` | **Selesai** | Pedoman permanen dibuat pada pekerjaan ini. |
| Dokumentasi `PROJECT_PLAN.md` | **Selesai** | Spesifikasi, rancangan, aturan, dan kondisi awal dicatat pada pekerjaan ini. |
| Dockerfile / Compose / Nginx | **Selesai untuk development tahap awal** | Image PHP 8.4 berhasil dibangun; layanan app, web, assets, dan db berjalan; MySQL healthcheck sehat; halaman Laravel menjawab HTTP 200. |
| Database, migrations, seeders | **Selesai untuk domain saat ini** | MySQL 8.4.13 terhubung; migration framework dan domain (`users`, `categories`, `shifts`, `issues`, `handovers`, pivot, `issue_updates`) sudah dijalankan. Seeder mengisi katalog shift/kategori dan Admin awal dari `.env`. |
| Authentication, authorization, UI, fitur | **Sebagian** | Login Admin dan halaman dashboard, pengguna, kendala, handover tampil melalui HTTP; role/policy dan CRUD kendala serta manajemen pengguna tersedia. Progres, histori, filter, dan dashboard telah terimplementasi namun alur mutation belum diuji lewat browser end-to-end. |
| Dependency install / container run | **Selesai untuk tahap 1** | Dependency PHP dipasang di container app dan dependency frontend di container assets; semua service Compose aktif, MySQL sehat, aplikasi merespons. |
| Tahap 1 — inisialisasi project dan Docker | **Selesai** | `docker compose config` valid, image berhasil dibangun, MySQL sehat, Artisan berjalan pada PHP 8.4.28/Laravel 13.45.0, route `/` dan `/login` menjawab HTTP 200. |
| Tahap 2 — konfigurasi database | **Selesai** | Koneksi MySQL melalui service `db` berhasil; seluruh migration saat ini selesai diterapkan. |
| Tahap 3 — authentication dan authorization | **Selesai** | Login/logout, role Admin/Staff, middleware akun aktif, pendaftaran publik dimatikan, policy admin-only, serta larangan menonaktifkan/demote Admin terakhir. Admin login menuju `/dashboard`; `/users` terlindungi policy. |
| Tahap 4 — manajemen pengguna | **Selesai** | Halaman admin mengelola nama, email, role, password, aktif/nonaktif; akun awal berasal dari `.env` seeder. Halaman `/users` merespons HTTP 200 untuk Admin. |
| Tahap 5 — log kendala | **Selesai dengan pembaruan foto dan arsip** | CRUD create/list/edit/soft-delete, pelapor, kategori, prioritas, waktu, shift, lampiran foto privat (batalkan, ganti, hapus), tampilan kendala arsip, dan pemulihan arsip oleh Admin. Migration foto diterapkan pada 2026-12-08; route foto tampil pada `route:list` dan batas unggah PHP terverifikasi 6 MB per file / 32 MB per request. Perubahan pengelolaan foto, tampilan/pemulihan arsip ditambahkan pada 2026-12-08. |
| Tahap 6 — handover shift | **Selesai** | Pembuatan dan riwayat handover, shift asal/tujuan, pekerjaan, waktu, kaitan kendala terbuka; migration/pivot aktif; halaman tampil HTTP 200. |
| Tahap 7 — monitoring progres | **Selesai secara implementasi** | Penugasan, status, catatan wajib, status awal otomatis, dan histori append-only tersedia pada halaman kendala. Mutation belum diuji otomatis. |
| Tahap 8 — dashboard | **Selesai** | Hitungan kendala hari ini/status, tindak lanjut prioritas, dan lima handover terakhir ditampilkan; halaman tampil HTTP 200. |
| Tahap 9 — filter dan pencarian | **Selesai secara implementasi** | Kendala: tanggal, shift, status, prioritas, judul. Handover: tanggal dan shift. Nilai filter diproses oleh query Livewire; belum melalui pengujian otomatis. |
| Tahap 10 — testing dan deployment | **Sebagian** | Verifikasi non-test development sebelumnya selesai; suite test tidak dijalankan. Railway: project/environment production, service aplikasi dan MySQL online; sumber GitHub branch `railway`; domain publik tersedia; `/up` dan `/login` HTTP 200; aset CSS/JS https merespons HTTP 200; migration/seeder pre-deploy berjalan; volume foto `/data` terpasang. Akun Admin `pangaribuanpiter4@uvers.ac.id` dibuat dan login berhasil menuju `/dashboard`; password bootstrap tidak lagi disimpan sebagai Railway variable. Backup database belum diverifikasi. |
| Rancangan arsitektur/database/project/Docker | **Selesai untuk development** | Arsitektur, skema, katalog, role, timezone, retensi, dan volume Docker terimplementasi; detail production dan GitHub remote tetap terbuka. |

Catatan: pemeriksaan file menggunakan daftar file repository yang tersedia; keadaan di atas adalah snapshot saat dokumentasi ditulis, bukan jaminan bahwa lingkungan lain/remote belum memiliki pekerjaan.

## 11. Keputusan implementasi berdasarkan rekomendasi

Pengguna meminta semua keputusan yang belum ditentukan diisi berdasarkan rekomendasi. Keputusan domain di bawah ini menjadi acuan implementasi:

1. Shift: Pagi 07:00–15:00, Sore 15:00–23:00, Malam 23:00–07:00; timezone aplikasi `Asia/Jakarta`; shift asal dan tujuan harus berbeda; shift wajib pada setiap kendala.
2. Kategori: Perangkat, Jaringan, Sistem/Aplikasi, Proses Operasional, Keselamatan, Lainnya. Prioritas berurutan Rendah (`low`), Sedang (`medium`), Tinggi (`high`), Kritis (`critical`).
3. Admin memiliki akses CRUD kendala, penugasan, status, seluruh handover, dan manajemen pengguna. Staff dapat melihat/membuat kendala, menambahkan progres dan mengubah status, menetapkan dirinya sebagai penanggung jawab, serta membuat/melihat handover; Staff tidak mengubah metadata kendala setelah dibuat, tidak menghapus, dan tidak mengelola pengguna.
4. Kategori/shift adalah katalog awal seeded dan tidak dikelola melalui UI. Akun dinonaktifkan, bukan dihapus; selalu pertahankan minimal satu Admin aktif.
5. Kendala dihapus secara lunak oleh Admin. Update progres dan handover bersifat append-only. Status awal Open dicatat otomatis; setiap update menyimpan snapshot status serta catatan wajib. Handover tidak memerlukan konfirmasi penerimaan dan hanya menautkan kendala belum Resolved.
6. Kendala berstatus Open atau In Progress dianggap memerlukan tindak lanjut. Reporter selalu pengguna login; waktu kejadian/handover default ke waktu saat ini dalam timezone aplikasi.
7. Seeder Admin memakai `INITIAL_ADMIN_NAME`, `INITIAL_ADMIN_EMAIL`, dan `INITIAL_ADMIN_PASSWORD`. Nilai kosong tidak menghasilkan akun default; secret aktual hanya disimpan di `.env` lokal yang di-ignore Git.
8. FK user/kategori/shift membatasi penghapusan fisik bila data telah merujuk; pengguna dinonaktifkan dan kendala di-soft-delete untuk mempertahankan histori.

Target hosting **Railway** sudah diterapkan pada project `noble-contentment`, environment `production`, service `Shift Log`, dan MySQL. Domain publik adalah `https://shift-log-production-7febe140.up.railway.app`; source service memakai branch `railway` dan volume `/data` sudah terpasang untuk foto. `APP_KEY` disimpan sebagai variable Railway. Admin memakai email akun Railway pengguna; password sementara diberikan langsung kepada pengguna dan tidak lagi disimpan sebagai variable Railway. Backup database belum diverifikasi. Perubahan deployment terbaru sudah didorong ke `origin/railway`.

Persetujuan implementasi telah diberikan. Tahap 1–4 selesai atau diverifikasi sesuai tabel status; lanjutkan tahap 5–10 secara berurutan dan perbarui status berdasarkan pemeriksaan aktual.
