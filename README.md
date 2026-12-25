# Kiroku

**Kiroku** (記録) is a web-based anime catalog and personal watchlist tracker built with **Laravel 8** and powered by **Tenrai API** (Jikan v4 compatible MyAnimeList data).

## Features

- **Anime Discovery**: Browse *Top Anime*, *Popular This Season*, *Popular Next Season*, and *All Time Popular* lists with pagination.
- **Search & Genre Filter**: Live AJAX search and genre filtering with built-in content filtering.
- **Anime Details**: View full synopsis, characters, staff, statistics, episode videos, recommendations, and related anime.
- **Personal Watchlist**: Track anime status (`Watching`, `Completed`, `Plan to Watch`, `Rewatching`, `Paused`, or `Dropped`) with live search and status filtering.
- **Favorites**: Save and filter favorite anime by genre.
- **Authentication & Profile**: Email/password auth (Laravel Breeze), Google & Facebook OAuth (Laravel Socialite), and customizable profile settings (name, bio, password, avatar, and banner).
- **API Caching & Concurrency**: Uses Laravel `Http::pool()` for concurrent API fetching and `Cache` to keep page loads fast and respect API rate limits.

## Tech Stack

- **Backend**: PHP (`^7.3|^8.0`, tested on PHP 8.3), Laravel `^8.75`, Laravel Breeze, Laravel Socialite
- **External API**: [Tenrai API v1](https://api.tenrai.org/documentation) (`https://api.tenrai.org/v1`)
- **Frontend**: Laravel Blade, Bootstrap 5.2, jQuery 3.6, Font Awesome 6.1, Tailwind CSS & Alpine.js (auth pages)
- **Database**: MySQL / SQLite

## Local Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-anime-list
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```
   *(If running on PHP 8.2/8.3 and lockfile constraints appear, run `composer update`.)*

3. **Configure environment**
   ```bash
   cp env-example.txt .env
   php artisan key:generate
   ```
   Update database settings in `.env` (MySQL or SQLite):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kiroku
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Optional)* Fill `GOOGLE_CLIENT_*` and `FACEBOOK_CLIENT_*` in `.env` if you want to enable OAuth login.

4. **Run migrations & create storage link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Install & build frontend assets**
   ```bash
   npm install
   npm run dev
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.
