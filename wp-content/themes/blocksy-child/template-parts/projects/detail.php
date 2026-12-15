<?php
/**
 * Shared Project Detail View (used by single-jvs_project.php and ?du-an=<slug> on page-du-an.php).
 *
 * Expects $jvs_current_project (array from jvs_format_project_item),
 * $jvs_projects_url, and $jvs_contact_url.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH') || empty($jvs_current_project)) {
	return;
}

$jvs_related_projects = jvs_get_projects(array(
	'posts_per_page' => 3,
	'exclude_id'     => $jvs_current_project['id'],
));

$jvs_meta_rows = array_filter(array(
	'Đơn vị triển khai' => $jvs_current_project['client'],
	'Nhóm giải pháp'    => $jvs_current_project['badge'],
	'Khu vực'           => $jvs_current_project['location'],
	'Phạm vi thực hiện' => $jvs_current_project['scope'],
	'Thiết bị chủ lực'  => $jvs_current_project['devices'],
), function ($val) {
	return $val !== '';
});
?>
<section class="jvs-section jvs-bg-white" aria-label="Chi tiết dự án">
	<div class="jvs-container">
		<div class="jvs-project-detail-grid">
			<div class="jvs-project-detail-media">
				<img src="<?php echo esc_url($jvs_current_project['image']); ?>" alt="<?php echo esc_attr($jvs_current_project['alt']); ?>" class="jvs-img-cover">
			</div>

			<div class="jvs-card jvs-card-low jvs-card-pad-lg jvs-project-detail-info">
				<h2 class="jvs-h2">Thông tin công trình</h2>
				<?php if (!empty($jvs_meta_rows)) : ?>
					<dl class="jvs-project-meta-list">
						<?php foreach ($jvs_meta_rows as $label => $value) : ?>
							<div class="jvs-project-meta-row">
								<dt><?php echo esc_html($label); ?></dt>
								<dd><?php echo esc_html($value); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<div class="jvs-project-detail-actions">
					<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary">Trao đổi về mô hình tương tự</a>
					<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-btn jvs-btn-secondary">&larr; Quay lại danh sách</a>
				</div>
			</div>
		</div>

		<?php if (!empty($jvs_current_project['highlights'])) : ?>
			<div class="jvs-card jvs-card-pad-lg" style="margin-top: 28px;">
				<h2 class="jvs-h2">Điểm nhấn triển khai &amp; hiệu quả vận hành</h2>
				<ul class="jvs-project-highlights">
					<?php foreach ($jvs_current_project['highlights'] as $highlight) : ?>
						<li><?php echo esc_html($highlight); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php if (trim((string) $jvs_current_project['content']) !== '') : ?>
			<div class="jvs-card jvs-card-pad-lg" style="margin-top: 28px;">
				<div class="entry-content">
					<?php echo apply_filters('the_content', $jvs_current_project['content']); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if (!empty($jvs_related_projects)) : ?>
	<section class="jvs-section jvs-bg-low" aria-label="Các dự án khác">
		<div class="jvs-container">
			<div class="jvs-section-row">
				<h2 class="jvs-h2">Các dự án khác</h2>
				<a href="<?php echo esc_url($jvs_projects_url); ?>" class="jvs-link">Xem tất cả dự án &rarr;</a>
			</div>
			<div class="jvs-grid-3">
				<?php foreach ($jvs_related_projects as $proj) : ?>
					<article class="jvs-card jvs-card--interactive">
						<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-aspect-video">
							<img src="<?php echo esc_url($proj['image']); ?>" alt="<?php echo esc_attr($proj['alt']); ?>" class="jvs-img-cover">
						</a>
						<div class="jvs-card-pad jvs-card-body-flex">
							<div>
								<span class="jvs-badge jvs-badge-neutral"><?php echo esc_html($proj['badge']); ?></span>
								<h3 class="jvs-h3" style="margin-top: 8px;">
									<a href="<?php echo esc_url($proj['url']); ?>"><?php echo esc_html($proj['title']); ?></a>
								</h3>
								<p class="jvs-small" style="margin-top: 6px;"><?php echo esc_html($proj['desc']); ?></p>
							</div>
							<a href="<?php echo esc_url($proj['url']); ?>" class="jvs-link">Xem dự án &rarr;</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>
