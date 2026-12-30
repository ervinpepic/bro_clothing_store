<?php

function cws_vc_shortcode_sc_banners ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		"style"							=> "1",
		"subtitle"						=> "",
		"title"							=> "",
		"banner_url"					=> "#",
		"new_tab"						=> true,
		"add_button"					=> false,
		"button_title"					=> "Click Me!",
		"el_class"						=> "",
		/* -----> STYLING TAB <----- */
		"bg_hover"						=> "no_hover",
		"transition"					=> "0.3",
		"bg_overlay"					=> true,
		"customize_colors"				=> true,
		"titles_color"					=> PRIMARY_COLOR,
		"content_color"					=> SECONDARY_COLOR,
		"hover_overlay"					=> "rgba(255,255,255, .6)",
		"info_background"				=> "rgba(255,255,255, .9)",
		"btn_style"						=> "reversed",
		"btn_color"						=> PRIMARY_COLOR,
		"btn_background"				=> "#fff",
		"btn_border"					=> PRIMARY_COLOR,
		"btn_hover_color"				=> "#fff",
		"btn_hover_background"			=> PRIMARY_COLOR,
		"btn_hover_border"				=> PRIMARY_COLOR,
	);

	$responsive_vars = array(
		"all" => array(
			"custom_styles"		=> "",
			"customize_size"	=> false,
			"subtitle_size"		=> "15px",
			"subtitle_lh"		=> "21px",
			"title_size"		=> "32px",
			"title_lh"			=> "35px",
			"content_size"		=> "13px",
			"content_lh"		=> "23px",
			"content_margins"	=> "5px 0px 0px 0px",
		),
	);
	$responsive_vars = add_bg_properties($responsive_vars); //Add custom background properties to responsive vars array

	$responsive_defaults = add_responsive_suffix($responsive_vars);
	$defaults = array_merge($defaults, $responsive_defaults);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */
	$out = $styles = $vc_desktop_class = $vc_landscape_class = $vc_portrait_class = $vc_mobile_class = "";
	$id = uniqid( "cws_banner_" );
	$title = wp_kses( $title, array(
		"b"			=> array(),
		"strong"	=> array(),
		"mark"		=> array(),
		"br"		=> array()
	));
	
	/* -----> Visual Composer Responsive styles <----- */
	list( $vc_desktop_class, $vc_landscape_class, $vc_portrait_class, $vc_mobile_class ) = vc_responsive_styles($atts);

	preg_match("/(?<=\{).+?(?=\})/", $vc_desktop_class, $vc_desktop_styles); 
	$vc_desktop_styles = implode($vc_desktop_styles);
	$vc_desktop_styles .= "
		background-position: ".(!empty($custom_bg_position) ? $custom_bg_position : $bg_position ).";
		background-size: ".(!empty($custom_bg_size) ? $custom_bg_size : $bg_size ).";
		background-repeat: ".$bg_repeat.";
		". ($bg_display == '1' ? 'background-image: none !important;' : '') ."
	";

	preg_match("/(?<=\{).+?(?=\})/", $vc_landscape_class, $vc_landscape_styles);
	$vc_landscape_styles = implode($vc_landscape_styles);
	$vc_landscape_styles .= "
		background-position: ".(!empty($custom_bg_position_landscape) ? $custom_bg_position_landscape : $bg_position_landscape ).";
		background-size: ".(!empty($custom_bg_size_landscape) ? $custom_bg_size_landscape : $bg_size_landscape ).";
		background-repeat: ".$bg_repeat_landscape.";
		". ($bg_display_landscape == '1' ? 'background-image: none !important;' : '') ."
	";

	preg_match("/(?<=\{).+?(?=\})/", $vc_portrait_class, $vc_portrait_styles);
	$vc_portrait_styles = implode($vc_portrait_styles);
	$vc_portrait_styles .= "
		background-position: ".(!empty($custom_bg_position_portrait) ? $custom_bg_position_portrait : $bg_position_portrait ).";
		background-size: ".(!empty($custom_bg_size_portrait) ? $custom_bg_size_portrait : $bg_size_portrait ).";
		background-repeat: ".$bg_repeat_portrait.";
		". ($bg_display_portrait == '1' ? 'background-image: none !important;' : '') ."
	";

	preg_match("/(?<=\{).+?(?=\})/", $vc_mobile_class, $vc_mobile_styles);
	$vc_mobile_styles = implode($vc_mobile_styles);
	$vc_mobile_styles .= "
		background-position: ".(!empty($custom_bg_position_mobile) ? $custom_bg_position_mobile : $bg_position_mobile ).";
		background-size: ".(!empty($custom_bg_size_mobile) ? $custom_bg_size_mobile : $bg_size_mobile ).";
		background-repeat: ".$bg_repeat_mobile.";
		". ($bg_display_mobile == '1' ? 'background-image: none !important;' : '') ."
	";

	/* -----> Customize default styles <----- */
	if( !empty($vc_desktop_styles) ){
		$styles .= "
			#".$id."{
				".$vc_desktop_styles."
			}
		";
	}
	if( !empty($transition) ){
		$styles .= "
			#".$id."{
				-webkit-transition-duration: ".$transition."s !important;
				transition-duration: ".$transition."s !important;
				".( $transition > 0.5 ? 'transition-timing-function: ease-in-out !important; -webkit-transition-timing-function: ease-in-out !important;' : '' )."
			}
		";
	}
	if( $customize_size ){
		if( !empty($subtitle_size) ){
			$styles .= "
				#".$id." .banner_subtitle{
					font-size: ".esc_attr($subtitle_size).";
				}
			";
		}
		if( !empty($subtitle_lh) ){
			$styles .= "
				#".$id." .banner_subtitle{
					line-height: ".esc_attr($subtitle_lh).";
				}
			";
		}
		if( !empty($title_size) ){
			$styles .= "
				#".$id." .banner_title{
					font-size: ".esc_attr($title_size).";
				}
			";
		}
		if( !empty($title_lh) ){
			$styles .= "
				#".$id." .banner_title{
					line-height: ".esc_attr($title_lh).";
				}
			";
		}
		if( !empty($content_size) ){
			$styles .= "
				#".$id." .banner_content{
					font-size: ".esc_attr($content_size).";
				}
			";
		}
		if( !empty($content_lh) ){
			$styles .= "
				#".$id." .banner_content{
					line-height: ".esc_attr($content_lh).";
				}
			";
		}
		if( !empty($content_margins) ){
			$styles .= "
				#".$id." .banner_content{
					margin: ".esc_attr($content_margins).";
				}
			";
		}
	}
	if( $customize_colors ){
		if( !empty($titles_color) ){
			$styles .= "
				#".$id." .banner_subtitle,
				#".$id." .banner_title{
					color: ".esc_attr($titles_color).";	
				}
				#".$id.".style_1 .banner_info_wrapper{
					border-color: ".esc_attr($titles_color).";	
				}
			";
		}
		if( !empty($content_color) ){
			$styles .= "
				#".$id." .banner_content,
				#".$id." .banner_content a{
					color: ".esc_attr($content_color).";	
				}
			";
		}
		if( !empty($hover_overlay) ){
			$styles .= "
				#".$id.":before {
					background-color: ".esc_attr($hover_overlay).";
				}
			";
		}
		if( !empty($info_background) ){
			$styles .= "
				#".$id." .banner_bottom_info,
				#".$id.".style_1 .banner_info_wrapper,
				#".$id.".style_3 .banner_info_wrapper{
					background-color: ".esc_attr($info_background).";
				}
			";
		}
		if( $btn_style == "custom" ){
			if( !empty($btn_color) ){
				$styles .= "
					#".$id." .button{
						color: ".esc_attr($btn_color).";
					}
				";
			}
			if( !empty($btn_background) ){
				$styles .= "
					#".$id." .button{
						background-color: ".esc_attr($btn_background).";
					}
				";
			}
			if( !empty($btn_border) ){
				$styles .= "
					#".$id." .button{
						border-color: ".esc_attr($btn_border).";
					}
				";
			}
		}
		$styles .= "
			@media 
				screen and (min-width: 1367px),
				screen and (min-width: 1200px) and (any-hover: hover),
				screen and (min-width: 1200px) and (min--moz-device-pixel-ratio:0),
				screen and (min-width: 1200px) and (-ms-high-contrast: none),
				screen and (min-width: 1200px) and (-ms-high-contrast: active)
			{
		";

			if( !empty($titles_color) ){
				$styles .= "
					#".$id." .banner_content a:hover{
						color: ".esc_attr($titles_color).";
					}
				";
			}
			if( !empty($btn_hover_color) && $btn_style == "custom" ){
				$styles .= "
					#".$id." .button:hover{
						color: ".esc_attr($btn_hover_color).";
					}
				";
			}
			if( !empty($btn_hover_background) && $btn_style == "custom" ){
				$styles .= "
					#".$id." .button:hover{
						background-color: ".esc_attr($btn_hover_background).";
					}
				";
			}
			if( !empty($btn_hover_border) && $btn_style == "custom" ){
				$styles .= "
					#".$id." .button:hover{
						border-color: ".esc_attr($btn_hover_border).";
					}
				";
			}

		$styles .= "
			}
		";
	}
	/* -----> End of default styles <----- */

	/* -----> Customize landscape styles <----- */
	if( 
		!empty($vc_landscape_styles) || 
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
					#".$id."{
						".$vc_landscape_styles.";
					}
				";
			}
			if( $customize_size_landscape ){
				if( !empty($subtitle_size_landscape) ){
					$styles .= "
						#".$id." .banner_subtitle{
							font-size: ".esc_attr($subtitle_size_landscape).";
						}
					";
				}
				if( !empty($subtitle_lh_landscape) ){
					$styles .= "
						#".$id." .banner_subtitle{
							line-height: ".esc_attr($subtitle_lh_landscape).";
						}
					";
				}
				if( !empty($title_size_landscape) ){
					$styles .= "
						#".$id." .banner_title{
							font-size: ".esc_attr($title_size_landscape).";
						}
					";
				}
				if( !empty($title_lh_landscape) ){
					$styles .= "
						#".$id." .banner_title{
							line-height: ".esc_attr($title_lh_landscape).";
						}
					";
				}
				if( !empty($content_size_landscape) ){
					$styles .= "
						#".$id." .banner_content{
							font-size: ".esc_attr($content_size_landscape).";
						}
					";
				}
				if( !empty($content_lh_landscape) ){
					$styles .= "
						#".$id." .banner_content{
							line-height: ".esc_attr($content_lh_landscape).";
						}
					";
				}
				if( !empty($content_margins_landscape) ){
					$styles .= "
						#".$id." .banner_content{
							margin: ".esc_attr($content_margins_landscape).";
						}
					";
				}
			}

		$styles .= "
			}
		";
	}
	/* -----> End of landscape styles <----- */

	/* -----> Customize portrait styles <----- */
	if( 
		!empty($vc_portrait_styles) || 
		$customize_size_portrait 
	){
		$styles .= "
			@media screen and (max-width: 991px){
		";

			if( !empty($vc_portrait_styles) ){
				$styles .= "
					#".$id."{
						".$vc_portrait_styles.";
					}
				";
			}
			if( $customize_size_portrait  ){
				if( !empty($subtitle_size_portrait) ){
					$styles .= "
						#".$id." .banner_subtitle{
							font-size: ".esc_attr($subtitle_size_portrait).";
						}
					";
				}
				if( !empty($subtitle_lh_portrait) ){
					$styles .= "
						#".$id." .banner_subtitle{
							line-height: ".esc_attr($subtitle_lh_portrait).";
						}
					";
				}
				if( !empty($title_size_portrait) ){
					$styles .= "
						#".$id." .banner_title{
							font-size: ".esc_attr($title_size_portrait).";
						}
					";
				}
				if( !empty($title_lh_portrait) ){
					$styles .= "
						#".$id." .banner_title{
							line-height: ".esc_attr($title_lh_portrait).";
						}
					";
				}
				if( !empty($content_size_portrait) ){
					$styles .= "
						#".$id." .banner_content{
							font-size: ".esc_attr($content_size_portrait).";
						}
					";
				}
				if( !empty($content_lh_portrait) ){
					$styles .= "
						#".$id." .banner_content{
							line-height: ".esc_attr($content_lh_portrait).";
						}
					";
				}
				if( !empty($content_margins_portrait) ){
					$styles .= "
						#".$id." .banner_content{
							margin: ".esc_attr($content_margins_portrait).";
						}
					";
				}
			}

		$styles .= "
			}
		";
	}
	/* -----> End of portrait styles <----- */

	/* -----> Customize mobile styles <----- */
	if( 
		!empty($vc_mobile_styles) || 
		$customize_size_mobile 
	){
		$styles .= "
			@media screen and (max-width: 767px){
		";

			if( !empty($vc_mobile_styles) ){
				$styles .= "
					#".$id."{
						".$vc_mobile_styles.";
					}
				";
			}
			if( $customize_size_mobile ){
				if( !empty($subtitle_size_mobile) ){
					$styles .= "
						#".$id." .banner_subtitle{
							font-size: ".esc_attr($subtitle_size_mobile).";
						}
					";
				}
				if( !empty($subtitle_lh_mobile) ){
					$styles .= "
						#".$id." .banner_subtitle{
							line-height: ".esc_attr($subtitle_lh_mobile).";
						}
					";
				}
				if( !empty($title_size_mobile) ){
					$styles .= "
						#".$id." .banner_title{
							font-size: ".esc_attr($title_size_mobile).";
						}
					";
				}
				if( !empty($title_lh_mobile) ){
					$styles .= "
						#".$id." .banner_title{
							line-height: ".esc_attr($title_lh_mobile).";
						}
					";
				}
				if( !empty($content_size_mobile) ){
					$styles .= "
						#".$id." .banner_content{
							font-size: ".esc_attr($content_size_mobile).";
						}
					";
				}
				if( !empty($content_lh_mobile) ){
					$styles .= "
						#".$id." .banner_content{
							line-height: ".esc_attr($content_lh_mobile).";
						}
					";
				}
				if( !empty($content_margins_mobile) ){
					$styles .= "
						#".$id." .banner_content{
							margin: ".esc_attr($content_margins_mobile).";
						}
					";
				}
			}

		$styles .= "
			}
		";
	}
	/* -----> End of mobile styles <----- */

	cws__vc_styles($styles);

	$module_classes = " style_".$style;
	$module_classes .= " background_".$bg_hover;

	if( $bg_overlay ){
		$module_classes .= " color_overlay";
	}
	if( !empty($el_class) ){
		$module_classes .= " ".esc_attr($el_class);
	}

	/* -----> Banner module output <----- */
	if( !empty($title) || !empty($content) || !empty($banner_url) ){

		$out .= "<div id='".$id."' class='cws_banner_module".$module_classes."'>";

			if( !empty($banner_url) && !$add_button && ($style == '2' || $style == '3') ){
				$out .= "<a ". ( $new_tab ? 'target="_blank"' : '' ) ." href='".esc_url($banner_url)."' class='cws_banner_link'></a>";
			}

			$out .= "<div class='banner_info_wrapper'>";
				if( $style == '1' ){
					$out .= "<a ". ( $new_tab ? 'target="_blank"' : '' ) ." href='".esc_url($banner_url)."' class='cws_banner_link'></a>";
				}
				if( !empty($subtitle) ){
					$out .= "<p class='h5 banner_subtitle'>".$subtitle."</p>";
				}
				if( !empty($title) && $style == '2' ){
					$out .= "<p class='h2 banner_title'>".$title."</p>";
				}
				if( !empty($content) ){
					$out .= "<div class='banner_content'>".$content."</div>";
				}
			$out .= "</div>";

			if( $style == '1' ){
				$out .= "<h5 class='banner_bottom_info'>".$subtitle."</h5>";
			}

			if( $add_button && !empty($button_title) && !empty($banner_url) ){
				$out .= "<div class='banner_button_wrapper'>";
					$out .= "<a class='button ".$btn_style."' href='".esc_url($banner_url)."'".($new_tab ? " target='_blank'" : '').">".esc_html($button_title)."</a>";
				$out .= "</div>";
			}

		$out .= "</div>";
	}

	return $out;
}
add_shortcode( 'cws_sc_banners', 'cws_vc_shortcode_sc_banners' );

?>