<?php

function cws_vc_shortcode_sc_image ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		"image"							=> "",
		"title"							=> "",
		"url"							=> "#",
		"add_button"					=> false,
		"button_title"					=> "Click Me!",
		"el_class"						=> "",
		/* -----> STYLING TAB <----- */
		"bg_hover"						=> "no_hover",
		"transition"					=> "0.3",
		"bg_overlay"					=> true,
		"customize_colors"				=> true,
		"title_color"					=> PRIMARY_COLOR,
		"content_color"					=> SECONDARY_COLOR,
		"hover_overlay"					=> "",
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
			"customize_align"	=> false,
			"alignment"			=> "center",
			"customize_size"	=> false,
			"title_size"		=> "32px",
			"title_lh"			=> "35px",
			"content_size"		=> "13px",
			"content_lh"		=> "23px",
			"content_margins"	=> "5px 0px 7px 0px",
		),
	);
	$responsive_vars = add_bg_properties($responsive_vars); //Add custom background properties to responsive vars array

	$responsive_defaults = add_responsive_suffix($responsive_vars);
	$defaults = array_merge($defaults, $responsive_defaults);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */
	$out = $styles = $vc_desktop_class = $vc_landscape_class = $vc_portrait_class = $vc_mobile_class = "";
	$id = uniqid( "cws_image_" );
	$image_alt = get_post_meta($image, '_wp_attachment_image_alt', TRUE);
	$image = !empty($image) ? wp_get_attachment_image_src($image, 'full')[0] : '';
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
			#".$id." .main_image:hover:after,
			#".$id." .main_image:before{
				-webkit-transition-duration: ".$transition."s !important;
				transition-duration: ".$transition."s !important;
				".( $transition > 0.5 ? 'transition-timing-function: ease-in-out !important; -webkit-transition-timing-function: ease-in-out !important;' : '' )."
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
		if( !empty($title_size) ){
			$styles .= "
				#".$id." .image_title{
					font-size: ".esc_attr($title_size).";
				}
			";
		}
		if( !empty($title_lh) ){
			$styles .= "
				#".$id." .image_title{
					line-height: ".esc_attr($title_lh).";
				}
			";
		}
		if( !empty($content_size) ){
			$styles .= "
				#".$id." .image_content{
					font-size: ".esc_attr($content_size).";
				}
			";
		}
		if( !empty($content_lh) ){
			$styles .= "
				#".$id." .image_content{
					line-height: ".esc_attr($content_lh).";
				}
			";
		}
		if( !empty($content_margins) ){
			$styles .= "
				#".$id." .image_content{
					margin: ".esc_attr($content_margins).";
				}
			";
		}
	}
	if( $bg_hover != 'no_hover' ){
		$styles .= "
			#".$id." .main_image:before{
				background-image: url(".$image.");	
			}
		";
	}
	if( $customize_colors ){
		if( !empty($title_color) ){
			$styles .= "
				#".$id." .image_title{
					color: ".esc_attr($title_color).";	
				}
			";
		}
		if( !empty($content_color) ){
			$styles .= "
				#".$id." .image_content,
				#".$id." .image_content a{
					color: ".esc_attr($content_color).";	
				}
			";
		}
		if( !empty($hover_overlay) ){
			$styles .= "
				#".$id." .main_image:hover:after{
					background-color: ".esc_attr($hover_overlay).";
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

			if( !empty($title_color) ){
				$styles .= "
					#".$id." .image_content a:hover{
						color: ".esc_attr($title_color).";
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
		$customize_size_landscape || 
		$customize_align_landscape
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
			if( $customize_align_landscape ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_landscape).";
					}
				";
			}
			if( $customize_size_landscape ){
				if( !empty($title_size_landscape) ){
					$styles .= "
						#".$id." .image_title{
							font-size: ".esc_attr($title_size_landscape).";
						}
					";
				}
				if( !empty($title_lh_landscape) ){
					$styles .= "
						#".$id." .image_title{
							line-height: ".esc_attr($title_lh_landscape).";
						}
					";
				}
				if( !empty($content_size_landscape) ){
					$styles .= "
						#".$id." .image_content{
							font-size: ".esc_attr($content_size_landscape).";
						}
					";
				}
				if( !empty($content_lh_landscape) ){
					$styles .= "
						#".$id." .image_content{
							line-height: ".esc_attr($content_lh_landscape).";
						}
					";
				}
				if( !empty($content_margins_landscape) ){
					$styles .= "
						#".$id." .image_content{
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
		$customize_size_portrait || 
		$customize_align_portrait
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
			if( $customize_align_portrait ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_portrait).";
					}
				";
			}
			if( $customize_size_portrait ){
				if( !empty($title_size_portrait) ){
					$styles .= "
						#".$id." .image_title{
							font-size: ".esc_attr($title_size_portrait).";
						}
					";
				}
				if( !empty($title_lh_portrait) ){
					$styles .= "
						#".$id." .image_title{
							line-height: ".esc_attr($title_lh_portrait).";
						}
					";
				}
				if( !empty($content_size_portrait) ){
					$styles .= "
						#".$id." .image_content{
							font-size: ".esc_attr($content_size_portrait).";
						}
					";
				}
				if( !empty($content_lh_portrait) ){
					$styles .= "
						#".$id." .image_content{
							line-height: ".esc_attr($content_lh_portrait).";
						}
					";
				}
				if( !empty($content_margins_portrait) ){
					$styles .= "
						#".$id." .image_content{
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
		$customize_size_mobile || 
		$customize_align_mobile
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
			if( $customize_align_mobile ){
				$styles .= "
					#".$id."{
						text-align: ".esc_attr($alignment_mobile).";
					}
				";
			}
			if( $customize_size_mobile ){
				if( !empty($title_size_mobile) ){
					$styles .= "
						#".$id." .image_title{
							font-size: ".esc_attr($title_size_mobile).";
						}
					";
				}
				if( !empty($title_lh_mobile) ){
					$styles .= "
						#".$id." .image_title{
							line-height: ".esc_attr($title_lh_mobile).";
						}
					";
				}
				if( !empty($content_size_mobile) ){
					$styles .= "
						#".$id." .image_content{
							font-size: ".esc_attr($content_size_mobile).";
						}
					";
				}
				if( !empty($content_lh_mobile) ){
					$styles .= "
						#".$id." .image_content{
							line-height: ".esc_attr($content_lh_mobile).";
						}
					";
				}
				if( !empty($content_margins_mobile) ){
					$styles .= "
						#".$id." .image_content{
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

	$module_classes = " background_".$bg_hover;

	if( $bg_overlay ){
		$module_classes .= " color_overlay";
	}
	if( !empty($el_class) ){
		$module_classes .= " ".esc_attr($el_class);
	}

	/* -----> Image module output <----- */
	if( !empty($title) || !empty($content) || !empty($url) || !empty($image) ){

		$out .= "<div id='".$id."' class='cws_image_module".$module_classes."'>";

			$start_tag = !empty($url) ? '<a href="'.esc_url($url).'" ' : '<div ';
			$end_tag = !empty($url) ? '</a>' : '</div>';

			$out .= $start_tag.'class="main_image">';
				$out .= '<img src="'.$image.'" alt="'.esc_attr($image_alt).'" />';
			$out .= $end_tag;

			if( !empty($title) ){
				$out .= $start_tag."class='h3 image_title'>".$title.$end_tag;
			}
			if( !empty($content) ){
				$out .= "<div class='image_content'>".$content."</div>";
			}
			if( $add_button && !empty($button_title) && !empty($url) ){
				$out .= "<div class='image_button_wrapper'>";
					$out .= "<a class='button ".$btn_style."' href='".esc_url($url)."'>".esc_html($button_title)."</a>";
				$out .= "</div>";
			}

		$out .= "</div>";
	}

	return $out;
}
add_shortcode( 'cws_sc_image', 'cws_vc_shortcode_sc_image' );

?>