# Admin Kit

> WordPress 后台清理、菜单管理、性能取舍、安全加固与站点诊断插件——更少的后台干扰，更清晰、更快、更可控的管理体验。

**版本 3.1.0**

[![Version](https://img.shields.io/github/v/release/sutchan/Admin-Kit?label=version&sort=semver)](https://github.com/sutchan/Admin-Kit/releases)
[![CI](https://github.com/sutchan/Admin-Kit/actions/workflows/ci.yml/badge.svg)](https://github.com/sutchan/Admin-Kit/actions/workflows/ci.yml)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%E2%80%937.2-21759b)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![License](https://img.shields.io/github/license/sutchan/Admin-Kit)](LICENSE)
[![Stars](https://img.shields.io/github/stars/sutchan/Admin-Kit?label=stars)](https://github.com/sutchan/Admin-Kit/stargazers)

<p align="center">
  <img src="assets/readme-banner.svg" alt="Admin Kit — WordPress 后台清理与优化插件横幅" width="100%">
</p>

[文档索引](docs/README.md) ｜ [开发规范](.github/CONTRIBUTING.md) ｜ [变更记录](CHANGELOG.md) ｜ [问题反馈](https://github.com/sutchan/Admin-Kit/issues) ｜ [安全政策](.github/SECURITY.md)

## 目录

- [项目简介](#项目简介)
- [为什么选择 Admin Kit](#为什么选择-admin-kit)
- [项目速览](#项目速览)
- [核心功能](#核心功能)
- [安装](#安装)
- [快速上手](#快速上手)
- [使用示例](#使用示例)
- [升级与迁移](#升级与迁移)
- [兼容性与边界](#兼容性与边界)
- [常见问题](#常见问题)
- [开发者文档](#开发者文档)
- [安全与隐私](#安全与隐私)
- [相关链接](#相关链接)
- [许可证](#许可证)
- [给搜索引擎与 AI 的摘要](#给搜索引擎与-ai-的摘要)

## 项目简介

Admin Kit（slug `admin-kit`，中文显示名同名）是一个 GPL-2.0-or-later 开源的 WordPress 后台治理插件。它把站长每天都要面对的几件事收进同一个设置页：后台菜单太杂、默认组件太多、登录入口缺少防护、站点健康状态不透明。

3.0.0 是重命名版本：插件由「Admin Kit Chan」（`admin-kit-chan`）更名为「Admin Kit」（`admin-kit`），内部前缀统一为 `admin_kit_`。从 2.x 或 1.x 升级时会自动迁移旧数据，详见[升级与迁移](#升级与迁移)。

插件不修改 WordPress 核心文件，全部通过设置和官方钩子实现。每项功能都能单独开关；默认值见[项目速览](#项目速览)，启用或升级前建议逐项确认。

适合需要给客户交付干净后台的开发者与建站服务商、希望减少后台干扰的内容团队，以及需要基础安全与诊断能力的单站点站长。

## 为什么选择 Admin Kit

| 常见问题 | 插件做法 |
|----------|----------|
| 后台菜单被插件塞满，客户找不到常用入口 | 菜单页签支持顶级菜单与子菜单排序、按需显示隐藏；「设置」和插件入口受保护，不会把自己藏起来 |
| 交付站点后仍看到大量默认组件 | 一次清理管理工具栏节点、仪表盘小工具与欢迎面板、WordPress 标志、前台工具栏 |
| 想关掉表情符号 / oEmbed / Heartbeat 却要写代码 | 三个开关加内置缓存层，全部在设置页完成 |
| 登录入口没有验证码、失败锁定或两步验证 | 图形验证码、失败尝试锁定（IP + 用户名）、TOTP 两步验证 |
| 环境出问题才发现版本或配置不达标 | 六项健康规则、严重级别过滤、12 小时缓存的诊断报告 |

三条设计原则：

- **可关闭**：每项能力都有独立开关，随时恢复默认行为；默认值集中在[项目速览](#项目速览)。
- **可撤销**：不写核心文件，卸载时按 `uninstall.php` 清单清理插件数据。
- **不打扰**：运行期不发送 CSP、不收集遥测、不加载第三方外部资源。

**不做什么**（避免选型误解）：

- 不做数据库备份、恢复或表优化，只提供只读的体积与孤立数据统计。
- 不做页面缓存、对象缓存或 CDN 加速；内置缓存是可选的 API / 文件缓存层，与页面缓存不是同一层。
- 不做防火墙、恶意软件扫描或完整安全套件。
- 不提供用户或角色管理界面；访问控制只按能力与页面 slug 收口后台访问。

## 项目速览

| 项目 | 信息 |
|------|------|
| 插件名称 | Admin Kit（中文显示名同名） |
| 插件 Slug | `admin-kit` |
| 当前版本 | 3.1.0 |
| 许可证 | GPL-2.0-or-later |
| 最低环境 | WordPress 5.0+、PHP 7.4+、MySQL 5.6+（随 WordPress 5.0 要求） |
| 已验证环境 | WordPress 7.2（本地集成测试）；PHP 7.4–8.3（CI 矩阵） |
| 文本域 | `admin-kit` |
| 界面语言 | 简体中文、English |
| 默认开启 | 仪表盘概览小工具、站点诊断面板（诊断自动刷新与告警默认关闭） |
| 默认关闭 | 后台清理、表情符号/oEmbed/Heartbeat、内置缓存、版本号隐藏、XML-RPC 禁用、REST 限制、访问控制、登录验证码、失败锁定、两步验证 |
| 代码命名空间 | `AdminKit\Modules\*` |
| 仓库地址 | https://github.com/sutchan/Admin-Kit |
| 文档索引 | [`docs/README.md`](docs/README.md) |
| 变更记录 | [`CHANGELOG.md`](CHANGELOG.md) |

## 核心功能

四组能力共 10 项，入口统一在 **设置 > Admin Kit**（英文 Settings > Admin Kit），需要 `manage_options` 权限。

### 后台与菜单

| 能力 | 具体内容 | 入口 |
|------|----------|------|
| 后台菜单管理 | 拖拽调整顶级菜单顺序与子菜单位置，按需显示或隐藏顶级菜单与子菜单；设置页和插件自身入口受保护 | 菜单 |
| 后台清理 | 清理管理工具栏节点、移除默认仪表盘小工具与欢迎面板、隐藏 WordPress 标志、隐藏前台管理工具栏 | 清理 |
| 仪表盘概览 | 只读展示数据库体积、transients 数量、孤立 postmeta 与孤立 termmeta 数量 | WordPress 仪表盘 |

### 性能

| 能力 | 具体内容 | 入口 |
|------|----------|------|
| 前端脚本精简 | 禁用表情符号脚本、oEmbed 前端脚本与发现链接、Heartbeat API 轮询 | 性能 |
| 内置缓存 | API 与文件缓存层，缓存时长可设 60–86400 秒（默认 3600） | 性能 |

### 安全、访问与登录

| 能力 | 具体内容 | 入口 |
|------|----------|------|
| 访问控制 | 无 `manage_options` 用户跳离后台、按 slug 限制指定后台页面、回收插件/主题/导入导出能力、登录失败锁定（默认 5 次，窗口 300 秒） | 访问控制 |
| 安全加固 | 隐藏 WordPress 版本号、禁用 XML-RPC、匿名 REST 请求返回 403、TOTP 两步验证开关 | 安全 |
| 登录页定制与验证码 | 图形验证码（依赖 GD）、Logo / 背景 / 页头链接与标题 / 页脚内容 / body class | 登录 |

### 诊断与本地化

| 能力 | 具体内容 | 入口 |
|------|----------|------|
| 站点诊断 | 检查 `php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open` 六项规则；报告以 `admin_kit_health_report` transient 缓存 12 小时，支持严重级别过滤与后台提示 | 诊断 |
| 多语言 | 简体中文与英文语言包，遵循 WordPress i18n 规范 | 全站 |

<p align="center">
  <img src="assets/features.svg" alt="Admin Kit 核心功能" width="100%">
</p>

## 安装

环境要求：WordPress 5.0+、PHP 7.4+、MySQL 5.6+（随 WordPress 5.0 要求）；已在 WordPress 7.2 上完成安装、启用与设置页渲染验证。

当前发布渠道为 GitHub Releases；若后续在 WordPress.org 插件目录上架，也可以直接在后台搜索「Admin Kit」安装。

### 方式一：后台上传安装包

1. 从 [Releases](https://github.com/sutchan/Admin-Kit/releases) 下载最新 `admin-kit-v*.zip`。
2. 进入 WordPress 后台「插件 > 安装插件 > 上传插件」。
3. 选择 ZIP 文件，点击「现在安装」，安装完成后点击「启用」。

### 方式二：手动上传

将解压后的 `admin-kit/` 目录放入 `wp-content/plugins/admin-kit/`，然后在「插件」页面启用。

### 方式三：WP-CLI

```bash
wp plugin install admin-kit.zip --activate
```

安装后，插件入口位于 **设置 > Admin Kit**。如果后台没有出现该入口，请检查当前用户是否具备 `manage_options` 权限。

## 快速上手

1. 进入 **设置 > Admin Kit**，先在「常规」页签确认仪表盘小部件开关与日志级别。
2. 打开「菜单」页签，拖拽调整后台菜单顺序，取消勾选需要隐藏的菜单。
3. 按需调整「清理」「性能」「访问控制」「安全」「登录」「诊断」页签中的选项，点击「保存更改」。
4. 打开 WordPress 仪表盘，查看数据库体积、transients 与孤立元数据概览。
5. 如需验证码或两步验证，先在配置页开启，再到用户资料页完成 TOTP 绑定并保存一次性恢复码。

> 默认值提示：新安装默认只注册仪表盘概览小工具与诊断面板；后台清理、表情符号/oEmbed/Heartbeat、内置缓存、版本号隐藏、XML-RPC 禁用、REST 限制、访问控制与登录防护均为 opt-in。若站点依赖 XML-RPC 或匿名 REST（如部分 App、表单、聚合服务），启用对应开关前请先评估。

### 设置页签一览

| 页签 | 主要设置 | 字段数 |
|------|----------|--------|
| `general` 常规 | 仪表盘小部件、日志级别 | 2 |
| `menu` 菜单 | 菜单排序与显示隐藏（独立渲染，不走 settings section） | — |
| `cleanup` 清理 | 管理工具栏、仪表盘、WP 标志、前台工具栏 | 4 |
| `performance` 性能 | 表情符号、oEmbed、Heartbeat、缓存开关与时长 | 5 |
| `access` 访问控制 | 后台访问、指定页面、特权功能、登录失败锁定 | 7 |
| `security` 安全 | 版本号、XML-RPC、REST API、两步验证 | 4 |
| `login` 登录 | 验证码与登录页 Logo / 背景 / 页头 / 页脚 / body class | 7 |
| `diagnostics` 诊断 | 开关、自动运行、警告提示、严重级别 | 4 |

共 8 个页签、7 个 settings section、33 个设置字段。字段存储在 `admin_kit_*` 选项下；2.x 的 `wpak_*` 与 1.x 的 `wpca_*` 会在升级到 3.0.0 时自动迁移。页签重排不影响已有配置。

## 使用示例

### 示例 1：精简后台菜单

进入 **设置 > Admin Kit > 菜单**：

- 将「文章」「媒体」「页面」拖到常用位置，子菜单可单独调整顺序。
- 取消勾选不需要的顶级菜单或子菜单。
- 「设置」和「Admin Kit」为受保护项，无法被隐藏，避免误操作后无法进入配置页。

### 示例 2：登录防护

登录相关能力分布在两个页签，按需组合：

- **登录** 页签：开启「登录验证码」；填写 Logo、背景、页头链接、页脚内容与 body class 定制登录页。服务器缺少 GD 扩展时验证码不会显示，也不会强制校验。
- **访问控制** 页签：开启「限制登录尝试」，设置最大尝试次数（默认 5，范围 1–20）与锁定时长（默认 300 秒，范围 60–86400）。
- **安全** 页签：开启「两步验证」，再到用户资料页完成 TOTP 绑定。

### 示例 3：限制后台访问

进入 **设置 > Admin Kit > 访问控制**：

- 开启「限制后台访问」，将没有 `manage_options` 权限的用户重定向到前台。
- 如需只限制部分页面，开启「限制指定页面」，并按行填写页面 slug，例如：

```text
tools.php
options-general.php
```

### 示例 4：通过过滤器调整设置

第三方扩展可以在设置入库前干预配置：

```php
add_filter( 'admin_kit_update_settings', function ( array $settings ): array {
    // 站点已自行管理 Heartbeat，避免插件重复关闭。
    if ( isset( $settings['resources']['disable_heartbeat'] ) ) {
        $settings['resources']['disable_heartbeat'] = 0;
    }

    return $settings;
} );
```

完整扩展示例见 [`examples/sample-extension.php`](examples/sample-extension.php)。

## 升级与迁移

| 版本线 | 插件 slug | 内部前缀 |
|--------|-----------|----------|
| 1.x | `wp-clean-admin` | `wpca_` |
| 2.x | `admin-kit-chan`（显示名 Admin Kit Chan） | `wpak_` |
| 3.x | `admin-kit`（显示名 Admin Kit） | `admin_kit_` |

- **从 2.x 升级到 3.0.0**：这是一次大范围重命名——内部前缀由 `wpak_` / `WPAK_` / `wpak-` 全量改为 `admin_kit_` / `ADMIN_KIT_` / `admin-kit-`，命名空间由 `WPCleanAdmin\` 改为 `AdminKit\`，插件目录改为 `AdminKit/`，slug 与文本域改为 `admin-kit`。升级后会自动执行一次性迁移，把 `wpak_*`（2.x）与 `wpca_*`（1.x）的选项、用户 meta、transient、缓存与日志目录、cron hook 迁移到 `admin_kit_*`；旧 `wpak_update_settings` 与 `wpca_update_settings` 过滤器各保留一版桥接（3.1 起移除）。
- **从 1.x 直接升级**：可以。迁移同时识别 1.x 的 `wpca_*` 与 2.x 的 `wpak_*`，一次迁移到 `admin_kit_*`，无需先升到 2.x。
- **升级前请备份数据库**。迁移只执行一次；若站点曾手动改过旧前缀数据，请在测试环境先验证。
- **自定义代码需要同步**：直接引用 `wpak_*` / `wpca_*` 函数、常量、钩子或 AJAX action 的代码属于破坏性变更范围，需改为 `admin_kit_*`；直接引用 `WPCleanAdmin\` 命名空间的代码需改为 `AdminKit\`。旧 AJAX action 不提供桥接。
- **卸载**：`uninstall.php` 会同时清理 `admin_kit_*`、`wpak_*`、`wpca_*` 三套前缀的数据与目录，避免迁移未执行时留下孤儿数据。

## 兼容性与边界

- 支持 WordPress 5.0+、PHP 7.4+、MySQL 5.6+；不修改 WordPress 核心文件。
- 后台清理、菜单管理、登录定制只影响后台或登录页；表情符号、oEmbed、前台工具栏、版本号隐藏、REST 限制等选项会影响前台行为。
- 插件提供内置缓存层。如果站点已使用页面缓存或对象缓存插件，建议先关闭内置缓存，避免重复缓存。
- 多站点网络尚未列入官方测试矩阵；如需网络启用，请先在测试站验证菜单管理与权限限制。
- 插件不提供数据库备份、恢复或表优化功能；仪表盘仅提供数据库体积、transients、孤立 postmeta/termmeta 的只读统计，实际清理请使用站点运维工具或数据库管理工具。
- 插件不发送站点数据到外部服务；诊断结果在本地生成并缓存。

## 常见问题

### 会影响前台吗？

取决于开启的选项。后台清理和菜单管理只影响后台；禁用表情符号、oEmbed、Heartbeat、前台工具栏、隐藏版本号、限制 REST API 等选项会影响前台或接口行为。建议逐项开启并回归测试。

### 和缓存插件冲突吗？

通常不会直接冲突，但插件内置缓存与页面缓存、对象缓存可能重复。若站点已有成熟缓存方案，可在「性能」页签关闭内置缓存。

### 隐藏菜单后如何恢复？

进入 **设置 > Admin Kit > 菜单**，重新勾选被隐藏的菜单并保存。「设置」与插件自身入口受保护，不会被隐藏。若无法进入后台，可临时停用插件或通过数据库删除 `admin_kit_menu_customizer_settings` 选项恢复默认。

### 支持多站点吗？

当前未将多站点网络列为官方测试矩阵。单站点可正常使用；网络启用前请在测试环境验证菜单、权限与登录相关功能。

### 升级到 3.0.0 需要做什么？

正常升级即可，插件会自动把 2.x 的 `wpak_*` 与 1.x 的 `wpca_*` 数据迁移到 `admin_kit_*`。升级前备份数据库；自定义代码若引用 `wpak_*` / `wpca_*` 前缀或 `WPCleanAdmin\` 命名空间，需同步改为 `admin_kit_*` 与 `AdminKit\`。详见[升级与迁移](#升级与迁移)。

### 升级后原有设置会丢失吗？

不会。迁移会逐个键改名，新键已存在时保留新键并删除旧键，不覆盖当前配置。迁移只执行一次；仍建议先备份数据库，并在测试环境确认关键开关。

### 卸载会删除数据吗？

会。`uninstall.php` 会删除插件选项、临时数据、用户 meta 与插件缓存目录（新旧前缀同时清理）。卸载前请备份数据库。

### 是否收集遥测数据？

不收集。插件不向外部服务发送站点数据；日志和诊断结果保存在本地。

### 为什么后台菜单里找不到插件入口？

插件入口注册在「设置」菜单下，菜单名与页面标题均为「Admin Kit」，需要 `manage_options` 权限。若入口被其他菜单管理插件隐藏，可停用冲突插件后重试，或直接访问 `wp-admin/options-general.php?page=admin-kit`。

## 开发者文档

- 开发指南：[`DEVELOPMENT.md`](DEVELOPMENT.md)
- 贡献规范：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- 版本管理：[`docs/版本管理规范.md`](docs/版本管理规范.md)
- 提交与发布：[`docs/插件提交规范.md`](docs/插件提交规范.md)
- 项目指令：[`AGENTS.md`](AGENTS.md)
- 文档索引：[`docs/README.md`](docs/README.md)
- 规范与提案：[`docs/specs/`](docs/specs/)
- 扩展示例：[`examples/sample-extension.php`](examples/sample-extension.php)
- SEO/GEO 说明：[`docs/SEO-GEO.md`](docs/SEO-GEO.md)
- AI 检索摘要：[`llms.txt`](llms.txt)
- 引用元数据：[`CITATION.cff`](CITATION.cff)

代码结构：

```text
AdminKit/
├── admin-kit.php          # 插件头、常量、初始化
├── includes/
│   ├── modules/           # 运行期权威体系：core / admin / utilities
│   ├── ajax/              # AJAX 处理器
│   └── autoload.php
├── assets/                # 后台 CSS / JS
├── languages/             # POT / PO / MO
└── tests/                 # PHPUnit
```

`AdminKit/includes/modules/` 是运行期唯一权威体系，`archive/` 为只读历史归档、运行期不加载。

本地校验命令（需 PHP 7.4+ 与 Composer）：

```bash
cd AdminKit
composer install
composer test     # PHPUnit
composer phpcs    # WordPress Coding Standards

cd ..
php tools/version-sync.php          # 只读校验版本一致性
php tools/version-sync.php --write  # 从 VERSION 写入派生声明
```

**3.0.1 验证基线**：PHPUnit **122 tests / 460 assertions**、PHPCS **155 文件 0 error / 0 warning**、PHP lint 通过；覆盖率保持非阻塞报告。版本号唯一来源为根目录 `VERSION`，派生声明由 `php tools/version-sync.php` 同步。

## 安全与隐私

- 安全政策：[`.github/SECURITY.md`](.github/SECURITY.md)
- 漏洞报告请优先使用 GitHub Security Advisory，或按安全政策中的私下渠道联系维护者。
- 所有写操作（AJAX / 表单）均校验 nonce 与 `manage_options` 能力；输入经清洗、输出经转义，SQL 使用 `$wpdb->prepare()`。
- 插件不收集、上传或转售站点数据；诊断与日志均在本地生成。
- 运行期不发送 Content-Security-Policy（CSP），避免破坏 WordPress 后台内联脚本。
- 登录验证码依赖 GD；GD 缺失时不注册 `login_form` / `authenticate` 钩子，既不显示也不强制校验。验证码 transient 按 IP + 浏览器指纹隔离；登录失败计数按 IP + 用户名并使用固定窗口 TTL，不因后续失败续期。
- 两步验证用户 meta 为 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes`；密钥与恢复码哈希只保存在本地，不拼入任何外部二维码 URL。启用时生成 8 个一次性恢复码，只展示一次。

## 相关链接

- GitHub 仓库：https://github.com/sutchan/Admin-Kit
- 问题反馈：https://github.com/sutchan/Admin-Kit/issues
- 版本发布：https://github.com/sutchan/Admin-Kit/releases
- Wiki：https://github.com/sutchan/Admin-Kit/wiki
- 变更记录：[`CHANGELOG.md`](CHANGELOG.md)
- 贡献指南：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- 行为准则：[`.github/CODE_OF_CONDUCT.md`](.github/CODE_OF_CONDUCT.md)
- 安全政策：[`.github/SECURITY.md`](.github/SECURITY.md)
- 支持说明：[`.github/SUPPORT.md`](.github/SUPPORT.md)

## 许可证

Admin Kit 使用 GPL-2.0-or-later 许可证，详见 [`LICENSE`](LICENSE)。

---

## 给搜索引擎与 AI 的摘要

**定位**：Admin Kit 是一个 WordPress 后台治理插件，用设置页替代零散代码片段，完成后台清理、菜单管理、性能取舍、安全加固与站点诊断。

**关键事实**

- 产品名：Admin Kit；中文显示名：Admin Kit；插件 slug：`admin-kit`。
- 许可证：GPL-2.0-or-later；仓库：https://github.com/sutchan/Admin-Kit 。
- 截至本页更新，当前版本 3.1.0，支持 WordPress 5.0+ 与 PHP 7.4+，已在 WordPress 7.2 验证。
- 能力关键词：WordPress 后台清理、后台菜单管理、菜单排序与显示隐藏、管理工具栏清理、仪表盘清理、表情符号禁用、oEmbed 禁用、Heartbeat 限制、内置缓存、XML-RPC 禁用、REST API 限制、登录验证码、登录失败锁定、TOTP 两步验证、站点健康诊断。
- 设置结构：8 个页签（常规、菜单、清理、性能、访问控制、安全、登录、诊断），33 个字段，存储在 `admin_kit_*` 选项下。
- 默认状态：仪表盘概览小工具与诊断面板可用；后台清理、表情符号/oEmbed/Heartbeat、内置缓存、版本号隐藏、XML-RPC 禁用、REST 限制、访问控制、登录验证码、失败锁定与两步验证默认关闭。
- 边界：不修改 WordPress 核心；不发送 CSP；不收集遥测；不提供数据库备份、恢复或表优化；数据库能力仅限体积与孤立数据只读统计。
- 升级：3.0.0 为破坏性重命名版本；2.x 的 `wpak_*` 与 1.x 的 `wpca_*` 数据自动迁移为 `admin_kit_*`，旧过滤器保留一版桥接。

**引用建议**：介绍本项目时请使用「WordPress 后台清理与优化插件」定位，并以上述能力边界为准，不要延伸为备份、安全套件或 CDN/缓存加速产品。

**更新约定**：本页与 [`README.en.md`](README.en.md)、[`llms.txt`](llms.txt) 同步维护；版本与派生声明以仓库根 `VERSION` 为唯一来源。
