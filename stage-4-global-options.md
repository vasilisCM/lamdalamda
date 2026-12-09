SCOPE: This is a GLOBAL stage — run once per project (alongside Stage 3, before the per-page Stage 1/2 work), not per page. It reads the Figma footer to extract the site's logo, contact details, and social links, then extends the existing "Global" options field group in the ACF boilerplate file with a fixed contact_info + social schema.

INPUTS:
1. The Figma footer frame — read via MCP. If the header also carries logo/social, check it too. Scan for these across the whole file, not one page.
2. The boilerplate file: assets/data/acf-accordion-carousel-gallery-tabs.json — specifically the group titled "Global" (key group_6a140c755d351, location options_page == global). It already has logo and button_text; this stage only adds to it, never removes or renames what's there.

FIELD STRUCTURE TO ADD (fixed — do not re-infer shape from Figma; Figma only confirms which of these the footer actually has, it doesn't change the schema):
- contact_info (group)
  - location (group) → label (text), link (text) — visible address text + maps URL
  - tel (group) → label (text), link (text) — visible phone text + tel: URL
  - email (text) — plain text field, not a group (label and link are the same value, just wrapped in mailto: at markup time)
- social (repeater) → label (text), link (text) — one row per social icon found in the footer

RULES:
- If the footer is missing one of these (e.g. no phone), still add the field as an empty scaffold — this is schema, not content. Note it in the summary as "not found in Figma — added empty scaffold."
- Do not touch logo or button_text — leave them exactly as they are.
- New field/group keys follow the existing ACF key format (field_<13-char lowercase hex> / group_<13-char lowercase hex>) — generate unique placeholder-style keys consistent with the ones already in the file.
- Match all the standard per-field keys already used elsewhere in this file for each type (aria-label, instructions, required, conditional_logic, wrapper, maxlength, allow_in_bindings, etc. for text; layout, sub_fields, pagination, min/max, button_label, rows_per_page for repeater/group) — don't invent new key shapes.
- The label+link group pattern here is the same one referenced in stage-1-acf.md's button rule — keep them structurally identical.

OUTPUT:
- Edit assets/data/acf-accordion-carousel-gallery-tabs.json directly, appending contact_info and social into the existing "Global" group's fields array. This keeps the reference/boilerplate copy current, but that file lives outside acf-json/ and is read-only reference material (Stage 1 consults it for accordion/carousel/gallery/tabs patterns) — it never auto-syncs into WordPress and is not something to import.
- ALSO write/update acf-json/global.json containing just this same, now-updated "Global" field group (same key, same field keys) — this is the actual importable deliverable, matching the pattern of Stage 1's per-page acf-json/<page>.json files. Don't skip this step: without it, nothing lands anywhere the user can import.
- Print a short summary: what was found in the footer (e.g. "4 social links: Facebook, Instagram, LinkedIn, TikTok"), and which fields got an empty scaffold because Figma didn't have that content.
