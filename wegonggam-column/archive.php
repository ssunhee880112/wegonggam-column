<?php
/**
 * 카테고리·태그·날짜 목록
 *
 * @package wegonggam-column
 */

get_header();
?>

<section class="wgg-section wgg-wrap">
	<?php wgg_breadcrumb(); ?>
	<div class="wgg-section-title">
		<div>
			<span class="wgg-eyebrow">HEALTH COLUMN</span>
			<h2><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h2>
			<?php the_archive_description( '<p>', '</p>' ); ?>
		</div>
		<?php wgg_search_form(); ?>
	</div>

	<?php wgg_topic_chips(); ?>

	<?php if ( have_posts() ) : ?>
		<div class="wgg-cards">
			<?php
			$paged = max( 1, (int) get_query_var( 'paged' ) );
			$n     = ( $paged - 1 ) * (int) get_option( 'posts_per_page' );
			while ( have_posts() ) :
				the_post();
				$n++;
				wgg_card( get_the_ID(), $n );
			endwhile;
			?>
		</div>
		<?php the_posts_pagination( array( 'mid_size' => 2, 'prev_text' => '이전', 'next_text' => '다음', 'class' => 'wgg-pagination' ) ); ?>
	<?php else : ?>
		<p class="wgg-empty">이 분야의 칼럼을 준비하고 있습니다.</p>
	<?php endif; ?>
</section>

<?php
get_footer();
