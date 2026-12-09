<?php get_header(); ?>

<main class="page-main">
  <?php
  $hero = get_field('hero__news', get_option('page_for_posts'));
  $hero_class = 'hero-news';
  include 'components/page-hero.php';
  ?>

  <section class="basic-section last-section posts-news panel">
    <div class="boxed centered posts-news__container">
      <div class="posts-news__grid archive-grid">
        <?php if (have_posts()) : while (have_posts()) : the_post();
            include 'components/post-card.php';
          endwhile;
        endif; ?>
      </div>

      <div class="posts-news__pagination text">
        <?php the_posts_pagination(array('mid_size' => 1, 'prev_text' => '&larr;', 'next_text' => '&rarr;')); ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
