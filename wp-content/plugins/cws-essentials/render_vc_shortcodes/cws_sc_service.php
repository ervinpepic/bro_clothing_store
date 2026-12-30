<?php
function cws_vc_shortcode_sc_service ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		"style"							=> "default",
		"title"							=> "",
		"title_tag"						=> "h5",
		"el_class"						=> "",
		/* -----> STYLING TAB <----- */
		"customize_colors"				=> true,
		"icon_color"					=> PRIMARY_COLOR,
		"title_color"					=> PRIMARY_COLOR,
		"text_color"					=> SECONDARY_COLOR,
		"text_color_hover"				=> PRIMARY_COLOR,
	);

	$responsive_vars = array(
		"all" => array(
			"custom_styles"		=> "",
			"customize_align"	=> false,
			"module_alignment"	=> "flex-start",
			"customize_size"	=> false,
			"icon_size"			=> "20px",
			"title_size"		=> "15px",
			"title_lh"			=> "21px",
			"text_size"			=> "15px",
			"text_lh"			=> "23px",
		),
	);

	$responsive_defaults = add_responsive_suffix($responsive_vars);
	$defaults = array_merge($defaults, $responsive_defaults);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */
	$out = $styles = $vc_desktop_class = $vc_landscape_class = $vc_portrait_class = $vc_mobile_class = "";
	$icon = esc_attr(cws_ext_vc_sc_get_icon($atts));
	if(!empty($content )){
		$content = apply_filters( "the_content", $content );
	}
	$id = uniqid( "cws_service_" );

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
				".$vc_desktop_styles."
			}
		";
	}
	if( $customize_align ){
		$styles .= "
			#".$id."{
				-webkit-justify-content: ".$module_alignment.";
				-moz-justify-content: ".$module_alignment.";
				-ms-justify-content: ".$module_alignment.";
				justify-content: ".$module_alignment.";
			}
		";
	}
	if( $customize_size ){
		if( !empty($icon_size) ){
			$styles .= "
				#".$id." .service_header i,
				#".$id." .service_header i:before{
					font-size: ".(int)esc_attr($icon_size)."px;
				}
			";
		}
		if( !empty($title_size) ){
			$styles .= "
				#".$id." .service_header .service_title{
					font-size: ".(int)esc_attr($title_size)."px;
				}
			";
		}
		if( !empty($title_lh) ){
			$styles .= "
				#".$id." .service_header .service_title{
					line-height: ".(int)esc_attr($title_lh)."px;
				}
			";
		}
		if( !empty($text_size) ){
			$styles .= "
				#".$id." .content_wrapper{
					font-size: ".(int)esc_attr($text_size)."px;
				}
			";
		}
		if( !empty($text_lh) ){
			$styles .= "
				#".$id." .content_wrapper{
					line-height: ".(int)esc_attr($text_lh)."px;
				}
			";
		}
	}
	if( $customize_colors ){
		if( !empty($icon_color) ){
			$styles .= "
				#".$id." .service_header i{
					color: ".esc_attr($icon_color).";
				}
			";
		}
		if( !empty($title_color) ){
			$styles .= "
				#".$id." .service_header .service_title{
					color: ".esc_attr($title_color).";
				}
			";
		}
		if( !empty($text_color) ){
			$styles .= "
				#".$id." .content_wrapper{
					color: ".esc_attr($text_color).";
				}
			";
		}
		if( !empty($text_color_hover) ){
			$styles .= "
				#".$id." .content_wrapper a:hover{
					color: ".esc_attr($text_color_hover).";
				}
			";
		}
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
				screen and (max-width: 1199px), /*Check, is device a tablet*/
				screen and (max-width: 1366px) and (any-hover: none) /*Enable this styles for iPad Pro 1024-1366*/
			{
		";

			if( !empty($vc_landscape_styles) ){
				$styles .= "
					#".$id."{
						".$vc_landscape_styles."
					}
				";
			}
			if( $customize_align_landscape ){
				$styles .= "
					#".$id."{
						-webkit-justify-content: ".$module_alignment_landscape.";
						-moz-justify-content: ".$module_alignment_landscape.";
						-ms-justify-content: ".$module_alignment_landscape.";
						justify-content: ".$module_alignment_landscape.";
					}
				";
			}
			if( $customize_size_landscape ){
				if( !empty($icon_size_landscape) ){
					$styles .= "
						#".$id." .service_header i,
						#".$id." .service_header i:before{
							font-size: ".(int)esc_attr($icon_size_landscape)."px;
						}
					";
				}
				if( !empty($title_size_landscape) ){
					$styles .= "
						#".$id." .service_header .service_title{
							font-size: ".(int)esc_attr($title_size_landscape)."px;
						}
					";
				}
				if( !empty($title_lh_landscape) ){
					$styles .= "
						#".$id." .service_header .service_title{
							line-height: ".(int)esc_attr($title_lh_landscape)."px;
						}
					";
				}
				if( !empty($text_size_landscape) ){
					$styles .= "
						#".$id." .content_wrapper{
							font-size: ".(int)esc_attr($text_size_landscape)."px;
						}
					";
				}
				if( !empty($text_lh_landscape) ){
					$styles .= "
						#".$id." .content_wrapper{
							line-height: ".(int)esc_attr($text_lh_landscape)."px;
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
						".$vc_portrait_styles."
					}
				";
			}
			if( $customize_align_portrait ){
				$styles .= "
					#".$id."{
						-webkit-justify-content: ".$module_alignment_portrait.";
						-moz-justify-content: ".$module_alignment_portrait.";
						-ms-justify-content: ".$module_alignment_portrait.";
						justify-content: ".$module_alignment_portrait.";
					}
				";
			}
			if( $customize_size_portrait ){
				if( !empty($icon_size_portrait) ){
					$styles .= "
						#".$id." .service_header i,
						#".$id." .service_header i:before{
							font-size: ".(int)esc_attr($icon_size_portrait)."px;
						}
					";
				}
				if( !empty($title_size_portrait) ){
					$styles .= "
						#".$id." .service_header .service_title{
							font-size: ".(int)esc_attr($title_size_portrait)."px;
						}
					";
				}
				if( !empty($title_lh_portrait) ){
					$styles .= "
						#".$id." .service_header .service_title{
							line-height: ".(int)esc_attr($title_lh_portrait)."px;
						}
					";
				}
				if( !empty($text_size_portrait) ){
					$styles .= "
						#".$id." .content_wrapper{
							font-size: ".(int)esc_attr($text_size_portrait)."px;
						}
					";
				}
				if( !empty($text_lh_portrait) ){
					$styles .= "
						#".$id." .content_wrapper{
							line-height: ".(int)esc_attr($text_lh_portrait)."px;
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
						".$vc_mobile_styles."
					}
				";
			}
			if( $customize_align_mobile ){
				$styles .= "
					#".$id."{
						-webkit-justify-content: ".$module_alignment_mobile.";
						-moz-justify-content: ".$module_alignment_mobile.";
						-ms-justify-content: ".$module_alignment_mobile.";
						justify-content: ".$module_alignment_mobile.";
					}
				";
			}
			if( $customize_size_mobile ){
				if( !empty($icon_size_mobile) ){
					$styles .= "
						#".$id." .service_header i,
						#".$id." .service_header i:before{
							font-size: ".(int)esc_attr($icon_size_mobile)."px;
						}
					";
				}
				if( !empty($title_size_mobile) ){
					$styles .= "
						#".$id." .service_header .service_title{
							font-size: ".(int)esc_attr($title_size_mobile)."px;
						}
					";
				}
				if( !empty($title_lh_mobile) ){
					$styles .= "
						#".$id." .service_header .service_title{
							line-height: ".(int)esc_attr($title_lh_mobile)."px;
						}
					";
				}
				if( !empty($text_size_mobile) ){
					$styles .= "
						#".$id." .content_wrapper{
							font-size: ".(int)esc_attr($text_size_mobile)."px;
						}
					";
				}
				if( !empty($text_lh_mobile) ){
					$styles .= "
						#".$id." .content_wrapper{
							line-height: ".(int)esc_attr($text_lh_mobile)."px;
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

	/* -----> Filter Products module output <----- */
	$out .= "<div id='".$id."' class='cws_service_module style_".esc_attr($style)." ".esc_attr($el_class)."'>";

		if( !empty($title) || !empty($icon) ){
			$out .= "<div class='service_header'>";
				if( !empty($icon) ){
					$out .= '<i class="'.esc_attr($icon).'"></i>';
				}
				if( !empty($title) ){
					$out .= '<'.$title_tag.' class="service_title">'.esc_html($title).'</'.$title_tag.'>';
				}
			$out .= "</div>";
		}
		if( !empty($content) ){
			$out .= "<div class='content_wrapper'>";
				$out .= $content;
			$out .= "</div>";
		}

	$out .= "</div>";

	return $out;
}
add_shortcode( 'cws_sc_service', 'cws_vc_shortcode_sc_service' );

?>