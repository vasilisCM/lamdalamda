SCOPE: This is a GLOBAL stage — run once per project (alongside Stage 3 colors/typography, before the per-page Stage 1/2 work), not per page. It determines the site's core content-box widths and writes them into `_variables.scss`, where they're already consumed by `.boxed`/`.boxed-sm`/`.boxed-4k` etc. in `_utilities.scss`.

REQUIRED INPUTS:
1. Measure recurring "content column" widths across the whole file — not one frame. A content width is the span of the actual content inside a section (nav width, footer content width, a section's boxed text/image area), edge-to-edge, not counting the section's own outer side padding. Check multiple pages/sections, since a single occurrence doesn't tell you anything about what's a real sitewide box vs a one-off.
2. The boilerplate already has two fixed box roles: `$box` (primary) and `$box-sm` (secondary, narrower). Expect to find measured widths that correspond to these two — most projects settle on exactly two recurring content widths.

MAPPING RULES:
- A width only gets promoted to a variable if it recurs across **multiple distinct elements/sections** (2+). One-off widths are not global boxes.
- Merge near-duplicate widths (a few px apart — rounding/measurement noise) into a single value, same principle as the typography/color merge rules.
- Convert a measured content width to the variable value via: `$box = measured_content_width + $padding-inline` (the boxed wrapper's own `padding-inline` is applied on both sides in CSS, and the measured content width is already net of that — don't double-subtract or double-add it).
- The most structurally significant recurring width (used by header/nav/footer chrome, or the widest common content area) is `$box`. A distinctly narrower recurring width (e.g. a single-column text/article width) is `$box-sm`.
- If you find **more than two** recurring widths, only promote the two above — everything else gets ignored at the global level, no matter how many the designer produced. Flag every ignored width in the summary (with which page/section it came from). If a page genuinely needs one of the ignored widths later, handle it locally in that page's own scoped SCSS file (e.g. a one-off `max-width` inside `_home.scss`), not as a new global `$box-*` variable.
- `$box-4k` and `$box-sm-4k` are **not** measured from Figma — Figma files don't usually contain a real 4K-viewport frame to sample. They're a fixed derived multiple of their base box (the boilerplate currently uses `×2`: `$box-4k = $box * 2`, `$box-sm-4k = $box-sm * 2`). Recompute them from whatever `$box`/`$box-sm` end up being, keeping that same ×2 relationship, unless the file actually contains a dedicated 4K frame that says otherwise.

WRITING RULES:
- Edit the existing `$box`, `$box-sm`, `$box-4k`, `$box-sm-4k` values in `_variables.scss` in place — these roles already exist as placeholders; update their values, don't rename or restructure them, and don't add further `$box-*` roles.
- Don't touch `.boxed`/`.boxed-sm`/`.boxed-4k` etc. in `_utilities.scss` — they already reference these variables correctly; this stage only changes the values feeding them.

OUTPUT:
- Edit `_variables.scss` directly.
- Print a short summary: each measured width, which page/section it was seen on, which two got promoted to `$box`/`$box-sm` and why (structural chrome vs narrower text column), and which were ignored as one-offs (with where they were seen, in case a page later wants that width locally).
