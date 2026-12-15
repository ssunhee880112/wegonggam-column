<?php
/**
 * WE공감내과 의학칼럼 테마 기능
 *
 * @package wegonggam-column
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WGG_VERSION', '1.0.0' );

/* -------------------------------------------------------------------------
 * 1. 카테고리 구조 (= 위공감내과 홈페이지 메뉴)
 *    slug => [ 이름, 설명, [ 하위 slug => 이름 ] ]
 * ---------------------------------------------------------------------- */
function wgg_category_tree() {
	return array(
		'about'      => array( '위공감내과', '병원 소식과 진료 안내', array() ),
		'checkup'    => array(
			'건강검진센터',
			'공단검진·5대암검진·종합검진 이야기',
			array(
				'national-checkup'      => '공단검진',
				'cancer-screening'      => '5대암검진',
				'comprehensive-checkup' => '종합검진',
			),
		),
		'internal'   => array(
			'내과클리닉',
			'만성질환부터 대상포진까지, 내과 질환 바로 알기',
			array(
				'chronic'      => '만성질환',
				'respiratory'  => '호흡기질환',
				'liver'        => '간질환',
				'thyroid'      => '갑상선질환',
				'osteoporosis' => '골다공증',
				'shingles'     => '대상포진',
			),
		),
		'digestive'  => array(
			'소화기클리닉',
			'위·대장 내시경과 소화기 질환',
			array(
				'digestive-disease' => '소화기질환',
				'gastroscopy'       => '위내시경',
				'colonoscopy'       => '대장내시경',
			),
		),
		'iv-therapy' => array( '영양수액클리닉', '영양수액 바로 알기', array() ),
		'vaccine'    => array( '예방접종', '성인 예방접종 가이드', array() ),
	);
}

/** 대분류별 포인트 색상 / 아이콘 키 */
function wgg_category_style( $top_slug ) {
	$map = array(
		'about'      => array( '#EF7D22', 'hospital' ),
		'checkup'    => array( '#2E8B7A', 'checkup' ),
		'internal'   => array( '#3D6FB6', 'internal' ),
		'digestive'  => array( '#D9693B', 'digestive' ),
		'iv-therapy' => array( '#8A63B8', 'iv' ),
		'vaccine'    => array( '#4C9A3F', 'vaccine' ),
	);
	return isset( $map[ $top_slug ] ) ? $map[ $top_slug ] : array( '#EF7D22', 'hospital' );
}

/* -------------------------------------------------------------------------
 * 2. 테마 기본 설정
 * ---------------------------------------------------------------------- */
function wgg_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	add_image_size( 'wgg-card', 720, 450, true );

	register_nav_menus(
		array(
			'primary' => '상단 메뉴 (카테고리)',
			'footer'  => '하단 메뉴',
		)
	);
}
add_action( 'after_setup_theme', 'wgg_setup' );

function wgg_assets() {
	wp_enqueue_style( 'pretendard', 'https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/variable/pretendardvariable-dynamic-subset.min.css', array(), null );
	wp_enqueue_style( 'wgg-main', get_template_directory_uri() . '/assets/css/main.css', array(), WGG_VERSION );
	wp_enqueue_script( 'wgg-main', get_template_directory_uri() . '/assets/js/main.js', array(), WGG_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'wgg_assets' );

/* 불필요한 이모지 스크립트 제거 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/* -------------------------------------------------------------------------
 * 3. 테마 활성화 시 카테고리 + 상단 메뉴 자동 생성
 *    (이미 있는 카테고리/메뉴는 건드리지 않음)
 * ---------------------------------------------------------------------- */
function wgg_install_structure() {
	$tree = wgg_category_tree();
	$ids  = array();

	foreach ( $tree as $slug => $data ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( ! $term ) {
			$res = wp_insert_term( $data[0], 'category', array( 'slug' => $slug, 'description' => $data[1] ) );
			$tid = is_wp_error( $res ) ? 0 : $res['term_id'];
		} else {
			$tid = $term->term_id;
		}
		$ids[ $slug ] = array( 'id' => $tid, 'children' => array() );

		foreach ( $data[2] as $child_slug => $child_name ) {
			$child = get_term_by( 'slug', $child_slug, 'category' );
			if ( ! $child && $tid ) {
				$res = wp_insert_term( $child_name, 'category', array( 'slug' => $child_slug, 'parent' => $tid ) );
				$cid = is_wp_error( $res ) ? 0 : $res['term_id'];
			} else {
				$cid = $child ? $child->term_id : 0;
			}
			$ids[ $slug ]['children'][] = $cid;
		}
	}

	/* 메뉴 생성 */
	$menu_name = '의학칼럼 상단메뉴';
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) && ! wp_get_nav_menu_object( $menu_name ) ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( ! is_wp_error( $menu_id ) ) {
			foreach ( $ids as $top ) {
				if ( ! $top['id'] ) {
					continue;
				}
				$parent_item = wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-object-id' => $top['id'],
						'menu-item-object'    => 'category',
						'menu-item-type'      => 'taxonomy',
						'menu-item-status'    => 'publish',
					)
				);
				foreach ( $top['children'] as $cid ) {
					if ( ! $cid ) {
						continue;
					}
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-object-id' => $cid,
							'menu-item-object'    => 'category',
							'menu-item-type'      => 'taxonomy',
							'menu-item-parent-id' => $parent_item,
							'menu-item-status'    => 'publish',
						)
					);
				}
			}
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}

	/* 기본 '미분류' 대신 건강검진센터를 기본 카테고리로 */
	if ( ! empty( $ids['checkup']['id'] ) ) {
		update_option( 'default_category', $ids['checkup']['id'] );
	}
}
add_action( 'after_switch_theme', 'wgg_install_structure' );

/* -------------------------------------------------------------------------
 * 4. 사용자 정의하기(외모 > 사용자 정의하기 > 병원 정보)
 * ---------------------------------------------------------------------- */
function wgg_defaults() {
	return array(
		'wgg_hospital_name'  => '위(WE)공감내과의원',
		'wgg_home_url'       => 'https://www.wegonggam.com/pc/index.jsp',
		'wgg_phone'          => '02-712-0988',
		'wgg_phone_checkup'  => '070-4416-0988',
		'wgg_address'        => '서울 용산구 백범로 341 리첸시아 용산 307호',
		'wgg_reserve_url'    => 'https://www.wegonggam.com/pc/sub1_4.jsp',
		'wgg_kakao_url'      => '',
		'wgg_doctor_name'    => '김민정 대표원장',
		'wgg_doctor_title'   => '내과 전문의 · 소화기내시경 세부전문의',
		'wgg_doctor_career'  => '서울순천향대학교병원 소화기내과 임상교수',
		'wgg_doctor_photo'   => '',
		'wgg_hero_title'     => "공감하는 진료,\n정확한 이해에서 시작합니다.",
		'wgg_hero_desc'      => "건강검진과 위·대장내시경부터 만성질환, 예방접종까지.\n용산 위(WE)공감내과 내과 전문의가 건강 이야기를 전합니다.",
		'wgg_biz_info'       => '상호명 : 위(WE)공감내과의원 | 대표자 : 김민정 | 사업자등록번호 : 650-97-01027',
		'wgg_topline'        => '서울 용산구 백범로 341 리첸시아 용산 307호',
		'wgg_map_url'        => 'https://map.kakao.com/?q=%EC%9C%84%EA%B3%B5%EA%B0%90%EB%82%B4%EA%B3%BC',
		'wgg_hours_summary'  => '진료시간은 전화로 확인해 주세요',
		'wgg_hours_1_label'  => '',
		'wgg_hours_1'        => '',
		'wgg_hours_2_label'  => '',
		'wgg_hours_2'        => '',
		'wgg_hours_3_label'  => '',
		'wgg_hours_3'        => '',
		'wgg_hours_4_label'  => '',
		'wgg_hours_4'        => '',
		'wgg_faq_1_q'        => '위공감내과는 어디에 있나요?',
		'wgg_faq_1_a'        => '서울 용산구 백범로 341 리첸시아 용산 307호에 있습니다. 자세한 위치는 지도 보기에서 확인하실 수 있습니다.',
		'wgg_faq_2_q'        => '건강검진은 예약이 필요한가요?',
		'wgg_faq_2_a'        => '공단검진, 5대암검진, 종합검진 모두 전화로 예약하시면 대기 없이 진행할 수 있습니다. 내시경을 함께 받으실 경우 사전 준비 안내를 드립니다.',
		'wgg_faq_3_q'        => '검진 전날 무엇을 준비해야 하나요?',
		'wgg_faq_3_a'        => '검사 전 8시간 이상 금식하시고, 신분증을 지참해 주세요. 당뇨약·혈압약·항혈전제 등 복용 중인 약이 있으면 예약 시 미리 알려주세요.',
		'wgg_faq_4_q'        => '수면내시경 후 운전해도 되나요?',
		'wgg_faq_4_a'        => '진정제 영향이 남아 있을 수 있어 검사 당일에는 운전을 하실 수 없습니다. 대중교통을 이용하시거나 보호자와 함께 내원해 주세요.',
	);
}

function wgg_opt( $key ) {
	$d = wgg_defaults();
	return get_theme_mod( $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

function wgg_customize( $wp_customize ) {
	$wp_customize->add_section( 'wgg_info', array( 'title' => '병원 정보 (의학칼럼)', 'priority' => 30 ) );

	$fields = array(
		'wgg_hospital_name' => array( '병원명', 'text' ),
		'wgg_home_url'      => array( '병원 홈페이지 주소', 'url' ),
		'wgg_phone'         => array( '대표 전화', 'text' ),
		'wgg_phone_checkup' => array( '건강검진 예약 전화(없으면 비움)', 'text' ),
		'wgg_address'       => array( '주소', 'text' ),
		'wgg_reserve_url'   => array( '예약/오시는길 링크', 'url' ),
		'wgg_kakao_url'     => array( '카카오톡 상담 링크(선택)', 'url' ),
		'wgg_doctor_name'   => array( '기본 감수 의료진 이름', 'text' ),
		'wgg_doctor_title'  => array( '의료진 직함', 'text' ),
		'wgg_doctor_career' => array( '의료진 약력(한 줄)', 'text' ),
		'wgg_doctor_photo'  => array( '의료진 사진 URL(선택)', 'url' ),
		'wgg_hero_title'    => array( '메인 상단 문구 (줄바꿈 가능)', 'textarea' ),
		'wgg_hero_desc'     => array( '메인 상단 설명', 'textarea' ),
		'wgg_biz_info'      => array( '하단 사업자 정보', 'textarea' ),
		'wgg_topline'       => array( '맨 위 띠 문구(위치 안내)', 'text' ),
		'wgg_map_url'       => array( '지도 링크(카카오/네이버)', 'url' ),
		'wgg_hours_summary' => array( '진료시간 한 줄 요약', 'text' ),
	);
	for ( $i = 1; $i <= 4; $i++ ) {
		$fields[ "wgg_hours_{$i}_label" ] = array( "진료시간 {$i} - 구분 (예: 평일)", 'text' );
		$fields[ "wgg_hours_{$i}" ]       = array( "진료시간 {$i} - 시간 (예: 09:00–18:30)", 'text' );
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$fields[ "wgg_faq_{$i}_q" ] = array( "자주 묻는 질문 {$i} - 질문", 'text' );
		$fields[ "wgg_faq_{$i}_a" ] = array( "자주 묻는 질문 {$i} - 답변", 'textarea' );
	}
	$d = wgg_defaults();
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
			)
		);
		$wp_customize->add_control( $key, array( 'label' => $f[0], 'section' => 'wgg_info', 'type' => $f[1] ) );
	}
}
add_action( 'customize_register', 'wgg_customize' );

/* -------------------------------------------------------------------------
 * 5. 게시물별 감수 의료진 (편집화면 우측 박스)
 * ---------------------------------------------------------------------- */
function wgg_register_meta() {
	register_post_meta(
		'post',
		'wgg_reviewer',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'wgg_register_meta' );

function wgg_add_meta_box() {
	add_meta_box( 'wgg_reviewer_box', '감수 의료진', 'wgg_reviewer_box', 'post', 'side' );
}
add_action( 'add_meta_boxes', 'wgg_add_meta_box' );

function wgg_reviewer_box( $post ) {
	wp_nonce_field( 'wgg_reviewer', 'wgg_reviewer_nonce' );
	$v = get_post_meta( $post->ID, 'wgg_reviewer', true );
	echo '<p><input type="text" name="wgg_reviewer" value="' . esc_attr( $v ) . '" style="width:100%" placeholder="' . esc_attr( wgg_opt( 'wgg_doctor_name' ) ) . '"></p>';
	echo '<p class="description">비워두면 기본 감수 의료진(' . esc_html( wgg_opt( 'wgg_doctor_name' ) ) . ')이 표시됩니다.</p>';
}

function wgg_save_reviewer( $post_id ) {
	if ( ! isset( $_POST['wgg_reviewer_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['wgg_reviewer_nonce'] ), 'wgg_reviewer' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['wgg_reviewer'] ) ) {
		update_post_meta( $post_id, 'wgg_reviewer', sanitize_text_field( wp_unslash( $_POST['wgg_reviewer'] ) ) );
	}
}
add_action( 'save_post_post', 'wgg_save_reviewer' );

function wgg_reviewer( $post_id = null ) {
	$v = get_post_meta( $post_id ? $post_id : get_the_ID(), 'wgg_reviewer', true );
	return $v ? $v : wgg_opt( 'wgg_doctor_name' );
}

/* -------------------------------------------------------------------------
 * 6. 헬퍼
 * ---------------------------------------------------------------------- */

/** 게시물의 대표(가장 깊은) 카테고리와 최상위 카테고리 */
function wgg_post_cats( $post_id = null ) {
	$cats = get_the_category( $post_id );
	if ( empty( $cats ) ) {
		return array( null, null );
	}
	usort(
		$cats,
		function ( $a, $b ) {
			return count( get_ancestors( $b->term_id, 'category' ) ) - count( get_ancestors( $a->term_id, 'category' ) );
		}
	);
	$main = $cats[0];
	$anc  = get_ancestors( $main->term_id, 'category' );
	$top  = $anc ? get_term( end( $anc ), 'category' ) : $main;
	return array( $main, $top );
}

/** 읽는 시간(한글 기준 분당 약 500자) */
function wgg_read_time( $post_id = null ) {
	$text = wp_strip_all_tags( get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() ) );
	$len  = mb_strlen( preg_replace( '/\s+/u', '', $text ) );
	return max( 1, (int) ceil( $len / 500 ) );
}

/** 카테고리 아이콘 SVG */
function wgg_icon( $key ) {
	$icons = array(
		'hospital'  => '<path d="M12 3v6M9 6h6"/><rect x="4" y="9" width="16" height="12" rx="2"/><path d="M10 21v-4h4v4"/>',
		'checkup'   => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9zM8.5 12l2.5 2.5L16 10"/>',
		'internal'  => '<path d="M12 21s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.6-7 10-7 10z"/><path d="M8 12h2l1-2 2 4 1-2h2"/>',
		'digestive' => '<path d="M9 3v4c0 2 -3 2 -3 6s3 7 7 7 6-3 6-6-2-4-4-4-3 1-3 3"/>',
		'iv'        => '<path d="M9 3h6v9a3 3 0 0 1-6 0z"/><path d="M12 15v3M12 18c0 2 2 3 4 3"/><path d="M9 7h6"/>',
		'vaccine'   => '<path d="M18 2l4 4M20 4l-9 9M9 9l6 6M7 11l6 6-3 3-6-6zM4 20l-2 2"/>',
	);
	$p = isset( $icons[ $key ] ) ? $icons[ $key ] : $icons['hospital'];
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}

/** 카드 썸네일(대표 이미지 없으면 카테고리명 + 아이콘 + 번호 일러스트) */
function wgg_thumb( $post_id = null, $num = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( has_post_thumbnail( $post_id ) ) {
		return '<div class="wgg-card__art">' . get_the_post_thumbnail( $post_id, 'wgg-card', array( 'loading' => 'lazy' ) ) . '</div>';
	}
	list( $main, $top ) = wgg_post_cats( $post_id );
	list( , $icon ) = wgg_category_style( $top ? $top->slug : '' );
	$label = $main ? $main->name : '';
	$out   = '<div class="wgg-card__art is-auto"><span class="wgg-card__icon">' . wgg_icon( $icon ) . '</span><strong>' . esc_html( $label ) . '</strong>';
	if ( $num ) {
		$out .= '<em class="wgg-card__num">' . esc_html( sprintf( '%02d', $num ) ) . '</em>';
	}
	return $out . '</div>';
}

/** 본문 h2에 id 부여 + 목차 수집 */
function wgg_add_heading_ids( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
		return $content;
	}
	$i = 0;
	return preg_replace_callback(
		'/<h2([^>]*)>(.*?)<\/h2>/is',
		function ( $m ) use ( &$i ) {
			$i++;
			if ( preg_match( '/\sid=/', $m[1] ) ) {
				return $m[0];
			}
			return '<h2' . $m[1] . ' id="sec-' . $i . '">' . $m[2] . '</h2>';
		},
		$content
	);
}
add_filter( 'the_content', 'wgg_add_heading_ids', 20 );

function wgg_toc( $post_id = null ) {
	$content = get_post_field( 'post_content', $post_id ? $post_id : get_the_ID() );
	preg_match_all( '/<h2([^>]*)>(.*?)<\/h2>/is', $content, $m );
	if ( count( $m[2] ) < 2 ) {
		return '';
	}
	$out = '<nav class="wgg-toc" aria-label="목차"><strong class="wgg-toc__title">이 글에서 확인할 내용</strong><ol>';
	foreach ( $m[2] as $i => $h ) {
		$id   = preg_match( '/\sid="([^"]+)"/', $m[1][ $i ], $idm ) ? $idm[1] : 'sec-' . ( $i + 1 );
		$out .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( wp_strip_all_tags( $h ) ) . '</a></li>';
	}
	return $out . '</ol></nav>';
}

/** 메뉴를 아직 지정하지 않았을 때 카테고리로 메뉴 표시 */
function wgg_nav_fallback() {
	echo '<ul class="wgg-nav__list">';
	foreach ( wgg_category_tree() as $slug => $data ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( ! $t ) {
			continue;
		}
		$has = ! empty( $data[2] );
		echo '<li class="menu-item' . ( $has ? ' menu-item-has-children' : '' ) . '"><a href="' . esc_url( get_category_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
		if ( $has ) {
			echo '<ul class="sub-menu">';
			foreach ( $data[2] as $cs => $cn ) {
				$c = get_term_by( 'slug', $cs, 'category' );
				if ( $c ) {
					echo '<li class="menu-item"><a href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a></li>';
				}
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/** 빵부스러기 */
function wgg_breadcrumb() {
	echo '<nav class="wgg-crumb" aria-label="현재 위치"><a href="' . esc_url( home_url( '/' ) ) . '">홈</a>';
	if ( is_singular( 'post' ) ) {
		list( $main, $top ) = wgg_post_cats();
		if ( $top && $main && $top->term_id !== $main->term_id ) {
			echo '<span>/</span><a href="' . esc_url( get_category_link( $top ) ) . '">' . esc_html( $top->name ) . '</a>';
		}
		if ( $main ) {
			echo '<span>/</span><a href="' . esc_url( get_category_link( $main ) ) . '">' . esc_html( $main->name ) . '</a>';
		}
	} elseif ( is_category() ) {
		$cat = get_queried_object();
		foreach ( array_reverse( get_ancestors( $cat->term_id, 'category' ) ) as $aid ) {
			$a = get_term( $aid, 'category' );
			echo '<span>/</span><a href="' . esc_url( get_category_link( $a ) ) . '">' . esc_html( $a->name ) . '</a>';
		}
		echo '<span>/</span><em>' . esc_html( $cat->name ) . '</em>';
	}
	echo '</nav>';
}

/** 카드 출력 */
function wgg_card( $post_id = null, $num = 0 ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	list( $main ) = wgg_post_cats( $post_id );
	?>
	<article class="wgg-card">
		<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
			<?php echo wgg_thumb( $post_id, $num ); // phpcs:ignore ?>
			<div class="wgg-card__body">
				<?php if ( $main ) : ?>
					<small><?php echo esc_html( $main->name ); ?></small>
				<?php endif; ?>
				<h3><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<p><?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), 40, '…' ) ); ?></p>
				<div class="wgg-card__meta"><?php echo esc_html( wgg_opt( 'wgg_hospital_name' ) ); ?> · <?php echo esc_html( get_the_date( 'Y.m.d', $post_id ) ); ?></div>
			</div>
		</a>
	</article>
	<?php
}

/** 주제 칩 (전체 + 대분류, 카테고리 화면에서는 하위분류 줄 추가) */
function wgg_topic_chips() {
	$current = is_category() ? get_queried_object() : null;
	$top_id  = 0;
	if ( $current ) {
		$anc    = get_ancestors( $current->term_id, 'category' );
		$top_id = $anc ? (int) end( $anc ) : (int) $current->term_id;
	}
	echo '<div class="wgg-topics"><a class="wgg-chip' . ( $current ? '' : ' is-active' ) . '" href="' . esc_url( home_url( '/#journal' ) ) . '">전체 칼럼</a>';
	foreach ( wgg_category_tree() as $slug => $data ) {
		$t = get_term_by( 'slug', $slug, 'category' );
		if ( $t ) {
			echo '<a class="wgg-chip' . ( $top_id === (int) $t->term_id ? ' is-active' : '' ) . '" href="' . esc_url( get_category_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>';
		}
	}
	echo '</div>';
	if ( $top_id ) {
		$children = get_terms( array( 'taxonomy' => 'category', 'parent' => $top_id, 'hide_empty' => false ) );
		if ( $children && ! is_wp_error( $children ) ) {
			echo '<div class="wgg-subtopics">';
			foreach ( $children as $c ) {
				echo '<a class="' . ( (int) $current->term_id === (int) $c->term_id ? 'is-active' : '' ) . '" href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . ' <span>' . (int) $c->count . '</span></a>';
			}
			echo '</div>';
		}
	}
}

/** 검색폼 */
function wgg_search_form() {
	?>
	<form class="wgg-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="wgg-s">건강칼럼 검색</label>
		<input id="wgg-s" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="궁금한 증상이나 검사를 검색하세요">
		<button type="submit">검색</button>
	</form>
	<?php
}

/** 진료시간 행 목록 */
function wgg_hours_rows() {
	$rows = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$l = wgg_opt( "wgg_hours_{$i}_label" );
		$v = wgg_opt( "wgg_hours_{$i}" );
		if ( $l && $v ) {
			$rows[ $l ] = $v;
		}
	}
	return $rows;
}

/** 내원 안내 박스 (메인 하단 / 글 하단 공용) */
function wgg_visit_box() {
	$tel  = preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone' ) );
	$rows = wgg_hours_rows();
	?>
	<section id="visit" class="wgg-wrap">
		<div class="wgg-visit">
			<div>
				<span class="wgg-eyebrow">VISIT WE GONGGAM</span>
				<h2>가까운 곳에서 만나는<br><?php echo esc_html( wgg_opt( 'wgg_hospital_name' ) ); ?></h2>
				<p><?php echo esc_html( wgg_opt( 'wgg_address' ) ); ?></p>
				<div class="wgg-actions">
					<a class="wgg-button" href="tel:<?php echo esc_attr( $tel ); ?>">진료 <?php echo esc_html( wgg_opt( 'wgg_phone' ) ); ?></a>
					<?php if ( wgg_opt( 'wgg_phone_checkup' ) ) : ?>
						<a class="wgg-button is-accent" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', wgg_opt( 'wgg_phone_checkup' ) ) ); ?>">건강검진 예약 <?php echo esc_html( wgg_opt( 'wgg_phone_checkup' ) ); ?></a>
					<?php endif; ?>
					<a class="wgg-button is-outline" href="<?php echo esc_url( wgg_opt( 'wgg_map_url' ) ); ?>" target="_blank" rel="noopener">지도 보기 ↗</a>
				</div>
			</div>
			<?php if ( $rows ) : ?>
				<dl class="wgg-hours">
					<?php foreach ( $rows as $l => $v ) : ?>
						<dt><?php echo esc_html( $l ); ?></dt><dd><?php echo esc_html( $v ); ?></dd>
					<?php endforeach; ?>
				</dl>
			<?php else : ?>
				<div class="wgg-hours is-empty">
					<p><?php echo esc_html( wgg_opt( 'wgg_hours_summary' ) ); ?></p>
					<a href="tel:<?php echo esc_attr( $tel ); ?>">진료 문의 <?php echo esc_html( wgg_opt( 'wgg_phone' ) ); ?> →</a>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** 글 하단 감수 의료진 박스 */
function wgg_doctor_box( $name = '' ) {
	$name  = $name ? $name : wgg_opt( 'wgg_doctor_name' );
	$photo = wgg_opt( 'wgg_doctor_photo' );
	?>
	<div class="wgg-doctor">
		<?php if ( $photo ) : ?>
			<img class="wgg-doctor__photo" src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $name ); ?>">
		<?php endif; ?>
		<div>
			<small>이 글의 감수</small>
			<strong><?php echo esc_html( $name ); ?></strong>
			<?php if ( $name === wgg_opt( 'wgg_doctor_name' ) ) : ?>
				<p><?php echo esc_html( wgg_opt( 'wgg_doctor_title' ) ); ?> · <?php echo esc_html( wgg_opt( 'wgg_doctor_career' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * 7. SEO: 구조화 데이터 / 메타 설명
 * ---------------------------------------------------------------------- */
function wgg_head_meta() {
	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		$desc = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post ) ), 60, '' );
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:type" content="article">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( get_the_title( $post ) ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:url" content="' . esc_url( get_permalink( $post ) ) . '">' . "\n";
		if ( has_post_thumbnail( $post ) ) {
			echo '<meta property="og:image" content="' . esc_url( get_the_post_thumbnail_url( $post, 'large' ) ) . '">' . "\n";
		}
		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'MedicalWebPage',
			'headline'      => get_the_title( $post ),
			'description'   => $desc,
			'datePublished' => get_the_date( 'c', $post ),
			'dateModified'  => get_the_modified_date( 'c', $post ),
			'reviewedBy'    => array( '@type' => 'Physician', 'name' => wgg_reviewer( $post->ID ) ),
			'publisher'     => array(
				'@type'     => 'MedicalClinic',
				'name'      => wgg_opt( 'wgg_hospital_name' ),
				'telephone' => wgg_opt( 'wgg_phone' ),
				'address'   => wgg_opt( 'wgg_address' ),
				'url'       => wgg_opt( 'wgg_home_url' ),
			),
			'mainEntityOfPage' => get_permalink( $post ),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	} elseif ( is_home() || is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( wgg_opt( 'wgg_hero_desc' ) ) . '">' . "\n";
	} elseif ( is_category() ) {
		$d = category_description();
		if ( $d ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $d ) ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'wgg_head_meta', 5 );

/* 편집기에서 고를 수 있는 블록 스타일 (블록 선택 > 스타일) */
function wgg_block_styles() {
	register_block_style( 'core/paragraph', array( 'name' => 'wgg-callout', 'label' => '안내 박스' ) );
	register_block_style( 'core/paragraph', array( 'name' => 'wgg-callout-warn', 'label' => '주의 박스' ) );
	register_block_style( 'core/group', array( 'name' => 'wgg-summary', 'label' => '핵심 요약 박스' ) );
	register_block_style( 'core/list', array( 'name' => 'wgg-check', 'label' => '체크리스트' ) );
	register_block_style( 'core/list', array( 'name' => 'wgg-steps', 'label' => '단계(번호)' ) );
}
add_action( 'init', 'wgg_block_styles' );

/* 목록 제목의 '카테고리:' 접두어 제거 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/* 발췌 길이 */
add_filter(
	'excerpt_length',
	function () {
		return 60;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/* REST API 응답에 카테고리명·썸네일·감수자 추가 (병원 홈페이지 위젯용) */
function wgg_rest_fields() {
	register_rest_field(
		'post',
		'wgg_card',
		array(
			'get_callback' => function ( $p ) {
				list( $main, $top ) = wgg_post_cats( $p['id'] );
				list( $color ) = wgg_category_style( $top ? $top->slug : '' );
				return array(
					'category' => $main ? $main->name : '',
					'color'    => $color,
					'thumb'    => has_post_thumbnail( $p['id'] ) ? get_the_post_thumbnail_url( $p['id'], 'wgg-card' ) : '',
					'reviewer' => wgg_reviewer( $p['id'] ),
					'excerpt'  => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $p['id'] ) ), 30, '…' ),
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'wgg_rest_fields' );
