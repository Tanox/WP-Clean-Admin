# WP Clean Admin Wiki

WP Clean Admin 是一个开源的 WordPress 后台清理、菜单管理与安全加固插件。当前版本 1.10.1，支持 WordPress 5.0+ 与 PHP 7.4+，许可证为 GPL-2.0-or-later。

## 快速导航

- [安装](Installation)
- [配置说明](Configuration)
- [常见问题](FAQ)
- [故障排除](Troubleshooting)
- [GitHub 仓库](https://github.com/sutchan/WP-Clean-Admin)
- [Releases](https://github.com/sutchan/WP-Clean-Admin/releases)

## 项目定位

WP Clean Admin 解决 WordPress 后台菜单杂乱、默认组件过多、登录入口缺乏防护、站点健康状态不透明等问题。插件不修改 WordPress 核心文件，所有功能由明确开启的设置控制。

## 核心能力

- 后台菜单拖拽排序、上下移动、顶级菜单与子菜单显示/隐藏。
- 管理工具栏、仪表盘小工具、WordPress 标志、前台管理工具栏清理。
- 表情符号、oEmbed、Heartbeat 性能选项与内置缓存层。
- 隐藏 WordPress 版本、禁用 XML-RPC、限制匿名 REST API、限制后台访问。
- 登录验证码、失败尝试锁定、TOTP 两步验证、登录页外观定制。
- PHP/WordPress 版本、`WP_DEBUG_DISPLAY`、REST、XML-RPC 等健康检查。
- 数据库体积、临时数据、孤立文章/分类元数据概览。

## 重要边界

- 不提供数据库备份、恢复或表优化。
- 多站点网络未列入官方测试矩阵。
- 卸载插件会删除插件选项、临时数据、用户 meta 与缓存目录，卸载前请备份。
