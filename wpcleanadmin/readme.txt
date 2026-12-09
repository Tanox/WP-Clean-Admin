=== WP Clean Admin ===
Contributors: tanox
Tags: admin, cleanup, optimization, performance, security, menu
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.10.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A comprehensive WordPress admin cleanup and optimization plugin.

== Description ==

WP Clean Admin helps you keep your WordPress dashboard fast, clean and secure:

* Clean up redundant admin menus and features.
* Optimize admin loading performance (scripts, styles, embeds, REST restrictions).
* Enhance backend security (login hardening, captcha, two-factor authentication).
* Flexible menu customization and user role/permission management.
* Read-only dashboard statistics for database size, transients and orphaned metadata.
* Diagnostics panel with six site-health checks and severity filtering.
* Developer-friendly extension API.

= Contribute =

Development and issue tracking take place on GitHub:
https://github.com/sutchan/WP-Clean-Admin

== Installation ==

1. Upload the `wp-clean-admin` folder to the `/wp-content/plugins/` directory.
2. Activate "WP Clean Admin" through the "Plugins" menu in WordPress.
3. Configure the plugin from the "WP Clean Admin" settings page.

== Frequently Asked Questions ==

= Does the plugin work on multisite? =

The plugin is designed and tested for single-site installations.

= Will cleanup delete content I need? =

The plugin does not provide database backup, restore or table optimization, and
it never deletes posts, comments or media. Dashboard statistics are read-only
(database size, transients, orphaned postmeta/termmeta). Use your own backup and
database tooling for any cleanup outside the plugin.

== Changelog ==

= 1.10.7 =
* Fix: plugin-header description translation, numeric setting validation, login isolation (IP + username attempts and IP + fingerprint captcha), prepared SQL in the uninstaller, and URL/version fallbacks.
* Docs: clarified that database management is read-only dashboard statistics; no backup, restore or table optimization is provided.

= 1.10.6 =
* Changed: settings page now uses native WordPress admin tabs, form tables and buttons; the Simplified Chinese display name is now 后台优化.

= 1.10.5 =
* Changed: settings page responsive layout refined with native style and stable semantic IDs.

= 1.10.4 =
* Release preparation: WordPress.org readme metadata and an opt-in SVN deployment workflow.

= 1.10.3 =
* Fix: hidden submenu items in the Menu tab can be saved again.

For the full changelog, see CHANGELOG.md in the plugin repository:
https://github.com/sutchan/WP-Clean-Admin/blob/main/CHANGELOG.md

== Upgrade Notice ==

= 1.10.7 =
Recommended: fixes login isolation, numeric setting validation and plugin-header translation; database features remain read-only statistics.

= 1.10.4 =
Includes the 1.10.3 submenu-save fix and WordPress.org release metadata.

= 1.10.3 =
Fixes saving hidden submenu items in the Menu tab.

= 1.10.2 =
全功能审查与安全加固：修复安全响应头作用域、XML-RPC 403、验证码 GD 缺失、两步验证重复提示与密钥强度、设置部分更新、菜单排序 hookname、缓存保护文件与清理死循环、异常 HTTP 500、停用定时任务等问题；建议所有站点升级。

= 1.9.18 =
E-2 闭环：恢复活设置页内联资源抽离（CSS/JS 抽离至 assets），CI 增加 PHP 7.4 语法 lint。

= 1.9.16 =
Completes the >200-line split of active modules via trait extraction; no public API changes.

= 1.9.15 =
Releases are now published automatically by CI after all checks pass on main;
adds an authoritative contribution specification and documentation index.

= 1.9.0 =
Fixes a module autoloading fatal error, hardens two-factor authentication and
AJAX handlers, adds uninstall data cleanup and a WordPress.org readme.
