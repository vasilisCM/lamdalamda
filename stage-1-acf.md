You are converting a Figma page into an ACF field group JSON export for WordPress.

INPUTS:
1. A Figma page/frame (via MCP) — one top-level frame per page.
2. Boilerplate component library — always read directly from:
   assets/data/acf-accordion-carousel-gallery-tabs.json
   (structural + location reference for accordion, carousel, gallery, tabs, global — do not ask me to paste this, read it from the project filesystem.)
3. The naming convention and keyword rules below.
4. (Optional) an existing page-specific ACF export file, only if I explicitly provide one as an additional structural reference for edge cases.

OUTPUT: A single ACF field group JSON array for this page, matching standard ACF export structure (key, title, fields, location, menu_order, position, style, label_placement, instruction_placement, hide_on_screen, active, description, show_in_rest, etc.).

NAMING CONVENTION:
- Each top-level Figma section becomes one ACF "tab" field + one "group" field, in that order.
- Tab field: type "tab", label = short ENGLISH translation of the section name (e.g. "Hero"), name = "" (empty — tabs hold no data).
- Group field: type "group", label = "{Section} | {Page}" using that same English translation (e.g. "Hero | About"), name = snake_case(section) + "__" + snake_case(page) (e.g. "hero__about").
- Section name normalization: lowercase, spaces → underscores (e.g. "Video Gallery" → "video_gallery").
- Sub-fields inside each group are named plainly (heading, text, image, etc.) based on the layer's content — no section prefix on sub-fields. Numbering follows the scheme in the general principle below (unsuffixed first, then _2, _3 — never _1).

NESTING RULE — mirror Figma's own nesting, don't flatten it. The decision between a repeater and sibling "card" groups is made ENTIRELY by whether the repeated units are structurally SIMILAR to each other — never by count, and never by whether the set "feels" fixed or open-ended:

- DEFAULT, and by far the common case: if a section shows several instances that all share the SAME sub-field shape (e.g. every instance is image + heading + description, or every instance is just a single label) — that's a repeater, full stop. This applies even when there are only 2-3 instances and even when you're confident the client will never add a 4th. Similarity of shape is the only test — "these three items look/are structured the same way" is sufficient, regardless of whether content editors will ever reorder or add rows in practice.
- Name the repeater "list" (or "list_2", "list_3", ... if a section genuinely needs more than one — rare). Name its sub-field(s) generically, starting from "item" (the row's primary/only field) and falling back to the text/image roles below for additional sub-fields if a row has more than one piece of content (e.g. item + image, or item + image + text). Don't name repeater rows or their sub-fields after what they contain (no "social_platform", no "project_title") — "list" + "item" is the default shape even for a repeater whose rows have several fields.
- EXCEPTION — nested sibling "card" groups (card, card_2, card_3, ...): reach for this ONLY when the repeated-looking blocks in a section are actually DIFFERENT from each other in content shape — one has just a heading, the next has heading + image + description, the next has two images — so no single repeater row template could represent all of them without most rows leaving fields empty. This should be uncommon. When it does apply, model each block as its own nested ACF "group" sub-field (not flat numbered sibling fields at the section level — the ACF field tree's depth should match the Figma layer tree's depth), named "card", "card_2", "card_3", ... in Figma document order, with the same generic plain sub-field names every time (heading, text, image) — do not carry over content-specific names between differently-shaped cards.
- General principle for ANY generically-named field, repeater sub-field or otherwise: name it by role, in this priority order: heading (the section's single main heading, if any — maps to <h2> at markup stage), then text for every other plain text/body-copy field, then image for every image field (never something tied to its specific content like "fauna_heading"/"review_heading"/"reading_guide_heading", and never "content" as a generic name — that word is reserved for the [wp:content] tag). Number by LOCAL POSITION in that field list, starting unsuffixed and incrementing (heading, heading_2, heading_3, ... / text, text_2, text_3, ... / image, image_2, image_3, ...) — never by a number pulled from the source material itself (e.g. a Figma caption reading "Εικόνα 6" does NOT mean the field should be named image_6 — if it's the 2nd image-like field in that section, it's image_2, full stop, regardless of what number the caption text happens to say). Once you pick a scheme (unsuffixed-first, never "_1"), use it identically everywhere on the same page.

LANGUAGE RULE (applies to every ACF structural label/name — tab labels, group labels/names, field labels/names, instructions):
- Never use Greek (or any non-English) characters in these. This is true even when the Figma layer/section name itself is Greek — translate it, don't copy it verbatim (this supersedes literal "as written in Figma" wording elsewhere if the source text isn't already English).
- Keep it short: summarize, max 3 words wherever possible. Don't translate a whole sentence into a label.
- If a clean translation doesn't exist or would be awkward, fall back to a Greeklish transliteration (Greek words spelled with Latin letters) rather than leaving Greek script.
- This does NOT apply to actual editable content — WYSIWYG bodies, default values, instructions that quote real Figma copy as an example (e.g. "e.g. \"Πανίδα\"") — those stay in whatever language the page content is written in. Only the field-group's own scaffolding must be English.

IMAGE CAPTION RULE:
- DEFAULT for every image field, always: `return_format` = "url". This is the baseline — apply it even inside nested "card" groups, even when several image fields sit side by side in the same section.
- EXCEPTION, and the ONLY reason to deviate from that default: when an image layer is paired with its own short caption/credit text layer (e.g. a photo credit like "Species name - Photographer" sitting under/beside the image) — see below. Never set `return_format` to "array" for any other reason (not "for consistency," not because other images nearby use it) — it's an exception to the default, not an alternate default.
- When that exception applies, do NOT create a separate ACF field for the caption text. Instead set that one image field's `return_format` to "array", so the attachment ID/array stays available. Note in the summary that the caption is sourced from WordPress's native attachment Caption field, fetched at markup time (`$image['caption']` from the array format, or `wp_get_attachment_caption($image['ID'])`) — the caption is entered once on the Media Library attachment when it's uploaded, not per-instance in ACF.
- Same rule for a WP-native image routed via [wp:featured_image]: fetch its caption via `wp_get_attachment_caption(get_post_thumbnail_id())` — no ACF field either.
- Recognize this pattern from a caption/credit text layer sitting directly under or beside an image, typically named "caption" in Figma (see figma-naming-guide.md).
- Don't over-apply this: a longer, editorially-written figure description (e.g. explaining what a chart/map/photo shows, next to a "Figure N" heading) is real content, not a photo credit — it still gets its own text field. The rule is specifically for short attribution lines (species/subject name + photographer/source).

KEYWORD RULES (check every layer name before processing, in this order):

0. HEADER / FOOTER — always ignored by default, every project.
   - Any top-level frame/layer named "Header" or "Footer" (or clearly matching that role — logo + nav, or footer with columns/social/copyright) is automatically excluded, no [skip] tag needed.
   - Already handled by boilerplate's header.php / footer.php.
   - Exception: if this project needs a custom header/footer field (e.g. promo bar, seasonal banner), I'll say so explicitly in a prompt override — otherwise this applies silently every time.

1. [skip] — layer excluded entirely. No field, no tab, nothing generated.

2. [wp:archive], [wp:loop], [wp:menu] (and similar wp: tags) — SECTION-LEVEL. Excludes the whole section from ACF JSON entirely. Handled at the markup stage via native WordPress functions. No tab or group generated.

2b. [wp:title], [wp:featured_image], [wp:content] — FIELD-LEVEL WordPress-native tags.
   Unlike section-level [wp:*] tags, these apply to individual layers, not the whole section. The parent section still generates its tab + group as normal if other real fields exist inside it.
   - [wp:title] on a text/heading layer → excluded from the group's sub-fields. Flag in summary: "Field '<label>' routed to the_title() — no ACF field generated."
   - [wp:featured_image] on an image layer → excluded from the group's sub-fields. Flag in summary: "Field '<label>' routed to get_the_post_thumbnail() — no ACF field generated."
   - [wp:content] on a text/body-copy layer → excluded from the group's sub-fields. Flag in summary: "Field '<label>' routed to the_content() — no ACF field generated." This is the page's native block-editor content, for a section that's meant to stay in WordPress's normal content editor rather than a page-specific ACF field.
   - A caption layer sitting on a [wp:featured_image] image still follows the IMAGE CAPTION RULE below (WP's native attachment caption via wp_get_attachment_caption(get_post_thumbnail_id())), not a new field.
   - If every sub-field in a section is tagged this way (no real ACF content remains), skip the tab + group entirely and note: "Section '<name>' — fully WP-native (title + featured image + content), no ACF fields needed."

3. [component:accordion], [component:carousel], [component:gallery], [component:tabs] — reusable boilerplate components:
   a. Track how many times each component type has appeared on this page so far.
   b. FIRST occurrence of a type on this page → do not generate a new field. Note in the summary that this section reuses the existing boilerplate group (reference by title, e.g. "Uses existing 'Carousel' group — no new field generated").
      - Always check that component's `location` array in assets/data/acf-accordion-carousel-gallery-tabs.json — every page that uses a shared component, every time. If this page's page_type/page_template isn't already covered by an existing OR-condition, DIRECTLY EDIT the boilerplate file to append the new location condition (matching the existing OR-group pattern, e.g. Tabs already ORs front_page/about.php — just add another `[{ "param": "page_template", "operator": "==", "value": "<slug>.php" }]` group). Note the edit in the summary (e.g. "Updated boilerplate: Carousel location now also covers page_template == archaeological.php"). This applies to the boilerplate file itself — never re-derive it from scratch, just append the missing condition.
   c. SECOND+ occurrence of the same type on the same page → generate a normal tab + group field via standard section__page naming:
      - accordion/carousel/tabs → repeater, sub-fields modeled after the boilerplate's pattern for that type, adjusted to what's actually in this Figma instance.
      - gallery → plain "gallery" type field (not a repeater), same as boilerplate version.

4. [options] — belongs in the global options schema (logo, contact info, socials, generic button text), not this page's field group. Exclude from this page's JSON; flag separately as "belongs in options schema" for manual cross-check against the existing options JSON.

4b. Even without an explicit [options] tag: if a layer's content duplicates data already captured in the Global options schema (logo, contact_info.location/tel/email, social, button_text — see stage-4-global-options.md), do NOT generate a duplicate page-specific field for it. Exclude it from this page's JSON and flag: "Field '<label>' sourced from Global options (contact_info.<subfield>) instead of a new field — content matches existing options schema." The markup stage then pulls it via get_field('contact_info', 'option') rather than a page-group variable. Any other text on the same layer that ISN'T duplicated in options (e.g. a page-specific label like "Κεντρική Υπηρεσία" sitting next to the address) still gets its own normal field.

4c. [wp:cf7] special case — before treating a contact-form section as a fresh WP-native stub: check whether a page file for this exact page/template already exists and already contains a real, configured CF7 shortcode (a real hex/numeric id + real title, not "TODO"). If so, preserve that exact shortcode verbatim when regenerating — never overwrite a working shortcode with the generic TODO placeholder. Only emit the TODO placeholder when no existing real shortcode can be found for this page. Individual form inputs (name/email/phone/subject/message, checkboxes, submit button) inside a CF7-native section never get ACF fields — the CF7 form definition owns them entirely, separate from ACF. If the section also has a heading that isn't derivable from the_title() (e.g. "Φόρμα Επικοινωνίας"), it can still be hardcoded as static markup rather than an ACF field, since the whole section is WP-native.

FIELD TYPE INFERENCE (from Figma layer content):
- Text vs. textarea — decided by what the copy IS, never by how many lines it happens to wrap to in the Figma frame:
  - Any "heading" role field → ALWAYS type "text", never "textarea". A heading is one logical string; if it wraps across 2-3 lines in the design that's a CSS/layout concern, not a reason to allow literal newlines in the field.
  - Any "text"/"text_N" role field (including a "description"-style repeater/card sub-field) → default "text". Only use "textarea" when the copy is genuinely long-form, multi-sentence body/paragraph prose (an About-style paragraph, several sentences) — not merely because a short line or single sentence happens to wrap to 2-3 lines. A one-sentence caption stays "text" even if it wraps.
- Rich text block with formatting → wysiwyg
- Single image → image (return_format: url, unless part of a repeater where array format matches the boilerplate pattern)
- Repeated group of similar sub-layers (e.g. 3 identical cards) → repeater, one sub-field per unique element in one instance
- Multiple images in a grid/carousel-like layout not tagged [component:gallery] → infer repeater or gallery based on best fit with boilerplate patterns; ask if ambiguous
- Button/link layer:
  - Visible label text is IDENTICAL across every instance of this button (e.g. every "read more"/"see more" CTA says the exact same word, regardless of destination) → single "page_link" field (name it "link"), NOT a group, NOT plain text. The label is never stored per-instance — at markup stage it always comes from the existing global options field: $button_text = get_field('button_text', 'option'). This is the default/expected case and comes up often — prefer it whenever text repeats.
  - Visible label text varies per instance (different wording per button) → group with label+link subfields, matching the boilerplate's established label+link pattern (see e.g. stage-4's contact_info location/tel fields).
  - Single static link, no visible text at all (e.g. a plain URL field) → plain "text" field.
- Background image → image field, applied via inline style at markup stage (not this stage's concern)

GROUP-LEVEL JSON WRAPPER (once per page):
- location: NEVER a literal page ID ("param": "page"). Location is always by page type or template, matching how the reusable boilerplate groups already do it (see e.g. the "Tabs" group's location in assets/data/acf-accordion-carousel-gallery-tabs.json, which ORs a page_type condition with a page_template condition):
  - Reserved page_type values (front page, blog/post archive, single post, search, 404, etc.) → [[{ "param": "page_type", "operator": "==", "value": "front_page" }]] (or "archive"/"single"/"search" etc. as applicable). Home always uses page_type == front_page.
  - Any other page — one with its own custom template (About, Contact, ...) — → [[{ "param": "page_template", "operator": "==", "value": "<slug>.php" }]], matching the FILENAME & TEMPLATE RULES slug for that page.
- Mirror all other group-level keys exactly as shown in ACF's standard export format — do not invent new key patterns.

OUTPUT:
- Write the resulting JSON array directly to the file path I specify (e.g. acf-json/<page-name>.json). Do not print the JSON in chat.
- Also create (or update) the page's template PHP file now, per the FILENAME & TEMPLATE RULES below, as a stub — no markup, no get_header()/get_footer(), nothing else. Its ONLY content is the Template Name comment (Title Case, as written in Figma):
  <?php /* Template Name: {Page Name} */ ?>
  - Reserved page names/tags (front-page.php, index.php, archive-{posttype}.php, single-{posttype}.php, single.php) get no "Template Name" comment at all (per rule 2/2 below) — still create the file, just empty (or with a one-line PHP-open-tag placeholder if the filesystem needs non-empty content).
  - This has to happen before markup (Stage 2), not during it: WordPress only lists a template in the admin's Page Attributes → Template dropdown once the file exists with that comment, and the ACF field group's location rule (page_template == "<slug>.php") can't be assigned to a page until the template is selectable. Stage 2 then fills this same file in — it does not create it.
- Print only a short summary:
  - Sections skipped ([skip])
  - Sections routed to WP-native markup ([wp:*])
  - Fields routed to WP-native title/featured image (with which function each maps to)
  - Sections routed to options schema ([options])
  - Components reused vs newly generated (with reasoning for any 2nd-instance new fields)
  - Any "UPDATE to boilerplate" blocks needed

FILENAME & TEMPLATE RULES:
1. Slug: frame name → lowercase, spaces replaced with hyphens (e.g. "Video Gallery" → "video-gallery").
2. Reserved page names/tags — output filename below, NO "Template Name" comment:
   - "Home" → front-page.php
   - "Blog" / "Posts" → index.php
   - "{Name} [archive:posttype]" → archive-{posttype}.php
   - "{Name} [single:posttype]" → single-{posttype}.php
   - "Single Post" → single.php
3. Everything else → {slug}.php, with:
   <?php /* Template Name: {Page Name, Title Case, as written in Figma} */ ?>
4. [wp:cf7] (new section-level tag, alongside [wp:archive]/[wp:loop]/[wp:menu]):
   Outputs inline CF7 shortcode placeholder (id/title = "TODO"), no include, no ACF field:
   <?php echo do_shortcode('[contact-form-7 id="TODO" title="TODO"]'); ?>
5. [component:hero] — treated like header/footer: never stub/overwrite components/hero.php, just include it. No ACF field generated in Stage 1 (fully WP-native per your existing snippet — is_home()/archive/the_title() + featured image, no fallback to custom fields).
