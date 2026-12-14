# Desain Database Kolaboo

Database memakai SQLite untuk development dan siap dipindahkan ke MySQL/MariaDB. Semua foreign key memakai `constrained()` dengan strategi cascade/null sesuai kebutuhan.

## Master data

| Tabel | Kolom penting | Keterangan |
|---|---|---|
| `skills` | `name`, `slug`, `category` | Daftar skill teknis dan soft skill. |
| `interests` | `name`, `slug` | Minat bidang proyek. |
| `roles` | `name`, `slug`, `description`, `icon` | Peran tim, mis. Data Analyst. |
| `role_skill` | `role_id`, `skill_id`, `weight`, `required_level` | Bobot dan level minimum skill per peran. |
| `role_interest` | `role_id`, `interest_id` | Minat yang relevan dengan peran. |
| `project_categories` | `name`, `slug`, `description` | Kategori proyek. |

## Pengguna dan profil

| Tabel | Kolom penting | Keterangan |
|---|---|---|
| `users` | `name`, `username`, `email`, `password` | Akun login. `username` unik dan dipakai di profil publik. |
| `profiles` | `user_id`, `display_name`, `headline`, `bio`, `location`, `avatar_path`, URL sosial, `visibility` | Satu profil per pengguna. |
| `profile_skill` | `profile_id`, `skill_id`, `level` | Level skill 1-5. |
| `profile_interest` | `profile_id`, `interest_id` | Minat pengguna. |
| `experiences` | `profile_id`, `title`, `role_id`, `year`, `description` | Pengalaman proyek/organisasi. |
| `experience_skill` | `experience_id`, `skill_id` | Skill yang dipakai pada pengalaman. |
| `portfolios` | `profile_id`, `role_id`, `title`, `url`, `description` | Portofolio terkait peran. |

## Proyek dan kolaborasi

| Tabel | Kolom penting | Keterangan |
|---|---|---|
| `projects` | `owner_id`, `category_id`, `title`, `slug`, `description`, `status`, `work_mode`, `duration`, `capacity` | Proyek yang dibuka pemilik. |
| `project_roles` | `project_id`, `role_id`, `capacity`, `status`, `sort_order` | Slot peran yang dibutuhkan proyek. |
| `project_role_skills` | `project_role_id`, `skill_id`, `weight`, `required_level` | Snapshot kebutuhan skill saat proyek dibuat. |
| `project_members` | `project_id`, `user_id`, `project_role_id`, `role_title`, `status`, `joined_at`, `left_at` | Anggota aktif proyek. Unik per proyek+user. |
| `project_applications` | `project_id`, `project_role_id`, `applicant_id`, `message`, `status`, `reviewed_by`, `reviewed_at` | Lamaran mahasiswa. Unik per proyek+pelamar, sehingga penolakan bisa dilamar ulang. |
| `project_invitations` | `project_id`, `project_role_id`, `invitee_id`, `invited_by`, `message`, `status`, `responded_at` | Undangan dari pemilik proyek. |
| `project_favorites` | `project_id`, `user_id` | Daftar favorit pengguna. |

## Enum

| Enum | Nilai |
|---|---|
| `ProjectStatus` | `draft`, `open`, `in_progress`, `completed`, `archived` |
| `WorkMode` | `online`, `onsite`, `hybrid` |
| `ApplicationStatus` | `pending`, `accepted`, `rejected`, `withdrawn` |
| `InvitationStatus` | `pending`, `accepted`, `declined`, `expired`, `cancelled` |
| `MemberStatus` | `active`, `left` |
| `ProfileVisibility` | `public`, `private` |

## Relasi utama

- User `hasOne` Profile.
- Profile `belongsToMany` Skill dan Interest.
- Role `belongsToMany` Skill dan Interest melalui pivot berbobot.
- Project `hasMany` ProjectRole; ProjectRole `belongsToMany` Skill.
- Project `hasMany` ProjectMember, ProjectApplication, ProjectInvitation, ProjectFavorite.
- User `belongsToMany` Project melalui `project_members` dan `project_favorites`.
