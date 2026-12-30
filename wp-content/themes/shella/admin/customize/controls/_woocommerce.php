<?php
    return array(
        'woo_general' => array(
            'title'     => esc_html_x('General', 'customizer', 'shella'),
            'layout'    => array(
                'woo_cart' => array(
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Show Cart', 'customizer', 'shella'),
                    'default'   => true
                ),
                'woo_compare' => array(
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Add Products Compare', 'customizer', 'shella'),
                    'default'   => true
                ),
                'woocommerce_mini_cart' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Mini Cart View', 'customizer', 'shella'),
                    'default'   => 'sidebar-view',
                    'choices'   => array(
                        'popup-view' => esc_html_x('Popup', 'customizer', 'shella'),
                        'sidebar-view'  => esc_html_x('Sidebar', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'woo_cart',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
                'woo_archive_cols' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Shop Columns', 'customizer', 'shella'),
                    'default'   => '3',
                    'choices'   => array(
                        '2' => esc_html_x('2 Columns', 'customizer', 'shella'),
                        '3' => esc_html_x('3 Columns', 'customizer', 'shella'),
                        '4' => esc_html_x('4 Columns', 'customizer', 'shella'),
                    )
                ),
                'woo_archive_count' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Show Products per Page', 'customizer', 'shella'),
                    'default'       => '9',
                    'input_attrs'   => array(
                        'min'   => '2'
                    )
                ),
                'woo_tag_lifetime' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Lifetime of the "New" badge', 'customizer', 'shella'),
                    'description'   => esc_html_x('In days', 'customizer', 'shella'),
                    'default'       => '14'
                ),
                'woo_pagination' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Pagination Type', 'customizer', 'shella'),
                    'default'   => 'default',
                    'choices'   => array(
                        'default'   => esc_html_x('Default', 'customizer', 'shella'),
                        'click'     => esc_html_x('Load More on Click', 'customizer', 'shella'),
                        'scroll'    => esc_html_x('Load More on Scroll', 'customizer', 'shella'),
                    )
                ),
                'woo_swatches_remove' => array(
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Remove Swatches', 'customizer', 'shella'),
                    'default'   => false
                )
            )
        ),
        'woo_sidebar' => array(
            'title'     => esc_html_x('Sidebar', 'customizer', 'shella'),
            'layout'    => array(
                'woocommerce_sidebar' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Shop Sidebar', 'customizer', 'shella'),
                    'default'       => 'woocommerce',
                    'choices'       => array_merge( 
                        array(
                            'none'  => esc_html_x('None', 'customizer', 'shella'),
                        ),
                        is_array(get_theme_mod('theme_sidebars')) ? get_theme_mod('theme_sidebars') : array()
                    ),
                ),
                'woocommerce_sidebar_position' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Shop Sidebar Position', 'customizer', 'shella'),
                    'default'   => 'left',
                    'choices'   => array(
                        'right' => esc_html_x('Right', 'customizer', 'shella'),
                        'left'  => esc_html_x('Left', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'woocommerce_sidebar',
                        'operator'  => '!=',
                        'value'     => 'none'
                    )
                ),
                'woocommerce_single_sidebar' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Product Details Sidebar', 'customizer', 'shella'),
                    'default'       => 'woocommerce_single',
                    'choices'       => array_merge( 
                        array(
                            'none'  => esc_html_x('None', 'customizer', 'shella'),
                        ),
                        is_array(get_theme_mod('theme_sidebars')) ? get_theme_mod('theme_sidebars') : array()
                    ),
                ),
                'woocommerce_single_sidebar_position' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Product Details Sidebar Position', 'customizer', 'shella'),
                    'default'   => 'right',
                    'choices'   => array(
                        'right' => esc_html_x('Right', 'customizer', 'shella'),
                        'left'  => esc_html_x('Left', 'customizer', 'shella'),
                    ),
                    'dependency'    => array(
                        'control'   => 'woocommerce_single_sidebar',
                        'operator'  => '!=',
                        'value'     => 'none'
                    )
                ),
            )
        ),
        'woo_single' => array(
            'title'     => esc_html_x('Product Details', 'customizer', 'shella'),
            'layout'    => array(
                'woo_single_product_layout' => array(
                    'type'          => 'select',
                    'label'         => esc_html_x('Product Gallery Layout', 'customizer', 'shella'),
                    'default'       => 'woocommerce',
                    'choices'       => array_merge( 
                        array('vertical_thumbs'  => esc_html_x('Vertical Small', 'customizer', 'shella')),
                        array('horizontal_thumbs'  => esc_html_x('Horizontal Small', 'customizer', 'shella')),
                        array('vertical_large'  => esc_html_x('Vertical Large', 'customizer', 'shella')),
                        array('horizontal_large'  => esc_html_x('Horizontal Large', 'customizer', 'shella'))
                    )
                ),
                'woo_gallery_thumbnails_count' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Quantity of visible gallery thumbnails', 'customizer', 'shella'),
                    'default'       => '3',
                    'input_attrs'   => array(
                        'min'   => '2'
                    )
                ),
                'woo_related_cols' => array(
                    'type'      => 'radio',
                    'label'     => esc_html_x('Related Columns', 'customizer', 'shella'),
                    'default'   => '3',
                    'choices'   => array(
                        '2' => esc_html_x('2 Columns', 'customizer', 'shella'),
                        '3' => esc_html_x('3 Columns', 'customizer', 'shella'),
                        '4' => esc_html_x('4 Columns', 'customizer', 'shella'),
                    )
                ),
                'woo_related_count' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Related Products per Page', 'customizer', 'shella'),
                    'default'       => '9'
                ),
                'related_products_carousel' => array(
                    'type'      => 'checkbox',
                    'label'     => esc_html_x('Enable related carousel', 'customizer', 'shella'),
                    'default'   => true
                ),
                'related_products_slides_to_scroll' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Slides to scroll', 'customizer', 'shella'),
                    'default'       => '1',
                    'dependency'    => array(
                        'control'   => 'related_products_carousel',
                        'operator'  => '==',
                        'value'     => 'true'
                    ),
                ),
                'related_products_autoplay_speed' => array(
                    'type'          => 'number',
                    'label'         => esc_html_x('Autoplay speed', 'customizer', 'shella'),
                    'description'   => esc_html_x('Delay in seconds. Enter "0" to disable autoplay', 'customizer', 'shella'),
                    'default'       => '3',
                    'input_attrs'   => array(
                        'min'   => '0'
                    ),
                    'dependency'    => array(
                        'control'   => 'related_products_carousel',
                        'operator'  => '==',
                        'value'     => 'true'
                    )
                ),
            )
        ),
    );
?>