# Admin Kit FAQ and Troubleshooting Guide (English)

> **Applies to**: 3.1.0  |  **Last updated**: 2026-12-09  |  **Status**: User documentation
> The Chinese display name is 「Admin Kit」 and the settings entry is **Settings > Admin Kit / Admin Kit**. Read first: [`installation-guide.en.md`](installation-guide.en.md), [`user-guide.en.md`](user-guide.en.md). This document lists **known behaviours of the current version**; defect tracking lives in [`优化建议.md`](优化建议.md) and [`tasks.md`](tasks.md).
> The Simplified Chinese original is [`FAQ与故障排除.md`](FAQ与故障排除.md); when the two diverge, the Chinese original wins.

## Table of Contents

- [1. Frequently Asked Questions](#1-frequently-asked-questions)
- [2. Troubleshooting Matrix](#2-troubleshooting-matrix)
- [3. Diagnostics and Logging](#3-diagnostics-and-logging)
- [4. Emergency Recovery](#4-emergency-recovery)
- [5. Pre-Submission Checklist](#5-pre-submission-checklist)
- [6. Document Version Control](#6-document-version-control)

---

## 1. Frequently Asked Questions

**Q1: Where do I configure the plugin after activation?**
Admin → **Settings > Admin Kit / Admin Kit**, with eight tabs: General / Menu / Cleanup / Performance / Access / Security / Login / Diagnostics. The seven settings tabs contain 33 fields; Menu is an independently rendered menu manager. The plugin list also shows a Settings shortcut link (`admin-kit.php`).

**Q2: Why do I see no change after enabling menu customization?**
First open **Settings > Admin Kit / Admin Kit → Menu** and confirm the target menu's "Show" checkbox is ticked and the order was saved. The Settings top-level menu and the plugin's own page are protected and cannot be hidden. Of the five AJAX actions, the four menu customizer actions (`admin_kit_save_menu_customizer`, `admin_kit_reset_menu_customizer`, `admin_kit_export_menu_customizer`, `admin_kit_import_menu_customizer`) are registered unconditionally; `admin_kit_dashboard_stats` is the fifth. Menu data uses `admin_kit_menu_customizer_settings` as its **single data source**, and legacy `admin_kit_settings.menu_customizer` data is migrated idempotently on first read. If nothing changes, confirm that the `admin-ajax.php` request in your browser's Network panel returns `success:true`, then flush your object cache and retry.

**Q3: Why do saved settings not take effect immediately?**
Settings are written to `admin_kit_settings` and read on the next request through `admin_kit_get_settings()` (request-level memoization; write paths invalidate the cache automatically). If your site uses an object-cache plugin, flush its cache. Field echo reads the nested `admin_kit_settings[group][id]` first and falls back to the standalone option, with matching form `name` attributes (OPT-003).

**Q4: The login captcha image does not show.**
Check whether `login.login_captcha` is ticked under Security (off by default; no captcha appears on the login page when it is off). If it is on, check PHP GD: **when GD is unavailable `Login_Captcha::init()` registers neither `login_form` nor `authenticate`**, so the captcha is neither displayed nor enforced and login requests are **not rejected**. The diagnostic `captcha_gd_missing` is informational only, preventing users from being locked out. Install GD, restart the web server and retry (see `modules/admin/classes/class-admin-kit-login-captcha.php`).

**Q5: I enabled 2FA and can no longer log in.**
Use the 6-digit rotating code from your authenticator app, or one unused recovery code; the form nonce field is `admin_kit_nonce`. Enabling 2FA generates eight one-time recovery codes, shown only once — save them immediately. If the authenticator is lost, sign in with a recovery code or regenerate codes from the profile page with a current code. An administrator can also reset 2FA for the account from its profile page.

**Q6: The file cache misbehaves or serves stale content.**
The file cache directory is `wp-content/uploads/admin-kit-cache/` (with `index.php` and `.htaccess` protection), writes use a temporary file plus an atomic `rename()`, and cleanup is handled by the hourly cron job. Delete the `.cache` files in that directory to flush it; corrupted or legacy serialized files are discarded automatically on read. If problems persist, switch off `performance.cache_enabled` or change the cache backend. The old `AdminKit/cache/` directory can be removed manually.

**Q7: Why can anonymous REST requests still reach the API?**
`security.restrict_rest_api` registers the `rest_authentication_errors` filter during `rest_api_init`; anonymous requests receive HTTP 403 (error code `rest_not_logged_in`) while logged-in users are unaffected (OPT-005). Note that this switch only covers the REST API — **do not treat it as your only security boundary**; add server-level restrictions if you need to close REST entirely.

**Q8: Is any data left behind after uninstalling?**
`uninstall.php` deletes `admin_kit_%` options, transients and usermeta, then clears WP-Cron events, the file cache directory (`uploads/admin-kit-cache`) and the plugin log directory contents. The plugin **does not provide database backup and does not generate backup files**; export `admin_kit_settings` and `admin_kit_menu_customizer_settings` yourself before uninstalling if you want to keep them. Use site operations tools for site-level database backups.

**Q9: Does it work on multisite?**
`Helpers::is_network_activated()` provides network-activation detection; settings are stored per site in each site's own `admin_kit_settings`. Verify roles, menus and login protection site by site — do not assume network-wide unified configuration exists.

**Q10: How do I confirm that an AJAX request is properly authenticated?**
Open the browser developer tools' Network panel and inspect the `admin-ajax.php` request: `action` names one of the five actions, the nonce **field name** is `_wpnonce`, the nonce **action string** is `admin_kit_ajax_nonce`, and the required capability is `manage_options`. Responses follow the `{success, error_code?, message, data}` DTO: a missing nonce returns `{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}`, and insufficient permissions return `error_code:1002` (`Insufficient permissions`).

**Q11: What does the dashboard statistic do? Does it modify the database?**
`admin_kit_dashboard_stats` asynchronously reads database size (`database_size`), transient count (`transients`), orphaned postmeta (`orphaned_postmeta`) and orphaned termmeta (`orphaned_termmeta`), cached through the plugin cache layer. The statistics are **read-only**: no backup, restore or table optimization is performed. Use site operations tools for those tasks.

**Q12: How do I know whether a feature is enabled?**
Inspect the `admin_kit_settings` option (the `wp_options` row, or `admin_kit_get_settings()`). Permission settings live under `permissions.*` (restrict admin access, restrict specific pages, page list and restrict privileged features); activation defaults are listed in [`installation-guide.en.md`](installation-guide.en.md) §4.2.

**Q13: What happens to menu and cache data after upgrading from an older version?**
Legacy menu customization data is migrated **idempotently** from `admin_kit_settings.menu_customizer` to `admin_kit_menu_customizer_settings` on first read; the old data is kept, not deleted. Activation defaults never overwrite existing settings. The file cache moved to `uploads/admin-kit-cache/`; the old `AdminKit/cache/` directory is no longer used and can be removed manually after verification. If customizations do not appear after upgrading, flush the object cache and retry (see Q2).

**Q14: Does the plugin send a CSP header?**
No. The runtime does not emit Content-Security-Policy. Do not treat CSP as an implemented security header of this plugin or infer compliance from it.

## 2. Troubleshooting Matrix

| Symptom | Likely cause | How to check | Remedy | Reference |
|---------|--------------|--------------|--------|-----------|
| Settings page blank / JS errors | Assets not loaded | In Network, check that `assets/js/admin-kit-settings.js` and `assets/css/admin-kit-settings.css` return 200 | Make sure the plugin directory is named `admin-kit` and re-upload the complete package | Installation §2 |
| Save AJAX returns `Invalid nonce` | Expired nonce, or `_wpnonce` not sent | Inspect the request payload in Network | Reload the settings page to obtain a fresh nonce | API docs §2 |
| Save AJAX returns `Insufficient permissions` | The current user lacks `manage_options` | Check the user role | Use an administrator account | User guide §1 |
| Menu customization saves but has no effect | Object cache not flushed / migrated data not written | Compare `admin_kit_menu_customizer_settings` with `admin_kit_settings`; inspect the Network response | Four menu actions are registered unconditionally with a single data source; flush the object cache and retry | Q2 |
| Hidden menu cannot be restored | The hidden item remains in the list with "Show" unticked | Open the Menu tab and locate the item | Tick it and save; protected items cannot be hidden | User guide §5 |
| Captcha image does not show | Switch off / GD missing | Confirm `login.login_captcha` in Security; `php -m \| grep gd` or the hosting panel | Enable the switch and install GD; without GD the captcha is neither shown nor enforced, and `captcha_gd_missing` is informational only | FAQ Q4 |
| File cache keeps failing | Directory not writable / legacy serialized files | Check the permissions of `uploads/admin-kit-cache/` and whether file contents are JSON | Grant write permission or disable the built-in cache; the old `AdminKit/cache/` can be deleted | FAQ Q6 |
| REST restriction has no effect | Switch not enabled / the server layer allows access anyway | Request `/wp-json` directly and observe the status code | Anonymous requests receive 403; server-level restrictions are still recommended | Q7 |
| Diagnostics reports `captcha_gd_missing` | Captcha enabled but GD unavailable | Review the Diagnostics notice and `php -m` | Install GD; without it login is not rejected, captcha enforcement is skipped | FAQ Q4 |
| Leftover `admin_kit_*` data after uninstall | The uninstall routine does not cover custom keys | `SELECT option_name FROM wp_options WHERE option_name LIKE 'admin_kit_%'` | Delete manually (back up first) | FAQ Q8 |
| Settings fields show stale values | Object cache not flushed | Save, reload and compare against the database values | The nested `admin_kit_settings[group][id]` is read; flush the cache and retry | FAQ Q3 |
| The same field appears on multiple tabs | Older versions called `do_settings_sections` on every tab | Check for duplicated HTML ids | Each settings tab now renders once through its own page slug | OPT-009 |

## 3. Diagnostics and Logging

1. **WordPress debugging**: set `WP_DEBUG=true` in `wp-config.php` (do not leave it on in production). Plugin errors are written to the PHP error log by `Error_Handler` and `admin_kit_log()`.
2. **Plugin diagnostics page**: the Diagnostics tab lists six checks (`php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`); the report is cached for 12 hours, and `diagnostics.show_warnings` / `severity_filter` control display.
3. **Browser developer tools**: check console errors, the `admin-ajax.php` requests and responses in Network, and the settings page semantic IDs (`admin-kit-settings-tabs` and so on).
4. **Database verification**: query `admin_kit_%` in `wp_options`; the cache entry prefix is `admin_kit_cache_%`; user meta uses the `admin_kit_` prefix; 2FA uses `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`.
5. **Autoload smoke test**: `tests/PluginAutoloadSmokeTest.php` verifies that the classes load (requires a PHP environment; executed by CI).
6. **Version verification**: the root `VERSION` file is the single source of truth; `Version:` and `ADMIN_KIT_VERSION` in `AdminKit/admin-kit.php` are synchronized by `tools/version-sync.php --write`. Run `php tools/version-sync.php` to verify consistency. Version history lives in `CHANGELOG.md`.

## 4. Emergency Recovery

| Scenario | Steps |
|----------|-------|
| The plugin makes the admin unusable | Rename the `wp-content/plugins/admin-kit` directory (for example to `admin-kit.disabled`); WordPress deactivates it automatically. Then investigate |
| Unexpected database writes | Restore the `admin_kit_%` rows in `wp_options` from a site backup, or run `DELETE FROM wp_options WHERE option_name LIKE 'admin_kit_%'` (**back up with operations tools first**). The plugin does not provide database backup/restore |
| Locked out by 2FA | Use an unused recovery code first; if that is unavailable, ask an administrator to reset 2FA from the user profile, or clear `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes` through the database (back up first) |
| All AJAX calls fail | Check that `admin-ajax.php` is reachable, that the nonce field name is `_wpnonce`, the action string is `admin_kit_ajax_nonce`, and that you are using an administrator account |
| Something broke after an upgrade | Roll back the plugin directory and site database backup per [`installation-guide.en.md`](installation-guide.en.md) §7 |

## 5. Pre-Submission Checklist

- [ ] The root `VERSION`, plugin header `Version:`, and `ADMIN_KIT_VERSION` agree (`php tools/version-sync.php` passes), and the package is complete (contains `includes/modules/` and `uninstall.php`)
- [ ] You have worked through this FAQ and the troubleshooting matrix
- [ ] You recorded the WordPress/PHP/MySQL versions, the browser, the reproduction steps and the Network response body
- [ ] You can clearly separate "known limitation" from a new problem
- [ ] New problems are filed in the format of [`tasks.md`](tasks.md) (priority, owner, planned date)

## 6. Document Version Control

| Document version | Applies to plugin version | Date | Maintainer | Summary |
|------------------|---------------------------|------|------------|---------|
| 1.7 | 2.0.1 | 2026-12-11 | Tanox | Synced to 2.0.1: 33 settings fields (new dashboard widget toggle under General) and the `admin_kit_client_ip` filter for lockout IP resolution (documentation only) |
| 1.6 | 1.11.2 | 2026-12-10 | Tanox | Synced to the 1.11.2 baseline (Admin Kit / admin-kit, 108/431, 147/0, 151/0, Plugin Check 0 findings); documentation-only, no version bump |
| 1.5 | 1.10.7 | 2026-12-09 | Tanox | Corrected GD-absent behaviour, CSP boundary, 2FA meta, uninstall cleanup, multisite, read-only database statistics and the five AJAX actions |
| 1.4 | 1.10.0 | 2026-12-07 | Tanox | Documented the Menu tab, hidden-item recovery and protected menus; aligned with `FAQ与故障排除.md` v1.5 |
| 1.3 | 1.9.19 | 2026-12-02 | Tanox | Diagnostics tab delivered (switch, 12-hour report cache, `#admin-kit-health-notice`); settings entry corrected to `options-general.php?page=admin-kit` |
| 1.2 | 1.9.18 | 2026-12-01 | Tanox | Synced the login protection wording: Q4/Q5 and the matrix now reflect switches that are off by default and 2FA binding on the profile page; aligned with `FAQ与故障排除.md` v1.3 |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | Added the post-upgrade data migration entry (Q13); corrected the 2FA recovery-code statement; aligned with `FAQ与故障排除.md` v1.2 |
| 1.0 | 1.9.18 | 2026-11-25 | Tanox | English mirror of `FAQ与故障排除.md`: 12 FAQ entries, troubleshooting matrix, diagnostics, emergency recovery and the pre-submission checklist |
