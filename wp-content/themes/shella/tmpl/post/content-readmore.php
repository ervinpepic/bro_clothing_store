<?php
defined( 'ABSPATH' ) or die();

$post_permalink = get_permalink();
$post_target    = '_self';

if ( get_post_format() == 'link' ) {
	$post_permalink = get_post_meta( get_the_ID(), '_post_link', true );
	$post_target    = get_post_meta( get_the_ID(), '_post_link_target', true );
}

	return
	'<a class="blog-readmore" href="'.echo esc_url( $post_permalink ) .'" target="'. echo esc_attr( $post_target ) .'">
		<span><'. echo esc_html__( 'Read More', 'shella' ) .'</span>
	</a>';
?>

	
