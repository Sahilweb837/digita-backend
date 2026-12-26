# Sanatan Jeevan — Automated Real Laravel Setup Script
# Run this script once Composer is installed (https://getcomposer.org/download/)

$ErrorActionPreference = "Stop"
$sourceDir = "d:\puscod\backend"
$targetDir = "d:\puscod\sanatan-jeevan-laravel"

if (-not (Get-Command composer -ErrorAction SilentlyContinue)) {
    Write-Host "Composer is not installed yet." -ForegroundColor Yellow
    Write-Host "Install Composer from https://getcomposer.org/download/ and re-run this script." -ForegroundColor Cyan
    exit 1
}

Write-Host "Creating fresh Laravel project at $targetDir ..." -ForegroundColor Green
composer create-project laravel/laravel $targetDir

Write-Host "Copying Sanatan Jeevan controllers, middleware, routes, migrations, seeders & Blade views ..." -ForegroundColor Green
Copy-Item "$sourceDir\app\*" "$targetDir\app\" -Recurse -Force
Copy-Item "$sourceDir\database\*" "$targetDir\database\" -Recurse -Force
Copy-Item "$sourceDir\resources\*" "$targetDir\resources\" -Recurse -Force
Copy-Item "$sourceDir\routes\api.php" "$targetDir\routes\api.php" -Force
Copy-Item "$sourceDir\routes\web.php" "$targetDir\routes\web.php" -Force
Copy-Item "$sourceDir\data" "$targetDir\data" -Recurse -Force

# Copy generated god/temple/audio assets into Laravel public storage
New-Item -ItemType Directory -Force -Path "$targetDir\storage\app\public\gods" | Out-Null
New-Item -ItemType Directory -Force -Path "$targetDir\storage\app\public\temples" | Out-Null
New-Item -ItemType Directory -Force -Path "$targetDir\storage\app\public\audio\mantras" | Out-Null
Copy-Item "d:\puscod\sanatan-life\assets\gods\*" "$targetDir\storage\app\public\gods\" -Force
Copy-Item "d:\puscod\sanatan-life\assets\temples\*" "$targetDir\storage\app\public\temples\" -Force
Copy-Item "d:\puscod\sanatan-life\assets\audio\*" "$targetDir\storage\app\public\audio\mantras\" -Force

Set-Location $targetDir
php artisan storage:link
php artisan migrate --force
php artisan db:seed --class=MandirDataSeeder --force

Write-Host "`nDone! Starting real Laravel server at http://localhost:8081 ..." -ForegroundColor Green
php artisan serve --host=0.0.0.0 --port=8081
