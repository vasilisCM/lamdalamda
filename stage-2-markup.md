You're editing a WordPress template (usually front-page.php) powered by ACF. Use the attached ACF JSON export as the single source of truth for field names and field types. Task: Create the <section> blocks for this page (one per top-level ACF group for the page), and inside each section declare the PHP variables needed for that section.
Always include <?php get_header(); ?> at the top and <?php get_footer(); ?> at the bottom, and wrap all generated markup inside a <main> element.

WordPress-native handling (source: the Figma frame via MCP — NOT the ACF JSON)
* Field names and types still come from the ACF JSON, exactly as below. But WP-native sections and fields are deliberately absent from the ACF JSON (Stage 1 excludes them), so read the Figma frame to learn they exist, their order, and their tags. There is no manifest — the Figma layer tags are the only source.
* Emit sections in the frame's document order, interleaving WP-native and ACF sections as they appear. WP-native sections declare NO ACF variables and pull nothing from get_field().
* Section-level tags (the whole section is native). Keep the normal <section class="... <acf-group-as-class>"> wrapper and the boxed centered __container, but the container's contents are the native call instead of ACF markup:
    * [wp:loop] / [wp:archive] → inside the container:
        <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <?php endwhile; endif; ?>
    * [wp:menu] → inside the container: <?php wp_nav_menu(array('theme_location' => 'TODO')); ?>
    * [wp:cf7] → inside the container: <?php echo do_shortcode('[contact-form-7 id="TODO" title="TODO"]'); ?>
* Field-level tags (a single native layer inside an otherwise-ACF section — the section still declares its other ACF variables as normal):
    * [wp:title] → output <?php the_title(); ?> where that heading would go. Do NOT declare an ACF variable for it.
    * [wp:featured_image] → NEVER output <?php the_post_thumbnail(); ?> (it prints the whole <img> element with WP's own attributes). Always fetch just the URL and follow the normal image rule: <div><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt=""></div>. Do NOT declare an ACF variable for it.
* Component include:
    * [component:hero] → treated like header/footer: output <?php get_template_part('components/hero'); ?> only — no <section> wrapper, no container, no ACF. Never stub components/hero.php.
* Everything not tagged WP-native follows the Section skeleton / Variable / Populate rules below, unchanged.
* Options-sourced fields (Stage 1 rule 4b): fetch via get_field('<option_field>', 'option') alongside the section's normal $group = get_field('group__page') call — e.g. $contact_info = get_field('contact_info', 'option'); then $location = $contact_info['location']; etc. No page-group variable is declared for these, since they don't live in the page's own field group.
* [wp:cf7] (Stage 1 rule 4c): if an existing page file for this exact page already has a real (non-TODO) CF7 shortcode, copy it verbatim into the regenerated file instead of emitting the generic TODO placeholder.

Section skeleton rules
* Each section must have class="basic-section <acf-group-as-class>"
* <acf-group-as-class> is derived from the ACF group field name:
    * Replace __ with -
    * Replace remaining _ with -
    * Example: about__home → about-home
* Exception:
    * First section uses first-section instead of basic-section (e.g. class="first-section hero-home")
    * Last section also includes last-section
* Immediately after <section ...> add a PHP block for variable declarations.
* Immediately after the PHP block add exactly:

<div class="boxed centered <acf-group-as-class>__container">
</div>

(Use the same normalized section class for <acf-group-as-class>, e.g. hero-home__container.)
Variable declaration rules
* Use only get_field() + direct array indexing for groups.
* No ternaries (?:) anywhere.
* No null coalescing (??) anywhere (including ?? []).
* For groups: $group = get_field('group__page'); then $heading = $group['heading']; etc.
    * For nested repeaters inside groups: declare them as arrays from the group (we'll loop in step 2).
    * Buttons rule (critical):
        * If the button field is a group: use ['link'] for href and ['label'] for text.
        * If the button field is a plain page_link: href is the field value itself (e.g. $button), and text comes from $button_text = get_field('button_text', 'option');
* Do not populate HTML content yet—only sections + variables.

Prompt 2 — Populate markup
Now populate the HTML inside each <div class="boxed centered <acf-group-as-class>__container"> container using the variables you declared.
Markup rules
* Every $heading → <h2><?php echo $heading; ?></h2>
* Every other variable (texts etc.) → wrap in <div><?php echo $var; ?></div>
* Images:
    * Always set src from the variable value itself (no ['url'] / ['alt'])
    * Always alt=""
    * <img> must always be inside a <div>
* <a> elements must NOT be wrapped in a <div> — output them directly.
* Repeaters:
    * Outer <div> before loop
    * Each row is a <div>
    * Each subfield in its own <div> (images follow image rule)
    * In repeater loops, use $item as the loop variable name (not $row).
* Nested "card" groups (card, card_2, card_3, ... from Stage 1's NESTING RULE — a fixed set, not a repeater, so no loop):
    * For each one, declare a local var from the parent group ($card = $group['card']; $card_2 = $group['card_2']; ...), then pull its sub-fields the same way ($card_heading = $card['heading']; $card_image = $card['image']; $card_description = $card['description'];).
    * Render each card as its own <div> wrapper, in the same order as the fields, with each sub-field in its own inner <div> (image follows the image rule — src set directly, alt="", wrapped in a div). A card sub-field named exactly "heading" still becomes a plain <div> here (not <h2>) — <h2> is reserved for the section's own top-level $heading.
* Gallery fields: render with this structure (ignore classes, keep nesting):

<div>
  <?php foreach ($gallery as $image): ?>
    <div>
      <div>
        <img src="<?php echo $image; ?>" alt="">
      </div>
    </div>
  <?php endforeach; ?>
</div>

* Background image fields: apply as inline style on the element: style="background-image: url('<?php echo $background_image; ?>');"
* No new classes/attributes anywhere (don't add anything "helpful"), except the required section classes and the required __container class on the boxed container.
