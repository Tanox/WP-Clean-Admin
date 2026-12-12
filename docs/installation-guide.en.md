# Admin Kit Installation and Deployment Guide (English)

> **Applies to**: 3.0.1  |  **Last updated**: 2026-12-10  |  **Status**: Current document
> The Chinese display name is 「Admin Kit」; the English brand is Admin Kit. Open the settings at **Settings > Admin Kit / Admin Kit**. Audience: site administrators, operations staff and developers. Read [§1 Environment Requirements](#1-environment-requirements) before installing; feature details live in [`功能模块说明.md`](功能模块说明.md).
> The Simplified Chinese original is [`安装部署指南.md`](安装部署指南.md); when the two diverge, the Chinese original wins.

## Table of Contents

- [1. Environment Requirements](#1-environment-requirements)
- [2. Obtaining the Distribution Package](#2-obtaining-the-distribution-package)
- [3. Standard Installation](#3-standard-installation)
- [4. Post-Installation Configuration](#4-post-installation-configuration)
- [5. Multi-Environment Deployment](#5-multi-environment-deployment)
- [6. Verification Methods](#6-verification-methods)
- [7. Upgrade, Rollback and Uninstall](#7-upgrade-rollback-and-uninstall)
- [8. Document Version Control](#8-document-version-control)

---

## 1. Environment Requirements

| Dependency | Minimum version / condition | Required | Notes and code basis |
|------------|----------------------------|----------|-----------------------|
| WordPress | ≥ 5.0 | Required | Declared in the plugin header; `admin_kit_is_wp_version_gte()` lives in `includes/admin-kit-core-util-functions.php` |
| PHP | ≥ 7.4 | Required | Plugin header and `composer.json`; CI includes a PHP 7.4 syntax lint job |
| MySQL | ≥ 5.6 | Required | The plugin reads and writes options and usermeta; `uninstall.php` executes SQL directly |
| PHP GD extension | Any working version | Conditionally required | Required by the login image captcha. **When GD is unavailable, `Login_Captcha::init()` registers neither `login_form` nor `authenticate`: the captcha is neither displayed nor enforced, and requests are not rejected** (see `modules/admin/classes/class-admin-kit-login-captcha.php`) |
| Filesystem write access | `wp-content/uploads/admin-kit-cache/` must be writable | Conditionally required | Needed only by the file cache backend; use the memory/database backend or disable the built-in cache if unavailable |
| Object cache (Redis/Memcached) | Optional | Optional | Not integrated directly by this plugin; a third-party drop-in can complement it |
| Browser | Modern browser (ES6 capable) | Required | No IE-compatible build is shipped for the settings page and admin bar scripts |

> Dependency facts come from `admin-kit.php`, `composer.json`, `uninstall.php` and the module code. Runtime verification is performed by CI or on a real site; this document records the documented baseline.

## 2. Obtaining the Distribution Package

1. Recommended: download `admin-kit.zip` from GitHub Releases (published automatically by `release.yml` once CI is green).
2. Development/testing: check out the `main` branch and run `composer install --no-dev` inside `AdminKit/` (requires a local PHP/Composer setup).
3. Validation: confirm the package contains `admin-kit.php` (`Version: 2.0.0`), `includes/autoload.php`, `includes/modules/` and `uninstall.php`. A package missing any of these is incomplete.

## 3. Standard Installation

### 3.1 Upload from the WordPress admin (recommended)

```text
Admin → Plugins → Add New → Upload Plugin → choose admin-kit.zip → Install Now → Activate
```

1. Have the site backed up by your operations process (database and `wp-content/`) before uploading.
2. Activation writes the default `admin_kit_settings` (existing values are preserved, see §4.2) and flushes rewrite rules.
3. Verify that a **Settings** shortcut link appears in the plugin list.

### 3.2 Manual FTP installation

1. Extract the archive and upload the `AdminKit/` directory to `wp-content/plugins/` (for example `wp-content/plugins/admin-kit/`).
2. Admin → Plugins → Installed Plugins → activate Admin Kit (Chinese display name 「Admin Kit」).
3. If the directory is not named `admin-kit` the plugin still runs (constants are derived from `ADMIN_KIT_PLUGIN_DIR`/`ADMIN_KIT_PLUGIN_URL`), but language files and update checks may be affected; keeping the standard directory name is recommended.

### 3.3 WP-CLI installation

```bash
wp plugin install admin-kit.zip --activate
```

Afterwards open **Settings > Admin Kit / Admin Kit** and configure the plugin as described in §4. WP-CLI is equivalent to the admin upload and manual upload methods; only the entry point differs.

### 3.4 Deactivation and uninstall

- Deactivate: only rewrite rules are flushed, and **all settings are preserved**.
- Uninstall: deleting the plugin from the admin triggers `uninstall.php`, which removes the six known options, all `admin_kit_%` options, `_transient_admin_kit_%` transients and `admin_kit_%` usermeta. It also clears WP-Cron events, the file cache directory (`uploads/admin-kit-cache`) and plugin log directory contents. The plugin does not generate database backup files; export settings yourself before uninstalling if needed.

## 4. Post-Installation Configuration

### 4.1 Entry point and tabs

Admin → **Settings > Admin Kit / Admin Kit**. The page has eight tabs: General `general`, Menu `menu`, Cleanup `cleanup`, Performance `performance`, Access `access`, Security `security`, Login `login` and Diagnostics `diagnostics`. The seven settings tabs contain 33 fields; the `menu` tab is an independently rendered menu manager, not a settings section, and is not counted in those 33 fields. Containers and buttons carry semantic IDs (`admin-kit-settings-wrap`, `admin-kit-settings-tabs`, `admin-kit-menu-manager`, `admin-kit-tab-access`, `admin-kit-tab-login`, `admin-kit-tab-diagnostics`, and so on) for automation and troubleshooting.

### 4.2 Defaults written on activation

Defaults come from `includes/admin-kit-default-settings.php`; existing settings are not overwritten (`admin_kit_merge_settings()` recursively merges defaults with current values taking precedence).

| Group | Default fields and values |
|-------|--------------------------|
| `general` | `clean_admin_bar=1`, `clean_dashboard=1`, `remove_wp_logo=1`, `log_level='notice'` |
| `resources` | `disable_emojis=1`, `disable_embed=0`, `disable_heartbeat=0`, `remove_admin_toolbar=0` |
| `performance` | `cache_enabled=1`, `cache_expiration=3600` (60–86400 seconds) |
| `menu` | `remove_dashboard_widgets=1` |
| `permissions` | `restrict_admin_access=0`, `restrict_specific_pages=0`, `restricted_pages=''`, `restrict_features=0` |
| `security` | `hide_wp_version=1`, `disable_xmlrpc=1`, `restrict_rest_api=1`, `two_factor_auth=0` |
| `login` | `login_captcha=0`, `restrict_login_attempts=0`, `max_login_attempts=5`, `lockout_duration=300`, `login_logo_url=''`, `login_background_url=''`, `login_header_url=''`, `login_header_title=''`, `login_footer_content=''`, `login_body_class=''` |
| `diagnostics` | `enable_diagnostics=1`, `auto_run_diagnostics=0`, `show_warnings=1`, `severity_filter='all'` |

> Eight groups and 33 fields in total. Menu customization data is written to `admin_kit_menu_customizer_settings` and has no default; the `user_roles` group has no default keys. Legacy names such as `optimize_database`, `clean_transients`, `simplify_admin_menu` and `security.restrict_admin_access` do not exist.

### 4.3 Save and activation paths

```mermaid
sequenceDiagram
    participant U as Administrator
    participant P as Settings page / AJAX
    participant V as nonce + manage_options
    participant S as Settings_Validation::validate
    participant O as admin_kit_settings
    participant M as Module hooks
    U->>P: Submit settings
    P->>V: Verify _wpnonce (action=admin_kit_ajax_nonce) / capability
    V->>S: Validate and sanitize by field declaration
    S->>O: update_option
    O->>M: Read by admin_kit_get_settings() on the next request
    M->>U: Menu / performance / security behaviour changes
```

- Write paths: the settings page uses `register_setting('admin-kit', 'admin_kit_settings')`; the menu customizer AJAX writes `admin_kit_menu_customizer_settings`. The three handler methods in `includes/ajax/settings-ajax.php` that were never registered were removed, leaving only the `sanitize_settings()` compatibility proxy.
- Read path: `admin_kit_get_settings()` (`includes/admin-kit-core-settings-functions.php`), memoized per request; write paths invalidate the cache automatically.
- Third-party intervention: `apply_filters('admin_kit_update_settings', $settings)`.

### 4.4 Recommended minimal configuration

1. Keep the default `general`/`resources` switches and observe the admin appearance first.
2. Turn on performance options one at a time (emoji/oEmbed/heartbeat and the built-in cache) and verify both the front end and the admin area after each change.
3. Before enabling security options, note that `permissions.restrict_admin_access` and `permissions.restrict_specific_pages` are off by default; test with a secondary account first. `security.restrict_rest_api` makes anonymous REST requests return HTTP 403 (error code `rest_not_logged_in`); enforce 2FA only after users complete TOTP binding.
4. When the login captcha is required, confirm that the GD extension is available. Without GD the captcha is neither displayed nor enforced, and diagnostics only report it.

## 5. Multi-Environment Deployment

| Environment | Installation method | Configuration differences | Verification focus |
|-------------|---------------------|---------------------------|---------------------|
| Local development | Source checkout + `composer install`; symlink or copy the plugin directory into `wp-content/plugins/` | `WP_DEBUG=true`; use the file/memory cache backend; disable enforced 2FA to ease debugging | No plugin exceptions in `admin_kit_init()`; all eight tabs visible; AJAX nonce valid |
| Staging | Same-version Release zip as production | Copy production configuration with sensitive data redacted; enable diagnostics `show_warnings` | Same PHP/WP version as production; `#admin-kit-health-notice` respects severity filters |
| Production (single site) | Release zip uploaded through the admin | Enable only verified switches; `WP_DEBUG=false` | First-screen performance, login flow, REST/captcha behaviour, site-level backup/restore process run by operations tools |
| Production (multisite) | Network activation or per-site activation | `Helpers::is_network_activated()` provides network-activation detection; settings are stored per site | Each site's `admin_kit_settings` is independent; verify roles and menu customization per site; do not assume network-wide unified settings |
| CI | `composer install` + `composer test/phpstan/phpcs` | Uses `phpunit.xml.dist` / `phpstan.neon.dist` / `phpcs.xml.dist` | 2.0.0 gate record is in §6; `Coverage Gate` remains a non-blocking baseline |

> Always use the same package version across environments; configuration differences are managed through WordPress options rather than environment-variable branches in code.

## 6. Verification Methods

| Verification item | Method | Expected result |
|-------------------|--------|-----------------|
| Plugin load | Activate and check the admin menu plus the Settings link in the plugin list | Menu and link appear; no plugin exceptions with `WP_DEBUG` enabled |
| Default configuration | Read the `admin_kit_settings` option | Contains the eight groups / 32 default fields from §4.2; existing values are not overwritten |
| Settings page rendering | Open the settings page and inspect the semantic IDs in the browser | All eight tabs render; `admin-kit-settings-tabs` / `admin-kit-tab-*` exist; styles and scripts load from `assets/` |
| AJAX write | Save the menu customizer settings in the browser | Returns `success:true`; `admin_kit_menu_customizer_settings` is updated |
| Security check | Issue an AJAX request while logged out, and one without `_wpnonce` | Both are rejected; nonce action is `admin_kit_ajax_nonce`, capability is `manage_options`; see [`API接口文档.md`](API接口文档.md) |
| Cache behaviour | Write and read once through each `Cache::set/get/clear` backend | Values match; expired entries are cleaned up; the file cache is JSON stored under `uploads/admin-kit-cache/` |
| Diagnostics checks | Open the Diagnostics tab | Six checks (see user guide §6.5) and the 12-hour report cache are visible |
| Uninstall cleanup | Delete the plugin on a test site, then inspect options/usermeta | `admin_kit_%` keys are removed; cron events, cache directory and log directory contents are cleaned up |

2.0.0 release gates (documented baseline, not re-run during this documentation edit): PHPUnit 109/435, PHPCS 151/0, lint 155/0, JS 6/0; coverage 29.78% is non-blocking.

## 7. Upgrade, Rollback and Uninstall

1. **Upgrade**: have the site backed up by your operations process → deactivate the plugin → overwrite `wp-content/plugins/admin-kit/` → reactivate → verify per §6. Activation never overwrites existing settings.
2. **Rollback**: restore the pre-upgrade plugin directory and site database backup through operations tools; if the settings structure changed, the backed-up `admin_kit_settings` is authoritative. The plugin does not provide database backup/restore.
3. **Uninstall**: delete the plugin in the admin (this triggers `uninstall.php`, which clears `admin_kit_%` options, cron events, `uploads/admin-kit-cache` and log directory contents); export settings yourself first if you need to keep them.
4. For common problems see [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md); unresolved items must be filed in [`tasks.md`](tasks.md).

## 8. Document Version Control

| Document version | Applies to plugin version | Date | Maintainer | Summary |
|------------------|---------------------------|------|------------|---------|
| 1.7 | 2.0.1 | 2026-12-11 | Tanox | Synced to 2.0.1: 33 settings fields (new dashboard widget toggle under General) and the `admin_kit_client_ip` filter for lockout IP resolution (documentation only) |
| 1.6 | 1.11.2 | 2026-12-10 | Tanox | Synced to the 1.11.2 baseline (Admin Kit / admin-kit, 108/431, 147/0, 151/0, Plugin Check 0 findings); documentation-only, no version bump |
| 1.5 | 1.10.7 | 2026-12-09 | Tanox | Version example updated to 1.10.7; added WP-CLI installation and 32-field defaults; corrected GD behaviour, permission keys, cache TTL, uninstall cleanup and verification baseline; removed database backup promises |
| 1.4 | 1.10.0 | 2026-12-07 | Tanox | Settings page updated to six tabs including the Menu manager; semantic ID list extended |
| 1.3 | 1.9.19 | 2026-12-02 | Tanox | Settings page corrected to five tabs (General/Cleanup/Performance/Security/Diagnostics); semantic ID list updated |
| 1.2 | 1.9.18 | 2026-12-01 | Tanox | Corrected the settings page to four tabs (General/Cleanup/Performance/Security) |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | Aligned the CI row with the two non-blocking gates; confirmed the cache directory as `uploads/admin-kit-cache/` |
| 1.0 | 1.9.18 | 2026-11-25 | Tanox | English mirror of `安装部署指南.md`: environment requirements, installation, configuration, multi-environment deployment, verification and upgrade/rollback/uninstall |
