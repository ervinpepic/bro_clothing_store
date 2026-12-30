<?php
	/* -----> STYLING TAB PROPERTIES <----- */
	$styles = array(
		array(
			"type"			=> "css_editor",
			"param_name"	=> "custom_styles",
			"group"			=> esc_html_x( "Styling", 'CWS_VC_Gallery', 'shella' ),
			"responsive"	=> 'all',
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Text Color', 'CWS_VC_Gallery', 'shella' ),
			"param_name"		=> "text_color",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Gallery', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-4",
			"value"				=> '#fff',
		),
		array(
			"type"				=> "colorpicker",
			"heading"			=> esc_html_x( 'Overlay Color', 'CWS_VC_Gallery', 'shella' ),
			"param_name"		=> "overlay_color",
			"group"				=> esc_html_x( "Styling", 'CWS_VC_Gallery', 'shella' ),
			"edit_field_class" 	=> "vc_col-xs-6",
			"value"				=> 'rgba(0,0,0,.6)',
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
				"heading"		=> esc_html_x( 'Columns', 'CWS_VC_Button', 'shella' ),
				"param_name"	=> "columns",
				"value"			=> array(
					esc_html_x( 'Two', 'CWS_VC_Button', 'shella' )		=> '2',
					esc_html_x( 'Three', 'CWS_VC_Button', 'shella' )	=> '3',
					esc_html_x( 'Four', 'CWS_VC_Button', 'shella' )		=> '4',
				),
				"std"			=> '3'
			),
			array(
                'type' 			=> 'param_group',
                'heading' 		=> esc_html_x( 'Images', 'CWS_VC_Gallery', 'shella' ),
                'param_name' 	=> 'values',
                'params' 		=> array(
					array(
						"type"				=> "attach_image",
						"heading"			=> esc_html_x( 'Image', 'CWS_VC_Gallery', 'shella' ),
						"param_name"		=> "image",
						"value"				=> ""
					),
					array(
						"type"				=> "textfield",
						"admin_label"		=> true,
						"heading"			=> esc_html_x( 'Title', 'CWS_VC_Gallery', 'shella' ),
						"param_name"		=> "title",
						"edit_field_class" 	=> "vc_col-xs-6",
						"value"				=> ""
					),
					array(
						"type"				=> "textfield",
						"heading"			=> esc_html_x( 'Subtitle', 'CWS_VC_Gallery', 'shella' ),
						"param_name"		=> "subtitle",
						"edit_field_class" 	=> "vc_col-xs-6",
						"value"				=> ""
					),
                ),
                "value"			=> "",
            ),
            array(
				"type"			=> "dropdown",
				"heading"		=> esc_html_x( 'Link to:', 'CWS_VC_Button', 'shella' ),
				"param_name"	=> "url",
				"value"			=> array(
					esc_html_x( 'None', 'CWS_VC_Button', 'shella' )				=> 'none',
					esc_html_x( 'Media File', 'CWS_VC_Button', 'shella' )		=> 'media',
					esc_html_x( 'Attachment Page', 'CWS_VC_Button', 'shella' )	=> 'attachment',
				),
				"std"			=> 'none'
			),
            array(
				"type"			=> "checkbox",
				"param_name"	=> "enable_masonry",
				"value"			=> array( esc_html_x( 'Enable Masonry', 'CWS_VC_Gallery', 'shella' ) => true ),
				"std"			=> '1'
			),
			array(
				"type"				=> "textfield",
				"heading"			=> esc_html_x( 'Extra class name', 'CWS_VC_Gallery', 'shella' ),
				"description"		=> esc_html_x( 'If you wish to style particular content element differently, then use this field to add a class name and then refer to it in your css file.', 'CWS_VC_Gallery', 'shella' ),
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
		"name"				=> esc_html_x( 'CWS Gallery', 'CWS_VC_Gallery', 'shella' ),
		"base"				=> "cws_sc_gallery",
		'category'			=> "By CWS",
		"icon"     			=> "cws_icon",		
		"weight"			=> 80,
		"params"			=> $params
	));

	if ( class_exists( 'WPBakeryShortCode' ) ) {
	    class WPBakeryShortCode_CWS_Sc_Gallery extends WPBakeryShortCode {
	    }
	}
?>