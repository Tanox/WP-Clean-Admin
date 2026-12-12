# 配置说明

> **适用基线**：2.0.0　|　**更新日期**：2026-12-10　|　**状态**：Wiki 配置页
> 中文显示名为「Admin Kit」，英文品牌为 Admin Kit；设置入口为 **设置 > Admin Kit / Admin Kit**。

设置页共八个 Tab：常规 `general`、菜单 `menu`、清理 `cleanup`、性能 `performance`、访问控制 `access`、安全 `security`、登录 `login`、诊断 `diagnostics`。其中 `menu` 为独立渲染的菜单管理界面，不属于 settings section；其余七个设置 Tab 合计 33 个字段。

## 常规

- 日志级别：debug、info、notice、warning、error、critical；默认 `notice`。
- 控制插件日志的最小写入级别。

## 菜单

- 拖拽顶级菜单调整顺序，也可用上下按钮微调。
- 取消勾选可隐藏顶级菜单或子菜单；隐藏不影响菜单注册与权限。
- 「设置」和插件自身的设置页为受保护项，无法隐藏。
- 支持展开/收起子菜单、保存与重置；保存走 `admin_kit_save_menu_customizer`，配置写入 `admin_kit_menu_customizer_settings`。

## 清理

- 清理管理工具栏节点（`general.clean_admin_bar`）。
- 移除默认仪表盘小工具与欢迎面板（`general.clean_dashboard`）。
- 隐藏 WordPress 标志（`general.remove_wp_logo`）。
- 隐藏前台管理工具栏（`resources.remove_admin_toolbar`）。

## 性能

- 禁用 WordPress 表情符号脚本（`resources.disable_emojis`，默认关闭）。
- 禁用 oEmbed 前端脚本与发现链接（`resources.disable_embed`，默认关闭）。
- 禁用 Heartbeat API 轮询（`resources.disable_heartbeat`，默认关闭）。
- 开启内置缓存并设置缓存时长：`performance.cache_enabled`（默认关闭）、`performance.cache_expiration`（60–86400 秒，默认 3600）。
- 如果站点已有页面缓存或对象缓存，建议关闭内置缓存，避免重复缓存。

## 安全

- 隐藏 WordPress 版本号（`security.hide_wp_version`，默认关闭）。
- 禁用 XML-RPC（`security.disable_xmlrpc`，默认关闭）。
- 限制匿名 REST API 请求（`security.restrict_rest_api`，默认关闭），登录用户不受影响。
- 权限项位于 `permissions.*`：`restrict_admin_access`（限制后台访问）、`restrict_specific_pages`（限制指定页面）、`restricted_pages`（每行一个页面 slug，如 `tools.php`）、`restrict_features`（限制特权功能），默认均关闭。
- 登录验证码、失败尝试锁定、TOTP 两步验证位于 `login.*`；2FA 总开关为 `security.two_factor_auth`。
- 图形验证码依赖 PHP GD；GD 缺失时 `Login_Captcha::init()` 不注册钩子，不显示也不强制校验，不会拒绝请求。
- 登录 Logo、背景、头部链接、标题、页脚与 body class 定制位于 `login.login_*`。
- 运行期不发送 CSP；不要将 CSP 当作已实现安全头。

## 诊断

- 六项检查：`php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`。
- 设置严重级别过滤与后台提示（`diagnostics.severity_filter` / `show_warnings`）。
- 自动诊断结果缓存 12 小时；`captcha_gd_missing` 仅提示 GD 缺失与验证码校验被跳过。

## 数据库与 AJAX 边界

- 仪表盘仅异步读取数据库体积、transients、孤立 postmeta/termmeta 的只读统计；不提供备份、恢复或表优化。
- 共 5 个 AJAX action：`admin_kit_save_menu_customizer`、`admin_kit_reset_menu_customizer`、`admin_kit_export_menu_customizer`、`admin_kit_import_menu_customizer`、`admin_kit_dashboard_stats`。
- 请求字段 `action`，nonce 字段名 `_wpnonce`，nonce 动作串 `admin_kit_ajax_nonce`，能力要求 `manage_options`。
