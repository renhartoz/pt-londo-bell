# Aplikasi Pendataan Barang - PT Londo Bell

Aplikasi web Laravel modern untuk sistem pendataan barang dan katalog e-commerce sederhana PT Londo Bell. 

## Cara Menjalankan Aplikasi

Jalankan perintah berikut secara berurutan di terminal:
1. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

2. **Setup Database**
   Pastikan file `.env` menggunakan `DB_CONNECTION=sqlite`, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Link Storage (Untuk Gambar)**
   ```bash
   php artisan storage:link
   ```

4. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

---

## Akun Admin Default

Gunakan akun ini untuk masuk ke panel Admin:
- **Email:** `admin@gmail.com`
- **Password:** `admin123`

*(User pembeli dapat membuat akun sendiri melalui halaman Register).*
