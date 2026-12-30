<?php
defined( 'ABSPATH' ) or die();

global $wp_query;

$paged = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;
$index = 1 + ( ( $paged - 1 ) * $wp_query->query_vars['posts_per_page'] );
?>

	<?php get_header() ?>

		<?php if ( have_posts() ): ?>
			<div class="content">
				<?php get_search_form() ?>

				<div class="search-results-inner">
					<?php while ( have_posts() ): the_post(); ?>
					<article class="article-search-result" id="post-<?php echo esc_attr( get_the_ID() ) ?>">
						<?php 
							ob_start();
								get_template_part( 'tmpl/post/content-featured', get_post_format() );
							$featured = ob_get_clean();

							$featured = str_replace("\n", "", $featured);
							$featured = trim($featured);

							if( !empty($featured) ) :
						?>
							<div class="result-image-wrapper">
								<?php get_template_part( 'tmpl/post/content-featured', get_post_format() ) ?>
							</div>
						<?php endif; ?>
						<div class="result-content-wrapper">
							<?php get_template_part( 'tmpl/post/content-title' ) ?>
							<?php get_template_part( 'tmpl/post/content-meta' ) ?>

							<div class="post-content">
								<?php echo shella__the_content( '200' ) ?>
							</div>
						</a>
					</article>
					<?php endwhile ?>
				</div>
			</div>
			
			<?php shella__pagination() ?>
		<?php else: ?>
			<div class="content no_results">
				<div class="img">
					<img src="<?php echo get_template_directory_uri() ?>/assets/img/no_results.png" alt="No results" />
				</div>
				<div class="info">
					<div class="search-no-results">
						<h3><?php echo esc_html_x( 'Nothing Found', 'Search form', 'shella' ) ?></h3>
						<p><?php echo esc_html_x( 'Sorry, no posts matched your criteria. Please try another search', 'Search form', 'shella' ) ?></p>
						
						<p><?php echo esc_html_x( 'You might want to consider some of our suggestions to get better results:', 'Search form', 'shella' ) ?></p>
						<ul>
							<li><?php echo esc_html_x( 'Check your spelling.', 'Search form', 'shella' ) ?></li>
							<li><?php echo esc_html_x( 'Try a similar keyword, for example: tablet instead of laptop.', 'Search form', 'shella' ) ?></li>
							<li><?php echo esc_html_x( 'Try using more than one keyword.', 'Search form', 'shella' ) ?></li>
						</ul>
					</div>
					<?php get_search_form() ?>
				</div>
			</div>
		<?php endif ?>

	<?php get_footer() ?>