# Wiki 内容源

> **适用基线**：1.10.7　|　**更新日期**：2026-12-09　|　**状态**：Wiki 源文件说明
> Wiki 页面源文件位于仓库 `docs/wiki/`；开发规范唯一权威来源是 [`../../.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)。

本目录保存 GitHub Wiki 页面源文件：

- `Home.md` — 首页
- `Installation.md` — 安装
- `Configuration.md` — 配置说明
- `FAQ.md` — 常见问题
- `Troubleshooting.md` — 故障排除
- `README.md` — 本说明

中文显示名为「后台优化」，英文品牌为 Admin Clean Kit；设置入口为「设置 > Clean Admin / 后台优化」。页面内容与 1.10.7 代码事实保持一致。

GitHub Wiki 是独立 Git 仓库，且 REST API 不提供“创建首页”端点。仓库启用 Wiki 后，需要先在网页端创建任意首页，之后才能通过 `sutchan/WP-Clean-Admin.wiki.git` 克隆、提交并推送本目录内容。发布步骤：

```bash
git clone https://github.com/sutchan/WP-Clean-Admin.wiki.git wiki
cp docs/wiki/*.md wiki/
cd wiki
git add .
git commit -m "docs(wiki): publish Admin Clean Kit help pages"
git push
```

如果只想更新单页，可直接在 GitHub Wiki 页面编辑对应的 `Home`、`Installation`、`Configuration`、`FAQ`、`Troubleshooting` 页面；发布前请同步更新本目录源文件。
