# WP Clean Admin 开发任务清单（进行中）

> **适用基线**：1.10.1　|　**本次更新时间**：2026-12-07 22:00 +08:00　|　**维护**：Tanox
> 本文仅保留**进行中 / 待办 / 阻塞**任务；已完成任务归档至 [`tasks-done.md`](tasks-done.md)。
> 代码治理拆分规则、文档格式与版本同步流程见根 [`CONTRIBUTING.md`](../CONTRIBUTING.md) §4.5 / §9 与 [`版本管理规范.md`](版本管理规范.md)，术语见 §10，文档索引见 [`docs/README.md`](README.md)。

---

## 一、当前状态概览

| 维度 | 状态（2026-12-07 22:00 +08:00） |
|------|--------------------------------------|
| 版本 | **1.10.1**（根 `VERSION` 为唯一来源；本轮完成中文语言包全量重建） |
| 架构 | `WPCleanAdmin\Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读；设置默认值收敛到 `includes/wpca-default-settings.php` 单一来源 |
| 12 项优化（OPT-001~012） | **全部已实施**（OPT-012 部分闭环）；QA 门禁转阻塞仍待实测 |
| 代码治理（>200 行拆分） | **已清零**：PHP/JS/CSS 均无超限文件、0 个登记排除项 |
| 文档与规范 | 中文权威 + 8 份英文镜像；原型与设置页六 Tab/语义化 ID 对齐 |
| 本轮完成 | 中文语言包重建（POT 196 条、zh_CN 195 条、en_US 196 条）；GitHub 仓库 SEO/GEO（README、Topics、描述、Homepage、Wiki 内容源、`llms.txt`、`CITATION.cff`、Release 说明、社交预览与检查脚本） |
| 本轮实测 | polib：zh_CN 195/195 已翻译、0 obsolete、占位符 0 差异；便携 PHP 8.3.37：全量 lint 127 文件 0 失败；PHPUnit **72 tests / 329 assertions 全绿**；`repo_seo_check.py` 远端检查 **17/17 通过**（退出码 0，报告 `docs/seo-after-20261207.json`）；`py_compile` 通过；YAML 解析通过；JS `node --check` 4 文件 0 失败 |
| 客观阻塞 | 本机无 WordPress/MySQL/Docker、无 pcov/xdebug、无视频录制资源；真机验证 + 覆盖率门禁 + 教程录制无法在此环境闭环 |

---

## 二、剩余任务清单

来源：[`优化建议.md`](优化建议.md) 与 [`FAQ与故障排除.md`](FAQ与故障排除.md)。责任人默认 Tanox；验证类由 Tanox 与 CI 协同。优先级按 P0→P2 排序。

| 编号 | 类型 | 任务 / 待验证细节 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|-------------------|--------|------|--------|--------------|
| VERIFY-005 | 验证 | 工具链实跑收尾：lint 122 文件 0 失败、PHPUnit 67/285 全绿已实证；**剩余** PHPCS 827 errors / 178 warnings 分批清理（191 可自动修复），覆盖率因本机无 pcov/xdebug 无法实测，须 CI 复核基线 | P0 | 进行中（部分完成） | Tanox / CI | 2026-12-28 |
| VERIFY-001 | 验证 | 4 个 AJAX action 的 nonce 四态（无/错 nonce、无权限、有权限）与响应载荷实测；需 WordPress 运行时 | P0 | 阻塞（缺 WP 运行时） | Tanox / CI | 2026-12-14 |
| VERIFY-002 | 验证 | Menu Tab「拖拽排序→显示隐藏→保存→刷新回显→重置」闭环，确认 OPT-001 修复与受保护菜单在真实站点生效；需 WordPress 运行时 | P0 | 阻塞（缺 WP 运行时） | Tanox | 2026-12-07 |
| VERIFY-009 | 验证 | 登录防护真机链路：验证码图像渲染、连续失败锁定与计时、2FA 二步登录、资料页启用/停用；需 WordPress 运行时 | P0 | 阻塞（缺 WP 运行时） | Tanox | 2026-12-14 |
| VERIFY-003 | 验证 | 匿名 `/wp-json` 请求实测，确认 REST 限制开关实效（OPT-005）；需 WordPress 运行时 | P1 | 阻塞（缺 WP 运行时） | Tanox | 2026-12-14 |
| VERIFY-004 | 验证 | 六个 Tab（含 Menu / Diagnostics）保存/回显与数据库值比对（OPT-003）；需 WordPress 运行时 | P1 | 阻塞（缺 WP 运行时） | Tanox | 2026-12-14 |
| TASK-DOC-012A | 优化 | 覆盖率门禁转阻塞：需 CI 跑出实测基线（本机无 pcov/xdebug）后移除 `continue-on-error`，锁定 70% 阈值 | P1 | 阻塞（缺覆盖率驱动） | Tanox / CI | 2026-12-21 |
| TASK-DOC-012B | 优化 | PHPCS 阻塞化：实测基线 827 errors / 178 warnings（106 files，191 可自动修复），按 sniff 分批清理后再移除 `continue-on-error` | P1 | 进行中 | Tanox | 2026-12-28 |
| VERIFY-006 | 验证 | 多站点逐站配置与卸载残留复核；需 WordPress 多站点环境 | P2 | 阻塞（缺 WP 多站点） | Tanox | 2027-01-15 |
| VERIFY-008 | 验证 | 大表站点压测：缓存清理耗时、仪表盘首屏时间实测基线；需大表 WordPress 环境 | P2 | 阻塞（缺 WP 大表环境） | Tanox | 2027-01-15 |
| B-T015 | 文档 | 视频教程 EP1–EP5 录制与剪辑（脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)） | P2 | 阻塞（待录制资源） | 待指派 | 2027-01-31 |

> 详细背景、实施方案、量化预期与优先级分析见 [`优化建议.md`](优化建议.md) §3–§8；完成后从本表移出并归档至 [`tasks-done.md`](tasks-done.md)。

---

## 三、优先级建议（更新于 2026-12-07 22:00 +08:00）

| 优先级 | 范围 | 说明 |
|--------|------|------|
| P0 | VERIFY-005、VERIFY-001/002/009 | 工具链实跑收尾、核心功能端到端闭环、登录防护真机链路；真机项须在有 WordPress 运行时的环境推进 |
| P1 | VERIFY-003/004、TASK-DOC-012A/012B | 安全开关实效性、字段回显实测、覆盖率与 PHPCS 门禁转阻塞 |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测基线、教程录制 |

> 重评说明：本轮已完成的 TASK-FEAT-007/008、TASK-DOC-010A/014、TASK-REL-001 已移出并归档；剩余 11 项中 8 项因缺失 WordPress 运行时 / 覆盖率驱动 / 录制资源处于阻塞，未做虚假「已完成」标记。

---

## 四、统计摘要（2026-12-07 22:00 +08:00）

- 本轮完成：中文语言包全量重建（POT 196 条、zh_CN 195 条 100% 翻译、en_US 196 条同步）、语言维护文档更新、版本 bump 至 1.10.1。
- 未完成：**11 项**（P0×4 / P1×4 / P2×3），其中阻塞 8 项（缺 WP 运行时 7 项、缺录制资源 1 项；含覆盖率门禁 1 项与 P0/P1 交叉）。
- 本机实测（便携 PHP 8.3.37 + PHPUnit PHAR，仅 `tmp/`，不入库）：全量 PHP lint 127 文件 0 失败、JS 语法检查 7 文件 0 失败、PHPUnit **72/329** 全绿、polib 占位符 0 差异。
- 本机环境边界：无 mysqli、无 MySQL、无 WordPress 核心、无 wp-cli/docker、无 pcov/xdebug —— 真机验证与覆盖率实测不可在本机闭环。
- `>200` 行源文件：**0 个**，登记排除项 **0**。
- 英文镜像：**8 份已交付**，全部登记于 `docs/README.md`。

---

## 五、进度更新日志

| 时间 | 版本 | 内容 |
|------|------|------|
| 2026-12-07 23:59 +08:00 | 1.10.1 | GitHub 仓库 SEO/GEO：README 中英重构（速览/功能矩阵/安装/FAQ/相关链接/AI 摘要）、`llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py`、1280×640 社交预览；description/Topics/Homepage 远端更新；Wiki 已启用、内容源就绪；v1.10.1 Release 正文 948 字符；社交预览已上传并核验；社区文件基线同步 |
| 2026-12-07 22:00 +08:00 | 1.10.1 | 中文语言包全量重建：POT 196 条、zh_CN 195 条 100% 翻译、en_US 196 条同步；覆盖设置页、菜单管理、登录验证码/2FA、诊断、角色 CRUD、通用错误与时间复数；占位符 0 差异、PHP lint 127/0、PHPUnit 72/329、JS 7/0 |
| 2026-12-07 21:30 +08:00 | 1.10.0 | 新增设置页 Menu 菜单管理 Tab：顶级菜单拖拽/上移下移排序、顶级与子菜单显示隐藏、子菜单展开、受保护菜单、AJAX 保存/重置；后端增加定制前结构快照、按能力过滤、排序分隔符跟随与分组项补回；菜单前端/样式拆分；PHPUnit 72/329 全绿 |
| 2026-12-07 20:45 +08:00 | 1.9.21 | 补齐登录页定制（Logo/背景/头部链接/标题/页脚/body class 六字段并接入登录钩子）；`wpca_get_settings()` 递归合并默认值；资源状态改读 `security.restrict_rest_api`；删除 `ResourcesManagementTasks` 假成功空实现与未使用的登录页 JS；分页 AJAX/Cron/REST 重定向防护 |
| 2026-12-07 20:10 +08:00 | 1.9.21 | 补修：设置页 JS 嵌套字段选择器、密码字段 `value` 回显、首次保存时 `option_page` 未注册回退、`Secret_Key` 类常量、设置保存未知分组递归清洗；后台资源改用 `filemtime()` 版本；前台工具栏过滤仅在非后台注册；全仓 PHP lint 与 PHPUnit 67/285 再次全绿；生成标准上传包 `dist/wp-clean-admin-v1.9.21.zip`（120 个文件、175,406 字节、顶层 `wp-clean-admin/`） |
| 2026-12-07 19:20 +08:00 | 1.9.21 | 修复插件列表名称空白（移除 `.mo` 空品牌名翻译并重编译）；修复 CSP、日志目录、CAPTCHA/REST 门控、管理员能力判断、仪表盘死按钮、工具栏钩子、数据库空值、字段 name、资源统计键、i18n 路径等缺陷；拆分 2 个超 200 行 CSS 并移除 BOM；`composer.lock` 入库、`archive/**` 标 `linguist-vendored`；版本同步至 1.9.21，PHP lint 通过、PHPUnit 67/285 全绿 |
| 2026-12-07 18:00 +08:00 | 1.9.20 | 冗余清理：删除废弃版本脚本、未实现菜单树 JS、`Core_Settings`、legacy 加载器与无调用方法；`wpca-main.js` 精简为全局 AJAX 错误提示；清理 `tmp/`、PHPUnit 缓存与空目录；版本同步至 1.9.20，PHP lint 与 JS 语法检查通过 |
| 2026-12-03 12:00 +08:00 | 1.9.19 | 归档本轮 4 项完成项（TASK-FEAT-008 / TASK-FEAT-007 / TASK-DOC-010A / TASK-DOC-014）：补齐 `permissions.restrict_specific_pages/restricted_pages` 字段、默认值、`admin_init` 钩子与页面 slug 归一化（支持 `tools.php` 等核心页）；移除原型未实现菜单树草图；仪表盘统计改骨架 + `wp_ajax_wpca_dashboard_stats`（nonce + 能力校验）异步填充；新增两份英文镜像。实测 lint 122/0、PHPUnit 67/285；PHPCS 基线 827/178；剩余 8 项因缺 WP 运行时/录制资源如实标注阻塞 |
| 2026-12-02 12:00 +08:00 | 1.9.19 | 第二轮全量审查：诊断能力落地（第五 Tab + `Diagnostics_Health` 5 项自检 + 12h 报告缓存 + 严重程度过滤）；默认设置收敛单一来源并递归合并；修设置页 URL 404、JS `TypeError`、提交按钮禁用丢提交；6 处输入读取加固；原型对齐五 Tab/23 字段并补语义化 ID；函数桩/测试桩/设置 JS 拆分使 >200 行文件清零；全仓 `@version` 与插件版本 bump 至 1.9.19；本机 lint 119 文件 0 失败、PHPUnit 58/259 全绿、PHPCS 813 errors/176 warnings |
| 2026-11-25 17:37:37 +08:00 | 1.9.18 | 补强使用说明、CHANGELOG 分组重排、项目记忆补齐；CI 基线落表，VERIFY-005 转进行中 |
| 2026-11-25 01:03:44 +08:00 | 1.9.18 | 落地 OPT-001~012；交付英文文档镜像与视频教程脚本；复核 >200 行口径；剩余 12 项 |
| 2026-11-25 15:59:52 +08:00 | 1.9.17 | 核对进度、归档完成项、重评优先级并记录时间戳 |
| 2026-11-25 | 1.9.17 | 系统性文档完善：新增 7 份文档并登记 12 项优化与 7 项验证项 |
| 2026-11-23 | 1.9.17 | 功能增强提案批量落地 15/16；C 与 D 已完成项归档 |
| 2026-11-08 | 1.9.17 | E-2 闭环；CI PHP 7.4 lint 矩阵；版本统一 |

---

*本清单为过程性文档，随迭代更新；版本号变更见根 `CHANGELOG.md`。已完成项见 `docs/tasks-done.md`。*
