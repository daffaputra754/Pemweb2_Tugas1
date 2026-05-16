# Personal Homepage - Panduan Instalasi

## Struktur File
```
personal-homepage/
├── index.php          ← Main router & layout utama
├── config.php         ← Konfigurasi database + session
├── header.php         ← Header (12 grid) + Carousel Bootstrap
├── menu.php           ← Navbar (12 grid) + Login/Logout
├── sidebar.php        ← Sidebar (3 grid) + List Group
├── footer.php         ← Footer (12 grid) + Alerts
├── database.sql       ← File SQL untuk setup database
├── uploads/           ← Folder upload foto sekolah (buat manual)
└── pages/
    ├── home.php        ← Halaman Home (Card Horizontal)
    ├── about.php       ← Halaman About Me (Accordion)
    ├── contact.php     ← Halaman Contact (Card Groups)
    ├── login.php       ← Halaman Login
    ├── level.php       ← CRUD Level (butuh login)
    ├── studies.php     ← CRUD Studies (butuh login)
    └── studies_public.php ← Tampilan publik Studies
```

## Cara Instalasi

### 1. Setup Database
- Buka phpMyAdmin atau MySQL CLI
- Import file `database.sql`
- ATAU biarkan `config.php` auto-create saat pertama diakses

### 2. Konfigurasi
Edit `config.php` sesuai pengaturan MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // ganti jika berbeda
define('DB_PASS', '');        // isi password jika ada
define('DB_NAME', 'personal_homepage');
```

### 3. Buat Folder Upload
```
mkdir uploads
chmod 755 uploads
```

### 4. Jalankan
- Taruh folder di `htdocs` (XAMPP) atau `www` (WAMP)
- Akses: `http://localhost/personal-homepage/`

## Login Default
- **Username:** admin
- **Password:** admin123

## Fitur
- ✅ Header dengan Bootstrap Carousel (12 grid)
- ✅ Navbar dengan dropdown My Studies dan Login/Logout (12 grid)
- ✅ Sidebar dengan List Group Bootstrap (3 grid)
- ✅ Halaman Home: Card Horizontal + Foto Profil
- ✅ Halaman About Me: Accordion Bootstrap (Hobi, Makanan, Organisasi, Skills)
- ✅ Halaman Contact: Card Groups dengan icon & link sosmed
- ✅ Halaman Login dengan validasi session
- ✅ CRUD Level (TK, SD, SMP, SMA, Perguruan Tinggi)
- ✅ CRUD Studies (nama, level FK, keterangan, tahun lulus, foto sekolah)
- ✅ My Studies tampil CRUD dropdown hanya jika sudah login
- ✅ Menu Login tampil hanya jika belum login, nama+role+logout jika sudah login
- ✅ Footer dengan Bootstrap Alerts (12 grid)
- ✅ Bootswatch Darkly theme + custom responsive layout
