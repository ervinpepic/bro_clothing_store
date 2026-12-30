<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"responsive"	=> 'all'
		),
		array(
			"type"			=> "checkbox",
			"param_name"	=> "customize_align",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"responsive"	=> "all",
			"value"			=> array( esc_html_x( 'Customize Alignment', 'CWS_VC_Button', 'shella' ) => true ),
		),
		array(
			"type"			=> "dropdown",
			"heading"		=> esc_html_x( 'Aligning', 'CWS_VC_Button', 'shella' ),
			"param_name"	=> "aligning",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"responsive"	=> "all",
			"dependency"		=> array(
				"element"	=> "customize_align",
				"not_empty"	=> true
			),
			"value"			=> array(
				esc_html_x( 'Left', 'CWS_VC_Button', 'shella' )		=> 'left',
				esc_html_x( 'Center', 'CWS_VC_Button', 'shella' )	=> 'center',
				esc_html_x( 'Right', 'CWS_VC_Button', 'shella' )	=> 'right',
			)
		),
		array(
			"type"			=> "dropdown",
			"heading"		=> esc_html_x( 'Button Style', 'CWS_VC_Button', 'shella' ),
			"param_name"	=> "btn_style",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"value"			=> array(
				esc_html_x( 'Default', 'CWS_VC_Button', 'shella' )		=> 'default',
				esc_html_x( 'Reversed', 'CWS_VC_Button', 'shella' )		=> 'reversed',
				esc_html_x( 'Custom', 'CWS_VC_Button', 'shella' )		=> 'custom',
			),
			"std"			=> 'default'
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Title Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_font_color",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> PRIMARY_COLOR
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Title Hover Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_font_color_hover",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"value"				=> '#fff'
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Background Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_background_color",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"value"				=> '#fff'
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Background Hover Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_background_color_hover",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"value"				=> PRIMARY_COLOR
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Border Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_border_color",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"value"				=> PRIMARY_COLOR
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Border Hover Color', 'CWS_VC_Button', 'shella' ),
			"param_name"		=> "btn_border_color_hover",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Button', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "btn_style",
				"value"		=> "custom"
			),
			"value"				=> PRIMARY_COLOR
		),
	);

	/* -----> RESPONSIVE STYLING TABS PROPERTIES <----- */
	$styles_landscape = $styles_portrait = $styles_mobile = $styles;

	$styles_landscape =  cws_responsive_styles($styles_landscape, 'landscape', cws_landscape_group_name());
	$styles_portrait =  cws_responsive_styles($styles_portrait, 'portrait', cws_tablet_group_name());
	$styles_mobile =  cws_responsive_styles($styles_mobile, 'mobile', cws_mobile_group_name());

	$params = cws_ext_merge_arrs( array(
		/* -----> GENERAL TAB <----- */
		array(
			array(
				"type"				=> "textfield",
				"admin_label"		=> true,
				"heading"			=> esc_html_x( 'Title', 'CWS_VC_Button', 'shella' ),
				"param_name"		=> "title",
				"value"				=> "Click Me!"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Link', 'CWS_VC_Button', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"param_name"		=> "url",
			),
			array(
				"type"				=> "checkbox",
				"param_name"		=> "new_tab",
				"value"				=> array( esc_html_x( 'Open in New Tab', 'CWS_VC_Button', 'shella' ) => true ),
				"std"				=> "1"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'CWS_VC_Button', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'CWS_VC_Button', 'shella' ),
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
	vc_map( array(
		"name"				=> esc_html_x( 'CWS Button', 'CWS_VC_Button', 'shella' ),
		"base"				=> "cws_sc_button",
		'category'			=> "By CWS",
		"icon"     			=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Button extends WPBakeryShortCode {
	    }
	}
?>