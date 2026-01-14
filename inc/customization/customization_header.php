<?php
if (!defined('ABSPATH')) {
    exit; 
}

if( class_exists( 'WP_Customize_Control' ) ) {
    class WP_Customize_Separator_Control extends WP_Customize_Control {
        public function render_content() {
            ?>
            <hr style="margin: 20px 0; border: none; border-top: 2px solid #ddd;" />
            <?php
        }
    }
}


function custom_header_customizer($wp_customize) {
    $wp_customize->add_section('header_customizations', array(
        'title' => __('Настройки шапки', 'textdomain'),
        'priority' => 30,
    ));



    // Ширина контейнера шапки
    $wp_customize->add_setting('container_width', array(
        'default' => '1200',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('container_width', array(
        'label' => __('Настройка ширины шапки', 'textdomain'),
        'section' => 'header_customizations',
        'type' => 'range',
        'input_attrs' => array(
            'min' => 800,  
            'max' => 1600,  
            'step' => 10,   
        ),
        'priority' => 10,
    ));

    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'container_width_value', array(
        'label' => __('Ширина шапки (в пикселях)', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'container_width',
        'type' => 'text',
        'input_attrs' => array('readonly' => true),
        'priority' => 15,
    )));


    $wp_customize->add_setting('header_separator_1');
    $wp_customize->add_control(new WP_Customize_Separator_Control($wp_customize, 'header_separator_1', array(
        'section' => 'header_customizations',
        'priority' => 16,
    )));

    $wp_customize->add_setting('header_bottom_border_enable', array(
        'default' => false,
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('header_bottom_border_enable', array(
        'label' => __('Включить нижнюю границу шапки', 'textdomain'),
        'section' => 'header_customizations',
        'type' => 'checkbox',
        'priority' => 17,
    ));

    $wp_customize->add_setting('header_bottom_border_color', array(
        'default' => '#e0e0e0',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'header_bottom_border_color', array(
        'label' => __('Цвет нижней границы', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'header_bottom_border_color',
        'priority' => 18,
    )));

    $wp_customize->add_setting('header_bottom_border_width', array(
        'default' => '1',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('header_bottom_border_width', array(
        'label' => __('Толщина нижней границы (px)', 'textdomain'),
        'section' => 'header_customizations',
        'type' => 'number',
        'input_attrs' => array(
            'min' => 1,
            'max' => 10,
            'step' => 1,
        ),
        'priority' => 19,
    ));

    $wp_customize->add_setting('header_separator_3');
    $wp_customize->add_control(new WP_Customize_Separator_Control($wp_customize, 'header_separator_3', array(
        'section' => 'header_customizations',
        'priority' => 20,
    )));


    // Логотип
    $wp_customize->add_setting('header_logo');
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'header_logo', array(
        'label' => __('Добавить логотип', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'header_logo',
        'priority' => 25,
    )));

    // Текст вместо логотипа
    $wp_customize->add_setting('logo_text', array(
        'default' => __('Мой сайт', 'textdomain'),
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('logo_text', array(
        'label' => __('Текст вместо логотипа', 'textdomain'),
        'section' => 'header_customizations',
        'type' => 'text',
        'priority' => 30,
    ));

    // Цвет логотипа
    $wp_customize->add_setting('logo_color', array(
        'default' => '#000000',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'logo_color', array(
        'label' => __('Выбрать цвет логотипа', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'logo_color',
        'priority' => 35,
    )));


    $wp_customize->add_setting('header_separator_2');
    $wp_customize->add_control(new WP_Customize_Separator_Control($wp_customize, 'header_separator_2', array(
        'section' => 'header_customizations',
        'priority' => 36,
    )));



    // Цвет пунктов меню
    $wp_customize->add_setting('menu_color', array(
        'default' => '#333333',
        'transport' => 'refresh',
    ));

    $wp_customize->add_setting('menu_hover_color', array(
        'default' => '#ff0000',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'menu_color', array(
        'label' => __('Цвет пунктов меню', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'menu_color',
        'priority' => 45,
    )));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'menu_hover_color', array(
        'label' => __('Цвет пунктов меню при наведении', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'menu_hover_color',
        'priority' => 50,
    )));

        $wp_customize->add_setting('menu_underline_enable', array(
        'default' => false,
        'transport' => 'refresh',
    ));

    $wp_customize->add_control('menu_underline_enable', array(
        'label' => __('Включить подчеркивание пунктов меню', 'textdomain'),
        'section' => 'header_customizations',
        'type' => 'checkbox',
        'priority' => 55,
    ));

    $wp_customize->add_setting('menu_underline_color', array(
        'default' => '#333333',
        'transport' => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'menu_underline_color', array(
        'label' => __('Цвет подчеркивания меню', 'textdomain'),
        'section' => 'header_customizations',
        'settings' => 'menu_underline_color',
        'priority' => 60,
    )));
}

add_action('customize_register', 'custom_header_customizer');

function customizer_live_preview() {
    ?>
    <script type="text/javascript">
        (function($) {
            wp.customize('container_width', function(value) {
                value.bind(function(newval) {
                    // Обновление текста поля с текущим значением
                    $('#customize-control-container_width_value input').val(newval);
                });
            });
        })(jQuery);
    </script>
    <?php
}

add_action('customize_preview_init', 'customizer_live_preview');