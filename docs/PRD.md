# PRD — Inventaris Kantor & ATK

## Tujuan
Aplikasi internal berbasis web untuk mengelola inventaris aset kantor, peminjaman aset, persediaan Alat Tulis Kantor (ATK), serta permintaan ATK dengan kontrol akses berbasis role (`admin` dan `employee`).

## Acceptance Criteria

- **AC-01 (Autentikasi):** Pengguna dapat login melalui `POST /api/v1/login` dan logout melalui `POST /api/v1/logout` dengan pencabutan token Sanctum.
- **AC-02 (Otorisasi Role & IDOR):** Hanya `admin` yang dapat mengelola user, aset, ATK, serta menyetujui/menolak peminjaman dan permintaan ATK. `employee` hanya dapat melihat/mengajukan pengembalian data miliknya sendiri.
- **AC-03 (Manajemen Aset):** `admin` dapat membuat, melihat, memperbarui, dan menghapus aset beserta validasi upload foto (`jpg`/`jpeg`/`png`, maks 2MB).
- **AC-04 (Peminjaman Aset):** `employee` dapat mengajukan peminjaman aset tersedia dan mengajukan pengembalian; stok aset berkurang/bertambah secara atomik dalam transaksi database.
- **AC-05 (Persediaan ATK):** `admin` dapat mengelola stok ATK dan menambah stok; sistem menolak stok/jumlah negatif (`422`).
- **AC-06 (Permintaan ATK):** `employee` dapat mengajukan permintaan ATK sesuai stok tersedia; penolakan oleh `admin` mengembalikan stok yang telah direservasi.
- **AC-07 (Audit Trail):** Mutasi kritikal (aset, ATK, permintaan ATK, user) tercatat pada tabel `activity_logs`.
- **AC-08 (Health Check & Error Handling):** Endpoint `GET /api/v1/health` melaporkan status koneksi database, API menggunakan envelope error standar tanpa kebocoran stack trace, dan frontend memiliki error boundary.
