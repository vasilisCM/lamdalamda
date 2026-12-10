<?php /* Template Name: Απλό κείμενο */ ?>
<?php
// Plain text pages (Privacy Policy, Terms of Use, …): title on the blue band, text in a light panel.
// Also used by page.php for any page without a template.
get_header();
?>

<main class="page-main">
  <?php while (have_posts()) : the_post(); ?>
    <section class="first-section plain-text-hero white">
      <div class="boxed centered">
        <h1 class="heading-ml bold plain-text-hero__heading text-reveal"><?php the_title(); ?></h1>
      </div>
    </section>

    <section class="basic-section last-section panel panel--light plain-text">
      <div class="boxed centered">
        <div class="text text-container ink plain-text__content"><?php the_content(); ?></div>
      </div>
    </section>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
