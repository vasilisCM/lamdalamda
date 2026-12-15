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
          <img src="<?php echo $intro['image']; ?>" alt="">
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
            // Width/height from the media library: the browser keeps the space before the photo loads (no jump while scrolling)
            $size_attrs = '';
            $image_id = attachment_url_to_postid($block['image']);
            if ($image_id) {
              $meta = wp_get_attachment_metadata($image_id);
              if (!empty($meta['width']) && !empty($meta['height'])) {
                $size_attrs = ' width="' . (int) $meta['width'] . '" height="' . (int) $meta['height'] . '"';
              }
            }
            ?>
            <div class="block-responsibility__image">
              <img src="<?php echo $block['image']; ?>"<?php echo $size_attrs; ?> alt="">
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
