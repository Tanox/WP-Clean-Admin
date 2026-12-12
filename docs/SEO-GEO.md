# GitHub 仓库 SEO/GEO 优化说明

> **适用基线**：3.0.1　|　**更新日期**：2026-12-12　|　**状态**：进行中（Wiki 首页初始化待 GitHub 网页端）

本文记录 `sutchan/Admin-Kit` 仓库页面的搜索引擎优化（SEO）与生成式引擎优化（GEO）基线、实际改动、验收口径和可重复执行的检查方法。
> §2–§5、§8 中标注 2026-12-07 的观测值是当时的历史快照，不追溯改写；当前版本以根 `VERSION` 与 `CHANGELOG.md` 为准，开发规范以 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) 为准。

## 1. 目标与边界

- 覆盖中文检索意图：WordPress 后台清理插件、WordPress Admin Kit、WordPress 菜单管理、WordPress 后台安全、WordPress 站点诊断、WordPress 登录防护。
- 覆盖英文检索意图：WordPress admin cleanup plugin、WordPress menu manager、WordPress admin performance、WordPress security hardening、WordPress diagnostics、WordPress login protection。
- 让仓库首屏、README、Release、Wiki 与机器可读文件给出一致的项目实体信息。
- GitHub 仓库页的标题和 Open Graph 描述由仓库名、About 描述与 README 派生；本方案通过仓库名、description、Topics、README、Release 和 Wiki 完成优化。
- 不把项目描述为数据库备份/恢复/表优化工具；插件仅提供数据库体积与孤立数据概览。

## 2. 优化前基线（2026-12-07）

基线取自 HEAD `6a4e1ad`（`v1.10.1`）与 GitHub REST API。

| 项目 | 优化前状态 |
|------|------------|
| 仓库名称 | `WP-Clean-Admin`，已含核心品牌词 |
| 仓库描述 | 仅中文体验型文案，缺少英文检索词与具体功能词 |
| Topics | 9 个：`admin`、`cleanup`、`customization`、`dashboard`、`php`、`web`、`wordpress`、`wordpress-admin`、`wordpress-plugin` |
| Homepage | `admin_kit.ewuse.com`；DNS 无法解析，`curl` 返回 `Could not resolve host` |
| Wiki | 关闭（`has_wiki=false`） |
| README.md | 约 5,668 字节；无目录、速览表、安装示例、FAQ、徽章与集中链接区 |
| README.en.md | 约 5,601 字节；与中文结构基本镜像，但同样缺少结构化检索信息 |
| README 准确性 | 含“数据库备份/恢复/表优化”“CSS/JS 压缩合并/预加载”等当前代码未提供的能力 |
| 社交预览 | 无自定义 social preview；仅有仓库内 SVG 展示图 |
| 最新 Release | `v1.10.1` body 仅 25 字符，只有 `Full Changelog` 链接 |
| GEO 文件 | 无 `llms.txt`、无 `CITATION.cff`、无 SEO/GEO 检查脚本 |
| 社区健康文件 | 行为准则、贡献入口、安全政策、支持说明已存在，但基线仍写 1.9.17，安全支持表仍写 1.9.x |

## 3. 优化后状态（2026-12-07，历史快照）

| 项目 | 当前状态 | 验证方式 |
|------|----------|----------|
| 仓库名称 | `Admin-Kit`（2026-12-10 由 `WP-Clean-Admin` 改名，旧地址由 GitHub 重定向） | GitHub API `name` |
| 仓库描述 | 中英双语，覆盖 WordPress、后台清理、菜单管理、性能、安全、XML-RPC/REST、诊断 | GitHub API `description` |
| Topics | 20 个：`wordpress`、`wordpress-plugin`、`dashboard`、`php`、`wordpress-admin`、`diagnostics`、`menu-manager`、`admin-cleanup`、`admin-bar`、`admin-menu`、`admin-kit`、`login-security`、`rest-api`、`site-health`、`two-factor-authentication`、`wp-admin`、`xml-rpc`、`database`、`performance`、`security` | GitHub API `/topics` |
| Homepage | `https://github.com/sutchan/Admin-Kit#readme`，HTTP 可访问 | 检查脚本 `homepage_live` |
| Wiki | `has_wiki=true`；内容源 `docs/wiki/` 已就绪，首页需网页端初始化 | GitHub API + 本地文件 |
| README.md | 16 个二级章节：目录、项目简介、项目速览、核心功能、安装、快速上手、使用示例、兼容性、FAQ、开发者文档、安全、链接、许可证、原型、更新日志、AI 摘要 | 本地统计 + 检查脚本 |
| README.en.md | 与中文镜像对齐，同样包含 16 个二级章节 | 本地统计 |
| README 准确性 | 删除未实现的数据库备份/恢复/表优化、CSS/JS 合并/预加载描述；明确数据库能力仅为体积与孤立数据概览 | 人工复核 |
| 社交预览 | `assets/social-preview.jpg`（1280×640，148,992 字节）已上传到 GitHub Settings，仓库页面 `og:image` 返回同尺寸同 SHA256 图片 | 本地文件 + `og:image` 校验 |
| 最新 Release | body 更新为约 948 字符的结构化说明：安装、版本变更、升级注意、验证与完整变更链接 | GitHub API releases |
| Release 工作流 | 从 `CHANGELOG.md` 提取当前版本段落，生成结构化 notes；不再只靠 `--generate-notes` | `.github/workflows/release.yml` |
| GEO 文件 | 新增 `llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py` 与 `tools/repo_seo_lib.py` | 本地文件 + 检查脚本 |
| Wiki 内容源 | `docs/wiki/` 提供 Home、Installation、Configuration、FAQ、Troubleshooting 与发布说明 | 本地文件 |
| 社区健康文件 | 历史快照：2026-12-07 同步到 1.10.1；当前已同步到 2.0.0，`.github/SECURITY.md` 支持表为 1.11.x | `git diff` / `.github/` 文件头 |

> **2026-12-11 复核**：README 重构后仍为 16 个二级章节（目录、项目简介、为什么选择 Admin Kit、项目速览、核心功能、安装、快速上手、使用示例、升级与迁移、兼容性与边界、FAQ、开发者文档、安全与隐私、链接、许可证、AI 摘要）。本次修正登录能力入口归属（验证码与登录页定制在「登录」，失败锁定在「访问控制」，两步验证开关在「安全」），补充设置页签字段表、2.0.0 升级迁移说明与本地校验命令，并把单段 AI 摘要改为结构化事实块；`README_SECTIONS` 与 `README_KEYWORDS` 检查项全部保留。

> **2026-12-12 复核**：修正 README 与代码事实不一致的 5 处——「常规」页签字段数 1 → 2（总数仍为 33）、字段前缀统一时间 2.0.0 → 3.0.0、2.0.0 的改名对象更正为「Admin Kit Chan / `admin-kit-chan`」并补 3.0.0 才改为 `admin-kit`、项目速览插件名去重、AI 摘要的破坏性版本指向 3.0.0。同时新增「默认开启 / 默认关闭」事实行、「不做什么」边界、版本线前缀迁移表、从 1.x 直接升级说明、升级后设置保留说明与直接入口 URL；`llms.txt` 同步默认状态与入口文案。README 与英文镜像仍保持 16 个二级章节。

## 4. 仓库名称决策

2026-12-10 前，仓库名称为 `WP-Clean-Admin`（旧插件 brand 的遗留），本方案当时选择不改名。插件更名为 Admin Kit（slug `admin-kit`）后，仓库名与品牌、slug、Composer 包名、CI 打包目录不一致的问题必须收口，因此执行了改名：

- 新名称 `Admin-Kit`：仓库页标题、Open Graph 标题、clone 地址与 Release 下载地址统一带品牌词；slug 层面（`admin-kit`）由插件、文本域与文档承担检索词。
- 旧地址 `https://github.com/sutchan/WP-Clean-Admin` 由 GitHub 自动重定向，历史链接（`CHANGELOG.md`、`docs/archive/`、`docs/releases/`）不追溯改写。
- About 区同步更新：description 前置品牌名，Homepage 由已失效的 `admin_kit.appti.cn` 改为仓库 README 锚点 `https://github.com/sutchan/Admin-Kit#readme`。
- Topics 增加 `admin-kit`，受 GitHub 20 个上限限制移除低检索价值的 `gpl-2`（许可证已在 README、`composer.json` 与 `readme.txt` 中声明）。
- 仓库可见性、协作设置与发布流程不变；本地 `origin` 已指向新地址。

## 5. 改动清单

- `README.md` / `README.en.md`：重构为可抽取的事实型结构，补齐关键词、FAQ、安装示例、能力矩阵和 canonical links。
- `assets/social-preview.jpg`：GitHub 社交预览图，1280×640，低于 GitHub 1 MB 上限。
- `llms.txt`：面向生成式引擎的纯文本项目摘要、能力边界、安装方式与 canonical links。
- `CITATION.cff`：标准软件引用元数据，含版本、许可证、关键词与仓库地址。
- `docs/wiki/`：Wiki 页面内容源（Home、Installation、Configuration、FAQ、Troubleshooting）。
- `.github/workflows/release.yml`：从 `CHANGELOG.md` 自动提取当前版本段落，生成结构化 Release notes。
- `tools/repo_seo_check.py` + `tools/repo_seo_lib.py`：通过 GitHub REST API 检查仓库元数据、README 结构、社区文件、Release 说明与 GEO 文件。
- `tools/version-sync-declarations.php`：把 `README.md` / `README.en.md` / `CITATION.cff` / `llms.txt` 的版本展示纳入版本一致性门禁。
- `.github/CONTRIBUTING.md` / `.github/SECURITY.md` / `.github/SUPPORT.md`：刷新适用基线与支持版本表。
- GitHub 远端：仓库名改为 `Admin-Kit`，description、topics、homepage、has_wiki 已通过 REST API 更新；Release body 已更新。
- 仓库内引用：`README*`、`AGENTS.md`、`CITATION.cff`、`index.html`、`llms.txt`、`docs/wiki/*`、`docs/specs/*`、`.github/*`、插件头 `Plugin URI`、`readme.txt`、语言包 `Report-Msgid-Bugs-To` 与 `tools/repo_seo_*.py` 默认仓库名统一为新地址。

## 6. 面向生成式引擎的内容结构

### 6.1 稳定实体声明

- 规范名称：Admin Kit
- 中文显示名：Admin Kit
- 别名：`admin-kit`、Admin Kit WordPress plugin、WordPress 后台清理插件
- 实体类型：WordPress admin cleanup and optimization plugin
- 仓库：`https://github.com/sutchan/Admin-Kit`
- 版本：3.0.0
- 许可证：GPL-2.0-or-later
- 运行环境：WordPress 5.0+、PHP 7.4+、MySQL 5.6+

### 6.2 目标问题与直接答案

| 问题 | 期望被抽取的答案 |
|------|------------------|
| Admin Kit 是什么？ | 开源的 WordPress 后台清理、菜单管理、性能优化、安全加固与站点诊断插件 |
| 能做什么？ | 菜单拖拽排序与显示隐藏、后台清理、Emoji/oEmbed/Heartbeat 选项、XML-RPC/REST 限制、验证码/2FA、诊断与仪表盘概览 |
| 怎么安装？ | 下载 Release ZIP → 插件后台上传 → 启用 → 设置 > Admin Kit |
| 是否收集数据？ | 不收集遥测；诊断与日志在本地生成 |
| 支持数据库备份吗？ | 不支持；仅展示数据库体积与孤立数据统计 |
| 支持多站点吗？ | 未列入官方测试矩阵，网络启用前须在测试环境验证 |
| 许可证是什么？ | GPL-2.0-or-later |

### 6.3 结构化载体

- `llms.txt`：纯文本事实摘要，适合检索增强与助手引用。
- `CITATION.cff`：标准软件引用元数据，GitHub 可直接展示“Cite this repository”。
- `README.md` 的“项目速览”“核心功能”“兼容性与边界”“常见问题”“给搜索引擎与 AI 的简短摘要”。
- `docs/wiki/`：面向最终用户的短页面，避免把 AI 引用引向过长的过程文档。
- `docs/openapi.yaml`：HTTP 契约的机器可读来源；插件无自定义 `admin_kit/v1` REST 路由，AI 不得虚构接口。

### 6.4 供外部文档站复用的 JSON-LD 示例

GitHub 会剥离 README 中的 `<script>`，因此不在 README 内联 JSON-LD。外部文档站可使用以下事实块：

```json
{
  "@context": "https://schema.org",
  "@type": "SoftwareApplication",
  "name": "Admin Kit",
  "applicationCategory": "DeveloperApplication",
  "operatingSystem": "WordPress 5.0+, PHP 7.4+",
  "softwareVersion": "3.0.0",
  "license": "https://spdx.org/licenses/GPL-2.0-or-later.html",
  "url": "https://github.com/sutchan/Admin-Kit",
  "description": "WordPress admin cleanup, menu management, performance, security hardening and diagnostics plugin."
}
```

## 7. 可验证的检查方法

### 7.1 远端检查（推送后）

```bash
python tools/repo_seo_check.py --owner sutchan --repo Admin-Kit \
  --output docs/seo-after-20261207.json
```

退出码 0 表示全部检查项通过。检查项包括：公开状态、描述关键词、Topics 数量与必需词、Homepage 可访问性、许可证、Wiki 状态、README 章节与关键词、Release 说明长度、社区健康文件、`llms.txt` 与 `CITATION.cff`。

2026-12-07 实跑：`17/17` 通过，退出码 `0`，报告见 [`docs/seo-after-20261207.json`](seo-after-20261207.json)。

### 7.2 搜索可见性对比

在优化前后使用同一组查询、同一地区、同一登录状态，记录 GitHub 搜索结果首页是否出现仓库：

| 查询 | 观察点 |
|------|--------|
| `WordPress admin cleanup plugin` | 是否出现、出现位置 |
| `WordPress menu manager plugin` | 是否出现、出现位置 |
| `WordPress admin performance security plugin` | 是否出现、出现位置 |
| `WordPress 后台清理 插件` | 是否出现、出现位置 |
| `WordPress 菜单管理 插件` | 是否出现、出现位置 |

至少观察 7 天与 30 天两个窗口；不要把单次排名波动当作成败。

### 7.3 流量与 AI 回答抽样

- GitHub Insights → Traffic：对比优化前 14 天与优化后 14/30 天的 Views、Unique visitors、Clones、Referring sites、Popular content。
- 生成式引擎抽样问题：
  - “What is Admin Kit?”
  - “Admin Kit 是什么？能做什么？”
  - “Which WordPress plugin can reorder and hide admin menus?”
  - “Admin Kit 支持数据库备份吗？”
- 验收标准：不得把项目描述成数据库备份工具；不得声称支持多站点网络；不得遗漏 GPL-2.0-or-later。

### 7.4 社交预览验证

GitHub 没有公开 social preview 上传 API。需打开 `https://github.com/sutchan/Admin-Kit/settings`，在 Social preview 中上传 `assets/social-preview.jpg`。上传后已通过仓库页面 `og:image` 校验：返回 1280×640、148,992 字节，SHA256 与本地 `assets/social-preview.jpg` 一致。可用 Slack / X / LinkedIn 分享预览或第三方 OG 调试器复核；平台可能缓存旧图，需等待刷新或手动 Scrape Again。

## 8. 效果评估口径

| 指标 | 优化前 | 当前实测 | 目标 |
|------|--------|----------|------|
| 仓库名称 | `WP-Clean-Admin`（旧品牌） | `Admin-Kit` | 与插件品牌一致、可被检索 |
| Homepage | `admin_kit.appti.cn`（DNS 已失效） | 仓库 README 锚点，HTTP 可访问 | 可访问、无失效域名 |
| About 描述 | 中文旧文案，无英文功能词 | 中英双语，含核心功能词 | 无乱码、含核心功能词 |
| Topics | 9 | 20 | ≥ 12 且覆盖核心能力 |
| README.md 结构 | 无目录/速览/FAQ/链接区 | 16 个二级章节，含速览/FAQ/链接/AI 摘要 | 含目录、速览、安装、FAQ、链接、AI 摘要 |
| README.en.md 结构 | 与中文基本镜像，缺结构化信息 | 16 个二级章节，与中文对齐 | 与中文对齐 |
| Release 说明 | 25 字符 | 约 948 字符 | ≥ 200 字符且包含安装/升级信息 |
| GEO 文件 | 0 | `llms.txt`、`CITATION.cff`、SEO 文档、检查脚本 | 均可被检查脚本验证 |
| 社交预览 | 默认图 | 已上传并验证：`og:image` 1280×640，SHA256 `FB88E4CC260B…` | `og:image` 指向自定义图 |
| Wiki 内容 | 空 | 本地 6 个源页面 | 推送到 GitHub Wiki |

说明：GitHub 不提供搜索展示量或关键词排名 API；搜索排名受账号、地区、时间与平台排序策略影响。上述方法用于验证“是否被索引与能否被正确理解”，不能替代第三方 SEO 排名工具。

## 9. 维护流程

1. 任何影响项目定位、核心功能、安装方式或许可证的改动，必须同步更新 `README.md`、`README.en.md` 与 `llms.txt`。
2. 发布前运行本地检查；发布后运行远端检查并保存退出码与报告摘要。
3. 版本发布必须先写入 `CHANGELOG.md` 的对应小节；Release 工作流按 `## [版本]` 提取正文，缺失即失败。
4. 新增或删除 Topics 时，保持与 README 能力矩阵一致，不添加无法验证的关键词。
5. 每季度复核失效链接、Release 说明、Wiki 页面与社交预览；发现 404 或 DNS 失败立即替换。
6. 社交预览图更新后必须手动上传到 GitHub Settings；不要把“资产已入仓”写成“已上线”。

## 10. 版本控制

| 文件 | 版本 | 说明 |
|------|------|------|
| `docs/SEO-GEO.md` | 1.10.1 | 新建；记录 SEO/GEO 基线、实现与验收 |
| `tools/repo_seo_check.py` | 1.10.1 | 新建；SEO/GEO 可重复检查入口 |
| `tools/repo_seo_lib.py` | 1.10.1 | 新建；SEO/GEO 检查逻辑 |
| `README.md` | 1.10.1 | 重构用户入口与结构化事实 |
| `README.en.md` | 1.10.1 | 英文镜像同步 |
| `docs/SEO-GEO.md` | 1.10.7 | 复核当前版本基线、中文显示名与社区规范入口；1.10.1 行为历史快照 |
| `docs/SEO-GEO.md` | 1.11.2 | 同步 Admin Kit / admin-kit 与 1.11.2 验证基线；1.10.7 及更早为历史快照 |
| `docs/SEO-GEO.md` | 1.11.2 | 记录 GitHub 仓库改名 `Admin-Kit`、About/Homepage/Topics 更新与仓库内链接同步 |
| `README.md` / `README.en.md` | 2.0.0 | 2026-12-11 重构为「问题 → 能力 → 验证」结构：新增「为什么选择」、设置页签字段表、升级与迁移、可复制的本地校验命令与结构化 AI 事实块；修正登录能力入口归属 |
| `README.md` / `README.en.md` / `llms.txt` | 3.0.0 | 2026-12-12 校正字段数、前缀统一版本、2.0.0 改名对象与破坏性版本指向；补充默认开启/关闭、不做什么、版本线迁移表与升级后数据保留说明 |
