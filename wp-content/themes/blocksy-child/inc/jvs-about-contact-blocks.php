<?php
/**
 * JVS Contact & About Gutenberg Dynamic Blocks.
 *
 * Registers two dedicated block categories:
 * - "JVS - Liên hệ" (`jvs-contact`): 2 dynamic blocks (`jvs/contact-form`, `jvs/contact-map`)
 * - "JVS - Giới thiệu" (`jvs-about`): 5 dynamic blocks (`jvs/about-hero`, `jvs/about-vision`,
 *   `jvs/about-capabilities`, `jvs/about-certificates`, `jvs/about-cta`)
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Add "JVS - Liên hệ" and "JVS - Giới thiệu" categories to Gutenberg Block Inserter.
 *
 * @param array<int, array<string, mixed>> $categories Existing block categories.
 * @return array<int, array<string, mixed>>
 */
add_filter('block_categories_all', function ($categories) {
	return array_merge(
		array(
			array(
				'slug'  => 'jvs-contact',
				'title' => 'JVS - Liên hệ',
				'icon'  => 'email-alt',
			),
			array(
				'slug'  => 'jvs-about',
				'title' => 'JVS - Giới thiệu',
				'icon'  => 'info-outline',
			),
		),
		$categories
	);
});

/**
 * About Block 1: Hero & 4 Stats.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_about_hero_block($atts = array())
{
	$atts = shortcode_atts(array(
		'title'    => 'Giới thiệu về JVS',
		'lead'     => 'Công ty Cổ phần Phân phối Quốc tế JVS với nhiều năm kinh nghiệm trong việc nhập khẩu, phân phối và lắp đặt các giải pháp thiết bị giáo dục, thiết bị văn phòng và thiết bị an ninh giám sát. Với đội ngũ chuyên gia giàu kinh nghiệm và được đào tạo bài bản, JVS đã cung cấp giải pháp cho hàng ngàn trường học, cơ quan và doanh nghiệp, vinh dự nhận bằng khen của các Sở ban ngành cho những đóng góp của mình.',
		'btn_text' => 'Trao đổi với JVS →',
		'btn_url'  => '',
	), $atts, 'jvs_about_hero');

	$title    = trim((string) $atts['title']) !== '' ? trim((string) $atts['title']) : 'Giới thiệu về JVS';
	$lead     = trim((string) $atts['lead']) !== '' ? trim((string) $atts['lead']) : 'Công ty Cổ phần Phân phối Quốc tế JVS với nhiều năm kinh nghiệm trong việc nhập khẩu, phân phối và lắp đặt các giải pháp thiết bị giáo dục, thiết bị văn phòng và thiết bị an ninh giám sát.';
	$btn_text = trim((string) $atts['btn_text']) !== '' ? trim((string) $atts['btn_text']) : 'Trao đổi với JVS →';
	$btn_url  = trim((string) $atts['btn_url']) !== '' ? trim((string) $atts['btn_url']) : home_url('/lien-he/');

	ob_start();
	?>
	<div class="jvs-about">
		<div class="wp-block-group jvs-about__section jvs-about__section--head">
			<div class="wp-block-group jvs-about__inner">
				<p class="jvs-about__breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a> / <strong>Giới thiệu</strong></p>

				<div class="wp-block-group jvs-about__hero">
					<div class="wp-block-group jvs-about__hero-copy">
						<h1 class="wp-block-heading"><?php echo esc_html($title); ?></h1>
						<p class="jvs-about__lead"><?php echo esc_html($lead); ?></p>
						<div class="wp-block-buttons is-layout-flex">
							<div class="wp-block-button jvs-about__btn">
								<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($btn_url); ?>"><?php echo esc_html($btn_text); ?></a>
							</div>
							<div class="wp-block-button jvs-about__btn jvs-about__btn--outline">
								<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url(home_url('/du-an/')); ?>">Xem dự án tiêu biểu</a>
							</div>
						</div>
					</div>

					<div class="wp-block-group jvs-about__stats-grid">
						<div class="wp-block-group jvs-about__stat-card">
							<p class="jvs-about__stat-number">10+</p>
							<p class="jvs-about__stat-label">Năm kinh nghiệm</p>
						</div>
						<div class="wp-block-group jvs-about__stat-card">
							<p class="jvs-about__stat-number">9</p>
							<p class="jvs-about__stat-label">Đối tác chiến lược</p>
						</div>
						<div class="wp-block-group jvs-about__stat-card">
							<p class="jvs-about__stat-number">500+</p>
							<p class="jvs-about__stat-label">Dự án thành công</p>
						</div>
						<div class="wp-block-group jvs-about__stat-card">
							<p class="jvs-about__stat-number">300+</p>
							<p class="jvs-about__stat-label">Sản phẩm chính hãng</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * About Block 2: Vision - Mission - Core Values.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_about_vision_block($atts = array())
{
	$atts = shortcode_atts(array(
		'heading' => 'Tầm nhìn – Sứ mệnh – Giá trị cốt lõi',
		'sub'     => 'Định hướng phát triển bền vững của JVS trong lĩnh vực công nghệ giáo dục và văn phòng.',
	), $atts, 'jvs_about_vision');

	$heading = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Tầm nhìn – Sứ mệnh – Giá trị cốt lõi';
	$sub     = trim((string) $atts['sub']) !== '' ? trim((string) $atts['sub']) : 'Định hướng phát triển bền vững của JVS trong lĩnh vực công nghệ giáo dục và văn phòng.';

	ob_start();
	?>
	<div class="jvs-about">
		<div class="wp-block-group jvs-about__section">
			<div class="wp-block-group jvs-about__inner">
				<div class="wp-block-group jvs-about__section-head">
					<h2 class="wp-block-heading jvs-about__heading"><?php echo esc_html($heading); ?></h2>
					<p class="jvs-about__sub"><?php echo esc_html($sub); ?></p>
				</div>

				<div class="wp-block-group jvs-about__pillars">
					<div class="wp-block-group jvs-about__pillar-card">
						<h3 class="wp-block-heading">Tầm nhìn</h3>
						<p class="jvs-about__text">Trở thành công ty hàng đầu Việt Nam về giải pháp giáo dục thông minh, đề cao sáng tạo, minh bạch, đạo đức nghề nghiệp và hướng đến cộng đồng, mang lại giá trị cho nhân viên, đối tác và xã hội.</p>
					</div>
					<div class="wp-block-group jvs-about__pillar-card">
						<h3 class="wp-block-heading">Sứ mệnh</h3>
						<p class="jvs-about__text">Không ngừng sáng tạo, cải tiến để cung cấp sản phẩm chất lượng cao với giá hợp lý, đồng thời đảm bảo chế độ đãi ngộ tốt, khuyến khích nhân viên tạo ra giá trị mới cho khách hàng.</p>
					</div>
					<div class="wp-block-group jvs-about__pillar-card">
						<h3 class="wp-block-heading">Giá trị cốt lõi</h3>
						<p class="jvs-about__text">Đề cao sáng tạo cá nhân, minh bạch, đạo đức nghề nghiệp, cam kết sản phẩm chính hãng, dịch vụ chuyên nghiệp; hướng đến cộng đồng và xây dựng văn hóa doanh nghiệp bền vững.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * About Block 3: Core Capabilities.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_about_capabilities_block($atts = array())
{
	$atts = shortcode_atts(array(
		'heading' => 'Năng lực cốt lõi & Lý do chọn JVS',
		'sub'     => 'Với phương châm chia sẻ – hợp tác – cùng phát triển, JVS luôn thiết lập sự đồng hành lâu dài cùng các đơn vị.',
	), $atts, 'jvs_about_capabilities');

	$heading = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Năng lực cốt lõi & Lý do chọn JVS';
	$sub     = trim((string) $atts['sub']) !== '' ? trim((string) $atts['sub']) : 'Với phương châm chia sẻ – hợp tác – cùng phát triển, JVS luôn thiết lập sự đồng hành lâu dài cùng các đơn vị.';

	ob_start();
	?>
	<div class="jvs-about">
		<div class="wp-block-group jvs-about__section jvs-about__section--low">
			<div class="wp-block-group jvs-about__inner">
				<div class="wp-block-group jvs-about__section-head">
					<h2 class="wp-block-heading jvs-about__heading"><?php echo esc_html($heading); ?></h2>
					<p class="jvs-about__sub"><?php echo esc_html($sub); ?></p>
				</div>

				<div class="wp-block-group jvs-about__cap-grid">
					<div class="wp-block-group jvs-about__cap-card">
						<h3 class="wp-block-heading">Năng lực triển khai trọn gói</h3>
						<p class="jvs-about__text">JVS đảm nhận trọn quy trình từ khảo sát mặt bằng, tư vấn cấu hình, thi công lắp đặt đến chuyển giao vận hành cho phòng học thông minh, phòng họp và hệ thống doanh nghiệp.</p>
						<p class="jvs-about__more"><a href="<?php echo esc_url(home_url('/du-an/')); ?>">Xem các dự án đã triển khai →</a></p>
					</div>
					<div class="wp-block-group jvs-about__cap-card">
						<h3 class="wp-block-heading">Đội ngũ quản lý giàu kinh nghiệm</h3>
						<p class="jvs-about__text">Nhiều năm hoạt động trong lĩnh vực công nghệ giáo dục và văn phòng doanh nghiệp, đội ngũ quản lý JVS luôn tự hào về sự gắn kết, năng lực điều phối và tổ chức triển khai chuẩn mực.</p>
					</div>
					<div class="wp-block-group jvs-about__cap-card">
						<h3 class="wp-block-heading">Kỹ sư chuyên môn chuẩn hãng</h3>
						<p class="jvs-about__text">Đội ngũ kỹ sư trẻ, năng động trong lĩnh vực điện tử &amp; CNTT, được đào tạo và cấp chứng nhận trực tiếp từ các hãng hàng đầu như Ricoh, Sony, Optoma, EIKI, Boxlight, Dahua, Epson, IQ.</p>
					</div>
					<div class="wp-block-group jvs-about__cap-card">
						<h3 class="wp-block-heading">Huấn luyện &amp; Bảo hành tận nơi</h3>
						<p class="jvs-about__text">Nhân sự JVS được huấn luyện bài bản về chuyên môn, giao tiếp và quản trị để đáp ứng nhanh nhu cầu khách hàng, đồng thời hướng dẫn vận hành và bảo trì tận nơi suốt quá trình sử dụng.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * About Block 4: Distributor Certificates.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_about_certificates_block($atts = array())
{
	$atts = shortcode_atts(array(
		'heading' => 'Chứng nhận phân phối chính hãng',
		'sub'     => 'JVS là đối tác phân phối ủy quyền chính thức của các thương hiệu thiết bị giáo dục và văn phòng hàng đầu.',
	), $atts, 'jvs_about_certificates');

	$heading = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Chứng nhận phân phối chính hãng';
	$sub     = trim((string) $atts['sub']) !== '' ? trim((string) $atts['sub']) : 'JVS là đối tác phân phối ủy quyền chính thức của các thương hiệu thiết bị giáo dục và văn phòng hàng đầu.';
	$base    = get_stylesheet_directory_uri() . '/assets/images/certs/';

	$certs = array(
		array('img' => $base . 'boxlight-jvs.png', 'title' => 'Chứng nhận phân phối Boxlight'),
		array('img' => $base . 'eiki-jvs.png', 'title' => 'Chứng nhận phân phối EIKI'),
		array('img' => $base . 'plustek-jvs.png', 'title' => 'Chứng nhận phân phối Plustek'),
		array('img' => $base . 'IQ-JVS-2025.png', 'title' => 'Chứng nhận phân phối IQ'),
		array('img' => $base . 'magitech-jvs.png', 'title' => 'Chứng nhận phân phối Magitech'),
	);

	ob_start();
	?>
	<div class="jvs-about">
		<div class="wp-block-group jvs-about__section">
			<div class="wp-block-group jvs-about__inner">
				<div class="wp-block-group jvs-about__section-head">
					<h2 class="wp-block-heading jvs-about__heading"><?php echo esc_html($heading); ?></h2>
					<p class="jvs-about__sub"><?php echo esc_html($sub); ?></p>
				</div>

				<div class="wp-block-group jvs-about__certs-grid">
					<?php foreach ($certs as $cert) : ?>
						<div class="wp-block-group jvs-about__cert-card">
							<figure class="wp-block-image size-full"><img src="<?php echo esc_url($cert['img']); ?>" alt="<?php echo esc_attr($cert['title']); ?>" loading="lazy"></figure>
							<p class="jvs-about__cert-title"><?php echo esc_html($cert['title']); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * About Block 5: Red CTA Banner.
 *
 * @param array<string, mixed> $atts Block attributes.
 * @return string
 */
function jvs_about_cta_block($atts = array())
{
	$atts = shortcode_atts(array(
		'heading'  => 'Trao đổi nhu cầu thiết bị hoặc dự án với JVS',
		'desc'     => 'Đội ngũ B2B của JVS sẵn sàng tư vấn cấu hình, khảo sát và báo giá chi tiết.',
		'btn_text' => 'Trao đổi với JVS',
		'btn_url'  => '',
	), $atts, 'jvs_about_cta');

	$heading  = trim((string) $atts['heading']) !== '' ? trim((string) $atts['heading']) : 'Trao đổi nhu cầu thiết bị hoặc dự án với JVS';
	$desc     = trim((string) $atts['desc']) !== '' ? trim((string) $atts['desc']) : 'Đội ngũ B2B của JVS sẵn sàng tư vấn cấu hình, khảo sát và báo giá chi tiết.';
	$btn_text = trim((string) $atts['btn_text']) !== '' ? trim((string) $atts['btn_text']) : 'Trao đổi với JVS';
	$btn_url  = trim((string) $atts['btn_url']) !== '' ? trim((string) $atts['btn_url']) : home_url('/lien-he/');

	ob_start();
	?>
	<div class="jvs-about">
		<div class="wp-block-group jvs-about__section jvs-about__section--cta">
			<div class="wp-block-group jvs-about__inner">
				<div class="wp-block-group jvs-about__cta">
					<div class="wp-block-group jvs-about__cta-copy">
						<h2 class="wp-block-heading"><?php echo esc_html($heading); ?></h2>
						<p><?php echo esc_html($desc); ?></p>
					</div>
					<div class="wp-block-buttons is-layout-flex">
						<div class="wp-block-button jvs-about__btn jvs-about__btn--light">
							<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url($btn_url); ?>"><?php echo esc_html($btn_text); ?></a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Register Contact & About Dynamic Blocks.
 */
function jvs_register_about_contact_dynamic_blocks()
{
	if (!function_exists('register_block_type')) {
		return;
	}

	$js_path      = get_stylesheet_directory() . '/assets/js/jvs-about-contact-blocks.js';
	$contact_css  = get_stylesheet_directory() . '/assets/css/jvs-contact.css';
	$about_css    = get_stylesheet_directory() . '/assets/css/jvs-about.css';

	wp_register_script(
		'jvs-about-contact-blocks-editor',
		get_stylesheet_directory_uri() . '/assets/js/jvs-about-contact-blocks.js',
		array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'),
		file_exists($js_path) ? (string) filemtime($js_path) : '1.0',
		true
	);

	$form_options = array(
		array('label' => '— Mặc định (JVS Trang chủ -> Liên hệ) —', 'value' => 0),
	);
	$wpforms = get_posts(array(
		'post_type'      => 'wpforms',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'title',
		'order'          => 'ASC',
	));
	foreach ($wpforms as $f) {
		$form_options[] = array(
			'label' => $f->post_title . ' (#' . $f->ID . ')',
			'value' => (int) $f->ID,
		);
	}

	wp_localize_script('jvs-about-contact-blocks-editor', 'jvsAboutContactEditorData', array(
		'wpforms' => $form_options,
	));

	wp_register_style(
		'jvs-contact-blocks-editor-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-contact.css',
		array(),
		file_exists($contact_css) ? (string) filemtime($contact_css) : '1.0'
	);

	wp_register_style(
		'jvs-about-blocks-editor-style',
		get_stylesheet_directory_uri() . '/assets/css/jvs-about.css',
		array(),
		file_exists($about_css) ? (string) filemtime($about_css) : '1.0'
	);

	$contact_blocks = array(
		'jvs/contact-form' => array(
			'render_callback' => 'jvs_contact_form_shortcode',
			'attributes'      => array(
				'heading' => array('type' => 'string', 'default' => ''),
				'lead'    => array('type' => 'string', 'default' => ''),
				'form_id' => array('type' => 'number', 'default' => 0),
			),
		),
		'jvs/contact-map' => array(
			'render_callback' => 'jvs_contact_map_shortcode',
			'attributes'      => array(
				'address' => array('type' => 'string', 'default' => ''),
				'hours'   => array('type' => 'string', 'default' => ''),
				'email'   => array('type' => 'string', 'default' => ''),
				'hotline' => array('type' => 'string', 'default' => ''),
				'map_url' => array('type' => 'string', 'default' => ''),
			),
		),
	);

	foreach ($contact_blocks as $name => $cfg) {
		register_block_type($name, array(
			'api_version'     => 2,
			'editor_script'   => 'jvs-about-contact-blocks-editor',
			'editor_style'    => 'jvs-contact-blocks-editor-style',
			'render_callback' => $cfg['render_callback'],
			'attributes'      => $cfg['attributes'],
		));
	}

	$about_blocks = array(
		'jvs/about-hero' => array(
			'render_callback' => 'jvs_about_hero_block',
			'attributes'      => array(
				'title'    => array('type' => 'string', 'default' => 'Giới thiệu về JVS'),
				'lead'     => array('type' => 'string', 'default' => ''),
				'btn_text' => array('type' => 'string', 'default' => 'Trao đổi với JVS →'),
				'btn_url'  => array('type' => 'string', 'default' => ''),
			),
		),
		'jvs/about-vision' => array(
			'render_callback' => 'jvs_about_vision_block',
			'attributes'      => array(
				'heading' => array('type' => 'string', 'default' => 'Tầm nhìn – Sứ mệnh – Giá trị cốt lõi'),
				'sub'     => array('type' => 'string', 'default' => 'Định hướng phát triển bền vững của JVS trong lĩnh vực công nghệ giáo dục và văn phòng.'),
			),
		),
		'jvs/about-capabilities' => array(
			'render_callback' => 'jvs_about_capabilities_block',
			'attributes'      => array(
				'heading' => array('type' => 'string', 'default' => 'Năng lực cốt lõi & Lý do chọn JVS'),
				'sub'     => array('type' => 'string', 'default' => 'Với phương châm chia sẻ – hợp tác – cùng phát triển, JVS luôn thiết lập sự đồng hành lâu dài cùng các đơn vị.'),
			),
		),
		'jvs/about-certificates' => array(
			'render_callback' => 'jvs_about_certificates_block',
			'attributes'      => array(
				'heading' => array('type' => 'string', 'default' => 'Chứng nhận phân phối chính hãng'),
				'sub'     => array('type' => 'string', 'default' => 'JVS là đối tác phân phối ủy quyền chính thức của các thương hiệu thiết bị giáo dục và văn phòng hàng đầu.'),
			),
		),
		'jvs/about-cta' => array(
			'render_callback' => 'jvs_about_cta_block',
			'attributes'      => array(
				'heading'  => array('type' => 'string', 'default' => 'Trao đổi nhu cầu thiết bị hoặc dự án với JVS'),
				'desc'     => array('type' => 'string', 'default' => 'Đội ngũ B2B của JVS sẵn sàng tư vấn cấu hình, khảo sát và báo giá chi tiết.'),
				'btn_text' => array('type' => 'string', 'default' => 'Trao đổi với JVS'),
				'btn_url'  => array('type' => 'string', 'default' => ''),
			),
		),
	);

	foreach ($about_blocks as $name => $cfg) {
		register_block_type($name, array(
			'api_version'     => 2,
			'editor_script'   => 'jvs-about-contact-blocks-editor',
			'editor_style'    => 'jvs-about-blocks-editor-style',
			'render_callback' => $cfg['render_callback'],
			'attributes'      => $cfg['attributes'],
		));
	}
}
add_action('init', 'jvs_register_about_contact_dynamic_blocks');

/**
 * Enqueue Contact & About block editor assets in Gutenberg.
 */
add_action('enqueue_block_editor_assets', function () {
	wp_enqueue_script('jvs-about-contact-blocks-editor');
	wp_enqueue_style('jvs-contact-blocks-editor-style');
	wp_enqueue_style('jvs-about-blocks-editor-style');
});
