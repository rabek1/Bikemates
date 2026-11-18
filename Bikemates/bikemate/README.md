# BikeMate: Bike Buy, Sell & Rental System

Stack: HTML5 / CSS3 (Tailwind CSS) / JavaScript, PHP (Laravel 12), MySQL (XAMPP), Figma, VS Code, Git/GitHub.

## Progress
| # | Task | Status |
|---|------|--------|
| 1 | Requirements, proposal & SRS | Done (`docs/`) |
| 2 | UI/UX design (wireframes, prototype) | Done: Blade + Tailwind screens |
| 3 | Database design & user login | Done: migrations, models, auth, profile |
| 4 | Buy / sell listing module | Next (catalogue, filters, details already work) |
| 5 | Rental booking & user dashboard | Next |
| 6 | Admin panel & listing moderation | Next |
| 7-8 | Testing, final report | Later |

## Setup (Windows + XAMPP)
Requires PHP 8.2+ (8.3 recommended), Composer, Node 18+.

1. Start **MySQL** in XAMPP, then create an empty database named `bikemate` in phpMyAdmin.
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
3. Open http://localhost:8000. During styling work run `npm run dev` in a second terminal instead of `npm run build`.

macOS/Linux: use `cp` instead of `copy`.

## Demo accounts
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@bikemate.test | Admin@123 |
| Seller | demo@bikemate.test | Demo@1234 |

## Home page structure (edit one file per section)
| File | Section |
|------|---------|
| `resources/views/home.blade.php` | Assembles the page: reorder or remove sections here |
| `resources/views/home/hero.blade.php` | Headline, price badge, bike visual, search pill |
| `resources/views/home/brands.blade.php` | Premium brands carousel |
| `resources/views/home/listings.blade.php` | Latest bikes for sale / rent |
| `resources/views/home/how-it-works.blade.php` | 4-step guide |
| `resources/views/home/promo-slider.blade.php` | Dark promo slider |
| `resources/views/home/faq.blade.php` | FAQ accordion |
| `resources/views/home/app-banner.blade.php` | App "coming soon" banner |
| `resources/views/partials/` | `navbar`, `footer`, `floating-actions` (WhatsApp + back to top) |
| `config/bikemate.php` | Text content: brands, steps, slides, FAQs, contact details, socials |

Images (optional): put a hero photo at `public/images/hero-bike.png` and brand logos at `public/images/brands/{slug}.svg` (for example `yamaha.svg`, `royal-enfield.png`). Without them the page shows a line-art bike and text wordmarks.

## Database (see `database/migrations`)
`users` (role: user/provider/admin, status: active/suspended), `bikes`, `listings` (type sale/rent, status pending/active/rejected/sold), `bike_images`, `rental_bookings` (pending/confirmed/rejected/cancelled), `reports`.

## Design tokens (tailwind.config.js)
navy `#1e2741`, navy-deep `#162338`, paper `#f6f7f9`, mist `#f0f4f8`, line `#dee3ea`; home redesign adds accent `#e9a300`, charcoal `#3b3b3e`, night `#22242e`.

## Implemented requirements
FR-1 register, FR-2 login/logout (throttled, suspended accounts blocked), FR-3/4/5 browse, filter and view bikes, FR-17 profile update.
