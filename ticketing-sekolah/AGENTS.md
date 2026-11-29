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

## Mandatory Post-Task Verification Habit
Setiap selesai menulis kode, mengubah konfigurasi, atau menyelesaikan task:
1. **Selalu verifikasi nyata apakah ada error**: jalankan automated test (`phpunit`) DAN lakukan uji HTTP nyata terhadap server web (bukan hanya unit/bootstrap CLI), termasuk memeriksa `storage/logs/laravel.log` agar tidak ada error `500` atau exception tersembunyi.
2. **Jangan pernah mengasumsikan perintah berjalan mulus di browser user** tanpa memverifikasi perilaku runtime-nya (misalnya `php artisan serve` me-spawn child process PHP tanpa mewarisi flag `-d extension=pdo_sqlite`, sehingga gunakan `serve.ps1` atau pastikan `extension=pdo_sqlite` aktif di `php.ini`).
3. Jika ditemukan error saat pengecekan, perbaiki langsung dan uji ulang sebelum melaporkan selesai ke user.

