<?php
defined( 'ABSPATH' ) or die();

// Register theme's assets
add_action( 'init', 'shella__setup_admin_assets' );

// Register script for custom widget`s
add_action('admin_enqueue_scripts', 'shella__widgets_script');

/**
 * Register scripts and styles for the theme
 *
 * @return  void
 */
function shella__setup_admin_assets($a) {
	// Font Awesome
	wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/assets/fonts/fa/font-awesome.min.css', array(), '5.12.1', 'all' );

	// Flaticon
	$cwsfi = get_option('cwsfi');
	if( !empty($cwsfi) && isset($cwsfi['css']) ){
		wp_enqueue_style( 'cwsfi-css', $cwsfi['css'], array(), SHELLA__VERSION, 'all' );
	} else {
		wp_enqueue_style( 'flaticons', get_template_directory_uri() . '/assets/fonts/flaticons/style.css', array(), SHELLA__VERSION, 'all' );
	};

	// Admin`s custom styles 
	wp_enqueue_style( 'admin-meta', get_template_directory_uri() . '/admin/css/metaboxes.css', array(), SHELLA__VERSION, 'all' );

	// Admin`s visual composer styles
	wp_enqueue_style( 'admin-vc', get_template_directory_uri() . '/admin/css/vc.css', array(), SHELLA__VERSION, 'all' );
}

/**
 * Register scripts for custom widgets
 *
 * @return  void
 */
function shella__widgets_script() {
    wp_enqueue_media();
    wp_enqueue_script( 'shella-widgets-script', get_template_directory_uri() . '/admin/js/widgets.js', false, SHELLA__VERSION, true );
	wp_enqueue_style( 'shella-widgets-css', get_template_directory_uri() . '/admin/css/widgets.css', array(), SHELLA__VERSION, 'all' );
}