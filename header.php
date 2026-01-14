<!DOCTYPE html>
<html lang="en">
	<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php //output_seo_and_og_meta(); ?>
		<?php wp_head(); ?>

        <?php
            $container_width = get_theme_mod('container_width', '1200');
            $header_logo = get_theme_mod('header_logo');
            $logo_text = get_theme_mod('logo_text', 'Мой сайт');
            $logo_color = get_theme_mod('logo_color', '#000000');
            $menu_color = get_theme_mod('menu_color', '#333333');
            $menu_hover_color = get_theme_mod('menu_hover_color', '#ff0000');
        ?>
        <style>
            .header__box-logo a{
                color:<?php echo $logo_color; ?>;
            }
            .header__nav-menu ul li a {
                color:<?php echo $menu_color; ?>;
                <?php if (get_theme_mod('menu_underline_enable', false)): ?>
                border: 2px solid transparent;  
                <?php endif; ?>
            }
            .header__nav-menu ul li a:hover {
                color:<?php echo $menu_hover_color; ?>;
                <?php if (get_theme_mod('menu_underline_enable', false)): ?>
                border-bottom: 2px solid <?php echo get_theme_mod('menu_underline_color', '#333333'); ?>;  
                <?php endif; ?>
            }
            <?php if (get_theme_mod('header_bottom_border_enable', false)): ?>
            header.header {
                border-bottom: <?php echo get_theme_mod('header_bottom_border_width', '1'); ?>px solid <?php echo get_theme_mod('header_bottom_border_color', '#e0e0e0'); ?>;
            }
            <?php endif; ?>
        </style>
	</head>
	<body>
		<header class="header">
            <div class="header__cont" style="max-width: <?php echo $container_width; ?>px;">
                <div class="header__box-logo">
                    <a href="/">Logo</a>
                </div>
                <nav class="header__nav-menu">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'header_menu', 
                        'menu_class'     => '',
                        'container'      => false,        
                        'fallback_cb'    => false,     
                    ));
                    ?>
                </nav>
                <div class="header__phone-box">
                    <a href="tel:">+7 911 800 85 95</a>
                </div>
            </div>
		</header>
