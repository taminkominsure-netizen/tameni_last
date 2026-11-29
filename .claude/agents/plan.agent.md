---
name: plan
description: Describe what this custom agent does and when to use it.
tools: Read, Grep, Glob, Bash # specify the tools this agent can use. If not set, all enabled tools are allowed.
---
Define what this custom agent does, including its behavior, capabilities, and any specific instructions for its operation.
# Taminnn — Motor Insurance Platform Documentation

**Project:** Taminnn (تأمينون) — BCare Motor Insurance Platform  
**Version:** 4.0 — Final Consolidated  
**Last Updated:** February 13, 2026  
**Status:** Production-Ready  
**Path:** `D:\car_insurance2026\last vergin\taminnn\laravel\`

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Tech Stack](#2-tech-stack)
3. [Architecture (DDD)](#3-architecture)
4. [Controllers](#4-controllers)
5. [Services](#5-services)
6. [Actions](#6-actions)
7. [Models](#7-models)
8. [Events & Listeners](#8-events--listeners)
9. [DTOs & Value Objects](#9-dtos--value-objects)
10. [Infrastructure Layer](#10-infrastructure-layer)
11. [Livewire Components](#11-livewire-components)
12. [Security](#12-security)
13. [Testing](#13-testing)
14. [Database](#14-database)
15. [Deployment](#15-deployment)
16. [Commands Reference](#16-commands-reference)
17. [Code Standards](#17-code-standards)
18. [History & Changelog](#18-history--changelog)

---

<a name="1-project-overview"></a>

## 1. Project Overview

Motor insurance platform for Saudi Arabia — full 12-step quote wizard, payment processing, admin dashboard, real-time monitoring.

### Key Metrics

| Metric | Value |
|--------|-------|
| Controllers | 27 (7 DDD + 20 legacy) |
| Services | 8 (all in Domains, 983 lines) |
| Actions | 15 (542 lines) |
| Models | 11 (10 legacy + 1 domain) |
| DTOs | 8 (498 lines) |
| Events | 13 (5 legacy + 8 domain) |
| Listeners | 8 (213 lines) |
| Livewire Components | 3 (378 lines) |
| Form Requests | 21 (8 legacy + 13 domain) |
| Enums | 3 PHP 8.1 enums |
| Value Objects | 1 (Money) |
| Infrastructure | 4 files (contracts + adapters) |
| Custom Middleware | 5 |
| Tests | 89 passing / 231 assertions |
| Total PHP files | ~156 |

---

<a name="2-tech-stack"></a>

## 2. Tech Stack

```yaml
Backend:
  Framework: Laravel 10.50.0
  PHP: ^8.1
  Database: MySQL 8.0+

Frontend:
  Build: Vite 7.3.1
  CSS: TailwindCSS 3.1
  JS: Alpine.js 3.4.2
  UI: Livewire 3.2
  Admin Theme: Tabler 1.4.0

Real-time:
  WebSocket: Laravel Reverb 1.7
  Broadcasting: Laravel Echo 2.3.0 + pusher-js 8.4.0

Auth:
  API: Sanctum 3.3
  Admin: Session-based with Gates

Dev Tools:
  IDE Helper: barryvdh/laravel-ide-helper
  Analysis: Larastan/PHPStan
  Formatting: Laravel Pint
  Testing: PHPUnit 10
```

---

<a name="3-architecture"></a>

## 3. Architecture (DDD)

5 bounded contexts implemented across 68 domain files:

```
app/
├── Core/                            Foundation (3 enums, 1 value object)
│   └── Support/
│       ├── Enums/                   InsuranceType, MobileNetwork, QuoteStep
│       └── ValueObjects/            Money
│
├── Domains/                         Business Logic
│   ├── Motor/        (40 files)     Quote wizard, 13 step actions, violations
│   ├── Admin/        (8 files)      Dashboard, client management, stats
│   ├── Customer/     (7 files)      Registration, verification
│   ├── Payment/      (11 files)     Payment flow, gateway integration
│   └── Pricing/      (2 files)      DTOs only (PricingInput, PricingResult)
│
├── Infrastructure/                  Anti-Corruption Layer
│   └── Integrations/
│       ├── Contracts/               PaymentGateway, IdentityVerification
│       ├── Hyperpay/                HyperpayAdapter (149 lines)
│       └── Nafeth/                  NafethAdapter (127 lines)
│
├── Shared/                          Cross-domain
│   └── Exceptions/                  IntegrationException
│
├── Http/                            Legacy (kept for compatibility)
│   ├── Controllers/                 20 controllers
│   ├── Middleware/                   14 (5 custom)
│   └── Requests/                    8 form requests
│
├── Livewire/                        3 components
├── Models/                          10 Eloquent models
├── Events/                          5 legacy events
├── Observers/                       2 (Client, Notification)
└── Providers/                       6 service providers
```

### Domain Details

**Motor** — Core insurance domain:

- 13 Step Actions (SubmitStepOne through SubmitStepEleven, SubmitNafazLogin, SubmitRaghyLogin)
- 2 Controllers (QuoteController 239 lines, ViolationController 70 lines)
- 2 Services (StepOrchestrator 71 lines, ViolationService 122 lines)
- 3 DTOs, 3 Events, 3 Listeners, 13 Form Requests, 1 Model (Quote)

**Admin** — Dashboard & management:

- 3 Controllers (AdminUtilityController, ClientMonitorController, NotificationController)
- 5 Services (AdminUtility, ClientMutation 199 lines, ClientQuery 161 lines, DashboardStats 136 lines, Notification)

**Payment** — Payment processing:

- 1 Action (InitiatePayment 66 lines)
- 1 Controller (PaymentFlowController 62 lines)
- 1 Service (PaymentFlowService 164 lines)
- 2 DTOs, 3 Events, 3 Listeners

**Customer** — Registration & verification:

- 1 Action (RegisterCustomer 33 lines)
- 1 Controller (RegistrationController 132 lines)
- 1 DTO, 2 Events, 2 Listeners

**Pricing** — DTO definitions only:

- PricingInputDTO 29 lines, PricingResultDTO 53 lines

---

<a name="4-controllers"></a>

## 4. Controllers

### Domain Controllers (7 controllers, 642 lines)

| Controller | Domain | Lines | Purpose |
|-----------|--------|-------|---------|
| QuoteController | Motor | 239 | 12-step wizard orchestration |
| ViolationController | Motor | 70 | Violation checks (AJAX) |
| PaymentFlowController | Payment | 62 | Payment journey |
| RegistrationController | Customer | 132 | Customer registration + AJAX |
| AdminUtilityController | Admin | 28 | Cleanup operations |
| ClientMonitorController | Admin | 79 | Real-time monitoring |
| NotificationController | Admin | 32 | Notification retrieval |

### Legacy Controllers (20 controllers, 1,141 lines)

| Controller | Lines | Notes |
|-----------|-------|-------|
| Dashboard/ClientController | 276 | Largest legacy — candidate for Admin domain |
| Dashboard/ViolationsController | 111 | Violation management |
| Dashboard/ServiceController | 77 | Service CRUD |
| Api/DashboardLiveController | 74 | Live dashboard API |
| Dashboard/FeatureController | 61 | Feature CRUD |
| Dashboard/MaintenanceController | 59 | Maintenance utilities |
| FrontendController | 50 | Landing page |
| ProfileController | 49 | Laravel Breeze standard |
| Dashboard/SettingController | 40 | Settings CRUD |
| Dashboard/DashboardController | 26 | Dashboard index |
| Auth/* (9 controllers) | ~320 | Laravel Breeze (standard, do not modify) |
| Controller (base) | 9 | Base class |

### Removed Controllers (no longer exist)

- ~~NewProcessController~~ (was 913 → 305 lines, split into 4 domain controllers)
- ~~StepController~~ (was 502 lines, replaced by QuoteController)
- ~~Client/RegistrationController~~ (split into Customer + Admin domains)
- ~~NotificationController~~ (moved to Admin domain)

---

<a name="5-services"></a>

## 5. Services

All 8 services reside in `app/Domains/*/Services/`:

| Service | Domain | Lines | Purpose |
|---------|--------|-------|---------|
| ClientMutationService | Admin | 199 | Client data mutations |
| PaymentFlowService | Payment | 164 | Payment flow orchestration |
| ClientQueryService | Admin | 161 | Client queries & search |
| DashboardStatsService | Admin | 136 | Dashboard analytics + caching |
| ViolationService | Motor | 122 | Violation checks |
| AdminUtilityService | Admin | 83 | Admin utilities |
| StepOrchestrator | Motor | 71 | Step navigation logic |
| NotificationService | Admin | 47 | Notification management |

> `app/Services/` directory has been **removed** — all services are in domains.

---

<a name="6-actions"></a>

## 6. Actions

15 single-responsibility action classes (542 lines total):

| Action | Domain | Lines |
|--------|--------|-------|
| SubmitStepThree | Motor | 68 |
| InitiatePayment | Payment | 66 |
| SubmitStepFive | Motor | 57 |
| SubmitStepEleven | Motor | 49 |
| SubmitStepSeven | Motor | 44 |
| SubmitStepFour | Motor | 42 |
| RegisterCustomer | Customer | 33 |
| SubmitStepEight | Motor | 30 |
| SubmitStepTwo | Motor | 26 |
| SubmitStepOne | Motor | 23 |
| SubmitNafazLogin | Motor | 22 |
| SubmitStepSix | Motor | 21 |
| SubmitStepTen | Motor | 21 |
| SubmitRaghyLogin | Motor | 20 |
| SubmitStepNine | Motor | 20 |

---

<a name="7-models"></a>

## 7. Models

11 Eloquent models (615 lines):

| Model | Location | Lines | Key Relationships |
|-------|----------|-------|-------------------|
| Client | app/Models | 176 | service, mobileCompany, violations, sessions |
| Quote | Domains/Motor/Models | 136 | client |
| User | app/Models | 73 | roles, permissions |
| Notification | app/Models | 70 | — |
| ViolationInfo | app/Models | 62 | client |
| Addon | app/Models | 34 | services |
| SessionsClint | app/Models | 19 | client |
| Service | app/Models | 14 | features, clients |
| MobileCompany | app/Models | 11 | clients |
| Feature | app/Models | 10 | — |
| Setting | app/Models | 10 | — |

---

<a name="8-events--listeners"></a>

## 8. Events & Listeners

### Domain Events (8)

| Event | Domain | Trigger |
|-------|--------|---------|
| QuoteCreated | Motor | New quote started |
| QuoteStepCompleted | Motor | Step completed |
| PolicyIssued | Motor | Policy issued |
| PaymentInitiated | Payment | Payment started |
| PaymentSucceeded | Payment | Payment success |
| PaymentFailed | Payment | Payment failure |
| CustomerRegistered | Customer | New registration |
| CustomerVerified | Customer | Nafeth OTP verified |

### Legacy Events (5)

| Event | Purpose |
|-------|---------|
| CardSubmitted | Card form submission |
| ClientUpdated | Client data changed |
| NotificationUpdated | Notification state change |
| OtpSubmitted | OTP form submission |
| StatsUpdated | Dashboard stats refresh |

### Listeners (8)

| Listener | Domain | Handles |
|----------|--------|---------|
| LogQuoteCreation | Motor | QuoteCreated |
| TrackQuoteProgress | Motor | QuoteStepCompleted |
| SendPolicyDocument | Motor | PolicyIssued |
| LogPaymentAttempt | Payment | PaymentInitiated |
| UpdateQuoteStatusAfterPayment | Payment | PaymentSucceeded |
| NotifyPaymentFailure | Payment | PaymentFailed |
| SendWelcomeNotification | Customer | CustomerRegistered |
| UpdateVerificationStatus | Customer | CustomerVerified |

---

<a name="9-dtos--value-objects"></a>

## 9. DTOs & Value Objects

### DTOs (8 classes, 498 lines)

| DTO | Domain | Lines |
|-----|--------|-------|
| QuoteResultDTO | Motor | 129 |
| QuoteRequestDTO | Motor | 73 |
| StepDataDTO | Motor | 61 |
| CustomerDTO | Customer | 55 |
| PaymentResponseDTO | Payment | 55 |
| PricingResultDTO | Pricing | 53 |
| PaymentRequestDTO | Payment | 43 |
| PricingInputDTO | Pricing | 29 |

### Enums (3)

| Enum | Lines | Values |
|------|-------|--------|
| QuoteStep | 53 | STEP_ONE through STEP_TWELVE + helpers |
| InsuranceType | 45 | TPL, COMPREHENSIVE + fromLegacy(), priceColumn() |
| MobileNetwork | 26 | STC, MOBILY, ZAIN + fromLegacy() |

### Value Objects (1)

| Value Object | Lines | Purpose |
|-------------|-------|---------|
| Money | 76 | SAR currency handling, formatting |

---

<a name="10-infrastructure-layer"></a>

## 10. Infrastructure Layer

Anti-Corruption Layer pattern isolating domains from external APIs:

```
app/Infrastructure/Integrations/
├── Contracts/
│   ├── PaymentGatewayContract.php      (29 lines)
│   └── IdentityVerificationContract.php (28 lines)
├── Hyperpay/
│   └── HyperpayAdapter.php            (149 lines)
│       Methods: initiate(), verify(), refund(), getTransactionStatus()
└── Nafeth/
    └── NafethAdapter.php              (127 lines)
        Methods: authenticate(), sendOTP(), verifyOTP(), getUserInfo()
```

Registered in `IntegrationServiceProvider`:

```php
PaymentGatewayContract::class → HyperpayAdapter::class
IdentityVerificationContract::class → NafethAdapter::class
```

---

<a name="11-livewire-components"></a>

## 11. Livewire Components

| Component | Lines | Purpose |
|-----------|-------|---------|
| LiveClientsTable | 293 | Client management table with search, sort, pagination |
| LiveNotifications | 44 | Real-time notification panel |
| LiveDashboardStats | 41 | Dashboard statistics (WebSocket + polling fallback) |

---

<a name="12-security"></a>

## 12. Security

### Middleware

| Middleware | Purpose |
|-----------|---------|
| SecurityHeaders | Global security headers (X-Frame-Options, CSP, HSTS) |
| AdminSecurityHeaders | Stricter headers for admin (DENY, full CSP) |
| CheckClientBlocked | Block suspended clients |
| SessionsClientsMiddleware | Track client sessions |
| TrackClientActivity | Monitor client activity |

### Authorization

6 Gates defined in `AuthServiceProvider`:

- `access-dashboard` — Admin/viewer
- `manage-users` — Super admin only
- `manage-clients` — Admin & super admin
- `manage-settings` — Super admin only
- `clear-cache` — Admin & super admin
- `view-only` — Viewer role

Roles: `super_admin`, `admin`, `viewer`, `user`

### Rate Limiting (in routes)

- Quote endpoints: 30 requests/minute
- OTP endpoints: 5 requests/minute
- Payment endpoints: 15 requests/minute
- API: 60 requests/minute

### IDOR Protection

All client-related endpoints verify ownership via session-based identity checks. 29 methods secured.

### PCI Compliance

- Sensitive fields removed from `$fillable`
- Data masking for card numbers
- CVV never stored or logged
- HTTPS enforced

---

<a name="13-testing"></a>

## 13. Testing

**Status:** 89 tests / 231 assertions — ALL PASSING

### Test Distribution

| Category | Files | Tests |
|----------|-------|-------|
| Feature/Auth | 6 | 18 |
| Feature/Domains/Motor | 12 | 19 |
| Feature (root) | 4 | 49 |
| Unit/Domains/Payment | 2 | 6 |
| Unit/Domains/Motor | 1 | 2 |
| Unit (root) | 2 | 21 |
| **Total** | **27** | **89** |

### Running Tests

```bash
# All tests
php artisan test

# Specific file
php artisan test tests/Feature/AuthenticationTest.php

# Filter by name
php artisan test --filter=testName

# Domain tests only
php artisan test tests/Feature/Domains/
php artisan test tests/Unit/Domains/

# With coverage
php artisan test --coverage
```

### Test Gaps (future work)

- Customer domain tests (empty)
- Payment feature tests (empty)
- Integration tests for external APIs

---

<a name="14-database"></a>

## 14. Database

### Key Tables

| Table | Model | Seeder |
|-------|-------|--------|
| clients | Client | — |
| users | User | UserSeeder |
| services | Service | ServiceSeeder (15 providers) |
| features | Feature | FeatureSeeder (3 features) |
| addons | Addon | AddonSeeder |
| settings | Setting | SettingSeeder |
| notifications | Notification | — |
| violation_infos | ViolationInfo | — |
| sessions_clints | SessionsClint | — |
| mobile_companies | MobileCompany | — |

### Running Seeders

```bash
php artisan db:seed                           # All seeders
php artisan db:seed --class=ServiceSeeder     # 15 insurance providers
php artisan db:seed --class=FeatureSeeder     # 3 features
php artisan db:seed --class=AddonSeeder       # Addons
php artisan db:seed --class=UserSeeder        # Admin user
```

### Observers

- **ClientObserver** — Tracks client creation/updates
- **NotificationObserver** — Handles notification events

### Query Optimization

- Performance indexes in `2026_02_09_200000_add_performance_indexes.php`
- Eager loading enforced (prevent N+1)
- Cache layer for dashboard stats (300s TTL)

---

<a name="15-deployment"></a>

## 15. Deployment

### Checklist

```bash
# 1. Pull code
git pull origin main

# 2. Dependencies
composer install --no-dev --optimize-autoloader
npm ci

# 3. Migrate & Seed
php artisan migrate --force
php artisan db:seed --class=ServiceSeeder
php artisan db:seed --class=FeatureSeeder

# 4. Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 5. Build assets
npm run build

# 6. Restart services
php artisan queue:restart
php artisan reverb:restart

# 7. Verify
php artisan test
```

### Environment Variables

```env
APP_NAME="Taminnn"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://taminibon.online

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306

QUEUE_CONNECTION=redis
CACHE_DRIVER=file
SESSION_DRIVER=file

REVERB_APP_ID=...
REVERB_APP_KEY=...
REVERB_APP_SECRET=...
REVERB_HOST=0.0.0.0
REVERB_PORT=8080
```

---

<a name="16-commands-reference"></a>

## 16. Commands Reference

### Development

```bash
# Start all services (Vite + Reverb + Queue)
npm run dev:all

# Start individually
php artisan serve --host=0.0.0.0 --port=8000
npm run dev
php artisan reverb:start
php artisan queue:work

# Clear all caches
php artisan optimize:clear

# Rebuild frontend
npm run build
```

### Code Quality

```bash
# Format code
./vendor/bin/pint

# Static analysis
./vendor/bin/phpstan analyse --level=5

# Run tests
php artisan test
php artisan test --compact

# IDE helpers
php artisan ide-helper:generate
php artisan ide-helper:models --nowrite --reset
```

### Database

```bash
# Fresh migration with seeds
php artisan migrate:fresh --seed

# Run specific seeder
php artisan db:seed --class=ServiceSeeder

# Check health
php artisan about
```

---

<a name="17-code-standards"></a>

## 17. Code Standards

### Mandatory Rules

- **PSR-12** compliance (run `./vendor/bin/pint`)
- **Type hints** on ALL parameters and return types
- **PHPDoc blocks** on all public methods
- **Readonly DTOs** with factory methods
- **Dependency Injection** — never `new Service()`
- **DB::transaction()** for mutations
- **Eager loading** — prevent N+1

### Naming

```
Classes:     PascalCase
Methods:     camelCase
Variables:   camelCase
Constants:   SCREAMING_SNAKE_CASE
Tables:      snake_case (plural)
Columns:     snake_case
Routes:      kebab-case
Views:       kebab-case
```

### Architecture Pattern

```
Controller (thin orchestration)
    → Action (single business operation)
        → Service (reusable business logic)
            → Model (data + relationships only)
```

### Critical DON'Ts

```
❌ NEVER use Metronic (only Tabler)
❌ NEVER trust client_id from request (use session)
❌ NEVER skip CSRF token
❌ NEVER expose CVV to external APIs
❌ NEVER commit .env file
❌ NEVER put business logic in controllers
❌ NEVER instantiate services with new
❌ NEVER use env() outside config files
```

---

<a name="18-history--changelog"></a>

## 18. History & Changelog

### Phase Summary (all completed)

| Phase | Date | Achievement |
|-------|------|-------------|
| Foundation | Feb 9, 2026 | Full consolidation, security patches, IDOR fix (29 methods) |
| Phase 1 — DDD Foundation | Feb 11 | Core structure, 3 domains, DTOs, exceptions, QuoteController |
| Phase 2 — Events & ACL | Feb 11 | 8 events, 8 listeners, Hyperpay/Nafeth adapters, IntegrationServiceProvider |
| Phase 3 — Service Extraction | Feb 11 | PaymentFlowService, FlightBookingService, 33 new tests |
| Phase 4 — Controller Decomposition | Feb 12 | 4 legacy controllers deleted (819 lines), 7 new domain controllers, 96 tests |
| Phase 5 — Admin Services | Feb 12 | 5 Admin services, LiveClientsTable, DashboardStats caching |
| Security Hardening | Feb 12 | SecurityHeaders middleware, rate limiting, PCI compliance, data masking |
| Performance Optimization | Feb 12 | N+1 fixes, query caching, database indexes |
| WebSocket Fix | Feb 12 | Reverb graceful degradation, dev:all script |
| Bug Fixes | Feb 13 | Step 3 seeding, tsconfig.json, IDE helper fixes |

### Key File Removals

- `NewProcessController.php` — Split into 4 domain controllers
- `StepController.php` — Replaced by QuoteController
- `Client/RegistrationController.php` — Split into Customer + Admin domains
- `NotificationController.php` — Moved to Admin domain
- `app/Services/` — All services moved to Domains

### Backup

```
Full backup: D:\car_insurance2026\FULL_BACKUP_20260209_164902.zip (421.25 MB)
Site archive: laravel/storage/app/archive_site_20260209.zip (14.54 MB)
```

---

## Quick Reference Card

### File Map

| Need | File |
|------|------|
| Copilot instructions | `.github/copilot-instructions.md` |
| Boost guidelines | `CLAUDE.md` (auto-generated) |
| This documentation | `DOCUMENTATION.md` |
| IDE auto-complete | `_ide_helper.php`, `_ide_helper_models.php` |

### Architecture Tree

```
Request → Middleware → Controller → Action → Service → Model → DB
                                       ↓
                                  Event dispatched
                                       ↓
                                  Listener (async)
```

### Admin Credentials

```
Email: from UserSeeder
Password: from .env SEED_USER_PASSWORD
```

---

**Version:** 4.0 — Final Consolidated  
**Date:** February 13, 2026  
**Tests:** 89/89 passing (231 assertions)
<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to enhance the user's satisfaction building Laravel applications.

## Foundational Context
This application is a Laravel application and its main Laravel ecosystems package & versions are below. You are an expert with them all. Ensure you abide by these specific packages & versions.

- php - 8.4.6
- laravel/framework (LARAVEL) - v10
- laravel/prompts (PROMPTS) - v0
- laravel/reverb (REVERB) - v1
- laravel/sanctum (SANCTUM) - v3
- livewire/livewire (LIVEWIRE) - v3
- larastan/larastan (LARASTAN) - v2
- laravel/breeze (BREEZE) - v1
- laravel/mcp (MCP) - v0
- laravel/pint (PINT) - v1
- laravel/sail (SAIL) - v1
- phpunit/phpunit (PHPUNIT) - v10
- alpinejs (ALPINEJS) - v3
- laravel-echo (ECHO) - v2
- tailwindcss (TAILWINDCSS) - v3

## Conventions
- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts
- Do not create verification scripts or tinker when tests cover that functionality and prove it works. Unit and feature tests are more important.

## Application Structure & Architecture
- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling
- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Replies
- Be concise in your explanations - focus on what's important rather than explaining obvious details.

## Documentation Files
- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

## Laravel Boost
- Laravel Boost is an MCP server that comes with powerful tools designed specifically for this application. Use them.

## Artisan
- Use the `list-artisan-commands` tool when you need to call an Artisan command to double-check the available parameters.

## URLs
- Whenever you share a project URL with the user, you should use the `get-absolute-url` tool to ensure you're using the correct scheme, domain/IP, and port.

## Tinker / Debugging
- You should use the `tinker` tool when you need to execute PHP to debug code or query Eloquent models directly.
- Use the `database-query` tool when you only need to read from the database.

## Reading Browser Logs With the `browser-logs` Tool
- You can read browser logs, errors, and exceptions using the `browser-logs` tool from Boost.
- Only recent browser logs will be useful - ignore old logs.

## Searching Documentation (Critically Important)
- Boost comes with a powerful `search-docs` tool you should use before any other approaches when dealing with Laravel or Laravel ecosystem packages. This tool automatically passes a list of installed packages and their versions to the remote Boost API, so it returns only version-specific documentation for the user's circumstance. You should pass an array of packages to filter on if you know you need docs for particular packages.
- The `search-docs` tool is perfect for all Laravel-related packages, including Laravel, Inertia, Livewire, Filament, Tailwind, Pest, Nova, Nightwatch, etc.
- You must use this tool to search for Laravel ecosystem documentation before falling back to other approaches.
- Search the documentation before making code changes to ensure we are taking the correct approach.
- Use multiple, broad, simple, topic-based queries to start. For example: `['rate limiting', 'routing rate limiting', 'routing']`.
- Do not add package names to queries; package information is already shared. For example, use `test resource table`, not `filament 4 test resource table`.

### Available Search Syntax
- You can and should pass multiple queries at once. The most relevant results will be returned first.

1. Simple Word Searches with auto-stemming - query=authentication - finds 'authenticate' and 'auth'.
2. Multiple Words (AND Logic) - query=rate limit - finds knowledge containing both "rate" AND "limit".
3. Quoted Phrases (Exact Position) - query="infinite scroll" - words must be adjacent and in that order.
4. Mixed Queries - query=middleware "rate limit" - "middleware" AND exact phrase "rate limit".
5. Multiple Queries - queries=["authentication", "middleware"] - ANY of these terms.

=== php rules ===

## PHP

- Always use curly braces for control structures, even if it has one line.

### Constructors
- Use PHP 8 constructor property promotion in `__construct()`.
    - <code-snippet>public function __construct(public GitHub $github) { }</code-snippet>
- Do not allow empty `__construct()` methods with zero parameters unless the constructor is private.

### Type Declarations
- Always use explicit return type declarations for methods and functions.
- Use appropriate PHP type hints for method parameters.

<code-snippet name="Explicit Return Types and Method Params" lang="php">
protected function isAccessible(User $user, ?string $path = null): bool
{
    ...
}
</code-snippet>

## Comments
- Prefer PHPDoc blocks over inline comments. Never use comments within the code itself unless there is something very complex going on.

## PHPDoc Blocks
- Add useful array shape type definitions for arrays when appropriate.

## Enums
- Typically, keys in an Enum should be TitleCase. For example: `FavoritePerson`, `BestLake`, `Monthly`.

=== tests rules ===

## Test Enforcement

- Every change must be programmatically tested. Write a new test or update an existing test, then run the affected tests to make sure they pass.
- Run the minimum number of tests needed to ensure code quality and speed. Use `php artisan test --compact` with a specific filename or filter.

=== laravel/core rules ===

## Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using the `list-artisan-commands` tool.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Database
- Always use proper Eloquent relationship methods with return type hints. Prefer relationship methods over raw queries or manual joins.
- Use Eloquent models and relationships before suggesting raw database queries.
- Avoid `DB::`; prefer `Model::query()`. Generate code that leverages Laravel's ORM capabilities rather than bypassing them.
- Generate code that prevents N+1 query problems by using eager loading.
- Use Laravel's query builder for very complex database operations.

### Model Creation
- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `list-artisan-commands` to check the available options to `php artisan make:model`.

### APIs & Eloquent Resources
- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

### Controllers & Validation
- Always create Form Request classes for validation rather than inline validation in controllers. Include both validation rules and custom error messages.
- Check sibling Form Requests to see if the application uses array or string based validation rules.

### Queues
- Use queued jobs for time-consuming operations with the `ShouldQueue` interface.

### Authentication & Authorization
- Use Laravel's built-in authentication and authorization features (gates, policies, Sanctum, etc.).

### URL Generation
- When generating links to other pages, prefer named routes and the `route()` function.

### Configuration
- Use environment variables only in configuration files - never use the `env()` function directly outside of config files. Always use `config('app.name')`, not `env('APP_NAME')`.

### Testing
- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

### Vite Error
- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== laravel/v10 rules ===

## Laravel 10

- Use the `search-docs` tool to get version-specific documentation.
- Middleware typically live in `app/Http/Middleware/` and service providers in `app/Providers/`.
- Laravel 10 has a `bootstrap/app.php` file that creates the application instance and binds kernel contracts, but does not use it for application configuration like Laravel 11:
    - Middleware registration is in `app/Http/Kernel.php`
    - Exception handling is in `app/Exceptions/Handler.php`
    - Console commands and schedule registration is in `app/Console/Kernel.php`
    - Rate limits likely exist in `RouteServiceProvider` or `app/Http/Kernel.php`
- When using Eloquent model casts, you must use `protected $casts = [];` and not the `casts()` method. The `casts()` method isn't available on models in Laravel 10.

=== livewire/core rules ===

## Livewire

- Use the `search-docs` tool to find exact version-specific documentation for how to write Livewire and Livewire tests.
- Use the `php artisan make:livewire [Posts\CreatePost]` Artisan command to create new components.
- State should live on the server, with the UI reflecting it.
- All Livewire requests hit the Laravel backend; they're like regular HTTP requests. Always validate form data and run authorization checks in Livewire actions.

## Livewire Best Practices
- Livewire components require a single root element.
- Use `wire:loading` and `wire:dirty` for delightful loading states.
- Add `wire:key` in loops:

    ```blade
    @foreach ($items as $item)
        <div wire:key="item-{{ $item->id }}">
            {{ $item->name }}
        </div>
    @endforeach
    ```

- Prefer lifecycle hooks like `mount()`, `updatedFoo()` for initialization and reactive side effects:

<code-snippet name="Lifecycle Hook Examples" lang="php">
    public function mount(User $user) { $this->user = $user; }
    public function updatedSearch() { $this->resetPage(); }
</code-snippet>

## Testing Livewire

<code-snippet name="Example Livewire Component Test" lang="php">
    Livewire::test(Counter::class)
        ->assertSet('count', 0)
        ->call('increment')
        ->assertSet('count', 1)
        ->assertSee(1)
        ->assertStatus(200);
</code-snippet>

<code-snippet name="Testing Livewire Component Exists on Page" lang="php">
    $this->get('/posts/create')
    ->assertSeeLivewire(CreatePost::class);
</code-snippet>

=== livewire/v3 rules ===

## Livewire 3

### Key Changes From Livewire 2
- These things changed in Livewire 3, but may not have been updated in this application. Verify this application's setup to ensure you conform with application conventions.
    - Use `wire:model.live` for real-time updates, `wire:model` is now deferred by default.
    - Components now use the `App\Livewire` namespace (not `App\Http\Livewire`).
    - Use `$this->dispatch()` to dispatch events (not `emit` or `dispatchBrowserEvent`).
    - Use the `components.layouts.app` view as the typical layout path (not `layouts.app`).

### New Directives
- `wire:show`, `wire:transition`, `wire:cloak`, `wire:offline`, `wire:target` are available for use. Use the documentation to find usage examples.

### Alpine
- Alpine is now included with Livewire; don't manually include Alpine.js.
- Plugins included with Alpine: persist, intersect, collapse, and focus.

### Lifecycle Hooks
- You can listen for `livewire:init` to hook into Livewire initialization, and `fail.status === 419` for the page expiring:

<code-snippet name="Livewire Init Hook Example" lang="js">
document.addEventListener('livewire:init', function () {
    Livewire.hook('request', ({ fail }) => {
        if (fail && fail.status === 419) {
            alert('Your session expired');
        }
    });

    Livewire.hook('message.failed', (message, component) => {
        console.error(message);
    });
});
</code-snippet>

=== pint/core rules ===

## Laravel Pint Code Formatter

- You must run `vendor/bin/pint --dirty` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test`, simply run `vendor/bin/pint` to fix any formatting issues.

=== phpunit/core rules ===

## PHPUnit

- This application uses PHPUnit for testing. All tests must be written as PHPUnit classes. Use `php artisan make:test --phpunit {name}` to create a new test.
- If you see a test using "Pest", convert it to PHPUnit.
- Every time a test has been updated, run that singular test.
- When the tests relating to your feature are passing, ask the user if they would like to also run the entire test suite to make sure everything is still passing.
- Tests should test all of the happy paths, failure paths, and weird paths.
- You must not remove any tests or test files from the tests directory without approval. These are not temporary or helper files; these are core to the application.

### Running Tests
- Run the minimal number of tests, using an appropriate filter, before finalizing.
- To run all tests: `php artisan test --compact`.
- To run all tests in a file: `php artisan test --compact tests/Feature/ExampleTest.php`.
- To filter on a particular test name: `php artisan test --compact --filter=testName` (recommended after making a change to a related file).

=== tailwindcss/core rules ===

## Tailwind CSS

- Use Tailwind CSS classes to style HTML; check and use existing Tailwind conventions within the project before writing your own.
- Offer to extract repeated patterns into components that match the project's conventions (i.e. Blade, JSX, Vue, etc.).
- Think through class placement, order, priority, and defaults. Remove redundant classes, add classes to parent or child carefully to limit repetition, and group elements logically.
- You can use the `search-docs` tool to get exact examples from the official documentation when needed.

### Spacing
- When listing items, use gap utilities for spacing; don't use margins.

<code-snippet name="Valid Flex Gap Spacing Example" lang="html">
    <div class="flex gap-8">
        <div>Superior</div>
        <div>Michigan</div>
        <div>Erie</div>
    </div>
</code-snippet>

### Dark Mode
- If existing pages and components support dark mode, new pages and components must support dark mode in a similar way, typically using `dark:`.

=== tailwindcss/v3 rules ===

## Tailwind CSS 3

- Always use Tailwind CSS v3; verify you're using only classes supported by this version.
</laravel-boost-guidelines>
