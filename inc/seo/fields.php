<?php
if (!defined('ABSPATH')) {
    exit; 
}


add_action( 'cmb2_admin_init', 'register_seo_metabox' );
function register_seo_metabox() {

    $prefix = 'seo_';

    $cmb = new_cmb2_box( array(
        'id'           => $prefix . 'metabox',
        'title'        => 'Дополнительные SEO-поля',
        'object_types' => array( 'post', 'page', 'services' ), 
        'context'      => 'normal',
        'priority'     => 'high',
    ) );

    $cmb->add_field( array(
        'name' => 'Meta Title (заголовок окна)',
        'desc' => 'Если оставить пустым, будет использован стандартный заголовок записи.',
        'id'   => $prefix . 'title',
        'type' => 'text',
    ) );

    $cmb->add_field( array(
        'name' => 'Meta Description',
        'desc' => 'Краткое описание страницы для поисковых систем.',
        'id'   => $prefix . 'description',
        'type' => 'textarea_small',
    ) );

    $cmb->add_field( array(
        'name' => 'Meta Keywords',
        'desc' => 'Ключевые слова через запятую.',
        'id'   => $prefix . 'keywords',
        'type' => 'text',
    ) );

    $cmb->add_field( array(
        'name' => 'Заголовок H1 (для содержимого)',
        'desc' => 'Если оставить пустым, на странице будет выведен стандартный заголовок записи.',
        'id'   => $prefix . 'h1',
        'type' => 'text',
    ) );
}



add_action( 'wp_head', 'output_seo_meta_tags' );
function output_seo_meta_tags() {
    $post_id = get_the_ID();

    if ( ! is_singular() ) {
        return;
    }

    $meta_title = get_post_meta( $post_id, 'seo_title', true );
    $meta_description = get_post_meta( $post_id, 'seo_description', true );
    $meta_keywords = get_post_meta( $post_id, 'seo_keywords', true );

    if ( ! empty( $meta_title ) ) {
        echo '<title>' . esc_html( $meta_title ) . '</title>' . "\n";
    }

    if ( ! empty( $meta_description ) ) {
        echo '<meta name="description" content="' . esc_attr( $meta_description ) . '" />' . "\n";
    }

    if ( ! empty( $meta_keywords ) ) {
        echo '<meta name="keywords" content="' . esc_attr( $meta_keywords ) . '" />' . "\n";
    }
}