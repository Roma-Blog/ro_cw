<?php
/**
 * Серверный рендеринг для блока отзывов
 */

if (!defined('ABSPATH')) {
    exit;
}

?>
<section class="reviews">
    <h2><?php echo esc_html($attributes['title'] ?? 'Отзывы'); ?></h2>
    <div class="reviews__list itc-slider">
        <div class="reviews__list-wrapper itc-slider-wrapper">
            <div class="itc-slider-items">
        <?php
        $args = [
            'post_type' => 'review',
            'posts_per_page' => $attributes['postsPerPage'] ?? 3,
            'orderby' => 'date',
            'order' => 'DESC',
        ];
        
        

        if (!empty($attributes['category'])) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'review_category',
                    'field' => 'term_id',
                    'terms' => $attributes['category'],
                ]
            ];
        }
        
        $reviews_query = new WP_Query($args);
        
        if ($reviews_query->have_posts()) :
            while ($reviews_query->have_posts()) : $reviews_query->the_post();
                $thumbnail = get_the_post_thumbnail(get_the_ID(), 'medium');
                $review_text = get_post_meta(get_the_ID(), '_review_text', true);

                ?>

                <div class="itc-slider-item review-item">
                    <div class="review-item__top">
                        <?php if ($thumbnail) : ?>
                            <div class="review-item__image"><?php echo $thumbnail; ?></div>
                        <?php else : ?>
                            <div class="review-item__image review-item__image--empty">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/user.png'); ?>" alt="<?php echo esc_attr__('No Image', 'textdomain'); ?>">
                            </div>
                        <?php endif; ?>
                        <p class="review-item__name"><?php the_title(); ?></p>
                    </div>
                    
                    <div class="review-item__content">
                        <?php echo wpautop(esc_html($review_text)); ?>
                    </div>
                    
                    <div class="review-item__date">
                        <?php echo get_the_date('d.m.Y'); ?>
                    </div>
                </div>
                
                <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
            </div> 
        </div> 
            
        <button class="itc-slider-btn itc-slider-btn-prev"></button>
        <button class="itc-slider-btn itc-slider-btn-next"></button>
    </div> 
</section>


