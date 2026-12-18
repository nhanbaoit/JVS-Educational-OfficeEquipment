<?php
/**
 * Custom JVS B2B Footer for Blocksy Child (Customizer Layout + 4 Widget Columns).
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

$jvs_settings = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
$jvs_footer = isset($jvs_settings['footer']) ? $jvs_settings['footer'] : array();

$jvs_columns = (int) get_theme_mod('jvs_footer_columns', '4');
if ($jvs_columns < 2 || $jvs_columns > 4) {
	$jvs_columns = 4;
}

$jvs_ratio = get_theme_mod('jvs_footer_col_ratio', 'wide-first');
if (!in_array($jvs_ratio, array('wide-first', 'equal'), true)) {
	$jvs_ratio = 'wide-first';
}

$jvs_theme = get_theme_mod('jvs_footer_theme', 'light');
if (!in_array($jvs_theme, array('light', 'dark', 'red'), true)) {
	$jvs_theme = 'light';
}

$jvs_show_bottom_links = (bool) get_theme_mod('jvs_footer_show_bottom_links', true);

$jvs_logo_url = get_theme_mod('jvs_footer_logo', isset($jvs_footer['logo']) ? $jvs_footer['logo'] : '');
$jvs_company_name = trim((string) get_theme_mod('jvs_footer_company_name', 'Công Ty Cổ Phần Phân Phối Điện Tử JVS'));
$jvs_slogan = get_theme_mod('jvs_footer_slogan', isset($jvs_footer['description']) ? $jvs_footer['description'] : '');

$jvs_address = trim((string) get_theme_mod('jvs_footer_address', get_option('jvs_address', '')));
$jvs_phone = trim((string) get_theme_mod('jvs_footer_phone', get_option('jvs_hotline', '')));
if ($jvs_phone === '') {
	$jvs_phone = '028 3868 0000';
}
$jvs_email = trim((string) get_theme_mod('jvs_footer_email', get_option('jvs_email', '')));
$jvs_default_copyright = '<strong>Công Ty Cổ Phần Phân Phối Điện Tử JVS</strong>. Design by <a href="https://sotagroup.vn/thiet-ke-website" target="_blank" rel="noopener noreferrer">Thiết Kế Web SOTA</a>';
$jvs_copyright = trim((string) get_theme_mod('jvs_footer_copyright', $jvs_default_copyright));

$jvs_footer_classes = sprintf(
	'jvs-footer jvs-footer--managed jvs-footer--cols-%d jvs-footer--ratio-%s jvs-footer--theme-%s',
	$jvs_columns,
	esc_attr($jvs_ratio),
	esc_attr($jvs_theme)
);
?>
</main>

<?php
do_action('blocksy:content:after');
do_action('blocksy:footer:before');
?>

<footer class="<?php echo esc_attr($jvs_footer_classes); ?>" role="contentinfo">
	<div class="jvs-container">
		<div class="jvs-footer__grid">
			<?php for ($col_index = 1; $col_index <= $jvs_columns; $col_index++): ?>
				<?php $sidebar_id = 'jvs-footer-col-' . $col_index; ?>
				<div class="jvs-footer__col jvs-footer__col--<?php echo (int) $col_index; ?>">
					<?php if (is_active_sidebar($sidebar_id)): ?>
						<?php dynamic_sidebar($sidebar_id); ?>
					<?php elseif ($col_index === 1): ?>
						<div class="jvs-footer__widget jvs-footer__col--info">
							<a class="jvs-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
								<?php if ($jvs_logo_url): ?>
									<img src="<?php echo esc_url($jvs_logo_url); ?>"
										alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
								<?php else: ?>
									<span class="jvs-footer__brand-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
								<?php endif; ?>
								<?php if ($jvs_company_name !== ''): ?>
									<span class="jvs-footer__company-name"><?php echo esc_html($jvs_company_name); ?></span>
								<?php endif; ?>
							</a>

							<?php if ($jvs_slogan !== ''): ?>
								<p class="jvs-footer__desc"><?php echo nl2br(esc_html($jvs_slogan)); ?></p>
							<?php endif; ?>

							<ul class="jvs-footer__contact-list">
								<?php if ($jvs_address !== ''): ?>
									<li>
										<span class="jvs-footer__icon" aria-hidden="true">
											<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z" />
											</svg>
										</span>
										<span><?php echo nl2br(esc_html($jvs_address)); ?></span>
									</li>
								<?php endif; ?>

								<?php if ($jvs_phone !== ''): ?>
									<li>
										<span class="jvs-footer__icon" aria-hidden="true">
											<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
											</svg>
										</span>
										<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $jvs_phone)); ?>">
											<?php echo esc_html($jvs_phone); ?>
										</a>
									</li>
								<?php endif; ?>

								<?php if ($jvs_email !== ''): ?>
									<li>
										<span class="jvs-footer__icon" aria-hidden="true">
											<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
												<path
													d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
											</svg>
										</span>
										<a href="mailto:<?php echo esc_attr($jvs_email); ?>">
											<?php echo esc_html($jvs_email); ?>
										</a>
									</li>
								<?php endif; ?>
							</ul>
						</div>
					<?php elseif ($col_index === 2): ?>
						<div class="jvs-footer__widget">
							<h2 class="jvs-footer__heading"><?php esc_html_e('SẢN PHẨM & GIẢI PHÁP', 'blocksy-child'); ?></h2>
							<ul class="jvs-footer__list">
								<li><a href="<?php echo esc_url(home_url('/san-pham/')); ?>">Thiết bị trình chiếu &amp; tương
										tác</a></li>
								<li><a href="<?php echo esc_url(home_url('/san-pham/')); ?>">Thiết bị văn phòng chuyên dụng</a>
								</li>
								<li><a href="<?php echo esc_url(home_url('/giai-phap/')); ?>">Giải pháp phòng học thông minh</a>
								</li>
								<li><a href="<?php echo esc_url(home_url('/du-an/')); ?>">Dự án đã triển khai</a></li>
								<li><a href="<?php echo esc_url(home_url('/tai-lieu/')); ?>">Tài liệu &amp; Catalogue</a></li>
							</ul>
						</div>
					<?php elseif ($col_index === 3): ?>
						<div class="jvs-footer__widget">
							<h2 class="jvs-footer__heading"><?php esc_html_e('HỖ TRỢ & CHÍNH SÁCH', 'blocksy-child'); ?></h2>
							<ul class="jvs-footer__list">
								<li><a href="<?php echo esc_url(home_url('/chinh-sach-bao-hanh/')); ?>">Chính sách bảo hành</a>
								</li>
								<li><a href="<?php echo esc_url(home_url('/chinh-sach-doi-tra/')); ?>">Chính sách đổi trả</a>
								</li>
								<li><a href="<?php echo esc_url(home_url('/chinh-sach-van-chuyen/')); ?>">Chính sách vận
										chuyển</a></li>
								<li><a href="<?php echo esc_url(home_url('/chinh-sach-thanh-toan/')); ?>">Chính sách thanh
										toán</a></li>
								<li><a href="<?php echo esc_url(home_url('/chinh-sach-bao-mat/')); ?>">Chính sách bảo mật</a>
								</li>
							</ul>
						</div>
					<?php elseif ($col_index === 4): ?>
						<div class="jvs-footer__widget">
							<h2 class="jvs-footer__heading"><?php esc_html_e('THÔNG TIN HỖ TRỢ B2B', 'blocksy-child'); ?></h2>
							<div class="jvs-footer__support-box">
								<p class="jvs-footer__support-item">
									<strong>Giờ làm việc:</strong><br>
									Thứ 2 – Thứ 7: 08:00 – 17:30
								</p>
								<p class="jvs-footer__support-item">
									<strong>Tư vấn dự án &amp; đấu thầu:</strong><br>
									Hỗ trợ khảo sát, lập cấu hình kỹ thuật và báo giá nhanh trong ngày.
								</p>
								<a class="jvs-footer__cta-link" href="<?php echo esc_url(home_url('/yeu-cau-bao-gia/')); ?>">
									Gửi yêu cầu báo giá &rarr;
								</a>
							</div>
						</div>
					<?php endif; ?>
				</div>
			<?php endfor; ?>
		</div>

		<?php if ($jvs_copyright !== '' || $jvs_show_bottom_links): ?>
			<div class="jvs-footer__bottom">
				<div class="jvs-footer__copyright">
					<?php if ($jvs_copyright !== ''): ?>
						Copyright &copy; <?php echo esc_html(wp_date('Y')); ?> 		<?php echo wp_kses_post($jvs_copyright); ?>
					<?php else: ?>
						Copyright &copy; <?php echo esc_html(wp_date('Y')); ?>
						<?php echo wp_kses_post($jvs_default_copyright); ?>
					<?php endif; ?>
				</div>

				<?php if ($jvs_show_bottom_links): ?>
					<?php
					$jvs_bottom_links_raw = (string) get_theme_mod(
						'jvs_footer_bottom_links_text',
						"Chính sách bảo mật | /chinh-sach-bao-mat/\nChính sách bảo hành | /chinh-sach-bao-hanh/\nLiên hệ | /lien-he/"
					);
					$jvs_bottom_links = array();
					foreach (preg_split('/\r\n|\r|\n/', $jvs_bottom_links_raw) as $line) {
						$line = trim($line);
						if ($line === '' || strpos($line, '|') === false) {
							continue;
						}
						list($label, $url) = array_map('trim', explode('|', $line, 2));
						if ($label === '' || $url === '') {
							continue;
						}
						$resolved_url = (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '#') === 0)
							? $url
							: home_url($url);
						$jvs_bottom_links[] = array('label' => $label, 'url' => $resolved_url);
					}
					?>
					<?php if (!empty($jvs_bottom_links)): ?>
						<nav class="jvs-footer__bottom-links"
							aria-label="<?php esc_attr_e('Liên kết pháp lý', 'blocksy-child'); ?>">
							<?php foreach ($jvs_bottom_links as $item): ?>
								<a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</footer>

<?php do_action('blocksy:footer:after'); ?>
</div>

<?php wp_footer(); ?>
</body>

</html>