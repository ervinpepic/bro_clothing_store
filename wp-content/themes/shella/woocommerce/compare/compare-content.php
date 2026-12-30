<?php global $shella_woo_ext; ?>

<i class="close_modal"></i>

<div class="compare_head">
	<h2><?php echo esc_html_x('Compare', 'Compare Modal', 'shella'); ?></h2>
	<a href="#" class="cws_compare_remove_all"><i></i><?php echo esc_html_x('REMOVE ALL', 'Compare Modal', 'shella'); ?></a>
</div>

<?php
	$global_attributes = array();

	// Get all attributes
	while( have_posts() ) : the_post();
		global $product;

		$attributes = $product->get_attributes();

		if( !empty($attributes) ){
			foreach ( $attributes as $attribute ) {
				$attr_name = wc_attribute_label( $attribute->get_name() );

				if( !in_array( $attr_name, $global_attributes) ){
					$global_attributes[] = $attr_name;
				}
			}
		}
	endwhile;
?>

<table class='cws_compare_table'>
	<tbody>
		<tr class='compare_products'>
			<td><h4><?php echo esc_html_x('Products', 'Compare Modal', 'shella'); ?></h4></td>
			<td class="spacing"></td>
			<?php $shella_woo_ext->cws_compare_content('products'); ?>
		</tr>
		<tr class='compare_description'>
			<td><h4><?php echo esc_html_x('Description', 'Compare Modal', 'shella'); ?></h4></td>
			<td class="spacing"></td>
			<?php $shella_woo_ext->cws_compare_content('description'); ?>
		</tr>
		<tr class='compare_meta'>
			<td><h4><?php echo esc_html_x('Meta', 'Compare Modal', 'shella'); ?></h4></td>
			<td class="spacing"></td>
			<?php $shella_woo_ext->cws_compare_content('meta'); ?>
		</tr>
		<tr class='compare_availability'>
			<td><h4><?php echo esc_html_x('Availability', 'Compare Modal', 'shella'); ?></h4></td>
			<td class="spacing"></td>
			<?php $shella_woo_ext->cws_compare_content('availability'); ?>
		</tr>
		<tr class='compare_sku'>
			<td><h4><?php echo esc_html_x('Sku', 'Compare Modal', 'shella'); ?></h4></td>
			<td class="spacing"></td>
			<?php $shella_woo_ext->cws_compare_content('sku'); ?>
		</tr>
		<?php foreach ($global_attributes as $global_attribute) : ?>
			<tr class='compare_attribute <?php echo esc_attr($global_attribute) ?>'>
				<td><h4><?php echo esc_html($global_attribute) ?></h4></td>
				<td class="spacing"></td>
				<?php
					while( have_posts() ) : the_post();
						global $product;

						$local_attributes = $product->get_attributes();

						echo "<td>";
							if( !empty($local_attributes) ){
								foreach ( $local_attributes as $local_attribute ) {
									$attr_name = wc_attribute_label( $local_attribute->get_name() );

									$values = array();
									if ( $local_attribute->is_taxonomy() ) {
										$attribute_taxonomy = $local_attribute->get_taxonomy_object();
										$attribute_values = wc_get_product_terms( $product->get_id(), $local_attribute->get_name(), array( 'fields' => 'all' ) );

										foreach ( $attribute_values as $attribute_value ) {
											$value_name = esc_html( $attribute_value->name );

											if ( $attribute_taxonomy->attribute_public ) {
												$values[] = '<a href="' . esc_url( get_term_link( $attribute_value->term_id, $local_attribute->get_name() ) ) . '" rel="tag">' . $value_name . '</a>';
											} else {
												$values[] = $value_name;
											}
										}
									} else {
										$values = $local_attribute->get_options();

										foreach ( $values as &$value ) {
											$value = make_clickable( esc_html( $value ) );
										}
									}

									if( $attr_name == $global_attribute ){
										echo apply_filters( 'woocommerce_attribute', wptexturize( implode( ', ', $values ) ), $local_attribute, $values );
									}
								}
							} else {
								echo esc_html_x('No ', 'Compare Modal', 'shella').esc_html($global_attribute);
							}
						echo "</td>";
					endwhile;
				?>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>