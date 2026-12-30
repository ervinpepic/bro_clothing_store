<?php

function shella_customizer_controls(){
    class_exists('WooCommerce') ? $woo_panel_layout = require '_woocommerce.php' : $woo_panel_layout = array();
    
    return $customizer_extensions = array(
        'general' => array(
            'title'         => esc_html_x('General', 'customizer', 'shella'),
            'description'   => esc_html_x('General Theme Options', 'customizer', 'shella'),
            'priority'      => 5,
            'layout'        => require '_general.php'
        ),
        'header_panel' => array(
            'title'         => esc_html_x('Header', 'customizer', 'shella'),
            'description'   => esc_html_x('Shella Header Properties', 'customizer', 'shella'),
            'priority'      => 6,
            'layout'        => require '_header.php'
        ),
        'footer_panel' => array(
            'title'         => esc_html_x('Footer', 'customizer', 'shella'),
            'descripton'    => esc_html_x('Shella Footer Properties', 'customizer', 'shella'),
            'priority'      => 7,
            'layout'        => require '_footer.php'
        ),
        'woo_panel' => array(
            'title'         => esc_html_x('Shop', 'customizer', 'shella'),
            'descripton'    => esc_html_x('Shella WooCommerce Shop Properties', 'customizer', 'shella'),
            'priority'      => 8,
            'layout'        => $woo_panel_layout
        )
    );
}

?>