<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register "Yêu cầu báo giá" (Quote Requests) CPT in wp-admin.
 */
function jvs_register_quote_post_type() {
	register_post_type(
		'jvs_quote',
		array(
			'labels'          => array(
				'name'          => 'Yêu cầu báo giá',
				'singular_name' => 'Yêu cầu báo giá',
				'menu_name'     => 'Báo giá JVS',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-email-alt',
			'capability_type' => 'post',
			'supports'        => array( 'title' ),
		)
	);
}
add_action( 'init', 'jvs_register_quote_post_type', 20 );

/**
 * Admin columns for Yêu cầu báo giá.
 */
function jvs_quote_admin_columns( $columns ) {
	return array(
		'cb'          => $columns['cb'],
		'title'       => 'Khách hàng / Sản phẩm',
		'jvs_phone'   => 'Điện thoại',
		'jvs_email'   => 'Email',
		'jvs_company' => 'Đơn vị / Công ty',
		'jvs_status'  => 'Trạng thái',
		'date'        => 'Ngày gửi',
	);
}
add_filter( 'manage_jvs_quote_posts_columns', 'jvs_quote_admin_columns' );

function jvs_quote_admin_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'jvs_phone':
			echo esc_html( get_post_meta( $post_id, '_jvs_quote_phone', true ) );
			break;
		case 'jvs_email':
			echo esc_html( get_post_meta( $post_id, '_jvs_quote_email', true ) );
			break;
		case 'jvs_company':
			echo esc_html( get_post_meta( $post_id, '_jvs_quote_company', true ) );
			break;
		case 'jvs_status':
			$status = get_post_meta( $post_id, '_jvs_quote_status', true );
			$labels = array(
				'new'        => 'Mới tiếp nhận',
				'processing' => 'Đang tư vấn',
				'quoted'     => 'Đã báo giá',
			);
			echo esc_html( isset( $labels[ $status ] ) ? $labels[ $status ] : 'Mới tiếp nhận' );
			break;
	}
}
add_action( 'manage_jvs_quote_posts_custom_column', 'jvs_quote_admin_column_content', 10, 2 );

/**
 * Detail meta box for Quote Request in wp-admin.
 */
function jvs_add_quote_meta_box() {
	add_meta_box(
		'jvs_quote_details',
		'Chi tiết Yêu cầu báo giá',
		'jvs_render_quote_meta_box',
		'jvs_quote',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'jvs_add_quote_meta_box' );

function jvs_render_quote_meta_box( $post ) {
	wp_nonce_field( 'jvs_save_quote_meta', 'jvs_quote_meta_nonce' );
	$name    = get_post_meta( $post->ID, '_jvs_quote_name', true );
	$phone   = get_post_meta( $post->ID, '_jvs_quote_phone', true );
	$email   = get_post_meta( $post->ID, '_jvs_quote_email', true );
	$company = get_post_meta( $post->ID, '_jvs_quote_company', true );
	$item    = get_post_meta( $post->ID, '_jvs_quote_item', true );
	$note    = get_post_meta( $post->ID, '_jvs_quote_note', true );
	$status  = get_post_meta( $post->ID, '_jvs_quote_status', true );
	?>
	<table class="form-table">
		<tr><th>Họ và tên</th><td><?php echo esc_html( $name ); ?></td></tr>
		<tr><th>Số điện thoại</th><td><?php echo esc_html( $phone ); ?></td></tr>
		<tr><th>Email</th><td><?php echo esc_html( $email ); ?></td></tr>
		<tr><th>Công ty / Trường học</th><td><?php echo esc_html( $company ); ?></td></tr>
		<tr><th>Sản phẩm / Giải pháp</th><td><?php echo esc_html( $item ); ?></td></tr>
		<tr><th>Ghi chú</th><td><?php echo nl2br( esc_html( $note ) ); ?></td></tr>
		<tr>
			<th><label for="jvs_quote_status">Trạng thái xử lý</label></th>
			<td>
				<select id="jvs_quote_status" name="jvs_quote_status">
					<option value="new" <?php selected( $status, 'new' ); ?>>Mới tiếp nhận</option>
					<option value="processing" <?php selected( $status, 'processing' ); ?>>Đang tư vấn</option>
					<option value="quoted" <?php selected( $status, 'quoted' ); ?>>Đã báo giá</option>
				</select>
			</td>
		</tr>
	</table>
	<?php
}

function jvs_save_quote_meta_box( $post_id ) {
	if ( ! isset( $_POST['jvs_quote_meta_nonce'] ) || ! wp_verify_nonce( $_POST['jvs_quote_meta_nonce'], 'jvs_save_quote_meta' ) ) {
		return;
	}
	if ( isset( $_POST['jvs_quote_status'] ) ) {
		update_post_meta( $post_id, '_jvs_quote_status', sanitize_text_field( wp_unslash( $_POST['jvs_quote_status'] ) ) );
	}
}
add_action( 'save_post_jvs_quote', 'jvs_save_quote_meta_box' );

/**
 * Shortcode [jvs_quote_form] for frontend quote requests.
 */
function jvs_quote_form_shortcode() {
	$prefill_item = isset( $_GET['san_pham'] ) ? sanitize_text_field( wp_unslash( $_GET['san_pham'] ) ) : '';
	$nonce        = wp_create_nonce( 'jvs_quote_submit' );
	$ajax_url     = admin_url( 'admin-ajax.php' );

	ob_start();
	?>
	<form id="jvs-quote-form" class="jvs-quote-form" style="max-width:640px;display:grid;gap:12px;">
		<input type="hidden" name="action" value="jvs_submit_quote" />
		<input type="hidden" name="nonce" value="<?php echo esc_attr( $nonce ); ?>" />
		<div>
			<label>Họ và tên *</label>
			<input type="text" name="name" required style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;" />
		</div>
		<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
			<div>
				<label>Số điện thoại *</label>
				<input type="tel" name="phone" required style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;" />
			</div>
			<div>
				<label>Email</label>
				<input type="email" name="email" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;" />
			</div>
		</div>
		<div>
			<label>Công ty / Đơn vị / Trường học</label>
			<input type="text" name="company" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;" />
		</div>
		<div>
			<label>Sản phẩm / Giải pháp quan tâm</label>
			<input type="text" name="item" value="<?php echo esc_attr( $prefill_item ); ?>" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;" />
		</div>
		<div>
			<label>Nội dung yêu cầu</label>
			<textarea name="note" rows="4" style="width:100%;padding:10px;border:1px solid #cbd5e1;border-radius:6px;"></textarea>
		</div>
		<button type="submit" style="background:#d71920;color:#fff;border:none;padding:12px 24px;border-radius:8px;font-weight:600;cursor:pointer;">
			Gửi yêu cầu báo giá
		</button>
		<div id="jvs-quote-msg" style="font-weight:600;"></div>
	</form>
	<script>
	document.getElementById('jvs-quote-form')?.addEventListener('submit', async function(e) {
		e.preventDefault();
		const msg = document.getElementById('jvs-quote-msg');
		msg.textContent = 'Đang gửi yêu cầu...';
		msg.style.color = '#334155';
		const res = await fetch(<?php echo wp_json_encode( $ajax_url ); ?>, {
			method: 'POST',
			body: new FormData(this)
		});
		const data = await res.json();
		msg.textContent = data.data?.message || (data.success ? 'Đã gửi thành công!' : 'Có lỗi xảy ra.');
		msg.style.color = data.success ? '#16a34a' : '#dc2626';
		if (data.success) this.reset();
	});
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'jvs_quote_form', 'jvs_quote_form_shortcode' );

/**
 * AJAX handler for [jvs_quote_form].
 */
function jvs_ajax_submit_quote() {
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'jvs_quote_submit' ) ) {
		wp_send_json_error( array( 'message' => 'Phiên làm việc không hợp lệ, vui lòng tải lại trang.' ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$company = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$item    = isset( $_POST['item'] ) ? sanitize_text_field( wp_unslash( $_POST['item'] ) ) : '';
	$note    = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';

	if ( empty( $name ) || empty( $phone ) ) {
		wp_send_json_error( array( 'message' => 'Vui lòng nhập đầy đủ Họ tên và Số điện thoại.' ) );
	}

	$title   = $name . ( $item ? ' - ' . $item : '' );
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'jvs_quote',
			'post_title'  => $title,
			'post_status' => 'publish',
		)
	);

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => 'Không thể lưu yêu cầu, vui lòng thử lại.' ) );
	}

	update_post_meta( $post_id, '_jvs_quote_name', $name );
	update_post_meta( $post_id, '_jvs_quote_phone', $phone );
	update_post_meta( $post_id, '_jvs_quote_email', $email );
	update_post_meta( $post_id, '_jvs_quote_company', $company );
	update_post_meta( $post_id, '_jvs_quote_item', $item );
	update_post_meta( $post_id, '_jvs_quote_note', $note );
	update_post_meta( $post_id, '_jvs_quote_status', 'new' );

	wp_send_json_success( array( 'message' => 'Cảm ơn bạn! JVS đã tiếp nhận yêu cầu báo giá và sẽ liên hệ sớm nhất.' ) );
}
add_action( 'wp_ajax_jvs_submit_quote', 'jvs_ajax_submit_quote' );
add_action( 'wp_ajax_nopriv_jvs_submit_quote', 'jvs_ajax_submit_quote' );
