<?php
/**
 * Template for the Services page (/dich-vu/).
 *
 * Reuses shared JVS header, footer, and jvs-inner-pages.css.
 * Layout and sections follow the approved /dich-vu/ desktop mockup.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

$jvs_uploads_url = content_url('/uploads/2026/12');
$jvs_contact_url = home_url('/lien-he/');

get_header();
?>
<div class="jvs-inner-page">
	<section class="jvs-page-head">
		<div class="jvs-container">
			<nav class="jvs-breadcrumb" aria-label="Đường dẫn trang">
				<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span class="jvs-breadcrumb-current" aria-current="page">Dịch vụ</span>
			</nav>
			<h1 class="jvs-h1">Dịch vụ triển khai và hỗ trợ kỹ thuật</h1>
			<p class="jvs-lead">Đồng hành trọn vòng đời dự án từ khảo sát mặt bằng, thi công lắp đặt đến bảo hành và bảo trì định kỳ.</p>
		</div>
	</section>

	<section class="jvs-section jvs-bg-white" aria-label="Các nhóm dịch vụ">
		<div class="jvs-container">
			<div class="jvs-bento-1-2">
				<article class="jvs-card jvs-card-cream jvs-card-split jvs-card-pad-lg jvs-service-split-pad" style="gap: 24px; align-items: center;">
					<div style="display: flex; flex-direction: column; gap: 14px;">
						<span class="jvs-badge jvs-badge-neutral" style="align-self: flex-start;">Giai đoạn tiền dự án</span>
						<h2 class="jvs-h2">Tư vấn và khảo sát</h2>
						<p class="jvs-muted">Đội ngũ kỹ sư khảo sát trực tiếp hiện trạng phòng học, phòng họp hoặc tòa nhà để đề xuất cấu hình thiết bị, sơ đồ đi dây và dự toán tối ưu.</p>
						<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-primary" style="align-self: flex-start;">Đặt lịch khảo sát</a>
					</div>
					<div class="jvs-aspect-4-3" style="border-radius: var(--jvs-ip-radius-md);">
						<img src="<?php echo esc_url($jvs_uploads_url . '/jvs-doi-ngu-trien-khai.jpg'); ?>" alt="Tư vấn và khảo sát thực tế" class="jvs-img-cover">
					</div>
				</article>

				<div class="jvs-bento-stack">
					<article class="jvs-card jvs-card-low jvs-card-pad-lg jvs-card--interactive" style="justify-content: space-between; gap: 12px;">
						<div>
							<span class="jvs-service-icon" aria-hidden="true">
								<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
							</span>
							<h2 class="jvs-h3" style="margin-top: 8px;">Thi công và lắp đặt</h2>
							<p class="jvs-small" style="margin-top: 6px;">Lắp đặt an toàn, thẩm mỹ, cân chỉnh hình ảnh, âm thanh và kiểm thử kết nối trước khi nghiệm thu.</p>
						</div>
						<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-link">Yêu cầu triển khai &rarr;</a>
					</article>

					<article class="jvs-card jvs-card-low jvs-card-pad-lg jvs-card--interactive" style="justify-content: space-between; gap: 12px;">
						<div>
							<span class="jvs-service-icon" aria-hidden="true">
								<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
							</span>
							<h2 class="jvs-h3" style="margin-top: 8px;">Bàn giao và hỗ trợ kỹ thuật</h2>
							<p class="jvs-small" style="margin-top: 6px;">Hướng dẫn vận hành cho giáo viên/nhân sự, bảo hành chính hãng và xử lý sự cố nhanh.</p>
						</div>
						<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-link">Liên hệ hỗ trợ &rarr;</a>
					</article>
				</div>
			</div>
		</div>
	</section>

	<section class="jvs-section jvs-bg-low" aria-labelledby="jvs-process-heading">
		<div class="jvs-container">
			<h2 id="jvs-process-heading" class="jvs-h2 jvs-steps-heading">Quy trình triển khai 5 bước</h2>
			<div class="jvs-steps">
				<div class="jvs-step">
					<span class="jvs-step-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
					</span>
					<div class="jvs-step-body">
						<span class="jvs-step-title">1. Tư vấn</span>
						<span class="jvs-small">Tiếp nhận nhu cầu &amp; ngân sách</span>
					</div>
				</div>
				<div class="jvs-step-line" aria-hidden="true"></div>
				<div class="jvs-step">
					<span class="jvs-step-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12h20"></path><path d="M6 12v-4"></path><path d="M10 12v-2"></path><path d="M14 12v-4"></path><path d="M18 12v-2"></path><rect x="2" y="6" width="20" height="12" rx="2"></rect></svg>
					</span>
					<div class="jvs-step-body">
						<span class="jvs-step-title">2. Khảo sát</span>
						<span class="jvs-small">Đo đạc mặt bằng &amp; chốt cấu hình</span>
					</div>
				</div>
				<div class="jvs-step-line" aria-hidden="true"></div>
				<div class="jvs-step">
					<span class="jvs-step-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
					</span>
					<div class="jvs-step-body">
						<span class="jvs-step-title">3. Cung cấp thiết bị</span>
						<span class="jvs-small">Giao hàng chính hãng, đủ CO/CQ</span>
					</div>
				</div>
				<div class="jvs-step-line" aria-hidden="true"></div>
				<div class="jvs-step">
					<span class="jvs-step-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
					</span>
					<div class="jvs-step-body">
						<span class="jvs-step-title">4. Thi công</span>
						<span class="jvs-small">Lắp đặt chuẩn kỹ thuật &amp; cân chỉnh</span>
					</div>
				</div>
				<div class="jvs-step-line" aria-hidden="true"></div>
				<div class="jvs-step">
					<span class="jvs-step-icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
					</span>
					<div class="jvs-step-body">
						<span class="jvs-step-title">5. Bàn giao &amp; hỗ trợ</span>
						<span class="jvs-small">Đào tạo sử dụng &amp; bảo trì định kỳ</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="jvs-cta-band">
		<div class="jvs-container jvs-cta-inner">
			<div>
				<h2 class="jvs-h2" style="color: #FFFFFF;">Sẵn sàng khảo sát và triển khai cùng JVS</h2>
				<p style="color: rgba(255,255,255,0.95); margin-top: 4px;">Đặt lịch khảo sát trực tiếp hoặc kết nối bộ phận kỹ thuật để được hỗ trợ ngay.</p>
			</div>
			<div class="jvs-cta-actions">
				<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-white">Đặt lịch khảo sát</a>
				<a href="<?php echo esc_url($jvs_contact_url); ?>" class="jvs-btn jvs-btn-outline-white">Liên hệ hỗ trợ</a>
			</div>
		</div>
	</section>
</div>
<?php
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer();
