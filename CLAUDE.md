# CLAUDE.md — Concept Maniax WordPress boilerplate

Custom WordPress theme (no child theme). Content comes from ACF fields only. **No Gutenberg**, so never add block code.

## How this repo reaches the server
- The repo root **is** the theme folder.
- Every push to `main` is deployed automatically to the staging server via a Plesk webhook. What's in `main` is what's on staging.
- The server does **no build step**. Compiled files (`src/css/*.css`, `dist/*.bundle.js`) must be committed.

## Git rules
- Work directly on `main`. At the end of every task: commit → push to `main`.
  If pushing to `main` is refused, open a PR to `main` and tell the user.
- Pull/rebase before pushing. Someone else may have pushed in the meantime.
- Small, clear commit messages (English).
- Never commit secrets or local tooling: `.vscode/sftp.json`, `.virgo-ftp.json`, `.env`, `node_modules/`.

## Build before every commit
Run `npm install` first if `node_modules/` is missing.
- SCSS changed → `npx sass src/sass/:src/css/ --no-source-map`
- JS changed → `npx webpack --config webpack.config.js --no-watch`
  (the config has `watch: true`, so the flag is required or the command never exits)

## Structure conventions
- Page templates in the root (`about.php`, `contact.php`, …), reusable parts in `components/`, AJAX endpoints in `api/`.
- New page JS → add an entry in `webpack.config.js` **and** enqueue it conditionally in `functions.php`.
- New page SCSS → `src/sass/_<page>.scss` + `@import` in `main.scss`.
- Utilities/typography/colors already exist in `_utilities.scss`, `_typography.scss`, `_variables.scss`. Reuse them before writing new CSS.
- ACF field groups → `acf-json/<page>.json`. `assets/data/acf-accordion-carousel-gallery-tabs.json` is read-only reference.
- WooCommerce is off by default (commented out in `functions.php` and `webpack.config.js`). Enable only when the project needs it.

## Figma → code workflow (Figma MCP)
Before each stage, read its file **in full** and follow it exactly. These files are the source of truth. This section is just the order.

**Global, once per project** (any order):
1. `stage-3-typography.md`
2. `stage-3-colors.md`
3. `stage-3-boxes.md`
4. `stage-4-global-options.md`

**Per page**, in this order:
1. `stage-1-acf.md` → ACF JSON
2. `stage-2-markup.md` → template markup
3. `stage-css-application.md` → classes + page SCSS

`figma-naming-guide.md` is the designer-facing guide to layer names and tags (`[skip]`, `[wp:*]`, `[component:*]`). Use it to interpret the Figma file.

## Talking to the user
- Users may be designers, not developers. Reply in **Greek**, in plain language, with no git jargon.
- After each task, say briefly what changed and that it will be on staging a few seconds after the push.
- If something is unclear in the Figma file, ask instead of guessing.
