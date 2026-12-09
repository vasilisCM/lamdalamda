<?php /* Template Name: Company */ ?>
<?php get_header(); ?>

<main class="page-main company-main">

  <?php
  $hero = get_field('hero__company');
  $hero_class = 'hero-company';
  include(locate_template('components/page-hero.php'));
  ?>

  <section class="basic-section who-company panel panel--light">
    <?php
    $who = get_field('who__company');
    $heading = $who['heading'];
    $lead = $who['lead'];
    $list = $who['list'];
    $text = $who['text'];
    $image = $who['image'];
    $image_2 = $who['image_2'];
    ?>
    <div class="boxed centered who-company__container">
      <div class="who-company__content">
        <h2 class="heading-ml light black"><?php echo $heading; ?></h2>
        <div class="text-l black who-company__lead"><?php echo $lead; ?></div>
        <div class="who-company__list">
          <?php if ($list) : foreach ($list as $item) : ?>
              <div class="text company-bar who-company__list-item"><?php echo $item['item']; ?></div>
          <?php endforeach;
          endif; ?>
        </div>
        <div class="text text-container who-company__text"><?php echo $text; ?></div>
      </div>
      <div class="who-company__images">
        <div class="company-image who-company__image">
          <img src="<?php echo $image; ?>" alt="">
        </div>
        <div class="company-image who-company__image who-company__image--2">
          <img src="<?php echo $image_2; ?>" alt="">
        </div>
      </div>
    </div>
  </section>

  <section class="basic-section vision-company panel">
    <?php
    $vision = get_field('vision__company');
    $heading = $vision['heading'];
    $text = $vision['text'];
    $image = $vision['image'];
    $image_2 = $vision['image_2'];
    $heading_2 = $vision['heading_2'];
    $text_2 = $vision['text_2'];
    ?>
    <div class="boxed centered vision-company__container">
      <div class="vision-company__vision">
        <h2 class="heading-ml light black"><?php echo $heading; ?></h2>
        <div class="text text-container company-bar vision-company__text"><?php echo $text; ?></div>
      </div>
      <div class="vision-company__mission">
        <div class="company-image vision-company__image">
          <img src="<?php echo $image; ?>" alt="">
        </div>
        <h2 class="heading-ml light black vision-company__heading-2"><?php echo $heading_2; ?></h2>
        <div class="text text-container company-bar vision-company__text"><?php echo $text_2; ?></div>
      </div>
    </div>
    <div class="vision-company__background">
      <img src="<?php echo $image_2; ?>" alt="">
    </div>
  </section>

  <section class="basic-section values-company panel panel--light">
    <?php
    $values = get_field('values__company');
    $heading = $values['heading'];
    $list = $values['list'];
    ?>
    <div class="boxed centered values-company__container">
      <h2 class="heading-ml light black"><?php echo $heading; ?></h2>
      <div class="values-company__list">
        <?php if ($list) : foreach ($list as $item) : ?>
            <div class="values-company__item">
              <div class="values-company__icon">
                <img src="<?php echo $item['icon']; ?>" alt="">
              </div>
              <div class="values-company__body">
                <h3 class="text bold black values-company__title"><?php echo $item['title']; ?></h3>
                <div class="text values-company__text"><?php echo $item['text']; ?></div>
              </div>
            </div>
        <?php endforeach;
        endif; ?>
      </div>
    </div>
  </section>

  <section class="basic-section strategy-company panel">
    <?php
    $strategy = get_field('strategy__company');
    $heading = $strategy['heading'];
    $text = $strategy['text'];
    $lead = $strategy['lead'];
    $list = $strategy['list'];
    ?>
    <div class="boxed centered strategy-company__container">
      <h2 class="heading-ml light black"><?php echo $heading; ?></h2>
      <div class="text company-bar strategy-company__text"><?php echo $text; ?></div>
      <div class="text-l black company-bar strategy-company__lead"><?php echo $lead; ?></div>
      <div class="strategy-company__list">
        <?php if ($list) : foreach ($list as $index => $item) : ?>
            <div class="strategy-company__item">
              <div class="strategy-company__head">
                <div class="strategy-company__number">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/company/number-<?php echo $index + 1; ?>.svg" alt="<?php echo $index + 1; ?>">
                </div>
                <div class="text strategy-company__item-text"><?php echo $item['text']; ?></div>
              </div>
              <div class="strategy-company__image">
                <img src="<?php echo $item['image']; ?>" alt="">
              </div>
            </div>
        <?php endforeach;
        endif; ?>
      </div>
    </div>
  </section>

  <section class="basic-section last-section network-company primary-bg white">
    <?php
    $network = get_field('network__company');
    $heading = $network['heading'];
    $text = $network['text'];
    $heading_2 = $network['heading_2'];
    $text_2 = $network['text_2'];
    $image = $network['image'];
    ?>
    <div class="boxed centered network-company__container">
      <div class="network-company__image">
        <img src="<?php echo $image; ?>" alt="">
      </div>
      <div class="network-company__content">
        <div class="network-company__block">
          <h2 class="heading-ml light"><?php echo $heading; ?></h2>
          <div class="text text-container network-company__text"><?php echo $text; ?></div>
        </div>
        <div class="network-company__block">
          <h2 class="heading-ml light"><?php echo $heading_2; ?></h2>
          <div class="text text-container network-company__text"><?php echo $text_2; ?></div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
