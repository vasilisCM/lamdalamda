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

// Products: each product category is its own entry in the dashboard and feeds the Products page.
// Not public: no single page per product, they show only on the Products page.
function lls_register_products()
{
  register_post_type('lls_product', array(
    'labels' => array(
      'name'               => 'Προϊόντα',
      'singular_name'      => 'Προϊόν',
      'menu_name'          => 'Προϊόντα',
      'add_new'            => 'Νέο προϊόν',
      'add_new_item'       => 'Νέο προϊόν',
      'edit_item'          => 'Επεξεργασία προϊόντος',
      'new_item'           => 'Νέο προϊόν',
      'search_items'       => 'Αναζήτηση προϊόντων',
      'not_found'          => 'Δεν βρέθηκαν προϊόντα',
      'not_found_in_trash' => 'Δεν βρέθηκαν προϊόντα στα διαγραμμένα',
      'all_items'          => 'Όλα τα προϊόντα',
    ),
    'public'              => false,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => false,
    'exclude_from_search' => true,
    'has_archive'         => false,
    'rewrite'             => false,
    'menu_position'       => 21,
    'menu_icon'           => 'dashicons-products',
    'supports'            => array('title', 'page-attributes'),
  ));
}
add_action('init', 'lls_register_products');

// Order products in the dashboard the same way as on the page (by "Order")
function lls_products_admin_order($query)
{
  if (is_admin() && $query->is_main_query() && $query->get('post_type') === 'lls_product' && !$query->get('orderby')) {
    $query->set('orderby', 'menu_order title');
    $query->set('order', 'ASC');
  }
}
add_action('pre_get_posts', 'lls_products_admin_order');

// The old product list inside the Products page is replaced by the "Προϊόντα" entries: hide it in the editor
add_filter('acf/prepare_field/key=field_bc6710cd1ff3d', '__return_false');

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



// Version = file modification time, so browsers and server caches load every new build
function lls_asset_version($path)
{
  $file = get_template_directory() . $path;
  if (file_exists($file)) {
    return (string) filemtime($file);
  }
  return null;
}

// CSS
function load_css()
{
  wp_enqueue_style('main', get_template_directory_uri() . '/src/css/main.css', array(), lls_asset_version('/src/css/main.css'));
  wp_enqueue_style('temp', get_template_directory_uri() . '/src/css/temp.css', array(), lls_asset_version('/src/css/temp.css'));
}
add_action('wp_enqueue_scripts', 'load_css');


// Javascript
function load_js()
{
  // Global JS
  wp_enqueue_script('main', get_template_directory_uri() . '/dist/global.bundle.js', array(), lls_asset_version('/dist/global.bundle.js'), true);

  // Localize the script with the WordPress AJAX object
  wp_localize_script('main', 'wordpressObject', array('ajaxUrl' => admin_url('admin-ajax.php')));

  // Home Page
  if (is_front_page()) {
    wp_enqueue_script('home', get_template_directory_uri() . '/dist/home.bundle.js', array(), lls_asset_version('/dist/home.bundle.js'), true);
  }

  // Posts Page
  elseif (is_home()) {
    wp_enqueue_script('posts', get_template_directory_uri() . '/dist/posts.bundle.js', array(), lls_asset_version('/dist/posts.bundle.js'), true);
  }

  // Single
  elseif (is_singular('post')) {
    wp_enqueue_script('single', get_template_directory_uri() . '/dist/single.bundle.js', array(), lls_asset_version('/dist/single.bundle.js'), true);
  }

  // About
  elseif (is_page_template('about.php')) {
    wp_enqueue_script('about', get_template_directory_uri() . '/dist/about.bundle.js', array(), lls_asset_version('/dist/about.bundle.js'), true);
  }

  // Products
  elseif (is_page_template('products.php')) {
    wp_enqueue_script('products', get_template_directory_uri() . '/dist/products.bundle.js', array(), lls_asset_version('/dist/products.bundle.js'), true);
  }

  // Contact
  elseif (is_page_template('contact.php')) {
    wp_enqueue_script('contact', get_template_directory_uri() . '/dist/contact.bundle.js', array(), lls_asset_version('/dist/contact.bundle.js'), true);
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
  // Strong selectors + !important: plugins (login customizers) often set their own logo here
  echo '<style id="lls-login-logo">
    body.login #login h1 a,
    body.login #login h1.wp-login-logo a {
      background-image: url("' . esc_url($logo) . '") !important;
      background-size: contain !important;
      background-position: center !important;
      background-repeat: no-repeat !important;
      width: 264px !important;
      height: 57.5px !important;
      max-width: 100% !important;
      margin: 0 auto 32px !important;
    }
  </style>';
}
add_action('login_head', 'lls_login_logo', 999);

add_filter('login_headerurl', function () {
  return home_url('/');
});

add_filter('login_headertext', function () {
  return get_bloginfo('name');
});

// Products: PDF (TDS / SDS) of one row of a properties table.
// Read straight from the post meta (attachment ID), so it works even before the field group is synced.
function lls_product_row_file($post_id, $group_index, $row_index, $type)
{
  $value = get_post_meta($post_id, 'groups_' . $group_index . '_rows_' . $row_index . '_' . $type, true);
  if (!$value) {
    return '';
  }
  if (is_numeric($value)) {
    $url = wp_get_attachment_url((int) $value);
    if ($url) {
      return $url;
    }
    return '';
  }
  return $value;
}

// Download icon (inline, takes the text colour)
function lls_download_icon()
{
  static $svg = null;
  if ($svg === null) {
    $svg = file_get_contents(get_template_directory() . '/assets/img/icons/download.svg');
    $svg = preg_replace('/<svg /', '<svg class="product-file__icon" fill="currentColor" aria-hidden="true" ', $svg, 1);
  }
  return $svg;
}
