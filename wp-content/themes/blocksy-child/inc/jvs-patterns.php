<?php
/**
 * JVS Gutenberg Block Patterns — keeps Banner, Trust Bar, Solutions, Process & CTA editable in Gutenberg.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'jvs', array(
			'label' => 'JVS B2B',
		) );
	}

	$hero_img      = jvs_upload_url( 'MHTT-IPRO65.jpg' );
	$edu_img       = jvs_upload_url( 'ricoh-he-sinh-thai-van-phong-thong-minh.webp' );
	$meeting_img   = jvs_upload_url( 'ricoh-im-series-van-phong-so.webp' );
	$scan_img      = jvs_upload_url( 'ricoh-so-hoa-ho-so-hanh-chinh.webp' );
	$camera_img    = jvs_upload_url( 'camera-grundig-dome.png' );
	$shop_url      = esc_url( home_url( '/san-pham/' ) );
	$solutions_url = esc_url( home_url( '/giai-phap/' ) );
	$contact_url   = esc_url( home_url( '/lien-he/' ) );
	$quote_url     = $contact_url;

	$hero_html = '<!-- wp:html -->
<section class="jvs-hero">
	<div class="jvs-container">
		<div class="jvs-hero__grid">
			<div class="jvs-hero__main">
				<div class="jvs-hero__content">
					<h1 class="jvs-hero__title">Thiết bị công nghệ cho trường học và doanh nghiệp</h1>
					<p class="jvs-hero__desc">Tư vấn, cung cấp, lắp đặt và hỗ trợ kỹ thuật đồng bộ theo nhu cầu thực tế.</p>
					<a class="jvs-btn jvs-btn--primary" href="' . $shop_url . '">Khám phá sản phẩm</a>
				</div>
				<div class="jvs-hero__media">
					<img src="' . $hero_img . '" alt="Màn hình tương tác thông minh JVS">
				</div>
			</div>
			<div class="jvs-hero__side">
				<a class="jvs-hero__card" href="' . $solutions_url . '#giao-duc">
					<div>
						<h2 class="jvs-hero__card-title">Giải pháp giáo dục</h2>
						<span class="jvs-hero__card-link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-hero__card-media">
						<img src="' . $edu_img . '" alt="Giải pháp giáo dục JVS">
					</div>
				</a>
				<a class="jvs-hero__card" href="' . $solutions_url . '#phong-hop">
					<div>
						<h2 class="jvs-hero__card-title">Giải pháp phòng họp</h2>
						<span class="jvs-hero__card-link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-hero__card-media">
						<img src="' . $meeting_img . '" alt="Giải pháp phòng họp JVS">
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
<!-- /wp:html -->';

	register_block_pattern( 'jvs/hero-bento', array(
		'title'       => 'JVS - Banner Bento (1 lớn + 2 nhỏ)',
		'categories'  => array( 'jvs' ),
		'content'     => $hero_html,
	) );

	$trust_html = '<!-- wp:html -->
<section class="jvs-trust" aria-label="Cam kết dịch vụ JVS">
	<div class="jvs-container">
		<div class="jvs-trust__grid">
			<div class="jvs-trust__item">
				<span class="jvs-trust__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
				</span>
				<div>
					<h3 class="jvs-trust__title">Phân phối chính hãng</h3>
					<p class="jvs-trust__desc">Đầy đủ chứng từ CO/CQ</p>
				</div>
			</div>
			<div class="jvs-trust__item">
				<span class="jvs-trust__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
				</span>
				<div>
					<h3 class="jvs-trust__title">Giải pháp trọn gói</h3>
					<p class="jvs-trust__desc">Tư vấn đến lắp đặt</p>
				</div>
			</div>
			<div class="jvs-trust__item">
				<span class="jvs-trust__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/></svg>
				</span>
				<div>
					<h3 class="jvs-trust__title">Kinh nghiệm triển khai</h3>
					<p class="jvs-trust__desc">Trường học &amp; doanh nghiệp</p>
				</div>
			</div>
			<div class="jvs-trust__item">
				<span class="jvs-trust__icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
				</span>
				<div>
					<h3 class="jvs-trust__title">Hỗ trợ kỹ thuật</h3>
					<p class="jvs-trust__desc">Bảo hành &amp; bảo trì tận nơi</p>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- /wp:html -->';

	register_block_pattern( 'jvs/trust-bar', array(
		'title'      => 'JVS - Dải 4 cam kết',
		'categories' => array( 'jvs' ),
		'content'    => $trust_html,
	) );

	$solutions_html = '<!-- wp:html -->
<section class="jvs-section jvs-solutions" aria-labelledby="jvs-solutions-heading">
	<div class="jvs-container">
		<div class="jvs-section-head">
			<h2 id="jvs-solutions-heading" class="jvs-section-title">Giải pháp theo nhu cầu</h2>
			<a class="jvs-link-more" href="' . $solutions_url . '">Xem tất cả giải pháp &rarr;</a>
		</div>
		<div class="jvs-solutions__grid">
			<a class="jvs-solution-card" href="' . $solutions_url . '#giao-duc">
				<div class="jvs-solution-card__media">
					<img src="' . $edu_img . '" alt="Giải pháp giáo dục" loading="lazy">
				</div>
				<div class="jvs-solution-card__body">
					<h3 class="jvs-solution-card__title">Giáo dục</h3>
					<p class="jvs-solution-card__desc">Phòng học tương tác thông minh và thiết bị STEM đồng bộ.</p>
					<span class="jvs-solution-card__link">Xem giải pháp &rarr;</span>
				</div>
			</a>
			<a class="jvs-solution-card" href="' . $solutions_url . '#phong-hop">
				<div class="jvs-solution-card__media">
					<img src="' . $meeting_img . '" alt="Giải pháp phòng họp" loading="lazy">
				</div>
				<div class="jvs-solution-card__body">
					<h3 class="jvs-solution-card__title">Phòng họp</h3>
					<p class="jvs-solution-card__desc">Hội nghị truyền hình trực tuyến và trình chiếu không dây.</p>
					<span class="jvs-solution-card__link">Xem giải pháp &rarr;</span>
				</div>
			</a>
			<div class="jvs-solutions__stack">
				<a class="jvs-solution-mini" href="' . $solutions_url . '#so-hoa-tai-lieu">
					<div class="jvs-solution-mini__body">
						<h3 class="jvs-solution-mini__title">Số hóa tài liệu</h3>
						<p class="jvs-solution-mini__desc">Giải pháp quét và lưu trữ hồ sơ hiệu quả.</p>
						<span class="jvs-solution-mini__link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-solution-mini__media">
						<img src="' . $scan_img . '" alt="Số hóa tài liệu" loading="lazy">
					</div>
				</a>
				<a class="jvs-solution-mini" href="' . $solutions_url . '#camera-giam-sat">
					<div class="jvs-solution-mini__body">
						<h3 class="jvs-solution-mini__title">Camera giám sát</h3>
						<p class="jvs-solution-mini__desc">An ninh tập trung cho trường học và tòa nhà.</p>
						<span class="jvs-solution-mini__link">Xem giải pháp &rarr;</span>
					</div>
					<div class="jvs-solution-mini__media">
						<img src="' . $camera_img . '" alt="Camera giám sát" loading="lazy">
					</div>
				</a>
			</div>
		</div>
	</div>
</section>
<!-- /wp:html -->';

	register_block_pattern( 'jvs/solutions-grid', array(
		'title'      => 'JVS - Giải pháp theo nhu cầu',
		'categories' => array( 'jvs' ),
		'content'    => $solutions_html,
	) );

	$cta_html = '<!-- wp:html -->
<section class="jvs-cta" aria-labelledby="jvs-cta-heading">
	<div class="jvs-container">
		<div class="jvs-cta__inner">
			<div>
				<h2 id="jvs-cta-heading" class="jvs-cta__title">Bạn cần tư vấn thiết bị hoặc giải pháp phù hợp?</h2>
				<p class="jvs-cta__desc">Đội ngũ kỹ sư JVS sẵn sàng khảo sát và gửi báo giá chi tiết theo nhu cầu đơn vị.</p>
			</div>
			<div class="jvs-cta__actions">
				<a class="jvs-btn jvs-btn--white" href="' . $quote_url . '">Yêu cầu báo giá</a>
				<a class="jvs-btn jvs-btn--outline-white" href="' . $contact_url . '">Liên hệ tư vấn</a>
			</div>
		</div>
	</div>
</section>
<!-- /wp:html -->';

	register_block_pattern( 'jvs/cta-band', array(
		'title'      => 'JVS - Dải liên hệ nền đỏ',
		'categories' => array( 'jvs' ),
		'content'    => $cta_html,
	) );
} );
