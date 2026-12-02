<<<<<<< HEAD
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
=======
# Dokumentasi REST API (`d:\antigravity\web-baru`)

Base URL: `http://127.0.0.1:8000/api`

Untuk endpoint yang membutuhkan login, sertakan header:
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
```
Authorization: Bearer <token>
Accept: application/json
```

<<<<<<< HEAD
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
=======
## 1. Autentikasi (Login, Register, Logout)

| Method | Endpoint | Akses | Keterangan |
| --- | --- | --- | --- |
| `POST` | `/api/register` | Publik | Registrasi user (`username`, `email`, `password`, `password_confirmation`, `gender`, `umur`). Password min 8 karakter & wajib mengandung huruf + angka. |
| `POST` | `/api/login` | Publik | Login (`email`, `password`, `role: "user" \| "admin"`). Dilengkapi rate limit 5 percobaan / 60 detik. |
| `GET` | `/api/me` | Auth | Profil akun yang sedang login beserta perannya |
| `POST` | `/api/logout` | Auth | Logout (mencabut token saat ini) |
| `POST` | `/api/logout-all` | Auth | Mencabut seluruh token sesi akun |

## 2. Beranda & Artikel

| Method | Endpoint | Akses | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/api/beranda` | Publik | Ringkasan jumlah artikel & kuis, plus artikel/kuis terbaru |
| `GET` | `/api/artikel` | Publik | Daftar artikel (`?q=` untuk pencarian) |
| `GET` | `/api/artikel/{id}` | Publik | Detail artikel |
| `GET` | `/api/admin/artikel` | Admin | Daftar artikel untuk admin |
| `POST` | `/api/admin/artikel` | Admin | Tambah artikel (`judul`, `konten`, `sumber?`) |
| `GET` | `/api/admin/artikel/{id}` | Admin | Detail artikel |
| `PUT` / `PATCH` | `/api/admin/artikel/{id}` | Admin | Update artikel |
| `DELETE` | `/api/admin/artikel/{id}` | Admin | Hapus artikel |

## 3. Kuis & Hasil Kuis

| Method | Endpoint | Akses | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/api/kuis` | User | Daftar kuis beserta jumlah soal |
| `GET` | `/api/kuis/{id}` | User | Detail kuis & pilihan (tanpa kunci `is_benar`) |
| `POST` | `/api/kuis/{id}` (atau `/api/kuis/{id}/submit`) | User | Kirim jawaban `{"jawaban": {"<id_pertanyaan>": <id_pilihan>}}` |
| `GET` | `/api/hasil` | User | Riwayat hasil kuis milik user yang login |
| `GET` | `/api/hasil/{id}` | User | Detail skor & pembahasan hasil kuis milik user |
| `GET` | `/api/admin/kuis` | Admin | Daftar kuis untuk admin |
| `POST` | `/api/admin/kuis` | Admin | Buat kuis lengkap (`judul`, `deskripsi?`, `tanggal`, `soal[][pertanyaan]`, `soal[][opsi]` 4 item, `soal[][benar]` 0-3) |
| `GET` | `/api/admin/kuis/{id}` | Admin | Detail kuis lengkap beserta `is_benar` |
| `PUT` / `PATCH` | `/api/admin/kuis/{id}` | Admin | Update `judul`, `deskripsi`, `tanggal` kuis |
| `DELETE` | `/api/admin/kuis/{id}` | Admin | Hapus kuis |

## 4. Feedback

| Method | Endpoint | Akses | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/api/feedback` | User | Riwayat feedback yang dikirim user |
| `POST` | `/api/feedback` | User | Kirim feedback (`isi_feedback` maks 1000 karakter) |
| `GET` | `/api/admin/feedback` | Admin | Daftar semua feedback (paginasi 10 per halaman) |
| `PUT` / `PATCH` | `/api/admin/feedback/{id}/approve` | Admin | Setujui / tandai feedback ditinjau oleh admin |
| `DELETE` | `/api/admin/feedback/{id}` | Admin | Hapus feedback |

## 5. Laporan

| Method | Endpoint | Akses | Keterangan |
| --- | --- | --- | --- |
| `GET` | `/api/admin/laporan` | Admin | Ringkasan (`total_pengguna`, `total_pengerjaan`, `rata_skor`, `total_feedback`) & data terbaru pengguna, hasil kuis, feedback |
| `GET` | `/api/admin/laporan/export` | Admin | Unduh laporan dalam format PDF (`laporan.pdf`) |
>>>>>>> 6987e6981003590eb0eef46e771be7452263d2ff
