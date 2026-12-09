<?php

/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */

defined('ABSPATH') || exit;
?>

<section class="first-section hero">
	<div class="boxed centered">
		<div>
			<?php woocommerce_breadcrumb(); ?>
		</div>
		<h1>
			<?php
			if (is_shop()) {
				echo esc_html__('Shop', 'woocommerce');
			} elseif (is_product_category()) {
				single_term_title();
			} elseif (is_product_tag()) {
				single_term_title();
			} else {
				esc_html_e('Products', 'woocommerce');
			}
			?>
		</h1>



		<div>
			<?php
			if (is_product_category() || is_product_tag()) {
				echo wpautop(term_description());
			} elseif (is_shop()) {
				$shop_page_id = wc_get_page_id('shop');
				if ($shop_page_id > 0) {
					$page = get_post($shop_page_id);
					if ($page) {
						echo apply_filters('the_content', $page->post_content);
					}
				}
			}
			?>
		</div>

	</div>
</section>

<section class="basic last-section">
	<div class="boxed centered">
		<div class="woo-filters">
			<h4>Filters</h4>

			<div class="woo-filters__container">

				<!-- Loop to Fetch Product Attributes -->
				<?php
				$product_attributes = wc_get_attribute_taxonomies();

				if (!empty($product_attributes)) :
					foreach ($product_attributes as $attribute) :
						$attribute_taxonomy = wc_attribute_taxonomy_name($attribute->attribute_name);
						$terms = get_terms(array('taxonomy' => $attribute_taxonomy, 'hide_empty' => true));

						if (!empty($terms)) :
				?>
							<div class="woo-filters__item">
								<label for="<?php echo esc_attr($attribute_taxonomy); ?>">
									<?php echo esc_html($attribute->attribute_label); ?>
								</label>
								<select name="<?php echo esc_attr($attribute_taxonomy); ?>" id="<?php echo esc_attr($attribute_taxonomy); ?>" class="woo-filters__dropdown">
									<option value=""><?php printf(__('Select %s', 'woocommerce'), esc_html($attribute->attribute_label)); ?></option>
									<?php foreach ($terms as $term) : ?>
										<option value="<?php echo esc_attr($term->slug); ?>">
											<?php echo esc_html($term->name); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</div>
				<?php
						endif;
					endforeach;
				endif;
				?>

				<!-- Price Slider -->
				<div class="woo-filters__item">
					<div id="price-slider"></div>
					<div class="price-slider-values">
						<span><?php esc_html_e('Min:', 'woocommerce'); ?> <span id="min-price"><?php echo wc_price(0); ?></span></span>

						<input type="range"
							id="price-range"
							min="0"
							max="1000"
							value="500"
							step="1"
							class="woo-filters__range">

						<span><?php esc_html_e('Max:', 'woocommerce'); ?> <span id="max-price"><?php echo wc_price(1000); ?></span></span>
					</div>
				</div>
			</div>
		</div>

		<?php
		// get_header('shop');

		if (woocommerce_product_loop()) {
			woocommerce_product_loop_start();
		?>

			<div class="archive-grid">
				<?php
				if (wc_get_loop_prop('total')) {
					while (have_posts()) {
						the_post();

						/**
						 * Hook: woocommerce_shop_loop.
						 */
						do_action('woocommerce_shop_loop');

						wc_get_template_part('content', 'product');
					}
				}
				?>

				<div class="archive-grid__loader hidden">
					<div class="loader__spinner"></div>
				</div>
			</div>

			<div class="archive-grid__bottom">
				<div class="archive-grid__no-more-posts"><?php echo __('No more products', 'boilerplate'); ?></div>
			</div>

		<?php
			woocommerce_product_loop_end();

			do_action('woocommerce_after_shop_loop');
		} else {
			do_action('woocommerce_no_products_found');
		}

		do_action('woocommerce_after_main_content');
		?>
	</div>
</section>