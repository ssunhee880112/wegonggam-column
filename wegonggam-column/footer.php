<?php
/**
 * 공통 푸터
 *
 * @package wegonggam-column
 */

$wgg_tel = preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone' ) );
?>
</main>

<footer class="wgg-footer">
	<div class="wgg-wrap">
		<div>
			<strong><?php echo esc_html( wgg_opt( 'wgg_hospital_name' ) ); ?> 의학저널</strong>
			<p><?php echo esc_html( wgg_opt( 'wgg_biz_info' ) ); ?><br><?php echo esc_html( wgg_opt( 'wgg_address' ) ); ?> | <?php echo esc_html( wgg_opt( 'wgg_phone' ) ); ?></p>
			<small>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> WE GONGGAM. 일반적인 건강정보이며 개인별 진단을 대신하지 않습니다.</small>
		</div>
		<div class="wgg-footer__links">
			<a href="<?php echo esc_url( wgg_opt( 'wgg_home_url' ) ); ?>" target="_blank" rel="noopener">병원 공식 홈페이지 ↗</a>
			<a href="<?php echo esc_url( get_feed_link() ); ?>">RSS</a>
		</div>
	</div>
</footer>

<div class="wgg-mobile-contact">
	<a href="<?php echo esc_url( wgg_opt( 'wgg_map_url' ) ); ?>" target="_blank" rel="noopener">오시는 길</a>
	<a href="tel:<?php echo esc_attr( $wgg_tel ); ?>">전화 문의</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
