# 文档索引与编写约定

> **适用基线**：2.0.1　|　**更新日期**：2026-12-11
> 本文是 `docs/` 目录的索引与文档元规范。开发规范（编码、命名、提交、分支、审查）以 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) 为唯一权威来源，本文不重复其条文；原根目录 `CONTRIBUTING.md` 已删除，不再恢复或引用。
> 每份现行文档均含目录、适用基线、状态与文末版本控制表；历史快照除外。版本以根 `VERSION` 为唯一来源，纯文档变更只记入根 `CHANGELOG.md [Unreleased]`，不提升插件版本。

---

## 1. 文档地图

### 1.1 根目录（权威文档）

| 文件 | 读者 | 职责 | 状态 |
|------|------|------|------|
| [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) | 贡献者 / AI 助手 | **开发规范唯一来源**：编码风格、命名约定、目录组织、提交格式、分支管理、代码审查、测试、版本与发布 | 权威 |
| [`README.md`](../README.md) | 用户 | 功能介绍、安装、使用说明、FAQ | 用户文档 |
| [`README.en.md`](../README.en.md) | 英文用户 | `README.md` 的英文镜像，功能列表与版本号须同步 | 用户文档 |
| [`DEVELOPMENT.md`](../DEVELOPMENT.md) | 开发者 | 环境搭建、常用命令（快速参考） | 快速参考 |
| [`AGENTS.md`](../AGENTS.md) | AI 助手 | 工作指南、目录边界、规范与提案流程 | 助手指令 |
| [`CHANGELOG.md`](../CHANGELOG.md) | 所有人 | **唯一版本变更历史来源** | 权威 |
| [`LICENSE`](../LICENSE) | 所有人 | GPLv2 或更高版本 | 权威 |

### 1.2 `docs/`（工程文档）

> 现行 `.en.md` 英文镜像共 **8 份**：`README.en.md`、`user-guide.en.md`、`installation-guide.en.md`、`faq-troubleshooting.en.md`、`api-reference.en.md`、`overview.en.md`、`overview-modules.en.md`、`optimizations.en.md`。中文原文为权威，英文逐节对应；中文原文变更须同批同步英文镜像。

| 文件 | 职责 | 说明 |
|------|------|------|
| `README.md`（本文） | 文档索引、编写格式、术语与状态标注规则 | 元规范 |
| `README.en.md` | 本文的英文镜像（索引、格式约定与术语表） | 元规范（英，8 份之一） |
| `tasks.md` | 进行中 / 待办任务清单（当前 6 项） | 仅保留未完成项 |
| `tasks-done.md` | 已完成任务与历史进度日志归档 | 只增不改，保持主清单精简 |
| [`项目概述.md`](项目概述.md) / [`overview.en.md`](overview.en.md) | 背景、目标、技术栈选型、架构设计与目录速览 | 现行文档（中/英） |
| [`安装部署指南.md`](安装部署指南.md) / [`installation-guide.en.md`](installation-guide.en.md) | 环境依赖、安装配置、多环境方案与验证方法 | 现行文档（中/英） |
| [`功能模块说明.md`](功能模块说明.md) / [`overview-modules.en.md`](overview-modules.en.md) | 按模块的核心功能、业务流程图与关键逻辑 | 现行文档（中/英） |
| [`API接口文档.md`](API接口文档.md) / [`openapi.yaml`](openapi.yaml) | HTTP 接口：路径/方法/参数/响应/错误码/示例；OpenAPI 3.1 机器可读契约（含 5 个 AJAX action） | 现行文档 |
| [`user-guide.md`](user-guide.md) / [`user-guide.en.md`](user-guide.en.md) | 角色权限、操作流程图与详细步骤（含 T013 内容） | 现行文档（中/英） |
| [`video-tutorial.md`](video-tutorial.md) | 视频教程脚本与分镜：分集规划、逐字旁白、屏幕操作与素材清单（T015） | 现行文档（英文镜像未翻译） |
| [`FAQ与故障排除.md`](FAQ与故障排除.md) / [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) | 常见问题、排障矩阵、诊断方法与紧急恢复 | 现行文档（中/英） |
| [`优化建议.md`](优化建议.md) / [`optimizations.en.md`](optimizations.en.md) | 代码/架构/性能/UX 评估结论与 12 项优化建议（背景/方案/效果/优先级/实施状态） | 评估结论（12 项已实施；覆盖率、多站点等验证项未闭环） |
| [`api-reference.md`](api-reference.md) / [`api-reference.en.md`](api-reference.en.md) | 全局函数、过滤器、选项与核心类速查（T014） | 快速参考；HTTP 契约以上方 OpenAPI 文档为准 |
| [`版本管理规范.md`](版本管理规范.md) | 根 `VERSION` 单一版本源、受管声明矩阵、更新流程、冻结范围与校验机制 | 权威 |
| [`测试计划.md`](测试计划.md) | 完整测试策略：范围、分层、环境与工具、功能/兼容/安全/性能、边界、验收标准、缺陷与回归、用例组织与报告 | 权威 |
| [`插件提交规范.md`](插件提交规范.md) | WordPress.org 提交包口径与 `export-ignore` 缺口、`readme.txt` 元数据规则、命名政策、Plugin Check 基线与处置分级、提交清单 | 权威（英文镜像未翻译） |
| [`临时文件管理规范.md`](临时文件管理规范.md) | 仓库临时文件目录、命名与清理约定 | 快速参考 |
| [`SEO-GEO.md`](SEO-GEO.md) | GitHub 仓库 SEO/GEO 基线、关键词策略、结构化内容、检查方法与效果评估 | 现行文档 |
| [`seo-after-20261207.json`](seo-after-20261207.json) | 仓库 SEO/GEO 优化后检查结果快照 | 证据快照 |
| [`releases/`](releases/) | 已发布版本的结构化 Release notes 源文件 | 发布记录 |
| [`wiki/`](wiki/) | GitHub Wiki 页面内容源（首页、安装、配置、FAQ、故障排除） | Wiki 内容源 |

### 1.3 其它目录

| 目录 | 内容 | 规则 |
|------|------|------|
| [`specs/`](specs/) | 功能规范（原 `openspec/specs/`，历史设计层，已统一标注 2.0.0 现行边界） | 规范/需求基线；现行实现以 `AdminKitChan/includes/modules/` 与 `docs/openapi.yaml` 为准 |
| [`changes/`](changes/) | 变更提案（原 `openspec/changes/`） | 提案记录，完成后移入 `archive/` |
| [`docs/archive/`](archive/) | 归档的规范文档与旧提案（原 `openspec/archive/`） | **只读历史归档**，不作为当前事实依据 |
| [`project.md`](project.md) / [`spec-config.yaml`](spec-config.yaml) / [`spec-changelog.md`](spec-changelog.md) | 原 OpenSpec 项目上下文、工具配置、规范文档变更记录 | 历史快照/配置，规范文档变更记录已停更 |
| [`archive/`](../archive/) | 1.9.12 归档的 legacy 死代码（`legacy-includes-1.9.12/`） | **只读**，禁止引用、修改、复制回插件 |
| [`.github/`](../.github/) | CI 工作流、PR/Issue 模板、社区健康文件（`SECURITY.md`、`SUPPORT.md`、`CODE_OF_CONDUCT.md`、`FUNDING.yml`）、`CODEOWNERS`、`dependabot.yml`、`copilot-instructions.md` | 流程配置 |

> 目录边界与「插件目录只放运行时代码」的硬约束见 `AGENTS.md` §2 与 `.github/CONTRIBUTING.md` §2。

### 1.4 推荐阅读路径

| 读者 | 路径 |
|------|------|
| 站点管理员 | [`用户操作指南`](user-guide.md) → [`安装部署指南`](安装部署指南.md) → [`FAQ与故障排除`](FAQ与故障排除.md) |
| 开发者 / 扩展作者 | [`项目概述`](项目概述.md) → [`功能模块说明`](功能模块说明.md) → [`API接口文档`](API接口文档.md) + [`openapi.yaml`](openapi.yaml) |
| 贡献者 / AI 助手 | [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) → 本文 → [`tasks.md`](tasks.md) → [`优化建议.md`](优化建议.md) |
| 英文读者 | [`README.en.md`](README.en.md) → [`user-guide.en.md`](user-guide.en.md) → [`installation-guide.en.md`](installation-guide.en.md) → [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) → [`api-reference.en.md`](api-reference.en.md) → [`overview.en.md`](overview.en.md) |

---

## 2. 文档编写格式（统一）

1. **标题**：ATX（`#`），章节连续编号，**同一文档内不得重复编号**；`##` 为一级章节，`###` 为子节。
2. **语言**：简体中文为主；英文文档采用 `<原文件名>.en.md` 命名（如 `user-guide.en.md`），与中文原文逐节对应。技术标识符（类名、函数名、路径、命令）使用行内代码反引号。
3. **路径引用**：使用仓库根相对路径，写成 `` `AdminKitChan/includes/autoload.php:46` `` 形式（路径:行号）。禁止引用已不存在的路径。
4. **表格**：用于清单、映射、状态对照；表头与分隔行齐全，状态值统一为 `待办` / `进行中` / `已完成` / `阻塞`。
5. **任务清单**：使用 `- [ ]` / `- [x]`；`docs/tasks.md` 只放未完成项，完成项与历史进度日志一并移入 `docs/tasks-done.md`，不得在主清单保留历史进度段。
6. **代码块**：必须标注语言（`php`、`bash`、`json`、`text`）；命令默认在仓库根执行，若需在 `AdminKitChan/` 执行须显式写出 `cd AdminKitChan`。
7. **OPENSPEC 标记已废止**：原 `openspec/` 已并入 `docs/`，所有文档统一遵循本节格式，**不得**再使用 `<!-- OPENSPEC:START -->` / `<!-- OPENSPEC:END -->`。
8. **文件命名**：带日期的快照用 `名称_YYYYMMDD.md`；稳定文档用固定名。历史文件保留原名不重命名。
9. **编码**：UTF-8 无 BOM，行尾 LF，末尾保留换行。

---

## 3. 版本与状态标注（必须）

- 每份文档首部用引用块（`>`）标注：`适用基线`（当前插件版本）、`更新日期`、必要时加 `状态`（权威 / 历史快照 / 进行中）。
- 版本号必须与根 `VERSION` 一致（插件头 `Version:` 与 `WPAK_VERSION` 为派生声明）；**禁止**在文档中写死旧版本作为「当前版本」。
- 历史文档中出现旧版本号（如 1.8.3）时，必须同时标注「历史基线快照，不代表当前状态」，并在 §1 索引中被标为历史快照。
- 提及具体提交时写短哈希（如 `5fd486d`）；版本变更历史只写入 `CHANGELOG.md`，其它文档引用而不复制。
- 状态术语统一：权威、快速参考、用户文档、助手指令、历史快照、进行中、待办、已完成、阻塞、只读。

---

## 4. 术语一致性

完整术语表见 `.github/CONTRIBUTING.md` §10。摘要（左侧为统一用语，右侧为禁止使用的过时说法）：

| 统一用语 | 禁止 / 过时说法 |
|----------|-----------------|
| 权威体系（或 `modules/` 体系） | 新模块化架构（推荐使用）、双体系副本 |
| 归档层（或 `archive/`） | 旧架构类文件（向后兼容）、传统层 |
| 任务 trait / 组合 trait | 子模块、trait 套 trait |
| 治理拆分 | 泛指的「重构」 |
| 引导主文件 | 核心类 `Core`（指 `admin-kit-chan.php` 时） |
| 版本源（根 `VERSION`；派生：插件头 `Version:` + `WPAK_VERSION`） | 各文件各自维护版本号 |

---

## 5. 文档更新同步清单

修改代码后，按下表检查文档是否需同步（详见 `.github/CONTRIBUTING.md` §9.2）：

| 变更类型 | 必须更新的文档 |
|----------|----------------|
| 版本号变化 | 只改根 `VERSION`，运行 `php tools/version-sync.php --write`；派生插件头/常量、`readme.txt`、`README.md`/`README.en.md`、语言文件头、`@version`、治理文档适用基线；`CHANGELOG.md` 人工补版本小节；详见 [`版本管理规范.md`](版本管理规范.md) |
| 新增/变更英文镜像 | 对应中文原文的 `.en.md` 文件（含「适用基线」头与文末版本控制表）；新增中文文档时同步登记英文镜像状态（未翻译须在本文 §1.2 明确标注） |
| 目录结构变化 | `.github/CONTRIBUTING.md` §2、`DEVELOPMENT.md`、`AGENTS.md` §2、本文 §1、`AdminKitChan/includes/modules/README.md` |
| 新增/修改公开 API | `CHANGELOG.md`、对应 `docs/specs/<功能>/spec.md` |
| 治理拆分完成 | `docs/tasks.md`（移出）→ `docs/tasks-done.md`（归档）；完成项与历史进度日志按同一路径归档，并同步 `CHANGELOG.md` |
| CI / 分支策略变化 | `.github/workflows/ci.yml`、`.github/CONTRIBUTING.md` §6/§7、`docs/tasks.md` |
| 提交包内容 / Plugin Check 基线变化 | [`插件提交规范.md`](插件提交规范.md)（§2 打包口径、§5 基线与处置分级）、`.gitattributes`、`.github/CONTRIBUTING.md` §9.4 |

---

## 6. 规范与提案流程（原 OpenSpec，已并入 docs）

> 独立 `openspec/` 目录已取消，原 `openspec/AGENTS.md` 与 `openspec/README.md` 的内容合并于此。规范与提案文档统一遵循本文 §2，**不再使用 `<!-- OPENSPEC:START -->` / `<!-- OPENSPEC:END -->` 标记**。

| 路径 | 职责 | 状态 |
|------|------|------|
| [`specs/`](specs/) | 已确立的功能规范（历史设计层，统一标注 2.0.0 现行边界） | 需求/设计基线；现行实现以模块代码与 OpenAPI 为准 |
| [`changes/`](changes/) | 进行中的变更提案 | 提案记录 |
| [`archive/`](archive/) | 归档的旧提案与规范文档 | 只读历史 |
| [`project.md`](project.md) | 原 OpenSpec 项目上下文 | 1.9.17 历史快照 |
| [`spec-config.yaml`](spec-config.yaml) | 规范驱动工具配置 | 配置 |
| [`spec-changelog.md`](spec-changelog.md) | 规范文档自身变更记录 | 已停更 |

### 6.1 编写格式

1. 章节 ATX 标题连续编号，同一文档内不得重复编号；状态值统一为 `待办` / `进行中` / `已完成` / `阻塞`。
2. 首部引用块标注适用基线与更新日期；历史基线须显式标注，不代表当前状态。
3. 规范类目录使用小写连字符；带日期快照用 `名称_YYYYMMDD.md`，历史文件保留原名。
4. 路径引用使用仓库根相对路径；不得把归档层或已删除路径写成现行实现。
5. 术语遵循 [`.github/CONTRIBUTING.md §10`](../.github/CONTRIBUTING.md)；完整格式见本文 §2。

### 6.2 变更流程

1. 新增功能或破坏性变更：在 `docs/changes/<变更名>/` 创建 `proposal.md`、`tasks.md`，必要时补 `design.md` 与 `specs/` 增量。
2. 提案确认后，将稳定内容写入或更新 `docs/specs/<功能>/`；实施代码变更并执行 [`.github/CONTRIBUTING.md §7`](../.github/CONTRIBUTING.md) 自检清单。
3. 功能变化写入根 `CHANGELOG.md`；纯文档变更不提升插件版本，仅记入 `[Unreleased]`。
4. 提案完成后移入 `docs/archive/`，不留在 `changes/`。

### 6.3 提交前检查

- [ ] 路径引用有效，未引用已删除的 `openspec/` 目录
- [ ] 未使用已废止的 OPENSPEC 标记
- [ ] 历史基线已标注，未把归档内容写成当前事实
- [ ] 纯文档变更已写入根 `CHANGELOG.md [Unreleased]`，插件版本未提升

---

## 7. 已知历史偏差（本次治理已对齐）

| 位置 | 历史偏差 | 处置 |
|------|----------|------|
| `DEVELOPMENT.md` | 引用不存在的 `prototype/php/`、`prototype/ui/`、`USE_MOCK`、`Core::init_modules()` | 已按当前代码重写 |
| `AGENTS.md` | 两个 `## 3.`、§5.2 声称所有文档须带 OPENSPEC 标记、§7 模块表为已归档 legacy 类名 | 已修正 |
| `.github/PULL_REQUEST_TEMPLATE.md` | 引用当时不存在的 `CONTRIBUTING.md` | 已补建；最新提交将规范迁至 `.github/CONTRIBUTING.md` 并删除根目录副本，模板引用已同步 |
| `README.md` / `README.en.md` / `SECURITY.md` / 原 `openspec/AGENTS.md`（已删除，内容并入本文 §6） | 历史版本标注不一致（1.9.13 / 1.9.10 / 1.8.x / 1.8.5） | 2026-11-07 治理节点统一至 1.9.14，此后随根 `VERSION` 继续同步 |
| `AdminKitChan/includes/modules/README.md` | 描述不存在的 `frontend/`、`admin/ajax/` 与 `Core::init_modules()` | 已按实际目录重写 |
| `.github/workflows/ci.yml` | 触发不存在的 `develop` 分支 | 已对齐为 `main` + PR |
| `docs/设计规范_20260808.md`、`docs/审计报告_20260808.md` | 基于 1.8.3 基线，描述已废弃的原型目录结构 | 已于 2026-11-25 删除（内容已失效且与现行代码不符），本索引同步移除引用 |

---

## 8. 文档版本控制

| 文档版本 | 适用插件版本 | 日期 | 维护人 | 变更摘要 |
|----------|--------------|------|--------|----------|
| 1.12 | 2.0.0 | 2026-12-11 | Tanox | 明确 `tasks-done.md` 同时归档已完成任务与历史进度日志，主清单不得保留历史进度段（纯文档变更，不 bump 插件版本） |
| 1.11 | 2.0.0 | 2026-12-10 | Tanox | `插件提交规范.md` 升至 1.5：2.0.0 干净包补回迁移层 `rename()` 与 `wpca_update_settings` 兼容桥的就地忽略后回到 0 ERROR / 0 WARNING，`Tested up to` 实测升至 7.2；§8 补齐 2.0.0 的文档版本行 |
| 1.10 | 1.11.2 | 2026-12-10 | Tanox | 插件再次更名 `Admin Kit Chan` / `admin-kit-chan`；现行文档、版本声明与语言包全面同步，Plugin Check 干净包 0 发现 |
| 1.9 | 1.11.1 | 2026-12-09 | Tanox | 插件更名 `Admin Clean Kit` / `admin-clean-kit`：`插件提交规范.md` 升至 1.3（命名政策改为已完成、Plugin Check 0 发现），现行文档同步新名称与基线（108/431、147/0、151/0） |
| 1.8 | 1.11.0 | 2026-12-09 | Tanox | `插件提交规范.md` 升至 1.2：Plugin Check 基线 126 → 2 条（0 ERROR），`plugin-check` 转阻断门禁；同步 `CONTRIBUTING.md` §7.1 文本域字面量要求与 §9.4 门禁口径（纯文档变更，不 bump 版本） |
| 1.7 | 1.11.0 | 2026-12-09 | Tanox | 登记 `插件提交规范.md`（§1.2 文档地图 + §5 同步清单新增「提交包内容 / Plugin Check 基线变化」行）（纯文档变更，不 bump 版本） |
| 1.6 | 1.10.7 | 2026-12-09 | Tanox | 全部功能规范统一历史/设计层状态头、适用基线与现行实现边界；修正 specs 基线标注与测试计划权限键（纯文档变更，不 bump 版本） |
| 1.5 | 1.10.7 | 2026-12-09 | Tanox | 规范唯一来源改为 `.github/CONTRIBUTING.md`（根副本删除）；去重文档地图、登记 8 份英文镜像与版本/临时文件规范行；同步 1.10.7 验证口径（纯文档变更，不 bump 版本） |
| 1.4 | 1.10.6 | 2026-12-09 | Tanox | 合并原 `openspec/` 到 `docs/specs`、`docs/changes`、`docs/archive`，废止 OPENSPEC 标记；新增 §6 规范与提案流程 |
| 1.3 | 1.9.19 | 2026-12-06 | Tanox | 登记 `版本管理规范.md`；版本标注与同步规则改为根 `VERSION` 单一来源 |
| 1.2 | 1.9.19 | 2026-12-03 | Tanox | 登记 `测试计划.md` 到 §1.2 文档地图 |
| 1.1 | 1.9.18 | 2026-11-25 | Tanox | 新增英文镜像章节与索引行（`README.en.md` 等 6 份）；移除已删除历史快照文档的索引与同步清单引用；登记 `临时文件管理规范.md`；`优化建议.md` 状态更新为已实施 |
| 1.0 | 1.9.17 | 2026-11-25 | Tanox | 首版：文档地图、编写格式、版本与状态标注、术语表、同步清单与历史偏差 |
