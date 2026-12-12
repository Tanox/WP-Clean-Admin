# Admin Kit User Guide (English)

> **Applies to**: 3.1.0  |  **Last updated**: 2026-12-10  |  **Status**: User documentation
> The Chinese display name is 「Admin Kit」; the English brand is Admin Kit. Open the settings at **Settings > Admin Kit / Admin Kit**. This document is aimed at site administrators and editors. See [`installation-guide.en.md`](installation-guide.en.md) for installation and [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) for common questions.
> The Simplified Chinese original is [`user-guide.md`](user-guide.md); when the two diverge, the Chinese original wins.

## Table of Contents

- [1. Roles and Capabilities](#1-roles-and-capabilities)
- [2. Quick Start](#2-quick-start)
- [3. Operation Flow Diagrams](#3-operation-flow-diagrams)
- [4. Settings Page: Step by Step](#4-settings-page-step-by-step)
- [5. Menu Customizer](#5-menu-customizer)
- [6. Database, Cache and Security Operations](#6-database-cache-and-security-operations)
  - [6.1 Database statistics (read-only)](#61-database-statistics-read-only)
  - [6.2 Login protection](#62-login-protection)
  - [6.3 REST restriction and CSP boundary](#63-rest-restriction-and-csp-boundary)
  - [6.4 Cache backend and cleanup](#64-cache-backend-and-cleanup)
  - [6.5 Diagnostics panel](#65-diagnostics-panel)
- [7. Save, Reset, Import, Export and AJAX](#7-save-reset-import-export-and-ajax)
- [8. Document Version Control and Verification Baseline](#8-document-version-control-and-verification-baseline)

---

## 1. Roles and Capabilities

| Role | Accessible scope | Key capabilities | Basis |
|------|------------------|------------------|------|
| Administrator | Settings page, menu customizer, permissions/roles, diagnostics, read-only database statistics | `manage_options`; all write operations require this capability | `modules/admin/classes/class-admin-kit-menu-customizer-ajax-tasks.php`, `includes/ajax/settings-ajax.php` |
| Editor | Only the default WordPress capabilities; the plugin grants nothing extra | Affected by `Permissions::filter_user_capabilities()` | `modules/admin/classes/class-admin-kit-permissions.php` |
| Author / Contributor / Subscriber | Default WordPress capabilities | No plugin settings entry point | `UserRolesDataCapabilitiesTasks::get_default_role_capabilities()` |
| Custom roles | Created by an administrator in the role manager | Capabilities can be added, removed, edited, and reset to built-in defaults | `UserRolesCapabilitiesTasks` |

> Permission settings use the `permissions.*` keys: `permissions.restrict_admin_access` (restrict admin access), `permissions.restrict_specific_pages` (restrict specific pages), `permissions.restricted_pages` (page slug list) and `permissions.restrict_features` (restrict privileged features). Test with a secondary account before enabling them, so you do not lock yourself out.

## 2. Quick Start

1. Install and activate the plugin (see [`installation-guide.en.md`](installation-guide.en.md) §3).
2. Go to **Settings > Admin Kit / Admin Kit** in the admin area. The page has eight tabs: General `general`, Menu `menu`, Cleanup `cleanup`, Performance `performance`, Access `access`, Security `security`, Login `login` and Diagnostics `diagnostics`.
3. The seven settings tabs (`general`/`cleanup`/`performance`/`access`/`security`/`login`/`diagnostics`) contain **33 fields** in total. The `menu` tab is an independently rendered menu manager; it is not a settings section and is not counted in those 33 fields.
4. Keep the defaults, enable features one by one, and verify the effect on both the front end and the admin area.
5. For 2FA: complete the TOTP binding with a test account first, then enforce the policy on other accounts.
6. For Chinese-language sites, use the bundled `admin-kit-zh_CN.mo` translation file.

## 3. Operation Flow Diagrams

### 3.1 First-time configuration flow

```mermaid
flowchart TD
    A[Activate the plugin] --> B[Open Settings > Admin Kit / Admin Kit]
    B --> C{Choose a tab}
    C -->|General| D[Log level]
    C -->|Menu| M[Menu order / visibility]
    C -->|Cleanup| E[Admin bar / dashboard / logo cleanup]
    C -->|Performance| F[Emoji/oEmbed/heartbeat / built-in cache]
    C -->|Security| G[Admin access / REST / login protection / 2FA]
    C -->|Diagnostics| H[Review six checks and warnings]
    D & E & F & G & H --> I[Save settings]
    M --> I2[Save menu settings]
    I --> J[Verify on front end and admin]
    I2 --> J
    J -->|Not as expected| C
    J -->|As expected| K[Done]
```

### 3.2 Menu customizer flow

```mermaid
sequenceDiagram
    participant U as Administrator
    participant P as Settings page / customizer
    participant A as admin-ajax.php
    participant O as admin_kit_menu_customizer_settings
    U->>P: Open the menu customizer
    P->>A: action=admin_kit_save_menu_customizer + _wpnonce + settings
    A->>A: Verify nonce action=admin_kit_ajax_nonce and manage_options
    A->>O: Sanitize and save
    O-->>U: success=true
    Note over U,O: admin_kit_menu_customizer_settings is the single data source;
    saved changes take effect immediately
```

### 3.3 Enabling TOTP two-factor authentication

```mermaid
sequenceDiagram
    participant U as User
    participant L as Login page
    participant T as Login_TwoFactor
    U->>L: Submit username and password
    L->>T: wp_authenticate_user hook
    T->>U: Render the 2FA form (admin_kit_nonce)
    U->>T: Submit the TOTP code
    T->>T: Login_TOTP::verify()
    T-->>L: Success → logged in; failure → WP_Error
```

## 4. Settings Page: Step by Step

| Tab | Steps | Key settings | Effect scope |
|-----|-------|--------------|--------------|
| General | Pick the log level → Save | `general.log_level` | Plugin error log |
| Menu | Drag top-level menus into order (or use `↑` / `↓`), then use `↑` / `↓` on a submenu row to reorder it within its group → tick/un-tick "Show" for menus and submenus → click "Save menu settings" | `admin_kit_menu_customizer_settings.menu_order` / `submenu_order.*` / `menu_items.*.hidden` / `submenu_items.*.*.hidden` | Admin menu, applied immediately; independently rendered |
| Cleanup | Tick the admin-cleaning switches → Save | `general.clean_admin_bar` / `clean_dashboard` / `remove_wp_logo` / `resources.remove_admin_toolbar` | Admin interface and front-end toolbar |
| Performance | Enable emoji/oEmbed/heartbeat switches one by one → set the cache switch and TTL → Save | `resources.disable_emojis` / `disable_embed` / `disable_heartbeat`; `performance.cache_enabled` / `cache_expiration` (60–86400 seconds, default 3600) | Front-end requests and cache |
| Access | Configure admin access scope, restricted pages and login lockout → Save | `permissions.restrict_admin_access` / `restrict_specific_pages` / `restricted_pages` / `restrict_features`; `login.restrict_login_attempts` / `max_login_attempts` / `lockout_duration` | Admin access and login throttling |
| Security | Configure HTTP hardening and 2FA → Save; 2FA requires binding on the user profile first | `security.hide_wp_version` / `disable_xmlrpc` / `restrict_rest_api` / `two_factor_auth` | Front-end exposure and HTTP layer |
| Login | Configure login CAPTCHA and login-page appearance → Save | `login.login_captcha`; `login.login_logo_url` / `login_background_url` / `login_header_url` / `login_header_title` / `login_footer_content` / `login_body_class` | Login page presentation and CAPTCHA (requires GD) |
| Diagnostics | Enable diagnostics → optionally enable auto-run/warnings → pick a severity → Save | `diagnostics.enable_diagnostics` / `auto_run_diagnostics` / `show_warnings` / `severity_filter` | Admin notices and health report |

- Of the eight tabs, `menu` is rendered independently and is not a settings section; the other seven contain 33 fields (General 2 / Cleanup 4 / Performance 5 / Access 7 / Security 4 / Login 7 / Diagnostics 4). Option keys are unchanged; only the presentation moved.
- Diagnostics runs six checks: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing` and `xmlrpc_open`. The report is cached for 12 hours (`admin_kit_health_report` transient), and `#admin-kit-health-notice` respects `show_warnings` / `severity_filter`.
- Container IDs: `admin-kit-settings-wrap`, `admin-kit-settings-tabs`, `admin-kit-tabs-nav`, `admin-kit-tabs-content`; tab button IDs `admin-kit-tab-btn-general` / `-menu` / `-cleanup` / `-performance` / `-access` / `-security` / `-login` / `-diagnostics` (panels use `admin-kit-tab-{tab}`); save area `admin-kit-settings-submit` / `admin-kit-save-button` / `admin-kit-save-message`. The menu manager also exposes `admin-kit-menu-manager`, `admin-kit-menu-list`, `admin-kit-menu-save`, `admin-kit-menu-reset` and `admin-kit-menu-message`.
- Note: settings are read on the next request through `admin_kit_get_settings()`. If you use an object-cache plugin, flush its cache so the updated option becomes visible.

## 5. Menu manager

1. Open **Settings > Admin Kit / Admin Kit → Menu**. The tab lists the admin menus and submenus available to the current user.
2. Drag the `⋮⋮` handle to reorder top-level menus, or use the `↑` / `↓` buttons for fine adjustment. The order is stored in `menu_order`. Expanded submenu rows also expose `↑` / `↓`; they reorder the item inside its own parent group and are stored in `submenu_order`. The parent's own entry (e.g. "All Pages" under Pages) has no `↑` / `↓` and always stays first.
3. Untick "Show" to hide a menu. Expand a top-level row with `▸` to manage its submenus. Hiding only affects the admin menu display; registrations and capabilities are untouched.
4. Click "Save menu settings" (AJAX action `admin_kit_save_menu_customizer`); the page reloads after success. "Reset menu settings" deletes all menu customization data.
5. **Protected items**: the Settings top-level menu and the plugin's own `admin-kit` page are marked Protected and cannot be hidden, preventing lock-out.
6. **Limitations**: top-level menus support dragging and `↑` / `↓` reordering; submenus can be reordered only inside their own parent group (no cross-group moves, no dragging). The parent's own entry is pinned first and never reorderable — WordPress derives a top-level menu's link target from the first submenu item, so moving it would send the top-level menu to the wrong page. All data uses the single `admin_kit_menu_customizer_settings` source, with legacy data migrated on first read.

## 6. Database, Cache and Security Operations

### 6.1 Database statistics (read-only)

The plugin does **not** provide database backup, restore or table optimization. The dashboard only loads read-only statistics asynchronously through `admin_kit_dashboard_stats`:

| Statistic | Response field | Notes |
|-----------|----------------|-------|
| Database size | `database_size` | Formatted `information_schema` sum; `Not available` when unavailable |
| Transients | `transients` | Count of transient and timeout rows in `wp_options` |
| Orphaned postmeta | `orphaned_postmeta` | Postmeta rows without a matching post |
| Orphaned termmeta | `orphaned_termmeta` | Termmeta rows without a matching term |

These statistics never modify the database. Use site operations tools or a database management tool for backup, restore or table optimization.

### 6.2 Login protection

| Feature | What the user does | Notes |
|---------|-------------------|-------|
| Image captcha | Types the characters shown on the login page | Tick `login.login_captcha` under Security first; requires PHP GD. When GD is unavailable, `Login_Captcha::init()` registers neither `login_form` nor `authenticate`: the captcha is **neither displayed nor enforced**, and requests are not rejected. Diagnostic `captcha_gd_missing` is informational only |
| Failed-attempt lockout | Temporarily locked after reaching the failure threshold | Enabled by `login.restrict_login_attempts`. The counter key is derived from **IP + username** with a fixed-window TTL. Threshold `login.max_login_attempts` (1–20, default 5) and `login.lockout_duration` (60–86400 seconds, default 300); a successful login clears that IP + username counter |
| TOTP 2FA | Administrator ticks `security.two_factor_auth` → the user saves the profile to generate a secret → enters the current 6-digit code to enable → enters password plus a 6-digit code or recovery code at login | Enabling generates eight one-time recovery codes (shown once); user meta keys are `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`; enabling, disabling and regenerating codes all require a valid current code or unused recovery code |
| Login page customization | Sets the logo, background and title | Injected from `login.*` fields by the `Login_Style*` components |

### 6.3 REST restriction and CSP boundary

`security.restrict_rest_api` registers the `rest_authentication_errors` filter during `rest_api_init`. Anonymous requests receive HTTP 403 (error code `rest_not_logged_in`); logged-in users are unaffected. To close REST entirely, still add restrictions at the server layer.

The runtime **does not send Content-Security-Policy (CSP)**. Do not treat CSP as an implemented security header of this plugin, and do not rely on the plugin to satisfy CSP-related requirements.

### 6.4 Cache backend and cleanup

1. Set `performance.cache_enabled` and `cache_expiration` (60–86400 seconds, default 3600) on the Performance tab.
2. The `Cache` module dispatches uniformly across the three backends (memory / database / file). The file backend writes to `wp-content/uploads/admin-kit-cache/` and needs that directory to be writable.
3. To flush manually, delete the `.cache` files under `uploads/admin-kit-cache/`; database cache entries use the `admin_kit_cache_%` prefix.
4. Expired entries are reclaimed by the hourly WP-Cron event `admin_kit_cache_cleanup`; the event is unscheduled when the plugin is deactivated or uninstalled.

### 6.5 Diagnostics panel

1. Open the Diagnostics tab and confirm `diagnostics.enable_diagnostics=1`; `auto_run_diagnostics` controls automatic execution.
2. The six checks are `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing` and `xmlrpc_open`; the report is cached for 12 hours.
3. Filter alerts by severity with `severity_filter`; `show_warnings` controls whether they are displayed.
4. `captcha_gd_missing` only reports that GD is unavailable and captcha enforcement is skipped; it does not reject login requests.
5. Combine with the WordPress `WP_DEBUG`, browser Network and database checks in [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) §3 to locate problems. Diagnostics never modify site configuration automatically.

## 7. Save, Reset, Import, Export and AJAX

| Operation | Result | Risk note |
|-----------|--------|-----------|
| Save settings | Writes `admin_kit_settings`; recursive sanitization plus the `admin_kit_update_settings` filter | Nothing happens without a valid nonce and capability |
| Reset settings | Deletes the corresponding option and falls back to defaults | Existing configuration is lost — export first |
| Reset menus | Deletes `admin_kit_menu_customizer_settings` and restores default order/visibility | Irreversible; export first |
| Import menu configuration | Writes JSON into `admin_kit_menu_customizer_settings` | The read key matches, so imports take effect immediately |

There are five AJAX actions. All require a logged-in user with `manage_options`; requests use the `action` field, the nonce field name is `_wpnonce`, the nonce action is `admin_kit_ajax_nonce`, and responses follow `{success, error_code?, message, data}`.

| AJAX action | Purpose | Key parameters |
|-------------|---------|----------------|
| `admin_kit_save_menu_customizer` | Save menu customization | `_wpnonce`, `settings` |
| `admin_kit_reset_menu_customizer` | Reset menu customization | `_wpnonce` |
| `admin_kit_export_menu_customizer` | Export menu customization | `_wpnonce` |
| `admin_kit_import_menu_customizer` | Import menu customization | `_wpnonce`, `import_data` |
| `admin_kit_dashboard_stats` | Load read-only dashboard statistics | `_wpnonce` |

## 8. Document Version Control and Verification Baseline

| Document version | Applies to plugin version | Date | Maintainer | Summary |
|------------------|---------------------------|------|------------|---------|
| 1.7 | 2.0.1 | 2026-12-11 | Tanox | Synced to 2.0.1: 33 settings fields (new dashboard widget toggle under General) and the `admin_kit_client_ip` filter for lockout IP resolution (documentation only) |
| 1.6 | 1.11.2 | 2026-12-10 | Tanox | Synced to the 1.11.2 baseline (Admin Kit / admin-kit, 108/431, 147/0, 151/0, Plugin Check 0 findings); documentation-only, no version bump |
| 1.5 | 1.10.7 | 2026-12-09 | Tanox | Aligned with 6 tabs / 32 fields, five AJAX actions, `permissions.*`, GD-absent hook behaviour, six diagnostics checks, read-only database statistics and the CSP boundary; corrected defaults and verification baseline |
| 1.4 | 1.10.0 | 2026-12-07 | Tanox | Added the Menu tab: drag reorder, show/hide, submenu expansion, protected items and reset; settings page is now six tabs |
| 1.3 | 1.9.19 | 2026-12-02 | Tanox | Five tabs / 23 fields; Diagnostics delivered as health checks plus notices; semantic ID list; settings URL corrected to `options-general.php?page=admin-kit` |
| 1.2 | 1.9.18 | 2026-12-01 | Tanox | Four-tab wording; documented the login protection switches (captcha/attempt limit/2FA off by default), lockout thresholds and the profile-page 2FA binding flow; aligned with `user-guide.md` v1.3 |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | Removed legacy database backup/restore wording, added cache backend and diagnostics sections; aligned with `user-guide.md` v1.2 |
| 1.0 | 1.9.18 | 2026-11-25 | Tanox | English mirror of `user-guide.md`: roles and capabilities, operation flow diagrams, five-tab walkthrough, database/security operations and limitations |

> 2.0.0 release gates (documented baseline, not re-run during this documentation edit): PHPUnit 109/435, PHPCS 151/0, lint 155/0, JS 6/0; coverage 29.78% is non-blocking.
