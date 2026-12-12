# Admin Kit 用户操作指南

> **适用基线**：3.1.0　|　**更新日期**：2026-12-10　|　**状态**：用户文档
> 中文显示名为「Admin Kit」，英文品牌为 Admin Kit；设置入口为 **设置 > Admin Kit / Admin Kit**。本文面向站点管理员与编辑用户。安装部署见 [`安装部署指南.md`](安装部署指南.md)；常见问题见 [`FAQ与故障排除.md`](FAQ与故障排除.md)；功能背景见 [`功能模块说明.md`](功能模块说明.md)。

## 目录

- [1. 角色与权限说明](#1-角色与权限说明)
- [2. 快速开始](#2-快速开始)
- [3. 操作流程图](#3-操作流程图)
- [4. 设置页详细步骤](#4-设置页详细步骤)
- [5. 菜单定制器操作](#5-菜单定制器操作)
- [6. 数据库、缓存与安全操作](#6-数据库缓存与安全操作)
  - [6.1 数据库统计（只读）](#61-数据库统计只读)
  - [6.2 登录保护](#62-登录保护)
  - [6.3 REST 限制与 CSP 边界](#63-rest-限制与-csp-边界)
  - [6.4 缓存后端与清理](#64-缓存后端与清理)
  - [6.5 诊断面板](#65-诊断面板)
- [7. 保存、重置、导入导出与 AJAX](#7-保存重置导入导出与-ajax)
- [8. 文档版本控制与验证基线](#8-文档版本控制与验证基线)

---

## 1. 角色与权限说明

| 角色 | 可访问范围 | 关键能力 | 依据 |
|------|------------|----------|------|
| 管理员（Administrator） | 设置页、菜单定制、权限/角色、诊断、只读数据库统计 | `manage_options`；所有写操作要求此能力 | `modules/admin/classes/class-admin-kit-menu-customizer-ajax-tasks.php`、`includes/ajax/settings-ajax.php` |
| 编辑（Editor） | 仅其默认 WordPress 能力；插件不额外授权 | 受 `Permissions::filter_user_capabilities()` 影响 | `modules/admin/classes/class-admin-kit-permissions.php` |
| 作者 / 投稿者 / 订阅者 | 默认 WordPress 能力 | 不提供插件设置入口 | `UserRolesDataCapabilitiesTasks::get_default_role_capabilities()` |
| 自定义角色 | 由管理员在角色管理中创建 | 能力可增删改、可重置为内置默认值 | `UserRolesCapabilitiesTasks` |

> 权限设置项均位于 `permissions.*`：`permissions.restrict_admin_access`（限制后台访问）、`permissions.restrict_specific_pages`（限制指定页面）、`permissions.restricted_pages`（页面 slug 列表）、`permissions.restrict_features`（限制特权功能）。启用前请以测试账号验证，避免把自己锁在后台之外。

## 2. 快速开始

1. 安装并启用插件（见 [`安装部署指南.md`](安装部署指南.md) §3）。
2. 进入后台 **设置 > Admin Kit / Admin Kit**；页面有八个 Tab：常规 `general`、菜单 `menu`、清理 `cleanup`、性能 `performance`、访问控制 `access`、安全 `security`、登录 `login`、诊断 `diagnostics`。
3. 七个设置 Tab（`general`/`cleanup`/`performance`/`access`/`security`/`login`/`diagnostics`）合计 **33 个设置字段**；`menu` Tab 为独立渲染的菜单管理界面，不属于 settings section，也不计入这 33 个字段。
4. 保持默认开关，逐项启用功能并在前台/后台验证效果。
5. 需要 2FA 时：先用测试账号完成 TOTP 绑定，再对其他账号启用强制策略。
6. 亚洲语言环境（如中文）建议使用 `admin-kit-zh_CN.mo` 翻译文件（已随包提供）。

## 3. 操作流程图

### 3.1 首次配置流程

```mermaid
flowchart TD
    A[启用插件] --> B[进入 设置 > Admin Kit / Admin Kit]
    B --> C{选择选项卡}
    C -->|General| D[日志级别]
    C -->|Menu| M[菜单排序 / 显示隐藏]
    C -->|Cleanup| E[工具栏 / 仪表盘 / Logo 清理]
    C -->|Performance| F[emoji/oEmbed/心跳 / 内置缓存]
    C -->|Security| G[后台访问 / REST / 登录保护 / 2FA]
    C -->|Diagnostics| H[查看 6 项检查与告警]
    D & E & F & G & H --> I[保存设置]
    M --> I2[保存菜单设置]
    I --> J[前台/后台验证]
    I2 --> J
    J -->|不符合预期| C
    J -->|符合预期| K[完成]
```

### 3.2 菜单定制器流程

```mermaid
sequenceDiagram
    participant U as 管理员
    participant P as 设置页/定制器
    participant A as admin-ajax.php
    participant O as admin_kit_menu_customizer_settings
    U->>P: 打开菜单定制器
    P->>A: action=admin_kit_save_menu_customizer + _wpnonce + settings
    A->>A: 校验 nonce action=admin_kit_ajax_nonce 与 manage_options
    A->>O: 递归消毒后保存
    O-->>U: success=true
    Note over U,O: admin_kit_menu_customizer_settings 为唯一数据源，保存后立即生效
```

### 3.3 管理员启用 TOTP 双因素流程

```mermaid
sequenceDiagram
    participant U as 用户
    participant L as 登录页
    participant T as Login_TwoFactor
    U->>L: 输入账号密码
    L->>T: wp_authenticate_user 钩子
    T->>U: 渲染 2FA 表单（admin_kit_nonce）
    U->>T: 提交 TOTP 验证码
    T->>T: Login_TOTP::verify()
    T-->>L: 成功 → 登录；失败 → WP_Error
```

## 4. 设置页详细步骤

| 选项卡 | 操作步骤 | 关键配置项 | 生效范围 |
|--------|----------|------------|----------|
| General（常规） | 选择日志级别 → 保存 | `general.log_level` | 插件错误日志 |
| Menu（菜单） | 拖拽或 ↑/↓ 调整后台顶级菜单顺序 → 展开子菜单后用 ↑/↓ 在组内调整二级菜单顺序 → 勾选/取消各菜单与子菜单的「显示」→ 点击「保存菜单设置」 | `admin_kit_menu_customizer_settings.menu_order` / `submenu_order.*` / `menu_items.*.hidden` / `submenu_items.*.*.hidden` | 后台左侧菜单；即时生效；独立渲染 |
| Cleanup（清理） | 勾选后台清理项 → 保存 | `general.clean_admin_bar` / `clean_dashboard` / `remove_wp_logo` / `resources.remove_admin_toolbar` | 后台界面与前台工具栏 |
| Performance（性能） | 逐项启用 emoji/oEmbed/心跳 → 设置缓存开关与 TTL → 保存 | `resources.disable_emojis` / `disable_embed` / `disable_heartbeat`；`performance.cache_enabled` / `cache_expiration`（60–86400 秒，默认 3600） | 前台请求与缓存 |
| Access（访问控制） | 设置后台访问范围、受限页面与登录失败锁定 → 保存 | `permissions.restrict_admin_access` / `restrict_specific_pages` / `restricted_pages` / `restrict_features`；`login.restrict_login_attempts` / `max_login_attempts` / `lockout_duration` | 后台访问与登录尝试限制 |
| Security（安全） | 设置接口加固与 2FA → 保存；2FA 需先在个人资料页完成绑定 | `security.hide_wp_version` / `disable_xmlrpc` / `restrict_rest_api` / `two_factor_auth` | 前台泄露面与 HTTP 层 |
| Login（登录） | 设置登录验证码与登录页外观 → 保存 | `login.login_captcha`；`login.login_logo_url` / `login_background_url` / `login_header_url` / `login_header_title` / `login_footer_content` / `login_body_class` | 登录页展示与验证码（验证码需 GD 扩展） |
| Diagnostics（诊断） | 启用诊断 → 按需开启自动运行/告警 → 选择严重程度 → 保存 | `diagnostics.enable_diagnostics` / `auto_run_diagnostics` / `show_warnings` / `severity_filter` | 后台通知与健康报告 |

- 八个 Tab 中，`menu` 独立渲染，不属于 settings section；其余七个 Tab 合计 33 个字段（General 2 / Cleanup 4 / Performance 5 / Access 7 / Security 4 / Login 7 / Diagnostics 4）。字段存储键不变，重排只影响展示位置。
- 诊断共 6 项检查：`php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`；报告缓存 12 小时（transient `admin_kit_health_report`），按 `show_warnings` / `severity_filter` 输出 `#admin-kit-health-notice` 通知。
- 页面容器 ID：`admin-kit-settings-wrap`、`admin-kit-settings-tabs`、`admin-kit-tabs-nav`、`admin-kit-tabs-content`；Tab 按钮 ID：`admin-kit-tab-btn-general` / `-menu` / `-cleanup` / `-performance` / `-access` / `-security` / `-login` / `-diagnostics`（面板 ID 对应 `admin-kit-tab-{tab}`）；保存区 `admin-kit-settings-submit` / `admin-kit-save-button` / `admin-kit-save-message`。菜单管理额外提供 `admin-kit-menu-manager`、`admin-kit-menu-list`、`admin-kit-menu-save`、`admin-kit-menu-reset`、`admin-kit-menu-message`。
- 设置保存后由下一次请求通过 `admin_kit_get_settings()` 读取；若使用对象缓存插件，请刷新其缓存以确保选项更新可见。

## 5. 菜单定制器操作

1. 进入 **设置 > Admin Kit / Admin Kit → Menu**，页面列出当前用户可访问的后台顶级菜单与子菜单。
2. 拖拽行首的 `⋮⋮` 手柄调整顶级菜单顺序；也可用行尾 `↑` / `↓` 按钮微调。顺序会保存到 `menu_order`。子菜单展开后，行尾同样提供 `↑` / `↓`，只在当前父菜单组内调整二级菜单顺序，保存到 `submenu_order`；父菜单自身的条目（如「页面」下的「所有页面」）不显示 `↑` / `↓`，恒定置于首位。
3. 取消「显示」复选框即可隐藏对应菜单；子菜单需先点击行首的 `▸` 展开。隐藏只影响后台菜单显示，不删除菜单注册与权限。
4. 点击「保存菜单设置」（AJAX action `admin_kit_save_menu_customizer`）；成功后页面自动刷新，设置即时生效。点击「重置菜单设置」会删除全部菜单定制数据。
5. **受保护项**：「设置」顶级菜单与插件自身设置页 `admin-kit` 标记为 Protected，不能隐藏，防止锁死插件入口。
6. **限制**：顶级菜单支持拖拽与上下移动；二级菜单仅能在所属父菜单组内上下移动，不支持跨父菜单移动，也不支持拖拽。父菜单自身的条目恒定置顶且不参与排序——WordPress 以首个二级菜单决定顶级菜单的链接目标，挪动它会让顶级菜单跳到其它页面。菜单定制统一使用 `admin_kit_menu_customizer_settings` 单一数据源，旧版遗留数据首次打开时自动迁移。

## 6. 数据库、缓存与安全操作

### 6.1 数据库统计（只读）

插件**不提供**数据库备份、恢复或表优化功能。仪表盘仅通过 `admin_kit_dashboard_stats` 异步读取并显示只读统计：

| 统计项 | 返回字段 | 说明 |
|--------|----------|------|
| 数据库体积 | `database_size` | 格式化后的 `information_schema` 汇总值；不可用时显示 `Not available` |
| 瞬态数量 | `transients` | `wp_options` 中 transient 与 timeout 记录数 |
| 孤立文章元数据 | `orphaned_postmeta` | 无对应文章的 postmeta 数量 |
| 孤立分类元数据 | `orphaned_termmeta` | 无对应 term 的 termmeta 数量 |

这些统计不会修改数据库。需要备份、恢复或表优化时，请使用站点运维工具或数据库管理工具。

### 6.2 登录保护

| 功能 | 用户操作 | 注意 |
|------|----------|------|
| 图形验证码 | 登录页输入图片字符 | 需先在 Security 勾选 `login.login_captcha`；依赖 PHP GD。GD 缺失时 `Login_Captcha::init()` 不注册 `login_form` 与 `authenticate`，验证码**不显示也不强制校验**，不会拒绝请求；诊断项 `captcha_gd_missing` 仅提示 |
| 失败锁定 | 连续失败达到阈值后暂时锁定 | 勾选 `login.restrict_login_attempts` 后生效；计数键按 **IP + 用户名** 派生，使用固定窗口 TTL；阈值 `max_login_attempts`（1–20，默认 5）、`lockout_duration`（60–86400 秒，默认 300）；登录成功清除该 IP + 用户名的计数 |
| TOTP 2FA | 管理员勾选 `security.two_factor_auth` → 用户在个人资料页保存资料生成密钥 → 录入当前 6 位动态码完成启用 → 登录时输入密码与动态码/恢复码 | 启用后生成 8 个一次性恢复码（只展示一次）；user meta 为 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`；启用、停用与重新生成恢复码都要当前有效验证码或未使用恢复码 |
| 登录页定制 | 设置 LOGO/背景/标题 | 由 `login.*` 字段与 `Login_Style*` 组件注入 |

### 6.3 REST 限制与 CSP 边界

`security.restrict_rest_api` 在 `rest_api_init` 阶段注册 `rest_authentication_errors` 过滤，匿名请求返回 403（错误码 `rest_not_logged_in`），已登录用户不受影响。若需彻底关闭 REST，仍建议在服务器层额外限制。

运行期**不发送 Content-Security-Policy（CSP）**；不要将 CSP 当作本插件已实现的安全头，也不要依赖本插件满足 CSP 相关合规要求。

### 6.4 缓存后端与清理

1. 在 Performance 选项卡设置 `performance.cache_enabled` 与 `cache_expiration`（60–86400 秒，默认 3600）。
2. 三种后端（memory / database / file）由 `Cache` 模块统一分发；选择 file 时写入 `wp-content/uploads/admin-kit-cache/`，目录需可写。
3. 手动清空：删除 `uploads/admin-kit-cache/` 下的 `.cache` 文件即可；数据库缓存项前缀为 `admin_kit_cache_%`。
4. 过期项由 hourly WP-Cron 事件 `admin_kit_cache_cleanup` 回收；停用/卸载插件时事件会被注销。

### 6.5 诊断面板

1. 打开 Diagnostics 选项卡，确认 `diagnostics.enable_diagnostics=1`；`auto_run_diagnostics` 控制是否自动执行。
2. 6 项检查为 `php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`；报告缓存 12 小时。
3. 用 `severity_filter` 按严重级别过滤告警，`show_warnings` 控制告警展示。
4. `captcha_gd_missing` 仅提示 GD 不可用且验证码强制校验被跳过，不拒绝登录请求。
5. 结合 [`FAQ与故障排除.md`](FAQ与故障排除.md) §3 的 WordPress `WP_DEBUG`、浏览器 Network 与数据库核对方法定位问题；诊断结果不自动修改站点配置。

## 7. 保存、重置、导入导出与 AJAX

| 操作 | 结果 | 风险提示 |
|------|------|----------|
| 保存设置 | 写 `admin_kit_settings`；经递归消毒与 `admin_kit_update_settings` 过滤器 | 无 nonce/权限时不执行 |
| 重置设置 | 删除对应选项并回落默认 | 会丢失已有配置，请先导出 |
| 重置菜单 | 删除 `admin_kit_menu_customizer_settings`，恢复默认菜单顺序与显示状态 | 不可撤销，请先导出 |
| 导入菜单配置 | JSON 写入 `admin_kit_menu_customizer_settings` | 读键一致，导入即时生效 |

当前共 5 个 AJAX action，统一要求已登录且具备 `manage_options`；请求字段 `action`，nonce 字段名为 `_wpnonce`，nonce action 为 `admin_kit_ajax_nonce`，响应统一为 `{success, error_code?, message, data}`。

| AJAX action | 用途 | 关键参数 |
|-------------|------|----------|
| `admin_kit_save_menu_customizer` | 保存菜单定制 | `_wpnonce`、`settings` |
| `admin_kit_reset_menu_customizer` | 重置菜单定制 | `_wpnonce` |
| `admin_kit_export_menu_customizer` | 导出菜单定制 | `_wpnonce` |
| `admin_kit_import_menu_customizer` | 导入菜单定制 | `_wpnonce`、`import_data` |
| `admin_kit_dashboard_stats` | 异步读取只读仪表盘统计 | `_wpnonce` |

## 8. 文档版本控制与验证基线

| 文档版本 | 适用插件版本 | 日期 | 维护人 | 变更摘要 |
|----------|--------------|------|--------|----------|
| 1.8 | 2.0.1 | 2026-12-11 | Tanox | 同步 2.0.1：设置字段 33 个（常规新增「显示仪表盘小部件」开关），登录锁定 IP 支持 `admin_kit_client_ip` 过滤器（纯文档变更） |
| 1.7 | 1.11.2 | 2026-12-10 | Tanox | 同步 1.11.2 现行基线（Admin Kit / admin-kit、108/431、147/0、151/0、Plugin Check 0 发现），修正过期事实（纯文档变更，不 bump 插件版本） |
| 1.6 | 1.10.7 | 2026-12-09 | Tanox | 统一 6 Tab / 32 字段、5 个 AJAX action、`permissions.*`、GD 缺失不注册钩子、诊断 6 项、只读数据库统计与 CSP 边界；修正默认设置与验证基线 |
| 1.5 | 1.10.0 | 2026-12-07 | Tanox | 新增 Menu 菜单管理 Tab：拖拽排序、显示/隐藏、子菜单展开、受保护菜单与重置；设置页口径更新为六 Tab |
| 1.4 | 1.9.19 | 2026-12-02 | Tanox | 设置页改为五 Tab / 23 字段，Diagnostics 落地为健康自检与告警；补语义化 ID 清单；修正设置页入口为 `options-general.php?page=admin-kit` |
| 1.3 | 1.9.18 | 2026-12-01 | Tanox | 设置页改为四 Tab 口径；补齐登录防护开关（验证码/尝试限制/2FA 默认关闭）、锁定阈值与 2FA 资料页绑定流程 |
| 1.2 | 1.9.18 | 2026-11-25 | Tanox | 纠正旧版文档中的数据库备份/恢复描述，补充缓存后端与清理、诊断面板操作步骤；移除已过时的「菜单定制已知问题」标注 |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | OPT-001 落地后更新菜单定制保存/导入说明；REST 限制章节改为 403 语义 |
| 1.0 | 1.9.17 | 2026-11-25 | Tanox | 首版：角色权限表、操作流程图、四 Tab 详细步骤、数据库/安全操作与限制说明 |

> 2.0.0 发布门禁基线（文档记录，非本次文档修订实跑）：PHPUnit 109/435、PHPCS 151/0、lint 155/0、JS 6/0；覆盖率 29.78% 为非阻塞项。
