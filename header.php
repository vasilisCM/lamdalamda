<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Geologica:wght@300..700&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>

<body <?php body_class('body'); ?>>
  <header class="header">
    <div class="header__container boxed centered">

      <div class="header__logo-container">
        <a href="<?php echo apply_filters('wpml_home_url', get_home_url()); ?>">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-white.svg" alt="<?php echo get_bloginfo('name'); ?>">
        </a>
      </div>



      <!-- Main Menu -->
      <nav class="main-menu main-menu--closed white">

        <?php
        wp_nav_menu(
          array(
            'menu' => "main",
            'container' => '',
            'theme_location' => "main",
            'items_wrap' => '<ul id="" class="main-menu__list" data-lenis-prevent>%3$s</ul>'
          )
        );
        ?>
      </nav>

      <!-- Hamburger  -->
      <div class="hamburger" pressed="false">
        <div class="main-menu__mobile-button hamburger__button"></div>
      </div>

      <!-- Search Toggle -->
      <div class="search__toggle hidden">
        <button class="black search__submit-button text primary"></button>
      </div>

      <!-- Language Switcher -->
      <div class="language-switcher text-m hidden">
        <?php do_action('wpml_add_language_selector'); ?>
      </div>

      <!-- Search Form -->
      <div class="absolute white-bg search__header search--hidden">
        <div class="boxed-sm centered full-width relative search__container">

          <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="search__form padding-block">
            <input type="search" class="search__input text-ml" placeholder="<?php echo esc_attr_x('Search', 'placeholder', 'boilerplate'); ?>" value="<?php echo get_search_query(); ?>" name="s" title="<?php echo esc_attr_x('Search for:', 'label', 'boilerplate'); ?>">

            <button type="submit" class="search__submit-button text-ml primary" aria-label="<?php echo esc_attr_x('Search', 'submit button', 'boilerplate'); ?>"></button>
          </form>

          <div class="search__close-button text-l">
            &times;
          </div>
        </div>

      </div>
    </div>
  </header>