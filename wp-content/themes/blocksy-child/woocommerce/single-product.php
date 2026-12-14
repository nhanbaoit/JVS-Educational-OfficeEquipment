<?php
/**
 * JVS B2B Single Product Template (Chi tiết sản phẩm).
 *
 * Overrides WooCommerce single-product.php inside Blocksy Child theme.
 * Supports two states from real WooCommerce data:
 *   A) Priced & purchasable: WooCommerce price/sale + qty + Add to Cart
 *   B) Quote-only (no price set): "Liên hệ báo giá" + "Yêu cầu báo giá" + "In báo giá"
 * Stock status is always rendered independently of price.
 *
 * @package Blocksy_Child
 */

if (!defined('ABSPATH')) {
	exit;
}

get_header('shop');

while (have_posts()) :
	the_post();
	global $product;
	if (!$product instanceof WC_Product) {
		$product = wc_get_product(get_the_ID());
	}
	if (!$product instanceof WC_Product) {
		continue;
	}

	$product_id   = $product->get_id();
	$product_name = $product->get_name();
	$sku          = $product->get_sku();
	$brand_label  = function_exists('jvs_catalog_get_brand_label') ? jvs_catalog_get_brand_label($product_id) : '';
	$primary_cat  = jvs_pdp_get_primary_category($product_id);
	$shop_url     = (function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0) ? get_permalink(wc_get_page_id('shop')) : home_url('/san-pham/');

	$gallery      = jvs_pdp_get_gallery_images($product);
	$has_price    = jvs_pdp_has_price($product);
	$price_html   = $has_price ? jvs_catalog_get_price_html($product) : 'Liên hệ báo giá';
	$stock_badge  = jvs_catalog_get_stock_badge($product);

	$all_specs    = jvs_pdp_parse_specs($product);
	$quick_specs  = jvs_pdp_get_quick_specs($all_specs, 4);
	$linked_parts = jvs_pdp_get_linked_parts($product);
	$docs         = jvs_pdp_get_documents($product);
	$related_ids  = function_exists('wc_get_related_products') ? wc_get_related_products($product_id, 4) : array();

	$clean_name   = html_entity_decode(wp_strip_all_tags($product_name), ENT_QUOTES, 'UTF-8');
	$clean_sku    = html_entity_decode(wp_strip_all_tags($sku), ENT_QUOTES, 'UTF-8');
	$quote_url    = add_query_arg(
		array(
			'san-pham' => rawurlencode($clean_name),
			'model'    => rawurlencode($clean_sku !== '' ? $clean_sku : $clean_name),
		),
		home_url('/lien-he/')
	);
	$hotline      = trim((string) get_option('jvs_hotline', ''));

	// Split specs into 2 balanced groups for desktop 2-col display.
	$spec_half    = !empty($all_specs) ? (int) ceil(count($all_specs) / 2) : 0;
	$specs_left   = $spec_half > 0 ? array_slice($all_specs, 0, $spec_half) : array();
	$specs_right  = $spec_half > 0 ? array_slice($all_specs, $spec_half) : array();
	?>
	<div id="product-<?php the_ID(); ?>" <?php wc_product_class('jvs-pdp', $product); ?>>
		<div class="jvs-container" style="padding-top: 12px;">
			<?php do_action('woocommerce_before_single_product'); ?>
		</div>

		<!-- Breadcrumb -->
		<section class="jvs-pdp-head">
			<div class="jvs-container">
				<nav class="jvs-pdp-breadcrumb" aria-label="Breadcrumb">
					<a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
					<span>/</span>
					<a href="<?php echo esc_url($shop_url); ?>">Sản phẩm</a>
					<?php if ($primary_cat instanceof WP_Term) :
						$cat_link = get_term_link($primary_cat);
						if (!is_wp_error($cat_link)) :
					?>
						<span>/</span>
						<a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($primary_cat->name); ?></a>
					<?php endif; endif; ?>
					<span>/</span>
					<span class="jvs-pdp-breadcrumb-current"><?php echo esc_html($product_name); ?></span>
				</nav>
			</div>
		</section>

		<!-- Phần đầu trang sản phẩm: 2 cột 50/50 -->
		<section class="jvs-pdp-section">
			<div class="jvs-container jvs-pdp-top">
				<!-- Cột trái: Gallery ảnh -->
				<div class="jvs-pdp-gallery">
					<div class="jvs-pdp-main-img">
						<?php if (!empty($gallery)) : ?>
							<img id="jvs-pdp-main-img" src="<?php echo esc_url($gallery[0]['full']); ?>" alt="<?php echo esc_attr($gallery[0]['alt']); ?>">
							<button type="button" class="jvs-pdp-zoom-btn" onclick="jvsPdpOpenZoom()" aria-label="Phóng to ảnh sản phẩm">
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<circle cx="11" cy="11" r="8"></circle>
									<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
									<line x1="11" y1="8" x2="11" y2="14"></line>
									<line x1="8" y1="11" x2="14" y2="11"></line>
								</svg>
							</button>
						<?php endif; ?>
					</div>

					<?php if (count($gallery) > 1) : ?>
						<div class="jvs-pdp-thumbs" role="list" aria-label="Ảnh thu nhỏ sản phẩm">
							<?php foreach ($gallery as $idx => $g) : ?>
								<button
									type="button"
									class="jvs-pdp-thumb<?php echo $idx === 0 ? ' is-active' : ''; ?>"
									onclick="jvsPdpSwapImg(this, '<?php echo esc_url($g['full']); ?>')"
									aria-label="<?php echo esc_attr($product_name . ' - ảnh ' . ($idx + 1)); ?>"
								>
									<img src="<?php echo esc_url($g['thumb']); ?>" alt="<?php echo esc_attr($g['alt']); ?>">
								</button>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>

				<!-- Cột phải: Thông tin & Hành động -->
				<div class="jvs-pdp-info">
					<div class="jvs-pdp-meta">
						<?php if ($brand_label !== '') : ?>
							<span class="jvs-pdp-brand"><?php echo esc_html($brand_label); ?></span>
						<?php endif; ?>
						<?php if ($sku !== '') : ?>
							<span class="jvs-pdp-sku">Model / SKU: <?php echo esc_html($sku); ?></span>
						<?php endif; ?>
					</div>

					<h1 class="jvs-pdp-title"><?php echo esc_html($product_name); ?></h1>

					<!-- Giá hoặc Liên hệ báo giá -->
					<div class="jvs-pdp-price-box">
						<span class="jvs-pdp-price-now"><?php echo wp_kses_post($price_html); ?></span>
					</div>

					<!-- Tình trạng kho ở dòng riêng (độc lập với giá) -->
					<div>
						<span class="jvs-badge <?php echo esc_attr($stock_badge['class']); ?>">
							<?php echo esc_html($stock_badge['label']); ?>
						</span>
					</div>

					<!-- 3-5 thông số nổi bật -->
					<?php if (!empty($quick_specs)) : ?>
						<div class="jvs-pdp-quick-specs">
							<?php foreach ($quick_specs as $qs) : ?>
								<div class="jvs-pdp-spec-row">
									<span class="jvs-pdp-spec-key"><?php echo esc_html($qs['label']); ?></span>
									<span class="jvs-pdp-spec-val"><?php echo esc_html($qs['value']); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<!-- Vùng hành động chính -->
					<?php if ($has_price) : ?>
						<div class="jvs-pdp-actions">
							<?php woocommerce_template_single_add_to_cart(); ?>
						</div>
						<div class="jvs-pdp-consult-row">
							<a href="<?php echo esc_url($quote_url); ?>" class="jvs-link">
								Tư vấn kỹ thuật &amp; khảo sát lắp đặt &rarr;
							</a>
						</div>
					<?php else : ?>
						<div class="jvs-pdp-actions">
							<a href="<?php echo esc_url($quote_url); ?>" class="jvs-btn jvs-btn-primary" style="flex: 1; min-width: 220px;">
								Yêu cầu báo giá
							</a>
							<?php if ($hotline !== '') : ?>
								<a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $hotline)); ?>" class="jvs-btn jvs-btn-secondary">
									Gọi tư vấn <?php echo esc_html($hotline); ?>
								</a>
							<?php endif; ?>
						</div>
						<div class="jvs-pdp-consult-row">
							<button type="button" class="jvs-link" onclick="window.print()">
								In báo giá
							</button>
							<a href="<?php echo esc_url($quote_url); ?>" class="jvs-link">
								Tư vấn kỹ thuật &amp; khảo sát lắp đặt &rarr;
							</a>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>

		<!-- Thông tin chi tiết bên dưới (Tab Desktop + Accordion Mobile) -->
		<section class="jvs-pdp-section jvs-pdp-section--low">
			<div class="jvs-container">
				<!-- Desktop Tabs -->
				<div class="jvs-pdp-tabs-wrap">
					<div class="jvs-tabs-bar" role="tablist">
						<button type="button" class="jvs-tab-btn is-active" onclick="jvsPdpSwitchTab('specs', this)" role="tab" aria-selected="true">Thông số kỹ thuật</button>
						<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('desc', this)" role="tab" aria-selected="false">Mô tả sản phẩm</button>
						<?php if (!empty($linked_parts)) : ?>
							<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('parts', this)" role="tab" aria-selected="false">Vật tư, linh kiện</button>
						<?php endif; ?>
						<?php if (!empty($docs)) : ?>
							<button type="button" class="jvs-tab-btn" onclick="jvsPdpSwitchTab('docs', this)" role="tab" aria-selected="false">Tài liệu kỹ thuật</button>
						<?php endif; ?>
					</div>

					<!-- Tab 1: Thông số kỹ thuật (mở sẵn) -->
					<div id="jvs-pdp-tab-specs" class="jvs-tab-panel is-active">
						<?php if (!empty($all_specs)) : ?>
							<div class="jvs-specs-groups">
								<table class="jvs-specs-table">
									<tbody>
										<?php foreach ($specs_left as $row) : ?>
											<tr>
												<th><?php echo esc_html($row['label']); ?></th>
												<td><?php echo esc_html($row['value']); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
								<?php if (!empty($specs_right)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($specs_right as $row) : ?>
												<tr>
													<th><?php echo esc_html($row['label']); ?></th>
													<td><?php echo esc_html($row['value']); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php endif; ?>
							</div>
						<?php else : ?>
							<div class="jvs-desc-card">
								<?php echo wp_kses_post(wpautop($product->get_short_description())); ?>
							</div>
						<?php endif; ?>
					</div>

					<!-- Tab 2: Mô tả sản phẩm -->
					<div id="jvs-pdp-tab-desc" class="jvs-tab-panel">
						<div class="jvs-desc-card">
							<?php
							$desc_html = apply_filters('the_content', get_the_content());
							echo wp_kses_post(jvs_pdp_strip_emojis($desc_html));
							?>
						</div>
					</div>

					<!-- Tab 3: Vật tư, linh kiện (chỉ hiện khi có sản phẩm liên kết) -->
					<?php if (!empty($linked_parts)) : ?>
						<div id="jvs-pdp-tab-parts" class="jvs-tab-panel">
							<div class="jvs-catalog">
								<div class="jvs-catalog-grid">
									<?php foreach ($linked_parts as $part) :
										$p_url   = $part->get_permalink();
										$p_name  = $part->get_name();
										$p_brand = jvs_catalog_get_brand_label($part->get_id());
										$p_img   = jvs_catalog_get_product_image_url($part);
										$p_price = jvs_catalog_get_price_html($part);
										$p_stock = jvs_catalog_get_stock_badge($part);
									?>
										<article class="jvs-product-card">
											<div class="jvs-product-top">
												<a class="jvs-product-media" href="<?php echo esc_url($p_url); ?>">
													<img src="<?php echo esc_url($p_img); ?>" alt="<?php echo esc_attr($p_name); ?>" loading="lazy">
												</a>
												<?php if ($p_brand !== '') : ?>
													<div class="jvs-product-brand"><?php echo esc_html($p_brand); ?></div>
												<?php endif; ?>
												<h3 class="jvs-product-title"><a href="<?php echo esc_url($p_url); ?>"><?php echo esc_html($p_name); ?></a></h3>
											</div>
											<div class="jvs-product-footer">
												<div class="jvs-price-row">
													<span class="jvs-price"><?php echo wp_kses_post($p_price); ?></span>
													<span class="jvs-badge <?php echo esc_attr($p_stock['class']); ?>"><?php echo esc_html($p_stock['label']); ?></span>
												</div>
												<a href="<?php echo esc_url($p_url); ?>" class="jvs-btn jvs-btn-ghost">Xem chi tiết</a>
											</div>
										</article>
									<?php endforeach; ?>
								</div>
							</div>
						</div>
					<?php endif; ?>

					<!-- Tab 4: Tài liệu kỹ thuật (chỉ hiện khi có tài liệu thật) -->
					<?php if (!empty($docs)) : ?>
						<div id="jvs-pdp-tab-docs" class="jvs-tab-panel">
							<div class="jvs-desc-card">
								<ul style="margin: 0; padding-left: 18px;">
									<?php foreach ($docs as $doc) : ?>
										<li style="margin-bottom: 8px;">
											<a href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener noreferrer" class="jvs-link">
												<?php echo esc_html($doc['title']); ?> (PDF)
											</a>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<!-- Mobile Accordion (<= 768px) -->
				<div class="jvs-pdp-accordion-wrap">
					<div class="jvs-accordion-list">
						<details class="jvs-accordion-item" open>
							<summary class="jvs-accordion-summary">Thông số kỹ thuật</summary>
							<div class="jvs-accordion-body">
								<?php if (!empty($all_specs)) : ?>
									<table class="jvs-specs-table">
										<tbody>
											<?php foreach ($all_specs as $row) : ?>
												<tr>
													<th><?php echo esc_html($row['label']); ?></th>
													<td><?php echo esc_html($row['value']); ?></td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								<?php else : ?>
									<?php echo wp_kses_post(wpautop($product->get_short_description())); ?>
								<?php endif; ?>
							</div>
						</details>

						<details class="jvs-accordion-item">
							<summary class="jvs-accordion-summary">Mô tả sản phẩm</summary>
							<div class="jvs-accordion-body">
								<?php
								$desc_html_mob = apply_filters('the_content', get_the_content());
								echo wp_kses_post(jvs_pdp_strip_emojis($desc_html_mob));
								?>
							</div>
						</details>

						<?php if (!empty($linked_parts)) : ?>
							<details class="jvs-accordion-item">
								<summary class="jvs-accordion-summary">Vật tư, linh kiện</summary>
								<div class="jvs-accordion-body">
									<ul style="margin:0; padding-left:18px;">
										<?php foreach ($linked_parts as $part) : ?>
											<li style="margin-bottom:8px;">
												<a href="<?php echo esc_url($part->get_permalink()); ?>" class="jvs-link"><?php echo esc_html($part->get_name()); ?></a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</details>
						<?php endif; ?>

						<?php if (!empty($docs)) : ?>
							<details class="jvs-accordion-item">
								<summary class="jvs-accordion-summary">Tài liệu kỹ thuật</summary>
								<div class="jvs-accordion-body">
									<ul style="margin:0; padding-left:18px;">
										<?php foreach ($docs as $doc) : ?>
											<li style="margin-bottom:8px;">
												<a href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener noreferrer" class="jvs-link"><?php echo esc_html($doc['title']); ?> (PDF)</a>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</details>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Sản phẩm liên quan (tái sử dụng thẻ catalog JVS) -->
		<?php if (!empty($related_ids)) : ?>
			<section class="jvs-pdp-section jvs-pdp-related">
				<div class="jvs-container">
					<div class="jvs-related-head">
						<h2 class="jvs-related-title">Sản phẩm liên quan</h2>
						<a href="<?php echo esc_url($shop_url); ?>" class="jvs-link">Xem tất cả &rarr;</a>
					</div>

					<div class="jvs-catalog">
						<div class="jvs-catalog-grid">
							<?php foreach ($related_ids as $rel_id) :
								$rel = wc_get_product($rel_id);
								if (!$rel instanceof WC_Product) {
									continue;
								}
								$r_url   = $rel->get_permalink();
								$r_name  = $rel->get_name();
								$r_brand = jvs_catalog_get_brand_label($rel->get_id());
								$r_img   = jvs_catalog_get_product_image_url($rel);
								$r_price = jvs_catalog_get_price_html($rel);
								$r_stock = jvs_catalog_get_stock_badge($rel);
								$r_sku   = $rel->get_sku();
							?>
								<article class="jvs-product-card">
									<div class="jvs-product-top">
										<a class="jvs-product-media" href="<?php echo esc_url($r_url); ?>">
											<?php if ($r_img !== '') : ?>
												<img src="<?php echo esc_url($r_img); ?>" alt="<?php echo esc_attr($r_name); ?>" loading="lazy">
											<?php endif; ?>
										</a>
										<?php if ($r_brand !== '') : ?>
											<div class="jvs-product-brand"><?php echo esc_html($r_brand); ?></div>
										<?php endif; ?>
										<h3 class="jvs-product-title">
											<a href="<?php echo esc_url($r_url); ?>"><?php echo esc_html($r_name); ?></a>
										</h3>
										<?php if ($r_sku !== '') : ?>
											<div class="jvs-product-sku">Model/SKU: <?php echo esc_html($r_sku); ?></div>
										<?php endif; ?>
									</div>
									<div class="jvs-product-footer">
										<div class="jvs-price-row">
											<span class="jvs-price"><?php echo wp_kses_post($r_price); ?></span>
											<span class="jvs-badge <?php echo esc_attr($r_stock['class']); ?>">
												<?php echo esc_html($r_stock['label']); ?>
											</span>
										</div>
										<a href="<?php echo esc_url($r_url); ?>" class="jvs-btn jvs-btn-ghost">Xem chi tiết</a>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- Lightbox Zoom Modal -->
		<div id="jvs-pdp-lightbox" class="jvs-pdp-lightbox" role="dialog" aria-modal="true" aria-label="Xem ảnh phóng to" onclick="if(event.target===this)jvsPdpCloseZoom()">
			<button type="button" class="jvs-pdp-lightbox-close" onclick="jvsPdpCloseZoom()" aria-label="Đóng">&times;</button>
			<img id="jvs-pdp-lightbox-img" src="" alt="<?php echo esc_attr($product_name); ?>">
		</div>

		<?php do_action('woocommerce_after_single_product'); ?>
	</div>

	<script>
	function jvsPdpSwapImg(btn, fullSrc) {
		var main = document.getElementById('jvs-pdp-main-img');
		if (main) main.src = fullSrc;
		var thumbs = btn.parentElement.querySelectorAll('.jvs-pdp-thumb');
		for (var i = 0; i < thumbs.length; i++) thumbs[i].classList.remove('is-active');
		btn.classList.add('is-active');
	}
	function jvsPdpOpenZoom() {
		var main = document.getElementById('jvs-pdp-main-img');
		var lb = document.getElementById('jvs-pdp-lightbox');
		var lbImg = document.getElementById('jvs-pdp-lightbox-img');
		if (main && lb && lbImg) {
			if (lb.parentElement !== document.body) {
				document.body.appendChild(lb);
			}
			lbImg.src = main.src;
			lb.classList.add('is-open');
		}
	}
	function jvsPdpCloseZoom() {
		var lb = document.getElementById('jvs-pdp-lightbox');
		if (lb) lb.classList.remove('is-open');
	}
	document.addEventListener('keydown', function(e) {
		if (e.key === 'Escape') jvsPdpCloseZoom();
	});
	function jvsPdpSwitchTab(key, btn) {
		var bar = btn.parentElement.querySelectorAll('.jvs-tab-btn');
		for (var i = 0; i < bar.length; i++) {
			bar[i].classList.remove('is-active');
			bar[i].setAttribute('aria-selected', 'false');
		}
		btn.classList.add('is-active');
		btn.setAttribute('aria-selected', 'true');
		var panels = document.querySelectorAll('.jvs-pdp-tabs-wrap .jvs-tab-panel');
		for (var j = 0; j < panels.length; j++) {
			panels[j].classList.toggle('is-active', panels[j].id === 'jvs-pdp-tab-' + key);
		}
	}
	document.addEventListener('DOMContentLoaded', function() {
		var qtyWrap = document.querySelector('.jvs-pdp form.cart .quantity');
		var qtyInput = qtyWrap ? qtyWrap.querySelector('input.qty') : null;
		if (qtyWrap && qtyInput && !qtyWrap.querySelector('.jvs-qty-btn')) {
			var minus = document.createElement('button');
			minus.type = 'button';
			minus.className = 'jvs-qty-btn';
			minus.textContent = '−';
			minus.setAttribute('aria-label', 'Giảm số lượng');
			minus.onclick = function() {
				var min = parseInt(qtyInput.min || '1', 10);
				var val = parseInt(qtyInput.value || '1', 10) - 1;
				qtyInput.value = val < min ? min : val;
			};
			var plus = document.createElement('button');
			plus.type = 'button';
			plus.className = 'jvs-qty-btn';
			plus.textContent = '+';
			plus.setAttribute('aria-label', 'Tăng số lượng');
			plus.onclick = function() {
				var max = qtyInput.max ? parseInt(qtyInput.max, 10) : Infinity;
				var val = parseInt(qtyInput.value || '1', 10) + 1;
				qtyInput.value = val > max ? max : val;
			};
			qtyWrap.insertBefore(minus, qtyInput);
			qtyWrap.appendChild(plus);
		}
	});
	</script>
	<?php
endwhile;

// Suppress Blocksy Companion's generic "Trending now" carousel on B2B product detail pages.
remove_all_actions('blocksy:template:after', 50);
remove_all_actions('blocksy:content:bottom', 50);

get_footer('shop');
