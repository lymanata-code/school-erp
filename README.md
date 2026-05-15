# School ERP Management System

Multi-branch school ERP built with **Laravel 12** and **Livewire 4**. The UI is
bilingual (Khmer / English) and switches in place without a page reload. Role
and permission management is fully manual — no Spatie or other RBAC package.

## Tech stack

| Concern         | Library                                      |
| --------------- | -------------------------------------------- |
| Framework       | Laravel 12.x                                 |
| Reactivity      | Livewire 4.x + Alpine.js 3.x                 |
| UI              | Bootstrap 5.3.3 + Bootstrap Icons            |
| Notifications   | PHPFlasher 2.6 (SweetAlert renderer)         |
| Confirmations   | SweetAlert2 11.x                             |
| Date / time     | flatpickr (with Khmer locale)                |
| Select inputs   | Tom Select                                   |
| Database        | SQLite (default) — swap to MySQL via `.env`  |

## Quick start

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Login:

```
Email:    admin@school-erp.test
Password: password
```

The seeded user has `is_super_admin = true` and bypasses every permission gate.

## Architecture highlights

- **184-table schema** — `database/migrations/2026_05_14_000000_create_school_erp_all_tables.php`
  covers organisation, academics, people, finance, QMS, attendance, exams,
  reports, fees, library, transport, hostel.
- **Manual RBAC** — `app/Http/Middleware/PermissionMiddleware.php` builds
  `Gate::define()` rules for every `{module}.{action}` permission attached to
  the current user's roles. `AppServiceProvider::boot()` registers a
  `Gate::before()` hook that grants everything to users with the
  `super-admin` role or `is_super_admin = true`.
- **Multi-branch** — `app/Http/Middleware/SetCurrentBranch.php` tracks the
  active branch in the session; the navbar branch picker only accepts branches
  the user is attached to via the `user_branch` pivot.
- **No-refresh language switch** — `app/Http/Middleware/SetLocale.php` +
  `LocaleController` expose `/locale/dictionary` and `/locale/switch/{lang}`.
  The Blade directive `@t('admin.foo')` emits `<span data-i18n="admin.foo">…</span>`
  so `window.SchoolERP.setLocale('km')` updates every label in place.
- **CRUD pattern** — every Livewire manager in `app/Livewire/Admin/*` uses the
  `InteractsWithCrud` trait: search, sort, paginate, soft-delete with a
  SweetAlert2 confirm dialog, then PHPFlasher toast on success.

## Foundation modules included in this initial PR

`companies`, `branches`, `users`, `roles`, `permissions`, `academic_years`,
`terms`, `departments`, `rooms`, `school_shifts`, `education_levels`, `classes`,
`sections`, `subjects`, `designations`, `staff`, `students`, `guardians`.

Each one ships with a Livewire component, blade view, route and seeded
permissions (`view`, `create`, `edit`, `delete`).
