<?php
	/* -----> ICONS PROPERTIES <----- */
	$icons = cws_ext_icon_vc_sc_config_params();

	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Icon', 'shella' ),
			"responsive"	=> 'all'
		)
	);

	/* -----> RESPONSIVE STYLING TABS PROPERTIES <----- */
	$styles_landscape = $styles_portrait = $styles_mobile = $styles;

	$styles_landscape = cws_responsive_styles($styles_landscape, 'landscape', cws_landscape_group_name());
	$styles_portrait = cws_responsive_styles($styles_portrait, 'portrait', cws_tablet_group_name());
	$styles_mobile = cws_responsive_styles($styles_mobile, 'mobile', cws_mobile_group_name());

	$params = cws_ext_merge_arrs( array(
		/* -----> GENERAL TAB <----- */
		$icons,
		array(
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Font Size', 'CWS_VC_Icon', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"param_name"		=> "fsize",
				"value"				=> "20px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Link', 'CWS_VC_Icon','shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"param_name"		=> "url",
				"value"				=> "#"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Color', 'CWS_VC_Icon','shella' ),
				"param_name"		=> "color",
				"edit_field_class" 	=> "vc_col-xs-4",
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'CWS_VC_Icon', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'CWS_VC_Icon', 'shella' ),
				"param_name"		=> "el_class",
				"value"				=> ""
			),
		),
		/* -----> STYLING TAB <----- */
		$styles,
		/* -----> TABLET LANDSCAPE TAB <----- */
		$styles_landscape,
		/* -----> TABLET PORTRAIT TAB <----- */
		$styles_portrait,
		/* -----> MOBILE TAB <----- */
		$styles_mobile
	));

	/* -----> MODULE DACLARATION <----- */
	vc_map( array(
		"name"				=> esc_html_x( 'CWS Icon', 'CWS_VC_Icon', 'shella' ),
		"base"				=> "cws_sc_icon",
		"category"			=> "By CWS",
		"icon" 				=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Icon extends WPBakeryShortCode {
	    }
	}
?>