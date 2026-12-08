<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enable B2B Catalog Mode for WooCommerce:
 * - Disable direct online purchasing / cart buttons.
 * - Replace loop button with "Xem chi tiết".
 * - Show stock status badge ("Còn hàng" / "Liên hệ") and Quote CTA on single product.
 */
add_filter( 'woocommerce_is_purchasable', '__return_false' );

function jvs_wc_catalog_setup() {
	// Remove price & add-to-cart from loop and single product
	remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
	remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
}
add_action( 'init', 'jvs_wc_catalog_setup' );

/**
 * Show stock badge + "Xem chi tiết" button on product archive/loop cards.
 */
function jvs_wc_loop_product_footer() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$in_stock    = $product->is_in_stock();
	$status_text = $in_stock ? 'Còn hàng' : 'Liên hệ đặt hàng';
	$status_cls  = $in_stock ? 'jvs-badge-instock' : 'jvs-badge-contact';
	?>
	<div class="jvs-product-loop-meta" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:10px;">
		<span class="<?php echo esc_attr( $status_cls ); ?>" style="font-size:13px;font-weight:600;color:<?php echo $in_stock ? '#16a34a' : '#d97706'; ?>;">
			● <?php echo esc_html( $status_text ); ?>
		</span>
		<a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" class="button jvs-btn-detail" style="border:1px solid #d71920;color:#d71920;background:#fff;border-radius:999px;padding:4px 14px;font-size:13px;font-weight:600;text-decoration:none;">
			Xem chi tiết →
		</a>
	</div>
	<?php
}
add_action( 'woocommerce_after_shop_loop_item', 'jvs_wc_loop_product_footer', 15 );

/**
 * Show technical meta + "Yêu cầu báo giá" CTA on single product page.
 */
function jvs_wc_single_product_b2b_box() {
	global $product;
	if ( ! $product ) {
		return;
	}
	$product_id = $product->get_id();
	$model      = get_post_meta( $product_id, '_jvs_product_model', true );
	$origin     = get_post_meta( $product_id, '_jvs_product_origin', true );
	$warranty   = get_post_meta( $product_id, '_jvs_product_warranty', true );
	$hotline    = jvs_get_option( 'hotline_sales', '0967 033 533' );
	$quote_url  = add_query_arg( 'san_pham', rawurlencode( get_the_title( $product_id ) ), home_url( '/yeu-cau-bao-gia/' ) );
	?>
	<div class="jvs-single-b2b-box" style="margin:16px 0;padding:16px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
		<?php if ( $model || $origin || $warranty ) : ?>
			<ul style="margin:0 0 14px;padding-left:18px;font-size:14px;line-height:1.7;">
				<?php if ( $model ) : ?>
					<li><strong>Model:</strong> <?php echo esc_html( $model ); ?></li>
				<?php endif; ?>
				<?php if ( $origin ) : ?>
					<li><strong>Xuất xứ:</strong> <?php echo esc_html( $origin ); ?></li>
				<?php endif; ?>
				<?php if ( $warranty ) : ?>
					<li><strong>Bảo hành:</strong> <?php echo esc_html( $warranty ); ?></li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>
		<div style="display:flex;flex-wrap:wrap;gap:10px;">
			<a href="<?php echo esc_url( $quote_url ); ?>" style="display:inline-block;background:#d71920;color:#fff;padding:10px 20px;border-radius:8px;font-weight:600;text-decoration:none;">
				Yêu cầu báo giá
			</a>
			<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $hotline ) ); ?>" style="display:inline-block;background:#fff;color:#d71920;border:1px solid #d71920;padding:10px 20px;border-radius:8px;font-weight:600;text-decoration:none;">
				Hotline: <?php echo esc_html( $hotline ); ?>
			</a>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'jvs_wc_single_product_b2b_box', 25 );

/**
 * Add B2B technical fields meta box to WooCommerce Product editor.
 */
function jvs_add_product_b2b_meta_box() {
	if ( ! post_type_exists( 'product' ) ) {
		return;
	}
	add_meta_box(
		'jvs_product_b2b_meta',
		'Thông số B2B JVS (Model, Xuất xứ, Bảo hành)',
		'jvs_render_product_b2b_meta_box',
		'product',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes', 'jvs_add_product_b2b_meta_box' );

function jvs_render_product_b2b_meta_box( $post ) {
	wp_nonce_field( 'jvs_save_product_b2b_meta', 'jvs_product_b2b_nonce' );
	$model    = get_post_meta( $post->ID, '_jvs_product_model', true );
	$origin   = get_post_meta( $post->ID, '_jvs_product_origin', true );
	$warranty = get_post_meta( $post->ID, '_jvs_product_warranty', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="jvs_product_model">Mã Model</label></th>
			<td><input type="text" id="jvs_product_model" name="jvs_product_model" value="<?php echo esc_attr( $model ); ?>" class="regular-text" placeholder="VD: S65AY / DM-120C / IM 8000" /></td>
		</tr>
		<tr>
			<th><label for="jvs_product_origin">Xuất xứ / Hãng</label></th>
			<td><input type="text" id="jvs_product_origin" name="jvs_product_origin" value="<?php echo esc_attr( $origin ); ?>" class="regular-text" placeholder="VD: Chính hãng" /></td>
		</tr>
		<tr>
			<th><label for="jvs_product_warranty">Bảo hành</label></th>
			<td><input type="text" id="jvs_product_warranty" name="jvs_product_warranty" value="<?php echo esc_attr( $warranty ); ?>" class="regular-text" placeholder="VD: 24 tháng chính hãng" /></td>
		</tr>
	</table>
	<?php
}

function jvs_save_product_b2b_meta_box( $post_id ) {
	if ( ! isset( $_POST['jvs_product_b2b_nonce'] ) || ! wp_verify_nonce( $_POST['jvs_product_b2b_nonce'], 'jvs_save_product_b2b_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'jvs_product_model'    => '_jvs_product_model',
		'jvs_product_origin'   => '_jvs_product_origin',
		'jvs_product_warranty' => '_jvs_product_warranty',
	);

	foreach ( $fields as $input => $meta ) {
		if ( isset( $_POST[ $input ] ) ) {
			update_post_meta( $post_id, $meta, sanitize_text_field( wp_unslash( $_POST[ $input ] ) ) );
		}
	}
}
add_action( 'save_post_product', 'jvs_save_product_b2b_meta_box' );
