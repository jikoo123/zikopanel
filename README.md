# Zikopanel

## Perubahan URL Akses

Aplikasi ini telah dimodifikasi untuk mengubah struktur URL dari:
```
http://localhost/zikopanel/public/pages/dashboard.php
```

Menjadi:
```
http://localhost/zikopanel/dashboard.php
```

## Cara Mengakses

1. Menggunakan PHP Built-in Server:
   ```
   php -S localhost:8000 router.php
   ```
   Kemudian akses: `http://localhost:8000/zikopanel/dashboard.php`

2. Menggunakan Apache/Nginx:
   - Pastikan file `.htaccess` sudah ada di root folder
   - Akses: `http://localhost/zikopanel/dashboard.php`

## Perubahan yang Dilakukan

1. Memindahkan semua file PHP dari `public/pages/` ke root folder
2. Menghapus folder `public/pages/` yang sudah tidak digunakan
3. Membuat file `.htaccess` untuk URL rewriting
4. Membuat file `router.php` untuk PHP built-in server
5. Mengubah semua referensi path dalam file JS dan PHP
6. Mengubah file `index.php` untuk mengarahkan ke `login.php` di root folder

## Catatan

Error `net::ERR_ABORTED http://localhost:8000/@vite/login.php` dapat diabaikan karena tidak mempengaruhi fungsionalitas aplikasi.