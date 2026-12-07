# Pedoman Codex — Handover Shift & Log Kendala Harian

## Referensi proyek

- `PROJECT_PLAN.md` adalah dokumentasi utama proyek. Baca sebelum melakukan pekerjaan terkait proyek; spesifikasi, rancangan, kondisi terkini, dan tahapan implementasi dicatat di sana.
- Dokumen ini dan `PROJECT_PLAN.md` adalah referensi permanen untuk sesi Codex berikutnya.

## Batasan dan alur kerja

- Ruang lingkup fungsional yang ditetapkan di `PROJECT_PLAN.md` tidak boleh dikurangi atau diubah tanpa alasan yang jelas dan persetujuan pengguna.
- Kondisi awal historis: belum ada aplikasi Laravel atau konfigurasi proyek. Saat ini scaffold Laravel dan Docker sudah tersedia; periksa repository/container sebelum mengulang setup.
- Persetujuan eksplisit untuk mulai membuat aplikasi telah diberikan pada sesi 2026-12-07. Pengerjaan kini mengikuti tahapan di `PROJECT_PLAN.md`; persetujuan tersebut tidak mengizinkan melompati tahapan.
- Pengguna meminta seluruh keputusan terbuka diisi berdasarkan rekomendasi Codex; keputusan yang disetujui dicatat di bagian 11 `PROJECT_PLAN.md`. Jangan menahan implementasi untuk meminta ulang keputusan tersebut.
- Tahap 1–9 implementasi development selesai menurut kondisi terakhir di `PROJECT_PLAN.md`. Tahap 10 hanya diverifikasi melalui pemeriksaan non-test; suite pengujian dan deployment belum dilakukan. Perbarui status berdasarkan bukti baru dan jangan mengulang tahap yang sudah selesai.
- Perubahan dokumentasi yang secara eksplisit diminta pengguna diperbolehkan. Jangan mengubah kode aplikasi atau konfigurasi yang sudah ada saat memperbarui dokumentasi.
- Sesudah persetujuan implementasi, kerjakan bertahap sesuai urutan di `PROJECT_PLAN.md`. Pastikan tahap berjalan baik sebelum beralih ke tahap berikutnya; jangan melompat tahap.
- Jangan mengarang keputusan yang belum disepakati. Tandai sebagai **BELUM DITENTUKAN**, dokumentasikan opsi/konsekuensi bila berguna, lalu minta keputusan pada saat memang diperlukan.
- Jangan mengurangi fitur, ruang lingkup, atau persyaratan hanya demi menyederhanakan implementasi. Hindari overengineering dan teknologi/package yang tidak diperlukan.
- Catat perubahan status pekerjaan berdasarkan bukti pemeriksaan aktual. Bedakan **Selesai**, **Sebagian**, dan **Belum dikerjakan**.

## Ringkasan stack yang ditetapkan

- Backend: Laravel.
- UI: Laravel Blade + Livewire.
- Styling: Tailwind CSS.
- Database: MySQL.
- Environment: Docker + Docker Compose, minimal layanan aplikasi PHP, Nginx, dan MySQL.
- Version control: Git & GitHub.
- Arsitektur: satu aplikasi Laravel monolitik; tidak memisahkan frontend dan backend menjadi proyek tersendiri.

## Keputusan implementasi

- Pengguna meminta keputusan terbuka dibuat berdasarkan rekomendasi Codex; keputusan operasional yang dipakai tercatat pada bagian 11 `PROJECT_PLAN.md`.
- Stack terpilih: Laravel 13, PHP 8.4, MySQL 8.4, Livewire starter resmi, timezone Asia/Jakarta.
- Jangan jalankan suite test atau menambahkan test kecuali pengguna meminta pengujian/verifikasi. Pemeriksaan manual non-test dapat dilakukan untuk memastikan layanan/halaman yang diubah berjalan.
- Target deployment dan URL GitHub belum diketahui; jangan mengarang atau mengklaim deployment telah selesai.

