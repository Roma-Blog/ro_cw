<?php

if (!defined('ABSPATH')) {
    exit;
}


// echo '<pre>';
// print_r($attributes);
// echo '</pre>';

?>

<section class="gallery-block">
    <h2><?php echo esc_html($attributes['title'] ?? 'Галерея изображений'); ?></h2>
    <?php if ($attributes['galleryType'] === 'grid'): ?>
        <div class="gallery-block__list gallery-grid">
            <?php 
            $index = 0;
            foreach ($attributes['images'] as $image): 
                $image_id = $image['id'] ?? 0;
                $image_alt = $image['alt'] ?? '';
                
                if ($image_id && wp_attachment_is_image($image_id)):
            ?>
            <div class="gallery-block__item" data-index="<?php echo $index; $index += 1; ?>" data-full-image="<?php echo $image['fullUrl'] ?? '' ?>">
                <?php 
                    echo wp_get_attachment_image(
                        $image_id, 
                        'medium',
                        false, 
                        [
                            'class' => 'gallery-block__image',
                            'alt' => esc_attr($image_alt),
                            'loading' => 'lazy'
                        ]
                    );
                ?>
            </div>
            <?php elseif ($image_id): ?>
                <div class="gallery-block__item gallery-block__item-error">
                    <p>Изображение #<?php echo esc_html($image_id); ?> не найдено</p>
                </div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <dialog class="gallery-lightbox">
            <div class="gallery-lightbox__img-box">
                <img class="gallery-lightbox__img" src="" alt="">
            </div>

            <button class="gallery-lightbox__close gallery-lightbox__btn">X</button>
            <button class="gallery-lightbox__prev gallery-lightbox__btn">⮜</button>
            <button class="gallery-lightbox__next gallery-lightbox__btn">⮞</button>
        </dialog>
    <?php elseif ($attributes['galleryType'] === 'slider'): ?>
        <div class="gallery-block__slider itc-slider">
            <div class="gallery-block__wrapper itc-slider-wrapper">
                <div class="gallery-block__items itc-slider-items">
                    <?php 
                    foreach ($attributes['images'] as $image): 
                        $image_id = $image['id'] ?? 0;
                        $image_alt = $image['alt'] ?? '';
                        
                        if ($image_id && wp_attachment_is_image($image_id)):
                    ?>
                    <div class="gallery-block__item itc-slider-item">
                        <img src="<?php echo $image['fullUrl'] ?>" alt="<?php echo $image_alt; ?>">
                    </div>
                    <?php elseif ($image_id): ?>
                        <div class="gallery-block__item gallery-block__item-error">
                            <p>Изображение #<?php echo esc_html($image_id); ?> не найдено</p>
                        </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="itc-slider-btn itc-slider-btn-prev"></button>
            <button class="itc-slider-btn itc-slider-btn-next"></button>
        </div>
    <?php endif; ?>
</section>

