<?php
/**
 * 검색 결과
 *
 * @package wegonggam-column
 */

get_header();
?>
<section class="wgg-section wgg-wrap">
	<div class="wgg-section-title">
		<div>
			<span class="wgg-eyebrow">SEARCH</span>
			<h2>‘<?php echo esc_html( get_search_query() ); ?>’ 검색 결과</h2>
			<p>총 <?php echo (int) $wp_query->found_posts; ?>개의 칼럼</p>
		</div>
		<?php wgg_search_form(); ?>
	</div>
	<?php wgg_topic_chips(); ?>
	<?php if ( have_posts() ) : ?>
		<div class="wgg-cards">
			<?php
			$n = 0;
			while ( have_posts() ) :
				the_post();
				if ( 'post' === get_post_type() ) {
					$n++;
					wgg_card( get_the_ID(), $n );
				}
			endwhile;
			?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => '이전', 'next_text' => '다음', 'class' => 'wgg-pagination' ) ); ?>
	<?php else : ?>
		<p class="wgg-empty">검색 결과가 없습니다. 다른 단어로 검색해 보세요.</p>
	<?php endif; ?>
</section>
<?php
get_footer();
