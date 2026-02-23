# 🏆 Booking Lapangan Futsal (LapFut)

Aplikasi web untuk manajemen dan pemesanan lapangan futsal secara online.  
Dibangun menggunakan **PHP** dan **MySQL**, aplikasi ini menyediakan fitur login pengguna, pemesanan jadwal, konfirmasi pembayaran, serta dashboard admin untuk mengelola data pengguna dan lapangan.

---

## 📁 Struktur Folder

```
book_lap/
├── admin.php
├── admin_dashboard.php
├── booking.php
├── booking_create.php
├── booking_edit.php
├── booking_list.php
├── chat.php
├── config.php
├── index.php
├── login.php
├── register.php
├── user_dashboard.php
├── laporan.php
├── pembayaran.php
├── upload_pembayaran.php
├── verifikasi_pembayaran.php
├── databases/
│   └── lapfut_db.sql
├── images/
│   ├── arena_a.png
│   ├── arena_b.jpg
│   └── ...
└── styles.css
```

---

## ⚙️ Instalasi

1. **Clone atau ekstrak** proyek ini ke dalam folder server lokal kamu  
   Misalnya untuk XAMPP:
   ```
   C:\xampp\htdocs\book_lap
   ```

2. **Import database**
   - Buka **phpMyAdmin**
   - Buat database baru, misalnya `lapfut_db`
   - Import file SQL dari:
     ```
     book_lap/databases/lapfut_db.sql
     ```

3. **Konfigurasi koneksi database**
   Edit file:
   ```
   book_lap/config.php
   ```
   dan sesuaikan:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "lapfut_db");
   ```

4. **Jalankan aplikasi**
   Buka browser dan akses:
   ```
   http://localhost/book_lap/
   ```

---

## 👥 Fitur Utama

### 🔹 Pengguna
- Registrasi & login
- Melihat daftar lapangan
- Melakukan booking jadwal
- Upload bukti pembayaran
- Chat dengan admin
- Melihat riwayat booking

### 🔹 Admin
- Dashboard laporan pemesanan
- Manajemen data pengguna & lapangan
- Verifikasi pembayaran
- Chat dengan pengguna
- Cetak laporan

---

## 💾 Teknologi yang Digunakan
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP (Native)
- **Database:** MySQL
- **Server lokal:** XAMPP / Laragon / MAMP

---

## 📸 Preview (opsional)
Tambahkan beberapa screenshot halaman:
```
/book_lap/images/
```

---

## 🧑‍💻 Kontributor
Proyek ini dibuat sebagai aplikasi manajemen penyewaan lapangan futsal.  
Silakan kembangkan lebih lanjut sesuai kebutuhan — seperti menambah fitur pembayaran otomatis, integrasi WhatsApp, atau kalender real-time.

---

## 🪪 Lisensi
Proyek ini bersifat **open-source** dan dapat digunakan bebas untuk keperluan pembelajaran.
