<?php
if (!defined('ABSPATH')) {
    exit; 
}



//Основные настройки вида сайта
function main_custom_theme_customizer($wp_customize) {
    $wp_customize->add_section('main_site_customizations', array(
        'title' => __('Настройки сайта', 'textdomain'),
        'priority' => 10,
    ));
    
    // Ширина контейнера сайта
    $wp_customize->add_setting('site_container_width', array(
        'default' => '1000',
        'transport' => 'refresh',
        'sanitize_callback' => 'absint', 
    ));
    
    $wp_customize->add_control('site_container_width', array(
        'label' => __('Ширина контейнера сайта', 'textdomain'),
        'section' => 'main_site_customizations',
        'type' => 'range',
        'input_attrs' => array(
            'min' => 800,  
            'max' => 1400,  
            'step' => 100,   
        ),
        'priority' => 10,
    ));

    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'main_container_width_value', array(
        'label' => __('Ширина шапки (в пикселях)', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'site_container_width',
        'type' => 'text',
        'input_attrs' => array('readonly' => true),
        'priority' => 15,
    )));
    
    // Цвет текста
    $wp_customize->add_setting('body_text_color', array(
        'default' => '#0f121b',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color', 
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'body_text_color', array(
        'label' => __('Цвет текста', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'body_text_color',
        'priority' => 20,
    )));

    // Цвет ссылки
    $wp_customize->add_setting('link_color', array(
        'default' => '#0f121b',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color', 
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'link_color', array(
        'label' => __('Цвет ссылки', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'link_color',
        'priority' => 30,
    )));

    // Цвет ссылки при навелении
    $wp_customize->add_setting('link_color_hover', array(
        'default' => '#1c63b8',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'link_color_hover', array(
        'label' => __('Цвет ссылки при наведении', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'link_color_hover',
        'priority' => 40,
    )));


    // Акцентный цвет
    $wp_customize->add_setting('accent_color', array(
        'default' => '#1c63b8',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color', array(
        'label' => __('Акцентный цвет', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'accent_color',
        'priority' => 50,
    )));

    // Акцентный цвет 2
    $wp_customize->add_setting('accent_color_2', array(
        'default' => '#dce7f5',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color_2', array(
        'label' => __('Акцентный цвет 2', 'textdomain'),
        'section' => 'main_site_customizations',
        'settings' => 'accent_color_2',
        'priority' => 50,
    )));
}
add_action('customize_register', 'main_custom_theme_customizer');


// Добавьте эту функцию для вывода CSS в отдельном файле
function main_css_var() {
    $container_width = get_theme_mod('site_container_width', '1000');
    $text_color = get_theme_mod('body_text_color', '#0f121b');
    $link_color = get_theme_mod('link_color', '#0f121b');
    $link_color_hover = get_theme_mod('link_color_hover', '#1c63b8');
    $accent_color = get_theme_mod('accent_color', '#1c63b8');
    $accent_color_2 = get_theme_mod('accent_color_2', '#dce7f5');

    $custom_css = "
    :root {
    --main-site-container-width: {$container_width}px;
    --main-body-text-color: {$text_color};
    --main-link-color: {$link_color};
    --main-link-color-hover: {$link_color_hover};
    --main-accent-color: {$accent_color};
    --main-accent-color-2: {$accent_color_2};
}";

wp_add_inline_style('main-var-style', $custom_css);
}
add_action('wp_enqueue_scripts', 'main_css_var');

