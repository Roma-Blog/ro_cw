<?php

get_header();

while (have_posts()) : the_post(); 

$post_id = get_the_ID();

$price = get_post_meta( $post_id, 'service_price', true );

/**
 * Код для вывода в шаблоне (например, в single.php или page.php).
 * Обычно этот код находится внутри цикла WordPress.
 */

$post_id = get_the_ID();
$custom_h1 = get_post_meta( $post_id, 'seo_h1', true );

?>
    <main>
        <section class="single-service-hero">
            <div class="single-service-hero__cont container">
                <div class="single-service-hero__breadcrumbs">
                    <?php breadcrumbs();?>
                </div>
                <?php 

                if ( ! empty( $custom_h1 ) ) {
                    echo '<h1>' . esc_html( $custom_h1 ) . '</h1>';
                } else {
                    the_title( '<h1>', '</h1>' );
                } 

                if ( $price ) {
                    echo '<div class="single-service-hero__price"> Цена: <span class="price-value">' . esc_html( $price ) . '</span></div>';
                }
                ?>
                
            </div>
            
        </section>
        <div class="service-content container">
            <?php the_content(); ?>
        </div>

    </main>
<?php endwhile;

get_footer();