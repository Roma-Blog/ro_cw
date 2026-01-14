<?php
if (!defined('ABSPATH')) {
    exit; 
}

function register_services_post_type() {
    $labels = array(
        'name'               => 'Услуги',
        'singular_name'      => 'Услуга',
        'menu_name'          => 'Услуги',
        'add_new'            => 'Добавить новую',
        'add_new_item'       => 'Добавить новую услугу',
        'edit_item'          => 'Редактировать услугу',
        'new_item'           => 'Новая услуга',
        'view_item'          => 'Просмотреть услугу',
        'all_items'          => 'Все услуги',
        'search_items'       => 'Искать услуги',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'services' ), 
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-admin-generic',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true, 
    );

    register_post_type( 'services', $args );
}
add_action( 'init', 'register_services_post_type' );


// Дополгительные поля для услуг
function cmb2_add_services_metabox() {

    $cmb = new_cmb2_box( array(
        'id'           => 'services_extra_fields',
        'title'        => 'Детали услуги',
        'object_types' => array( 'services' ),
        'context'      => 'normal',
        'priority'     => 'high',
        'show_names'   => true,
    ) );

    $cmb->add_field( array(
        'name' => 'Аннотация',
        'desc' => 'Краткое описание или ключевые тезисы услуги для карточек и анонсов.',
        'id'   => 'service_annotation',
        'type' => 'textarea',
        'attributes' => array(
            'rows' => 3, 
        ),
    ) );

    $cmb->add_field( array(
        'name' => 'Цена',
        'desc' => 'Укажите стоимость услуги. Например: "от 1 500 руб.", "Бесплатно", "Договорная".',
        'id'   => 'service_price',
        'type' => 'text',
    ) );

}
add_action( 'cmb2_admin_init', 'cmb2_add_services_metabox' );