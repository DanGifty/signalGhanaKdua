# CLAUDE.md

## Project Summary

Signal Ghana Hotspots is a single-tenant Laravel 13 e-commerce site that sells prepaid internet vouchers to customers in Ghana. Visitors browse data plans, pay via Paystack (Mobile Money or card), and immediately receive a WiFi voucher code on-screen. An admin area (password-protected, `is_admin` flag) lets staff upload voucher inventory (CSV/XLSX), manage plans, review orders, and read contact enquiries. There is no public user registration — only anonymous purchasing and a single admin role.

---

## Tech Stack

| Layer | Choice | Version |
|---|---|---|
| Language | PHP | ^8.3 |
| Framework | Laravel | ^13.8 |
| Database | SQLite (dev/test) | — |
| Queue / Cache | Database driver | — |
| Frontend | Blade + Tailwind CSS v4 | TW ^4.0 |
| Build tool | Vite | ^8.0 |
| Payments | Paystack API | via `PaymentServices` |
| Excel import | maatwebsite/excel | ^3.1 |
| Testing | PHPUnit | ^12.5 |
| Linter | Laravel Pint | ^1.27 |
| Dev runner | concurrently (composer dev) | ^9.0 |

No Livewire, Inertia, Vue, Sanctum, or Breeze. Pure server-side Blade with static Tailwind CSS (no Alpine.js either). The admin panel uses a vendored Bootstrap/Sneat theme located in `public/vendor/` (CSS/JS served as static assets, not built by Vite).

---

## Directory Map

```
app/
  Http/
    Controllers/       Public-facing and admin controllers (flat, no subdirectory split beyond Admin prefix)
    Middleware/        EnsureUserIsAdmin — the only custom middleware
    Requests/          Form Request classes for all write operations
    Resources/         API resources (InternetPlanResource, VoucherOrderResource, ContactMessageResource)
  Imports/             VouchersImport — Maatwebsite Excel import class
  Models/              5 Eloquent models (see below)
  Providers/           AppServiceProvider (empty)
  Services/            PaymentServices — thin Paystack HTTP wrapper
  Sevices/             EMPTY DIRECTORY — typo, can be deleted

bootstrap/
  app.php              Registers 'admin' middleware alias → EnsureUserIsAdmin

config/
  paystack.php         Custom config reading PAYSTACK_* env vars

database/
  migrations/          8 migration files (latest: vouchers table + composite index)
  seeders/             DatabaseSeeder — creates admin user + 7 seed plans
  factories/           InternetPlan, User, VoucherOrder, ContactMessage factories

public/
  vendor/              Vendored Sneat Bootstrap theme (CSS/JS, not managed by npm)
  js/, css/            Custom JS/CSS (not Vite-managed)
  samples/             Sample Excel/CSV files for voucher import

resources/
  views/
    layouts/site.blade.php   Public site chrome (Sneat Bootstrap, navbar mostly commented out)
    admin/                   Admin Blade views + admin/layout.blade.php
    pages/                   Public-facing pages (home, plans, plan-show, buy-voucher, contact, voucher-success)
    payment/                 success.blade.php, failed.blade.php
  css/app.css          Tailwind CSS entry (used by Vite for public pages)
  js/app.js            JS entry (empty/minimal)

routes/
  web.php              All routes — public + admin grouped under /admin prefix

tests/
  Feature/             AdminDashboard, AdminVoucherCreate, AdminVoucherImport, VoucherPaymentAvailability tests
  Unit/                ExampleTest only (placeholder)
```

---

## Domain Models

| Model | Table | Key Relationships | Notes |
|---|---|---|---|
| `InternetPlan` | `internet_plans` | `hasMany(VoucherOrder)`, `hasMany(Voucher, 'package_id')` | Slug-routed, `features` cast as JSON array, `sort_order` controls display order |
| `Voucher` | `vouchers` | `belongsTo(InternetPlan, 'package_id')`, `belongsTo(User, 'uploaded_by')` | Inventory item. Status: `active` → `used` / `expired`. Uploaded in bulk via CSV/XLSX |
| `VoucherOrder` | `voucher_orders` | `belongsTo(InternetPlan)` | One order per purchase. `reference` = `SG-XXXXXXXX`. `voucher_code` populated at payment success |
| `ContactMessage` | `contact_messages` | none | Inbound enquiry. `status`: `new` / admin-managed |
| `User` | `users` | none (admin only) | `is_admin boolean` controls access. Attribute-based fillable/hidden (PHP 8 attributes) |

Composite index on `(vouchers.package_id, vouchers.status)` speeds up the checkout availability check.

---

## Architecture Patterns

- **No service layer beyond** `PaymentServices` — business logic lives in controllers.
- **No repositories** — plain Eloquent queries inline in controllers.
- **Form Requests** used for all write routes (validation + authorization).
- **API Resources** used to shape model data passed to Blade views via `->resolve()` (not a JSON API — resources are resolved to arrays for Blade).
- **Auth**: Laravel's built-in `Auth::attempt()` + `is_admin` flag. No Sanctum, Breeze, or Jetstream. Custom middleware `EnsureUserIsAdmin` guards the `admin` group.
- **Payment flow**: `makePayment` → Paystack redirect → Paystack callback → `handleSuccessfulPayment` (DB transaction + `lockForUpdate` to prevent double-voucher consumption on replay).
- **Queues/Jobs**: Queue connection set to `database` in config, but no jobs are defined yet. `composer dev` starts `php artisan queue:listen`.
- **Caching**: `CACHE_STORE=database` by default. No explicit cache calls in the codebase.
- **Frontend**: Tailwind CSS v4 via Vite for public pages. The admin panel uses a pre-built Sneat Bootstrap theme (`public/vendor/`), loaded as static files — it is **not** compiled by Vite. The `@vite` directive is currently commented out in `site.blade.php`.

---

## Key Conventions

1. **Controller naming**: Prefix admin controllers with `Admin` (e.g. `AdminPlanController`). Public controllers have no prefix.
2. **Route naming**: Admin routes use `admin.` prefix and live under `Route::prefix('admin')->middleware(['auth','admin'])`. Public routes at root.
3. **Theme array**: Every controller action passes a `$theme` array of CSS values to the view. Keep this pattern — pages have distinct color themes.
4. **Resources as view data**: `InternetPlanResource::collection(...)->resolve()` converts models to plain arrays for Blade. Do not pass raw Eloquent models to views that already have a resource.
5. **Voucher availability check** happens twice — at `makePayment` (pre-flight) and inside `handleSuccessfulPayment` (within a DB transaction with `lockForUpdate`). Both checks are required to handle race conditions and Paystack callback replays.
6. **User model**: Uses PHP 8 `#[Fillable]` / `#[Hidden]` attributes instead of `$fillable`/`$hidden` properties. Maintain this style.
7. **Seeder idempotency**: `InternetPlan::updateOrCreate` by slug. Safe to re-run.
8. **Import validation**: `VouchersImport` uses `WithValidation` + `WithChunkReading` (500 rows). Validates `voucher_code` uniqueness against existing DB rows.

---

## How to Run

```bash
# First-time setup
composer setup          # install deps, .env copy, key gen, migrate, seed, npm install, npm build

# Local dev (runs server + queue + log tail + vite concurrently)
composer dev

# Tests
composer test           # clears config cache then runs PHPUnit against SQLite :memory:

# Asset build only
npm run build           # production Vite build
npm run dev             # Vite HMR dev server

# Linting
./vendor/bin/pint       # Laravel Pint (PSR-12 + Laravel style)
```

Tests use `RefreshDatabase` + SQLite `:memory:` (set in `phpunit.xml`). Some feature tests set `$seed = true` — the seeder must stay compatible with the test assumptions (at least one `InternetPlan` must exist).

---

## Things Worth a Contributor's Attention

1. **`app/Sevices/` (typo directory)** — empty directory with a misspelled name. Safe to delete; `PaymentServices.php` is in `app/Services/`.
2. **Vite is not wired into the admin layout** — `site.blade.php` has `@vite` commented out. The admin panel (`admin/layout.blade.php`) likely has its own asset loading. The public pages CSS/JS from Vite only works if `npm run build` has been run (or `npm run dev` is running).
3. **`VoucherOrder.voucher_code`** is populated at callback time (not at order creation). The `makePayment` method generates a placeholder `VC-XXXXXXXX` value that is immediately overwritten on success. Check whether that placeholder row is intentional or leftover.
4. **No webhook endpoint** — `config/paystack.php` defines `webhook_secret` but there is no webhook route. Callback relies on the redirect URL. If a user closes the browser before the redirect, the order stays `pending`.
5. **No pagination** — `AdminDashboardController` fetches entire tables (`VoucherOrder::latest()->get()`). This will degrade with large datasets.
6. **No CI** — no `.github/workflows` or equivalent. Tests must be run manually.
7. **Paystack keys not in `.env.example`** — `PAYSTACK_PUBLIC_KEY`, `PAYSTACK_SECRET_KEY`, `PAYSTACK_WEBHOOK_SECRET` are referenced by `config/paystack.php` but missing from `.env.example`. A new developer won't know to set them.
8. **`$seed = true` in `VoucherPaymentAvailabilityTest`** — this test runs the full `DatabaseSeeder` (which reads `SEED_ADMIN_EMAIL` / `SEED_ADMIN_PASSWORD` env vars). Works in CI/locally because of the `env()` fallback, but worth knowing.

---

## Open Questions

1. **Admin layout (`admin/layout.blade.php`)** — does it load Vite assets or only the vendored Sneat theme? Should the `@vite` directive in `site.blade.php` be uncommented for production?
2. **Placeholder voucher_code in `makePayment`** — is the `'VC-'.Str::upper(Str::random(10))` value on the order row intentional, or should `voucher_code` remain null until the payment succeeds?
3. **Webhook support** — is a Paystack webhook endpoint planned? Without it, orders stay `pending` if the browser redirect fails.
4. **SMS delivery** — the HomeController copy says vouchers arrive "by SMS", but there is no SMS-sending code anywhere. Is this planned, removed, or handled by a third party outside this codebase?
5. **`app/Sevices/` directory** — confirm it can be deleted (it's empty).
6. **Multi-currency / locale** — prices are displayed as `GH₵` (Ghanaian cedi) but the Paystack amount is `price * 100`. Is this always GHS, or is multi-currency on the roadmap?
7. **`Voucher.status` enum vs `VoucherOrder.status` string** — `vouchers.status` is a DB `enum('active','used','expired')`, while `voucher_orders.status` is a plain `string` (`pending`/`paid`/`failed`). Should `VoucherOrder.status` also be an enum or cast to one?
