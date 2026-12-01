# KINGDOM CONNECT

**One Body. One Faith. One Mission. Connected in Christ.**

KINGDOM CONNECT is a multi-tenant church SaaS built with Laravel 12 for membership, stewardship, sermons, events, fellowship, pastoral care, reporting, and platform administration.

Developed by [Reagansoft Innovation Limited](https://reagansoftinnovation.com) | +256772514889

## Stack

- PHP 8.2+ / Laravel 12
- MySQL/MariaDB
- Blade + Tailwind CSS 4
- React 19 + TypeScript SPA (`/app/*`) via Vite
- PHPUnit feature/unit tests

## System vs Website Separation

- **System/platform**: `system.sql`, platform/admin tables and flows (churches, plans, subscriptions, invoices, payments, platform users/roles/permissions, settings, integrations, audit/support). Keep platform changes in system scope.
- **Website/church domain**: `website.sql`, tenant/church tables and flows (members, giving, sermons, events, fellowship, prayer, devotionals, attendance, ministry, projects, bookstore, reports). Keep church/website changes in website scope.
- Do not mix system and website concerns in schema or feature ownership.

## Local Setup

1. Install dependencies:
   - `composer install`
   - `npm install`
2. Configure environment:
   - Copy `.env.example` to `.env`
   - Set `APP_KEY` (`php artisan key:generate`)
   - Configure MySQL `DB_*` values
3. Database:
   - Create database (default: `multi_church_saas`)
   - Run migrations: `php artisan migrate`
   - Seed baseline data if needed: `php artisan db:seed`
4. Build/run:
   - `npm run build` (or `npm run dev`)
   - Serve via Apache/XAMPP or `php artisan serve`

## Testing

Use PHP 8.2+:

```powershell
C:\xampp\php82\php.exe artisan test --compact
```

## Security & Operations Notes

- Do not commit `.env`, credentials, or local login artifacts.
- Payment integrations must use real provider confirmation/webhooks; no simulated production success.
- Tenant isolation is enforced by `TenantContext`/`BelongsToChurch` and request middleware.
- Subscription lifecycle includes trial/active/grace/expiry handling; restricted access should be explicit.

## Key Paths

- `config/kingdom.php` - brand, developer, provider, language/currency config
- `routes/web.php`, `routes/api.php` - web and API routes
- `system.sql`, `website.sql` - schema sources
- `database/migrations/*` - additive/compatibility migrations
- `docs/*` - architecture, audit/roadmap, roadmap
