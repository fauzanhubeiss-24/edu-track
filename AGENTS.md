<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# Aturan Pengembangan EduTrack

## 1. Prioritas Utama
Project EduTrack sudah memiliki desain dan tampilan yang dibuat sebelumnya.

Jangan mengubah desain atau tampilan website. Fokus pengerjaan hanya pada penyederhanaan kode logic agar mudah dipahami oleh siswa SMK jurusan PPLG.

## 2. Tampilan Website
- Jangan mengubah desain UI/UX.
- Jangan mengubah warna, font, ukuran, jarak, layout, dan posisi elemen.
- Jangan mengubah CSS dan JavaScript yang mengatur tampilan atau animasi.
- Jangan mengubah struktur HTML dan Blade jika tidak diperlukan untuk memperbaiki logic.
- Pertahankan tampilan website seperti sebelumnya.

## 3. Penyederhanaan Logic
- Sederhanakan kode Controller, Model, dan proses backend.
- Gunakan logika dasar yang mudah dipahami pemula.
- Hindari penggunaan kode yang terlalu kompleks.
- Hindari penggunaan function, class, dan struktur tambahan yang tidak diperlukan.
- Gunakan nama variabel dan function yang mudah dimengerti.
- Utamakan kode yang jelas daripada kode yang terlalu singkat.
- Jangan menggunakan teknik yang terlalu abstrak jika ada cara yang lebih sederhana.

## 4. Aturan Laravel
- Tetap gunakan struktur Laravel yang standar.
- Gunakan Controller untuk mengatur proses aplikasi.
- Gunakan Model untuk berhubungan dengan database.
- Gunakan Eloquent dengan cara yang sederhana.
- Gunakan validasi Laravel yang mudah dipahami.
- Hindari Repository Pattern, Service Layer, Trait, dan Dependency Injection tambahan jika tidak diperlukan.

## 5. Keamanan dan Fungsi
- Jangan menghilangkan validasi.
- Jangan menghilangkan pengecekan hak akses.
- Jangan menghilangkan fitur yang sudah berjalan.
- Pastikan proses tambah, tampil, edit, hapus, dan relasi database tetap berfungsi.
- Jangan menyederhanakan kode sampai menyebabkan keamanan atau fungsi aplikasi berkurang.

## 6. Cara Mengerjakan
- Periksa kode yang sudah ada sebelum mengubahnya.
- Jangan mengubah banyak file jika tidak diperlukan.
- Pertahankan nama tabel dan kolom database.
- Jangan membuat migration baru tanpa alasan yang jelas.
- Jangan mengubah struktur database tanpa persetujuan.

## 7. Cara Menjelaskan
- Gunakan bahasa Indonesia sederhana.
- Jelaskan perubahan kode dengan singkat.
- Sebutkan file yang diubah.
- Jelaskan fungsi logic yang diperbaiki.
- Pastikan kode mudah dipelajari dan bisa dijelaskan kembali oleh siswa PPLG.

## Prioritas Akhir
Logic sederhana, mudah dibaca, mudah dipelajari, dan tetap berfungsi dengan baik.

Tampilan EduTrack harus tetap sama seperti sebelumnya.