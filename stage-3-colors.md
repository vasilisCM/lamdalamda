SCOPE: This is a GLOBAL stage — run once per project (alongside Stage 3 typography, before the per-page Stage 1/2 work), not per page/frame. It scans the Figma file for the project's color palette and maps it to `$variables` in `_variables.scss` plus matching text/background utility classes in `_utilities.scss`. Order relative to stage-3-typography.md doesn't matter — run either first.

REQUIRED INPUTS:
1. First, check whether the Figma file has a dedicated palette/legend frame — look for a top-level frame named something like "Color-Palette", "Colors", "Style Guide", etc. (scan all canvases/pages, not just the main site canvas — it's often kept separate, e.g. alongside the page frames rather than inside them). This is the preferred, authoritative source: designers who make one intend it to be the single source of truth for role → color mapping, and its labels tell you the ROLE directly instead of you having to infer it.
   - These legend frames are usually built from swatch rectangles + adjacent text labels, but the swatch block itself is frequently a flattened/grouped vector (returns as a single IMAGE-SVG node with no readable child fills via the data API). When that happens, use `download_figma_images` to export the swatch node as a PNG, then sample pixel colors from it directly (e.g. a small script reading the image, one sample point per labeled row/column) rather than guessing from the rendered image by eye.
   - Match each swatch to its label by position (same row/column ordering as the label text block sitting next to it).
2. If no such legend frame exists anywhere in the file, fall back to scanning fills across every frame (all canvases, all top-level page frames — same "whole file, not one frame" principle as stage-3-typography.md's efficiency note: prefer a styles-only endpoint over crawling full node trees if the connected MCP server ever exposes one).
   - Without a legend, use judgment to separate:
     - STRUCTURAL colors — repeated across chrome shared by multiple sections/pages (headers, footers, nav, dividers, section backgrounds, buttons/CTAs, link states). These are real design tokens → promote them.
     - CONTENT/DECORATIVE colors — appear only inside one specific card/repeater instance or one-off illustration (e.g. a different accent color per demo card). These are NOT global tokens → do not promote to `_variables.scss`; flag them in the summary instead as "decorative/per-item — not promoted."
   - Merge near-duplicate hex values (small perceptual distance) into a single color, same principle as stage-3-typography.md's ~2px merge rule for text sizes.
3. A second, distinctly-labeled swatch legend tied to content taxonomy/category terms (e.g. a "Species Colors" block with one swatch per taxonomy term) is a DIFFERENT kind of system — a data-linked color map, not a global utility color. Do not fold these into `_variables.scss`/`_utilities.scss`. Flag them separately and stop — do not invent the SCSS map or slugs yourself; the term slugs need to come from the user or the actual WordPress taxonomy terms, not be guessed from the Greek/English label text.

MAPPING RULES:
- The boilerplate already has five fixed color roles: `$white`, `$black`, `$primary`, `$secondary`, `$accent`. If the legend's labels use these same role names (they usually will, since these roles exist for a reason — buttons, links, section backgrounds, etc. all already reference them), UPDATE those variables' hex values to match the Figma legend exactly. Do not rename these roles and do not leave them at generic/placeholder starter-boilerplate values once real values are known — flag clearly in the summary that this is a value change to variables already referenced throughout the existing SCSS, since it will visibly change already-styled components, not just add new ones.
- A label like "accent (link-hover)" is telling you the INTENDED usage, not just the role name — check how that variable is currently consumed in the SCSS (e.g. `_global.scss`'s bare `a { color: $accent; }`) and correct the usage if it doesn't match the labeled intent (e.g. move it to `a:hover` and give the default `a` state its own correct color instead).
- Any legend color that doesn't match one of the five fixed roles becomes a NEW variable. Name it after its label if the legend gives one (slugified, e.g. "light gray" → `$light-gray`); if inferring without a legend, prefer sequential extension of the existing role naming (`$tertiary`, `$quaternary`, ...) over an invented descriptive name, unless the color's purpose is unambiguous from context.
- Before adding a new variable, check it isn't already effectively covered by an existing one (including ones just added in this same pass) — near-duplicate hex values collapse into the same variable rather than creating look-alike siblings.
- BODY BACKGROUND COLOR: also check the base canvas/frame fill shared across the page frames themselves (not a section-level color) — this is the site's default page background, set on `.body` in `_global.scss`. Match it against the resolved variables above and reuse one (e.g. `$white`) rather than hardcoding a hex here. If different page frames disagree on this base fill, flag it instead of guessing which one wins.

WRITING RULES:
1. `_variables.scss`: keep the existing `// Colors` block's order and the five fixed roles in place; append new variables after them, in the order they appear in the legend.
2. `_utilities.scss`: every color variable — fixed roles AND newly added ones — gets exactly this pair in the `// Colors` section, immediately adjacent to each other, matching the file's existing established pattern exactly (no deviation in structure):
```
.<name> {
  color: $<name>;
}

.<name>-bg {
  background-color: $<name>;
}
```
   If an existing fixed-role variable is missing its pair (drifted boilerplate), add the missing pair too — the rule is "every color variable has both," not just new ones.
3. Do not touch anything outside the `// Colors` sections of these two files at this stage.

OUTPUT:
- Edit `_variables.scss` and `_utilities.scss` directly.
- If a labeled role's usage elsewhere in the SCSS doesn't match its labeled intent (e.g. link-hover), fix that specific usage and name the file/selector changed.
- Edit `.body`'s `background-color` in `_global.scss` per the body-background rule above.
- Print a short summary:
  - Legend frame found (name) or "no legend — scanned by frequency" fallback used
  - Each label → hex → variable name, and whether it's a value-update to an existing role or a brand-new variable
  - Any pages/sections already written that used the OLD placeholder value for a role now being changed — reflag anything from the CSS-application stage that guessed a raw hex because no variable matched yet; recheck it against the corrected variable and replace the hardcoded value with the proper utility class if it now matches
  - Any decorative/per-item colors found and excluded
  - Any taxonomy-linked color legend found and deferred, with what's needed before it can be implemented (real term slugs)
