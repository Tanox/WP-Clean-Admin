# Admin Clean Kit Wiki

> **适用基线**：1.10.7　|　**更新日期**：2026-12-09　|　**状态**：Wiki 首页
> 中文显示名为「后台优化」，英文品牌为 Admin Clean Kit；设置入口为 **设置 > Clean Admin / 后台优化**。

Admin Clean Kit 是一个开源的 WordPress 后台清理、菜单管理与安全加固插件。当前版本 **1.10.7**，支持 WordPress 5.0+ 与 PHP 7.4+，许可证为 GPL-2.0-or-later。

## 快速导航

- [安装](Installation)
- [配置说明](Configuration)
- [常见问题](FAQ)
- [故障排除](Troubleshooting)
- [GitHub 仓库](https://github.com/sutchan/WP-Clean-Admin)
- [Releases](https://github.com/sutchan/WP-Clean-Admin/releases)

## 项目定位

Admin Clean Kit 解决 WordPress 后台菜单杂乱、默认组件过多、登录入口缺乏防护、站点健康状态不透明等问题。插件不修改 WordPress 核心文件，所有功能由明确开启的设置控制。

## 核心能力

- 后台菜单拖拽排序、上下移动、顶级菜单与子菜单显示/隐藏（Menu Tab 独立渲染）。
- 管理工具栏、仪表盘小工具、WordPress 标志、前台管理工具栏清理。
- 表情符号、oEmbed、Heartbeat 性能选项与内置缓存层（TTL 60–86400 秒，默认 3600）。
- 隐藏 WordPress 版本、禁用 XML-RPC、限制匿名 REST API；权限项位于 `permissions.*`，包括限制后台访问与限制指定页面。
- 登录验证码、失败尝试锁定、TOTP 两步验证、登录页外观定制。
- 六项诊断检查：`php_version`、`wp_version`、`debug_display`、`rest_api_open`、`captcha_gd_missing`、`xmlrpc_open`；报告缓存 12 小时。
- 仪表盘异步读取数据库体积、transients、孤立 postmeta/termmeta 的**只读**统计。
- 5 个 AJAX action：`wpca_save_menu_customizer`、`wpca_reset_menu_customizer`、`wpca_export_menu_customizer`、`wpca_import_menu_customizer`、`wpca_dashboard_stats`。

## 重要边界

- 不提供数据库备份、恢复或表优化；这些操作请使用站点运维工具或数据库管理工具。
- 运行期不发送 Content-Security-Policy（CSP），不要将 CSP 当作已实现安全头。
- PHP GD 缺失时验证码不显示、不强制校验，不会拒绝登录请求；诊断 `captcha_gd_missing` 仅提示。
- 多站点网络未列入官方测试矩阵；设置按站点存储，不假设网络级统一配置。
- 卸载插件会删除插件选项、临时数据、用户 meta、缓存目录与日志目录内容；插件不生成备份文件。

## 内容源与规范

Wiki 页面源文件位于仓库 `docs/wiki/`（`Home.md`、`Installation.md`、`Configuration.md`、`FAQ.md`、`Troubleshooting.md`、`README.md`）。开发规范唯一权威来源是 [`../../.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)；版本历史见 `CHANGELOG.md`。
