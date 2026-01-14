<?php get_header(); ?>
<main>
    <?php while (have_posts()) : the_post(); ?>
    <section class="post-hero container">
        <?php echo breadcrumbs(); ?>
        <?php the_title('<h1>', '</h1>'); ?>
        <div class="post-hero__meta">
            <span class="post-hero__meta-date">
                <?php 
                printf(
                    'Опубликовано: %s',
                    '<time datetime="' . esc_attr(get_the_date('c')) . '">' . 
                    esc_html(get_the_date()) . 
                    '</time>'
                );
                ?>
            </span>
            
            <span class="post-hero__meta-author">
                <?php 
                printf(
                    'Автор: %s', 
                    esc_html(get_the_author())
                );
                ?>
            </span>
            
            <span class="post-hero__meta-cat">
                <?php

                $all_categories = get_the_category();

                if ($all_categories) {

                    $links = array();
                    foreach ($all_categories  as $category) {
                        $links[] = sprintf(
                            '<a href="%s">%s</a>',
                            esc_url(get_category_link($category->term_id)),
                            esc_html($category->name)
                        );
                    }
                    echo implode(', ', $links);
                }
                ?>
            </span>
        </div>

        <?php if (has_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <?php the_post_thumbnail('large', array('class' => 'img-fluid')); ?>
            </div>
        <?php endif; ?>
        
    </section>
    <section class="post-cont container">
        <div class="text-cont">
            <?php the_content(); ?>  
        </div>    
    </section>
    <section class="post-nav container">
        <nav>
            <div class="post-nav__previous">
                <?php previous_post_link('%link', '← Предыдущая запись'); ?>
            </div>
            <div class="post-nav__next">
                <?php next_post_link('%link', 'Следующая запись →'); ?>
            </div>
        </nav>
    </section>
    <?php endwhile; ?>
</main>


<?php get_footer(); ?>