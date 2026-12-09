<?php /* Template Name: Contact */ ?>
<?php get_header(); ?>

<main class="contact-main">
  <?php
  $hero = get_field('hero__contact');
  $map = get_field('map__contact');
  $form = get_field('form__contact');
  $contact_info = get_field('contact_info', 'option');
  $location = $contact_info['location'];
  $tel = $contact_info['tel'];
  $email = $contact_info['email'];

  $map_link = $map['link'];
  if (!$map_link) {
    $map_link = $location['link'];
  }
  ?>

  <section class="first-section last-section contact-page white" style="background-image: url('<?php echo $hero['image']; ?>');">
    <div class="boxed centered contact-page__container">
      <h1 class="heading-ml bold contact-page__heading text-reveal"><?php echo $hero['heading']; ?></h1>
    </div>

    <div class="contact-page__cards">
      <div class="contact-page__card contact-page__card--form black">
        <?php if ($hero['text']) : ?>
          <div class="text contact-page__text"><?php echo $hero['text']; ?></div>
        <?php endif; ?>
        <?php if ($form['shortcode']) : ?>
          <div class="contact-form">
            <?php echo do_shortcode($form['shortcode']); ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="contact-page__card contact-page__card--info black">
        <?php if ($map['image']) : ?>
          <a class="contact-page__map" href="<?php echo esc_url($map_link); ?>" target="_blank" rel="noopener" aria-label="Google Maps">
            <img src="<?php echo $map['image']; ?>" alt="">
          </a>
        <?php endif; ?>
        <div class="text contact-page__info">
          <?php if ($location['label']) : ?>
            <a href="<?php echo esc_url($location['link']); ?>" target="_blank" rel="noopener"><?php echo $location['label']; ?></a>
          <?php endif; ?>
          <?php if ($email) : ?>
            <a href="mailto:<?php echo $email; ?>">M. <?php echo $email; ?></a>
          <?php endif; ?>
          <?php if ($tel['label']) : ?>
            <a href="<?php echo esc_url($tel['link']); ?>">T. <?php echo $tel['label']; ?></a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
