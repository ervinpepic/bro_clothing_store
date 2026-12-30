<?php
    // Get all exist footers
    $custom_footers = array();
    if( function_exists('cws_hf_init') ){
        $args = array(
            'post_type'         => 'cws-tmpl-footer',
            'posts_per_page'    => -1
        );

        $footers = new WP_Query($args);
        foreach ($footers->posts as $footer) {
            $custom_footers[$footer->ID] = esc_html($footer->post_title);
        }
    }

    // Get all page titles
    $pages = array(
        ''          => esc_html_x('Don\'t hide', 'customizer', 'shella'),
        'all'       => esc_html_x('Everywhere', 'customizer', 'shella'),
    );
    foreach( get_pages() as $page ){
        $title = get_the_title( $page->ID );

        if( !empty($title) ){
            $pages[$page->ID] = $title;
        }
    }

	return array(
        'footer_section' => array(
            'title'     => esc_html_x('Footer Appearance', 'customizer', 'shella'),
            'layout'    => array(
                'sticky_footer' => array(
                    'type'          => 'checkbox',
                    'label'         => esc_html_x('Sticky Footer', 'customizer', 'shella'),
                    'default'       => false,
                ),
                'copyright_background' => array(
                    'type'              => 'alpha-color',
                    'label'             => esc_html_x('Background Color', 'customizer', 'shella'),
                    'default'           => "#fff",
                    'sanitize_callback' => 'wp_strip_all_tags',
                    'live_preview'      => array(
                        'trigger_class'     => '.site-footer',
                        'style_to_change'   => 'background-color',
                    )
                ),
                'footer_logotype' => array(
                    'type'          => 'wp_image',
                    'label'         => esc_html_x('Logo', 'customizer', 'shella'),
                    'description'   => esc_html_x('To get a retina logo please upload a double-size image and set the image dimentions to fit the actual logo size', 'customizer', 'shella'),
                ),
                'footer_logo_dimensions' => array(
                    'type'          => 'multiple_input',
                    'label'         => esc_html_x('Dimensions', 'customizer', 'shella'),
                    'choices'       => array(
                        'width'  => array( 
                            'placeholder' => esc_html_x('Width', 'customizer', 'shella'), 
                            'value' => 64 
                        ),
                        'height' => array( 
                            'placeholder' => esc_html_x('Height', 'customizer', 'shella'), 
                            'value' => 0
                        ),
                    )
                ),
                'footer_logo_margins' => array(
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
                'copyright_text' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Copyrights Notice', 'customizer', 'shella'),
                    'default'   => "© 2019 Shella Fashion Store Woocommerce. All Rights Reserved.",
                    'separator' => "line"
                ),
                'custom_footer' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Custom Footer Template', 'customizer', 'shella'),
                    'default'       => 'default',
                    'choices'       => array(
                        'default'   => esc_html_x('Default', 'customizer', 'shella'),
                    ) + $custom_footers,
                    'description'   => esc_html_x('All settings above are applied for default footer template only', 'customizer', 'shella')
                ),
            )
        ),
        'cookies_notification' => array(
            'title' => esc_html_x('Cookies', 'customizer', 'shella'),
            'layout'    => array(
                'show_cookie_box' => array(
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Add Cookies Usage Notice', 'customizer', 'shella'),
                    'default'   => false,
                ),
                'cookie_text' => array(
                    'type'      => 'textarea',
                    'label'     => esc_html_x('Cookies notice', 'customizer', 'shella'),
                    'default'   => esc_html_x('This is a standard cookie notice which you can easily adapt or disable as you like in the admin. We use cookies to ensure that we give you the best experience on our website.', 'customizer', 'shella'),
                    'dependency'    => array(
                        'control'   => 'show_cookie_box',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
                'cookie_apply_title' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Agree button title', 'customzier', 'shella'),
                    'default'   => esc_html_x('APPLY', 'customizer', 'shella'),
                    'dependency'    => array(
                        'control'   => 'show_cookie_box',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
                'cookie_privacy_title' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Details button title', 'customzier', 'shella'),
                    'default'   => esc_html_x('PRIVACY POLICY', 'customizer', 'shella'),
                    'dependency'    => array(
                        'control'   => 'show_cookie_box',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
                'cookie_privacy_link' => array(
                    'type'      => 'dropdown-pages',
                    'label'     => esc_html_x('Details page', 'customzier', 'shella'),
                    'dependency'    => array(
                        'control'   => 'show_cookie_box',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
            )
        ),
        'newsletter_subscription' => array(
            'title'     => esc_html_x('Newsletter', 'customizer', 'shella'),
            'layout'    => array(
                'newsletter_title' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Title', 'customzier', 'shella'),
                    'default'   => esc_html_x('NEWSLETTER SUBSCRIPTION', 'customizer', 'shella')
                ),
                'newsletter_description' => array(
                    'type'      => 'textarea',
                    'label'     => esc_html_x('Description', 'customzier', 'shella'),
                    'default'   => esc_html_x('Sign up for Shella updates to receive information about new arrivals, future events and special.', 'customizer', 'shella')
                ),
                'newsletter_form' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Form Shortcode', 'customzier', 'shella')
                ),
                'newsletter_disable' => array(
                    'type'      => 'text',
                    'label'     => esc_html_x('Disable Label', 'customzier', 'shella'),
                    'default'   => esc_html_x('Don`t show this popup again', 'customizer', 'shella')
                ),
                'newsletter_hide_on' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Hide on selected pages', 'customizer', 'shella'),
                    'choices'       => $pages,
                    'input_attrs'   => array(
                        'multiple' => true
                    )
                ),
            ),
        ),
	)
?>