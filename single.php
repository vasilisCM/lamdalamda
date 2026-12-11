<?php get_header(); ?>

<main class="page-main">
  <?php while (have_posts()) : the_post();
    // Posts are listed newest first: "next" is the older one, "previous" the newer one
    $next_post = get_previous_post();
    $prev_post = get_next_post();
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

        <?php if ($prev_post || $next_post) : ?>
          <div class="post-article__nav">
            <?php if ($prev_post) : ?>
              <a class="button button--white post-article__prev" href="<?php echo get_permalink($prev_post); ?>">
                <svg class="post-article__arrow" width="48" height="48" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M23.71 33.3099L22.37 31.9699L30.34 23.9999L22.37 16.0299L23.71 14.6899L33.02 23.9999L23.71 33.3099Z"/><path d="M15.36 23.04H31.68V24.96H15.36V23.04Z"/></svg>
                <?php esc_html_e('ΠΡΟΗΓΟΥΜΕΝΟ', 'lamdalamda'); ?>
              </a>
            <?php endif; ?>
            <?php if ($next_post) : ?>
              <a class="button button--white post-article__next" href="<?php echo get_permalink($next_post); ?>">
                <?php esc_html_e('ΕΠΟΜΕΝΟ', 'lamdalamda'); ?>
                <svg class="post-article__arrow" width="48" height="48" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M23.71 33.3099L22.37 31.9699L30.34 23.9999L22.37 16.0299L23.71 14.6899L33.02 23.9999L23.71 33.3099Z"/><path d="M15.36 23.04H31.68V24.96H15.36V23.04Z"/></svg>
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
