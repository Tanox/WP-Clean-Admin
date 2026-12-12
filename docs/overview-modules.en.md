# Admin Kit — Functional Module Reference

> **Applies to baseline**: 3.1.0 | **Updated**: 2026-12-10 | **Status**: current
> Authoritative implementation: `AdminKit/includes/modules/**` (legacy root classes are archived under `archive/`, read-only and not an implementation reference). Terminology: `.github/CONTRIBUTING.md` §10. Optimizations: [`optimizations.en.md`](optimizations.en.md). The Chinese display name is 「Admin Kit」 and the English brand is Admin Kit; the version comes solely from the root `VERSION` (currently 2.0.0) and documentation-only changes go to `CHANGELOG.md [Unreleased]` without a version bump.

## Contents

- [1. Module overview](#1-module-overview)
- [2. Admin cleanup and dashboard](#2-admin-cleanup-and-dashboard)
- [3. Menu customizer](#3-menu-customizer)
- [4. Permissions and roles](#4-permissions-and-roles)
- [5. Security, login and two-factor](#5-security-login-and-two-factor)
- [6. Performance, cache and resource optimization](#6-performance-cache-and-resource-optimization)
- [7. Diagnostics, logging and settings center](#7-diagnostics-logging-and-settings-center)
- [8. Cross-module relationships and known limitations](#8-cross-module-relationships-and-known-limitations)
- [9. Document version control](#9-document-version-control)

---

## 1. Module overview

| Domain | Entry class (`AdminKit\Modules\` prefix omitted) | User-visible capability | Configuration source |
|--------|-----------------------------------------------------|-------------------------|----------------------|
| Dashboard | `Admin\Classes\Dashboard` | Read-only stats widget (database size, transients, orphaned postmeta/termmeta) filled asynchronously via AJAX; **no database cleanup/optimization quick actions** | `general` / `diagnostics` |
| Menu management | `Admin\Classes\Menu_Manager` | Remove widgets, simplify menus, clean admin bar, role restrictions | `menu.*`, `general.clean_admin_bar` |
| Menu customization | `Admin\Classes\Menu_Customizer` | Hide/rename/reorder/group menu items, admin bar nodes, import/export | `admin_kit_menu_customizer_settings` |
| Permissions | `Admin\Classes\Permissions` | Feature permissions, admin page access restriction | `permissions.restrict_admin_access`, `permissions.restrict_specific_pages/restricted_pages`, `permissions.restrict_features` |
| Roles | `Admin\Classes\User_Roles` | Custom role CRUD, capability adjustment and reset | `user_roles.custom_roles` |
| Login security | `Admin\Classes\Login*` | CAPTCHA, failure lockout, TOTP 2FA, login page styling (each gated by a setting, off by default) | `login.*`, `security.two_factor_auth` |
| Performance resources | `Utilities\Classes\Resources` | Emoji/embed/heartbeat/toolbar optimization, REST restriction | `performance.*`, `resources.*` |
| Cache | `Utilities\Classes\Cache` | Memory/database/file three-tier cache facade | `performance.cache_enabled/cache_expiration` |
| Diagnostics | `Core\Classes\Diagnostics_Health`, `Admin\Classes\Dashboard_Data` | 6 health checks (php_version / wp_version / debug_display / rest_api_open / captcha_gd_missing / xmlrpc_open), system info, warning filtering; report cached in transient `admin_kit_health_report` for 12h | `diagnostics.*` |
| Settings center | `Admin\Settings\Settings` | Eight-tab settings page (general/menu/cleanup/performance/access/security/login/diagnostics), **33 declaration-driven fields**, 7 settings sections (Menu rendered independently), asset injection | `admin_kit_settings` / `admin_kit_menu_customizer_settings` |

> Class names and line-number evidence: `docs/specs/plugin-architecture/detailed-design.md` and repository code. This document describes only user-observable behavior.

## 2. Admin cleanup and dashboard

- `Dashboard::init()` registers the widget and admin scripts (only on `index.php`).
- `Dashboard_Data::get_dashboard_stats()` supplies **read-only** statistics: database size, transient count, orphaned postmeta/termmeta counts and system info. There are **no** `cleanup_database` / `optimize_database` quick actions — database backup, restore and table optimization are not implemented and are out of scope.
- The widget renders a skeleton first and fills values through `wp_ajax_admin_kit_dashboard_stats` (nonce `_wpnonce` / action `admin_kit_ajax_nonce` / capability `manage_options`) (DOC-010A); results are cached via the `Cache` file backend.
- `Menu_Manager::init()` conditionally hooks widget removal, admin-bar cleanup and role-based menu restrictions. Widget-level configuration lives in `menu.dashboard_widgets`.

**Flow**: `admin_menu` / `wp_dashboard_setup` → `Menu_Manager` reads `admin_kit_settings` → applies widget/menu/admin-bar/role rules; the dashboard widget renders its skeleton → AJAX fills read-only stats.

> Stats results are cached via the `Cache` file backend (not a 15-minute `admin_kit_dashboard_stats` transient); orphan-meta counts use index-friendly `NOT EXISTS` queries.

## 3. Menu customizer

`Menu_Customizer` provides, through task traits:

- Menu items: hide, rename, icon replacement, reorder.
- Menu structure: `MenuCustomizerStructureTasks` captures the pre-customization snapshot on `admin_menu` priority 998, filters by current user capabilities and sorts by the saved order; the settings page can therefore show and restore hidden items.
- Protected menus: `Menu_Customizer_Tree::PROTECTED_MENU_SLUGS` / `PROTECTED_SUBMENU_SLUGS` protect the Settings top-level menu and the plugin's own page in both the UI and backend.
- Menu manager UI: the settings page Menu tab (`Settings_Menu_Tab`) supports drag reorder, move up/down, top-level/submenu visibility, expand/collapse, save and reset. `admin-kit-menu-manager.js` handles data/AJAX; `admin-kit-menu-manager-ui.js` handles drag and controls.
- Admin bar nodes: hide and rename.
- Menu groups: create/update/delete/list.
- Import/export: `export_settings()` / `import_settings()`.
- Four menu-customizer AJAX actions (save/reset/export/import), all verifying `_wpnonce` (action `admin_kit_ajax_nonce`) and `manage_options`. Together with `admin_kit_dashboard_stats`, there are **5 AJAX actions** at runtime.

**Data flow**: settings Menu tab / customizer UI → `verify_ajax_request` → `Helpers::sanitize_settings` → `admin_kit_menu_customizer_settings` → Tree/Render unified read → menu/admin-bar output.

**Implementation status**: `admin_kit_menu_customizer_settings` is the single source of truth; the four AJAX actions are registered unconditionally; legacy data is migrated idempotently on first read (OPT-001). Since 1.10.0 the settings page exposes a real Menu tab, including hidden-item recovery and protected menus.

## 4. Permissions and roles

- `Permissions::init()` hooks `user_has_cap`; `filter_user_capabilities()` adjusts capabilities per settings.
- `Permissions_Checker::has_feature_permission()` evaluates feature permissions. `Permissions_Restrict::restrict_admin_access()` restricts wp-admin access; `restrict_specific_admin_pages()` now has settings fields, a registered hook, and supports both plugin slugs and core file names (e.g. `tools.php`) with normalization (TASK-FEAT-008 closed in 1.9.20).
- All settings writes require `manage_options`; see [`user-guide.md`](user-guide.md) for the role table.

**Custom roles**: user role settings → `User_Roles` → `register_custom_roles` → `user_roles.custom_roles` → `add_role` → update/reset capabilities. The default capability table is in `UserRolesDataCapabilitiesTasks::get_default_role_capabilities()`. Role data is written to `wp_user_roles`; the `user_roles` key has no default and must be configured explicitly.

## 5. Security, login and two-factor

**Login flow**: `wp-login.php` credentials → `Login_Attempts::check_login_attempts` (threshold/lockout) → `Login_Captcha::verify_captcha` (when enabled) → `Login_TwoFactor::check_two_factor_auth` (TOTP + nonce) → success redirect or retry.

- `Login::init()` detects CAPTCHA image requests, registers login hooks and initializes four sub-components.
- CAPTCHA: requires GD; when GD is unavailable `Login_Captcha::is_available()` returns false, `init()` registers no hooks and login is not forced through CAPTCHA (diagnostic check `captcha_gd_missing`). CAPTCHA transients use a composite "IP + browser fingerprint" key to avoid cross-user overwrite on a shared IP.
- Failed-login counting uses a composite "IP + username" key with a fixed window (the first failure opens the lockout window, later failures only increment the counter without refreshing the TTL).
- TOTP: `Login_TOTP::verify()/generate_otp()/base32_decode()`; the secret is stored in user meta `admin_kit_two_factor_secret`, the enable flag in `admin_kit_two_factor_enabled`, and recovery-code hashes in `admin_kit_two_factor_recovery_codes`. Generating a secret does not enable 2FA; the user must enter a current 6-digit code on the profile page. Enabling generates eight one-time recovery codes that can replace the rotating code at login.
- Security headers: `Security_Headers::send_security_headers()` emits X-Frame-Options, X-XSS-Protection, X-Content-Type-Options and Referrer-Policy; **no Content-Security-Policy is sent** (it would break admin inline scripts). `Core::init()` directly instantiates and registers `Security_Headers`, `Security_Hardening` and `Diagnostics_Health`, then `Module_Loader` loads `modules/`.
- Error handling: `Error_Handler` is the single global registration point for `set_error_handler` / `set_exception_handler` / shutdown.

## 6. Performance, cache and resource optimization

- `Resources::init()` hooks front-end/admin enqueues: disable emoji, embeds, heartbeat, admin toolbar and selected widgets. REST restriction is registered at `rest_api_init` priority 1; anonymous requests get 403 (`rest_not_logged_in`) (OPT-005).
- Cache facade `Cache::get/set/delete/clear` dispatches to memory / database (`options: admin_kit_cache_*`) / file (`uploads/admin-kit-cache/*.cache` JSON) backends.
- Database cleanup uses batched `LIMIT 500` queries; expiration reclamation runs via hourly WP-Cron `admin_kit_cache_cleanup`.
- File cache uses atomic temp-file + `rename()` writes and directory protection (`index.php` + `.htaccess`); legacy PHP serialization was replaced with JSON.

## 7. Diagnostics, logging and settings center

- **Settings center**: `Admin\Settings\Settings` registers `admin_menu`, `admin_init`, `admin_enqueue_scripts`; each tab uses its own settings-page slug to avoid duplicate rendering; styles/scripts are injected from `assets/`.
- **Diagnostics**: `Diagnostics_Health` (directly assembled by `Core::init()`) runs 6 checks — `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open` — with the report cached in transient `admin_kit_health_report` for 12 hours; `diagnostics.*` settings control enablement, auto-run, warnings and severity filtering.
- **Logging**: errors are recorded by the single global `Error_Handler`; logs are written to `admin-kit-YYYY-MM-DD.log`.

## 8. Cross-module relationships and known limitations

`Core / Module_Loader` initializes Settings, Error_Handler, Dashboard, Menu_Manager, Menu_Customizer, Permissions, User_Roles, Login, Cache, Helpers and Resources. Settings are shared across modules; the AJAX response DTO is centralized in `AdminKit\AJAX\Response`.

| Item | Status | Notes |
|------|--------|-------|
| OPT-001~012 | Fixed | See [`optimizations.en.md`](optimizations.en.md) |
| DOC-010A | Implemented | Dashboard stats filled asynchronously via `wp_ajax_admin_kit_dashboard_stats` (not a residual item) |
| `permissions.restrict_features` | Completed | Fields and defaults added in 1.10.7; hooks `user_has_cap` only when enabled, off by default |
| PHPCS gate | Blocking | 2.0.0 verified 151 files / 0 violations |
| Coverage gate | Below target (non-blocking) | 29.78% (1201/4033 statements) < 70%; see VERIFY-005 / TASK-DOC-012A |
| Real-site verification | Partially open | VERIFY-001~004 archived; VERIFY-006/008/009 still require the target environments |

## 9. Document version control

| Doc version | Plugin version | Date | Maintainer | Change summary |
|-------------|----------------|------|------------|----------------|
| 1.2 | 2.0.1 | 2026-12-11 | Tanox | Synced to 2.0.1: 33 settings fields (new dashboard widget toggle under General) and the `admin_kit_client_ip` filter for lockout IP resolution (documentation only) |
| 1.1 | 1.10.7 | 2026-12-09 | Tanox | Point the standard to `.github/CONTRIBUTING.md`; sync 6 tabs / 32 fields / 5 sections, 5 AJAX / 6 diagnostics and the 12h report, no DB backup and no CSP, GD behavior and 2FA meta, Core::init direct assembly and the 1.10.7 verification baseline (documentation-only, no bump) |
| 1.0 | 1.9.19 | 2026-12-03 | Tanox | First English mirror; covers five-tab settings, TASK-FEAT-007/008 closure, DOC-010A lazy skeleton |
