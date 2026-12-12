# Admin Kit API 参考（T014）

> **适用基线**：3.0.1　|　**更新日期**：2026-12-10　|　**状态**：快速参考
> **HTTP 接口权威契约**见 [`API接口文档.md`](API接口文档.md) 与 [`openapi.yaml`](openapi.yaml)；本文为全局函数/选项/核心类速查，与权威文档保持同一事实。扩展能力规范见 [`extension-api/spec.md`](changes/规范改进与功能增强计划/specs/extension-api/spec.md)，不做前瞻性承诺。开发规范以 [`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) 为唯一权威来源。

## 全局函数库（`admin_kit_*` 前缀）

定义于 `includes/admin-kit-core-functions.php` 及其拆分库（`-settings-` / `-admin-` / `-path-` / `-util-` `-functions.php`）：

| 函数 | 说明 |
|------|------|
| `admin_kit_get_settings()` | 读取 `admin_kit_settings` 选项（未设置时返回默认结构），请求级记忆化 |
| `admin_kit_update_settings()` | 递归消毒 → `admin_kit_update_settings` 过滤器 → 写 option |
| `admin_kit_load_template()` | 安全加载模板片段（`EXTR_SKIP` 守卫） |

> 完整函数清单以源码为准；新增全局函数必须使用 `admin_kit_` 前缀（[`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §3）。

## 过滤器（Filters）

| 钩子 | 位置 | 说明 |
|------|------|------|
| `admin_kit_update_settings` | `admin-kit-core-settings-functions.php` | 设置保存入库前触发，传入经校验的完整设置数组；返回值即入库内容。第三方插件可用它追加白名单字段或强制覆盖某项配置 |

## 选项（Options）

| 键 | 结构 |
|----|------|
| `admin_kit_settings` | 主设置：`general` / `resources` / `performance` / `menu` / `permissions` / `security` / `login` / `diagnostics` / `user_roles`；七个设置 Tab 共 33 个字段，`menu` Tab 独立渲染 |
| `admin_kit_menu_items` | 菜单管理器菜单项配置 |
| `admin_kit_menu_customizer_settings` | 菜单定制配置（`menu_items` / `submenu_items` / `submenu_order` / `admin_bar_items` / `menu_order` / `menu_groups`），单一数据源 |
| `admin_kit_cache_{key}` | 数据库缓存后端的缓存项（`clear( 'database' )` 按此前缀批量清理） |

## AJAX 约定

- 共 **5 个 action**：`admin_kit_save_menu_customizer`、`admin_kit_reset_menu_customizer`、`admin_kit_export_menu_customizer`、`admin_kit_import_menu_customizer`、`admin_kit_dashboard_stats`。
- 统一入口 `POST /wp-admin/admin-ajax.php`；请求字段 `action` 指定 action；**nonce 字段名 `_wpnonce`，nonce 动作串 `admin_kit_ajax_nonce`**；能力要求 `manage_options`。
- 标准响应 DTO（`AdminKit\AJAX\Response`）：`{ success, error_code?, message, data }`；错误码取自 `ADMIN_KIT_Errors`（1001 数据库 / 1002 权限 / 1003 输入 / 1004 文件 / 1005 AJAX / 1006 校验 / 1007 认证 / 9999 未知）。

| `action` | 关键请求参数 | 成功响应示例 |
|----------|--------------|--------------|
| `admin_kit_save_menu_customizer` | `_wpnonce`、`settings` | `{"success":true,"message":"Menu customizer settings saved successfully","data":{}}` |
| `admin_kit_reset_menu_customizer` | `_wpnonce` | `{"success":true,"message":"Menu customizer settings reset to default","data":{}}` |
| `admin_kit_export_menu_customizer` | `_wpnonce` | `{"success":true,"message":"","data":{"menu_items":{},"submenu_items":{},"submenu_order":{},"admin_bar_items":{},"menu_order":[],"menu_groups":{}}}` |
| `admin_kit_import_menu_customizer` | `_wpnonce`、`import_data` | `{"success":true,"message":"Menu customizer settings imported successfully","data":{}}` |
| `admin_kit_dashboard_stats` | `_wpnonce` | `{"success":true,"message":"","data":{"database_size":"12.5 MB","transients":4,"orphaned_postmeta":0,"orphaned_termmeta":0}}` |

请求示例：

```javascript
jQuery.post( ajaxurl, {
  action: 'admin_kit_dashboard_stats',
  _wpnonce: adminKitSettings.nonce // wp_create_nonce('admin_kit_ajax_nonce')
}, function ( res ) { console.log( res.success, res.data ); } );
```

失败示例（nonce 缺失）：`{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}`。
权限不足示例：`{"success":false,"error_code":1002,"message":"Insufficient permissions","data":{}}`。
运行期不发送 CSP；仪表盘仅返回只读统计，不提供数据库备份/恢复。完整契约见 [`API接口文档.md`](API接口文档.md) 与 [`openapi.yaml`](openapi.yaml)。

## 核心类（`AdminKit\Modules\*` 权威体系）

| 类 | 职责 |
|----|------|
| `Modules\Core\Classes\Core` / `Module_Loader` | 插件启动与模块装配 |
| `Modules\Admin\Classes\Menu_Manager` / `Menu_Customizer` / `Permissions` / `User_Roles` / `Login` | 后台菜单、管理栏、权限、角色、登录保护 |
| `Modules\Admin\Settings\Settings` | 设置页（字段/样式/脚本） |
| `Modules\Utilities\Classes\Cache` | 三级缓存统一入口（`get/set/delete/clear`） |
| `Modules\Utilities\Classes\Helpers` | 格式化、错误响应、日志、校验（`ADMIN_KIT_Errors` 错误码单一来源） |
| `Modules\Utilities\Classes\Resources` / `Diagnostics` | 资源优化 / 环境诊断（6 项检查，报告缓存 12 小时） |

> 根 `includes/` 下旧同名类为已归档死代码（`archive/legacy-includes-1.9.12/`），**禁止引用**。

## 扩展 API（规范阶段）

扩展注册/生命周期接口以 [`extension-api/spec.md`](changes/规范改进与功能增强计划/specs/extension-api/spec.md) 为准，参考实现见 [`examples/sample-extension.php`](../examples/sample-extension.php)。接口落地前以本文标注「规范阶段」为准，不保证向后兼容。

---

*本文与插件版本同步更新；钩子新增/变更须在此登记（发布自检清单项）。*
