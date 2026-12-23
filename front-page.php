<?php get_header(); ?>

<main class="home-main">

  <section class="first-section hero-home white">
    <?php
    $hero = get_field('hero__home');
    $heading = $hero['heading'];
    $text = $hero['text'];
    $image = $hero['image'];
    $intro = get_field('hero_intro__home');
    if ($intro) {
      // Keep "&" on the same line as the next word ("& Πρώτων Υλών")
      $intro = preg_replace('/&(amp;)?\s+/u', '&amp;&nbsp;', $intro);
    }
    ?>
    <div class="boxed centered hero-home__container">
      <?php if ($intro) : ?>
        <div class="heading medium line-height-s hero-home__intro text-reveal"><?php echo $intro; ?></div>
      <?php endif; ?>
      <div class="hero-home__title">
        <h1 class="heading-l bold hero-home__heading text-reveal"><?php echo $heading; ?></h1>
        <div class="heading-l bold hero-home__text text-reveal"><?php echo $text; ?></div>
      </div>
      <div class="hero-home__image">
        <img src="<?php echo $image; ?>" alt="">
      </div>
    </div>
  </section>

  <section class="basic-section about-home card-bg">
    <?php
    $about = get_field('about__home');
    $heading = $about['heading'];
    $list = $about['list'];
    $image = $about['image'];
    $image_2 = $about['image_2'];
    $text = $about['text'];
    $link = $about['link'];
    $button_text = get_field('button_text', 'option');
    ?>
    <div class="boxed centered about-home__container">
      <div class="about-home__col about-home__col--left">
        <h2 class="heading-ml light black about-home__heading"><?php echo $heading; ?></h2>
        <div class="about-home__list">
          <?php if ($list) : foreach ($list as $item) : ?>
              <div class="about-home__list-item">
                <div class="text"><?php echo $item['item']; ?></div>
              </div>
          <?php endforeach;
          endif; ?>
        </div>
        <div class="about-home__image-2">
          <img src="<?php echo $image_2; ?>" alt="">
        </div>
      </div>

      <div class="about-home__col about-home__col--right">
        <div class="about-home__image">
          <img src="<?php echo $image; ?>" alt="">
        </div>
        <div class="text text-container about-home__text"><?php echo $text; ?></div>
        <a class="button about-home__button" href="<?php echo $link; ?>"><?php echo $button_text; ?></a>
      </div>
    </div>
  </section>

  <section class="basic-section sectors-home">
    <?php
    $sectors = get_field('sectors__home');
    $heading = $sectors['heading'];
    $text = $sectors['text'];
    $text_2 = $sectors['text_2'];
    $image = $sectors['image'];
    $list = $sectors['list'];
    $link = $sectors['link'];
    ?>
    <div class="boxed centered sectors-home__container">
      <div class="sectors-home__col sectors-home__col--left">
        <h2 class="heading-ml light black"><?php echo $heading; ?></h2>
        <div class="sectors-home__intro text-container">
          <div class="text"><?php echo $text; ?></div>
          <div class="text"><?php echo $text_2; ?></div>
        </div>
        <div class="sectors-home__image">
          <img src="<?php echo $image; ?>" alt="">
        </div>
      </div>

      <div class="sectors-home__col sectors-home__col--right">
        <div class="sectors-home__list">
          <?php if ($list) : foreach ($list as $item) : ?>
              <div class="white-bg sectors-home__card">
                <div class="sectors-home__card-image">
                  <img src="<?php echo $item['image']; ?>" alt="">
                </div>
                <div class="text medium uppercase black sectors-home__card-label"><?php echo $item['item']; ?></div>
              </div>
          <?php endforeach;
          endif; ?>
        </div>
      </div>

      <a class="button sectors-home__button" href="<?php echo $link; ?>"><?php echo $button_text; ?></a>
    </div>
  </section>

  <section class="basic-section last-section news-home primary-bg white">
    <?php
    $news = get_field('news__home');
    $heading = $news['heading'];
    $text = $news['text'];
    $image = $news['image'];
    $link = $news['link'];
    $latest_posts = new WP_Query(array(
      'post_type' => 'post',
      'posts_per_page' => 3,
    ));
    ?>
    <div class="boxed centered news-home__container">
      <div class="news-home__image">
        <img src="<?php echo $image; ?>" alt="">
      </div>

      <div class="news-home__content">
        <h2 class="heading-ml light"><?php echo $heading; ?></h2>
        <div class="text-l news-home__lead"><?php echo $text; ?></div>

        <div class="news-home__list">
          <?php if ($latest_posts->have_posts()) : while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>
              <a class="news-home__item" href="<?php the_permalink(); ?>">
                <div class="text-ms"><?php echo get_the_date('j F Y'); ?></div>
                <div class="text news-home__item-title"><?php the_title(); ?></div>
                <div class="news-home__item-arrow">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/news-arrow-head.svg" alt="">
                </div>
              </a>
          <?php endwhile;
            wp_reset_postdata();
          endif; ?>
        </div>

        <a class="button button--white news-home__button" href="<?php echo $link; ?>"><?php echo $button_text; ?></a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>
