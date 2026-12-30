<?php
	/* -----> SIDEBARS PROPERTIES <----- */
	$sidebars = get_theme_mod('theme_sidebars');
	$sb_arr = array();

	if( !empty($sidebars) ){
		foreach( $sidebars as $k => $v ){
			$sb_arr[$v] = $k;
		}
	}

	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"	=> 'all'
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
		),
		array(
			"type"			=> "checkbox",
			"param_name"	=> "customize_size",
			"group"			=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"	=> "all",
			"value"			=> array( esc_html_x( 'Customize Size', 'backend', 'shella' ) => true ),
		),
		array(
			"type"				=> "textfield",
			"heading"			=> esc_html_x( 'Icons Size', 'backend', 'shella' ),
			"param_name"		=> "icons_size",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"responsive"		=> 'all',
			"dependency"		=> array(
				"element"	=> "customize_size",
				"not_empty"	=> true
			),
			"value"				=> "20px",
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Icons Color', 'backend', 'shella' ),
			"param_name"		=> "icons_color",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> '#141414',
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Icons Color on Hover', 'backend', 'shella' ),
			"param_name"		=> "icons_color_hover",
			"group"				=> esc_html_x( "Styling", 'backend', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> '#858585',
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
				"type"				=> "dropdown",
				"heading"			=> esc_html_x( 'Header Icons', 'backend', 'shella' ),
				"param_name"		=> "icons",
				"value"				=> array(
					esc_html_x( "Default", 'backend', 'shella' ) 	=> 'default',
					esc_html_x( "Custom", 'backend', 'shella' )		=> 'custom',
				),
			),
			array(
                'type' 			=> 'param_group',
                'heading' 		=> esc_html_x( 'Menu List', 'backend', 'shella' ),
                'param_name' 	=> 'values',
                'params' 		=> array(
					array(
						"type"				=> "dropdown",
						"heading"			=> esc_html_x( 'Function', 'backend', 'shella' ),
						"param_name"		=> "function",
						"admin_label"		=> true,
						"value"				=> array(
							esc_html_x( "Custom URL", 'backend', 'shella' ) 		=> 'custom',
							esc_html_x( "Woo Cart", 'backend', 'shella' )			=> 'cart',
							esc_html_x( "Compare", 'backend', 'shella' )			=> 'compare',
							esc_html_x( "Wishlist", 'backend', 'shella' )			=> 'wishlist',
							esc_html_x( "WPML", 'backend', 'shella' )				=> 'wpml',
							esc_html_x( "Search", 'backend', 'shella' )				=> 'cws_search',
							esc_html_x( "Custom Sidebar", 'backend', 'shella' )		=> 'sidebar',
							esc_html_x( "Account", 'backend', 'shella' )			=> 'account',
						)		
					),
					array(
						"type"				=> "textfield",
						"heading"			=> esc_html_x( 'Title', 'backend', 'shella' ),
						"param_name"		=> "title",
						"edit_field_class" 	=> "vc_col-xs-6",
						"dependency"		=> array(
							"element"	=> "function",
							"value"		=> array("custom", "compare", "wishlist", "sidebar", "account", "cws_search")
						),
						"value"				=> ""
					),
					array(
						"type"				=> "textfield",
						"heading"			=> esc_html_x( 'Url', 'backend', 'shella' ),
						"param_name"		=> "url",
						"edit_field_class" 	=> "vc_col-xs-6",
						"dependency"		=> array(
							"element"	=> "function",
							"value"		=> "custom"
						),
						"value"				=> ""
					),
					array(
						"type"				=> "dropdown",
						"heading"			=> esc_html_x( 'Sidebar', 'backend', 'shella' ),
						"param_name"		=> "sidebar",
						"edit_field_class" 	=> "vc_col-xs-6",
						"dependency"		=> array(
							"element"	=> "function",
							"value"		=> "sidebar"
						),
						"value"				=> $sb_arr
					),
					array(
						'type' 			=> 'iconpicker',
						'heading' 		=> __( 'Icon', 'shella' ),
						'param_name' 	=> 'icon_cws_flaticons',
						'value' 		=> '',
						'settings' 		=> array(
							'emptyIcon' 	=> true,
							'type' 			=> 'cws_flaticons',
							'iconsPerPage' => 4000,
						),
						"dependency"	=> array(
							"element"		=> "function",
							"value"			=> array("custom", "sidebar")
						),
						'description' => __( 'Select icon from library.', 'shella' ),
					),
                ),
                'dependency' 	=> array(
					'element' => 'icons',
					'value'   => 'custom',
				),
                "value"			=> "",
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
		"name"				=> esc_html_x( 'CWS Icon List', 'backend', 'shella' ),
		"base"				=> "cws_sc_icon_list",
		"category"			=> "By CWS",
		"icon" 				=> "cws_icon",
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Icon_List extends WPBakeryShortCode {
	    }
	}
?>