# Development Roadmap

This roadmap records the inspected starting state and the delivery sequence.

## Inspection result

Start state: Laravel 12 skeleton only. No application models, controllers, views, API routes, business logic, SQL files or tests existed. `vendor/` contained incomplete Composer downloads. PHP 8.0 was on PATH while Laravel 12 requires PHP 8.2+, so a portable PHP 8.2 toolchain was provisioned for development and verification. MariaDB 10.4 was available locally.

Working modules found: framework bootstrap only.

Missing modules: every product module listed in the master brief.

Broken features found: dependencies not installed, default SQLite configuration conflicting with the MySQL requirement, default welcome page only.

Duplicated code found: none beyond framework defaults.

## Phase 1 — Foundation (implemented)

- Portable PHP 8.2/Composer verification toolchain.
- MySQL/MariaDB configuration and databases.
- `system.sql` and `website.sql` as the only SQL schema sources.
- Tenant-aware models, global scope, church resolution, RBAC, subscription gates.
- Central SaaS dashboards and church registration/subscription flow.
- Premium design system, layout components and public landing page.

## Phase 2 — Member and financial core (implemented)

- Member registration, profiles, directory, CSV import, privacy flags.
- Tithe calculator with explicit consent and private income storage.
- Giving records, receipts, pledges, payment methods and transaction ledger.
- Double-entry accounting, chart of accounts, approvals and audit logs.
- Payment adapter interface with manual and test providers, webhook verification and idempotency.

## Phase 3 — Ministry product modules (implemented)

- Sermons, series, Bible verses, devotionals, reading plans and daily verse.
- Live services, replay metadata and moderated live chat.
- Events, registrations, attendance and QR check-in.
- Ministries, volunteers, projects and external donations.
- Bookstore, cart, orders and protected digital downloads.
- Messaging, announcements, prayer requests and pastoral appointments.
- Child profiles, guardian links and child-safety messaging rules.
- Notifications, preferences and scheduled reminders.

## Phase 4 — Testing and delivery (implemented)

- Feature tests for tenant isolation, registration, giving calculation, RBAC and payment webhooks.
- Installation, deployment, backup, user and administrator guides.
- PWA manifest and service worker.
- Native build configuration and explicit platform limitations.

## Known constraints

- Signed iOS production builds require macOS/Xcode and an Apple developer account.
- Windows/Linux desktop installers require separate build hosts and signing material.
- Live payments require real provider credentials; test mode is available without credentials.
- Real email/SMS/WhatsApp delivery requires provider credentials; log/array drivers are used by default.
