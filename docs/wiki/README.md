# Wiki 内容源

本目录保存 GitHub Wiki 页面源文件：

- `Home.md` — 首页
- `Installation.md` — 安装
- `Configuration.md` — 配置说明
- `FAQ.md` — 常见问题
- `Troubleshooting.md` — 故障排除

GitHub Wiki 是独立 Git 仓库，且 REST API 不提供“创建首页”端点。仓库启用 Wiki 后，需要先在网页端创建任意首页，之后才能通过 `sutchan/WP-Clean-Admin.wiki.git` 克隆、提交并推送本目录内容。发布步骤：

```bash
git clone https://github.com/sutchan/WP-Clean-Admin.wiki.git wiki
cp docs/wiki/*.md wiki/
cd wiki
git add .
git commit -m "docs(wiki): publish WP Clean Admin help pages"
git push
```

如果只想更新单页，可直接在 GitHub Wiki 页面编辑对应的 `Home`、`Installation`、`Configuration`、`FAQ`、`Troubleshooting` 页面。
