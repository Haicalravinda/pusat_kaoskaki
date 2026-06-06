<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-5.0-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<h1 align="center">Pusat Kaoskaki SDM & NGR Tangerang</h1>

<p align="center">
  <strong>Sebuah sistem informasi pemasaran dan e-commerce berbasis web.</strong><br>
  Dilengkapi dengan katalog produk online, integrasi pembayaran, dan dashboard admin komprehensif.
</p>

---

## ✨ Fitur Utama

- 🛍️ **Company Profile & Katalog Dinamis:** Menampilkan halaman depan, tentang kami, galeri, serta daftar produk dengan desain animasi yang responsif.
- 💳 **Sistem Checkout Terintegrasi:** Pembayaran online yang aman didukung oleh **Midtrans Payment Gateway**.
- 📊 **Admin Dashboard (Filament):** Panel kontrol yang elegan dan mudah digunakan untuk manajemen:
  - Manajemen Produk dan Kategori
  - Inventori Gudang & *Low Stock Alerts*
  - Manajemen Pesanan (*Order Management*)
  - Data Pelanggan dan Pemetaan Cabang (*Maps Widget*)
- 🔒 **Role & Permission:** Pembatasan akses menggunakan *role-based access control* (Spatie Permission).
- ⚡ **Real-Time System:** Notifikasi pesanan atau pembaruan status secara langsung menggunakan **Laravel Reverb**.

---

## 💻 Tech Stack

Proyek ini dibangun menggunakan teknologi modern untuk memastikan performa yang optimal:

### Backend
* ![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white) **PHP 8.2+**
* ![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white) **Laravel 11**
* ![Filament](https://img.shields.io/badge/Filament-FFB020?style=flat-square&logo=laravel&logoColor=white) **FilamentPHP 3.2**
* ![Livewire](https://img.shields.io/badge/Livewire-4E56A6?style=flat-square&logo=laravel&logoColor=white) **Livewire 3**
* ![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white) **MySQL**

### Frontend
* ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white) **Tailwind CSS 4**
* ![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white) **Vite**
* ![GSAP](https://img.shields.io/badge/GSAP-88CE02?style=flat-square&logo=greensock&logoColor=white) **GSAP (Animasi)**
* ![Blade](https://img.shields.io/badge/Blade-FF2D20?style=flat-square&logo=laravel&logoColor=white) **Blade Templating**

---

## 🚀 Panduan Instalasi (Local Development)

Ikuti langkah-langkah di bawah ini untuk menjalankan project ini di komputer lokal Anda:

### 1. Kebutuhan Sistem (Prerequisites)
- **PHP** >= 8.2
- **Composer** (PHP Package Manager)
- **Node.js** & **NPM**
- **MySQL** (via XAMPP, Laragon, dll)
- **Git**

### 2. Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/Haicalravinda/pusat_kaoskaki.git
cd pusat_kaoskaki

# 2. Install dependensi Backend & Frontend
composer install
npm install

# 3. Salin file environment dan generate App Key
cp .env.example .env
php artisan key:generate
```

### 3. Konfigurasi `.env`

Buka file `.env` di text editor dan atur koneksi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_anda
DB_USERNAME=root
DB_PASSWORD=
```
*(Pastikan Anda telah membuat database kosong di MySQL)*

**Konfigurasi Midtrans (Wajib diisi untuk checkout):**
```env
MIDTRANS_MERCHANT_ID=your_merchant_id
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_IS_PRODUCTION=false
```

### 4. Setup Database & Storage

Jalankan perintah berikut untuk membuat tabel, memasukkan data awal, dan mempublikasikan folder storage:
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Akun Demo (Default Credentials)

Setelah menjalankan seeding (`--seed`), Anda dapat masuk ke panel Filament menggunakan akun demo berikut:

* **Panel Admin (Staff Admin):**
  * URL: `http://localhost:8000/admin`
  * Email: `admin@sdm.com`
  * Password: `password`
* **Panel Owner (Business Owner):**
  * URL: `http://localhost:8000/owner`
  * Email: `owner@sdm.com`
  * Password: `password`

### 6. Jalankan Aplikasi

Anda perlu menjalankan dua server sekaligus di terminal yang berbeda:

**Terminal 1 (Menjalankan server backend):**
```bash
php artisan serve
```

**Terminal 2 (Membangun asset frontend):**
```bash
npm run dev
```

Aplikasi dapat diakses di:
- **Halaman Utama:** `http://localhost:8000`
- **Halaman Admin:** `http://localhost:8000/admin`
- **Halaman Owner:** `http://localhost:8000/owner`

---

## 🔄 Riwayat Perubahan & Pembaruan Terkini

Berikut adalah daftar peningkatan dan perbaikan terbaru yang telah diterapkan pada sistem:

### 👤 Halaman & Alur Otentikasi Pelanggan
1. **Redesain Halaman Login Pelanggan**: Tampilan login baru yang premium, bersih, modern, bermotif *white-glassmorphism*, dan dilengkapi gambar latar belakang kaos kaki artistik yang di-generate menggunakan AI.
2. **Fitur Show/Hide Password**: Menambahkan kemampuan sembunyikan/tampilkan password dengan ikon mata interaktif pada halaman login dan register menggunakan Alpine.js.
3. **Notifikasi Pendaftaran Sukses**: Menambahkan pemberitahuan pop-up ketika pelanggan berhasil melakukan pendaftaran akun, yang kemudian secara otomatis mengarahkan mereka ke halaman login.
4. **Pengalihan Pasca-Login**: Pelanggan yang berhasil login kini otomatis diarahkan langsung ke halaman beranda (*home*).

### 🛠️ Peningkatan Panel Admin & Owner (FilamentPHP)
1. **Peningkatan Layout Admin & Owner**:
   * Menyempurnakan visual antarmuka dashboard staff admin agar lebih selaras dengan gaya premium.
   * Meningkatkan dashboard owner agar terlihat eksklusif dan profesional menggunakan skema warna mewah (*dark luxury mode* dan efek glassmorphism).
2. **Halaman Produk**:
   * Menambahkan tombol **Hapus** (Delete Action) di sebelah tombol edit di tabel utama.
   * Mengubah kolom "Visual" menjadi "Gambar" yang menampilkan foto asli produk kaos kaki (bukan sekadar avatar inisial).
3. **Halaman Kategori**:
   * Menghapus input gambar dan kolom gambar pada kategori sesuai request (kategori tidak memerlukan visual gambar).
   * Menambahkan tombol **Hapus** pada daftar kategori.
4. **Alur Redirect Form**: Setelah sukses menambah atau mengubah (*create/edit*) kategori maupun produk, pengguna otomatis diarahkan kembali ke halaman utama tabel (*index*) masing-masing, bukan tertahan di halaman edit.
5. **Pengimporan Otomatis Gambar & Produk**: Mengembangkan sistem penduplikasi gambar otomatis dari tangkapan layar mentah di folder publik ke folder penyimpanan server, dan menambahkannya secara massal (30 produk kaos kaki) ke dalam database secara instan beserta harga, stok, dan kategori yang sesuai.

### 💳 Integrasi & Perbaikan Gerbang Pembayaran
* **Perbaikan Konflik Animasi GSAP di Checkout**: Menyelesaikan bug di mana kartu "Pembayaran Sukses" muncul secara tidak sengaja di bagian bawah formulir pengiriman sebelum pembayaran dilakukan. Masalah ini disebabkan oleh kelas GSAP `.reveal-up` yang merusak visibilitas elemen bersyarat Alpine.js (`x-show`). Kartu sukses kini dianimasikan menggunakan transisi bawaan Alpine (`x-transition`) yang aman dari konflik.
* **Fitur Pembayaran Simulator & Midtrans**: Mendukung integrasi dengan Midtrans Sandbox dan sistem transfer simulasi (*virtual account*) jika kredensial Midtrans di `.env` dibiarkan kosong.

---
