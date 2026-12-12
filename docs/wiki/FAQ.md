# 常见问题

> **适用基线**：2.0.0　|　**更新日期**：2026-12-10　|　**状态**：Wiki FAQ 页
> 中文显示名为「Admin Kit」，英文品牌为 Admin Kit；设置入口为 **设置 > Admin Kit / Admin Kit**。

## 会影响前台吗？

取决于开启的选项。后台清理与菜单管理只影响后台；表情符号、oEmbed、Heartbeat、前台工具栏、版本号隐藏、REST 限制可能影响前台或接口。

## 和缓存插件冲突吗？

通常不会直接冲突，但内置缓存可能与页面缓存、对象缓存重复。建议在「性能」页签关闭内置缓存。

## 隐藏菜单后如何恢复？

进入「设置 > Admin Kit / Admin Kit > 菜单」，重新勾选并保存。设置页与插件入口受保护。如果无法进入后台，可临时停用插件，或在数据库中删除 `admin_kit_menu_customizer_settings` 选项。

## 支持多站点吗？

多站点网络未列入官方测试矩阵。单站点可用；网络启用前请在测试环境验证菜单、权限与登录功能。设置按站点存入各自 `admin_kit_settings`，不假设网络级统一配置。

## 卸载会删除数据吗？

会。`uninstall.php` 会删除插件选项、临时数据、用户 meta、WP-Cron 事件、文件缓存目录与日志目录内容。插件不生成数据库备份文件；如需留存配置，请在卸载前自行导出。

## 是否收集遥测数据？

不收集。插件不向外部服务发送站点数据，日志和诊断结果保存在本地。

## 为什么找不到插件入口？

入口注册在「设置」菜单下，英文为 Admin Kit，中文显示名为「Admin Kit」（页面标题为 Admin Kit），需要 `manage_options` 权限。若被其他菜单插件隐藏，可停用冲突插件后重新进入。

## 支持数据库备份吗？

不支持。插件只展示数据库体积、transients、孤立 postmeta/termmeta 的只读统计；备份、恢复和表优化请使用站点运维工具或数据库管理工具。

## 验证码图片不显示怎么办？

先确认已开启 `login.login_captcha`（默认关闭）。若仍不显示，检查 PHP GD：GD 缺失时 `Login_Captcha::init()` 不注册 `login_form` / `authenticate`，验证码不显示也不强制校验，不会拒绝请求；诊断 `captcha_gd_missing` 仅提示。

## 2FA 无法登录怎么办？

确认服务器时间同步，并输入验证器 App 的 6 位动态码。若丢失绑定，可通过数据库清除该用户的 `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` user meta 后重新登录。当前版本不提供恢复码。

## 插件发送 CSP 安全头吗？

不发送。运行期没有 Content-Security-Policy 输出，不要将 CSP 当作本插件已实现的安全头。

## AJAX 请求怎么鉴权？

共 5 个 action（`admin_kit_save_menu_customizer`、`admin_kit_reset_menu_customizer`、`admin_kit_export_menu_customizer`、`admin_kit_import_menu_customizer`、`admin_kit_dashboard_stats`）。请求字段 `action` 指定 action，nonce 字段名是 `_wpnonce`，nonce 动作串是 `admin_kit_ajax_nonce`，能力要求 `manage_options`。
