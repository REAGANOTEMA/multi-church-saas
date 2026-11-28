# KINGDOM CONNECT — Project Audit, Architecture & Delivery Roadmap

*One Body. One Faith. One Mission. Connected in Christ.*

Developer: **Reagansoft Innovation Limited** — https://reagansoftinnovation.com — +256772514889

## 1. Audit result (before changes)

The existing project was inspected in full: backend (`app/`, 103 PHP files), database (`system.sql` 27 tables, `website.sql` 47 tables, one raw-SQL migration, one seeder), frontend (54 Blade files, Tailwind 4 CSS, three layouts), routes (79 web, 7 API), configuration, tests and documentation.

### What already worked and was preserved
- Laravel 12 / PHP 8.2+ / MySQL foundation, 74-table relational schema with 116 declared foreign keys and no duplicate table names or seeded user data.
- Model layer with a tenant global scope, giving/tithe calculator, subscription plans, member CRUD and import, sermon/event/project/bookstore CRUD, announcements, prayer requests, super-admin pages, MFA (TOTP + recovery codes), API tokens and REST read endpoints.
- A coherent navy/gold/ivory Tailwind design system, reusable Blade components, responsive public/auth/workspace layouts and skip links.

### Critical defects found
1. **Cross-tenant access:** `X-Church-Slug` and `?church=` overrode the authenticated user's church and were persisted to the session (`app/Support/TenantContext.php:54-66`, `app/Http/Middleware/ResolveChurch.php:17-19`). Search queries used ungrouped `orWhere`, defeating the scope (`MemberController.php:20-25`, `GivingController.php:21-25`, `ApiController.php:43-47`). `EnsureRole` globally bypassed tenant scoping (`EnsureRole.php:27-29`).
2. **No authorization on tenant routes:** all 46 product routes required only `auth` + `subscription`; `permission` middleware was registered but never used. Any member could edit members, finances, sermons or prayer requests.
3. **Lifecycle bypass:** pending and suspended churches remained fully usable; `activeSubscription()` ignored expiry/grace dates.
4. **API broken without a header:** API middleware has no session, but `TenantContext` called `$request->session()` unconditionally.
5. **Payments:** only an always-successful test gateway was bound in production; no webhooks, invoice payment, refunds or reconciliation; bookstore tax hardcoded to zero.
6. **Fake UI:** static notification panel, decorative MFA QR, "test gateway" checkout copy, stale Laravel `welcome.blade.php`, feature claims for absent modules.
7. **No rate limits, no password recovery, weak CSP, plaintext token display, PII in logs, unvalidated CSS colors.**
8. **Models/tables without controllers:** fellowship, messages, appointments, attendance, ministries, volunteers, Bible, devotionals, live worship, accounting, pledges, recurring giving, digital downloads, support desk, notification preferences.
9. **Tests:** only two skeleton tests; documentation claimed modules that did not exist.
10. **Assets:** no Vite build output existed, so the `@vite` guards silently suppressed all CSS/JS.

## 2. Target architecture

| Layer | Decision |
|---|---|
| Backend | Laravel 12, PHP 8.2+, MySQL/MariaDB, REST API v1, queued jobs + scheduler, service layer, policies/gates via role-permission tables |
| Web UI | Blade + Tailwind 4 components (preserves and extends the working frontend; no React dependency is introduced) |
| Mobile/desktop | One API + PWA shell; native wrappers require platform toolchains and signing (documented separately) |
| Tenancy | Single database, `church_id` on every tenant table, global scopes, fail-closed context resolution, server-side membership verification on every request |
| Finance | Separation of Reagansoft subscription revenue from church giving/accounting; double-entry journals, approvals, audit logs; no income data in general reports |
| Payments | Provider adapters behind one interface, signed webhooks, idempotency keys, test mode explicitly labelled; no card data stored |
| Privacy | Consent flags, directory visibility, confidential prayer/pastoral rules, child safeguarding, encrypted integration credentials |

### Security invariants
- The authenticated user's church is authoritative. Header/query/subdomain tenant switching is only permitted for platform administrators and public, explicitly church-scoped routes.
- Every mutating route carries `permission:` or `role:` middleware plus controller-level checks.
- All searches group `orWhere` clauses.
- Suspended, expired and unsubscribed churches receive restricted read-only access with a clear grace period; they are never locked out of their own data.
- Financial writes are idempotent and audited; no successful status is set before provider confirmation.

## 3. Delivery roadmap

| Phase | Scope | Status |
|---|---|---|
| 0 | Full audit, toolchain (PHP 8.3 CLI, Vite build), baseline migrations | Done |
| 1 | Security foundation: tenant guard, RBAC, lifecycle, rate limits, password reset, headers, audit logging | In progress |
| 2 | Premium brand system, public site, role dashboards, real notifications | Pending |
| 3 | Fellowship feed, comments/reactions, prayer/testimony centre | Pending |
| 4 | Ministries, volunteers, events/attendance, appointments, messaging | Pending |
| 5 | Bible/devotionals, sermons, live worship, bookstore, projects/donations | Pending |
| 6 | Finance/accounting, pledges/recurring giving, reports/exports, subscriptions | Pending |
| 7 | Public church sites/discovery, API expansion, PWA | Pending |
| 8 | Automated tests, documentation, deployment verification | Pending |

"Done" means implemented **and** verified with migrations/tests/build, not merely scaffolded.

## 4. Verification log

Recorded in `docs/verification.md` as work proceeds.

*To the glory of Yeshua HaMashiach — Jesus Christ, our Lord and Messiah.*
