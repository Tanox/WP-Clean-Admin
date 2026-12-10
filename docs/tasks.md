# Admin Kit Chan 开发任务清单（进行中）

> **适用基线**：2.0.0　|　**本次更新时间**：2026-12-10 13:31 +08:00　|　**维护**：Tanox
> 本文仅保留**进行中 / 待办 / 阻塞**任务；已完成任务归档至 [`tasks-done.md`](tasks-done.md)。
> 代码治理拆分规则、文档格式与版本同步流程见 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §4.5 / §9 与 [`版本管理规范.md`](版本管理规范.md)，术语见 §10，文档索引见 [`docs/README.md`](README.md)。

---

## 一、当前状态概览

| 维度 | 状态（2026-12-10 13:31 +08:00） |
|------|--------------------------------------|
| 版本 | **2.0.0**（根 `VERSION` 为唯一来源；`php tools/version-sync.php` 只读校验通过） |
| 架构 | `WPCleanAdmin\Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读；设置默认值收敛到 `includes/wpak-default-settings.php` 单一来源 |
| 12 项优化（OPT-001~012） | **全部已实施**（OPT-012 部分闭环）；PHPCS 门禁已转阻塞且实测 **151 文件 0 违规**，覆盖率 29.78% 低于 70%、为非阻塞基线 |
| 代码治理（>200 行拆分） | **已清零**：PHP/JS/CSS 均无超限文件、0 个登记排除项；设置页两份样式为 118 / 47 行 |
| 文档与规范 | 中文权威 + 8 份英文镜像；`prototype/` 已删除，设置页八 Tab/语义化 ID 已复验 |
| 状态字段筛选 | 1.10.3 真机批次归档 VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001；2026-12-09 归档 VERIFY-009 / VERIFY-010 与 FIX-I18N-001；当前保留 **6 项**未完成项（含 WPORG-001）；2026-12-10 13:31 复核已完成 0 项、迁移 0 项 |
| CI / 本地门禁 | 真实 WordPress 7.1.5 + SQLite：插件列表已显示「后台优化（Admin Kit Chan）/ 一个全面的 WordPress 后台清理与优化插件 / 2.0.0 版本」；设置页原生风格在 1.10.7 已完成 1440px / 390px 视口复验；1.11.0 八 Tab / 7 section / 32 字段已逐项保存回显并完成 1440px / 390px 视口复验（VERIFY-010 已归档）；PHPUnit **109 tests / 435 assertions**、PHPCS **151 文件 0 违规（0 error / 0 warning）**、PHP lint **155 文件 0 失败**（`AdminKitChan/` + `tools/`，排除 `vendor/`）、JS 语法 **6 文件 0 失败**、覆盖率 **29.78%（1201/4033，阈值 70%）**、版本一致性通过；Plugin Check 本地实测 **318 → 0 条**（P1+P2+P0 与更名全部清零，CI job 为阻断门禁），远端复验待下推 |
| 客观阻塞 | 本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境，覆盖率距 70% 仍差 **1623 statements**（1201/4033 → 需 2824）；WordPress.org 插件未收录且 SVN 未开通，WPORG-001 阻塞；相关项不作虚假完成标记 |

---

## 二、剩余任务清单

来源：[`优化建议.md`](优化建议.md) 与 [`FAQ与故障排除.md`](FAQ与故障排除.md)。责任人默认 Tanox；验证类由 Tanox 与 CI 协同。优先级按 P0→P2 排序。

| 编号 | 类型 | 任务 / 待验证细节 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|-------------------|--------|------|--------|--------------|
| VERIFY-005 | 验证 | 工具链实跑：2.0.0 基线 JS 语法 **6 文件 0 失败**、PHP lint **155 文件 0 失败**、PHPUnit **109 tests / 435 assertions**、PHPCS **151 文件 0 违规**均已实证通过；**剩余仅覆盖率**：29.78%（1201/4033 statements）低于 70% 阈值、为非阻塞基线，须补测并重新出具覆盖率报告后转阻塞门禁（重评：原 P0 降为 P1，工具链部分已闭环，与 TASK-DOC-012A 同源；本次重评 2026-12-10 13:31：缺口 **1623 statements**，P1 维持） | P1 | 进行中（仅余覆盖率；待补测 1623 statements） | Tanox / CI | 2026-12-28 |
| TASK-DOC-012A | 优化 | 覆盖率门禁转阻塞：本地 Xdebug 实证 **29.78%（1201/4033 statements）**，阈值 70%；须新增测试覆盖后再移除 `continue-on-error`（重评：覆盖率较 1.10.7 基线 22.79% 提升 6.74 个百分点；本次重评 2026-12-10 13:31：距阈值仍缺 **1623 statements**，P1 维持） | P1 | 阻塞（覆盖率不足；缺口 1623 statements） | Tanox / CI | 2026-12-21 |
| WPORG-001 | 发布 | WordPress.org 首次提交与审核：Plugin Check 已于 2026-12-09 清零至 **0 发现**，插件已更名为 `Admin Kit Chan` / `admin-kit-chan`（见 [`插件提交规范.md`](插件提交规范.md) §4 / §5.2）；**剩余前置**：注册 WordPress.org 账号并把 `Contributors` 改为该账号（现填 `tanox` 无对应账号）、准备 banner/icon/screenshot 素材、提交 zip 并通过审核；审核通过后配置 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true`（当前 API 未收录、SVN 404）（本次重评 2026-12-10 13:31：三项前置均未在本次复核中解除，P1 维持） | P1 | 阻塞（待账号/素材/官方审核） | Tanox | 2026-12-31 |
| VERIFY-006 | 验证 | 多站点逐站配置与卸载残留复核；需 WordPress 多站点环境（本次重评 2026-12-10 13:31：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 多站点） | Tanox | 2027-01-15 |
| VERIFY-008 | 验证 | 大表站点压测：缓存清理耗时、仪表盘首屏时间实测基线；需大表 WordPress 环境（本次重评 2026-12-10 13:31：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 大表环境） | Tanox | 2027-01-15 |
| B-T015 | 文档 | 视频教程 EP1–EP5 录制与剪辑（脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)；本次重评 2026-12-10 13:31：录制资源未就位，维持 P2） | P2 | 阻塞（待录制资源） | 待指派 | 2027-01-31 |

> 详细背景、实施方案、量化预期与优先级分析见 [`优化建议.md`](优化建议.md) §3–§8；完成后从本表移出并归档至 [`tasks-done.md`](tasks-done.md)。

### 2.1 当前口径说明（2026-12-10 13:31，2.0.0 基线复核）

- **状态来源**：当前验证数字以 `CHANGELOG.md` 的 `2.0.0` 段为准；第五节进度日志中的数字均为**历史**口径，不代表当前状态。
- **2.0.0 验证基线**：PHPUnit **109 tests / 435 assertions**、PHPCS **151 文件 0 违规**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**；覆盖率 **29.78%（1201/4033）** 低于 70%，为非阻塞基线；Plugin Check **0 发现**。
- **已完成归档**：VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 已移入 `tasks-done.md §十六`；VERIFY-009 / VERIFY-010 与本轮修复 FIX-I18N-001 已移入 `tasks-done.md §十七`；WPORG-001 为 1.10.4 新增的发布阻塞项；2026-12-10 13:31 复核已完成 0 项、迁移 0 项。
- **未完成项**：共 **6 项**（VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015）；覆盖率 29.78% 低于 70%，VERIFY-005 与 TASK-DOC-012A 继续保持未完成；其余项受环境或外部审核约束，不作虚假完成标记。
- **环境边界**：本机已具备 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；覆盖率距 70% 阈值仍缺 1623 statements，相关项不作虚假完成标记。

---

## 三、优先级建议（2.0.0 基线，更新于 2026-12-10 13:31）

| 优先级 | 范围 | 说明 |
|--------|------|------|
| P0 | 无 | 本轮无 P0 遗留：登录防护真机链路（VERIFY-009）与八 Tab 复验（VERIFY-010）已完成归档 |
| P1 | VERIFY-005、TASK-DOC-012A、WPORG-001 | 覆盖率补测至 70% 并转阻塞门禁；WordPress.org 账号与素材准备、首次提交与审核 |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测基线、教程录制 |

> 当前未完成 **6 项**（P0×0 / P1×3 / P2×3）；PHPCS 与 Plugin Check 门禁已转阻塞，覆盖率仍为非阻塞基线；凡未达到实证完成标准者均不标记「已完成」。

---

## 四、统计摘要（2026-12-10 13:31，2.0.0 基线）

- 当前未完成 **6 项**（P0×0 / P1×3 / P2×3）：VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015；VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 的归档记录见 `tasks-done.md §十六`，VERIFY-009 / VERIFY-010 与 FIX-I18N-001 见 `§十七`。
- 2.0.0 验证基线：PHPUnit **109 tests / 435 assertions**、PHPCS **151 文件 0 违规**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**、Plugin Check **0 发现**、版本一致性通过；远端 CI 复验待下推。
- 未通过项：`Coverage Gate (>= 70%)` 为 **29.78%（1201/4033 statements）**，仍为非阻塞基线；多站点与大表压测项仍未完成；Plugin Check 干净包 0 error / 0 warning（job 为阻断门禁）。
- 环境边界：本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；本轮不声称完成任何需要上述环境实跑的任务。
- `>200` 行源文件：**0 个**，登记排除项 **0**。
- 英文镜像：**8 份已交付**，全部登记于 `docs/README.md`。

---

## 五、进度更新日志

| 时间 | 版本 | 内容 |
|------|------|------|
| 2026-12-10 13:40 +0800 | 2.0.0 | WordPress.org 合规复检与修复：2.0.0 干净包实测 **1 ERROR / 1 WARNING**（迁移层 `rename()` 丢失就地忽略、`wpca_update_settings` 兼容桥缺忽略注释），补回带理由的 `phpcs:ignore` 后 `wp plugin check` 回到 **0 ERROR / 0 WARNING**（125 文件 / 884 KB 包，WP 7.1.5 + Plugin Check 2.2.0）；`Tested up to` 由 7.1 升至 **7.2**（新建 WP 7.2 + SQLite 站点实测安装、启用、设置读取 8 组与设置页渲染 10.9 KB，无插件自身告警）；同步 `docs/插件提交规范.md` §3/§5.1/§5.2/§5.3 与 `.github/workflows/ci.yml` 注释；`Contributors` 仍为无账号的 `tanox`，继续挂在 WPORG-001 前置；未完成项维持 **6 项** |
| 2026-12-10 13:31 +0800 | 2.0.0 | 任务清单状态复核：按状态字段筛出已完成 0 项并迁移 0 项；对 6 项未完成任务逐项重评，优先级 P1×3 / P2×3 不变，VERIFY-005 / TASK-DOC-012A 覆盖率缺口实测 **1623 statements**（1201/4033 → 需 2824），WPORG-001 / VERIFY-006 / VERIFY-008 / B-T015 维持外部阻塞；本次更新时间同步至 13:31，纯文档复核不提升版本 |
| 2026-12-10 11:52 +0800 | 2.0.0 | 门禁口径复核：PHPCS 实际扫描 **151 文件**（`includes` 115 + `tests` 34 + 引导主文件与 `uninstall.php` 2，排除 `vendor/`），本机 `phpcs --report=summary` 实测 151/151（100%）且退出码 0；据此把全站「PHPCS 152 文件 0 违规」更正为 151（`README`、`README.en`、`DEVELOPMENT.md`、`.github/CONTRIBUTING.md`、`CHANGELOG.md`、`docs/*` 共 15 份文档），PHP lint 的 155 文件口径（`AdminKitChan/` + `tools/`）不变；同时修正 `docs/overview-modules.en.md` 仍写 `VERSION` 为 1.11.2、`.github/CONTRIBUTING.md` §4.5「1.11.2 治理基线」两处过期表述。`php tools/version-sync.php` 与 `git diff --check` 通过；未完成项维持 **6 项** |
| 2026-12-10 10:50 +0800 | 2.0.0 | 文档基线复核：按本机实跑统一全站门禁口径（PHPUnit 109/435、PHPCS 152 文件 0 违规、PHP lint 155 文件 0 失败、JS 6 文件 0 失败、覆盖率 29.78% / 1201–4033 statements），修正 `README`、`DEVELOPMENT.md`、`.github/CONTRIBUTING.md` 与 `docs/*` 中残留的 1.11.2 数字；REFACTOR-001（拆分 `includes/wpak-migration.php`、`tests/LegacyMigrationTest.php` 与测试桩）已完成并归档至 `tasks-done.md §十八`，`>200` 行源文件回到 0，未完成项维持 **6 项**（P1×3 / P2×3） |
| 2026-12-10 09:20 +0800 | 1.11.2 | GitHub 仓库改名：`sutchan/WP-Clean-Admin` → `sutchan/Admin-Kit-Chan`（REST API `PATCH` 实测 200，旧地址 301 重定向）；About 描述前置品牌名、Homepage 由失效域名 `wpak.appti.cn` 改为仓库 README 锚点、Topics 以 `admin-kit-chan` 替换 `gpl-2`（保持 20 个上限）；本地 `origin`、README 徽章、`CITATION.cff`、`llms.txt`、`index.html`、`AGENTS.md`、`docs/wiki/*`、`docs/specs/*`、`.github/*`、插件头 `Plugin URI`、`readme.txt` 与语言包 `Report-Msgid-Bugs-To`（重编译 MO）同步新地址；`CHANGELOG.md` 历史段、`docs/archive/`、`docs/releases/` 保留原貌。版本一致性、`git diff --check`、PHP lint 通过；剩余 **6 项** |
| 2026-12-10 08:45 +0800 | 1.11.2 | 插件再次更名 **Admin Kit Chan**：slug / 文本域 / 设置页 slug / 包目录 / 引导主文件 / 语言包由 `admin-clean-kit` 全面改为 `admin-kit-chan`（已核实 WordPress.org 目录未占用该 slug）；根 `VERSION` 升至 1.11.2，164 处受管声明同步，中英文 MO 重新编译。真实 WordPress 7.1.5 + SQLite 冒烟通过（插件名 / 版本 / 文本域 / 设置页 URL）；Plugin Check 干净包 **0 error / 0 warning**，PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0、JS 7/0、版本一致性通过；剩余 **6 项** |
| 2026-12-09 15:58 +0800 | 1.11.1 | WordPress.org 合规整改：插件更名 **Admin Clean Kit**（slug / 文本域 / 设置页 slug / 包目录 / 主文件 / 语言包全部改为 `admin-clean-kit`，已核实 slug 未被占用）；删除 `chart.googleapis.com` 二维码外部 URL 与 TOTP 密钥拼接；健康检查通知改为仅设置页展示、可关闭并附诊断入口；readme 补 `== Privacy ==`、`1.11.1` Changelog / Upgrade Notice 并精简旧版本。Plugin Check **2 → 0 发现**（0 error / 0 warning），PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0、版本一致性 1.11.1 通过；WPORG-001 剩余前置为 WP.org 账号、素材与人工审核；剩余 **6 项** |
| 2026-12-09 14:51 +0800 | 1.11.0 | 任务清单按状态字段复核并推进：真实 WordPress 7.1.5 + SQLite 下完成 VERIFY-010（八 Tab / 7 section / 32 字段逐项保存回显 0 差异、1440px 与 390px 无横向溢出、语义 ID 与 ARIA 复验）与 VERIFY-009（锁定窗口 TTL 固定不续期、到期恢复登录、资料页启用/停用 2FA 均需验证码、错误码拒绝、正确码登录成功）；验证中发现并修复 FIX-I18N-001（`Access` / `Login` / `Access Settings` / `Login Settings` 缺 POT/PO 条目导致中文界面显示英文，补条目并重编译 MO）。三项归档至 `tasks-done.md §十七`；覆盖率实测 **29.53%（1166/3949）**；剩余 **6 项**（P0×0 / P1×3 / P2×3） |
| 2026-12-09 14:50 +0800 | 1.11.0 | Plugin Check P0 清偿：文本域改为字面量 `'admin-kit-chan'`（21 文件 122 处，含 40 处 `$text_domain` 透传），删除冗余 `$translate` 闭包，`I18n` 透传方法就地 `phpcs:ignore`；错误日志改 `uploads/wpak-logs`、缓存 `uploads/wpak-cache` → 系统临时目录，写入不再落在插件目录或 `WP_CONTENT_DIR`，`uninstall.php` 清理新旧目录。Plugin Check **126 → 2 条**（0 ERROR / 2 WARNING，均为 `trademarked_term`），CI `plugin-check` job 移除 `continue-on-error` 转阻断；真实 WP 冒烟确认日志落在 `wp-content/uploads/wpak-logs`；PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0；剩余 8 项 |
| 2026-12-09 14:35 +0800 | 1.11.0 | Plugin Check P1+P2 清偿：`readme.txt` Tags 减至 5 个、`1.10.2` 升级通知压至 188 字节；`.gitattributes` 排除函数桩 / `tools/` / `phpstan.neon.dist` / `.gitignore`；缓存与卸载改用 `wp_delete_file()` / `wp_mkdir_p()` / `WP_Filesystem`；引导期 `error_log()` 收敛到 `wpak_log_error()`；i18n 补 `translators:` 注释、`strip_tags()` 改 `wp_strip_all_tags()`；`format_seconds()` 拆至 `HelpersFormatTimeTasks`。Plugin Check **318 → 126 条**（剩余均为 P0：文本域字面量 121 / 插件目录写入 3 / 受限词 2）；PHPUnit 106/428、PHPCS 146/0、PHP lint 150/0；剩余 8 项 |
| 2026-12-09 14:00 +0800 | 1.11.0 | 插件提交规范文档：新增 [`插件提交规范.md`](插件提交规范.md)——提交包口径与 `export-ignore` 缺口、`readme.txt` 元数据（Tags ≤5、升级通知 ≤300 字节）、受限词 `wp` 命名政策、Plugin Check 2.2.0 实测基线（318 条：170 ERROR / 148 WARNING，运行时代码 176 条）与处置分级；登记 `docs/README.md` §1.2/§5/§8、`CHANGELOG.md [Unreleased]`，`.github/CONTRIBUTING.md` §9.4 与 `AGENTS.md` §9 增加指向，WPORG-001 补充前置条件；纯文档变更不提升版本；剩余 8 项 |
| 2026-12-09 13:55 +0800 | 1.11.0 | 全功能实测后的缺陷修复：「禁用心跳」改为注销 `heartbeat` 句柄（WP 6.3+ 已移除 `wp_enqueue_heartbeat` 入队钩子，旧 `remove_action` 失效）；「清理仪表盘」补入 `dashboard_quick_press` / `dashboard_site_health` / `dashboard_php_nag`；删除 `Menu_Manager` 三条无调用方的死代码链（含读取未声明 `menu.dashboard_widgets` 的方法）；新增 `ResourcesOptimizationTest` 回归。真实 WordPress 7.1.5 复验开/关两态；PHPUnit 105/426、PHPCS 144/0、PHP lint 145/0；剩余 8 项 |
| 2026-12-09 13:35 +0800 | 1.11.0 | 设置页按方案 B 重排为八 Tab / 7 个 settings section：新增 Access 与 Login，权限与登录限流字段迁入 Access，登录页外观与验证码保留在 Login；字段存储键与 32 个字段总数不变。真实 WordPress 视口复验登记 VERIFY-010 |
| 2026-12-09 11:48 +08:00 | 1.10.7 | 修复插件列表中文显示：补齐插件头 `Description` 的 POT / 中英文 PO 条目并重新编译 MO，新增 `PluginHeaderTranslationTest` 回归；真实 WordPress 7.1.5 插件列表显示「后台优化 / 一个全面的 WordPress 后台清理与优化插件 / 1.10.7 版本」；PHPUnit 96/404、PHPCS 140/0、PHP lint 144/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 11:33 +08:00 | 1.10.6 | 文档清理：同步 `CHANGELOG.md [Unreleased]` 的验证口径（PHPUnit 94/398、PHPCS 135/0、PHP lint 全仓 0 失败），修正 P1 优先级表遗漏 `WPORG-001` 与重复的“本轮”表述；剩余 7 项，纯文档变更不提升版本 |
| 2026-12-09 09:50 +08:00 | 1.10.6 | 设置页改为继承 WordPress 后台原生风格：水平 nav-tab 分组、核心 form-table、button-primary 与后台配色变量；重置 `wpak-admin.css` 遗留卡片样式，移除自定义绿色/左轨/sticky 保存栏。真实 WordPress 7.1.5：1440px / 390px 视口、Tab 切换与控制台均复验通过；根 VERSION 为 1.10.6，受管声明一致；PHPUnit 78/344、PHPCS 132/0、PHP lint 138/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 09:21 +08:00 | 1.10.5 | 设置页重排为控制台式布局：桌面 220px 左侧分组轨 + 右侧字段面板 + sticky 保存栏，窄屏横滑 Tabs 与块级字段行；保留全部语义 ID 与 DOM。真实 WordPress 7.1.5：1440px / 390px 视口、Tab 切换、sticky 保存栏与控制台均复验通过；根 VERSION 提升至 1.10.5 并同步 157 个声明；PHPUnit 78/344、PHPCS 132/0、PHP lint 138/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 00:20 +08:00 | 1.10.4 | WordPress.org 发布准备：修正 readme.txt 元数据，CI 增加 Plugin Check 非阻塞基线，release.yml 增加 opt-in SVN 部署 job；根 VERSION 提升至 1.10.4 并同步 159 个声明；新增 WPORG-001，剩余 7 项 |
| 2026-12-09 00:00 +08:00 | 1.10.3 | 真实 WordPress 7.1.5 + SQLite 补齐 AJAX 四态（5 个 action）、菜单拖拽/隐藏/保存/刷新回显/重置闭环、REST 开关 403/200/403 与六 Tab 逐字段数据库比对；发现并修复 `Menu.collect()` 将子菜单写入数组导致 jQuery 序列化丢弃的缺陷，根 `VERSION` 提升至 1.10.3；VERIFY-001/002/003/004 归档，剩余 6 项；覆盖率 22.79% 仍未达标 |
| 2026-12-08 22:45 +08:00 | 1.10.2 | 质量门禁整改：本地便携 PHP + Xdebug 实证 lint 135/0、PHPUnit 78/344、PHPCS 132 文件 0 违规；补齐 PHPDoc、修复随机数/重定向/输出回退转义与严格比较，拆分超限 stub/测试文件；TASK-DOC-012B 归档并移除 CI `continue-on-error`，覆盖率 22.79% 仍未达标；不提升版本 |
| 2026-12-08 21:08 +08:00 | 1.10.2 | 【历史】任务清单复核：按状态字段筛出已完成 0 项并迁移 0 项；依据当时 HEAD `3c9646f` 的 CI（9 通过 / 2 失败）重评 11 项，VERIFY-002/004/009 调整为进行中（部分完成），TASK-DOC-012B 调整为阻塞；覆盖率 22.31% 与 PHPCS 失败如实保留，纯文档复核不提升版本 |
| 2026-12-08 | 1.10.2 | 全功能审查与安全加固：修复安全头作用域、XML-RPC 403、验证码 GD 兜底、2FA 重复错误/160-bit 密钥、设置部分更新、菜单排序 hookname、缓存保护文件与死循环、异常 500、停用清理 cron；新增 6 个回归用例；PHP lint 124/0、PHPUnit 78/344、真实 WP 7.1.5 冒烟通过 |
| 2026-12-07 23:59 +08:00 | 1.10.1 | GitHub 仓库 SEO/GEO：README 中英重构（速览/功能矩阵/安装/FAQ/相关链接/AI 摘要）、`llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py`、1280×640 社交预览；description/Topics/Homepage 远端更新；Wiki 已启用、内容源就绪；v1.10.1 Release 正文 948 字符；社交预览已上传并核验；社区文件基线同步 |
| 2026-12-07 22:00 +08:00 | 1.10.1 | 中文语言包全量重建：POT 196 条、zh_CN 195 条 100% 翻译、en_US 196 条同步；覆盖设置页、菜单管理、登录验证码/2FA、诊断、角色 CRUD、通用错误与时间复数；占位符 0 差异、PHP lint 127/0、PHPUnit 72/329、JS 7/0 |
| 2026-12-07 21:30 +08:00 | 1.10.0 | 新增设置页 Menu 菜单管理 Tab：顶级菜单拖拽/上移下移排序、顶级与子菜单显示隐藏、子菜单展开、受保护菜单、AJAX 保存/重置；后端增加定制前结构快照、按能力过滤、排序分隔符跟随与分组项补回；菜单前端/样式拆分；PHPUnit 72/329 全绿 |
| 2026-12-07 20:45 +08:00 | 1.9.21 | 补齐登录页定制（Logo/背景/头部链接/标题/页脚/body class 六字段并接入登录钩子）；`wpak_get_settings()` 递归合并默认值；资源状态改读 `security.restrict_rest_api`；删除 `ResourcesManagementTasks` 假成功空实现与未使用的登录页 JS；分页 AJAX/Cron/REST 重定向防护 |
| 2026-12-07 20:10 +08:00 | 1.9.21 | 补修：设置页 JS 嵌套字段选择器、密码字段 `value` 回显、首次保存时 `option_page` 未注册回退、`Secret_Key` 类常量、设置保存未知分组递归清洗；后台资源改用 `filemtime()` 版本；前台工具栏过滤仅在非后台注册；全仓 PHP lint 与 PHPUnit 67/285 再次全绿；生成标准上传包 `dist/admin-kit-chan-v1.9.21.zip`（120 个文件、175,406 字节、顶层 `admin-kit-chan/`） |
| 2026-12-07 19:20 +08:00 | 1.9.21 | 修复插件列表名称空白（移除 `.mo` 空品牌名翻译并重编译）；修复 CSP、日志目录、CAPTCHA/REST 门控、管理员能力判断、仪表盘死按钮、工具栏钩子、数据库空值、字段 name、资源统计键、i18n 路径等缺陷；拆分 2 个超 200 行 CSS 并移除 BOM；`composer.lock` 入库、`archive/**` 标 `linguist-vendored`；版本同步至 1.9.21，PHP lint 通过、PHPUnit 67/285 全绿 |
| 2026-12-07 18:00 +08:00 | 1.9.20 | 冗余清理：删除废弃版本脚本、未实现菜单树 JS、`Core_Settings`、legacy 加载器与无调用方法；`wpak-main.js` 精简为全局 AJAX 错误提示；清理 `tmp/`、PHPUnit 缓存与空目录；版本同步至 1.9.20，PHP lint 与 JS 语法检查通过 |
| 2026-12-03 12:00 +08:00 | 1.9.19 | 归档本轮 4 项完成项（TASK-FEAT-008 / TASK-FEAT-007 / TASK-DOC-010A / TASK-DOC-014）：补齐 `permissions.restrict_specific_pages/restricted_pages` 字段、默认值、`admin_init` 钩子与页面 slug 归一化（支持 `tools.php` 等核心页）；移除原型未实现菜单树草图；仪表盘统计改骨架 + `wp_ajax_wpak_dashboard_stats`（nonce + 能力校验）异步填充；新增两份英文镜像。实测 lint 122/0、PHPUnit 67/285；PHPCS 基线 827/178；剩余 8 项因缺 WP 运行时/录制资源如实标注阻塞 |
| 2026-12-02 12:00 +08:00 | 1.9.19 | 第二轮全量审查：诊断能力落地（第五 Tab + `Diagnostics_Health` 5 项自检 + 12h 报告缓存 + 严重程度过滤）；默认设置收敛单一来源并递归合并；修设置页 URL 404、JS `TypeError`、提交按钮禁用丢提交；6 处输入读取加固；原型对齐五 Tab/23 字段并补语义化 ID；函数桩/测试桩/设置 JS 拆分使 >200 行文件清零；全仓 `@version` 与插件版本 bump 至 1.9.19；本机 lint 119 文件 0 失败、PHPUnit 58/259 全绿、PHPCS 813 errors/176 warnings |
| 2026-11-25 17:37:37 +08:00 | 1.9.18 | 补强使用说明、CHANGELOG 分组重排、项目记忆补齐；CI 基线落表，VERIFY-005 转进行中 |
| 2026-11-25 01:03:44 +08:00 | 1.9.18 | 落地 OPT-001~012；交付英文文档镜像与视频教程脚本；复核 >200 行口径；剩余 12 项 |
| 2026-11-25 15:59:52 +08:00 | 1.9.17 | 核对进度、归档完成项、重评优先级并记录时间戳 |
| 2026-11-25 | 1.9.17 | 系统性文档完善：新增 7 份文档并登记 12 项优化与 7 项验证项 |
| 2026-11-23 | 1.9.17 | 功能增强提案批量落地 15/16；C 与 D 已完成项归档 |
| 2026-11-08 | 1.9.17 | E-2 闭环；CI PHP 7.4 lint 矩阵；版本统一 |

---

*本清单为过程性文档，随迭代更新；版本号变更见根 `CHANGELOG.md`。已完成项见 `docs/tasks-done.md`。*
