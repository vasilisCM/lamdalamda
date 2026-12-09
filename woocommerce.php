<?php
get_header();
?>

<!-- This page is the same for all woocommerce pages and anything static will be displayed in every WooCommerce page.  -->

<main class="main">

    <?php

    if (is_singular('product')) {
        woocommerce_content();
    } else {
        //For ANY product archive.
        //Product taxonomy, product search or /shop landing
        wc_get_template('archive-product.php');
    }
    ?>

</main>
<?php
get_footer();
?>