<?php
/**
 * Template for the Solutions page (/giai-phap/).
 *
 * Reuses shared JVS header, footer, and existing jvs_get_home_settings() data.
 * Layout and sections follow the approved /giai-phap/ desktop mockup.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_contact_url = home_url('/lien-he/');
$jvs_projects_url = home_url('/du-an/');

$jvs_solutions = jvs_content_cards('solutions');

$jvs_related_projects = jvs_content_cards('related');

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page">Giải pháp</span>
			</nav>
			<h1 class="jvs-h1">Giải pháp công nghệ theo nhu cầu</h1>
			<p class="jvs-lead">Lựa chọn mô hình triển khai phù hợp cho trường học, phòng họp doanh nghiệp, lưu trữ số và an ninh tòa nhà.</p>
		</div>
	</section>

	<section class="jvs-section jvs-bg-white" aria-label="Các nhóm giải pháp">
		<div class="jvs-container">
			<div class="jvs-bento-2-2">
				<?php foreach (array_slice($jvs_solutions, 0, 2) as $sol) :
				?>
					<article class="jvs-card jvs-card-low jvs-card--interactive">
						<div class="jvs-aspect-4-3">
							<img src="<?php echo esc_url($sol['image']); ?>" alt="<?php echo esc_attr($sol['alt']); ?>" class="jvs-img-cover">
						</div>
						<div class="jvs-card-pad-lg jvs-card-body-flex">
							<div style="display: flex; flex-direction: column; gap: 8px;">
								<h2 class="jvs-h2"><?php echo esc_html($sol['title']); ?></h2>
								<p class="jvs-muted"><?php echo esc_html($sol['desc']); ?></p>
							</div>
							<a href="<?php echo esc_url($sol['url']); ?>" class="jvs-link">Xem giải pháp &rarr;</a>
						</div>
					</article>
				<?php endforeach; ?>

				<div class="jvs-bento-stack">
					<?php foreach (array_slice($jvs_solutions, 2) as $sol) :
					?>
						<article class="jvs-card jvs-card-low jvs-card-horiz jvs-card--interactive">
							<div class="jvs-horiz-media">
								<img src="<?php echo esc_url($sol['image']); ?>" alt="<?php echo esc_attr($sol['alt']); ?>" class="jvs-img-cover">
							</div>
							<div class="jvs-card-pad jvs-card-body-flex">
								<div>
									<h2 class="jvs-h3"><?php echo esc_html($sol['title']); ?></h2>
									<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($sol['desc']); ?></p>
								</div>
								<a href="<?php echo esc_url($sol['url']); ?>" class="jvs-link">Xem giải pháp &rarr;</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-related-projects-heading">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 id="jvs-related-projects-heading" class="jvs-h2">Công trình liên quan</h2>
				<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link">Xem tất cả dự án &rarr;</a>
			</div>

			<div class="jvs-grid-3">
				<?php foreach ($jvs_related_projects as $proj) : ?>
					<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-card">
						<div class="jvs-aspect-video">
							<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
						</div>
						<div class="jvs-card-pad">
							<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
							<h3 class="jvs-h3" style="margin-top: 8px;"><?php echo esc_html($proj['title']); ?></h3>
						</div>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="jvs-card jvs-card-cream jvs-card-pad-lg jvs-cta-inline">
				<div>
					<h2 class="jvs-h2">Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?</h2>
					<p class="jvs-muted" style="margin-top: 4px;">Kỹ sư giải pháp JVS sẽ tư vấn phương án tối ưu chi phí và khả năng mở rộng.</p>
				</div>
				<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary">Tư vấn cấu hình</a>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
