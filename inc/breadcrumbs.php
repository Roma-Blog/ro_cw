<?php
if (!defined('ABSPATH')) {
    exit; 
}


// Функции для получения ссылки на page-blog.php
function get_blog_page_id() {
    static $blog_page_id = null;
    
    if ($blog_page_id !== null) {
        return $blog_page_id;
    }
    
    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => 'page-blog.php',
        'number' => 1,
        'post_status' => 'publish'
    ));
    
    $blog_page_id = !empty($pages) ? $pages[0]->ID : 0;
    return $blog_page_id;
}

function get_blog_page_url() {
    $blog_page_id = get_blog_page_id();
    return $blog_page_id ? get_permalink($blog_page_id) : '';
}

function get_blog_page_title() {
    $blog_page_id = get_blog_page_id();
    return $blog_page_id ? get_the_title($blog_page_id) : 'Блог';
}






function breadcrumbs($args = array()) {
    $defaults = array(
        'delimiter'   => ' / ',
        'home_text'   => 'Главная',
        'before_item' => '<li>',
        'after_item'  => '</li>',
        'before_last' => '<li>',
        'after_last'  => '</li>',
    );
    
    $args = wp_parse_args($args, $defaults);
    
    echo '<ul class="breadcrumbs">';
    
    echo $args['before_item'] . '<a href="' . home_url('/') . '">' . $args['home_text'] . '</a>' . $args['after_item'];
    

    
    if (is_page() && !is_front_page()) {
        $post = get_post();
        
        // Если есть родительские страницы
        if ($post->post_parent) {
            $parents = get_post_ancestors($post->ID);
            $parents = array_reverse($parents);
            
            foreach ($parents as $parent_id) {
                echo $args['before_item'] . '<a href="' . get_permalink($parent_id) . '">' . get_the_title($parent_id) . '</a>' . $args['after_item'];
                
            }
        }
        
        echo $args['before_last'] . get_the_title() . $args['after_last'];
    }
    
    elseif (is_single()) {

        $categories = get_the_category();

        if('post' == get_post_type()){//добавляю ссылку на page-blog.php если эта пост блога
            $blog_page_id = get_blog_page_id();
            
            if ($blog_page_id) {
                $blog_page_title = get_the_title($blog_page_id) ?: $args['blog_text'];
                echo $args['before_item'] . '<a href="' . get_permalink($blog_page_id) . '">' . $blog_page_title . '</a>' . $args['after_item'];
            }
        } else if ('services' == get_post_type()){
            $post_type_obj = get_post_type_object(get_post_type());

            if ($post_type_obj) {
                $post_type_label = $post_type_obj->labels->name;

                echo $args['before_item'] . '<a href="' . get_post_type_archive_link('services') . '">' . $post_type_label . '</a>' . $args['after_item'];
            }
        }
        

        if ($categories) {
            $category = $categories[0]; // Берем первую категорию
            
            $cat_parents = get_ancestors($category->term_id, 'category');
            $cat_parents = array_reverse($cat_parents);
            
            foreach ($cat_parents as $cat_id) {
                $parent_cat = get_term($cat_id, 'category');
                echo $args['before_item'] . '<a href="' . get_category_link($parent_cat->term_id) . '">' . $parent_cat->name . '</a>' . $args['after_item'];
                
            }
            
            echo $args['before_item'] . '<a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a>' . $args['after_item'];
            
        }
        
        echo $args['before_last'] . get_the_title() . $args['after_last'];
    }
    
    elseif (is_category()) {
        $current_cat = get_queried_object();
        
        $cat_parents = get_ancestors($current_cat->term_id, 'category');
        $cat_parents = array_reverse($cat_parents);


        if(is_category_for_posts()){//добавляю ссылку на page-blog.php если эта посты блога
            $blog_page_id = get_blog_page_id();
            
            if ($blog_page_id) {
                $blog_page_title = get_the_title($blog_page_id) ?: $args['blog_text'];
                echo $args['before_item'] . '<a href="' . get_permalink($blog_page_id) . '">' . $blog_page_title . '</a>' . $args['after_item'];
            }
        }
        
        foreach ($cat_parents as $cat_id) {
            $parent_cat = get_term($cat_id, 'category');
            echo $args['before_item'] . '<a href="' . get_category_link($parent_cat->term_id) . '">' . $parent_cat->name . '</a>' . $args['after_item'];
            
        }
        
        echo $args['before_last'] . $current_cat->name . $args['after_last'];
    }
    
    elseif (is_archive()) {
        echo $args['before_last'] . post_type_archive_title('', false) . $args['after_last'];
    }
    
    elseif (is_search()) {
        echo $args['before_last'] . 'Результаты поиска: ' . get_search_query() . $args['after_last'];
    }
    
    elseif (is_404()) {
        echo $args['before_last'] . 'Ошибка 404' . $args['after_last'];
    }
    
    echo '</ul>';
}