# Ouforia - Smart Outfit Matching Platform

Aplikasi rekomendasi outfit pintar berbasis web dengan dukungan PHP Native dan MySQL, dijalankan menggunakan Docker.

## 📋 Prasyarat (Requirements)

Sebelum menjalankan aplikasi ini di laptop lain, pastikan sudah terinstall:
1. **Docker Desktop**: [Download di sini](https://www.docker.com/products/docker-desktop/)
2. **Git** (Opsional, jika ingin clone repository)

## 🚀 Cara Menjalankan (Installation)

Ikuti langkah-langkah ini untuk menjalankan aplikasi di laptop baru:

1. **Copy Folder Project**
   Salin seluruh folder `Ouforia` ini ke laptop tujuan.

2. **Buka Terminal**
   Buka terminal (CMD/PowerShell) dan arahkan ke folder project:
   ```bash
   cd path/to/Ouforia
   ```

3. **Jalankan Docker**
   Jalankan perintah berikut untuk membangun dan menyalakan server:
   ```bash
   docker-compose up -d --build
   ```
   *Tunggu hingga proses download dan building selesai.*

4. **Akses Aplikasi**
   Buka browser dan kunjungi:
   * **http://localhost**

## 🌐 Cara Setting Domain Kustom (http://teletubbies.com)

Agar bisa diakses menggunakan `http://teletubbies.com` di laptop tersebut, perlu setting file hosts:

### Untuk Windows:
1. Buka **Notepad** sebagai **Administrator** (Klik kanan > Run as Administrator).
2. Buka file: `C:\Windows\System32\drivers\etc\hosts`
3. Tambahkan baris ini di paling bawah:
   ```
   127.0.0.1 teletubbies.com
   127.0.0.1 www.teletubbies.com
   ```
4. Save file.

### Untuk Mac/Linux:
1. Buka Terminal.
2. Ketik: `sudo nano /etc/hosts`
3. Tambahkan baris yang sama:
   ```
   127.0.0.1 teletubbies.com
   ```
4. Save (Ctrl+O) dan Exit (Ctrl+X).

## 📂 Struktur Folder
* `src/` - Source code website (PHP, HTML, CSS, Images).
* `sql/` - Script database awal.
* `docker-compose.yml` - Konfigurasi container Docker.
* `Dockerfile` - Konfigurasi environment server PHP.

## 🛠 Troubleshooting
* Jika port 80 bentrok, ubah mapping port di `docker-compose.yml` (misal: `"8080:80"`).
* Jika database error, coba reset volume dengan: `docker-compose down -v` lalu up kembali.
