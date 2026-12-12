# Admin Kit API 接口文档

> **适用基线**：3.1.0　|　**更新日期**：2026-12-10　|　**状态**：现行文档
> 机器可读契约：[`openapi.yaml`](openapi.yaml)（OpenAPI 3.1）。本文只登记**当前代码真实存在**的接口；规范阶段能力见文末与 [`优化建议.md`](优化建议.md)。开发规范以 [`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) 为唯一权威来源。

## 目录

- [1. 接口范围与技术事实](#1-接口范围与技术事实)
- [2. 鉴权与调用约定](#2-鉴权与调用约定)
- [3. 已注册 AJAX 接口](#3-已注册-ajax-接口)
- [4. 已移除的设置处理器](#4-已移除的设置处理器)
- [5. 错误码定义](#5-错误码定义)
- [6. 全局函数 API](#6-全局函数-api)
- [7. 过滤器与选项](#7-过滤器与选项)
- [8. 登录表单参数（非 AJAX）](#8-登录表单参数非-ajax)
- [9. 契约差异与已知边界](#9-契约差异与已知边界)
- [10. 文档版本控制](#10-文档版本控制)

---

## 1. 接口范围与技术事实

| 接口类型 | 当前状态 | 依据 |
|----------|----------|------|
| REST API | **不存在**：运行时代码无 `register_rest_route` / `rest_api_init` 路由注册 | 全仓运行时扫描为 0 匹配 |
| AJAX | **5 个已注册**（均仅登录用户可用，无 `wp_ajax_nopriv_*`）：菜单定制器 4 个 + 仪表盘统计 1 个 | `modules/admin/classes/class-admin-kit-menu-customizer.php`、`modules/admin/classes/class-admin-kit-dashboard.php` |
| 设置 AJAX 处理器 | 原 3 个方法已移除，仅保留消毒代理 | `includes/ajax/settings-ajax.php` |
| 全局 `admin_kit_*` 函数 | 运行期加载，供插件内部与扩展代码调用 | `includes/admin-kit-core-*-functions.php` |
| 对外过滤器 | 1 个：`admin_kit_update_settings` | `includes/admin-kit-core-settings-functions.php` |

所有 AJAX 请求统一走 WordPress 后台入口 `POST /wp-admin/admin-ajax.php`，通过表单字段 `action` 分发。运行期**不发送 CSP**；不要将 CSP 当作已实现安全头。

## 2. 鉴权与调用约定

| 项目 | 约定 |
|------|------|
| HTTP 方法 | POST（handler 仅读取 `$_POST`） |
| 登录状态 | 必须已登录；未注册 `wp_ajax_nopriv_*` 变体 |
| Nonce | **字段名** `_wpnonce`，**动作串** `admin_kit_ajax_nonce`；菜单定制器用 `wp_verify_nonce()` 手动校验（非 `check_ajax_referer`） |
| 能力 | `current_user_can('manage_options')`；不满足返回 `{success:false, error_code:1002, ...}` |
| 内容类型 | `application/x-www-form-urlencoded` |
| 统一响应 DTO | `AdminKit\AJAX\Response`（`includes/ajax/response-ajax.php`）：成功 `{success:true, message, data}`；失败 `{success:false, error_code, message, data}`；5 个 handler 全部使用 |

Nonce 生成示例（后台页面内）：`wp_create_nonce( 'admin_kit_ajax_nonce' )`；渲染处见 `modules/admin/classes/class-admin-kit-dashboard-widget-tasks.php`。注意：`admin_kit_ajax_nonce` 是 nonce **动作串**，不是请求字段名。

## 3. 已注册 AJAX 接口

5 个 action 的统一约定：

| `action` | 用途 | 必填参数 | 成功响应（示例） | 失败响应（示例） |
|----------|------|----------|------------------|------------------|
| `admin_kit_save_menu_customizer` | 保存菜单定制 | `_wpnonce`、`settings` | `{"success":true,"message":"Menu customizer settings saved successfully","data":{}}` | `{"success":false,"error_code":1005,"message":"Failed to save menu customizer settings","data":{}}` |
| `admin_kit_reset_menu_customizer` | 重置菜单定制 | `_wpnonce` | `{"success":true,"message":"Menu customizer settings reset to default","data":{}}` | `{"success":false,"error_code":1005,"message":"Failed to reset menu customizer settings","data":{}}` |
| `admin_kit_export_menu_customizer` | 导出菜单定制 | `_wpnonce` | `{"success":true,"message":"","data":{"menu_items":{},"submenu_items":{},"submenu_order":{},"admin_bar_items":{},"menu_order":[],"menu_groups":{}}}` | nonce 失败 `1007` / 权限不足 `1002` |
| `admin_kit_import_menu_customizer` | 导入菜单定制 | `_wpnonce`、`import_data` | `{"success":true,"message":"Menu customizer settings imported successfully","data":{}}` | `{"success":false,"error_code":1005,"message":"Failed to import menu customizer settings","data":{}}` |
| `admin_kit_dashboard_stats` | 异步读取只读仪表盘统计 | `_wpnonce` | `{"success":true,"message":"","data":{"database_size":"12.5 MB","transients":4,"orphaned_postmeta":0,"orphaned_termmeta":0}}` | nonce 失败 `1007` / 权限不足 `1002` |

菜单定制器 4 个接口共用私有校验 `MenuCustomizerAjaxTasks::verify_ajax_request()`；仪表盘统计使用 `DashboardAjaxTasks::verify_dashboard_ajax_request()`。nonce 失败统一返回 `{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}`，权限不足返回 `{"success":false,"error_code":1002,"message":"Insufficient permissions","data":{}}`。响应统一经 `AdminKit\AJAX\Response` 输出。

### 3.1 请求示例

```javascript
const base = {
  _wpnonce: adminKitSettings.nonce // wp_create_nonce('admin_kit_ajax_nonce') 生成的字符串
};

// 1) 保存菜单定制
jQuery.post( ajaxurl, {
  ...base,
  action: 'admin_kit_save_menu_customizer',
  settings: { enabled: true, menu_items: { 'edit.php': { hidden: false } } }
}, function ( res ) { console.log( res.success, res.data ); } );

// 2) 重置菜单定制
jQuery.post( ajaxurl, { ...base, action: 'admin_kit_reset_menu_customizer' } );

// 3) 导出菜单定制
jQuery.post( ajaxurl, { ...base, action: 'admin_kit_export_menu_customizer' } );

// 4) 导入菜单定制（JSON 字符串或数组）
jQuery.post( ajaxurl, {
  ...base,
  action: 'admin_kit_import_menu_customizer',
  import_data: JSON.stringify( { menu_order: [ 'index.php', 'edit.php' ] } )
} );

// 5) 仪表盘统计（只读：数据库体积 / transients / 孤立 postmeta 与 termmeta）
jQuery.post( ajaxurl, { ...base, action: 'admin_kit_dashboard_stats' } );
```

### 3.2 响应示例

```json
// 成功（admin_kit_dashboard_stats）
{"success":true,"message":"","data":{"database_size":"12.5 MB","transients":4,"orphaned_postmeta":0,"orphaned_termmeta":0}}

// 成功（admin_kit_save_menu_customizer）
{"success":true,"message":"Menu customizer settings saved successfully","data":{}}

// nonce 失败
{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}

// 权限不足
{"success":false,"error_code":1002,"message":"Insufficient permissions","data":{}}
```

### 3.3 逐项说明

| 项目 | 内容 |
|------|------|
| 保存路径 / 方法 | `POST /wp-admin/admin-ajax.php` |
| 保存参数 | `_wpnonce`（string，必填）；`settings`（array，必填，递归消毒；非数组置空） |
| 保存存储 | `admin_kit_menu_customizer_settings`（单一数据源） |
| 重置参数 | `_wpnonce` |
| 导出参数 | `_wpnonce`；返回 `menu_items`、`submenu_items`、`submenu_order`、`admin_bar_items`、`menu_order`、`menu_groups` |
| 导入参数 | `_wpnonce`；`import_data`（JSON 字符串或数组，解码后写入 `admin_kit_menu_customizer_settings`） |
| 仪表盘参数 | `_wpnonce`；不写入数据库，仅返回只读统计 |
| 代码 | 注册 `class-admin-kit-menu-customizer.php` / `class-admin-kit-dashboard.php`；实现 `class-admin-kit-menu-customizer-ajax-tasks.php` / `class-admin-kit-dashboard-ajax-tasks.php` |

## 4. 已移除的设置处理器

`AdminKit\AJAX\Settings`（`includes/ajax/settings-ajax.php`）原定义 `save_settings()` / `get_settings()` / `reset_settings()` 三个方法，但从未注册 `wp_ajax_*`，且其写入路径绕过 `register_setting` 的验证白名单。**这些处理器已移除**，文件仅保留向后兼容的消毒代理：

```php
AdminKit\AJAX\Settings::sanitize_settings( $value ); // 委托 Helpers::getInstance()->sanitize_settings()
```

递归消毒的唯一实现位于 `AdminKit\Modules\Utilities\Classes\Helpers::sanitize_settings()`（`modules/utilities/classes/class-admin-kit-helpers-validation-tasks.php`）。

## 5. 错误码定义

`ADMIN_KIT_Errors`（`modules/utilities/classes/class-admin-kit-helpers.php`）为错误码单一来源；消息映射见 `class-admin-kit-helpers-error-tasks.php`。

| 常量 | 值 | 默认消息 |
|------|----|----------|
| `ERROR_NONE` | 0 | No error occurred. |
| `ERROR_DATABASE` | 1001 | A database error occurred. Please check the logs for more details. |
| `ERROR_PERMISSION` | 1002 | You do not have permission to perform this action. |
| `ERROR_INVALID_INPUT` | 1003 | Invalid input provided. Please check your entries and try again. |
| `ERROR_FILE_OPERATION` | 1004 | A file operation failed. Please check file permissions and try again. |
| `ERROR_AJAX` | 1005 | An AJAX request failed. Please try again. |
| `ERROR_VALIDATION` | 1006 | Settings validation failed. Please check your entries. |
| `ERROR_AUTH` | 1007 | Authentication failed. Please log in again. |
| `ERROR_UNKNOWN` | 9999 | An unknown error occurred. Please try again.（兜底） |

> handler 的错误响应统一携带 `error_code`（`ADMIN_KIT_Errors`），客户端可直接按错误码分支处理。

## 6. 全局函数 API

| 函数 | 位置 | 返回 | 用途 |
|------|------|------|------|
| `admin_kit_get_settings($key='', $default=false)` | `includes/admin-kit-core-settings-functions.php` | mixed | 读取 `admin_kit_settings` 或单键 |
| `admin_kit_update_settings($settings)` | 同上 | bool | 递归消毒 → `admin_kit_update_settings` 过滤器 → 写 option |
| `admin_kit_sanitize_nested_array($array)` | 同上 | array | 嵌套消毒（键 `sanitize_key`、字符串 `sanitize_text_field`） |
| `admin_kit_get_database_settings()` / `admin_kit_get_performance_settings()` | 同上 | mixed | 读取对应分组选项 |
| `admin_kit_get_plugin_url($path='')` / `admin_kit_get_plugin_dir($path='')` / `admin_kit_get_asset_url($path='')` | `includes/admin-kit-core-path-functions.php` | string | 路径与资源 URL 拼接 |
| `admin_kit_load_template($name, $args=[])` | 同上 | void | 安全加载模板（`extract(..., EXTR_SKIP)`） |
| `admin_kit_current_user_can()` / `admin_kit_admin_notice()` / `admin_kit_get_settings_url()` | `includes/admin-kit-core-admin-functions.php` | bool/void/string | 后台能力、提示、设置页 URL |
| `admin_kit_get_version()` / `admin_kit_is_debug()` / `admin_kit_log()` / `admin_kit_is_wp_version_gte()` | `includes/admin-kit-core-util-functions.php` | string/bool/void/bool | 版本、调试与日志工具 |

完整函数清单以源码为准；新增函数必须使用 `admin_kit_` 前缀（[`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §3）。

## 7. 过滤器与选项

| 类型 | 名称 | 说明 |
|------|------|------|
| Filter | `admin_kit_update_settings` | 入库前接收完整消毒后的设置数组；返回值即最终写入内容 |
| Option | `admin_kit_settings` | 主设置：`general`/`resources`/`performance`/`menu`/`permissions`/`security`/`login`/`diagnostics`/`user_roles` |
| Option | `admin_kit_menu_items` / `admin_kit_menu_customizer_settings` | 菜单管理与定制配置 |
| Option | `admin_kit_database_settings` / `admin_kit_performance_settings` | 分组设置读取来源 |
| Option | `admin_kit_cache_{key}` | 数据库缓存项；`Cache::clear('database')` 按前缀批量清理 |
| Option | `admin_kit_disable_rest_api` | REST 限制相关；卸载时删除 |

## 8. 登录表单参数（非 AJAX）

| 参数 | 位置 | 校验 / 行为 | 代码 |
|------|------|-------------|------|
| `admin_kit_captcha` | POST（`wp-login.php`） | `Login_Captcha::verify_captcha()`；仅当验证码启用且 GD 可用时注册 `authenticate`。GD 缺失时不注册钩子，既不显示也不校验验证码，不会拒绝请求 | `modules/admin/classes/class-admin-kit-login-captcha.php` |
| `admin_kit_captcha=1` | GET（登录页） | 输出验证码图片（需 GD） | `modules/admin/classes/class-admin-kit-login.php` |
| `admin_kit_two_factor` / `admin_kit_user_id` | REQUEST | 2FA 表单渲染判定 | `class-admin-kit-login-two-factor-auth-tasks.php` |
| `admin_kit_two_factor_code` / `admin_kit_user_id` / `admin_kit_nonce` | POST | TOTP 校验 + nonce；失败返回 `WP_Error` | 同文件 |

2FA user meta 为 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`；登录失败计数按 IP + 用户名并使用固定窗口 TTL；验证码 transient 按 IP + 浏览器指纹派生。这些入口挂在 `authenticate` / `wp_authenticate_user` 钩子上，返回 `WP_Error`，**不是 JSON 接口**。

## 9. 契约差异与已知边界

| 问题 | 状态（2.0.0） | 说明 |
|------|---------------|------|
| 响应载荷不统一 | **已修复** | 5 个 handler 统一经 `AdminKit\AJAX\Response` 输出，错误响应携带 `error_code` |
| 设置 AJAX 死 handler | **已移除** | 删除 3 个未注册处理器，`sanitize_settings()` 下沉至 `Helpers` 并保留静态代理 |
| 菜单定制 option 键不一致 / AJAX 未注册 | **已修复** | 统一 `admin_kit_menu_customizer_settings` 单一数据源，菜单定制器 4 个 action 无条件注册，合计 5 个 AJAX action |
| 无 REST 端点 | 设计取舍 | 本插件对外仅提供 AJAX；如需 REST 可按 [`优化建议.md`](优化建议.md) OPT-012 提案新增命名空间 |
| 无数据库备份/恢复接口 | 未实现 | 仪表盘仅异步读取数据库体积、transients、孤立 postmeta/termmeta 的只读统计；备份与恢复请使用站点运维工具 |
| 无 CSP 输出 | 未实现 | 运行期不发送 Content-Security-Policy；不要将其当作已实现安全头 |

> 调用方请以 `openapi.yaml` 与本节「已注册」清单为准。

## 10. 文档版本控制

| 文档版本 | 适用插件版本 | 日期 | 维护人 | 变更摘要 |
|----------|--------------|------|--------|----------|
| 1.2 | 1.11.2 | 2026-12-10 | Tanox | 同步 1.11.2 现行基线（Admin Kit / admin-kit、108/431、147/0、151/0、Plugin Check 0 发现），修正过期事实（纯文档变更，不 bump 插件版本） |
| 1.1 | 1.10.7 | 2026-12-09 | Tanox | 统一 5 个 action、nonce 字段名/动作串、capability 与请求响应示例；修正 GD 行为、2FA meta、CSP/数据库边界与 CONTRIBUTING 路径 |
| 1.0 | 1.9.17 | 2026-11-25 | Tanox | 首版：AJAX 接口、错误码、全局函数、过滤器/选项与非 AJAX 登录参数；附 OpenAPI 3.1 契约 |
