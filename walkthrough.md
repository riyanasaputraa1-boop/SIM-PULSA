# Walkthrough: Setup Laravel 12 SIM-Pulsa

## Ringkasan

Project **SIM-Pulsa** berhasil dibuat dengan Laravel 12, terkoneksi ke database MySQL `db_sim_pulsa`, lengkap dengan scaffolding autentikasi Breeze (Blade + Tailwind CSS) dan custom color palette.

## Langkah yang Dilakukan

### 1. ✅ Install Laravel 12
- Laravel v12.12.2 terinstall di `c:\xampp\htdocs\gravity\sim-pulsa`
- Application key di-generate otomatis

### 2. ✅ Konfigurasi Database MySQL
- Database `db_sim_pulsa` dibuat di MySQL (XAMPP)
- File `.env` dikonfigurasi:
  - `DB_CONNECTION=mysql`
  - `DB_DATABASE=db_sim_pulsa`
  - `DB_USERNAME=root`
  - `APP_NAME=SIM-Pulsa`

### 3. ✅ Migrasi Database
- Tabel `users`, `cache`, `jobs` berhasil di-migrate ke MySQL

### 4. ✅ Install Laravel Breeze (Blade + Tailwind CSS)
- `laravel/breeze v2.4.1` terinstall
- Scaffolding Blade stack berhasil
- Halaman autentikasi tersedia:
  - `/login` — Login
  - `/register` — Register
  - `/forgot-password` — Forgot Password
  - `/dashboard` — Dashboard (setelah login)
  - `/profile` — Profile management

### 5. ✅ Custom Tailwind Color Palette
File: [tailwind.config.js](file:///c:/xampp/htdocs/gravity/sim-pulsa/tailwind.config.js)

Dua custom color palette ditambahkan dengan shade lengkap (50-950):

| Color | Hex | Penggunaan |
|-------|-----|------------|
| `brand-blue` | `#0D6EFD` | Background utama, header |
| `brand-mint` | `#00FF87` | Tombol, badge, highlight teks |

**Cara penggunaan di Blade/Tailwind:**
```html
<!-- Background brand-blue -->
<div class="bg-brand-blue text-white">Header</div>

<!-- Tombol brand-mint -->
<button class="bg-brand-mint text-brand-blue-900 hover:bg-brand-mint-600">Submit</button>

<!-- Variasi shade -->
<div class="bg-brand-blue-700">Darker blue</div>
<span class="text-brand-mint-400">Lighter mint</span>
```

### 6. ✅ Build Assets
- Vite build berhasil (`npm run build`)
- CSS & JS production bundle siap

## File Kunci yang Diubah/Dibuat

| File | Perubahan |
|------|-----------|
| `.env` | DB connection → MySQL `db_sim_pulsa`, APP_NAME → SIM-Pulsa |
| `tailwind.config.js` | Tambah `brand-blue` & `brand-mint` color palette |

## Verifikasi
- ✅ Server berjalan di `http://127.0.0.1:8000`
- ✅ Halaman Register & Login tampil dengan benar
- ✅ 23 routes aktif (termasuk auth routes dari Breeze)
- ✅ Database `db_sim_pulsa` terkoneksi dan migrasi sukses
