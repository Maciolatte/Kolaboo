# Dokumentasi API Kolaboo

API memakai session cookie Laravel Sanctum (`statefulApi`) untuk request same-origin dari Blade. Semua endpoint di bawah membutuhkan autentikasi dan mengembalikan JSON.

Base URL: `http://localhost:8000/api`

## Rekomendasi peran

`GET /roles/recommendations?limit=5`

Mengembalikan peran yang cocok untuk pengguna beserta skor dan alasan.

Contoh respons:

```json
{
  "data": [
    {
      "role": {
        "id": 5,
        "name": "Data Analyst",
        "slug": "data-analyst",
        "description": "Mengolah data, menyusun metrik, dan menyajikan insight."
      },
      "score": 0.9333,
      "breakdown": {
        "skill": 1,
        "interest": 0.6667,
        "experience": 1,
        "portfolio": 1
      },
      "reasons": [
        "Kecocokan skill 100% terhadap kebutuhan peran.",
        "Minat yang selaras dengan peran sebesar 67%."
      ]
    }
  ]
}
```

Formula: `0.50*skill + 0.20*interest + 0.20*experience + 0.10*portfolio`.

## Rekomendasi tim proyek

`GET /projects/{slug}/matches`

Hanya pemilik proyek yang boleh mengakses. Mengembalikan kandidat terbaik per slot peran terbuka.

```json
{
  "data": {
    "project": { "id": 1, "title": "Marketplace UMKM", "slug": "marketplace-umkm" },
    "slots": [
      {
        "project_role": { "id": 4, "title": "Data Analyst", "capacity": 1 },
        "slot": 1,
        "selected": {
          "user": { "id": 1, "name": "Yanto Kopling", "username": "yanto" },
          "score": 0.85,
          "breakdown": {
            "role_fit": 0.93,
            "coverage": 1,
            "complementarity": 1,
            "portfolio": 1
          },
          "reasons": ["Kecocokan skill 100% terhadap kebutuhan peran."]
        },
        "candidates": []
      }
    ]
  }
}
```

Formula skor tim: `0.40*role_fit + 0.30*coverage + 0.20*complementarity + 0.10*portfolio`. Pemilihan kandidat memakai greedy per slot dan mengecualikan pemilik serta anggota aktif.

## Toggle favorit

`POST /projects/{slug}/favorite`

```json
{ "favorited": true }
```

## Endpoint user

`GET /user`

Mengembalikan data pengguna yang sedang login.

## Helper JavaScript

Halaman Blade memuat `public/assets/js/api.js` sebelum `app.js`. Helper ini menangani CSRF token, header JSON, parsing respons, dan error yang konsisten.

```js
async function contoh() {
    try {
        const hasil = await window.KolabooApi.favorite('marketplace-umkm');
        window.KolabooToast(hasil.favorited ? 'Ditambahkan.' : 'Dihapus.');
    } catch (error) {
        window.KolabooToast(error.message, 'error');
    }
}
```

Metode yang tersedia: `request`, `get`, `post`, `patch`, `delete`, dan `favorite`. Semua request memakai cookie sesi same-origin sehingga tidak memerlukan token Bearer di browser.
