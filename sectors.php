<?php /* Template Name: Sectors */ ?>
<?php get_header(); ?>

<main class="page-main sectors-main">

  <?php
  $hero = get_field('hero__sectors');
  $hero_class = 'hero-sectors';
  include(locate_template('components/page-hero.php'));

  $intro = get_field('intro__sectors');
  $heading = $intro['heading'];
  $list = $intro['list'];
  $images = $intro['images'];

  $sectors = get_field('sectors__sectors');
  $products_label = $sectors['products_label'];
  $sectors_list = $sectors['list'];
  if (!$sectors_list) {
    $sectors_list = array();
  }
  // The first sector sits in the same panel as the intro, the rest in a light panel.
  $first_sectors = array_slice($sectors_list, 0, 1);
  $other_sectors = array_slice($sectors_list, 1);
  ?>

  <section class="basic-section intro-sectors panel">
    <div class="boxed centered intro-sectors__container">
      <h2 class="heading-ml light black"><?php echo $heading; ?></h2>

      <div class="intro-sectors__grid">
        <?php if ($list) : foreach ($list as $i => $item) : ?>
            <div class="text text-container sectors-bar intro-sectors__text" style="--order: <?php echo $i * 2; ?>;"><?php echo $item['text']; ?></div>
        <?php endforeach;
        endif; ?>
        <?php if ($images) : foreach ($images as $i => $item) : ?>
            <div class="intro-sectors__image" style="--order: <?php echo $i * 2 + 1; ?>;">
              <img src="<?php echo $item['image']; ?>" alt="">
            </div>
        <?php endforeach;
        endif; ?>
      </div>
    </div>

    <?php
    $index = 0;
    foreach ($first_sectors as $sector) {
      include(locate_template('components/sector-item.php'));
      $index++;
    }
    ?>
  </section>

  <?php if ($other_sectors) : ?>
    <section class="basic-section last-section list-sectors panel panel--light">
      <?php
      foreach ($other_sectors as $sector) {
        include(locate_template('components/sector-item.php'));
        $index++;
      }
      ?>
    </section>
  <?php endif; ?>

</main>

<?php get_footer(); ?>
