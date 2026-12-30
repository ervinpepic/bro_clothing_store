<?php
defined( 'ABSPATH' ) or die();

/* -----> Variables declaration <----- */
$out = '';
$post_permalink = get_permalink();
$post_target    = '_self';
$pid = get_the_id();

/* -----> Get Post Thumbnail <----- */
if( has_post_thumbnail() ){
	$thumbnail_id = get_post_thumbnail_id($pid);

	$thumb_title = get_post($pid)->post_title;
	$thumb_alt = get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true);
	$thumb_alt = !empty($thumb_alt) ? $thumb_alt : $thumb_title;

	$img_src = wp_get_attachment_image_url( $thumbnail_id, 'full' );
	$img_srcset = wp_get_attachment_image_srcset( $thumbnail_id, 'full' );
	$img_sizes = wp_get_attachment_image_sizes($thumbnail_id, 'full');

	$out .= "<img src='".esc_url($img_src)."' srcset='".esc_attr($img_srcset)."' sizes='".esc_attr($img_sizes)."' alt='".esc_attr($thumb_alt)."'/>";
}

if ( get_post_format() == 'link' ) {
	$post_permalink = get_post_meta( get_the_ID(), '_post_link', true );
	$post_target    = get_post_meta( get_the_ID(), '_post_link_target', true );
}
?>
	
	<?php if ( has_post_thumbnail() ): ?>
		<div class="post-image">
			<a class="featured-image" href="<?php echo esc_url( $post_permalink ) ?>" target="<?php echo esc_attr( $post_target ) ?>">
				<?php echo sprintf('%s', $out); ?>
			</a>
		</div>
	<?php endif ?>
