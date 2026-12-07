# MEMORY.md — WPCleanAdmin 项目长期记忆

> **整理日期**：2026-12-07　|　**适用基线**：1.9.21
> **用途**：跨会话快速检索架构、决策、限制与待办。标注「已证实」的条目均有代码 / 提交 / CI 旁证；历史日期文件仅作过程记录，不作为当前事实依据。
> **权威来源**：开发规范 `CONTRIBUTING.md`；版本历史 `CHANGELOG.md`；未完成任务 **唯一来源** `docs/tasks.md`。

## 1. 架构说明

| 层次 | 事实 | 依据 |
|------|------|------|
| 运行期入口 | `wp-clean-admin.php` → `plugins_loaded` → `WPCleanAdmin\Modules\Core\Classes\Core` → `Module_Loader::safe_init()` | 引导主文件 |
| 唯一权威体系 | `WPCleanAdmin\Modules\*`（`admin/` / `core/` / `utilities/`），任务类普遍采用「主类 `require_once` + `use` 任务 trait」组合范式 | `includes/modules/` 实测 |
| 归档层 | `archive/legacy-includes-1.9.12/` 含 115 个 legacy 类，只读、不加载、不 `require`、不复制回插件目录 | E-1 决策 / `AGENTS.md` §2 |
| 目录边界 | 插件运行文件仅放 `wpcleanadmin/`；原型（4 个静态文件）、文档、OpenSpec、CI 模板放仓库根对应目录 | `AGENTS.md` §2 |
| 设置数据源 | `wpca_settings`（按 group 嵌套，如 `wpca_settings[security][restrict_rest_api]`）；菜单定制独立且唯一键 `wpca_menu_customizer_settings`，旧键 `wpca_settings.menu_customizer` 首次读取时幂等迁移、不删旧数据 | OPT-001 / OPT-003 |
| 设置读取 | `wpca_get_settings()` 请求级记忆化（`$GLOBALS['wpca_settings_cache']`），`wpca_update_settings()` 写后失效；测试改选项后须显式 `wpca_flush_settings_cache()` | OPT-008 |
| 缓存 | `Cache` 统一分发 memory / database / file 三后端；file 目录 `wp-content/uploads/wpca-cache/`（防护文件 + 原子写入），过期项由 hourly cron `wpca_cache_cleanup` 回收；仪表盘统计已接入该缓存层，`performance.cache_enabled` / `cache_expiration` 真实生效 | OPT-006 / OPT-007 / 1.9.21 |
| 对外接口 | 仅 AJAX（4 个菜单定制 action 无条件注册，统一 `WPCleanAdmin\AJAX\Response` DTO）；**无 `wpca/v1` REST 路由** | OPT-001 / OPT-002 |
| 发布 | CI workflow 成功 → `release.yml` 读取根 `VERSION` 并校验插件头/常量 → 打 tag 并上传 `wp-clean-admin-v<版本>.zip` | `release.yml` / `docs/版本管理规范.md` |

## 2. 核心决策（按主题）

| 决策 | 结论 | 时间 / 版本 | 可信度 |
|------|------|-------------|--------|
| E-1 架构定论 | `Modules\*` 为运行期唯一权威体系；legacy 死代码归档至 `archive/legacy-includes-1.9.12/`，只读 | 2026-11-05 / 1.9.12–1.9.13 | 已证实（代码 + 提交） |
| E-2 资源抽离 | 设置页内联 CSS/JS 抽至 `assets/`，由 `Settings_Styles` / `Settings_Scripts` 注入，渲染行为不变 | 2026-11-07 / 1.9.17 | 已证实（代码） |
| A-3 治理拆分 | >200 行源文件拆为任务 trait / 组合 trait；1.9.19 复核后 **0 个超限文件、0 个登记排除项**（函数桩拆 5 分区、测试桩拆 2 文件、引导主文件 192 行） | 2026-11-07 / 1.9.16 → 2026-12-02 / 1.9.19 | 已证实（原始行数复测） |
| 默认设置单一来源 | `wpca_default_settings()` + `wpca_merge_settings()`（递归深合并）；激活 / `Core_Settings` / 校验共用，禁止再硬编码默认键 | 2026-12-02 / 1.9.19 | 已证实（代码 + 单测） |
| 诊断能力 | 第五 Tab「Diagnostics」+ `Diagnostics_Health` 5 项自检；12h transient `wpca_health_report`，`#wpca-health-notice` 按 `show_warnings` / `severity_filter` 输出 | 2026-12-02 / 1.9.19 | 已证实（代码 + 单测） |
| OPT-001 单一数据源 | 菜单定制读写统一到 `wpca_menu_customizer_settings`，4 个 AJAX action 无条件注册，旧键幂等迁移 | 2026-11-25 / 1.9.18 | 已证实（CI 全绿） |
| OPT-002 响应契约 | 统一 `Response` DTO，删除 3 个死 handler；JSON 结构种类 3→1 | 2026-11-25 / 1.9.18 | 已证实（代码 + CI） |
| OPT-007 缓存迁出 | 文件缓存从插件目录迁至 `uploads/wpca-cache/`，插件目录不再需要写权限 | 2026-11-25 / 1.9.18 | 已证实（代码） |
| OPT-008 请求级记忆化 | `wpca_get_settings()` 缓存 + 写路径失效；测试必须显式 flush，否则出现跨用例污染 | 2026-11-25 / 1.9.18 | 已证实（CI 失败后修复） |
| 质量门禁策略 | 覆盖率与 PHPCS 门禁先 `continue-on-error: true` 取基线，达标并清零后再转阻塞；避免阻塞自动发布 | 2026-11-25 / 1.9.18 | 已证实（CI 结果） |
| 版本源 | 根 `VERSION` 是唯一人工编辑入口；插件头 `Version:`、`WPCA_VERSION`、`readme.txt`、`@version`、文档基线均为派生声明；只改 `VERSION` 后运行 `php tools/version-sync.php --write`，只读校验失败即阻断 CI | 2026-12-03 / 1.9.19 | 权威规范 |
| 冗余清理 | 删除废弃 `update_versions.*`、未实现菜单树 JS、`Core_Settings`、legacy 加载器与无调用方法；`wpca-main.js` 仅保留全局 AJAX 错误提示；`tmp/` 与 PHPUnit 缓存随用随清 | 2026-12-07 / 1.9.20 | 已证实（代码 + lint） |
| 插件名空白根因 | 旧 zh_CN `.mo` 将 `WP Clean Admin` 翻译为空；品牌名不翻译，PO 删除该条目并重编译 en_US / zh_CN `.mo`，`translate()` 回退插件头原值 | 2026-12-07 / 1.9.21 | 已证实（MO 解析 + polib） |
| CSS 治理 | `wpca-admin.css` 拆布局 + `wpca-components.css`；`wpca-settings.css` 拆基础 + `wpca-settings-responsive.css`；设置样式 BOM 已移除 | 2026-12-07 / 1.9.21 | 已证实（行数 + 解析） |

## 3. 关键事实速查（时效敏感）

| 事实 | 当前值 | 核实时效 | 来源 |
|------|--------|----------|------|
| 插件版本 | **1.9.21** | 2026-12-07 | 根 `VERSION` |
| 已发布 tag | `v1.9.19`；`v1.9.21` 尚未创建 | 2026-12-07 | `git ls-remote --tags` |
| CI 状态 | 上一轮全绿；本轮修复后待 CI 复核 | 2026-12-07 | 待推送 |
| 最低 PHP / WordPress | 7.4 / 5.0 | 2026-11-25 | 插件头 / `composer.json` |
| 运行时入口 | `wp-clean-admin.php` → `plugins_loaded` → `Core` | 2026-11-25 | 引导主文件 |
| 长期分支 | 仅 `main`（无 `develop`） | 2026-11-25 | `CONTRIBUTING.md` §6 |
| >200 行排除项 | **0 个** | 2026-12-02 复测 | 原始行数统计 |
| 未完成任务 | 11 项（P0×4 / P1×4 / P2×3） | 2026-12-07 | `docs/tasks.md` |
| 英文镜像 | 8 份已交付 | 2026-12-07 | `docs/README.md` |
| 本机 PHP/Composer | `tmp/` 已清理；需要时临时下载便携 PHP 8.3 + `composer.phar`，用完删除 | 2026-12-07 | 环境探测 |
| 推送方式 | github.com:443 直连失败；一次性代理参数推送（见 §7） | 2026-11-25 复核 | 网络实测 |

## 4. 已知限制（当前版本实际存在，非待办）

1. **2FA 无恢复码**：丢失绑定只能通过数据库清除 user meta 或由管理员恢复（FAQ Q5）。
2. **REST 限制不是安全边界**：仅拦截 REST API；彻底关闭仍需在服务器层限制（FAQ Q7）。
3. **验证码依赖 GD**：缺失时图片生成被安全跳过，登录校验会拒绝无验证码请求（FAQ Q4）。
4. **卸载不清理备份**：`uninstall.php` 清 options / transients / usermeta / cron / 缓存与日志目录，但 `backups/` 需手动删除（FAQ Q8）。
5. **多站点未做统一配置验证**：设置按站点存各自 `wpca_settings`，需逐站验证（FAQ Q9）。
6. **两个 CI 门禁非阻塞失败**：PHPCS 存量告警、覆盖率低于 70%；不影响 workflow 成功与自动发布，但需完成 `TASK-DOC-012A/012B` 才能转阻塞。
7. **对外接口仍是 AJAX**：没有新增 REST 路由，`docs/openapi.yaml` 描述的是契约而非已暴露端点。
8. **PHPCS 未清零**：最后基线 827 errors / 178 warnings（可自动修复项待 CI 刷新），门禁 `continue-on-error`；转阻塞前按 `TASK-DOC-012B` 分批清理。

## 5. 后续待办（唯一来源：`docs/tasks.md`）

> 禁止在本文件或其他文档维护第二份任务清单；本表仅为跨会话速览，**状态与项数以 `docs/tasks.md` 为准**。变更任务先改 `docs/tasks.md`，再按需回写这里。

| 分类 | 任务 | 说明 |
|------|------|------|
| P0 | VERIFY-005 / VERIFY-001 / VERIFY-002 / VERIFY-009 | 工具链实跑与覆盖率、AJAX nonce 四态、菜单定制闭环、登录防护真机链路；均需 WordPress 运行时 |
| P1 | VERIFY-003 / VERIFY-004 / TASK-DOC-012A / TASK-DOC-012B | REST 匿名请求、字段回显实测；覆盖率与 PHPCS 门禁转阻塞 |
| P2 | VERIFY-006 / VERIFY-008 / B-T015 | 多站点复核、大表压测、视频教程录制 |

## 6. 时间线（精简）

| 日期 | 关键事件 |
|------|----------|
| 2026-09-13 | 1.9.0 修复命名空间冲突、2FA 绕过、权限校验等 P0；PHP 要求升至 7.4 |
| 2026-11-04 | 1.9.2 安全修复（路径遍历、反序列化、输入消毒）与首批 trait 拆分 |
| 2026-11-05 | E-1 归档 legacy 死代码；组合 trait 范式确立（1.9.11–1.9.13） |
| 2026-11-07 | 1.9.17：E-2 资源抽离、A-3 拆分收官 |
| 2026-11-08 | CI 全红根因链修复，自动发布 v1.9.17 |
| 2026-11-25 | 系统性文档体系完善（项目概述 / 安装部署 / 功能说明 / API + OpenAPI / FAQ / 优化建议 / 用户指南） |
| 2026-11-25 | **1.9.18**：OPT-001~012 落地、>200 行治理复核、英文镜像 6 份、视频脚本；CI 修复后全绿并自动发布 v1.9.18；使用说明与变更记录补强 |
| 2026-12-02 | **1.9.19**：诊断第五 Tab + `Diagnostics_Health` 落地、默认设置单一来源、设置页 URL/JS 修复、输入加固、原型对齐与语义化 ID、>200 行文件清零、版本 bump；本机 lint 119 文件 0 失败、PHPUnit 58/259 全绿、PHPCS 813/176 |
| 2026-12-07 | **1.9.20**：版本源收敛到根 `VERSION` 并建立 `version-consistency` CI；清理 `tmp/`、废弃版本脚本、未实现菜单树 JS、`Core_Settings`、legacy 加载器与无调用方法；`wpca-main.js` 精简；PHP lint 与 JS 语法检查通过 |

## 7. 环境与协作约束

- **无 PHP 运行时**：`where php` / `where composer` 失败；PHP 改动只能静态审阅 + 本地便携运行时 / CI 验证，提交信息标注「待 CI/PHP 环境验证」。
- **git 身份**：本机未配置 `user.name` / `user.email`；用一次性参数 `git -c user.name="Tanox" -c user.email="xepinchan@qq.com" commit ...`，不改配置。
- **推送代理**：github.com:443 直连超时；`git -c http.proxy=http://192.168.10.100:20172 -c https.proxy=http://192.168.10.100:20172 push origin main`。
- **并发会话**：外部轮次可能在工具调用之间改盘 / 提交；动手前和提交前都实查 `git log` / `git status`，提交只用 `git add` 指定文件，避免 `git add -A` 捕获他人改动或临时产物。
- **行数口径**：>200 行以**原始行数**为准；`Measure-Object -Line` 跳过空行会漏判。
- **临时文件**：一律放 `tmp/`（已 gitignore）并在会话结束清理；禁止在仓库根散落探针脚本 / 输出（曾出现 `$null` 垃圾文件）。
- **PowerShell 陷阱**：`node -e` 外层用双引号、内层用单引号；`$null` 会被变量展开，删除该文件名需用 `String.fromCharCode(36)+'null'` 或删除工具传字面量。

## 8. 历史记录索引

`2026-08-07.md`、`2026-08-08.md`、`2026-08-12.md`、`2026-09-12.md`、`2026-09-13.md`、`2026-12-07.md` 为**当时过程记录**，含已被后续决策覆盖的说法（如「双体系并存」「版本 1.8.x/1.9.0」）。查阅须以本文件 §1–§5 与权威规范为准；不删除原始文件，便于追溯。

## 9. 快速检索

| 想知道 | 看这里 |
|--------|--------|
| 编码 / 命名 / 目录 / 提交 / 分支 / 测试 / 发布规范 | `CONTRIBUTING.md` 对应章节 |
| 文档格式、术语、索引、中英镜像对照 | `docs/README.md`；英文索引 `docs/README.en.md` |
| 当前任务与技术债（唯一来源） | `docs/tasks.md` / `docs/tasks-done.md` |
| 已完成任务归档 | `docs/tasks-done.md` |
| 版本变更历史（按新增/修改/修复分组） | `CHANGELOG.md` |
| 功能现状与流程图 | `docs/功能模块说明.md` |
| 用户操作 / 安装 / 常见问题 | `docs/user-guide.md` / `docs/安装部署指南.md` / `docs/FAQ与故障排除.md` |
| OpenSpec 流程 | `openspec/AGENTS.md` |
| 本机 CI / 推送诊断 | 全局记忆 `ci_diagnostics.md` / `workflow_commits_push.md` |
