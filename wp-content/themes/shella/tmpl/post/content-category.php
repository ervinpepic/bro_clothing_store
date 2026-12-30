<?php
defined( 'ABSPATH' ) or die();
?>

	<?php								
		$post_cats = get_the_category();
		$uniq_cats = array();

		foreach( $post_cats as $cat ){
			if( $cat->slug != 'uncategorized' ){
				$uniq_cats[] = $cat->term_id;
			}
		};

		if( !empty($uniq_cats) ){
			echo '<div class="post-categories">';
				foreach ($uniq_cats as $key) {
					echo'<a href="'.get_category_link($key).'" rel="category tag">'.get_cat_name($key).'</a> ';
				}
			echo '</div>';			
		}
	?>