<?php

/* ============================== MAKE THIS BETTER (Metaboxes) ============================= */

/**
 * Register the theme metaboxes
 * 
 * @return  void
 */
function cws_add_custom_boxes(){
    add_meta_box(
        'product_gallery_slides_count',
        esc_html_x('Slides to show in product gallery', 'backend', 'shella'),
        'cws_product_slides_count',
        'product',
        'side',
        'low'
    );
    add_meta_box(
        'product_gallery_layout',
        esc_html_x('Choose gallery layout', 'backend', 'shella'),
        'cws_product_layout_type',
        'product',
        'side',
        'low'
    );
    add_meta_box(
        'page_sidebar_pos',
        esc_html_x('Sidebar position', 'backend', 'shella'),
        'cws_page_sidebar_pos',
        array('page', 'post', 'product'),
        'side',
        'low'
    );
    add_meta_box(
        'page_sidebar',
        esc_html_x('Select sidebar', 'backend', 'shella'),
        'cws_page_sidebar',
        array('page', 'post', 'product'),
        'side',
        'low'
    );
    add_meta_box(
        'page_sidebar_wide',
        esc_html_x('Select sidebar wide', 'backend', 'shella'),
        'cws_page_sidebar_wide',
        'page',
        'side',
        'low'
    );
    add_meta_box(
        'page_end_shortcode',
        esc_html_x('Shortcode before footer', 'backend', 'shella'),
        'cws_page_end_shortcode',
        'page',
        'normal',
        'high'
    );
    add_meta_box(
        'slider_shortcode',
        esc_html_x('Main Slider Shortcode', 'backend', 'shella'),
        'cws_main_slider',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'cws_add_custom_boxes');


/**
 * Output of the theme metaboxes
 * 
 * @return  void
 */
function cws_product_slides_count($post){
	$value = get_post_meta($post->ID, '_cws_woo_single_thumb_slides', true);
    ?>

    <label for="cws_product_slides_count"><?php echo esc_html_x('Type quantity or "all"', 'backend', 'shella'); ?></label>
	<input name="cws_product_slides_count" id="cws_product_slides_count" class="cws_custom_meta postbox" type="text" value="<?php echo sprintf('%s', $value); ?>" />
	<p class="description"><?php echo esc_html_x('Only for Vertical Small layout', 'backend', 'shella'); ?></p>
    <?php
}
function cws_product_layout_type($post){
	$value = get_post_meta($post->ID, '_cws_woo_single_layout', true);
    ?>

	<select name="cws_product_layout" id="cws_product_layout">
      <option value="customiser_defaults" <?php echo esc_attr($value) == 'customiser_defaults' ? 'selected' : ''; ?>><?php echo esc_html_x('Default', 'backend', 'shella') ?></option>
      <option value="vertical_thumbs" <?php echo esc_attr($value) == 'vertical_thumbs' ? 'selected' : ''; ?>><?php echo esc_html_x('Vertical Small', 'backend', 'shella') ?></option>
      <option value="horizontal_thumbs" <?php echo esc_attr($value) == 'horizontal_thumbs' ? 'selected' : ''; ?>><?php echo esc_html_x('Horizontal Small', 'backend', 'shella') ?></option>
      <option value="vertical_large" <?php echo esc_attr($value) == 'vertical_large' ? 'selected' : ''; ?>><?php echo esc_html_x('Vertical Large', 'backend', 'shella') ?></option>
      <option value="horizontal_large" <?php echo esc_attr($value) == 'horizontal_large' ? 'selected' : ''; ?>><?php echo esc_html_x('Horizontal Large', 'backend', 'shella') ?></option>
    </select>
    <?php
}
function cws_page_sidebar($post){
	$value = get_post_meta($post->ID, '_cws_page_sidebar', true);
	$sidebars = get_theme_mod('theme_sidebars');
    ?>

	<select name="cws_page_sidebar" id="cws_page_sidebar">
		<option value="default" <?php echo esc_attr($value) == 'default' ? 'selected' : ''; ?>><?php echo esc_html_x('Default', 'backend', 'shella'); ?></option>
        <option value="none" <?php echo esc_attr($value) == 'none' ? 'selected' : ''; ?>><?php echo esc_html_x('None', 'backend', 'shella'); ?></option>
	    <?php foreach ($sidebars as $k => $v) : ?>
	    	<option value="<?php echo esc_attr($k) ?>" <?php echo esc_attr($value) == esc_attr($k) ? 'selected' : ''; ?>><?php echo esc_html_x($v, 'backend', 'shella') ?></option>
	    <?php endforeach; ?>
    </select>
    <?php
}
function cws_page_sidebar_pos($post){
	$value = get_post_meta($post->ID, '_cws_page_sidebar_pos', true);
    ?>

	<select name="cws_page_sidebar_pos" id="cws_page_sidebar_pos">
		<option value="default" <?php echo esc_attr($value) == 'default' ? 'selected' : ''; ?>><?php echo esc_html_x('Default', 'backend', 'shella'); ?></option>
        <option value="left" <?php echo esc_attr($value) == 'left' ? 'selected' : ''; ?>><?php echo esc_html_x('Left', 'backend', 'shella'); ?></option>
		<option value="right" <?php echo esc_attr($value) == 'right' ? 'selected' : ''; ?>><?php echo esc_html_x('Right', 'backend', 'shella'); ?></option>
    </select>
    <?php
}
function cws_page_sidebar_wide($post){
	$value = get_post_meta($post->ID, '_cws_page_sidebar_wide', true);
    ?>

	<select name="cws_page_sidebar_wide" id="cws_page_sidebar_wide">
		<option value="400" <?php echo esc_attr($value) == '400' ? 'selected' : ''; ?>><?php echo esc_html_x('Wide', 'backend', 'shella'); ?></option>
		<option value="300" <?php echo esc_attr($value) == '300' ? 'selected' : ''; ?>><?php echo esc_html_x('Default', 'backend', 'shella'); ?></option>
    </select>
    <?php
}
function cws_page_end_shortcode($post){
	$value = get_post_meta($post->ID, '_cws_page_end_shortcode', true);
    ?>

    <label for="cws_page_end_shortcode"><?php echo esc_html_x('Enter shortcode', 'backend', 'shella'); ?></label>
	<textarea rows="10" name="cws_page_end_shortcode" id="cws_page_end_shortcode" class="cws_custom_meta postbox" type="text" style="display: block; width: 100%; margin-top: 5px;"><?php echo sprintf('%s', $value); ?></textarea>
    <?php
}
function cws_main_slider($post){
    $value = get_post_meta($post->ID, '_cws_main_slider', true);
    ?>

    <label for="cws_main_slider"><?php echo esc_html_x('Enter shortcode', 'backend', 'shella'); ?></label>
    <textarea rows="2" name="cws_main_slider" id="cws_main_slider" class="cws_custom_meta postbox" type="text" style="display: block; width: 100%; margin-top: 5px;"><?php echo sprintf('%s', $value); ?></textarea>
    <?php
}

/**
 * Save theme metaboxes
 * 
 * @return  void
 */
function cws_save_postdata($post_id){
    if( array_key_exists('cws_product_slides_count', $_POST) ){
        update_post_meta(
            $post_id,
            '_cws_woo_single_thumb_slides',
            $_POST['cws_product_slides_count']
        );
    }
    if( array_key_exists('cws_product_layout', $_POST) ){
    	update_post_meta(
            $post_id,
            '_cws_woo_single_layout',
            $_POST['cws_product_layout']
        );
    }
    if( array_key_exists('cws_page_sidebar_pos', $_POST) ){
    	update_post_meta(
            $post_id,
            '_cws_page_sidebar_pos',
            $_POST['cws_page_sidebar_pos']
        );
    }
    if( array_key_exists('cws_page_sidebar', $_POST) ){
        update_post_meta(
            $post_id,
            '_cws_page_sidebar',
            $_POST['cws_page_sidebar']
        );
    }
    if( array_key_exists('cws_page_sidebar_wide', $_POST) ){
    	update_post_meta(
            $post_id,
            '_cws_page_sidebar_wide',
            $_POST['cws_page_sidebar_wide']
        );
    }
    if( array_key_exists('cws_page_end_shortcode', $_POST) ){
    	update_post_meta(
            $post_id,
            '_cws_page_end_shortcode',
            $_POST['cws_page_end_shortcode']
        );
    }
    if( array_key_exists('cws_main_slider', $_POST) ){
        update_post_meta(
            $post_id,
            '_cws_main_slider',
            $_POST['cws_main_slider']
        );
    }
}
add_action('save_post', 'cws_save_postdata');

?>