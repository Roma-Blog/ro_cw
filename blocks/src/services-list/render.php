<?php

if (!defined('ABSPATH')) {
    exit;
}

// echo '<pre>';
// print_r($attributes);
// echo '</pre>';


if (empty($attributes['selectedServices']) || !is_array($attributes['selectedServices'])) {
    return;
}

$filter_ids = array_column($attributes['selectedServices'], 'id');

$filtered_args = array(
    'post_type'      => 'services',
    'post__in'       => $filter_ids,
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => 'post__in',
);

$filtered_services = new WP_Query($filtered_args);

?> 
<section class="block-services-list services-list">
    <h2 class="services-list__title"><?php echo esc_html($attributes['title']); ?></h2>
    <ul class="services-list__list">
        <?php
            if ($filtered_services->have_posts()) {
                while ($filtered_services->have_posts()) {
                    $filtered_services->the_post();
                    $post_id = get_the_ID();

                    $annotation = get_post_meta($post_id, 'service_annotation', true);
                    ?>
                    
                    <li class="services-list__item services-item">
                        <div class="services-item__icon-box">
                            <?php the_post_thumbnail('thumbnail', array(
                            'class' => 'services-item__icon',
                            'alt'   => get_the_title()
                            )); ?>
                        </div>
                        <h3 class="services-item__title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h3>
                        <a href="<?php the_permalink(); ?>">Подробнее >>></a>
                    </li>
                    <?php
                }
                
                wp_reset_postdata();
            } else {
                echo 'Не найдено услуг с указанными ID.';
            }
        ?>
    </ul>
</section>

