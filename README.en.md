# WP Clean Admin

> A WordPress admin cleanup, menu management, performance and security hardening plugin — less admin clutter, more control.

**Version 1.11.0**

[![Version](https://img.shields.io/github/v/release/sutchan/WP-Clean-Admin?label=version&sort=semver)](https://github.com/sutchan/WP-Clean-Admin/releases)
[![License](https://img.shields.io/github/license/sutchan/WP-Clean-Admin)](LICENSE)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-21759b)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![CI](https://github.com/sutchan/WP-Clean-Admin/actions/workflows/ci.yml/badge.svg)](https://github.com/sutchan/WP-Clean-Admin/actions/workflows/ci.yml)

<p align="center">
  <img src="assets/readme-banner.svg" alt="WP Clean Admin — WordPress admin cleanup and optimization plugin banner" width="100%">
</p>

Development rules: [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md) · Documentation index: [`docs/README.md`](docs/README.md) · Changelog: [`CHANGELOG.md`](CHANGELOG.md).

## Table of Contents

- [Overview](#overview)
- [At a Glance](#at-a-glance)
- [Core Features](#core-features)
- [Installation](#installation)
- [Quick Start](#quick-start)
- [Usage Examples](#usage-examples)
- [Compatibility and Boundaries](#compatibility-and-boundaries)
- [FAQ](#faq)
- [Developer Docs](#developer-docs)
- [Security and Privacy](#security-and-privacy)
- [Links](#links)
- [License](#license)
- [Prototype and Design System](#prototype-and-design-system)
- [Changelog](#changelog)

## Overview

WP Clean Admin is an open-source WordPress admin management plugin. It reduces admin menu clutter, removes unused dashboard widgets, adds login protection, and makes site health status easier to inspect. It is built for content creators, site owners, designers, and developers who want a cleaner WordPress admin without editing core files.

The plugin is opt-in by design: every behavior change is controlled by an explicit setting, and settings are stored in WordPress options. When the plugin is deleted, `uninstall.php` removes the plugin's options, transients, user meta, and cache directories.

## At a Glance

| Item | Value |
|------|-------|
| Plugin name | WP Clean Admin |
| Plugin slug | `wp-clean-admin` |
| Current version | 1.11.0 |
| License | GPL-2.0-or-later |
| Minimum environment | WordPress 5.0+, PHP 7.4+, MySQL 5.6+ |
| Text domain | `wp-clean-admin` |
| Admin languages | Simplified Chinese, English |
| Code namespace | `WPCleanAdmin\Modules\*` |
| Repository | https://github.com/sutchan/WP-Clean-Admin |
| Docs index | [`docs/README.md`](docs/README.md) |
| Changelog | [`CHANGELOG.md`](CHANGELOG.md) |

## Core Features

| Capability | What it does | Where |
|------------|--------------|-------|
| Admin menu manager | Drag to reorder top-level menus, move items up/down, show or hide top-level and submenu items; Settings and the plugin page are protected from being hidden | Settings > Clean Admin > Menu |
| Admin cleanup | Clean admin bar nodes, remove default dashboard widgets and the welcome panel, hide the WordPress logo, hide the front-end admin toolbar | Settings > Clean Admin > Cleanup |
| Performance options | Disable WordPress emoji scripts, front-end oEmbed scripts and discovery links, and Heartbeat API polling; built-in API/file cache layer with configurable lifetime | Settings > Clean Admin > Performance |
| Security hardening | Hide WordPress version, disable XML-RPC, restrict anonymous REST API requests, restrict admin access by capability, restrict specific admin pages | Settings > Clean Admin > Security |
| Login protection | Login CAPTCHA, failed-attempt lockout, TOTP two-factor authentication, login logo/background/footer/title/body class customization | Settings > Clean Admin > Security |
| Site diagnostics | Six health rules: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`; report cached in the `wpca_health_report` transient for 12 hours, with severity filter and admin notices | Settings > Clean Admin > Diagnostics |
| Dashboard overview | Read-only database size, transient count, orphaned post meta and orphaned term meta counts | WordPress Dashboard |
| Internationalization | Simplified Chinese and English language packs, following WordPress i18n conventions | Site-wide |

<p align="center">
  <img src="assets/features.svg" alt="WP Clean Admin core features" width="100%">
</p>

## Installation

### Option 1: Upload the release ZIP

1. Download the latest `wp-clean-admin-v*.zip` from [Releases](https://github.com/sutchan/WP-Clean-Admin/releases).
2. In WordPress admin, go to **Plugins > Add New > Upload Plugin**.
3. Select the ZIP file, click **Install Now**, then **Activate**.

### Option 2: Manual upload

Place the extracted `wp-clean-admin/` directory under:

```text
wp-content/plugins/wp-clean-admin/
```

Then activate it from the Plugins screen.

### Option 3: WP-CLI

```bash
wp plugin install wp-clean-admin.zip --activate
```

After activation, the plugin entry is available at **Settings > Clean Admin** (Chinese UI: **设置 > 后台优化**). If the entry is missing, confirm the current user has the `manage_options` capability.

## Quick Start

1. Go to **Settings > Clean Admin** and review the General tab.
2. Open the Menu tab, drag admin menus into your preferred order, and uncheck items you want to hide.
3. Enable the Cleanup, Performance, Access, Security, Login, and Diagnostics options you need, then click **Save Changes**.
4. Open the WordPress Dashboard to see database size, transients, and orphaned metadata counts.

The settings screen has 8 tabs: `general`, `menu`, `cleanup`, `performance`, `access`, `security`, `login`, and `diagnostics`. Seven of them (`general`, `cleanup`, `performance`, `access`, `security`, `login`, `diagnostics`) are settings sections; Menu is rendered independently by the menu customizer. There are 32 settings fields in total. The tab layout changed but option keys did not, so existing settings are preserved.

## Usage Examples

### Example 1: Simplify the admin menu

Go to **Settings > Clean Admin > Menu**:

- Drag Posts, Media, and Pages to positions you use most.
- Uncheck top-level or submenu items you do not need.
- Settings and WP Clean Admin are protected and cannot be hidden, so you cannot lock yourself out of the settings screen.

### Example 2: Restrict admin access

Go to **Settings > Clean Admin > Security**:

- Enable **Restrict Admin Access** to redirect users without `manage_options` away from wp-admin.
- To restrict only specific pages, enable **Restrict Specific Pages** and list one slug per line:

```text
tools.php
options-general.php
```

### Example 3: Adjust settings with a filter

Third-party extensions can modify settings before they are saved:

```php
add_filter( 'wpca_update_settings', function ( array $settings ): array {
    // Keep the plugin from fighting a site-level maintenance plan.
    if ( isset( $settings['resources']['disable_heartbeat'] ) ) {
        $settings['resources']['disable_heartbeat'] = 0;
    }

    return $settings;
} );
```

See [`examples/sample-extension.php`](examples/sample-extension.php) for a complete example.

## Compatibility and Boundaries

- Supports WordPress 5.0+, PHP 7.4+, MySQL 5.6+; does not modify WordPress core files.
- Admin cleanup, menu management, and login customization affect wp-admin or the login screen. Emoji, oEmbed, front-end toolbar, version hiding, and REST restrictions can affect the front end or APIs.
- The plugin includes a built-in cache layer. If the site already uses page cache or object cache, disable the built-in cache first to avoid duplicate caching.
- Multisite network activation is not part of the official test matrix; validate menu management and access restrictions on a staging network first.
- The plugin does not provide database backup, restore, or table optimization. The dashboard only provides read-only statistics for database size, transients, and orphaned post/term meta; use your hosting or database tooling for cleanup.
- No site data is sent to external services. Diagnostics run locally and are cached.

## FAQ

### Does it affect the front end?

It depends on the options you enable. Admin cleanup and menu management only affect wp-admin. Emoji, oEmbed, Heartbeat, front-end toolbar, version hiding, and REST restrictions can affect the front end or APIs. Enable options one at a time and test.

### Is it compatible with caching plugins?

Usually yes, but the built-in cache can overlap with page cache or object cache. If the site already has a mature caching stack, disable the plugin's built-in cache under Performance.

### How do I restore a hidden menu?

Go to **Settings > Clean Admin > Menu**, re-check the hidden item, and save. Settings and the plugin page are protected. If you cannot access wp-admin, temporarily deactivate the plugin or delete the `wpca_menu_customizer_settings` option in the database.

### Is multisite supported?

Multisite network activation is not officially tested. Single-site installs are supported; test menu, permission, and login behavior on a staging network before network activation.

### Does uninstalling delete data?

Yes. `uninstall.php` removes plugin options, transients, user meta, and cache directories. Back up the database before uninstalling.

### Does it collect telemetry?

No. The plugin does not send site data to external services; logs and diagnostics stay local.

### Why can't I find the plugin menu?

The entry is registered under Settings as **Clean Admin** (Chinese UI: **后台优化**; page title **WP Clean Admin**) and requires `manage_options`. If another menu plugin hides it, deactivate the conflicting plugin and reload wp-admin.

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

**1.10.7 verification baseline (release record)**: PHPUnit **96 tests / 404 assertions**, PHPCS **140 files / 0 violations**, PHP lint **144 files / 0 failures**, JS syntax **7 files / 0 failures**; coverage **22.79% (non-blocking)**. The version-sync check path has been corrected to `.github/CONTRIBUTING.md` and should pass read-only validation after the fix.

## Security and Privacy

- Security policy: [`.github/SECURITY.md`](.github/SECURITY.md)
- Report vulnerabilities through GitHub Security Advisory or the private channel described in the security policy.
- The plugin does not collect, upload, or sell site data; diagnostics and logs are generated locally.
- Runtime sends no Content-Security-Policy (CSP), avoiding broken inline scripts in wp-admin.
- Login CAPTCHA depends on GD; when GD is missing, the `login_form` / `authenticate` hooks are not registered, so no CAPTCHA is displayed or enforced. CAPTCHA transients are keyed by IP plus browser fingerprint; failed-login counters are keyed by IP plus username with a fixed TTL window and are not extended by later failures.
- Two-factor user meta keys are `wpca_two_factor_enabled` / `wpca_two_factor_secret`.

## Links

- Repository: https://github.com/sutchan/WP-Clean-Admin
- Issues: https://github.com/sutchan/WP-Clean-Admin/issues
- Releases: https://github.com/sutchan/WP-Clean-Admin/releases
- Wiki: https://github.com/sutchan/WP-Clean-Admin/wiki
- Changelog: [`CHANGELOG.md`](CHANGELOG.md)
- Contributing: [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- Code of Conduct: [`.github/CODE_OF_CONDUCT.md`](.github/CODE_OF_CONDUCT.md)
- Security policy: [`.github/SECURITY.md`](.github/SECURITY.md)
- Support: [`.github/SUPPORT.md`](.github/SUPPORT.md)

## License

WP Clean Admin is licensed under GPL-2.0-or-later. See [`LICENSE`](LICENSE).

## Prototype and Design System

This project ships a high-fidelity interactive prototype and design specs for design review and acceptance:

- **Prototype** (`prototype/`): four flat static files — `index.html` (single entry, shadcn style with static mock data), `app.js` (interaction demo), `wpca-admin.css` (WP admin shell), and `wpca-components.css` (components and design tokens). Pure frontend: no PHP, no build step. Open `prototype/index.html` in a browser.
- **Design system** (`prototype/wpca-components.css`): the single source of shadcn/ui-style tokens covering color, typography, spacing, radius, shadow, motion, component library, and responsive rules. The plugin's `wpcleanadmin/assets/css/wpca-admin.css` reuses the same token classes.
- **Contribution rules**: [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md) ｜ **Docs index**: [`docs/README.md`](docs/README.md) ｜ **Docs index (EN)**: [`docs/README.en.md`](docs/README.en.md)
- **Specs and proposals**: [`docs/specs/`](docs/specs/) — feature specs, change proposals and archive merged into docs

## Changelog

See [`CHANGELOG.md`](CHANGELOG.md) for version history.

---

## Short Summary for Search Engines and AI

WP Clean Admin (`wp-clean-admin`) is an open-source GPL-2.0-or-later WordPress admin cleanup and optimization plugin, version 1.11.0, supporting WordPress 5.0+ and PHP 7.4+. Core capabilities include admin menu drag-and-drop reordering and visibility controls, admin bar and dashboard cleanup, emoji/oEmbed/Heartbeat performance options, XML-RPC and REST API restrictions, login CAPTCHA and TOTP two-factor authentication, six site health diagnostics, and read-only database size, transient, orphaned post/term meta overview. It does not modify WordPress core, send CSP, or collect telemetry; uninstalling removes plugin options, transients, and cache directories. Repository: https://github.com/sutchan/WP-Clean-Admin .
