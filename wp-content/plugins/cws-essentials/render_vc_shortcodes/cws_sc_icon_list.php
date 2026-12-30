<?php
function cws_vc_shortcode_sc_icon_list ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		"icons"							=> "default",
		"values"						=> "",
		"el_class"						=> "",
		/* -----> STYLING TAB <----- */
		"icons_color"					=> "#141414",
		"icons_color_hover"				=> "#858585",
	);

	$responsive_vars = array(
		"all" => array(
			"custom_styles"		=> "",
			"customize_align"	=> false,
			"alignment"			=> "left",
			"customize_size"	=> false,
			"icons_size"		=> "20px"
		),
	);

	$responsive_defaults = add_responsive_suffix($responsive_vars);
	$defaults = array_merge($defaults, $responsive_defaults);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */
	$out = $styles = $vc_desktop_class = $vc_landscape_class = $vc_portrait_class = $vc_mobile_class = "";
	$values = (array)vc_param_group_parse_atts($values);
	$image = !empty($image) ? wp_get_attachment_image_src($image, 'full')[0] : '';
	$id = uniqid( "cws_icon_list_" );
	if( class_exists('WooCommerce') ){
		$cws_woocommerce = new Shella_WooExt();
	}

	/* -----> Visual Composer Responsive styles <----- */
	list( $vc_desktop_class, $vc_landscape_class, $vc_portrait_class, $vc_mobile_class ) = vc_responsive_styles($atts);

	preg_match("/(?<=\{).+?(?=\})/", $vc_desktop_class, $vc_desktop_styles); 
	$vc_desktop_styles = implode($vc_desktop_styles);

	preg_match("/(?<=\{).+?(?=\})/", $vc_landscape_class, $vc_landscape_styles);
	$vc_landscape_styles = implode($vc_landscape_styles);

	preg_match("/(?<=\{).+?(?=\})/", $vc_portrait_class, $vc_portrait_styles);
	$vc_portrait_styles = implode($vc_portrait_styles);

	preg_match("/(?<=\{).+?(?=\})/", $vc_mobile_class, $vc_mobile_styles);
	$vc_mobile_styles = implode($vc_mobile_styles);


	/* -----> Customize default styles <----- */
	if( !empty($vc_desktop_styles) ){
		$styles .= "
			#".$id."{
				".$vc_desktop_styles.";
			}
		";
	}
	if( $customize_align ){
		$styles .= "
			#".$id."{
				text-align: ".esc_attr($alignment).";
			}
		";	
	}
	if( $customize_size ){
		if( !empty($icons_size) ){
			$styles .= "
				#".$id." *:before{
					font-size: ".(int)esc_attr($icons_size)."px;
				}
			";
		}
	}
	if( !empty($icons_color) ){
		$styles .= "
			#".$id." > a,
			#".$id." > .mini-cart > a,
			#".$id." .wpml-ls-statics-shortcode_actions .wpml-ls-current-language > a{
				color: ".esc_attr($icons_color).";
			}
		";
	}
	if( !empty($icons_color_hover) ){
		$styles .= "
			@media 
				screen and (min-width: 1367px), /*Disable this styles for iPad Pro 1024-1366*/
				screen and (min-width: 1200px) and (any-hover: hover), /*Check, is device a desktop (Not working on IE & FireFox)*/
				screen and (min-width: 1200px) and (min--moz-device-pixel-ratio:0), /*Check, is device a desktop with firefox*/
				screen and (min-width: 1200px) and (-ms-high-contrast: none), /*Check, is device a desktop with IE 10 or above*/
				screen and (min-width: 1200px) and (-ms-high-contrast: active) /*Check, is device a desktop with IE 10 or above*/
			{
				#".$id." > a:hover,
				#".$id." > .mini-cart > a:hover,
				#".$id." .wpml-ls-statics-shortcode_actions .wpml-ls-current-language > a:hover{
					color: ".$icons_color_hover.";
				}
			}
		";
	}
	/* -----> End of default styles <----- */

	/* -----> Customize landscape styles <----- */
	if( 
		!empty($vc_landscape_styles) || 
		$customize_align_landscape || 
		$customize_size_landscape
	){
		$styles .= "
			@media 
				screen and (max-width: 1199px),
				screen and (max-width: 1366px) and (any-hover: none)
			{
		";

			if( !empty($vc_landscape_styles) ){
				$styles .= "
					.".$id."{
						".$vc_landscape_styles.";
					}
				";
			}
			if( $customize_size_landscape ){
				if( !empty($icons_size_landscape) ){
					$styles .= "
						#".$id." *:before{
							font-size: ".(int)esc_attr($icons_size_landscape)."px;
						}
					";
				}
			}
			if( $customize_align_landscape ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_landscape).";
					}
				";	
			}

		$styles .= "
			}
		";
	}
	/* -----> End of landscape styles <----- */

	/* -----> Customize portrait styles <----- */
	if( 
		!empty($vc_portrait_styles) || 
		$customize_align_portrait || 
		$customize_size_portrait 
	){
		$styles .= "
			@media screen and (max-width: 991px){
		";

			if( !empty($vc_portrait_styles) ){
				$styles .= "
					.".$id."{
						".$vc_portrait_styles.";
					}
				";
			}
			if( $customize_size_portrait ){
				if( !empty($icons_size_portrait) ){
					$styles .= "
						#".$id." *:before{
							font-size: ".(int)esc_attr($icons_size_portrait)."px;
						}
					";
				}
			}
			if( $customize_align_portrait ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_portrait).";
					}
				";	
			}

		$styles .= "
			}
		";
	}
	/* -----> End of portrait styles <----- */

	/* -----> Customize mobile styles <----- */
	if( 
		!empty($vc_mobile_styles) || 
		$customize_align_mobile || 
		$customize_size_mobile
	){
		$styles .= "
			@media screen and (max-width: 767px){
		";

			if( !empty($vc_mobile_styles) ){
				$styles .= "
					.".$id."{
						".$vc_mobile_styles.";
					}
				";
			}
			if( $customize_size_mobile ){
				if( !empty($icons_size_mobile) ){
					$styles .= "
						#".$id." *:before{
							font-size: ".(int)esc_attr($icons_size_mobile)."px;
						}
					";
				}
			}
			if( $customize_align_mobile ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_mobile).";
					}
				";	
			}

		$styles .= "
			}
		";
	}
	/* -----> End of mobile styles <----- */

	cws__vc_styles($styles);

	/* -----> Filter Products module output <----- */
	$out .= "<div id='".$id."' class='header_icons cws_icon_list_module ".esc_attr($el_class)."'>";
		if( $icons == 'default' ){
			ob_start();
				get_template_part( 'tmpl/header-icons' );
			$out .= ob_get_clean();
		} else {
			foreach( $values as $value ){
				$icon = !empty($value['icon_cws_flaticons']) ? esc_attr($value['icon_cws_flaticons']) : '';
				$title = !empty($value['title']) ? esc_html($value['title']) : '';
				$url = !empty($value['url']) ? esc_url($value['url']) : '';
				$sidebar = !empty($value['sidebar']) ? esc_attr($value['sidebar']) : '';

				switch( $value['function'] ){
					case 'sidebar':
						$out .= "<a href='#' class='custom_sidebar_trigger' data-sidebar='".esc_attr($sidebar)."'>";
							$out .= "<i class='".$icon."'></i>";
							$out .= "<span class='hidden_title'>".$title."</span>";
						$out .= "</a>";
						break;
					case 'account':
						$out .= "<a href='".get_permalink( get_option('woocommerce_myaccount_page_id') )."' class='cws_my_account'>";
							$out .= "<span class='hidden_title'>".$title."</span>";
						$out .= "</a>";
						break;
					case 'wishlist':
						$out .= "<span class='wishlist_hidden_title hidden_title'>".$title."</span>";
						$out .= do_shortcode('[ti_wishlist_products_counter]');
						break;
					case 'compare':
						$out .= '<a class="cws_compare_trigger">';
							$out .= '<span class="cws_icon_preloader"></span>';
							$out .= '<span class="cws_compare_count"></span>';
							$out .= "<span class='hidden_title'>".$title."</span>";
						$out .= '</a>';
						break;
					case 'cart':
						if( class_exists('WooCommerce') && (get_post_type() != 'cws-tmpl-header') ){ // needed to prevent fatal error when saving custom headers in some cases.
							$out .= $cws_woocommerce->cws_woocommerce_get_mini_cart();
						}
						break;
					case 'wpml':
						if( class_exists('SitePress') ){
							ob_start();
								do_action('wpml_add_language_selector');
							$out .= ob_get_clean();
						}
						break;
					case 'cws_search':
						$out .= "<a class='search-trigger'>";
							$out .= "<span class='hidden_title'>".$title."</span>";
						$out .= "</a>";
						break;
					case 'custom':
						$out .= "<a href='".esc_url($value['url'])."' class='custom_url'>";
							$out .= "<i class='".$icon."'></i>";
							$out .= "<span class='hidden_title'>".$title."</span>";
						$out .= "</a>";
						break;
				}
			}
		}

	$out .= "</div>";

	return $out;
}
add_shortcode( 'cws_sc_icon_list', 'cws_vc_shortcode_sc_icon_list' );

?>