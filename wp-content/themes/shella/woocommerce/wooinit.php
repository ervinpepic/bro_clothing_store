<?php

// Constants for WooCommerce WishList plugin
define( 'TINVWL_PARTNER', 'creaws' );
define( 'TINVWL_CAMPAIGN', 'shella' );

class Shella_WooExt{
	public array $args;
	public array $def_args;
	public function __construct ( $args = array() ){
		$this->def_args = [
			'shop_catalog_image_size' 		=> array(),
			'shop_single_image_size'		=> array(),
			'shop_thumbnail_image_size'		=> array(),
			'shop_thumbnail_image_spacings'	=> array(),
			'shop_single_image_spacings'	=> array()
		];


		$this->args = wp_parse_args( $args, $this->def_args );

		add_theme_support( 'woocommerce' );

		add_theme_support( 'woocommerce', $this->custom_image_sizes() );

		add_action( 'activate_woocommerce/woocommerce.php', array( $this, 'on_woo_activation' ), 10 );

		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );
		add_action( 'woocommerce_init', array( $this, 'woo_init' ) );
		add_action( 'wp_head', array( $this, 'cws_ajaxurl' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_style' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_ajax_cws_ajax_add_to_cart', array( $this, 'ajax_add_to_cart' ) );
		add_action( 'wp_ajax_nopriv_cws_ajax_add_to_cart', array( $this, 'ajax_add_to_cart' ) );

		add_filter('loop_shop_columns', array( $this, 'loop_columns') );
		add_filter('loop_shop_per_page', array( $this, 'products_per_page'), 20 );
		add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
		add_filter( 'woocommerce_output_related_products_args', array( $this, 'cws_related_products' ), 40 );
		add_filter( 'wc_add_to_cart_message_html', '__return_false' );
		add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'header_add_to_cart_fragment' ), 30, 1 );
		add_filter( 'woocommerce_single_product_carousel_options', array( $this, 'cws_update_woo_flexslider_options' ) );
		add_filter( 'woocommerce_paypal_icon', array( $this, 'my_new_paypal_icon' ) );
		add_filter( 'woocommerce_get_image_size_gallery_thumbnail', function( $size ) {
			return array(
				'width' => 140,
				'height' => 180,
				'crop' => 1,
			);
		});

		// Replace color names with color slug for correct work of filter by widget
		add_filter( 'woocommerce_layered_nav_term_html', array( $this, 'cws_filter_color_names'), 10, 4 );

		// Fix paypal broken button
		if( class_exists('WC_Gateway_PPEC_Plugin') ){
			add_filter( 'woocommerce_paypal_express_checkout_button_img_url' , array( $this, 'custom_paypal_image') );
		}

		$this->cws_quick_view_action_template();
	}
	public function woo_init(){
		/* -----> Common woocommerce hooks <----- */

		// Remove breadcrumbs & notices. You can find it in tmpl/header.php
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'wc_print_notices', 10 );

		/* -----> Products loop hooks <----- */

		// Add wrapper to archive sort & results & grid-list
		add_action( 'woocommerce_before_shop_loop', array( $this, 'archive_info_open' ), 5 );
		add_action( 'woocommerce_before_shop_loop', array( $this, 'archive_info_close' ), 90 );

		// Add slider buttons to image
		add_action( 'woocommerce_shop_loop_item_title', array( $this, 'cws_extra_buttons' ), 15 );

		// Customize product tags
		add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'cws_tags_wrapper_open' ), 1 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
		add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'cws_new_tags' ), 3 );
		add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'cws_tags_wrapper_close' ), 4 );

		// Replace opening <a> tag to own
		remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
		add_action( 'woocommerce_before_shop_loop_item', array( $this, 'cws_template_loop_product_link_open' ), 10 );

		// Transfer of closing </a> tag
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
		add_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_link_close', 20 );

		// Add product content wrapper
		add_action( 'woocommerce_shop_loop_item_title', array( $this, 'product_content_wrapper_open' ), 20 );
		add_action( 'woocommerce_after_shop_loop_item', array( $this, 'product_content_wrapper_close' ), 25 );

		// Transfer Title under </a> tag
		remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
		add_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 30 );

		// Add self <a> tag to the title
		add_action( 'woocommerce_shop_loop_item_title', array( $this, 'product_link_open' ), 25 );
		add_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_link_close', 35 );

		// Move rating under buy button
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		add_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_rating', 20 );

		// Change button to our own
		if(!get_theme_mod('woo_swatches_remove')){
			remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
			add_action( 'woocommerce_after_shop_loop_item', array( $this, 'custom_add_to_cart' ), 10 );
		}

		/* -----> Single product hooks <----- */

		// Add wrapper for gallery & summary
		add_action( 'woocommerce_before_single_product_summary', array( $this, 'cws_product_gallery_summary_wrapper_open' ), 5 );
		add_action( 'woocommerce_after_single_product_summary', array( $this, 'cws_product_gallery_summary_wrapper_close' ), 5 );

		// Customize product tags
		add_action( 'woocommerce_single_product_summary', array( $this, 'cws_tags_wrapper_open' ), 1 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_loop_sale_flash', 10 );
		add_action( 'woocommerce_single_product_summary', array( $this, 'cws_new_tags' ), 3 );
		add_action( 'woocommerce_single_product_summary', array( $this, 'cws_tags_wrapper_close' ), 4 );

		// Add fake SKU & Availability & Variant description above excerpt (values added with jquery)
		add_action( 'woocommerce_single_product_summary', array( $this, 'set_product_fake_info' ), 15 );

		// Replace default variation add to cart button to own
		remove_action( 'woocommerce_single_variation', 'woocommerce_single_variation_add_to_cart_button', 20 );
		add_action( 'woocommerce_single_variation', array( $this, 'custom_variation_add_to_cart' ), 20 );

		// Add compare button
		add_action( 'woocommerce_after_add_to_cart_button', array($this, 'cws_compare_button' ), 40 );

		
		/* -----> Ajax hooks <----- */

		// PHP & Ajax connection
		add_action( 'wp_ajax_cws_quick_view', array( $this, 'cws_quick_view_ajax' ) );
		add_action( 'wp_ajax_nopriv_cws_quick_view', array( $this, 'cws_quick_view_ajax' ) );

		add_action( 'wp_ajax_cws_woo_load_more', array( $this, 'cws_woo_load_more_ajax' ) );
		add_action( 'wp_ajax_nopriv_cws_woo_load_more', array( $this, 'cws_woo_load_more_ajax' ) );

		add_action( 'wp_ajax_cws_compare', array( $this, 'cws_compare_ajax' ) );
		add_action( 'wp_ajax_nopriv_cws_compare', array( $this, 'cws_compare_ajax' ) );

		add_action( 'wp_ajax_cws_filter_products', array( $this, 'cws_filter_products_ajax' ) );
		add_action( 'wp_ajax_nopriv_cws_filter_products', array( $this, 'cws_filter_products_ajax' ) );


		/* -----> Mini Cart hooks <----- */

		// Add wrapper to minicart
		add_action( 'woocommerce_before_mini_cart', array( $this, 'minicart_wrapper_open' ) );
		add_action( 'woocommerce_after_mini_cart', array( $this, 'minicart_wrapper_close' ) );


		/* -----> Cart hooks <----- */

		// Move cart totals from collaterals into woocommerce_after_cart_contents
		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cart_totals', 10 );
		add_action( 'woocommerce_after_cart_table', 'woocommerce_cart_totals', 10 );

		if(get_theme_mod('woo_swatches_remove')){
			add_filter( 'body_class', function( $classes ) {
	    		return array_merge( $classes, array( 'cws-swatches-remove' ) );
			} );
		}

	}
	public function enqueue_style(){
		wp_enqueue_style( 'woo-styles', get_template_directory_uri() . '/woocommerce/assets/css/woocommerce.css', array(), SHELLA__VERSION, 'all' );
		if( is_rtl() ){
			wp_enqueue_style( 'woo-rtl-styles', get_template_directory_uri() . '/woocommerce/assets/css/woocommerce-rtl.css', array(), SHELLA__VERSION, 'all' );
		}
	}
	public function enqueue_scripts(){
		global $wp_query;

		wp_enqueue_script( 'woo-scripts', get_template_directory_uri() . '/woocommerce/assets/js/woo.js', array( 'cws-slick-slider', 'cws-js-cookie', 'cws-magnific-popup' ), SHELLA__VERSION, 'all' );

		wp_localize_script( 'woo-scripts', 'woo_script_load_more_params', array(
			'posts' => json_encode( $wp_query->query_vars ),
			'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
			'max_page' => $wp_query->max_num_pages
		) );
	}
	public function cws_ajaxurl() {
	    echo '<script type="text/javascript">
	           var cws_ajaxurl = "' . admin_url('admin-ajax.php') . '";
	         </script>';
	}
	function my_new_paypal_icon() {
		return get_template_directory_uri() . '/woocommerce/assets/img/paypal-logo.png';
	}
	public function cws_update_woo_flexslider_options( $options ) {
	    $options['directionNav'] = true;
	    return $options;
	}
	public function cws_filter_color_names( $term_html, $term, $link, $count ){
		$term_html = str_replace($term->name, $term->slug, $term_html);
		return $term_html;
	}
	public function theme_supports(){
		add_theme_support( 'wc-product-gallery-zoom' );
	    add_theme_support( 'wc-product-gallery-lightbox' );
	    add_theme_support( 'wc-product-gallery-slider' );
	}
	public function ajax_add_to_cart() {
		WC_AJAX::get_refreshed_fragments();
		wp_die();
    }
    public function header_add_to_cart_fragment( $fragments ) {
		ob_start();
		?>	
			<i class="woo_mini-count">
				<span>
					<?php 
						$bag_text = '<span class="number">' . WC()->cart->cart_contents_count .'</span>';
						echo sprintf( esc_html_x('Bag: (%s)', 'frontend', 'shella'), $bag_text );
					?>
				</span>
			</i>

			
		<?php
		$fragments['.woo_mini-count'] = ob_get_clean();

		ob_start();
			woocommerce_mini_cart();
		$fragments['div.woo_mini_cart'] = ob_get_clean();
		return $fragments;
	}

	/* -----> Common woocommerce functions <----- */
	public function custom_thumbnail_image_size(){
		return 570;
	}
	public function custom_single_image_size(){
		return 600;
	}
	public function custom_image_sizes(){
		return array(
			'thumbnail_image_width' => $this->custom_thumbnail_image_size(),
			'single_image_width' => $this->custom_single_image_size()
		);
	}
	public function custom_paypal_image(){
		return 'https://www.paypalobjects.com/webstatic/en_US/i/buttons/checkout-logo-small.png';
	}
	public function cws_compare_button(){
		if(get_theme_mod('woo_compare')){
			if( is_single() ){
				echo '<button class="cws_add_to_compare">';
					echo '<span class="default">'.esc_html_x('ADD TO COMPARE', 'Quick View', 'shella').'</span>';
					echo '<span class="compared">'.esc_html_x('ADDED TO COMPARE', 'Quick View', 'shella').'</span>';
				echo '</button>';
			} else {
				// If you change it, change cws_fix_compare_button_on_related() func in woo.js too
				echo '<i class="cws_add_to_compare"></i>';
			}
		}
	}
	public function cws_woocommerce_get_mini_cart_icon(){ 
		if(get_theme_mod('woo_cart')){
			ob_start(); ?>
			<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="mini_cart_trigger">
				<i class='woo_mini-count'>
					<?php 
						$bag_text = '<span>' . WC()->cart->cart_contents_count .'</span>';
						echo sprintf( esc_html_x('Bag: (%s)', 'frontend', 'shella'), $bag_text );
					?>
				</i>
			</a>
			<?php return ob_get_clean();			
		}
	}
	public function cws_woocommerce_get_mini_cart(){
		ob_start(); ?>
		<div class="mini-cart <?php echo get_theme_mod('woocommerce_mini_cart');?> ">
			<?php
				echo sprintf('%s', $this->cws_woocommerce_get_mini_cart_icon());
				woocommerce_mini_cart();
			?>
		</div>
		<?php 
		return ob_get_clean();
	}

	/* -----> Products loop functions <----- */
	public function cws_template_loop_product_link_open(){
		global $product;

		$attachment_ids = $product->get_gallery_image_ids();
		$woo_thumb_size =  $this->custom_thumbnail_image_size();
		$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );

		$width = get_option('woocommerce_thumbnail_cropping') != 'uncropped' ? [$woo_thumb_size, $woo_thumb_size] : 'full';

		$default_image = wp_get_attachment_image_url( get_post_thumbnail_id( $product->get_id() ), $width );
		$hover_image = !empty($attachment_ids) ? $attachment_ids[0] : '';
		$hover_image = wp_get_attachment_image_url( $hover_image, $width );

		echo "<a href='".esc_url( $link )."' class='woocommerce-LoopProduct-link woocommerce-loop-product__link' data-default='".$default_image."' ".( !empty($hover_image) ? "data-hover='".$hover_image."'" : "" ).">";
	}
	public function archive_info_open(){
		echo '<div class="shop_top_info_wrapper">';
	}
	public function archive_info_close(){
		echo '</div>';
	}
	public function cws_tags_wrapper_open(){
		echo '<div class="cws_tags_wrapper">';
	}
	public function cws_tags_wrapper_close(){
		echo '</div>';
	}
	public function cws_new_tags(){
		global $product;

		// Sale tag
		if( $product->is_on_sale() ){

			$default = esc_html_x('Sale!', 'Product tag', 'shella');
			$regular = $product->get_regular_price();
			$sale = $product->get_sale_price();

			if( !empty($regular) && !empty($sale) ){
				$percent = 100 - ($sale * 100 / $regular);
				$text = '-'.(int)$percent.'%';
			} else {
				$text = $default;
			}

			echo '<span class="onsale" data-default="'.$default.'">'.$text.'</span>';
		}

		// HOT tag
		if( $product->is_featured() ){
			echo '<span class="cws_featured_product">'.esc_html_x("Hot", "Product tag", "shella").'</span>';
		}

		// NEW tag
		$postdate      = get_the_time( 'Y-m-d' );
		$postdatestamp = strtotime( $postdate );
		$newness       = get_theme_mod( 'woo_tag_lifetime' ) ? get_theme_mod( 'woo_tag_lifetime' ) : 14;
		if( ( time() - ( 60 * 60 * 24 * $newness ) ) < $postdatestamp ){
			echo '<span class="cws_new_product">' . esc_html_x( 'New', 'Product tag', 'shella' ) . '</span>';
		}
	}
	public function product_content_wrapper_open(){
		echo '<div class="product_content_wrapper">';
	}
	public function product_content_wrapper_close(){
		echo '</div>';
	}
	public function product_link_open(){
		global $product;
		$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
		echo '<a href="' . esc_url( $link ) . '" class="product_title_link">';
	}
	public function loop_columns(){ 
		return 3;
	}
	public function products_per_page(){
		if( get_theme_mod('woo_archive_count') ){
			$cols = (int)get_theme_mod('woo_archive_count');
		} else {
			$cols = 9;
		}
	  return $cols;
	}
	public function cws_extra_buttons(){
		global $product;

		$out = '<span class="cws_quick_view"></span>';
		if($product->get_type() == 'variable'){
			$variations = $product->get_available_variations();
			$var_id = 0;
			$count_var_img = 0;
			foreach ( $variations as $variation ) {
				if( $var_id != $variation['image_id']){
			    	$var_id = $variation['image_id'].';';
					$count_var_img++;
				}
			}
			if( $count_var_img > 1 ){
				$out .= '<div class="cws_loop_image_buttons">';
					$out .= '<span class="prev"></span>';
					$out .= '<span class="next"></span>';
				$out .= '</div>';
			}
		}

		echo sprintf('%s', $out);
	}
	public function custom_add_to_cart(){
		global $product;

		if ( !($product->is_type( 'variable' ) || $product->is_type( 'simple' )) ) {
			echo "<div class='buttonwrap'>";
				woocommerce_template_loop_add_to_cart();
				echo class_exists('TInvWL_Admin_TInvWL') ? do_shortcode("[ti_wishlists_addtowishlist loop=yes]") : '';
				$this->cws_compare_button();
			echo "</div>";
			return;
		}

		woocommerce_template_single_add_to_cart();
	}

	/* -----> Single product functions <----- */
	public function cws_product_gallery_summary_wrapper_open(){
		echo '<div class="cws_gallery_summary_wrapper">';
	}
	public function cws_product_gallery_summary_wrapper_close(){
		echo '</div>';
	}
	public function set_product_fake_info(){
		global $product;
		if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>
			<span class="sku_wrapper">
				<?php esc_html_e( 'SKU:', 'shella' ); ?>
				<span class="sku custom">
					<?php 
						if( $sku = $product->get_sku() ){
							echo sprintf('%s', $sku);
						} else {
							echo esc_html__( 'N/A', 'shella');
						}
					?>
				</span>
			</span>
			<span class="availability_wrapper">
				<?php esc_html_e( 'AVAILABILITY:', 'shella' ); ?>
				<span class="availability custom"></span>
			</span>
			<span class="variant_description_wrapper"></span>
		<?php endif;
	}
	public function cws_related_products( $args ) {
		$args['posts_per_page'] = get_theme_mod('woo_related_count') ? get_theme_mod('woo_related_count') : 3;

		return $args;
	}
	public function custom_variation_add_to_cart(){
		global $product;
 		
		if( is_product() ){
			do_action( 'woocommerce_before_add_to_cart_quantity' );
				
			woocommerce_quantity_input( array(
				'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
				'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
				'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
			) );

			do_action( 'woocommerce_after_add_to_cart_quantity' );
		}

	    ?>
	    <div class="woocommerce-variation-add-to-cart variations_button">
	        <button type="submit" class="single_add_to_cart_button button">
	        	<span class="cws_add"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span>
	        	<span class="cws_added"><?php echo esc_html_x( 'Added', 'woocommerce', 'shella' ); ?></span>
	        	<span class="cws_choose"><?php echo esc_html_x( 'Choose options', 'woocommerce', 'shella' ); ?></span>
	        	<span class="cws_out_of_stock"><?php echo esc_html_x( 'Sold out', 'woocommerce', 'shella' ); ?></span>
			</button>
	        <input type="hidden" name="add-to-cart" value="<?php echo absint( $product->get_id() ); ?>" />
	        <input type="hidden" name="product_id" value="<?php echo absint( $product->get_id() ); ?>" />
	        <input type="hidden" name="variation_id" class="variation_id" value="0" />
	    </div>
	    <?php
	    echo class_exists('TInvWL_Admin_TInvWL') ? do_shortcode("[ti_wishlists_addtowishlist]") : '';
	    $this->cws_compare_button();
	}

	/* -----> Ajax functions <----- */

	// Quick View
	public function cws_quick_view_ajax(){
		if( !isset($_POST['ajax_product']) ){
			wp_die();
		}

		// global $sitepress;
		$product_id = intval($_POST['ajax_product']);

		// set the main wp query for the product
		wp( 'p='.$product_id.'&post_type=product' );

		ob_start();
		wc_get_template( 'quick-view-content.php', array(), '', get_template_directory() . '/woocommerce/quick-view/' );
		echo ob_get_clean();

	    wp_die();
	}
	public function cws_quick_view_action_template(){
		// Gallery
		add_action( 'cws_product_thumbs', array( $this, 'cws_quick_view_product_thumbs' ), 10 );
		add_action( 'cws_product_gallery', array( $this, 'cws_quick_view_product_gallery' ), 10 );

		// Summary
		add_action( 'cws_product_summary', 'woocommerce_show_product_sale_flash', 20 );
		add_action( 'cws_product_summary', 'woocommerce_template_single_title', 30 );
		add_action( 'cws_product_summary', 'woocommerce_template_single_rating', 40 );
		add_action( 'cws_product_summary', 'woocommerce_template_single_price', 50 );

		add_action( 'cws_product_summary', array( $this, 'set_product_fake_info' ), 15 );

		add_action( 'cws_product_summary', 'woocommerce_template_single_excerpt', 60 );
		add_action( 'cws_product_summary', 'woocommerce_template_single_add_to_cart', 70 );
		add_action( 'cws_product_summary', 'woocommerce_template_single_meta', 80 );
	}
	public function cws_quick_view_product_thumbs(){
	    global $product;

	    the_post_thumbnail(array(140, 180));
	    $attachment_ids = $product->get_gallery_attachment_ids();

	    foreach( $attachment_ids as $attachment_id ) {
	    	$url = wp_get_attachment_image_src( $attachment_id, array(140, 180) )[0];
	    	$image_alt = get_post_meta($attachment_id, '_wp_attachment_image_alt', TRUE);

	    	echo '<img src="'.esc_url($url).'" alt="'.esc_attr($image_alt).'" />';
	    }
	}
	public function cws_quick_view_product_gallery(){
	    global $product;

	    the_post_thumbnail('full');
	    $attachment_ids = $product->get_gallery_attachment_ids();
	    foreach( $attachment_ids as $attachment_id ) {
	    	echo wp_get_attachment_image( $attachment_id, 'full' );
	    }
	}

	// Compare
	public function cws_compare_content( $content_part ){
		while( have_posts() ) : the_post();
			global $product;

			echo "<td>";
				switch( $content_part ){
					case 'products':
						echo '<span class="cws_remove_compare_product" data-id="'.get_the_ID().'">'.esc_html_x('Remove', 'frontend', 'shella').'</span>';
						echo '<div class="compare_image_wrapper">';
							echo woocommerce_show_product_sale_flash();
							the_post_thumbnail();
						echo '</div>';
						echo woocommerce_template_single_title();
						echo woocommerce_template_single_price();
						echo sprintf('%s', $this->custom_add_to_cart());
						break;
					case 'description':
						echo woocommerce_template_single_excerpt();
						break;
					case 'meta':
						echo '<div class="categories">' . wc_get_product_category_list( $product->get_id(), ', ' ) . '</div>';
						echo '<div class="tags">' . wc_get_product_tag_list( $product->get_id(), ', ' ) . '</div>';
						break;
					case 'availability':
						if( $product->is_in_stock() == '1' ){
							echo esc_html_x('In Stock', 'frontend', 'shella');
						} else {
							echo esc_html_x('Out of Stock', 'frontend', 'shella');
						}
						break;
					case 'sku':
						if( $sku = $product->get_sku() ){
							echo sprintf('%s', $sku);
						} else {
							echo esc_html__( 'N/A', 'shella');
						}
						break;
				}
			echo "</td>";
		endwhile;
	}
	public function cws_empty_compare(){
		echo '<div class="empty_compare">';
			echo '<i class="close_modal"></i>';
			echo '<h2>'.esc_html_x('Compare', 'frontend', 'shella').'</h2>';
			echo '<p>'.esc_html_x('No products were added to the compare', 'frontend', 'shella').'</p>';
		echo '</div>';
	}
	public function cws_compare_ajax(){
		if( !isset($_POST['compare_products']) ){
			wp_die();
		}

		$data = $_POST['compare_products'];

		if( !empty($data) ){
			$compare_products = strrpos($data, ',') ? explode(',', $data) : $data;
			$query_vars = array( 'post_type' => 'product' );

			is_array($compare_products) ? $query_vars['post__in'] = $compare_products : $query_vars['p'] = $compare_products;

			wp( $query_vars );

			ob_start();
			wc_get_template( 'compare-content.php', array(), '', get_template_directory() . '/woocommerce/compare/' );
			echo ob_get_clean();
		} else {
			$this->cws_empty_compare();
		}

		wp_die();
	}

	// Filter Products
	public function cws_filter_products_ajax(){
		if( !isset($_POST['category']) ){
			wp_die();
		}
		
		$category = $_POST['category'];
		$columns = !empty($_POST['columns']) ? $_POST['columns'] : '4';
		$quantity = !empty($_POST['quantity']) ? $_POST['quantity'] : '-1';
		$orderby = !empty($_POST['orderby']) ? $_POST['orderby'] : 'title';
		$order = !empty($_POST['order']) ? $_POST['order'] : 'ASC';

		echo do_shortcode('[products limit="'.(int)$quantity.'" columns="'.(int)$columns.'" category="'.esc_attr($category).'" orderby="'.esc_attr($orderby).'" order="'.esc_attr($order).'"]');

		wp_die();
	}

	// Load More
	public function cws_woo_load_more_ajax(){
		$args = json_decode( stripslashes( $_POST['query'] ), true );
		$args['paged'] = $_POST['page'] + 1;
		$args['post_status'] = 'publish';
	 
		query_posts( $args );
	 
		if( have_posts() ) :
			while( have_posts() ): the_post();
	 			wc_get_template_part( 'content', 'product' );
			endwhile;
		endif;

		wp_die();
	}

	/* -----> Mini Cart functions <----- */
	public function minicart_wrapper_open (){
		echo "<div class='woo_mini_cart'>";

		if( get_theme_mod('woocommerce_mini_cart') == 'sidebar-view' ){
			$bag_text = WC()->cart->cart_contents_count;
			echo "<div class='woo_items_count'>" . sprintf( esc_html_x('MY BAG (%s)', 'frontend', 'shella'), $bag_text ) . "</div>";
			echo "<i class='close_mini_cart'></i>";
		}
	}
	public function minicart_wrapper_close (){
		echo "</div>";
	}
}

global $shella_woo_ext;
$shella_woo_ext = new Shella_WooExt();

?>