# WP Clean Admin — Functional Module Reference

> **Applies to baseline**: 1.10.6 | **Updated**: 2026-12-03 | **Status**: current
> Authoritative implementation: `wpcleanadmin/includes/modules/**` (legacy root classes are archived and are not an implementation reference). Terminology: `CONTRIBUTING.md` §10. Optimizations: [`optimizations.en.md`](optimizations.en.md).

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

| Domain | Entry class (`WPCleanAdmin\Modules\` prefix omitted) | User-visible capability | Configuration source |
|--------|-----------------------------------------------------|-------------------------|----------------------|
| Dashboard | `Admin\Classes\Dashboard` | Stats widget, quick actions (database cleanup/optimization) | `general` / `diagnostics` |
| Menu management | `Admin\Classes\Menu_Manager` | Remove widgets, simplify menus, clean admin bar, role restrictions | `menu.*`, `general.clean_admin_bar` |
| Menu customization | `Admin\Classes\Menu_Customizer` | Hide/rename/reorder/group menu items, admin bar nodes, import/export | `wpca_menu_customizer_settings` |
| Permissions | `Admin\Classes\Permissions` | Feature permissions, admin page access restriction | `permissions.restrict_admin_access`, `permissions.restrict_specific_pages/restricted_pages`, `permissions.restrict_features` |
| Roles | `Admin\Classes\User_Roles` | Custom role CRUD, capability adjustment and reset | `user_roles.custom_roles` |
| Login security | `Admin\Classes\Login*` | CAPTCHA, failure lockout, TOTP 2FA, login page styling (each gated by a setting, off by default) | `login.*`, `security.two_factor_auth` |
| Performance resources | `Utilities\Classes\Resources` | Emoji/embed/heartbeat/toolbar optimization, REST restriction | `performance.*`, `resources.*` |
| Cache | `Utilities\Classes\Cache` | Memory/database/file three-tier cache facade | `performance.cache_enabled/cache_expiration` |
| Diagnostics | `Core\Classes\Diagnostics_Health`, `Admin\Classes\Dashboard_Data` | Health checks, system info, warning filtering | `diagnostics.*` |
| Settings center | `Admin\Settings\Settings` | Five-tab settings page (General/Cleanup/Performance/Security/Diagnostics), 23 declaration-driven fields, asset injection | `wpca_settings` |

> Class names and line-number evidence: `openspec/specs/plugin-architecture/detailed-design.md` and repository code. This document describes only user-observable behavior.

## 2. Admin cleanup and dashboard

- `Dashboard::init()` registers the widget and admin scripts (only on `index.php`).
- `Dashboard_Data::get_dashboard_stats()` supplies statistics (database/transient/meta estimates, system info); `DashboardDataTasks::run_quick_action()` supports `cleanup_database` / `optimize_database`. As of 1.9.20 the widget renders a skeleton first and fills values through the nonce-guarded `wp_ajax_wpca_dashboard_stats` endpoint (DOC-010A).
- `Menu_Manager::init()` conditionally hooks widget removal, admin-bar cleanup and role-based menu restrictions. Widget-level configuration lives in `menu.dashboard_widgets`.

**Flow**: `admin_menu` / `wp_dashboard_setup` → `Menu_Manager` reads `wpca_settings` → applies widget/menu/admin-bar/role rules; the dashboard widget renders its skeleton → AJAX stats fill → quick actions.

> Stats results are cached in a 15-minute transient (`wpca_dashboard_stats`); orphan-meta counts use index-friendly `NOT EXISTS` queries.

## 3. Menu customizer

`Menu_Customizer` provides, through task traits:

- Menu items: hide, rename, icon replacement, reorder.
- Menu structure: `MenuCustomizerStructureTasks` captures the pre-customization snapshot on `admin_menu` priority 998, filters by current user capabilities and sorts by the saved order; the settings page can therefore show and restore hidden items.
- Protected menus: `Menu_Customizer_Tree::PROTECTED_MENU_SLUGS` / `PROTECTED_SUBMENU_SLUGS` protect the Settings top-level menu and the plugin's own page in both the UI and backend.
- Menu manager UI: the settings page Menu tab (`Settings_Menu_Tab`) supports drag reorder, move up/down, top-level/submenu visibility, expand/collapse, save and reset. `wpca-menu-manager.js` handles data/AJAX; `wpca-menu-manager-ui.js` handles drag and controls.
- Admin bar nodes: hide and rename.
- Menu groups: create/update/delete/list.
- Import/export: `export_settings()` / `import_settings()`.
- Four AJAX actions (save/reset/export/import), all verifying `_wpnonce` (`wpca_ajax_nonce`) and `manage_options`.

**Data flow**: settings Menu tab / customizer UI → `verify_ajax_request` → `Helpers::sanitize_settings` → `wpca_menu_customizer_settings` → Tree/Render unified read → menu/admin-bar output.

**Implementation status**: `wpca_menu_customizer_settings` is the single source of truth; the four AJAX actions are registered unconditionally; legacy data is migrated idempotently on first read (OPT-001). Since 1.10.0 the settings page exposes a real Menu tab, including hidden-item recovery and protected menus.

## 4. Permissions and roles

- `Permissions::init()` hooks `user_has_cap`; `filter_user_capabilities()` adjusts capabilities per settings.
- `Permissions_Checker::has_feature_permission()` evaluates feature permissions. `Permissions_Restrict::restrict_admin_access()` restricts wp-admin access; `restrict_specific_admin_pages()` now has settings fields, a registered hook, and supports both plugin slugs and core file names (e.g. `tools.php`) with normalization (TASK-FEAT-008 closed in 1.9.20).
- All settings writes require `manage_options`; see [`user-guide.md`](user-guide.md) for the role table.

**Custom roles**: user role settings → `User_Roles` → `register_custom_roles` → `user_roles.custom_roles` → `add_role` → update/reset capabilities. The default capability table is in `UserRolesDataCapabilitiesTasks::get_default_role_capabilities()`. Role data is written to `wp_user_roles`; the `user_roles` key has no default and must be configured explicitly.

## 5. Security, login and two-factor

**Login flow**: `wp-login.php` credentials → `Login_Attempts::check_login_attempts` (threshold/lockout) → `Login_Captcha::verify_captcha` (when enabled) → `Login_TwoFactor::check_two_factor_auth` (TOTP + nonce) → success redirect or retry.

- `Login::init()` detects CAPTCHA image requests, registers login hooks and initializes four sub-components.
- TOTP: `Login_TOTP::verify()/generate_otp()/base32_decode()`; secrets are stored in user meta.
- Security headers: `Security_Headers::send_security_headers()` emits CSP/X-Frame-Options on `send_headers` (admin area only).
- Error handling: `Error_Handler` is the single global registration point for `set_error_handler` / `set_exception_handler` / shutdown.

## 6. Performance, cache and resource optimization

- `Resources::init()` hooks front-end/admin enqueues: disable emoji, embeds, heartbeat, admin toolbar and selected widgets. REST restriction is registered at `rest_api_init` priority 1; anonymous requests get 403 (`rest_not_logged_in`) (OPT-005).
- Cache facade `Cache::get/set/delete/clear` dispatches to memory / database (`options: wpca_cache_*`) / file (`uploads/wpca-cache/*.cache` JSON) backends.
- Database cleanup uses batched `LIMIT 500` queries; expiration reclamation runs via hourly WP-Cron `wpca_cache_cleanup`.
- File cache uses atomic temp-file + `rename()` writes and directory protection (`index.php` + `.htaccess`); legacy PHP serialization was replaced with JSON.

## 7. Diagnostics, logging and settings center

- **Settings center**: `Admin\Settings\Settings` registers `admin_menu`, `admin_init`, `admin_enqueue_scripts`; each tab uses its own settings-page slug to avoid duplicate rendering; styles/scripts are injected from `assets/`.
- **Diagnostics**: `Diagnostics_Health` runs five checks; `diagnostics.*` settings control enablement, auto-run, warnings and severity filtering.
- **Logging**: errors are recorded by the single global `Error_Handler`; logs are written to `wpca-YYYY-MM-DD.log`.

## 8. Cross-module relationships and known limitations

`Core / Module_Loader` initializes Settings, Error_Handler, Dashboard, Menu_Manager, Menu_Customizer, Permissions, User_Roles, Login, Cache, Helpers and Resources. Settings are shared across modules; the AJAX response DTO is centralized in `WPCleanAdmin\AJAX\Response`.

| Item | Status | Notes |
|------|--------|-------|
| OPT-001~012 | Fixed | See [`optimizations.en.md`](optimizations.en.md) |
| Coverage gate | Baseline pending | CI coverage job is non-blocking until the measured baseline is confirmed ≥70% (VERIFY-005 / TASK-DOC-012A) |
| PHPCS gate | Non-blocking | Baseline measured 827 errors / 178 warnings; cleanup in progress (TASK-DOC-012B) |
| Real-site verification | Open | VERIFY-001~004/006/008/009 require a WordPress runtime |

## 9. Document version control

| Doc version | Plugin version | Date | Maintainer | Change summary |
|-------------|----------------|------|------------|----------------|
| 1.0 | 1.9.19 | 2026-12-03 | Tanox | First English mirror; covers five-tab settings, TASK-FEAT-007/008 closure, DOC-010A lazy skeleton |
