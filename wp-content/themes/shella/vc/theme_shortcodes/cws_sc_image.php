<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = cws_ext_merge_arrs( array(
		array(
			array(
				"type"			=> "css_editor",
				"param_name"	=> "custom_styles",
				"group"			=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"responsive"	=> 'all'
			),
			array(
				"type"				=> "dropdown",
				"heading"			=> esc_html_x( 'Image Hover Effect', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "bg_hover",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"value"				=> array(
					esc_html_x( 'No Hover', 'CWS_VC_Image', 'shella' )		=> 'no_hover',
					esc_html_x( 'Zoom In', 'CWS_VC_Image', 'shella' )		=> 'zoom_in',
					esc_html_x( 'Zoom Out', 'CWS_VC_Image', 'shella' )		=> 'zoom_out',
					esc_html_x( 'Shift up', 'CWS_VC_Image', 'shella' )		=> 'shift_up',
					esc_html_x( 'Shift right', 'CWS_VC_Image', 'shella' )	=> 'shift_right',
					esc_html_x( 'Shift down', 'CWS_VC_Image', 'shella' )	=> 'shift_down',
					esc_html_x( 'Shift left', 'CWS_VC_Image', 'shella' )	=> 'shift_left',
				),
				"std"				=> 'no_hover'
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Animation Durations (sec.)', "CWS_VC_Image", 'shella' ),
				"param_name"		=> "transition",
				"group"				=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "bg_hover",
					"value"		=> array('zoom_in', 'zoom_out', 'shift_up', 'shift_right', 'shift_down', 'shift_left'),
				),
				"value"				=> "0.3"
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "bg_overlay",
				"group"			=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"value"			=> array( esc_html_x( 'Use Background Color as Overlay', 'CWS_VC_Image', 'shella' ) => true ),
				"std"			=> '1'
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
				"heading"		=> esc_html_x( 'Alignment', 'backend', 'shella' ),
				"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
				"param_name"	=> "alignment",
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
				"std"			=> 'center',
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "customize_size",
				"group"			=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"responsive"	=> "all",
				"value"			=> array( esc_html_x( 'Customize Sizes', "CWS_VC_Image", 'shella' ) => true ),
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Title Size', "CWS_VC_Image", 'shella' ),
				"param_name"		=> "title_size",
				"group"				=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "32px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Title Line-Height', "CWS_VC_Image", 'shella' ),
				"param_name"		=> "title_lh",
				"group"				=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "35px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Content Size', "CWS_VC_Image", 'shella' ),
				"param_name"		=> "content_size",
				"group"				=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "13px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Content Line-Height', "CWS_VC_Image", 'shella' ),
				"param_name"		=> "content_lh",
				"group"				=> esc_html_x( "Styling", "CWS_VC_Image", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "23px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Content Margins', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "content_margins",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"responsive"		=> 'all',
				"description"		=> esc_html_x( '1, 2( top/bottom, left/right ) or 4, space separated, values with units', 'CWS_VC_Image', 'shella' ),
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "5px 0px 7px 0px",
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "customize_colors",
				"group"			=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"value"			=> array( esc_html_x( 'Customize Colors', 'CWS_VC_Image', 'shella' ) => true ),
				"std"			=> '1'
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Title Color', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "title_color",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Content Color', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "content_color",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> SECONDARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Hover Overlay', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "hover_overlay",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> "",
			),
			array(
				"type"			=> "dropdown",
				"heading"		=> esc_html_x( 'Button Style', 'CWS_VC_Image', 'shella' ),
				"param_name"	=> "btn_style",
				"group"			=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"value"			=> array(
					esc_html_x( 'Default', 'CWS_VC_Image', 'shella' )		=> 'default',
					esc_html_x( 'Reversed', 'CWS_VC_Image', 'shella' )		=> 'reversed',
					esc_html_x( 'Custom', 'CWS_VC_Image', 'shella' )		=> 'custom',
				),
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"std"			=> 'reversed'
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Color', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_color",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Background', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_background",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> "#fff"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Border', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_border",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Color', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_hover_color",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> "#fff"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Background', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_hover_background",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Border', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "btn_hover_border",
				"group"				=> esc_html_x( "Styling", 'CWS_VC_Image', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
		)
	));

	/* -----> RESPONSIVE STYLING TABS PROPERTIES <----- */
	$styles_landscape = $styles_portrait = $styles_mobile = $styles;

	$styles_landscape = cws_responsive_styles($styles_landscape, 'landscape', cws_landscape_group_name());
	$styles_portrait = cws_responsive_styles($styles_portrait, 'portrait', cws_tablet_group_name());
	$styles_mobile = cws_responsive_styles($styles_mobile, 'mobile', cws_mobile_group_name());

	$params = cws_ext_merge_arrs( array(
		/* -----> GENERAL TAB <----- */
		array(
			array(
				"type"				=> "attach_image",
				"heading"			=> esc_html_x( 'Image', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "image",
			),
			array(
				"type"				=> "textarea",
				"admin_label"		=> true,
				"heading"			=> esc_html_x( 'Title', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "title",
				"value"				=> "",
			),
			array(
				"type"				=> "textarea_html",
				"heading"			=> esc_html_x( 'Content', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "content",
				"value"				=> ""
			),
			array(
				"type"				=> "checkbox",
				"param_name"		=> "add_button",
				"edit_field_class" 	=> "vc_col-xs-4",
				"value"				=> array( esc_html_x( 'Add Button', 'CWS_VC_Image', 'shella' ) => true ),
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Button Title', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "button_title",
				"dependency"		=> array(
					"element"	=> "add_button",
					"not_empty"	=> true
				),
				"value"				=> "Click Me!"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Url', 'CWS_VC_Image', 'shella' ),
				"param_name"		=> "url",
				"value"				=> "#"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'CWS_VC_Image', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'CWS_VC_Image', 'shella' ),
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
		"name"				=> esc_html_x( 'CWS Image', 'CWS_VC_Image', 'shella' ),
		"base"				=> "cws_sc_image",
		"category"			=> "By CWS",
		"icon" 				=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Image extends WPBakeryShortCode {
	    }
	}
?>