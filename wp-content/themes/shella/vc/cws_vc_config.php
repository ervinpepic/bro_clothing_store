<?php
	if ( !class_exists( 'cws_ext_VC_Config' ) ){
		class cws_ext_VC_Config{
			public function __construct ( $args = array() ){
				require_once(trailingslashit(get_template_directory()) . '/vc/vc_extends/cws_vc_extends.php');

				add_action( 'admin_init', array( $this, 'remove_meta_boxes' ) );
				add_action( 'admin_menu', array( $this, 'remove_grid_elements_menu' ) );
				add_action( 'vc_iconpicker-type-cws_flaticons', array( $this, 'add_cws_flaticons' ) );

				add_action( 'vc_before_init', array( $this, 'remove_vc_elements' ) );
				add_action( 'vc_before_init', array( $this, 'config' ) );
				if( SHELLA__ACTIVE ){
					add_action( 'vc_before_init', array( $this, 'extend_shortcodes' ) );
				}
				add_action( 'vc_before_init', array( $this, 'extend_params' ) );
				add_action( 'vc_before_init', array( $this, 'modify_vc_elements' ) );
			}
			public function add_cws_shortcode($name, $param1, $param2)  {
				$short = 'shortcode';
				call_user_func('vc_add_' . $short.$name, $param1, $param2);
			}
			// Remove Teaser metabox
			public function remove_meta_boxes() {
				remove_meta_box( 'vc_teaser', 'page', 		'side' );
				remove_meta_box( 'vc_teaser', 'post', 		'side' );
				remove_meta_box( 'vc_teaser', 'portfolio', 	'side' );
				remove_meta_box( 'vc_teaser', 'product', 	'side' );
			}
			// Remove 'Grid Elements' from Admin menu
			public function remove_grid_elements_menu(){
				remove_menu_page( 'edit.php?post_type=vc_grid_item' );
			}
			// Remove VC Elements
			public function remove_vc_elements (){
				vc_remove_element( 'vc_separator' );
				vc_remove_element( 'vc_text_separator' );
				vc_remove_element( 'vc_message' );
				vc_remove_element( 'vc_gallery' );
				vc_remove_element( 'vc_tta_tour' );
				vc_remove_element( 'vc_tta_pageable' );
				vc_remove_element( 'vc_custom_heading' );
				vc_remove_element( 'vc_cta' );
				vc_remove_element( 'vc_posts_slider' );
				vc_remove_element( 'vc_progress_bar' );
				vc_remove_element( 'vc_basic_grid' );
				vc_remove_element( 'vc_media_grid' );
				vc_remove_element( 'vc_masonry_grid' );
				vc_remove_element( 'vc_masonry_media_grid' );
				vc_remove_element( 'vc_widget_sidebar' );
			}
			public function config(){
				vc_set_default_editor_post_types( array(
					'page',					
					'megamenu_item',
					'cws-tmpl-footer',
					'cws-tmpl-sticky',
					'cws-tmpl-header'
				)); 
			}
			// Extend Composer with Theme Shortcodes
			public function extend_shortcodes (){
				// Banners
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_banners.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_banners.php' );
				// Blog
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_blog.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_blog.php' );
				// Button
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_button.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_button.php' );
				// Breadcrumbs
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_breadcrumbs.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_breadcrumbs.php' );
				// Carousel
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_carousel.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_carousel.php' );
				// Divider
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_divider.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_divider.php' );
				// Filter Products
				if( class_exists('WooCommerce') ){
					require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_filter_products.php' );
					require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_filter_products.php' );
				}
				// Gallery
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_gallery.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_gallery.php' );
				// Presentation
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_presentation.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_presentation.php' );
				// Icon
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_icon.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_icon.php' );
				// Icon List
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_icon_list.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_icon_list.php' );
				// Image
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_image.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_image.php' );
				// Logo
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_logo.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_logo.php' );
				// Menu List
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_menu.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_menu.php' );
				// Menu List
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_menu_list.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_menu_list.php' );
				// Notice
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_notice.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_notice.php' );
				// Service
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_search.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_search.php' );
				// Service
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_service.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_service.php' );
				// Text
				require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_text.php' );
				require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_text.php' );
				// Tips
				if( class_exists('WooCommerce') ){
					require_once( trailingslashit( get_template_directory() ) . 'vc/theme_shortcodes/cws_sc_tips.php' );
					require_once( SHELLA__PLUGINS_DIR . 'cws-essentials/render_vc_shortcodes/cws_sc_tips.php' );
				}
			}
			// Extend Composer with Custom Parametres
			public function extend_params (){
				require_once( trailingslashit( get_template_directory() ) . 'vc/params/cws_dropdown.php' );
				require_once( trailingslashit( get_template_directory() ) . 'vc/params/cws_svg.php' );
			}
			// Modify VC Elements
			public function modify_vc_elements (){
				if ( function_exists( 'vc_add'.'_shortcode_param' ) ) {
 					$this->add_cws_shortcode('_param' , 'cws_svg' , 'cws_vc_svg');
				}				
				vc_remove_param( 'vc_row', 'columns_placement' );		

				vc_remove_param( 'vc_tta_accordion', 'style' );
				vc_remove_param( 'vc_tta_accordion', 'shape' );
				vc_remove_param( 'vc_tta_accordion', 'color' );
				vc_remove_param( 'vc_tta_accordion', 'no_fill' );
				vc_remove_param( 'vc_tta_accordion', 'spacing' );
				vc_remove_param( 'vc_tta_accordion', 'gap' );

				vc_remove_param( 'vc_tta_tabs', 'style' );
				vc_remove_param( 'vc_tta_tabs', 'shape' );
				vc_remove_param( 'vc_tta_tabs', 'color' );
				vc_remove_param( 'vc_tta_tabs', 'no_fill_content_area' );
				vc_remove_param( 'vc_tta_tabs', 'spacing' );
				vc_remove_param( 'vc_tta_tabs', 'gap' );
				vc_remove_param( 'vc_tta_tabs', 'pagination_style' );
				vc_remove_param( 'vc_tta_tabs', 'pagination_color' );

				vc_remove_param( 'vc_toggle', 'style' );
				vc_remove_param( 'vc_toggle', 'color' );
				vc_remove_param( 'vc_toggle', 'size' );
				vc_remove_param( 'vc_toggle', 'use_custom_heading' );

				vc_remove_param( 'vc_images_carousel', 'partial_view' );	
			}
			public function add_cws_flaticons ( $icons ){
				$icon_id = "";
				$fi_array = array();
				$fi_icons = cws_get_all_flaticon_icons();	

				if ( !is_array( $fi_icons ) || empty( $fi_icons ) ){
					return $icons;
				}

				for ( $i = 0; $i < count( $fi_icons ); $i++ ){
					$icon_id = $fi_icons[$i];
					$icon_class = "flaticon-{$icon_id}";
					array_push( $fi_array, array( "$icon_class" => $icon_id ) );
				}
				$icons = array_merge( $icons, $fi_array );
				return $icons;
			}
		}
	}
	/**/
	/* Config and enable extension */
	/**/
	$vc_config = new cws_ext_VC_Config ();
	/**/
	/* \Config and enable extension */


	if(!class_exists('VC_CWS_Background')){
		class VC_CWS_Background extends cws_ext_VC_Config{
			static public $row_atts = '';
			static public $column_atts = '';

			function __construct(){
				add_action('admin_init', array($this,'cws_extra_vc_params'));
			}

			/* -----> Start Customize VC_ROW <-----*/
			public static function cws_open_vc_shortcode($atts, $content){
				extract( shortcode_atts( array(
					/* From cws_vc_extends.php -> cws_structure_background_props() */
					//Desktop
					"bg_position"					=> "center",
					"bg_size"						=> "cover",
					"bg_repeat"						=> "no-repeat",
					"bg_attachment"					=> "scroll",
					"custom_bg_position"			=> "",
					"custom_bg_size"				=> "",
					"bg_hover"						=> "no_hover",
					"bg_transition"					=> "0.3",
					//Landscape
					"custom_styles_landscape" 		=> "",
					"customize_bg_landscape"		=> false,
					"bg_position_landscape"			=> "center",
					"bg_size_landscape"				=> "cover",
					"bg_repeat_landscape"			=> "no-repeat",
					"bg_attachment_landscape"		=> "scroll",
					"custom_bg_position_landscape"	=> "",
					"custom_bg_size_landscape"		=> "",
					"hide_bg_landscape" 			=> false,
					//Portrait
					"custom_styles_portrait" 		=> "",
					"customize_bg_portrait"			=> false,
					"bg_position_portrait"			=> "center",
					"bg_size_portrait"				=> "cover",
					"bg_repeat_portrait"			=> "no-repeat",
					"bg_attachment_portrait"		=> "scroll",
					"custom_bg_position_portrait"	=> "",
					"custom_bg_size_portrait"		=> "",
					"hide_bg_portrait" 				=> false,
					//Mobile
					"custom_styles_mobile" 			=> "",
					"customize_bg_mobile"			=> false,
					"bg_position_mobile"			=> "center",
					"bg_size_mobile"				=> "cover",
					"bg_repeat_mobile"				=> "no-repeat",
					"bg_attachment_mobile"			=> "scroll",
					"custom_bg_position_mobile"		=> "",
					"custom_bg_size_mobile"			=> "",
					"hide_bg_mobile" 				=> false,
					/*\ From cws_structure_background_props \*/

					/* Start Overlay Properties */
					"bg_cws_color" => "none",
					"cws_overlay_color" => PRIMARY_COLOR,
					"cws_gradient_color_from" => "#000",
					"cws_gradient_color_to" => "#fff",
					"cws_gradient_opacity" => "50",
					"cws_gradient_type" => "linear",
					"cws_gradient_angle" => "45",
					"cws_gradient_shape_variant_type" => "simple",
					"cws_gradient_shape_type" => "ellipse",
					"cws_gradient_size_keyword_type" => "closest-side",
					"cws_gradient_size_type" => "60% 55%",
					/*\ End Overlay Properties \*/

					/* Start Extra Layer Properties */
					"add_layers" => false,
					"cws_layer_image" => "",
					"extra_layer_pos" => "left",
					"extra_layer_width" => "",
					"extra_layer_size" => "initial", //change
					"extra_layer_position" => "left top", //change
					"extra_layer_repeat" => "no-repeat",
					"extra_layer_bg" => "",
					"extra_layer_margin" => "0px 0px",
					"extra_layer_opacity" => "100",
					"hide_layer_landscape" => false,
					"hide_layer_portrait" => false,
					"hide_layer_mobile" => false,
					"z_index" => "",
					"shift" => "",
					/* End Extra Layer Properties */

				), $atts ) );

				/* -----> Variables declaration <----- */
				$out = $styles = $full_width = $extra_layer_styles = "";
				$id = uniqid( "cws_content_" );

				/* -----> Visual Composer Responsive styles <----- */
				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_landscape, $vc_landscape_styles); 
				$vc_landscape_styles = implode($vc_landscape_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_portrait, $vc_portrait_styles); 
				$vc_portrait_styles = implode($vc_portrait_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_mobile, $vc_mobile_styles); 
				$vc_mobile_styles = implode($vc_mobile_styles);

				/* -----> Customize default styles <----- */
				$styles .= "
					.".$id." > .vc_row{
						background-attachment: ".$bg_attachment." !important;
						background-repeat: ".$bg_repeat." !important;
					}
				";
				if( $bg_size == 'custom' && !empty($custom_bg_size) ){
					$styles .= "
						.".$id." > .vc_row{
							background-size: ".$custom_bg_size." !important;
						}
					";
				} else if( $bg_size == 'custom' && empty($custom_bg_size) ) {
					$styles .= "
						.".$id." > .vc_row{
							background-size: cover !important;
						}
					";
				} else {
					$styles .= "
						.".$id." > .vc_row{
							background-size: ".$bg_size." !important;
						}
					";
				}
				if( $bg_position == 'custom' && !empty($custom_bg_position) ){
					$styles .= "
						.".$id." > .vc_row{
							background-position: ".$custom_bg_position." !important;
						}
					";
				} else if( $bg_position == 'custom' && empty($custom_bg_position) ) {
					$styles .= "
						.".$id." > .vc_row{
							background-position: center center !important;
						}
					";
				} else {
					$styles .= "
						.".$id." > .vc_row{
							background-position: ".$bg_position." !important;
						}
					";
				}
				if( $bg_cws_color == 'color' && !empty($cws_overlay_color) ){
					$styles .= "
						.".$id." > .vc_row:before{
							background-color: ".$cws_overlay_color.";
						}
					";
				}
				if( $bg_hover != 'no_hover' && !empty($bg_transition) ){
					$styles .= "
						@media 
							screen and (min-width: 1367px),
							screen and (min-width: 1200px) and (any-hover: hover),
							screen and (min-width: 1200px) and (min--moz-device-pixel-ratio:0),
							screen and (min-width: 1200px) and (-ms-high-contrast: none),
							screen and (min-width: 1200px) and (-ms-high-contrast: active)
						{
					";

						$styles .= "
							.".$id." > .vc_row{
								-webkit-transition-duration: ".esc_attr($bg_transition)."s;
								transition-duration: ".esc_attr($bg_transition)."s;
							}
						";

					$styles .= "
						}
					";
				}
				if( $bg_cws_color == 'gradient' ){
					!empty($cws_gradient_color_from) ? $color1 = esc_attr($cws_gradient_color_from) : $color1 = '#000';
					!empty($cws_gradient_color_to) ? $color2 = esc_attr($cws_gradient_color_to) : $color2 = '#fff';
					!empty($cws_gradient_opacity) ? $opacity = (esc_attr($cws_gradient_opacity) / 100) : $opacity = 0;


					if( $cws_gradient_type == 'linear' ){
						!empty($cws_gradient_angle) ? $angle = (int)esc_attr($cws_gradient_angle) : $angle = 0;

						$styles .= "
							.".$id." > .vc_row:before{
								background: -webkit-linear-gradient(".$angle."deg, ".$color1.", ".$color2." );
								background: -moz-linear-gradient(".$angle."deg, ".$color1.", ".$color2." );
								background: -o-linear-gradient(".$angle."deg, ".$color1.", ".$color2." );
								background: linear-gradient(".$angle."deg, ".$color1.", ".$color2." );
								opacity: ".$opacity.";
							}
						";
					} else if( $cws_gradient_type == 'radial' ){
						!empty($cws_gradient_size_type) ? $size = esc_attr($cws_gradient_size_type) : $size = '0% 0%';

						if( $cws_gradient_shape_variant_type == 'simple' ){
							$styles .= "
								.".$id." > .vc_row:before{
									background: -webkit-radial-gradient(".$cws_gradient_shape_type.", ".$color1.", ".$color2." );
									background: -moz-radial-gradient(".$cws_gradient_shape_type.", ".$color1.", ".$color2." );
									background: -o-radial-gradient(".$cws_gradient_shape_type.", ".$color1.", ".$color2." );
									background: radial-gradient(".$cws_gradient_shape_type.", ".$color1.", ".$color2." );
									opacity: ".$opacity.";
								}
							";
						} else {
							$styles .= "
								.".$id." > .vc_row:before{
									background: -webkit-radial-gradient(".$size." ".$cws_gradient_size_keyword_type.", ".$color1." , ".$color2." );
									background: -moz-radial-gradient(".$size." ".$cws_gradient_size_keyword_type.", ".$color1." , ".$color2." );
									background: -o-radial-gradient(".$size." ".$cws_gradient_size_keyword_type.", ".$color1." , ".$color2." );
									background: radial-gradient(".$cws_gradient_size_keyword_type." at ".$size.", ".$color1." , ".$color2." );
									opacity: ".$opacity.";
								}
							";
						}
					}
				}
				if( !empty($z_index) ){
					$styles .= "
						.".$id." > .vc_row{
							position: relative;
							overflow: visible;
							z-index: ".(int)esc_attr($z_index).";
						}
					";
				}
				if( !empty($shift) ){
					$styles .= "
						#".$id."{
							position: relative;
							bottom: ".(int)esc_attr($shift)."px;
						}
					";
				}
				/* -----> End of default styles <----- */

				/* -----> Customize landscape styles <----- */
				if(
					!empty($custom_styles_landscape) || 
					$customize_bg_landscape || 
					$hide_bg_landscape || 
					$hide_layer_landscape 
				){
					$styles .= "
						@media 
							screen and (max-width: 1199px), /*Check, is device a tablet*/
							screen and (max-width: 1366px) and (any-hover: none) /*Enable this styles for iPad Pro 1024-1366*/
						{
					";

						if( !empty($custom_styles_landscape) ){
							$styles .= "
								.".$id." > .vc_row{
									".$vc_landscape_styles."
								}
							";
						}
						if( $customize_bg_landscape ){
							$styles .= "
								.".$id." > .vc_row{
									background-attachment: ".$bg_attachment_landscape." !important;
									background-repeat: ".$bg_repeat_landscape." !important;
								}
							";
							if( $bg_size_landscape == 'custom' && !empty($custom_bg_size_landscape) ){
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$custom_bg_size_landscape." !important;
									}
								";
							} else if( $bg_size_landscape == 'custom' && empty($custom_bg_size_landscape) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$bg_size_landscape." !important;
									}
								";
							}
							if( $bg_position_landscape == 'custom' && !empty($custom_bg_position_landscape) ){
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$custom_bg_position_landscape." !important;
									}
								";
							} else if( $bg_position_landscape == 'custom' && empty($custom_bg_position_landscape) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$bg_position_landscape." !important;
									}
								";
							}
						}
						if( $hide_bg_landscape ){
							$styles .= "
								.".$id." > .vc_row{
									background-image: none !important;
								}
							";
						}
						if( $hide_layer_landscape ){
							$styles .= "
								#".$id." > .cws_layer{
									display: none;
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
					!empty($custom_styles_portrait) || 
					$customize_bg_portrait || 
					$hide_bg_portrait || 
					$hide_layer_portrait 
				){
					$styles .= "
						@media screen and (max-width: 991px){
					";

						if( !empty($custom_styles_portrait) ){
							$styles .= "
								.".$id." > .vc_row{
									".$vc_portrait_styles."
								}
							";
						}
						if( $customize_bg_portrait ){
							$styles .= "
								.".$id." > .vc_row{
									background-attachment: ".$bg_attachment_portrait." !important;
									background-repeat: ".$bg_repeat_portrait." !important;
								}
							";
							if( $bg_size_portrait == 'custom' && !empty($custom_bg_size_portrait) ){
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$custom_bg_size_portrait." !important;
									}
								";
							} else if( $bg_size_portrait == 'custom' && empty($custom_bg_size_portrait) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$bg_size_portrait." !important;
									}
								";
							}
							if( $bg_position_portrait == 'custom' && !empty($custom_bg_position_portrait) ){
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$custom_bg_position_portrait." !important;
									}
								";
							} else if( $bg_position_portrait == 'custom' && empty($custom_bg_position_portrait) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$bg_position_portrait." !important;
									}
								";
							}
						}
						if( $hide_bg_portrait ){
							$styles .= "
								.".$id." > .vc_row{
									background-image: none !important;
								}
							";
						}
						if( $hide_layer_portrait ){
							$styles .= "
								#".$id." > .cws_layer{
									display: none;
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
					!empty($custom_styles_mobile) || 
					$customize_bg_mobile || 
					$hide_bg_mobile || 
					$hide_layer_mobile 
				){
					$styles .= "
						@media screen and (max-width: 767px){
					";

						if( !empty($custom_styles_mobile) ){
							$styles .= "
								.".$id." > .vc_row{
									".$vc_mobile_styles."
								}
							";
						}
						if( $customize_bg_mobile ){
							$styles .= "
								.".$id." > .vc_row{
									background-attachment: ".$bg_attachment_mobile." !important;
									background-repeat: ".$bg_repeat_mobile." !important;
								}
							";
							if( $bg_size_mobile == 'custom' && !empty($custom_bg_size_mobile) ){
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$custom_bg_size_mobile." !important;
									}
								";
							} else if( $bg_size_mobile == 'custom' && empty($custom_bg_size_mobile) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-size: ".$bg_size_mobile." !important;
									}
								";
							}
							if( $bg_position_mobile == 'custom' && !empty($custom_bg_position_mobile) ){
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$custom_bg_position_mobile." !important;
									}
								";
							} else if( $bg_position_mobile == 'custom' && empty($custom_bg_position_mobile) ) {
								$styles .= "
									.".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									.".$id." > .vc_row{
										background-position: ".$bg_position_mobile." !important;
									}
								";
							}
						}
						if( $hide_bg_mobile ){
							$styles .= "
								.".$id." > .vc_row{
									background-image: none !important;
								}
							";
						}
						if( $hide_layer_mobile ){
							$styles .= "
								.".$id." > .cws_layer{
									display: none;
								}
							";
						}

					$styles .= "
						}
					";
				}
				/* -----> End of mobile styles <----- */


				/* -----> Custom VC_ROW output <----- */
				$out = '<div id="'.$id.'" class="'.$id.' cws-content background_'.$bg_hover.'">';

				$styles = trim($styles);
				$styles = preg_replace('/\s+/', ' ', $styles);

				cws__vc_styles($styles);

				/*-----> Get VC_ROW properties <-----*/
				$sc_obj = Vc_Shortcodes_Manager::getInstance()->getElementClass( 'vc_row' );
				$row_class_vc = vc_map_get_attributes( $sc_obj->getShortcode(), $atts );
				extract( $row_class_vc );

				$extra_layer_classes = "";
				$extra_layer_atts = "";

				if( !empty($full_width) ){
					$extra_layer_classes .= " cws_stretch_row";
					$extra_layer_atts .= " data-vc-full-width='true' data-vc-full-width-init='false'";
				}

				/*-----> Extra Layer Input <-----*/
				if( $add_layers ){
					if( !empty($cws_layer_image) ){
						$src = wp_get_attachment_image_src($cws_layer_image, 'full');
						$extra_layer_styles .= 'background-image:url("'.esc_attr($src[0]).'");';
					}

					$extra_layer_styles .= "
						".(!empty($extra_layer_pos) ? $extra_layer_pos.":0%;" : '')."
						".(!empty($extra_layer_width) ? " width:".(float)esc_attr($extra_layer_width)."% !important;" : '')."
						".(!empty($extra_layer_size) ? " background-size:".$extra_layer_size.";" : '')."
						".(!empty($extra_layer_position) ? " background-position:".$extra_layer_position.";" : '')."
						".(!empty($extra_layer_repeat) ? " background-repeat:".$extra_layer_repeat.";" : '')."
						".(!empty($extra_layer_bg) ? " background-color:".$extra_layer_bg.";" : '')."
						".(!empty($extra_layer_margin) ? " margin: ".esc_attr($extra_layer_margin).";" : 'cws_vc_config.php')."
						".(!empty($extra_layer_opacity) ? " opacity: ".( (int)esc_attr($extra_layer_opacity) / 100 ).";" : '')."
					";

					$out .= "<div class='cws_layer".$extra_layer_classes."'".$extra_layer_atts.">";
						$out .= "<div style='".esc_attr($extra_layer_styles)."'></div>";
					$out .= "</div>";

					if( !empty($full_width) ){
						$out .= "<div class='vc_row-full-width vc_clearfix'></div>";
					}
				}

				return $out;
			}
			public static function cws_close_vc_shortcode($atts, $content){
				$out = "</div>";

				return $out;
			}
			/*\ -----> End Customize VC_ROW <-----\*/


			/* -----> Start Customize VC_COLUMN <-----*/
			public static function cws_open_vc_shortcode_column($atts, $content){
				extract( shortcode_atts( array(
					/* From cws_vc_extends.php -> cws_structure_background_props() */
					//Desktop
					"bg_position"					=> "center",
					"bg_size"						=> "cover",
					"bg_repeat"						=> "no-repeat",
					"bg_attachment"					=> "scroll",
					"custom_bg_position"			=> "",
					"custom_bg_size"				=> "",
					//Landscape
					"custom_styles_landscape" 		=> "",
					"customize_bg_landscape"		=> false,
					"bg_position_landscape"			=> "center",
					"bg_size_landscape"				=> "cover",
					"bg_repeat_landscape"			=> "no-repeat",
					"bg_attachment_landscape"		=> "scroll",
					"custom_bg_position_landscape"	=> "",
					"custom_bg_size_landscape"		=> "",
					"hide_bg_landscape" 			=> false,
					//Portrait
					"custom_styles_portrait" 		=> "",
					"customize_bg_portrait"			=> false,
					"bg_position_portrait"			=> "center",
					"bg_size_portrait"				=> "cover",
					"bg_repeat_portrait"			=> "no-repeat",
					"bg_attachment_portrait"		=> "scroll",
					"custom_bg_position_portrait"	=> "",
					"custom_bg_size_portrait"		=> "",
					"hide_bg_portrait" 				=> false,
					//Mobile
					"custom_styles_mobile" 			=> "",
					"customize_bg_mobile"			=> false,
					"bg_position_mobile"			=> "center",
					"bg_size_mobile"				=> "cover",
					"bg_repeat_mobile"				=> "no-repeat",
					"bg_attachment_mobile"			=> "scroll",
					"custom_bg_position_mobile"		=> "",
					"custom_bg_size_mobile"			=> "",
					"hide_bg_mobile" 				=> false,
					/*\ From cws_structure_background_props \*/
					"place_ahead"					=> false,
				), $atts ) );

				/* -----> Variables declaration <----- */
				$out = $styles = $offset = $width = "";
				$id = uniqid( "cws_column_" );

				/* -----> Visual Composer Responsive styles <----- */
				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_landscape, $vc_landscape_styles); 
				$vc_landscape_styles = implode($vc_landscape_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_portrait, $vc_portrait_styles); 
				$vc_portrait_styles = implode($vc_portrait_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_mobile, $vc_mobile_styles); 
				$vc_mobile_styles = implode($vc_mobile_styles);

				/* -----> Customize default styles <----- */
				$styles .= "
					#".$id." > .wpb_column > .vc_column-inner{
						background-attachment: ".$bg_attachment." !important;
						background-repeat: ".$bg_repeat." !important;
					}
				";
				if( $bg_size == 'custom' && !empty($custom_bg_size) ){
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: ".$custom_bg_size." !important;
						}
					";
				} else if( $bg_size == 'custom' && empty($custom_bg_size) ) {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: cover !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: ".$bg_size." !important;
						}
					";
				}
				if( $bg_position == 'custom' && !empty($custom_bg_position) ){
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: ".$custom_bg_position." !important;
						}
					";
				} else if( $bg_position == 'custom' && empty($custom_bg_position) ) {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: center center !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: ".$bg_position." !important;
						}
					";
				}
				/* -----> End of default styles <----- */

				/* -----> Customize landscape styles <----- */
				if(
					!empty($custom_styles_landscape) || 
					$customize_bg_landscape || 
					$hide_bg_landscape 
				){
					$styles .= "
						@media 
							screen and (max-width: 1199px), /*Check, is device a tablet*/
							screen and (max-width: 1366px) and (any-hover: none) /*Enable this styles for iPad Pro 1024-1366*/
						{
					";

						if( !empty($custom_styles_landscape) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_landscape_styles."
								}
							";
						}
						if( $customize_bg_landscape ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_landscape." !important;
									background-repeat: ".$bg_repeat_landscape." !important;
								}
							";
							if( $bg_size_landscape == 'custom' && !empty($custom_bg_size_landscape) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_landscape." !important;
									}
								";
							} else if( $bg_size_landscape == 'custom' && empty($custom_bg_size_landscape) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_landscape." !important;
									}
								";
							}
							if( $bg_position_landscape == 'custom' && !empty($custom_bg_position_landscape) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_landscape." !important;
									}
								";
							} else if( $bg_position_landscape == 'custom' && empty($custom_bg_position_landscape) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_landscape." !important;
									}
								";
							}
						}
						if( $hide_bg_landscape ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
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
					!empty($custom_styles_portrait) || 
					$customize_bg_portrait || 
					$hide_bg_portrait 
				){
					$styles .= "
						@media screen and (max-width: 991px){
					";

						if( !empty($custom_styles_portrait) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_portrait_styles."
								}
							";
						}
						if( $customize_bg_portrait ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_portrait." !important;
									background-repeat: ".$bg_repeat_portrait." !important;
								}
							";
							if( $bg_size_portrait == 'custom' && !empty($custom_bg_size_portrait) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_portrait." !important;
									}
								";
							} else if( $bg_size_portrait == 'custom' && empty($custom_bg_size_portrait) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_portrait." !important;
									}
								";
							}
							if( $bg_position_portrait == 'custom' && !empty($custom_bg_position_portrait) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_portrait." !important;
									}
								";
							} else if( $bg_position_portrait == 'custom' && empty($custom_bg_position_portrait) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_portrait." !important;
									}
								";
							}
						}
						if( $hide_bg_portrait ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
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
					!empty($custom_styles_mobile) || 
					$customize_bg_mobile || 
					$hide_bg_mobile || 
					$place_ahead 
				){
					$styles .= "
						@media screen and (max-width: 767px){
					";

						if( !empty($custom_styles_mobile) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_mobile_styles."
								}
							";
						}
						if( $customize_bg_mobile ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_mobile." !important;
									background-repeat: ".$bg_repeat_mobile." !important;
								}
							";
							if( $bg_size_mobile == 'custom' && !empty($custom_bg_size_mobile) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_mobile." !important;
									}
								";
							} else if( $bg_size_mobile == 'custom' && empty($custom_bg_size_mobile) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_mobile." !important;
									}
								";
							}
							if( $bg_position_mobile == 'custom' && !empty($custom_bg_position_mobile) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_mobile." !important;
									}
								";
							} else if( $bg_position_mobile == 'custom' && empty($custom_bg_position_mobile) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_mobile." !important;
									}
								";
							}
						}
						if( $hide_bg_mobile ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
								}
							";
						}
						if( $place_ahead ){
							$styles .= "
								#".$id."{
									-ms-flex-order: -1;
									 -webkit-order: -1;
											 order: -1;
								}
							";
						}

					$styles .= "
						}
					";
				}
				/* -----> End of mobile styles <----- */

				/*-----> Get VC_ROW properties <-----*/
				$sc_obj = Vc_Shortcodes_Manager::getInstance()->getElementClass('vc_column');
				$atts = vc_map_get_attributes( $sc_obj->getShortcode(), $atts );
				extract( $atts );

				$width = wpb_translateColumnWidthToSpan( $width );
				$width = vc_column_offset_class_merge( $offset, $width );

				/* -----> Custom VC_COLUMN output <----- */
				$out .= '<div class="row_hover_effect"></div>';

				$out .= "<div id='".$id."' class='cws_column_wrapper ".$width."'>";

				cws__vc_styles($styles);

				return $out;
			}
			public static function cws_close_vc_shortcode_column($atts, $content){	
				$out = "</div>";
				return $out;
			}
			/*\ -----> End Customize VC_COLUMN <-----\*/


			/* -----> Start Customize VC_ROW_INNER <-----*/
			public static function cws_open_vc_shortcode_row_inner($atts, $content){
				extract( shortcode_atts( array(
					/* From cws_vc_extends.php -> cws_structure_background_props() */
					//Desktop
					"bg_position"					=> "center",
					"bg_size"						=> "cover",
					"bg_repeat"						=> "no-repeat",
					"bg_attachment"					=> "scroll",
					"custom_bg_position"			=> "",
					"custom_bg_size"				=> "",
					"add_shadow"					=> false,
					//Landscape
					"custom_styles_landscape" 		=> "",
					"customize_bg_landscape"		=> false,
					"bg_position_landscape"			=> "center",
					"bg_size_landscape"				=> "cover",
					"bg_repeat_landscape"			=> "no-repeat",
					"bg_attachment_landscape"		=> "scroll",
					"custom_bg_position_landscape"	=> "",
					"custom_bg_size_landscape"		=> "",
					"hide_bg_landscape" 			=> false,
					//Portrait
					"custom_styles_portrait" 		=> "",
					"customize_bg_portrait"			=> false,
					"bg_position_portrait"			=> "center",
					"bg_size_portrait"				=> "cover",
					"bg_repeat_portrait"			=> "no-repeat",
					"bg_attachment_portrait"		=> "scroll",
					"custom_bg_position_portrait"	=> "",
					"custom_bg_size_portrait"		=> "",
					"hide_bg_portrait" 				=> false,
					//Mobile
					"custom_styles_mobile" 			=> "",
					"customize_bg_mobile"			=> false,
					"bg_position_mobile"			=> "center",
					"bg_size_mobile"				=> "cover",
					"bg_repeat_mobile"				=> "no-repeat",
					"bg_attachment_mobile"			=> "scroll",
					"custom_bg_position_mobile"		=> "",
					"custom_bg_size_mobile"			=> "",
					"hide_bg_mobile" 				=> false,
					/*\ From cws_structure_background_props \*/
				), $atts ) );

				/* -----> Variables declaration <----- */
				$out = $styles = "";
				$id = uniqid( "cws_inner_row_" );

				/* -----> Visual Composer Responsive styles <----- */
				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_landscape, $vc_landscape_styles); 
				$vc_landscape_styles = implode($vc_landscape_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_portrait, $vc_portrait_styles); 
				$vc_portrait_styles = implode($vc_portrait_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_mobile, $vc_mobile_styles); 
				$vc_mobile_styles = implode($vc_mobile_styles);

				/* -----> Customize default styles <----- */
				$styles .= "
					#".$id." > .vc_row{
						background-attachment: ".$bg_attachment." !important;
						background-repeat: ".$bg_repeat." !important;
					}
				";
				if( $bg_size == 'custom' && !empty($custom_bg_size) ){
					$styles .= "
						#".$id." > .vc_row{
							background-size: ".$custom_bg_size." !important;
						}
					";
				} else if( $bg_size == 'custom' && empty($custom_bg_size) ) {
					$styles .= "
						#".$id." > .vc_row{
							background-size: cover !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .vc_row{
							background-size: ".$bg_size." !important;
						}
					";
				}
				if( $bg_position == 'custom' && !empty($custom_bg_position) ){
					$styles .= "
						#".$id." > .vc_row{
							background-position: ".$custom_bg_position." !important;
						}
					";
				} else if( $bg_position == 'custom' && empty($custom_bg_position) ) {
					$styles .= "
						#".$id." > .vc_row{
							background-position: center center !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .vc_row{
							background-position: ".$bg_position." !important;
						}
					";
				}
				/* -----> End of default styles <----- */

				/* -----> Customize landscape styles <----- */
				if(
					!empty($custom_styles_landscape) || 
					$customize_bg_landscape || 
					$hide_bg_landscape 
				){
					$styles .= "
						@media 
							screen and (max-width: 1199px), /*Check, is device a tablet*/
							screen and (max-width: 1366px) and (any-hover: none) /*Enable this styles for iPad Pro 1024-1366*/
						{
					";

						if( !empty($custom_styles_landscape) ){
							$styles .= "
								#".$id." > .vc_row{
									".$vc_landscape_styles."
								}
							";
						}
						if( $customize_bg_landscape ){
							$styles .= "
								#".$id." > .vc_row{
									background-attachment: ".$bg_attachment_landscape." !important;
									background-repeat: ".$bg_repeat_landscape." !important;
								}
							";
							if( $bg_size_landscape == 'custom' && !empty($custom_bg_size_landscape) ){
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$custom_bg_size_landscape." !important;
									}
								";
							} else if( $bg_size_landscape == 'custom' && empty($custom_bg_size_landscape) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$bg_size_landscape." !important;
									}
								";
							}
							if( $bg_position_landscape == 'custom' && !empty($custom_bg_position_landscape) ){
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$custom_bg_position_landscape." !important;
									}
								";
							} else if( $bg_position_landscape == 'custom' && empty($custom_bg_position_landscape) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$bg_position_landscape." !important;
									}
								";
							}
						}
						if( $hide_bg_landscape ){
							$styles .= "
								#".$id." > .vc_row{
									background-image: none !important;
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
					!empty($custom_styles_portrait) || 
					$customize_bg_portrait || 
					$hide_bg_portrait 
				){
					$styles .= "
						@media screen and (max-width: 991px){
					";

						if( !empty($custom_styles_portrait) ){
							$styles .= "
								#".$id." > .vc_row{
									".$vc_portrait_styles."
								}
							";
						}
						if( $customize_bg_portrait ){
							$styles .= "
								#".$id." > .vc_row{
									background-attachment: ".$bg_attachment_portrait." !important;
									background-repeat: ".$bg_repeat_portrait." !important;
								}
							";
							if( $bg_size_portrait == 'custom' && !empty($custom_bg_size_portrait) ){
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$custom_bg_size_portrait." !important;
									}
								";
							} else if( $bg_size_portrait == 'custom' && empty($custom_bg_size_portrait) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$bg_size_portrait." !important;
									}
								";
							}
							if( $bg_position_portrait == 'custom' && !empty($custom_bg_position_portrait) ){
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$custom_bg_position_portrait." !important;
									}
								";
							} else if( $bg_position_portrait == 'custom' && empty($custom_bg_position_portrait) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$bg_position_portrait." !important;
									}
								";
							}
						}
						if( $hide_bg_portrait ){
							$styles .= "
								#".$id." > .vc_row{
									background-image: none !important;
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
					!empty($custom_styles_mobile) || 
					$customize_bg_mobile || 
					$hide_bg_mobile 
				){
					$styles .= "
						@media screen and (max-width: 767px){
					";

						if( !empty($custom_styles_mobile) ){
							$styles .= "
								#".$id." > .vc_row{
									".$vc_mobile_styles."
								}
							";
						}
						if( $customize_bg_mobile ){
							$styles .= "
								#".$id." > .vc_row{
									background-attachment: ".$bg_attachment_mobile." !important;
									background-repeat: ".$bg_repeat_mobile." !important;
								}
							";
							if( $bg_size_mobile == 'custom' && !empty($custom_bg_size_mobile) ){
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$custom_bg_size_mobile." !important;
									}
								";
							} else if( $bg_size_mobile == 'custom' && empty($custom_bg_size_mobile) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-size: ".$bg_size_mobile." !important;
									}
								";
							}
							if( $bg_position_mobile == 'custom' && !empty($custom_bg_position_mobile) ){
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$custom_bg_position_mobile." !important;
									}
								";
							} else if( $bg_position_mobile == 'custom' && empty($custom_bg_position_mobile) ) {
								$styles .= "
									#".$id." > .vc_row{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .vc_row{
										background-position: ".$bg_position_mobile." !important;
									}
								";
							}
						}
						if( $hide_bg_mobile ){
							$styles .= "
								#".$id." > .vc_row{
									background-image: none !important;
								}
							";
						}

					$styles .= "
						}
					";
				}
				/* -----> End of mobile styles <----- */

				/* -----> Custom VC_ROW_INNER output <----- */
				$out = "<div id='".$id."' class='cws_inner_row_wrapper".($add_shadow ? ' shadow' : '')."'>";

				cws__vc_styles($styles);

				return $out;
			}
			public static function cws_close_vc_shortcode_row_inner($atts, $content){
				$out = "</div>";
				return $out;
			}
			/* -----> End Customize VC_ROW_INNER <-----*/


			/* -----> Start Customize VC_COLUMN_INNER <-----*/
			public static function cws_open_vc_shortcode_column_inner($atts, $content){
				extract( shortcode_atts( array(
					/* From cws_vc_extends.php -> cws_structure_background_props() */
					//Desktop
					"bg_position"					=> "center",
					"bg_size"						=> "cover",
					"bg_repeat"						=> "no-repeat",
					"bg_attachment"					=> "scroll",
					"custom_bg_position"			=> "",
					"custom_bg_size"				=> "",
					//Landscape
					"custom_styles_landscape" 		=> "",
					"customize_bg_landscape"		=> false,
					"bg_position_landscape"			=> "center",
					"bg_size_landscape"				=> "cover",
					"bg_repeat_landscape"			=> "no-repeat",
					"bg_attachment_landscape"		=> "scroll",
					"custom_bg_position_landscape"	=> "",
					"custom_bg_size_landscape"		=> "",
					"hide_bg_landscape" 			=> false,
					//Portrait
					"custom_styles_portrait" 		=> "",
					"customize_bg_portrait"			=> false,
					"bg_position_portrait"			=> "center",
					"bg_size_portrait"				=> "cover",
					"bg_repeat_portrait"			=> "no-repeat",
					"bg_attachment_portrait"		=> "scroll",
					"custom_bg_position_portrait"	=> "",
					"custom_bg_size_portrait"		=> "",
					"hide_bg_portrait" 				=> false,
					//Mobile
					"custom_styles_mobile" 			=> "",
					"customize_bg_mobile"			=> false,
					"bg_position_mobile"			=> "center",
					"bg_size_mobile"				=> "cover",
					"bg_repeat_mobile"				=> "no-repeat",
					"bg_attachment_mobile"			=> "scroll",
					"custom_bg_position_mobile"		=> "",
					"custom_bg_size_mobile"			=> "",
					"hide_bg_mobile" 				=> false,
					/*\ From cws_structure_background_props \*/
					"place_ahead"					=> false,
				), $atts ) );

				/* -----> Variables declaration <----- */
				$out = $styles = $offset = $width = "";
				$id = uniqid( "cws_column_" );

				/* -----> Visual Composer Responsive styles <----- */
				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_landscape, $vc_landscape_styles); 
				$vc_landscape_styles = implode($vc_landscape_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_portrait, $vc_portrait_styles); 
				$vc_portrait_styles = implode($vc_portrait_styles);

				preg_match("/(?<=\{).+?(?=\})/", $custom_styles_mobile, $vc_mobile_styles); 
				$vc_mobile_styles = implode($vc_mobile_styles);

				/* -----> Customize default styles <----- */
				$styles .= "
					#".$id." > .wpb_column > .vc_column-inner{
						background-attachment: ".$bg_attachment." !important;
						background-repeat: ".$bg_repeat." !important;
					}
				";
				if( $bg_size == 'custom' && !empty($custom_bg_size) ){
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: ".$custom_bg_size." !important;
						}
					";
				} else if( $bg_size == 'custom' && empty($custom_bg_size) ) {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: cover !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-size: ".$bg_size." !important;
						}
					";
				}
				if( $bg_position == 'custom' && !empty($custom_bg_position) ){
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: ".$custom_bg_position." !important;
						}
					";
				} else if( $bg_position == 'custom' && empty($custom_bg_position) ) {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: center center !important;
						}
					";
				} else {
					$styles .= "
						#".$id." > .wpb_column > .vc_column-inner{
							background-position: ".$bg_position." !important;
						}
					";
				}
				/* -----> End of default styles <----- */

				/* -----> Customize landscape styles <----- */
				if(
					!empty($custom_styles_landscape) || 
					$customize_bg_landscape || 
					$hide_bg_landscape 
				){
					$styles .= "
						@media 
							screen and (max-width: 1199px), /*Check, is device a tablet*/
							screen and (max-width: 1366px) and (any-hover: none) /*Enable this styles for iPad Pro 1024-1366*/
						{
					";

						if( !empty($custom_styles_landscape) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_landscape_styles."
								}
							";
						}
						if( $customize_bg_landscape ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_landscape." !important;
									background-repeat: ".$bg_repeat_landscape." !important;
								}
							";
							if( $bg_size_landscape == 'custom' && !empty($custom_bg_size_landscape) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_landscape." !important;
									}
								";
							} else if( $bg_size_landscape == 'custom' && empty($custom_bg_size_landscape) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_landscape." !important;
									}
								";
							}
							if( $bg_position_landscape == 'custom' && !empty($custom_bg_position_landscape) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_landscape." !important;
									}
								";
							} else if( $bg_position_landscape == 'custom' && empty($custom_bg_position_landscape) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_landscape." !important;
									}
								";
							}
						}
						if( $hide_bg_landscape ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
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
					!empty($custom_styles_portrait) || 
					$customize_bg_portrait || 
					$hide_bg_portrait 
				){
					$styles .= "
						@media screen and (max-width: 991px){
					";

						if( !empty($custom_styles_portrait) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_portrait_styles."
								}
							";
						}
						if( $customize_bg_portrait ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_portrait." !important;
									background-repeat: ".$bg_repeat_portrait." !important;
								}
							";
							if( $bg_size_portrait == 'custom' && !empty($custom_bg_size_portrait) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_portrait." !important;
									}
								";
							} else if( $bg_size_portrait == 'custom' && empty($custom_bg_size_portrait) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_portrait." !important;
									}
								";
							}
							if( $bg_position_portrait == 'custom' && !empty($custom_bg_position_portrait) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_portrait." !important;
									}
								";
							} else if( $bg_position_portrait == 'custom' && empty($custom_bg_position_portrait) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_portrait." !important;
									}
								";
							}
						}
						if( $hide_bg_portrait ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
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
					!empty($custom_styles_mobile) || 
					$customize_bg_mobile || 
					$hide_bg_mobile || 
					$place_ahead 
				){
					$styles .= "
						@media screen and (max-width: 767px){
					";

						if( !empty($custom_styles_mobile) ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									".$vc_mobile_styles."
								}
							";
						}
						if( $customize_bg_mobile ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-attachment: ".$bg_attachment_mobile." !important;
									background-repeat: ".$bg_repeat_mobile." !important;
								}
							";
							if( $bg_size_mobile == 'custom' && !empty($custom_bg_size_mobile) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$custom_bg_size_mobile." !important;
									}
								";
							} else if( $bg_size_mobile == 'custom' && empty($custom_bg_size_mobile) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: cover !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-size: ".$bg_size_mobile." !important;
									}
								";
							}
							if( $bg_position_mobile == 'custom' && !empty($custom_bg_position_mobile) ){
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$custom_bg_position_mobile." !important;
									}
								";
							} else if( $bg_position_mobile == 'custom' && empty($custom_bg_position_mobile) ) {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: center center !important;
									}
								";
							} else {
								$styles .= "
									#".$id." > .wpb_column > .vc_column-inner{
										background-position: ".$bg_position_mobile." !important;
									}
								";
							}
						}
						if( $hide_bg_mobile ){
							$styles .= "
								#".$id." > .wpb_column > .vc_column-inner{
									background-image: none !important;
								}
							";
						}
						if( $place_ahead ){
							$styles .= "
								#".$id."{
									-ms-flex-order: -1;
									 -webkit-order: -1;
											 order: -1;
								}
							";
						}

					$styles .= "
						}
					";
				}
				/* -----> End of mobile styles <----- */

				/*-----> Get VC_ROW properties <-----*/
				$sc_obj = Vc_Shortcodes_Manager::getInstance()->getElementClass('vc_column');
				$atts = vc_map_get_attributes( $sc_obj->getShortcode(), $atts );
				extract( $atts );

				$width = wpb_translateColumnWidthToSpan( $width );
				$width = vc_column_offset_class_merge( $offset, $width );

				/* -----> Custom VC_COLUMN output <----- */
				$out .= "<div id='".$id."' class='cws_column_wrapper ".$width."'>";

				cws__vc_styles($styles);

				return $out;
			}
			public static function cws_close_vc_shortcode_column_inner($atts, $content){
				$out = "</div>";
				return $out;
			}
			/* -----> End Customize VC_COLUMN_INNER <-----*/


			function cws_extra_vc_params(){
				/* -----> STYLING GROUP TITLES <----- */
				$group_name = esc_html__('Design Options', 'shella');
				$landscape_group = esc_html__('Tablet', 'shella')."&nbsp;&nbsp;&nbsp;<i class='vc-composer-icon vc-c-icon-layout_landscape-tablets'></i>";
				$portrait_group = esc_html__('Tablet', 'shella')."&nbsp;&nbsp;&nbsp;<i class='vc-composer-icon vc-c-icon-layout_portrait-tablets'></i>";
				$mobile_group = esc_html__('Mobile', 'shella')."&nbsp;&nbsp;&nbsp;<i class='vc-composer-icon vc-c-icon-layout_portrait-smartphones'></i>";

				if( function_exists('vc_add_param') ){
					/*-----> Extra VC_Row Params <-----*/
					cws_structure_background_props('vc_row');
					//VC_Row Overlay Properties
					vc_add_param(
						'vc_row',
						array(
							"type" 			=> "dropdown",
							"heading" 		=> esc_html__("Overlay", 'shella'),
							"param_name"	=> "bg_cws_color",
							"group" 		=> $group_name,
							"value" 		=> array(
								esc_html__("None", 'shella') => "none",
								esc_html__("Color", 'shella') => "color",
								esc_html__("Gradient", 'shella') => "gradient",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 			=> "colorpicker",
							"heading"		=> esc_html__( 'Color', 'shella' ),
							"param_name" 	=> "cws_overlay_color",
							"group" 		=> $group_name,
							"dependency"	=> array(
								"element"	=> "bg_cws_color",
								"value" 	=> "color",
							),
							"value"			=> PRIMARY_COLOR
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "colorpicker",
							"heading"			=> esc_html__( 'From', 'shella' ),
							"param_name" 		=> "cws_gradient_color_from",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"dependency"		=> array(
								"element"	=> "bg_cws_color",
								'value' 	=> 'gradient',
							),
							"value"				=> "#000"
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "colorpicker",
							"heading"			=> esc_html__( 'To', 'shella' ),
							"param_name" 		=> "cws_gradient_color_to",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"dependency"		=> array(
								"element"	=> "bg_cws_color",
								'value' 	=> 'gradient',
							),
							"value"			=> "#fff"
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type"				=> "textfield",
							"heading"			=> esc_html__( 'Opacity', 'shella' ),
							"param_name"		=> "cws_gradient_opacity",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"description"		=> esc_html__( '100 - visible, 0 - invisible', 'shella' ),
							"dependency"		=> array(
								"element"	=> "bg_cws_color",
								'value' 	=> 'gradient',						
							),
							"value" 			=> '50',
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Type", 'shella'),
							"param_name"		=> "cws_gradient_type",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"dependency"		=> array(
								"element"	=> "bg_cws_color",
								'value' 	=> 'gradient',
							),
							"value" 			=> array(
								esc_html__("Linear", 'shella') => "linear",
								esc_html__("Radial", 'shella') => "radial",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type"				=> "textfield",
							"heading"			=> esc_html__( 'Angle', 'shella' ),
							"param_name"		=> "cws_gradient_angle",
							"value" 			=> '45',
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"description"		=> esc_html__( 'Degrees: -360 to 360', 'shella' ),
							"dependency"		=> array(
								"element"	=> "cws_gradient_type",
								'value' 	=> 'linear',						
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Shape variant", 'shella'),
							"param_name"		=> "cws_gradient_shape_variant_type",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"dependency"		=> array(
								"element"	=> "cws_gradient_type",
								'value' 	=> 'radial',	
							),
							"value" 			=> array(
								esc_html__("Simple", 'shella') => "simple",
								esc_html__("Extended", 'shella') => "extended",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Shape", 'shella'),
							"param_name"		=> "cws_gradient_shape_type",
							"group" 			=> $group_name,
							"dependency"		=> array(
								"element"	=> "cws_gradient_shape_variant_type",
								'value' 	=> 'simple',	
							),
							"value" 			=> array(
								esc_html__("Ellipse", 'shella') => "ellipse",
								esc_html__("Circle", 'shella') => "circle",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading"			=> esc_html__("Size keyword", 'shella'),
							"param_name"		=> "cws_gradient_size_keyword_type",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"dependency"	=> array(
								"element"	=> "cws_gradient_shape_variant_type",
								'value' => 'extended',	
							),
							"value" => array(
								esc_html__("Closest side", 'shella') => "closest-side",
								esc_html__("Farthest side", 'shella') => "farthest-side",
								esc_html__("Closest corner", 'shella') => "closest-corner",
								esc_html__("Farthest corner", 'shella') => "farthest-corner",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "textfield",
							"heading" 			=> esc_html__("Size", 'shella'),
							"param_name"		=> "cws_gradient_size_type",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"description"		=> esc_html__( 'Two space separated percent values, for example (60% 55%)', 'shella' ),
							"dependency"		=> array(
								"element"	=> "cws_gradient_shape_variant_type",
								'value' 	=> 'extended',	
							),
							"value" 			=> '60% 55%',
						)
					);

					//VC_Row Extra Layer Properties
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "checkbox",
							"param_name"		=> "add_layers",
							"group" 			=> $group_name,						
							"value"				=> array( esc_html__( 'Add Layer', 'shella' ) => true )
						)
					);					
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "attach_image",
							"heading" 			=> esc_html__("Layer", 'shella'),
							"param_name"		=> "cws_layer_image",
							"group" 			=> $group_name,
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							'type' 				=> 'dropdown',
							'heading' 			=> esc_html__( 'Layer position', 'shella' ),
							'param_name' 		=> 'extra_layer_pos',
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							'dependency' 		=> array(
								'element' 	=> 'add_layers',
								'not_empty' => true,
							),
							'value' 			=> array(
								__( 'Left', 'shella' ) => 'left',
								__( 'Right', 'shella' ) => 'right',
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							'type' 				=> 'textfield',
							'heading' 			=> __( 'Layer width', 'shella' ),
							'param_name' 		=> 'extra_layer_width',
							"group" 			=> $group_name,
							'description' 		=> __( 'In percents', 'shella' ),
							"edit_field_class" 	=> "vc_col-xs-6",
							'dependency' 		=> array(
								'element' 	=> 'add_layers',
								'not_empty' => true,
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Layer Image Size", 'shella'),
							"param_name" 		=> "extra_layer_size",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"dependency"	=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value" => array(
								esc_html__("Initial", 'shella') => "initial",
								esc_html__("Cover", 'shella') => "cover",
								esc_html__("Contain", 'shella') => "contain",
							),
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Layer Image Position", 'shella'),
							"param_name" 		=> "extra_layer_position",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value" 			=> array(
								esc_html__("Left Top", 'shella') => "left top",
								esc_html__("Left Center", 'shella') => "left center",
								esc_html__("Left Bottom", 'shella') => "left bottom",
								esc_html__("Right Top", 'shella') => "right top",
								esc_html__("Right Center", 'shella') => "right center",
								esc_html__("Right Bottom", 'shella') => "right bottom",
								esc_html__("Center Top", 'shella') => "center top",
								esc_html__("Center Center", 'shella') => "center center",
								esc_html__("Center Bottom", 'shella') => "center bottom",
							),	
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "dropdown",
							"heading" 			=> esc_html__("Layer Image Position", 'shella'),
							"param_name" 		=> "extra_layer_repeat",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-4",
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value" 			=> array(
								esc_html__("No Repeat", 'shella') => "no-repeat",
								esc_html__("Repeat", 'shella') => "repeat",
								esc_html__("Repeat X", 'shella') => "repeat-x",
								esc_html__("Repeat Y", 'shella') => "repeat-y",
							),	
						)
					);			
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "colorpicker",
							"heading" 			=> esc_html__("Layer Background Color", 'shella'),
							"param_name" 		=> "extra_layer_bg",
							"group" 			=> $group_name,
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value"				=> '',
						)
					);		
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "textfield",
							"heading" 			=> esc_html__("Layer Margin", 'shella'),
							"param_name" 		=> "extra_layer_margin",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"description"		=> esc_html__( '1, 2( top/bottom, left/right ) or 4, space separated, values with units', 'shella' ),
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value" => "0px 0px",
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "textfield",
							"heading" 			=> esc_html__("Layer Opacity", 'shella'),
							"param_name" 		=> "extra_layer_opacity",
							"group" 			=> $group_name,
							"edit_field_class" 	=> "vc_col-xs-6",
							"description"		=> esc_html__( '100 = Visible, 0 = Transparent', 'shella' ),
							"dependency"		=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value" => "100",
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type"			=> "checkbox",
							"param_name"	=> "hide_layer_landscape",
							"group"			=> $landscape_group,
							"dependency"	=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value"			=> array( esc_html__( 'Hide Layer', 'shella' ) => true )
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type"			=> "checkbox",
							"param_name"	=> "hide_layer_portrait",
							"group"			=> $portrait_group,
							"dependency"	=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value"			=> array( esc_html__( 'Hide Layer', 'shella' ) => true )
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type"			=> "checkbox",
							"param_name"	=> "hide_layer_mobile",
							"group"			=> $mobile_group,
							"dependency"	=> array(
								"element"	=> "add_layers",
								"not_empty"	=> true
							),
							"value"			=> array( esc_html__( 'Hide Layer', 'shella' ) => true )
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "textfield",
							"heading" 			=> esc_html__("Row Z-Index", 'shella'),
							"param_name" 		=> "z_index",
							"edit_field_class" 	=> "vc_col-xs-6",
							"group" 			=> $group_name,
							"value" 			=> "",
						)
					);
					vc_add_param(
						'vc_row',
						array(
							"type" 				=> "textfield",
							"heading" 			=> esc_html__("Row Bottom Shift", 'shella'),
							"param_name" 		=> "shift",
							"edit_field_class" 	=> "vc_col-xs-6",
							"group" 			=> $group_name,
							"value" 			=> "",
						)
					);

					/*-----> Extra VC_Column Params <-----*/
					cws_structure_background_props('vc_column');
					vc_add_param(
						'vc_column',
						array(
							"type" 			=> "checkbox",
							"param_name" 	=> "place_ahead",
							"group" 		=> $mobile_group,
							"description"	=> esc_html__( 'If this column have`t content, use "padding-top" or "padding-bottom" properties for set the column height', 'shella' ),
							"value"			=> array( esc_html__( 'Put this column on first place', 'shella' ) => true )
						)
					);

					/*-----> Extra VC_Inner-Row Params <-----*/
					cws_structure_background_props('vc_row_inner');
					vc_add_param(
						'vc_row_inner',
						array(
							"type" 			=> "checkbox",
							"param_name" 	=> "add_shadow",
							"group" 		=> esc_html__('Design Options', 'shella'),
							"value"			=> array( esc_html__( 'Add Shadow', 'shella' ) => true )
						)
					);

					/*-----> Extra VC_Inner-Column Params <-----*/
					cws_structure_background_props('vc_column_inner');
					vc_add_param(
						'vc_column_inner',
						array(
							"type" 			=> "checkbox",
							"param_name" 	=> "place_ahead",
							"group" 		=> $mobile_group,
							"description"	=> esc_html__( 'If this column have`t content, use "padding-top" or "padding-bottom" properties for set the column height', 'shella' ),
							"value"			=> array( esc_html__( 'Put this column on first place', 'shella' ) => true )
						)
					);
				}
			} 
		}
		new VC_CWS_Background;
	}

	// VC_ROW hook
	if ( !function_exists( 'vc_theme_before_vc_row' ) ) {
		function vc_theme_before_vc_row($atts, $content = null) {
			$GLOBALS['cws_row_atts'] = $atts;
			return VC_CWS_Background::cws_open_vc_shortcode($atts, $content);
		}
	}
	if ( !function_exists( 'vc_theme_after_vc_row' ) ) {
		function vc_theme_after_vc_row($atts, $content = null) {
			unset($GLOBALS['cws_row_atts']);
			return VC_CWS_Background::cws_close_vc_shortcode($atts, $content);
		}
	}

	// VC_COLUMN hook
	if ( !function_exists( 'vc_theme_before_vc_column' ) ) {
		function vc_theme_before_vc_column($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_open_vc_shortcode_column($atts, $content);
		}
	}
	if ( !function_exists( 'vc_theme_after_vc_column' ) ) {
		function vc_theme_after_vc_column($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_close_vc_shortcode_column($atts, $content);
		}
	}

	// VC_ROW_INNER hook
	if ( !function_exists( 'vc_theme_before_vc_row_inner' ) ){
		function vc_theme_before_vc_row_inner($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_open_vc_shortcode_row_inner($atts, $content);
		}
	}
	if ( !function_exists( 'vc_theme_after_vc_row_inner' ) ){
		function vc_theme_after_vc_row_inner($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_close_vc_shortcode_row_inner($atts, $content);
		}
	}

	// VC_COLUMN_INNER hook
	if ( !function_exists( 'vc_theme_before_vc_column_inner' ) ) {
		function vc_theme_before_vc_column_inner($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_open_vc_shortcode_column_inner($atts, $content);
		}
	}
	if ( !function_exists( 'vc_theme_after_vc_column_inner' ) ) {
		function vc_theme_after_vc_column_inner($atts, $content = null) {
			new VC_CWS_Background();
			return VC_CWS_Background::cws_close_vc_shortcode_column_inner($atts, $content);
		}
	}
	
?>