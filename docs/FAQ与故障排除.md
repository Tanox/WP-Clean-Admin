# Admin Kit FAQ 与故障排除指南

> **适用基线**：3.1.0　|　**更新日期**：2026-12-10　|　**状态**：用户文档
> 中文显示名为「Admin Kit」，设置入口为 **设置 > Admin Kit / Admin Kit**。前置阅读：[`安装部署指南.md`](安装部署指南.md)、[`user-guide.md`](user-guide.md)。本文列出**当前版本已知现象**；缺陷跟踪见 [`优化建议.md`](优化建议.md) 与 [`tasks.md`](tasks.md)。

## 目录

- [1. 常见问题（FAQ）](#1-常见问题faq)
- [2. 故障排除矩阵](#2-故障排除矩阵)
- [3. 诊断与日志方法](#3-诊断与日志方法)
- [4. 紧急恢复](#4-紧急恢复)
- [5. 提交问题前检查清单](#5-提交问题前检查清单)
- [6. 文档版本控制](#6-文档版本控制)

---

## 1. 常见问题（FAQ）

**Q1：插件激活后在哪里配置？**
后台 → **设置 > Admin Kit / Admin Kit**，包含 General / Menu / Cleanup / Performance / Access / Security / Login / Diagnostics 八个选项卡。七个设置 Tab 合计 33 个字段，Menu 为独立渲染的菜单管理界面。插件列表也有 Settings 快捷链接（`admin-kit.php`）。

**Q2：为什么开启菜单定制后看不到变化？**
先在「设置 > Admin Kit / Admin Kit → Menu」确认目标菜单的「显示」已勾选、排序已保存；「设置」顶级菜单与插件设置页是受保护项，无法隐藏。当前 5 个 AJAX action 中，菜单定制器 4 个（`admin_kit_save_menu_customizer`、`admin_kit_reset_menu_customizer`、`admin_kit_export_menu_customizer`、`admin_kit_import_menu_customizer`）无条件注册，仪表盘统计 `admin_kit_dashboard_stats` 为第 5 个。菜单数据统一以 `admin_kit_menu_customizer_settings` 为**唯一数据源**，旧版 `admin_kit_settings.menu_customizer` 数据首次读取时幂等迁移。若仍无变化，请确认浏览器 Network 中 `admin-ajax.php` 返回 `success:true`，并清空对象缓存后重试。

**Q3：设置保存后没有立即生效？**
设置写入 `admin_kit_settings`，由下一次请求通过 `admin_kit_get_settings()` 读取（请求级记忆化，写路径自动失效缓存）。若站点使用对象缓存插件，请刷新其缓存。字段回显优先读取嵌套 `admin_kit_settings[group][id]`，缺失时回退独立 option，表单 `name` 亦同步（OPT-003）。

**Q4：登录验证码图片不显示？**
先确认 Security 选项卡已勾选 `login.login_captcha`（默认关闭，未开启时登录页不出现验证码）。已开启仍不显示，则检查 PHP GD 扩展：**GD 不可用时 `Login_Captcha::init()` 不注册 `login_form` 与 `authenticate` 钩子**，验证码既不会显示也不会强制校验，**不会拒绝登录请求**；诊断项 `captcha_gd_missing` 仅作提示，避免把用户锁在登录页外。安装 GD 后重启 Web 服务并重试（见 `modules/admin/classes/class-admin-kit-login-captcha.php`）。

**Q5：开启 2FA 后无法登录怎么办？**
先确认该用户已在个人资料页完成绑定（保存资料生成密钥 → 录入当前 6 位动态码启用）。登录时输入密码后按提示填入验证器 App 的 6 位动态码，或使用一个未使用的恢复码；表单 nonce 字段为 `admin_kit_nonce`。启用 2FA 后会自动生成 8 个一次性恢复码，只展示一次，请立即保存；若丢失验证器，可用恢复码登录，或在个人资料页凭当前动态码/恢复码重新生成。管理员也可在用户资料页重置该账号的 2FA。

**Q6：文件缓存异常或内容陈旧？**
文件缓存目录为 `wp-content/uploads/admin-kit-cache/`（含 `index.php` 与 `.htaccess` 防护），写入采用临时文件 + `rename()` 原子替换，清理交由 hourly cron 承担。删除该目录下的 `.cache` 文件即可清空；读取时损坏或旧序列化文件会被自动丢弃。频繁异常时把 `performance.cache_enabled` 关掉，或改用其他缓存后端。旧目录 `AdminKit/cache/` 可手动删除。

**Q7：为什么匿名 REST 请求仍可访问？**
`security.restrict_rest_api` 在 `rest_api_init` 阶段注册 `rest_authentication_errors`，匿名请求返回 `403`（错误码 `rest_not_logged_in`），已登录用户不受影响（OPT-005）。该开关只拦截 REST API，**不要将其作为唯一安全边界**；需要彻底关闭时仍建议在服务器层额外限制。

**Q8：卸载插件后还有残留数据吗？**
`uninstall.php` 删除 `admin_kit_%` options、transients 与 usermeta，并清理 WP-Cron 事件、文件缓存目录（`uploads/admin-kit-cache`）与插件日志目录内容。插件**不提供数据库备份功能，也不生成备份文件**；如需留存配置，请在卸载前自行导出 `admin_kit_settings` 与 `admin_kit_menu_customizer_settings`。站点级数据库备份请使用运维工具。

**Q9：多站点（Multisite）能用吗？**
`Helpers::is_network_activated()` 提供网络激活检测；设置按站点存入各自 `admin_kit_settings`。请逐站验证角色、菜单与登录保护，不要假设网络级统一配置已实现。

**Q10：如何确认 AJAX 请求被正确鉴权？**
打开浏览器开发者工具 Network，检查 `admin-ajax.php` 请求：请求字段 `action` 指定 5 个 action 之一，nonce **字段名**为 `_wpnonce`，nonce **动作串**为 `admin_kit_ajax_nonce`，能力要求 `manage_options`。响应统一为 `{success, error_code?, message, data}` DTO：无 nonce 返回 `{"success":false,"error_code":1007,"message":"Invalid nonce","data":{}}`，权限不足返回 `error_code:1002`（`Insufficient permissions`）。

**Q11：仪表盘统计做了什么？会修改数据库吗？**
`admin_kit_dashboard_stats` 异步读取数据库体积（`database_size`）、transients 数量（`transients`）、孤立 postmeta（`orphaned_postmeta`）与孤立 termmeta（`orphaned_termmeta`），结果经插件缓存层缓存。统计是**只读**的，不执行备份、恢复或表优化；如需这些操作请使用站点运维工具。

**Q12：如何知道某个功能是否启用？**
查看 `admin_kit_settings` 选项（数据库 `wp_options` 或 `admin_kit_get_settings()`）；权限项在 `permissions.*`（限制后台访问、限制指定页面、页面列表、限制特权功能），激活默认值见 [`安装部署指南.md`](安装部署指南.md) §4.2。

**Q13：从旧版本升级后，菜单与缓存数据会怎样？**
菜单定制数据会在首次读取时从 `admin_kit_settings.menu_customizer` **幂等迁移**到 `admin_kit_menu_customizer_settings`，旧数据保留不删除；插件激活时的默认设置不会覆盖已有值。文件缓存已迁至 `uploads/admin-kit-cache/`，旧目录 `AdminKit/cache/` 不再使用，可在确认后手动删除。若升级后定制项未生效，先清空对象缓存再重试（见 Q2）。

**Q14：插件是否发送 CSP 安全头？**
不发送。运行期没有 Content-Security-Policy 输出，不要将 CSP 当作已实现安全头或据此判断站点合规状态。

## 2. 故障排除矩阵

| 现象 | 可能原因 | 检查方法 | 处置 | 参考 |
|------|----------|----------|------|------|
| 设置页空白 / JS 报错 | 资源未加载 | Network 检查 `assets/js/admin-kit-settings.js`、`assets/css/admin-kit-settings.css` 是否 200 | 确认插件目录名为 `admin-kit`，重新上传完整包 | 安装部署 §2 |
| 保存 AJAX 返回 `Invalid nonce` | nonce 过期或未传 `_wpnonce` | Network 查看请求载荷 | 刷新设置页重新获取 nonce | API 文档 §2 |
| 保存 AJAX 返回 `Insufficient permissions` | 当前用户无 `manage_options` | 检查用户角色 | 使用管理员账号 | 用户指南 §1 |
| 菜单定制保存成功但无效 | 对象缓存未刷新 / 迁移期数据未写入 | 对比 `admin_kit_menu_customizer_settings` 与 `admin_kit_settings`；查看 Network 响应 | 统一数据源并无条件注册 4 个菜单 action；清空对象缓存后重试 | Q2 |
| 隐藏菜单后找不到恢复入口 | 隐藏项仍在列表但未勾选「显示」 | 打开 Menu Tab 查看被隐藏项 | 勾选后保存；受保护项无法隐藏 | 用户指南 §5 |
| 验证码不显示 | 开关未开启 / GD 缺失 | Security 页确认 `login.login_captcha`；`php -m \| grep gd` 或主机面板 | 勾选开关并安装 GD；GD 缺失时不会显示也不会校验，诊断 `captcha_gd_missing` 仅提示 | FAQ Q4 |
| 文件缓存反复失效 | 目录不可写 / 旧序列化文件 | 检查 `uploads/admin-kit-cache/` 权限与文件内容是否 JSON | 赋写权限或关闭内置缓存；旧 `AdminKit/cache/` 可删除 | FAQ Q6 |
| REST 限制无效 | 开关未开启 / 服务器层另有放行 | 直接请求 `/wp-json` 观察状态码 | 匿名请求返回 403；仍建议服务器层额外限制 | Q7 |
| 诊断提示 `captcha_gd_missing` | 已开启验证码但 GD 不可用 | 查看 Diagnostics 告警与 `php -m` | 安装 GD；不安装也不会拒绝登录，仅跳过验证码 | FAQ Q4 |
| 卸载后残留 `admin_kit_*` 数据 | 卸载未覆盖自定义键 | SQL `SELECT option_name FROM wp_options WHERE option_name LIKE 'admin_kit_%'` | 手动删除（先备份） | FAQ Q8 |
| 设置字段回显旧值 | 对象缓存未刷新 | 保存后刷新对比数据库值 | 读取嵌套 `admin_kit_settings[group][id]`；清空缓存后重试 | FAQ Q3 |
| 同一字段在多个 Tab 重复出现 | 旧版本 `do_settings_sections` 每 Tab 重复调用 | 检查页面 HTML id 重复 | 当前每个设置 Tab 通过独立 page slug 唯一渲染 | OPT-009 |

## 3. 诊断与日志方法

1. **WordPress 调试**：在 `wp-config.php` 设置 `WP_DEBUG=true`（生产环境请勿长期开启），插件错误经 `Error_Handler` 与 `admin_kit_log()` 写入 PHP 错误日志。
2. **插件诊断页**：Diagnostics 选项卡列出 6 项检查（`php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`）；报告缓存 12 小时，`diagnostics.show_warnings` 与 `severity_filter` 控制展示。
3. **浏览器开发者工具**：检查控制台错误、Network 中 `admin-ajax.php` 请求与响应、设置页语义 ID（`admin-kit-settings-tabs` 等）。
4. **数据库核对**：`wp_options` 中查询 `admin_kit_%`；缓存项前缀 `admin_kit_cache_%`；用户元数据前缀 `admin_kit_`；2FA 使用 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`。
5. **自动加载冒烟测试**：`tests/PluginAutoloadSmokeTest.php` 检查类可加载（需 PHP 环境，由 CI 执行）。
6. **版本核对**：根目录 `VERSION` 是唯一版本源，`AdminKit/admin-kit.php` 的 `Version:` 与 `ADMIN_KIT_VERSION` 由 `tools/version-sync.php --write` 同步；运行 `php tools/version-sync.php` 校验一致性。版本历史见 `CHANGELOG.md`。

## 4. 紧急恢复

| 场景 | 步骤 |
|------|------|
| 插件导致后台不可用 | 将 `wp-content/plugins/admin-kit` 目录改名（如 `admin-kit.disabled`），WordPress 会自动停用；随后排查 |
| 数据库异常写入 | 从站点备份恢复 `wp_options` 中 `admin_kit_%` 记录；或执行 `DELETE FROM wp_options WHERE option_name LIKE 'admin_kit_%'`（**先由运维工具备份**）。插件本身不提供数据库备份/恢复 |
| 登录被 2FA 锁定 | 优先使用未使用的恢复码登录；仍无法登录时由管理员在用户资料页重置 2FA，或通过数据库清除对应 user 的 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`（先备份） |
| AJAX 全面失败 | 检查 `admin-ajax.php` 是否可访问、nonce 字段名是否为 `_wpnonce`、动作串是否为 `admin_kit_ajax_nonce`、是否使用管理员账号 |
| 升级后异常 | 按 [`安装部署指南.md`](安装部署指南.md) §7 回滚插件目录与站点数据库备份 |

## 5. 提交问题前检查清单

- [ ] 根 `VERSION` 与插件头 `Version:`、`ADMIN_KIT_VERSION` 一致（`php tools/version-sync.php` 通过），包完整（含 `includes/modules/`、`uninstall.php`）
- [ ] 已按 FAQ 与故障排除矩阵自查
- [ ] 记录 WordPress/PHP/MySQL 版本、浏览器、复现步骤、Network 响应体
- [ ] 明确区分“已知限制”与新问题
- [ ] 新问题按 [`tasks.md`](tasks.md) 格式登记（优先级、责任人、计划时间）

## 6. 文档版本控制

| 文档版本 | 适用插件版本 | 日期 | 维护人 | 变更摘要 |
|----------|--------------|------|--------|----------|
| 1.9 | 3.1.0 | 2026-12-12 | Tanox | 新增 2FA 一次性恢复码：启用时生成 8 个、登录可替代动态码、资料页可重新生成、停用/重置时清除；更新紧急恢复路径 |
| 1.8 | 2.0.1 | 2026-12-11 | Tanox | 同步 2.0.1：设置字段 33 个（常规新增「显示仪表盘小部件」开关），登录锁定 IP 支持 `admin_kit_client_ip` 过滤器（纯文档变更） |
| 1.7 | 1.11.2 | 2026-12-10 | Tanox | 同步 1.11.2 现行基线（Admin Kit / admin-kit、108/431、147/0、151/0、Plugin Check 0 发现），修正过期事实（纯文档变更，不 bump 插件版本） |
| 1.6 | 1.10.7 | 2026-12-09 | Tanox | 修正 GD 缺失行为、CSP 边界、2FA meta、卸载清理、多站点、只读数据库统计与 5 个 AJAX action 口径 |
| 1.5 | 1.10.0 | 2026-12-07 | Tanox | 补充 Menu 菜单管理 Tab、隐藏后恢复与受保护菜单说明 |
| 1.4 | 1.9.19 | 2026-12-02 | Tanox | 设置页第五 Tab「Diagnostics」落地：诊断开关、12h 报告缓存与 `#admin-kit-health-notice` 告警；设置页入口修正为 `options-general.php?page=admin-kit` |
| 1.3 | 1.9.18 | 2026-12-01 | Tanox | 同步登录防护口径：Q4/Q5 与故障矩阵改为「开关默认关闭 + 资料页绑定 2FA」；验证码缺失原因补充未开启开关 |
| 1.2 | 1.9.18 | 2026-11-25 | Tanox | 新增升级后数据迁移问答（Q13）；修正 Q5 中错误的 OPT-004 交叉引用；补充「当前版本不提供 2FA 恢复码」事实 |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | OPT-001/003/005/007/010/012 落地后更新对应问答与矩阵条目（菜单定制、字段回显、REST 限制、文件缓存目录、仪表盘统计、卸载清理） |
| 1.0 | 1.9.17 | 2026-11-25 | Tanox | 首版：12 条 FAQ、故障排除矩阵、诊断方法、紧急恢复与提交清单 |
