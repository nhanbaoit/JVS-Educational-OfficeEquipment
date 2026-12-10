<?php
/**
 * Homepage hero with editable copy, calls to action and project image.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$settings = jvs_get_home_settings();
$hero = $settings['hero'];
$image_url = $hero['image'];

if ($image_url === content_url('/uploads/2026/12/Ricoh-A6510.jpg')) {
	$image_url = content_url('/uploads/2026/12/jvs-du-an-tieu-hoc-hoang-van-thu.jpg');
}
?>
<section class="jvs-hero jvs-hero--feature jvs-hero--atmospheric" aria-labelledby="jvs-hero-title">
	<?php if ($image_url) : ?>
		<div class="jvs-hero__backdrop" aria-hidden="true">
			<img src="<?php echo esc_url($image_url); ?>" alt="" fetchpriority="high">
		</div>
	<?php endif; ?>
	<div class="jvs-hero__overlay" aria-hidden="true"></div>
	<div class="jvs-container jvs-hero__atmospheric-inner">
		<div class="jvs-hero__content">
			<span class="jvs-hero__eyebrow">Giải pháp thiết bị B2B &amp; Giáo dục</span>
			<h1 class="jvs-hero__title" id="jvs-hero-title"><?php echo esc_html($hero['title']); ?></h1>
			<p class="jvs-hero__desc"><?php echo esc_html($hero['desc']); ?></p>
			<div class="jvs-hero__actions">
				<a class="jvs-btn jvs-btn--primary" href="<?php echo esc_url($hero['btn_url']); ?>">
					<?php echo esc_html($hero['btn_text']); ?>
				</a>
				<a class="jvs-btn jvs-hero__secondary" href="<?php echo esc_url($hero['side1_url'] ?: home_url('/giai-phap/')); ?>">
					Xem giải pháp
				</a>
			</div>
			<div class="jvs-hero__stats" aria-label="Năng lực nổi bật">
				<div class="jvs-hero__stat">
					<strong>15+ năm</strong>
					<span>Kinh nghiệm triển khai</span>
				</div>
				<div class="jvs-hero__stat">
					<strong>430+ thiết bị</strong>
					<span>Phân phối chính hãng</span>
				</div>
				<div class="jvs-hero__stat">
					<strong>500+ dự án</strong>
					<span>Trường học &amp; Doanh nghiệp</span>
				</div>
			</div>
		</div>
	</div>
</section>

