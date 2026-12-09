# Figma Naming Guide (for the designer)

This is a living reference for how to name things in Figma so the file translates cleanly into the WordPress site — page structure, editable fields, and styles. It's written for the designer, not the developer; the technical rules this maps to live in `stage-1-acf.md`, `stage-2-markup.md`, `stage-3-typography.md`, `stage-3-colors.md`, and `stage-4-global-options.md`, but you shouldn't need to read those.

**The core idea:** almost every name you type in Figma — a frame name, a group name, a text style name — becomes something real in the code: a page template, an editable field label in the WordPress admin, a CSS class, or a design token. Consistent naming means less manual cleanup later and fewer things silently falling through the cracks.

Keep this file open while you work, and add to it whenever we hit a new case that isn't covered yet (see the Changelog at the bottom).

---

## Quick reference

| What you type | What it becomes |
|---|---|
| A top-level page frame, e.g. `About` | A page template (`about.php`) |
| `Home` (exact) | The homepage template |
| A top-level section inside a page, e.g. `Hero` | A tab + editable field group in the WP admin |
| `[skip]` anywhere in a layer name | That layer/section is ignored completely — no field generated |
| `[wp:archive]`, `[wp:loop]`, `[wp:menu]`, `[wp:cf7]` on a section | That whole section is WordPress-native — no field generated |
| `[wp:title]`, `[wp:featured_image]` on one layer | Just that layer is WP-native (post title / featured image) |
| `[component:accordion]`, `[component:carousel]`, `[component:gallery]`, `[component:tabs]`, `[component:hero]` | Reuses a shared, already-built block instead of a new one-off |
| `[options]` on a layer | Goes in sitewide Global settings, not this page |
| A frame named `Color-Palette` (or similar) with labeled swatches | The site's color variables |
| Text style name + `... mobile` (e.g. `H4` + `H4 mobile`) | Desktop/mobile pair for that type size |
| A caption/credit text layer under an image, named `caption` | Sourced from the photo's Media Library caption — no separate field |
| A tag typed on a bare text layer (not a group) | Invisible to us — wrap the text in a group and tag the group instead |

---

## 1. Pages & frames

- **One top-level frame = one page.** Name it what the page actually is (`About`, `Contact`, `Archaeological Sites`). It'll be turned into a URL-safe slug automatically (spaces → hyphens, lowercased) — you don't need to pre-format it, just name it normally.
- **Reserved names** — these map to fixed WordPress page types and don't get a "Template Name" comment in code:
  - `Home` → the site's front page
  - `Blog` or `Posts` → the blog listing
  - `Single Post` → a single blog post
  - `{Name} [archive:posttype]` → an archive listing for a custom post type (e.g. `Species [archive:species]`)
  - `{Name} [single:posttype]` → a single item page for a custom post type (e.g. `Species Detail [single:species]`)
  - Everything else gets its own template named after the page.
- **Mobile variants**: name the mobile frame clearly related to its desktop counterpart (we've been doing `HomeMobile`, `Contact Mobile`, etc.). It doesn't strictly have to match the desktop frame name character-for-character (see below — the real pairing happens at the *text style* level, not the frame name), but keeping it recognizable avoids confusion later. **Try to avoid drift** — we currently have a desktop frame called `Αrchaeological` paired with a mobile frame called `Αrchaeological site Mobile`; it still works, but a consistent `Archaeological` / `Archaeological Mobile` pair would be cleaner.
- **Header and footer** are handled automatically — you don't need to tag them. Just name the layer/component `Header` or `Footer` (case doesn't matter) and it'll be recognized and excluded from page-specific fields, since it's shared across every page.

## 2. Sections inside a page

- Each **top-level group/frame inside a page** becomes one section on that page, with its own tab in the WordPress editor.
- **Name it exactly what you want the content editor to see** — the text you type becomes the visible label in the WordPress admin *verbatim* (it's not auto-capitalized). `Hero`, `Intro`, `Gallery` are good. Typing `gallery` lowercase means the editor will see a lowercase "gallery" tab — not wrong, just worth being deliberate about since it's shown as-is.
- Sub-layers inside a section (heading, body text, image, etc.) can be named plainly by what they are — you don't need to prefix them with the section name.

## 3. Special tags

Add these directly into a layer or group's name, anywhere in the string (e.g. `Archaeological Map [skip]`).

**Important — plain text layers:** our Figma tooling can only read custom names off groups/frames, not off individual text layers. If you need to tag a bare heading or paragraph (not already inside a named group) — e.g. to mark it `[wp:title]` or `[skip]` — wrap that text layer in its own group/frame and put the tag on the group's name instead of the text layer's name. A tag typed directly on a text layer will be invisible to us.

- **`[skip]`** — this layer/section is purely decorative or a placeholder; ignore it completely. No field, no markup.
- **`[wp:archive]` / `[wp:loop]` / `[wp:menu]`** — put on a whole section that should pull from WordPress directly (a post archive grid, a post loop, a nav menu) instead of being editable content. No field gets created for it.
- **`[wp:cf7]`** — a contact-form section; wired to a real contact form instead of a field.
- **`[wp:title]` / `[wp:featured_image]`** — put on one individual layer (inside an otherwise-normal section) when that layer should just be the page's title or featured image rather than its own editable field.
- **`[component:accordion]`, `[component:carousel]`, `[component:gallery]`, `[component:tabs]`** — use these when a section is one of our reusable interactive blocks. The first time one of these appears on a page it reuses the shared block; if the *same type* appears a second time on the *same page*, it becomes its own field (so feel free to reuse them, but know a 2nd instance on one page isn't "free" the way header/footer are).
- **`[component:hero]`** — for a page's hero when it should just pull the automatic title + featured image (used on WordPress-native pages, e.g. archives). If a page's hero has genuinely custom content (like Home's own heading + background image), don't tag it — let it become normal editable fields instead.
- **`[options]`** — put on any layer whose content is really a sitewide setting (contact details, social links, a logo, generic button wording) rather than something specific to this one page.

## 4. Buttons / repeated CTA text

This one's easy to get wrong by accident: **whether a button's label text is identical everywhere or not changes how it's built.**

- If a button/link's visible text is the **exact same word or phrase every single time it appears across the site** (e.g. every "read more" button really says "Περισσότερα"), it gets built as one global, reusable label — type it identically everywhere you want it reused.
- If the wording **varies per instance** (different text per button), each one becomes its own editable field — which is what you want when the buttons genuinely say different things.
- So: if you want a CTA to be centrally editable in one place (change it once, updates everywhere), keep the literal text identical. If you want each instance independently editable, make sure the text actually differs (even slightly).

## 5. Image captions / photo credits

- When a photo has its own credit line (species name, photographer, source — e.g. `Agave americana - Μ.Α.Ι.Χ.`), don't expect it to become its own editable field next to the image. It's meant to come from the photo's own **Caption** field in the WordPress Media Library (set once when the photo is uploaded), not typed separately into the page content.
- Still show it in Figma as a text layer under/beside the image for visual reference, and name that layer `caption` so it's recognized as this pattern rather than a one-off text field.

## 6. Text styles & typography

- We map your Figma text styles to a fixed size scale (heading / heading-l / heading-ml / heading-ms / heading-s, and text / text-ml / text-l / text-ms / text-s) by rank — largest to smallest — not by whatever you happened to name the style. So you don't need to name text styles to match our class names.
- **What we do need**: one clear note somewhere telling us which text style is the base body-text size (e.g. an annotation saying "body: 20px"). Everything else gets ranked relative to that.
- **Mobile pairing**: for every desktop text style, give its mobile version the *exact same name plus the word "mobile"* (space-separated) — e.g. `H4` → `H4 mobile`, `text-l` → `text-l mobile`. That's the only thing that links a desktop size to its responsive mobile size, so this naming has to match precisely.
- **`main-menu text`** (and `main-menu text mobile`) is a reserved name for the site navigation specifically — don't reuse it for anything else, and don't expect it to follow the general heading/text scale (it's handled separately since it's WordPress-rendered menu markup).
- **Watch your alphabet**: we noticed some heading styles use a Greek "Η" (Eta) instead of the Latin "H" (e.g. `Η1`, `Η2` vs `H3`, `H4`). They look identical but are different characters, which risks silently breaking name-matching (like the mobile-pairing rule above). Please pick one — Latin `H1`/`H2`/`H3`/`H4` — and stick to it everywhere, including in "... mobile" pairs.

## 7. Colors

- Keep (or create) a dedicated frame for the color palette — we've been calling it **`Color-Palette`**. Put one labeled swatch per color role, with the label text sitting next to or above its swatch. The roles we currently look for: `primary`, `secondary`, `accent`, `black`, `white`, plus any extra neutrals you need (e.g. `light-gray`, `light-green`).
- If a role has a specific *intended usage* beyond just "this is the accent color," say so in the label — e.g. we labeled one `accent (link-hover)`, which told us it's meant for link hover states specifically, not the default link color. That one extra word saved a real mismatch.
- **Category/taxonomy color legends are a different thing** — e.g. the `Species Colors` block, one swatch per species category. Keep these as their own clearly-labeled legend, separate from the main site palette, since they get wired up differently (linked to actual content categories, not general site styling). Label each swatch with the exact category name.
- If the swatches themselves end up as a single flattened image (common when swatches are grouped/vectorized) rather than individual rectangles, that's fine — we can still read the colors, just flag it if you're not sure whether a block will export cleanly.

## 8. General hygiene

- Prefer plain, descriptive names over cryptic ones — `Hero`, not `Frame 42`.
- Section/frame names you type in Greek (or any non-English language) get translated to a short English label for the WordPress admin tab — we don't copy them in verbatim. Doesn't matter what language you name things in, just keep it clear.
- Avoid duplicate names for genuinely different things (two different sections both named `Intro` on the same page, for instance) — naming collisions can cause one to silently overwrite the other.
- If something is intentionally a one-off/decorative element that shouldn't become content at all, tag it `[skip]` rather than leaving us to guess.

---

## Changelog / open questions

- **2026-08-25** — initial version, covering pages/sections/tags, buttons, typography + mobile pairing, and the color palette + species-color legend conventions, based on the BIAS project file.
- **2026-08-26** — added: tags on bare text layers aren't readable by our tooling (wrap in a group), and image captions/photo credits come from the Media Library caption field rather than a dedicated ACF field.
- **Open**: the `Species Colors` legend needs real WordPress taxonomy term slugs before it can be wired into code — once those categories exist in the CMS (or you can confirm the intended English slug per Greek category name), we can finish that piece.
