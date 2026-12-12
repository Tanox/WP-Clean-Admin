# Admin Kit 已完成任务归档

> **适用基线**：3.1.0　|　**更新日期**：2026-12-12　|　**状态**：历史归档
> 归档日期：2026-11-05 · 最近补充：2026-12-12 · 维护：Tanox
> 本文件收录已从 `docs/tasks.md` 移出的**已完成**任务，保持主清单精简。
> 版本号变更见根 `CHANGELOG.md`；开发规范见 `.github/CONTRIBUTING.md`（原根 `CONTRIBUTING.md` 已删除）；文档索引见 `docs/README.md`。

---

## 一、代码治理：已完成的 >200 行拆分

拆分规则：单文件 >200 行的 PHP 源文件拆为职责 trait，主类 `require_once` 引入 + `use XxxTasks;`，公开 API（单例/方法签名）保持不变。

| 版本 | 提交 | 内容 | 行数变化 |
|------|------|------|----------|
| 1.8.14 | 08c03c2 | Helpers 拆 5 trait：Format / Env / Response / ErrorHandling / Log | 613→88 |
| 1.8.15 | 0b2e65a | Diagnostics 拆 5 trait：Registration / Runner / ServerCheck / ConflictCheck / SecurityCheck | 626→68 |
| 1.8.16 | ed23dc0 | Cache 拆 4 trait：Api / Memory / Database / File | 536→105 |
| 1.8.18 | 52cf07a | Database 拆 4 trait：Info / Backup / Restore / BackupList | 420→66 |
| 1.9.2 | 5a94990 | Error_Handler / Reset 拆分；缓存与备份安全修复 | — |
| 1.9.3 | b91d669 | Resources 拆 3 trait | 356→36 |
| 1.9.4 | 6e3810a | Permissions 拆 2 trait | 286→56 |
| 1.9.5 | cc3c4c8 | Dashboard 拆 3 trait | 282→53 |
| 1.9.6 | fcd44d6 | AJAX\Database 拆 3 trait | 241→42 |
| 1.9.7 | c8a1066 | AJAX\Cleanup 与 Install 各拆 3 trait | — |
| 1.9.8 | 7a4d95b | Core 与 LoginCaptchaTasks 各拆 2 trait（后者改为组合 trait） | 235→102 |
| 1.9.9 | f664ee3 | Menu_Manager / User_Roles / Menu_Customizer 拆为 trait | 418→138 / 411→109 / 528→100 |
| 1.9.10 | ea1391f | core-functions（380→14）拆 4 文件；menu-manager 角色限制再抽离 | 380→14 |
| 1.9.11 | c01b5ee | A-2 渲染/任务 trait 再拆为组合 trait（6 个，消费类零改动）；任务清单迁移至 `docs/` | — |
| 1.9.12 | b2dee36 | E-2 内联资源抽离（menu-customization / settings-page-render） | 两文件降至 <200 |
| 1.9.13 | 42fc534 | E-1 定案：归档根 `includes/` 115 个死代码文件至 `archive/legacy-includes-1.9.12/` | — |
| 1.9.14 | 5fd486d | 拆分 `modules/utilities/classes/` Helpers 与 Cache 为 trait | — |
| 1.9.14 | 本次 | 文档治理：建立 `CONTRIBUTING.md` / `docs/README.md`，重写 `DEVELOPMENT.md` / `AGENTS.md` / `modules/README.md`，统一版本与历史标注（纯文档变更，不提升插件版本） | — |
| 1.9.16 | 本次 | A-3 收官：拆分 `modules/**` 剩余 15 个 >200 行活文件，新增 30 个任务 trait、改写 14 个消费类；全仓 >200 行仅余 2 个排除项 | — |
| 1.9.17 | 本次 | E-2 闭环：恢复活设置页资源抽离（创建 `assets/css/wpak-settings.css`、抽离 `assets/js/wpak-settings.js`，改写 `Settings_Scripts::render_scripts` 由内联改为 `include`）；CI `php-lint` 增加 PHP 7.4 矩阵；版本号统一至 1.9.17 | — |

---

## 二、已闭环的收尾 / 决策项

- **A-0 已完成**：`class-wpak-helpers.php` 未提交拆分改动随 1.8.14 一并落地（dirty 收尾）。
- **A-4 已决策（排除）**：`wpak-wordpress-stubs.php` 为 autoload 加载的 IDE 空函数声明集，非业务逻辑，**不拆分**。

---

## 三、2026-11-23 归档（自 `docs/tasks.md` 移入）

### C. plugin-prototype 收尾（2 项，全部完成）

- [x] 将设计规范归档至 `openspec/specs/plugin-architecture/`（已在 `design.md` 确立为当前权威规范）
- [x] 校准提案中的 `1.8.3` 基线表述（提案均为 1.8.3 历史基线文档，已标注「不代表当前状态」；当前版本以根 `CHANGELOG.md` 1.9.17 为准）

### D. 测试与静态分析（完成项）

- [x] CI `php-lint` 增加 PHP 7.4 语法检查矩阵（§7.2，复盖最低支持版本）（1.9.17 完成）

---

## 四、2026-11-25 15:59:52 +08:00 归档（自 `docs/tasks.md` 移入）

> 本轮核对后，以下项目确认已完成或已闭环，从进行中清单移出。版本号变更统一见 `CHANGELOG.md`。

### 已完成项

- [x] **A-1~A-4 代码治理拆分**：115 个 legacy 死代码归档、任务/组合 trait 拆分、A-3 收官（15 文件）、2 个登记排除项；详见本文 §一与 §二。
- [x] **B-T001~T014 / T016 功能增强提案**：基础规范 4 项、功能模块规范 4 项、开发工具集成 4 项（配置为已完成，实跑见 VERIFY-005）、文档与示例 T013/T014/T016；T015 视频教程未完成，仍留在 `tasks.md`。
- [x] **C plugin-prototype 收尾**：2 项已归档（见本文 §三）。
- [x] **D 已完成项**：CI `php-lint` PHP 7.4 矩阵（见本文 §三）；其余测试/静态分析实跑仍为 VERIFY-005。
- [x] **E-1 双体系去重策略**：`modules/` 为唯一权威，legacy 归档只读（1.9.13）。
- [x] **E-2 渲染内联资源抽离**：设置页 CSS/JS 抽至 `assets/`（1.9.17 闭环）。
- [x] **2026-11-25 系统性文档批次**：新增项目概述、安装部署、功能模块、API 接口 + OpenAPI、FAQ、优化建议，扩充用户指南、文档索引、API 速查与 CHANGELOG；相对链接校验通过（纯文档变更，不提升插件版本）。

### 归档说明

- 已完成任务移出后，`docs/tasks.md` 仅保留 20 项未完成/待验证任务（P0×4 / P1×11 / P2×5）。
- 本归档时间为 **2026-11-25 15:59:52 +08:00**，与 `docs/tasks.md` 本次更新时间戳一致。

---

## 五、2026-11-25 01:03:44 +08:00 归档（自 `docs/tasks.md` 移入）

> 本轮完成 12 项优化建议（OPT-001~012）的代码落地与文档同步，并交付英文文档镜像与视频教程制作稿。版本号变更统一见 `CHANGELOG.md`。

### 5.1 优化建议实施（OPT-001~012）

- [x] **OPT-001（P0）菜单定制器单一数据源 + AJAX 无条件注册**：`Menu_Customizer_Options` 成为 `wpak_menu_customizer_settings` 的唯一读写入口，Tree / Render / Customize-Tasks 经构造器注入同一实例；`Menu_Customizer::init()` 移除 `settings['menu_customizer']` 守卫，4 个 AJAX action 无条件注册；提供 legacy 幂等迁移。默认注册数 0→4。
- [x] **OPT-002（P1）统一 AJAX 响应 DTO**：新增 `WPCleanAdmin\AJAX\Response`（`includes/ajax/response-ajax.php`），4 个菜单定制 handler 全部迁移；`sanitize_settings()` 递归消毒下沉至 `Helpers`，`AJAX\Settings` 仅保留静态代理；删除 3 个从未注册的 settings handler。JSON 结构种类 3→1。
- [x] **OPT-003（P1）设置字段回显修正**：`render_field()` 改为嵌套优先（`wpak_settings[group][id]`），缺失回退独立 option，`array_key_exists` 保证 0/false 回显；`name` 属性同步为 `wpak_settings[group][id]`；新增 `group` 字段标识与 `esc_textarea`/`checked`/`selected` 测试桩。
- [x] **OPT-004（P1）唯一全局错误处理器**：`Helpers::register_error_handler()` 降级为 deprecated no-op，`custom_error_handler()` 返回 `false` 不再吞错；`Error_Handler` 增加 `private static $registered` 防重复注册。
- [x] **OPT-005（P1）REST 限制注册点修正**：改由 `rest_api_init`（priority 1）注册 `rest_authentication_errors`，匿名请求返回 403（`rest_not_logged_in`），已登录与既有错误透传；新增 `tests/RestApiRestrictionTest.php`。
- [x] **OPT-006（P1）数据库缓存分批 + cron 兜底**：`LIMIT 500` 分批查询与删除，hourly 事件 `wpak_cache_cleanup` 负责过期回收，停用/卸载时 unschedule。
- [x] **OPT-007（P1）文件缓存迁 uploads + 原子写入**：目录迁至 `wp_upload_dir()['basedir']/wpak-cache`（含 `index.php` 与 `.htaccess`），写入改为临时文件 + `rename()`，清理改由 cron 限频 + `FilesystemIterator` 承担。
- [x] **OPT-008（P2）设置读取请求级记忆化**：`wpak_get_settings()` 使用 `$GLOBALS['wpak_settings_cache']`，新增 `wpak_flush_settings_cache()`，`wpak_update_settings()` 写后失效缓存。
- [x] **OPT-009（P1）设置页 Tab 唯一渲染 + WAI-ARIA**：4 个 Tab 改用独立 settings page slug（`wp-clean-admin-general|cleanup|performance|security`）；补齐 `tablist`/`tab`/`aria-selected`/`aria-controls`/`tabpanel`；保存提示改为 `role="status" aria-live="polite"`；内联 `<style>` 迁至 `assets/css/wpak-settings.css`。
- [x] **OPT-010（P2）仪表盘统计 transient 化**：15 分钟 transient（`wpak_dashboard_stats`）缓存统计结果，transients 改前缀聚合，孤儿 meta 统计改 `NOT EXISTS`。
- [x] **OPT-011（P1）前端注入与反馈改造**：`wpak-dashboard.js`、`wpak-settings.js`、`wpak-main.js` 移除全部 `alert()` 与 `.html()` 插值，改用 jQuery DOM API `.text()`；新增页面内状态/进度提示。未转义插值点 4→0。
- [x] **OPT-012（P2，工程治理）部分闭环**：新增覆盖率门禁工具 `tools/check-coverage.php`（Clover 解析，默认阈值 70%）、`composer test:coverage` 脚本与 CI `coverage` 作业（首次 `continue-on-error: true` 仅报基线）；`docs/openapi.yaml`（OpenAPI 3.1）补齐并与 `API接口文档.md` 同步；`uninstall.php` 补 cron unschedule 与缓存目录清理。PHPCS 阻塞化与覆盖率实测基线未完成，已拆分为 TASK-DOC-012A/012B 留在 `tasks.md`。

### 5.2 文档与治理

- [x] **TASK-DOC-013 英文文档镜像**：新增 `docs/README.en.md`、`user-guide.en.md`、`installation-guide.en.md`、`faq-troubleshooting.en.md`、`api-reference.en.md`、`overview.en.md` 共 6 份英文镜像；`docs/README.md` 增加英文索引行、阅读路径与同步清单条目。
- [x] **B-T015 视频教程制作稿**：新增 `docs/video-tutorial.md`（5 集完整分镜脚本、逐字旁白、字幕与配音规范、素材清单、发布要求与视频索引表）；录制与剪辑待资源，已拆出为剩余任务。
- [x] **文档状态同步**：`docs/FAQ与故障排除.md`、`docs/优化建议.md`、`docs/api-reference.md`、`docs/项目概述.md`、`docs/安装部署指南.md`、`docs/user-guide.md`、`docs/API接口文档.md`、`docs/功能模块说明.md`、`docs/README.md` 按已落地事实改写；`docs/README.md` 移除已删除历史快照文档的失效引用。
- [x] **VERIFY-007（>200 行口径复核）**：以实际行数复核发现历史统计「仅余 2 个登记排除项」不准确——`class-wpak-cache-file-tasks.php`（242 行）与 `class-wpak-settings-fields.php`（203 行）超限但未登记，`tests/wp-polyfill.php`（264 行）从未计入。已拆分前两者（新增 `CacheFileCleanupTasks`、`SettingsFieldsRenderTasks`、`Settings_Field_Definitions` 三个模块），并在 `CONTRIBUTING.md` §4.5 登记第 3 个排除项与明确统计口径。当前 **0 待办 + 3 个登记排除项**（函数桩 774、引导主文件 236、测试函数桩 264）。
- [x] **回归测试补充**：新增 `tests/ErrorHandlerTest.php`、`tests/RestApiRestrictionTest.php`、`tests/ResponseTest.php`、`tests/MenuCustomizerOptionsTest.php`、`tests/SettingsFieldsEchoTest.php`；测试桩 `wp-polyfill.php` 补 option/action/filter 内存存储、`WP_Error`、`wp_send_json` 捕获与转义函数。

### 5.3 归档说明

- 已完成任务移出后，`docs/tasks.md` 仅保留 **12 项**未完成/待验证任务（P0×3 / P1×4 / P2×5），其中阻塞 2 项。
- 本归档时间为 **2026-11-25 01:03:44 +08:00**，与 `docs/tasks.md` 本次更新时间戳一致。

---

## 六、2026-12-01 归档（代码审查与修复批次）

### 6.1 设置系统（P0）

- [x] **设置页致命错误**：`Settings::register_settings()` 在 `admin_init` 调用 `Settings_Fields::getInstance()`，而 `Settings_Fields` 只有构造函数、没有单例方法，后台请求直接抛出 `Call to undefined method`。已补 `getInstance()` 单例并使用单例实例注册字段。
- [x] **保存设置清空未纳管分组**：`Settings_Validation::validate()` 只返回 `general` / `menu` / `resources` 等少数键，`update_option` 整体覆盖使 `menu_items`、`permissions`、`login` 等既有配置丢失。改为「以现有设置为底 + 按字段声明覆盖」，未声明键原样保留；复选框未提交按 0 处理，数字按 min/max 裁剪，下拉非法值回退首项。
- [x] **字段声明驱动**：新增 `Settings_Field_Definitions::groups()/fields()/group_fields()` 作为唯一声明源；`Settings_Fields::register_fields()` 按 Tab 自动推导区段 id（`wpak_{tab}_settings`），移除与 `Settings::register_settings()` 重复的 `wpak_general_section`，消除同页两个同名区段。

### 6.2 设置页字段补齐（P1）

- [x] **三个空 Tab 落地**：清理（`general.clean_admin_bar`、`general.clean_dashboard`、`general.remove_wp_logo`、`resources.remove_admin_toolbar`）、性能（`resources.disable_emojis` / `disable_embed` / `disable_heartbeat`、`performance.cache_enabled` / `cache_expiration`）、安全（`security.hide_wp_version` / `disable_xmlrpc` / `restrict_rest_api` / `two_factor_auth`、`permissions.restrict_admin_access`、`login.login_captcha` / `restrict_login_attempts` / `max_login_attempts` / `lockout_duration`），共 19 个字段，键与模块实际读取路径一一对齐。
- [x] **开关真实生效**：`general.remove_wp_logo` 独立移除工具栏徽标节点（`clean_admin_bar` 不再顺带删除）；新增 `Security_Hardening` 落地版本号隐藏与 XML-RPC 关闭；`permissions.restrict_admin_access` 挂到 `admin_init`（AJAX/Cron 跳过），并从激活默认值移除，保持默认关闭。

### 6.3 登录防护（P0）

- [x] **设置门控**：验证码、登录尝试限制、两步验证此前在 `init()` 中无条件注册钩子，登录页被强制要求验证码、失败即锁定；现按 `login.login_captcha` / `login.restrict_login_attempts` / `security.two_factor_auth` 门控。
- [x] **2FA 不再锁死账号**：`generate_two_factor_secret()` 仅写密钥、不再置 `wpak_two_factor_enabled`；移除 `user_register` / `profile_update` 自动启用；新增个人资料页入口（展示密钥与 `otpauth://` 串，录入当前 6 位验证码后才启用/停用）；密钥缺失时跳过拦截并写 `error_log`。
- [x] **身份一致性校验**：`check_two_factor_auth()` 原按 `$_POST['wpak_user_id']` 取用户，未校验该账号是否就是本次密码校验通过的账号（可用 A 账号密码 + B 账号验证码登录）；现要求 `$user->ID === $user_id` 才继续校验验证码，并补齐 `$_REQUEST['wpak_user_id']` 未定义下标、nonce 与验证码的 unslash/sanitize。
- [x] **TOTP 修正**：base32 清理由单引号 `'\r' '\n' '\t'` 改为双引号并支持 `-` 分隔；`str_pad()` 传入 int 改为 `(string)`；`verify()` 限定 6 位数字并使用 `hash_equals()` 比较。
- [x] **尝试限制修正**：`REMOTE_ADDR` 缺失（CLI/Cron）时守卫、`lockout_duration` 真正作为 transient 时长、`wp_login` 成功后清空计数（避免同 IP 正常用户被历史失败连带锁定）。

### 6.4 工程与验证

- [x] **PHPCS 规则集调优**：按 `CONTRIBUTING` §4 约定排除「必须 Tab 缩进」「中文注释须句号结尾」「钩子回调未使用参数」「`WPAK_TEXT_DOMAIN` 常量」「Yoda 条件」「行尾」（行尾由 `.gitattributes` 统一）；实测违规 **8702 → 1011**（843 errors / 168 warnings，93 files，236 可自动修复）。
- [x] **新增测试**：`tests/SettingsValidationTest.php`（保留未纳管键、数值裁剪、下拉回退、非数组输入、字段声明一致性）、`tests/LoginProtectionTest.php`（三处登录防护门控、TOTP RFC 6238 向量、密钥换行容错）；修正 `MenuCustomizerOptionsTest` 的 PHP 8.1+ `ReflectionProperty::setValue()` 弃用告警。
- [x] **清理与修正**：移除引导主文件中无法解析命名空间的 fallback autoloader（与 `includes/autoload.php` 重复注册）；修正 `Core::init()` 在 `WPAK_PLUGIN_DIR` 未定义时的 require 路径（少两级）；仪表盘小工具文案 `_e()` 改 `esc_html_e()`。
- [x] **本机实跑**：便携 PHP 8.3.37 + Composer 2.11.3（仅 `tmp/`，不入库）——`php -l` 覆盖 `includes/` 与 `tests/` 105 文件 0 失败；PHPUnit **52 tests / 194 assertions 全绿**；PHPCS 1011 项；PHPStan 161 条既有告警（WP 符号桩与既有单例 `isset()` 写法，本轮改动未新增同类以外问题）。另按 §4.5 拆分新增的验证码图像逻辑（`LoginCaptchaImageTasks`），保持「0 待办 + 3 个登记排除项」。

### 6.5 归档说明

- 本轮无版本切换、无 Release：按项目约定「CI 全绿 + 功能完整前不切版本」，改动记入 `CHANGELOG.md` `[Unreleased]`。
- `docs/tasks.md` 剩余 **13 项**（P0×4 / P1×4 / P2×5），新增 `VERIFY-009`（登录防护真机链路）与 `VERIFY-004` 的真机回显验证。
- 本归档时间为 **2026-12-01 21:00 +08:00**，与 `docs/tasks.md` 更新时间戳一致。

---

## 七、2026-12-02 归档（第二轮全量审查批次）

### 7.1 默认设置单一来源（P1）

- [x] `includes/wpak-default-settings.php`：`wpak_default_settings()` 提供激活钩子/运行时/校验共用的默认结构，`wpak_merge_settings()` 递归深合并（现有值优先），修掉 `array_merge` 浅合并导致站点已有分组覆盖新增默认键的问题。
- [x] 默认键对齐模块真实读取路径（`resources.disable_*`、`performance.cache_*`、`permissions.restrict_admin_access`、`security.*`、`login.*`、`diagnostics.*`），删除无读取方的 `performance.optimize_database` / `clean_transients`；`Core_Settings::get_default_settings()` 改为委托，`Core::init()` 与激活钩子均 `require_once` 该文件。

### 7.2 诊断能力落地（P2，TASK-FEAT-006 闭环）

- [x] 设置页第五个 Tab「Diagnostics」：`Settings_Field_Definitions` 新增 `diagnostics` 分组 4 字段（启用诊断=1 / 自动运行=0 / 显示警告=1 / 严重程度筛选=all），`Settings_Registration_Tasks` 注册第 5 个 section（`wpak_diagnostics_settings`），`Settings_Render_Tasks` 抽出统一的区段说明输出。
- [x] 新增 `Diagnostics_Health` + `DiagnosticsHealthChecksTasks`：5 项检查（PHP<7.4 critical、WP<5.0 high、`WP_DEBUG_DISPLAY` medium、匿名 REST medium、XML-RPC medium）；`admin_init` 刷新 12h transient `wpak_health_report`；`#wpak-health-notice` 仅 `manage_options` 可见，critical→`notice-error`，其余 `notice-warning`；严重程度按阈值过滤（非法值按 `all`）。
- [x] 测试：`tests/DiagnosticsHealthTest.php`（关闭时零钩子、`show_warnings=0` 无通知、阈值语义、非法值回退），`SettingsValidationTest` 新增 diagnostics 校验/默认值覆盖/深合并 3 用例。

### 7.3 缺陷修复（P0/P1）

- [x] **设置页链接 404**：`wpak_get_settings_url()`、`Helpers::get_settings_url()`、插件动作链接统一改为 `options-general.php?page=wp-clean-admin`（页面由 `add_options_page()` 注册）。
- [x] **设置页 JS `TypeError`**：`$('.wpak-settings-form').offset()` 空集合取 `.top` 抛错 → 改 `#wpak-settings-form` 并判空；`wpakSettingsLocalize` 增加兜底；原生提交不再 `disabled` 按钮；Tab 切换补 `aria-selected` 并用 `replaceState`。
- [x] **输入读取加固**：`wpak_get_current_tab()` / `wpak_is_settings_page()`（类型守卫 + `wp_unslash` + `sanitize_key`）、`get_server_info()` / `get_current_admin_url()`、验证码用户键（IP 校验）、2FA 表单与 `wpak_user_id`、后台页面限制的 `$_GET['page']`、仪表盘 `SERVER_SOFTWARE`（缺失返回空串）。

### 7.4 语义化 ID 与原型对齐

- [x] 设置页补 `#wpak-settings-wrap`、`#wpak-settings-form`、`#wpak-settings-submit`、`#wpak-tab-btn-*` / `#wpak-tab-*`（含 diagnostics）；插件列表「设置」链接补 `#wpak-plugin-settings-link`。
- [x] `prototype/index.html` 对齐真实 23 字段 / 五 Tab：常规补日志级别、清理补前台工具栏、性能改为资源与缓存字段、安全补权限/验证码/尝试限制/锁定参数；Tab 按钮补 `aria-controls`，字段行补 `#wpak-field-row-*`；菜单定制树标注 `data-implemented="false"` 并登记 TASK-FEAT-007。

### 7.5 文件拆分与版本（P1）

- [x] `includes/wpak-wordpress-stubs.php` 775 行拆为 5 个分区文件（core/i18n/data/misc/content）+ 13 行 loader；`tests/wp-polyfill.php` 264 行拆为 core/admin 两文件；设置页 JS 269 行拆为 `wpak-settings.js` / `-save.js` / `-menu.js`；引导主文件 212→192 行。全仓 **>200 行 PHP 文件 0 个、登记排除项 0**。
- [x] 全仓 PHP `@version`（116 文件）、插件头 `Version`、`WPAK_VERSION`、`readme.txt` Stable tag 统一 bump 至 **1.9.19**。

### 7.6 验证与归档说明

- [x] 本机实跑：`php -l` **119 文件 0 失败**；PHPUnit **58 tests / 259 assertions 全绿**；PHPCS **813 errors / 176 warnings / 104 files**（188 可自动修复），较本轮起点 1128/181 下降 315。
- [x] `docs/tasks.md` 剩余 **15 项**（P0×4 / P1×4 / P2×7），新增 `TASK-FEAT-007`（菜单树 UI）、`TASK-FEAT-008`（`restrict_specific_pages` 死功能）；`CHANGELOG.md` 新建 `[1.9.19]` 段。
- 本归档时间为 **2026-12-02 12:00 +08:00**，与 `docs/tasks.md` 更新时间戳一致。真机验证（VERIFY-004/009）仍待执行，故未发 Release。

---

## 八、2026-12-03 12:00 +08:00 归档（本轮任务推进批次）

> 本轮从 `docs/tasks.md` 移出 4 项已完成/已结案任务，附完整实施与验证信息。代码改动记入 `CHANGELOG.md` `[Unreleased]`，未提升插件版本（仍为 1.9.19）。

### 8.1 TASK-FEAT-008 — 页面级后台访问限制死功能补齐（P2，已完成）

- **原状态**：`permissions.restrict_specific_pages` / `restricted_pages` 与 `Permissions_Restrict::restrict_specific_admin_pages()` 无字段声明、无钩子挂载，属死功能。
- **实施**：
  - `class-wpak-settings-field-definitions.php`：permissions 分组新增 `restrict_specific_pages`（checkbox）与 `restricted_pages`（textarea，每行一个页面 slug）两个字段。
  - `includes/wpak-default-settings.php`：新增默认值 `restrict_specific_pages=0`、`restricted_pages=''`（默认关闭，不影响既有站点）。
  - `class-wpak-permissions.php::init()`：按 `restrict_specific_pages` 开关挂载 `admin_init` → `restrict_specific_admin_pages`，未启用时零钩子开销。
  - `class-wpak-permissions-restrict.php`：新增 `normalize_page_slug()`（保留点号，支持 `tools.php` 等核心页）与 `get_restricted_pages()`（支持换行/逗号分隔字符串或数组、去重、白名单化）；当前页优先取 `$_GET['page']`，回退 `$GLOBALS['pagenow']`。
  - `tests/PermissionsRestrictionTest.php`：覆盖字段声明、默认值与 6 组归一化边界。
- **验证**：`token_get_all(TOKEN_PARSE)` lint 122 文件 0 失败；PHPUnit 67 tests / 285 assertions 全绿。

### 8.2 TASK-FEAT-007 — 菜单定制树 UI 草图正式移除（P2，已结案）

- **原状态**：原型 `#wpak-menu-customization` 树/全选/排序交互草图在插件中无服务端渲染入口，`wpak-settings-menu.js` 仅在元素存在时生效；任务允许「实现渲染或正式移除」二选一。
- **实施**：选择「正式移除」路径 —— 从 `prototype/index.html` 移除未实现的树/排序草图块（约 74 行），并同步删除 `prototype/app.js` 中对应的树展开/全选/拖拽排序交互（约 56 行）与 `prototype/wpak-components.css` 中的菜单树/排序样式（约 24 行）；保留并改写状态说明，明确菜单定制由 `Menu_Customizer` 的 4 个 AJAX 接口提供。插件侧 `wpak-settings-menu.js` 保留（元素不存在时自动 no-op，移除它需联动修改 enqueue 与依赖，收益低），不在本轮扩大改动面。
- **验证**：DOMDocument 解析错误数与 HEAD 一致（57 项既有解析提示，无新增）；`prototype/` 下 `wpak-menu-tree` / `wpak-menu-order-list` / `wpak-select-all-menu-items` / `wpak-menu-item-header` 引用归零；`app.js` 花括号配平（9/9）。

### 8.3 TASK-DOC-010A — 仪表盘小部件 AJAX 懒加载骨架（P2，已完成）

- **原状态**：OPT-010 残留项，仪表盘首屏同步执行重型统计查询。
- **实施**：
  - 新增 `class-wpak-dashboard-ajax-tasks.php`（`DashboardAjaxTasks` trait）：`verify_dashboard_ajax_request()` 校验 `_wpnonce`（`wpak_ajax_nonce`）与 `manage_options`，`ajax_get_stats()` 经 `WPCleanAdmin\AJAX\Response` 返回统计。
  - `class-wpak-dashboard.php`：引入并使用 trait，注册 `wp_ajax_wpak_dashboard_stats`。
  - `class-wpak-dashboard-widget-tasks.php`：首屏输出骨架（`aria-busy="true"` + `data-stat` 占位），不再同步调用 `get_dashboard_stats()`。
  - `assets/js/wpak-dashboard.js`：AJAX 拉取统计并用 `.text()` 填充（避免 HTML 注入），失败/空响应降级显示 `—`。
  - `tests/DashboardAjaxTest.php`：验证非法 nonce 返回 `ERROR_AUTH`(1007)。
- **验证**：PHPUnit 67/285 全绿；lint 122/0。真机填充路径待 VERIFY-008 在有 WordPress 运行时的环境复核。

### 8.4 TASK-DOC-014 — 功能模块说明 / 优化建议英文镜像（P2，已完成）

- **实施**：新增 `docs/overview-modules.en.md`（对应 `功能模块说明.md`）与 `docs/optimizations.en.md`（对应 `优化建议.md`），逐节对应中文原文，记录本轮 TASK-FEAT-007/008 结案、DOC-010A 骨架落地与 PHPCS 实测基线 827/178。
- **同步**：`docs/README.md` §1.2 文档地图登记两条镜像行；英文镜像累计 8 份。

### 8.5 归档说明

- 本轮完成后 `docs/tasks.md` 剩余 **12 项**（P0×4 / P1×5 / P2×3），其中阻塞 8 项（VERIFY-001/002/003/004/006/008/009 缺 WordPress 运行时、B-T015 缺录制资源；TASK-DOC-012A 另有覆盖率驱动缺失）；新增 TASK-REL-001 跟踪发布前版本 bump。
- 阻塞项按用户要求保留真实状态，未做虚假「已完成」标记；本机实证基线：lint 122/0、PHPUnit 67/285、PHPCS 827/178。
- 本归档时间为 **2026-12-03 12:00 +08:00**，与 `docs/tasks.md` 本次更新时间戳一致。

---

## 九、2026-12-07 清理批次

### 9.1 TASK-CLEAN-001 — 冗余文件与死代码清理（P1，已完成）

- **文件清理**：删除根目录废弃脚本 `update_versions.php` / `update_versions.ps1`（硬编码 1.8.0→1.8.1，已被 `tools/version-sync.php` 取代）；删除未实现菜单树 UI 对应的 `wpak-settings-menu.js`；删除仅被已删激活回调使用的 `Core_Settings`；清理 `tmp/`（127.9 MB 便携工具链与缓存）、`.phpunit.result.cache` 与 3 个空目录。
- **死代码清理**：移除 `Module_Loader::load_legacy_modules()`、`Core::activate()/deactivate()`、`wpak_emergency_deactivate()`、设置页空方法 `setupSaveMessage()`、无调用 `ajaxSave()` 及 `submit_success` / `submit_error` 自定义事件；`wpak-main.js` 精简为全局 AJAX 错误提示，删除与当前设置页冲突的旧 Tab/表单处理器。
- **配套同步**：`.gitattributes` 移除旧脚本 export-ignore；`CONTRIBUTING.md` / `DEVELOPMENT.md` / `版本管理规范.md` 改为“旧脚本已移除”；`项目概述.md` / `overview.en.md` 启动链移除 `Core_Settings` 与 legacy 注释。
- **验证**：PHP lint 全部通过；`node --check` 全部 JS 通过；`php tools/version-sync.php` 返回 `All managed version declarations match VERSION=1.9.20`。

### 9.2 TASK-REL-001 — 发布前版本 bump（P1，已完成）

- 根 `VERSION` 由 `1.9.19` 提升至 `1.9.20`，运行 `php tools/version-sync.php --write` 同步 138 个受管声明；只读校验通过。
- `CHANGELOG.md` 将原 `[Unreleased]` 归入 `[1.9.20] - 2026-12-07`，补充冗余清理与验证记录。

### 9.3 归档说明

- 本批次完成后 `docs/tasks.md` 剩余 **11 项**（P0×4 / P1×4 / P2×3），阻塞 8 项。
- 本归档时间为 **2026-12-07 18:00 +08:00**，与 `docs/tasks.md` 本次更新时间戳一致。

---

## 十、2026-12-07 代码审查与插件名修复批次

### 10.1 TASK-REVIEW-001 — 插件列表名称空白修复（P0，已完成）

- **根因**：旧版 `wp-clean-admin-zh_CN.mo` 中 `WP Clean Admin` 条目 msgstr 长度为 0；WordPress 翻译插件头名称时返回空字符串，插件列表名称列因此显示空白。
- **修复**：从 `.po` 中移除品牌名条目（品牌名不翻译），重新编译 en_US / zh_CN `.mo`；修复 PO 内未转义引号，确保语言包可持续编译。现 `.mo` 不再包含 `WP Clean Admin` 覆盖项，`translate()` 返回插件头原值。
- **验证**：Python/polib 重编译成功，两个 `.mo` 均无该 msgid；PHP lint 通过。

### 10.2 TASK-REVIEW-002 — 安全与功能缺陷修复（P0/P1，已完成）

- **安全**：移除会破坏后台内联脚本的严格 CSP；日志目录补 `.htaccess`/`index.php` 保护并从异常堆栈剔除 `args`；REST 限制与 CAPTCHA 请求按设置门控；管理员能力判断改用 `manage_options`（原 `administrator` cap 不存在）。
- **功能**：移除仪表盘两个无 PHP 后端的快捷按钮及死 AJAX；修复 `show_admin_bar` 钩子位置（改在 `plugins_loaded` 注册）；修复后台 Heartbeat/Emoji 关闭时序；修复数据库大小查询失败的空值警告；修复额外字段渲染器 `name` 错误；修复资源统计读取错误设置键；修复 `i18n` 文本域路径与加载时机。
- **性能/健壮性**：文件缓存与数据库缓存处理损坏数据；缓存目录保护补写；仪表盘统计接入统一缓存层，使性能 Tab 的缓存开关真实生效；文件缓存清理识别缺失 `value` 的损坏条目。

### 10.3 TASK-REVIEW-003 — 规范与资产治理（P1，已完成）

- **拆分 >200 行**：`wpak-admin.css` 拆为布局 + `wpak-components.css`；`wpak-settings.css` 拆为设置基础 + `wpak-settings-responsive.css`；同步 enqueue 与内联渲染。
- **规范对齐**：移除设置样式文件 BOM（首个 `.wpak-settings-wrap` 规则此前被 CSS 解析器丢弃）；`composer.lock` 恢复入库；`archive/**` 标记 `linguist-vendored`；`.workbuddy/` 加入 `.gitignore`。
- **版本**：根 `VERSION` 1.9.20→1.9.21，`php tools/version-sync.php --write` 同步 142 个受管声明；只读校验通过。

### 10.4 TASK-REVIEW-004 — 二次回归补修（P1，已完成）

- **设置页**：嵌套字段回退选择器改为 `input[name$="[field]"]`，恢复无独立 ID 的复选框联动；`password` 字段输出 `value` 修复回显；首次保存时若 `option_page` 未注册，自动创建默认分组，避免被 `settings_fields` 白名单拦截。
- **常量/保存**：`Secret_Key` 改回类常量 `self::SECRET_KEY`，避免 PHP 8 未定义常量错误；保存时只接受已知分组并递归清洗，防止任意数组写入 options。
- **资源与工具栏**：后台 CSS/JS 版本改用 `filemtime()`；前台 `show_admin_bar` 过滤仅在非后台注册，保留管理员后台工具栏。
- **登录页定制**：补齐 Logo/背景/头部链接/标题/页脚/body class 六个设置字段，接入 `login_head` / `login_headerurl` / `login_headertext` / `login_footer` / `login_body_class`；删除未使用的登录页 JS。
- **设置读取**：`wpak_get_settings()` 以默认设置递归补齐，升级站点无需重新激活即可获得新增默认键；资源状态改读 `security.restrict_rest_api`，移除假成功的资源管理空实现。
- **验证**：全仓 PHP lint 通过；PHPUnit 67 tests / 285 assertions 全绿；`dist/wp-clean-admin-v1.9.21.zip` 构建成功（120 文件、175,406 字节、顶层 `wp-clean-admin/`、无 `\\` 路径）。

### 10.5 TASK-FEAT-009 — 后台菜单管理 Tab（P1，已完成）

- **界面**：设置页新增第六个 Tab「Menu」——`Settings_Menu_Tab` 渲染当前用户可访问的顶级/子菜单，提供拖拽手柄、上/下移动、显示复选框、子菜单展开/收起、全部展开/收起、保存与重置；使用 `wpak-menu-manager` / `wpak-menu-list` / `wpak-menu-item-*` / `wpak-menu-save` / `wpak-menu-reset` 等语义化 ID。
- **数据**：`wpak-menu-manager.js` 收集 `menu_order`、`menu_items.*.hidden`、`submenu_items.*.*.hidden`，保留既有标题/图标/位置；`wpak-menu-manager-ui.js` 负责拖拽与控件，两个文件均 ≤200 行。
- **后端**：`Menu_Customizer` 在 `admin_menu` 优先级 998 抓取定制前结构快照，设置页可恢复已隐藏项；`Menu_Customizer_Tree` 定义受保护的「设置」与 `wp-clean-admin`，界面禁用 + 后端兜底；修复排序时分隔符被推到末尾、分组项被移除、隐藏后数组空洞与无权限菜单展示。
- **样式**：`wpak-menu-manager.css` + `wpak-menu-manager-parts.css`，均 ≤200 行。
- **验证**：新增 `MenuCustomizerTreeTest`（隐藏/受保护、分隔符排序含未知菜单尾部、分组保留、空配置重置）；PHPUnit 72 tests / 329 assertions 全绿；新增 JS `node --check` 通过。

### 10.6 归档说明

- 本批次完成后 `docs/tasks.md` 剩余 **11 项** 仍为真机验证/覆盖率/PHPCS 门禁类任务；本机已用便携 PHP 8.3.37 与 PHPUnit PHAR 实跑 67 tests / 285 assertions 全绿。
- 本归档时间为 **2026-12-07 20:10 +08:00**。

---

## 十一、2026-12-07 中文语言包完善批次

### 11.1 TASK-I18N-001 — 当前源码文案全量中文化（P1，已完成）

- **审计**：旧 `wp-clean-admin-zh_CN.po` 虽有 257 条且表面 100% translated，但只覆盖旧版文案；当前源码提取出 196 条唯一文案，其中仅 10 条命中旧翻译。旧 POT 的 `X-Poedit-KeywordsList` 也未覆盖 `esc_html__` / `_n` 等包装函数。
- **重建**：按当前源码重建 POT 196 条；zh_CN 写入 195 条运行时翻译（品牌名 `WP Clean Admin` 不入 `.po/.mo`，由 WordPress 回退原文）；en_US 同步 196 条并重新编译 `.mo`。
- **覆盖范围**：设置页 General/Menu/Cleanup/Performance/Security/Diagnostics 字段名与说明、菜单管理交互与 AJAX 提示、登录验证码/2FA/失败锁定、诊断健康检查、角色 CRUD、通用错误与 `%d day/hour/minute/second` 复数。
- **一致性**：占位符与 HTML 标签校验 0 差异；zh_CN 195/195 已翻译、0 未翻译、0 obsolete；POT 196 条。
- **文档/版本**：`languages/README.md` 补充统计与维护口径；根 `VERSION` 1.10.0→1.10.1，`php tools/version-sync.php --write` 同步 145 个受管声明。
- **验证**：便携 PHP 8.3.37 全量 lint 127 文件 0 失败；PHPUnit 72 tests / 329 assertions 全绿；JS `node --check` 7 文件 0 失败；版本只读校验通过。

### 11.2 归档说明

- 本批次完成后 `docs/tasks.md` 剩余 **11 项** 仍为真机验证/覆盖率/PHPCS 门禁类任务。
- 本归档时间为 **2026-12-07 22:00 +08:00**，与 `docs/tasks.md` 本次更新时间戳一致。

---

## 十二、2026-12-07 GitHub SEO/GEO 优化批次

### 12.1 TASK-SEO-001 — 仓库页面 SEO/GEO 与内容治理（P1，已完成）

- **仓库元数据**：description 改为中英双语，覆盖 WordPress、后台清理、菜单管理、性能、安全、XML-RPC/REST、诊断；Topics 由 9 个扩展为 20 个；homepage 从无法解析的 `wpak.ewuse.com` 改为仓库 README 锚点；启用 Wiki。
- **README**：中英文 README 重构为徽章、社交预览、目录、项目简介、项目速览、功能矩阵、安装、快速上手、使用示例、兼容边界、FAQ、开发者文档、安全隐私、相关链接、许可证与 AI 摘要；删除未实现的数据库备份/恢复/表优化、CSS/JS 合并/预加载描述。
- **GEO 资产**：新增 `llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py`、`tools/repo_seo_lib.py` 与 `assets/social-preview.jpg`（1280×640，已上传并核验 `og:image`）。
- **Release**：v1.10.1 Release 正文补全安装、变更、升级与验证信息（948 字符）；`.github/workflows/release.yml` 改为从 `CHANGELOG.md` 提取当前版本段落生成结构化说明。
- **社区文件**：`.github/CONTRIBUTING.md`、`.github/SECURITY.md`、`.github/SUPPORT.md` 基线同步至 1.10.1，安全支持表更新为 1.10.x。
- **Wiki 内容源**：新增 `docs/wiki/` 首页、安装、配置、FAQ、故障排除页面源文件。
- **验证**：`tools/repo_seo_check.py` 检查仓库元数据、README 结构、社区文件、Release 说明与 GEO 文件；远端检查 17/17 通过（退出码 0），报告见 `docs/seo-after-20261207.json`。

### 12.2 归档说明

- 本批次为文档/仓库页面治理，不提升插件版本；变更记录见 `CHANGELOG.md` 的 `[Unreleased]` 段。
- 本归档时间为 **2026-12-07 23:59 +08:00**。

## 十三、2026-12-08 全功能审查与安全加固批次

### 13.1 TASK-REVIEW-001 — 插件全部功能审查（P0，已完成）

- **审查范围**：设置六 Tab、菜单管理/清理、性能优化、安全加固、登录验证码/失败锁定/TOTP 两步验证、诊断、仪表盘、角色管理、多语言、安装/卸载。
- **真实验证环境**：便携 PHP 8.3.37 + WordPress 7.1.5 + SQLite，本地 `http://127.0.0.1:8090`；插件副本激活后逐项冒烟。
- **已验证**：设置保存与分组保留、六 Tab 页面渲染、安全响应头、XML-RPC 403、验证码 PNG、登录失败锁定、2FA 正确/错误登录、仪表盘 AJAX、菜单排序/隐藏、缓存保护文件、异常 HTTP 500、停用清理 cron。
- **修复缺陷**：安全头作用域、XML-RPC 早期 403、CAPTCHA GD 缺失锁死登录、2FA 重复 `login_error`、2FA 密钥强度、设置部分更新清空、菜单排序覆盖 hookname、菜单 DOM ID 可读性、数据库大小空值、缓存保护文件/死循环、卸载缓存目录、受限页重定向循环、内置角色保护、异常 500/日志递归、停用定时任务、废弃菜单简化逻辑冲突。
- **代码治理**：新增 `MenuCustomizerOptionsGroupsTasks` trait；全插件 >200 行 PHP 文件 0 个；删除未使用的 `simplify_admin_menu*` 方法。
- **i18n**：新增“不可用”、验证码 GD 缺失、内置角色保护等 4 条文案，POT / zh_CN / en_US 同步并重编译 `.mo`。
- **验证**：PHP lint 124 文件 0 失败；PHPUnit **78 tests / 344 assertions 全绿**；JS `node --check` 6 文件 0 失败；版本同步至 1.10.2。
- **兼容边界**：未实测 PHP 7.4 / WordPress 5.0 / MySQL 5.6 / 多站点 / Nginx。

### 13.2 归档说明

- 本批次完成后 `docs/tasks.md` 保留历史验证/门禁/教程任务，环境相关项转 CI 或目标环境复核。
- 本归档时间为 **2026-12-08**。

---

## 十四、2026-12-08 21:08 +08:00 任务清单复核（无新增归档）

> 本次按 `docs/tasks.md` 的「状态」字段筛选已完成任务；结果为 **0 项**，因此没有任务带完整字段迁移至本文件，历史归档保持不变。

- **筛选结果**：`docs/tasks.md` 状态字段仅出现「进行中（部分完成）」「阻塞」两类，没有「已完成」行。
- **本轮迁移**：0 项；未从 `docs/tasks.md` 移除任何任务，亦未在本文件新增任务条目。
- **重评依据**：当前 HEAD `3c9646f` 远端 CI 11 项检查中 9 项通过、2 项失败（Coverage Gate 22.31% < 70%；PHP_CodeSniffer 失败）；本机无 PHP / PHPCS / WordPress 运行时 / pcov-xdebug。
- **状态同步**：11 项未完成任务的重评结果已写回 `docs/tasks.md`；未据实达到完成标准的任务一律不标为「已完成」。
- **归档时间**：2026-12-08 21:08 +08:00。

---

## 十五、2026-12-08 22:45 +08:00 质量门禁批次

### 15.1 TASK-DOC-012B — PHPCS 阻塞化（P1，已完成）

- **编号**：TASK-DOC-012B　|　**类型**：优化　|　**优先级**：P1　|　**责任人**：Tanox
- **计划完成时间**：2026-12-28　|　**实际完成时间**：2026-12-08 22:45 +08:00
- **任务**：清理 PHPCS 违规并将 `.github/workflows/ci.yml` 的 `phpcs` job 从 `continue-on-error: true` 转为阻塞门禁。
- **处理**：分批 `phpcbf` 自动修复 + 脚本补齐 PHPDoc / `@param` / `@return` / 属性注释；按 200 行规则拆分 stub 与测试填充文件；规则集对保留字参数名、WP 替代函数、日志函数与桩文件声明结构等冲突项添加中文注释后豁免；安全 sniff 保持开启。
- **代码修复**：CAPTCHA 噪声线改用 `random_int()`；受限页跳转改用 `wp_safe_redirect()`；输出回退路径改用 `htmlspecialchars()`；notice 类型判断添加严格比较；登录样式输出补齐转义说明。
- **验证**：便携 PHP 8.3.37 + PHPCS 3.x 本地实测 **132 文件 0 违规**（退出码 0）；PHP lint 135 文件 0 失败、PHPUnit 78 tests / 344 assertions 全绿；`>200` 行 PHP 文件 0 个；版本一致性通过。远端 CI 复验待下推后确认。
- **状态变更**：从 `docs/tasks.md` 移出并归档；`docs/tasks.md` 剩余 10 项未完成（P0×4 / P1×3 / P2×3）。

### 15.2 归档说明

- 本批次为质量门禁整改，不提升插件版本；变更记录见 `CHANGELOG.md` 的 `[Unreleased]` 段。
- 覆盖率门禁仍未达标（本地 22.79% < 70%），继续保留在 `docs/tasks.md`，未随本批次归档。

---

## 十六、2026-12-09 00:00 +08:00 真机验证批次

> 本轮以 WordPress 7.1.5 + SQLite 运行时补齐 AJAX、菜单、REST 与设置页真机实证；以下任务均带完整字段从 `docs/tasks.md` 移入。

### 16.1 VERIFY-001 — AJAX nonce/权限四态与响应载荷实测（P0，已完成）

- **编号**：VERIFY-001　|　**类型**：验证　|　**优先级**：P0　|　**责任人**：Tanox / CI
- **原计划完成时间**：2026-12-14　|　**实际完成时间**：2026-12-09 00:00 +08:00
- **验证环境**：真实 WordPress 7.1.5 + SQLite，`http://127.0.0.1:8090/wp-admin/admin-ajax.php`，管理员会话与匿名会话分离。
- **覆盖动作**：`wpak_dashboard_stats`、`wpak_save_menu_customizer`、`wpak_reset_menu_customizer`、`wpak_export_menu_customizer`、`wpak_import_menu_customizer`（共 5 个，超出原任务要求的 4 个）。
- **四态结果**：无 nonce / 错 nonce 均返回 `{"success":false,"error_code":1007,"message":"Invalid nonce","data":[]}`；匿名无权限返回 `0`（WordPress `admin-ajax.php` 默认未登录响应）；有效管理员 nonce 下 dashboard/save/reset/export 均成功，export 载荷再导入返回 `success:true`。
- **边界说明**：`import_data={}` 返回 `error_code:1005` 属空输入校验，真实导出载荷的成功路径已单独复验，不作为缺陷保留。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 16.2 VERIFY-002 — 菜单 Tab 全流程闭环（P0，已完成）

- **编号**：VERIFY-002　|　**类型**：验证　|　**优先级**：P0　|　**责任人**：Tanox
- **原计划完成时间**：2026-12-07　|　**实际完成时间**：2026-12-09 00:00 +08:00
- **真机操作**：在设置页 Menu Tab 用浏览器拖拽将 Media 移到 Dashboard 之前；取消 Comments 顶级菜单与「All Comments」子菜单勾选；点击保存后自动刷新。
- **数据库回读**：`wpak_menu_customizer_settings` 中 `enabled=1`、`menu_order` 首项为 `upload.php`、`menu_items[edit-comments.php][hidden]=1`、`submenu_items[edit-comments.php][edit-comments.php][hidden]=1`。
- **刷新回显**：重载后页面顺序、顶级隐藏状态与子菜单隐藏状态均与数据库一致；点击重置后独立 option 被删除，顺序恢复 `index.php` 起始且所有菜单显示。
- **附带缺陷**：验证中发现子菜单隐藏值未入库，根因与修复见本文 §16.5。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 16.3 VERIFY-003 — 匿名 REST 限制开关实效（P1，已完成）

- **编号**：VERIFY-003　|　**类型**：验证　|　**优先级**：P1　|　**责任人**：Tanox / CI
- **原计划完成时间**：2026-12-14　|　**实际完成时间**：2026-12-09 00:00 +08:00
- **验证路径**：本机未配置固定链接，使用 WordPress 官方查询参数路由 `index.php?rest_route=/`。
- **结果**：限制开启时匿名 GET 返回 **403**；关闭时返回 **200**；再次开启恢复 **403**，开关幂等。
- **边界说明**：`/wp-json/` 在无固定链接环境返回前台 HTML 属 WordPress 路由形态，不作为限制失败证据。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 16.4 VERIFY-004 — 六 Tab 保存/回显与数据库逐字段比对（P1，已完成）

- **编号**：VERIFY-004　|　**类型**：验证　|　**优先级**：P1　|　**责任人**：Tanox
- **原计划完成时间**：2026-12-14　|　**实际完成时间**：2026-12-09 00:00 +08:00
- **提交字段**：`general.log_level=warning`、`general.clean_admin_bar=0`、`performance.cache_expiration=1200`、`security.hide_wp_version=0`、`login.login_header_title=WPAK Local`、`diagnostics.severity_filter=high`；Menu Tab 由 §16.2 的独立 option 验证。
- **数据库比对**：上述 6 项从 `get_option('wpak_settings')` 回读，全部逐字段 PASS（类型一致）。
- **页面回显**：保存后重载设置页，下拉、复选框、数字与文本值均与提交值一致；验证后已将临时值恢复为默认，避免污染运行时。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 16.5 FIX-MENU-SUBMIT-001 — 子菜单隐藏值无法提交（P1，已完成）

- **编号**：FIX-MENU-SUBMIT-001　|　**类型**：修复　|　**优先级**：P1　|　**责任人**：Tanox
- **发现与根因**：真机验证子菜单隐藏时，数据库 `submenu_items` 始终为空。`Menu.collect()` 直接复用 `wpakMenuManager.settings.submenu_items`，该值在默认状态下是 PHP 空数组经 JSON 序列化得到的 `[]`；以字符串 slug 为键写入数组后，jQuery `$.param()` 会忽略数组的字符串属性，导致子菜单设置未进入 POST 载荷。
- **修复**：`AdminKitChan/assets/js/wpak-menu-manager.js` 改为 `var subItems = $.extend(true, {}, settings.submenu_items || {});`，以普通对象承载 slug 键；公开 API 与界面行为不变。
- **验证**：修复前 `jQuery.param()` 中不出现 `submenu_items[...]`；修复后载荷包含 `settings[submenu_items][edit-comments.php][edit-comments.php][hidden]=1`，保存后数据库回读为 1，刷新正确回显；`node --check` 7 个 JS 文件 0 失败。
- **版本**：根 `VERSION` 提升至 `1.10.3`，`php tools/version-sync.php --write` 同步 159 个受管声明。

### 16.6 归档说明

- 本轮从 `docs/tasks.md` 移出 **4 项**验证任务（VERIFY-001/002/003/004），并登记 1 项真机发现的已修复缺陷；剩余 **6 项**未完成（P0×2 / P1×1 / P2×3）。
- 本地门禁复跑：JS 语法 7 文件 0 失败、运行时 PHP lint 139 文件 0 失败（归档层不参与）、PHPUnit 78 tests / 344 assertions 全绿、PHPCS 132 文件 0 违规、版本一致性通过、`git diff --check` 通过。
- 覆盖率仍为 22.79%（862/3783 statements），低于 70% 阈值，继续保留在 `docs/tasks.md`。
- 变更记录见根 `CHANGELOG.md` 的 `1.10.3` 小节。

---

## 十七、2026-12-09 14:51 +08:00 登录防护与八 Tab 真机复验批次

> 本轮在 WordPress 7.1.5 + SQLite 运行时补齐登录防护计时/2FA 资料页链路与 1.11.0 设置页八 Tab 复验，并修复验证中发现的语言包缺口；以下任务均带完整字段从 `docs/tasks.md` 移入。

### 17.1 VERIFY-009 — 登录防护计时边界与资料页 2FA 启用/停用（P0，已完成）

- **编号**：VERIFY-009　|　**类型**：验证　|　**优先级**：P0　|　**责任人**：Tanox
- **原计划完成时间**：2026-12-14　|　**实际完成时间**：2026-12-09 14:51 +08:00
- **验证环境**：真实 WordPress 7.1.5 + SQLite，`http://127.0.0.1:8090`；`login.max_login_attempts=3`、`lockout_duration=60`、`security.two_factor_auth=1`（验证后已恢复默认）。
- **锁定计时边界**：连续 3 次错误密码后 transient `wpak_login_attempts_<md5(ip|user)>` 计数为 `3`，`_transient_timeout_*` 落在 `now + 60` 的固定窗口内；第 4 次提交**正确密码**仍返回「登录尝试次数过多，请稍后再试。」，且该次拦截不刷新 TTL（实测剩余 31 秒时窗口未延长）。
- **窗口到期恢复**：删除计数 transient 模拟窗口到期后，同一密码登录返回 **302** 并进入后台，锁定不会永久生效。
- **资料页启用**：`profile.php` 提交 `wpak_two_factor_enable=1` 先落库 32 位 base32 密钥（`wpak_two_factor_secret`）；再次提交当前 TOTP（`191586`，经插件 `Login_TOTP::verify()` 复核为 `true`）后 `wpak_two_factor_enabled=1`。
- **登录取舍**：仅密码登录返回「此账户需要双重身份验证」并给出验证码入口；错误验证码（`000000`）返回「验证码无效。」；正确验证码返回 **302 → /wp-admin/ 200**。错误验证码同样计入失败次数，触发锁定时被统一拦截，属预期行为。
- **资料页停用**：提交 `wpak_two_factor_disable=1` + 当前验证码后 `wpak_two_factor_enabled=0`，随后仅密码登录即 **302** 成功。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 17.2 VERIFY-010 — 1.11.0 设置页八 Tab 逐项保存/回显与视口复验（P1，已完成）

- **编号**：VERIFY-010　|　**类型**：验证　|　**优先级**：P1　|　**责任人**：Tanox / CI
- **原计划完成时间**：2026-12-16　|　**实际完成时间**：2026-12-09 14:51 +08:00
- **验证环境**：真实 WordPress 7.1.5 + SQLite，管理员会话；浏览器视口由 CDP `Emulation.setDeviceMetricsOverride` 固定为 1440×900 与 390×844。
- **结构复验**：8 个 Tab（general / menu / cleanup / performance / access / security / login / diagnostics，`wpak-tab-btn-*` 与 `wpak-tab-*` 成对且带 `role="tab"` / `aria-selected` / `aria-controls`）；7 个 settings section（`wp-settings-section-wpak_{general,cleanup,performance,access,security,login,diagnostics}_settings`）；Menu Tab 独立渲染；表单共 **32 个字段**。
- **逐项保存/回显**：对 32 个控件（含复选框、数字、下拉、文本、URL、textarea）逐项翻转或改写后提交 `options.php`，返回 `302 …&settings-updated=true`；重载页面后 32/32 回显一致、**0 差异**，`log_level=debug` / `severity_filter=critical` 等下拉值经数据库回读一致。
- **视口复验**：1440px 下 `scrollWidth === innerWidth`（无横向溢出）、表单宽 1238px；390px 下页面无横向溢出，Tab 导航 `scrollWidth 450 > 宽度 368` 按设计横向滑动，字段与保存按钮为整行宽度。
- **语义 ID**：`#wpak-settings-form`、`#wpak-tabs-nav`、`#wpak-tab-btn-*`、`#wpak-tab-*`、`#wpak-settings-submit` 均存在，Tab 与面板通过 `aria-controls` / `aria-labelledby` 关联。
- **附带修复**：验证中发现 Tab 与 section 标题在中文界面显示英文，根因与修复见本文 §17.3。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

### 17.3 FIX-I18N-001 — 1.11.0 新增 Access / Login 标签缺少语言条目（P1，已完成）

- **编号**：FIX-I18N-001　|　**类型**：修复　|　**优先级**：P1　|　**责任人**：Tanox
- **发现**：VERIFY-010 真机复验时，中文后台的 Tab 显示「Access」「Login」，section 标题显示「Access Settings」「Login Settings」。
- **根因**：1.11.0 八 Tab 重排新增的 4 个字符串（`Access`、`Login`、`Access Settings`、`Login Settings`）未写入 `languages/wp-clean-admin.pot` 与两份 PO，MO 中自然缺失。
- **修复**：在 POT（`msgstr ""`）与 `zh_CN`（访问控制 / 登录 / 访问控制设置 / 登录设置）、`en_US`（同 msgid）按 msgid 顺序补齐 4 条，使用 `wp i18n make-mo languages` 重新编译两份 MO；未改动任何 PHP 逻辑。
- **验证**：`wp i18n make-mo` 解析通过（0 错误），MO 中可检出「访问控制设置」「登录设置」；真实后台复验 Tab 显示「访问控制」「登录」，section 标题显示「访问控制设置」「登录设置」。
- **状态变更**：随本轮归档，登记于 `CHANGELOG.md [Unreleased]`。

### 17.4 归档说明

- 本轮从 `docs/tasks.md` 移出 **2 项**验证任务（VERIFY-009、VERIFY-010）并归档 1 项修复（FIX-I18N-001）；剩余 **6 项**未完成（P0×0 / P1×3 / P2×3）。
- 优先级重评：VERIFY-005 由 P0 降为 P1（工具链部分已闭环，仅余覆盖率，与 TASK-DOC-012A 同源）；WPORG-001 维持 P1（Plugin Check ERROR 已清零，剩余命名政策决策与官方审核）；VERIFY-006 / VERIFY-008 / B-T015 维持 P2（环境与录制资源仍缺）。
- 覆盖率刷新：**29.53%（1166/3949 statements）**，较 1.10.7 基线 22.79% 提升 6.74 个百分点，仍低于 70% 阈值，保持非阻塞基线。
- 本地门禁复跑：PHPUnit 108 tests / 431 assertions、PHPCS 147 文件 0 违规、PHP lint 151 文件 0 失败、JS 语法 7 文件 0 失败、版本一致性通过。
- 变更记录见根 `CHANGELOG.md` 的 `[Unreleased]` 小节。

## 十八、2.0.0 前缀迁移拆分（REFACTOR-001，已完成）

- **编号**：REFACTOR-001　|　**类型**：重构　|　**优先级**：P2　|　**责任人**：Tanox
- **背景**：2.0.0 新增的 `includes/wpak-migration.php`（206 行）与 `tests/LegacyMigrationTest.php`（264 行）超过 200 行红线。
- **处理**：迁移逻辑拆为 `includes/wpak-migration.php`（编排与 filter 桥接，75 行）和 `includes/wpak-migration-data.php`（option / user meta / 目录 / cron 改名，149 行）；测试桩拆为 `tests/legacy-migration-fake-wpdb.php`（193 行），测试主文件降至 87 行。公开函数签名与测试行为不变。
- **验证**：PHP lint 4/4 通过；PHPUnit **109 tests / 435 assertions** 全绿；4 个文件 PHPCS **0 违规**；行数均 ≤200。
- **状态变更**：从 `docs/tasks.md` 移出并归档。

## 十九、2026-12-10 13:31 +0800 任务清单复核（无新增归档）

- **状态字段筛选**：`docs/tasks.md` 剩余任务表 6 项中，状态为已完成的条目 **0 项**，本次迁移 **0 项**；无标题、描述、优先级或完成时间需要补录。
- **保留项**：VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015 均未达到实证完成标准，继续留在 `docs/tasks.md`。
- **重评结论**：P1×3 / P2×3 不变；覆盖率缺口 1623 statements（当前 1201/4033，70% 阈值需 2824），其余四项受账号/素材/审核、多站点、大表与录制资源阻塞。
- **状态变更**：无；本次为纯文档状态复核，不提升插件版本。

## 十九之二、3.0.0 全量重命名批次（RENAME-001，已完成）

- **编号**：RENAME-001　|　**类型**：重构　|　**优先级**：P0　|　**责任人**：Tanox　|　**完成时间**：2026-12-12
- **背景**：插件此前名为「Admin Kit Chan」，内部前缀、命名空间、目录与文件名前缀沿用 2.x 时代的 `wpak_` / `WPAK_` / `WPCleanAdmin\` / `AdminKitChan/` 口径，与品牌、slug、文本域不一致，且公开 API 与旧版残留易造成升级断链。
- **处理**（破坏性，随 3.0.0 发布）：
  - 目录与文件：插件目录 `AdminKitChan/` → `AdminKit/`；引导主文件 `admin-kit-chan.php` → `admin-kit.php`；`includes/wpak-*.php` → `includes/admin-kit-*.php`（21 个）；`includes/modules/**/class-wpak-*.php` → `class-admin-kit-*.php`（91 个）；assets CSS/JS 与设置页 JS 共 12 个文件改为 `admin-kit-*`；语言包改为 `admin-kit.pot` / `admin-kit-{zh_CN,en_US}.{po,mo}`；工作区文件 `AdminKit.code-workspace` 更名。
  - 标识符：命名空间 `WPCleanAdmin\` → `AdminKit\`；常量 `WPAK_VERSION` / `WPAK_PLUGIN_DIR` / `WPAK_PLUGIN_URL` / `WPAK_TEXT_DOMAIN` → `ADMIN_KIT_*`；错误码类 `WPAK_Errors` → `ADMIN_KIT_Errors`；函数与 option/transient 前缀 `wpak_` → `admin_kit_`；CSS/DOM/文件名前缀 `wpak-` → `admin-kit-`；JS 全局 `wpakSettingsLocalize` / `wpakMenuManager` → `adminKitSettingsLocalize` / `adminKitMenuManager`；文本域与设置页 slug 改 `admin-kit`（8 个 section id 同步）；5 个 AJAX action → `admin_kit_*`；nonce action → `admin_kit_ajax_nonce`；cron hook → `admin_kit_cache_cleanup`；缓存与日志目录 → `admin-kit-cache` / `admin-kit-logs`；公开 filter `wpak_update_settings` → `admin_kit_update_settings`、`wpak_client_ip` → `admin_kit_client_ip`。
  - 迁移层：`includes/admin-kit-migration.php`（编排）与 `includes/admin-kit-migration-data.php`（数据改名）重写，覆盖 `wpak_*`（2.x）与 `wpca_*`（1.x）双层前缀与三套目录；`uninstall.php` 清理三套前缀与三套目录；`tests/LegacyMigrationTest.php` 重写为 2.x / 1.x 两条路径。
  - 语言包：重建 POT（213 条，域 `admin-kit`）并更新中英文 PO（补齐 15 条新译文）、重新编译 MO；自建校验确认 POT/PO/MO 三方 213 条一致、100% 已翻译、0 obsolete、0 空译文。
  - 版本：根 `VERSION` 升至 **3.0.0**（破坏性变更按 MAJOR），`php tools/version-sync.php --write` 同步 160 个受管声明。
  - 仓库：GitHub 仓库由 `sutchan/Admin-Kit-Chan` 改名为 `sutchan/Admin-Kit`（REST API `PATCH` 实测 200，旧地址 301 重定向），origin、徽章、CITATION、workflow、文档内 URL 全部同步。
- **行数治理**：拆分两个超限源文件——`class-admin-kit-login-attempts.php`（209 → 166 行）+ 新增 `class-admin-kit-login-attempts-isolation-tasks.php`（71 行）；`class-admin-kit-settings-field-definitions.php`（201 → 84 行）+ 新增 `class-admin-kit-settings-field-definitions-fields-tasks.php`（145 行）。拆分后仓库内 **0 个超 200 行源文件、0 个登记排除项**。
- **验证**：PHPUnit **116 tests / 451 assertions** 全绿；PHPCS **154 文件 0 error**（14 warning 为既有基线项，与改前同量）；PHP lint **155 文件 0 失败**；JS 语法 **6 文件 0 失败**；`php tools/version-sync.php` 只读校验通过；composer validate 通过。
- **真机复验**：WordPress 7.1.5 / 7.2 + SQLite 实测——插件目录 slug `admin-kit`、显示名 `Admin Kit`、文本域 `admin-kit`、版本 3.0.0；设置页 HTTP 200、`<h1>Admin Kit</h1>`、8 个 Tab（general/menu/cleanup/performance/access/security/login/diagnostics）、33 个字段、`id="admin-kit-settings-form"`、页面内旧标识符 0 次；AJAX `admin_kit_dashboard_stats` 返回 `success:true`、旧 action 返回 400；设置保存落库 `admin_kit_settings` 回读正确；注入 `wpak_settings` / `wpak_two_factor_secret` 后迁移，旧键无残留、2FA meta 迁至 `admin_kit_two_factor_secret`、迁移标记 `3.0.0`、迁移后设置页与 AJAX 仍正常。
- **状态变更**：从 `docs/tasks.md` 移出并归档；`docs/tasks.md` 未完成项维持 **6 项**（VERIFY-005、TASK-DOC-012A、WPORG-001、VERIFY-006、VERIFY-008、B-T015），Plugin Check 干净包复验待下推。

## 二十、进度更新日志（自 `docs/tasks.md` 移入）

> 本节原为主清单「五、进度更新日志」，2026-12-10 按「当前清单只保留未完成项」约定完整迁入；条目、顺序与字段保持不变，均为历史口径。

| 时间 | 版本 | 内容 |
|------|------|------|
| 2026-12-12 18:22 +0800 | 3.0.1 | 全功能复审与 WordPress.org 收尾：修复 legacy 过滤器桥在迁移标记写入后不再注册、登录页标题/URL 委托层仍保留 `string` 类型、2FA 验证码爆破限流、菜单隐藏工具栏节点复活、legacy 菜单迁移层级、用户 meta 跨用户删除、SQLite 仪表盘 `information_schema`、缓存/日志文件可猜测下载、缓存默认误开启、递归消毒丢标量类型、卸载库表参数告警；语言包重建 POT/PO/MO **217 条**且 100% 翻译；`VERSION` 升至 **3.0.1** 并同步 161 个受管声明；`git archive` 正式发布包 **127 文件**、Plugin Check **0 error / 0 warning**；PHPUnit **122/460**、PHPCS **155 文件 0 error / 0 warning**、PHP lint **155/0**、JS **6/0**；真机 WordPress 7.1.5 冒烟通过（7 Tab / 8 面板）；提交 `ec62346`；GitHub Actions run `48963689474` 11 个 job 全绿；未完成项维持 **6 项**（覆盖率 29.96% 非阻塞；`Contributors: sutchan` 账号 404） |
| 2026-12-12 03:20 +0800 | 3.0.0 | 插件全量重命名（RENAME-001，见 §十九之二）：品牌定名 **Admin Kit**，目录 `AdminKit/`，命名空间 `AdminKit\`，内部前缀 `admin_kit_` / `ADMIN_KIT_` / `admin-kit-`，slug 与文本域 `admin-kit`；全量重命名 265 个文件并替换 4187 处标识符，迁移层重写以支持 `wpak_*`（2.x）与 `wpca_*`（1.x）双层前缀迁移，语言包重建 213 条三方一致，根 `VERSION` 升至 3.0.0（160 个受管声明同步）；GitHub 仓库改名 `sutchan/Admin-Kit`（旧地址 301 重定向）。拆分 2 个超 200 行源文件后仓库 **0 个超限文件**。验证：PHPUnit **116/451**、PHPCS **154 文件 0 error**、PHP lint **155/0**、JS **6/0**、版本一致性通过；真机 WordPress 7.1.5 / 7.2 + SQLite 复验通过（设置页 200 / 8 Tab / 33 字段 / AJAX success:true / 旧 action 400 / 旧数据迁移成功）；未完成项维持 **6 项** |
| 2026-12-11 17:40 +0800 | 2.0.1 | WordPress.org 审核口径收尾：后台小部件新增「显示仪表盘小部件」开关（`general.dashboard_widget`，默认开启，关闭后不再注册，字段总数 32 → **33**，general 2）；登录锁定 IP 改为只接受 `FILTER_VALIDATE_IP` 结果并新增 `wpak_client_ip` 过滤器供反代/CDN 取真实 IP；`Contributors` 由 `tanox` 改为 `sutchan`（profiles / support 仍 404，账号未注册前校验器警告不会消失）。新增 `DashboardWidgetAndClientIpTest`（6 项），PHPUnit **115 tests / 447 assertions**、PHPCS **153 文件 0 违规**、PHP lint 121 文件 0 失败、JS 4 文件 0 失败；WP 7.1.5 + SQLite 实测开关切换生效、zh_CN 文案命中；干净包（125 文件 / 592,329 字节）Plugin Check **0 ERROR / 0 WARNING**；中英文档与语言包、`CHANGELOG`、`readme.txt` 同步至 2.0.1 |
| 2026-12-11 09:32 +0800 | 2.0.0 | README 重构：`README.md` / `README.en.md` 改为「问题 → 能力 → 验证」结构，新增「为什么选择」对照表、8 页签字段数速览、升级与迁移、本地校验命令与结构化 AI 事实块；修正登录能力入口归属（验证码/登录页定制 → 登录，失败锁定 → 访问控制，两步验证开关 → 安全），徽章补 WordPress 5.0–7.2 与 Stars；`llms.txt` 补设置页签与 2.0.0 迁移事实，`docs/SEO-GEO.md` 同步 README 章节清单与准确性说明；`php tools/version-sync.php` 只读校验通过，纯文档变更不提升插件版本，未完成项维持 **6 项** |
| 2026-12-10 13:40 +0800 | 2.0.0 | WordPress.org 合规复检与修复：2.0.0 干净包实测 **1 ERROR / 1 WARNING**（迁移层 `rename()` 丢失就地忽略、`wpca_update_settings` 兼容桥缺忽略注释），补回带理由的 `phpcs:ignore` 后 `wp plugin check` 回到 **0 ERROR / 0 WARNING**（125 文件 / 884 KB 包，WP 7.1.5 + Plugin Check 2.2.0）；`Tested up to` 由 7.1 升至 **7.2**（新建 WP 7.2 + SQLite 站点实测安装、启用、设置读取 8 组与设置页渲染 10.9 KB，无插件自身告警）；同步 `docs/插件提交规范.md` §3/§5.1/§5.2/§5.3 与 `.github/workflows/ci.yml` 注释；`Contributors` 仍为无账号的 `tanox`，继续挂在 WPORG-001 前置；未完成项维持 **6 项** |
| 2026-12-10 13:31 +0800 | 2.0.0 | 任务清单状态复核：按状态字段筛出已完成 0 项并迁移 0 项；对 6 项未完成任务逐项重评，优先级 P1×3 / P2×3 不变，VERIFY-005 / TASK-DOC-012A 覆盖率缺口实测 **1623 statements**（1201/4033 → 需 2824），WPORG-001 / VERIFY-006 / VERIFY-008 / B-T015 维持外部阻塞；本次更新时间同步至 13:31，纯文档复核不提升版本 |
| 2026-12-10 11:52 +0800 | 2.0.0 | 门禁口径复核：PHPCS 实际扫描 **151 文件**（`includes` 115 + `tests` 34 + 引导主文件与 `uninstall.php` 2，排除 `vendor/`），本机 `phpcs --report=summary` 实测 151/151（100%）且退出码 0；据此把全站「PHPCS 152 文件 0 违规」更正为 151（`README`、`README.en`、`DEVELOPMENT.md`、`.github/CONTRIBUTING.md`、`CHANGELOG.md`、`docs/*` 共 15 份文档），PHP lint 的 155 文件口径（`AdminKitChan/` + `tools/`）不变；同时修正 `docs/overview-modules.en.md` 仍写 `VERSION` 为 1.11.2、`.github/CONTRIBUTING.md` §4.5「1.11.2 治理基线」两处过期表述。`php tools/version-sync.php` 与 `git diff --check` 通过；未完成项维持 **6 项** |
| 2026-12-10 10:50 +0800 | 2.0.0 | 文档基线复核：按本机实跑统一全站门禁口径（PHPUnit 109/435、PHPCS 152 文件 0 违规、PHP lint 155 文件 0 失败、JS 6 文件 0 失败、覆盖率 29.78% / 1201–4033 statements），修正 `README`、`DEVELOPMENT.md`、`.github/CONTRIBUTING.md` 与 `docs/*` 中残留的 1.11.2 数字；REFACTOR-001（拆分 `includes/wpak-migration.php`、`tests/LegacyMigrationTest.php` 与测试桩）已完成并归档至 `tasks-done.md §十八`，`>200` 行源文件回到 0，未完成项维持 **6 项**（P1×3 / P2×3） |
| 2026-12-10 09:20 +0800 | 1.11.2 | GitHub 仓库改名：`sutchan/WP-Clean-Admin` → `sutchan/Admin-Kit-Chan`（REST API `PATCH` 实测 200，旧地址 301 重定向）；About 描述前置品牌名、Homepage 由失效域名 `wpak.appti.cn` 改为仓库 README 锚点、Topics 以 `admin-kit-chan` 替换 `gpl-2`（保持 20 个上限）；本地 `origin`、README 徽章、`CITATION.cff`、`llms.txt`、`index.html`、`AGENTS.md`、`docs/wiki/*`、`docs/specs/*`、`.github/*`、插件头 `Plugin URI`、`readme.txt` 与语言包 `Report-Msgid-Bugs-To`（重编译 MO）同步新地址；`CHANGELOG.md` 历史段、`docs/archive/`、`docs/releases/` 保留原貌。版本一致性、`git diff --check`、PHP lint 通过；剩余 **6 项** |
| 2026-12-10 08:45 +0800 | 1.11.2 | 插件再次更名 **Admin Kit Chan**：slug / 文本域 / 设置页 slug / 包目录 / 引导主文件 / 语言包由 `admin-clean-kit` 全面改为 `admin-kit-chan`（已核实 WordPress.org 目录未占用该 slug）；根 `VERSION` 升至 1.11.2，164 处受管声明同步，中英文 MO 重新编译。真实 WordPress 7.1.5 + SQLite 冒烟通过（插件名 / 版本 / 文本域 / 设置页 URL）；Plugin Check 干净包 **0 error / 0 warning**，PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0、JS 7/0、版本一致性通过；剩余 **6 项** |
| 2026-12-09 15:58 +0800 | 1.11.1 | WordPress.org 合规整改：插件更名 **Admin Clean Kit**（slug / 文本域 / 设置页 slug / 包目录 / 主文件 / 语言包全部改为 `admin-clean-kit`，已核实 slug 未被占用）；删除 `chart.googleapis.com` 二维码外部 URL 与 TOTP 密钥拼接；健康检查通知改为仅设置页展示、可关闭并附诊断入口；readme 补 `== Privacy ==`、`1.11.1` Changelog / Upgrade Notice 并精简旧版本。Plugin Check **2 → 0 发现**（0 error / 0 warning），PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0、版本一致性 1.11.1 通过；WPORG-001 剩余前置为 WP.org 账号、素材与人工审核；剩余 **6 项** |
| 2026-12-09 14:51 +0800 | 1.11.0 | 任务清单按状态字段复核并推进：真实 WordPress 7.1.5 + SQLite 下完成 VERIFY-010（八 Tab / 7 section / 32 字段逐项保存回显 0 差异、1440px 与 390px 无横向溢出、语义 ID 与 ARIA 复验）与 VERIFY-009（锁定窗口 TTL 固定不续期、到期恢复登录、资料页启用/停用 2FA 均需验证码、错误码拒绝、正确码登录成功）；验证中发现并修复 FIX-I18N-001（`Access` / `Login` / `Access Settings` / `Login Settings` 缺 POT/PO 条目导致中文界面显示英文，补条目并重编译 MO）。三项归档至 `tasks-done.md §十七`；覆盖率实测 **29.53%（1166/3949）**；剩余 **6 项**（P0×0 / P1×3 / P2×3） |
| 2026-12-09 14:50 +0800 | 1.11.0 | Plugin Check P0 清偿：文本域改为字面量 `'admin-kit-chan'`（21 文件 122 处，含 40 处 `$text_domain` 透传），删除冗余 `$translate` 闭包，`I18n` 透传方法就地 `phpcs:ignore`；错误日志改 `uploads/wpak-logs`、缓存 `uploads/wpak-cache` → 系统临时目录，写入不再落在插件目录或 `WP_CONTENT_DIR`，`uninstall.php` 清理新旧目录。Plugin Check **126 → 2 条**（0 ERROR / 2 WARNING，均为 `trademarked_term`），CI `plugin-check` job 移除 `continue-on-error` 转阻断；真实 WP 冒烟确认日志落在 `wp-content/uploads/wpak-logs`；PHPUnit 108/431、PHPCS 147/0、PHP lint 151/0；剩余 8 项 |
| 2026-12-09 14:35 +0800 | 1.11.0 | Plugin Check P1+P2 清偿：`readme.txt` Tags 减至 5 个、`1.10.2` 升级通知压至 188 字节；`.gitattributes` 排除函数桩 / `tools/` / `phpstan.neon.dist` / `.gitignore`；缓存与卸载改用 `wp_delete_file()` / `wp_mkdir_p()` / `WP_Filesystem`；引导期 `error_log()` 收敛到 `wpak_log_error()`；i18n 补 `translators:` 注释、`strip_tags()` 改 `wp_strip_all_tags()`；`format_seconds()` 拆至 `HelpersFormatTimeTasks`。Plugin Check **318 → 126 条**（剩余均为 P0：文本域字面量 121 / 插件目录写入 3 / 受限词 2）；PHPUnit 106/428、PHPCS 146/0、PHP lint 150/0；剩余 8 项 |
| 2026-12-09 14:00 +0800 | 1.11.0 | 插件提交规范文档：新增 [`插件提交规范.md`](插件提交规范.md)——提交包口径与 `export-ignore` 缺口、`readme.txt` 元数据（Tags ≤5、升级通知 ≤300 字节）、受限词 `wp` 命名政策、Plugin Check 2.2.0 实测基线（318 条：170 ERROR / 148 WARNING，运行时代码 176 条）与处置分级；登记 `docs/README.md` §1.2/§5/§8、`CHANGELOG.md [Unreleased]`，`.github/CONTRIBUTING.md` §9.4 与 `AGENTS.md` §9 增加指向，WPORG-001 补充前置条件；纯文档变更不提升版本；剩余 8 项 |
| 2026-12-09 13:55 +0800 | 1.11.0 | 全功能实测后的缺陷修复：「禁用心跳」改为注销 `heartbeat` 句柄（WP 6.3+ 已移除 `wp_enqueue_heartbeat` 入队钩子，旧 `remove_action` 失效）；「清理仪表盘」补入 `dashboard_quick_press` / `dashboard_site_health` / `dashboard_php_nag`；删除 `Menu_Manager` 三条无调用方的死代码链（含读取未声明 `menu.dashboard_widgets` 的方法）；新增 `ResourcesOptimizationTest` 回归。真实 WordPress 7.1.5 复验开/关两态；PHPUnit 105/426、PHPCS 144/0、PHP lint 145/0；剩余 8 项 |
| 2026-12-09 13:35 +0800 | 1.11.0 | 设置页按方案 B 重排为八 Tab / 7 个 settings section：新增 Access 与 Login，权限与登录限流字段迁入 Access，登录页外观与验证码保留在 Login；字段存储键与 32 个字段总数不变。真实 WordPress 视口复验登记 VERIFY-010 |
| 2026-12-09 11:48 +08:00 | 1.10.7 | 修复插件列表中文显示：补齐插件头 `Description` 的 POT / 中英文 PO 条目并重新编译 MO，新增 `PluginHeaderTranslationTest` 回归；真实 WordPress 7.1.5 插件列表显示「后台优化 / 一个全面的 WordPress 后台清理与优化插件 / 1.10.7 版本」；PHPUnit 96/404、PHPCS 140/0、PHP lint 144/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 11:33 +08:00 | 1.10.6 | 文档清理：同步 `CHANGELOG.md [Unreleased]` 的验证口径（PHPUnit 94/398、PHPCS 135/0、PHP lint 全仓 0 失败），修正 P1 优先级表遗漏 `WPORG-001` 与重复的“本轮”表述；剩余 7 项，纯文档变更不提升版本 |
| 2026-12-09 09:50 +08:00 | 1.10.6 | 设置页改为继承 WordPress 后台原生风格：水平 nav-tab 分组、核心 form-table、button-primary 与后台配色变量；重置 `wpak-admin.css` 遗留卡片样式，移除自定义绿色/左轨/sticky 保存栏。真实 WordPress 7.1.5：1440px / 390px 视口、Tab 切换与控制台均复验通过；根 VERSION 为 1.10.6，受管声明一致；PHPUnit 78/344、PHPCS 132/0、PHP lint 138/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 09:21 +08:00 | 1.10.5 | 设置页重排为控制台式布局：桌面 220px 左侧分组轨 + 右侧字段面板 + sticky 保存栏，窄屏横滑 Tabs 与块级字段行；保留全部语义 ID 与 DOM。真实 WordPress 7.1.5：1440px / 390px 视口、Tab 切换、sticky 保存栏与控制台均复验通过；根 VERSION 提升至 1.10.5 并同步 157 个声明；PHPUnit 78/344、PHPCS 132/0、PHP lint 138/0、JS 7/0、覆盖率 22.79% 仍未达标；剩余 7 项 |
| 2026-12-09 00:20 +08:00 | 1.10.4 | WordPress.org 发布准备：修正 readme.txt 元数据，CI 增加 Plugin Check 非阻塞基线，release.yml 增加 opt-in SVN 部署 job；根 VERSION 提升至 1.10.4 并同步 159 个声明；新增 WPORG-001，剩余 7 项 |
| 2026-12-09 00:00 +08:00 | 1.10.3 | 真实 WordPress 7.1.5 + SQLite 补齐 AJAX 四态（5 个 action）、菜单拖拽/隐藏/保存/刷新回显/重置闭环、REST 开关 403/200/403 与六 Tab 逐字段数据库比对；发现并修复 `Menu.collect()` 将子菜单写入数组导致 jQuery 序列化丢弃的缺陷，根 `VERSION` 提升至 1.10.3；VERIFY-001/002/003/004 归档，剩余 6 项；覆盖率 22.79% 仍未达标 |
| 2026-12-08 22:45 +08:00 | 1.10.2 | 质量门禁整改：本地便携 PHP + Xdebug 实证 lint 135/0、PHPUnit 78/344、PHPCS 132 文件 0 违规；补齐 PHPDoc、修复随机数/重定向/输出回退转义与严格比较，拆分超限 stub/测试文件；TASK-DOC-012B 归档并移除 CI `continue-on-error`，覆盖率 22.79% 仍未达标；不提升版本 |
| 2026-12-08 21:08 +08:00 | 1.10.2 | 【历史】任务清单复核：按状态字段筛出已完成 0 项并迁移 0 项；依据当时 HEAD `3c9646f` 的 CI（9 通过 / 2 失败）重评 11 项，VERIFY-002/004/009 调整为进行中（部分完成），TASK-DOC-012B 调整为阻塞；覆盖率 22.31% 与 PHPCS 失败如实保留，纯文档复核不提升版本 |
| 2026-12-08 | 1.10.2 | 全功能审查与安全加固：修复安全头作用域、XML-RPC 403、验证码 GD 兜底、2FA 重复错误/160-bit 密钥、设置部分更新、菜单排序 hookname、缓存保护文件与死循环、异常 500、停用清理 cron；新增 6 个回归用例；PHP lint 124/0、PHPUnit 78/344、真实 WP 7.1.5 冒烟通过 |
| 2026-12-07 23:59 +08:00 | 1.10.1 | GitHub 仓库 SEO/GEO：README 中英重构（速览/功能矩阵/安装/FAQ/相关链接/AI 摘要）、`llms.txt`、`CITATION.cff`、`docs/SEO-GEO.md`、`tools/repo_seo_check.py`、1280×640 社交预览；description/Topics/Homepage 远端更新；Wiki 已启用、内容源就绪；v1.10.1 Release 正文 948 字符；社交预览已上传并核验；社区文件基线同步 |
| 2026-12-07 22:00 +08:00 | 1.10.1 | 中文语言包全量重建：POT 196 条、zh_CN 195 条 100% 翻译、en_US 196 条同步；覆盖设置页、菜单管理、登录验证码/2FA、诊断、角色 CRUD、通用错误与时间复数；占位符 0 差异、PHP lint 127/0、PHPUnit 72/329、JS 7/0 |
| 2026-12-07 21:30 +08:00 | 1.10.0 | 新增设置页 Menu 菜单管理 Tab：顶级菜单拖拽/上移下移排序、顶级与子菜单显示隐藏、子菜单展开、受保护菜单、AJAX 保存/重置；后端增加定制前结构快照、按能力过滤、排序分隔符跟随与分组项补回；菜单前端/样式拆分；PHPUnit 72/329 全绿 |
| 2026-12-07 20:45 +08:00 | 1.9.21 | 补齐登录页定制（Logo/背景/头部链接/标题/页脚/body class 六字段并接入登录钩子）；`wpak_get_settings()` 递归合并默认值；资源状态改读 `security.restrict_rest_api`；删除 `ResourcesManagementTasks` 假成功空实现与未使用的登录页 JS；分页 AJAX/Cron/REST 重定向防护 |
| 2026-12-07 20:10 +08:00 | 1.9.21 | 补修：设置页 JS 嵌套字段选择器、密码字段 `value` 回显、首次保存时 `option_page` 未注册回退、`Secret_Key` 类常量、设置保存未知分组递归清洗；后台资源改用 `filemtime()` 版本；前台工具栏过滤仅在非后台注册；全仓 PHP lint 与 PHPUnit 67/285 再次全绿；生成标准上传包 `dist/admin-kit-chan-v1.9.21.zip`（120 个文件、175,406 字节、顶层 `admin-kit-chan/`） |
| 2026-12-07 19:20 +08:00 | 1.9.21 | 修复插件列表名称空白（移除 `.mo` 空品牌名翻译并重编译）；修复 CSP、日志目录、CAPTCHA/REST 门控、管理员能力判断、仪表盘死按钮、工具栏钩子、数据库空值、字段 name、资源统计键、i18n 路径等缺陷；拆分 2 个超 200 行 CSS 并移除 BOM；`composer.lock` 入库、`archive/**` 标 `linguist-vendored`；版本同步至 1.9.21，PHP lint 通过、PHPUnit 67/285 全绿 |
| 2026-12-07 18:00 +08:00 | 1.9.20 | 冗余清理：删除废弃版本脚本、未实现菜单树 JS、`Core_Settings`、legacy 加载器与无调用方法；`wpak-main.js` 精简为全局 AJAX 错误提示；清理 `tmp/`、PHPUnit 缓存与空目录；版本同步至 1.9.20，PHP lint 与 JS 语法检查通过 |
| 2026-12-03 12:00 +08:00 | 1.9.19 | 归档本轮 4 项完成项（TASK-FEAT-008 / TASK-FEAT-007 / TASK-DOC-010A / TASK-DOC-014）：补齐 `permissions.restrict_specific_pages/restricted_pages` 字段、默认值、`admin_init` 钩子与页面 slug 归一化（支持 `tools.php` 等核心页）；移除原型未实现菜单树草图；仪表盘统计改骨架 + `wp_ajax_wpak_dashboard_stats`（nonce + 能力校验）异步填充；新增两份英文镜像。实测 lint 122/0、PHPUnit 67/285；PHPCS 基线 827/178；剩余 8 项因缺 WP 运行时/录制资源如实标注阻塞 |
| 2026-12-02 12:00 +08:00 | 1.9.19 | 第二轮全量审查：诊断能力落地（第五 Tab + `Diagnostics_Health` 5 项自检 + 12h 报告缓存 + 严重程度过滤）；默认设置收敛单一来源并递归合并；修设置页 URL 404、JS `TypeError`、提交按钮禁用丢提交；6 处输入读取加固；原型对齐五 Tab/23 字段并补语义化 ID；函数桩/测试桩/设置 JS 拆分使 >200 行文件清零；全仓 `@version` 与插件版本 bump 至 1.9.19；本机 lint 119 文件 0 失败、PHPUnit 58/259 全绿、PHPCS 813 errors/176 warnings |
| 2026-11-25 17:37:37 +08:00 | 1.9.18 | 补强使用说明、CHANGELOG 分组重排、项目记忆补齐；CI 基线落表，VERIFY-005 转进行中 |
| 2026-11-25 01:03:44 +08:00 | 1.9.18 | 落地 OPT-001~012；交付英文文档镜像与视频教程脚本；复核 >200 行口径；剩余 12 项 |
| 2026-11-25 15:59:52 +08:00 | 1.9.17 | 核对进度、归档完成项、重评优先级并记录时间戳 |
| 2026-11-25 | 1.9.17 | 系统性文档完善：新增 7 份文档并登记 12 项优化与 7 项验证项 |
| 2026-11-23 | 1.9.17 | 功能增强提案批量落地 15/16；C 与 D 已完成项归档 |
| 2026-11-08 | 1.9.17 | E-2 闭环；CI PHP 7.4 lint 矩阵；版本统一 |

---

## 二十一、3.1.0 两步验证一次性恢复码（SEC-2FA-RECOVERY-001，已完成）

| 项目 | 内容 |
|------|------|
| 完成时间 | 2026-12-12 19:20 +08:00 |
| 版本 | 3.1.0 |
| 能力 | 启用 2FA 时生成 8 个一次性恢复码（`XXXX-XXXX`），数据库仅存哈希；登录、停用、重新生成均可用未使用的恢复码替代 TOTP；恢复码使用后立即失效 |
| 安全约束 | 停用/重新生成必须提供当前 TOTP 或未使用恢复码；管理员可为他人重置（同时清除恢复码）；恢复码明文仅通过 10 分钟 transient 一次性展示 |
| 数据键 | `admin_kit_two_factor_recovery_codes`（哈希数组）；明文 transient `admin_kit_two_factor_recovery_plain_<user_id>` |
| 验证 | PHPUnit **127 tests / 486 assertions** 全绿；PHPCS 新增/修改文件 0 违规；真实 WordPress 7.1.5 实测生成 8 个、一次性消费、计数递减、reset 清理通过 |
| 文档 | `readme.txt`、`CHANGELOG.md`、`README.md`、`README.en.md`、`llms.txt`、FAQ/用户指南/Wiki/视频教程同步 |

---

*归档文件，只读；如需恢复某项请移回 `docs/tasks.md`。*

