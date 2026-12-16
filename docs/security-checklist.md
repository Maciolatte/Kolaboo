# Security Checklist Kolaboo

Checklist Fase 6 untuk environment demo/production.

## Status hardening

| Area | Status | Implementasi |
|---|---|---|
| Password hashing | OK | Cast `hashed` Laravel; password tidak dikembalikan JSON |
| Session fixation | OK | `session()->regenerate()` saat login/register; invalidate saat logout |
| Rate limit login/register | OK | `throttle:5,1` pada `POST /login` dan `POST /register` |
| Otorisasi proyek | OK | `ProjectPolicy`, `ProjectApplicationPolicy`, `ProjectInvitationPolicy` |
| CSRF form web | OK | `@csrf` pada form; API same-origin memakai CSRF token helper |
| Validasi input | OK | Form Request untuk auth, profil, proyek, lamaran, undangan |
| Upload avatar | OK | Validasi `image` dan maksimal 2 MB; simpan di disk `public` |
| Output escaping | OK | Blade `{{ }}` default escaping |
| Security headers | OK | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS saat HTTPS |
| Trusted proxy | OK | `trustProxies(at: '*')` untuk proxy Railway |
| Debug production | OK | Wajib `APP_DEBUG=false`, `APP_ENV=production` |
| Secret di repo | OK | `.env`, SQLite, `vendor`, key, dan data lokal di-ignore |
| Route cache | OK | Closure route diganti controller; `route:cache` berhasil |
| Database index | OK | Unique constraint dan index pada kolom status/relasi utama |
| Query eager loading | OK | Controller memuat relasi dengan `with()`/`load()` |

## Detail pemeriksaan

### Autentikasi dan session
- Password disimpan sebagai hash bcrypt.
- `User` menyembunyikan `password` dan `remember_token`.
- Login gagal mengembalikan pesan umum.
- Session ID diganti setelah login/register.
- Logout invalidasi session dan regenerate token CSRF.
- Cookie production: `SESSION_SECURE_COOKIE=true`, `HTTP_ONLY=true`, `SAME_SITE=lax`.
- `SANCTUM_STATEFUL_DOMAINS` harus berisi domain Railway tanpa protokol.

### Otorisasi
- Hanya pemilik yang boleh edit/hapus/kelola proyek.
- Hanya pelamar yang boleh membatalkan lamaran.
- Hanya pemilik proyek yang boleh menerima/menolak lamaran.
- Hanya penerima undangan yang boleh menerima/menolak undangan.
- API rekomendasi tim hanya untuk pemilik proyek.
- Test 403 tersedia di `ProjectTest`, `ApplicationTest`, `InvitationTest`, `ApiTest`.

### Input dan file
- Form Request menolak input tidak valid.
- Avatar dibatasi `image` dan `max:2048` KB.
- File avatar lama dihapus saat diganti.
- Tidak ada unggahan CV/arsip bebas.
- Nama file avatar di-generate Laravel, bukan nama asli user.

### Header keamanan
Middleware `App\Http\Middleware\SecurityHeaders` menambahkan:
- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=()`
- `Strict-Transport-Security: max-age=31536000; includeSubDomains` saat request HTTPS

### Database
- Unique index: `users.email`, `users.username`, `projects.slug`, `profiles.user_id`, pivot unik.
- Index status: proyek (`status`, `work_mode`, `category_id+status`, `owner_id+status`), peran proyek (`project_id+status`), anggota (`user_id+status`).
- Relasi utama memakai foreign key dan cascade/nullOnDelete sesuai desain.
- Pagination dipakai pada daftar proyek, lamaran, undangan, dan favorit.

## Residual risk yang disadari

- Akun demo memakai password publik `password`. Ini hanya untuk demo kampus, bukan data nyata.
- Email verification dan reset password di luar scope MVP.
- CSP ketat belum diaktifkan karena tampilan memakai inline style dari desain awal.
- Railway Free dapat tidur dan kredit usage bisa habis; ini risiko availability, bukan keamanan.
- `composer audit` belum berhasil dijalankan karena timeout jaringan Packagist saat pemeriksaan lokal. Jalankan ulang saat jaringan tersedia:

```powershell
cd backend
composer audit
```

- Backup otomatis tidak disediakan Free plan. Backup manual wajib sebelum perubahan besar.
