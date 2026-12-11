# Documentation Index and Writing Conventions (English)

> **Applies to**: 2.0.1  |  **Last updated**: 2026-12-11  |  **Status**: Meta standard
> This is the English mirror of [`README.md`](README.md), the index and metadata standard for the `docs/` directory. Development standards (coding, naming, commits, branching, review) live **solely** in [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md); this document does not duplicate them. The former root `CONTRIBUTING.md` has been removed and must not be restored or referenced.
> Every current document carries a table of contents, an applicable baseline, a status label and a version-control table at the end; historical snapshots are the only exception. The version comes solely from the root `VERSION`; documentation-only changes go to the root `CHANGELOG.md [Unreleased]` and never bump the plugin version.
> The Simplified Chinese originals remain the **authoritative** source. When the two diverge, the Chinese version wins; English mirrors must be updated in the same change that touches the Chinese original.

---

## 1. Documentation Map

### 1.1 Repository Root (Authoritative Documents)

| File | Audience | Responsibility | Status |
|------|----------|----------------|--------|
| [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) | Contributors / AI assistants | **Single source of truth for development standards**: coding style, naming conventions, directory layout, commit format, branching, code review, testing, versioning and release | Authoritative |
| [`README.md`](../README.md) | Users | Feature overview, installation, usage, FAQ | User documentation |
| [`README.en.md`](../README.en.md) | English users | English mirror of `README.md`; feature list and version must stay in sync | User documentation |
| [`DEVELOPMENT.md`](../DEVELOPMENT.md) | Developers | Environment setup and common commands (quick reference) | Quick reference |
| [`AGENTS.md`](../AGENTS.md) | AI assistants | Working guidelines, directory boundaries, spec and proposal flow | Assistant instructions |
| [`CHANGELOG.md`](../CHANGELOG.md) | Everyone | **Single source of truth for version history** | Authoritative |
| [`LICENSE`](../LICENSE) | Everyone | GPLv2 or later | Authoritative |

### 1.2 `docs/` (Engineering Documentation)

> There are **8** current `.en.md` mirrors: `README.en.md`, `user-guide.en.md`, `installation-guide.en.md`, `faq-troubleshooting.en.md`, `api-reference.en.md`, `overview.en.md`, `overview-modules.en.md` and `optimizations.en.md`. The Chinese originals are authoritative; each mirror follows its original section by section, and any change to a Chinese original must update the English mirror in the same change.

| File | Responsibility | Status |
|------|----------------|--------|
| `README.md` (this file's Chinese original) | Documentation index, writing format, terminology and status-labeling rules | Meta standard |
| `README.en.md` (this file) | English mirror of the documentation index | Meta standard (EN, 1 of 8) |
| `tasks.md` | Active / backlog task list (6 open items) | Unfinished items only |
| `tasks-done.md` | Archive of completed tasks and historical progress logs | Append-only; keeps the main list compact |
| [`项目概述.md`](项目概述.md) / [`overview.en.md`](overview.en.md) | Background, goals, technology stack, architecture design, directory tour | Current (ZH / EN) |
| [`安装部署指南.md`](安装部署指南.md) / [`installation-guide.en.md`](installation-guide.en.md) | Environment requirements, installation and configuration, multi-environment setups, verification | Current (ZH / EN) |
| [`功能模块说明.md`](功能模块说明.md) / [`overview-modules.en.md`](overview-modules.en.md) | Per-module core features, business flow diagrams and key logic | Current (ZH / EN) |
| [`API接口文档.md`](API接口文档.md) / [`openapi.yaml`](openapi.yaml) | HTTP interface: path / method / parameters / responses / error codes / examples; OpenAPI 3.1 machine-readable contract (5 registered AJAX actions) | Current (ZH; `openapi.yaml` is language-neutral) |
| [`user-guide.md`](user-guide.md) / [`user-guide.en.md`](user-guide.en.md) | Roles and capabilities, operation flow diagrams, step-by-step procedures | Current (ZH / EN) |
| [`video-tutorial.md`](video-tutorial.md) | Video tutorial script and storyboard: episode plan, narration, on-screen actions and asset checklist (T015) | Current (no English mirror) |
| [`FAQ与故障排除.md`](FAQ与故障排除.md) / [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) | Frequently asked questions, troubleshooting matrix, diagnostics, emergency recovery | Current (ZH / EN) |
| [`优化建议.md`](优化建议.md) / [`optimizations.en.md`](optimizations.en.md) | Code / architecture / performance / UX evaluation with 12 optimization proposals (background, plan, impact, priority, implementation status) | Evaluation (12 implemented; coverage/multisite verification still open) |
| [`api-reference.md`](api-reference.md) / [`api-reference.en.md`](api-reference.en.md) | Quick reference for global functions, filters, options and core classes (T014) | Quick reference; the OpenAPI documents above are authoritative for the HTTP contract |
| [`版本管理规范.md`](版本管理规范.md) | Root `VERSION` as single version source, managed declarations, update flow, freeze scope and validation | Authoritative |
| [`测试计划.md`](测试计划.md) | Full test strategy: scope, layers, environment and tooling, functional/compatibility/security/performance, boundaries, acceptance, defects and regression, case organization and reporting | Authoritative |
| [`临时文件管理规范.md`](临时文件管理规范.md) | Temporary-file directory, naming and cleanup conventions | Quick reference — ZH only |
| [`SEO-GEO.md`](SEO-GEO.md) | GitHub repository SEO/GEO baseline, keywords, structured content, checks and impact evaluation | Current |
| [`seo-after-20261207.json`](seo-after-20261207.json) | Post-optimization SEO/GEO check snapshot | Evidence snapshot |
| [`releases/`](releases/) | Structured release-note sources for published versions | Release records |
| [`wiki/`](wiki/) | GitHub Wiki content source (Home / Installation / Configuration / FAQ / Troubleshooting) | Wiki content source |

### 1.3 Other Directories

| Directory | Contents | Rules |
|-----------|----------|-------|
| [`specs/`](specs/) | Feature specs (formerly `openspec/specs/`, 2.0.0 baseline) | Spec baseline; current implementation lives in `AdminKitChan/includes/modules/` |
| [`changes/`](changes/) | Change proposals (formerly `openspec/changes/`) | Proposal records; move to `archive/` when complete |
| [`docs/archive/`](archive/) | Archived specs and old proposals (formerly `openspec/archive/`) | **Read-only history** — not current facts |
| [`project.md`](project.md) / [`spec-config.yaml`](spec-config.yaml) / [`spec-changelog.md`](spec-changelog.md) | Former OpenSpec project context, tool config and spec changelog | Historical snapshot/config; spec changelog no longer maintained |
| [`archive/`](../archive/) | Legacy dead code archived in 1.9.12 (`legacy-includes-1.9.12/`) | **Read-only** — never reference, modify or copy back into the plugin |
| [`.github/`](../.github/) | CI workflows, PR/Issue templates, community health files (`SECURITY.md`, `SUPPORT.md`, `CODE_OF_CONDUCT.md`, `FUNDING.yml`), `CODEOWNERS`, `dependabot.yml`, `copilot-instructions.md` | Process configuration |

> Directory boundaries and the hard constraint "the plugin directory holds runtime code only" are defined in `AGENTS.md` §2 and `.github/CONTRIBUTING.md` §2.

### 1.4 Recommended Reading Paths

| Reader | Path |
|--------|------|
| Site administrators | [`用户操作指南`](user-guide.md) → [`安装部署指南`](安装部署指南.md) → [`FAQ与故障排除`](FAQ与故障排除.md) |
| Developers / extension authors | [`项目概述`](项目概述.md) → [`功能模块说明`](功能模块说明.md) → [`API接口文档`](API接口文档.md) + [`openapi.yaml`](openapi.yaml) |
| Contributors / AI assistants | [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) → this index → [`tasks.md`](tasks.md) → [`优化建议.md`](优化建议.md) |
| English readers | this file → [`user-guide.en.md`](user-guide.en.md) → [`installation-guide.en.md`](installation-guide.en.md) → [`faq-troubleshooting.en.md`](faq-troubleshooting.en.md) → [`api-reference.en.md`](api-reference.en.md) → [`overview.en.md`](overview.en.md) |

---

## 2. Document Writing Format (Uniform)

1. **Headings**: ATX (`#`), continuously numbered sections, **no duplicate numbering within one document**; `##` is a top-level section, `###` a subsection.
2. **Language**: Simplified Chinese is primary. English documents use the `<original-name>.en.md` naming convention (e.g. `user-guide.en.md`) and mirror the Chinese original section by section. Technical identifiers (class names, function names, paths, commands) use inline code backticks.
3. **Path references**: use repository-root-relative paths written as `` `AdminKitChan/includes/autoload.php:46` `` (path:line). Never reference paths that no longer exist.
4. **Tables**: used for lists, mappings and status comparisons; headers and separator rows must be complete; status values are standardized to `待办` / `进行中` / `已完成` / `阻塞` (todo / in progress / done / blocked).
5. **Task lists**: use `- [ ]` / `- [x]`; `docs/tasks.md` holds unfinished items only. Completed items and historical progress logs move to `docs/tasks-done.md`; the main list must not retain a historical progress-log section.
6. **Code blocks**: must declare a language (`php`, `bash`, `json`, `text`); commands run at the repository root by default, and must state `cd AdminKitChan` explicitly when they need to run inside `AdminKitChan/`.
7. **OPENSPEC markers are retired**: the former `openspec/` directory has been merged into `docs/`; all documents follow this format section and **must not** use `<!-- OPENSPEC:START -->` / `<!-- OPENSPEC:END -->`.
8. **File naming**: dated snapshots use `name_YYYYMMDD.md`; stable documents use fixed names. Historical files keep their original names and are never renamed.
9. **Encoding**: UTF-8 without BOM, LF line endings, trailing newline preserved.

---

## 3. Version and Status Labels (Mandatory)

- Every document header uses a blockquote (`>`) carrying `适用基线` (applicable baseline — the current plugin version), `更新日期` (last updated) and, where relevant, `状态` (authoritative / historical snapshot / in progress).
- The version must match the root `VERSION` (the plugin header `Version:` and `WPAK_VERSION` are derived declarations); **never hard-code an outdated version** in a document as "the current version".
- When a historical document mentions an older version (e.g. 1.8.3), it must also be labeled "historical baseline snapshot, does not reflect the current state" and marked as a historical snapshot in the §1 index.
- When referring to a specific commit, use the short hash (e.g. `5fd486d`); version history belongs in `CHANGELOG.md` only — other documents link to it instead of copying it.
- Standard status vocabulary: authoritative, quick reference, user documentation, assistant instructions, historical snapshot, in progress, todo, done, blocked, read-only.

---

## 4. Terminology Consistency

The complete glossary lives in `.github/CONTRIBUTING.md` §10. Summary (left column is the required wording, right column lists outdated wording to avoid):

| Required wording | Avoid / outdated wording |
|------------------|--------------------------|
| Authoritative system (or the `modules/` system) | "new modular architecture (recommended)", "dual-system copies" |
| Archive layer (or `archive/`) | "legacy class files (backward compatible)", "traditional layer" |
| Task trait / composed trait | "sub-modules", "trait inside trait" |
| Governance split | the generic term "refactoring" |
| Bootstrap main file | "Core class" (when referring to `admin-kit-chan.php`) |
| Version source (root `VERSION`; derived: plugin header `Version:` + `WPAK_VERSION`) | each file maintaining its own version number |

---

## 5. Documentation Update Sync Checklist

After changing code, check whether documentation needs syncing using the table below (see `.github/CONTRIBUTING.md` §9.2 for details):

| Change type | Documents that must be updated |
|-------------|------------------------------|
| Version bump | Edit only the root `VERSION`, then run `php tools/version-sync.php --write`; derived plugin header / `WPAK_VERSION`, `readme.txt`, `README.md`/`README.en.md`, language file headers, `@version` and governance-document baselines are synced automatically. Add a version section to `CHANGELOG.md` manually. Documentation-only changes do not bump the version. See [`版本管理规范.md`](版本管理规范.md) |
| Directory layout change | `.github/CONTRIBUTING.md` §2, `DEVELOPMENT.md`, `AGENTS.md` §2, this file §1, `AdminKitChan/includes/modules/README.md` |
| New or changed public API | `CHANGELOG.md`, the matching `docs/specs/<feature>/spec.md` |
| Completed governance split | `docs/tasks.md` (move out) → `docs/tasks-done.md` (archive). Completed tasks and historical progress logs follow the same path; update `CHANGELOG.md` |
| CI / branching policy change | `.github/workflows/ci.yml`, `.github/CONTRIBUTING.md` §6/§7, `docs/tasks.md` |
| New or changed English mirror | The matching `.en.md` file of the Chinese original (including the "applicable baseline" header and the trailing version-control table); when adding a Chinese document, register the English mirror status in this file §1.2 |

---

## 6. Spec and Proposal Flow (Former OpenSpec, Merged into docs)

> The standalone `openspec/` directory has been removed; the former `openspec/AGENTS.md` and `openspec/README.md` content is merged here. Spec and proposal documents follow §2 of this index and **must not** use `<!-- OPENSPEC:START -->` / `<!-- OPENSPEC:END -->` markers.

| Path | Purpose | Status |
|------|---------|--------|
| [`specs/`](specs/) | Established feature specs (2.0.0 baseline) | Requirements/design baseline; OpenAPI is authoritative for HTTP |
| [`changes/`](changes/) | Open change proposals | Proposal records |
| [`archive/`](archive/) | Archived specs and old proposals | Read-only history |
| [`project.md`](project.md) | Former OpenSpec project context | 1.9.17 historical snapshot |
| [`spec-config.yaml`](spec-config.yaml) | Spec-driven tool configuration | Configuration |
| [`spec-changelog.md`](spec-changelog.md) | Spec document change history | No longer maintained |

### 6.1 Writing Format

1. Use ATX headings with continuous numbering; never duplicate a number within one document. Status values: `待办` / `进行中` / `已完成` / `阻塞`.
2. Put the applicable baseline and update date in a leading blockquote; mark historical baselines explicitly.
3. Use lowercase hyphenated directory names; dated snapshots use `name_YYYYMMDD.md` and keep historical filenames.
4. Use repository-root-relative paths; never present archived layers or deleted paths as current.
5. Follow the terminology in [`.github/CONTRIBUTING.md §10`](../.github/CONTRIBUTING.md); full format rules are in §2 of this index.

### 6.2 Change Flow

1. For new features or breaking changes, create `proposal.md` and `tasks.md` under `docs/changes/<change-name>/`, adding `design.md` or spec increments when needed.
2. After approval, write or update `docs/specs/<feature>/`; implement the change and run the [`.github/CONTRIBUTING.md §7`](../.github/CONTRIBUTING.md) checklist.
3. Record functional changes in the root `CHANGELOG.md`; documentation-only changes do not bump the plugin version and go to `[Unreleased]`.
4. Move completed proposals to `docs/archive/`; do not leave them in `changes/`.

### 6.3 Pre-commit Checklist

- [ ] All path references are valid; the deleted `openspec/` directory is not referenced as current
- [ ] Retired OPENSPEC markers are not used
- [ ] Historical baselines are marked and archived content is not presented as current
- [ ] Documentation-only changes are recorded in root `CHANGELOG.md [Unreleased]` without a version bump

---

## 7. Known Historical Deviations (Already Reconciled)

| Location | Historical deviation | Resolution |
|----------|----------------------|------------|
| `DEVELOPMENT.md` | Referenced non-existent `prototype/php/`, `prototype/ui/`, `USE_MOCK`, `Core::init_modules()` | Rewritten against the current code |
| `AGENTS.md` | Two `## 3.` headings, §5.2 claiming every document needs OPENSPEC markers, §7 module table listing archived legacy class names | Corrected |
| `.github/PULL_REQUEST_TEMPLATE.md` | Referenced `CONTRIBUTING.md`, which did not exist at the time | File created; the latest commit moved the standard to `.github/CONTRIBUTING.md` and deleted the root copy, and the template reference was synced |
| `README.md` / `README.en.md` / `SECURITY.md` / former `openspec/AGENTS.md` (removed, content merged into §6) | Inconsistent historical version labels (1.9.13 / 1.9.10 / 1.8.x / 1.8.5) | Unified to 1.9.14 on 2026-11-07, then kept in sync with each release (current baseline 2.0.0) |
| `AdminKitChan/includes/modules/README.md` | Described non-existent `frontend/`, `admin/ajax/` and `Core::init_modules()` | Rewritten against the actual directories |
| `.github/workflows/ci.yml` | Triggered on a non-existent `develop` branch | Aligned to `main` + PRs |
| `docs/设计规范_20260808.md`, `docs/审计报告_20260808.md` | Based on the 1.8.3 baseline, describing an obsolete prototype layout | Deleted on 2026-11-25 (content had become invalid and no longer matched the current code); this index no longer references them |

---

## 8. Document Version Control

| Document version | Applies to plugin version | Date | Maintainer | Summary |
|------------------|---------------------------|------|------------|---------|
| 1.6 | 2.0.0 | 2026-12-11 | Tanox | Clarified that `tasks-done.md` archives both completed tasks and historical progress logs, and that the main list must not retain a historical progress-log section (documentation-only, no version bump) |
| 1.5 | 2.0.0 | 2026-12-10 | Tanox | `插件提交规范.md`（Plugin Submission Guidelines）raised to 1.5: restored the inline ignores for the migration-layer `rename()` and the `wpca_update_settings` compatibility bridge, bringing the packaged plugin back to 0 ERROR / 0 WARNING; `Tested up to` raised to 7.2 after testing; documentation-only, no version bump |
| 1.4 | 1.11.2 | 2026-12-10 | Tanox | Synced to the 2.0.0 baseline (Admin Kit Chan / admin-kit-chan, 108/431, 147/0, 151/0, Plugin Check 0 findings); documentation-only, no version bump |
| 1.3 | 1.10.7 | 2026-12-09 | Tanox | Authoritative standard changed to `.github/CONTRIBUTING.md` (root copy deleted); de-duplicated the document map, registered all 8 English mirrors and the version/temporary-file spec rows, and synced the 1.10.7 verification baseline (documentation-only, no version bump) |
| 1.2 | 1.10.6 | 2026-12-09 | Tanox | Merged the former `openspec/` into `docs/specs`, `docs/changes` and `docs/archive`, retired OPENSPEC markers, and added §6 Spec and Proposal Flow |
| 1.1 | 1.9.19 | 2026-12-06 | Tanox | Version labels and sync rules now derive from the root `VERSION`; document index records the version management specification |
| 1.0 | 1.9.18 | 2026-11-25 | Tanox | English mirror of the documentation index: documentation map, writing format, version and status labels, terminology, sync checklist and historical deviations |
