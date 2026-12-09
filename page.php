<?php get_header(); ?>

<!-- Default page (e.g. Privacy Policy, Terms of Use): same layout as a news article -->
<main class="page-main">
  <?php while (have_posts()) : the_post(); ?>
    <section class="first-section last-section post-article legal-page primary-bg white">
      <div class="boxed centered post-article__container">
        <h1 class="heading-ml light post-article__title text-reveal"><?php the_title(); ?></h1>

        <div class="post-article__body ink">
          <div class="text text-container post-article__content legal-page__content"><?php the_content(); ?></div>
        </div>
      </div>
    </section>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
