# Deployment Kolaboo

Panduan deploy MVP Kolaboo ke **Railway Free + MySQL** dengan biaya **Rp0** selama guardrail biaya diikuti.

## Ringkasan

- Platform: Railway Free plan, Dockerfile di `backend/Dockerfile`.
- Database: MySQL service dari Railway.
- Domain: domain gratis `*.up.railway.app` dengan HTTPS otomatis.
- Avatar: volume Railway di `/var/www/html/storage/app/public`.
- Auto deploy: setiap push ke branch `main` GitHub.
- Biaya: kredit usage $5/bulan, tanpa kartu kredit. Jika kredit habis, service berhenti sementara dan tidak menagih otomatis.

## File deployment

| File | Fungsi |
|---|---|
| `backend/Dockerfile` | PHP 8.3 Apache, ekstensi `pdo_mysql`, `mbstring`, `zip`, `opcache`, document root `public/` |
| `backend/docker/apache.conf` | Virtual host Apache pada port dari env `PORT` |
| `backend/docker/entrypoint.sh` | `storage:link`, cache optimize, migration, seed opsional, start Apache |
| `backend/.dockerignore` | Mengeluarkan `.env`, `vendor`, SQLite, test, konfigurasi lokal |
| `backend/.env.production.example` | Contoh variabel production tanpa secret asli |
| `.github/workflows/tests.yml` | CI test otomatis di GitHub Actions |

## Uji production lokal dengan Docker

Jalankan dari `backend/`:

```powershell
docker build -t kolaboo:prod .
docker network create kolaboo-test-net
docker run -d --name kolaboo-mysql-test --network kolaboo-test-net `
  -e MYSQL_DATABASE=kolaboo -e MYSQL_ROOT_PASSWORD=secret `
  -e MYSQL_USER=kolaboo -e MYSQL_PASSWORD=secret mysql:8.4
```

Tunggu MySQL siap, lalu buat APP_KEY:

```powershell
php artisan key:generate --show
```

Jalankan aplikasi:

```powershell
docker run -d --name kolaboo-app-test --network kolaboo-test-net -p 8088:8080 `
  -e PORT=8080 -e APP_ENV=production -e APP_DEBUG=false `
  -e APP_KEY="base64:GANTI_DENGAN_OUTPUT_KEY" `
  -e APP_URL=http://localhost:8088 `
  -e DB_CONNECTION=mysql -e DB_HOST=kolaboo-mysql-test -e DB_PORT=3306 `
  -e DB_DATABASE=kolaboo -e DB_USERNAME=kolaboo -e DB_PASSWORD=secret `
  -e CACHE_STORE=database -e SESSION_DRIVER=database -e QUEUE_CONNECTION=database `
  -e SESSION_SECURE_COOKIE=false `
  -e SANCTUM_STATEFUL_DOMAINS=localhost:8088,127.0.0.1:8088 `
  -e SEED_DEMO=true kolaboo:prod
```

Cek:

```powershell
docker logs kolaboo-app-test
```

Buka `http://localhost:8088`. Login `yanto@kolaboo.test` / `password`.

Cleanup:

```powershell
docker rm -f kolaboo-app-test kolaboo-mysql-test
docker network rm kolaboo-test-net
```

## Deploy ke Railway

### 1. Buat akun dan project

1. Buka `https://railway.com` dan login dengan GitHub.
2. Pastikan workspace berada di **Free plan** dan tidak memasukkan kartu kredit.
3. Klik **New Project**.
4. Pilih **Deploy from GitHub repo**.
5. Pilih repo `Maciolatte/Kolaboo`.
6. Jika diminta memilih branch, pilih `main`.
7. Buka service aplikasi, masuk **Settings > Source**.
8. Isi **Root Directory** dengan `backend`.
9. Pastikan Railway mendeteksi `Dockerfile` di folder tersebut.

### 2. Tambah MySQL

1. Di project yang sama, klik **New > Database > MySQL**.
2. Tunggu service MySQL aktif.
3. Buka service MySQL, catat nilai dari tab **Variables**:
   - `MYSQLHOST`
   - `MYSQLPORT`
   - `MYSQLDATABASE`
   - `MYSQLUSER`
   - `MYSQLPASSWORD`
4. Jangan menyalin nilai password ke chat, screenshot, atau file repo.

### 3. Tambah volume avatar

1. Buka service aplikasi Kolaboo.
2. Masuk **Settings > Volumes**.
3. Tambah volume dengan mount path:

```text
/var/www/html/storage/app/public
```

### 4. Isi environment aplikasi

Buka service aplikasi > **Variables**. Tambahkan:

| Variable | Nilai |
|---|---|
| `APP_NAME` | `Kolaboo` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | hasil `php artisan key:generate --show` dari lokal |
| `APP_URL` | URL Railway nanti, misalnya `https://kolaboo-production.up.railway.app` |
| `APP_LOCALE` | `id` |
| `APP_FALLBACK_LOCALE` | `en` |
| `APP_FAKER_LOCALE` | `id_ID` |
| `LOG_CHANNEL` | `stack` |
| `LOG_LEVEL` | `warning` |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `MYSQLHOST` dari service MySQL |
| `DB_PORT` | `MYSQLPORT` dari service MySQL |
| `DB_DATABASE` | `MYSQLDATABASE` dari service MySQL |
| `DB_USERNAME` | `MYSQLUSER` dari service MySQL |
| `DB_PASSWORD` | `MYSQLPASSWORD` dari service MySQL |
| `SESSION_DRIVER` | `database` |
| `SESSION_SECURE_COOKIE` | `true` |
| `SESSION_DOMAIN` | `null` |
| `SESSION_HTTP_ONLY` | `true` |
| `SESSION_SAME_SITE` | `lax` |
| `CACHE_STORE` | `database` |
| `QUEUE_CONNECTION` | `database` |
| `FILESYSTEM_DISK` | `local` |
| `MAIL_MAILER` | `log` |
| `SANCTUM_STATEFUL_DOMAINS` | domain Railway tanpa `https://` |
| `SEED_DEMO` | `true` untuk deploy pertama |

Catatan:
- Railway otomatis menyediakan `PORT`; jangan menimpanya.
- `APP_KEY` boleh berbeda dari lokal, yang penting valid dan tidak dibagikan.
- Jika memakai variable reference Railway, contoh: `${{MySQL.MYSQLHOST}}` dan seterusnya. Jika nama service berbeda, sesuaikan.

### 5. Generate domain HTTPS

1. Buka service aplikasi > **Settings > Networking**.
2. Klik **Generate Domain** pada bagian HTTP.
3. Copy URL `https://...up.railway.app`.
4. Set `APP_URL` ke URL tersebut.
5. Set `SANCTUM_STATEFUL_DOMAINS` ke host-nya saja, tanpa `https://`, misalnya `kolaboo-production.up.railway.app`.
6. Redeploy jika Railway belum otomatis restart.

### 6. Deploy pertama

Saat container start, entrypoint akan:

1. Membuat `public/storage` symlink.
2. Menjalankan `php artisan optimize`.
3. Menjalankan `php artisan migrate --force`.
4. Menjalankan `php artisan db:seed --force` jika `SEED_DEMO=true`.
5. Menjalankan Apache pada port Railway.

Cek log deploy sampai muncul Apache berjalan. Buka:

```text
https://DOMAIN-RAILWAY/up
```

Harus mengembalikan status 200.

### 7. Matikan seed ulang

Setelah deploy pertama berhasil dan akun demo masuk:

1. Ubah `SEED_DEMO=false` di Variables.
2. Redeploy.
3. Deploy berikutnya hanya menjalankan migration, tidak mereset password/data demo.

## Guardrail biaya Rp0

- Jangan memasukkan kartu kredit atau metode pembayaran.
- Jangan klik upgrade ke Hobby/Pro.
- Jangan tambah custom domain; pakai domain `*.up.railway.app`.
- Cukup 1 project dengan 2 service: aplikasi + MySQL.
- Jangan menambah replica, worker berbayar, atau service lain.
- Service free tidur setelah idle 5–10 menit. Saat presentasi, buka URL 1–2 menit lebih awal.
- Cek halaman billing Railway sebelum dan sesudah deploy. Jika muncul permintaan kartu atau biaya, hentikan deploy dan gunakan opsi lokal/Docker atau Render + Neon.
- Setelah tugas selesai, hapus project Railway: app, MySQL, dan volume.

## Verifikasi setelah deploy

- `/up` mengembalikan 200.
- `/login` memuat CSS dan JS tanpa error.
- Login 12 akun demo.
- Registrasi akun baru.
- Edit profil, skill, minat, pengalaman, portofolio, avatar.
- Buat, edit, hapus proyek; cek akses non-owner.
- Favorit via tombol AJAX.
- Lamar peran, terima/tolak lamaran, undang anggota.
- Rekomendasi peran di beranda dan rekomendasi tim di halaman kelola.
- API:
  - `GET /api/roles/recommendations`
  - `GET /api/projects/{slug}/matches`
  - `POST /api/projects/{slug}/favorite`
- Akses `/proyek/tidak-ada` harus 404 tanpa stack trace.
- Akses halaman terlarang harus 403.
- Upload avatar, restart/redeploy service, pastikan avatar tetap ada.
- Cek tampilan desktop dan mobile.
- Cek log Railway tidak memiliki error kritis.

## Rollback

1. Buka service aplikasi > **Deployments**.
2. Pilih deployment sebelumnya yang stabil.
3. Klik **Rollback**.
4. Rollback hanya mengembalikan kode. Perubahan database tidak otomatis kembali.
5. Hindari migration destruktif. Jika perlu rollback database, restore dari backup atau jalankan `php artisan migrate:rollback --step=1` secara sadar.

## Backup dan restore MySQL

### Backup lokal Docker

```powershell
docker exec kolaboo-mysql-test mysqldump -ukolaboo -psecret kolaboo > backup-kolaboo.sql
```

### Backup Railway

1. Buka service MySQL > **Networking** dan aktifkan public networking sementara, atau gunakan Railway CLI yang terhubung ke project.
2. Jalankan `mysqldump` dengan host, port, database, user, dan password publik MySQL.
3. Simpan file `.sql` di luar repo.
4. Matikan public networking lagi setelah backup.

Contoh:

```powershell
mysqldump -h HOST -P PORT -u USER -p DATABASE > backup-kolaboo.sql
```

### Restore

```powershell
mysql -h HOST -P PORT -u USER -p DATABASE < backup-kolaboo.sql
```

Untuk lokal Docker:

```powershell
Get-Content backup-kolaboo.sql | docker exec -i kolaboo-mysql-test mysql -ukolaboo -psecret kolaboo
```

## Pemeliharaan rutin

- Cek log deploy setelah push.
- Jalankan test lokal sebelum push: `php artisan test --compact`.
- Jangan commit `.env`, `database.sqlite`, `vendor`, atau secret Railway.
- Cek usage Railway dan pastikan tetap Free plan.
- Update dependency hanya setelah test lulus.
- Lakukan backup sebelum perubahan skema besar.

## Cleanup setelah tugas

1. Pastikan laporan/demo sudah selesai.
2. Buka Railway project > **Settings**.
3. Hapus service aplikasi, MySQL, dan volume.
4. Hapus project.
5. Pastikan tidak ada resource tersisa di dashboard Railway.
