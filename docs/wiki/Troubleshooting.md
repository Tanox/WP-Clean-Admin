# 故障排除

> **适用基线**：2.0.0　|　**更新日期**：2026-12-10　|　**状态**：Wiki 排障页
> 中文显示名为「Admin Kit」，英文品牌为 Admin Kit；设置入口为 **设置 > Admin Kit / Admin Kit**。

## 插件列表名称为空

确认 `AdminKit/languages/admin-kit-zh_CN.mo` 未把英文品牌名 `Admin Kit` 翻译为空字符串。中文显示名「Admin Kit」可翻译，品牌名按约定保留原文。

## 设置页空白或页签不切换

1. 确认插件版本为 2.0.0。
2. 清理浏览器与缓存插件缓存。
3. 检查浏览器控制台是否有 JS 报错。
4. 确认八个 Tab（常规、菜单、清理、性能、访问控制、安全、登录、诊断）均加载；七个设置 Tab 共 33 个字段，Menu 独立渲染。
5. 临时停用其他后台定制插件，排除冲突。

## 菜单隐藏后无法恢复

1. 直接访问 `wp-admin/options-general.php?page=admin-kit`。
2. 进入「菜单」页签重新勾选并保存。
3. 如仍无法进入，停用插件，或删除数据库选项 `admin_kit_menu_customizer_settings`。

## 登录验证码不显示

- 确认已开启「登录验证码」（`login.login_captcha`，默认关闭）。
- 确认 PHP 已安装 GD 扩展。GD 缺失时验证码不显示也不强制校验，不会拒绝请求；诊断 `captcha_gd_missing` 仅提示。
- 检查服务器是否拦截验证码图片请求。

## 2FA 无法登录

- 确认服务器时间同步，TOTP 对时间敏感。
- 输入验证器 App 当前的 6 位动态码，或一个未使用的恢复码。
- 启用 2FA 时生成的 8 个恢复码只展示一次；如丢失验证器，优先用恢复码登录，或由管理员在用户资料页重置该账号的 2FA。数据库兜底时同时清除 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`。

## 匿名 REST API 返回 403

这是「限制 REST API」（`security.restrict_rest_api`）的预期行为。登录用户或携带有效认证的请求不受影响；如影响前台功能，请关闭该选项。若需彻底关闭 REST，仍建议在服务器层额外限制。

## 诊断提示 WP_DEBUG_DISPLAY 开启

生产环境建议在 `wp-config.php` 设置：

```php
define( 'WP_DEBUG_DISPLAY', false );
```

并仅将错误写入日志。诊断共 6 项：`php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`；报告缓存 12 小时。

## AJAX 请求失败

检查 `admin-ajax.php` 是否可访问，请求字段 `action` 是否为 5 个 action 之一，nonce 字段名是否为 `_wpnonce`，nonce 动作串是否为 `admin_kit_ajax_nonce`，账号是否具备 `manage_options`。

## 数据库统计与备份

仪表盘仅异步读取数据库体积、transients、孤立 postmeta/termmeta 的只读统计。插件不提供数据库备份、恢复或表优化；这些操作请使用站点运维工具。运行期也不发送 CSP，不要将 CSP 当作已实现安全头。
