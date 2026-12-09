# 安装

> **适用基线**：1.10.7　|　**更新日期**：2026-12-09　|　**状态**：Wiki 安装页
> 中文显示名为「后台优化」，英文品牌为 Admin Clean Kit；设置入口为 **设置 > Clean Admin / 后台优化**。

## 环境要求

- WordPress 5.0 或更高版本
- PHP 7.4 或更高版本
- MySQL 5.6 或更高版本
- 当前用户具备 `manage_options` 权限
- 使用文件缓存时，`wp-content/uploads/wpca-cache/` 需可写；否则改用 memory/database 后端或关闭内置缓存
- 使用登录验证码时需要 PHP GD；GD 缺失时验证码不显示也不强制校验，不会拒绝请求

## 后台上传

1. 从 [Releases](https://github.com/sutchan/WP-Clean-Admin/releases) 下载 `admin-clean-kit-v1.10.7.zip`。
2. 进入 WordPress 后台「插件 > 安装插件 > 上传插件」。
3. 选择 ZIP，点击「现在安装」，完成后点击「启用」。
4. 进入「设置 > Clean Admin / 后台优化」。

## 手动上传

将解压后的 `wpcleanadmin/` 放入 `wp-content/plugins/admin-clean-kit/`，然后在插件页面启用。

## WP-CLI

```bash
wp plugin install admin-clean-kit.zip --activate
```

WP-CLI 与后台上传、手动上传等价，仅安装入口不同。

## 安装后检查

- 「设置 > Clean Admin」入口存在，中文界面显示为「后台优化」。
- 八个页签可正常切换：常规 `general`、菜单 `menu`、清理 `cleanup`、性能 `performance`、访问控制 `access`、安全 `security`、登录 `login`、诊断 `diagnostics`；七个设置 Tab 共 32 个字段，Menu 独立渲染。
- 权限项位于 `permissions.*`：`restrict_admin_access`、`restrict_specific_pages`、`restricted_pages`、`restrict_features`，默认均为关闭。
- 仪表盘统计能加载数据库体积、transients、孤立 postmeta/termmeta；这些是只读统计，插件不提供数据库备份、恢复或表优化。
- 切换语言后，设置页与菜单管理文案完整显示。
