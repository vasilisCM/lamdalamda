<?php /* Template Name: Responsibility */ ?>
<?php get_header(); ?>

<main class="page-main responsibility-main">

  <?php
  $hero = get_field('hero__responsibility');
  $hero_class = 'hero-responsibility';
  include(locate_template('components/page-hero.php'));

  $intro = get_field('intro__responsibility');
  $blocks = get_field('blocks__responsibility');
  $list = $blocks['list'];
  ?>

  <section class="basic-section last-section blocks-responsibility panel">
    <div class="boxed centered intro-responsibility">
      <div class="intro-responsibility__content">
        <h2 class="heading-ml light black"><?php echo $intro['heading']; ?></h2>
        <div class="text text-container responsibility-bar intro-responsibility__text"><?php echo $intro['text']; ?></div>
      </div>
      <?php if ($intro['image']) : ?>
        <div class="intro-responsibility__image">
          <?php
          // The first version of this photo (one person without safety glasses) is replaced by the corrected one
          $intro_image = $intro['image'];
          $intro_id = attachment_url_to_postid($intro_image);
          if ($intro_id && get_post_meta($intro_id, '_lls_seed_source', true) === 'csr/intro-lab.webp') {
            $intro_image = get_template_directory_uri() . '/assets/img/content/sectors/intro-lab.webp';
          }
          ?>
          <img src="<?php echo $intro_image; ?>" alt="">
        </div>
      <?php endif; ?>
    </div>

    <?php if ($list) : foreach ($list as $i => $block) : ?>
        <?php
        $side = 'left';
        if ($i % 2) {
          $side = 'right';
        }
        $items = $block['items'];
        ?>
        <div class="block-responsibility block-responsibility--image-<?php echo $side; ?>">
          <?php if ($block['image']) : ?>
            <?php
            $image_url = $block['image'];
            $size_attrs = '';
            $image_id = attachment_url_to_postid($image_url);
            if ($image_id) {
              // The first photos of the design were replaced by cleaner versions in the theme (no stray edges,
              // quality photo without the "Quality POOR -> TOP" graphic): show those while the original is still in place.
              $source = get_post_meta($image_id, '_lls_seed_source', true);
            } else {
              // URL not found in the media library: recognise the original upload by its file name
              $source = '';
              if (preg_match('#/uploads/.*/(health|environment|energy|quality|sustainability)(-\d+)?\.webp$#', $image_url, $file_match)) {
                $source = 'csr/' . $file_match[1] . '.webp';
              }
            }
            if ($source) {
              if (preg_match('#^csr/(health|environment|energy|quality|sustainability)\.webp$#', $source, $match)) {
                $clean = '/assets/img/content/csr/' . $match[1] . '-v2.webp';
                if (file_exists(get_template_directory() . $clean)) {
                  $image_url = get_template_directory_uri() . $clean;
                  $image_id = 0;
                  list($clean_width, $clean_height) = getimagesize(get_template_directory() . $clean);
                  $size_attrs = ' width="' . (int) $clean_width . '" height="' . (int) $clean_height . '"';
                }
              }
            }
            // Width/height from the media library: the browser keeps the space before the photo loads (no jump while scrolling)
            if ($image_id) {
              $meta = wp_get_attachment_metadata($image_id);
              if (!empty($meta['width']) && !empty($meta['height'])) {
                $size_attrs = ' width="' . (int) $meta['width'] . '" height="' . (int) $meta['height'] . '"';
              }
            }
            ?>
            <div class="block-responsibility__image">
              <img src="<?php echo $image_url; ?>"<?php echo $size_attrs; ?> alt="">
            </div>
          <?php endif; ?>

          <div class="boxed centered block-responsibility__container">
            <div class="block-responsibility__content">
              <h2 class="heading-ml light black block-responsibility__heading"><?php echo $block['heading']; ?></h2>
              <div class="text text-container responsibility-bar block-responsibility__text"><?php echo $block['text']; ?></div>

              <?php if ($items) : ?>
                <ul class="block-responsibility__items">
                  <?php foreach ($items as $item) : ?>
                    <li class="block-responsibility__item">
                      <?php if ($item['icon']) : ?>
                        <img class="block-responsibility__icon" src="<?php echo $item['icon']; ?>" alt="">
                      <?php endif; ?>
                      <span class="text black"><?php echo $item['text']; ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <?php if ($block['closing']) : ?>
                <div class="text-l black block-responsibility__closing"><?php echo $block['closing']; ?></div>
              <?php endif; ?>
            </div>
          </div>
        </div>
    <?php endforeach;
    endif; ?>
  </section>

</main>

<?php get_footer(); ?>
