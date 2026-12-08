# WP Clean Admin — Optimization Assessment & Roadmap

> **Applies to baseline**: 1.10.2 | **Updated**: 2026-12-03 | **Status**: assessment (12 items implemented in 1.9.18)
> Scope: authoritative `wpcleanadmin/includes/modules/**` plus runtime-loaded root files; excludes `archive/`, `tests/`, `vendor/`.
> Method: static code review and cross-reference. Effect estimates are code-path based and must be confirmed in CI / on a real site.
> Open items (coverage baseline, PHPCS blocking gate, multisite review) are tracked in [`tasks.md`](tasks.md).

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

| Dimension | Finding (1.9.17) | After 1.9.18 |
|-----------|------------------|--------------|
| Code | Inconsistent option keys for menu customization; incorrect field echo | **Fixed**: single source of truth + unconditional AJAX registration; nested setting echo |
| Architecture | Dual global error handlers; three response contracts | **Fixed**: `Error_Handler` is the only registration point; unified `Response` DTO |
| Performance | No settings memoization; unbounded cache scans; per-request glob | **Optimized**: request-level memoization; batched cache cleanup + cron; atomic file cache writes |
| Security | REST restriction registered too late; unsanitized `.html()` injection | **Fixed**: REST restriction at `rest_api_init`; front-end `.html()`/`alert()` removed |
| UX | Duplicate fields, missing ARIA, alert feedback | **Fixed**: unique per-tab rendering + WAI-ARIA + in-page status |
| Docs/tests | Coverage gate and PHPCS gate not enabled | **Partially closed**: coverage tool ready (baseline only); PHPCS still non-blocking |

## 2. Priority definitions

| Priority | Meaning | Response |
|----------|---------|----------|
| P0 | Core functionality broken or data incorrect | Immediate fix, patch release, regression test required |
| P1 | Security switch ineffective, error contract confusion, visible UX/performance issue | Next iteration, verification case required |
| P2 | Governance, observability and long-term performance | Scheduled, may land incrementally |

## 3. Functional correctness and contracts

- **OPT-001 (P0, fixed)**: menu customizer read/write key mismatch and AJAX not registered by default. `Menu_Customizer_Options` is now the single source (`wpca_menu_customizer_settings`); four AJAX actions registered unconditionally; legacy data migrated idempotently. Registered actions 0→4.
- **OPT-002 (P1, fixed)**: three AJAX response contracts coexisted. Added `WPCleanAdmin\AJAX\Response` (`success()`/`error()` with `error_code`); all menu handlers migrated; `sanitize_settings()` moved into `Helpers`; three never-registered settings handlers deleted. JSON contract variants 3→1.
- **OPT-003 (P1, fixed)**: settings fields echoed the wrong option key. `Settings_Fields::render_field()` now prefers `wpca_settings[group][id]` with `array_key_exists` (so `0`/`false` echo correctly); field `name` uses the same nested path; regression test `SettingsFieldsEchoTest.php` added.

## 4. Architecture and error handling

- **OPT-004 (P1, fixed)**: two global error handlers, one swallowing all PHP errors. `Helpers::register_error_handler()` deprecated to a no-op; `custom_error_handler()` returns `false`; `Error_Handler` is the sole registration point with a `$registered` guard. Global handlers 2→1.

## 5. Security effectiveness

- **OPT-005 (P1, fixed)**: "disable REST API" did not affect pure `/wp-json` requests. The `rest_authentication_errors` filter is now registered at `rest_api_init` priority 1; anonymous requests get `WP_Error('rest_not_logged_in', …, ['status' => 403])`; authenticated users and existing errors pass through. Test `RestApiRestrictionTest.php` added.

## 6. Performance and resources

- **OPT-006 (P1, fixed)**: database cache cleanup had no LIMIT and no expiry cron. Now batched `LIMIT 500` deletes plus hourly WP-Cron `wpca_cache_cleanup` (unscheduled on deactivate/uninstall).
- **OPT-007 (P1, fixed)**: file cache lived in the plugin directory with per-request glob and non-atomic writes. Moved to `wp_upload_dir()['basedir']/wpca-cache` with `index.php`/`.htaccess`; temp file + `rename()` atomic writes; cleanup via hourly cron using `FilesystemIterator`; legacy PHP serialization replaced with JSON.
- **OPT-008 (P2, fixed)**: repeated full settings reads. `wpca_get_settings()` memoizes via `$GLOBALS['wpca_settings_cache']`; `wpca_flush_settings_cache()` and write-path invalidation added.
- **OPT-010 (P2, fixed)**: dashboard performed heavy full-table queries synchronously. Stats cached in a 15-minute transient; orphan-meta counts rewritten with `NOT EXISTS`; 4→0 heavy queries on cache hit. The AJAX lazy skeleton was deferred and completed in 1.9.20 (DOC-010A).

## 7. UX and accessibility

- **OPT-009 (P1, fixed)**: all tabs rendered every field without ARIA. Each tab now uses a unique settings-page slug; WAI-ARIA tab pattern added; status container `role="status" aria-live="polite"`; inline `<style>` moved to `assets/css/wpca-settings.css`. Duplicate inputs 16→4.
- **OPT-011 (P1, fixed)**: front-end feedback relied on `alert()` and `.html()` interpolation. All `alert()`/`.html()` removed across dashboard/settings/main JS; server text rendered via `.text()`; in-page status messages added. Unescaped interpolation points 4→0.

## 8. Engineering governance and docs

- **OPT-012 (P2, partially closed)**: coverage gate tool `tools/check-coverage.php` and CI `coverage` job (pcov, `continue-on-error: true` baseline only); `docs/openapi.yaml` (OpenAPI 3.1) added; `uninstall.php` clears cron and cache directories. PHPCS remains non-blocking (measured baseline 827 errors / 178 warnings, 191 auto-fixable). No `wpca/v1` REST routes — the plugin intentionally exposes AJAX only.

## 9. Roadmap

| Phase | Goal | Items | Status |
|-------|------|-------|--------|
| Urgent fixes | Restore core correctness | OPT-001~003 | **Done** |
| Security & UX | Eliminate ineffective switches, error swallowing, injection | OPT-004/005/009/011 | **Done** |
| Performance | Reduce cache/stats overhead | OPT-006/007/008/010 | **Done** (large-site benchmarks pending) |
| Governance | Quality gates and open contracts | OPT-012, 70% coverage, PHPCS gate | **Partial** (gate tools ready; baseline pending) |

## 10. Task mapping and version control

| Section | Tracked tasks | Current status |
|---------|---------------|----------------|
| §3 OPT-001~003 | TASK-DOC-001~003 | Implemented (archived); E2E closure pending VERIFY-002 |
| §4~5 OPT-004~005 | TASK-DOC-004~005 | Implemented (archived); anonymous REST test pending VERIFY-003 |
| §6 OPT-006~008/010 | TASK-DOC-006~008/010 | Implemented (archived); large-site metrics pending |
| §7 OPT-009/011 | TASK-DOC-009/011 | Implemented (archived); AJAX skeleton closed in 1.9.20 |
| §8 OPT-012 | TASK-DOC-012A/012B | Partial: tool ready, baseline pending; PHPCS cleanup in progress |

| Doc version | Plugin version | Date | Maintainer | Change summary |
|-------------|----------------|------|------------|----------------|
| 1.0 | 1.9.19 | 2026-12-03 | Tanox | First English mirror; records PHPCS baseline 827/178 and current gate status |
