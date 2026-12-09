# Dokumentasi REST API (`d:\antigravity\web-baru`)

Base URL: `http://127.0.0.1:8000/api`

Untuk endpoint yang membutuhkan login, sertakan header:
```
Authorization: Bearer <token>
Accept: application/json
```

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
