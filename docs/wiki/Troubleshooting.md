# 故障排除

## 插件列表名称为空

确认 `wpcleanadmin/languages/wp-clean-admin-zh_CN.mo` 未把品牌名 `WP Clean Admin` 翻译为空字符串。品牌名按约定保留原文。

## 设置页空白或页签不切换

1. 确认插件版本为 1.10.1。
2. 清理浏览器与缓存插件缓存。
3. 检查浏览器控制台是否有 JS 报错。
4. 临时停用其他后台定制插件，排除冲突。

## 菜单隐藏后无法恢复

1. 直接访问 `wp-admin/options-general.php?page=wp-clean-admin`。
2. 进入「菜单」页签重新勾选。
3. 如仍无法进入，停用插件，或删除数据库选项 `wpca_menu_customizer_settings`。

## 登录验证码不显示

- 确认已开启「登录验证码」。
- 确认 PHP 已安装 GD 扩展。
- 检查服务器是否拦截验证码图片请求。

## 2FA 无法登录

- 确认服务器时间同步，TOTP 对时间敏感。
- 如丢失验证器，可通过数据库删除对应用户的 `wpca_2fa_*` user meta 后重新登录。

## 匿名 REST API 返回 403

这是「限制 REST API」选项的预期行为。登录用户或携带有效认证的请求不受影响；如影响前台功能，请关闭该选项。

## 诊断提示 WP_DEBUG_DISPLAY 开启

生产环境建议在 `wp-config.php` 设置：

```php
define( 'WP_DEBUG_DISPLAY', false );
```

并仅将错误写入日志。
