# 配置说明

插件入口为「设置 > Clean Admin」，共六个页签。

## 常规

- 日志级别：debug、info、notice、warning、error、critical。
- 控制插件日志的最小写入级别。

## 菜单

- 拖拽顶级菜单调整顺序。
- 使用上下按钮微调位置。
- 取消勾选可隐藏顶级菜单或子菜单。
- 「设置」和「Clean Admin」为受保护项，无法隐藏。
- 支持展开/收起全部子菜单、保存与重置。

## 清理

- 清理管理工具栏节点。
- 移除默认仪表盘小工具与欢迎面板。
- 隐藏 WordPress 标志。
- 隐藏前台管理工具栏。

## 性能

- 禁用 WordPress 表情符号脚本。
- 禁用 oEmbed 前端脚本与发现链接。
- 禁用 Heartbeat API 轮询。
- 开启内置 API/文件缓存并设置缓存时长。

如果站点已有页面缓存或对象缓存，建议关闭内置缓存，避免重复缓存。

## 安全

- 隐藏 WordPress 版本号。
- 禁用 XML-RPC。
- 限制匿名 REST API 请求，登录用户不受影响。
- 按 `manage_options` 权限限制后台访问。
- 限制指定后台页面，每行一个页面 slug，例如 `tools.php`。
- 登录验证码、失败尝试锁定、TOTP 两步验证。
- 登录 Logo、背景、头部链接、标题、页脚与 body class 定制。

## 诊断

- 检查 PHP/WordPress 版本、`WP_DEBUG_DISPLAY`、匿名 REST、XML-RPC。
- 设置严重级别过滤与后台提示。
- 自动诊断结果缓存 12 小时。
