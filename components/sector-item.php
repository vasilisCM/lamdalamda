<?php
// One business sector (Τομείς page).
// Expects: $sector (title, banner, text, image, products), $index (0, 1, 2…) and $products_label.
$side = 'left';
if ($index % 2) {
  $side = 'right';
}
$products = $sector['products'];
?>
<div class="sector-item sector-item--<?php echo $side; ?>">
  <div class="sector-item__banner">
    <?php if ($sector['banner']) : ?>
      <div class="sector-item__banner-image">
        <img src="<?php echo $sector['banner']; ?>" alt="">
      </div>
    <?php endif; ?>
    <div class="boxed centered sector-item__banner-container">
      <h2 class="heading-ml bold white sector-item__title"><?php echo $sector['title']; ?></h2>
    </div>
  </div>

  <div class="boxed centered sector-item__container">
    <?php if ($sector['text'] || $sector['image']) : ?>
      <div class="sector-item__intro">
        <?php if ($sector['text']) : ?>
          <div class="text text-container sectors-bar sector-item__text"><?php echo $sector['text']; ?></div>
        <?php endif; ?>
        <?php if ($sector['image']) : ?>
          <div class="sector-item__image">
            <img src="<?php echo $sector['image']; ?>" alt="">
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <?php if ($products) : ?>
      <div class="sector-item__products">
        <h3 class="text-l black sector-item__products-label"><?php echo $products_label; ?></h3>
        <ul class="sector-item__list">
          <?php foreach ($products as $product) : ?>
            <li class="text-ml black sector-item__product"><?php echo $product['item']; ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
  </div>
</div>
