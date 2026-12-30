<?php
/**
 * CWS Icon List Widget Class
 */

class CWS_Icon_List extends WP_Widget {
	public function __construct() {
		$widget_options = array( 
		  'classname' => 'cws_icon_list',
		  'description' => esc_html_x('Displays custom "CWS Icon List" widget', 'Widget CWS Icon List', 'shella'),
		);

		parent::__construct( 'cws_icon_list', 'CWS Icon List', $widget_options );
	}

	/**
	 * Outputs the content of the widget
	 *
	 * @param array $args
	 * @param array $instance
	 */
	public function widget( $args, $instance ){
		$needle = array( '">', "'>" );
		$args['before_widget'] = str_replace($needle, ' cws-icon-list">', $args['before_widget']);

		echo $args['before_widget'];
		if( !empty( $instance['title'] ) ){
			echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
		}
		echo "<div class='content_wrapper'>";
			if( !empty( $instance['icon'] ) ){
				echo '<i class="flaticon-'.esc_attr($instance["icon"]).'"></i>';
			}
			if( !empty( $instance['description'] ) ){
				echo "<div class='description'>";
					echo $instance["description"];
				echo "</div>";
			}
		echo "</div>";
		echo $args['after_widget'];
	}

	/**
	 * Outputs the options form on admin
	 *
	 * @param array $instance The widget options
	 */
	public function form( $instance ){
		$icons = cws_get_all_flaticon_icons();
		$title = !empty( $instance['title'] ) ? $instance['title'] : '';
		$icon = !empty( $instance['icon'] ) ? $instance['icon'] : '';
		$description = !empty( $instance['description'] ) ? $instance['description'] : '';
		?>

		<div class='widget-row'>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">
				<?php echo esc_html_x( 'Title:', 'Widget CWS Icon List', 'shella' ); ?>
			</label>
			<div class="widget-inner-content">
				<input class="widefat" id="<?php echo esc_attr( $this->get_field_id('title') ); ?>" name="<?php echo esc_attr( $this->get_field_name('title') ); ?>" type="text" value="<?php echo esc_attr($title); ?>" />
			</div>
		</div>
		<div class='widget-row'>
			<label for="<?php echo esc_attr( $this->get_field_id( 'icon' ) ); ?>">
				<?php echo esc_html_x( 'Icon:', 'Widget CWS Icon List', 'shella' ); ?>
			</label>
			<div class="widget-inner-content">
				<input hidden class="widefat" id="<?php echo esc_attr( $this->get_field_id('icon') ); ?>" name="<?php echo esc_attr( $this->get_field_name('icon') ); ?>" type="text" value="<?php echo esc_attr($icon); ?>" />
				<div class="sneaky-select">
					<div class="sneaky-selected"></div>
					<div class="sneaky-items-list">
						<?php foreach ($icons as $value) {
							echo "<div class='sneaky-item' data-value='".$value."'><i class='flaticon-".$value."'></i>- ".$value."</div>";
						} ?>
					</div>
				</div>
			</div>
		</div>
		<div class='widget-row'>
	    	<label for="<?php echo esc_attr( $this->get_field_id( 'description' ) ) ?>">
				<?php echo esc_html_x( 'Description:', 'Widget CWS Icon List', 'shella' ); ?>
			</label>
			<div class="widget-inner-content">
				<input type="text" hidden class="widefat hidden textarea" name="<?php echo $this->get_field_name( 'description' ); ?>" id="<?php echo esc_attr( $this->get_field_id('description') ) ?>" value="<?php echo esc_attr($description); ?>" />
		    	<textarea rows="3" class="widget_textarea_control"><?php echo $description ?></textarea>
	    	</div>
	    </div>

		<?php
	}

	/**
	 * Processing widget options on save
	 *
	 * @param array $new_instance The new options
	 * @param array $old_instance The previous options
	 *
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$instance = array();

		$instance['title'] = ( !empty($new_instance['title']) ) ? sanitize_text_field( $new_instance['title'] ) : '';
		$instance['icon'] = ( !empty($new_instance['icon']) ) ? sanitize_text_field( $new_instance['icon'] ) : '';
		$instance['description'] = ( !empty($new_instance['description']) ) ? $new_instance['description'] : '';

		return $instance;
	}
}




?>