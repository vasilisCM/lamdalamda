SCOPE: Per-page stage, runs after Stage 2 (markup). Applies existing utility/typography/color classes to the markup already generated for this page, and only writes new SCSS for what genuinely isn't covered.

INPUTS:

1. The markup file generated in Stage 2 for this page.
2. The Figma frame for this page (via MCP) — for spacing/sizing/color values to match against utilities.
3. Existing utility classes — read directly from src/sass/\_utilities.scss and \_typography.scss. Treat this as the fixed "custom Tailwind" — always check here first.
4. Existing layouts — read src/sass/\_layouts.scss and \_components.scss as reference-only (do not add new top-level selectors here, per earlier rule — modify existing blocks at most).

PRIORITY ORDER (check in this sequence, per element):

1. Spacing/sizing [deterministic]: does an existing utility already match? (.boxed, .basic-section, .basic, .last-section, .radius, .radius-section, .text-container, .no-padding, .inline-padding, .bottom-padding, etc.)
2. Typography [deterministic]: does .heading/.heading-l/.text/.text-ml/etc. (from Stage 3 output) already match the Figma text style?
3. Color [deterministic]: does .black/.white-bg/.primary/.accent/etc. already match the Figma fill?
4. Font weight/style [discretionary]: .thin/.light/.regular/.medium/.semibold/.bold/.italic/.uppercase/etc.
5. Visibility/position [deterministic]: .hidden-mobile/.hidden-desktop/.relative/.absolute/etc.
   Only after all five are checked and nothing fits does new CSS get written (see NEW CSS RULES below).

DETERMINISTIC vs DISCRETIONARY — this distinction governs what happens on a rescan/re-application, not just the first pass:

- [deterministic] categories have an objective answer derivable from measured Figma values (a size rank, a matched hex, a measured px value) — safe to recompute and correct automatically if Figma changes.
- [discretionary] categories (currently: font weight/style) don't have one clean objective mapping — Figma's own weight annotations tend to be loose/inconsistent, and the exact weight is a judgment call the designer/developer may want final say on. For these: apply a first-pass best guess only if the category is entirely missing on an element. Once any class from a discretionary category is present on an element — whoever added it, on whatever pass — never remove, replace, or "correct" it again automatically. Treat it as sticky. If Figma's value for that element genuinely looks different later, flag the mismatch and ask rather than overwriting.
- When editing an element's classes for any reason, touch only the specific class token(s) belonging to the category actually being changed — never rewrite a whole `class="..."` attribute wholesale. This is what makes the sticky rule above actually hold: a category you're not touching is never at risk just because you're editing the same element for an unrelated reason.
- If we find more categories that behave like weight (loose in Figma, worth human final say), add them to the discretionary list here rather than starting a separate document.

SECTION-LEVEL SPACING — .basic vs .basic-section:
These are NOT interchangeable — .basic-section is the default section wrapper padding; .basic is a smaller/nested padding value (e.g. for a sub-block inside a section, not the section itself). When reviewing a page's Figma frame:

- Identify the padding-block value on the outer section wrapper → matches .basic-section (or .first-section / .last-section if it's the first/last section on the page, per existing convention).
- Identify any smaller nested block inside that section with its own vertical padding, distinctly smaller than the section's own → check it against .basic's value. If it matches (or is close), apply .basic. If no such smaller block exists in this design, don't force it.
- If a section's padding doesn't match .basic-section, .basic, .first-section, or .last-section at all, flag it — don't silently invent a new value inline. Note it in the summary as "padding value X does not match any existing spacing utility" so a decision can be made (new utility vs new page-scoped rule) rather than guessing.

APPLYING CLASSES TO MARKUP:

- Stack multiple utility classes directly on elements as needed, matching the existing pattern already used in Stage 2 output (e.g. class="basic-section hero-home").
- Do not remove or rename any class Stage 2 already added (acf-group-as-class, \_\_container, etc.) — only append utility classes alongside them.
- One element can carry multiple utility classes (spacing + typography + color + weight) — this is expected, not something to consolidate into a single custom class.

NEW CSS RULES (only when nothing in utilities/typography/layouts/components fits):

- Never add new top-level selectors to \_layouts.scss or \_components.scss — those are closed/reference-only per project convention.
- New rules go in a page-scoped file: <page-slug>.scss (e.g. home.scss, about.scss) — create if it doesn't exist yet.
- Use BEM, scoped to the section's own class from Stage 2 (e.g. .hero-home { &\_\_custom-element { ... } }) — never a bare new class floating outside that scope.
- If the new page-scoped file doesn't exist yet, also add its @import line to main.scss (alphabetical or matching existing "// Pages" ordering — check main.scss's existing comment structure before inserting).
- A rule that appears only once, for one specific element on one specific page, still belongs in the page-scoped file — do not promote it to layouts.scss just because it "feels reusable." Only promote to layouts.scss manually, by human decision, if it later turns out to repeat across projects.
- ALWAYS RESPONSIVE, NEVER A PLAIN PX: any padding, margin, width, height, gap, offset, border-radius, or similar sizing value written in new CSS must use `cross-media()` plus its own `@include view(xxl)` block — never a bare px value. This matches the shape already used everywhere else in the boilerplate (e.g. `_typography.scss`'s `.heading-ml`):

```
.foo {
  padding: cross-media(20px, $box, 40px);

  @include view(xxl) {
    padding: cross-media(40px, $xxl-breakpoint, calc(40px * $xxl-scale));
  }
}
```

- The two `cross-media()` arguments are a mobile value and a desktop value (at the `$box` viewport) — never the same number twice.
- If you only measured the value on a desktop Figma frame and have no mobile counterpart to measure (no paired mobile frame/value for this specific element), estimate the mobile value rather than skip the responsiveness — for spacing/sizing, prefer roughly half the desktop value as the starting estimate (matching the ratio already used by most existing spacing utilities like `.basic`, `.bottom-padding`, `.text-container`'s gap), round to a clean number, and say so explicitly in the summary ("no mobile measurement — estimated at ~50% of desktop"). This mirrors the existing fallback rule for typography sizes in `stage-3-typography.md`, extended to spacing.
- Exception: a literal `0` (e.g. `right: 0; bottom: 0;` for a flush-corner offset) does not need `cross-media()` — zero doesn't change across viewports, so wrapping it adds nothing.

OUTPUT:

- Edit the Stage 2 markup file directly, adding utility classes.
- Create/update the page-scoped SCSS file only for what utilities didn't cover.
- Print a short summary:
  - Utility classes applied (grouped by element/section, so it's easy to spot-check)
  - Any section/element where no spacing utility matched (flagged per the .basic/.basic-section rule above)
  - Any new page-scoped SCSS written, and what it covers
  - Any @import added to main.scss
