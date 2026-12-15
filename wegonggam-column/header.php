<?php
/**
 * 공통 헤더
 *
 * @package wegonggam-column
 */

$wgg_tel = preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="wgg-skip" href="#main">본문 바로가기</a>

<div class="wgg-topline">
	<div class="wgg-wrap">
		<span><?php echo esc_html( wgg_opt( 'wgg_topline' ) ); ?></span>
		<a class="wgg-place" href="<?php echo esc_url( wgg_opt( 'wgg_map_url' ) ); ?>" target="_blank" rel="noopener">
			<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.3-7-11.5A7 7 0 0 1 19 9.5C19 14.7 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
			병원 찾아오시는 길 <span aria-hidden="true">↗</span>
		</a>
	</div>
</div>

<header class="wgg-header">
	<div class="wgg-wrap wgg-head">
		<a class="wgg-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( get_theme_mod( 'custom_logo' ), 'full', false, array( 'class' => 'wgg-brand__img' ) ); ?>
			<?php else : ?>
				<img class="wgg-brand__img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png' ); ?>" width="190" height="50" alt="<?php echo esc_attr( wgg_opt( 'wgg_hospital_name' ) ); ?>">
			<?php endif; ?>
			<small>MEDICAL JOURNAL</small>
		</a>

		<button class="wgg-menu-toggle" type="button" aria-expanded="false" aria-controls="wgg-nav">메뉴</button>

		<nav id="wgg-nav" class="wgg-nav" aria-label="칼럼 분야">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'wgg-nav__list',
					'depth'          => 2,
					'fallback_cb'    => 'wgg_nav_fallback',
				)
			);
			?>
			<a class="wgg-nav__home" href="<?php echo esc_url( wgg_opt( 'wgg_home_url' ) ); ?>" target="_blank" rel="noopener">병원 홈페이지 ↗</a>
			<a class="wgg-call" href="tel:<?php echo esc_attr( $wgg_tel ); ?>"><?php echo esc_html( wgg_opt( 'wgg_phone' ) ); ?></a>
		</nav>
	</div>
</header>

<main id="main">
