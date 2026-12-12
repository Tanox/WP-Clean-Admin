# Admin Kit Project Overview (English)

> **Applies to**: 3.1.0  |  **Last updated**: 2026-12-11  |  **Status**: Current document
> Authoritative standards: [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) (the former root `CONTRIBUTING.md` has been removed); version history: [`CHANGELOG.md`](../CHANGELOG.md); documentation index: [`docs/README.md`](README.md). This document describes only what the current code actually implements; forward-looking material lives in [`优化建议.md`](优化建议.md). The version comes solely from the root `VERSION`; documentation-only changes go to `CHANGELOG.md [Unreleased]` without a version bump.
> The Simplified Chinese original is [`项目概述.md`](项目概述.md); when the two diverge, the Chinese original wins.

## Table of Contents

- [1. Background](#1-background)
- [2. Goals and Non-Goals](#2-goals-and-non-goals)
- [3. Technology Stack](#3-technology-stack)
- [4. Architecture](#4-architecture)
- [5. Source Tree Tour](#5-source-tree-tour)
- [6. Documentation Navigation and Version Control](#6-documentation-navigation-and-version-control)

---

## 1. Background

A default WordPress admin area contains a large number of low-adaptability elements (dashboard widgets, admin bar links, emoji, heartbeats, an open REST surface), and site administrators usually have to clean them up one by one using several plugins or scattered code snippets. Admin Kit (Admin Kit) consolidates **admin cleanup, performance optimization, login security, roles and permissions, and diagnostics** into a single plugin, avoiding the maintenance cost and conflict risk of stacking multiple plugins.

The project introduced the modular `modules/` structure in 1.8.0; 1.9.12–1.9.13 settled the architecture (E-1): `AdminKit\Modules\*` is the single authoritative runtime system, and the dead legacy classes under the root `includes/class-admin-kit-*.php` were archived into `archive/legacy-includes-1.9.12/` (read-only); 1.9.17 completed the settings-page asset extraction (E-2) and the >200-line file governance (A-3). The current version is **2.0.0** (root `VERSION` is the single source); the Chinese display name is 「Admin Kit」 and the English brand is Admin Kit.

## 2. Goals and Non-Goals

### 2.1 Design goals

| Goal | Description | Module |
|------|-------------|--------|
| Streamlined admin | Hide dashboard widgets, simplify the menu and the admin bar, and customize per role | `Admin\Classes\Menu_Manager`, `Menu_Customizer` |
| Better performance | Disable emoji/embed/heartbeat, REST restriction, a three-tier cache facade and cache cleanup (batched + cron) | `Utilities\Classes\Resources`, `Cache` |
| Login and access security | Image captcha, TOTP two-factor, failure lockout, security headers, REST restriction | `Admin\Classes\Login*`, `Core\Classes\Security_Headers` |
| Precise permissions | Capability checks per feature, restricted admin page access, custom roles and capabilities | `Admin\Classes\Permissions`, `User_Roles` |
| Observability and maintainability | System information/diagnostics, unified error codes and logging, governance splitting via task traits | `Dashboard_Data`, `Error_Handler`, `Utilities\Classes\Helpers` |

### 2.2 Non-goals (explicitly out of scope)

- It does not replace a dedicated object-cache or page-cache plugin; the `Cache` here is a lightweight TIER facade (memory/database/file).
- It does not modify front-end post content and provides no SEO, form or e-commerce features.
- It currently provides **no REST API endpoints** (no `register_rest_route` in the runtime code); the external interface consists of **5 AJAX actions** on WordPress `admin-ajax.php` (save/reset/export/import for the menu customizer plus `admin_kit_dashboard_stats`), using the nonce field `_wpnonce`, action `admin_kit_ajax_nonce` and capability `manage_options`; see [`API接口文档.md`](API接口文档.md).
- **No database backup, restore or table optimization** is provided: the dashboard offers read-only statistics only (database size, transients, orphaned postmeta/termmeta); older descriptions of backup/restore/table optimization are obsolete.
- The runtime **does not send Content-Security-Policy**; the CAPTCHA registers no hooks and is not enforced when GD is unavailable, so users are never locked out.
- The archive layer `archive/` is read-only, does not participate in the runtime and is never ported back into the plugin.

## 3. Technology Stack

| Layer | Choice | Constraints and rationale |
|-------|--------|---------------------------|
| Runtime | PHP ≥ 7.4, WordPress ≥ 5.0, MySQL ≥ 5.6 | Declared in the plugin header; PHP 7.4 is the minimum syntax baseline |
| Autoloading | `includes/autoload.php` (kebab-case → file name) | `AdminKit\Modules\*` → `includes/modules/{admin,core,utilities}/...`; `AdminKit\AJAX\Response` → `includes/ajax/response-ajax.php`; the bootstrap only requires this loader, with no fallback |
| Code organization | Namespaces + task traits + composed traits | No source file exceeds 200 lines (except registered exemptions); public APIs stay stable; see `.github/CONTRIBUTING.md` §4.5 |
| Front end | Native admin jQuery and plain CSS, no build step | Assets are injected through `wp_enqueue_script`/`wp_enqueue_style`; settings page assets live in `modules/admin/settings/assets/` |
| Internationalization | `ADMIN_KIT_TEXT_DOMAIN = 'admin-kit'`, POT/PO/MO | Translation files live in `AdminKit/languages/` |
| Tooling | Composer + PHPUnit + PHPCS | Configuration files are ready (`phpunit.xml.dist`, `phpcs.xml.dist`); 2.0.0 verified: PHPUnit 109/435, PHPCS 151/0, lint 155/0, JS 6/0, coverage 29.78% (non-blocking) |
| Release | GitHub Actions CI green → automatic Release via `release.yml` | Single long-lived branch `main`; see `.github/CONTRIBUTING.md` §9.4 |
| License | GPLv2 or later | See [`LICENSE`](../LICENSE) |

## 4. Architecture

### 4.1 Layer overview

```mermaid
flowchart TD
    A[admin-kit.php<br/>bootstrap main file] --> B[includes/autoload.php<br/>PSR-4 autoloading]
    A --> C[admin_kit_init @ plugins_loaded]
    C --> D[Modules\\Core\\Classes\\Core]
    D --> E[Security_Headers / Security_Hardening / Diagnostics_Health<br/>directly instantiated and registered by Core::init]
    D --> F[Module_Loader<br/>safe_init loads modules/]
    F --> G[Admin modules<br/>Settings / Dashboard / Menu / Permissions / User_Roles / Login]
    F --> H[Utilities modules<br/>Cache / Helpers / i18n / Resources]
    G --> I[(admin_kit_settings and related options)]
    H --> I
```

### 4.2 Bootstrap chain (code facts)

| Step | Location | Behaviour |
|------|----------|-----------|
| Constant definitions | `AdminKit/admin-kit.php:23-26` | `ADMIN_KIT_VERSION`, `ADMIN_KIT_PLUGIN_DIR`, `ADMIN_KIT_PLUGIN_URL`, `ADMIN_KIT_TEXT_DOMAIN` |
| Autoload registration | `admin-kit.php:29-31`, `includes/autoload.php:32-105` | PSR-4 mapping for the module classes and `AdminKit\AJAX\Settings`; fallback loader at `:40-60` |
| Initialization hook | `admin-kit.php:70-101` | `plugins_loaded` → `admin_kit_init()`: loads the textdomain (`:76`) and instantiates `Core::getInstance()` (`:81-83`); exceptions are logged |
| Core assembly | `modules/core/classes/class-admin-kit-core.php:97-112` | Includes core functions and default settings; `Core::init()` **directly instantiates and registers** `Security_Headers`, `Security_Hardening`, `Diagnostics_Health` (each gated by its settings), then `Module_Loader` loads `modules/`; never loads `archive/` legacy code |
| Module loading | `modules/core/classes/class-admin-kit-module-loader.php:90-120` | `safe_init()` catches `Throwable`; order: `Settings` → `Error_Handler` → `Dashboard/Menu_Manager/Menu_Customizer/Permissions/User_Roles/Login` → `Cache/Helpers/i18n/Resources` |
| Activation / deactivation | `admin-kit.php` | Activation merges the default settings and calls `flush_rewrite_rules()`; deactivation only flushes; no data is deleted |
| Uninstall | `uninstall.php` | Deletes `admin_kit_*` options/transients/usermeta; clears WP-Cron events and the file cache directory (`uploads/admin-kit-cache`); since 1.10.7 all DELETE statements use `$wpdb->prepare()` |

### 4.3 Configuration and data flow

```mermaid
flowchart LR
    UI[Settings page / AJAX request] --> V[nonce check + manage_options]
    V --> S[Recursive sanitization]
    S --> O[(admin_kit_settings)]
    O --> R[admin_kit_get_settings()]
    R --> M[Modules read their switches]
    M --> H[admin_menu / wp_dashboard_setup / authenticate / init hooks]
    H --> W[Admin interface / login page / database and cache behaviour]
```

- **Write path**: the settings page uses `register_setting('admin-kit', 'admin_kit_settings')` and the menu customizer AJAX writes `admin_kit_menu_customizer_settings`; both go through recursive sanitization. The `admin_kit_update_settings` filter allows third-party intervention before the write (`includes/admin-kit-core-settings-functions.php`). The three handler methods in `includes/ajax/settings-ajax.php` that were never registered were removed in 1.9.18; only the backward-compatible `Settings::sanitize_settings()` proxy remains (the single sanitization implementation is `Helpers::sanitize_settings()`).
- **Read path**: `admin_kit_get_settings()` (`admin-kit-core-settings-functions.php`) reads the option; since 1.9.18 it is memoized per request (`$GLOBALS['admin_kit_settings_cache']`), and the write path `admin_kit_update_settings()` invalidates that cache automatically (OPT-008).
- **Cache**: `Utilities\Classes\Cache` provides `get/set/delete/clear` and dispatches to the `memory` / `database` / `file` backends; the file backend uses JSON (PHP `serialize` is no longer used).

### 4.4 Key architecture decisions

| Decision | Version | Outcome |
|----------|---------|---------|
| E-1 architecture verdict | 1.9.12–1.9.13 | `modules/` is the single authoritative system; 115 legacy root classes archived; `ADMIN_KIT_DISABLE_LEGACY` disables the old system by default |
| E-2 asset extraction | 1.9.17 | Inline CSS/JS on the live settings page extracted to `assets/` and injected by `Settings_Styles` / `Settings_Scripts` |
| A-3 governance split | 1.9.16 | Every live file above 200 lines split by task trait / composed trait; 0 files above 200 lines and 0 registered exemptions |
| Security baseline | from 1.9.2 | Nonce + `manage_options` on AJAX writes; recursive input sanitization; SQL `prepare`; no CSP; CAPTCHA enforcement skipped when GD is unavailable |

## 5. Source Tree Tour

```text
AdminKit/
├── admin-kit.php              # Bootstrap main file: constants, autoload, init, activation/deactivation
├── uninstall.php                   # Uninstall cleanup
├── includes/
│   ├── autoload.php                # kebab-case class → file name autoloading
│   ├── ajax/response-ajax.php       # Unified AJAX response DTO factory (AdminKit\AJAX\Response)
│   ├── admin-kit-core-*-functions.php   # Global admin_kit_* functions (settings/path/admin/utilities)
│   ├── admin-kit-default-settings.php   # Single source of default settings
│   └── modules/
│       ├── core/classes/           # Core, Module_Loader, Error_Handler, Security_Headers, Security_Hardening, Diagnostics_Health
│       ├── admin/classes/          # Dashboard, menus, permissions, roles, login and 2FA
│       ├── admin/settings/         # Settings page rendering / fields / styles / scripts (8 tabs / 7 settings sections, Menu rendered independently)
│       └── utilities/classes/      # Cache, Helpers, Resources, i18n
├── assets/                         # Shared admin CSS/JS (including the extracted settings page assets)
├── languages/                      # POT / PO / MO
└── tests/                          # PHPUnit cases and the autoload smoke test
```

> Detailed directory rules and naming conventions live in `.github/CONTRIBUTING.md` §2–§3; per-module feature descriptions live in [`功能模块说明.md`](功能模块说明.md) / [`overview-modules.en.md`](overview-modules.en.md).

## 6. Documentation Navigation and Version Control

| Document | Purpose |
|----------|---------|
| [`installation-guide.en.md`](installation-guide.en.md) | Environment requirements, installation, multi-environment setups, verification |
| [`功能模块说明.md`](功能模块说明.md) | Module responsibilities, business flow diagrams, key logic |
| [`API接口文档.md`](API接口文档.md) / [`openapi.yaml`](openapi.yaml) | HTTP interface and the OpenAPI 3.1 contract |
| [`user-guide.en.md`](user-guide.en.md) | Roles, capabilities and step-by-step procedures |
| [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) | FAQ and troubleshooting matrix |
| [`优化建议.md`](优化建议.md) | Evaluation conclusions, implementation plans and priorities |
| [`tasks.md`](tasks.md) | Unfinished items, pending verifications and planned work |
| [`tasks-done.md`](tasks-done.md) | Archive of completed tasks and historical progress logs |

| Document version | Applies to plugin version | Date | Maintainer | Summary |
|------------------|---------------------------|------|------------|---------|
| 1.3 | 2.0.0 | 2026-12-11 | Tanox | Registered `tasks-done.md` as the archive for completed tasks and historical progress logs (documentation-only, no version bump) |
| 1.2 | 1.11.2 | 2026-12-10 | Tanox | Synced to the 1.11.2 baseline (Admin Kit / admin-kit, 108/431, 147/0, 151/0, Plugin Check 0 findings); documentation-only, no version bump |
| 1.1 | 1.10.7 | 2026-12-09 | Tanox | Point the standard to `.github/CONTRIBUTING.md`; sync Core::init direct assembly, 6 tabs / 32 fields / 5 AJAX / 6 diagnostics, no DB backup and no CSP, GD/2FA meta behavior and the 1.10.7 verification baseline (documentation-only, no bump) |
| 1.0 | 1.9.18 | 2026-11-25 | Tanox | English mirror of `项目概述.md`: background, goals, technology stack, architecture and directory tour |
