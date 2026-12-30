<?php

function cws_vc_shortcode_sc_text ( $atts = array(), $content = "" ){
	$defaults = array(
		/* -----> GENERAL TAB <----- */
		'subtitle'					=> 'Enter subtitle here',
		'title'						=> 'Enter title here',
		'title_tag'					=> 'h3',
		'el_class'					=> '',
		/* -----> STYLING TAB <----- */
		'customize_colors'			=> true,
		'custom_title_color'		=> PRIMARY_COLOR,
		'custom_subtitle_color'		=> PRIMARY_COLOR,
		'custom_font_color'			=> SECONDARY_COLOR,
		'custom_font_color_hover'	=> PRIMARY_COLOR,
 	);
 	$responsive_vars = array(
 		/* -----> RESPONSIVE TABS <----- */
 		'all' => array(
 			'custom_styles'		=> '',
 			'customize_align'	=> false,
 			'module_alignment'	=> 'left',
 			'customize_size' 	=> false,
			'subtitle_size'		=> '15px',
			'subtitle_lh'		=> '21px',
			'title_size'		=> '44px',
			'title_lh'			=> '48px',
			'title_margins'		=> '35px 0px 35px 0px',
			'content_size'		=> '13px',
			'content_lh'		=> '17px',
 		),
	);

	$responsive_defaults = add_responsive_suffix($responsive_vars);
	$defaults = array_merge($defaults, $responsive_defaults);

	$proc_atts = shortcode_atts( $defaults, $atts );
	extract( $proc_atts );

	/* -----> Variables declaration <----- */
	$out = $styles = $vc_desktop_class = $vc_landscape_class = $vc_portrait_class = $vc_mobile_class = "";
	$id = uniqid( "cws_textmodule_" );
	$title = wp_kses( $title, array(
		"b"			=> array(),
		"strong"	=> array(),
		"mark"		=> array(),
		"br"		=> array()
	));
	if(!empty($content )){
		$content = apply_filters( "the_content", $content );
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
			.".$id."{
				".$vc_desktop_styles.";
			}
		";
	}
	if( $customize_align ){
		$styles .= "
			.".$id."{
				text-align: ".$module_alignment.";
			}
		";
	}
	if( $customize_colors ){
		if( !empty($custom_title_color) ){
			$styles .= "
				.".$id." .cws_textmodule_title{
					color: ".esc_attr($custom_title_color).";
				}
			";
		}
		if( !empty($custom_subtitle_color) ){
			$styles .= "
				.".$id." .cws_textmodule_subtitle{
					color: ".esc_attr($custom_subtitle_color).";
				}
			";
		}
		if( !empty($custom_font_color) ){
			$styles .= "
				.".$id."{
					color: ".esc_attr($custom_font_color).";
				}
			";
		}
		if( !empty($custom_font_color_hover) ){
			$styles .= "
				.".$id." a:hover{
					color: ".esc_attr($custom_font_color_hover).";
				}
			";
		}
	}
	if( $customize_size ){
		if( !empty($subtitle_size) ){
			$styles .= "
				.".$id." .cws_textmodule_subtitle{
					font-size: ".esc_attr($subtitle_size).";
				}
			";
		}
		if( !empty($subtitle_lh) ){
			$styles .= "
				.".$id." .cws_textmodule_subtitle{
					line-height: ".esc_attr($subtitle_lh).";
				}
			";
		}
		if( !empty($title_size) ){
			$styles .= "
				.".$id." .cws_textmodule_title{
					font-size: ".esc_attr($title_size).";
				}
			";
		}
		if( !empty($title_lh) ){
			$styles .= "
				.".$id." .cws_textmodule_title{
					line-height: ".esc_attr($title_lh).";
				}
			";
		}
		if( !empty($title_margins) ){
			$styles .= "
				.".$id." .cws_textmodule_title{
					margin: ".esc_attr($title_margins).";
				}
			";
		}
		if( !empty($content_size) ){
			$styles .= "
				.".$id." .cws_textmodule_content_wrapper{
					font-size: ".esc_attr($content_size).";
				}
			";
		}
		if( !empty($content_lh) ){
			$styles .= "
				.".$id." .cws_textmodule_content_wrapper{
					line-height: ".esc_attr($content_lh).";
				}
			";
		}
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
			if( $customize_align_landscape ){
				$styles .= "
					.".$id."{
						text-align: ".$module_alignment_landscape.";
					}
				";
			}
			if( $customize_size_landscape ){
				if( !empty($title_size_landscape) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							font-size: ".(int)esc_attr($title_size_landscape)."px;
						}
					";
				}
				if( !empty($subtitle_size_landscape) ){
					$styles .= "
						.".$id." .cws_textmodule_subtitle{
							font-size: ".(int)esc_attr($subtitle_size_landscape)."px;
						}
					";
				}
				if( !empty($title_margins_landscape) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							margin: ".esc_attr($title_margins_landscape).";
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
			if( $customize_align_portrait ){
				$styles .= "
					.".$id."{
						text-align: ".$module_alignment_portrait.";
					}
				";
			}
			if( $customize_size_portrait ){
				if( !empty($title_size_portrait) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							font-size: ".(int)esc_attr($title_size_portrait)."px;
						}
					";
				}
				if( !empty($subtitle_size_portrait) ){
					$styles .= "
						.".$id." .cws_textmodule_subtitle{
							font-size: ".(int)esc_attr($subtitle_size_portrait)."px;
						}
					";
				}
				if( !empty($title_margins_portrait) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							margin: ".esc_attr($title_margins_portrait).";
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
			if( $customize_align_mobile ){
				$styles .= "
					.".$id."{
						text-align: ".$module_alignment_mobile.";
					}
				";
			}
			if( $customize_size_mobile ){
				if( !empty($title_size_mobile) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							font-size: ".(int)esc_attr($title_size_mobile)."px;
						}
					";
				}
				if( !empty($subtitle_size_mobile) ){
					$styles .= "
						.".$id." .cws_textmodule_subtitle{
							font-size: ".(int)esc_attr($subtitle_size_mobile)."px;
						}
					";
				}
				if( !empty($title_margins_mobile) ){
					$styles .= "
						.".$id." .cws_textmodule_title{
							margin: ".esc_attr($title_margins_mobile).";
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
	

	/* -----> Text module output <----- */
	if ( !empty($title) || !empty($subtitle) || !empty($content) ){
		$out .= "<div class='".$id." cws_textmodule". ( !empty($el_class) ? " $el_class" : "" ) ."'>"; //ID in class, coz slick-slider rewrite ID.

			if( !empty($subtitle) ){
				$out .= "<p class='h5 cws_textmodule_subtitle'>". esc_html( $subtitle ) ."</p>";
			}
			if( !empty($title) ){
				$out .= "<".$title_tag." class='cws_textmodule_title'>". $title . "</".$title_tag.">";
			}
			if( !empty($content) ){
				$out .= "<div class='cws_textmodule_content_wrapper'>";
					$out .= $content;
				$out .= "</div>";
			}

		$out .= "</div>";
	}

	return $out;
}
add_shortcode( 'cws_sc_text', 'cws_vc_shortcode_sc_text' );

?>