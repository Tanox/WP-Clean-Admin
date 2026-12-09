# Admin Clean Kit API Quick Reference (English)

> **Applies to**: 1.11.1  |  **Last updated**: 2026-12-09  |  **Status**: Quick reference
> The **authoritative HTTP contract** is [`API接口文档.md`](API接口文档.md) and [`openapi.yaml`](openapi.yaml); this document is a quick reference for global functions, options and core classes, aligned with the authoritative document. The extension capability spec lives in [`extension-api/spec.md`](changes/规范改进与功能增强计划/specs/extension-api/spec.md) — no forward-looking promises are made here. Development standards live solely in [`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md).
> The Simplified Chinese original is [`api-reference.md`](api-reference.md); when the two diverge, the Chinese original wins.

## Global Function Library (`wpca_*` prefix)

Defined in `includes/wpca-core-functions.php` and its split libraries (`-settings-` / `-admin-` / `-path-` / `-util-` `-functions.php`):

| Function | Description |
|----------|-------------|
| `wpca_get_settings()` | Reads the `wpca_settings` option (returns the default structure when unset); memoized per request |
| `wpca_update_settings()` | Recursive sanitization → `wpca_update_settings` filter → writes the option |
| `wpca_load_template()` | Safely loads a template fragment (guarded by `EXTR_SKIP`) |

> The full function list follows the source code; new global functions must use the `wpca_` prefix ([`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §3).

## Filters

| Hook | Location | Description |
|------|----------|-------------|
| `wpca_update_settings` | `wpca-core-settings-functions.php` | Fired before a settings write, receiving the fully sanitized settings array; the return value is what gets stored. Third-party plugins can append whitelisted fields or force a configuration value |

## Options

| Key | Structure |
|-----|-----------|
| `wpca_settings` | Main settings: `general` / `resources` / `performance` / `menu` / `permissions` / `security` / `login` / `diagnostics` / `user_roles`; the five settings tabs hold 32 fields, and `menu` is rendered independently |
| `wpca_menu_items` | Menu manager item configuration |
| `wpca_menu_customizer_settings` | Menu customizer configuration (`menu_items` / `submenu_items` / `submenu_order` / `admin_bar_items` / `menu_order` / `menu_groups`) — the single data source |
| `wpca_cache_{key}` | Cache entries of the database backend (`clear( 'database' )` purges them by prefix in batches) |

## AJAX Conventions

- There are **five actions**: `wpca_save_menu_customizer`, `wpca_reset_menu_customizer`, `wpca_export_menu_customizer`, `wpca_import_menu_customizer` and `wpca_dashboard_stats`.
- Unified endpoint `POST /wp-admin/admin-ajax.php`; the `action` field selects the action; the nonce **field name is `_wpnonce`**, the nonce **action string is `wpca_ajax_nonce`**; required capability is `manage_options`.
- Standard response DTO (`WPCleanAdmin\AJAX\Response`): `{ success, error_code?, message, data }`; error codes come from `WPCA_Errors` (1001 database / 1002 permission / 1003 invalid input / 1004 file operation / 1005 AJAX / 1006 validation / 1007 authentication / 9999 unknown).

| `action` | Key request parameters | Success response example |
|----------|------------------------|--------------------------|
| `wpca_save_menu_customizer` | `_wpnonce`, `settings` | `{"success":true,"message":"Menu customizer settings saved successfully","data":{}}` |
| `wpca_reset_menu_customizer` | `_wpnonce` | `{"success":true,"message":"Menu customizer settings reset to default","data":{}}` |
| `wpca_export_menu_customizer` | `_wpnonce` | `{"success":true,"message":"","data":{"menu_items":{},"submenu_items":{},"submenu_order":{},"admin_bar_items":{},"menu_order":[],"menu_groups":{}}}` |
| `wpca_import_menu_customizer` | `_wpnonce`, `import_data` | `{"success":true,"message":"Menu customizer settings imported successfully","data":{}}` |
| `wpca_dashboard_stats` | `_wpnonce` | `{"success":true,"message":"","data":{"database_size":"12.5 MB","transients":4,"orphaned_postmeta":0,"orphaned_termmeta":0}}` |

Request example:

```javascript
jQuery.post( ajaxurl, {
  action: 'wpca_dashboard_stats',
  _wpnonce: wpcaSettings.nonce // wp_create_nonce('wpca_ajax_nonce')
}, function ( res ) { console.log( res.success, res.data ); } );
```

Missing-nonce example: `{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}`.
Insufficient-permissions example: `{"success":false,"error_code":1002,"message":"Insufficient permissions","data":{}}`.
The runtime does not send CSP, and the dashboard returns read-only statistics only — no database backup/restore is provided. See [`API接口文档.md`](API接口文档.md) and [`openapi.yaml`](openapi.yaml) for the full contract.

## Core Classes (the `WPCleanAdmin\Modules\*` authoritative system)

| Class | Responsibility |
|-------|----------------|
| `Modules\Core\Classes\Core` / `Module_Loader` | Plugin bootstrap and module assembly |
| `Modules\Admin\Classes\Menu_Manager` / `Menu_Customizer` / `Permissions` / `User_Roles` / `Login` | Admin menu, admin bar, permissions, roles, login protection |
| `Modules\Admin\Settings\Settings` | Settings page (fields / styles / scripts) |
| `Modules\Utilities\Classes\Cache` | Unified entry point for the three cache tiers (`get/set/delete/clear`) |
| `Modules\Utilities\Classes\Helpers` | Formatting, error responses, logging, validation (`WPCA_Errors` is the single source of error codes) |
| `Modules\Utilities\Classes\Resources` / `Diagnostics` | Resource optimization / environment diagnostics (six checks, 12-hour report cache) |

> The old same-named classes under the root `includes/` are archived dead code (`archive/legacy-includes-1.9.12/`) and **must not be referenced**.

## Extension API (specification stage)

The extension registration and lifecycle interfaces follow [`extension-api/spec.md`](changes/规范改进与功能增强计划/specs/extension-api/spec.md); a reference implementation is available in [`examples/sample-extension.php`](../examples/sample-extension.php). Until the interfaces land, this document labels them as "specification stage" and no backward compatibility is guaranteed.

---

*This document is updated together with the plugin version; new or changed hooks must be registered here (release self-check list item).*
