<?php

function is_category_for_posts() {
    if (!is_category()) return false;
    
    $cat_id = get_queried_object_id();
    
    $has_posts = get_posts([
        'cat' => $cat_id,
        'post_type' => 'post',
        'posts_per_page' => 1,
        'fields' => 'ids',
    ]);
    
    return !empty($has_posts);
}


function enqueue_styles() {

    wp_register_style('main-var-style', get_stylesheet_uri(), array());
    wp_enqueue_style('main-var-style');

    wp_register_style('blog-var-style', get_stylesheet_uri(), array());
    wp_enqueue_style('blog-var-style');
    
    wp_enqueue_style('main-styles', get_template_directory_uri() . '/assets/css/style.css');

}
add_action('wp_enqueue_scripts', 'enqueue_styles');

function register_scripts_styles() {

    wp_register_script(
        'itc-slider-script',
        get_template_directory_uri() . '/assets/js/itc-slider.js',
        '1.0.0',
        true
    );

    wp_register_style(
        'itc-slider-style',
        get_template_directory_uri() . '/assets/css/itc-slider.css',
        array(),
        '1.0.0'
    );

    wp_register_script(
        'imask',
        get_template_directory_uri() . '/assets/js/imask.js',
        '1.0.0',
        true
    );

}
add_action('wp_enqueue_scripts', 'register_scripts_styles');


//Подключение кастомизации
require get_template_directory() . '/inc/customization/customization_header.php';
require get_template_directory() . '/inc/customization/customization_main.php';
require get_template_directory() . '/inc/customization/customization_blog.php';


//Генерация хлебных крошек
require get_template_directory() . '/inc/breadcrumbs.php'; 


require get_template_directory() . '/inc/seo/fields.php'; // Доп. поля SEO
require get_template_directory() . '/inc/services.php'; // Новая запись услуги

require get_template_directory() . '/inc/reviews/register_reviews.php'; // Тип записи отзывы
require get_template_directory() . '/inc/reviews/custom_fields.php'; // Кастомные поля для отзывов

require get_template_directory() . '/inc/output_meta_tags.php'; // вывод мета тегов

require get_template_directory() . '/inc/contacts-settings.php'; // контакт для сайта

//Компонеты
require get_template_directory() . '/inc/components/page-hero.php';




// Регистрируем области меню
add_action('after_setup_theme', 'register_theme_menus');
function register_theme_menus() {
    register_nav_menus(array(
        'header_menu' => 'Меню в шапке (хедер)',
        'footer_menu' => 'Меню в подвале (футер)',
    ));
}


add_theme_support('post-thumbnails');
add_theme_support('html5', array('search-form'));

remove_action('wp_head', '_wp_render_title_tag', 1);


function create_block_init() {

	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/blocks/build', __DIR__ . '/blocks/build/blocks-manifest.php' );
		return;
	}

	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/blocks/build', __DIR__ . '/blocks/build/blocks-manifest.php' );
	}

	$manifest_data = require __DIR__ . '/blocks/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/blocks/build/{$block_type}");
	}
}
add_action( 'init', 'create_block_init' );




