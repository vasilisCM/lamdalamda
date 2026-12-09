<a href="<?php the_permalink(); ?>" class="post-card archive-grid__post">
  <div class="post-card__image">
    <?php if (has_post_thumbnail()) : ?>
      <img src="<?php the_post_thumbnail_url('large'); ?>" class="archive-grid__featured-img" alt="">
    <?php endif; ?>
  </div>
  <h2 class="text-ml black post-card__title archive-grid__title"><?php the_title(); ?></h2>
  <div class="post-card__body">
    <div class="text-ms black post-card__date"><?php echo get_the_date('j F Y'); ?></div>
    <div class="text ink post-card__excerpt archive-grid__excerpt"><?php echo get_the_excerpt(); ?></div>
  </div>
</a>
