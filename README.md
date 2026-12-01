# Nepal Explore – Laravel + Backpack starter

This is an application overlay, not a copy of the Laravel framework. Create a fresh Laravel 13 project, install Backpack 7, then copy these files into the matching paths.

## Requirements
- PHP 8.3+, Composer, MySQL 8+
- Laravel 13
- Backpack CRUD 7

## Installation
```bash
composer create-project laravel/laravel nepal-explore
cd nepal-explore
composer require backpack/crud:"^7.0"
php artisan backpack:install
```
Create database `nepal_explore` and configure `.env`:
```env
APP_NAME="Nepal Explore"
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nepal_explore
DB_USERNAME=root
DB_PASSWORD=
```
Copy the contents of this ZIP into the Laravel project, preserving directories. Then run:
```bash
php artisan storage:link
php artisan migrate --seed
php artisan serve
```
Visit `/` for the public site and `/admin` for Backpack.

## Admin account
The seeder creates:
- Email: admin@nepalexplore.test
- Password: password

Change this password immediately outside development. The admin account is marked `is_admin=1`. Update Backpack's `app/Http/Middleware/CheckIfAdmin.php` so `checkIfUserIsAdmin($user)` returns `$user->is_admin`.

## Important notes
- Booking requests are stored as `pending`; this starter does not take payments.
- Estimated costs are in NPR and are illustrative.
- Public registration creates non-admin accounts.
- Add validation, authorization policies, rate limiting, tests and production mail/storage configuration before deployment.
