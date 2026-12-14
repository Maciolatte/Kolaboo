# KOLABOO — Full-Stack Development Plan

> **Dokumen acuan pengembangan proyek**  
> Versi: 1.0  
> Status: Draft baseline yang disepakati tim  
> Repository: [Maciolatte/Kolaboo](https://github.com/Maciolatte/Kolaboo)  
> Branch utama: `main`  
> Stack: HTML, CSS, JavaScript, Laravel 13, PHP 8.3+, Laravel Sanctum, dan MySQL/MariaDB (target database)

---

## 1. Tujuan Dokumen

Dokumen ini menjadi acuan bersama seluruh anggota tim dalam mengubah Kolaboo dari prototipe website statis menjadi aplikasi full-stack yang memiliki backend, database, autentikasi, API, dan alur bisnis yang benar-benar berfungsi.

Dokumen ini menjelaskan:

1. Kondisi awal repository dan masalah yang perlu diselesaikan.
2. Tujuan produk serta ruang lingkup pengembangan.
3. Arsitektur teknis yang akan digunakan.
4. Roadmap enam fase beserta aktivitas, keluaran, dan kriteria penyelesaiannya.
5. Rancangan awal entitas, tabel, dan relasi database.
6. Rancangan endpoint API dan aturan komunikasi frontend-backend.
7. Konvensi struktur kode, Git workflow, testing, keamanan, dan koordinasi tim.

Dokumen ini merupakan **baseline rencana kerja**, bukan pernyataan bahwa seluruh fitur atau endpoint di bawah sudah tersedia. Detail dapat diperbarui melalui kesepakatan tim dan pull request dokumentasi.

## 2. Ringkasan Proyek

Kolaboo adalah platform untuk membantu pengguna menemukan rekan kolaborasi dan mengelola proyek bersama. Pengembangan full-stack diarahkan agar pengguna dapat memiliki akun, melengkapi profil dan skill, menemukan proyek yang relevan, membuat proyek, bergabung dengan tim, serta mengelola aktivitas proyek melalui data yang tersimpan secara persisten.

### 2.1 Kondisi repository saat ini

Berdasarkan pemeriksaan branch `main` pada 11 Desember 2026:

| Area | Kondisi yang ditemukan | Implikasi |
|---|---|---|
| Root README | Menjelaskan Kolaboo sebagai website statis tanpa backend | Dokumentasi perlu diperbarui setelah proses integrasi dimulai |
| Frontend | Berisi halaman HTML, CSS, JavaScript, dan aset font | Tampilan yang ada dipertahankan sebagai fondasi UI |
| Interaksi JavaScript | `frontend/assets/js/app.js` menjelaskan interaksi masih tanpa backend | Interaksi simulasi perlu diganti bertahap dengan request ke Laravel |
| Penyimpanan | Beberapa data interaksi menggunakan `localStorage` | Data penting harus dipindahkan ke database |
| Backend | Laravel 13 dengan PHP minimal 8.3 dan Laravel Sanctum 4 | Backend sudah tersedia sebagai fondasi, tetapi fitur bisnis belum dibangun |
| API routes | `backend/routes/api.php` baru berisi endpoint contoh `/user` dengan middleware `auth:sanctum` | Endpoint bisnis Kolaboo perlu dirancang dan diimplementasikan |
| Database | Migrasi yang terlihat masih berupa migrasi dasar Laravel | Skema domain Kolaboo perlu dibuat |

**Catatan audit:** pemeriksaan ini merupakan inspeksi statis terhadap isi branch `main`, bukan hasil pengujian runtime. Kondisi branch lain, pekerjaan lokal anggota tim, atau perubahan yang belum di-push dapat berbeda. Karena itu, Fase 1 tetap mencakup audit menyeluruh sebelum migrasi.

### 2.2 Prinsip pengembangan

- **Preserve the UI:** pertahankan desain, identitas visual, dan alur halaman yang sudah dibuat sejauh masih sesuai kebutuhan produk.
- **Backend as source of truth:** data akun, profil, proyek, anggota, lamaran, undangan, dan favorit disimpan di database, bukan hanya di browser.
- **Incremental migration:** pindahkan halaman dan fitur secara bertahap; jangan merombak semuanya sekaligus tanpa pengujian.
- **One application first:** frontend dan backend diintegrasikan melalui satu aplikasi Laravel agar session, CSRF, dan domain lebih sederhana.
- **Clear ownership:** setiap fitur mempunyai pemilik implementasi dan reviewer yang jelas.
- **Test before merge:** perubahan harus dapat dijalankan dan diuji sebelum digabung ke branch utama.

## 3. Tujuan dan Ruang Lingkup

### 3.1 Target utama

Pada akhir pengembangan, Kolaboo diharapkan mempunyai:

1. Registrasi, login, logout, dan autentikasi pengguna.
2. Profil pengguna yang dapat dilihat dan diperbarui.
3. Pengelolaan skill dan minat pengguna.
4. Pembuatan, pembacaan, pengubahan, dan penghapusan proyek sesuai hak akses.
5. Pencarian dan penyaringan proyek.
6. Pengelolaan anggota tim dan peran dalam proyek.
7. Pengajuan untuk bergabung dan proses penerimaan/penolakan.
8. Undangan anggota ke proyek, apabila alur ini dikonfirmasi sebagai bagian kebutuhan produk.
9. Daftar proyek favorit.
10. Rekomendasi/matching proyek berdasarkan kecocokan skill dan minat, dimulai dari algoritma berbasis aturan yang dapat dijelaskan.
11. Pengujian alur utama dan dokumentasi teknis untuk tim.

### 3.2 Di luar ruang lingkup awal

Fitur berikut tidak menjadi prioritas MVP kecuali diputuskan lain oleh tim:

- Chat real-time antaranggota.
- Video call atau meeting internal.
- Pembayaran dan monetisasi.
- Integrasi OAuth pihak ketiga.
- Aplikasi mobile native.
- Sistem rekomendasi berbasis machine learning.
- Dashboard analitik yang kompleks.

Fitur di luar ruang lingkup dapat dimasukkan ke backlog lanjutan setelah alur inti stabil.

## 4. Arsitektur Target

### 4.1 Keputusan arsitektur

Kolaboo akan menggunakan pendekatan **Laravel monolith dengan frontend HTML/CSS/JavaScript**. Laravel menangani routing halaman, autentikasi, validasi, otorisasi, business logic, dan akses database. JavaScript menggunakan `fetch()` untuk mengambil atau mengirim data ke endpoint Laravel.

Frontend yang sekarang berada di `frontend/` akan dipindahkan secara bertahap ke Blade views. CSS, JavaScript, dan font akan disimpan di direktori aset publik Laravel.

### 4.2 Alur komunikasi

```text
User / Browser
      |
      v
Laravel Web Routes -----> Blade Views (HTML)
      |                         |
      |                         v
      |                    CSS / JavaScript
      |                         |
      |                    fetch() requests
      |                         |
      v                         v
Laravel Controllers <---- API Routes
      |
      v
Validation + Authorization + Business Logic
      |
      v
Eloquent Models
      |
      v
MySQL / MariaDB Database
```

Untuk development awal, SQLite boleh digunakan agar backend cepat diuji. Namun, target integrasi dan deployment tim adalah MySQL/MariaDB. Migration harus dibuat kompatibel dengan database target.

### 4.3 Struktur direktori target

Struktur berikut adalah target setelah proses migrasi berjalan; tidak harus dibuat sekaligus pada hari pertama.

```text
Kolaboo/
├── frontend/                         # Referensi UI lama selama migrasi
├── backend/                          # Aplikasi Laravel
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Api/
│   │   │   │   └── Web/
│   │   │   ├── Requests/              # Validasi request
│   │   │   └── Resources/             # Format response API
│   │   ├── Models/
│   │   └── Policies/                 # Aturan akses resource
│   ├── database/
│   │   ├── migrations/
│   │   ├── factories/
│   │   └── seeders/
│   ├── resources/
│   │   └── views/
│   │       ├── layouts/
│   │       ├── auth/
│   │       ├── profile/
│   │       └── projects/
│   ├── public/
│   │   └── assets/
│   │       ├── css/
│   │       ├── js/
│   │       └── fonts/
│   ├── routes/
│   │   ├── web.php
│   │   └── api.php
│   └── tests/
├── docs/
│   ├── Kolaboo_Project_Roadmap.md
│   ├── database-design.md
│   └── api-documentation.md
└── README.md
```

### 4.4 Pemisahan tanggung jawab

| Komponen | Tanggung jawab |
|---|---|
| Blade views | Merender halaman HTML dan struktur tampilan |
| CSS | Mengatur styling dan responsive layout |
| JavaScript | Interaksi UI, validasi ringan di sisi browser, dan request `fetch()` |
| Web routes | Routing halaman, serta alur session-based authentication bila diperlukan |
| API routes | Endpoint data untuk profil, proyek, tim, lamaran, favorit, dan matching |
| Controllers | Menerima request dan mengatur alur aplikasi |
| Form Requests | Validasi dan otorisasi awal request |
| Models | Representasi tabel dan relasi database melalui Eloquent |
| Policies | Memastikan pengguna hanya dapat melakukan tindakan yang diizinkan |
| API Resources | Menentukan bentuk data JSON yang dikirim ke frontend |
| Migrations | Mengelola perubahan skema database secara konsisten |

## 5. Roadmap Pengembangan Enam Fase

Roadmap dikerjakan berurutan. Setiap fase mempunyai keluaran yang harus diperiksa sebelum pekerjaan fase berikutnya dianggap dimulai secara penuh. Beberapa pekerjaan boleh berjalan paralel setelah dependensinya jelas.

---

### FASE 1 — Project Preparation & Environment Setup

**Tujuan:** memastikan seluruh anggota tim menggunakan repository, versi dependency, dan lingkungan development yang dapat dijalankan.

**Aktivitas:**

1. Pastikan setiap anggota memiliki akses kolaborator ke repository.
2. Clone repository atau sinkronkan repository lokal dengan `origin/main`.
3. Buat branch pengembangan, misalnya `refactor/fullstack-foundation`.
4. Periksa versi PHP, Composer, Node.js, dan npm.
5. Instal dependency Laravel menggunakan Composer.
6. Buat `.env` lokal dari `.env.example` dan generate application key.
7. Siapkan database lokal. SQLite dapat digunakan untuk bootstrap, sedangkan MySQL/MariaDB menjadi target bersama.
8. Jalankan migration bawaan dan hidupkan server Laravel.
9. Uji endpoint health Laravel dan pastikan tidak ada error konfigurasi.
10. Buat dokumentasi cara instalasi lokal yang dapat diikuti anggota lain.

**Keluaran/deliverables:**

- Repository berhasil dijalankan secara lokal.
- Branch pengembangan tersedia.
- File `.env.example` akurat dan tidak memuat secret.
- Backend Laravel dapat diakses dan migration dasar berhasil.
- Panduan setup pada README diperbarui.

**Kriteria selesai (exit criteria):**

- Anggota tim dapat menjalankan langkah instalasi dari dokumentasi.
- `php artisan --version` berhasil dijalankan.
- `php artisan migrate` berhasil pada database lokal.
- `php artisan test` dapat dijalankan, meskipun test fitur bisnis belum banyak.
- Tidak ada file `.env`, password, token, atau credential lokal yang masuk Git.

### FASE 2 — Frontend Audit & Restructuring

**Tujuan:** merapikan UI yang sudah ada dan menyiapkannya agar dapat dirender melalui Laravel serta menggunakan data backend.

**Aktivitas:**

1. Inventarisasi seluruh halaman HTML dan catat fungsi tiap halaman.
2. Identifikasi halaman yang duplikatif, navigasi yang belum konsisten, dan elemen UI yang dipakai berulang.
3. Petakan setiap form, tombol, filter, modal, dan interaksi ke kebutuhan data/API.
4. Kelompokkan halaman berdasarkan modul, misalnya Auth, Beranda, Profil, Proyek, dan Pencarian.
5. Tentukan layout bersama, misalnya header, sidebar/navbar, footer, dan komponen toast.
6. Pindahkan halaman ke Blade views secara bertahap.
7. Pindahkan aset CSS, JavaScript, dan font ke `backend/public/assets/`.
8. Rapikan JavaScript menjadi modul/helper yang bertanggung jawab untuk request API, validasi UI, dan rendering data.
9. Pisahkan data dummy dari kode tampilan agar mudah diganti dengan response API.
10. Pastikan responsive layout dan navigasi ant halaman tetap berjalan.

**Contoh halaman yang sudah teridentifikasi dan perlu dipetakan:**

- `index.html` dan `daftar.html` — akses/login dan pendaftaran.
- `beranda.html` — beranda/dashboard.
- `profil.html` dan `profil-skill.html` — profil, skill, dan minat.
- `cari.html` — pencarian/rekomendasi proyek.
- `proyek.html` — proyek pengguna.
- `proyek-baru.html` — pembuatan proyek.
- `detail-proyek.html` — detail proyek.

Daftar ini merupakan contoh halaman yang teridentifikasi, bukan inventaris lengkap. Seluruh halaman lain harus dicatat pada audit Fase 2.

**Keluaran/deliverables:**

- Inventaris halaman dan matriks halaman-ke-fitur.
- Peta alur pengguna (user flow) untuk alur inti.
- Struktur Blade views dan aset publik.
- Layout/komponen tampilan yang digunakan ulang.
- Daftar elemen frontend yang membutuhkan API.

**Kriteria selesai (exit criteria):**

- Semua halaman aktif sudah masuk inventaris.
- Halaman prioritas dapat dirender melalui Laravel.
- Aset CSS, JS, dan font termuat tanpa error.
- Tidak ada navigasi utama yang rusak.
- Interaksi masih dapat memakai data dummy sementara, tetapi sudah dipisahkan dari sumber data final.

### FASE 3 — Database Design & Backend Foundation

**Tujuan:** membangun model data Kolaboo yang konsisten sebelum mengimplementasikan fitur bisnis.

**Aktivitas:**

1. Konfirmasi kebutuhan data dari seluruh halaman dan user flow.
2. Finalisasi ERD dan data dictionary.
3. Tentukan primary key, foreign key, unique constraint, index, nullable field, dan aturan penghapusan data.
4. Buat migration secara berurutan.
5. Buat Eloquent Models dan relasi (`hasOne`, `hasMany`, `belongsTo`, `belongsToMany`).
6. Buat factory dan seeder untuk master data serta akun/proyek contoh.
7. Uji migration dari database kosong dan uji rollback bila relevan.
8. Siapkan format response API, penamaan route, serta standar error/validasi.

**Keluaran/deliverables:**

- ERD final yang disepakati.
- Data dictionary untuk setiap tabel.
- Migration dan model Laravel.
- Seeders/factories untuk development.
- Dokumen kontrak API awal.

**Kriteria selesai (exit criteria):**

- Skema dapat dibuat dari database kosong dengan migration.
- Relasi antar model berjalan sesuai ERD.
- Constraint mencegah data duplikat atau relasi tidak valid.
- Data contoh dapat dimasukkan melalui seeder.
- Struktur database telah direview minimal oleh satu anggota lain.

### FASE 4 — Authentication, User Profile & Core Business Features

**Tujuan:** membangun fungsi inti Kolaboo di sisi backend dengan validasi dan otorisasi yang benar.

**Urutan implementasi yang disarankan:**

1. Registrasi, login, logout, dan identifikasi user aktif.
2. Pengelolaan profil pengguna.
3. Master skill/minat dan relasi skill/minat pengguna.
4. CRUD proyek.
5. Pencarian, filter, dan detail proyek.
6. Pengelolaan anggota tim dan peran proyek.
7. Pengajuan bergabung, penerimaan, dan penolakan aplikasi.
8. Undangan anggota apabila alur tersebut dikonfirmasi.
9. Favorit proyek.
10. Matching/rekomendasi proyek berbasis aturan.

**Ketentuan implementasi:**

- Gunakan Form Request untuk validasi input yang kompleks.
- Gunakan Policy untuk membatasi update/delete proyek kepada pemilik atau pihak berwenang.
- Pengguna tidak boleh mengubah data milik pengguna lain tanpa izin.
- Status lamaran dan undangan harus menggunakan nilai yang ditentukan, bukan teks bebas.
- Operasi yang mengubah beberapa tabel terkait harus mempertimbangkan database transaction.
- Hindari mengembalikan password, token, atau informasi internal yang tidak diperlukan dalam JSON response.

**Keluaran/deliverables:**

- Endpoint dan business logic untuk modul utama.
- Model, controller, request validator, policy, dan resource yang sesuai.
- Test untuk operasi normal, input tidak valid, dan akses terlarang.

**Kriteria selesai (exit criteria):**

- Pengguna dapat mendaftar dan login.
- Data profil dapat dibuat, dibaca, dan diperbarui.
- Pengguna dapat membuat dan mengelola proyek sesuai hak akses.
- Alur anggota dan lamaran berjalan sesuai status yang ditetapkan.
- Endpoint terlindungi sesuai kebutuhan autentikasi.
- Test fitur backend utama lulus.

### FASE 5 — Frontend & Backend Integration

**Tujuan:** mengganti simulasi frontend dengan data dan proses nyata yang disediakan Laravel.

**Aktivitas:**

1. Buat satu helper JavaScript untuk request API agar base URL, header, credential, dan error handling konsisten.
2. Hubungkan form registrasi/login dengan mekanisme autentikasi Laravel.
3. Ambil data profil dan data proyek melalui endpoint backend.
4. Hubungkan form pembuatan dan pengeditan proyek dengan endpoint CRUD.
5. Hubungkan filter/pencarian ke query API.
6. Hubungkan pengajuan bergabung, pengelolaan anggota, favorit, dan matching.
7. Hapus ketergantungan `localStorage` untuk data bisnis yang harus tersimpan di server.
8. Tampilkan state loading, empty state, success, dan error secara konsisten.
9. Pastikan UI memperbarui data setelah operasi berhasil.
10. Uji alur pengguna dari awal hingga akhir menggunakan akun dan data database.

**Keluaran/deliverables:**

- Halaman utama terhubung ke backend.
- JavaScript API helper terdokumentasi.
- Data aplikasi bersumber dari database.
- Tidak ada data dummy yang masih dianggap sebagai data pengguna nyata.

**Kriteria selesai (exit criteria):**

- Registrasi/login dari UI benar-benar membuat/mengautentikasi akun.
- Perubahan profil dan proyek tetap tersimpan setelah refresh dan login ulang.
- Pencarian, detail, favorit, lamaran, dan tim menampilkan data server.
- Error API ditampilkan dengan baik dan tidak menyebabkan halaman crash.
- Pengguna tidak dapat mengakses halaman/aksi yang tidak berhak dilakukan.

### FASE 6 — Testing, Security Review & Deployment

**Tujuan:** memastikan aplikasi stabil, aman, dan dapat dijalankan di lingkungan target.

**Aktivitas:**

1. Jalankan seluruh automated test.
2. Uji API dengan skenario sukses, validasi gagal, tidak login, dan tidak memiliki izin.
3. Uji user flow end-to-end: registrasi → profil → membuat/mencari proyek → melamar/bergabung → pengelolaan tim.
4. Uji tampilan pada ukuran layar desktop dan mobile.
5. Periksa validasi input, CSRF, autentikasi, session, otorisasi, upload file jika ada, dan output escaping.
6. Periksa query database, index, pagination, dan potensi N+1 query.
7. Siapkan environment deployment, database, domain, HTTPS, dan backup.
8. Atur konfigurasi production dan nonaktifkan debug.
9. Jalankan migration production secara terencana.
10. Buat panduan deployment, rollback, dan pemeliharaan.

**Keluaran/deliverables:**

- Test report dan daftar bug yang telah ditangani.
- Checklist security review.
- Aplikasi ter-deploy ke lingkungan target.
- Dokumentasi setup, deployment, dan pemeliharaan.

**Kriteria selesai (exit criteria):**

- Seluruh test wajib lulus.
- Tidak ada bug kritis pada alur utama.
- Hak akses dan session telah diuji.
- Aplikasi berjalan melalui HTTPS di lingkungan target.
- Environment production tidak mengekspos debug atau secret.
- Tim memiliki prosedur backup dan pemulihan dasar.

## 6. Rancangan Database Awal

> Rancangan di bawah adalah **draft konseptual**. Finalisasi harus dilakukan setelah audit form, halaman, dan user flow selesai pada Fase 2. Nama kolom dapat disesuaikan, tetapi perubahan relasi harus didokumentasikan.

### 6.1 Entitas dan fungsi tabel

| Tabel | Fungsi | Relasi utama |
|---|---|---|
| `users` | Akun dan kredensial autentikasi | Memiliki satu profil; dapat membuat proyek dan melakukan lamaran/favorit |
| `profiles` | Biodata dan informasi publik pengguna | `user_id` unik, relasi 1:1 ke `users` |
| `skills` | Master daftar skill | Terhubung ke profil dan proyek melalui pivot |
| `interests` | Master daftar minat | Terhubung ke profil melalui pivot |
| `profile_skill` | Skill yang dimiliki pengguna | Pivot `profiles`/`users` dan `skills` sesuai desain final |
| `profile_interest` | Minat pengguna | Pivot `profiles`/`users` dan `interests` |
| `project_categories` | Master kategori proyek (opsional bila kategori dikendalikan) | Satu kategori dapat memiliki banyak proyek |
| `projects` | Informasi proyek | Dimiliki satu user; memiliki anggota, skill, lamaran, undangan, dan favorit |
| `project_skill` | Skill yang dibutuhkan proyek | Pivot `projects` dan `skills` |
| `project_members` | Keanggotaan pengguna pada proyek | Pivot `projects` dan `users` |
| `project_applications` | Pengajuan pengguna untuk bergabung | Menghubungkan pelamar, proyek, dan status pengajuan |
| `project_invitations` | Undangan pemilik/anggota berwenang kepada pengguna | Menghubungkan proyek, pengundang, undangan, dan status |
| `project_favorites` | Proyek favorit pengguna | Pivot `users` dan `projects` |

### 6.2 Relasi utama

```text
USERS
  |-- 1 : 1 -- PROFILES
  |                |-- M : N -- SKILLS
  |                `-- M : N -- INTERESTS
  |
  |-- 1 : N -- PROJECTS (sebagai owner)
  |                |-- M : N -- SKILLS (skill yang dibutuhkan)
  |                |-- M : N -- USERS (melalui PROJECT_MEMBERS)
  |                |-- 1 : N -- PROJECT_APPLICATIONS
  |                |-- 1 : N -- PROJECT_INVITATIONS
  |                `-- M : N -- USERS (melalui PROJECT_FAVORITES)
  |
  |-- 1 : N -- PROJECT_APPLICATIONS (sebagai applicant)
  |-- 1 : N -- PROJECT_INVITATIONS (sebagai invitee/inviter)
  `-- M : N -- PROJECTS (sebagai favorite)
```

### 6.3 Detail kolom konseptual

#### `users`

Menggunakan tabel bawaan Laravel sebagai basis autentikasi.

| Kolom | Tipe konseptual | Catatan |
|---|---|---|
| `id` | BIGINT / primary key | ID pengguna |
| `name` | VARCHAR | Nama akun; bisa menjadi nama tampilan awal |
| `email` | VARCHAR, unique | Email login |
| `email_verified_at` | TIMESTAMP nullable | Diaktifkan bila verifikasi email masuk scope |
| `password` | VARCHAR | Password yang telah di-hash Laravel |
| `remember_token` | VARCHAR nullable | Fitur remember me |
| `created_at`, `updated_at` | TIMESTAMP | Timestamp Laravel |

#### `profiles`

| Kolom | Tipe konseptual | Catatan |
|---|---|---|
| `id` | BIGINT / primary key | ID profil |
| `user_id` | FK, unique | Relasi satu profil untuk satu user |
| `display_name` | VARCHAR nullable | Nama yang ditampilkan |
| `bio` | TEXT nullable | Deskripsi singkat |
| `headline` | VARCHAR nullable | Peran/ketertarikan profesional |
| `location` | VARCHAR nullable | Lokasi pengguna |
| `avatar_path` | VARCHAR nullable | Path avatar di storage, bukan binary image |
| `portfolio_url` | VARCHAR nullable | Link portofolio |
| `linkedin_url` | VARCHAR nullable | Link LinkedIn |
| `github_url` | VARCHAR nullable | Link GitHub |
| `created_at`, `updated_at` | TIMESTAMP | Timestamp Laravel |

#### `skills` dan `interests`

Kolom umum: `id`, `name`, `slug` (unique), dan timestamp. Daftar skill/minat sebaiknya dikelola sebagai master data agar tidak muncul variasi penulisan yang tidak konsisten.

#### `profile_skill`

Kolom konseptual: `profile_id`, `skill_id`, `proficiency_level` (nullable), dan timestamp. Kombinasi `profile_id` + `skill_id` harus unique.

#### `profile_interest`

Kolom konseptual: `profile_id`, `interest_id`, dan timestamp. Kombinasi `profile_id` + `interest_id` harus unique.

#### `project_categories`

Kolom konseptual: `id`, `name`, `slug` (unique), `description` (nullable), dan timestamp. Tabel ini digunakan apabila kategori proyek merupakan daftar yang dikendalikan. Bila kategori bebas memang dibutuhkan, pendekatan tersebut perlu diputuskan sebelum migration.

#### `projects`

| Kolom | Tipe konseptual | Catatan |
|---|---|---|
| `id` | BIGINT / primary key | ID proyek |
| `owner_id` | FK ke `users.id` | Pembuat/pemilik proyek |
| `category_id` | FK nullable | Kategori proyek jika memakai master kategori |
| `title` | VARCHAR | Nama proyek |
| `slug` | VARCHAR nullable, unique | URL-friendly identifier bila diperlukan |
| `description` | TEXT | Deskripsi proyek |
| `status` | ENUM/string terkontrol | `draft`, `open`, `in_progress`, `completed`, `archived` |
| `work_mode` | VARCHAR terkontrol | Misalnya `online`, `onsite`, `hybrid` |
| `duration` | VARCHAR nullable | Durasi yang diinformasikan pemilik |
| `capacity` | UNSIGNED SMALLINT nullable | Kapasitas anggota; aturan validasi perlu ditentukan |
| `start_date` | DATE nullable | Rencana mulai |
| `end_date` | DATE nullable | Rencana selesai |
| `created_at`, `updated_at` | TIMESTAMP | Timestamp Laravel |

`owner_id` menjadi sumber kebenaran kepemilikan proyek. Owner tidak wajib diduplikasi sebagai baris anggota di `project_members`, kecuali tim memutuskan bahwa semua peserta termasuk owner perlu direpresentasikan seragam.

#### `project_skill`

Kolom konseptual: `project_id`, `skill_id`, `required_level` (nullable), dan timestamp. Kombinasi `project_id` + `skill_id` harus unique.

#### `project_members`

Kolom konseptual: `id`, `project_id`, `user_id`, `role`, `joined_at`, `created_at`, dan `updated_at`.

- `role` berisi peran dalam tim, misalnya `member`, `project_manager`, `designer`, atau peran lain yang disepakati.
- Kombinasi `project_id` + `user_id` harus unique.
- Jika suatu anggota keluar, tim perlu memutuskan apakah record dihapus atau diberi status/`left_at` agar riwayat dapat dipertahankan. Rekomendasi awal: simpan riwayat dengan status atau timestamp keluar.

#### `project_applications`

Kolom konseptual: `id`, `project_id`, `applicant_id`, `message` (nullable), `status`, `reviewed_by` (nullable), `reviewed_at` (nullable), dan timestamp.

Nilai status yang disarankan: `pending`, `accepted`, `rejected`, `withdrawn`. Kombinasi unik dan kemungkinan pengajuan ulang harus diputuskan. Opsi sederhana: satu record aktif per pasangan proyek-pelamar, dengan aturan pengajuan ulang setelah status terminal.

#### `project_invitations`

Kolom konseptual: `id`, `project_id`, `invitee_id`, `invited_by`, `message` (nullable), `status`, `responded_at` (nullable), dan timestamp.

Nilai status yang disarankan: `pending`, `accepted`, `declined`, `expired`, `cancelled`. Tabel ini hanya dibuat bila fitur undangan masuk scope versi awal.

#### `project_favorites`

Kolom konseptual: `id`, `user_id`, `project_id`, dan timestamp. Kombinasi `user_id` + `project_id` harus unique agar satu pengguna tidak dapat memfavoritkan proyek yang sama berkali-kali.

### 6.4 Aturan integritas dan indeks

- Semua foreign key harus mengarah ke primary key yang benar.
- Gunakan unique constraint untuk email, slug, dan pasangan pivot yang tidak boleh duplikat.
- Tambahkan index untuk kolom pencarian/filter yang sering digunakan, seperti `projects.status`, `projects.category_id`, `projects.owner_id`, dan kombinasi kolom relevan.
- Tentukan perilaku `cascade`, `restrict`, atau `set null` secara eksplisit. Jangan menerapkan cascade delete secara membabi buta pada data yang perlu dipertahankan sebagai riwayat.
- Pertimbangkan soft delete untuk proyek atau profil bila penghapusan permanen tidak diinginkan.
- Gunakan transaksi database untuk proses multi-tabel, misalnya menerima lamaran sekaligus menambahkan anggota tim.
- Gunakan migration sebagai satu-satunya cara perubahan skema yang dibagikan kepada tim; hindari perubahan manual hanya pada database lokal.

## 7. Rancangan API Awal

> Endpoint di bagian ini merupakan rancangan kontrak. Implementasi aktual harus mengikuti keputusan autentikasi dan route yang disepakati serta didokumentasikan pada `docs/api-documentation.md`.

### 7.1 Aturan umum API

- Prefix endpoint data: `/api`.
- Format request/response: JSON, kecuali endpoint upload file.
- Sertakan header `Accept: application/json` pada request JavaScript.
- Gunakan HTTP status code secara konsisten.
- Gunakan Laravel API Resources untuk response resource jika bentuk data mulai kompleks.
- Gunakan pagination untuk daftar proyek dan daftar data yang berpotensi panjang.
- Jangan mengekspos password, session identifier, token internal, atau field privat.
- Validasi tetap dilakukan di backend meskipun frontend juga memvalidasi input.

### 7.2 Autentikasi dan session

Karena halaman frontend dan Laravel ditargetkan berjalan dalam satu aplikasi/domain, pendekatan yang direkomendasikan adalah **Laravel Sanctum SPA authentication berbasis session-cookie**, bukan menyimpan bearer token di `localStorage`.

Alur konseptual:

1. Browser menginisialisasi CSRF cookie melalui `GET /sanctum/csrf-cookie`.
2. Browser mengirim kredensial ke endpoint login/registrasi yang ditangani Laravel dengan session authentication.
3. Request ke API selanjutnya membawa session cookie dan perlindungan CSRF sesuai metode HTTP.
4. Endpoint API privat menggunakan middleware `auth:sanctum`.
5. Logout mengakhiri session dan menginvalidasi session token sesuai mekanisme Laravel.

Untuk menjaga konvensi Laravel, endpoint session login/register/logout dapat ditempatkan pada `routes/web.php` (contoh `/login`, `/register`, `/logout`), sedangkan endpoint data diletakkan pada `routes/api.php`. Jika tim memilih semua endpoint auth berada di `/api`, konfigurasi stateful middleware, CSRF, dan session harus diuji secara eksplisit sebelum frontend diintegrasikan.

**Catatan implementasi:** Laravel 13 Sanctum SPA membutuhkan konfigurasi stateful domain dan middleware `statefulApi()` pada `bootstrap/app.php` untuk request API first-party. Pastikan host dan port lokal konsisten selama pengembangan. Jangan mencampur URL `localhost` dan `127.0.0.1` secara acak karena cookie/session dapat berbeda.

### 7.3 Daftar endpoint yang direncanakan

#### Authentication

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/sanctum/csrf-cookie` | Inisialisasi CSRF cookie | Publik |
| POST | `/register` | Membuat akun baru | Publik |
| POST | `/login` | Login dan membuat session | Publik |
| POST | `/logout` | Mengakhiri session | Login |
| GET | `/api/me` | Mengambil user yang sedang login | Login |

#### Profile & user skills

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/api/profile` | Mengambil profil pengguna aktif | Login |
| PATCH | `/api/profile` | Memperbarui profil pengguna aktif | Login |
| GET | `/api/users/{id}` | Melihat profil publik pengguna | Sesuai kebijakan publikasi |
| GET | `/api/skills` | Mengambil daftar master skill | Publik/Login sesuai kebutuhan |
| PUT | `/api/profile/skills` | Mengganti daftar skill pengguna | Login |
| GET | `/api/interests` | Mengambil daftar master minat | Publik/Login sesuai kebutuhan |
| PUT | `/api/profile/interests` | Mengganti daftar minat pengguna | Login |

#### Projects

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/api/projects` | Daftar proyek dan filter/pencarian | Publik atau login sesuai kebijakan |
| POST | `/api/projects` | Membuat proyek | Login |
| GET | `/api/projects/{id}` | Detail proyek | Sesuai status/visibilitas proyek |
| PATCH | `/api/projects/{id}` | Memperbarui proyek | Owner/role berwenang |
| DELETE | `/api/projects/{id}` | Menghapus/mengarsipkan proyek | Owner/role berwenang |
| GET | `/api/my/projects` | Proyek yang dibuat atau diikuti user | Login |

Parameter query yang dapat dipertimbangkan untuk `GET /api/projects`: `search`, `category`, `status`, `work_mode`, `skill`, `page`, dan `per_page`. Parameter final mengikuti filter pada UI.

#### Team & membership

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/api/projects/{id}/members` | Melihat anggota proyek | Sesuai kebijakan proyek |
| DELETE | `/api/projects/{id}/members/{userId}` | Mengeluarkan anggota | Owner/role berwenang |
| PATCH | `/api/projects/{id}/members/{userId}` | Mengubah role anggota | Owner/role berwenang |

#### Applications

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| POST | `/api/projects/{id}/applications` | Mengajukan diri untuk bergabung | Login |
| GET | `/api/my/applications` | Melihat lamaran milik user | Login |
| GET | `/api/projects/{id}/applications` | Melihat lamaran proyek | Owner/role berwenang |
| PATCH | `/api/applications/{id}` | Menerima/menolak lamaran atau mengubah status sesuai aturan | Owner/role berwenang atau pemilik lamaran untuk withdraw |

#### Invitations

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| POST | `/api/projects/{id}/invitations` | Mengirim undangan proyek | Owner/role berwenang |
| GET | `/api/my/invitations` | Melihat undangan yang diterima | Login |
| PATCH | `/api/invitations/{id}` | Menerima/menolak undangan | Invitee |

#### Favorites & matching

| Method | Endpoint | Fungsi | Akses |
|---|---|---|---|
| GET | `/api/favorites` | Daftar proyek favorit | Login |
| POST | `/api/projects/{id}/favorite` | Menambahkan favorit | Login |
| DELETE | `/api/projects/{id}/favorite` | Menghapus favorit | Login |
| GET | `/api/matches` | Rekomendasi proyek untuk user | Login |

### 7.4 Standar response JSON

Contoh response sukses:

```json
{
  "data": {
    "id": 12,
    "title": "Marketplace UMKM",
    "status": "open"
  },
  "message": "Project retrieved successfully"
}
```

Contoh validation error Laravel:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title": ["The title field is required."]
  }
}
```

Format tersebut adalah contoh untuk menyamakan pemahaman. Tim perlu menyepakati format akhir, termasuk pagination dan error code, sebelum API digunakan oleh banyak halaman.

### 7.5 HTTP status code

| Code | Makna/penggunaan |
|---|---|
| `200` | Request berhasil |
| `201` | Resource berhasil dibuat |
| `204` | Operasi berhasil tanpa body response |
| `401` | Belum terautentikasi |
| `403` | Terautentikasi tetapi tidak memiliki izin |
| `404` | Resource tidak ditemukan |
| `409` | Konflik state/duplikasi yang relevan |
| `422` | Validasi request gagal |
| `500` | Kesalahan server yang tidak terduga |

## 8. Aturan Business Logic yang Perlu Disepakati

### 8.1 Proyek

- Setiap proyek memiliki satu `owner`.
- Hanya owner atau role yang diberi otorisasi yang boleh mengubah detail proyek.
- Proyek dengan status `draft` tidak tampil pada pencarian publik.
- Proyek `open` dapat menerima pengajuan selama kapasitas belum terpenuhi.
- Transisi ke `in_progress`, `completed`, atau `archived` harus mengikuti aturan yang disepakati.
- Penghapusan proyek perlu diputuskan: hard delete atau soft delete/archive.

### 8.2 Keanggotaan dan aplikasi

- Satu user tidak boleh tercatat dua kali sebagai anggota pada proyek yang sama.
- User tidak boleh mengajukan diri ke proyek yang sama berulang kali dalam status `pending`.
- Saat aplikasi diterima, sistem memastikan kapasitas tim masih tersedia.
- Penerimaan aplikasi dan penambahan anggota harus berada dalam satu database transaction.
- Owner tidak dapat mengajukan diri ke proyek miliknya sendiri.
- Aturan apakah anggota dapat keluar sendiri dan bagaimana riwayatnya disimpan harus ditetapkan sebelum implementasi.

### 8.3 Undangan

- Hanya owner atau role berwenang yang boleh mengirim undangan.
- Invitee hanya dapat merespons undangan miliknya.
- Undangan yang sudah diterima/ditolak tidak boleh diproses ulang tanpa aturan eksplisit.
- Menerima undangan harus memeriksa kapasitas dan keanggotaan yang sudah ada.

### 8.4 Matching/rekomendasi

Matching versi pertama sebaiknya berbasis aturan yang sederhana, transparan, dan mudah diuji, misalnya:

- Kesesuaian skill pengguna dengan skill yang dibutuhkan proyek.
- Kesesuaian minat pengguna dengan kategori/deskripsi proyek.
- Status proyek harus masih menerima anggota.
- Kapasitas tim masih tersedia.

Bobot dan rumus skor **belum ditetapkan** dalam dokumen ini. Tim produk harus menentukan apakah hasil matching berupa urutan rekomendasi, persentase kecocokan, atau label kecocokan. Jangan menampilkan angka persentase sebagai fakta sebelum rumusnya disepakati dan diuji.

## 9. Integrasi Frontend dengan API

### 9.1 Prinsip integrasi

- Gunakan relative URL seperti `/api/projects` bila frontend dan backend berjalan pada origin yang sama.
- Buat satu helper request agar konfigurasi tidak diulang pada setiap file halaman.
- Kirim `Accept: application/json` dan `Content-Type: application/json` untuk request JSON.
- Untuk session-cookie Sanctum, gunakan konfigurasi credential yang sesuai dan kirim CSRF token pada request yang memerlukan.
- Tangani response `401`, `403`, `419`, `422`, dan `500` secara eksplisit.
- Jangan menyimpan password, session cookie, atau token autentikasi ke `localStorage`.
- `localStorage` hanya boleh digunakan untuk preferensi UI non-sensitif yang memang tidak perlu disinkronkan ke server.

### 9.2 Contoh helper konseptual

```javascript
async function apiRequest(url, options = {}) {
  const response = await fetch(url, {
    credentials: 'same-origin',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      ...(options.headers || {})
    },
    ...options
  });

  const contentType = response.headers.get('content-type') || '';
  const payload = contentType.includes('application/json')
    ? await response.json()
    : null;

  if (!response.ok) {
    const error = new Error(payload?.message || 'Request gagal.');
    error.status = response.status;
    error.payload = payload;
    throw error;
  }

  return payload;
}
```

Contoh di atas adalah kerangka awal. Sebelum digunakan untuk Sanctum, tambahkan proses CSRF cookie dan pengiriman header `X-XSRF-TOKEN` sesuai dokumentasi Laravel serta konfigurasi aplikasi. Jangan menganggap helper ini sudah mencakup seluruh kebutuhan keamanan session.

### 9.3 Menghapus data simulasi

Data contoh dalam JavaScript boleh dipertahankan sementara untuk styling dan pengembangan UI, tetapi harus:

- Diberi penanda jelas sebagai dummy/mock data.
- Tidak menjadi fallback diam-diam ketika API gagal.
- Dihapus atau dipisahkan dari build final.
- Diganti dengan data dari API pada setiap modul setelah integrasi selesai.

## 10. Standar Kerja Git dan Kolaborasi Tim

### 10.1 Branch strategy

- `main`: branch stabil; hanya menerima perubahan yang sudah direview.
- `develop` (opsional): branch integrasi jika frekuensi kolaborasi meningkat dan tim membutuhkan tahap QA bersama.
- `feature/<nama-fitur>`: pengembangan fitur.
- `fix/<nama-bug>`: perbaikan bug.
- `refactor/<area>`: restrukturisasi tanpa perubahan perilaku yang tidak direncanakan.
- `docs/<topik>`: perubahan dokumentasi.

Jika tim memilih workflow sederhana, branch fitur dapat dibuat dari `main` dan digabung melalui Pull Request.

### 10.2 Alur kerja setiap tugas

```text
Update branch dasar
      -> Buat branch tugas
      -> Implementasi
      -> Jalankan test
      -> Commit perubahan
      -> Push branch
      -> Buat Pull Request
      -> Code review
      -> Perbaiki feedback
      -> Merge ke branch tujuan
      -> Sinkronisasi branch lokal
```

### 10.3 Konvensi commit

Gunakan pesan commit yang jelas, misalnya:

- `feat(auth): add user registration endpoint`
- `feat(projects): implement project creation`
- `fix(profile): validate profile update payload`
- `refactor(frontend): move profile page to blade`
- `docs(api): document project endpoints`
- `test(projects): add authorization feature tests`

### 10.4 Aturan pull request

Setiap Pull Request sebaiknya mencantumkan:

- Tujuan perubahan.
- Fitur/file yang diubah.
- Screenshot untuk perubahan UI.
- Endpoint atau database migration yang ditambahkan.
- Cara menguji perubahan.
- Risiko atau pekerjaan lanjutan.

Jangan menggabungkan perubahan yang belum dapat dijalankan atau mengandung secret. Migration harus diperiksa karena dampaknya berlaku untuk semua anggota tim.

### 10.5 File yang tidak boleh di-commit

- `.env` dan file konfigurasi lokal berisi secret.
- Credential database pribadi.
- API key atau token.
- File hasil build sementara yang tidak diperlukan.
- Database lokal berisi data pribadi/rahasia.

Pastikan `.gitignore` sudah mencakup file-file tersebut.

## 11. Testing dan Quality Assurance

### 11.1 Jenis pengujian

| Jenis test | Fokus |
|---|---|
| Unit test | Fungsi/aturan bisnis terisolasi, misalnya perhitungan matching |
| Feature/API test | Request endpoint, validasi, autentikasi, dan response |
| Authorization test | Owner, anggota, dan pengguna lain memiliki batas akses yang benar |
| Database test | Relasi, unique constraint, migration, dan transaksi |
| Frontend test manual | Interaksi form, navigasi, state loading/error, dan responsive layout |
| End-to-end test | Alur pengguna lengkap dari registrasi sampai menggunakan fitur proyek |

### 11.2 Skenario minimum

1. Pengguna berhasil mendaftar dengan data valid.
2. Registrasi ditolak bila email sudah digunakan atau input tidak valid.
3. Pengguna dapat login dan logout.
4. Pengguna yang belum login tidak dapat mengakses endpoint privat.
5. Pengguna dapat melihat dan memperbarui profil sendiri.
6. Pengguna A tidak dapat mengubah profil pengguna B.
7. Pengguna dapat membuat proyek.
8. Pengguna lain dapat melihat proyek yang memang dipublikasikan.
9. Pengguna yang bukan owner tidak dapat mengubah/menghapus proyek orang lain.
10. Pengajuan bergabung tidak dapat dibuat berulang kali dalam status pending.
11. Penerimaan aplikasi tidak melebihi kapasitas proyek.
12. Favorit tidak dapat diduplikasi untuk user dan proyek yang sama.
13. Matching tidak merekomendasikan proyek yang tidak lagi menerima anggota.
14. UI menampilkan pesan yang tepat saat API mengembalikan error.
15. Data yang tersimpan tetap tersedia setelah browser di-refresh.

### 11.3 Definisi Done

Sebuah fitur dianggap selesai apabila:

- Implementasi sesuai kebutuhan dan alur UI.
- Validasi backend tersedia.
- Otorisasi sesuai peran pengguna.
- Response API terdokumentasi.
- Test minimum tersedia dan lulus.
- UI menangani loading, sukses, kosong, dan error.
- Tidak ada credential atau debug output yang ikut ter-commit.
- Pull Request sudah direview dan digabung ke branch yang ditentukan.

## 12. Dokumentasi Proyek yang Wajib Dipelihara

| Dokumen | Isi | Penanggung jawab yang disarankan |
|---|---|---|
| `README.md` | Deskripsi proyek, stack, instalasi, cara menjalankan | Project maintainer |
| `docs/Kolaboo_Project_Roadmap.md` | Roadmap dan aturan pengembangan | Seluruh tim / koordinator |
| `docs/database-design.md` | ERD, tabel, kolom, relasi, dan keputusan database | Backend/database owner |
| `docs/api-documentation.md` | Endpoint, parameter, contoh request/response, status code | Backend owner |
| `docs/user-flows.md` | Alur pengguna dan aturan bisnis | Product/UI owner |
| `docs/testing-checklist.md` | Daftar test dan hasil QA | QA/reviewer |

Dokumentasi harus diperbarui bersamaan dengan perubahan fitur. Jangan membiarkan endpoint, skema, dan implementasi berbeda dari dokumen.

## 13. Pembagian Tanggung Jawab Tim

Nama anggota dan pembagian final ditentukan oleh tim. Pembagian berikut adalah rekomendasi berdasarkan area kerja, bukan penetapan individu.

| Peran | Tanggung jawab |
|---|---|
| Project coordinator | Menjaga roadmap, prioritas, dependensi, dan komunikasi tim |
| Frontend owner | Migrasi Blade, CSS, JavaScript, API integration, dan UI state |
| Backend owner | Controller, service/business logic, validasi, autentikasi, dan API |
| Database owner | ERD, migration, relasi, constraint, factory, dan seeder |
| QA/reviewer | Test scenario, regression test, code review, dan pencatatan bug |

Satu orang dapat memegang lebih dari satu peran. Namun, untuk perubahan penting seperti autentikasi, migration, dan otorisasi, usahakan ada anggota lain yang melakukan review.

## 14. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| UI lama dan kebutuhan backend tidak cocok | Perubahan desain/fitur berulang | Audit halaman dan form sebelum finalisasi database |
| Semua fitur dikerjakan bersamaan | Konflik file dan integrasi sulit | Pecah tugas berdasarkan modul dan dependensi |
| Migration berbeda antaranggota | Database lokal tidak konsisten | Seluruh perubahan skema melalui migration yang di-commit |
| Autentikasi session salah konfigurasi | Login tidak konsisten atau request 401/419 | Tetapkan satu domain/port lokal dan uji Sanctum dari awal |
| Otorisasi hanya dilakukan di frontend | Data dapat dimanipulasi melalui request langsung | Terapkan Policy dan test akses di backend |
| Data dummy tertinggal | UI menampilkan data yang tidak sesuai database | Buat checklist penghapusan mock data per modul |
| Scope bertambah terus | MVP tidak selesai | Catat fitur tambahan di backlog dan prioritaskan alur inti |
| Secret masuk repository | Risiko keamanan | `.env` di-ignore, gunakan `.env.example` tanpa nilai rahasia |

## 15. Backlog Awal dan Urutan Prioritas

Urutan berikut menjadi rekomendasi prioritas implementasi:

| Prioritas | Modul | Dependensi |
|---|---|---|
| P0 | Setup repo, environment, audit halaman | Tidak ada |
| P0 | ERD, migration, model, seeder | Audit kebutuhan data |
| P0 | Registrasi, login, logout, current user | Database dan konfigurasi session |
| P0 | Profil, skill, dan minat | Authentication dan database |
| P0 | CRUD proyek dan detail proyek | Authentication dan database |
| P1 | Pencarian/filter proyek | Project CRUD dan index database |
| P1 | Lamaran bergabung dan approval | Project CRUD dan membership rules |
| P1 | Pengelolaan anggota dan role | Membership rules |
| P1 | Favorit proyek | Authentication dan project listing |
| P1 | Matching dasar | Data profil, skill, minat, dan proyek |
| P2 | Undangan anggota | Membership rules |
| P2 | Notifikasi, chat, dan fitur lanjutan | Arsitektur inti stabil dan kebutuhan tervalidasi |

Prioritas P0/P1/P2 dapat disesuaikan oleh tim setelah semua user flow dan kriteria tugas/produk dikonfirmasi.

## 16. Keputusan yang Harus Difinalisasi Tim

Sebelum implementasi fitur bisnis dimulai, tim perlu mencatat keputusan berikut pada issue atau dokumen desain:

1. Apakah halaman proyek dapat dilihat publik tanpa login?
2. Apakah satu proyek boleh memiliki lebih dari satu role pengelola?
3. Apakah owner dicatat di `project_members` atau hanya melalui `projects.owner_id`?
4. Apakah anggota dapat keluar sendiri dari proyek?
5. Apakah lamaran boleh diajukan kembali setelah ditolak?
6. Apakah undangan anggota wajib ada pada versi MVP?
7. Apakah proyek yang selesai dihapus, diarsipkan, atau tetap dapat dilihat?
8. Apakah kategori proyek menggunakan master table?
9. Informasi profil mana yang publik dan mana yang privat?
10. Bagaimana rumus matching dan bagaimana hasilnya ditampilkan di UI?
11. Apakah verifikasi email dan reset password termasuk scope versi pertama?
12. Apakah upload avatar atau lampiran proyek termasuk scope MVP?

Keputusan tersebut tidak boleh hanya tersimpan dalam percakapan. Catat hasil final beserta tanggal dan penanggung jawabnya.

## 17. Checklist Milestone Proyek

### Milestone A — Fondasi siap

- [ ] Semua anggota dapat menjalankan repository.
- [ ] Branch workflow disepakati.
- [ ] Struktur folder target disepakati.
- [ ] Inventaris halaman tersedia.

### Milestone B — Desain sistem siap

- [ ] User flow inti disepakati.
- [ ] ERD final direview.
- [ ] Data dictionary tersedia.
- [ ] Kontrak API awal disepakati.

### Milestone C — Backend inti siap

- [ ] Migration dan seeder lulus.
- [ ] Authentication berjalan.
- [ ] Profile dan skills berjalan.
- [ ] Project CRUD berjalan.
- [ ] Membership/application berjalan.

### Milestone D — Integrasi siap

- [ ] Halaman prioritas telah menjadi Blade.
- [ ] API helper digunakan secara konsisten.
- [ ] Data dummy telah digantikan data server.
- [ ] Alur inti dapat dilakukan melalui UI.

### Milestone E — Rilis siap

- [ ] Automated test lulus.
- [ ] Manual QA selesai.
- [ ] Security review selesai.
- [ ] Deployment dan backup terdokumentasi.

## 18. Referensi Teknis Resmi

Gunakan dokumentasi resmi berikut sebagai referensi implementasi. Periksa versi dokumentasi yang sesuai dengan versi dependency di repository.

- [Laravel 13 — Sanctum](https://laravel.com/docs/13.x/sanctum) — session-cookie SPA authentication, CSRF, stateful domains, dan API protection.
- [Laravel 13 — Authentication](https://laravel.com/docs/13.x/authentication) — autentikasi Laravel dan pemilihan pendekatan yang sesuai.
- [Laravel 13 — Migrations](https://laravel.com/docs/13.x/migrations) — pengelolaan skema database melalui migration.
- [Laravel 13 — Authorization](https://laravel.com/docs/13.x/authorization) — Gates dan Policies untuk hak akses.
- [Laravel 13 — Database](https://laravel.com/docs/13.x/database) — konfigurasi koneksi dan interaksi database.

---

## 19. Penutup

Pengembangan Kolaboo dilakukan secara bertahap dengan menjaga agar desain frontend yang sudah ada tetap dapat dimanfaatkan. Prioritas pertama adalah memastikan seluruh anggota bekerja pada lingkungan dan struktur yang sama. Setelah itu tim memetakan halaman dan kebutuhan data, menyepakati ERD serta kontrak API, membangun backend, mengintegrasikannya ke frontend, lalu melakukan pengujian dan deployment.

**Prinsip utama:** jangan menganggap sebuah fitur selesai hanya karena tampilannya sudah ada. Fitur baru dianggap selesai ketika alur UI, backend, database, validasi, otorisasi, dan pengujiannya berjalan secara konsisten.

