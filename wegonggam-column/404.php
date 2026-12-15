<?php
/**
 * 404
 *
 * @package wegonggam-column
 */

get_header();
?>
<section class="wgg-section wgg-wrap wgg-404">
	<span class="wgg-eyebrow">404</span>
	<h1>페이지를 찾을 수 없습니다</h1>
	<p>주소가 바뀌었거나 삭제된 칼럼일 수 있습니다.</p>
	<a class="wgg-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">칼럼 메인으로 →</a>
</section>
<?php
get_footer();
