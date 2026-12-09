<?php get_header(); ?>

<main class="page-main">
  <?php while (have_posts()) : the_post();
    $next_post = get_previous_post();
  ?>
    <section class="first-section last-section post-article primary-bg white">
      <div class="boxed centered post-article__container">
        <?php if (has_post_thumbnail()) : ?>
          <div class="post-article__image">
            <img src="<?php the_post_thumbnail_url('full'); ?>" alt="">
          </div>
        <?php endif; ?>

        <h1 class="heading-ml light post-article__title text-reveal"><?php the_title(); ?></h1>

        <div class="post-article__body ink">
          <div class="text-ms black post-article__date"><?php echo get_the_date('j F Y'); ?></div>
          <div class="text text-container post-article__content"><?php the_content(); ?></div>
        </div>

        <?php if ($next_post) : ?>
          <a class="button button--white post-article__next" href="<?php echo get_permalink($next_post); ?>">
            <?php esc_html_e('ΕΠΟΜΕΝΟ', 'lamdalamda'); ?>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/arrow-right.svg" alt="">
          </a>
        <?php endif; ?>
      </div>
    </section>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
