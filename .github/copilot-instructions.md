# Copilot 指令（GitHub Copilot）

> **适用基线**：1.11.2　|　**更新日期**：2026-12-10　|　**状态**：快速参考
> 本文只做入口与硬约束摘要。**编码、命名、目录、提交、分支、审查、测试、版本规范以 [`CONTRIBUTING.md`](CONTRIBUTING.md) 为唯一权威来源**，AI 工作流程与目录边界见根 [`AGENTS.md`](../AGENTS.md)。

## 1. 硬约束（不可违反）

1. `AdminKitChan/` 只放插件运行时必需文件；文档、原型、归档、工程配置一律放仓库根对应位置。
2. `archive/` 为只读历史归档：不得 `require`、`use`、引用或复制回插件目录。
3. 运行期只加载 `WPCleanAdmin\Modules\*`（`admin/` / `core/` / `utilities/`）；类名禁止下划线。
4. 单个 PHP 源文件不得超过 200 行，超出按「主类 + 任务 trait」或「组合 trait」拆分，公开 API 保持不变。
5. 兼容基线 PHP 7.4 / WordPress 5.0，禁止使用更高版本语法或函数。
6. 版本号唯一来源为根 `VERSION`；改动后只运行 `php tools/version-sync.php --write` 同步派生声明，不手改多处版本。
7. 用户输入必须校验与转义（XSS / SQL 注入防护），SQL 一律 `$wpdb->prepare()`；禁止提交密钥、Token。
8. 本机无 PHP 运行时不得声称测试通过，须标注「待 CI/PHP 环境验证」。

## 2. 常用命令（在 `AdminKitChan/` 下执行）

```bash
composer install
composer test      # PHPUnit
composer phpcs     # WPCS 检查
composer phpcbf    # 自动修复格式
composer phpstan   # 静态分析
```

## 3. 提交与文档

- 提交信息格式 `<type>: <描述>`（`feat`/`fix`/`docs`/`refactor`/`chore` 等，见 [`CONTRIBUTING.md`](CONTRIBUTING.md) §5）；分支命名见 §6。
- PR 描述使用 [`PULL_REQUEST_TEMPLATE.md`](PULL_REQUEST_TEMPLATE.md)。
- 改动后按 [`CONTRIBUTING.md`](CONTRIBUTING.md) §9.2 同步清单检查 `CHANGELOG.md` 与相关文档；版本唯一源为根 `VERSION`，纯文档变更只记 `CHANGELOG.md` 的 `[Unreleased]`，不提升插件版本。
