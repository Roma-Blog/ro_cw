<?php

if (!defined('ABSPATH')) {
    exit; 
}

//Создаю поле
add_action('cmb2_admin_init', 'register_review_text_metabox');
function register_review_text_metabox() {
    $prefix = '_review_';

    $cmb_review = new_cmb2_box([
        'id'            => $prefix . 'metabox',
        'title'         => 'Детали отзыва',
        'object_types' => ['review'], 
        'context'       => 'normal',
        'priority'      => 'high',
        'show_names'    => true,
        'show_in_rest'  => true,
    ]);

   
    $cmb_review->add_field([
        'name'    => 'Текст отзыва',
        'desc'    => 'Введите основной текст отзыва.',
        'id'      => $prefix . 'text',
        'type'    => 'wysiwyg',
        'options' => [
            'textarea_rows' => 10, 
            'teeny'         => true, 
            'media_buttons' => false, 
        ],
        'show_in_rest' => true,
    ]);
}

//Добавляю в REST
add_action('rest_api_init', 'register_cmb2_fields_in_rest');
function register_cmb2_fields_in_rest() {
    register_rest_field('review', '_review_text', [
        'get_callback' => function($post_array) {
            return get_post_meta($post_array['id'], '_review_text', true);
        },
        'update_callback' => function($value, $post) {
            update_post_meta($post->ID, '_review_text', $value);
        },
        'schema' => [
            'type' => 'string',
            'description' => 'Текст отзыва из CMB2',
            'context' => ['view', 'edit']
        ]
    ]);
}