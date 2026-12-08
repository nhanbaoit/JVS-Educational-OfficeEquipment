<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Idempotently seed initial JVS data (categories, brands, sample products, solutions, projects, services, quote page).
 */
function jvs_seed_initial_data() {
	if ( get_option( 'jvs_seeded_v1' ) ) {
		return;
	}

	// Turn off WooCommerce "Coming soon" mode so site is immediately visible
	update_option( 'woocommerce_coming_soon', 'no' );

	// 1. Seed 10 Product Categories
	$product_cats = array(
		'Màn hình',
		'Máy chiếu',
		'Máy scan',
		'Máy in',
		'Máy photocopy',
		'Máy tính',
		'Máy hủy tài liệu',
		'Máy chấm công',
		'Camera giám sát',
		'STEM',
	);

	$cat_ids = array();
	if ( taxonomy_exists( 'product_cat' ) ) {
		foreach ( $product_cats as $cat_name ) {
			$term = term_exists( $cat_name, 'product_cat' );
			if ( ! $term ) {
				$term = wp_insert_term( $cat_name, 'product_cat' );
			}
			if ( ! is_wp_error( $term ) ) {
				$cat_ids[ $cat_name ] = (int) $term['term_id'];
			}
		}
	}

	// 2. Seed Brands
	$brands    = array( 'SUMMY', 'MAGITECH', 'Canon', 'HP', 'Plustek', 'RICOH', 'Boxlight', 'Dahua', 'IMOU', 'Oki' );
	$brand_ids = array();
	if ( taxonomy_exists( 'jvs_brand' ) ) {
		foreach ( $brands as $brand_name ) {
			$term = term_exists( $brand_name, 'jvs_brand' );
			if ( ! $term ) {
				$term = wp_insert_term( $brand_name, 'jvs_brand' );
			}
			if ( ! is_wp_error( $term ) ) {
				$brand_ids[ $brand_name ] = (int) $term['term_id'];
			}
		}
	}

	// 3. Seed Sample WooCommerce Products
	if ( class_exists( 'WC_Product_Simple' ) ) {
		$sample_products = array(
			array(
				'name'     => 'Màn hình tương tác SUMMY 65 inch S65AY',
				'cat'      => 'Màn hình',
				'brand'    => 'SUMMY',
				'model'    => 'S65AY',
				'warranty' => '24 tháng chính hãng',
				'desc'     => 'Màn hình tương tác thông minh SUMMY 65 inch phục vụ phòng học thông minh, STEM và phòng họp doanh nghiệp.',
			),
			array(
				'name'     => 'Máy hủy tài liệu MAGITECH DM-120C',
				'cat'      => 'Máy hủy tài liệu',
				'brand'    => 'MAGITECH',
				'model'    => 'DM-120C',
				'warranty' => '12 tháng chính hãng',
				'desc'     => 'Máy hủy tài liệu văn phòng công suất cao, vận hành êm ái, bảo mật thông tin doanh nghiệp.',
			),
			array(
				'name'     => 'Máy scan Plustek SmartOffice PS3180U',
				'cat'      => 'Máy scan',
				'brand'    => 'Plustek',
				'model'    => 'PS3180U',
				'warranty' => '12 tháng chính hãng',
				'desc'     => 'Máy scan tài liệu hai mặt tốc độ cao chuyên dụng cho số hóa hồ sơ cơ quan và doanh nghiệp.',
			),
			array(
				'name'     => 'Máy photocopy Ricoh IM 8000',
				'cat'      => 'Máy photocopy',
				'brand'    => 'RICOH',
				'model'    => 'IM 8000',
				'warranty' => '24 tháng chính hãng',
				'desc'     => 'Máy photocopy đa chức năng tốc độ cao dành cho văn phòng thông minh và doanh nghiệp lớn.',
			),
		);

		foreach ( $sample_products as $item ) {
			if ( get_page_by_title( $item['name'], OBJECT, 'product' ) ) {
				continue;
			}
			$product = new WC_Product_Simple();
			$product->set_name( $item['name'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_description( $item['desc'] );
			$product->set_short_description( $item['desc'] );
			$product->set_stock_status( 'instock' );
			if ( isset( $cat_ids[ $item['cat'] ] ) ) {
				$product->set_category_ids( array( $cat_ids[ $item['cat'] ] ) );
			}
			$pid = $product->save();
			if ( $pid && isset( $brand_ids[ $item['brand'] ] ) ) {
				wp_set_object_terms( $pid, array( $brand_ids[ $item['brand'] ] ), 'jvs_brand' );
			}
			update_post_meta( $pid, '_jvs_product_model', $item['model'] );
			update_post_meta( $pid, '_jvs_product_origin', 'Chính hãng ' . $item['brand'] );
			update_post_meta( $pid, '_jvs_product_warranty', $item['warranty'] );
		}
	}

	// 4. Seed 4 Solutions
	$solutions = array(
		array(
			'title'    => 'Giải pháp Giáo dục',
			'subtitle' => 'Phòng học thông minh, STEM, thiết bị dạy và học hiện đại',
			'benefits' => "Tích hợp màn hình tương tác và phần mềm giảng dạy\nMô hình phòng Lab STEAM chuẩn quốc tế\nĐào tạo và chuyển giao công nghệ cho giáo viên",
		),
		array(
			'title'    => 'Giải pháp Phòng họp',
			'subtitle' => 'Hội nghị, cộng tác trực tuyến, trình chiếu chuyên nghiệp',
			'benefits' => "Họp trực tuyến đa điểm sắc nét\nKết nối không dây đa thiết bị\nÂm thanh và hiển thị đồng bộ cho phòng họp lớn",
		),
		array(
			'title'    => 'Số hóa tài liệu',
			'subtitle' => 'Scan, quản lý và lưu trữ tài liệu an toàn, hiệu quả',
			'benefits' => "Máy scan tốc độ cao Plustek / Ricoh\nNhận diện ký tự OCR tiếng Việt chính xác\nLưu trữ và tra cứu hồ sơ tập trung",
		),
		array(
			'title'    => 'Giải pháp Camera giám sát',
			'subtitle' => 'Giám sát, kiểm soát ra vào, đảm bảo an toàn cho cơ quan, doanh nghiệp',
			'benefits' => "Camera AI nhận diện thông minh\nKiểm soát ra vào bằng khuôn mặt / thẻ từ\nQuản lý tập trung qua mạng 24/7",
		),
	);

	foreach ( $solutions as $index => $sol ) {
		if ( get_page_by_title( $sol['title'], OBJECT, 'jvs_solution' ) ) {
			continue;
		}
		$sid = wp_insert_post(
			array(
				'post_type'    => 'jvs_solution',
				'post_title'   => $sol['title'],
				'post_content' => $sol['subtitle'],
				'post_status'  => 'publish',
				'menu_order'   => $index + 1,
			)
		);
		if ( $sid && ! is_wp_error( $sid ) ) {
			update_post_meta( $sid, '_jvs_solution_subtitle', $sol['subtitle'] );
			update_post_meta( $sid, '_jvs_solution_benefits', $sol['benefits'] );
		}
	}

	// 5. Seed 5 Projects (ordered sequentially via menu_order)
	$projects = array(
		array(
			'title'    => 'Hệ thống kiểm soát ra vào và máy chiếu tại Trường Quốc tế Á Châu',
			'client'   => 'Trường Quốc tế Á Châu',
			'location' => 'TP. Hồ Chí Minh',
		),
		array(
			'title'    => 'Hệ thống camera an ninh tại chung cư Masteri',
			'client'   => 'Chung cư Masteri',
			'location' => 'TP. Hồ Chí Minh',
		),
		array(
			'title'    => 'Hệ thống màn hình và loa tại Đại học Y Dược',
			'client'   => 'Đại học Y Dược TP.HCM',
			'location' => 'TP. Hồ Chí Minh',
		),
		array(
			'title'    => 'Phòng họp trực tuyến cho Tổng công ty Bia Sài Gòn',
			'client'   => 'Tổng công ty Bia Sài Gòn (SABECO)',
			'location' => 'TP. Hồ Chí Minh',
		),
		array(
			'title'    => 'Hệ thống máy chiếu tại Đại học Cần Thơ',
			'client'   => 'Đại học Cần Thơ',
			'location' => 'Cần Thơ',
		),
	);

	foreach ( $projects as $index => $proj ) {
		if ( get_page_by_title( $proj['title'], OBJECT, 'jvs_project' ) ) {
			continue;
		}
		$prid = wp_insert_post(
			array(
				'post_type'    => 'jvs_project',
				'post_title'   => $proj['title'],
				'post_content' => $proj['title'],
				'post_status'  => 'publish',
				'menu_order'   => $index + 1,
			)
		);
		if ( $prid && ! is_wp_error( $prid ) ) {
			update_post_meta( $prid, '_jvs_project_client', $proj['client'] );
			update_post_meta( $prid, '_jvs_project_location', $proj['location'] );
			update_post_meta( $prid, '_jvs_project_year', '2025' );
		}
	}

	// 6. Seed 5 Services (Năng lực triển khai & Dịch vụ)
	$services = array(
		'Tư vấn giải pháp'     => 'Phân tích nhu cầu, đề xuất phương án phù hợp',
		'Khảo sát thực tế'     => 'Đánh giá hiện trạng, lập phương án triển khai',
		'Cung cấp thiết bị'    => 'Sản phẩm chính hãng, đầy đủ chứng từ CO/CQ',
		'Thi công lắp đặt'     => 'Đúng tiến độ, an toàn, thẩm mỹ cao',
		'Bàn giao và hỗ trợ'   => 'Hướng dẫn sử dụng, bảo trì và hậu mãi tận tâm',
	);
	$s_idx = 1;
	foreach ( $services as $s_title => $s_desc ) {
		if ( ! get_page_by_title( $s_title, OBJECT, 'jvs_service' ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'jvs_service',
					'post_title'   => $s_title,
					'post_excerpt' => $s_desc,
					'post_content' => $s_desc,
					'post_status'  => 'publish',
					'menu_order'   => $s_idx++,
				)
			);
		}
	}

	// 7. Seed News Categories
	$news_cats = array(
		'Tin doanh nghiệp',
		'Tin sản phẩm và Công nghệ',
		'Tư vấn lựa chọn thiết bị',
		'Hướng dẫn sử dụng',
		'Ứng dụng và Giải pháp',
		'Thị trường và Xu hướng',
	);
	foreach ( $news_cats as $nc ) {
		if ( ! term_exists( $nc, 'category' ) ) {
			wp_insert_term( $nc, 'category' );
		}
	}

	// 8. Seed Quote Request Page
	if ( ! get_page_by_path( 'yeu-cau-bao-gia' ) ) {
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Yêu cầu báo giá',
				'post_name'    => 'yeu-cau-bao-gia',
				'post_content' => '[jvs_quote_form]',
				'post_status'  => 'publish',
			)
		);
	}

	update_option( 'jvs_seeded_v1', 1 );
}

/**
 * Seed additional categories, brands, products, projects and news matching the Stitch JVS layout.
 */
function jvs_seed_v2_stitch_data() {
	if ( get_option( 'jvs_seeded_v2' ) ) {
		return;
	}

	// Extra product categories from Stitch sidebar & sections
	$extra_cats = array(
		'Màn hình tương tác',
		'Màn hình cường lực',
		'Màn hình quảng cáo',
		'Màn hình Digital Signage',
		'Camera AI',
		'Bảng trượt Hàn Quốc',
		'Phần mềm bản quyền',
	);

	$cat_ids = array();
	foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) as $t ) {
		$cat_ids[ $t->name ] = (int) $t->term_id;
	}
	foreach ( $extra_cats as $c_name ) {
		if ( ! isset( $cat_ids[ $c_name ] ) ) {
			$term = wp_insert_term( $c_name, 'product_cat' );
			if ( ! is_wp_error( $term ) ) {
				$cat_ids[ $c_name ] = (int) $term['term_id'];
			}
		}
	}

	// Extra brands from Stitch 8-col brand bar
	$extra_brands = array( 'RICOH', 'BOXLIGHT', 'EIKI', 'IQBOARD', 'MAGITECH', 'PLUSTEK', 'SUMMY', 'GRUNDIG' );
	$brand_ids    = array();
	foreach ( get_terms( array( 'taxonomy' => 'jvs_brand', 'hide_empty' => false ) ) as $b ) {
		$brand_ids[ strtoupper( $b->name ) ] = (int) $b->term_id;
	}
	foreach ( $extra_brands as $b_name ) {
		if ( ! isset( $brand_ids[ strtoupper( $b_name ) ] ) ) {
			$term = wp_insert_term( $b_name, 'jvs_brand' );
			if ( ! is_wp_error( $term ) ) {
				$brand_ids[ strtoupper( $b_name ) ] = (int) $term['term_id'];
			}
		}
	}

	// Sample products per section
	if ( class_exists( 'WC_Product_Simple' ) ) {
		$products = array(
			array( 'name' => 'Màn hình tương tác RICOH A6510', 'cat' => 'Màn hình tương tác', 'brand' => 'RICOH', 'price' => '', 'model' => 'A6510' ),
			array( 'name' => 'Màn hình tương tác RICOH A7510 75 Inch', 'cat' => 'Màn hình tương tác', 'brand' => 'RICOH', 'price' => '', 'model' => 'A7510' ),
			array( 'name' => 'Màn hình tương tác RICOH A8610 86 Inch', 'cat' => 'Màn hình tương tác', 'brand' => 'RICOH', 'price' => '', 'model' => 'A8610' ),
			array( 'name' => 'Màn hình tương tác EIKI 65 inch I65HTV100', 'cat' => 'Màn hình tương tác', 'brand' => 'EIKI', 'price' => '51850000', 'model' => 'I65HTV100' ),
			array( 'name' => 'Màn hình cường lực SUMMY PRO65', 'cat' => 'Màn hình cường lực', 'brand' => 'SUMMY', 'price' => '24100000', 'model' => 'PRO65' ),
			array( 'name' => 'Màn hình cường lực SUMMY PRO75', 'cat' => 'Màn hình cường lực', 'brand' => 'SUMMY', 'price' => '', 'model' => 'PRO75' ),
			array( 'name' => 'Màn hình cường lực SUMMY PRO85', 'cat' => 'Màn hình cường lực', 'brand' => 'SUMMY', 'price' => '', 'model' => 'PRO85' ),
			array( 'name' => 'Màn hình cường lực SUMMY PRO100', 'cat' => 'Màn hình cường lực', 'brand' => 'SUMMY', 'price' => '', 'model' => 'PRO100' ),
			array( 'name' => 'IQBOARD SF1 PRO 43/55 inch', 'cat' => 'Màn hình quảng cáo', 'brand' => 'IQBOARD', 'price' => '', 'model' => 'SF1 PRO' ),
			array( 'name' => 'IQBOARD SF1 BASIC 43/65 inch', 'cat' => 'Màn hình quảng cáo', 'brand' => 'IQBOARD', 'price' => '', 'model' => 'SF1 BASIC' ),
			array( 'name' => 'Máy scan Plustek X-Mini', 'cat' => 'Máy scan', 'brand' => 'PLUSTEK', 'price' => '17000000', 'model' => 'X-Mini' ),
			array( 'name' => 'Máy scan Plustek X150', 'cat' => 'Máy scan', 'brand' => 'PLUSTEK', 'price' => '26000000', 'model' => 'X150' ),
			array( 'name' => 'Máy scan Plustek A300 Plus', 'cat' => 'Máy scan', 'brand' => 'PLUSTEK', 'price' => '36000000', 'model' => 'A300 Plus' ),
			array( 'name' => 'Máy chiếu laser Boxlight AYX402', 'cat' => 'Máy chiếu', 'brand' => 'BOXLIGHT', 'price' => '32875000', 'model' => 'AYX402' ),
			array( 'name' => 'Máy chiếu laser Boxlight AYU606', 'cat' => 'Máy chiếu', 'brand' => 'BOXLIGHT', 'price' => '', 'model' => 'AYU606' ),
			array( 'name' => 'Máy chiếu laser Boxlight AYX552', 'cat' => 'Máy chiếu', 'brand' => 'BOXLIGHT', 'price' => '', 'model' => 'AYX552' ),
			array( 'name' => 'Máy hủy tài liệu Magitech XM-200C', 'cat' => 'Máy hủy tài liệu', 'brand' => 'MAGITECH', 'price' => '31840000', 'model' => 'XM-200C' ),
			array( 'name' => 'Máy hủy tài liệu Magitech XM-300C', 'cat' => 'Máy hủy tài liệu', 'brand' => 'MAGITECH', 'price' => '35750000', 'model' => 'XM-300C' ),
			array( 'name' => 'Máy hủy tài liệu Magitech DM-300M', 'cat' => 'Máy hủy tài liệu', 'brand' => 'MAGITECH', 'price' => '8360000', 'model' => 'DM-300M' ),
			array( 'name' => 'Hệ bảng trượt ngang SS01', 'cat' => 'Bảng trượt Hàn Quốc', 'brand' => 'SUMMY', 'price' => '', 'model' => 'SS01' ),
			array( 'name' => 'Hệ bảng trượt ngang SS02', 'cat' => 'Bảng trượt Hàn Quốc', 'brand' => 'SUMMY', 'price' => '', 'model' => 'SS02' ),
		);

		foreach ( $products as $item ) {
			if ( get_page_by_title( $item['name'], OBJECT, 'product' ) ) {
				continue;
			}
			$p = new WC_Product_Simple();
			$p->set_name( $item['name'] );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'visible' );
			$p->set_stock_status( 'instock' );
			if ( '' !== $item['price'] ) {
				$p->set_regular_price( $item['price'] );
			}
			if ( isset( $cat_ids[ $item['cat'] ] ) ) {
				$p->set_category_ids( array( $cat_ids[ $item['cat'] ] ) );
			}
			$pid = $p->save();
			if ( $pid && isset( $brand_ids[ strtoupper( $item['brand'] ) ] ) ) {
				wp_set_object_terms( $pid, array( $brand_ids[ strtoupper( $item['brand'] ) ] ), 'jvs_brand' );
			}
			update_post_meta( $pid, '_jvs_product_model', $item['model'] );
			update_post_meta( $pid, '_jvs_product_origin', 'Chính hãng ' . $item['brand'] );
			update_post_meta( $pid, '_jvs_product_warranty', '24 tháng chính hãng' );
		}
	}

	// 6th Project for Bento Grid
	if ( ! get_page_by_title( 'Dự án camera xưởng gỗ Alpha', OBJECT, 'jvs_project' ) ) {
		$prid = wp_insert_post(
			array(
				'post_type'    => 'jvs_project',
				'post_title'   => 'Dự án camera xưởng gỗ Alpha',
				'post_content' => 'Triển khai hệ thống camera giám sát an ninh cho nhà xưởng gỗ Alpha.',
				'post_status'  => 'publish',
				'menu_order'   => 6,
			)
		);
		if ( $prid && ! is_wp_error( $prid ) ) {
			update_post_meta( $prid, '_jvs_project_client', 'Xưởng gỗ Alpha' );
			update_post_meta( $prid, '_jvs_project_location', 'Bình Dương' );
			update_post_meta( $prid, '_jvs_project_year', '2025' );
		}
	}

	// Sample News Posts matching Stitch categories
	$news_items = array(
		array(
			'title'   => 'Xây dựng văn phòng thông minh với hệ sinh thái thiết bị và công nghệ Ricoh',
			'cat'     => 'Giải pháp công nghệ',
			'excerpt' => 'Trong quá trình chuyển đổi số, văn phòng hiện đại không chỉ cần những thiết bị có hiệu suất cao mà còn cần khả năng kết nối đồng bộ.',
		),
		array(
			'title'   => 'Phân tích tổng chi phí sở hữu máy photocopy Ricoh trong doanh nghiệp',
			'cat'     => 'Giải pháp công nghệ',
			'excerpt' => 'Đánh giá chi phí vận hành, mực in, bảo trì và tuổi thọ thiết bị Ricoh cho doanh nghiệp.',
		),
		array(
			'title'   => 'Bảo mật tài liệu và kiểm soát người dùng trên máy photocopy Ricoh',
			'cat'     => 'Giải pháp công nghệ',
			'excerpt' => 'Giải pháp xác thực thẻ từ và mã hóa tài liệu in ấn an toàn cho cơ quan và doanh nghiệp.',
		),
		array(
			'title'   => 'Ricoh Always Current Technology',
			'cat'     => 'Tin sản phẩm',
			'excerpt' => 'Nền tảng cập nhật tính năng liên tục giúp thiết bị văn phòng luôn hiện đại theo thời gian.',
		),
		array(
			'title'   => 'Ricoh IM Series – Thế hệ máy photocopy đa chức năng',
			'cat'     => 'Tin sản phẩm',
			'excerpt' => 'Dòng máy photocopy thông minh Ricoh IM Series thế hệ mới do JVS phân phối chính hãng.',
		),
	);

	foreach ( $news_items as $ni ) {
		$cat_term = term_exists( $ni['cat'], 'category' );
		if ( ! $cat_term ) {
			$cat_term = wp_insert_term( $ni['cat'], 'category' );
		}
		$cid = ! is_wp_error( $cat_term ) ? (int) $cat_term['term_id'] : 1;
		if ( ! get_page_by_title( $ni['title'], OBJECT, 'post' ) ) {
			wp_insert_post(
				array(
					'post_type'     => 'post',
					'post_title'    => $ni['title'],
					'post_excerpt'  => $ni['excerpt'],
					'post_content'  => $ni['excerpt'],
					'post_status'   => 'publish',
					'post_category' => array( $cid ),
				)
			);
		}
	}

	// Ensure a static Homepage exists and is set in WordPress Reading settings
	$home_page = get_page_by_path( 'trang-chu' );
	if ( ! $home_page ) {
		$home_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Trang chủ',
				'post_name'    => 'trang-chu',
				'post_content' => '',
				'post_status'  => 'publish',
			)
		);
	} else {
		$home_id = $home_page->ID;
	}
	if ( $home_id && ! is_wp_error( $home_id ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	update_option( 'jvs_seeded_v2', 1 );
}

