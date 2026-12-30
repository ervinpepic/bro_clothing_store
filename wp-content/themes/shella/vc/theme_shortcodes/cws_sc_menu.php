<?php
	/* -----> MENUS PROPERTIES <----- */
	$args = get_terms('nav_menu', array('hide_empty' => true));
	$menus = array( 'None' => 'none' );

	if( !empty($args) ){
		foreach( $args as $value ){
			$menus[$value->name] = $value->slug;
		}
	}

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
			"heading"		=> esc_html_x( 'Alignment', 'backend', 'shella' ),
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"param_name"	=> "alignment",
			"responsive"	=> "all",
			"dependency"	=> array(
				"element"		=> "customize_align",
				"not_empty"		=> true
			),
			"value"			=> array(
				esc_html_x( "Left", 'backend', 'shella' ) => 'flex-start',
				esc_html_x( "Center", 'backend', 'shella' ) => 'center',
				esc_html_x( "Right", 'backend', 'shella' ) => 'flex-end',
			),
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Font Color', 'backend', 'shella' ),
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"param_name"		=> "color",
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> get_theme_mod('menu_font_color'),
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Font Hover', 'backend', 'shella' ),
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"param_name"		=> "hover_color",
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> get_theme_mod('menu_font_color_hover'),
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
				"type"			=> "dropdown",
				"heading"		=> esc_html_x( 'Choose Menu', 'backend', 'shella' ),
				"param_name"	=> "menu",
				"value"			=> $menus	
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
		"name"				=> esc_html_x( 'CWS Menu', 'backend', 'shella' ),
		"base"				=> "cws_sc_menu",
		'category'			=> "By CWS",
		"icon"     			=> "cws_icon",		
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Menu extends WPBakeryShortCode {
	    }
	}
?>