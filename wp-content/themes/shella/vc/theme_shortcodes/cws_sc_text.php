<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"	=> 'all',
		),
		array(
			"type"			=> "checkbox",
			"param_name"	=> "customize_align",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"	=> "all",
			"value"			=> array( esc_html_x( 'Customize Alignment', 'backend', 'shella' ) => true ),
		),
		array(
			"type"			=> "dropdown",
			"heading"		=> esc_html_x( 'Text Alignment', 'backend', 'shella' ),
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"param_name"	=> "module_alignment",
			"responsive"	=> "all",
			"dependency"		=> array(
				"element"	=> "customize_align",
				"not_empty"	=> true
			),
			"value"			=> array(
				esc_html_x( "Left", 'backend', 'shella' ) => 'left',
				esc_html_x( "Center", 'backend', 'shella' ) => 'center',
				esc_html_x( "Right", 'backend', 'shella' ) => 'right',
			),
		),
		array(
			"type"			=> "checkbox",
			"param_name"	=> "customize_size",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"	=> 'all',
			"value"			=> array( esc_html_x( 'Customize Sizes', 'backend', 'shella' ) => true ),		
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Subtitle Size', 'backend', 'shella' ),
			"param_name"		=> "subtitle_size",
			"edit_field_class" 	=> "vc_col-xs-6",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "15px",
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Subtitle Line-Height', 'backend', 'shella' ),
			"param_name"		=> "subtitle_lh",
			"edit_field_class" 	=> "vc_col-xs-6",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "21px",
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Title Size', 'backend', 'shella' ),
			"param_name"		=> "title_size",
			"edit_field_class" 	=> "vc_col-xs-4",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "44px",
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Title Line-Height', 'backend', 'shella' ),
			"param_name"		=> "title_lh",
			"edit_field_class" 	=> "vc_col-xs-4",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "48px",
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Title Margins', 'backend', 'shella' ),
			"param_name"		=> "title_margins",
			"edit_field_class" 	=> "vc_col-xs-4",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"description"		=> esc_html_x( '1, 2( top/bottom, left/right ) or 4, space separated, values with units', 'backend', 'shella' ),
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "35px 0px 35px 0px",
		),	
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Content Size', 'backend', 'shella' ),
			"param_name"		=> "content_size",
			"edit_field_class" 	=> "vc_col-xs-6",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "13px",
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Content Line-Height', 'backend', 'shella' ),
			"param_name"		=> "content_lh",
			"edit_field_class" 	=> "vc_col-xs-6",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "17px",
		),
		array(
			"type"			=> "checkbox",
			"param_name"	=> "customize_colors",
			"std"			=> "1",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"value"			=> array( esc_html_x( 'Customize Colors', 'backend', 'shella' ) => true ),
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Subtitle Color', 'backend', 'shella' ),
			"param_name"		=> "custom_subtitle_color",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "customize_colors",
				"not_empty"	=> true
			),
			"value"				=> PRIMARY_COLOR,
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Title Color', 'backend', 'shella' ),
			"param_name"		=> "custom_title_color",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "customize_colors",
				"not_empty"	=> true
			),
			"value"				=> PRIMARY_COLOR,
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Font Color', 'backend', 'shella' ),
			"param_name"		=> "custom_font_color",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "customize_colors",
				"not_empty"	=> true
			),
			"value"				=> SECONDARY_COLOR,
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Font Color Hover', 'backend', 'shella' ),
			"param_name"		=> "custom_font_color_hover",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"dependency"		=> array(
				"element"	=> "customize_colors",
				"not_empty"	=> true
			),
			"value"				=> SECONDARY_COLOR,
		),
	);

	/* -----> RESPONSIVE STYLING TABS PROPERTIES <----- */
	$styles_landscape = $styles_portrait = $styles_mobile = $styles;

	$styles_landscape = cws_responsive_styles($styles_landscape, 'landscape', cws_landscape_group_name());
	$styles_portrait = cws_responsive_styles($styles_portrait, 'portrait', cws_tablet_group_name());
	$styles_mobile = cws_responsive_styles($styles_mobile, 'mobile', cws_mobile_group_name());

	$params = cws_ext_merge_arrs( array(
		/* -----> GENERAL TAB <----- */
		array(
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Subtitle', 'backend', 'shella' ),
				"param_name"		=> "subtitle",
				"value"				=> "Enter subtitle here",
				"admin_label"		=> true,
			),
			array(
				"type"				=> "textarea",
				"heading"			=> esc_html_x( 'Title', 'backend', 'shella' ),
				"param_name"		=> "title",
				"value"				=> "Enter title here",
				"edit_field_class" 	=> "vc_col-xs-6",
				"admin_label"		=> true,
			),
			array(
				"type"				=> "dropdown",
				"heading"			=> esc_html_x( 'Title HTML Tag', 'backend', 'shella' ),
				"param_name"		=> "title_tag",
				"edit_field_class" 	=> "vc_col-xs-6",
				"value"				=> array(
					esc_html_x( "Default - (H3)", 'backend', 'shella' ) 	=> 'h3',
					esc_html_x( "H1", 'backend', 'shella' ) 				=> 'h1',
					esc_html_x( "H2", 'backend', 'shella' ) 				=> 'h2',
					esc_html_x( "H3", 'backend', 'shella' ) 				=> 'h3',
					esc_html_x( "H4", 'backend', 'shella' ) 				=> 'h4',
					esc_html_x( "H5", 'backend', 'shella' ) 				=> 'h5',
					esc_html_x( "H6", 'backend', 'shella' ) 				=> 'h6',
				),
			),
			array(
				"type"			=> "textarea_html",
				"heading"		=> esc_html_x( 'Text', 'backend', 'shella' ),
				"param_name"	=> "content",
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'backend', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'backend', 'shella' ),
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
		"name"				=> esc_html_x( 'CWS Text', 'backend', 'shella' ),
		"base"				=> "cws_sc_text",
		'category'			=> "By CWS",
		"icon"     			=> "cws_icon",		
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Text extends WPBakeryShortCode {
	    }
	}
?>