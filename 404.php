<?php get_header(); ?>

<main class="page-main">
  <section class="first-section last-section not-found white">
    <!-- The Lamda Lamda mark, large and faint, as background graphic -->
    <img class="not-found__mark" src="<?php echo get_template_directory_uri(); ?>/assets/img/favicon/favicon.svg" alt="">

    <div class="boxed centered not-found__container">
      <div class="not-found__code">404</div>
      <h1 class="heading-ml bold not-found__heading text-reveal"><?php esc_html_e('Η σελίδα δεν βρέθηκε', 'lamdalamda'); ?></h1>
      <div class="text-l not-found__text"><?php esc_html_e('Η σελίδα που αναζητάτε δεν υπάρχει ή έχει μετακινηθεί.', 'lamdalamda'); ?></div>
      <a class="button button--white not-found__button" href="<?php echo esc_url(apply_filters('wpml_home_url', get_home_url())); ?>"><?php esc_html_e('Επιστροφή στην Αρχική', 'lamdalamda'); ?></a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
