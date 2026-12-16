# Test Report Fase 6

Tanggal: 16 Desember 2026
Environment lokal: Windows, PHP 8.3.35, Laravel 13.17, SQLite testing, Docker 29.9.3.

## Automated test

Perintah:

```powershell
cd backend
php artisan test --compact
vendor\bin\pint --test
```

Hasil terakhir:

- **66 test lulus**
- **295 assertion**
- **Pint lulus**

### Cakupan test

| File | Fokus |
|---|---|
| `DomainModelTest.php` | Relasi, enum, aturan model |
| `DatabaseSeederTest.php` | Data master dan data demo |
| `AuthTest.php` | Register, login, logout, akses guest |
| `ProfileTest.php` | Profil, skill, minat, pengalaman, portofolio, publik/privat |
| `MatchingTest.php` | Formula role fit, team matching, complementarity |
| `ProjectTest.php` | CRUD proyek, pencarian, filter, favorit, otorisasi |
| `ApplicationTest.php` | Lamar, batalkan, terima, tolak, reapply |
| `InvitationTest.php` | Undang, terima, tolak, anggota tim |
| `DashboardTest.php` | Rekomendasi dan ringkasan beranda |
| `ApiTest.php` | Auth API, rekomendasi peran, matching tim, favorit |
| `SmokeTest.php` | Semua halaman utama hasil seed |
| `SecurityHardeningTest.php` | Header keamanan, HSTS, rate limit, redirect root, API user tanpa password |
| `ExampleTest.php` | Redirect guest ke login |

## Uji production lokal (Docker + MySQL)

Langkah yang dijalankan:

1. `docker build -t kolaboo:prod .`
2. Jalankan `mysql:8.4` dengan database `kolaboo`.
3. Jalankan image production dengan `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION=mysql`, `SEED_DEMO=true`.
4. Entrypoint menjalankan optimize, 20 migration MySQL, seed master dan demo, lalu Apache.

Hasil smoke:

| Pemeriksaan | Hasil |
|---|---|
| `GET /up` | 200 |
| `GET /login` | 200 |
| `POST /login` akun `yanto@kolaboo.test` | Redirect dan dashboard 200 |
| Dashboard memuat teks Beranda | YA |
| `GET /assets/css/style.css` | 200 |
| Header `X-Frame-Options` | `SAMEORIGIN` |
| Header `X-Content-Type-Options` | `nosniff` |
| Jumlah user di MySQL | 12 |
| `GET /api/roles/recommendations` dengan session same-origin | 200, ada `data` |
| Log migration + seed | Selesai tanpa error |
| Apache start | Berjalan pada port container tanpa warning `ServerName` |
| Upload avatar via form production | 302 ke `/profil`, file tersimpan di `avatars/` |
| Akses avatar via `/storage/...` | 200 `image/png` |
| Restart container dengan volume | Avatar tetap 200 setelah restart |

## Bug yang ditemukan dan ditangani selama pengembangan

- Seeder proyek tidak menutup peran yang sudah penuh; diperbaiki agar status peran menjadi `closed` saat slot terisi.
- Role-fit fixture test awal tidak sesuai formula; test dan perhitungan diselaraskan.
- Format kode model lama belum sesuai Pint; dirapikan.
- Route closure menghalangi `route:cache`; diganti controller `HomeController` dan `Api\UserController`.
- Warning Apache `ServerName` pada container; ditambahkan `ServerName localhost`.
- `composer audit` timeout ke Packagist saat pemeriksaan lokal; dicatat sebagai pemeriksaan manual lanjutan.

## Manual checklist setelah live deploy

Isi setelah URL Railway aktif:

- [ ] `/up` 200 melalui HTTPS
- [ ] Login 12 akun demo
- [ ] Registrasi akun baru
- [ ] Edit profil dan upload avatar
- [ ] Avatar tetap ada setelah redeploy
- [ ] Buat/edit/hapus proyek
- [ ] Non-owner mendapat 403
- [ ] Pencarian dan filter proyek
- [ ] Favorit via AJAX + toast
- [ ] Lamar peran dan terima lamaran
- [ ] Undang anggota dan respons undangan
- [ ] Rekomendasi peran dan tim tampil
- [ ] API same-origin berhasil
- [ ] Halaman 404 tanpa stack trace
- [ ] Tampilan desktop dan mobile rapi
- [ ] Log Railway tanpa error kritis
- [ ] Tidak ada permintaan kartu/biaya di Railway
