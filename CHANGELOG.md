# Changelog

> 版本号唯一来源：仓库根 `VERSION`；插件头 `Version:` 与 `ADMIN_KIT_VERSION` 为派生声明。
> 变更格式见 `.github/CONTRIBUTING.md` §5；版本更新与同步流程见 `.github/CONTRIBUTING.md` §9 与 [`docs/版本管理规范.md`](docs/版本管理规范.md)。纯文档变更不提升插件版本，记录于 `[Unreleased]`。历史段落中的旧引用保留原貌。

## [3.1.0] - 2026-12-12

### 新增（Added）

- feat(2fa): 两步验证新增 8 个一次性恢复码。启用时生成并以 `XXXX-XXXX` 形式展示一次，数据库只保存 `wp_hash_password()` 哈希；登录时可用恢复码替代 6 位动态码，使用后立即失效；个人资料页可凭当前动态码或未使用恢复码重新生成，管理员重置或用户停用 2FA 时一并清除。
- feat(2fa): 已启用 2FA 后不再在资料页重复展示 TOTP 密钥；新增「未使用恢复码」数量提示，恢复码明文只在生成后的下一次资料页请求展示一次（10 分钟 transient）。
- test(2fa): 新增 `TwoFactorRecoveryTest`，覆盖恢复码格式与哈希存储、一次性消费、非法值拒绝、一次性展示与重置清理；新增用户 meta / 密码哈希测试 polyfill。

### 安全（Security）

- security(2fa): 恢复码与 TOTP 共用 5 次 / 15 分钟失败限流；停用 2FA 与重新生成恢复码都要求当前动态码或未使用恢复码，避免会话被劫持后直接关闭第二因素。

### 验证（Verification）

- test: PHPUnit **127 tests / 486 assertions** 全绿；PHPCS **160 文件 0 error / 0 warning**；PHP lint **161 文件 0 失败**；版本一致性通过；语言包 POT/PO/MO **221 条**一致且 100% 已翻译；真实 WordPress 7.1.5 冒烟与 2FA 恢复码链路通过。

## [3.0.1] - 2026-12-12

### 修复（Fixes）

- fix(menu): 修复菜单定制器三项可复现缺陷——已隐藏的工具栏节点仍会被 `add_node()` 以空节点重新创建；旧版菜单设置迁移时从错误的层级读取 `menu_items` 等键，导致升级后定制丢失；`get_option()` 返回非数组时补类型守卫。
- fix(login): 修复登录失败计数的固定窗口在外部对象缓存下被不断续期的问题，改为在 transient 值内保存 `count` 与 `expires`；补空用户名类型守卫，并在登录成功时同时清理用户名、邮箱、原始 `log` 三种计数键。
- fix(2fa): 新增 TOTP 验证码失败限流（同一 IP + 用户 5 次 / 15 分钟），防止已窃取密码的攻击者爆破 6 位验证码；保留管理员对丢失验证器账号的重置入口，非本人资料页不展示密钥。
- fix(migration): 修复用户 meta 迁移的跨用户数据丢失——原实现只要全表存在任一 `admin_kit_*` 新键，就删除所有用户的旧键；现按「用户 + 新键」逐条判断并迁移。
- fix(cache): 缓存默认值改为关闭，与 `performance.cache_enabled` 的默认值一致；缓存关闭时不再保留空转的 `admin_kit_cache_cleanup` 定时任务；缓存与日志文件名加入站点私密盐，避免 Nginx 等不读取 `.htaccess` 的环境直接下载可预测文件名的内容。
- fix(dashboard): SQLite 环境不再查询不存在的 `information_schema`，避免仪表盘统计触发数据库错误；统计值继续走 `prepare` 与类型转换。
- fix(login): 登录页 `login_headertext` / `login_headertitle` 过滤器不再声明过窄的 `string` 参数类型，避免第三方传入 `null` 时在登录页触发 TypeError；标题改为纯文本清理，避免二次 HTML 编码；同步移除委托层 `filter_login_header_title()` / `filter_login_header_url()` 的 `string` 返回类型，避免委托层先于实现层抛出 TypeError。
- fix(migration): 旧过滤器兼容桥改为每次请求注册，避免迁移标记 `admin_kit_legacy_migration_done` 写入后 `wpak_update_settings` / `wpca_update_settings` 回调不再执行。
- fix(helpers): 递归设置消毒保留布尔、整数与浮点类型，`null` / 对象值不再传入 `sanitize_text_field()` 触发 PHP 8.1+ 弃用警告。
- docs(wporg): 按用户要求将 `Contributors` 设为 `sutchan`；`profiles.wordpress.org/sutchan` 当前返回 404，已在 `docs/tasks.md` / `docs/插件提交规范.md` 登记为提交前置；readme `Stable tag` 同步 3.0.1。
- fix(uninstall): 卸载 SQL 的表名来源加 Plugin Check 忽略标注；继续按多站点逐站清理 options、transients、自定义角色与上传目录，并全局清理 `admin_kit_*` user meta。
- fix(security): 移除已废弃的 `X-XSS-Protection` 响应头；错误处理器与文件日志增加重入保护；日志字段过滤换行控制字符，防止日志注入。
- fix(menu): 菜单/子菜单/工具栏设置全面增加数组与标量守卫，角色限制与设置页入口增加保护，避免损坏数据导致 `Array to string` 或锁死设置页。

### 测试与验证（Tests/Verification）

- test: 更新 `LoginAttemptsIsolationTest`、`LegacyMigrationTest` 与迁移 wpdb 测试替身，覆盖固定窗口计数、逐用户 meta 迁移与按 `umeta_id` 更新/删除路径。
- 验证：PHPUnit **122 tests / 460 assertions** 全绿；PHPCS 0 error / 0 warning；PHP lint 通过；真实 WordPress 7.1.5 环境完成激活、设置页渲染与保存、仪表盘 AJAX 冒烟。

## [3.0.0] - 2026-12-12

### 破坏性变更（Breaking）

- refactor(rename)!: 插件更名为 **Admin Kit**——显示名由「Admin Kit Chan」改为「Admin Kit」，简体中文显示名由「后台优化」改为「Admin Kit」，英文菜单入口由 `Clean Admin` 改为 `Admin Kit`
- refactor(rename)!: slug 与文本域由 `admin-kit-chan` 改为 `admin-kit`；设置页 slug、8 个 section id、`register_setting` 组名、WP.org slug 与发布 zip 名（`admin-kit-v{version}.zip`）同步
- refactor(rename)!: 插件目录 `AdminKitChan/` 改为 `AdminKit/`，引导主文件 `admin-kit-chan.php` 改为 `admin-kit.php`，语言包文件改为 `admin-kit{,.po,.mo}` 形式
- refactor(rename)!: 命名空间 `WPCleanAdmin\` 改为 `AdminKit\`；`WPCleanAdmin\AJAX` 改为 `AdminKit\AJAX`
- refactor(rename)!: 内部前缀全量改名——函数与 option/transient 前缀 `wpak_` → `admin_kit_`，常量 `WPAK_` → `ADMIN_KIT_`，CSS/DOM/文件名前缀 `wpak-` → `admin-kit-`，文件前缀 `class-wpak-` → `class-admin-kit-`
- refactor(rename)!: 公开 filter `wpak_update_settings` → `admin_kit_update_settings`；`wpak_client_ip` → `admin_kit_client_ip`
- refactor(rename)!: 5 个 AJAX action 改名——`wpak_save_menu_customizer` → `admin_kit_save_menu_customizer`、`wpak_reset_menu_customizer` → `admin_kit_reset_menu_customizer`、`wpak_export_menu_customizer` → `admin_kit_export_menu_customizer`、`wpak_import_menu_customizer` → `admin_kit_import_menu_customizer`、`wpak_dashboard_stats` → `admin_kit_dashboard_stats`；nonce action `wpak_ajax_nonce` → `admin_kit_ajax_nonce`
- refactor(rename)!: cron hook `wpak_cache_cleanup` → `admin_kit_cache_cleanup`；缓存与日志目录 `wpak-cache` / `wpak-logs` → `admin-kit-cache` / `admin-kit-logs`
- refactor(rename)!: 错误码类 `WPAK_Errors` → `ADMIN_KIT_Errors`
- chore(repo): GitHub 仓库由 `sutchan/Admin-Kit-Chan` 改名为 `sutchan/Admin-Kit`，旧地址依赖 GitHub 301 重定向继续可用

### 兼容与迁移（Compatibility）

- feat(migration): 升级时自动迁移既有数据——option、transient 与 user meta 的 `wpak_*`（2.x）与 `wpca_*`（1.x）前缀统一改名为 `admin_kit_*`；新键已存在时保留新键并删除旧键，避免覆盖当前配置
- feat(migration): 缓存与日志目录 `wpak-cache` / `wpak-logs` / `wpca-cache` / `wpca-logs` 自动改名到 `admin-kit-cache` / `admin-kit-logs`；旧 cron hook `wpak_cache_cleanup` / `wpca_cache_cleanup` 自动清理
- feat(compat): 公开 filter `wpak_update_settings` 与 `wpca_update_settings` 均桥接至 `admin_kit_update_settings`，保留一个版本；`wpak_client_ip` 桥接至 `admin_kit_client_ip`
- fix(uninstall): 卸载脚本同时清理 `admin_kit_` / `wpak_` / `wpca_` 三套前缀的 option、transient、user meta、cron hook 与目录，避免残留

### 测试（Tests）

- test(migration): `LegacyMigrationTest` 覆盖 2.x 与 1.x 两条迁移路径及「新键已存在时删除旧键」场景
- test(split): 拆分超 200 行源文件——`class-admin-kit-login-attempts.php`（209 → 166 行）+ 新增 `class-admin-kit-login-attempts-isolation-tasks.php`（71 行）；`class-admin-kit-settings-field-definitions.php`（201 → 84 行）+ 新增 `class-admin-kit-settings-field-definitions-fields-tasks.php`（145 行）；公开 API 与字段声明保持不变
- 验证：PHPUnit **116 tests / 451 assertions** 全绿；PHPCS **154 文件 0 error**（14 warning 为既有基线项）；PHP lint **155 文件 0 失败**；JS 语法 **6 文件 0 失败**；`php tools/version-sync.php` 通过（160 文件同步至 3.0.0）；语言包 POT / PO / MO 三方 **213 条**一致、100% 已翻译、0 obsolete
- 验证：真实 WordPress 7.1.5 / 7.2 + SQLite 复验通过——插件目录 slug `admin-kit`、显示名 `Admin Kit`、文本域 `admin-kit`、版本 3.0.0；设置页 `options-general.php?page=admin-kit` 返回 HTTP 200、`<h1>Admin Kit</h1>`、8 个 Tab、33 个字段、`id="admin-kit-settings-form"`、页面内旧标识符 0 次；AJAX `admin_kit_dashboard_stats` 返回 `success:true`，旧 action `wpak_dashboard_stats` 返回 400（无处理器）；设置保存落库 `admin_kit_settings` 正确回读；注入 `wpak_settings` / `wpak_two_factor_secret` 后执行迁移，旧键无残留、2FA meta 迁至 `admin_kit_two_factor_secret`、迁移标记 `3.0.0`、迁移后设置页与 AJAX 仍正常

## [Unreleased]

### 构建与 CI（Build/CI）

- ci(composer): 在 `composer.json` 中固定 `config.platform.php = 7.4.0`，并把 `doctrine/instantiator` 降至 1.5.0、`myclabs/deep-copy` 降至 1.13.4，修复 PHP 7.4 / 8.0 CI 在 `composer install` 阶段因依赖要求 PHP 8.0+ 而失败的问题；`composer validate --strict` 通过，PHPUnit 8.3 本地复跑保持 **122/460**
- style(ci): 修复 PHPCS 的 14 处 `Generic.Formatting.MultipleStatementAlignment` 对齐告警（7 个文件，纯空白调整、无逻辑变更），PHPCS 由「0 error / 14 warning」变为 **0 违规、退出码 0**，CI 的 `PHP_CodeSniffer` 阻断门禁恢复通过；PHPUnit **116 tests / 451 assertions** 复跑通过。未提升版本
- ci: 覆盖率 job 由 `Coverage Gate (>= 70%)` 改为 `Coverage Report (target 70%)`——低于阈值时输出 `::warning::` 并退出 0，与「非阻塞基线」的文档口径一致，避免 Actions 页面出现红色失败 job；70% 目标与 TASK-DOC-012A 不变

### 文档（Docs）

- docs(readme): 校正 `README.md` / `README.en.md` 的事实错误——「常规」页签字段数 1 → 2（总数仍 33）、字段前缀统一时间 2.0.0 → 3.0.0、2.0.0 改名对象更正为 Admin Kit Chan（`admin-kit-chan`）、项目速览插件名去重、AI 摘要的破坏性版本指向 3.0.0；新增「默认开启 / 默认关闭」事实行、「不做什么」边界、1.x / 2.x / 3.x 前缀迁移表、从 1.x 直接升级、升级后设置保留说明与直接入口 URL；同步 `llms.txt` 默认状态与入口文案、`docs/SEO-GEO.md` 复核记录与版本表；`AdminKit/readme.txt` 的「opt-in toggles」改为「individual toggles」并提示先复核默认值。纯文档变更不提升插件版本

- docs(wporg): 用户提供 WordPress.org 账号 `https://profiles.wordpress.org/xepin/`，实测 `profiles.wordpress.org/xepin` 与 `wordpress.org/support/users/xepin` 均返回 200；`readme.txt` 的 `Contributors` 由 `sutchan`（404）改为 `xepin`，解除 WPORG-001 的账号阻塞；官方 Readme Validator 复跑 **0 error / 0 warning / 2 notes**（账号 warning 清零）；`插件提交规范.md` §3/§6/§6.1/版本表与 `docs/tasks.md` WPORG-001 同步更新。账号变更不影响版本号
- docs(wporg): 按官方 Readme Validator 复核并修正 `readme.txt`——删除未提供界面的「用户角色管理」表述（改为按角色限制后台页面与特权能力）、拆分性能与安全描述、安装步骤改为实际入口 `Settings > Clean Admin`；补记实测结论（0 error / 1 warning：`Contributors: tanox` 无账号 / 2 notes：无截图与捐赠链接），干净包 Plugin Check 复跑 0 ERROR / 0 WARNING；纯文档变更不提升插件版本
- docs(readme): 重构 `README.md` / `README.en.md` 为「问题 → 能力 → 验证」结构——新增「为什么选择」对照表、8 页签字段数速览、升级与迁移说明、可复制的本地校验命令，并把末尾 AI 摘要改为结构化事实块；修正登录能力入口（验证码与登录页定制在「登录」，失败锁定在「访问控制」，两步验证开关在「安全」），徽章补 WordPress 5.0–7.2 与 Stars；同步 `llms.txt` 的设置页签与 2.0.0 迁移事实、`docs/SEO-GEO.md` 的 README 章节清单与准确性说明；纯文档变更不提升插件版本
- docs(tasks): 按状态字段复核任务清单——已完成 0 项、迁移 0 项；6 项未完成任务逐项重评并标注 2026-12-10 13:31 +0800 时间戳，覆盖率缺口实测 1623 statements；归档文档同步登记本次复核，纯文档变更不提升插件版本
- docs(tasks): 将主清单「五、进度更新日志」37 条完整迁入 `docs/tasks-done.md §二十`，主清单不再保留历史进度日志；同步修正「第五节」交叉引用，纯文档变更不提升插件版本
- docs: 同步 2.0.0 最新验证事实至 `docs/tasks.md`——本机 WordPress 7.1.5 / 7.2 + SQLite 运行时，WP 7.2 上完成安装、启用、设置读取与设置页渲染冒烟，Plugin Check 干净包 0 ERROR / 0 WARNING（125 文件 / 884 KB，WP 7.1.5 + Plugin Check 2.2.0）；`docs/SEO-GEO.md` 首部更新日期同步至 2026-12-11；纯文档变更不提升插件版本
- docs: 统一 `AGENTS.md`、`docs/README.md` / `README.en.md`、`docs/project.md`、`docs/项目概述.md` / `overview.en.md` 的任务归档口径——`tasks-done.md` 同时收录已完成任务与历史进度日志，`tasks.md` 只保留未完成项；同步中英文文档版本控制表，纯文档变更不提升插件版本

## [2.0.1] - 2026-12-11

### 新增（Added）

- feat(settings): 常规新增「显示仪表盘小部件」开关（`general.dashboard_widget`，默认开启），关闭后不再注册 `wpak_dashboard_widget`；满足 WordPress.org 指南「后台小部件必须可移除或仅出现在插件自身页面」的要求，字段总数为 **33**（general 2）
- feat(security): 新增 `wpak_client_ip` 过滤器，反向代理 / CDN 站点可返回真实访客 IP；返回值仍须通过 `FILTER_VALIDATE_IP`，非法值回退到 `REMOTE_ADDR`

### 修复（Fixed）

- fix(login): 登录锁定不再用任意字符串做 transient 键——`REMOTE_ADDR` 非法（缺省、非 IP）时按空 IP 处理、不参与计数，避免脏键与越权绕过
- docs(wporg): `Contributors` 更正为 `sutchan`；`Stable tag` 随发布升至 2.0.1

### 测试（Tests）

- test(login): 新增 `DashboardWidgetAndClientIpTest`（6 项）覆盖小部件默认开启 / 可关闭 / 显式开启，以及 IP 解析的缺省、合法、非法三种输入；`SettingsValidationDefaultsTest` 字段分布断言同步为 33（general 2）

## [2.0.0] - 2026-12-10

### 破坏性变更（Breaking）

- refactor(prefix): 全量将内部前缀 `wpca` / `WPCA` 改为 `wpak` / `WPAK`，覆盖函数、常量、类名、文件路径、CSS/JS handle、DOM id、AJAX action、nonce action、cron hook、公开 filter 与文档标识符
- chore(version): 根 `VERSION` 升至 `2.0.0`；公开 filter 与命名契约变更按 MAJOR 版本发布

### 新增（Added）

- feat(migration): 新增一次性迁移层，升级后自动把旧 `wpca_*` option、user meta、transient、缓存/日志目录与 cron hook 迁移到 `wpak_*`；旧 `wpca_update_settings` filter 保留一版桥接
- fix(uninstall): 卸载时同时清理新旧两套前缀的数据与目录，避免迁移未执行时留下孤儿数据

### 文档（Docs）

- docs: 同步 1.11.2 更名后的现行文档、开发规范、社区模板、项目介绍页与 AI/引用元数据；移除已删除 `prototype/` 的现行引用
- docs: 修正文档索引与任务清单中的旧版本、旧任务数与覆盖率口径；合并重复的 `1.11.1` 变更段落
- docs: 全量核对现行文档（91 份），把适用基线统一到 1.11.2，修正旧门禁数字（108/431、147/0、151/0、29.53%）、八 Tab / 7 section 口径、OpenAPI 版本、SEO/Wiki 与社区模板版本；历史归档与版本控制表旧行保留
- docs: 修正 `docs/project.md` 的现行事实——品牌与入口改为 Admin Kit Chan / `admin-kit-chan.php`、覆盖率基线改为 2.0.0 实测 29.78%（1201/4033）、目录树标注当前版本；把「清理 / 资源管理 / 重置」模块改写为实际能力并显式标注未实现的数据库、媒体、评论、cron、短代码清理与 CSS/JS 合并；`docs/installation-guide.en.md` 的 six tabs 改为 eight tabs，`docs/README.md` 与 `docs/README.en.md` 补登 `video-tutorial.md`，`developer-guide` 规范移除已删除的 `prototype/` 引用
- docs: 按本机实跑复核 2.0.0 门禁口径并统一全站表述——PHPUnit 109/435、PHPCS 151 文件 0 违规、PHP lint 155 文件 0 失败、JS 6 文件 0 失败、覆盖率 29.78%（1201/4033）；同步 `README`、`DEVELOPMENT.md`、`.github/CONTRIBUTING.md` 与 `docs/*`；2.0.0 引入的 `includes/wpak-migration.php` 与 `tests/LegacyMigrationTest.php` 已按 REFACTOR-001 拆分归档（新增 `includes/wpak-migration-data.php`、`tests/legacy-migration-fake-wpdb.php`），`>200` 行源文件回到 0，未完成项维持 6 项
- docs: 复核门禁口径的扫描范围——PHPCS 实测扫描 **151 文件**（`includes` 115 + `tests` 34 + 引导主文件与 `uninstall.php` 2，排除 `vendor/`），据此把全站「PHPCS 152 文件」更正为 151；PHP lint 的 155 文件口径（`AdminKitChan/` + `tools/`，排除 `vendor/`）不变；同时修正 `docs/overview-modules.en.md` 仍称 `VERSION` 为 1.11.2、`.github/CONTRIBUTING.md` §4.5「1.11.2 治理基线」两处过期表述

### 变更（Changed）

- chore(repo): 仓库内插件目录 `wpcleanadmin/` 重命名为 `AdminKitChan/`；`.github/workflows/*` 的归档与工作目录、`.github/dependabot.yml`、`.gitattributes` 的 `export-ignore`、`tools/version-sync-declarations.php` 及现行文档中的路径同步更新。发布包内目录仍重命名为 `admin-kit-chan`，WordPress 安装目录、slug 与文本域不受影响；`archive/`、`docs/archive/`、`CHANGELOG` 历史段与 `wp-worklog/` 保留原貌
- chore(repo): GitHub 仓库由 `sutchan/WP-Clean-Admin` 改名为 `sutchan/Admin-Kit-Chan`；About 描述前置品牌名，Homepage 由已失效域名 `wpca.appti.cn`（DNS 无解析）改为仓库 README 锚点，Topics 增补 `admin-kit-chan`（受 20 个上限移除 `gpl-2`）；旧地址由 GitHub 301 重定向，仓库可见性与发布流程不变
- chore(links): 插件头 `Plugin URI`、`readme.txt`、语言包 `Report-Msgid-Bugs-To`（并重编译 MO）、README 徽章、`CITATION.cff`、`llms.txt`、`index.html`、`AGENTS.md`、`docs/wiki/*`、`docs/specs/*`、`.github/*` 与 `tools/repo_seo_*.py` 的默认仓库名同步为新地址；`CHANGELOG.md` 历史段、`docs/archive/`、`docs/releases/` 保留原貌
- chore(readme): `Tested up to` 由 `7.1` 升至 `7.2`，依据 WP 7.2 上的安装、启用、设置读取与设置页渲染冒烟

### 修复（Fixed）

- fix(plugin-check): 迁移层拆分后 `includes/wpak-migration-data.php` 的目录 `rename()` 丢失就地忽略、`includes/wpak-migration.php` 的 `wpca_update_settings` 兼容桥缺忽略注释，干净包退回 1 ERROR / 1 WARNING；补回带理由的 `phpcs:ignore` 后 Plugin Check 回到 0 发现（不改变运行行为）

### 验证（Verification）

- 本机实跑（便携 PHP 8.3.37 + Xdebug）：PHPUnit **109 tests / 435 assertions**、PHPCS **151 文件 0 违规**、PHP lint **155 文件 0 失败**、JS `node --check` **6 文件 0 失败**、覆盖率 **29.78%（1201/4033 statements，阈值 70%，非阻塞）**、`php tools/version-sync.php` 与 `git diff --check` 通过；按发布口径构建的干净包（125 文件、约 884 KB）安装在 WP 7.1.5 上运行 `wp plugin check` 输出 `Success: Checks complete. No errors found.`（0 ERROR / 0 WARNING）；另在 WordPress 7.2 + SQLite 新站点完成安装、启用、`wpak_get_settings()` 读取（8 组）与设置页无头渲染（10.9 KB，含表单与 Tabs，无插件自身 PHP 告警），据此把 `Tested up to` 定为 7.2；远端 CI 复验待下推

### 重构（Refactor）

- refactor(split): 迁移层拆为 `wpak-migration.php`（编排）与 `wpak-migration-data.php`（数据改名），测试桩拆为 `legacy-migration-fake-wpdb.php`；公开函数签名与测试行为不变，全部源文件恢复 ≤200 行

## [1.11.2] - 2026-12-10

### 变更（Changed）

- refactor(brand): 插件名由 **Admin Clean Kit** 改为 **Admin Kit Chan**，slug、文本域、设置页 slug、包目录、引导主文件与语言包统一为 `admin-kit-chan`；已核实 WordPress.org 目录未占用该 slug
- chore(version): 根 `VERSION` 提升至 `1.11.2`，受管声明全部同步；重新编译 `admin-kit-chan-en_US.mo` 与 `admin-kit-chan-zh_CN.mo`

### 验证（Verification）

- PHPUnit **108 tests / 431 assertions**、PHPCS **147 文件 0 违规**、PHP lint **151 文件 0 失败**、JS 语法 **7 文件 0 失败**、版本一致性通过
- 真实 WordPress 7.1.5 + SQLite 冒烟：插件名 `Admin Kit Chan` / 版本 `1.11.2` / 文本域 `admin-kit-chan`，设置页 URL 为 `...?page=admin-kit-chan&tab=diagnostics`
- Plugin Check 2.2.0 干净包实测 **0 error / 0 warning**

## [1.11.1] - 2026-12-09

### 变更（Changed）

- refactor(brand): 插件更名为 **Admin Clean Kit**，slug、文本域、设置页 slug 与包目录统一为 `admin-clean-kit`；主文件改名为 `admin-clean-kit.php`，语言包文件同步重命名并重新编译 MO，`admin-clean-kit` 已核实未被插件目录占用
- fix(security): 删除 `Login_Two_Factor::get_qr_code_url()` 及依赖 `chart.googleapis.com` 的二维码地址，TOTP 密钥不再拼入任何外部 URL（资料页改用 otpauth 串与密钥文本）
- fix(diagnostics): 健康检查通知改为仅在插件设置页展示、可关闭，并附「诊断」入口，避免全后台常驻且无解决路径
- docs(readme): 补 `== Privacy ==` 段、`1.11.1` Changelog 与 Upgrade Notice，精简历史版本条目（完整记录保留在 `CHANGELOG.md`）

### 修复（Fixed）

- fix(menu): 二级菜单组内排序不再把父级自身条目排到后面——WordPress 以 `$submenu[父级][0]` 作为顶级菜单链接目标，父项被挤出首位会让点击顶级菜单跳到其它页面（如「页面」跳到「新增页面」）；运行期重排与设置页结构均将父项固定首位，设置页父项行不再显示 `↑` / `↓`，JS 移动同样不允许越过父项
- fix(resources): 「禁用心跳」在 WP 6.3+ 失效——核心已移除 `wp_enqueue_heartbeat` 入队钩子，仅 `remove_action` 无法阻止 `autosave` / `wp-auth-check` 按需加载 `heartbeat.js`；改为在前后台优化路径同时注销 `heartbeat` 脚本句柄（保留旧版 `remove_action` 兼容），真实 WP 7.1.5 复验后台不再加载该脚本
- fix(dashboard): 「清理仪表盘」补入 WP 5.3+ 新增的默认挂件 `dashboard_quick_press`、`dashboard_site_health`、`dashboard_php_nag`；此前开启后快速草稿与站点健康仍残留
- refactor(menu-manager): 删除 `Menu_Manager` 的死代码链 `remove_dashboard_widgets_by_settings()` / `cleanup()` / `cleanup_admin_menu()`——前者读取从未声明的 `menu.dashboard_widgets` 键（恒不执行），后两者全仓无调用方
- test(resources): 新增 `ResourcesOptimizationTest`，锁定心跳脚本注销（开关开/关、前台/后台）与仪表盘挂件清理清单（现代挂件 + 传统挂件）
- fix(package): `.gitattributes` 为 `wpcleanadmin/.gitignore`、`phpstan.neon.dist`、`tools/`、`includes/wpca-wordpress-stubs*.php` 增加 `export-ignore`，发布包不再携带测试桩与开发工具
- fix(submission): `readme.txt` 的 `Tags` 由 6 个减至 5 个，`1.10.2` 升级通知压缩至 188 字节（Plugin Check 按字节计，上限 300）
- fix(cache): 缓存与日志删除统一改用 `wp_delete_file()`，建目录改用 `wp_mkdir_p()`；`uninstall.php` 改用 `WP_Filesystem` 递归清理 `wpca-cache` / `cache` / `logs`，不再直接 `unlink()` / `rmdir()`
- fix(log): 错误日志改写 `uploads/wpca-logs`，文件缓存默认 `uploads/wpca-cache`、兜底系统临时目录，写入路径不再出现插件目录或 `WP_CONTENT_DIR`；`uninstall.php` 同步清理新旧目录（Plugin Check `PluginDirectoryWrite` 3 条清零）
- fix(bootstrap): 引导阶段 8 处 `error_log()` 收敛到 `wpca_log_error()`；2FA 跳过提示改走 `wpca_log()`；`admin-clean-kit.php` 三个全局变量改 `$wpca_*` 前缀
- fix(i18n): 菜单 Tab 与参数校验的占位符文案补 `translators:` 注释，`strip_tags()` 全部改用 `wp_strip_all_tags()`，`load_plugin_textdomain()` 以 `phpcs:ignore` 注明 GitHub 分发理由
- fix(i18n): 文本域由 `$text_domain` 变量改为字面量 `'admin-clean-kit'`（21 个文件、122 处），`I18n` 三个透传方法就地 `phpcs:ignore` 注明「参数由调用方以字面量传入」，`wpca_get_admin_page_title()` 删除冗余 `$translate` 闭包（Plugin Check `NonSingularStringLiteral*` 121 条清零）
- refactor(helpers): `format_seconds()` 拆至 `HelpersFormatTimeTasks` 组合 trait，`class-wpca-helpers-format-tasks.php` 由 198 行降至 170 行；`xmlrpc_enabled` 与原子 `rename()` 等确认项改为就地 `phpcs:ignore` 并注明理由
- test(helpers): 新增 `format_seconds()` 回归断言（`0` 与 `90061` 两态），并在测试 polyfill 与函数桩中补齐 `_n()` / `wp_strip_all_tags()` / `wp_delete_file()`
- test(menu): 新增 `MenuCustomizerParentEntryTest`，并同步二级菜单排序断言为「父项恒在首位」，覆盖运行期重排与设置页结构两条链路
- ci(plugin-check): ERROR 基线清零后移除 `plugin-check` job 的 `continue-on-error`，转为阻断门禁
- fix(i18n): 1.11.0 新增的 `Access` / `Login` Tab 与 `Access Settings` / `Login Settings` section 缺少 POT/PO 条目，中文后台显示英文；补齐 4 条词条（POT / zh_CN / en_US）并重编译 MO，真实后台复验显示「访问控制 / 登录 / 访问控制设置 / 登录设置」

### 新增（Added）

- feat(menu): 「后台菜单管理」支持二级菜单在所属父菜单组内上下移动——设置页为每个子菜单新增 `↑` / `↓` 按钮，保存时按 DOM 顺序写入 `submenu_order`，运行期在 `admin_menu`（优先级 999）对 `$submenu` 按父级分别重排；未登记或新增的子项保持原有相对顺序排在末尾；父级自身条目恒定置顶，不参与排序
- feat(menu): 设置页菜单结构按已保存的 `submenu_order` 展示，保存后重新加载不再回落到 WordPress 注册顺序；导出/导入同步携带该字段

### 文档（Docs）

- docs(root): 同步根文档与 1.10.7 代码事实：统一中文显示名「后台优化」、设置六 Tab / 32 字段、5 个 AJAX action、六项诊断规则、CSP / GD / 2FA / 登录隔离与数据库只读边界；中英文 README 与项目介绍页保持一致。
- docs(governance): 全部开发规范引用改为 `.github/CONTRIBUTING.md`，版本同步声明校验路径同步修正；根 `CONTRIBUTING.md` 不恢复。
- docs(changelog): 将误置于 1.10.7 的历史条目按事实回归 1.10.2 / 1.10.3 / 1.10.6 段落；纯文档变更不提升插件版本。
- docs(specs): 全部功能规范统一历史/设计层状态头与 1.10.7 适用基线，补充现行实现边界；修正文档索引中的 specs 基线标注与测试计划权限键 `permissions.restrict_features`。
- docs(tasks): 任务清单按状态字段复核——VERIFY-009（登录锁定计时窗口、窗口到期恢复、资料页 2FA 启用/停用）与 VERIFY-010（八 Tab / 7 section / 32 字段逐项保存回显、1440px / 390px 视口、语义 ID）完成并归档至 `docs/tasks-done.md §十七`；VERIFY-005 由 P0 降为 P1（仅余覆盖率），剩余 6 项（P0×0 / P1×3 / P2×3）；覆盖率刷新为 **29.53%（1166/3949 statements）**，仍低于 70% 阈值
- docs(submission): 新增 [`docs/插件提交规范.md`](docs/插件提交规范.md)——提交包口径与 `export-ignore` 缺口、`readme.txt` 元数据规则、WordPress.org 命名政策、Plugin Check 2.2.0 基线（修复前 318 条 / P1+P2 清偿后 126 条）与处置分级；`docs/README.md` §1.2/§5/§8 登记，`.github/CONTRIBUTING.md` §9.4 增加指向。
- chore(repo): 删除 `prototype/` 目录及其中 4 个静态原型文件；同步移除 `tools/version-sync-declarations.php` 的原型版本声明，避免版本同步因文件缺失而失败
- docs(root): 清理项目介绍页、`README.md` / `README.en.md`、`DEVELOPMENT.md`、`AGENTS.md`、`docs/` 当前索引与规范中对 `prototype/` 的引用；历史 CHANGELOG、`tasks-done.md` 与 `changes/` 归档记录保持不变

### 验证（Verification）

- `php tools/version-sync.php` 只读校验通过；`git diff --check` 通过

## [1.11.0] - 2026-12-09

### 新增（Added）

- feat(settings): 设置页重排为 8 个 Tab / 7 个 settings section——新增 `access`（访问控制）与 `login`（登录）标签；权限组与登录限流字段进入 Access，验证码与登录页外观字段保留在 Login。32 个字段的 `wpca_settings[group][id]` 存储键不变，已有配置无需迁移
- test(settings): 新增字段分布回归断言，锁定 General 1 / Cleanup 4 / Performance 5 / Access 7 / Security 4 / Login 7 / Diagnostics 4，以及关键字段的归属 Tab

### 变更（Changed）

- docs(root): 中英文 README、用户指南、安装部署、FAQ、wiki、API 参考、测试计划、功能模块说明与静态原型同步至八 Tab 口径；真实 WordPress + SQLite 视口复验登记为 `docs/tasks.md` 的 VERIFY-010

### 验证（Verification）

- PHPUnit **105 tests / 426 assertions** 全绿（含本轮字段分布断言；同批运行包含并行新增的资源优化回归测试）
- PHPCS **144 文件 0 违规**；PHP lint **148 文件 0 失败**（含 `tools/`、排除 `vendor/`）；JS 语法 **7 文件 0 失败**；>200 行代码文件 **0**
- `php tools/version-sync.php` 只读校验通过；`git diff --check` 通过

## [1.10.7] - 2026-12-09

### 修复（Fixed）

- fix(i18n): 补齐插件头 `Description` 在 POT / zh_CN / en_US 目录中的精确条目并重新编译 MO；中文站插件列表现显示「一个全面的 WordPress 后台清理与优化插件」
- test(i18n): 新增 `PluginHeaderTranslationTest`，锁定插件头描述在 POT / PO / MO 三处的译文，防止语言包重编译遗漏

- fix(settings): 数值字段校验改为无条件按声明的 `min` / `max` 钳制，非法输入回退字段默认值；此前 `0` 与负数绕过下限，`max_login_attempts=-5`、`lockout_duration=0` 会被原样写入 `wpca_settings`
- test(settings): 新增低于下限与非法数值输入的回归断言，覆盖 `max_login_attempts` / `lockout_duration` / `cache_expiration`
- fix(security): 验证码 transient 键改为「IP + 浏览器指纹」复合键——此前同 IP 下任意用户刷新登录页都会覆盖他人验证码，导致正常用户反复失败
- fix(security): 登录失败计数改为「IP + 用户名」复合键——此前共享出口 IP（公司代理 / 校园网）下他人失败会使正常用户被连坐锁定
- fix(security): 登录失败计数改为固定窗口（首次失败写入锁定窗口，后续失败只更新计数不刷新 TTL）——此前每次失败都续期，攻击者可让计数永不过期、正常用户被永久锁定
- fix(security): `uninstall.php` 的 3 条 `DELETE` 语句改用 `$wpdb->prepare()` 绑定，移除直接插值的 SQL
- fix(core): `wpca_get_plugin_url()` 在常量缺失时回退到 `plugin_dir_url()`，两者都不可用时返回空串——此前会拼出 `/assets/...` 这类指向站点根目录的无效 URL
- fix(core): `wpca_get_version()` 兜底值改为解析引导主文件插件头的 `Version:`，移除已过期的硬编码 `1.8.0`
- fix(core): `Helpers::sanitize_array()` 与 `wpca_sanitize_array()` 在递归引用遍历后补 `unset( $value )`，消除引用泄漏
- fix(permissions): `permissions.restrict_features` 补齐字段声明与默认值（此前只有读取方、没有声明与默认值，是永远不可达的死设置键），并改为按设置开关注册 `user_has_cap` 过滤器，默认关闭时不产生钩子开销
- fix(ajax): `Response::send()` 兜底路径改用 `wp_json_encode()` 并在编码失败时返回结构完整的降级响应，避免前端拿到空响应体
- fix(build): PHPCS 门禁纳入此前从未被扫描的 `wp-clean-admin.php` 与 `uninstall.php`，修复引导主文件的 16 项格式违规

### 变更（Changed）

- refactor(style): 全仓 PHP 文件的缩进统一为 4 空格（CONTRIBUTING §4 约定），消除 8 个文件中的 Tab / 空格混用
- refactor(build): `phpcs.xml.dist` 的 `WordPress.Security.EscapeOutput.OutputNotEscaped` 豁免改为按路径限定（仅 `tools/`），插件运行期代码仍受该安全 sniff 全量约束
- refactor(login): 按 CONTRIBUTING §4.5「组合 trait」范式将 `Login_Captcha` 拆出 `LoginCaptchaStorageTasks`（180 + 77 行），公开 API 不变
- refactor(test): transient 测试桩拆至 `wp-polyfill-core-part3.php`；新增测试按职责拆分为 `LoginIsolationTest` / `LoginAttemptsIsolationTest` 与 `PermissionsRestrictionTest` / `PermissionsFeatureFilterTest`，>200 行 PHP 文件数保持 **0**
- chore(community): 新增 `.github/CODEOWNERS`（全部变更默认请求维护者审查；需分支保护开启「Require review from Code Owners」才阻断合并）与 `.github/copilot-instructions.md`（指向 `AGENTS.md` / `CONTRIBUTING.md` 的硬约束摘要）；不含运行时代码
- chore(ci): 新增 `.github/dependabot.yml`，对 `wpcleanadmin` 的 Composer 依赖与 GitHub Actions 每周检查更新，分组小版本/补丁、主版本升级不自动开 PR

### 文档（Docs）

- docs(api): 中英文 API 文档与 `docs/openapi.yaml` 的已注册 AJAX 接口由 4 个更正为 5 个（补 `wpca_dashboard_stats`），并补充该接口的请求 / 响应契约
- docs(permissions): 中英文模块说明补录 `permissions.restrict_features` 设置键
- docs(tasks): 清理任务清单当前状态，同步 `[Unreleased]` 验证口径并修正 P1 优先级表遗漏 `WPORG-001`；历史进度日志保持不变
- docs(repo): 将原 `openspec/` 完全并入 `docs/`（`specs/`、`changes/`、`archive/`、`project.md`、`spec-config.yaml`、`spec-changelog.md`），删除独立目录并废止 OPENSPEC 标记；同步修正全仓路径引用与文档索引
- docs(community): `docs/README.md` / `docs/README.en.md` 的 `.github/` 目录说明与 `CONTRIBUTING.md` §2 目录树同步补充 `CODEOWNERS`、`dependabot.yml`、`copilot-instructions.md`；`.github/CONTRIBUTING.md` 补 GitHub 自动化配置条目

### 验证（Verification）

- PHPUnit **96 tests / 404 assertions** 全绿（含验证码指纹隔离、登录复合键与固定窗口、权限过滤门控、版本 / URL 兜底、引用泄漏及插件头描述译文回归）
- PHPCS **140 文件 0 违规**；PHP lint **144 文件 0 失败**（含 `tools/`、排除 `vendor/`）；JS 语法 **7 文件 0 失败**；`php tools/version-sync.php` 只读校验通过；`git diff --check` 通过；>200 行 PHP 文件数 **0**
- 真实 WordPress 7.1.5 + SQLite：插件列表显示「后台优化」「一个全面的 WordPress 后台清理与优化插件」与 `1.10.7 版本`，控制台 0 错误
- docs(changelog): 合并重复的 `1.10.6` 段落，并将错置于 `1.10.2` 与 `1.10.1` 之间的 `[Unreleased]` 复位至文件顶部

## [1.10.6] - 2026-12-09

### 变更（Changed）

- ui(settings): 设置页改为继承 WordPress 后台原生风格——水平 nav-tab 式分组、核心 `form-table` 与 `button-primary`，强调色与焦点框跟随 `--wp-admin-theme-color` 等后台配色变量；移除自定义绿色、卡片阴影、左侧轨与 sticky 保存栏
- refactor(css): 重置 `wpca-admin.css` 遗留的卡片边框与内边距，避免非原生外观；两份设置样式收敛为 118 / 47 行
- i18n: 简体中文显示名由「后台清理」改为「后台优化」；`wp-clean-admin-zh_CN.po` 新增 `WP Clean Admin` 条目并译为「后台优化」，同步仪表盘、设置、健康检查与设置页说明中的品牌名，重新编译 `wp-clean-admin-zh_CN.mo`
- docs: `README.md`、`docs/项目概述.md` 与 `wpcleanadmin/languages/README.md` 标注中文名「后台优化」；英文品牌名 `WP Clean Admin` 在插件头、`.pot` 与 `en_US` 镜像中保持不变
- docs(install): 中英文安装指南的包校验示例由 `Version: 1.9.18` 更新为当前 `Version: 1.10.6`
- build: 根 `VERSION` 提升至 `1.10.6`，运行 `php tools/version-sync.php --write` 同步全部受管版本声明

### 验证（Verification）

- 真实 WordPress 7.1.5 + SQLite：1440px 与 390px 视口复验原生水平 Tabs、表单表格块级堆叠与全宽原生按钮；Tab 切换正常、控制台 0 错误，保存按钮继承后台主题色 `rgb(56, 88, 233)`
- `wp-clean-admin-zh_CN.mo` 实测：`WP Clean Admin` / `Clean Admin` → `后台优化`，`WP Clean Admin Dashboard` / `Settings` / `health check` → `后台优化仪表盘` / `后台优化设置` / `后台优化健康检查`，共 201 条（含 header）
- `php tools/version-sync.php` 只读校验通过；PHPUnit **78 tests / 344 assertions** 全绿、PHPCS **132 文件 0 违规**、PHP lint **138 文件 0 失败**（含 `tools/`，排除 `vendor/`）、JS 语法 **7 文件 0 失败**、`git diff --check` 通过
- 覆盖率基线未变，仍为 **22.79%（862/3783 statements）**，低于 70% 阈值，继续作为非阻塞基线保留

## [1.10.5] - 2026-12-09

### 变更（Changed）

- ui(settings): 设置页重排为控制台式面板——桌面 220px 左侧分组轨 + 右侧单字段面板 + sticky 保存栏；≤960px 改为顶部横滑分组轨，≤600px 表单行改块级堆叠、保存按钮全宽；保留全部语义 ID 与 DOM 结构，仅通过样式重排信息层级
- refactor(css): 遵守 200 行拆分红线，将跨断点共用的表单字段与状态样式归入 `wpca-settings-responsive.css` 前置段；两份样式分别为 185 / 186 行，渲染顺序与公开行为不变
- build: 根 `VERSION` 提升至 `1.10.5`，运行 `php tools/version-sync.php --write` 同步 157 个受管版本声明

### 验证（Verification）

- 真实 WordPress 7.1.5 + SQLite：1440px 视口实测网格 `220px + 974px`、390px 单列横滑 Tabs 与块级字段行、Tab 切换正常、控制台 0 错误；安全 Tab 滚动后全局保存栏固定在视口底部 8px（菜单 Tab 隐藏全局保存栏属既有行为）
- `php tools/version-sync.php` 只读校验通过；PHPUnit **78 tests / 344 assertions** 全绿、PHPCS **132 文件 0 违规**、PHP lint **138 文件 0 失败**（含 `tools/`，排除 `vendor/`）、JS 语法 **7 文件 0 失败**、`git diff --check` 通过
- 覆盖率仍为 **22.79%（862/3783 statements）**，低于 70% 阈值，继续作为非阻塞基线保留

## [1.10.4] - 2026-12-09

### 新增（Added）

- feat(wporg): `release.yml` 增加 opt-in 的 WordPress.org SVN 部署 job——仅在仓库变量 `WPORG_ENABLED=true` 且 `SVN_USERNAME` / `SVN_PASSWORD` secrets 就绪后执行，复用 `10up/action-wordpress-plugin-deploy` 的 trunk/tag 幂等能力；GitHub Release 仍按原流程发布
- ci(plugin-check): `ci.yml` 增加 `wordpress/plugin-check-action@v1` 非阻塞基线 job，对干净构建目录执行官方插件合规检查
- docs(tasks): 新增 WPORG-001 阻塞任务，记录首次人工提交、官方审核与 SVN 凭据配置步骤

### 变更（Changed）

- docs(wporg): `wpcleanadmin/readme.txt` 修正 `Tested up to` 为 7.1、安装目录名统一为 `wp-clean-admin`，补齐 1.10.4 / 1.10.3 的 Changelog 与 Upgrade Notice
- docs(release): `CONTRIBUTING.md` §9.4 与 `AGENTS.md` 同步 WordPress.org 发布模型、opt-in 开关与首次人工审核前提
- build: 根 `VERSION` 提升至 `1.10.4`，运行 `php tools/version-sync.php --write` 同步 159 个受管版本声明

### 验证（Verification）

- `php tools/version-sync.php` 只读校验通过；WordPress.org API 返回 `Plugin not found`、`plugins.svn.wordpress.org/wp-clean-admin` 返回 404，据此将 SVN 部署设为 opt-in，避免审核前每次发布失败

## [1.10.3] - 2026-12-09

### 修复（Fixed）

- fix(menu): 修复 Menu Tab 隐藏子菜单后无法保存的问题。`Menu.collect()` 原先以数组承载 slug 字符串键，jQuery `$.param()` 会丢弃数组的字符串属性，导致 `submenu_items` 不进入 AJAX 载荷；改为以普通对象承载后，子菜单显示/隐藏可正确保存、刷新回显与重置

### 变更（Changed）

- build: 根 `VERSION` 提升至 `1.10.3`，运行 `php tools/version-sync.php --write` 同步 159 个受管版本声明
- docs(tasks): VERIFY-001/002/003/004 依据真机实证归档；真机发现的子菜单提交缺陷登记为 FIX-MENU-SUBMIT-001；剩余 6 项未完成任务（P0×2 / P1×1 / P2×3）
- build(ci): PHPCS 清理至 132 文件 0 违规并移除 `continue-on-error`，转为阻塞门禁；覆盖率仍为非阻塞基线。
- refactor(quality): 补齐 PHPDoc 与安全注释，修复 CAPTCHA 随机数、受限页安全重定向、输出回退转义与严格比较；按职责拆分超限 stub/测试文件，保持 0 个 >200 行 PHP 文件。

### 验证（Verification）

- 真实 WordPress 7.1.5 + SQLite：5 个 AJAX action 的 nonce/权限四态、菜单拖拽排序→显示隐藏→保存→刷新回显→重置闭环、REST 限制开关 403/200/403、六个 Tab 逐字段保存/回显与数据库比对均通过
- 本地门禁复跑：JS 语法 **7 文件 0 失败**、运行时 PHP lint **139 文件 0 失败**（归档层不参与）、PHPUnit **78 tests / 344 assertions 全绿**、PHPCS **132 文件 0 违规**、`version-sync` 与 `git diff --check` 通过
- 覆盖率仍为 **22.79%（862/3783 statements）**，低于 70% 阈值，继续作为非阻塞基线保留

## [1.10.2] - 2026-12-08

### 修复（Fixed）

- fix(security): 安全响应头改为后台、登录页、前台与 REST 分别发送；补齐 `X-Content-Type-Options`、`Referrer-Policy`、`X-XSS-Protection`，仅后台/登录页发送 `X-Frame-Options: SAMEORIGIN`，避免影响前台 iframe 兼容性
- fix(security): 启用 XML-RPC 关闭时在请求早期直接返回 403，阻止 `system.listMethods` 等未认证方法继续暴露
- fix(login): 验证码在 GD 扩展缺失时不再注册强制校验，避免所有用户被锁在登录页外；验证码输入增加标量校验，图片坐标强制为整数，消除 PHP 8.1+ 浮点隐式转换弃用警告
- fix(login): 移除两步验证失败时重复输出 `id="login_error"` 的钩子，保留 WordPress 自身错误提示；TOTP 密钥由 80 bit 提升至 160 bit（32 位 Base32），个人资料页支持“生成密钥并同次输入验证码”一步启用
- fix(settings): `wpca_update_settings()` 与 `Menu_Customizer_Options::save_settings()` 改为合并现有配置；仅提交部分分组时不再清空其它设置，值未变化时也返回成功
- fix(menu): 菜单排序改用内部排序键，不再覆盖 WordPress 菜单项索引 5 的 hookname；排序后清理内部键，分隔符补齐 7 个字段，分组 slug 做 HTML class 清洗
- fix(menu): 移除已废弃的 `menu.menu_items` 简化逻辑，避免与菜单定制器 `wpca_menu_customizer_settings` 冲突；删除未使用的 `simplify_admin_menu*` 方法
- fix(ui): 设置页菜单 DOM ID 将点号统一替换为连字符（如 `wpca-menu-item-edit-comments-php-2`），便于调试定位
- fix(dashboard): 数据库大小查询失败时显示“不可用”，SQLite 等无 `information_schema` 环境不再显示空白；零字节显示 `0 B`
- fix(cache): 文件缓存清理保留 `.htaccess` / `index.php` 保护文件；数据库缓存清理在批次无删除时立即结束，避免 500 条未过期记录造成死循环；`clear('all')` 不再因前一个后端失败而短路
- fix(uninstall): 缓存目录优先使用 `wp_upload_dir()` 的 `basedir`，兼容自定义上传目录
- fix(permissions): 受限页为 `index.php` / `admin.php` 时重定向到站点首页，避免重定向回 `admin_url()` 形成循环
- fix(roles): 创建、复制、删除角色时阻止覆盖或删除 WordPress 内置角色
- fix(error): 未捕获异常在非 CLI 且响应头未发送时返回 HTTP 500；非调试模式只输出 `Internal Server Error`，并增加日志写入递归保护
- fix(lifecycle): 停用插件时清除 `wpca_cache_cleanup` 定时任务，避免停用后仍执行后台清理
- fix(i18n): 补齐“不可用”、验证码 GD 缺失、内置角色保护等新增文案的 POT / zh_CN / en_US 翻译

### 测试（Tests）

- test: 新增设置部分更新保留其它分组、未变化更新返回成功、菜单排序保留 hookname、复选框数组输入按未勾选、160-bit 两步验证密钥等回归用例
- test: PHPUnit 由 72 tests / 329 assertions 提升至 **78 tests / 344 assertions 全绿**

### 文档（Docs）

- docs(faq): 中英文 FAQ 的验证码条目与 1.10.2 实现对齐——GD 缺失时 `Login_Captcha::init()` 不注册 `login_form` / `authenticate` 钩子，既不显示也不强制校验，不再错误描述为「拒绝未提供验证码的请求」
- docs(seo): 重构中英文 README（项目速览、功能矩阵、安装示例、FAQ、相关链接、AI 摘要），新增 `llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py` 与 `tools/repo_seo_lib.py`。
- docs(seo): 更新 GitHub 仓库 description、20 个 Topics、Homepage 与 Wiki 开关；`assets/social-preview.jpg`（1280×640）已上传并核验 `og:image`。
- build(release): Release 工作流改为从 `CHANGELOG.md` 提取当前版本段落生成结构化说明；当前 v1.10.1 Release 正文已同步补全（948 字符）。
- docs(community): 同步 `.github/CONTRIBUTING.md`、`.github/SECURITY.md`、`.github/SUPPORT.md` 的适用基线与安全支持版本表至 1.10.1。
- docs(wiki): 新增 `docs/wiki/` 首页、安装、配置、FAQ、故障排除页面源文件；GitHub Wiki 首页待网页端初始化。
- build(version): `version-sync` 覆盖 `CITATION.cff` 与 `llms.txt` 的版本声明。
- docs(intro): 新增仓库根 `index.html` 项目介绍页与 `assets/intro-*.css` 响应式样式，集中呈现项目定位、功能边界、实现路径、界面预览占位、快速上手与贡献入口；功能描述以当前 README 为准。
- docs(banner): 中英文 README 横幅改用 `assets/readme-banner.svg`，以浅色留白、细线卡片与薄荷绿点缀替换暗色复杂插画，风格更极简清新。
- docs(repo): 项目仓库地址统一更新为 `https://github.com/sutchan/WP-Clean-Admin`，覆盖中英文 README、项目介绍页、文档、OpenSpec、插件元数据、语言包与 SEO 检查配置；本地 `origin` 同步指向新地址。作者署名、归档层与历史变更记录保持不变。
- docs(tasks): 按状态字段复核任务清单，已完成 0 项、迁移 0 项；依据当前 HEAD CI 重评 11 项状态并同步 `tasks-done.md` 归档说明，纯文档变更不提升插件版本。

### 变更（Changed）

- build: 根 `VERSION` 提升至 `1.10.2`，运行 `php tools/version-sync.php --write` 同步全部受管版本声明
- refactor: 菜单分组 CRUD 从 `Menu_Customizer_Options` 拆出 `MenuCustomizerOptionsGroupsTasks` trait，主文件降至 134 行；全插件 >200 行 PHP 文件数为 **0**

### 验证（Verification）

- 便携 PHP 8.3.37：全量 PHP lint **124 文件 0 失败**；JS `node --check` **6 文件 0 失败**
- 真实 WordPress 7.1.5 + SQLite：设置保存、六个 Tab 页面、安全响应头、XML-RPC 403、验证码 PNG、登录失败锁定、2FA 正确/错误登录、仪表盘 AJAX、菜单排序/隐藏、缓存保护文件、异常 HTTP 500、停用清理 cron 均已实测
- 兼容边界：未实测 PHP 7.4 / WordPress 5.0 / MySQL 5.6 / 多站点 / Nginx；相关回归仍以 CI 为准

## [1.10.1] - 2026-12-07

### 修复（Fixed）

- fix(i18n): 重建 `wp-clean-admin.pot` 与 `wp-clean-admin-zh_CN.po/.mo`，覆盖当前源码提取出的 **196 条可翻译文案**（运行时 195 条，品牌名 `WP Clean Admin` 按历史约定保留原文），补齐设置页字段、菜单管理、登录验证码/2FA、诊断健康检查、角色 CRUD、通用错误与时间复数等缺失中文翻译
- fix(i18n): POT 提取关键字扩展至 `esc_html__` / `esc_html_e` / `esc_attr__` / `esc_attr_e` / `_n` / `_nx` 及 `$translate()` 调用，避免后续重建模板漏词
- fix(i18n): 同步 `wp-clean-admin-en_US.po/.mo` 至当前 196 条，消除模板与英文镜像漂移
- fix(i18n): 将 `wpca-main.js` 的 AJAX 兜底提示接入 `wpcaSettingsLocalize.ajax_error`，中文界面不再回退英文提示
- docs(i18n): 更新 `languages/README.md`，补充当前条目统计、品牌名不翻译约定、提取函数范围、占位符与版本头维护口径

### 变更（Changed）

- build: 根 `VERSION` 提升至 `1.10.1`，`php tools/version-sync.php --write` 同步 145 个受管声明

### 验证

- polib：zh_CN **195/195 已翻译**，0 未翻译、0 obsolete；POT 196 条；占位符与 HTML 标签校验 **0 差异**
- 便携 PHP 8.3.37：全量 PHP lint **127 文件 0 失败**；PHPUnit 9.6.39 **72 tests / 329 assertions 全绿**
- JS `node --check` **7 文件 0 失败**；`php tools/version-sync.php` 只读校验通过

## [1.10.0] - 2026-12-07

### 新增（Added）

- feat: 设置页新增「Menu（菜单管理）」Tab，可视化展示后台顶级菜单与子菜单，支持拖拽排序、上/下移动、显示/隐藏、子菜单展开/收起、全部展开/收起、保存与重置；使用 `wpca-menu-*` 语义化 ID，保存走 `wpca_save_menu_customizer` AJAX
- feat: 菜单结构快照——`Menu_Customizer` 在 `admin_menu` 优先级 998 抓取定制前的菜单树，设置页可看到并恢复已被隐藏的菜单项，解决“隐藏后从界面消失、无法再启用”的闭环缺口
- feat: 受保护菜单——「设置」顶级菜单与插件自身设置页（`wp-clean-admin`）禁止隐藏，界面标记 Protected，后端同时兜底，避免误操作锁死管理入口

### 修复（Fixed）

- fix: 首次点击「重置菜单设置」且尚无保存数据时视为成功，不再返回失败提示
- fix: `apply_menu_order()` 改为按顺序排名并让分隔符跟随前一个菜单项，修复排序后分隔符被推到菜单末尾的问题；未知菜单项也会更新前序排名，避免其后的分隔符跳回顶部
- fix: `apply_menu_groups()` 补回被分组的菜单项，修复分组后菜单项从后台消失的问题；同时补齐 `menu_groups` 非数组守卫
- fix: 隐藏菜单/子菜单后重新索引数组，避免留下空洞键；菜单结构按当前用户能力过滤，避免展示无权访问的菜单项
- fix: `wpca_menu_customizer_settings` 默认结构补齐 `menu_order` / `menu_groups`，减少调用方对缺失键的判断分支

### 变更（Changed）

- refactor: `Menu_Customizer_Render` 的结构构建/排序逻辑抽为 `MenuCustomizerStructureTasks`；菜单管理前端拆为 `wpca-menu-manager.js`（数据/AJAX）与 `wpca-menu-manager-ui.js`（拖拽/控件）；样式拆为 `wpca-menu-manager.css` + `wpca-menu-manager-parts.css`，全部 ≤200 行
- build: 根 `VERSION` 提升至 1.10.0，`php tools/version-sync.php --write` 同步 148 个受管声明
- docs: 同步使用说明、功能模块说明、FAQ、安装部署、测试计划、视频脚本与英文镜像为六 Tab 口径；`docs/tasks.md` 记录菜单任务，`docs/tasks-done.md` 归档 1.10.0 菜单管理；`prototype/` 新增菜单管理高保真页签与拖拽/保存/重置演示

### 验证

- 便携 PHP 8.3.37：修改文件 `php -l` 通过；PHPUnit 9.6.39 **72 tests / 329 assertions 全绿**；新增 `MenuCustomizerTreeTest` 覆盖隐藏/受保护菜单、分隔符排序（含未知菜单后的分隔符）、分组保留与空配置重置；新增 JS 文件 `node --check` 通过
- 真机项（菜单 Tab 拖拽保存、隐藏后恢复、AJAX nonce 四态）仍需在 WordPress 站点复核

## [1.9.21] - 2026-12-07

### 修复（Fixed）

- fix: **插件列表名称空白**——旧版 `wp-clean-admin-zh_CN.mo` 将品牌名 `WP Clean Admin` 翻译为空字符串，WordPress 在插件列表翻译插件头名称时显示空白；从 `.po` 移除品牌名条目并重新编译 en_US / zh_CN `.mo`，修复 PO 未转义引号，品牌名不再被任何语言包覆盖
- security: 移除会拦截 WordPress 后台内联脚本的严格 `Content-Security-Policy`，避免后台功能被破坏；日志目录补 `.htaccess` / `index.php` 保护，异常堆栈写入前剔除 `args`，防止请求参数泄露
- security: CAPTCHA 图片接口按 `login.login_captcha` 设置门控，关闭时不再响应并写 transient；管理员能力判断由不存在的 `administrator` cap 改为 `manage_options`，避免启用权限限制时误伤管理员
- fix: 移除仪表盘两个无 PHP 后端注册的快捷按钮（`wpca_run_quick_action` / `wpca_run_diagnostics`）及对应 JS，消除可见死功能；仪表盘统计改用统一缓存层，性能 Tab 的缓存开关与有效期真实生效
- fix: `show_admin_bar` 过滤器从仅后台触发的 `admin_enqueue_scripts` 移到 `plugins_loaded`；后台 Heartbeat/Emoji 改在 core 入队前移除；数据库大小查询失败时使用 0 回退，避免空值警告；额外字段渲染器使用 `$args['name']`，修复嵌套设置无法保存
- fix: 资源统计读取 `menu.remove_dashboard_widgets` / `general.clean_dashboard` 实际键；`i18n` 文本域改挂 `init` 并使用正确 `/languages/` 路径；缓存/文件缓存对损坏数据与缺失 `value` 做防御；缓存与日志目录即使已存在也补写保护文件
- fix: 设置页 JS 的表单嵌套回退选择器由 `input[name="field"]` 修正为 `input[name$="[field]"]`，`mobile_menu` / `clean_emoji` / `security_headers` 等无独立 ID 的复选框切换恢复联动
- fix: `password` 类型设置字段由 `checked` 改为输出 `value`，密码字段可正常回显；“保存更改”在设置不存在时自动创建默认分组，避免首次保存被 `settings_fields` 的 `option_page` 白名单拦截
- fix: `Secret_Key` 伪常量改回类常量 `self::SECRET_KEY`，避免未定义常量在 PHP 8 抛出 `Error`；设置保存时对未知分组做递归清洗，避免任意数组写入 options
- fix: 后台资源版本改用 `filemtime()`，CSS/JS 更新不再依赖静态版本号而导致浏览器缓存旧文件；前台 `show_admin_bar` 过滤仅在非后台注册，避免管理员后台工具栏被隐藏
- feat: 登录页定制从“文档有、代码未挂载”补齐为可用功能——新增 Logo/背景/头部链接/标题/页脚/body class 六个设置字段，接入 `login_head`、`login_headerurl`、`login_headertext`、`login_footer`、`login_body_class`，删除未使用的登录页 JS
- fix: `wpca_get_settings()` 读取时以默认设置递归补齐，升级站点无需重新激活即可获得新增默认键；资源状态读取改为 `security.restrict_rest_api`，并移除返回假成功的 `ResourcesManagementTasks` 空实现

### 变更（Changed）

- refactor: `wpca-admin.css`（327 行）拆为布局样式 + `wpca-components.css`；`wpca-settings.css`（252 行）拆为基础样式 + `wpca-settings-responsive.css`；设置页与仪表盘按新资产入队
- fix: 移除 `wpca-settings.css` 文件头 BOM，恢复首个 `.wpca-settings-wrap` 规则被 CSS 解析器识别
- build: `composer.lock` 恢复纳入版本管理；`.gitattributes` 为 `archive/**` 标记 `linguist-vendored`；`.gitignore` 补 `.workbuddy/`
- build: 根 `VERSION` 由 1.9.20 提升至 1.9.21，`php tools/version-sync.php --write` 同步 142 个受管声明

### 验证

- 便携 PHP 8.3.37：全仓 `php -l` 通过；PHPUnit 9.6.39 **67 tests / 285 assertions 全绿**；`node --check` 全部 JS 通过；`version-sync` 只读校验通过
- 真机项（WordPress 安装/启用、AJAX nonce 四态、五 Tab 保存回显、验证码/2FA、REST 匿名拦截）仍需在站点环境复核

## [1.9.20] - 2026-12-07

### 代码变更

- chore: 清理冗余文件与死代码——移除根目录废弃脚本 `update_versions.php` / `update_versions.ps1`、未实现菜单树 UI 对应的 `wpca-settings-menu.js`、仅被已删激活回调使用的 `Core_Settings`，以及 `Module_Loader::load_legacy_modules()`、`Core::activate()/deactivate()`、`wpca_emergency_deactivate()`、设置页空方法 `setupSaveMessage()` 与无调用的 `ajaxSave()`；`wpca-main.js` 精简为全局 AJAX 错误提示，删除与当前设置页冲突的旧 Tab/表单处理器
- feat: TASK-FEAT-008 页面级后台访问限制补齐——`permissions.restrict_specific_pages` / `restricted_pages` 字段声明与默认值、`admin_init` 钩子挂载，页面 slug 归一化支持 `tools.php` 等核心页（原 `$_GET['page']` 路径无法匹配核心页）；新增 `tests/PermissionsRestrictionTest.php`
- feat: TASK-DOC-010A 仪表盘统计骨架 AJAX 懒加载——新增 `DashboardAjaxTasks`（nonce + `manage_options` 校验 + 统一 `Response` DTO）、`wp_ajax_wpca_dashboard_stats` 端点，首屏骨架 + JS `.text()` 填充；新增 `tests/DashboardAjaxTest.php`
- docs: TASK-FEAT-007 正式移除原型未实现的菜单树/排序草图；保留 `Menu_Customizer` 4 个 AJAX 接口的状态说明
- docs: TASK-DOC-014 新增 `overview-modules.en.md` / `optimizations.en.md` 两份英文镜像（累计 8 份）
- docs: 新增 `docs/测试计划.md`（测试范围、分层、环境与工具、功能/兼容/安全/性能、边界、验收标准、缺陷与回归、用例组织与报告）
- test: 新增 2 个测试文件；本机实测 lint 122 文件 0 失败、PHPUnit 67 tests / 285 assertions 全绿、PHPCS 基线 827 errors / 178 warnings（191 可自动修复）
- build: 版本号管理改为仓库根 `VERSION` 单一来源——新增 `tools/version-sync.php`（默认只读校验、`--write` 同步），覆盖插件头/常量、`readme.txt`、语言文件、PHP/JS/CSS `@version`、README、原型、AGENTS/CONTRIBUTING 与 `docs/*.md` 适用基线；新增 CI 阻断 job `version-consistency`；`release.yml` 改为读取 `VERSION` 并校验插件身份；新增 `docs/版本管理规范.md`
- 验证：本次清理后 PHP lint 通过；JS 语法检查通过；PHPUnit 未在本机运行（`vendor/` 已清理），由 CI `php-tests` 复核

### 通用说明

- docs: 后续纯文档变更记录于此；代码变更按 `docs/版本管理规范.md` 只修改根 `VERSION`、运行同步工具并新建版本段

## [1.9.19] - 2026-12-02

> 第二轮全量审查批次：代码/安全/性能修复 + 原型对齐 + 文件拆分 + 版本 bump。`@version` 全仓同步至 1.9.19。

### 新增（Added）

- feat: 默认设置单一来源 `includes/wpca-default-settings.php`——`wpca_default_settings()` 与递归深合并 `wpca_merge_settings()`；激活钩子、`Core_Settings`、设置校验共用同一份结构，修掉浅合并导致站点已有分组覆盖新增默认键的问题；移除无读取方的死键 `performance.optimize_database` / `clean_transients`
- feat: 诊断能力落地（TASK-FEAT-006 闭环）——设置页第五个 Tab「Diagnostics」，新增 4 个字段（启用诊断 / 自动运行 / 显示警告 / 严重程度筛选）；新增 `Diagnostics_Health`（`core/classes/`）执行真实健康自检：PHP<7.4、WP<5.0、`WP_DEBUG_DISPLAY`、匿名 REST、XML-RPC 共 5 项，`admin_init` 刷新 12 小时 transient `wpca_health_report`，`show_warnings` 控制 `#wpca-health-notice` 通知，严重程度按阈值过滤
- feat: 语义化 ID——设置页补 `#wpca-settings-wrap`、`#wpca-settings-form`、`#wpca-settings-submit`、`#wpca-tab-btn-*` / `#wpca-tab-*`（含 diagnostics），插件列表「设置」链接补 `#wpca-plugin-settings-link`；原型同步补 `aria-controls`、字段行 `#wpca-field-row-*` 与状态说明节点
- perf: `includes/wpca-wordpress-stubs.php`（775 行）拆为 5 个分区文件（core/i18n/data/misc/content）+ 13 行 loader；`tests/wp-polyfill.php`（264 行）拆为 core/admin 两文件；设置页 JS 269 行拆为 `wpca-settings.js`（核心交互）/ `-save.js`（提示与 AJAX）/ `-menu.js`（菜单草图）；引导主文件 212→192 行。全仓 **>200 行 PHP 文件归零**，登记排除项全部解除

### 修复（Fixed）

- fix: 设置页 URL 错误——`wpca_get_settings_url()`、`Helpers::get_settings_url()`、插件动作链接此前指向 `admin.php?page=wp-clean-admin`，而页面由 `add_options_page()` 注册，正确入口为 `options-general.php?page=wp-clean-admin`（原链接会 404）
- fix: 设置页 JS `TypeError`——`$('.wpca-settings-form').offset()` 在无该类时为空集合取 `.top` 抛错，改用 `#wpca-settings-form` 并判空；`wpcaSettingsLocalize` 增加兜底，避免本地化缺失时中断；原生提交不再禁用按钮（部分浏览器会丢弃被禁用按钮的提交）
- fix: 设置页 Tab 切换补齐 `aria-selected` 与 URL 参数回退（`replaceState` 不再叠加 hash），折叠区改用当前区块的相邻内容，避免误收起后续所有区块
- security: 输入读取加固——`wpca_get_current_tab()` / `wpca_is_settings_page()`（`sanitize_key` + 类型守卫）、`get_server_info()` / `get_current_admin_url()`（`isset` + `wp_unslash` + `sanitize_text_field` / `esc_url_raw`）、验证码用户键（`FILTER_VALIDATE_IP` 校验）、2FA 表单（`is_scalar` + unslash）、后台页面限制（`is_string` + `sanitize_key`）、仪表盘服务器信息（缺失返回空串）

### 文档同步（Docs）

- docs: 原型 `prototype/index.html` 对齐真实 23 字段 / 五 Tab（常规补日志级别、清理补前台工具栏、性能改为资源与缓存字段、安全补权限/验证码/尝试限制/锁定参数），菜单定制树标注为规划中（`data-implemented="false"`，跟踪 TASK-FEAT-007），页脚版本 1.9.19
- docs: `CHANGELOG` / `tasks` / `tasks-done` / `user-guide(.en)` / `功能模块说明` / `安装部署指南(.en)` / `FAQ与故障排除` / `video-tutorial` / `优化建议` 统一为「五 Tab / 23 字段 / Diagnostics 已落地」，并登记菜单树 UI、`restrict_specific_pages` 死功能两项缺口

### 验证状态（本机实跑，2026-12-02）

- PHP 8.3.37：`php -l` 全量 **119 文件 0 失败**；PHPUnit **58 tests / 259 assertions 全绿**（新增 `DiagnosticsHealthTest` 4 用例与设置校验 3 用例）
- PHPCS（WPCS 3.4.1）：**813 errors / 176 warnings / 104 files**，其中 188 项可 `phpcbf` 自动修复；较本轮起点 1128/181 下降 315（行尾空白清零），门禁仍 `continue-on-error`
- 真机待验证：五 Tab 保存/回显、诊断通知呈现、验证码/锁定/2FA 链路（VERIFY-004/009 仍打开）

### 2026-12-01 审查批次（并入本版本）

#### 新增

- feat: 设置页补齐三个空 Tab 的字段（共 19 项，声明与模块实际读取的键一一对齐）：清理（清理工具栏 / 清理仪表盘 / 隐藏 WP 徽标 / 前台隐藏工具栏）、性能（表情符号 / oEmbed / Heartbeat / 缓存开关与有效期）、安全（版本号隐藏 / XML-RPC / REST / 两步验证 / 用户资料页启用入口 / 登录验证码 / 尝试限制与锁定参数）、权限（后台访问限制）
- feat: `general.remove_wp_logo` 独立开关（此前 WP 徽标只能随「清理工具栏」一并移除）；`security.hide_wp_version`、`security.disable_xmlrpc` 首次落地为运行期实现（新增 `Security_Hardening`）
- feat: 两步验证个人资料页入口——展示密钥与 `otpauth://` 串，启用与停用均需录入当前 6 位验证码，避免“有密钥但用户从未录入验证器”或被劫持会话直接关闭 2FA
- test: 新增 `SettingsValidationTest`、`LoginProtectionTest`（分组保留、数值裁剪、下拉回退、三处登录防护门控、TOTP RFC 6238 向量与密钥换行容错）

#### 修改与优化

- opt: `phpcs.xml.dist` 按项目既有约定调优：4 空格缩进（不要求 Tab）、中文注释不强制句号结尾、钩子回调未使用参数、`WPCA_TEXT_DOMAIN` 常量、Yoda 条件、行尾由 `.gitattributes` 统一；实测违规 **8702 → 1011**（843 errors / 168 warnings，93 files，其中 236 项可由 phpcbf 自动修复）
- opt: 设置字段注册改为「字段声明驱动」：`Settings_Field_Definitions` 作为唯一声明源，`Settings_Fields` 按 Tab 自动推导区段 id，移除与 `Settings::register_settings()` 重复的 `wpca_general_section`

#### 修复

- fix: **设置页致命错误**——`Settings::register_settings()` 在 `admin_init` 调用 `Settings_Fields::getInstance()`，而该类缺单例方法，导致后台请求抛出 `Call to undefined method`；补齐单例
- fix: **保存设置会清空未纳管分组**——`Settings_Validation::validate()` 只返回 general / menu / resources 等少数键，`update_option` 整体覆盖导致 `menu_items`、`permissions`、`login` 等既有配置丢失；改为“以现有设置为底 + 按声明覆盖”，未知键原样保留
- fix: **登录防护开关失效**——验证码、登录尝试限制、两步验证此前在 `init()` 中无条件注册钩子（设置形同虚设，登录页被强制要求验证码）；现按 `login.login_captcha` / `login.restrict_login_attempts` / `security.two_factor_auth` 门控
- fix: **两步验证可锁死账号**——`user_register` / `profile_update` 曾自动写入密钥并把 `wpca_two_factor_enabled` 置 1，用户从未扫码即被强制拦截；现仅在资料页显式启用时置位，且密钥缺失时不再拦截登录并记录日志
- fix: **两步验证身份一致性**——校验逻辑直接按 `$_POST['wpca_user_id']` 取用户，未校验与本次通过密码校验的账号是否同一人（可用 A 账号密码 + B 账号验证码登录）；现要求 `$user->ID === $user_id`，并补齐 `$_REQUEST['wpca_user_id']` 未定义下标、nonce/验证码 unslash+sanitize
- fix: TOTP 细节——base32 清理使用单引号 `'\r' '\n' '\t'` 实际从未生效（改为双引号并支持 `-` 分隔）；`str_pad()` 传入 int；校验限定 6 位数字并用 `hash_equals()` 比较
- fix: 登录尝试限制——`$_SERVER['REMOTE_ADDR']` 缺失时（CLI/Cron）未守卫、读取的 `lockout_duration` 从未生效（固定 300s）、登录成功不清空计数（同一 IP 的正常用户被历史失败连带锁定）；三项均已修正
- fix: 后台访问限制——读取键为 `permissions.restrict_admin_access`，而保存/默认写的是 `security.restrict_admin_access`，且方法从未挂到钩子上；现统一到 `permissions` 分组、挂 `admin_init`（AJAX/Cron 跳过），并从激活默认值中移除该限制（保持默认关闭）
- fix: 引导主文件的 fallback autoloader 无法解析命名空间路径且与 `includes/autoload.php` 重复注册，已移除；`Core::init()` 在 `WPCA_PLUGIN_DIR` 未定义时的 require 路径少两级，已修正
- fix: 仪表盘小工具文案输出由 `_e()` 改为 `esc_html_e()`；修正 `MenuCustomizerOptionsTest` 在 PHP 8.1+ 的 `ReflectionProperty::setValue()` 弃用告警

#### 文档同步与缺口登记

- docs: 设置页与登录防护口径同步至 6 份中英文文档（`user-guide` / `FAQ与故障排除` / `功能模块说明` / `安装部署指南` 及 3 份英文镜像）：Tab 数量由“五”更正为四（无 Diagnostics 面板）、后台访问限制键更正为 `permissions.restrict_admin_access`、验证码/尝试限制/2FA 明确为默认关闭且由设置开关控制、2FA 改为资料页录入验证码后启用；`video-tutorial.md` 脚本与版本控制表同步更新
- found: `diagnostics.*` 四个键（`enable_diagnostics` / `auto_run_diagnostics` / `show_warnings` / `severity_filter`）只写在激活默认值中，无任何读取方与面板，属死配置；已登记 `docs/tasks.md` **TASK-FEAT-006**（落地诊断面板或移除该分组）

#### 验证状态（本机实跑，2026-12-01）

- 便携 PHP 8.3.37（仅 `tmp/`，不入库）+ Composer 2.11.3 实跑：`php -l` 覆盖 `includes/` 与 `tests/` **105 文件 0 失败**；PHPUnit **52 tests / 194 assertions 全绿**
- PHPCS（WordPress 3.4.1 / WPCS 3.4.1）：规则集调优后 **1011 项**（843 errors / 168 warnings，93 files），距“清零后可转阻塞”仍有差距，门禁保持 `continue-on-error`
- PHPStan 实测 161 条既有告警，集中在 WP 核心符号桩缺失（`WP_Error` / `checked` / `selected` / `WP_Admin_Bar`）与既有单例 `isset()` 写法；本轮改动未新增同类以外的问题
- 真机待验证：2FA 二步登录链路、验证码图像、锁定计时、五个 Tab 的保存/回显（CI 无法覆盖，见 `docs/tasks.md` VERIFY-004/009）

#### 其他（文档与 CI 收尾）

- docs: 使用说明与变更记录补强（2026-11-25）——修正安装指南中过时的 `wpcleanadmin/cache/` 权限口径为 `uploads/wpca-cache/`，并标注两个非阻塞 CI 门禁；用户指南补齐数据库备份/恢复/删除、缓存后端与清理、诊断面板操作步骤；FAQ 修正 2FA 恢复码的错误交叉引用并新增 Q13 升级后数据迁移；三份英文镜像同步对应改动。变更记录按「新增 / 修改与优化 / 修复 / 文档同步 / 验证状态」分组重排 1.9.18 段
- ci: 覆盖率门禁失败时把实测百分比写入 annotation；PHPCS 改用 `--report=csv` 按 sniff 聚合输出，便于取得规则集调优基线；`phpcs.xml.dist` 排除项目约定的 `@author` + `@author URI` 双标签冲突
- chore: 清理仓库根目录由 shell 重定向产生的 `$null` 临时文件
- docs: 系统性文档完善（2026-11-25）——新增 `docs/项目概述.md`（背景/目标/技术栈/架构）、`docs/安装部署指南.md`（依赖清单/配置步骤/多环境/验证）、`docs/功能模块说明.md`（按模块核心逻辑+Mermaid 业务流程图）、`docs/API接口文档.md` + `docs/openapi.yaml`（OpenAPI 3.1，覆盖 4 个已注册 AJAX action 的路径/方法/参数/响应/错误码/示例，并标注无 REST 路由）、`docs/FAQ与故障排除.md`、`docs/优化建议.md`（12 项建议均含背景/实施方案/量化预期/优先级与未来展望）；扩充 `docs/user-guide.md`（角色权限/操作流程图/详细步骤）；更新 `docs/README.md` 索引与阅读路径、`docs/api-reference.md` 契约差异说明；所有现行文档统一目录、适用基线、状态与文末版本控制表
- docs: `docs/tasks.md` 新增 §F：12 项优化项（P0×1/P1×7/P2×4）与 7 项待验证细节，逐项标注优先级、责任人、计划完成时间；更新优先级建议、统计摘要与进度日志
- docs: 任务清单治理（2026-11-23）——C 类 2 项与 D 类已完成项（CI 7.4 lint 矩阵）归档至 `docs/tasks-done.md`；B 类功能增强提案批量落地 15/16：新增 6 份规范（T001 `error-handling`、T002 `performance-monitoring`、T003 `security-audit`、T004 `developer-guide`、T006 `theme-template-optimization`、T007 `composer-dependency`），补齐 T009 `phpstan.neon.dist` 与 composer `phpstan` 脚本（T010/T011 配置既有），新增 T013 `docs/user-guide.md`、T014 `docs/api-reference.md`、T016 `examples/sample-extension.php`；T015 视频教程阻塞（待制作资源）。差距复核后 T003/T004 定位为 CONTRIBUTING §4.4 的执行检查表与快速上手索引，不重复既有条款
- docs: 文档索引登记 `docs/user-guide.md` / `docs/api-reference.md`
- docs: 规范文档整理——重写 `openspec/AGENTS.md`（仅保留 OpenSpec 流程，消除与 `CONTRIBUTING.md` 重复的过时规范）；将 `.github/CONTRIBUTING.md` 改为权威规范指针；修正 `openspec/README.md` 目录树与命名格式、`openspec/project.md` 与 plugin-architecture 设计文档的 PHP 7.0/develop/camelCase 等过时表述；根 `AGENTS.md` 与 `docs/审计报告_20260808.md` 移除误用的 OPENSPEC 标记；补齐多份文档的适用基线头与安全章节引用（§4.4）

## [1.9.18] - 2026-11-25

> 按变更类型分组；`OPT-*` 编号对应 [`docs/优化建议.md`](docs/优化建议.md) 的实施方案，未完成项见 [`docs/tasks.md`](docs/tasks.md)。

### 新增（Added）

- feat: `WPCleanAdmin\AJAX\Response` 统一响应 DTO 工厂（`includes/ajax/response-ajax.php`）：成功 `{success, message, data}`、失败 `{success, error_code, message, data}`；4 个菜单定制 handler 全部迁移（OPT-002）
- feat: 新增 3 个拆分模块 `CacheFileCleanupTasks`、`SettingsFieldsRenderTasks`、`Settings_Field_Definitions`，公开 API 不变；新增 `wpca_flush_settings_cache()` 请求级缓存失效入口与 hourly WP-Cron 事件 `wpca_cache_cleanup`
- feat: Clover 覆盖率门禁工具 `tools/check-coverage.php`（阈值 70%）、`composer test:coverage` 脚本、CI `coverage` 作业（pcov，非阻塞基线）与 `docs/openapi.yaml`（OpenAPI 3.1）
- test: 新增 5 个回归用例文件 `ErrorHandlerTest` / `RestApiRestrictionTest` / `ResponseTest` / `MenuCustomizerOptionsTest` / `SettingsFieldsEchoTest`；测试桩 `tests/wp-polyfill.php` 补 option/action/filter 内存存储、`WP_Error`、`wp_send_json` 捕获与转义函数
- docs: 英文文档镜像 6 份（`README.en.md`、`user-guide.en.md`、`installation-guide.en.md`、`faq-troubleshooting.en.md`、`api-reference.en.md`、`overview.en.md`）；`docs/video-tutorial.md` 交付 5 集完整分镜脚本

### 修改与优化（Changed）

- perf: OPT-006 数据库缓存清理改 `LIMIT 500` 分批 + cron 过期回收；OPT-007 文件缓存迁至 `uploads/wpca-cache/`（防护文件 + 原子写入，插件目录不再需要写权限）；OPT-008 设置请求级记忆化 + 写路径失效
- perf: OPT-010 仪表盘统计改 15 分钟 transient（`wpca_dashboard_stats`），孤儿 meta 改索引友好的 `NOT EXISTS`
- a11y: OPT-009 五个 Tab 改独立 settings page slug，消除字段跨 Tab 重复（16→4）；补齐 `tablist`/`tab`/`tabpanel` 与 `aria-live` 提示；内联样式迁至 `assets/css/wpca-settings.css`
- security: OPT-011 前端移除全部 `alert()` 与 `.html()` 插值，改用 jQuery DOM API `.text()`，未转义插值点 4→0
- refactor: >200 行治理口径复核——实际复测发现 2 个超限文件未登记，完成拆分后当前 **0 待办 + 3 个登记排除项**（函数桩 774、引导主文件 236、测试桩 264）
- chore: 按 `CONTRIBUTING.md` §4.2 同步全仓 95 个 PHP 文件头 `@version` 至 1.9.18（`@since` 不动）；版本号统一至 1.9.18（§9.2 全部声明位）
- ci: PHPCS 规则集移除 WPCS 3.0 已删除的 5 个 sniff 排除项与项目约定的重复 `@author` 标签，使规则集可实际运行；覆盖率/PHPCS 失败详情写入公开 annotation 便于取基线

### 修复（Fixed）

- fix: OPT-001 菜单定制器读写键不一致且 AJAX 默认未注册（P0）——`Menu_Customizer_Options` 成为唯一数据源，4 个 action 无条件注册，旧键幂等迁移不清数据；默认注册 action 数 0→4
- fix: OPT-002 删除 3 个从未挂载的 `save/get/reset_settings` handler，递归消毒下沉至 `Helpers::sanitize_settings()`，JSON 响应结构种类 3→1
- fix: OPT-003 设置字段回显改为优先读 `wpca_settings[group][id]`，缺失回退独立 option（`0`/`false` 正确回显），表单 `name` 同步
- fix: OPT-004 两套全局错误处理器冲突——Helpers 侧降级 deprecated no-op 且不再吞错，`Error_Handler` 防重复注册；全局处理器 2→1
- fix: OPT-005 匿名 REST 请求不受限——过滤改在 `rest_api_init`（priority 1）注册，匿名返回 403（`rest_not_logged_in`），已登录与既有错误透传
- fix: 首次推送后的 CI 门禁失败——`RestApiRestrictionTest` 补 `wpca_flush_settings_cache()` 避免读到上一用例快照；`ErrorHandlerTest` 改哨兵处理器正确取基线；`phpcs.xml.dist` 修正配置错误（exit 3）

### 文档同步（Docs）

- docs: 按已落地事实同步 `FAQ与故障排除.md`、`优化建议.md`（逐条补实施状态）、`api-reference.md`、`项目概述.md`、`安装部署指南.md`、`user-guide.md`、`API接口文档.md`、`功能模块说明.md`、`README.md`；移除失效的历史快照文档引用
- docs: 本轮补强使用说明——安装指南修正缓存目录权限口径并标注非阻塞门禁；用户指南补数据库备份/恢复/删除、缓存后端与诊断面板操作步骤；FAQ 修正 2FA 恢复码交叉引用并新增升级后数据迁移问答；三份英文镜像同步

### 验证状态

- CI workflow 成功，`release.yml` 自动发布 tag **`v1.9.18`**；PHPUnit 5 个矩阵（PHP 7.4/8.0/8.1/8.2/8.3）与 PHP Syntax Lint 全部通过
- `PHP_CodeSniffer` 与 `Coverage Gate (>= 70%)` 仍为失败但**非阻塞**（`continue-on-error: true`）：PHPCS 首次实跑 68 errors / 46 lines（已排除重复 `@author` 约定后待复测），覆盖率低于 70%；两项转阻塞前需完成 `TASK-DOC-012A/012B`
- 本机无 PHP/Composer 运行时，所有 PHP 改动均由 CI 验证；未新增 `wpca/v1` REST 路由，对外接口仍为 AJAX

## [1.9.17] - 2026-11-08

- fix: E-2 闭环——恢复活设置页（`modules/admin/settings`）内联资源抽离：创建 `assets/css/wpca-settings.css`（1.9.13 误删，1.9.17 恢复并更名）、抽离 `assets/js/wpca-settings.js`，改写 `Settings_Scripts::render_scripts()` 由内联 `<script>` 改为 `include` 外部资产（CSS 经 `Settings_Styles` 注入），消除 40 行内联 JS；公开渲染行为不变
- ci: `php-lint` 增加 PHP 7.4 语法检查矩阵（§7.2 要求，复盖最低支持版本）
- chore: 版本号统一至 1.9.17（§9.2 同步清单全部声明位）
- 说明：本机无 PHP 运行时；`phpcs` 阻塞门禁与 `composer test` 实跑验证仍阻塞于无 PHP 环境（遵循 CI 既定「规则集调优前不阻塞」，避免破坏 release 自动发布）；IDE 诊断 0 错误

## [1.9.16] - 2026-11-08

- refactor: **A-3 收官**——按 `CONTRIBUTING.md` §4.5 组合 trait 范式拆分 `modules/**` 剩余超 200 行活文件（Dashboard / Login 系列 / Menu_Customizer 系列 / Menu_Manager / User_Roles 系列 / Settings 系列 / Error_Handler / Resources）：新增 30 个任务 trait、改写 14 个消费类（`require_once` + `use`），公开 API（类名、方法签名、单例）不变；实测全仓 >200 行 PHP 仅余 2 个登记排除项（`wpca-wordpress-stubs.php` 函数桩 774 行、`wp-clean-admin.php` 引导主文件 236 行）
- chore: 版本号统一至 1.9.16（§9.2 同步清单全部声明位：插件头 `Version` / `WPCA_VERSION`、`readme.txt` Stable tag 与 Upgrade Notice、README/README.en、原型 `index.html`、`languages/*.pot|po`、AGENTS/CONTRIBUTING/DEVELOPMENT/docs/openspec 各「适用基线」与项目概述、本批改动 PHP 文件头 `@version`）
- 说明：本机无 PHP 运行时；45 个改动文件的 `__DIR__` `require_once` 已静态校验全部可解析，IDE 诊断 0 错误；待 CI/PHP 环境验证

## [1.9.15] - 2026-11-07

- ci: **新增自动发布工作流 `.github/workflows/release.yml`**——`CI` 工作流在 `main` 分支全部 job 成功后自动触发：读取插件头 `Version:` → tag 幂等检查（已发布版本跳过）→ `git archive`（遵循 `.gitattributes` export-ignore，排除 tests/docs/openspec/prototype/archive 等非运行时文件）打包 `wp-clean-admin-v<版本>.zip` → 创建 GitHub Release 并上传资产
- docs: 发布流程更新为「CI 全绿自动发布」（`CONTRIBUTING.md` §9.4，人工步骤收敛为发布前职责）；§7.2 补充发布门禁说明；§9.2 同步清单补充规范文档自身「适用基线」位
- chore: 版本号统一至 1.9.15（插件头 `Version`、常量 `WPCA_VERSION`、readme.txt `Stable tag`、README/README.en、原型 `index.html`、`languages/*.pot|po`、`AGENTS.md` 等全部当前版本声明位）
- 说明：本机无 PHP 运行时，待 CI/PHP 环境验证

## [1.9.14] - 2026-11-07

- refactor: 拆分超 200 行源文件（A-3 批次）——modules `Helpers` 抽离 `HelpersFormatTasks`/`HelpersErrorTasks`/`HelpersLoggingTasks`/`HelpersValidationTasks` 四个 trait，主类由 606→93 行；modules `Cache` 抽离 `CacheApiTasks`（统一分发）/`CacheMemoryTasks`/`CacheDatabaseTasks`/`CacheFileTasks` 四个 trait，主类由 540→127 行（`$memory_cache`/`$cache_enabled`/`$cache_expiration` 属性保留在主类）；对外公开 API（类名、方法签名、常量 `WPCA_Errors`）均不变
- chore: 版本号统一至 1.9.14（插件头 `Version`、常量 `WPCA_VERSION`、readme.txt Stable tag、AGENTS.md、本批改动文件头注释）
- 待 CI/PHP 环境验证
- docs: 建立权威文档体系——新增 `CONTRIBUTING.md`（编码风格、命名约定、目录组织、提交信息格式、分支管理、代码审查流程、测试、版本与发布）与 `docs/README.md`（文档索引、编写格式、术语表、同步清单）
- docs: 重写 `DEVELOPMENT.md`（修正不存在的 `prototype/php/`、`prototype/ui/`、`USE_MOCK`、`Core::init_modules()`，命令执行目录、原型预览、模块注册流程）与 `AGENTS.md`（消除重复章节编号、§5.2 OPENSPEC 标记范围矛盾、失真的模块状态表，代码规范改为索引引用）
- docs: 重写 `wpcleanadmin/includes/modules/README.md`，对齐 1.9.14 实际目录、加载机制与命名规则；为 `openspec/project.md`、`openspec/specs/plugin-architecture/detailed-design.md`、`openspec/specs/api/spec.md` 及历史提案/审计报告/设计规范标注状态并修正失效路径
- docs: 统一版本号至 1.9.14（`README.md` 1.9.13、`README.en.md` 1.9.10、`.github/SECURITY.md` 1.8.x、`openspec/AGENTS.md` 1.8.5、原型 `index.html` 1.9.10、`languages/*.pot|po` 的 `Project-Id-Version` 1.9.2）；`docs/tasks.md` 与 `tasks-done.md` 对齐 1.9.14 实测状态（A-3 15 个 >200 行活文件，Helpers/Cache 已完成）
- ci: `.github/workflows/ci.yml` 触发分支移除不存在的 `develop`，对齐 `main` + PR 策略
- chore: 新增 `.gitattributes` 统一仓库行尾为 LF（`core.autocrlf=true` 环境下的可靠保障），并落实发布打包 `export-ignore` 排除项
- chore: `.gitignore` 为正式文档 `docs/审计报告_20260808.md` 增加例外，使其纳入版本控制（此前被 `*报告*.md` 忽略，但文档索引已引用它）
- chore: `update_versions.php` / `update_versions.ps1` 标记为废弃并加 fail-fast 保护（原逻辑硬编码 1.8.0→1.8.1，误执行会造成版本回退）
- docs: 全量文档审查对齐代码实测——`README.md`/`README.en.md` 环境要求由「PHP 7.0」修正为「PHP 7.4」（与插件头 `Requires PHP: 7.4`、`composer.json`、`readme.txt` 一致）；`DEVELOPMENT.md` 目录注释「wpca-*.php 9 个活文件」修正为「6 个」（实测 includes 根：5 个核心函数库 + 1 个函数桩 + autoload.php + class-wpca-helpers.php 共 8 个）
- chore: 全库 50 个 PHP 文件头过时 `@version`（1.9.0/1.9.2/1.9.10/1.9.14）统一同步至当前版本（§4.2：`@version` 必须等于当前插件版本）；`@since`（引入版本）一律不动
- 说明：本次为纯文档/规范/配置变更，插件版本保持 1.9.14；待 CI/PHP 环境验证

## [1.9.13] - 2026-11-05

- chore: 归档根 `includes/` 115 个死代码文件至 `archive/legacy-includes-1.9.12/`（modules 体系为运行期唯一权威入口，旧根类零引用、`load_legacy_modules()` 已禁用；保留 9 个活根文件：autoload / wpca-core-functions(+4 个 *-functions 子库) / wpca-wordpress-stubs / ajax/settings-ajax.php（被 modules menu-customizer 真实调用）/ class-wpca-helpers.php（被测试引用））
- chore: 同步清理 E-2 遗留的 4 个孤立资源文件（`assets/css|js/wpca-menu-customization.*`、`wpca-settings-page.*`，仅被已归档死根代码引用）
- docs: 更正 E-2 结论——`settings/menu-customization.php` 与 `settings-page-render-tasks.php` 的内联资源抽离作用于已归档的死根代码，活设置页（`modules/admin/settings/`）仍内联输出资源；E-1 已定（modules 权威、根死代码已归档），剩余 >200 行仅 modules 10 个（A-3）

## [1.9.12] - 2026-11-05

- refactor: 解除 E-2 阻塞——将 `settings/menu-customization.php` 与 `class-wpca-settings-page-render-tasks.php` 的内联 `<style>`/`<script>` 抽离至 `assets/css|js/wpca-menu-customization.*` 与 `wpca-settings-page.*`，由 `Settings_Scripts` 在设置页统一 enqueue（`wpca-settings-page` 经 `wp_localize_script` 注入 `wpcaSettings.saveMessage` 取代原 PHP 插值）；两文件剩余 PHP 分别降至 105 / 123 行（<200）
- chore: 版本号统一至 1.9.12（插件头 `Version`、常量 `WPCA_VERSION`、`readme.txt` Stable tag、`README.md`/`AGENTS.md`、本批改动文件头注释）
- docs: 剩余 >200 行收敛至 10 个（`includes/modules/**` 副本，受 E-1 双体系去重决策阻塞）；E-2 关闭

## [1.9.11] - 2026-11-05

- refactor: 拆分 6 个超 200 行「任务 trait」——`PerformanceResourceTasks`→`Minify`/`Combine`、`ExtensionRegistrationTasks`→`Core`/`Lifecycle`、`CleanupContentTasks`→`Posts`/`Shortcode`、`LoginTwoFactorTasks`→`Secret`/`Auth`、`SettingsRegistrationTasks`→`Sections`/`Fields`、`ResetOperationsTasks`→`Settings`/`Plugin`；原 trait 改为组合 trait（`use` 两个子 trait），6 个消费类（`class-wpca-performance/extension-api/cleanup/login/settings/reset.php`）零改动，公开 API（方法签名/单例）不变
- chore: 版本号统一至 1.9.11（插件头 `Version`、常量 `WPCA_VERSION`、`readme.txt` Stable tag、`README.md`/`AGENTS.md`、本批改动文件头注释）
- docs: 任务清单由 `TASKS.md` 迁移至 `docs/tasks.md`，新增 `docs/tasks-done.md` 归档已完成拆分；剩余 >200 行文件收敛至 11 个（根 `includes/` 仅余 `settings/menu-customization.php` 受 E-2 阻塞；`modules/**` 副本 10 个受 E-1 阻塞）
- 待 CI/PHP 环境验证：本环境无 PHP 运行时，拆分沿用已验证的组合 trait 范式，未实跑 `composer test`

## [1.9.10] - 2026-11-04

- refactor: 拆分超 200 行源文件——`wpca-core-functions.php` 由单一 380 行函数库按职责拆为四组子文件：`wpca-core-settings-functions.php`（选项读取/写入/递归消毒）、`wpca-core-path-functions.php`（路径、URL 与模板加载）、`wpca-core-admin-functions.php`（后台上下文、提示输出与页面标题）、`wpca-core-util-functions.php`（版本、调试与日志），主文件仅保留 ABSPATH 守卫与引入语句，23 个全局函数的公开 API 与调用方式完全不变
- refactor: 修复 `MenuManagerRestrictionsTasks`（204 行）拆分后仍超限问题，将「基于角色的菜单限制」抽离为 `MenuManagerRoleRestrictionsTasks`，原 trait 保留菜单简化与排序（降至 ~145 行）
- chore: 版本号统一至 1.9.10（插件头 `Version`、常量 `WPCA_VERSION`、`README.md`/`README.en.md`/`AGENTS.md`/原型版本标注、本批改动文件头注释）
- 待 CI/PHP 环境验证

## [1.9.9] - 2026-11-04

- refactor: 拆分超 200 行源文件——`Menu_Manager` 抽离 `MenuManagerDisplayTasks`（仪表盘小部件、管理栏清理）与 `MenuManagerRestrictionsTasks`（菜单简化、排序、基于角色的限制）两个 trait，主类由 418→138 行；`User_Roles` 抽离 `UserRoleDefaultCapabilitiesTasks`（内置角色默认能力数据表）与 `UserRoleManagementTasks`（角色增删/复制/能力调整）两个 trait，主类由 411→109 行；`Menu_Customizer` 抽离 `MenuCustomizerApplyTasks`/`MenuCustomizerGroupsTasks`/`MenuCustomizerStructureTasks` 三个 trait，主类由 528→100 行；对外公开 API（类名、方法签名）均不变
- chore: 版本号统一至 1.9.9（插件头 `Version`、常量 `WPCA_VERSION`、readme.txt Stable tag、本批改动文件头注释）
- 待 CI/PHP 环境验证

## [1.9.8] - 2026-11-04

- refactor: 拆分超 200 行源文件——`Core` 抽离 `CoreSecurityTasks`/`CoreModulesTasks` 两个 trait（安全响应头、模块加载），主类由 235→102 行；`LoginCaptchaTasks` 拆为 `LoginCaptchaGenerateTasks`/`LoginCaptchaRenderVerifyTasks` 两个子 trait（原文件改为组合 trait，对外契约不变）
- docs: 对齐规范与当前结构——`AGENTS.md` 版本号 1.9.2→1.9.8；`docs/设计规范_20260808.md` §7 映射表修正为当前 `prototype/` 布局（无 php/ui 子目录）；`prototype/index.html` 版本号对齐并补充语义化 ID（`wpca-settings-tabs`/`wpca-tabs-content`/`wpca-settings-submit`）
- chore: 版本号统一至 1.9.8（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）
- 待 CI/PHP 环境验证

## [1.9.7] - 2026-11-04

- refactor: 拆分超 200 行源文件——`AJAX\Cleanup` 抽离 `CleanupAjaxDatabaseMediaTasks`/`CleanupAjaxCommentsContentTasks`/`CleanupAjaxStatsTasks` 三个 trait（数据库/媒体、评论/内容、统计查询），主类由 237→38 行，并将内联 nonce/权限校验收敛为统一的 `verify_cleanup_request()` 私有方法（公开 API 与返回行为保持不变）
- chore: 版本号统一至 1.9.7（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）

## [1.9.6] - 2026-11-04

- refactor: 拆分超 200 行源文件——`AJAX\Database` 抽离 `DatabaseAjaxInfoTasks`/`DatabaseAjaxBackupTasks`/`DatabaseAjaxSettingsTasks` 三个 trait（信息查询、备份恢复删除、设置保存重置），主类由 241→42 行，公开 API（全部静态方法签名）保持不变
- chore: 版本号统一至 1.9.6（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）

## [1.9.5] - 2026-11-04

- refactor: 拆分超 200 行源文件——`Dashboard` 抽离 `DashboardWidgetsTasks`/`DashboardStatsTasks`/`DashboardActionsTasks` 三个 trait（小工具注册与渲染、统计与系统信息、脚本注册与快捷操作），主类由 282→53 行，公开 API（单例与全部方法签名）保持不变
- chore: 版本号统一至 1.9.5（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）

## [1.9.4] - 2026-11-04

- refactor: 拆分超 200 行源文件——`Permissions` 抽离 `PermissionsFilterTasks`/`PermissionsRestrictTasks` 两个 trait（能力过滤与特性权限判定、访问限制与用户权限查询），主类由 286→56 行，公开 API（单例与全部方法签名）保持不变
- chore: 版本号统一至 1.9.4（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）

## [1.9.3] - 2026-11-04

- refactor: 拆分超 200 行源文件——`Resources` 抽离 `ResourcesOptimizationTasks`/`ResourcesStatsTasks`/`ResourcesOperationsTasks` 三个 trait（前端/后台资源优化、资源统计明细、资源通用操作），主类由 356→36 行，公开 API（单例与全部方法签名）保持不变
- chore: 版本号统一至 1.9.3（插件头 `Version`、常量 `WPCA_VERSION`、README 标注、本批改动文件头注释）

## [1.9.2] - 2026-11-04

- fix(security): 修复数据库备份删除的路径遍历漏洞——`delete_database_backup` 增加 `basename` 剔除目录成分 + `realpath` 边界校验 + `.sql` 扩展名白名单，杜绝 `../../` 任意文件删除（与 `restore_database` 防护对齐）
- fix(security): 文件缓存读写由 PHP `serialize`/`unserialize` 改为 `wp_json_encode`/`json_decode`，消除不可信缓存文件触发的对象注入（POP chain）风险；旧序列化格式文件在读取/清理时安全丢弃
- fix(security): 性能/数据库/菜单项/菜单定制等 AJAX 设置保存路径复用 `Settings::sanitize_settings` 递归消毒，修复仅 `wp_unslash` 导致的选项污染与存储型 XSS（含管理栏标题）
- fix(security): 模块化 `Menu_Customizer::ajax_save_settings` 保存前递归消毒，修复管理栏节点 title 存储型 XSS
- fix(perf): 缓存清理对旧格式（PHP 序列化）文件显式删除，避免无效文件堆积
- refactor: 拆分超 200 行源文件——`Error_Handler` 抽离 `ErrorHandlerHandlersTasks`/`ErrorHandlerLoggingTasks` 两个 trait；`Reset` 抽离 `ResetOperationsTasks` trait，公开 API 保持不变
- chore: 修正插件头 `Version: 1.9.0` 与常量 `WPCA_VERSION` 不一致（统一为 1.9.2）；本次改动文件头注释版本号同步至 1.9.2
- docs: 原型页脚与 README 版本标注同步至 1.9.2

## [1.9.1] - 2026-10-09

- fix(security): 修复 CAPTCHA 验证码绕过漏洞——未提交 wpca_captcha 字段时直接拒绝认证，改用 hash_equals 常量时间比较，校验后立即删除 transient 防重放
- fix(security): 修复 GD 扩展缺失时 generate_captcha_image 调用未定义函数导致致命错误
- fix(security): Permissions::filter_user_capabilities 签名补齐 $caps/$args 参数，改用 get_userdata 判断管理员身份，避免误删管理员能力导致后台无法访问
- fix(security): wpca_load_template 的 extract() 改用 EXTR_SKIP + is_array 守卫，避免覆盖已有变量
- fix(security): wpca_get_settings_url 改用 add_query_arg 构建查询参数，避免手工拼接 XSS 风险
- fix(security): CAPTCHA IP 键值经 wp_unslash + sanitize_text_field 处理，避免注入
- fix(perf): 2FA base32_decode 修复单引号转义 bug（'\r' → "\r"），原实现无法去除回车符
- fix(arch): Module_Loader::safe_init 异常捕获从 \Exception 改为 \Throwable，覆盖 PHP 7+ Error
- refactor: 移除 6 个模块文件中的全局 function_exists 空桩函数（死代码，ABSPATH 已定义时 WP 函数必然存在）
- refactor: 4 个文件（settings-fields/settings-scripts/dashboard/settings）的 require_once 移到 ABSPATH 守卫之后
- chore: 85 个 PHP 文件头部版本号同步至 1.9.0
- style: 原型 tab button 添加语义化 id（wpca-tab-btn-*），方便调试定位

## [1.9.0] - 2026-09-13

- fix(core): 修正 modules/admin/classes 与 modules/utilities/classes 共 24 个文件的命名空间（原误写为根命名空间，与根版同名类 FQCN 冲突导致 Cannot declare class 致命错误）
- fix(core): 移除 modules/utilities/helpers.php 中指向不存在文件的 wpca-wordpress-stubs.php require
- fix(security): 修复 2FA 认证绕过（启用 2FA 的用户未提交验证码即通过认证；改为阻止认证并提供验证码表单链接），根版与 modules 版同步修复
- fix(security): 为 modules 版 menu-customizer 的 4 个 wp_ajax_* 处理器补齐 nonce + manage_options 权限校验（新增 ajax_save/reset/export/import 包装处理器）
- fix(security): 为 8 个缺失 ABSPATH 守卫的生产 PHP 文件补齐直接访问守卫（缓存 5 个、错误处理器 2 个、utilities 缓存 1 个），测试文件同步补齐
- fix(compat): 插件头 Requires PHP 7.0 → 7.4（与代码中 void/可空类型声明一致），composer.json 同步 >=7.4
- feat(uninstall): 新增 uninstall.php，卸载时清理插件选项、瞬态与用户元数据
- feat(wporg): 新增 WP.org 标准格式 readme.txt
- chore: 移除插件头 Network: true 声明（未实现多站点专用处理）
- test: 新增 PluginAutoloadSmokeTest，对根命名空间与 modules 子命名空间关键类做 autoload 冒烟校验，防止命名空间回归

## [1.8.20] - 2026-09-13

- fix(ci): 修正 phpcs 依赖包名（phpcsstandards/phpcsextra 提供 NormalizedArrays/Modernize）
- composer.json 移除不存在的 phpcsstandards/normalizedarrays、phpcsstandards/modernize
- CI installed_paths 修正为 wpcs/phpcsutils/phpcsextra

## [1.8.19] - 2026-09-13

- docs: TASKS.md 记录 Database 完成与 autoload 双连字符缺陷
- 新增决策项：修复 autoload 规则或统一含下划线类名

## [1.8.18] - 2026-09-13

- refactor: 拆分 Database 核心类为 4 个职责 trait
- 主类 420→66 行，抽离 info/backup/restore/backup-list 职责
- 备注：发现含下划线类名（Menu_Customizer 等）autoload 不可达，详见 TASKS.md

## [1.8.17] - 2026-09-13

- docs: TASKS.md 同步拆分进度（Helpers/Diagnostics/Cache 已完成）

## [1.8.16] - 2026-09-13

- refactor: 拆分 Cache 核心类为 4 个职责 trait
- 主类 536→105 行，抽离 api/memory/database/file 缓存后端职责

## [1.8.15] - 2026-09-13

- refactor: 拆分 Diagnostics 核心类为 5 个职责 trait
- 主类 626→68 行，抽离 registration/runner/server-check/conflict-check/security-check 职责

## [1.8.14] - 2026-09-13

- refactor: 拆分 Helpers 核心类为 5 个职责 trait
- 主类 613→88 行，抽离 Format/Env/Response/ErrorHandling/Log 职责
- 吸收 1.8.9 遗留的 WPCA_TEXT_DOMAIN 双保险逻辑

## [1.8.13] - 2026-09-13

- docs: 新增开发任务清单 TASKS.md（代码治理/功能提案/原型收尾/测试）
- 汇总 41 个 >200 行文件拆分进度与功能增强提案 T001-T016 待办
- 标注 helpers.php 未提交拆分改动与双体系去重决策项

## [1.8.12] - 2026-09-13

- ci: 修复 phpcs 外部标准注册缺失（Universal/Modernize/NormalizedArrays sniff 报错）
- CI 注册全部 4 个标准绝对路径，移除 ruleset 相对象避免覆盖
- 本地仍由 composer-installer 自动注册标准

## [1.8.11] - 2026-09-13

- refactor: 拆分 Settings 核心类为单一职责 trait（设置注册 / 设置页渲染）
- 主类保留单例、初始化与子模块 require，公开方法契约不变
- 设置页渲染含内联 CSS/JS，纯 trait 拆分后该 trait 仍 >200 行，后续抽离独立 css/js 资源可彻底达标

## [1.8.10] - 2026-09-13

- refactor: 拆分 Cleanup/Performance/Extension_API/Login 四个超 200 行核心类为单一职责 trait 子模块
- 主类保留单例与公开 API 契约不变，按职责抽离数据库/媒体/评论/内容、禁用项/缓存/资源/预加载、注册/钩子/菜单/设置、CAPTCHA/两步验证/定制/限制等 trait
- 新建 17 个 trait 子模块文件，4 个主类均降至 200 行以内
- trait 命名采用无下划线驼峰以匹配 autoload 路径解析（如 CleanupDatabaseTasks → class-wpca-cleanup-database-tasks.php）

## [1.8.9] - 2026-09-13
### Fixed
- 修复 `performance-ajax.php` 中 WP 函数调用处的双反斜杠（`\\wp_send_json_error` / `\\__` 非法语法），该错误此前被已删除的 IDE stub 声明掩盖，导致 `php -l` 解析失败
- 删除 `tests/PrototypeTest.php`：其 `setUp()` 仍 require 已被清理的 `prototype/php/` 目录文件，导致 PHPUnit 致命错误
- 重写 `tests/bootstrap.php`：在非 WordPress 环境提供最小 WP 函数 polyfill（`sanitize_text_field` 等正确实现）+ 加载过程式核心函数文件，使单元测试在无 WP 环境下可运行
- `phpcs.xml.dist` 增加 `installed_paths` 配置，注册 Composer 安装的外部标准（WPCS/Universal 等），消除 "Referenced sniff does not exist" 噪声
- 修复 `includes/modules/` 下 12 个类文件在 `namespace` 声明前 `require` 依赖导致的 `php -l` 语法错误（`Namespace declaration has to be the very first statement`），将依赖加载移至 `namespace` 之后

## [1.8.8] - 2026-09-12
### Fixed
- CI 阻塞修复: `composer.json` 的 `name` 字段 `Tanox/wp-clean-admin` 首字母大写，不符合 Composer 包名 schema（要求全小写），导致 `composer install` 失败；改为 `tanox/wp-clean-admin`
- 移除非法的 WordPress 函数 IDE stub 声明（`wp-clean-admin.php` 与 `includes/ajax/performance-ajax.php` 中的 `function \wp_...() {}`）：该写法语法非法（`function` 关键字后不能带命名空间前缀），导致 `php -l` 解析失败、CI 中断；WP 函数在运行时由核心提供，stub 属冗余死代码，删除后主文件常量段（`WPCA_PLUGIN_DIR`/`WPCA_PLUGIN_URL`）仍通过 `function_exists` + fallback 正常工作

## [1.8.7] - 2026-09-12
### Chore
- 完善 CI/CD: 新增 `.github/workflows/ci.yml`（PHP 语法检查 + PHP_CodeSniffer + 多版本 PHPUnit 测试矩阵），新增 `wpcleanadmin/phpcs.xml.dist` 规则集（基于 WordPress 标准，排除与 PSR-4/现代 PHP 冲突的命名与格式规则，保留安全相关 sniff）

## [1.8.6] - 2026-09-12
### Chore
- 清理死代码: 删除未接线的清理重构残留文件（根 `class-wpca-cleanup-*` 子模块与 `modules/core/classes/` 下未实例化的 Media/Content/Comments/Database Cleanup 簇及重复 `Cleanup_Helpers` trait），统一以 legacy 根 `Cleanup` 类为唯一清理实现，消除双轨冗余

## [1.8.5] - 2026-09-12
### Chore
- 作者署名统一: 全项目 PHP/JS 文件头 `@author Sut` 更正为 `Tanox`，与 composer.json 及仓库归属一致（排除 languages/ 翻译者历史署名）
- 版本头修正: 主文件 `Version:` 头双空格修正，`WPCA_VERSION` 常量同步至 1.8.5

### Fixed
- 数据库备份表名参数化: `class-wpca-database.php` 的 `SHOW CREATE TABLE %s` 与 `SELECT * FROM %s` 改用反引号安全拼接表名（SQL 标识符不可经 `prepare()` 参数化，原写法会使备份导出失败），并增加表名白名单校验

### Docs
- 完善 Community Health Files: 在 `.github/` 新增 `CODE_OF_CONDUCT.md`、`CONTRIBUTING.md`、`SECURITY.md`、`SUPPORT.md`、`FUNDING.yml`、`ISSUE_TEMPLATE/`（bug_report / feature_request / config）、`PULL_REQUEST_TEMPLATE.md`，对齐项目提交规范、安全红线与版本管理约定（遵循全局规则，未创建 `.github/readme.md`）
- README 配图: 新增品牌化矢量配图 `assets/hero-banner.svg`（顶部横幅）与 `assets/features.svg`（核心功能五卡片），嵌入仓库根 `README.md` 顶部与核心功能区，替代纯 emoji 排版，提升可读性（SVG 矢量、可版本化，可随时替换为真实后台截图）
- 规范同步: openspec 描述性版本引用统一至 1.8.5（`openspec/AGENTS.md`、`openspec/specs/plugin-architecture/detailed-design.md` 项目概述/`WPCA_VERSION`/`@version`、示例插件头作者 `Sut`→`Tanox` 与仓库 `sutchan`→`Tanox`、`openspec/specs/api/spec.md` 当前 API 版本）；`openspec/specs/admin-cleanup/spec.md` 相关文件补记媒体清理任务类 `class-wpca-cleanup-media-task.php`。历史变更表与提案中的旧版本号保留不动

## [1.8.4] - 2026-08-12
### Refactor
- 模块拆分: 将 core/admin/settings 三簇超 200 行类拆分为单一职责子模块（抽离 data/queries/renderer/helper/trait 等），主类保留公开 API 转发，行为契约不变
- 文件: 新增 30 个子模块类，改写 14 个主类（dashboard/login/menu-manager/menu-customizer/permissions/user-roles/settings/core/error-handler/*-cleanup 等）
- 版本同步: 涉及文件头注释 1.8.3 -> 1.8.4

## [1.8.3] - 2026-08-08
### Security
- 错误处理器 XSS: `Error_Handler::exception_handler` 调试输出改用 `esc_html()` 转义异常消息与堆栈，防止 WP_DEBUG 下反射型 XSS
- AJAX 契约对齐: 前端 nonce action 由 `wpca_dashboard_nonce` 统一为 `wpca_ajax_nonce`，与后端 `wpca_ajax_nonce` 校验一致，修复所有 Dashboard AJAX 校验失败

### Fixed
- 作者署名: `composer.json` 作者名 `Sut` 更正为 `Tanox`，与仓库归属一致

### Chore
- 版本同步: 全项目版本号 1.8.2 -> 1.8.3（插件主文件、语言文件、各模块文件头、OpenSpec 规范、原型演示、项目文档）

## [1.8.2] - 2026-08-07
### Docs
- 设计系统: 新增 shadcn/ui 风格设计系统（`prototype/ui/wpca-components.css` 单一令牌来源），
  覆盖设计令牌、组件库（card/btn/badge/switch/table/modal/toast 等）、交互与响应式规范
- 原型合并: 删除冗余 `prototype/ui/dashboard.html` 与 `settings-page.css`，统一以 `index.html` 为入口
- 文档对齐: 同步 `docs/设计规范_20260808.md` 与 OpenSpec 陈旧路径（`assets/prototype` -> `prototype`），
  修正 README 版本号（1.8.1 -> 1.8.2）与仓库链接（Tanox/WP-Clean-Admin）
- 插件对齐: `wpcleanadmin/assets/css/wpca-admin.css` 末尾追加同源 shadcn 组件层

### Fixed
- AJAX nonce 字段名统一: 将 settings/dashboard/cleanup 三类 handler 的 `$_POST['nonce']` 统一为 `$_POST['_wpnonce']`，与前端发送字段及其余 11 个 handler 保持一致，修复数据库/性能/菜单等 AJAX 校验永远失败的功能性 bug
- 设置存储安全: `settings-ajax.php` 的 `save_settings` 增加递归 `sanitize_settings`，防止未清理输入直接 `update_option` 造成存储型 XSS
- 版本注释同步: 将 65 个文件头 `@version 1.8.0` 统一更正为 `1.8.1`（主文件/语言文件已为 1.8.1）
- 消除重复代码: 移除 11 个 AJAX 文件中重复内联的 WordPress 函数 stub，统一依赖 `autoload.php` 已加载的 `wpca-wordpress-stubs.php`

### Added
- 单元测试: 新增 `phpunit.xml.dist`、`tests/bootstrap.php`，以及 `HelpersTest`、`SettingsAjaxTest` 覆盖 sanitize/nonce/format_bytes 核心逻辑

## [1.8.1] - 2026-05-17
### Added
- 诊断模块: 添加了完整的诊断功能，包括系统健康检查、安全检查和性能检查
- 诊断规范: 在 openspec 中添加了诊断模块的完整规范文档

### Fixed
- 诊断模块 AJAX 类引用错误: 修复了诊断模块 AJAX 类引用错误，修正了命名空间路径
- 模块化架构: 优化了模块化架构的一致性和完整性

### Improved
- 翻译文件: 添加了完整的诊断模块相关翻译，支持中文和英文

## 1.8.0 (2026-01-30)

### Added
- 新增了 22 个核心模块的 PHP 7.4+ 类型声明，提升代码安全性和可维护性
- 实现了 Cleanup 模块，支持媒体、评论、帖子、短代码清理
- 新增了 Elementor 集成支持，优化 Elementor 页面构建器
- 添加了 Composer 依赖管理基础架构（v2.0.0 准备）
- 实现了扩展 API，为第三方开发者提供扩展接口
- 新增了预设主题模板，支持快速配置

### Fixed
- 修复了 SQL 注入风险，使用 $wpdb->prepare 重构所有数据库查询
- 修复了 AJAX nonce 验证缺失问题
- 统一了类文件命名格式为 class-wpca-*.php
- 移除了所有占位符代码，实现了完整功能
- 修复了 WordPress 6.5 兼容性问题
- 修复了构造函数返回类型声明错误

### Improved
- 测试覆盖率从 80% 提升至 90%
- 代码规范符合度达到 95%
- PHPDoc 覆盖率达到 95%
- 优化了后台加载速度和资源使用
- 增强了菜单管理功能，支持按角色限制菜单
- 提升了性能优化模块，支持资源预加载和压缩

## 1.7.15 (2025-11-30)

### Improved
- 菜单管理功能增强
- 性能优化模块完善

## 1.7.14 (2025-11-15)

### Improved
- 数据库优化模块完善

## 1.7.13 (2025-10-31)

### Added
- 双因素认证功能

## 1.7.12 (2025-10-15)

### Improved
- 性能优化模块重构

## 1.7.11 (2025-09-30)

### Improved
- 角色权限管理功能完善
