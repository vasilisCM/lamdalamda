<?php
$gallery = get_field('gallery');

if ($gallery): ?>
    <!-- Gallery Grid  -->
    <div class="gallery-carousel carousel basic">
        <div class="carousel__bottom text-ml boxed-sm centered basic">
            <h2 class="heading lowercase accent"><?php _e('Photo Gallery', 'gkougkousis') ?></h2>


            <div class="carousel__buttons">
                <div class="carousel__button carousel__button--previous"></div>
                <div class="carousel__button carousel__button--next"></div>
            </div>
        </div>

        <div class="carousel__track" data-glide-el="track">
            <div class="carousel__container">
                <?php foreach ($gallery as $index => $image): ?>
                    <div class="gallery__item gallery-carousel__item carousel__slide"
                        data-gallery-index="<?php echo esc_attr($index); ?>">
                        <div>
                            <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <!-- Lightbox  -->
    <div class="lightbox lightbox--hidden">
        <div class="boxed centered lightbox__container">
            <div class="lightbox__close">
                <span class="lightbox__close-button heading-ml light">&times;</span>
            </div>

            <div class="carousel__track" data-glide-el="track">
                <div class="carousel__container">
                    <?php foreach ($gallery as $index => $image): ?>
                        <div class="lightbox__item carousel__slide"
                            data-gallery-index="<?php echo esc_attr($index); ?>">
                            <div class="lightbox__img-container">
                                <img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>">
                            </div>
                            <div class="lightbox__caption">
                                <?php echo $image['caption']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="carousel__bottom text-ml">
                <div class="carousel__controls">
                    <div class="carousel__button carousel__button--previous"></div>
                    <div class="carousel__dots" data-glide-el="controls[nav]"></div>
                    <div class="carousel__button carousel__button--next"></div>
                </div>
            </div>

        </div>
    </div>
<?php endif; ?>