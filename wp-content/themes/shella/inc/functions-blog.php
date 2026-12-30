<?php
defined( 'ABSPATH' ) or die();

add_filter( 'the_content_more_link', 'shella__modify_read_more_link' );

function shella__blog_body_class( $classes ) {
	$classes[] = sprintf( 'blog-%s', shella__option( 'blog__archive__style' ) );

	return $classes;
}

function shella__modify_read_more_link() {
	return shella__read_more();
}