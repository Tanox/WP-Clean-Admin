#!/usr/bin/env python3
"""GitHub repository SEO/GEO checks for sutchan/Admin-Kit."""

from __future__ import annotations

import base64
import json
import urllib.error
import urllib.request
from datetime import datetime, timezone

API = "https://api.github.com"
REQUIRED_TOPICS = {
    "wordpress",
    "wordpress-plugin",
    "wordpress-admin",
    "admin-cleanup",
    "menu-manager",
    "performance",
    "security",
    "diagnostics",
    "database",
    "php",
}
README_SECTIONS = ["项目简介", "项目速览", "核心功能", "安装", "常见问题", "相关链接", "许可证"]
README_KEYWORDS = ["WordPress 后台", "菜单管理", "性能", "安全", "诊断"]
COMMUNITY_FILES = [
    ".github/CODE_OF_CONDUCT.md",
    ".github/CONTRIBUTING.md",
    ".github/SECURITY.md",
    ".github/SUPPORT.md",
    ".github/PULL_REQUEST_TEMPLATE.md",
]


def request(url: str, token: str | None = None):
    headers = {
        "Accept": "application/vnd.github+json",
        "User-Agent": "admin-kit-seo-check",
        "X-GitHub-Api-Version": "2022-11-28",
    }
    if token:
        headers["Authorization"] = f"Bearer {token}"
    req = urllib.request.Request(url, headers=headers)
    with urllib.request.urlopen(req, timeout=20) as response:
        raw = response.read()
        if "application/json" in response.headers.get("Content-Type", ""):
            return json.loads(raw.decode("utf-8"))
        return raw


def content_text(owner: str, repo: str, path: str, token: str | None) -> str:
    payload = request(f"{API}/repos/{owner}/{repo}/contents/{path}", token)
    if isinstance(payload, dict) and payload.get("content"):
        return base64.b64decode(payload["content"]).decode("utf-8", errors="replace")
    return ""


def url_ok(url: str) -> bool:
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "admin-kit-seo-check"})
        with urllib.request.urlopen(req, timeout=15) as response:
            return 200 <= response.status < 400
    except Exception:
        return False


def add(checks: list[dict], check_id: str, ok: bool, detail: str) -> None:
    checks.append({"id": check_id, "ok": bool(ok), "detail": detail})


def run(owner: str, repo: str, token: str | None) -> dict:
    checks: list[dict] = []
    repository = request(f"{API}/repos/{owner}/{repo}", token)
    description = (repository.get("description") or "").lower()
    topics = set(request(f"{API}/repos/{owner}/{repo}/topics", token).get("names") or [])
    latest = request(f"{API}/repos/{owner}/{repo}/releases/latest", token)
    readme = content_text(owner, repo, "README.md", token)

    add(checks, "public_repository", not repository.get("private"), "repository is public")
    add(
        checks,
        "description_keywords",
        all(word in description for word in ("wordpress", "cleanup", "menu", "performance", "security")),
        f"{len(description)} chars; WordPress/cleanup/menu/performance/security",
    )
    add(checks, "topics_count", len(topics) >= 12, f"{len(topics)} topics")
    missing = sorted(REQUIRED_TOPICS - topics)
    add(checks, "required_topics", not missing, "missing: " + (", ".join(missing) or "none"))
    add(
        checks,
        "homepage_live",
        bool(repository.get("homepage")) and url_ok(repository["homepage"]),
        repository.get("homepage") or "empty",
    )
    add(
        checks,
        "license",
        (repository.get("license") or {}).get("spdx_id") == "GPL-2.0",
        str((repository.get("license") or {}).get("spdx_id")),
    )
    add(checks, "wiki_enabled", bool(repository.get("has_wiki")), f"has_wiki={repository.get('has_wiki')}")
    missing_sections = [section for section in README_SECTIONS if f"## {section}" not in readme]
    add(checks, "readme_structure", not missing_sections, "missing: " + (", ".join(missing_sections) or "none"))
    missing_words = [word for word in README_KEYWORDS if word not in readme]
    add(checks, "readme_keywords", not missing_words, "missing: " + (", ".join(missing_words) or "none"))
    release_body = latest.get("body") or ""
    add(
        checks,
        "release_notes",
        len(release_body) >= 200 and not release_body.strip().startswith("**Full Changelog**"),
        f"release {latest.get('tag_name')}; {len(release_body)} chars",
    )

    for path in COMMUNITY_FILES + ["llms.txt", "CITATION.cff"]:
        try:
            present = bool(content_text(owner, repo, path, token))
        except urllib.error.HTTPError:
            present = False
        prefix = "community_file:" if path.startswith(".github/") else "geo_file:"
        add(checks, prefix + path, present, path)

    passed = sum(1 for item in checks if item["ok"])
    return {
        "repository": f"{owner}/{repo}",
        "generated_at_utc": datetime.now(timezone.utc).isoformat(),
        "passed": passed,
        "total": len(checks),
        "checks": checks,
    }
