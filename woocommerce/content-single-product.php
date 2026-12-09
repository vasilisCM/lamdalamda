<?php

/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

// Custom section: Manually call only what you need
?>

<section class="first-section hero">
	<div class="boxed centered single-product-hero__container">

		<div class="woocommerce-product-gallery">
			<?php
			/**
			 * WooCommerce Hook: woocommerce_before_single_product_summary
			 *
			 * Outputs the product image gallery with all necessary markup and attributes.
			 */
			do_action('woocommerce_before_single_product_summary');
			?>
		</div>

		<div>
			<div>
				<?php woocommerce_breadcrumb(); ?>
			</div>

			<!-- Product Title -->
			<h1 class="single-product__heading"><?php echo get_the_title(); ?></h1>


			<!-- Product Short Description -->
			<div class="single-product__short-description">
				<?php echo get_the_excerpt(); ?>
			</div>


			<!-- Price Container -->
			<div class="single-product__price-container">
				<?php
				// Price
				do_action('woocommerce_single_product_summary_price'); // Fetches only the price
				?>
			</div>

			<!-- Add to Cart Container -->
			<div class="single-product__add-to-cart-container">
				<?php
				// Quantity, Variations, Add to Cart
				do_action('woocommerce_single_product_summary'); // For add-to-cart functionality
				?>
			</div>
		</div>

	</div>
</section>

<section class="basic">
	<div class="boxed centered">
		<div class="tabs">
			<div class="tabs__buttons">
				<div class="tabs__button">
					<?php echo __('Description', 'boilerplate'); ?>
				</div>
				<div class="tabs__button">
					<?php echo __('Additional Information', 'boilerplate'); ?>
				</div>
			</div>

			<div class="tabs__contents">
				<!-- Product Long Description -->
				<div class="tabs__content">
					<?php echo get_the_content(); ?>
				</div>

				<!-- Product Attributes -->
				<div class="tabs__content tabs__content--hidden">
					<?php
					global $product;

					// Get product attributes
					$attributes = $product->get_attributes();

					if (!empty($attributes)) : ?>
						<div class="product-attributes">
							<?php foreach ($attributes as $attribute) :
								// Check if the attribute is visible on the product page
								if ($attribute->get_visible()) :
									$name = wc_attribute_label($attribute->get_name()); // Get attribute label
									$values = array();

									if ($attribute->is_taxonomy()) {
										// If attribute is taxonomy-based (e.g., global attribute), get term names
										$terms = wp_get_post_terms($product->get_id(), $attribute->get_name(), array('fields' => 'names'));
										$values = !empty($terms) ? $terms : array();
									} else {
										// If attribute is custom (manually added per product), use get_options()
										$values = $attribute->get_options();
									}

									$value_display = !empty($values) ? implode(', ', $values) : __('N/A', 'boilerplate');
							?>
									<div class="product-attribute">
										<div class="product-attribute__name">
											<strong><?php echo esc_html($name); ?>:</strong>
										</div>
										<div class="product-attribute__value">
											<?php echo esc_html($value_display); ?>
										</div>
									</div>
								<?php endif; ?>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<p><?php echo __('No additional information available.', 'boilerplate'); ?></p>
					<?php endif; ?>
				</div>



			</div>
		</div>
	</div>
</section>

<section class="basic last-section">
	<div class="boxed centered">

	</div>
</section>



<?php do_action('woocommerce_after_single_product'); ?>