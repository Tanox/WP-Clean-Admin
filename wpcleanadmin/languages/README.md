# Admin Clean Kit - Translation Guide

> **适用基线**：1.10.7　|　**更新日期**：2026-12-09
> 本文说明翻译文件结构、维护口径与编译方式；开发规范以 [`.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md) 为准。

## 当前语言包状态（2026-12-09）

| 文件 | 条目 | 状态 |
|------|------|------|
| `admin-clean-kit.pot` | 200 | 当前源码提取模板，覆盖全部 gettext 包装函数 |
| `admin-clean-kit-zh_CN.po` / `.mo` | 200 / 200 | 100% 已翻译，0 未翻译、0 obsolete；简中显示名为「后台优化」 |
| `admin-clean-kit-en_US.po` / `.mo` | 200 / 200 | 英文镜像与模板同步 |

> 英文品牌名 `Admin Clean Kit` 保留在插件头、`.pot` 模板与 `en_US` 镜像中；简体中文显示名统一为「后台优化」，由 `zh_CN` 的 `Admin Clean Kit` 条目提供。`zh_CN` 翻译项非空，避免历史上空 `msgstr` 导致插件列表名称空白。

## 翻译文件结构

本目录包含 Admin Clean Kit 插件的国际化翻译文件：

- `admin-clean-kit.pot` - 翻译模板文件，包含所有可翻译字符串
- `admin-clean-kit-en_US.po` / `.mo` - 英文翻译文件与编译产物
- `admin-clean-kit-zh_CN.po` / `.mo` - 简体中文翻译文件与编译产物

## 维护口径与约束

1. **模板先行**：新增或修改源码文案后，先重建 `.pot`，再从模板更新各语言 `.po`，最后编译 `.mo`；不要只改 `.mo`。
2. **提取函数完整**：模板必须覆盖 `__`、`_e`、`esc_html__`、`esc_html_e`、`esc_attr__`、`esc_attr_e`、`_x`、`_ex`、`_n`、`_nx`，以及 `wpca_get_admin_page_title()` 中的 `$translate()` 调用。
3. **占位符一致**：`%s`、`%d`、`%1$s` 等占位符与 HTML 标签必须与原文逐一对应；复数条目必须提供 `msgid_plural`。
4. **中文显示名**：`Admin Clean Kit` 在 `zh_CN.po/.mo` 中译为「后台优化」，`.pot` 与 `en_US` 保留英文原文；含品牌名的中文文案（仪表盘、设置、健康检查、设置页说明）同步使用「后台优化」。
5. **版本头同步**：`.po/.pot` 的 `Project-Id-Version` 由根 `VERSION` 经 `php tools/version-sync.php --write` 统一维护，不手动改版本号。
6. **提交前校验**：确认 `.po` 100% translated、0 obsolete，`.mo` 条目数与 `.po` 一致，占位符校验 0 差异。

## 为什么翻译未生效？

WordPress 需要编译后的 `.mo` 文件来加载翻译，而不是 `.po` 文件。本目录已提供 `admin-clean-kit-en_US.mo` 与 `admin-clean-kit-zh_CN.mo`；字符串变更后须重新编译并提交。

## 如何编译 .mo 文件

### 方法 1：使用 Poedit（推荐）

1. 下载并安装 Poedit：https://poedit.net/
2. 打开 `.po` 文件
3. 点击 "文件" > "保存"
4. Poedit 会自动生成对应的 `.mo` 文件

### 方法 2：使用 WordPress 插件

1. 安装 "Loco Translate" 插件
2. 在 WordPress 后台导航到 "Loco Translate" > "插件"
3. 找到 "后台优化（Admin Clean Kit）"
4. 点击 "编辑" 按钮
5. 点击 "保存" 按钮，Loco Translate 会自动编译 `.mo` 文件

### 方法 3：使用命令行工具

如果您有 PHP 环境，可以使用 WordPress 提供的 `msgfmt` 工具：

```bash
# 安装 gettext 工具（包含 msgfmt）
# Ubuntu/Debian
sudo apt-get install gettext

# macOS
brew install gettext

# 编译 .mo 文件
msgfmt admin-clean-kit-zh_CN.po -o admin-clean-kit-zh_CN.mo
msgfmt admin-clean-kit-en_US.po -o admin-clean-kit-en_US.mo
```

> 若维护环境没有 GNU gettext，可用 Python `polib` 读取、写入和编译 `.po/.mo`；提交前仍须完成条目数与占位符校验。

## 验证翻译是否生效

1. 编译 `.mo` 文件后，确保它们与 `.po` 文件在同一目录
2. 在 WordPress 后台，导航到 "设置" > "常规"
3. 将 "站点语言" 设置为您要测试的语言（例如 "简体中文"）
4. 刷新页面，查看 Admin Clean Kit 的界面是否已翻译

## 如何添加新语言

1. 复制 `admin-clean-kit.pot` 文件，并重命名为 `admin-clean-kit-{locale}.po`，其中 `{locale}` 是语言代码（例如 `fr_FR` 表示法语）
2. 使用 Poedit 或其他翻译工具编辑 `.po` 文件
3. 保存文件，生成对应的 `.mo` 文件
4. 将新的 `.po` 和 `.mo` 文件上传到 `languages` 目录

## 翻译文件命名规范

WordPress 要求翻译文件遵循以下命名规范：

```
admin-clean-kit-{locale}.po
admin-clean-kit-{locale}.mo
```

其中 `{locale}` 是语言代码，格式为 `language_COUNTRY`，例如：
- `en_US` - 英文（美国）
- `zh_CN` - 中文（简体）
- `zh_TW` - 中文（繁体）
- `fr_FR` - 法语（法国）
- `de_DE` - 德语（德国）

## 故障排除

### 翻译仍未生效？

1. **检查 .mo 文件是否存在**：确保每个 `.po` 文件都有对应的 `.mo` 文件
2. **检查文件权限**：确保 `.mo` 文件可被服务器读取
3. **检查文件命名**：确保文件名符合 `admin-clean-kit-{locale}.mo` 格式
4. **检查 WordPress 语言设置**：确保您的 WordPress 站点语言设置正确
5. **清除缓存**：如果您使用了缓存插件，请清除缓存
6. **检查文本域**：确保翻译函数中的文本域为 `WPCA_TEXT_DOMAIN`

### 示例翻译函数

正确的翻译函数调用方式：

```php
// 基本翻译
__('Text to translate', WPCA_TEXT_DOMAIN);

// 直接输出翻译
_e('Text to translate', WPCA_TEXT_DOMAIN);

// 带上下文的翻译
_x('Text to translate', 'Context description', WPCA_TEXT_DOMAIN);

// 复数形式翻译
_n('Singular text', 'Plural text', $count, WPCA_TEXT_DOMAIN);

// 带上下文的复数形式翻译
_nx('Singular text', 'Plural text', $count, 'Context description', WPCA_TEXT_DOMAIN);
```

## 贡献翻译

如果您想贡献翻译，请：
1. 翻译 `.po` 文件
2. 编译生成 `.mo` 文件
3. 提交 Pull Request 到 GitHub 仓库：https://github.com/sutchan/WP-Clean-Admin

感谢您对 Admin Clean Kit 国际化的贡献！