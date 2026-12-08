<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default JVS company & homepage settings (editable by non-tech admin).
 */
function jvs_default_options() {
	return array(
		// Thông tin công ty & liên hệ
		'company_name'        => 'Công Ty Cổ Phần Phân Phối Điện Tử JVS',
		'brand_tagline'       => 'THIẾT BỊ GIÁO DỤC - VĂN PHÒNG',
		'tax_code'            => '0312643616',
		'license_note'        => 'Giấy phép kinh doanh số 0312643616 do Sở KHĐT TP HCM cấp ngày 07/02/2014 · Bản quyền thuộc về JVS.',
		'hotline_sales'       => '0967 033 533',
		'hotline_2'           => '0909 812 252',
		'hotline_tech'        => '0984 899 943',
		'hotline_feedback'    => '0903 751 781',
		'email'               => 'info@jvs.vn',
		'address_hcm'         => '24 Giải Phóng, Phường Tân Sơn Nhất, TP.HCM',
		'address_hn'          => '12 Ngõ 40 Phố Phan Đình Giót, P. Phương Liệt, Q. Thanh Xuân, TP. Hà Nội',
		'address_dn'          => 'K8/01 Huỳnh Ngọc Huệ, Phường An Khê, Q. Thanh Khê, TP. Đà Nẵng',
		'address_ct'          => '110 Đường 3 Tháng 2, Q. Ninh Kiều, TP. Cần Thơ',
		'facebook_url'        => 'https://www.facebook.com/',
		'youtube_url'         => 'https://www.youtube.com/',
		'linkedin_url'        => 'https://www.linkedin.com/',
		'zalo_url'            => 'https://zalo.me/0967033533',
		'map_url'             => 'https://maps.google.com/',

		// Hero Banner (Trang chủ)
		'hero_badge'          => 'JVS phân phối Ricoh 2026',
		'hero_title'          => 'Thiết bị giáo dục và văn phòng chính hãng',
		'hero_subtitle'       => 'Nhà phân phối Ricoh, Boxlight, EIKI, SUMMY, Plustek, Magitech',
		'hero_image'          => '',
		'hero_btn1_text'      => 'Xem sản phẩm',
		'hero_btn1_url'       => '#man-hinh-tuong-tac',
		'hero_btn2_text'      => 'Gửi yêu cầu báo giá',
		'hero_btn2_url'       => '#bao-gia',

		// 3 ô Promo dưới Hero
		'promo1_title'        => 'Máy chiếu laser Boxlight',
		'promo1_url'          => '#may-chieu',
		'promo2_title'        => 'Camera AI Grundig',
		'promo2_url'          => '#camera-ai',
		'promo3_title'        => 'Phần mềm bản quyền',
		'promo3_url'          => '#phan-mem',

		// 2 ô Promo bên phải Hero
		'right_promo1_badge'  => 'RICOH 2026',
		'right_promo1_title'  => 'Màn hình tương tác A6510 / A7510',
		'right_promo1_url'    => '#man-hinh-tuong-tac',
		'right_promo2_badge'  => 'PLUSTEK',
		'right_promo2_title'  => 'Máy scan tốc độ cao A300 Plus',
		'right_promo2_url'    => '#may-scan',

		// 4 ô Trust Strip
		'trust_1'             => 'Phân phối chính hãng',
		'trust_2'             => 'Giải pháp trọn gói',
		'trust_3'             => 'Giao hàng & lắp đặt toàn quốc',
		'trust_4'             => 'Bảo hành – hỗ trợ kỹ thuật',

		// Chứng nhận phân phối (4 ảnh)
		'cert_1'              => '',
		'cert_2'              => '',
		'cert_3'              => '',
		'cert_4'              => '',

		// CTA cuối trang
		'cta_title'           => 'Bạn cần tư vấn thiết bị hoặc giải pháp phù hợp?',
		'cta_button_text'     => 'Gửi yêu cầu báo giá',
	);
}

function jvs_get_option( $key, $default = '' ) {
	$options  = get_option( 'jvs_company_settings', array() );
	$defaults = jvs_default_options();
	if ( isset( $options[ $key ] ) && '' !== $options[ $key ] ) {
		return $options[ $key ];
	}
	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : $default;
}

function jvs_register_settings_page() {
	add_menu_page(
		'Cấu hình JVS',
		'Cấu hình JVS',
		'manage_options',
		'jvs-settings',
		'jvs_render_settings_page',
		'dashicons-admin-generic',
		58
	);
}
add_action( 'admin_menu', 'jvs_register_settings_page' );

function jvs_admin_enqueue_media( $hook ) {
	if ( 'toplevel_page_jvs-settings' === $hook ) {
		wp_enqueue_media();
	}
}
add_action( 'admin_enqueue_scripts', 'jvs_admin_enqueue_media' );

function jvs_register_settings_fields() {
	register_setting( 'jvs_settings_group', 'jvs_company_settings', 'jvs_sanitize_settings' );
}
add_action( 'admin_init', 'jvs_register_settings_fields' );

function jvs_sanitize_settings( $input ) {
	$clean = array();
	foreach ( jvs_default_options() as $key => $default ) {
		if ( isset( $input[ $key ] ) ) {
			$val = wp_unslash( $input[ $key ] );
			if ( str_ends_with( $key, '_url' ) || str_starts_with( $key, 'cert_' ) || 'hero_image' === $key ) {
				$clean[ $key ] = esc_url_raw( $val );
			} else {
				$clean[ $key ] = sanitize_text_field( $val );
			}
		}
	}
	return $clean;
}

function jvs_render_settings_row( $key, $label, $is_image = false ) {
	$val = jvs_get_option( $key );
	?>
	<tr>
		<th scope="row"><label for="jvs_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<?php if ( $is_image ) : ?>
				<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
					<input type="text" id="jvs_<?php echo esc_attr( $key ); ?>" name="jvs_company_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>" class="regular-text jvs-media-input" placeholder="Chọn ảnh từ Thư viện Media hoặc dán URL" />
					<button type="button" class="button jvs-upload-btn" data-target="jvs_<?php echo esc_attr( $key ); ?>">Chọn ảnh</button>
					<?php if ( $val ) : ?>
						<img src="<?php echo esc_url( $val ); ?>" alt="" style="height:40px;width:auto;border:1px solid #ddd;border-radius:4px;" />
					<?php endif; ?>
				</div>
			<?php else : ?>
				<input type="text" id="jvs_<?php echo esc_attr( $key ); ?>" name="jvs_company_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $val ); ?>" class="large-text" />
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

function jvs_render_settings_page() {
	$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'general';
	?>
	<div class="wrap">
		<h1>Quản lý Nội dung &amp; Cấu hình Website JVS</h1>
		<p>Người quản trị không cần biết code có thể chỉnh sửa toàn bộ thông tin công ty, banner trang chủ, cam kết và chứng nhận ngay tại đây.</p>

		<h2 class="nav-tab-wrapper">
			<a href="?page=jvs-settings&tab=general" class="nav-tab <?php echo 'general' === $active_tab ? 'nav-tab-active' : ''; ?>">Thông tin Công ty &amp; Hotline</a>
			<a href="?page=jvs-settings&tab=home" class="nav-tab <?php echo 'home' === $active_tab ? 'nav-tab-active' : ''; ?>">Trang chủ (Banner, Promo, CTA)</a>
			<a href="?page=jvs-settings&tab=certs" class="nav-tab <?php echo 'certs' === $active_tab ? 'nav-tab-active' : ''; ?>">Chứng nhận &amp; Mạng xã hội</a>
		</h2>

		<form method="post" action="options.php">
			<?php settings_fields( 'jvs_settings_group' ); ?>
			<?php
			// Keep fields from other tabs intact when saving one tab
			$all_defaults = jvs_default_options();
			$tab_keys     = array(
				'general' => array( 'company_name', 'brand_tagline', 'tax_code', 'license_note', 'hotline_sales', 'hotline_2', 'hotline_tech', 'hotline_feedback', 'email', 'address_hcm', 'address_hn', 'address_dn', 'address_ct' ),
				'home'    => array( 'hero_badge', 'hero_title', 'hero_subtitle', 'hero_image', 'hero_btn1_text', 'hero_btn1_url', 'hero_btn2_text', 'hero_btn2_url', 'promo1_title', 'promo1_url', 'promo2_title', 'promo2_url', 'promo3_title', 'promo3_url', 'right_promo1_badge', 'right_promo1_title', 'right_promo1_url', 'right_promo2_badge', 'right_promo2_title', 'right_promo2_url', 'trust_1', 'trust_2', 'trust_3', 'trust_4', 'cta_title', 'cta_button_text' ),
				'certs'   => array( 'cert_1', 'cert_2', 'cert_3', 'cert_4', 'facebook_url', 'youtube_url', 'linkedin_url', 'zalo_url', 'map_url' ),
			);
			foreach ( $all_defaults as $k => $d ) {
				if ( ! in_array( $k, $tab_keys[ $active_tab ], true ) ) {
					echo '<input type="hidden" name="jvs_company_settings[' . esc_attr( $k ) . ']" value="' . esc_attr( jvs_get_option( $k ) ) . '" />';
				}
			}
			?>

			<table class="form-table">
				<?php if ( 'general' === $active_tab ) : ?>
					<?php
					jvs_render_settings_row( 'company_name', 'Tên công ty' );
					jvs_render_settings_row( 'brand_tagline', 'Khẩu hiệu dưới logo' );
					jvs_render_settings_row( 'tax_code', 'Mã số thuế' );
					jvs_render_settings_row( 'license_note', 'Dòng bản quyền Footer' );
					jvs_render_settings_row( 'hotline_sales', 'Hotline chính' );
					jvs_render_settings_row( 'hotline_2', 'Tư vấn bán hàng' );
					jvs_render_settings_row( 'hotline_tech', 'Tư vấn kỹ thuật' );
					jvs_render_settings_row( 'hotline_feedback', 'Phản ánh dịch vụ' );
					jvs_render_settings_row( 'email', 'Email liên hệ' );
					jvs_render_settings_row( 'address_hcm', 'Văn phòng TP.HCM' );
					jvs_render_settings_row( 'address_hn', 'Văn phòng Hà Nội' );
					jvs_render_settings_row( 'address_dn', 'Văn phòng Đà Nẵng' );
					jvs_render_settings_row( 'address_ct', 'Văn phòng Cần Thơ' );
					?>
				<?php elseif ( 'home' === $active_tab ) : ?>
					<?php
					jvs_render_settings_row( 'hero_badge', 'Nhãn nhỏ trên Banner chính' );
					jvs_render_settings_row( 'hero_title', 'Tiêu đề chính Banner' );
					jvs_render_settings_row( 'hero_subtitle', 'Mô tả dưới tiêu đề Banner' );
					jvs_render_settings_row( 'hero_image', 'Ảnh nền Banner chính', true );
					jvs_render_settings_row( 'hero_btn1_text', 'Nút 1 (Chữ)' );
					jvs_render_settings_row( 'hero_btn1_url', 'Nút 1 (Link)' );
					jvs_render_settings_row( 'hero_btn2_text', 'Nút 2 (Chữ)' );
					jvs_render_settings_row( 'hero_btn2_url', 'Nút 2 (Link)' );
					jvs_render_settings_row( 'promo1_title', 'Ô Promo dưới 1 (Tiêu đề)' );
					jvs_render_settings_row( 'promo1_url', 'Ô Promo dưới 1 (Link)' );
					jvs_render_settings_row( 'promo2_title', 'Ô Promo dưới 2 (Tiêu đề)' );
					jvs_render_settings_row( 'promo2_url', 'Ô Promo dưới 2 (Link)' );
					jvs_render_settings_row( 'promo3_title', 'Ô Promo dưới 3 (Tiêu đề)' );
					jvs_render_settings_row( 'promo3_url', 'Ô Promo dưới 3 (Link)' );
					jvs_render_settings_row( 'right_promo1_badge', 'Promo phải 1 (Nhãn)' );
					jvs_render_settings_row( 'right_promo1_title', 'Promo phải 1 (Tiêu đề)' );
					jvs_render_settings_row( 'right_promo1_url', 'Promo phải 1 (Link)' );
					jvs_render_settings_row( 'right_promo2_badge', 'Promo phải 2 (Nhãn)' );
					jvs_render_settings_row( 'right_promo2_title', 'Promo phải 2 (Tiêu đề)' );
					jvs_render_settings_row( 'right_promo2_url', 'Promo phải 2 (Link)' );
					jvs_render_settings_row( 'trust_1', 'Cam kết 1' );
					jvs_render_settings_row( 'trust_2', 'Cam kết 2' );
					jvs_render_settings_row( 'trust_3', 'Cam kết 3' );
					jvs_render_settings_row( 'trust_4', 'Cam kết 4' );
					jvs_render_settings_row( 'cta_title', 'Tiêu đề khung Báo giá cuối trang' );
					jvs_render_settings_row( 'cta_button_text', 'Chữ nút gửi Báo giá' );
					?>
				<?php else : ?>
					<?php
					jvs_render_settings_row( 'cert_1', 'Ảnh Chứng nhận 1', true );
					jvs_render_settings_row( 'cert_2', 'Ảnh Chứng nhận 2', true );
					jvs_render_settings_row( 'cert_3', 'Ảnh Chứng nhận 3', true );
					jvs_render_settings_row( 'cert_4', 'Ảnh Chứng nhận 4', true );
					jvs_render_settings_row( 'facebook_url', 'Link Facebook' );
					jvs_render_settings_row( 'youtube_url', 'Link YouTube' );
					jvs_render_settings_row( 'linkedin_url', 'Link LinkedIn' );
					jvs_render_settings_row( 'zalo_url', 'Link Zalo' );
					jvs_render_settings_row( 'map_url', 'Link Google Map' );
					?>
				<?php endif; ?>
			</table>

			<?php submit_button( 'Lưu cấu hình JVS' ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$('.jvs-upload-btn').on('click', function(e){
			e.preventDefault();
			var targetId = $(this).data('target');
			var frame = wp.media({
				title: 'Chọn hoặc tải ảnh lên',
				button: { text: 'Sử dụng ảnh này' },
				multiple: false
			});
			frame.on('select', function(){
				var attachment = frame.state().get('selection').first().toJSON();
				$('#' + targetId).val(attachment.url);
			});
			frame.open();
		});
	});
	</script>
	<?php
}
