<?php
// Inner page hero.
// Expects: $hero (ACF group with heading, text, image) and $hero_class (e.g. "hero-news").
?>
<section class="first-section page-hero <?php echo $hero_class; ?> white" style="background-image: url('<?php echo $hero['image']; ?>');">
  <div class="boxed centered page-hero__container <?php echo $hero_class; ?>__container">
    <h1 class="heading-ml bold page-hero__heading text-reveal"><?php echo $hero['heading']; ?></h1>
    <?php if ($hero['text']) : ?>
      <div class="text-l page-hero__text"><?php echo $hero['text']; ?></div>
    <?php endif; ?>
  </div>
</section>
