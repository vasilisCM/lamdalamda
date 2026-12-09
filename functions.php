<?php

// Translations (WPML String Translation picks these up from the "lamdalamda" domain)
function theme_setup()
{
  load_theme_textdomain('lamdalamda', get_template_directory() . '/languages');
}
add_action('after_setup_theme', 'theme_setup');

// Content entry from the Figma design (fills empty fields only)
include_once(get_template_directory() . '/inc/seed-content.php');

// Keep large images (hero backgrounds) sharp on 4K screens: WordPress scales down anything wider than 2560px by default
add_filter('big_image_size_threshold', function () {
  return 3840;
});

// API Modules
include_once(get_template_directory() . '/api/load-more-posts.php');

// Menus
function theme_menus()
{
  $locations = array(
    'main' => "Main",
    'footer' => "Footer",
    'legal' => "Legal",
  );
  register_nav_menus($locations);
}
add_action('init', 'theme_menus');


// ACF Options Page (Global settings)
if (function_exists('acf_add_options_page')) {
  acf_add_options_page(array(
    'page_title' => 'Global',
    'menu_title' => 'Global',
    'menu_slug'  => 'global',
    'capability' => 'edit_posts',
    'redirect'   => false,
    'icon_url'   => 'dashicons-admin-site',
  ));
}

// Body class for Pages
function custom_body_classes($classes)
{
  if (is_page()) {
    $template_file = get_page_template_slug();

    if ($template_file) {
      //  Template file name (without extension)
      $classes[] = basename($template_file, '.php');
    }
  }

  return $classes;
}
add_filter('body_class', 'custom_body_classes');



// CSS
function load_css()
{
  wp_enqueue_style('main', get_template_directory_uri() . '/src/css/main.css');
  wp_enqueue_style('temp', get_template_directory_uri() . '/src/css/temp.css');
}
add_action('wp_enqueue_scripts', 'load_css');


// Javascript
function load_js()
{
  // Global JS
  wp_enqueue_script('main', get_template_directory_uri() . '/dist/global.bundle.js', array(), false, true);

  // Localize the script with the WordPress AJAX object
  wp_localize_script('main', 'wordpressObject', array('ajaxUrl' => admin_url('admin-ajax.php')));

  // Home Page
  if (is_front_page()) {
    wp_enqueue_script('home', get_template_directory_uri() . '/dist/home.bundle.js', array(), null, true);
  }

  // Posts Page
  elseif (is_home()) {
    wp_enqueue_script('posts', get_template_directory_uri() . '/dist/posts.bundle.js', array(), null, true);
  }

  // Single
  elseif (is_singular('post')) {
    wp_enqueue_script('single', get_template_directory_uri() . '/dist/single.bundle.js', array(), null, true);
  }

  // About
  elseif (is_page_template('about.php')) {
    wp_enqueue_script('about', get_template_directory_uri() . '/dist/about.bundle.js', array(), null, true);
  }

  // Products
  elseif (is_page_template('products.php')) {
    wp_enqueue_script('products', get_template_directory_uri() . '/dist/products.bundle.js', array(), null, true);
  }

  // Contact
  elseif (is_page_template('contact.php')) {
    wp_enqueue_script('contact', get_template_directory_uri() . '/dist/contact.bundle.js', array(), null, true);
  }
}
add_action('wp_enqueue_scripts', 'load_js');


// WOOCOMMERCE
// require_once get_template_directory() . '/woocommerce-functions.php';

// Favicon (the Lamda Lamda mark). A Site Icon set in Customizer takes over.
function lls_favicon() {
  if (has_site_icon()) {
    return;
  }
  $dir = get_template_directory_uri() . '/assets/img/favicon';
  echo '<link rel="icon" href="' . esc_url($dir . '/favicon.svg') . '" type="image/svg+xml">' . "\n";
  echo '<link rel="icon" href="' . esc_url($dir . '/favicon-32.png') . '" sizes="32x32" type="image/png">' . "\n";
  echo '<link rel="icon" href="' . esc_url($dir . '/favicon-192.png') . '" sizes="192x192" type="image/png">' . "\n";
  echo '<link rel="apple-touch-icon" href="' . esc_url($dir . '/apple-touch-icon.png') . '">' . "\n";
}
add_action('wp_head', 'lls_favicon');
add_action('admin_head', 'lls_favicon');

// Login screen: client logo instead of the WordPress logo
function lls_login_logo() {
  $logo = get_template_directory_uri() . '/assets/img/logo.svg';
  echo '<style>
    .login h1 a {
      background-image: url("' . esc_url($logo) . '");
      background-size: contain;
      background-position: center;
      width: 264px;
      height: 58px;
      margin-bottom: 32px;
    }
  </style>';
}
add_action('login_enqueue_scripts', 'lls_login_logo');

add_filter('login_headerurl', function () {
  return home_url('/');
});

add_filter('login_headertext', function () {
  return get_bloginfo('name');
});
