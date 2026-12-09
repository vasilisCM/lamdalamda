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

        <!-- Language Switcher -->
        <?php
        $languages = apply_filters('wpml_active_languages', null, array('skip_missing' => 0, 'orderby' => 'code', 'order' => 'asc'));
        if ($languages && count($languages) > 1) : ?>
          <ul class="main-menu__languages">
            <?php foreach ($languages as $language) : ?>
              <li>
                <a class="<?php if ($language['active']) echo 'main-menu__language--active'; ?>" href="<?php echo esc_url($language['url']); ?>" hreflang="<?php echo esc_attr($language['code']); ?>"><?php echo esc_html(strtoupper(substr($language['code'], 0, 2))); ?></a>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </nav>

      <!-- Hamburger  -->
      <div class="hamburger" pressed="false">
        <div class="main-menu__mobile-button hamburger__button"></div>
      </div>

      <!-- Search Toggle -->
      <div class="search__toggle hidden">
        <button class="black search__submit-button text primary"></button>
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