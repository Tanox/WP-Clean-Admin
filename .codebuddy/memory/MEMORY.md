# MEMORY.md — WPCleanAdmin 项目长期记忆

> **整理日期**：2026-12-11　|　**适用基线**：2.0.1
> **用途**：跨会话快速检索架构、决策、限制与待办。标注「已证实」的条目均有代码 / 提交 / CI 旁证；历史日期文件仅作过程记录，不作为当前事实依据。
> **权威来源**：开发规范 [`.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)；版本唯一源根 [`VERSION`](../../VERSION)；版本历史 [`CHANGELOG.md`](../../CHANGELOG.md)；未完成任务唯一来源 [`docs/tasks.md`](../../docs/tasks.md)。

## 1. 架构说明

| 层次 | 事实 | 依据 |
|------|------|------|
| 品牌与入口 | 插件名 `Admin Kit Chan`，中文显示名「后台优化」，slug / 文本域 / 包目录均为 `admin-kit-chan`；入口 `AdminKitChan/admin-kit-chan.php` → `plugins_loaded` → `Core::init`，Core 直接注册 `Security_Headers`、`Security_Hardening`、`Diagnostics_Health`，另由 `Module_Loader::safe_init()` 加载 `includes/modules/` | 插件头 / 常量 / 引导主文件 |
| 唯一权威体系 | `WPCleanAdmin\Modules\*`（`admin/` / `core/` / `utilities/`）；任务类普遍采用「主类 `require_once` + `use` 任务 trait」组合范式 | `includes/modules/` 实测 |
| 归档层 | `archive/legacy-includes-1.9.12/` 含 115 个 legacy 类，只读、不加载、不 `require`、不复制回插件目录 | E-1 决策 / `AGENTS.md` §2 |
| 目录边界 | 插件运行文件仅放 `AdminKitChan/`；文档、规范、CI 与社区模板放仓库根对应目录；`prototype/` 已于 1.11.1 删除；唯一开发规范为 `.github/CONTRIBUTING.md`（根副本已删除，不恢复） | `AGENTS.md` §2 / 1.11.1 变更记录 |
| 设置数据源 | `wpak_settings`（按 group 嵌套）；设置页 8 Tab：`general` / `menu` / `cleanup` / `performance` / `access` / `security` / `login` / `diagnostics`，其中 7 个 settings section、Menu 独立渲染，共 33 字段；菜单定制唯一键 `wpak_menu_customizer_settings` | 1.11.0 字段分布 / `docs/tasks.md` |
| 设置读取 | `wpak_get_settings()` 请求级记忆化（`$GLOBALS['wpak_settings_cache']`），`wpak_update_settings()` 写后失效；测试改选项后须显式 `wpak_flush_settings_cache()` | OPT-008 |
| 缓存与日志 | 文件缓存默认 `uploads/wpak-cache/`，错误日志写 `uploads/wpak-logs/`，不再写插件目录或 `WP_CONTENT_DIR`；过期项由 hourly cron 回收 | 1.11.1 整改 |
| 对外接口 | 仅 5 个 AJAX action（4 个菜单定制 + `wpak_dashboard_stats`）；nonce 字段 `_wpnonce`、动作 `wpak_ajax_nonce`、能力 `manage_options`；**无 `wpak/v1` REST 路由** | OPT-001 / OPT-002 |
| 诊断 | `Diagnostics_Health` 6 项自检；报告 transient `wpak_health_report` 12h；Diagnostics Tab 支持严重级别过滤 | 1.9.19 → 2.0.0 |
| 安全 | 运行期不发送 CSP；GD 缺失时不注册 `login_form` / `authenticate` 验证码钩子；2FA meta 为 `wpak_two_factor_enabled` / `wpak_two_factor_secret`；登录失败计数按「IP + 用户名」固定窗口，验证码按「IP + 浏览器指纹」隔离 | 1.10.2 / 1.11.1 |
| 数据库管理 | 无备份、恢复或表优化；仅仪表盘只读统计数据库体积、transients、孤立 postmeta/termmeta | 事实复核 |
| 发布 | CI 全绿 → `release.yml` 读取根 `VERSION` 并校验插件头/常量 → 打包 `admin-kit-chan-v<版本>.zip` → 创建 Release；WordPress.org 为 opt-in，尚未首次提交 | `release.yml` / `docs/插件提交规范.md` |

## 2. 核心决策（按主题）

| 决策 | 结论 | 时间 / 版本 | 可信度 |
|------|------|-------------|--------|
| E-1 架构定论 | `Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读 | 2026-11-05 / 1.9.12–1.9.13 | 已证实（代码 + 提交） |
| E-2 资源抽离 | 设置页内联 CSS/JS 抽至 `assets/`，由 `Settings_Styles` / `Settings_Scripts` 注入 | 2026-11-07 / 1.9.17 | 已证实（代码） |
| A-3 治理拆分 | >200 行源文件拆为任务 trait / 组合 trait；2.0.0 复核为 **0 个超限文件、0 个登记排除项** | 2026-11-07 → 2026-12-10 | 已证实（原始行数复测） |
| 默认设置单一来源 | `wpak_default_settings()` + `wpak_merge_settings()` 递归深合并 | 2026-12-02 / 1.9.19 | 已证实（代码 + 单测） |
| OPT-001 单一数据源 | 菜单定制读写统一到 `wpak_menu_customizer_settings`，5 个 AJAX action，旧键幂等迁移 | 2026-11-25 → 1.10.3 | 已证实（CI 全绿） |
| OPT-002 响应契约 | 统一 `Response` DTO，`wp_json_encode()` 降级兜底 | 2026-11-25 / 1.9.18 | 已证实（代码 + CI） |
| 质量门禁策略 | PHPCS 与 Plugin Check 转阻塞；2.0.1 实测 PHPCS 153 文件 0 违规、PHPUnit 115 tests、Plugin Check 干净包 0 发现；覆盖率上次 29.78%，2.0.1 未复跑 | 2026-12-11 / 2.0.1 | 已证实（本地 + CI 口径） |
| 1.11.0 八 Tab 重排 | 新增 Access / Login，32 字段存储键不变；VERIFY-010 完成 1440px / 390px 复验 | 2026-12-09 / 1.11.0 | 已证实（真机） |
| 1.11.1 合规整改 | 更名 `Admin Clean Kit` / `admin-clean-kit`；删除外部二维码 URL、健康通知收敛、Plugin Check 清零；删除 `prototype/` | 2026-12-09 / 1.11.1 | 已证实（变更记录） |
| 1.11.2 再次更名 | 更名 `Admin Kit Chan` / `admin-kit-chan`，语言包重编译，真实 WP 冒烟通过 | 2026-12-10 / 1.11.2 | 已证实（变更记录） |
| 2.0.1 审核口径修复 | 后台小部件新增「显示仪表盘小部件」开关（关闭后不再注册）、登录锁定新增 `wpak_client_ip` 过滤器且只接受合法 IP、`Contributors` 改为 `sutchan`（账号仍未注册） | 2026-12-11 / 2.0.1 | 已证实（真机 + Plugin Check 0/0） |
| 版本源 | 根 `VERSION` 唯一人工编辑入口；插件头 `Version:`、`WPAK_VERSION`、`readme.txt`、`@version`、文档基线均为派生声明；`php tools/version-sync.php --write` 同步，只读校验阻断 CI | 2026-12-03 → 2.0.0 | 权威规范 |

## 3. 关键事实速查（时效敏感）

| 事实 | 当前值 | 核实时效 | 来源 |
|------|--------|----------|------|
| 插件版本 | **2.0.1** | 2026-12-11 | 根 `VERSION` |
| 最新已知提交 | `4ac0cc5`（docs: 同步文档中的验证基线至 2.0.0） | 2026-12-10 | `git rev-parse --short HEAD` |
| 验证基线 | PHPUnit **109 tests / 435 assertions**；PHPCS **151 文件 0 违规**；PHP lint **155 文件 0 失败**；JS **6 文件 0 失败**；Plugin Check **0 发现** | 2026-12-10 | `CHANGELOG.md` 2.0.0 / `docs/tasks.md` |
| 覆盖率 | **29.78%（1201/4033 statements）**，非阻塞，阈值 70% | 2026-12-10 | `docs/tasks.md` |
| 最低 PHP / WordPress | 7.4 / 5.0 | 2026-12-10 | 插件头 / `composer.json` |
| 运行时入口 | `admin-kit-chan.php` → `plugins_loaded` → `Core::init` | 2026-12-10 | 引导主文件 |
| 长期分支 | 仅 `main`（无 `develop`） | 2026-12-10 | `.github/CONTRIBUTING.md` §6 |
| >200 行治理 | **0 个超限文件、0 个登记排除项** | 2026-12-10 | `docs/tasks.md` |
| 未完成任务 | **6 项**（VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015） | 2026-12-10 | `docs/tasks.md` |
| 本机 PHP / Composer | 全局无 `php` / `composer`；`.tmp/php/php.exe`、`.tmp/composer-home/`、`AdminKitChan/vendor/bin/` 可用；`.tmp/wp-runtime/` + `.tmp/wp-cli.phar` 提供 WP 运行时 | 2026-12-10 | 环境探测 |
| git 身份 | 本机已配置 `Sut <xepinchan@qq.com>` | 2026-12-10 | `git config` |
| 推送代理 | GitHub 直连失败时使用 `http://192.168.10.100:20172` | 2026-12-10 | 历史网络实测 |
| 临时目录 | 统一 `.tmp/`（已 gitignore），会话产物用完即删 | 2026-12-10 | `.gitignore` / `docs/临时文件管理规范.md` |

## 4. 已知限制（当前版本实际存在，非待办）

1. **2FA 无恢复码**：丢失绑定只能通过数据库清除 user meta 或由管理员恢复。
2. **REST 限制不是安全边界**：仅拦截 REST API；插件不提供 `wpak/v1` 路由。
3. **验证码依赖 GD**：GD 缺失时不显示也不强制校验，属有意降级。
4. **数据库管理只读**：没有备份、恢复、表优化或实际清理功能。
5. **多站点未做统一配置验证**：设置按站点存各自 `wpak_settings`。
6. **覆盖率仍非阻塞**：29.78% 低于 70% 阈值；PHPCS 与 Plugin Check 已转阻塞。
7. **安全头不含 CSP**：刻意不注入，避免破坏 WordPress 后台内联脚本。
8. **2FA meta 固定键**：`wpak_two_factor_enabled` / `wpak_two_factor_secret` 为当前唯一绑定存储。

## 5. 后续待办（唯一来源：`docs/tasks.md`）

> 禁止在本文件或其他文档维护第二份任务清单；本表仅为跨会话速览，**状态与项数以 `docs/tasks.md` 为准**。2026-12-10 当前为 **6 项**。

| 分类 | 任务 | 说明 |
|------|------|------|
| P1 | VERIFY-005、TASK-DOC-012A、WPORG-001 | 覆盖率补测至 70% 并转阻塞门禁；WordPress.org 账号、素材、首次提交与 SVN 凭据 |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测、视频教程录制 |

## 6. 时间线（精简）

| 日期 | 关键事件 |
|------|----------|
| 2026-11-05 | E-1 归档 legacy 死代码；组合 trait 范式确立 |
| 2026-11-07 | 1.9.17：E-2 资源抽离、A-3 拆分收官 |
| 2026-11-25 | 1.9.18：OPT-001~012 落地、治理复核、英文镜像补齐 |
| 2026-12-02 | 1.9.19：Diagnostics Tab、默认设置单一来源 |
| 2026-12-07 | 1.10.0：Menu Tab 落地；1.10.1：SEO/GEO 基线；1.10.2–1.10.3 安全与菜单修复 |
| 2026-12-09 | 1.10.4–1.10.7：WP.org opt-in、原生风格、中文显示名、登录隔离与验证基线 |
| 2026-12-09 | 1.11.0：八 Tab / 7 section / 32 字段；1.11.1：`Admin Clean Kit`、Plugin Check 清零、删除 `prototype/` |
| 2026-12-10 | **1.11.2**：再次更名 `Admin Kit Chan` / `admin-kit-chan`，全量文档与记忆同步 |
| 2026-12-10 | **2.0.0**：全量 `wpca` → `wpak`，新增旧数据迁移与单元测试，MAJOR 发布 |

## 7. 环境与协作约束

- **PHP 运行时**：全局无 `php` / `Composer`；便携运行时与工具链位于 `.tmp/`、`AdminKitChan/vendor/bin/`，不保证常驻；PHP 改动以 CI 全绿为最终门禁。
- **git 身份**：本机已配置 `Sut <xepinchan@qq.com>`，无需一次性身份参数。
- **推送代理**：github.com:443 直连失败时使用 `-c http.proxy=http://192.168.10.100:20172 -c https.proxy=http://192.168.10.100:20172`；不要改 git config。
- **并发会话**：外部轮次可能在工具调用之间改盘；动手前和提交前实查 `git log` / `git status`，禁止 `git add -A` 盲提交。
- **提交授权**：未经用户明确要求不 commit / 不 push。
- **行数口径**：>200 行以原始行数为准，统计排除 `vendor/`。
- **临时文件**：一律放 `.tmp/` 并在会话结束删除本轮产物；禁止仓库根散落脚本。

## 8. 历史记录索引

`.codebuddy/memory/` 下历史日期文件为**当时过程记录**，含已被后续决策覆盖的说法（如旧品牌、旧版本、双体系并存）。查阅须以本文件 §1–§5、根 `AGENTS.md` 与权威规范为准；历史文件只读，不删除、不改写。

## 9. 快速检索

| 想知道 | 看这里 |
|--------|--------|
| 编码 / 命名 / 目录 / 提交 / 分支 / 测试 / 发布规范 | [`.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)（唯一权威） |
| 文档格式、术语、索引、中英镜像对照 | [`docs/README.md`](../../docs/README.md) / [`docs/README.en.md`](../../docs/README.en.md) |
| 当前任务与技术债（唯一来源） | [`docs/tasks.md`](../../docs/tasks.md) |
| 已完成任务归档 | [`docs/tasks-done.md`](../../docs/tasks-done.md) |
| 版本变更历史 | [`CHANGELOG.md`](../../CHANGELOG.md) |
| 功能现状与流程图 | [`docs/功能模块说明.md`](../../docs/功能模块说明.md) |
| 用户操作 / 安装 / 常见问题 | [`docs/user-guide.md`](../../docs/user-guide.md) / [`docs/安装部署指南.md`](../../docs/安装部署指南.md) / [`docs/FAQ与故障排除.md`](../../docs/FAQ与故障排除.md) |
| AI 助手工作指南与目录边界 | [`AGENTS.md`](../../AGENTS.md) |
| 测试基线与验收口径 | [`docs/测试计划.md`](../../docs/测试计划.md) |
| 版本同步工具与受管声明 | [`tools/version-sync.php`](../../tools/version-sync.php) / [`docs/版本管理规范.md`](../../docs/版本管理规范.md) |
