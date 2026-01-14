<?php

/*
*
* ТИП ЗАПИСИ ОТЗЫВЫ
*
*/

if (!defined('ABSPATH')) {
    exit; 
}

add_action('init', 'register_reviews_cpt');
function register_reviews_cpt() {
    $labels = [
        'name'               => 'Отзывы',
        'singular_name'      => 'Отзыв',
        'menu_name'          => 'Отзывы',
        'add_new'            => 'Добавить отзыв',
        'add_new_item'       => 'Добавить новый отзыв',
        'edit_item'          => 'Редактировать отзыв',
        'new_item'           => 'Новый отзыв',
        'view_item'          => 'Просмотреть отзыв',
        'search_items'       => 'Поиск отзывов',
        'not_found'          => 'Отзывов не найдено',
        'not_found_in_trash' => 'В корзине отзывов не найдено',
    ];
    
    register_post_type('review', [
        'labels'              => $labels,
        'public'              => true,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'query_var'           => true,
        'rewrite'             => ['slug' => 'review'],
        'capability_type'     => 'post',
        'has_archive'         => false,
        'hierarchical'        => false,
        'menu_position'       => 20,
        'menu_icon'           => 'dashicons-star-filled',
        'supports'            => ['title', 'thumbnail'],
        'show_in_rest'        => true,
        'rest_base'           => 'review', 
    ]);
    
    register_taxonomy('review_category', ['review'], [
        'labels' => [
            'name'              => 'Категории отзывов',
            'singular_name'     => 'Категория',
            'search_items'      => 'Поиск категорий',
            'all_items'         => 'Все категории',
            'parent_item'       => 'Родительская категория',
            'parent_item_colon' => 'Родительская категория:',
            'edit_item'         => 'Редактировать категорию',
            'update_item'       => 'Обновить категорию',
            'add_new_item'      => 'Добавить новую категорию',
            'new_item_name'     => 'Название новой категории',
        ],
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => ['slug' => 'review-category'],
        'show_in_rest'      => true,
        'rest_base'         => 'review-categories',
    ]);
}