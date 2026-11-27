# Bricks & Mortgages

Homepage prototype for the Bricks & Mortgages WordPress redesign. The remaining page templates and staging migration follow approval of the homepage direction.

[Live homepage preview](https://meemansak.github.io/Bricks-and-mortgages/) · [GitHub release downloads](https://github.com/meemansak/Bricks-and-mortgages/releases/tag/v0.2.0) · [Hostinger installation guide](docs/hostinger.md)

The block theme lives in `theme/bricks-mortgages/`. The release provides a WordPress theme ZIP and a Hostinger-ready static HTML ZIP with SHA-256 checksums. Its CSS, fonts, images and JavaScript are packaged with the theme. A self-hosted WordPress server can run the theme without Node.js.

## Review the prototype

Open `preview/homepage.html` in a browser to review the rendered homepage locally. The snapshot reads its styles, fonts, images and scripts from the theme folder. Full-page desktop and mobile screenshots are also in `preview/`. For a WordPress review, install the ZIP on a fresh, private WordPress instance under **Appearance → Themes → Add New → Upload Theme**, then activate it. Set the site language to English (New Zealand), discourage indexing, and remove the default sample post if present. Use access controls for any remote staging host.

The included Playground configuration installs the ZIP on a clean local instance. Run `./scripts/package-theme.sh` or download the theme ZIP into `release/`. With Node 24.18+ and npm 11.16+ available, run from this directory:

```sh
NODE_OPTIONS="--require=\"$PWD/preview/loopback.cjs\"" \
  npx --yes @wp-playground/cli@3.1.66 server --workers=6 --port=9465 \
  --wp=6.9.4 --php=8.3 --define WPLANG en_NZ --mount-dir "$PWD/release" /release \
  --blueprint="$PWD/preview/blueprint.json"
```

Open `http://127.0.0.1:9465/`. The instance lives for the duration of the process. This workflow uses temporary local data and a loopback-only listener. To refresh the browser-only snapshot, run `python3 scripts/export-homepage.py` while WordPress is running.

## Edit and package

- In **Appearance → Editor → Templates**, open **Front Page** to edit the homepage blocks. Header and Footer are template parts. When approved media is available, replace the image blocks and their captions, keeping the assigned block classes for layout.
- The latest resources section uses a WordPress Query Loop for the latest three published posts. A clean install falls back to three current public article links.
- Services and Tools & Guides point to homepage sections for this review. Detail links use the current public routes. Update the URLs in the relevant blocks once the staged destinations exist.
- WordPress can save template, template part, navigation and global-style edits in the database. A saved customisation can take precedence over an updated theme file. Review existing overrides in the Site Editor before updating a staging copy.
- Run `./scripts/package-theme.sh` to rebuild and verify the WordPress ZIP. Run `python3 scripts/package-static.py` to build the static ZIP. GitHub Pages publishes the unpacked static ZIP from `gh-pages`. The `main` branch holds the editable theme and packaging scripts.

The current logo was copied from the public website for this prototype. Manrope and Cormorant Garamond are self-hosted with their SIL Open Font Licences in `assets/fonts/`. The portrait and guide cover remain labelled placeholders.

Create and publish a WordPress page with the slug `first-home-advice` to enable the sample service page and connect the first service card. WordPress uses the theme’s matching page template. The preview Blueprint creates this page during setup.
