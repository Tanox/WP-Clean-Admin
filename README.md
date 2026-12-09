# WP Clean Admin

> WordPress 后台清理、菜单管理与安全加固插件。用更少的后台干扰，换更清晰、更快、更可控的 WordPress 管理体验。

**版本 1.11.0**

[![Version](https://img.shields.io/github/v/release/sutchan/WP-Clean-Admin?label=version&sort=semver)](https://github.com/sutchan/WP-Clean-Admin/releases)
[![License](https://img.shields.io/github/license/sutchan/WP-Clean-Admin)](LICENSE)
[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-21759b)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![CI](https://github.com/sutchan/WP-Clean-Admin/actions/workflows/ci.yml/badge.svg)](https://github.com/sutchan/WP-Clean-Admin/actions/workflows/ci.yml)

<p align="center">
  <img src="assets/readme-banner.svg" alt="WP Clean Admin — WordPress 后台清理与优化插件横幅" width="100%">
</p>

开发规范见 [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)，文档索引见 [`docs/README.md`](docs/README.md)，变更记录见 [`CHANGELOG.md`](CHANGELOG.md)。

## 目录

- [项目简介](#项目简介)
- [项目速览](#项目速览)
- [核心功能](#核心功能)
- [安装](#安装)
- [快速上手](#快速上手)
- [使用示例](#使用示例)
- [兼容性与边界](#兼容性与边界)
- [常见问题](#常见问题)
- [开发者文档](#开发者文档)
- [安全与隐私](#安全与隐私)
- [相关链接](#相关链接)
- [许可证](#许可证)
- [原型与设计系统](#原型与设计系统)
- [更新日志](#更新日志)

## 项目简介

后台优化（WP Clean Admin）是一个开源的 WordPress 后台管理插件，主要解决后台菜单杂乱、默认组件过多、登录入口缺乏防护、站点健康状态不透明等问题。它面向内容创作者、站长、设计师和开发者，在不修改 WordPress 核心文件的前提下，通过插件设置和 WordPress 钩子完成后台清理、菜单管理、性能选项、安全加固与站点诊断。

插件采用「按需开启」的设计：所有功能默认保持保守，只有明确勾选的选项才会改变后台或前台行为。设置保存在 WordPress 选项中，卸载插件时会按 `uninstall.php` 的清单清理插件数据。

## 项目速览

| 项目 | 信息 |
|------|------|
| 插件名称 | 后台优化（WP Clean Admin） |
| 插件 Slug | `wp-clean-admin` |
| 当前版本 | 1.11.0 |
| 许可证 | GPL-2.0-or-later |
| 最低环境 | WordPress 5.0+、PHP 7.4+、MySQL 5.6+ |
| 文本域 | `wp-clean-admin` |
| 界面语言 | 简体中文、English |
| 代码命名空间 | `WPCleanAdmin\Modules\*` |
| 仓库地址 | https://github.com/sutchan/WP-Clean-Admin |
| 文档索引 | [`docs/README.md`](docs/README.md) |
| 变更记录 | [`CHANGELOG.md`](CHANGELOG.md) |

## 核心功能

| 能力 | 具体内容 | 入口 |
|------|----------|------|
| 后台菜单管理 | 拖拽排序顶级菜单、调整上下顺序、显示或隐藏顶级菜单与子菜单；设置页和插件自身入口受保护，避免把自己隐藏 | 设置 > 后台优化 > 菜单 |
| 后台清理 | 清理管理工具栏节点、移除默认仪表盘小工具与欢迎面板、隐藏 WordPress 标志、隐藏前台管理工具栏 | 设置 > 后台优化 > 清理 |
| 性能选项 | 禁用 WordPress 表情符号脚本、oEmbed 前端脚本与发现链接、Heartbeat API 轮询；提供内置 API/文件缓存层与缓存时长 | 设置 > 后台优化 > 性能 |
| 安全加固 | 隐藏 WordPress 版本号、禁用 XML-RPC、限制匿名 REST API 请求、按权限限制后台访问、限制指定后台页面 | 设置 > 后台优化 > 安全 |
| 登录防护 | 登录页图形验证码、失败尝试锁定、TOTP 两步验证、登录 Logo/背景/页脚/标题与 body class 定制 | 设置 > 后台优化 > 安全 |
| 站点诊断 | 检查 `php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open` 六项健康规则；报告以 `wpca_health_report` transient 缓存 12 小时，支持严重级别过滤与后台提示 | 设置 > 后台优化 > 诊断 |
| 仪表盘概览 | 只读展示数据库体积、transients 数量、孤立 postmeta 与孤立 termmeta 数量 | WordPress 仪表盘 |
| 多语言 | 提供简体中文与英文语言包，遵循 WordPress i18n 规范 | 全站 |

<p align="center">
  <img src="assets/features.svg" alt="WP Clean Admin 核心功能" width="100%">
</p>

## 安装

### 方式一：后台上传安装包

1. 从 [Releases](https://github.com/sutchan/WP-Clean-Admin/releases) 下载最新 `wp-clean-admin-v*.zip`。
2. 进入 WordPress 后台「插件 > 安装插件 > 上传插件」。
3. 选择 ZIP 文件，点击「现在安装」，安装完成后点击「启用」。

### 方式二：手动上传

将解压后的 `wp-clean-admin/` 目录放入：

```text
wp-content/plugins/wp-clean-admin/
```

然后在「插件」页面启用。

### 方式三：WP-CLI

```bash
wp plugin install wp-clean-admin.zip --activate
```

安装后，插件入口位于 **设置 > 后台优化**。如果后台没有出现该入口，请检查当前用户是否具备 `manage_options` 权限。

## 快速上手

1. 进入 **设置 > 后台优化**，先浏览「常规」页签确认日志级别。
2. 打开「菜单」页签，拖拽调整后台菜单顺序，取消勾选需要隐藏的菜单。
3. 按需开启「清理」「性能」「访问控制」「安全」「登录」「诊断」页签中的选项，点击「保存更改」。
4. 打开 WordPress 仪表盘，查看数据库体积、transients 与孤立元数据概览。

设置页共 8 个页签：`general`（常规）、`menu`（菜单）、`cleanup`（清理）、`performance`（性能）、`access`（访问控制）、`security`（安全）、`login`（登录）、`diagnostics`（诊断）。其中 `general`、`cleanup`、`performance`、`access`、`security`、`login`、`diagnostics` 对应 7 个 settings section，Menu 由菜单定制器独立渲染；当前共 32 个设置字段。字段存储键未变，Tab 重排不影响已有配置。

## 使用示例

### 示例 1：精简后台菜单

进入 **设置 > 后台优化 > 菜单**：

- 将「文章」「媒体」「页面」拖到常用位置。
- 取消勾选不需要的顶级菜单或子菜单。
- 「设置」和「后台优化」为受保护项，无法被隐藏，避免误操作后无法进入配置页。

### 示例 2：限制后台访问

进入 **设置 > 后台优化 > 安全**：

- 开启「限制后台访问」，将没有 `manage_options` 权限的用户重定向到前台。
- 如需只限制部分页面，开启「限制指定页面」，并按行填写页面 slug，例如：

```text
tools.php
options-general.php
```

### 示例 3：通过过滤器调整设置

第三方扩展可以在设置入库前干预配置：

```php
add_filter( 'wpca_update_settings', function ( array $settings ): array {
    // 站点已自行管理 Heartbeat，避免插件重复关闭。
    if ( isset( $settings['resources']['disable_heartbeat'] ) ) {
        $settings['resources']['disable_heartbeat'] = 0;
    }

    return $settings;
} );
```

完整扩展示例见 [`examples/sample-extension.php`](examples/sample-extension.php)。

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

进入 **设置 > 后台优化 > 菜单**，重新勾选被隐藏的菜单并保存。「设置」与插件自身入口受保护，不会被隐藏。若无法进入后台，可临时停用插件或通过数据库删除 `wpca_menu_customizer_settings` 选项恢复默认。

### 支持多站点吗？

当前未将多站点网络列为官方测试矩阵。单站点可正常使用；网络启用前请在测试环境验证菜单、权限与登录相关功能。

### 卸载会删除数据吗？

会。`uninstall.php` 会删除插件选项、临时数据、用户 meta 与插件缓存目录。卸载前请备份数据库。

### 是否收集遥测数据？

不收集。插件不向外部服务发送站点数据；日志和诊断结果保存在本地。

### 为什么后台菜单里找不到插件入口？

插件入口注册在「设置」菜单下，中文名称为「后台优化」（英文 Clean Admin，页面标题同为「后台优化」），需要 `manage_options` 权限。若被其他菜单管理插件隐藏，可停用冲突插件后重新进入。

## 开发者文档

- 开发指南：[`DEVELOPMENT.md`](DEVELOPMENT.md)
- 贡献规范：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- 项目指令：[`AGENTS.md`](AGENTS.md)
- 文档索引：[`docs/README.md`](docs/README.md)
- 规范与提案：[`docs/specs/`](docs/specs/)
- 扩展示例：[`examples/sample-extension.php`](examples/sample-extension.php)
- SEO/GEO 说明：[`docs/SEO-GEO.md`](docs/SEO-GEO.md)
- AI 检索摘要：[`llms.txt`](llms.txt)
- 引用元数据：[`CITATION.cff`](CITATION.cff)

**1.11.0 验证基线**：PHPUnit **105 tests / 426 assertions**、PHPCS **144 文件 0 违规**、PHP lint **148 文件 0 失败**、JS 语法 **7 文件 0 失败**；覆盖率 **22.79%（非阻塞）**。版本同步校验路径为 `.github/CONTRIBUTING.md`，`php tools/version-sync.php` 只读校验通过。

## 安全与隐私

- 安全政策：[`.github/SECURITY.md`](.github/SECURITY.md)
- 漏洞报告请优先使用 GitHub Security Advisory，或按安全政策中的私下渠道联系维护者。
- 插件不收集、上传或转售站点数据；诊断与日志均在本地生成。
- 运行期不发送 Content-Security-Policy（CSP），避免破坏 WordPress 后台内联脚本。
- 登录验证码依赖 GD；GD 缺失时不注册 `login_form` / `authenticate` 钩子，既不显示也不强制校验。验证码 transient 按 IP + 浏览器指纹隔离；登录失败计数按 IP + 用户名并使用固定窗口 TTL，不因后续失败续期。
- 两步验证用户 meta 为 `wpca_two_factor_enabled` / `wpca_two_factor_secret`。

## 相关链接

- GitHub 仓库：https://github.com/sutchan/WP-Clean-Admin
- 问题反馈：https://github.com/sutchan/WP-Clean-Admin/issues
- 版本发布：https://github.com/sutchan/WP-Clean-Admin/releases
- Wiki：https://github.com/sutchan/WP-Clean-Admin/wiki
- 变更记录：[`CHANGELOG.md`](CHANGELOG.md)
- 贡献指南：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)
- 行为准则：[`.github/CODE_OF_CONDUCT.md`](.github/CODE_OF_CONDUCT.md)
- 安全政策：[`.github/SECURITY.md`](.github/SECURITY.md)
- 支持说明：[`.github/SUPPORT.md`](.github/SUPPORT.md)

## 许可证

WP Clean Admin 使用 GPL-2.0-or-later 许可证，详见 [`LICENSE`](LICENSE)。

## 原型与设计系统

本项目附带高保真可交互原型与设计规范，便于设计与验收：

- **原型**（`prototype/`）：4 个静态文件平铺——`index.html`（单入口，shadcn 风格、内置静态 mock 数据）、`app.js`（交互演示）、`wpca-admin.css`（WP 后台外壳）、`wpca-components.css`（组件与设计令牌）。纯前端、无 PHP、无构建步骤，直接用浏览器打开 `prototype/index.html` 预览。
- **设计系统**（`prototype/wpca-components.css`）：shadcn/ui 风格单一令牌来源，含色彩、字体、间距、圆角、阴影、动效令牌与组件库。插件 `wpcleanadmin/assets/css/wpca-admin.css` 复用同源同名类。
- **开发规范**：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md) ｜ **文档索引**：[`docs/README.md`](docs/README.md) ｜ **英文索引**：[`docs/README.en.md`](docs/README.en.md)
- **规范与提案**：[`docs/specs/`](docs/specs/) — 已并入 docs 的功能规范、变更提案与归档

## 更新日志

查看 [`CHANGELOG.md`](CHANGELOG.md) 了解版本更新历史。

---

## 给搜索引擎与 AI 的简短摘要

WP Clean Admin（`wp-clean-admin`）是一个 GPL-2.0-or-later 开源的 WordPress 后台清理与优化插件，当前版本 1.11.0，支持 WordPress 5.0+ 与 PHP 7.4+。核心能力包括后台菜单拖拽排序与显示隐藏、管理工具栏与仪表盘清理、表情符号/oEmbed/Heartbeat 性能选项、XML-RPC 与 REST API 安全限制、登录验证码与两步验证、站点六项健康诊断，以及数据库体积、transients 与孤立 postmeta/termmeta 的只读概览。插件不修改 WordPress 核心、不发送 CSP、不收集遥测数据；卸载时清理插件选项、临时数据与缓存目录。仓库：https://github.com/sutchan/WP-Clean-Admin 。
