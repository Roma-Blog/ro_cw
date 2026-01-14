<?php

$type_hero = get_theme_mod( 'blog_hero_variables', 'bg');

get_header(); ?>
<main>

    <?php
    $term_id = get_queried_object_id();
    $custom_h1 = carbon_get_term_meta($term_id, 'seo_h1_taxonomy');

    if (empty($custom_h1)) {
        $custom_h1 = single_term_title( '', false );
    } 
    
    get_page_hero($custom_h1, $type_hero);
    ?>

    <section class="blog-cat">
        <div class="container">
            <?php
            $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
            $current_category = get_queried_object();
            
            $child_categories = get_categories(array(
                'parent' => $current_category->term_id, 
                'hide_empty' => true,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if ($child_categories) {
                ?>
                <div class="blog-cat__tax">
                    <ul>
                        <?php foreach ($child_categories as $child) : ?>
                            <li>
                                <a href="<?php echo esc_url(get_category_link($child->term_id)); ?>">
                                    <?php echo esc_html($child->name); ?>
                                    <span>(<?php echo $child->count; ?>)</span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php
            } 
            
            $posts_query = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 6,
                'paged' => $paged,
                'post_status' => 'publish',
                'orderby' => 'date',
                'order' => 'DESC',
                'cat' => $current_category->term_id
            ));
            
            include(get_template_directory() . '/inc/components/content-blog-loop.php');
            ?>
        </div>
    </section>
    <?php 
    $seo_text = carbon_get_term_meta($term_id, 'crb_seo_description'); 
    
    if($seo_text && !is_paged()){
        ?>
        <section class="blog-seo-text container">
            <div class="text-cont">
                <?php echo $seo_text ?>
            </div>
        </section>
        <?php
    }
    ?>
    
</main>
<?php get_footer(); ?>