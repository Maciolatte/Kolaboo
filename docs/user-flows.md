# User Flow dan Aturan Bisnis

## Autentikasi

1. Pengguna membuka `/` lalu diarahkan ke `/login` jika belum masuk.
2. Registrasi membuat `users` dan `profiles` sekaligus. Username dibuat unik dari nama.
3. Setelah login/registrasi pengguna diarahkan ke `/beranda`.
4. Logout menghapus session dan kembali ke `/login`.

Tidak ada verifikasi email dan reset password pada MVP ini.

## Profil

1. `/profil` menampilkan profil sendiri beserta rekomendasi data.
2. Pengguna mengubah data dasar lewat form `PATCH /profil` (termasuk avatar).
3. Skill diatur dengan level 1-5 di `/profil/edit/skill`. Level 0 berarti skill tidak dipilih.
4. Minat maksimal 5 dipilih di `/profil/edit/minat`.
5. Pengalaman dan portofolio dapat ditambah, diubah, dan dihapus sekaligus saat menyimpan form.
6. Profil publik `GET /u/{username}` hanya tampil jika `visibility = public` atau yang membuka adalah pemilik.

## Proyek

1. `/proyek` menampilkan proyek berstatus `open`, `in_progress`, dan `completed`.
2. Proyek `draft` dan `archived` hanya bisa dilihat pemilik.
3. Pencarian memakai query `q`; filter memakai `category` (slug) dan `work_mode` (`online`, `onsite`, `hybrid`).
4. Pembuatan proyek memilih satu atau lebih peran. Setiap peran mewarisi skill, bobot, dan level minimum dari master `role_skill`.
5. Status proyek baru adalah `open`; kapasitas awal = jumlah peran + 1 pemilik.
6. Favorit dapat ditambah/dihapus dari halaman detail proyek atau API.

## Lamaran

1. Pengguna dapat melamar satu peran terbuka pada proyek berstatus `open`.
2. Pemilik, anggota aktif, dan pelamar dengan status `pending` tidak bisa melamar lagi.
3. Lamaran yang `rejected` atau `withdrawn` boleh dikirim ulang; baris lamaran yang sama dipakai kembali.
4. Pelamar dapat membatalkan lamaran yang masih `pending`.
5. Pemilik dapat menerima atau menolak lamaran.
6. Menerima lamaran menambahkan `project_members` aktif, menutup slot jika kapasitas penuh, dan mengubah proyek menjadi `in_progress` bila tidak ada peran terbuka lagi.

## Undangan

1. Pemilik mengundang pengguna lain berdasarkan username untuk peran terbuka.
2. Pengguna yang sudah menjadi anggota/pemilik tidak bisa diundang.
3. Undangan yang masih `pending` dapat diterima atau ditolak oleh penerima.
4. Menerima undangan menambahkan anggota baru dengan aturan yang sama seperti menerima lamaran.
5. Satu pengguna hanya punya satu baris undangan per proyek; undangan lama yang ditolak dapat dikirim ulang.

## Matching

### Role fit

`0.50*skill + 0.20*interest + 0.20*experience + 0.10*portfolio`

- **Skill**: rata-rata berbobot `min(level / required_level, 1)` untuk setiap skill peran.
- **Interest**: proporsi minat peran yang juga dimiliki pengguna.
- **Experience**: proporsi pengalaman yang terkait peran atau memakai skill peran.
- **Portfolio**: proporsi portofolio yang terkait peran.

### Team fit

`0.40*role_fit + 0.30*coverage + 0.20*complementarity + 0.10*portfolio`

- **Coverage**: kontribusi skill kandidat terhadap kebutuhan peran.
- **Complementarity**: `1 - |skill kandidat ∩ skill tim| / |skill kandidat ∪ skill tim|`.
- Slot diisi secara greedy: kandidat dengan skor tertinggi dipilih per slot, lalu dipertimbangkan untuk slot berikutnya.
- Pemilik proyek dan anggota aktif selalu dikecualikan dari kandidat.
