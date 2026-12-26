# Sanatan Jeevan — Laravel REST API Backend

Separate backend package ready to drop into a fresh Laravel 11/12 + MySQL project to power the **Sanatan Jeevan** React Native Expo app.

## Included Files
- `data/mandirs.json` — Ready-to-import list of major Hindu temples (Mandirs) with Darshan timings, Aarti schedules, coordinates, history, architecture, and highlights.
- `database/migrations/2026_12_26_000001_create_sanatan_jeevan_tables.php` — Full MySQL schema (deities, temples, scriptures, chapters, verses, mantras, aartis, chalisas, festivals, panchang, puja guides, stories, media uploads).
- `database/seeders/MandirDataSeeder.php` — Seeds `mandirs.json` and core deities into MySQL.
- `app/Http/Controllers/Api/TempleController.php` — Public temple listing/detail API + Admin create/update/delete + image upload endpoint (`POST /api/v1/admin/temples/upload`).
- `app/Http/Controllers/Api/DeityController.php` — Deity listing & image upload API.
- `routes/api.php` — Versioned `/api/v1/*` routes.

## Quick Setup
```bash
composer create-project laravel/laravel sanatan-jeevan-api
cd sanatan-jeevan-api
composer require laravel/sanctum
php artisan install:api
php artisan storage:link
```
Copy the files from `d:\puscod\backend` into your Laravel project, configure `.env` for MySQL, then run:
```bash
php artisan migrate
php artisan db:seed --class=MandirDataSeeder
php artisan serve --host=0.0.0.0 --port=8000
```

## Connect Expo App
Set `EXPO_PUBLIC_API_URL` in `d:\puscod\sanatan-life\.env`:
```env
EXPO_PUBLIC_API_URL=http://YOUR_PC_IP:8000/api/v1
```
