<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.5.0
 */

use Automattic\WooCommerce\Enums\ProductType;

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

$data = '';

$layout = get_post_meta(get_the_id(), '_cws_woo_single_layout', true);

if( empty($layout) || $layout == 'customiser_defaults' ) {
	if ( !empty(get_theme_mod('woo_single_product_layout')) ){
		$layout = get_theme_mod('woo_single_product_layout');
	} else {
		$layout = 'vertical_thumbs';
	}
}

// Quantity of thumbnail images
if( !empty(get_post_meta(get_the_id(), '_cws_woo_single_thumb_slides', true)) ){
	$thumbnails_quantity = get_post_meta(get_the_id(), '_cws_woo_single_thumb_slides', true);
} else if( !empty(get_theme_mod('woo_gallery_thumbnails_count')) ){
	$thumbnails_quantity = get_theme_mod('woo_gallery_thumbnails_count');
} else {
	$thumbnails_quantity = 'all';
}

$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
	$layout != 'vertical_large' && $layout != 'horizontal_large' ? 'woocommerce-product-gallery' : '',
	'woocommerce-product-gallery--' . ( $product->get_image_id() ? 'with-images' : 'without-images' ),
	'layout-'. $layout,
	'images',
) );

$data .= 'data-vertical='.( $layout == 'vertical_thumbs' ? 'active' : 'disable' ).'';
$data .= ' data-show='.$thumbnails_quantity.'';

?>
<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;" <?php echo esc_attr($data); ?>>
	<div class="woocommerce-product-gallery__wrapper">
		<?php
		if ( $post_thumbnail_id ) {
			$html = wc_get_gallery_image_html( $post_thumbnail_id, true );
		} else {
			// Check for visible children with prices to determine if variation image swapping is possible.
			// Using get_visible_children() + get_price() is more efficient than get_available_variations()
			// as it uses cached IDs and synced price data rather than loading all variation objects.


			$wrapper_classname = $product->is_type( ProductType::VARIABLE ) && ! empty( $product->get_visible_children() ) && '' !== $product->get_price() ?
				'woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder' :
				'woocommerce-product-gallery__image--placeholder';
			$html              = sprintf( '<div class="%s">', esc_attr( $wrapper_classname ) );
			$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ), esc_html__( 'Awaiting product image', 'shella' ) );
			$html .= '</div>';
		}

		echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

		do_action( 'woocommerce_product_thumbnails' );
		?>
	</div>
</div>
