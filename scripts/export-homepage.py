#!/usr/bin/env python3
"""Save the rendered WordPress homepage for a browser-only local review."""

import re
import sys
from pathlib import Path
from urllib.request import urlopen

PREVIEW = "http://127.0.0.1:9465"
THEME_URL = f"{PREVIEW}/wp-content/themes/bricks-mortgages/"
THEME_PATH = "../theme/bricks-mortgages/"
OUTPUT = Path(__file__).resolve().parents[1] / "preview" / "homepage.html"

if len(sys.argv) == 2:
    page = Path(sys.argv[1]).read_text(encoding="utf-8")
else:
    with urlopen(PREVIEW, timeout=10) as response:
        page = response.read().decode("utf-8")

if "bm-hero-title" not in page or THEME_URL not in page:
    raise SystemExit("Expected the rendered Bricks & Mortgages Playground homepage.")

# Core block and typography styles are already inline in the WordPress output.
page = re.sub(
    r"<link\b[^>]*\brel=['\"](?:dns-prefetch|alternate|https://api\.w\.org/|EditURI)['\"][^>]*>\n?",
    "",
    page,
    flags=re.IGNORECASE,
)
page = re.sub(r'<script\b[^>]*\btype=["\'](?:speculationrules|module)["\'][^>]*>.*?</script>\n?', "", page, flags=re.DOTALL)
page = re.sub(r'<script\b[^>]*\bid=["\']wp-emoji-settings["\'][^>]*>.*?</script>\n?', "", page, flags=re.DOTALL)
page = re.sub(r'\?ver=[\w.]+(?=["\'])', "", page)
page = re.sub(r"/\*# sourceURL=.*?\*/", "", page)
page = page.replace(THEME_URL, THEME_PATH)
page = page.replace(f'href="{PREVIEW}/#', 'href="#')
page = page.replace(f'href="{PREVIEW}/"', 'href="homepage.html"')
page = re.sub(r'<html lang="en-US">', '<html lang="en-NZ">', page, count=1)
page = page.replace("<head>", "<head>\n<!-- Rendered homepage snapshot for local design review. -->", 1)
if PREVIEW in page:
    raise SystemExit("The snapshot still refers to the running WordPress server.")

OUTPUT.write_text(page, encoding="utf-8")
print(OUTPUT)
