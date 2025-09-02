## Cemilku

Aplikasi e-commerce sederhana untuk penjualan camilan/foods. Dibangun dengan PHP (procedural), MySQL, HTML, CSS, dan JavaScript. Proyek ini mencakup modul user (katalog, keranjang, checkout, profil) dan admin (manajemen produk, pesanan, akun, pesan).

### Fitur Utama
- **Autentikasi pengguna**: login, register, reset password
- **Katalog & pencarian**: `home.php`, `menu.php`, `category.php`, `search.php`, `quick_view.php`
- **Keranjang & checkout**: `cart.php`, `checkout.php`, `orders.php`
- **Profil & alamat**: `profile.php`, `update_profile.php`, `update_address.php`
- **Kontak**: `contact.php`
- **Admin dashboard**: `admin/dashboard.php` dengan modul produk, pesanan, pesan, akun admin dan user

### Struktur Proyek (ringkas)
```
.
├─ admin/                # Halaman admin (produk, pesanan, akun, profil admin, dll.)
├─ components/           # Koneksi DB, header/footer, helper (include)
├─ css/                  # Stylesheets (user & admin)
├─ images/               # Aset gambar
├─ js/                   # Script front-end
├─ uploaded_img/         # Uploads produk (abaikan di VCS bila perlu)
├─ CemilkuDb.sql        # Dump database MySQL
├─ *.php                 # Halaman user (home, menu, cart, checkout, dll.)
└─ README.md
```

### Prasyarat
- PHP 7.4+ (direkomendasikan PHP 8+)
- MySQL 5.7+/MariaDB 10+
- Web server lokal: XAMPP/Laragon/WAMP, atau PHP built-in server

### Instalasi & Menjalankan Secara Lokal
1) Salin folder proyek ke direktori web server Anda, misalnya:
   - XAMPP Windows: `C:\xampp\htdocs\Cemilku`

2) Buat database dan import schema:
   - Buat database baru (mis. `cemilku`)
   - Import file `CemilkuDb.sql`

3) Konfigurasi koneksi database:
   - Buka `components/connect.php`
   - Sesuaikan host, username, password, dan nama database sesuai environment lokal Anda

4) Jalankan server:
   - XAMPP/Laragon: start Apache & MySQL
   - Akses di browser: `http://localhost/Cemilku/`

### Akun & Akses
- User: daftar melalui `register.php` lalu login di `login.php`
- Admin: buat admin melalui `admin/register_admin.php` (jika tersedia) atau langsung insert ke tabel admin di database

### Konfigurasi Tambahan
- Styling: file CSS berada di `css/` dan digunakan oleh halaman terkait
- Upload gambar: tersimpan di `uploaded_img/`; pastikan folder writable
- Gambar aset: berada di `images/` dan `project images/`

### Catatan Keamanan
- Jangan commit kredensial sensitif ke version control
- Validasi input dan sanitasi data tambahan disarankan untuk produksi

### Troubleshooting
- Blank page / error koneksi: cek `components/connect.php` dan status MySQL
- Gambar tidak tampil: periksa path relatif dan izin folder `uploaded_img/`
- Session/login tidak tersimpan: pastikan session sudah dimulai di setiap halaman yang butuh autentikasi

### Lisensi
Project ini ditujukan untuk pembelajaran/portofolio. Sesuaikan lisensi sesuai kebutuhan Anda.


