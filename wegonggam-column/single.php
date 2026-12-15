<?php
/**
 * 칼럼 상세
 *
 * @package wegonggam-column
 */

get_header();

while ( have_posts() ) :
	the_post();
	list( $main, $top ) = wgg_post_cats();
	$reviewer = wgg_reviewer();
	?>
	<article <?php post_class( 'wgg-article' ); ?>>
		<?php wgg_breadcrumb(); ?>
		<?php if ( $main ) : ?>
			<a class="wgg-article__cat" href="<?php echo esc_url( get_category_link( $main ) ); ?>"><?php echo esc_html( $main->name ); ?></a>
		<?php endif; ?>
		<h1><?php the_title(); ?></h1>
		<div class="wgg-byline">
			감수: <?php echo esc_html( $reviewer ); ?>
			· 게시 <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
			· 수정 <?php echo esc_html( get_the_modified_date( 'Y.m.d' ) ); ?>
			· 읽는 시간 약 <?php echo (int) wgg_read_time(); ?>분
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'large', array( 'class' => 'wgg-article__cover' ) ); ?>
		<?php endif; ?>

		<div class="wgg-entry">
			<?php echo wgg_toc(); // phpcs:ignore ?>
			<?php the_content(); ?>
		</div>

		<?php
		$tags = get_the_tags();
		if ( $tags ) :
			?>
			<div class="wgg-tags">
				<?php foreach ( $tags as $tag ) : ?>
					<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>">#<?php echo esc_html( $tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php wgg_doctor_box( $reviewer ); ?>

		<div class="wgg-medical-note">이 사이트의 건강정보는 일반적인 이해를 돕기 위한 자료이며, 개인별 진단과 치료를 대신하지 않습니다. 검진 대상·항목 등 제도 관련 내용은 국민건강보험공단 정책에 따라 바뀔 수 있습니다.</div>
	</article>

	<section class="wgg-related wgg-wrap">
		<h2>함께 읽을 건강칼럼</h2>
		<?php wgg_topic_chips(); ?>
		<?php
		$related = get_posts(
			array(
				'cat'            => $top ? $top->term_id : 0,
				'post__not_in'   => array( get_the_ID() ),
				'posts_per_page' => 3,
			)
		);
		if ( $related ) :
			?>
			<div class="wgg-cards">
				<?php
				foreach ( $related as $i => $rp ) {
					wgg_card( $rp->ID, $i + 1 );
				}
				?>
			</div>
		<?php endif; ?>
	</section>

	<?php wgg_visit_box(); ?>
	<?php
endwhile;

get_footer();
