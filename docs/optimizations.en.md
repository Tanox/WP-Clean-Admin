# Admin Kit — Optimization Assessment & Roadmap

> **Applies to baseline**: 3.0.1 | **Updated**: 2026-12-10 | **Status**: assessment (12 items implemented; landed items marked "implemented", open items kept as proposals)
> Scope: authoritative `AdminKit/includes/modules/**` plus runtime-loaded root files (`admin-kit-core-*.php`, `admin-kit.php`, `uninstall.php`); excludes `archive/`, `tests/`, `vendor/`.
> Method: static code review, cross-reference and local verification. 2.0.0 baseline: PHPUnit **109 tests / 435 assertions**, PHPCS **151 files / 0 violations** (blocking gate), PHP lint **155 files / 0 failures**, JS syntax **6 files / 0 failures**, coverage **29.78% (1201/4033) below the 70% threshold and non-blocking**.
> Open items (coverage re-testing, multisite review, large-site benchmarking, WordPress.org release) are kept as proposals and tracked in [`tasks.md`](tasks.md). The authoritative standard is `.github/CONTRIBUTING.md` (the former root `CONTRIBUTING.md` has been removed); the version comes solely from the root `VERSION`, and documentation-only changes go to `CHANGELOG.md [Unreleased]` without a version bump.

## Contents

- [1. Summary](#1-summary)
- [2. Priority definitions](#2-priority-definitions)
- [3. Functional correctness and contracts](#3-functional-correctness-and-contracts)
- [4. Architecture and error handling](#4-architecture-and-error-handling)
- [5. Security effectiveness](#5-security-effectiveness)
- [6. Performance and resources](#6-performance-and-resources)
- [7. UX and accessibility](#7-ux-and-accessibility)
- [8. Engineering governance and docs](#8-engineering-governance-and-docs)
- [9. Roadmap](#9-roadmap)
- [10. Task mapping and version control](#10-task-mapping-and-version-control)

---

## 1. Summary

| Dimension | Finding (1.9.17) | After 2.0.0 |
|-----------|------------------|--------------|
| Code | Inconsistent option keys for menu customization; incorrect field echo | **Implemented**: single source of truth + unconditional AJAX registration; nested setting echo |
| Architecture | Dual global error handlers; three response contracts | **Implemented**: `Error_Handler` is the only registration point; unified `Response` DTO |
| Performance | No settings memoization; unbounded cache scans; per-request glob | **Implemented**: request-level memoization; batched cache cleanup + cron; atomic file cache writes |
| Security | REST restriction registered too late; unsanitized `.html()` injection | **Implemented**: REST restriction at `rest_api_init`; front-end `.html()`/`alert()` removed; 1.10.7–2.0.0 also fixed composite keys/fixed window for CAPTCHA and failed logins, 2FA meta keys and SQL `prepare` |
| UX | Duplicate fields, missing ARIA, alert feedback | **Implemented**: unique per-tab rendering + WAI-ARIA + in-page status; now 8 tabs / 7 settings sections / 33 fields with Menu rendered independently |
| Docs/tests | Coverage gate and PHPCS gate not enabled | **PHPCS implemented**: 151 files / 0 violations, gate blocking; **coverage still a proposal**: 29.78% < 70%, non-blocking |

## 2. Priority definitions

| Priority | Meaning | Response |
|----------|---------|----------|
| P0 | Core functionality broken or data incorrect | Immediate fix, patch release, regression test required |
| P1 | Security switch ineffective, error contract confusion, visible UX/performance issue | Next iteration, verification case required |
| P2 | Governance, observability and long-term performance | Scheduled, may land incrementally |

## 3. Functional correctness and contracts

- **OPT-001 (P0, fixed)**: menu customizer read/write key mismatch and AJAX not registered by default. `Menu_Customizer_Options` is now the single source (`admin_kit_menu_customizer_settings`); four AJAX actions registered unconditionally; legacy data migrated idempotently. Registered actions 0→4.
- **OPT-002 (P1, fixed)**: three AJAX response contracts coexisted. Added `AdminKit\AJAX\Response` (`success()`/`error()` with `error_code`); all menu handlers migrated; `sanitize_settings()` moved into `Helpers`; three never-registered settings handlers deleted. JSON contract variants 3→1.
- **OPT-003 (P1, fixed)**: settings fields echoed the wrong option key. `Settings_Fields::render_field()` now prefers `admin_kit_settings[group][id]` with `array_key_exists` (so `0`/`false` echo correctly); field `name` uses the same nested path; regression test `SettingsFieldsEchoTest.php` added.

## 4. Architecture and error handling

- **OPT-004 (P1, fixed)**: two global error handlers, one swallowing all PHP errors. `Helpers::register_error_handler()` deprecated to a no-op; `custom_error_handler()` returns `false`; `Error_Handler` is the sole registration point with a `$registered` guard. Global handlers 2→1.

## 5. Security effectiveness

- **OPT-005 (P1, fixed)**: "disable REST API" did not affect pure `/wp-json` requests. The `rest_authentication_errors` filter is now registered at `rest_api_init` priority 1; anonymous requests get `WP_Error('rest_not_logged_in', …, ['status' => 403])`; authenticated users and existing errors pass through. Test `RestApiRestrictionTest.php` added.

## 6. Performance and resources

- **OPT-006 (P1, fixed)**: database cache cleanup had no LIMIT and no expiry cron. Now batched `LIMIT 500` deletes plus hourly WP-Cron `admin_kit_cache_cleanup` (unscheduled on deactivate/uninstall).
- **OPT-007 (P1, fixed)**: file cache lived in the plugin directory with per-request glob and non-atomic writes. Moved to `wp_upload_dir()['basedir']/admin-kit-cache` with `index.php`/`.htaccess`; temp file + `rename()` atomic writes; cleanup via hourly cron using `FilesystemIterator`; legacy PHP serialization replaced with JSON.
- **OPT-008 (P2, fixed)**: repeated full settings reads. `admin_kit_get_settings()` memoizes via `$GLOBALS['admin_kit_settings_cache']`; `admin_kit_flush_settings_cache()` and write-path invalidation added.
- **OPT-010 (P2, fixed)**: dashboard performed heavy full-table queries synchronously. Stats are cached via the `Cache` file backend; orphan-meta counts rewritten with `NOT EXISTS`; 4→0 heavy queries on cache hit. The AJAX lazy skeleton was implemented by DOC-010A: `wp_ajax_admin_kit_dashboard_stats` (nonce `_wpnonce` / action `admin_kit_ajax_nonce` / capability `manage_options`) fills the skeleton asynchronously, no longer a residual item. The dashboard provides read-only statistics only — no database cleanup/optimization write actions.

## 7. UX and accessibility

- **OPT-009 (P1, fixed)**: all tabs rendered every field without ARIA. Each tab now uses a unique settings-page slug; WAI-ARIA tab pattern added; status container `role="status" aria-live="polite"`; inline `<style>` moved to `assets/css/admin-kit-settings.css`. Duplicate inputs 16→4.
- **OPT-011 (P1, fixed)**: front-end feedback relied on `alert()` and `.html()` interpolation. All `alert()`/`.html()` removed across dashboard/settings/main JS; server text rendered via `.text()`; in-page status messages added. Unescaped interpolation points 4→0.

## 8. Engineering governance and docs

- **OPT-012 (P2, partially closed → 2.0.0 update)**: coverage gate tool `tools/check-coverage.php` (default 70%), composer `test:coverage` script and CI `coverage` job are ready, but 2.0.0 measures **29.78% (1201/4033) below 70%** so the gate remains **non-blocking** — coverage re-testing stays a proposal (VERIFY-005 / TASK-DOC-012A). **PHPCS implemented**: cleaned to **151 files / 0 violations**, CI `continue-on-error` removed and the gate is blocking (re-verified in 2.0.0). `docs/openapi.yaml` (OpenAPI 3.1) was added and synced; registered AJAX interfaces corrected from 4 to 5 (adding `admin_kit_dashboard_stats`). `uninstall.php` clears cron and cache directories, and since 1.10.7 all DELETE statements use `$wpdb->prepare()`. No `admin_kit/v1` REST routes — the plugin intentionally exposes **5 AJAX actions** only.

## 9. Roadmap

| Phase | Goal | Items | Status (2.0.0) |
|-------|------|-------|--------|
| Urgent fixes | Restore core correctness | OPT-001~003 | **Implemented** |
| Security & UX | Eliminate ineffective switches, error swallowing, injection | OPT-004/005/009/011 | **Implemented** |
| Performance | Reduce cache/stats overhead | OPT-006/007/008/010 | **Implemented** (large-site benchmarking VERIFY-008 still a proposal) |
| Governance | Quality gates and open contracts | OPT-012, PHPCS gate, OpenAPI, 70% coverage | **PHPCS/OpenAPI implemented**; coverage 29.78% < 70% non-blocking and kept as a proposal; no REST endpoints by design |

> Open verification/release items are tracked in [`tasks.md`](tasks.md): 6 items (VERIFY-005, TASK-DOC-012A, WPORG-001, VERIFY-006, VERIFY-008, B-T015).

## 10. Task mapping and version control

| Section | Tracked tasks | Current status (2.0.0) |
|---------|---------------|----------------|
| §3 OPT-001~003 | TASK-DOC-001~003 | Implemented (archived); VERIFY-002 E2E closure archived |
| §4~5 OPT-004~005 | TASK-DOC-004~005 | Implemented (archived); VERIFY-003 anonymous REST test archived |
| §6 OPT-006~008/010 | TASK-DOC-006~008/010, DOC-010A | Implemented (archived); large-site benchmarking VERIFY-008 still a proposal |
| §7 OPT-009/011 | TASK-DOC-009/011 | Implemented (archived); AJAX lazy skeleton closed by DOC-010A, no longer a residual item |
| §8 OPT-012 | TASK-DOC-012A (coverage), 012B (PHPCS, archived) | PHPCS implemented (151 files / 0 violations, blocking); coverage 29.78% < 70% non-blocking, kept as a proposal (VERIFY-005 / TASK-DOC-012A) |

| Doc version | Plugin version | Date | Maintainer | Change summary |
|-------------|----------------|------|------------|----------------|
| 1.1 | 1.10.7 | 2026-12-09 | Tanox | Landed items marked implemented; removed outdated "PHPCS still nonzero" / "AJAX skeleton only" claims; added 1.10.7 baseline, 5 AJAX / 6 diagnostics / no DB backup / no CSP facts; standard link changed to `.github/CONTRIBUTING.md` (documentation-only, no bump) |
| 1.0 | 1.9.19 | 2026-12-03 | Tanox | First English mirror; records PHPCS baseline 827/178 and current gate status |
