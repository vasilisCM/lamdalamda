SCOPE: This is the GLOBAL styles stage — run once per project, not per page/frame. It scans every text style in the Figma file and maps them to the fixed utility classes below. The class names are reusable across projects; only the px values are project-specific.

You're editing \_typography.scss in a SCSS boilerplate. You have been given the desktop font sizes from the Figma text styles plus one required annotation. Your job is to map them to the existing utility classes and produce the final file.
Required inputs:

1. All text styles in the Figma file, read via MCP — scan the whole file (all frames/pages), not a single frame. Near-duplicates within ~2px of each other should be merged into one size.
   - Efficiency note: if the connected Figma MCP server exposes a dedicated styles-only tool (e.g. something like "get-file-styles", or the underlying Figma REST endpoint GET /v1/files/:key/styles), prefer it over crawling full node trees per-frame — it returns just the local text/color styles instead of every layer. As of this doc, our connected server only exposes get_figma_data (full node tree) and download_figma_images, so this isn't available yet — check again each time this stage runs, since the connected server may change.
2. A single annotation identifying the base body text size, e.g. body: 20px
3. For every desktop text style, also read its paired mobile value: the Mobile frames (e.g. "HomeMobile", "Contact Mobile") carry a second, separate set of text styles named "{same name} mobile" (space-separated, e.g. "H4 mobile", "text-l mobile", "text mobile", "text-s mobile"). Match each desktop style to its "{name} mobile" counterpart by NAME, but slot the resulting pair into the output classes by SIZE RANK per the fill rules below — never assume a Figma style name lines up with the output class of the same name (e.g. Figma's own "text-ms" and "text-s" styles do not necessarily correspond to the output .text-ms / .text-s classes; only ordinal size rank decides that).
   Class priority — always fill from the simplest name outward:
   For headings, assign in this priority order — never skip a level leaving a gap above it: heading → heading-l → heading-ml → heading-ms → heading-s → only create heading-xl if you overflow the top.
   For texts, p, .text is always the body anchor. Then fill outward: above body: text-ml → text-l / below body: text-ms → text-s
   Examples:

- 3 heading sizes → use heading, heading-l, heading-ml. Comment out heading-ms and heading-s.
- 2 text sizes above body → use text-ml, text-l. Never assign to text-ms and text-l leaving text-ml empty.
- 1 heading size → just heading. Everything else commented out.
  Mapping rules:
- The annotated body size → always p, .text — non-negotiable.
- Sizes larger than body in the text range → fill .text-ml first, then .text-l.
- Sizes smaller than body → .button first, then .text-ms, then .text-s.
- If there are no Figma sizes to fill .text-l or .text-ml, comment them out.
- Use the existing classes in this fixed order (largest to smallest):
  Class Role
  NEW .heading-xl Only create if design has a size that overflows above .heading-l
  .heading-l —
  h1, .heading-ml —
  h2, .heading Always the largest heading that has a match — fill from here first
  h3, .heading-ms —
  h4, .heading-s —
  .text-l Comment out if not needed
  .text-ml Comment out if not needed
  p, .text Always the annotated body size — non-negotiable
  .button First size below body
  .text-ms —
  .text-s Smallest — anything ≤12px collapses here, fixed value, no cross-media
  Writing rules:

1. Ignore all existing values in the boilerplate — Figma sizes are the only source of truth.
2. Desktop value in cross-media() = exact Figma size. Mobile value = the exact matching "{name} mobile" Figma style size (see Required Input 3) — do not compute a percentage. If a class has no "{name} mobile" counterpart in Figma, fall back to ~65–70% of desktop, rounded to a clean number, and note it in the summary as "no Figma mobile pair — estimated." Viewport = 1024px.
3. Keep the xxl block on every active class: cross-media(Xpx, $xxl-breakpoint, calc(Xpx \* $xxl-scale)) where X is the desktop value.
4. .text-s exception: fixed value 11px, no cross-media, only the xxl block. (No mobile pairing needed — it never varies by viewport.)
5. Commented-out classes keep their original structure but with ??px as placeholders.
6. Do not touch selectors, mixins, or structure — only font-size values and commented-out blocks.
7. Preserve // Headings and // Texts as section dividers.
8. Move .button to sit directly after p, .text in the file order.

FONT FAMILY & LOADING:
Also part of this global stage — resolve the base font-family and how it gets loaded, once per project.

1. Read the font family name directly off the Figma text styles you already scanned above (e.g. "Roboto Flex"). If more than one family is used (e.g. a separate display face for headings vs body), note both and which classes each applies to.
2. Decide the loading method:
   - GOOGLE FONTS: if the family is published on Google Fonts, add its stylesheet to `<head>` in header.php, before `<?php wp_head(); ?>` — a preconnect pair (`fonts.googleapis.com` + `fonts.gstatic.com`) followed by the actual stylesheet `<link>`. Restrict the requested weight/axis range to the weights actually used across the type scale (see the classes above) instead of pulling the font's full default range — e.g. `family=Roboto+Flex:opsz,wght@8..144,<min>..<max>&display=swap` for a variable font, where `<min>`/`<max>` are the lowest and highest `font-weight` actually seen in the scanned styles. Verify the URL actually resolves before committing to it — don't guess the family's exact query syntax.
   - LOCAL / CUSTOM FONT: if the family isn't on Google Fonts (a licensed/custom font provided as files), follow the boilerplate pattern already scaffolded (commented out) in `_font-face.scss` — place the font files in `assets/fonts/`, then uncomment/adapt whichever of the two existing patterns fits (the "Variable Font" block for a single variable file, the "Not Variable font" block for separate per-weight files), removing the `/* */` wrapper around the one you use. Don't invent a new `@font-face` structure.
3. Set the resolved font-family (with a plain fallback matching the typeface's category, e.g. `sans-serif`) on `.body` in `_global.scss` — this is the single place the base font-family is set; don't repeat it on individual classes.
4. The `icomoon` icon font block in `_font-face.scss` is unrelated to this — never touch it.

OUTPUT (in addition to the typography file edits above):

- Edit header.php's `<head>` (Google Fonts) or `_font-face.scss` + confirm files exist in `assets/fonts/` (local).
- Edit `.body`'s `font-family` in `_global.scss`.
- Note in the summary which method was used and why, and the weight range requested if Google Fonts.

EXCEPTION — main-menu text:
The Figma style "main-menu text" (and its "main-menu text mobile" pair) is NOT part of this utility-class scale and does not get a field in \_typography.scss. It's the WordPress-rendered primary nav (wp_nav_menu output — no class to hook, just the raw <a> inside .main-menu), so its font-size lives directly on the `.main-menu__list a` selector in src/sass/\_layouts.scss instead. Update only the cross-media(...) call and its xxl block there (mobile = "main-menu text mobile" size, desktop = "main-menu text" size) — do not touch the separate `@include view(md-max) { font-size: 25px; ... }` override in the same block, which is an unrelated fixed size for the collapsed full-screen mobile nav, not part of this responsive interpolation.
