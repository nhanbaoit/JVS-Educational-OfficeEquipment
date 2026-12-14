<?php
/**
 * Custom JVS B2B Footer for Blocksy Child.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

if (function_exists('blocksy_after_current_template')) {
	blocksy_after_current_template();
}
do_action('blocksy:content:bottom');

$jvs_logo_url = content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png');
$jvs_hotline = trim((string) get_option('jvs_hotline', ''));
if ($jvs_hotline === '') {
	$jvs_hotline = '028 3868 0000';
}
$jvs_email   = trim((string) get_option('jvs_email', ''));
$jvs_address = trim((string) get_option('jvs_address', ''));
?>
	</main>

	<?php
	do_action('blocksy:content:after');
	do_action('blocksy:footer:before');
	?>

	<footer class="jvs-footer" role="contentinfo">
		<div class="jvs-container">
			<div class="jvs-footer__grid">
				<div>
					<a class="jvs-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
						<img src="<?php echo esc_url($jvs_logo_url); ?>" alt="JVS" width="110" height="34">
					</a>
					<p class="jvs-footer__desc">
						Phân phối thiết bị giáo dục, thiết bị văn phòng và giải pháp công nghệ B2B cho trường học, cơ quan và doanh nghiệp.
					</p>
				</div>

				<div>
					<h2 class="jvs-footer__heading">Thông tin liên hệ</h2>
					<ul class="jvs-footer__list">
						<li><a href="<?php echo esc_url(home_url('/lien-he/')); ?>">Trang liên hệ &amp; tư vấn</a></li>
						<?php if ($jvs_hotline !== '') : ?>
							<li>Hotline: <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $jvs_hotline)); ?>"><?php echo esc_html($jvs_hotline); ?></a></li>
						<?php endif; ?>
						<?php if ($jvs_email !== '') : ?>
							<li>Email: <a href="mailto:<?php echo esc_attr($jvs_email); ?>"><?php echo esc_html($jvs_email); ?></a></li>
						<?php endif; ?>
						<?php if ($jvs_address !== '') : ?>
							<li><?php echo esc_html($jvs_address); ?></li>
						<?php endif; ?>
					</ul>
				</div>

				<div>
					<h2 class="jvs-footer__heading">Danh mục &amp; Dịch vụ</h2>
					<ul class="jvs-footer__list">
						<li><a href="<?php echo esc_url(home_url('/san-pham/')); ?>">Danh mục sản phẩm</a></li>
						<li><a href="<?php echo esc_url(home_url('/giai-phap/')); ?>">Giải pháp theo nhu cầu</a></li>
						<li><a href="<?php echo esc_url(home_url('/dich-vu/')); ?>">Dịch vụ triển khai &amp; hỗ trợ</a></li>
						<li><a href="<?php echo esc_url(home_url('/du-an/')); ?>">Dự án tiêu biểu</a></li>
					</ul>
				</div>

				<div>
					<h2 class="jvs-footer__heading">Kênh kết nối</h2>
					<div class="jvs-footer__socials">
						<a class="jvs-footer__social-link" href="<?php echo esc_url(home_url('/lien-he/')); ?>">Liên hệ</a>
						<a class="jvs-footer__social-link" href="<?php echo esc_url(home_url('/tin-tuc/')); ?>">Tin tức</a>
						<a class="jvs-footer__social-link" href="<?php echo esc_url(home_url('/gioi-thieu/')); ?>">Giới thiệu</a>
					</div>
				</div>
			</div>

			<div class="jvs-footer__bottom">
				<span>&copy; <?php echo esc_html(gmdate('Y')); ?> JVS. Thiết bị giáo dục &amp; văn phòng.</span>
				<span><a href="<?php echo esc_url(home_url('/lien-he/')); ?>" style="color:inherit;text-decoration:none;">Yêu cầu báo giá B2B</a></span>
			</div>
		</div>
	</footer>

	<?php do_action('blocksy:footer:after'); ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
