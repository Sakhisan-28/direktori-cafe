# PRD: Direktori Kafe Pet-Friendly di Yogyakarta

## 1. Ringkasan
Website direktori sederhana yang menampilkan daftar kafe yang ramah hewan
peliharaan (pet-friendly) di Yogyakarta. Pengunjung bisa melihat daftar,
mencari berdasarkan nama, dan memfilter berdasarkan kategori.

Tujuan proyek ini adalah BELAJAR membangun aplikasi web fullstack dari nol,
bukan untuk komersial (belum).

## 2. Tujuan Pembelajaran
Setelah proyek selesai, saya ingin bisa menjelaskan:
- Bagaimana data mengalir dari database → server → halaman web
- Bagaimana search dan filter bekerja
- Peran tiap file dan folder dalam proyek
- Bagaimana deploy aplikasi ke internet

## 3. Non-Goals (TIDAK dikerjakan di versi 1)
- Login / autentikasi user
- Sistem pembayaran / featured listing berbayar
- Form submit listing dari pengunjung publik
- Admin panel dengan UI (data dikelola lewat file seed)
- Integrasi Google Maps API
- Rating / review dari user
- Multi-bahasa

## 4. Target User
Pengunjung: orang yang ingin membawa hewan peliharaan ke kafe di Yogyakarta
dan ingin tahu kafe mana yang cocok. Cukup lihat daftar, cari, filter, klik
detail untuk info lengkap.

## 5. Fitur MVP (WAJIB ada)
### Halaman Publik
- [ ] Home: menampilkan semua listing dalam bentuk grid kartu
- [ ] Search: kolom cari berdasarkan nama kafe
- [ ] Filter kategori: dropdown (Co-Working, Outdoor, 24 Jam, dll)
- [ ] Detail: halaman per kafe menampilkan semua field lengkap
- [ ] Responsive: nyaman dibuka di HP

### Data
- [ ] Data di-seed dari file JSON (minimal 30 listing contoh)
- [ ] Data disimpan di SQLite

## 6. Data Model (Listing Kafe)
| Field       | Tipe   | Keterangan                              |
|-------------|--------|-----------------------------------------|
| id          | int    | primary key, auto increment             |
| name        | string | nama kafe                               |
| category    | string | salah satu dari enum di bawah           |
| address     | string | alamat lengkap                          |
| area        | string | kecamatan (Malioboro, Depok, dll)       |
| phone       | string | nomor telepon (opsional)                |
| hours       | string | jam buka, misal "08:00 - 22:00"         |
| description | text   | deskripsi singkat, 1-2 paragraf         |
| image_url   | string | URL gambar (boleh placeholder)          |
| map_url     | string | link ke Google Maps                     |
| created_at  | date   | timestamp dibuat                        |

Enum category: "Outdoor", "Co-Working", "24 Jam", "Instagramable", "Tenang"

## 7. Tech Stack (rekomendasi untuk pemula)
- Next.js 14 (App Router) — framework fullstack
- TypeScript — biar belajar tipe data
- Tailwind CSS — styling cepat
- Prisma + SQLite — database + ORM
- Deploy nanti: Vercel

## 8. Struktur Halaman
- `/`             → daftar + search + filter
- `/kafe/[id]`    → detail satu kafe

## 9. Kriteria Sukses (belajar, bukan bisnis)
- Saya bisa jelaskan peran setiap file/folder di proyek
- Saya bisa menambah 1 kafe baru lewat seed dan melihatnya muncul di UI
- Saya bisa mengubah 1 field dan paham efeknya ke tampilan
- Aplikasi bisa jalan di `localhost` tanpa error
- (Opsional) Aplikasi berhasil di-deploy ke Vercel

## 10. Catatan untuk AI Agent (opencode)
- JANGAN menambahkan fitur di luar Non-Goals.
- Bangun secara INKREMENTAL. Setelah tiap langkah, tunjukkan cara
  menjalankan dan mengujinya.
- Setiap kali menulis file baru, jelaskan singkat isi dan fungsinya
  (ini untuk pembelajaran).
- Gunakan data seed dari file JSON, bukan fetch dari internet.
- Prioritaskan keterbacaan kode di atas "keren/kompleks".

## 11. Open Questions
- Niche final: (isi sendiri, default: kafe pet-friendly)
- Lokasi final: (isi sendiri, default: Yogyakarta)
- Bahasa UI: Indonesia