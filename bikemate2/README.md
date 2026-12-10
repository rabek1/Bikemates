# BikeMate: Bike Buy, Sell & Rental System

HTML5 / CSS3 (Tailwind CSS) / JavaScript, PHP (Laravel 12), MySQL (XAMPP), Figma, VS Code, Git/GitHub.
Team **Down To Sky**: Fahim Muntasir (231-115-318), Mahbubul Hasan (231-115-282). Supervisor: Golam Mostofa Naeem.

## Progress
| # | Task | Status |
|---|------|--------|
| 1 | Requirements, proposal & SRS | Done (`docs/`) |
| 2 | UI/UX design (wireframes, prototype) | Done: Blade + Tailwind screens |
| 3 | Database design & user login | Done |
| 4 | Buy / sell listing module | Done: publish, edit, delete, photos, sold, enquiries, reports |
| 5 | Rental booking & user dashboard | Done: requests, overlap protection, confirm / reject / cancel |
| 6 | Admin panel & listing moderation | Done: listings, users, reports |
| 7 | Testing & bug fixes | Done: 46 automated tests, `docs/TEST_REPORT.md` |
| 8 | Final report & demonstration | Done: `docs/FINAL_REPORT.md`, `docs/DEMO_SCRIPT.md` |

## Setup (Windows + XAMPP)
Needs PHP 8.2+, Composer, Node 18+ (Node only builds the CSS).

1. Start **MySQL** in XAMPP and create an empty database `bikemate`.
2. In this folder:
```
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```
3. Open http://localhost:8000. While editing styles use `npm run dev` in a second terminal.

`php artisan storage:link` is required for uploaded photos to show. Add `APP_TIMEZONE=Asia/Dhaka` to `.env` so booking dates use Bangladesh time.

## Updating an existing install
```
composer update phpunit/phpunit
php artisan migrate
php artisan db:seed
npm run build
```
`db:seed` is safe to repeat; it only adds missing demo data.

## Demo accounts
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@bikemate.test | Admin@123 |
| Seller / rental provider | seller@bikemate.test | Demo@1234 |
| Renter / buyer | renter@bikemate.test | Demo@1234 |

## Automated tests
Create a second empty database `bikemate_test`, then:
```
composer test
```
Tests use their own database, so demo data is never touched. They need the `gd` PHP extension (on by default in XAMPP).

## Settings you can change
`config/bikemate.php`: contact details, `moderation` (`false` publishes new listings instantly), `max_images`.

## Main routes
`/` home · `/buy` · `/rent` · `/bikes/{id}` · `/sell` · `/dashboard` · `/profile` · `/admin` (admin only)
