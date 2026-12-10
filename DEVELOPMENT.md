# Admin Kit Chan 开发指南（快速上手）

> **适用基线**：1.11.2　|　**更新日期**：2026-12-10
> 本文只提供环境搭建与常用命令。**完整开发规范（编码风格、命名约定、目录组织、提交格式、分支管理、代码审查、版本与发布）见 [`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)**，两者冲突时以 `.github/CONTRIBUTING.md` 为准。

## 1. 环境要求

- PHP 7.4+（CI 矩阵：7.4 / 8.0 / 8.1 / 8.2 / 8.3）
- WordPress 5.0+
- Composer 2（依赖清单位于 `wpcleanadmin/composer.json`）
- 可选：Node.js（仅用于本地 JavaScript 语法检查）

## 2. 目录速览

```
仓库根/
├── wpcleanadmin/          # 插件运行时代码（唯一可部署目录）
│   ├── admin-kit-chan.php # 引导主文件：常量、autoload、初始化钩子
│   ├── includes/
│   │   ├── autoload.php   # 主自动加载器
│   │   ├── wpca-*.php     # 核心函数库与 CLI 函数桩（6 个活文件）
│   │   ├── ajax/          # WPCleanAdmin\AJAX 处理器
│   │   └── modules/       # ★ 权威业务实现：admin / core / utilities
│   ├── assets/ languages/ tests/
│   └── composer.json  phpunit.xml.dist  phpcs.xml.dist  readme.txt  uninstall.php
├── docs/                   # 工程文档、规范 specs/、提案 changes/、归档 archive/
├── archive/               # 只读 legacy 归档（1.9.12 起，禁止引用）
├── .github/
│   └── CONTRIBUTING.md    # 唯一权威开发规范
└── AGENTS.md  README.md  README.en.md  CHANGELOG.md  LICENSE
```

> **架构定论**：`WPCleanAdmin\Modules\*` 是运行期唯一权威体系；根 `includes/` 旧类已归档至 `archive/legacy-includes-1.9.12/`，只读且不得引用或复制回插件目录。入口为 `admin-kit-chan.php` → `plugins_loaded` → `WPCleanAdmin\Modules\Core\Classes\Core::init`；Core 直接注册 `Security_Headers`、`Security_Hardening`、`Diagnostics_Health`，另由 `Module_Loader` 加载 `includes/modules/`。完整目录约束见 `.github/CONTRIBUTING.md` §2。

## 3. 常用命令

依赖与测试均在**插件子目录**执行：

```bash
cd wpcleanadmin
composer install          # 安装 PHPUnit / WPCS 等开发依赖
composer test             # PHPUnit（bootstrap: tests/bootstrap.php）
composer phpcs            # WordPress Coding Standards 检查
composer phpcbf           # 自动修复格式问题
```

全量语法检查（仓库根执行）：

```bash
find wpcleanadmin -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

本机无全局 PHP 时，可临时使用 `.tmp/php/php.exe`（不入库）执行只读校验，例如 `.tmp/php/php.exe tools/version-sync.php`；不得据此声称完整测试通过。按 `.github/CONTRIBUTING.md` §8 在提交信息标注「待 CI/PHP 环境验证」，最终以 `.github/workflows/ci.yml` 全绿为准。

## 4. 添加一个新模块

1. 在 `wpcleanadmin/includes/modules/{admin,core,utilities}/` 对应子目录创建 `class-wpca-<kebab-case>.php`。
2. 命名空间使用 `WPCleanAdmin\Modules\<域>\<层>`；类名 PascalCase 且**不含下划线**（否则 autoload 会生成双连字符文件名而加载失败）。
3. 在 `includes/modules/core/classes/class-wpca-module-loader.php` 的实例化清单中登记（通过 `safe_init()`）。
4. 文件超过 200 行时按 `.github/CONTRIBUTING.md` §4.5 拆为任务 trait。
5. 配套单元测试、PHPDoc、`@version`，并按 §7.1 自检清单逐项确认。

完整流程与审查要求见 `.github/CONTRIBUTING.md` §5–§8。

## 5. 版本与发布

版本号唯一来源为仓库根 `VERSION`（单行 `MAJOR.MINOR.PATCH`）；插件头 `Version:` 与 `WPCA_VERSION` 是派生声明。只改 `VERSION` 后运行 `php tools/version-sync.php --write`，再用 `php tools/version-sync.php` 校验；语义、发布步骤与冻结范围见 `.github/CONTRIBUTING.md` §9 与 `docs/版本管理规范.md`。变更记录写入根 `CHANGELOG.md`。

> 根目录旧版 `update_versions.php` / `update_versions.ps1` 已移除，版本同步仅使用 `tools/version-sync.php`。

## 6. 验证基线

发布记录中的基线数据：PHPUnit **108 tests / 431 assertions**、PHPCS **147 文件 0 违规**、PHP lint **151 文件 0 失败**（含 `tools/`，排除 `vendor/`）、JS 语法 **7 文件 0 失败**；覆盖率 **29.53%（1166/3949，非阻塞）**。版本校验路径修正为 `.github/CONTRIBUTING.md` 后，`php tools/version-sync.php` 只读校验应通过；`git diff --check` 也须通过。
