<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$background_properties = cws_module_background_props();

	$styles = cws_ext_merge_arrs( array(
		array(
			array(
				"type"			=> "css_editor",
				"param_name"	=> "custom_styles",
				"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
				"responsive"	=> 'all'
			)
		),
		$background_properties,
		array(
			array(
				"type"				=> "dropdown",
				"heading"			=> esc_html_x( 'Background Hover Effect', 'backend', 'shella' ),
				"param_name"		=> "bg_hover",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"value"				=> array(
					esc_html_x( 'No Hover', 'backend', 'shella' )		=> 'no_hover',
					esc_html_x( 'Zoom In', 'backend', 'shella' )		=> 'zoom_in',
					esc_html_x( 'Zoom Out', 'backend', 'shella' )		=> 'zoom_out',
					esc_html_x( 'Shift right', 'backend', 'shella' )	=> 'shift_right',
					esc_html_x( 'Shift left', 'backend', 'shella' )	=> 'shift_left',
				),
				"description"		=> esc_html_x( "Background Size & Background Position will be ignored with any property except 'No Hover'", "backend", 'shella'),
				"std"				=> 'no_hover'
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Animation Durations (sec.)', "backend", 'shella' ),
				"param_name"		=> "transition",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "bg_hover",
					"value"		=> array('zoom_in', 'zoom_out', 'shift_right', 'shift_left'),
				),
				"value"				=> "0.3"
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "bg_overlay",
				"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
				"value"			=> array( esc_html_x( 'Use Background Color as Overlay', 'backend', 'shella' ) => true ),
				"std"			=> '1'
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "customize_size",
				"group"			=> esc_html_x( "Styling", "backend", 'shella' ),
				"responsive"	=> "all",
				"value"			=> array( esc_html_x( 'Customize Sizes', "backend", 'shella' ) => true ),
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Subtitle Size', "backend", 'shella' ),
				"param_name"		=> "subtitle_size",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "15px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Subtitle Line-Height', "backend", 'shella' ),
				"param_name"		=> "subtitle_lh",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"responsive"		=> "all",
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "21px"
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Title Size', "backend", 'shella' ),
				"param_name"		=> "title_size",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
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
				"heading"			=> esc_html_x( 'Title Line-Height', "backend", 'shella' ),
				"param_name"		=> "title_lh",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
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
				"heading"			=> esc_html_x( 'Content Size', "backend", 'shella' ),
				"param_name"		=> "content_size",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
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
				"heading"			=> esc_html_x( 'Content Line-Height', "backend", 'shella' ),
				"param_name"		=> "content_lh",
				"group"				=> esc_html_x( "Styling", "backend", 'shella' ),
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
				"heading"			=> esc_html_x( 'Content Margins', 'backend', 'shella' ),
				"param_name"		=> "content_margins",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"responsive"		=> 'all',
				"description"		=> esc_html_x( '1, 2( top/bottom, left/right ) or 4, space separated, values with units', 'backend', 'shella' ),
				"dependency"		=> array(
					"element"	=> "customize_size",
					"not_empty"	=> true
				),
				"value"				=> "5px 0px 0px 0px",
			),
			array(
				"type"			=> "checkbox",
				"param_name"	=> "customize_colors",
				"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
				"value"			=> array( esc_html_x( 'Customize Colors', 'backend', 'shella' ) => true ),
				"std"			=> '1'
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Titles Color', 'backend', 'shella' ),
				"param_name"		=> "titles_color",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Content Color', 'backend', 'shella' ),
				"param_name"		=> "content_color",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> SECONDARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Hover Overlay', 'backend', 'shella' ),
				"param_name"		=> "hover_overlay",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"description"		=> esc_html_x( "Shown within 'Style One' banner only", "backend", 'shella'),
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> "rgba(255,255,255, .6)"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Information Background', 'backend', 'shella' ),
				"param_name"		=> "info_background",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"description"		=> esc_html_x( "Shown within 'Style One / Style Three' banners only", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"value"				=> "rgba(255,255,255, .9)"
			),
			array(
				"type"			=> "dropdown",
				"heading"		=> esc_html_x( 'Button Style', 'backend', 'shella' ),
				"param_name"	=> "btn_style",
				"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
				"value"			=> array(
					esc_html_x( 'Default', 'backend', 'shella' )		=> 'default',
					esc_html_x( 'Reversed', 'backend', 'shella' )		=> 'reversed',
					esc_html_x( 'Custom', 'backend', 'shella' )		=> 'custom',
				),
				"dependency"		=> array(
					"element"	=> "customize_colors",
					"not_empty"	=> true
				),
				"std"			=> 'reversed'
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Color', 'backend', 'shella' ),
				"param_name"		=> "btn_color",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Background', 'backend', 'shella' ),
				"param_name"		=> "btn_background",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> "#fff"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Border', 'backend', 'shella' ),
				"param_name"		=> "btn_border",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Color', 'backend', 'shella' ),
				"param_name"		=> "btn_hover_color",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> "#fff"
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Background', 'backend', 'shella' ),
				"param_name"		=> "btn_hover_background",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
				"edit_field_class" 	=> "vc_col-xs-4",
				"dependency"		=> array(
					"element"	=> "btn_style",
					"value"		=> "custom"
				),
				"value"				=> PRIMARY_COLOR
			),
			array(
				"type"				=> "colorpicker",
				"heading"			=> esc_html_x( 'Button Hover Border', 'backend', 'shella' ),
				"param_name"		=> "btn_hover_border",
				"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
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
				"type"			=> "dropdown",
				"heading"		=> esc_html_x( 'Style', 'backend', 'shella' ),
				"param_name"	=> "style",
				"value"			=> array(
					esc_html_x( 'One', 'backend', 'shella' )		=> '1',
					esc_html_x( 'Two', 'backend', 'shella' )		=> '2',
					esc_html_x( 'Three', 'backend', 'shella' )	=> '3',
				),
				"std"			=> '1'
			),
			array(
				"type"				=> "textfield",
				"admin_label"		=> true,
				"heading"			=> esc_html_x( 'Subitle', 'backend', 'shella' ),
				"param_name"		=> "subtitle",
				"value"				=> ""
			),
			array(
				"type"				=> "textarea",
				"admin_label"		=> true,
				"heading"			=> esc_html_x( 'Title', 'backend', 'shella' ),
				"param_name"		=> "title",
				"value"				=> "",
				"dependency"		=> array(
					"element"	=> "style",
					"value"		=> "2"
				),
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Banner Url', 'backend', 'shella' ),
				"param_name"		=> "banner_url",
				"value"				=> "#"
			),
			array(
				"type"				=> "textarea_html",
				"heading"			=> esc_html_x( 'Content', 'backend', 'shella' ),
				"param_name"		=> "content",
				"value"				=> ""
			),
			array(
				"type"				=> "checkbox",
				"param_name"		=> "new_tab",
				"edit_field_class" 	=> "vc_col-xs-4",
				"value"				=> array( esc_html_x( 'Open Link in New Tab', 'backend', 'shella' ) => true ),
				"std"				=> '1'
			),
			array(
				"type"				=> "checkbox",
				"param_name"		=> "add_button",
				"edit_field_class" 	=> "vc_col-xs-4",
				"value"				=> array( esc_html_x( 'Add Button', 'backend', 'shella' ) => true ),
				"dependency"		=> array(
					"element"	=> "style",
					"value"		=> "2"
				),
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Button Title', 'backend', 'shella' ),
				"param_name"		=> "button_title",
				"edit_field_class" 	=> "vc_col-xs-6",
				"dependency"		=> array(
					"element"	=> "add_button",
					"not_empty"	=> true
				),
				"value"				=> "Click Me!"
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
		"name"				=> esc_html_x( 'CWS Banner', 'backend', 'shella' ),
		"base"				=> "cws_sc_banners",
		"category"			=> "By CWS",
		"icon" 				=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Banners extends WPBakeryShortCode {
	    }
	}
?>