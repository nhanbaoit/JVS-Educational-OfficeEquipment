<?php
/**
 * JVS Footer Widgets & Customizer Settings.
 *
 * Registers 4 widget areas (Appearance -> Widgets / Customize -> Widgets)
 * and layout/theme controls under Appearance -> Customize -> Footer (JVS).
 * Preserves existing jvs_footer_* theme mods as fallback content when a column
 * does not have any widgets assigned yet.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Enable selective refresh for footer widgets inside Customizer.
 */
add_action('after_setup_theme', function () {
	add_theme_support('customize-selective-refresh-widgets');
});

/**
 * Register 4 footer widget columns so admins can freely add menus, text,
 * forms, badges, QR codes, or maps from Appearance -> Widgets / Customize.
 */
add_action('widgets_init', function () {
	$columns = array(
		1 => array(
			'name' => __('Footer — Cột 1 (Thương hiệu & Liên hệ)', 'blocksy-child'),
			'description' => __('Kéo Logo, mô tả công ty, địa chỉ, hotline hoặc Social Icons vào đây. Nếu để trống sẽ dùng thông tin mặc định trong Customize → Footer (JVS).', 'blocksy-child'),
		),
		2 => array(
			'name' => __('Footer — Cột 2 (Sản phẩm & Giải pháp)', 'blocksy-child'),
			'description' => __('Gợi ý: Thêm block Navigation Menu cho nhóm sản phẩm & giải pháp.', 'blocksy-child'),
		),
		3 => array(
			'name' => __('Footer — Cột 3 (Hỗ trợ & Chính sách)', 'blocksy-child'),
			'description' => __('Gợi ý: Thêm block Navigation Menu cho chính sách bảo hành, đổi trả, bảo mật.', 'blocksy-child'),
		),
		4 => array(
			'name' => __('Footer — Cột 4 (Kết nối & Tiện ích)', 'blocksy-child'),
			'description' => __('Gợi ý: Thêm Giờ làm việc, QR Zalo OA, Chứng nhận Bộ Công Thương hoặc Form đăng ký nhận tin.', 'blocksy-child'),
		),
	);

	foreach ($columns as $index => $col) {
		register_sidebar(array(
			'id' => 'jvs-footer-col-' . $index,
			'name' => $col['name'],
			'description' => $col['description'],
			'before_widget' => '<div id="%1$s" class="jvs-footer__widget widget %2$s">',
			'after_widget' => '</div>',
			'before_title' => '<h2 class="jvs-footer__heading">',
			'after_title' => '</h2>',
		));
	}
});

/**
 * Sanitize select controls for Footer Customizer.
 */
function jvs_sanitize_footer_columns($value)
{
	$allowed = array('2', '3', '4');
	return in_array((string) $value, $allowed, true) ? (string) $value : '4';
}

function jvs_sanitize_footer_ratio($value)
{
	$allowed = array('wide-first', 'equal');
	return in_array($value, $allowed, true) ? $value : 'wide-first';
}

function jvs_sanitize_footer_theme($value)
{
	$allowed = array('light', 'dark', 'red');
	return in_array($value, $allowed, true) ? $value : 'light';
}

/**
 * Register Customizer layout, color theme, and fallback info controls.
 */
add_action('customize_register', function ($wp_customize) {
	$jvs_settings = function_exists('jvs_get_home_settings') ? jvs_get_home_settings() : array();
	$jvs_footer = isset($jvs_settings['footer']) ? $jvs_settings['footer'] : array();

	$default_logo = isset($jvs_footer['logo']) ? $jvs_footer['logo'] : '';
	$default_slogan = isset($jvs_footer['description']) ? $jvs_footer['description'] : '';
	$default_address = trim((string) get_option('jvs_address', ''));
	$default_phone = trim((string) get_option('jvs_hotline', '028 3868 0000'));
	$default_email = trim((string) get_option('jvs_email', ''));
	$default_copy = isset($jvs_footer['copyright']) ? $jvs_footer['copyright'] : '';

	$wp_customize->add_section('jvs_footer_customizer', array(
		'title' => __('Footer (JVS)', 'blocksy-child'),
		'description' => __('Chọn bố cục số cột, tông màu nền và thanh bản quyền. Để chỉnh nội dung từng cột linh hoạt (Menu, Form, Ảnh, QR, Giờ làm việc...), hãy vào mục Widgets → Footer — Cột 1..4 ngay trong Customize.', 'blocksy-child'),
		'priority' => 160,
	));

	// --- BỐ CỤC & TÔNG MÀU ---
	$wp_customize->add_setting('jvs_footer_columns', array(
		'default' => '4',
		'sanitize_callback' => 'jvs_sanitize_footer_columns',
	));
	$wp_customize->add_control('jvs_footer_columns', array(
		'label' => __('Số cột hiển thị', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'select',
		'choices' => array(
			'4' => __('4 cột (Khuyên dùng)', 'blocksy-child'),
			'3' => __('3 cột', 'blocksy-child'),
			'2' => __('2 cột', 'blocksy-child'),
		),
	));

	$wp_customize->add_setting('jvs_footer_col_ratio', array(
		'default' => 'wide-first',
		'sanitize_callback' => 'jvs_sanitize_footer_ratio',
	));
	$wp_customize->add_control('jvs_footer_col_ratio', array(
		'label' => __('Tỷ lệ chiều rộng cột', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'select',
		'choices' => array(
			'wide-first' => __('Cột 1 rộng hơn (cho Logo & thông tin)', 'blocksy-child'),
			'equal' => __('Các cột bằng nhau', 'blocksy-child'),
		),
	));

	$wp_customize->add_setting('jvs_footer_theme', array(
		'default' => 'light',
		'sanitize_callback' => 'jvs_sanitize_footer_theme',
	));
	$wp_customize->add_control('jvs_footer_theme', array(
		'label' => __('Tông màu nền Footer', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'select',
		'choices' => array(
			'light' => __('Nền sáng — Viền trên đỏ JVS (Mặc định)', 'blocksy-child'),
			'dark' => __('Nền tối — Chữ trắng sang trọng', 'blocksy-child'),
			'red' => __('Nền đỏ thương hiệu JVS', 'blocksy-child'),
		),
	));

	// --- THANH ĐÁY (BOTTOM BAR) ---
	$default_copyright_html = '<strong>Công Ty Cổ Phần Phân Phối Điện Tử JVS</strong>. Design by <a href="https://sotagroup.vn/thiet-ke-website" target="_blank" rel="noopener noreferrer">Thiết Kế Web SOTA</a>';
	$wp_customize->add_setting('jvs_footer_copyright', array(
		'default' => $default_copyright_html,
		'sanitize_callback' => 'wp_kses_post',
	));
	$wp_customize->add_control('jvs_footer_copyright', array(
		'label' => __('Dòng bản quyền (Bottom)', 'blocksy-child'),
		'description' => __('Hỗ trợ thẻ HTML &lt;a href="..."&gt;...&lt;/a&gt; để gắn link.', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'textarea',
	));

	$wp_customize->add_setting('jvs_footer_show_bottom_links', array(
		'default' => true,
		'sanitize_callback' => 'wp_validate_boolean',
	));
	$wp_customize->add_control('jvs_footer_show_bottom_links', array(
		'label' => __('Hiện liên kết nhanh ở thanh đáy', 'blocksy-child'),
		'description' => __('Bật/tắt nhóm liên kết ở góc phải thanh bản quyền.', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'checkbox',
	));

	$wp_customize->add_setting('jvs_footer_bottom_links_text', array(
		'default' => "Chính sách bảo mật | /chinh-sach-bao-mat/\nChính sách bảo hành | /chinh-sach-bao-hanh/\nLiên hệ | /lien-he/",
		'sanitize_callback' => 'sanitize_textarea_field',
	));
	$wp_customize->add_control('jvs_footer_bottom_links_text', array(
		'label' => __('Liên kết thanh đáy (góc phải)', 'blocksy-child'),
		'description' => __('Mỗi dòng 1 liên kết theo định dạng: Tên hiển thị | Đường dẫn (ví dụ: Liên hệ | /lien-he/).', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'textarea',
	));

	// --- THÔNG TIN MẶC ĐỊNH CỘT 1 (DÙNG KHI CHƯA GẮN WIDGET) ---
	$wp_customize->add_setting('jvs_footer_logo', array(
		'default' => $default_logo,
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'jvs_footer_logo', array(
		'label' => __('Mặc định Cột 1: Logo Footer', 'blocksy-child'),
		'description' => __('Dùng khi Footer — Cột 1 chưa gắn Widget nào.', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
	)));

	$wp_customize->add_setting('jvs_footer_company_name', array(
		'default' => 'Công Ty Cổ Phần Phân Phối Điện Tử JVS',
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('jvs_footer_company_name', array(
		'label' => __('Mặc định Cột 1: Tên đầy đủ công ty', 'blocksy-child'),
		'description' => __('Hiển thị ngay bên cạnh logo ở Cột 1.', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'text',
	));

	$wp_customize->add_setting('jvs_footer_slogan', array(
		'default' => $default_slogan,
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('jvs_footer_slogan', array(
		'label' => __('Mặc định Cột 1: Slogan / Mô tả ngắn', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'text',
	));

	$wp_customize->add_setting('jvs_footer_address', array(
		'default' => $default_address,
		'sanitize_callback' => 'sanitize_textarea_field',
	));
	$wp_customize->add_control('jvs_footer_address', array(
		'label' => __('Mặc định Cột 1: Địa chỉ', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'textarea',
	));

	$wp_customize->add_setting('jvs_footer_phone', array(
		'default' => $default_phone,
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('jvs_footer_phone', array(
		'label' => __('Mặc định Cột 1: Số điện thoại / Hotline', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'text',
	));

	$wp_customize->add_setting('jvs_footer_email', array(
		'default' => $default_email,
		'sanitize_callback' => 'sanitize_email',
	));
	$wp_customize->add_control('jvs_footer_email', array(
		'label' => __('Mặc định Cột 1: Email liên hệ', 'blocksy-child'),
		'section' => 'jvs_footer_customizer',
		'type' => 'email',
	));

	// --- HEADER (JVS) ---
	$wp_customize->add_section('jvs_header_customizer', array(
		'title' => __('Header (JVS)', 'blocksy-child'),
		'description' => __('Chỉnh Logo, Hotline và nút Yêu cầu báo giá ở thanh đầu trang.', 'blocksy-child'),
		'priority' => 155,
	));

	$wp_customize->add_setting('jvs_header_logo', array(
		'default' => content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png'),
		'sanitize_callback' => 'esc_url_raw',
	));
	$wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'jvs_header_logo', array(
		'label' => __('Logo Header', 'blocksy-child'),
		'section' => 'jvs_header_customizer',
	)));

	$wp_customize->add_setting('jvs_header_quote_text', array(
		'default' => 'Yêu cầu báo giá',
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('jvs_header_quote_text', array(
		'label' => __('Chữ nút báo giá', 'blocksy-child'),
		'section' => 'jvs_header_customizer',
		'type' => 'text',
	));

	$wp_customize->add_setting('jvs_header_hotline', array(
		'default' => $default_phone,
		'sanitize_callback' => 'sanitize_text_field',
	));
	$wp_customize->add_control('jvs_header_hotline', array(
		'label' => __('Hotline Header', 'blocksy-child'),
		'section' => 'jvs_header_customizer',
		'type' => 'text',
	));

	// --- NÚT CÂY BÚT CHỈNH SỬA TRỰC QUAN TRONG CUSTOMIZER (SELECTIVE REFRESH) ---
	if (isset($wp_customize->selective_refresh)) {
		$partials = array(
			'jvs_header_logo' => array(
				'selector' => '.jvs-header__logo',
				'settings' => array('jvs_header_logo'),
				'render_callback' => function () {
					$logo = get_theme_mod('jvs_header_logo', content_url('/uploads/2026/12/LOGO-2025-thiet-bi-giao-duc-van-phong-nen-trang-1.png'));
					return '<img src="' . esc_url($logo) . '" alt="JVS - Thiết bị giáo dục &amp; văn phòng" width="120" height="36">';
				},
			),
			'jvs_header_quote_text' => array(
				'selector' => '.jvs-header__quote-btn',
				'settings' => array('jvs_header_quote_text'),
				'render_callback' => function () {
					return esc_html(get_theme_mod('jvs_header_quote_text', 'Yêu cầu báo giá'));
				},
			),
			'jvs_header_hotline' => array(
				'selector' => '.jvs-header__hotline',
				'settings' => array('jvs_header_hotline'),
				'render_callback' => function () {
					$phone = trim((string) get_theme_mod('jvs_header_hotline', get_option('jvs_hotline', '028 3868 0000')));
					if ($phone === '') {
						$phone = '028 3868 0000';
					}
					return '<svg class="jvs-header__hotline-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg><span class="jvs-header__hotline-text"><small>Hotline</small><strong>' . esc_html($phone) . '</strong></span>';
				},
			),
			'jvs_footer_columns' => array(
				'selector' => '.jvs-footer__grid',
				'settings' => array('jvs_footer_columns', 'jvs_footer_col_ratio', 'jvs_footer_theme'),
				'render_callback' => '__return_false',
			),
			'jvs_footer_logo' => array(
				'selector' => '.jvs-footer__col--1 .jvs-footer__logo',
				'settings' => array('jvs_footer_logo', 'jvs_footer_company_name'),
				'render_callback' => function () {
					$logo = get_theme_mod('jvs_footer_logo', '');
					$name = trim((string) get_theme_mod('jvs_footer_company_name', 'Công Ty Cổ Phần Phân Phối Điện Tử JVS'));
					$out = $logo
						? '<img src="' . esc_url($logo) . '" alt="' . esc_attr(get_bloginfo('name')) . '">'
						: '<span class="jvs-footer__brand-text">' . esc_html(get_bloginfo('name')) . '</span>';
					if ($name !== '') {
						$out .= '<span class="jvs-footer__company-name">' . esc_html($name) . '</span>';
					}
					return $out;
				},
			),
			'jvs_footer_slogan' => array(
				'selector' => '.jvs-footer__col--1 .jvs-footer__desc',
				'settings' => array('jvs_footer_slogan'),
				'render_callback' => function () {
					return nl2br(esc_html((string) get_theme_mod('jvs_footer_slogan', '')));
				},
			),
			'jvs_footer_contact' => array(
				'selector' => '.jvs-footer__col--1 .jvs-footer__contact-list',
				'settings' => array('jvs_footer_address', 'jvs_footer_phone', 'jvs_footer_email'),
				'render_callback' => '__return_false',
			),
			'jvs_footer_copyright' => array(
				'selector' => '.jvs-footer__copyright',
				'settings' => array('jvs_footer_copyright'),
				'render_callback' => function () {
					$default_copyright = '<strong>Công Ty Cổ Phần Phân Phối Điện Tử JVS</strong>. Design by <a href="https://sotagroup.vn/thiet-ke-website" target="_blank" rel="noopener noreferrer">Thiết Kế Web SOTA</a>';
					$copy = trim((string) get_theme_mod('jvs_footer_copyright', $default_copyright));
					return 'Copyright &copy; ' . esc_html(wp_date('Y')) . ' ' . wp_kses_post($copy !== '' ? $copy : $default_copyright);
				},
			),
			'jvs_footer_bottom_links_text' => array(
				'selector' => '.jvs-footer__bottom-links',
				'settings' => array('jvs_footer_bottom_links_text', 'jvs_footer_show_bottom_links'),
				'render_callback' => '__return_false',
			),
		);

		foreach ($partials as $id => $args) {
			$wp_customize->selective_refresh->add_partial($id, array(
				'selector' => $args['selector'],
				'settings' => $args['settings'],
				'render_callback' => $args['render_callback'],
				'container_inclusive' => false,
				'fallback_refresh' => true,
			));
		}
	}
});

/**
 * Blocksy's sync.min.js overrides Partial.prototype.createEditShortcutForPlacement
 * to a no-op () => {}, hiding all blue WordPress Customizer pencil icons.
 * Restore the standard WordPress edit shortcut button in Customizer preview.
 */
add_action('wp_footer', function () {
	if (!is_customize_preview()) {
		return;
	}
	?>
	<script id="jvs-restore-customizer-shortcuts">
		(function ($) {
			function restoreShortcut(placement) {
				var partial = this;
				if (!placement || !placement.container || !partial.createEditShortcut) {
					return;
				}
				var $container = $(placement.container);
				if ($container.find('> .customize-partial-edit-shortcut').length) {
					return;
				}
				var $shortcut = partial.createEditShortcut();
				$shortcut.on('click', function (event) {
					event.preventDefault();
					event.stopPropagation();
					partial.showControl();
				});
				partial.addEditShortcutToPlacement(placement, $shortcut);
			}

			function applyJvsShortcuts() {
				if (!window.wp || !wp.customize || !wp.customize.selectiveRefresh) {
					return;
				}
				var sr = wp.customize.selectiveRefresh;
				sr.Partial.prototype.createEditShortcutForPlacement = restoreShortcut;

				sr.partial.each(function (partial) {
					if (typeof _ !== 'undefined') {
						_.each(partial.placements(), function (placement) {
							restoreShortcut.call(partial, placement);
						});
					}
				});

				$('body').addClass('customize-partial-edit-shortcuts-shown').removeClass('customize-partial-edit-shortcuts-hidden');
			}

			function bindWhenReady() {
				if (!window.wp || !wp.customize) {
					return;
				}
				wp.customize.bind('preview-ready', function () {
					applyJvsShortcuts();
					setTimeout(applyJvsShortcuts, 150);
					setTimeout(applyJvsShortcuts, 600);
					if (wp.customize.selectiveRefresh && wp.customize.selectiveRefresh.partial) {
						wp.customize.selectiveRefresh.partial.bind('add', function (partial) {
							setTimeout(function () {
								if (typeof _ !== 'undefined') {
									_.each(partial.placements(), function (placement) {
										restoreShortcut.call(partial, placement);
									});
								}
							}, 0);
						});
					}
				});
			}

			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', bindWhenReady);
			} else {
				bindWhenReady();
			}
		})(jQuery);
	</script>
	<?php
}, 999);
