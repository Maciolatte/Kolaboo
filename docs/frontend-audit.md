# Audit Frontend Kolaboo

Dokumen ini menutup Fase 2 roadmap: inventaris 26 halaman HTML di `frontend/`, pemetaan ke halaman Blade yang aktif, serta keputusan untuk halaman yang ditunda. Folder `frontend/` tetap menjadi **referensi desain statis** dan tidak pernah dijalankan sebagai aplikasi produksi.

## Ringkasan

- Total halaman referensi: **26**.
- Sudah diimplementasikan penuh sebagai Blade: **17**.
- Sudah tercakup alur lain, tanpa halaman terpisah: **6** (status `Parsial`).
- Ditunda dari MVP: **3** (halaman marketing/statis).
- Semua halaman runtime memakai `layouts/app.blade.php` sehingga navigasi, toast, modal konfirmasi, dan aset konsisten.

## Matriks halaman

| Halaman referensi | Modul | Status | Implementasi runtime |
|---|---|---|---|
| `index.html` | Masuk | Selesai | `GET /login` (`auth/login.blade.php`) |
| `daftar.html` | Registrasi | Selesai | `GET /register` (`auth/register.blade.php`) |
| `beranda.html` | Dashboard | Selesai | `GET /beranda` (`beranda.blade.php`) |
| `profil.html` | Profil | Selesai | `GET /profil`, `PATCH /profil` |
| `profil-skill.html` | Profil | Selesai | `GET /profil/edit/skill`, `PUT /profil/skill` |
| `profil-minat.html` | Profil | Selesai | `GET /profil/edit/minat`, `PUT /profil/minat` |
| `profil-pengalaman.html` | Profil | Selesai | `GET /profil/edit/pengalaman`, `PUT /profil/pengalaman` |
| `profil-portofolio.html` | Profil | Selesai | `GET /profil/edit/portofolio`, `PUT /profil/portofolio` |
| `u.html` | Profil publik | Selesai | `GET /u/{username}` |
| `proyek.html` | Jelajah proyek | Selesai | `GET /proyek` (pencarian + filter kategori/mode) |
| `cari.html` | Pencarian proyek | Selesai | Digabung ke `GET /proyek` dengan query `q` |
| `proyek-baru.html` | Buat proyek | Selesai | `GET /proyek/buat`, `POST /proyek` |
| `detail-proyek.html` | Detail proyek | Selesai | `GET /proyek/{slug}` + lamar + favorit |
| `proyek-kosong.html` | Empty state | Selesai | Empty state dijelajah, favorit, dashboard, dan daftar lamaran |
| `tim.html` | Cari tim | Selesai | Digabung ke `GET /proyek` (tim ditemukan lewat proyek) |
| `undang.html` | Undang anggota | Selesai | Form undangan di `GET /proyek/{slug}/kelola` |
| `undang-terkirim.html` | Konfirmasi undangan | Selesai | Flash message setelah `POST /proyek/{slug}/undang` |
| `proyek-aktif.html` | Proyek pemilik | Parsial | Dashboard menampilkan proyek milik user; belum ada halaman tab status terpisah |
| `proyek-draf.html` | Proyek pemilik | Parsial | Draf hanya terlihat oleh pemilik lewat detail/kelola; belum ada daftar draf khusus |
| `proyek-selesai.html` | Proyek pemilik | Parsial | Status selesai bisa diubah lewat edit proyek; belum ada daftar khusus |
| `detail-tim.html` | Detail tim | Parsial | Data anggota tampil di detail dan halaman kelola; halaman publik tim ditunda demi privasi |
| `tim-proyek.html` | Tim proyek | Parsial | `GET /proyek/{slug}/kelola` menampilkan anggota, peran, lamaran, undangan |
| `tim-proyek-terkirim.html` | Konfirmasi tim | Parsial | Konfirmasi memakai flash message, bukan halaman terpisah |
| `alasan.html` | Penjelasan matching | Ditunda | Konten penjelasan skor tampil sebagai `reasons` di dashboard/detail; halaman marketing tidak masuk MVP |
| `kontak.html` | Kontak | Ditunda | Di luar cakupan MVP kampus |
| `peta-layar.html` | Peta navigasi | Ditunda | Diganti dokumen `README.md` dan audit ini |

## Keputusan desain

1. **Satu sumber layout**: semua halaman Blade memakai `layouts/app.blade.php`, aset dari `public/assets`, sehingga tidak ada duplikasi shell.
2. **Halaman digabung, bukan dihapus**: `cari`, `tim`, dan `proyek` menjadi satu modul jelajah; `proyek-aktif/draf/selesai` menjadi status pada proyek yang sama.
3. **Halaman statis ditunda**: `alasan`, `kontak`, dan `peta-layar` tidak menambah alur bisnis MVP. Kontennya sudah diwakili dashboard, README, atau dokumen ini.
4. **Konfirmasi memakai flash + toast**: mengurangi halaman perantara (`undang-terkirim`, `tim-proyek-terkirim`) dan tetap memberi umpan balik jelas.
5. **Privasi tim**: detail tim tidak dibuat publik; hanya pemilik dan anggota yang melihat data lewat halaman proyek/kelola.

## Gap tersisa yang disengaja

- Halaman daftar proyek per status untuk pemilik (aktif/draf/selesai) belum dibuat. Untuk MVP, status dikelola lewat edit proyek dan dashboard.
- Halaman publik detail tim tidak dibuat. Data anggota tetap tersedia di halaman proyek.
- Tiga halaman marketing/statis ditunda.

## Struktur runtime

```text
backend/resources/views/
  layouts/app.blade.php        shell: navbar, tabs, toast, aset
  partials/errors.blade.php    daftar error validasi
  auth/                        login, register
  profile/                     profil, skill, minat, pengalaman, portofolio, publik
  projects/                    index, show, create, edit, manage, favorites
  applications/                daftar lamaran
  invitations/                 daftar undangan
public/assets/
  css/style.css                desain utama
  css/app.css                  override form/kartu/toast
  js/api.js                    helper fetch + CSRF + error
  js/app.js                    toast, konfirmasi, row dinamis, favorit AJAX
```

## Elemen frontend yang membutuhkan API/backend

| Elemen | Sumber data |
|---|---|
| Login dan registrasi | `AuthController` (session Laravel) |
| Profil, skill, minat, pengalaman, portofolio | `ProfileController` + Form Request |
| Daftar dan detail proyek | `ProjectController` query database |
| Pencarian dan filter proyek | Query `q`, `category`, `work_mode` di `ProjectController@index` |
| Buat/edit/hapus proyek | `ProjectController` + `ProjectPolicy` |
| Favorit (tombol) | `POST /api/projects/{slug}/favorite` lewat `KolabooApi.favorite` |
| Rekomendasi peran | `RoleMatchingService` (dashboard) dan `GET /api/roles/recommendations` |
| Rekomendasi tim | `TeamMatchingService` dan `GET /api/projects/{slug}/matches` |
| Lamaran dan undangan | `ApplicationController`, `InvitationController` |
| Anggota dan peran tim | `ProjectMembershipService`, halaman kelola |

`docs/user-flows.md` memuat peta alur pengguna untuk alur inti (auth, profil, proyek, lamaran, undangan, favorit).
