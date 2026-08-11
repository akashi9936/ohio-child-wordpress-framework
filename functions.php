<?php
/**
 * Ohio Child Theme Functions
 * Engineered by Akash Singh (Senior Frontend Developer)
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// 1. Enqueue Parent & Child Styles + FontAwesome 6 CDN
function ohio_child_enqueue_styles() {
    wp_enqueue_style( 'ohio-parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 
        'fontawesome-6', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', 
        array(), 
        '6.5.1' 
    );
}
add_action( 'wp_enqueue_scripts', 'ohio_child_enqueue_styles', 99 );

// 2. Register Custom Post Types (Portfolios & Case Studies)
function ohio_child_register_cpts() {
    $labels = array(
        'name'               => _x( 'Case Studies', 'post type general name', 'ohio-child' ),
        'singular_name'      => _x( 'Case Study', 'post type singular name', 'ohio-child' ),
        'menu_name'          => _x( 'Case Studies', 'admin menu', 'ohio-child' ),
        'add_new'            => _x( 'Add New', 'case study', 'ohio-child' ),
        'add_new_item'       => __( 'Add New Case Study', 'ohio-child' ),
        'edit_item'          => __( 'Edit Case Study', 'ohio-child' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'has_archive'        => true,
        'rewrite'            => array( 'slug' => 'case-studies' ),
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'menu_icon'          => 'dashicons-portfolio',
    );

    register_post_type( 'case_study', $args );
}
add_action( 'init', 'ohio_child_register_cpts' );
