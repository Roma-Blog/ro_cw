
<?php
/**
 * Template Name: Blog
 */

$type_hero = get_theme_mod( 'blog_hero_variables', 'bg');

get_header(); ?>
<main>
    

    <?php
    $custom_h1 = carbon_get_the_post_meta('seo_h1');

    if (empty($custom_h1)) {
        $custom_h1 = get_the_title();
    } 
    
    get_page_hero($custom_h1, $type_hero);
    ?>


    <section class="blog-cat">
        <div class="container">
            <?php
            $categories = get_categories(array(
                'type' => 'post',
                'taxonomy' => 'category',
                'orderby' => 'name',
                'order' => 'ASC',
                'hide_empty' => true,
            ));

            if ($categories) {
                ?>
                <div class="blog-cat__tax">
                    <ul>
                        <?php
                        foreach ($categories as $category) {
                            echo '<li>';
                            echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">';
                            echo esc_html($category->name);
                            echo ' <span>(' . $category->count . ')</span>';
                            echo '</a>';
                            echo '</li>';
                        }
                        ?>
                    </ul>
                </div>
                <?php
            }
            ?>



            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $posts_query = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'paged' => $paged,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC'
            ));
            
            include(get_template_directory() . '/inc/components/content-blog-loop.php');
            ?>
        </div>
    </section>

    <?php 
    $seo_text = get_the_content();
    
    if($seo_text && !is_paged()){
        ?>
        <section class="blog-seo-text container">
            <div class="text-cont">
                <?php the_content(); ?>
            </div>
        </section>
        <?php
    }
    ?>

</main>
<?php get_footer(); ?>