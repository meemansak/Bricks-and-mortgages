#!/usr/bin/env python3
"""Package the same static homepage for GitHub Pages or Hostinger."""

from pathlib import Path
import re
from zipfile import ZIP_DEFLATED, ZipFile


project = Path(__file__).resolve().parents[1]
theme_path = Path("theme/bricks-mortgages")
theme = project / theme_path
stylesheet = theme / "style.css"
version = re.search(r"^Version: (\S+)$", stylesheet.read_text(encoding="utf-8"), re.MULTILINE).group(1)
relative_theme_url = f"./{theme_path.as_posix()}/"

def render_snapshot(filename):
    page = (project / "preview" / filename).read_text(encoding="utf-8")
    page = page.replace(f"../{theme_path.as_posix()}/", relative_theme_url)
    page = page.replace('href="homepage.html', 'href="./')
    page = page.replace(
        "</head>",
        "<style>.prototype-notice{margin:0;padding:.4rem 1rem;text-align:center;"
        "font-size:.875rem;background:#f1e9df;color:#551926;border-bottom:1px solid #dfd3c6}</style>\n</head>",
        1,
    )
    page = page.replace(
        '<div class="wp-site-blocks">',
        '<div class="wp-site-blocks">\n<p class="prototype-notice">Website preview</p>',
        1,
    )
    if f"{relative_theme_url}style.css" not in page or 'class="prototype-notice"' not in page:
        raise SystemExit(f"Expected a rendered WordPress snapshot in preview/{filename}.")
    return page


archive = project / "release" / f"bricks-mortgages-static-{version}.zip"
archive.parent.mkdir(exist_ok=True)
with ZipFile(archive, "w", compression=ZIP_DEFLATED) as package:
    package.writestr(".nojekyll", "")
    package.writestr("index.html", render_snapshot("homepage.html"))
    package.writestr("first-home-advice.html", render_snapshot("first-home-advice.html"))
    package.write(stylesheet, arcname=stylesheet.relative_to(project))
    for asset in sorted((theme / "assets").rglob("*")):
        if asset.is_file() and not asset.name.startswith("."):
            package.write(asset, arcname=asset.relative_to(project))

print(archive)
