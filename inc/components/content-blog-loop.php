
<ul class="blog__posts-list">
    
    <?php
    $show_date = get_theme_mod('blog_show_date', true);
    $show_author = get_theme_mod('blog_show_author', true);
    $show_anatation = get_theme_mod( 'blog_show_anatation', true);
    $show_category = get_theme_mod( 'blog_show_categories', true);
    $show_link_rm = get_theme_mod( 'blog_show_link_more', true);

    $format_date = get_theme_mod( 'blog_date_format', 'd.m.Y');
    $text_rm = get_theme_mod( 'blog_show_link_more_text', 'Читать дальше');

    
    ?>

    

    <?php if ($posts_query->have_posts()) : ?>
        <?php while ($posts_query->have_posts()) : $posts_query->the_post(); ?>
            <li id="post-<?php the_ID(); ?>" class="blog__pi">
                <div class="blog__pi-img-box">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium_large', array(
                            'alt' => esc_attr(get_the_title()),
                        )); ?>
                    <?php else : ?>
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/zaglushka.webp" alt="">
                    <?php endif; ?>
                </div>
                <div class="blog__pi-cont-box">
                    <p class="blog__pi-post-title">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </p>


                    <?php 
                    if ($show_anatation) : 

                        $anatation = carbon_get_the_post_meta('post_anatation');
                        if ($anatation) : ?>
                            <div class="blog__pi-anatation">
                                <?php echo wp_trim_words($anatation, 16, '...');?>
                            </div>
                        <?php elseif (get_the_excerpt()) : ?>
                            <div class="blog__pi-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 16, '...'); ?>
                            </div>
                        <?php endif; 
                        endif; 

                    ?>

                    <?php if ($show_author || $show_date):?>
                        <div class="blog__pi-meta">
                            <?php if ($show_date):?>
                                <span class="blog__pi-date">
                                    <?php echo get_the_date($format_date);?>
                                </span>
                            <?php endif; ?>

                            <?php if (get_the_author() && $show_author) : ?>
                                <span class="blog__pi-author">
                                    <?php echo get_the_author(); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php 

                    if ($show_category):
                        $categories = get_the_category();
                        if (!empty($categories)) : ?>
                            <div class="blog__pi-categories">
                                <?php foreach ($categories as $category) : ?>
                                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" 
                                    class="blog__pi-category">
                                        <?php echo esc_html($category->name); ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif;
                    endif; ?>

                    <?php if ($show_link_rm): ?>
                        <div class="blog__pi-link">
                            <a href="<?php the_permalink(); ?>"><?php echo $text_rm ?></a>
                        </div>
                    <?php endif; ?>

                </div>
            </li>
        <?php endwhile; ?>
    </ul>
    
    <div class="blog-cat__paginate">
        <?php
        $big = 999999999;
        echo paginate_links(array(
            'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'total' => $posts_query->max_num_pages,
            'prev_text' => __('&laquo; Назад'),
            'next_text' => __('Вперед &raquo;'),
        ));
        ?>
    </div>
    
    <?php wp_reset_postdata(); ?>
    
    <?php else : ?>
        <div class="no-posts-found">
            <h2><?php _e('Записей не найдено', 'textdomain'); ?></h2>
            <p><?php _e('На данный момент нет опубликованных записей.', 'textdomain'); ?></p>
        </div>
    <?php endif; ?>