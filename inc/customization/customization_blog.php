<?php
if (!defined('ABSPATH')) {
    exit; 
}

// Кастомизация блога
function customization_blog($wp_customize){
    
    $wp_customize->add_section('blog_customizations', array(
        'title' => __('Настройки блога', 'textdomain'),
        'priority' => 15,
    ));

    //Варинт hero
    $wp_customize->add_setting('blog_hero_variables', array(
        'default'           => 'bg',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_hero_variables', array(
        'label'       => __('Вариант Hero', 'textdomain'),
        'description' => __('Выберите вариант отображения Hero', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'radio',
        'choices'     => array(
            'bg'   => __('С фоном', 'textdomain'),
            'no-bg' => __('Без фона', 'textdomain'),
        ),
        'settings'    => 'blog_hero_variables',
    ));

    //Выравнивание
    $wp_customize->add_setting('blog_hero_alignment', array(
        'default'           => 'start',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_hero_alignment', array(
        'label'       => __('Выравнивание Hero', 'textdomain'),
        'description' => __('Выравнивание контента в Hero', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'radio',
        'choices'     => array(
            'start'   => __('По левому краю', 'textdomain'),
            'center' => __('По центру', 'textdomain'),
            'end' => __('По правому краю', 'textdomain'),
        ),
        'settings'    => 'blog_hero_alignment',
    ));

    // Фоновое изображение для HERO
    $wp_customize->add_setting('blog_background_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'blog_background_image', array(
        'label'       => __('Фоновое изображение', 'textdomain'),
        'description' => __('Загрузите изображение для фона', 'textdomain'),
        'section'     => 'blog_customizations',
        'settings'    => 'blog_background_image',
    )));

    // Цвет фона для HERO
    $wp_customize->add_setting('blog_background_color', array(
        'default'           => '#1c63b8',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'blog_background_color', array(
        'label'       => __('Цвет фона', 'textdomain'),
        'description' => __('Выберите цвет фона', 'textdomain'),
        'section'     => 'blog_customizations',
        'settings'    => 'blog_background_color',
    )));

    //Цвет текста h1 в HERO
    $wp_customize->add_setting('blog_h1_color', array(
        'default'           => '#fff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'blog_h1_color', array(
        'label'       => __('Цвет h1', 'textdomain'),
        'description' => __('Выберите цвет заголовка, если есть фон', 'textdomain'),
        'section'     => 'blog_customizations',
        'settings'    => 'blog_h1_color',
    )));

    //Цвет текста хлебных крошек в HERO
    $wp_customize->add_setting('blog_breadcrumbs_color', array(
        'default'           => '#fff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'blog_breadcrumbs_color', array(
        'label'       => __('Цвет хлебных крошек', 'textdomain'),
        'description' => __('Выберите цвет хлебных крошек, если есть фон', 'textdomain'),
        'section'     => 'blog_customizations',
        'settings'    => 'blog_breadcrumbs_color',
    )));


    // Настройка для показа даты
    $wp_customize->add_setting('blog_show_date', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_show_date', array(
        'label'       => __('Показывать дату публикации', 'textdomain'),
        'description' => __('Включить/выключить отображение даты в списке постов', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'checkbox',
        'settings'    => 'blog_show_date',
    ));

    // Настройка для показа автора
    $wp_customize->add_setting('blog_show_author', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_show_author', array(
        'label'       => __('Показывать автора', 'textdomain'),
        'description' => __('Включить/выключить отображение автора в списке постов', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'checkbox',
        'settings'    => 'blog_show_author',
    ));

    // Настройка для показа аннотации
    $wp_customize->add_setting('blog_show_anatation', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_show_anatation', array(
        'label'       => __('Показывать аннотацию', 'textdomain'),
        'description' => __('Включить/выключить отображение аннотации в списке постов', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'checkbox',
        'settings'    => 'blog_show_anatation',
    ));

    // Настройка для показа категорий
    $wp_customize->add_setting('blog_show_categories', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_show_categories', array(
        'label'       => __('Показывать категории', 'textdomain'),
        'description' => __('Включить/выключить отображение категорий в списке постов', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'checkbox',
        'settings'    => 'blog_show_categories',
    ));

    // Настройка для формата даты
    $wp_customize->add_setting('blog_date_format', array(
        'default'           => 'd.m.Y',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_date_format', array(
        'label'       => __('Формат даты', 'textdomain'),
        'description' => __('Формат отображения даты (например: d.m.Y, j F Y и т.д.)', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'select',
        'choices'     => array(
            'd.m.Y' => '01.01.2024',
            'j F Y' => '1 января 2024',
            'F j, Y' => 'январь 1, 2024',
            'd.m.y' => '01.01.24',
            'm/d/Y' => '01/01/2024',
        ),
        'settings'    => 'blog_date_format',
    ));

    // Настройка ссылки подробнее
    $wp_customize->add_setting('blog_show_link_more', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control('blog_show_link_more', array(
        'label'       => __('Ссылку', 'textdomain'),
        'description' => __('Включить/выключить отображение ссылки "Читать дальше"', 'textdomain'),
        'section'     => 'blog_customizations',
        'type'        => 'checkbox',
        'settings'    => 'blog_show_link_more',
    ));

    // Текст вместо логотипа
    $wp_customize->add_setting('blog_show_link_more_text', array(
        'default' => __('Читать дальше', 'textdomain'),
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('blog_show_link_more_text', array(
        'label' => __('Текст вместо логотипа', 'textdomain'),
        'section' => 'blog_customizations',
        'type' => 'text',
    ));


}
add_action('customize_register', 'customization_blog');


// Добавьте эту функцию для вывода CSS в отдельном файле
function blog_css_var() {
    $type = get_theme_mod('blog_hero_variables', 'bg');
    $bg_color = get_theme_mod('blog_background_color', '#1c63b8');
    $bg_img = get_theme_mod( 'blog_background_image', '');
    $text_alignment = get_theme_mod( 'blog_hero_alignment', 'start');

    $h1_color = get_theme_mod('blog_h1_color', '#fff');
    $breadcrumbs_color = get_theme_mod('blog_breadcrumbs_color', '#fff');

    $custom_css = ":root { --blog-cont-alignment: {$text_alignment};";

    if ($type == 'bg'){
        $custom_css .= "
            --blog-bg-color: {$bg_color};
            --blog-bg-img: {$bg_img};
            --blog-color-h1: {$h1_color};
            --blog-color-breadcrumbs: {$breadcrumbs_color};
        ";
    }

    $custom_css .= "}";

wp_add_inline_style('blog-var-style', $custom_css);
}
add_action('wp_enqueue_scripts', 'blog_css_var');