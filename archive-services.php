<?php get_header(); ?>

<main>

    <?php
    
    get_page_hero('test', 'bg');
    ?>

    <section class="services-archive">
        <div class="container">
            <?php if (have_posts()) : ?>
                <ul class="services-archive__list">
                    <?php 
                        while (have_posts()) : the_post(); 
                        $post_id = get_the_ID();
                        $annotation = get_post_meta( $post_id, 'service_annotation', true );
                    ?>
                        <li id="post-<?php the_ID(); ?>" class="services-archive__item">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="services-archive__thumbnail moving-pattern">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="services-archive__text">
                                <h2 class="services-archive__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <?php 
                                    if ( $annotation ) {
                                        echo '<div class="services-archive__annotation">' . wpautop( esc_html( $annotation ) ) . '</div>';
                                    }
                                ?>
                                <a href="<?php the_permalink(); ?>" class="services-archive__read-more">Подробнее</a>
                            </div>

                        </li>
                    <?php endwhile; ?>
                </ul>
                <!-- Пагинация -->
                <div class="services-pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('Назад'),
                        'next_text' => __('Вперед'),
                    ));
                    ?>
                </div>
            <?php else : ?>
                <p>Услуги не найдены.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>