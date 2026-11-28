# Platform Architecture

REAGANSOFT INNOVATION LIMITED — Global Church Management, Digital Ministry & Fellowship Ecosystem

## Technology

- PHP 8.2+ / Laravel 12, MySQL/MariaDB 10.4+, REST-first routing, queued jobs, scheduler.
- Blade + Tailwind CSS 4 design system with a single responsive web/PWA client.
- One shared API and database for web, PWA and future Android/iOS/Windows/Linux wrappers.
- Native builds use the same API; iOS signing requires macOS/Xcode and is prepared as configuration, not produced on Windows.

## Multi-tenancy

- Every tenant-owned table has `church_id` with a foreign key and index.
- `TenantScope` automatically constrains tenant models to the active church.
- Church is resolved from subdomain, `/c/{slug}` route prefix, `X-Church-Slug` API header, or authenticated user.
- Super admin explicitly opts out with `withoutTenantScope()`; ordinary queries can never cross churches.
- All writes re-check the active church before save.

## Identity and access

- `users` authenticate; `members`, `pastors` and staff profiles extend users.
- Roles and permissions are database-driven and church-scoped.
- Middleware: `tenant`, `role`, `permission`, `subscription`, `api.token`, `secure.headers`.
- Sensitive personal data (income, pastoral notes, donor details) is separated and access-controlled.

## Data ownership

- `system.sql` holds central SaaS tables: churches, plans, subscriptions, billing, users, roles, permissions, integrations, audit and support.
- `website.sql` holds tenant product tables: members, giving, sermons, events, projects, bookstore, communication, attendance and reports.
- No application table is created outside these two files. A single migration executes both files and can reverse them.

## Financial model

- Church subscription revenue is stored only in central tables.
- Church giving, accounting and projects are stored only in tenant tables.
- Payment providers are adapter classes behind one interface; credentials are encrypted server-side.
- Webhooks verify signatures and use idempotency keys to prevent duplicate postings.
- No card numbers or security codes are stored. Recurring giving is an explicit authorization with cancellation.

## Application surfaces

- Public marketing site at `/`.
- Church registration and subscription at `/register/church`, `/pricing`, `/subscribe`.
- Auth at `/login`, `/register`, `/forgot-password`.
- Member app at `/app`.
- Role dashboards at `/app/pastor`, `/app/finance`, `/app/admin`, `/app/super`.
- Public church website at `/site/{slug}` or `{slug}.domain`.
- REST API under `/api/v1`.

## Security and compliance

- Hashed passwords, CSRF, XSS escaping, prepared SQL, rate limits, secure headers, encrypted secrets.
- Audit logs for financial and administrative changes.
- Consent flags for income, pastoral data and donor privacy.
- Data export and deletion workflows respect financial retention rules.
- Child protection policy prevents unrestricted adult-to-minor private messaging.

## Platform status

The web application, API, shared schema and PWA shell are implemented in this repository. Native build configurations are supplied in `mobile/`; producing signed iOS binaries requires macOS/Xcode, and desktop installers require platform-specific build hosts.
