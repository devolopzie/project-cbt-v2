param(
    [int]$Port = 8000
)

$php = "C:\laragon\bin\php\php-8.3.37-Win32-vs16-x64\php.exe"
$root = $PSScriptRoot

Write-Host "Menjalankan Helpdesk AI Sekolah di http://127.0.0.1:$Port (dengan pdo_sqlite aktif)..." -ForegroundColor Green
Push-Location "$root\public"
try {
    & $php -d extension=pdo_sqlite -S "127.0.0.1:$Port" "$root\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php"
} finally {
    Pop-Location
}
