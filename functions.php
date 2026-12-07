<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function awm_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	register_nav_menus( array(
		'primary' => __( 'Menu Utama', 'arena-wisata' ),
		'footer'  => __( 'Menu Footer', 'arena-wisata' ),
	) );
}
add_action( 'after_setup_theme', 'awm_setup' );

function awm_assets() {
	wp_enqueue_style( 'awm-custom', get_template_directory_uri() . '/assets/css/custom.css', array(), '1.0.0' );
	wp_enqueue_script( 'awm-main', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'awm_assets' );
