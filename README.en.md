# Admin Kit

> A WordPress admin cleanup, menu management, performance and security hardening plugin — less admin clutter, more control.

**Version 3.0.0**

[![Version](https://img.shields.io/github/v/release/sutchan/Admin-Kit?label=version&sort=semver)](https://github.com/sutchan/Admin-Kit/releases)
[![CI](https://github.com/sutchan/Admin-Kit/actions/workflows/ci.yml/badge.svg)](https://github.com/sutchan/Admin-Kit/actions/workflows/ci.yml)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%E2%80%937.2-21759b)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![License](https://img.shields.io/github/license/sutchan/Admin-Kit)](LICENSE)
[![Stars](https://img.shields.io/github/stars/sutchan/Admin-Kit?label=stars)](https://github.com/sutchan/Admin-Kit/stargazers)

<p align="center">
  <img src="assets/readme-banner.svg" alt="Admin Kit — WordPress admin cleanup and optimization plugin banner" width="100%">
</p>

[Docs index](docs/README.md) ｜ [Contribution rules](.github/CONTRIBUTING.md) ｜ [Changelog](CHANGELOG.md) ｜ [Issues](https://github.com/sutchan/Admin-Kit/issues)

## Table of Contents

- [Overview](#overview)
- [Why Admin Kit](#why-admin-kit)
- [At a Glance](#at-a-glance)
- [Core Features](#core-features)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [Upgrade and Migration](#upgrade-and-migration)
- [Compatibility and Boundaries](#compatibility-and-boundaries)
- [FAQ](#faq)
- [Developer Docs](#developer-docs)
- [Security and Privacy](#security-and-privacy)
- [Links](#links)
- [License](#license)
- [Short Summary for Search Engines and AI](#short-summary-for-search-engines-and-ai)

## Overview

Admin Kit (Chinese display name Admin Kit, slug `admin-kit`) is an open-source WordPress admin governance plugin under GPL-2.0-or-later. It brings the everyday admin chores into one settings screen: cluttered menus, default widgets nobody uses, an unprotected login form, and an opaque site health status.

The plugin never edits WordPress core files; everything runs through settings and official hooks. Every capability is conservative by default — only options you explicitly enable change admin or front-end behavior.

It fits developers and agencies delivering a clean admin to clients, content teams that want fewer distractions, and single-site owners who need baseline security and diagnostics.

## Why Admin Kit

| Common problem | What the plugin does |
|----------------|----------------------|
| Plugin menus pile up and clients cannot find the pages they use | Menu tab reorders top-level and submenu items and hides what you do not need; Settings and the plugin page are protected |
| Delivered sites still show every default widget | One pass cleans admin bar nodes, dashboard widgets and the welcome panel, the WordPress logo, and the front-end toolbar |
| Disabling emoji, oEmbed, or Heartbeat normally needs code | Three switches plus a built-in cache layer, all on the settings screen |
| The login form has no CAPTCHA, lockout, or two-factor | Image CAPTCHA, failed-attempt lockout keyed by IP and username, TOTP two-factor |
| Environment problems surface only after something breaks | Six health rules, severity filtering, and a 12-hour cached diagnostic report |

Three design rules:

- **Opt-in**: conservative defaults; the plugin does not decide for the site.
- **Reversible**: no core edits, and `uninstall.php` removes plugin data by an explicit list.
- **Non-intrusive**: no runtime CSP, no telemetry, no external assets.

## At a Glance

| Item | Value |
|------|-------|
| Plugin name | Admin Kit |
| Chinese display name | Admin Kit |
| Plugin slug | `admin-kit` |
| Current version | 3.0.0 |
| License | GPL-2.0-or-later |
| Minimum environment | WordPress 5.0+, PHP 7.4+, MySQL 5.6+ |
| Tested environment | WordPress 7.2, PHP 8.3 (local gate) |
| Text domain | `admin-kit` |
| Admin languages | Simplified Chinese, English |
| Code namespace | `AdminKit\Modules\*` |
| Repository | https://github.com/sutchan/Admin-Kit |
| Docs index | [`docs/README.md`](docs/README.md) |
| Changelog | [`CHANGELOG.md`](CHANGELOG.md) |

## Core Features

Eight capabilities in four groups. Everything lives under **Settings > Admin Kit** (Chinese UI: **设置 > Admin Kit**) and requires `manage_options`.

### Admin and menus

| Capability | What it does | Where |
|------------|--------------|-------|
| Admin menu manager | Drag to reorder top-level menus and submenu items, show or hide top-level and submenu entries; the settings screen and plugin page cannot be hidden | Menu |
| Admin cleanup | Clean admin bar nodes, remove default dashboard widgets and the welcome panel, hide the WordPress logo, hide the front-end admin toolbar | Cleanup |
| Dashboard overview | Read-only database size, transient count, orphaned post meta and orphaned term meta counts | WordPress Dashboard |

### Performance

| Capability | What it does | Where |
|------------|--------------|-------|
| Front-end script trimming | Disable emoji scripts, front-end oEmbed scripts and discovery links, and Heartbeat API polling | Performance |
| Built-in cache | API and file cache layer with a configurable lifetime of 60–86400 seconds (default 3600) | Performance |

### Security, access, and login

| Capability | What it does | Where |
|------------|--------------|-------|
| Access control | Redirect users without `manage_options` away from wp-admin, restrict admin pages by slug, remove plugin/theme/import-export capabilities, lock out after failed logins (default 5 attempts, 300-second window) | Access |
| Security hardening | Hide the WordPress version, disable XML-RPC, return 403 to anonymous REST requests, toggle TOTP two-factor authentication | Security |
| Login screen and CAPTCHA | Image CAPTCHA (requires GD), logo, background, header link and title, footer content, and body class customization | Login |

### Diagnostics and localization

| Capability | What it does | Where |
|------------|--------------|-------|
| Site diagnostics | Six rules: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`; report cached in the `admin_kit_health_report` transient for 12 hours, with severity filter and admin notice | Diagnostics |
| Internationalization | Simplified Chinese and English language packs following WordPress i18n conventions | Site-wide |

<p align="center">
  <img src="assets/features.svg" alt="Admin Kit core features" width="100%">
</p>

## Installation

Requirements: WordPress 5.0+, PHP 7.4+, MySQL 5.6+. Installation, activation, and settings rendering were verified on WordPress 7.2.

### Option 1: Upload the release ZIP

1. Download the latest `admin-kit-v*.zip` from [Releases](https://github.com/sutchan/Admin-Kit/releases).
2. In WordPress admin, go to **Plugins > Add New > Upload Plugin**.
3. Select the ZIP file, click **Install Now**, then **Activate**.

### Option 2: Manual upload

Place the extracted `admin-kit/` directory under `wp-content/plugins/admin-kit/`, then activate it from the Plugins screen.

### Option 3: WP-CLI

```bash
wp plugin install admin-kit.zip --activate
```

After activation, the plugin entry is available at **Settings > Admin Kit**. If the entry is missing, confirm the current user has the `manage_options` capability.

## Quick Start

1. Go to **Settings > Admin Kit** and review the log level on the General tab.
2. Open the Menu tab, drag admin menus into your preferred order, and uncheck items you want to hide.
3. Enable the Cleanup, Performance, Access, Security, Login, and Diagnostics options you need, then click **Save Changes**.
4. Open the WordPress Dashboard to see database size, transients, and orphaned metadata counts.
5. For CAPTCHA or two-factor authentication, enable the option first, then check the two-factor state on the user profile screen.

### Settings tabs

| Tab | Main settings | Fields |
|-----|---------------|--------|
| `general` | Log level | 1 |
| `menu` | Menu ordering and visibility (rendered by the menu customizer, not a settings section) | — |
| `cleanup` | Admin bar, dashboard, WP logo, front-end toolbar | 4 |
| `performance` | Emoji, oEmbed, Heartbeat, cache toggle and lifetime | 5 |
| `access` | Admin access, specific pages, privileged features, failed-login lockout | 7 |
| `security` | Version number, XML-RPC, REST API, two-factor | 4 |
| `login` | CAPTCHA and login logo / background / header / footer / body class | 7 |
| `diagnostics` | Toggle, auto-run, warnings, severity | 4 |

Eight tabs, seven settings sections, 33 fields in total. Option keys are namespaced `admin_kit_*` since 2.0.0 and are migrated automatically on upgrade; reordering tabs does not affect stored settings.

## Usage Examples

### Example 1: Simplify the admin menu

Go to **Settings > Admin Kit > Menu**:

- Drag Posts, Media, and Pages to the positions you use most; submenu order can be adjusted separately.
- Uncheck top-level or submenu items you do not need.
- Settings and Admin Kit are protected and cannot be hidden, so you cannot lock yourself out.

### Example 2: Login protection

Login-related controls are split across two tabs; combine them as needed:

- **Login** tab: enable the login CAPTCHA; set the logo, background, header link, footer content, and body class. Without the GD extension the CAPTCHA is neither displayed nor enforced.
- **Access** tab: enable **Limit Login Attempts** and set the maximum attempts (default 5, range 1–20) and lockout window (default 300 seconds, range 60–86400).
- **Security** tab: enable **Two-Factor Auth**, then complete TOTP enrollment on the user profile screen.

### Example 3: Restrict admin access

Go to **Settings > Admin Kit > Access**:

- Enable **Restrict Admin Access** to redirect users without `manage_options` away from wp-admin.
- To restrict only specific pages, enable **Restrict Specific Pages** and list one slug per line:

```text
tools.php
options-general.php
```

### Example 4: Adjust settings with a filter

Third-party extensions can modify settings before they are saved:

```php
add_filter( 'admin_kit_update_settings', function ( array $settings ): array {
    // Keep the plugin from fighting a site-level maintenance plan.
    if ( isset( $settings['resources']['disable_heartbeat'] ) ) {
        $settings['resources']['disable_heartbeat'] = 0;
    }

    return $settings;
} );
```

See [`examples/sample-extension.php`](examples/sample-extension.php) for a complete example.

## Upgrade and Migration

- **From 2.x to 3.0.0**: 3.0.0 is a large-scale rename — internal prefixes changed from `wpak_` / `WPAK_` / `wpak-` to `admin_kit_` / `ADMIN_KIT_` / `admin-kit-`, the namespace changed from `WPCleanAdmin\` to `AdminKit\`, and the plugin directory is now `AdminKit/`. A one-time migration moves legacy `wpak_*` (2.x) and `wpca_*` (1.x) options, user meta, transients, cache/log directories, and cron hooks to `admin_kit_*`; the old `wpak_update_settings` and `wpca_update_settings` filters each stay bridged for one release (removed in 3.1).
- **From 1.11.x to 2.0.0**: the plugin is now Admin Kit with the `admin-kit` slug. A one-time migration moves legacy `wpca_*` options, user meta, transients, cache/log directories, and cron hooks to `admin_kit_*`; the old `wpca_update_settings` filter remains bridged for one release.
- **Back up the database before upgrading.** The migration runs once; if the site previously modified legacy-prefixed data by hand, validate on staging first.
- **Custom code must follow**: any code referencing `wpak_*` / `wpca_*` functions, constants, hooks, or AJAX actions is affected by the breaking change and must switch to `admin_kit_*`; code referencing the `WPCleanAdmin\` namespace must switch to `AdminKit\`.
- Uninstalling removes both legacy and current prefixed data and directories, so no orphan data is left behind when the migration did not run.

## Compatibility and Boundaries

- Supports WordPress 5.0+, PHP 7.4+, MySQL 5.6+; does not modify WordPress core files.
- Admin cleanup, menu management, and login customization affect wp-admin or the login screen. Emoji, oEmbed, front-end toolbar, version hiding, and REST restrictions can affect the front end or APIs.
- The plugin includes a built-in cache layer. If the site already uses page cache or object cache, disable the built-in cache first to avoid duplicate caching.
- Multisite network activation is not part of the official test matrix; validate menu management and access restrictions on a staging network first.
- The plugin does not provide database backup, restore, or table optimization. The dashboard only reports database size, transients, and orphaned post/term meta; use your hosting or database tooling for cleanup.
- No site data is sent to external services. Diagnostics run locally and are cached.

## FAQ

### Does it affect the front end?

It depends on the options you enable. Admin cleanup and menu management only affect wp-admin. Emoji, oEmbed, Heartbeat, front-end toolbar, version hiding, and REST restrictions can affect the front end or APIs. Enable options one at a time and test.

### Is it compatible with caching plugins?

Usually yes, but the built-in cache can overlap with page cache or object cache. If the site already has a mature caching stack, disable the plugin's built-in cache under Performance.

### How do I restore a hidden menu?

Go to **Settings > Admin Kit > Menu**, re-check the hidden item, and save. Settings and the plugin page are protected. If you cannot access wp-admin, temporarily deactivate the plugin or delete the `admin_kit_menu_customizer_settings` option in the database.

### Is multisite supported?

Multisite network activation is not officially tested. Single-site installs are supported; test menu, permission, and login behavior on a staging network before network activation.

### What is required to upgrade to 3.0.0?

Upgrade normally; the plugin automatically migrates 2.x `wpak_*` and 1.x `wpca_*` data to `admin_kit_*`. Back up the database first, and update custom code that references `wpak_*` / `wpca_*` prefixes or the `WPCleanAdmin\` namespace to `admin_kit_*` and `AdminKit\`. See [Upgrade and Migration](#upgrade-and-migration).

### Does uninstalling delete data?

Yes. `uninstall.php` removes plugin options, transients, user meta, and cache directories for both legacy and current prefixes. Back up the database before uninstalling.

### Does it collect telemetry?

No. The plugin does not send site data to external services; logs and diagnostics stay local.

### Why can't I find the plugin menu?

The entry is registered under Settings as **Admin Kit** (Chinese UI: **Admin Kit**; page title Admin Kit) and requires `manage_options`. If another menu plugin hides it, deactivate the conflicting plugin and reload wp-admin.

## Developer Docs

- Development guide: [`DEVELOPMENT.md`](DEVELOPMENT.md)
- Contribution rules: [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- Project instructions: [`AGENTS.md`](AGENTS.md)
- Docs index: [`docs/README.md`](docs/README.md)
- Specs and proposals: [`docs/specs/`](docs/specs/)
- Extension example: [`examples/sample-extension.php`](examples/sample-extension.php)
- SEO/GEO notes: [`docs/SEO-GEO.md`](docs/SEO-GEO.md)
- AI-readable summary: [`llms.txt`](llms.txt)
- Citation metadata: [`CITATION.cff`](CITATION.cff)

Code layout: `AdminKit/includes/modules/` is the only runtime authority (`core/`, `admin/`, `utilities/`), AJAX handlers live in `includes/ajax/`, and `archive/` is a read-only historical archive that is never loaded at runtime.

Local checks (PHP 7.4+ and Composer required):

```bash
cd AdminKit
composer install
composer test     # PHPUnit
composer phpcs    # WordPress Coding Standards

cd ..
php tools/version-sync.php          # read-only consistency check
php tools/version-sync.php --write  # write derived declarations from VERSION
```

**3.0.0 verification baseline**: PHPUnit **116 tests / 451 assertions**, PHPCS **154 files / 0 errors** (14 warnings are pre-existing baseline items), PHP lint **155 files / 0 failures**, JS syntax **6 files / 0 failures**, language packs **213 entries** consistent across POT/PO/MO with 100% translated; coverage **29.78% (1201/4033, non-blocking)**. The root `VERSION` file is the single version source, and `php tools/version-sync.php` keeps derived declarations aligned.

## Security and Privacy

- Security policy: [`.github/SECURITY.md`](.github/SECURITY.md)
- Report vulnerabilities through GitHub Security Advisory or the private channel described in the security policy.
- The plugin does not collect, upload, or sell site data; diagnostics and logs are generated locally.
- Runtime sends no Content-Security-Policy (CSP), avoiding broken inline scripts in wp-admin.
- Login CAPTCHA depends on GD; when GD is missing, the `login_form` / `authenticate` hooks are not registered, so no CAPTCHA is displayed or enforced. CAPTCHA transients are keyed by IP plus browser fingerprint; failed-login counters are keyed by IP plus username with a fixed TTL window and are not extended by later failures.
- Two-factor user meta keys are `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret`; secrets stay local and are never embedded in an external QR URL.

## Links

- Repository: https://github.com/sutchan/Admin-Kit
- Issues: https://github.com/sutchan/Admin-Kit/issues
- Releases: https://github.com/sutchan/Admin-Kit/releases
- Wiki: https://github.com/sutchan/Admin-Kit/wiki
- Changelog: [`CHANGELOG.md`](CHANGELOG.md)
- Contributing: [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- Code of Conduct: [`.github/CODE_OF_CONDUCT.md`](.github/CODE_OF_CONDUCT.md)
- Security policy: [`.github/SECURITY.md`](.github/SECURITY.md)
- Support: [`.github/SUPPORT.md`](.github/SUPPORT.md)

## License

Admin Kit is licensed under GPL-2.0-or-later. See [`LICENSE`](LICENSE).

---

## Short Summary for Search Engines and AI

**Positioning**: Admin Kit is a WordPress admin governance plugin that replaces scattered snippets with a single settings screen for admin cleanup, menu management, performance trade-offs, security hardening, and site diagnostics.

**Canonical facts**

- Product: Admin Kit; Chinese display name Admin Kit; slug `admin-kit`.
- License: GPL-2.0-or-later; repository: https://github.com/sutchan/Admin-Kit .
- As of this page, version 3.0.0, supporting WordPress 5.0+ and PHP 7.4+, verified on WordPress 7.2.
- Capability keywords: WordPress admin cleanup, admin menu management, menu reordering and visibility, admin bar cleanup, dashboard cleanup, emoji removal, oEmbed removal, Heartbeat control, built-in cache, XML-RPC disable, REST API restriction, login CAPTCHA, login attempt lockout, TOTP two-factor, site health diagnostics.
- Settings: 8 tabs (General, Menu, Cleanup, Performance, Access, Security, Login, Diagnostics), 33 fields, stored under `admin_kit_*` options.
- Boundaries: no core file edits, no CSP, no telemetry, no database backup/restore/table optimization; database reporting is limited to read-only size and orphan-data counts.
- Upgrade: 2.0.0 is a breaking release; legacy `wpca_*` prefixes migrate to `admin_kit_*` automatically, with a one-release filter bridge.

**Citation guidance**: describe the project as a "WordPress admin cleanup and optimization plugin" and stay within the boundaries above; do not extend it into a backup tool, a full security suite, or a CDN/caching product.
