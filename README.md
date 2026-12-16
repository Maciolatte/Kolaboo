# Kolaboo

Smart Project Team Matchmaking berbasis Role Recommendation, Skill Coverage, dan Skill Complementarity.

Kolaboo membantu mahasiswa menemukan peran yang sesuai dengan skill, minat, pengalaman, dan portofolio, lalu menyusun komposisi tim proyek yang saling melengkapi.

## Fitur MVP

- Registrasi, login, logout, dan profil publik/privat.
- Profil dengan skill berlevel, minat, pengalaman, portofolio, dan avatar.
- Rekomendasi peran dengan skor dan alasan yang bisa dijelaskan.
- Jelajah, pencarian, filter, favorit, dan pembuatan proyek.
- Edit dan hapus proyek milik sendiri dengan otorisasi Policy.
- Lamaran peran, undangan anggota, penerimaan/penolakan, dan pengelolaan tim.
- Rekomendasi tim per slot peran dengan greedy matching dan skor complementarity.
- JSON API untuk rekomendasi peran, rekomendasi tim, dan toggle favorit.
- Helper JavaScript `window.KolabooApi` untuk request API same-origin (CSRF otomatis).

## Stack

- Laravel 13 (PHP 8.3+)
- Blade + CSS/JavaScript statis
- Laravel Sanctum (session-cookie, same-origin)
- SQLite untuk development lokal, MySQL untuk production
- Docker (PHP 8.3 Apache) untuk deployment

## Struktur

```text
Kolaboo/
  backend/     aplikasi Laravel
  docs/        roadmap, laporan, desain database, API, user flow
  frontend/    referensi UI statis lama (tidak dipakai runtime)
```

## Setup lokal

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://localhost:8000`.

Untuk reset data demo kapan saja:

```bash
php artisan migrate:fresh --seed
```

Database development memakai SQLite (`backend/database/database.sqlite`). Untuk MySQL, ubah variabel `DB_*` pada `.env` lalu jalankan migration ulang.

## Akun demo

Semua akun memakai password `password`.

| Email | Peran |
|---|---|
| yanto@kolaboo.test | Data Analyst (profil lengkap, punya favorit) |
| shafa@kolaboo.test | Pemilik Marketplace UMKM |
| rafi@kolaboo.test | Pemilik Dashboard Banjir Kota |
| laras@kolaboo.test | Pemilik Aplikasi Belajar Anak |
| dimas@kolaboo.test | Pemilik Prediksi Stok Toko |
| citra@kolaboo.test | UI/UX Designer, anggota Marketplace UMKM |
| budi@kolaboo.test | Frontend Developer, anggota Marketplace UMKM |
| cherry@kolaboo.test | Backend Developer, anggota Marketplace UMKM |
| dinda@kolaboo.test | Frontend Developer, anggota Dashboard Banjir Kota |
| gilang@kolaboo.test | Frontend Developer, anggota Aplikasi Belajar Anak |
| rani@kolaboo.test | Backend Developer, anggota Prediksi Stok Toko |
| leci@kolaboo.test | Data Analyst |

## Testing

```bash
cd backend
php artisan test
```

CI GitHub Actions menjalankan test otomatis pada setiap push/PR ke `main` (`.github/workflows/tests.yml`).

## Deployment

Production memakai Docker (`backend/Dockerfile`) dengan PHP 8.3 Apache dan MySQL. Target deploy yang direkomendasikan: **Railway Free + MySQL** dengan biaya Rp0 selama guardrail biaya diikuti.

Panduan lengkap ada di [dokumentasi deployment](docs/deployment.md).

## API

- `GET /api/roles/recommendations`
- `GET /api/projects/{slug}/matches` (khusus pemilik proyek)
- `POST /api/projects/{slug}/favorite`

Detail ada di [dokumentasi API](docs/api-documentation.md).

## Dokumentasi

- [Roadmap proyek](docs/Kolaboo_Project_Roadmap.md)
- [Desain database](docs/database-design.md)
- [Dokumentasi API](docs/api-documentation.md)
- [User flow dan aturan bisnis](docs/user-flows.md)
- [Audit frontend dan pemetaan halaman](docs/frontend-audit.md)
- [Deployment, backup, rollback, dan guardrail biaya](docs/deployment.md)
- [Security checklist](docs/security-checklist.md)
- [Test report Fase 6](docs/test-report.md)
- [Laporan proyek](docs/Kolaboo_Laporan.pdf)

## Catatan

Folder `frontend/` dipertahankan sebagai referensi desain selama migrasi. Aplikasi yang berjalan adalah `backend/`.
