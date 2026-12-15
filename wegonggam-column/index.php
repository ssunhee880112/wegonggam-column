<?php
/**
 * 칼럼 메인 (레이디유 저널형 구성)
 * 1) 칼럼 목록 + 검색 + 주제칩  2) 소개 배너  3) 위치·진료시간·연락처
 * 4) 분야별 안내  5) 자주 묻는 질문  6) 내원 안내
 *
 * @package wegonggam-column
 */

get_header();
$paged = max( 1, (int) get_query_var( 'paged' ) );
$tel   = preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone' ) );
?>

<section id="journal" class="wgg-section wgg-wrap">
	<div class="wgg-section-title">
		<div>
			<span class="wgg-eyebrow">HEALTH COLUMN</span>
			<h2>WE공감 의학칼럼</h2>
			<p>궁금했던 건강 이야기, 진료 분야별로 살펴보세요.</p>
		</div>
		<?php wgg_search_form(); ?>
	</div>

	<?php wgg_topic_chips(); ?>

	<?php if ( have_posts() ) : ?>
		<div class="wgg-cards">
			<?php
			$n = ( $paged - 1 ) * (int) get_option( 'posts_per_page' );
			while ( have_posts() ) :
				the_post();
				$n++;
				wgg_card( get_the_ID(), $n );
			endwhile;
			?>
		</div>
		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 2,
				'prev_text' => '이전',
				'next_text' => '다음',
				'class'     => 'wgg-pagination',
			)
		);
		?>
	<?php else : ?>
		<p class="wgg-empty">아직 등록된 칼럼이 없습니다.</p>
	<?php endif; ?>
</section>

<?php if ( 1 === $paged ) : ?>

<section class="wgg-hero">
	<div class="wgg-wrap wgg-hero__grid">
		<div>
			<span class="wgg-eyebrow">WE GONGGAM · HEALTH JOURNAL</span>
			<h1><?php echo nl2br( esc_html( wgg_opt( 'wgg_hero_title' ) ) ); ?></h1>
			<p><?php echo nl2br( esc_html( wgg_opt( 'wgg_hero_desc' ) ) ); ?></p>
			<div class="wgg-actions">
				<a class="wgg-button" href="#journal">의학칼럼 읽기 →</a>
				<a class="wgg-button is-outline" href="#visit">진료시간 · 오시는 길</a>
			</div>
			<p class="wgg-hero__note">건강검진 · 위대장내시경 · 내과 질환 건강정보</p>
		</div>
	</div>
</section>

<div class="wgg-info-strip">
	<div class="wgg-wrap wgg-info-grid">
		<div><small>LOCATION</small><p><?php echo esc_html( wgg_opt( 'wgg_address' ) ); ?></p></div>
		<div><small>HOURS</small><p><?php echo esc_html( wgg_opt( 'wgg_hours_summary' ) ); ?></p></div>
		<div><small>CONTACT</small><p><a href="tel:<?php echo esc_attr( $tel ); ?>">진료 문의 <?php echo esc_html( wgg_opt( 'wgg_phone' ) ); ?> →</a>
			<?php if ( wgg_opt( 'wgg_phone_checkup' ) ) : ?>
				<br><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone_checkup' ) ) ); ?>">건강검진 예약 <?php echo esc_html( wgg_opt( 'wgg_phone_checkup' ) ); ?> →</a>
			<?php endif; ?>
		</p></div>
	</div>
</div>

<section class="wgg-guides wgg-section">
	<div class="wgg-wrap">
		<span class="wgg-eyebrow">EXPLORE BY TOPIC</span>
		<div class="wgg-section-title"><h2>어떤 정보가 궁금하신가요?</h2></div>
		<div class="wgg-guide-grid">
			<?php
			$g = 0;
			foreach ( wgg_category_tree() as $slug => $data ) :
				$term = get_term_by( 'slug', $slug, 'category' );
				if ( ! $term ) {
					continue;
				}
				$g++;
				list( , $icon ) = wgg_category_style( $slug );
				?>
				<div class="wgg-guide-item">
					<span class="wgg-eyebrow"><?php echo esc_html( sprintf( '%02d', $g ) ); ?> / HEALTH GUIDE</span>
					<h3><span class="wgg-guide-item__icon"><?php echo wgg_icon( $icon ); // phpcs:ignore ?></span><?php echo esc_html( $term->name ); ?></h3>
					<p><?php echo esc_html( $data[1] ); ?></p>
					<?php if ( $data[2] ) : ?>
						<p class="wgg-guide-item__subs"><?php echo esc_html( implode( ' · ', $data[2] ) ); ?></p>
					<?php endif; ?>
					<a class="wgg-text-link" href="<?php echo esc_url( get_category_link( $term ) ); ?>">분야별 칼럼 읽기 →</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="wgg-section wgg-wrap">
	<div class="wgg-faq">
		<div>
			<span class="wgg-eyebrow">QUICK ANSWERS</span>
			<h2>방문 전,<br>자주 묻는 질문</h2>
			<p>검진과 진료 준비에 필요한 정보를 확인하세요.</p>
		</div>
		<div>
			<?php
			for ( $i = 1; $i <= 4; $i++ ) :
				$q = wgg_opt( "wgg_faq_{$i}_q" );
				$a = wgg_opt( "wgg_faq_{$i}_a" );
				if ( ! $q || ! $a ) {
					continue;
				}
				?>
				<details>
					<summary><?php echo esc_html( $q ); ?></summary>
					<p><?php echo esc_html( $a ); ?></p>
				</details>
			<?php endfor; ?>
		</div>
	</div>
</section>

<?php wgg_visit_box(); ?>

<?php endif; ?>

<?php
get_footer();
