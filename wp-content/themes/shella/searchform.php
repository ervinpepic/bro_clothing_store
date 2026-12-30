	<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url( '/' )); ?>">

		<?php if ( have_posts() ) : ?>
			<h3 class='success-search'><?php printf( esc_html_x( 'Your search for: "%s" revealed the following:', 'frontend', 'shella' ), get_search_query() ) ?></h3>
		<?php endif; ?>

		<div class="label">
			<span class="screen-reader-text"><?php echo esc_html_x('Search...', 'frontend', 'shella') ?></span>
	    	<input type="search" class="search-field" value="" name="s" placeholder="<?php esc_attr_e('Search...', 'shella') ?>" />
			<?php if( !empty(get_theme_mod('search_fn')) && (get_theme_mod('search_fn') == 'products') ) : ?>
				<input type="hidden" name="post_type" value="product" />
			<?php endif; ?>
	    	<button type="submit" class="search-submit">
	    		<span class='page-submit'><?php echo esc_html_x('SEARCH', 'frontend', 'shella'); ?></span>
	    	</button>
		</div>
	</form>