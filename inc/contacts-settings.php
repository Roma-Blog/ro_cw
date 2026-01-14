<?php
if (!defined('ABSPATH')) {
    exit; 
}

/*
*
* Контакты в настройках 
*
*/

add_action( 'cmb2_admin_init', 'register_contacts_settings_page' );

function register_contacts_settings_page() {
    $prefix = 'contacts_';

    $cmb_options = new_cmb2_box( array(
        'id'           => $prefix . 'settings_page',
        'title'        => esc_html__( 'Контакты', 'text-domain' ),
        'object_types' => array( 'options-page' ),
        'option_key'   => 'contacts_settings',
        'icon_url'     => 'dashicons-phone',
        'menu_title'   => esc_html__( 'Контакты', 'text-domain' ),
        'parent_slug'  => 'options-general.php',
        'capability'   => 'manage_options',
        'position'     => 2,
    ) );

    $cmb_options->add_field( array(
        'name' => esc_html__( 'Телефон', 'text-domain' ),
        'id'   => $prefix . 'phone',
        'type' => 'text',
        'attributes' => array(
            'placeholder' => '+7 (XXX) XXX-XX-XX',
        ),
    ) );

    $cmb_options->add_field( array(
        'name' => esc_html__( 'Адрес', 'text-domain' ),
        'id'   => $prefix . 'address',
        'type' => 'textarea_small',
    ) );

    $cmb_options->add_field( array(
        'name' => esc_html__( 'Email', 'text-domain' ),
        'id'   => $prefix . 'email',
        'type' => 'text_email',
        'attributes' => array(
            'placeholder' => 'example@domain.com',
        ),
    ) );

    $group_field = $cmb_options->add_field( array(
        'name'    => esc_html__( 'Социальные сети', 'text-domain' ),
        'desc'    => esc_html__( 'Добавьте иконки и ссылки на социальные сети', 'text-domain' ),
        'id'      => $prefix . 'socials',
        'type'    => 'group',
        'options' => array(
            'group_title'   => esc_html__( 'Соцсеть {#}', 'text-domain' ),
            'add_button'    => esc_html__( 'Добавить соцсеть', 'text-domain' ),
            'remove_button' => esc_html__( 'Удалить соцсеть', 'text-domain' ),
            'sortable'      => true,
            'closed'        => false,
        ),
    ) );

    $cmb_options->add_group_field( $group_field, array(
        'name' => esc_html__( 'Иконка', 'text-domain' ),
        'id'   => 'icon',
        'type' => 'file',
        'options' => array(
            'url' => false,
        ),
        'text' => array(
            'add_upload_file_text' => esc_html__( 'Добавить иконку', 'text-domain' ),
        ),
        'query_args' => array(
            'type' => array(
                'image/gif',
                'image/jpeg',
                'image/png',
                'image/svg+xml',
            ),
        ),
        'preview_size' => 'thumbnail',
    ) );

    $cmb_options->add_group_field( $group_field, array(
        'name' => esc_html__( 'Ссылка', 'text-domain' ),
        'id'   => 'url',
        'type' => 'text_url',
        'attributes' => array(
            'placeholder' => 'https://example.com/profile',
        ),
        'protocols' => array( 'http', 'https' ),
    ) );
}


add_action( 'admin_enqueue_scripts', 'contacts_settings_styles' );
function contacts_settings_styles( $hook ) {
    if ( $hook === 'settings_page_contacts_settings' ) {
        wp_enqueue_style( 
            'contacts-admin-style', 
            get_template_directory_uri() . '/assets/admin/css/contacts-admin.css',
            array(),
            '1.0.3'
        );
    }
}