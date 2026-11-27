#!/usr/bin/env python3
"""Save the rendered WordPress homepage for a browser-only local review."""

import argparse
import re
from pathlib import Path
from urllib.request import urlopen

PREVIEW = "http://127.0.0.1:9465"
THEME_URL = f"{PREVIEW}/wp-content/themes/bricks-mortgages/"
THEME_PATH = "../theme/bricks-mortgages/"
parser = argparse.ArgumentParser()
parser.add_argument("rendered_file", nargs="?", type=Path)
parser.add_argument("--service", action="store_true")
args = parser.parse_args()
filename = "first-home-advice.html" if args.service else "homepage.html"
path = "/first-home-advice/" if args.service else "/"
output = Path(__file__).resolve().parents[1] / "preview" / filename

if args.rendered_file:
    page = args.rendered_file.read_text(encoding="utf-8")
else:
    with urlopen(PREVIEW + path, timeout=10) as response:
        page = response.read().decode("utf-8")

marker = "bm-service-landing" if args.service else "Mortgage advice "
if marker not in page or THEME_URL not in page:
    raise SystemExit("Expected the rendered Bricks & Mortgages WordPress page.")

# Core block and typography styles are already inline in the WordPress output.
page = re.sub(
    r"<link\b[^>]*\brel=['\"](?:dns-prefetch|alternate|canonical|shortlink|https://api\.w\.org/|EditURI)['\"][^>]*>\n?",
    "",
    page,
    flags=re.IGNORECASE,
)
page = re.sub(r'<script\b[^>]*\btype=["\'](?:speculationrules|module)["\'][^>]*>.*?</script>\n?', "", page, flags=re.DOTALL)
page = re.sub(r'<script\b[^>]*\bid=["\']wp-emoji-settings["\'][^>]*>.*?</script>\n?', "", page, flags=re.DOTALL)
page = re.sub(r'\?ver=[\w.]+(?=["\'])', "", page)
page = re.sub(r"/\*# sourceURL=.*?\*/", "", page)
page = page.replace(THEME_URL, THEME_PATH)
anchor_base = "homepage.html" if args.service else ""
page = page.replace(f'href="{PREVIEW}/#', f'href="{anchor_base}#')
page = page.replace(f'{PREVIEW}/first-home-advice/', 'first-home-advice.html')
page = page.replace(f'href="{PREVIEW}/"', 'href="homepage.html"')
page = re.sub(r'<html lang="en-US">', '<html lang="en-NZ">', page, count=1)
page = page.replace("<head>", "<head>\n<!-- Rendered homepage snapshot for local design review. -->", 1)
if PREVIEW in page:
    raise SystemExit("The snapshot still refers to the running WordPress server.")

output.write_text(page, encoding="utf-8")
print(output)
