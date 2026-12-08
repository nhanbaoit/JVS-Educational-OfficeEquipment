<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types and taxonomies for JVS.
 */
function jvs_register_post_types_and_taxonomies() {
	// 1. Giải pháp (Solutions)
	register_post_type(
		'jvs_solution',
		array(
			'labels'       => array(
				'name'          => 'Giải pháp',
				'singular_name' => 'Giải pháp',
				'add_new_item'  => 'Thêm Giải pháp mới',
				'edit_item'     => 'Chỉnh sửa Giải pháp',
				'menu_name'     => 'Giải pháp JVS',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'giai-phap' ),
			'menu_icon'    => 'dashicons-lightbulb',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'jvs_solution_cat',
		'jvs_solution',
		array(
			'labels'       => array(
				'name'          => 'Nhóm giải pháp',
				'singular_name' => 'Nhóm giải pháp',
			),
			'hierarchical' => true,
			'public'       => true,
			'rewrite'      => array( 'slug' => 'nhom-giai-phap' ),
			'show_in_rest' => true,
		)
	);

	// 2. Dự án tiêu biểu (Projects) - supports menu_order for chronological/custom ordering
	register_post_type(
		'jvs_project',
		array(
			'labels'       => array(
				'name'          => 'Dự án tiêu biểu',
				'singular_name' => 'Dự án',
				'add_new_item'  => 'Thêm Dự án mới',
				'edit_item'     => 'Chỉnh sửa Dự án',
				'menu_name'     => 'Dự án JVS',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'du-an' ),
			'menu_icon'    => 'dashicons-building',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'jvs_project_cat',
		'jvs_project',
		array(
			'labels'       => array(
				'name'          => 'Lĩnh vực dự án',
				'singular_name' => 'Lĩnh vực dự án',
			),
			'hierarchical' => true,
			'public'       => true,
			'rewrite'      => array( 'slug' => 'linh-vuc-du-an' ),
			'show_in_rest' => true,
		)
	);

	// 3. Dịch vụ & Năng lực triển khai (Services)
	register_post_type(
		'jvs_service',
		array(
			'labels'       => array(
				'name'          => 'Dịch vụ',
				'singular_name' => 'Dịch vụ',
				'add_new_item'  => 'Thêm Dịch vụ mới',
				'edit_item'     => 'Chỉnh sửa Dịch vụ',
				'menu_name'     => 'Dịch vụ JVS',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'dich-vu' ),
			'menu_icon'    => 'dashicons-admin-tools',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	// 4. Thương hiệu phân phối (Brands) for WooCommerce Products
	if ( post_type_exists( 'product' ) && ! taxonomy_exists( 'jvs_brand' ) ) {
		register_taxonomy(
			'jvs_brand',
			'product',
			array(
				'labels'       => array(
					'name'          => 'Thương hiệu',
					'singular_name' => 'Thương hiệu',
					'add_new_item'  => 'Thêm Thương hiệu mới',
				),
				'hierarchical' => true,
				'public'       => true,
				'rewrite'      => array( 'slug' => 'thuong-hieu' ),
				'show_in_rest' => true,
			)
		);
	}
}
add_action( 'init', 'jvs_register_post_types_and_taxonomies', 20 );

/**
 * Add meta boxes for Dự án (Project) and Giải pháp (Solution).
 */
function jvs_add_cpt_meta_boxes() {
	add_meta_box(
		'jvs_project_details',
		'Thông tin chi tiết Dự án',
		'jvs_render_project_meta_box',
		'jvs_project',
		'normal',
		'high'
	);

	add_meta_box(
		'jvs_solution_details',
		'Thông tin chi tiết Giải pháp',
		'jvs_render_solution_meta_box',
		'jvs_solution',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'jvs_add_cpt_meta_boxes' );

function jvs_render_project_meta_box( $post ) {
	wp_nonce_field( 'jvs_save_cpt_meta', 'jvs_cpt_meta_nonce' );
	$client   = get_post_meta( $post->ID, '_jvs_project_client', true );
	$location = get_post_meta( $post->ID, '_jvs_project_location', true );
	$year     = get_post_meta( $post->ID, '_jvs_project_year', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="jvs_project_client">Khách hàng / Đơn vị</label></th>
			<td><input type="text" id="jvs_project_client" name="jvs_project_client" value="<?php echo esc_attr( $client ); ?>" class="regular-text" /></td>
		</tr>
		<tr>
			<th><label for="jvs_project_location">Địa điểm triển khai</label></th>
			<td><input type="text" id="jvs_project_location" name="jvs_project_location" value="<?php echo esc_attr( $location ); ?>" class="regular-text" /></td>
		</tr>
		<tr>
			<th><label for="jvs_project_year">Thời gian hoàn thành</label></th>
			<td><input type="text" id="jvs_project_year" name="jvs_project_year" value="<?php echo esc_attr( $year ); ?>" class="regular-text" placeholder="VD: 2025" /></td>
		</tr>
	</table>
	<?php
}

function jvs_render_solution_meta_box( $post ) {
	wp_nonce_field( 'jvs_save_cpt_meta', 'jvs_cpt_meta_nonce' );
	$subtitle = get_post_meta( $post->ID, '_jvs_solution_subtitle', true );
	$benefits = get_post_meta( $post->ID, '_jvs_solution_benefits', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="jvs_solution_subtitle">Mô tả ngắn (hiển thị trên card)</label></th>
			<td><input type="text" id="jvs_solution_subtitle" name="jvs_solution_subtitle" value="<?php echo esc_attr( $subtitle ); ?>" class="large-text" /></td>
		</tr>
		<tr>
			<th><label for="jvs_solution_benefits">Lợi ích chính (mỗi dòng 1 ý)</label></th>
			<td><textarea id="jvs_solution_benefits" name="jvs_solution_benefits" rows="4" class="large-text"><?php echo esc_textarea( $benefits ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

function jvs_save_cpt_meta_boxes( $post_id ) {
	if ( ! isset( $_POST['jvs_cpt_meta_nonce'] ) || ! wp_verify_nonce( $_POST['jvs_cpt_meta_nonce'], 'jvs_save_cpt_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'jvs_project_client'    => '_jvs_project_client',
		'jvs_project_location'  => '_jvs_project_location',
		'jvs_project_year'      => '_jvs_project_year',
		'jvs_solution_subtitle' => '_jvs_solution_subtitle',
	);

	foreach ( $text_fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}

	if ( isset( $_POST['jvs_solution_benefits'] ) ) {
		update_post_meta( $post_id, '_jvs_solution_benefits', sanitize_textarea_field( wp_unslash( $_POST['jvs_solution_benefits'] ) ) );
	}
}
add_action( 'save_post', 'jvs_save_cpt_meta_boxes' );
