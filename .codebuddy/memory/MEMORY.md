# MEMORY.md — WPCleanAdmin 项目长期记忆

> **整理日期**：2026-12-09　|　**适用基线**：1.10.7
> **用途**：跨会话快速检索架构、决策、限制与待办。标注「已证实」的条目均有代码 / 提交 / CI 旁证；历史日期文件仅作过程记录，不作为当前事实依据。
> **权威来源**：开发规范 [`.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)；版本唯一源根 [`VERSION`](../../VERSION)；版本历史 [`CHANGELOG.md`](../../CHANGELOG.md)；未完成任务唯一来源 [`docs/tasks.md`](../../docs/tasks.md)。

## 1. 架构说明

| 层次 | 事实 | 依据 |
|------|------|------|
| 运行期入口 | `wp-clean-admin.php` → `plugins_loaded` → `Core::init`；`Core::init` 直接实例化并注册 `Security_Headers`、`Security_Hardening`、`Diagnostics_Health`，另由 `Module_Loader::safe_init()` 加载 `includes/modules/` 登记模块 | 引导主文件 / `class-wpca-core.php` / `class-wpca-module-loader.php` |
| 唯一权威体系 | `WPCleanAdmin\Modules\*`（`admin/` / `core/` / `utilities/`）；任务类普遍采用「主类 `require_once` + `use` 任务 trait」组合范式 | `includes/modules/` 实测 |
| 归档层 | `archive/legacy-includes-1.9.12/` 含 115 个 legacy 类，只读、不加载、不 `require`、不复制回插件目录 | E-1 决策 / `AGENTS.md` §2 |
| 目录边界 | 插件运行文件仅放 `wpcleanadmin/`；原型、文档、规范、CI 与社区模板放仓库根对应目录；唯一开发规范为 `.github/CONTRIBUTING.md`（根副本已于 fbb6085 有意删除，不恢复） | `AGENTS.md` §2 / fbb6085 |
| 设置数据源 | `wpca_settings`（按 group 嵌套，如 `wpca_settings[security][restrict_rest_api]`）；设置页 6 Tab（general/menu/cleanup/performance/security/diagnostics）、5 个 settings section、32 个字段；Menu 独立，菜单定制唯一键 `wpca_menu_customizer_settings`，旧键 `wpca_settings.menu_customizer` 首次读取时幂等迁移、不删旧数据 | OPT-001 / OPT-003 / 1.10.0–1.10.7 |
| 设置读取 | `wpca_get_settings()` 请求级记忆化（`$GLOBALS['wpca_settings_cache']`），`wpca_update_settings()` 写后失效；测试改选项后须显式 `wpca_flush_settings_cache()` | OPT-008 |
| 缓存 | `Cache` 统一分发 memory / database / file 三后端；file 目录 `wp-content/uploads/wpca-cache/`（防护文件 + 原子写入），过期项由 hourly cron `wpca_cache_cleanup` 回收；仪表盘统计接入缓存层 | OPT-006 / OPT-007 |
| 对外接口 | 仅 5 个 AJAX action（4 个菜单定制 + `wpca_dashboard_stats`）；nonce 字段 `_wpnonce`、nonce 名 `wpca_ajax_nonce`、能力 `manage_options`；**无 `wpca/v1` REST 路由** | OPT-001 / OPT-002 / 1.10.7 |
| 诊断 | `Diagnostics_Health` 6 项自检；报告 transient `wpca_health_report` 12h；设置页 Diagnostics Tab 按 `show_warnings` / `severity_filter` 输出 | 1.9.19 → 1.10.7 |
| 安全 | 当前响应头**不含 CSP**；GD 缺失时 `Login_Captcha::init()` 不注册 `login_form` / `authenticate` 钩子、不强制校验；2FA meta 为 `wpca_two_factor_enabled` / `wpca_two_factor_secret`；登录失败计数按「IP + 用户名」固定窗口，验证码 transient 按「IP + 浏览器指纹」隔离 | 1.10.2 / 1.10.7 |
| 数据库管理 | 没有备份、恢复、表优化功能；仅提供数据库体积与孤立数据等仪表盘只读统计 | 1.10.7 事实复核 |
| 函数桩 | `wpca-wordpress-stubs.php` 已拆为 `wpca-wordpress-stubs-*.php` 多分区；测试桩拆为 `wp-polyfill-*.php` 多文件，不再作为 200 行排除项 | A-3 / 1.10.7 |
| 发布 | CI workflow 成功 → `release.yml` 读取根 `VERSION` 并校验插件头/常量 → 从 `CHANGELOG.md` 生成结构化说明 → 打 tag 并上传 `wp-clean-admin-v<版本>.zip`；WordPress.org 部署为 opt-in | `release.yml` / `docs/版本管理规范.md` |

## 2. 核心决策（按主题）

| 决策 | 结论 | 时间 / 版本 | 可信度 |
|------|------|-------------|--------|
| E-1 架构定论 | `Modules\*` 为运行期唯一权威体系；legacy 死代码归档至 `archive/legacy-includes-1.9.12/`，只读 | 2026-11-05 / 1.9.12–1.9.13 | 已证实（代码 + 提交） |
| E-2 资源抽离 | 设置页内联 CSS/JS 抽至 `assets/`，由 `Settings_Styles` / `Settings_Scripts` 注入 | 2026-11-07 / 1.9.17 | 已证实（代码） |
| A-3 治理拆分 | >200 行源文件拆为任务 trait / 组合 trait；1.10.7 复核为 **0 个超限文件、0 个登记排除项**，统计含 `wpcleanadmin/` 与 `tools/`、排除 `vendor/`；函数桩拆为 `wpca-wordpress-stubs-*.php` 多分区 | 2026-11-07 / 1.9.16 → 2026-12-09 / 1.10.7 | 已证实（原始行数复测） |
| 默认设置单一来源 | `wpca_default_settings()` + `wpca_merge_settings()`（递归深合并）；激活 / `Core_Settings` / 校验共用 | 2026-12-02 / 1.9.19 | 已证实（代码 + 单测） |
| 诊断能力 | 新增 Diagnostics Tab 与 `Diagnostics_Health`，1.10.7 为 6 项自检；12h transient `wpca_health_report` | 2026-12-02 / 1.9.19 → 1.10.7 | 已证实（代码 + 单测） |
| OPT-001 单一数据源 | 菜单定制读写统一到 `wpca_menu_customizer_settings`，4 个菜单定制 AJAX action 无条件注册（1.10.3 起另有 `wpca_dashboard_stats`，合计 5 个），旧键幂等迁移 | 2026-11-25 / 1.9.18 → 1.10.3 | 已证实（CI 全绿） |
| OPT-002 响应契约 | 统一 `Response` DTO；1.10.7 为 5 个 AJAX action，`Response::send()` 有 `wp_json_encode()` 降级兜底 | 2026-11-25 / 1.9.18 → 1.10.7 | 已证实（代码 + CI） |
| OPT-007 缓存迁出 | 文件缓存从插件目录迁至 `uploads/wpca-cache/`，插件目录不再需要写权限 | 2026-11-25 / 1.9.18 | 已证实（代码） |
| OPT-008 请求级记忆化 | `wpca_get_settings()` 缓存 + 写路径失效；测试必须显式 flush，否则出现跨用例污染 | 2026-11-25 / 1.9.18 | 已证实（CI 失败后修复） |
| 质量门禁策略 | PHPCS 已转阻塞门禁（140 文件 0 违规，含引导主文件与 `uninstall.php`）；覆盖率 22.79% 仍为非阻塞基线；JS 语法检查 7 文件 0 失败 | 2026-12-09 / 1.10.7 | 已证实（CI / 本地实跑） |
| 版本源 | 根 `VERSION` 是唯一人工编辑入口；插件头 `Version:`、`WPCA_VERSION`、`readme.txt`、`@version`、文档基线均为派生声明；只改 `VERSION` 后运行 `php tools/version-sync.php --write`，只读校验失败即阻断 CI | 2026-12-03 / 1.9.19 → 1.10.7 | 权威规范 |
| 菜单管理 Tab（1.10.0） | 设置页新增 Menu Tab，支持菜单树快照、拖拽排序、显示/隐藏、受保护菜单；子菜单回写缺陷于 1.10.3 修复 | 2026-12-07 / 1.10.0 → 1.10.3 | 已证实（代码 + 真机） |
| 安全 / 设置加固（1.10.2） | 安全头按后台/登录/前台/REST 分别发送且不含 CSP；GD 缺失不强制验证码；2FA 密钥 160 bit；部分设置更新不再清空其它分组；菜单排序不再覆盖 hookname | 2026-12-08 / 1.10.2 | 已证实（代码 + 真机） |
| 发布与界面（1.10.4–1.10.6） | WordPress.org SVN 部署改为 opt-in；新增 plugin-check 非阻塞基线；设置页回归 WP 原生风格；中文显示名统一为「后台优化」 | 2026-12-09 / 1.10.4–1.10.6 | 已证实（代码 + 变更记录） |
| 1.10.7 安全与验证修复 | 数值字段无条件按 `min` / `max` 钳制；登录失败计数改为 IP+用户名固定窗口；验证码改 IP+指纹；`uninstall.php` 三条 DELETE 使用 `$wpdb->prepare()`；补齐插件头描述译文；PHPCS 扩面至 140 文件 0 违规 | 2026-12-09 / 1.10.7 | 已证实（单测 + CI） |
| 插件名空白根因 | 旧 zh_CN `.mo` 将 `WP Clean Admin` 翻译为空；现由 zh_CN 条目提供中文显示名「后台优化」，英文品牌保留 | 2026-12-07 / 1.9.21 → 1.10.6 | 已证实（MO 解析 + polib） |
| CSS 治理 | `wpca-admin.css` 拆布局 + `wpca-components.css`；`wpca-settings.css` 拆基础 + `wpca-settings-responsive.css`；设置页样式回归 WP 原生风格 | 2026-12-07 / 1.9.21 → 1.10.6 | 已证实（行数 + 解析） |

## 3. 关键事实速查（时效敏感）

| 事实 | 当前值 | 核实时效 | 来源 |
|------|--------|----------|------|
| 插件版本 | **1.10.7** | 2026-12-09 | 根 `VERSION` |
| 最新已知提交 | `fbb6085`（有意删除根 `CONTRIBUTING.md`，唯一规范迁至 `.github/CONTRIBUTING.md`） | 2026-12-09 | `git rev-parse --short HEAD` |
| 验证基线 | PHPUnit **96 tests / 404 assertions**；PHPCS **140 文件 0 违规**；PHP lint **144 文件 0 失败**（含 `tools/`、排除 `vendor/`）；JS **7 文件 0 失败** | 2026-12-09 | `CHANGELOG.md` 1.10.7 |
| 覆盖率 | **22.79%（862/3783 statements）**，非阻塞；阈值 70% | 2026-12-09 | `CHANGELOG.md` / `docs/tasks.md` |
| 最低 PHP / WordPress | 7.4 / 5.0 | 2026-12-09 | 插件头 / `composer.json` |
| 运行时入口 | `wp-clean-admin.php` → `plugins_loaded` → `Core::init`；安全头/加固/诊断直接注册，modules 由 `Module_Loader` 加载 | 2026-12-09 | 引导主文件 |
| 长期分支 | 仅 `main`（无 `develop`） | 2026-12-09 | `.github/CONTRIBUTING.md` §6 |
| >200 行治理 | **0 个超限文件、0 个登记排除项**；统计排除 `vendor/` | 2026-12-09 | 原始行数复核 |
| 未完成任务 | **当前 7 项**（以 `docs/tasks.md` 为准；2026-12-09 速览） | 2026-12-09 | `docs/tasks.md` |
| 本机 PHP / Composer | 全局无 `php` / `Composer`；`.tmp/php/php.exe` 为临时便携运行时，不保证常驻 | 2026-12-09 | 环境探测 |
| git 身份 | 本机已配置 `Sut <xepinchan@qq.com>`；无需一次性 `-c user.name/-c user.email` | 2026-12-09 | `git config` |
| 推送代理 | 推送 GitHub 仍需代理 `http://192.168.10.100:20172` | 2026-12-09 | 网络实测 |
| 临时目录 | 统一 `.tmp/`（不是 `tmp/`），已 gitignore；`.tmp/php/` 属临时运行时 | 2026-12-09 | `.gitignore` / `docs/临时文件管理规范.md` |

## 4. 已知限制（当前版本实际存在，非待办）

1. **2FA 无恢复码**：丢失绑定只能通过数据库清除 user meta 或由管理员恢复。
2. **REST 限制不是安全边界**：仅拦截 REST API；彻底关闭仍需在服务器层限制，且插件不提供 `wpca/v1` REST 路由。
3. **验证码依赖 GD**：GD 缺失时不注册 `login_form` / `authenticate` 钩子，既不显示也不强制校验；这是有意降级，不是拒绝所有登录请求。
4. **数据库管理边界**：没有备份、恢复或表优化功能，仅提供数据库体积与孤立数据的仪表盘只读统计。
5. **多站点未做统一配置验证**：设置按站点存各自 `wpca_settings`，需逐站验证。
6. **对外接口仍是 AJAX**：`docs/openapi.yaml` 描述的是 5 个 AJAX action 的契约，不代表存在自定义 REST 路由。
7. **覆盖率仍非阻塞**：22.79% 低于 70% 阈值；PHPCS 已清零并转阻塞，不再把「PHPCS 未清零」列为当前限制。
8. **安全头不含 CSP**：当前刻意不注入 `Content-Security-Policy`，避免破坏 WordPress 后台内联脚本；新增安全头时须保持该边界。
9. **2FA meta 依赖固定键**：`wpca_two_factor_enabled` / `wpca_two_factor_secret` 为当前唯一绑定存储，迁移或清理需同步处理。

## 5. 后续待办（唯一来源：`docs/tasks.md`）

> 禁止在本文件或其他文档维护第二份任务清单；本表仅为跨会话速览，**状态与项数以 `docs/tasks.md` 为准**。2026-12-09 当前为 **7 项**，变更后先改 `docs/tasks.md` 再按需回写。

| 分类 | 任务 | 说明 |
|------|------|------|
| P0 | VERIFY-005、VERIFY-009 | 工具链实跑与覆盖率报告；登录防护计时边界和资料页启用/停用真机链路 |
| P1 | TASK-DOC-012A、WPORG-001 | 覆盖率达标后转阻塞门禁；WordPress.org 首次提交、审核与 SVN 凭据配置 |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测、视频教程录制 |

## 6. 时间线（精简）

| 日期 | 关键事件 |
|------|----------|
| 2026-09-13 | 1.9.0 修复命名空间冲突、2FA 绕过、权限校验等 P0；PHP 要求升至 7.4 |
| 2026-11-05 | E-1 归档 legacy 死代码；组合 trait 范式确立（1.9.11–1.9.13） |
| 2026-11-07 | 1.9.17：E-2 资源抽离、A-3 拆分收官 |
| 2026-11-25 | 1.9.18：OPT-001~012 落地、治理复核、英文镜像补齐；CI 修复后全绿 |
| 2026-12-02 | 1.9.19：Diagnostics Tab、默认设置单一来源、>200 行文件清零、版本 bump |
| 2026-12-07 | 1.9.20–1.9.21：版本源收敛到根 `VERSION`；修复插件列表名称空白，移除严格 CSP；SEO/GEO 基线建立 |
| 2026-12-07 | **1.10.0**：Menu Tab 落地，菜单树快照、拖拽排序、显示/隐藏与受保护菜单 |
| 2026-12-08 | **1.10.2**：安全头分区、GD 缺失不强制验证码、2FA 密钥升级、设置部分更新保留、菜单排序修复 |
| 2026-12-09 | **1.10.3**：Menu Tab 子菜单隐藏后无法保存的缺陷修复；真机验证 5 个 AJAX action 与六 Tab |
| 2026-12-09 | **1.10.4–1.10.5**：WordPress.org opt-in 部署与 plugin-check；设置页控制台式响应式布局 |
| 2026-12-09 | **1.10.6**：设置页回归 WP 原生风格；中文显示名改为「后台优化」 |
| 2026-12-09 | **1.10.7**：数值钳制、登录复合键与固定窗口、验证码指纹隔离、SQL 参数化、译文回归；验证基线 96/404、PHPCS 140/0、lint 144/0、JS 7/0；fbb6085 删除根 CONTRIBUTING 副本 |

## 7. 环境与协作约束

- **PHP 运行时**：全局 `where php` / `where composer` 失败；仅 `.tmp/php/php.exe` 便携运行时可用且不保证常驻；PHP 改动需 CI 或可用运行时验证，不得声称未执行的测试通过。
- **git 身份**：本机已配置 `Sut <xepinchan@qq.com>`；提交使用既有配置即可，不为身份伪造一次性参数。
- **推送代理**：github.com:443 直连失败；推送使用 `git -c http.proxy=http://192.168.10.100:20172 -c https.proxy=http://192.168.10.100:20172 push origin main`。
- **并发会话**：外部轮次可能在工具调用之间改盘 / 提交；动手前和提交前都实查 `git log` / `git status`，避免 `git add -A` 捕获他人改动或临时产物。
- **行数口径**：>200 行以**原始行数**为准；`Measure-Object -Line` 跳过空行会漏判；统计包含 `tools/`、排除 `vendor/`。
- **临时文件**：一律放 `.tmp/`（已 gitignore，如 `.tmp/php/php.exe`）并在会话结束按需要清理；禁止在仓库根散落探针脚本 / 输出。
- **PowerShell 陷阱**：`node -e` 外层用双引号、内层用单引号；`$null` 会被变量展开，删除该文件名需用字面量或工具传参。

## 8. 历史记录索引

`2026-08-07.md`、`2026-08-08.md`、`2026-08-12.md`、`2026-09-12.md`、`2026-09-13.md`、`2026-12-07.md` 为**当时过程记录**，含已被后续决策覆盖的说法（如「双体系并存」「版本 1.8.x/1.9.0」）。查阅须以本文件 §1–§5 与权威规范为准；这些文件只读，不删除、不改写。

## 9. 快速检索

| 想知道 | 看这里 |
|--------|--------|
| 编码 / 命名 / 目录 / 提交 / 分支 / 测试 / 发布规范 | [`.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)（唯一权威） |
| 文档格式、术语、索引、中英镜像对照 | [`docs/README.md`](../../docs/README.md) / [`docs/README.en.md`](../../docs/README.en.md) |
| 当前任务与技术债（唯一来源） | [`docs/tasks.md`](../../docs/tasks.md) |
| 已完成任务归档 | [`docs/tasks-done.md`](../../docs/tasks-done.md) |
| 版本变更历史（按新增/修改/修复分组） | [`CHANGELOG.md`](../../CHANGELOG.md) |
| 功能现状与流程图 | [`docs/功能模块说明.md`](../../docs/功能模块说明.md) |
| 用户操作 / 安装 / 常见问题 | [`docs/user-guide.md`](../../docs/user-guide.md) / [`docs/安装部署指南.md`](../../docs/安装部署指南.md) / [`docs/FAQ与故障排除.md`](../../docs/FAQ与故障排除.md) |
| AI 助手工作指南与目录边界 | [`AGENTS.md`](../../AGENTS.md) |
| 测试基线与验收口径 | [`docs/测试计划.md`](../../docs/测试计划.md) |
| 版本同步工具与受管声明 | [`tools/version-sync.php`](../../tools/version-sync.php) / [`docs/版本管理规范.md`](../../docs/版本管理规范.md) |
