# Dokumentasi REST API — Edukasi Kesetaraan Gender

Base URL: `http://localhost:8000/api`

Semua endpoint API mengembalikan JSON dengan format standar:
```json
{
  "success": true,
  "message": "Pesan status",
  "data": {}
}
```
Untuk endpoint terautentikasi, kirim header:
```
Authorization: Bearer <token>
Accept: application/json
```

---

## 1. Autentikasi & Profil (`/register`, `/login`, `/logout`, `/me`)

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `POST` | `/api/register` | Publik | Registrasi akun `pengguna` baru & langsung mengembalikan Bearer token |
| `POST` | `/api/login` | Publik | Login sebagai `user` (default) atau `admin` (`role: "user" \| "admin"`) |
| `GET` | `/api/me` | Auth | Mengambil profil & peran akun yang sedang login |
| `PUT` / `PATCH` | `/api/me` | Auth | Memperbarui profil (dan password dengan `current_password`) |
| `POST` | `/api/logout` | Auth | Logout (mencabut token yang sedang digunakan) |
| `POST` | `/api/logout-all` | Auth | Mencabut seluruh token sesi milik akun |

Contoh body `POST /api/login`:
```json
{
  "email": "user@example.com",
  "password": "password123",
  "role": "user"
}
```

---

## 2. Beranda & Statistik Publik

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/beranda` | Publik | Ringkasan konten (artikel terbaru, kuis terbaru, statistik terbaru, total data) |
| `GET` | `/api/statistik` | Publik | Daftar data statistik kesetaraan gender (filter `?indikator=...&tahun=...`) |
| `GET` | `/api/statistik/{id}` | Publik | Detail satu data statistik |

---

## 3. Artikel Edukasi

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/artikel` | Publik | Daftar artikel (pagination `?per_page=12`, `?all=1`, pencarian `?q=...`) |
| `GET` | `/api/artikel/{id}` | Publik | Detail artikel edukasi |
| `GET` | `/api/admin/artikel` | Admin | Daftar semua artikel (`?q=...`) |
| `POST` | `/api/admin/artikel` | Admin | Tambah artikel (`judul`, `konten`, `sumber?`) |
| `GET` | `/api/admin/artikel/{id}` | Admin | Detail artikel |
| `PUT` / `PATCH` | `/api/admin/artikel/{id}` | Admin | Ubah artikel |
| `DELETE` | `/api/admin/artikel/{id}` | Admin | Hapus artikel |

---

## 4. Kuis, Soal & Hasil Kuis

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/kuis` | Publik | Daftar kuis beserta jumlah soal (`?q=...`) |
| `GET` | `/api/kuis/{id}` | Publik | Detail kuis, pertanyaan, dan pilihan (tanpa kunci `is_benar`) |
| `POST` | `/api/kuis/{id}/submit` | User | Mengirim jawaban kuis, menghitung skor, dan mengembalikan pembahasan |
| `GET` | `/api/hasil-kuis` | User | Riwayat pengerjaan kuis milik user |
| `GET` | `/api/hasil-kuis/{id}` | User | Detail skor dan pembahasan per soal milik user |
| `GET` | `/api/admin/kuis` | Admin | Daftar kuis beserta jumlah soal dan pengerjaan |
| `POST` | `/api/admin/kuis` | Admin | Membuat kuis baru beserta soal & pilihan jawaban |
| `GET` | `/api/admin/kuis/{id}` | Admin | Detail kuis lengkap dengan kunci `is_benar` |
| `PUT` / `PATCH` | `/api/admin/kuis/{id}` | Admin | Memperbarui kuis & soal (sertakan `id` soal agar riwayat jawaban tetap terjaga) |
| `DELETE` | `/api/admin/kuis/{id}` | Admin | Menghapus kuis beserta soal dan hasil terkait |

Contoh body `POST /api/kuis/{id}/submit`:
```json
{
  "jawaban": {
    "1": 3,
    "2": 7
  }
}
```
(Juga mendukung format array `[{"id_pertanyaan": 1, "id_pilihan": 3}]`.)

Contoh body `POST /api/admin/kuis`:
```json
{
  "judul": "Kesetaraan Gender",
  "deskripsi": "Uji pemahaman dasar",
  "soal": [
    {
      "pertanyaan": "Apa arti kesetaraan gender?",
      "opsi": ["Hak dan peluang setara", "Dominasi satu gender", "Stereotip", "Diskriminasi"],
      "benar": 0
    }
  ]
}
```

---

## 5. Feedback

| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/feedback` | User | Daftar feedback yang pernah dikirim user beserta status peninjauan |
| `POST` | `/api/feedback` | User | Mengirim feedback (`isi_feedback`) |
| `GET` | `/api/admin/feedback` | Admin | Daftar semua feedback (filter `?status=belum_ditinjau\|sudah_ditinjau`) |
| `GET` | `/api/admin/feedback/{id}` | Admin | Detail feedback |
| `POST` / `PATCH` | `/api/admin/feedback/{id}/tinjau` | Admin | Menandai feedback sudah ditinjau oleh admin yang login |
| `DELETE` | `/api/admin/feedback/{id}` | Admin | Menghapus feedback |

---

## 6. Laporan Pengaduan & Laporan Rekap Admin

### Pengaduan / Laporan Masyarakat
| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `POST` | `/api/pengaduan` (alias `/api/laporan`) | Publik / User | Mengirim laporan pengaduan (`kategori`, `isi`, opsional `nama`, `email`, `anonim`) |
| `GET` | `/api/pengaduan/saya` | User | Melihat riwayat pengaduan sesuai email akun user |
| `GET` | `/api/admin/pengaduan` | Admin | Daftar pengaduan (`?status=`, `?kategori=`, `?q=`) |
| `GET` | `/api/admin/pengaduan/{id}` | Admin | Detail pengaduan |
| `PUT` / `PATCH` | `/api/admin/pengaduan/{id}` | Admin | Ubah status pengaduan (`baru`, `diproses`, `selesai`, `ditolak`) |
| `DELETE` | `/api/admin/pengaduan/{id}` | Admin | Hapus pengaduan |

### Kelola Statistik (Admin)
| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/admin/statistik` | Admin | Daftar data statistik |
| `POST` | `/api/admin/statistik` | Admin | Tambah data statistik (`indikator`, `tahun`, `nilai`, `sumber?`) |
| `PUT` / `PATCH` | `/api/admin/statistik/{id}` | Admin | Ubah data statistik |
| `DELETE` | `/api/admin/statistik/{id}` | Admin | Hapus data statistik |

### Laporan Rekapitulasi (Admin)
| Method | Endpoint | Akses | Deskripsi |
| --- | --- | --- | --- |
| `GET` | `/api/admin/laporan` | Admin | Rekapitulasi lengkap (ringkasan total, demografi pengguna, statistik kuis, pengaduan, feedback, statistik terbaru) |
| `GET` | `/api/admin/laporan/kuis` | Admin | Laporan hasil kuis (`?id_kuis=`, `?dari=YYYY-MM-DD`, `?sampai=YYYY-MM-DD`) |
| `GET` | `/api/admin/laporan/pengaduan` | Admin | Laporan pengaduan (`?status=`, `?kategori=`, `?dari=`, `?sampai=`) |
| `GET` | `/api/admin/laporan/pengguna` | Admin | Laporan data & demografi pengguna |
