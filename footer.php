<?php
$contact_info = get_field('contact_info', 'option');
$social = get_field('social', 'option');
$location = array('label' => '', 'link' => '');
$tel = array('label' => '', 'link' => '');
$email = '';
if ($contact_info) {
  $location = $contact_info['location'];
  $tel = $contact_info['tel'];
  $email = $contact_info['email'];
}
?>
<footer class="footer secondary-bg ink">
  <div class="footer__container boxed centered">

    <!-- Logo & Slogan -->
    <div class="footer__brand">
      <div class="footer__logo-container">
        <a href="<?php echo apply_filters('wpml_home_url', get_home_url()); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.svg" alt="<?php echo get_bloginfo('name'); ?>">
        </a>
      </div>
    </div>

    <!-- Footer Menu -->
    <nav class="footer-menu footer__menu">
      <?php
      wp_nav_menu(
        array(
          'menu' => "footer",
          'container' => '',
          'theme_location' => "footer",
          'items_wrap' => '<ul id="" class="footer-menu__list">%3$s</ul>'
        )
      );
      ?>
    </nav>

    <!-- Contact Info -->
    <div class="footer__contact">
      <div class="text"><?php esc_html_e('Επικοινωνία', 'lamdalamda'); ?></div>
      <ul class="footer__contact-list">
        <?php if ($email) : ?>
          <li class="footer__contact-item">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/email.svg" alt="">
            <a href="mailto:<?php echo $email; ?>"><?php echo $email; ?></a>
          </li>
        <?php endif; ?>
        <?php if ($tel['label']) : ?>
          <li class="footer__contact-item">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/phone.svg" alt="">
            <a href="<?php echo $tel['link']; ?>"><?php echo $tel['label']; ?></a>
          </li>
        <?php endif; ?>
        <?php if ($location['label']) : ?>
          <li class="footer__contact-item">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/location.svg" alt="">
            <a href="<?php echo $location['link']; ?>" target="_blank"><?php echo $location['label']; ?></a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

    <!-- Social -->
    <div class="footer__social">
      <?php
      // Text above the social icons: Global > "Social: τίτλος" (per language with WPML)
      $social_heading = get_field('social_heading', 'option');
      ?>
      <?php if ($social_heading) : ?>
        <div class="text"><?php echo $social_heading; ?></div>
      <?php else : ?>
        <div class="text"><?php esc_html_e('Follow', 'lamdalamda'); ?><br><?php esc_html_e('Our Activity', 'lamdalamda'); ?></div>
      <?php endif; ?>
      <?php if ($social) : ?>
        <ul class="footer__social-list">
          <?php foreach ($social as $item) : ?>
            <li>
              <a href="<?php echo $item['link']; ?>" target="_blank" aria-label="<?php echo $item['label']; ?>">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/<?php echo sanitize_title($item['label']); ?>.svg" alt="<?php echo $item['label']; ?>">
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

  </div>

  <div class="boxed centered footer__bottom text-ms">
    <span>© <?php echo date('Y'); ?> <?php esc_html_e('All Rights Reserved. Created by', 'lamdalamda'); ?> <a href="https://conceptmaniax.gr/" target="_blank">Concept Maniax</a></span>

    <!-- Legal Menu  -->
    <nav>
      <?php
      wp_nav_menu(
        array(
          'menu' => "legal",
          'container' => '',
          'theme_location' => "legal",
          'items_wrap' => '<ul id="" class="footer__legal">%3$s</ul>',
          'fallback_cb' => false
        )
      );
      ?>
    </nav>
  </div>

  <!-- Loader  -->
  <?php include 'components/loader.php'; ?>

  <!-- Back to Top  -->
  <?php include 'components/back-to-top.php'; ?>

</footer>
<?php wp_footer(); ?>
</body>

</html>
