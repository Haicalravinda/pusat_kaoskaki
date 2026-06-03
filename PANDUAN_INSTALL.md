# 🚀 Panduan Setup Project Laravel SDM & NGR Kaos Kaki

Panduan ini berisi langkah-langkah untuk menjalankan project website E-Commerce SDM & NGR di komputer/laptop baru.

## 📦 Persyaratan Sistem (Prerequisites)
Sebelum mulai, pastikan aplikasi berikut sudah terinstal dan berjalan:
1. **PHP** (Minimal versi 8.2) & **Composer**
2. **Node.js** & **NPM** (Untuk compile frontend)
3. **Laragon / XAMPP** (Pastikan service Apache/Nginx dan MySQL berjalan)

---

## 🛠️ Langkah-Langkah Instalasi

### 1. Buka Project di VS Code
Ekstrak file `.zip` project ini. Kemudian buka folder hasil ekstrakan tersebut menggunakan **Visual Studio Code (VS Code)**.
Buka terminal bawaan VS Code dengan menekan tombol `` Ctrl ` `` (Control + Backtick).

### 2. Instalasi Dependencies Backend (Composer)
Jalankan perintah berikut di terminal untuk mengunduh semua library PHP & Laravel Filament:
```bash
composer install
```

### 3. Instalasi Dependencies Frontend (NPM)
Jalankan perintah berikut untuk mengunduh library Tailwind CSS, Alpine.js, dan Vite:
```bash
npm install
```

### 4. Setup File Environment (`.env`)
Salin file `.env.example` dan ubah namanya menjadi `.env`. 
*(Atau jalankan perintah ini di terminal untuk mencopynya secara otomatis):*
```bash
copy .env.example .env
```
Buka file `.env` yang baru saja dibuat, lalu pastikan pengaturan database-nya sudah persis seperti ini:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=juna_web
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
Jalankan perintah berikut agar Laravel membuat kunci keamanan unik untuk aplikasi:
```bash
php artisan key:generate
```

### 6. Buat Database & Lakukan Migrasi
1. Buka phpMyAdmin atau HeidiSQL.
2. Buat database baru (kosong) dengan nama: **`juna_web`**
3. Kembali ke terminal VS Code, jalankan perintah ini untuk membangun tabel dan memasukkan data admin awal:
```bash
php artisan migrate --seed
```

### 7. Hubungkan Folder Penyimpanan Gambar (Storage Link)
Jalankan perintah ini agar semua gambar produk dan aset yang diupload melalui panel admin bisa terbaca oleh website:
```bash
php artisan storage:link
```

---

## 💻 Cara Menjalankan Website (Running the App)

Untuk menjalankan website ini, Anda harus membuka **2 Terminal** di dalam VS Code:

**Terminal 1 (Menjalankan Server PHP):**
```bash
php artisan serve
```

**Terminal 2 (Menjalankan Server Frontend/Tailwind):**
Klik tombol `+` di panel terminal VS Code untuk membuka tab terminal baru, lalu jalankan:
```bash
npm run dev
```

---

## 🌐 Akses Website

Jika kedua perintah di atas sudah berjalan, website siap diakses di browser kesayangan Anda:

*   **Halaman Beranda (User):** [http://127.0.0.1:8000](http://127.0.0.1:8000)
*   **Halaman Panel Admin:** [http://127.0.0.1:8000/admin](http://127.0.0.1:8000/admin)
