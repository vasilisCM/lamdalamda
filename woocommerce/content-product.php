<?php

/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined('ABSPATH') || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if (! is_a($product, WC_Product::class) || ! $product->is_visible()) {
	return;
}
?>
<div <?php wc_product_class('product-card', $product); ?>>
	<a href="<?php echo esc_url(get_permalink($product->get_id())); ?>" class="product-card__link">
		<!-- Product Image -->
		<div class="product-card__image">
			<img src="<?php echo esc_url(get_the_post_thumbnail_url($product->get_id(), 'woocommerce_thumbnail')); ?>"
				alt="<?php echo esc_attr($product->get_name()); ?>">
		</div>

		<!-- Product Title -->
		<h3 class="product-card__title"><?php echo esc_html($product->get_name()); ?></h3>

	</a>

	<!-- Product Price -->
	<div class="product-card__price">
		<?php echo $product->get_price_html(); ?>
	</div>

	<!-- Add to Cart Button -->
	<div class="product-card__add-to-cart">
		<?php woocommerce_template_loop_add_to_cart(); ?>
	</div>
</div>