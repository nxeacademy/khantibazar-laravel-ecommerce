# খাঁটিবাজার — Khantibazar (Laravel E-commerce)

Original Bangladeshi grocery e-commerce store, built with **Laravel 12 + PHP 8.3** (MySQL in production, SQLite for local dev/testing). Structure and features were informed by a public, evidence-based analysis of how leading BD grocery stores work (categories, badges, shop filters, 6-step order tracking, COD/bKash payments, Dhaka ৳70 / outside ৳130 delivery) — all code, branding, copy and images are original.

## Design
- **Palette (changed from the reference's green scheme):** Royal Indigo `#3730A3` / Deep `#1E1B4B` + Amber `#F59E0B` + Coral CTA `#C2410C` on warm lavender-white `#F7F7FC`, via CSS variables in `public/css/app.css`.
- **Font:** Hind Siliguri (correct Bengali rendering).
- Mobile-first, sticky bottom nav, 44px touch targets, visible focus states, zero horizontal overflow (verified at 390px & 1440px).

## Features
- Storefront: home (featured categories, top selling, new arrivals, testimonials), shop with search / category / max-price / sorting + pagination, product pages with variants + live price switch, offers page.
- Session cart, checkout (COD live; bKash & SSLCommerz as clearly-labelled config stubs), order success with order number.
- Public live order tracking with 6-step timeline (Placed → Approved → Ready to Ship → Packed → In Transit → Delivered). Full street address is NOT shown publicly (privacy).
- Customer accounts: register/login by phone + password (bcrypt, rate-limited), profile/address, order history, one-click re-order, checkout auto-fill.
- Admin at `/admin` with its own separate login + `is_admin` role middleware (never linked in the storefront footer): dashboard stats, product add/delete, categories, order status + payment management, customer list.
- SEO: per-page title/meta/OG/Twitter, canonical, JSON-LD Organization/WebSite/Store graph on every page, Product + BreadcrumbList schema on product pages, dynamic `/sitemap.xml`, `/robots.txt`.
- Security: Eloquent (prepared statements), `@csrf` on every form, Blade escaping, validation everywhere, hashed passwords, login throttling, admin route protection.

## Quick start
```bash
composer install
cp .env.example .env   # defaults: APP_NAME=Khantibazar, DB_CONNECTION=sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
For MySQL production: set `DB_CONNECTION=mysql` and DB_* values in `.env`, then migrate.

## Demo logins (change before production!)
- Admin: `admin@khantibazar.com` / `Admin@12345` at `/admin/login`
- Customer: phone `01700000002` / `Customer@123` at `/login`

## Tests
```bash
php artisan test --filter=StorefrontTest   # 4 feature tests: pages, guest order+track, auth+admin guard, bad password
```
Also verified by live HTTP flow tests (cart → checkout → tracking → admin status update) and Playwright screenshots at 390px/1440px.

## Notes / stubs
- Payment gateways (bKash, SSLCommerz) and courier (SteadFast) are configuration stubs — add merchant keys/API credentials in `.env` and implement the gateway controllers before taking real payments.
- Product images are original generated SVG demo placeholders in `public/images/products/` — replace with real product photography before launch.
- Seeded catalog (18 products, 8 categories) is sample data.
