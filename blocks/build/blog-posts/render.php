<?php


if (!defined('ABSPATH')) {
    exit;
}

// echo '<pre>';
// print_r($attributes);
// echo '</pre>';

?>
<section class="blog-posts">
    <h2><?php echo esc_html($attributes['title'] ?? 'Полезные статьи'); ?></h2>
    <ul class="blog-posts__list">
        <?php
        $category_id = $attributes['category'];

        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'date',
            'order'          => 'DESC',
            'cat'            => $category_id,
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                ?>
                <li class="blog-posts__item">
                    <div class="blog-posts__item-img-box">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('medium'); ?>
                        <?php else: ?>
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/zaglushka.webp" alt="">
                        <?php endif; ?>
                    </div>
                    <h3 class="blog-posts__item-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h3>
                    <div class="blog-posts__item-meta">
                        <span class="blog-posts__item-date"><?php echo get_the_date(); ?></span>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="blog-posts__item-more">
                        Читать далее >>>
                    </a>
                </li>
                <?php
            }
            
            wp_reset_postdata();
        } else {
            echo '<li>Посты в данной категории не найдены.</li>';
        }
        ?>
    </ul>
</section>


