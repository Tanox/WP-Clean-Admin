#!/usr/bin/env python3
"""Repository SEO/GEO check for sutchan/Admin-Kit-Chan.

Usage:
  python tools/repo_seo_check.py --owner sutchan --repo Admin-Kit-Chan \
    --output docs/seo-after-20261207.json

Exit code 0 means every check passed. GITHUB_TOKEN is optional but raises the
API rate limit; unauthenticated calls may hit the 60-request/hour limit.
"""

from __future__ import annotations

import argparse
import json
import os
import sys
from pathlib import Path

from repo_seo_lib import run


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--owner", default="sutchan")
    parser.add_argument("--repo", default="Admin-Kit-Chan")
    parser.add_argument("--token", default=os.getenv("GITHUB_TOKEN"))
    parser.add_argument("--output", default="")
    args = parser.parse_args()

    report = run(args.owner, args.repo, args.token)
    text = json.dumps(report, ensure_ascii=False, indent=2)
    if args.output:
        Path(args.output).write_text(text + "\n", encoding="utf-8")
    print(text)
    return 0 if report["passed"] == report["total"] else 1


if __name__ == "__main__":
    sys.exit(main())
