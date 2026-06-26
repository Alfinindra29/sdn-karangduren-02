# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Website Informasi Sekolah SD Negeri 02 Karangduren

---

## 1. Overview

### Nama Produk

Website Informasi Sekolah SD Negeri 02 Karangduren

### Tujuan

Membangun website resmi sekolah sebagai media informasi digital untuk siswa, orang tua, guru, dan masyarakat. Website juga menyediakan panel admin agar pihak sekolah dapat mengelola konten secara mandiri.

### Target User

* Siswa
* Orang tua / wali murid
* Guru & staf sekolah
* Calon peserta didik baru
* Admin sekolah

---

## 2. Goals

Website harus dapat:

* Menampilkan profil sekolah
* Menyediakan berita dan pengumuman terbaru
* Menampilkan galeri kegiatan sekolah
* Memudahkan masyarakat menghubungi sekolah
* Memungkinkan admin mengelola semua konten

---

## 3. Scope Produk

### Frontend (Public Website)

Halaman yang dapat diakses semua pengguna.

### Backend (Admin Dashboard)

Halaman khusus admin setelah login.

---

# 4. Functional Requirements

## 4.1 Halaman Beranda / Dashboard

### Deskripsi

Halaman utama yang pertama kali dilihat pengunjung.

### Komponen

* Navbar

  * Logo sekolah
  * Beranda
  * Profil Sekolah
  * Galeri
  * Berita
  * Kontak
  * Login Admin

* Hero Banner / Slider

  * Foto sekolah
  * Sambutan singkat
  * Tombol “Selengkapnya”

* Sambutan Kepala Sekolah

  * Foto kepala sekolah
  * Kata sambutan

* Pengumuman Terbaru

  * List pengumuman
  * Tanggal
  * Tombol lihat semua

* Berita Terbaru

  * Thumbnail
  * Judul berita
  * Ringkasan
  * Tombol baca

* Footer

  * Alamat sekolah
  * Nomor telepon
  * Email
  * Social media
  * Copyright

---

## 4.2 Profil Sekolah

### Konten

* Sejarah sekolah
* Visi
* Misi
* Tujuan
* Struktur organisasi
* Data guru & staf

### Fitur

Admin dapat:

* Edit teks profil
* Upload gambar
* Update struktur organisasi

---

## 4.3 Galeri

### Konten

Dokumentasi kegiatan sekolah.

### Fitur User

* Melihat foto
* Filter album

### Fitur Admin

* Upload foto
* Hapus foto
* Edit caption
* Buat album

---

## 4.4 Berita Sekolah

### Konten

Artikel dan informasi kegiatan.

### Fitur User

* List berita
* Search berita
* Detail berita

### Fitur Admin

CRUD:

* Create berita
* Read berita
* Update berita
* Delete berita

Field berita:

* Judul
* Thumbnail
* Isi
* Kategori
* Penulis
* Tanggal publish

---

## 4.5 Kontak

### Konten

* Alamat lengkap sekolah
* Maps
* Nomor WA
* Email
* Form pesan

### Form Input

* Nama
* Email
* Pesan

### Output

Pesan masuk ke dashboard admin.

---

# 5. Admin Panel

## 5.1 Login

Admin login menggunakan:

* Username / email
* Password

Validasi:

* Email wajib
* Password wajib
* Password terenkripsi

---

## 5.2 Dashboard Admin

Menampilkan statistik:

* Total berita
* Total galeri
* Total pesan masuk
* Total pengumuman

Menu sidebar:

* Dashboard
* Kelola Profil
* Kelola Berita
* Kelola Galeri
* Kelola Pengumuman
* Kelola Kontak
* User Management
* Logout

---

## 5.3 User Roles

### Super Admin

* Full access

### Admin Sekolah

* Kelola konten
* Tidak bisa kelola user

---

# 6. Non Functional Requirements

## Performance

* Loading < 3 detik
* Responsive mobile & desktop

## Security

* Password hash
* Session login
* Input sanitization
* Anti SQL injection

## Scalability

Website harus mudah ditambah fitur:

* PPDB online
* E-learning
* Absensi online

---

# 7. UI / UX Requirements

Referensi desain:

* Mirip contoh website yang diberikan user
* Modern
* Clean
* Simple

Color palette:

* Primary: Biru (#0D47A1)
* Secondary: Biru muda (#42A5F5)
* Background: Putih / Abu muda
* Accent: Kuning (opsional)

Typography:

* Heading: Poppins Bold
* Body: Inter / Poppins Regular

---

# 8. Database Structure

## Tabel Users

* id
* name
* email
* password
* role

## Tabel Berita

* id
* title
* slug
* content
* thumbnail
* category
* created_at

## Tabel Galeri

* id
* image
* caption
* album

## Tabel Profil

* id
* sejarah
* visi
* misi
* tujuan

## Tabel Kontak

* id
* nama
* email
* pesan

---

# 9. Tech Stack Recommendation

Frontend:

* HTML
* CSS / Tailwind
* JavaScript / React (optional)

Backend:

* Laravel / PHP
  atau
* Node.js

Database:

* MySQL

Hosting:

* Shared hosting / VPS
* Domain sekolah

---

# 10. Future Features

Versi berikutnya:

* PPDB online
* E-raport
* Portal guru
* Portal siswa
* Download materi
