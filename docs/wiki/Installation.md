# 安装

## 环境要求

- WordPress 5.0 或更高版本
- PHP 7.4 或更高版本
- MySQL 5.6 或更高版本
- 当前用户具备 `manage_options` 权限

## 后台上传

1. 从 [Releases](https://github.com/sutchan/WP-Clean-Admin/releases) 下载 `wp-clean-admin-v1.10.1.zip`。
2. 进入 WordPress 后台「插件 > 安装插件 > 上传插件」。
3. 选择 ZIP，点击「现在安装」，完成后点击「启用」。
4. 进入「设置 > Clean Admin」。

## 手动上传

将解压后的 `wp-clean-admin/` 放入 `wp-content/plugins/wp-clean-admin/`，然后在插件页面启用。

## WP-CLI

```bash
wp plugin install wp-clean-admin.zip --activate
```

## 安装后检查

- 「设置 > Clean Admin」入口存在。
- 六个页签可正常切换：常规、菜单、清理、性能、安全、诊断。
- 仪表盘统计能加载数据库体积、临时数据与孤立元数据。
- 切换语言后，设置页与菜单管理文案完整显示。
