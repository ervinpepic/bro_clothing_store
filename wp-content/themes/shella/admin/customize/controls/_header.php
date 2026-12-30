<?php
    // Get all exist headers
    $custom_headers = array();
    if( function_exists('cws_hf_init') ){
        $args = array(
            'post_type'         => 'cws-tmpl-header',
            'posts_per_page'    => -1
        );

        $headers = new WP_Query($args);
        foreach ($headers->posts as $header) {
            $custom_headers[$header->ID] = esc_html($header->post_title);
        }
    }

    // Get all exist sticky headers
    $custom_sticky_headers = array();
    if( function_exists('cws_hf_init') ){
        $args = array(
            'post_type'         => 'cws-tmpl-sticky',
            'posts_per_page'    => -1
        );

        $sticky_headers = new WP_Query($args);
        foreach ($sticky_headers->posts as $sticky) {
            $custom_sticky_headers[$sticky->ID] = esc_html($sticky->post_title);
        }
    }

    // Get Woocommerce icons for menu
    $woo_icons = array();
    if( class_exists('WooCommerce') ){
        $woo_icons =  array(
            'icon_account' => array(
                'default'   => false,
                'type'      => 'checkbox',
                'label'     => esc_html_x('Add Account Link', 'customizer', 'shella')
            ),
            'icon_account_tooltip' => array(
                'type'      => 'text',
                'label'     => esc_html_x('Account Tooltip', 'customizer', 'shella'),
                'default'   => "Account",
                'dependency'    => array(
                    'control'   => 'icon_account',
                    'operator'  => '==',
                    'value'     => 'true'
                ),
            ),
            'icon_wishlist' => array(
                'default'   => false,
                'type'      => 'checkbox',
                'label'     => esc_html_x('Add Wishlist Link', 'customizer', 'shella')
            ),
            'icon_wishlist_tooltip' => array(
                'type'      => 'text',
                'label'     => esc_html_x('Wishlist Tooltip', 'customizer', 'shella'),
                'default'   => "Wishlist",
                'dependency'    => array(
                    'control'   => 'icon_wishlist',
                    'operator'  => '==',
                    'value'     => 'true'
                ),
            ),
            'icon_compare' => array(
                'default'   => false,
                'type'      => 'checkbox',
                'label'     => esc_html_x('Add Compare Link', 'customizer', 'shella')
            ),
            'icon_compare_tooltip' => array(
                'type'      => 'text',
                'label'     => esc_html_x('Compare Tooltip', 'customizer', 'shella'),
                'default'   => "Compare",
                'dependency'    => array(
                    'control'   => 'icon_compare',
                    'operator'  => '==',
                    'value'     => 'true'
                ),
            ),
            'icon_cart' => array(
                'default'   => true,
                'type'      => 'checkbox',
                'label'     => esc_html_x('Add Mini Cart', 'customizer', 'shella'),
                'separator' => 'line'
            ),
        );
    }

	return array(
		'top_bar_section' => array(
            'title'     => esc_html_x('Top Bar', 'customizer', 'shella'),
            'layout'    => array_merge(
                array(
                    'top_bar_wide' => array(
                        'default'   => false,
                        'type'      => 'checkbox',
                        'label'     => esc_html_x('Apply full-width top bar', 'customizer', 'shella'),
                    ),
                    'icon_custom_sb' => array(
                        'default'   => false,
                        'type'      => 'checkbox',
                        'label'     => esc_html_x('Add Custom Sidebar Icon', 'customizer', 'shella')
                    ),
                    'custom_sidebar_tooltip' => array(
                        'type'      => 'text',
                        'label'     => esc_html_x('Custom Sidebar Tooltip', 'customizer', 'shella'),
                        'default'   => "Client service",
                        'dependency'    => array(
                            'control'   => 'icon_custom_sb',
                            'operator'  => '==',
                            'value'     => 'true'
                        ),
                    ),
                    'custom_sidebar' => array(
                        'type'          => 'select',
                        'label'         => esc_html_x('Custom sidebar', 'customizer', 'shella'),
                        'default'       => 'custom_sidebar',
                        'dependency'    => array(
                            'control'   => 'icon_custom_sb',
                            'operator'  => '==',
                            'value'     => 'true'
                        ),
                        'choices'       => array_merge( 
                            array(
                                'none'  => esc_html_x('None', 'customizer', 'shella'),
                            ),
                            is_array(get_theme_mod('theme_sidebars')) ? get_theme_mod('theme_sidebars') : array()
                        ),
                    ),
                ),
                $woo_icons,
                array(
                    'top_bar_notice' => array(
                        'type'      => 'text',
                        'label'		=> esc_html_x('Notice', 'customizer', 'shella'),
                        'default'   => esc_html_x('Top Bar Notice', 'frontend', 'shella'),
                    ),
                    'search_title' => array(
                        'type'      => 'text',
                        'label'     => esc_html_x('Search Title', 'customizer', 'shella'),
                        'default'   => esc_html_x('WHAT ARE YOU LOOKING FOR?', 'customizer', 'shella'),
                    ),
                    'top_bar_font_color' => array(
                        'type'              => 'alpha-color',
                        'label'             => esc_html_x('Fonts & Icons Color', 'customizer', 'shella'),
                        'default'           => PRIMARY_COLOR,
                        'sanitize_callback' => 'wp_strip_all_tags',
                        'live_preview'      => array(
                            'trigger_class'     => '.top-bar-box__icons > a',
                            'style_to_change'   => 'color',
                        )
                    ),
                    'top_bar_font_color_hover' => array(
                        'type'              => 'alpha-color',
                        'label'             => esc_html_x('Fonts & Icons Hover', 'customizer', 'shella'),
                        'default'           => SECONDARY_COLOR,
                        'sanitize_callback' => 'wp_strip_all_tags'
                    ),
                    'top_bar_spacings' => array(
                        'type'          => 'multiple_input',
                        'label'         => esc_html_x('Spacings', 'customizer', 'shella'),
                        'choices'       => array(
                            'top'  => array( 
                                'placeholder' => esc_html_x('Top (px or %)', 'customizer', 'shella'), 
                                'value' => '8px'
                            ),
                            'bottom' => array( 
                                'placeholder' => esc_html_x('Bottom (px or %)', 'customizer', 'shella'), 
                                'value' => '8px'
                            ),
                        )
                    ),
                )
            ),
        ),
        'logotype_section' => array(
            'title'     => esc_html_x('Logo', 'customizer', 'shella'),
            'layout'    => array(
                'logotype' => array(
                    'type'          => 'wp_image',
                    'label'         => esc_html_x('Logo', 'customizer', 'shella'),
                    'description'   => esc_html_x('To get a retina logo please upload a double-size image and set the image dimentions to fit the actual logo size', 'customizer', 'shella'),
                ),
                'logo_dimensions' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Dimensions', 'customizer', 'shella'),
                    'choices'       => array(
                        'width'  => array( 
                            'placeholder' => esc_html_x('Width (px or %)', 'customizer', 'shella'), 
                            'value' => 64 
                        ),
                        'height' => array( 
                            'placeholder' => esc_html_x('Height (px or %)', 'customizer', 'shella'), 
                            'value' => 0
                        ),
                    )
                ),
                'logo_margins' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Spacings', 'customizer', 'shella'),
                    'choices'       => array(
                        'top'  => array( 
                            'placeholder' => esc_html_x('Top (px or %)', 'customizer', 'shella'), 
                        ),
                        'right' => array( 
                            'placeholder' => esc_html_x('Right (px or %)', 'customizer', 'shella'), 
                        ),
                        'bottom' => array( 
                            'placeholder' => esc_html_x('Bottom (px or %)', 'customizer', 'shella'), 
                        ),
                        'left' => array( 
                            'placeholder' => esc_html_x('Left (px or %)', 'customizer', 'shella'), 
                        ),
                    )
                ),
            )
        ),
        'menu_section' => array(
            'title'     => esc_html_x('Menu Appearance', 'customizer', 'shella'),
            'layout'    => array(
                'menu_wide' => array(
                    'default'   => false,
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Apply full-width menu', 'customizer', 'shella'),
                ),
                'menu_font_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Menu Font Color', 'customizer', 'shella'),
                    'default'           => PRIMARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags',
                ),
                'menu_font_color_hover' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Menu Font Hover', 'customizer', 'shella'),
                    'default'           => SECONDARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags'
                ),
                'submenu_font_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Submenu Font Color', 'customizer', 'shella'),
                    'default'           => SECONDARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags',
                ),
                'submenu_font_color_hover' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Submenu Font Hover', 'customizer', 'shella'),
                    'default'           => PRIMARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags'
                ),
                'menu_spacings' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Spacings', 'customizer', 'shella'),
                    'choices'       => array(
                        'top'  => array( 
                            'placeholder' => esc_html_x('Top (px or %)', 'customizer', 'shella'), 
                            'value' => '12px'
                        ),
                        'bottom' => array( 
                            'placeholder' => esc_html_x('Bottom (px or %)', 'customizer', 'shella'), 
                            'value' => '12px'
                        ),
                    )
                ),
                'menu_mode' => array(
                    'default'       => 'desktop',
                    'type'          => 'radio',
                    'label'         => esc_html_x('Show desktop menu on:', 'customizer', 'shella'),
                    'choices'       => array(
                        'desktop'       => esc_html_x('Desktops', 'customizer', 'shella'),
                        'landscape'     => esc_html_x('Tablets Landscape', 'customizer', 'shella'),
                        'both'          => esc_html_x('Landscape & Portrait Tablets', 'customizer', 'shella'),
                    )
                ),
                'search_fn' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Search behaviour', 'customizer', 'shella'),
                    'choices'       => array(
                        'products'       => esc_html_x('Search Products', 'customizer', 'shella'),
                        'posts'     => esc_html_x('Search Pages and Posts', 'customizer', 'shella'),
                        'none'          => esc_html_x('Disable Search', 'customizer', 'shella'),
                    ),
                    'default'       => 'products',
                ),
            )
        ),
        'mobile_menu_section' => array(
            'title'     => esc_html_x('Mobile Menu', 'customizer', 'shella'),
            'layout'    => array(
                'mobile_logotype' => array(
                    'type'          => 'wp_image',
                    'label'         => esc_html_x('Mobile Logotype', 'customizer', 'shella'),
                    'description'   => esc_html_x('To get a retina logo please upload a double-size image and set the image dimentions to fit the actual logo size.', 'customizer', 'shella'),
                ),
                'mobile_logo_dimensions' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Mobile Logo Dimensions', 'customizer', 'shella'),
                    'choices'       => array(
                        'width'  => array( 
                            'placeholder' => esc_html_x('Width (px or %)', 'customizer', 'shella'), 
                            'value' => '64px' 
                        ),
                        'height' => array( 
                            'placeholder' => esc_html_x('Height (px or %)', 'customizer', 'shella'), 
                            'value' => '' 
                        ),
                    )
                ),
                'mobile_menu_spacings' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Spacings', 'customizer', 'shella'),
                    'choices'       => array(
                        'top'  => array( 
                            'placeholder' => esc_html_x('Top (px or %)', 'customizer', 'shella'), 
                            'value' => '7px'
                        ),
                        'bottom' => array( 
                            'placeholder' => esc_html_x('Bottom (px or %)', 'customizer', 'shella'), 
                            'value' => '7px'
                        ),
                    )
                ),
                'mobile_menu_font_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Menu Font Color', 'customizer', 'shella'),
                    'default'           => PRIMARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags',
                ),
                'mobile_submenu_font_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Submenu Font Color', 'customizer', 'shella'),
                    'default'           => SECONDARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags',
                ),
                'mobile_hide_breadcrumbs' => array(
                    'default'   => false,
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Hide Breadcrumbs', 'customizer', 'shella')
                ),
            )
        ),
        'sticky_menu_section' => array(
            'title'     => esc_html_x('Sticky Menu', 'customizer', 'shella'),
            'layout'    => array(
                'sticky_logotype' => array(
                    'type'          => 'wp_image',
                    'label'         => esc_html_x('Sticky Logo', 'customizer', 'shella'),
                    'description'   => esc_html_x('To get a retina logo please upload a double-size image and set the image dimentions to fit the actual logo size.', 'customizer', 'shella'),
                ),
                'sticky_logo_dimensions' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Sticky Logo Dimensions', 'customizer', 'shella'),
                    'choices'       => array(
                        'width'  => array( 
                            'placeholder' => esc_html_x('Width (px or %)', 'customizer', 'shella'), 
                            'value' => '64px' 
                        ),
                        'height' => array( 
                            'placeholder' => esc_html_x('Height (px or %)', 'customizer', 'shella'), 
                            'value' => '' 
                        ),
                    )
                ),
                'sticky_spacings' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Spacings', 'customizer', 'shella'),
                    'choices'       => array(
                        'top'  => array( 
                            'placeholder' => esc_html_x('Top (px or %)', 'customizer', 'shella'), 
                            'value' => '5px'
                        ),
                        'bottom' => array( 
                            'placeholder' => esc_html_x('Bottom (px or %)', 'customizer', 'shella'), 
                            'value' => '5px'
                        ),
                    )
                ),
                'sticky_background' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Background Color', 'customizer', 'shella'),
                    'default'           => '#fff',
                    'sanitize_callback' => 'wp_strip_all_tags',
                    'live_preview'      => array(
                        'trigger_class'     => '.site-sticky',
                        'style_to_change'   => 'background-color',
                    )
                ),
                'sticky_font_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Menu Font Color', 'customizer', 'shella'),
                    'default'           => PRIMARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags',
                ),
                'sticky_font_color_hover' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Menu Font Hover', 'customizer', 'shella'),
                    'default'           => SECONDARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags'
                ),
                'custom_sticky_header' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Sticky Menu Template', 'customizer', 'shella'),
                    'default'       => 'default',
                    'choices'       => array(
                        'default'   => esc_html_x('Default', 'customizer', 'shella'),
                    ) + $custom_sticky_headers,
                    'separator'     => 'line',
                    'description'   => esc_html_x('All settings above are applied for default sticky template only', 'customizer', 'shella'),
                )
            )
        ),
        'header_section' => array(
            'title'     => esc_html_x('Custom Header', 'customizer', 'shella'),
            'layout'    => array(
                'custom_header' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Custom Header Template', 'customizer', 'shella'),
                    'default'       => 'default',
                    'choices'       => array(
                        'default'   => esc_html_x('Default', 'customizer', 'shella'),
                    ) + $custom_headers,
                    'description'   => esc_html_x('The following tab settings will be ingnored if custom headers are applied: Top Bar, Logotype, Menu', 'customizer', 'shella'),
                ),
            )
        )
	)
?>