# Admin Kit 开发任务清单（进行中）

> **适用基线**：3.0.1　|　**本次更新时间**：2026-12-12 18:22 +08:00　|　**维护**：Tanox
> 本文仅保留**进行中 / 待办 / 阻塞**任务；已完成任务归档至 [`tasks-done.md`](tasks-done.md)。
> 代码治理拆分规则、文档格式与版本同步流程见 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §4.5 / §9 与 [`版本管理规范.md`](版本管理规范.md)，术语见 §10，文档索引见 [`docs/README.md`](README.md)。

---

## 一、当前状态概览

| 维度 | 状态（2026-12-12 11:30 +08:00） |
|------|--------------------------------------|
| 版本 | **3.0.1**（根 `VERSION` 为唯一来源；`php tools/version-sync.php` 只读校验通过） |
| 架构 | `AdminKit\Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读；设置默认值收敛到 `includes/admin-kit-default-settings.php` 单一来源 |
| 12 项优化（OPT-001~012） | **全部已实施**（OPT-012 部分闭环）；PHPCS 门禁已转阻塞且实测 **155 文件 0 error / 0 warning**，覆盖率 29.96% 低于 70%、为非阻塞基线 |
| 代码治理（>200 行拆分） | **已清零**：PHP/JS/CSS 均无超限文件、0 个登记排除项；设置页两份样式为 118 / 47 行 |
| 文档与规范 | 中文权威 + 8 份英文镜像；`prototype/` 已删除，设置页八 Tab/语义化 ID 已复验 |
| 状态字段筛选 | 1.10.3 真机批次归档 VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001；2026-12-09 归档 VERIFY-009 / VERIFY-010 与 FIX-I18N-001；当前保留 **6 项**未完成项（含 WPORG-001）；2026-12-12 18:22 复核已完成 0 项、迁移 0 项 |
| CI / 本地门禁 | 3.0.1 实测：PHPUnit **122 tests / 460 assertions**、PHPCS **155 文件 0 error / 0 warning**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**、版本一致性通过、语言包 POT/PO/MO 三方 **217 条**一致且 100% 已翻译；`git archive` 发布包 **127 文件**、Plugin Check **0 error / 0 warning**；真机 WordPress 7.1.5 冒烟通过（7 Tab / 8 面板）；GitHub Actions run `48963689474` **11 个 job 全绿**（PHP 7.4/8.0/8.1/8.2/8.3、PHPCS、Plugin Check、版本一致性、覆盖率报告） |
| 客观阻塞 | 本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境，覆盖率距 70% 仍差 **1633 statements**；WordPress.org 账号 `sutchan` 当前 404，WPORG-001 受阻；相关项不作虚假完成标记 |

---

## 二、剩余任务清单

来源：[`优化建议.md`](优化建议.md) 与 [`FAQ与故障排除.md`](FAQ与故障排除.md)。责任人默认 Tanox；验证类由 Tanox 与 CI 协同。优先级按 P0→P2 排序。

| 编号 | 类型 | 任务 / 待验证细节 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|-------------------|--------|------|--------|--------------|
| VERIFY-005 | 验证 | 工具链实跑：3.0.1 基线 PHPUnit **122 tests / 460 assertions**、PHPCS **155 文件 0 error / 0 warning**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**均已实证通过；**剩余仅覆盖率**：29.96%（1222/4079 statements）低于 70% 阈值、为非阻塞基线，须补测并重新出具覆盖率报告后转阻塞门禁（缺口 **1633 statements**） | P1 | 进行中（仅余覆盖率；待补测 1633 statements） | Tanox / CI | 2026-12-28 |
| TASK-DOC-012A | 优化 | 覆盖率门禁转阻塞：CI pcov 实测 **29.96%（1222/4079 statements）**，阈值 70%；CI 已改为 **warning 报告、不阻断**，须新增测试覆盖后再把报告步骤改回阻断（距阈值仍缺 **1633 statements**） | P1 | 阻塞（覆盖率不足；缺口 1633 statements） | Tanox / CI | 2026-12-21 |
| WPORG-001 | 发布 | WordPress.org 首次提交与审核：Plugin Check 已于 2026-12-12 在 3.0.1 干净包复验 **0 ERROR / 0 WARNING**，插件已定名 `Admin Kit` / `admin-kit`（见 [`插件提交规范.md`](插件提交规范.md) §4 / §5.2）；`Contributors` 按用户要求为 `sutchan`，但 `https://profiles.wordpress.org/sutchan/` 当前返回 **404**，提交前必须注册该账号或在 readme 中改用已存在的账号；**剩余前置**：准备 banner/icon/screenshot 素材、提交 zip 并通过审核；审核通过后配置 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true` | P1 | 阻塞（账号 404 / 待素材与审核） | Tanox | 2026-12-31 |
| VERIFY-006 | 验证 | 多站点逐站配置与卸载残留复核；需 WordPress 多站点环境（本次重评 2026-12-10 13:31：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 多站点） | Tanox | 2027-01-15 |
| VERIFY-008 | 验证 | 大表站点压测：缓存清理耗时、仪表盘首屏时间实测基线；需大表 WordPress 环境（本次重评 2026-12-10 13:31：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 大表环境） | Tanox | 2027-01-15 |
| B-T015 | 文档 | 视频教程 EP1–EP5 录制与剪辑（脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)；本次重评 2026-12-10 13:31：录制资源未就位，维持 P2） | P2 | 阻塞（待录制资源） | 待指派 | 2027-01-31 |

> 详细背景、实施方案、量化预期与优先级分析见 [`优化建议.md`](优化建议.md) §3–§8；完成后从本表移出并归档至 [`tasks-done.md`](tasks-done.md)。

### 2.1 当前口径说明（2026-12-12 18:22，3.0.1 基线复核）

- **状态来源**：当前验证数字以 `CHANGELOG.md` 的 `3.0.1` 段为准；归档文档 `docs/tasks-done.md` 的进度日志中的数字均为**历史**口径，不代表当前状态。
- **3.0.1 验证基线**（本轮实测）：PHPUnit **122 tests / 460 assertions**、PHPCS **155 文件 0 error / 0 warning**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**、版本一致性通过、语言包 **217 条**三方一致且 100% 已翻译；干净包 Plugin Check **0 error / 0 warning**；覆盖率沿用 29.96%（1222/4079）低于 70% 的非阻塞基线；真机 WordPress 7.1.5 冒烟通过。
- **已完成归档**：VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 已移入 `tasks-done.md §十六`；VERIFY-009 / VERIFY-010 与 FIX-I18N-001 已移入 `tasks-done.md §十七`；WPORG-001 为发布阻塞项；2026-12-12 18:22 复核已完成 0 项、迁移 0 项。
- **未完成项**：共 **6 项**（VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015）；覆盖率 29.96% 低于 70%，VERIFY-005 与 TASK-DOC-012A 继续保持未完成；其余项受环境或外部审核约束，不作虚假完成标记。
- **环境边界**：本机已具备 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；覆盖率距 70% 阈值仍缺 1633 statements，相关项不作虚假完成标记。

---

## 三、优先级建议（3.0.1 基线，更新于 2026-12-12 18:22）

| 优先级 | 范围 | 说明 |
|--------|------|------|
| P0 | 无 | 本轮无 P0 遗留：登录防护真机链路（VERIFY-009）与八 Tab 复验（VERIFY-010）已完成归档 |
| P1 | VERIFY-005、TASK-DOC-012A、WPORG-001 | 覆盖率补测至 70% 并转阻塞门禁；WordPress.org 账号与素材准备、首次提交与审核 |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测基线、教程录制 |

> 当前未完成 **6 项**（P0×0 / P1×3 / P2×3）；PHPCS 与 Plugin Check 门禁已转阻塞，覆盖率仍为非阻塞基线；凡未达到实证完成标准者均不标记「已完成」。

---

## 四、统计摘要（2026-12-12 18:22，3.0.1 基线）

- 当前未完成 **6 项**（P0×0 / P1×3 / P2×3）：VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015；VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 的归档记录见 `tasks-done.md §十六`，VERIFY-009 / VERIFY-010 与 FIX-I18N-001 见 `§十七`。
- 3.0.1 验证基线（本轮实测）：PHPUnit **122 tests / 460 assertions**、PHPCS **155 文件 0 error / 0 warning**、PHP lint **155 文件 0 失败**、JS 语法 **6 文件 0 失败**、版本一致性通过、语言包 **217 条**三方一致且 100% 已翻译；覆盖率沿用 29.96%（1222/4079）非阻塞基线；真机 WordPress 冒烟通过（设置页 200 / 7 Tab / 8 面板 / 33 字段 / 设置保存与恢复 / cron 状态），`git archive` 发布包 **127 文件**、Plugin Check **0 error / 0 warning**。
- 未达标项：覆盖率报告（CI job `Coverage Report (target 70%)`）实测 **29.96%（1222/4079 statements，pcov）**，以 warning 呈现、不阻断 CI；多站点与大表压测项仍未完成；`Contributors: sutchan` 对应 WordPress.org 账号当前 404。
- 环境边界：本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.1.5 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；本轮不声称完成任何需要上述环境实跑的任务。
- `>200` 行源文件：**0 个**，登记排除项 **0**。
- 英文镜像：**8 份已交付**，全部登记于 `docs/README.md`。

---

*本清单为过程性文档，随迭代更新；版本号变更见根 `CHANGELOG.md`。已完成项见 `docs/tasks-done.md`。*
