<?php

// WooCommerce support
function mytheme_add_woocommerce_support()
{
    add_theme_support('woocommerce');
}
add_action('after_setup_theme', 'mytheme_add_woocommerce_support');

// API Modules
include_once(get_template_directory() . '/api/filter-products.php');


// Javascript
function woocommerce_js()
{
    // WooCommerce Pages
    if (is_woocommerce()) {
        wp_enqueue_script('woocommerce-custom', get_template_directory_uri() . '/dist/woocommerce.bundle.js', array('jquery'), null, true);

        // Archives
        if (is_shop() || is_product_category() || is_product_tag()) {
            wp_enqueue_script('archive-product-custom', get_template_directory_uri() . '/dist/archiveProduct.bundle.js', array('jquery'), null, true);
        }

        // Product
        if (is_product()) {
            wp_enqueue_script('single-product-custom', get_template_directory_uri() . '/dist/singleProduct.bundle.js', array('jquery'), null, true);
        }
    } elseif (is_cart()) {
        wp_enqueue_script('cart-custom', get_template_directory_uri() . '/dist/cart.bundle.js', array('jquery'), null, true);
    }
}
add_action('wp_enqueue_scripts', 'woocommerce_js');

// Limit WooCommerce hooks from fetching unnecessary data
function customize_woocommerce_hooks()
{
    // Adjust 'woocommerce_single_product_summary'
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_title', 5); // Remove Product Title
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10); // Remove Ratings
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20); // Remove Short Description
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40); // Remove Product Metadata
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50); // Remove Product Share

    // Adjust 'woocommerce_before_single_product_summary'
    remove_action('woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10); // Remove "Sale" badge
}
add_action('init', 'customize_woocommerce_hooks');

// Include scripts for product gallery
add_theme_support('wc-product-gallery-zoom');
add_theme_support('wc-product-gallery-lightbox');
add_theme_support('wc-product-gallery-slider');
