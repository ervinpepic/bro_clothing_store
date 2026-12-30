<?php
    
    // Get typography props
    $shella_typography_control = array();
    if( function_exists('shella_typography_control') ){
        $shella_typography_control = shella_typography_control( 'body', 'Archivo', array('regular','500','600','700'), '#858585', '13px', '17px' );
    }

    // Set default sidebars
    $default_sidebars = array(
        'footer'                => esc_html_x('Footer', 'customizer', 'shella'),
        'blog_right'            => esc_html_x('Blog Right', 'customizer', 'shella'),
        'page_right'            => esc_html_x('Page Right', 'customizer', 'shella'),
        'custom_sidebar'        => esc_html_x('Custom Sidebar', 'customizer', 'shella'),
    );
    if( class_exists('WooCommerce') ){
        $default_sidebars['woocommerce'] = esc_html_x('WooCommerce', 'customizer', 'shella');
        $default_sidebars['woocommerce_single'] = esc_html_x('WooCommerce Singe', 'customizer', 'shella');
    }

	return array(
		'colors' => array(
            'title'     => esc_html_x('Colors', 'customizer', 'shella'),
            'layout'    => array(
                'primary_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Theme Color', 'customizer', 'shella'),
                    'default'           => PRIMARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags'
                ),
                'secondary_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Helper Color', 'customizer', 'shella'),
                    'default'           => SECONDARY_COLOR,
                    'sanitize_callback' => 'wp_strip_all_tags'
                ),
            )
        ),
        'typography' => array(
            'title'     => esc_html_x('Typography', 'customizer', 'shella'),
            'layout'    => array_merge(
                $shella_typography_control,
                array(
                    'g_fonts_api' => array(
                        'type'          => 'custom-text',
                        'label'         => esc_html_x('Google Fonts Api Key', 'customizer', 'shella'),
                        'transport'     => 'postMessage',
                        'function'      => 'shella_update_fonts',
                        'description'   => esc_html_x('Enter Your Api Key and press Enter', 'customizer', 'shella'),
                        'input_attrs'   => array(
                            'success'   => esc_html_x('Google Fonts updated. Please refresh the page to see the changes', 'customizer', 'shella'),
                            'error'     => esc_html_x('Wrong API Key or Resource is unavailable', 'customizer', 'shella')
                        )
                    )
                )
            )
        ),
        'blog_layout' => array(
            'title'     => esc_html_x('Blog Layout', 'customizer', 'shella'),
            'layout'    => array(
                'blog_view' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Blog layout', 'customizer', 'shella'),
                    'default'   => 'large',
                    'choices'   => array(
                        'large'     => esc_html_x('Large', 'customizer', 'shella'),
                        'grid'      => esc_html_x('Grid', 'customizer', 'shella'),
                        'masonry'   => esc_html_x('Masonry', 'customizer', 'shella'),
                    )
                ),
                'blog_columns' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Blog Columns', 'customizer', 'shella'),
                    'default'   => '3',
                    'choices'   => array(
                        '2' => esc_html_x('2 Columns', 'customizer', 'shella'),
                        '3' => esc_html_x('3 Columns', 'customizer', 'shella'),
                        '4' => esc_html_x('4 Columns', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'blog_view',
                        'operator'  => '!=',
                        'value'     => 'large'
                    )
                ),
                'blog_chars_count' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Crop content', 'customizer', 'shella'),
                    'default'       => '-1',
                    'description'   => esc_html_x('"-1" to SHOW whole content | empty or "0" to HIDE content', 'customizer', 'shella'),
                    'input_attrs'   => array(
                        'min'   => '-1'
                    )
                ),
                'blog_read_more' => array(
                    'type'          => 'text',
                    'label'         => esc_html_x('Read More Button Title', 'customizer', 'shella'),
                    'default'       => 'Learn More',
                ),
                'blog_posts_per_page' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Posts Per Page', 'customizer', 'shella'),
                    'default'       => '-1',
                    'description'   => esc_html_x('"-1" to show all posts', 'customizer', 'shella'),
                    'input_attrs'   => array(
                        'min'   => '-1'
                    )
                ),
                'blog_sidebar' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Select sidebar', 'customizer', 'shella'),
                    'default'       => 'blog_right',
                    'choices'       => array_merge( 
                        array(
                            'none'  => esc_html_x('None', 'customizer', 'shella'),
                        ),
                        is_array(get_theme_mod('theme_sidebars')) ? get_theme_mod('theme_sidebars') : array()
                    ),
                ),
                'blog_sidebar_position' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Sidebar Position', 'customizer', 'shella'),
                    'default'   => 'right',
                    'choices'   => array(
                        'right' => esc_html_x('Right', 'customizer', 'shella'),
                        'left'  => esc_html_x('Left', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'blog_sidebar',
                        'operator'  => '!=',
                        'value'     => 'none'
                    )
                ),
            )
        ),
        'page_layout' => array(
            'title'     => esc_html_x('Page Layout', 'customizer', 'shella'),
            'layout'    => array(
                'page_sidebar' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Select sidebar', 'customizer', 'shella'),
                    'default'       => 'none',
                    'choices'       => array_merge( 
                        array(
                            'none'  => esc_html_x('None', 'customizer', 'shella'),
                        ),
                        is_array(get_theme_mod('theme_sidebars')) ? get_theme_mod('theme_sidebars') : array() 
                    ),
                ),
                'page_sidebar_position' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Sidebar Position', 'customizer', 'shella'),
                    'default'   => 'right',
                    'choices'   => array(
                        'right' => esc_html_x('Right', 'customizer', 'shella'),
                        'left'  => esc_html_x('Left', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'page_sidebar',
                        'operator'  => '!=',
                        'value'     => 'none'
                    )
                ),
            )
        ),
        'sidebars' => array(
            'title'     => esc_html_x('Sidebars', 'customizer', 'shella'),
            'layout'    => array(
                'theme_sidebars' => array(
                    'type'          => 'repeater',
                    'label'         => esc_html_x('Sidebars', 'customizer', 'shella'),
                    'add_label'     => esc_html_x('Add New', 'customizer', 'shella'),
                    'save_label'    => esc_html_x('Apply', 'customizer', 'shella'),
                    'default'       => $default_sidebars,
                ),
            )
        ),
        'site_layout' => array(
            'title'     => esc_html_x('Site Layout', 'customizer', 'shella'),
            'layout'    => array(
                'boxed_layout' => array(
                    'default'   => false,
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Apply Boxed Layout', 'customizer', 'shella'),
                ),
                'boxed_bg_color' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Content Background', 'customizer', 'shella'),
                    'default'           => '#fff',
                    'sanitize_callback' => 'wp_strip_all_tags',
                    'live_preview'      => array(
                        'trigger_class'     => 'body[data-boxed="true"] .site.wrap',
                        'style_to_change'   => 'background-color',
                    ),
                    'dependency'    => array(
                        'control'   => 'boxed_layout',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
            )
        ),
        'purchase_code' => array(
            'title'     => esc_html_x('Purchase Code', 'customizer', 'shella'),
            'layout'    => array(
                'envato_purchase_code_shella' => array(
                    'type'          => 'text',
                    'setting_type'  => 'option',
                    'label'         => esc_html_x('Please enter your purchase code', 'customizer', 'shella'),
                    'default'       => '',
                ),
            )
        ),
        'help' => array(
            'title'     => esc_html_x('Help', 'customizer', 'shella'),
            'layout'    => array(
                'documentation' => array(
                    'type'          => 'link',
                    'label'         => esc_html_x('Documentation', 'customizer', 'shella'),
                    'default'       => 'https://shella.cwsthemes.com/manual/',
                    'input_attrs'   => array(
                        'icon'  => 'dashicons-welcome-widgets-menus'
                    )
                ),
                'tutorial' => array(
                    'type'      => 'link',
                    'label'     => esc_html_x('Video Tutorial', 'customizer', 'shella'),
                    'default'   => 'https://www.youtube.com/user/cwsvideotuts/playlists',
                    'input_attrs'   => array(
                       'icon'  => 'dashicons-format-video'
                    )
                ),
            )
        )
	);
?>