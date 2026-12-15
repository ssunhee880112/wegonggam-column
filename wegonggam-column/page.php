<?php
/**
 * 일반 페이지
 *
 * @package wegonggam-column
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="wgg-article">
		<h1><?php the_title(); ?></h1>
		<div class="wgg-entry"><?php the_content(); ?></div>
	</article>
	<?php
endwhile;
get_footer();
