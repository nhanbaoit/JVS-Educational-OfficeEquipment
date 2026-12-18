(function (wp) {
	if (!wp || !wp.blocks || !wp.element || !wp.blockEditor || !wp.components) {
		return;
	}

	var registerBlockType = wp.blocks.registerBlockType;
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var RangeControl = wp.components.RangeControl;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var ServerSideRender = wp.serverSideRender;

	var categoryOptions = (window.jvsHomeEditorData && Array.isArray(window.jvsHomeEditorData.categories))
		? window.jvsHomeEditorData.categories
		: [{ label: '— Tất cả chuyên mục —', value: '' }];

	var blocksConfig = [
		{
			name: 'jvs/home-hero',
			title: 'Trang chủ: Hero Banner',
			description: 'Banner đầu trang chủ với tiêu đề, mô tả, nút CTA và ảnh nền.',
			icon: 'cover-image',
			attributes: {
				title: { type: 'string', default: '' },
				desc: { type: 'string', default: '' },
				btn_text: { type: 'string', default: '' },
				btn_url: { type: 'string', default: '' },
				image: { type: 'string', default: '' }
			},
			fields: ['hero_title', 'hero_desc', 'btn_text', 'btn_url', 'image']
		},
		{
			name: 'jvs/home-categories',
			title: 'Trang chủ: Danh mục sản phẩm',
			description: 'Hiển thị lưới danh mục sản phẩm WooCommerce (tối đa 5 cột).',
			icon: 'category',
			attributes: {
				title: { type: 'string', default: '' },
				count: { type: 'number', default: 10 }
			},
			fields: ['title', 'cat_count']
		},
		{
			name: 'jvs/home-products',
			title: 'Trang chủ: Sản phẩm nổi bật',
			description: 'Lưới sản phẩm nổi bật B2B kèm bộ lọc tab theo danh mục.',
			icon: 'products',
			attributes: {
				title: { type: 'string', default: '' }
			},
			fields: ['title']
		},
		{
			name: 'jvs/home-solutions',
			title: 'Trang chủ: Giải pháp theo nhu cầu',
			description: 'Hiển thị các thẻ giải pháp B2B từ cấu hình JVS Trang chủ.',
			icon: 'lightbulb',
			attributes: {
				heading: { type: 'string', default: '' },
				more_text: { type: 'string', default: 'Xem tất cả giải pháp' },
				more_url: { type: 'string', default: '' }
			},
			fields: ['heading', 'more_text', 'more_url']
		},
		{
			name: 'jvs/home-projects',
			title: 'Trang chủ: Dự án tiêu biểu',
			description: 'Bento 3 ảnh dự án tiêu biểu của JVS.',
			icon: 'portfolio',
			attributes: {
				title: { type: 'string', default: '' }
			},
			fields: ['title']
		},
		{
			name: 'jvs/home-news',
			title: 'Trang chủ: Tin tức & tư vấn',
			description: 'Hiển thị các bài viết tin tức mới nhất (có thể lọc chuyên mục).',
			icon: 'media-document',
			attributes: {
				title: { type: 'string', default: '' },
				count: { type: 'number', default: 3 },
				category: { type: 'string', default: '' }
			},
			fields: ['title', 'news_count', 'category']
		},
		{
			name: 'jvs/home-brands',
			title: 'Trang chủ: Thương hiệu phân phối',
			description: 'Danh sách logo thương hiệu & đối tác chính hãng.',
			icon: 'awards',
			attributes: {
				title: { type: 'string', default: '' },
				align: { type: 'string', default: 'center' }
			},
			fields: ['title', 'align']
		},
		{
			name: 'jvs/home-cta-banner',
			title: 'Trang chủ: Banner liên hệ (CTA)',
			description: 'Dải banner nền đỏ kêu gọi liên hệ tư vấn & gọi hotline.',
			icon: 'megaphone',
			attributes: {
				title: { type: 'string', default: '' },
				desc: { type: 'string', default: '' },
				btn_text: { type: 'string', default: '' },
				btn_url: { type: 'string', default: '' },
				show_hotline: { type: 'boolean', default: true }
			},
			fields: ['cta_title', 'cta_desc', 'btn_text', 'btn_url', 'show_hotline']
		}
	];

	blocksConfig.forEach(function (cfg) {
		registerBlockType(cfg.name, {
			apiVersion: 2,
			title: cfg.title,
			description: cfg.description,
			category: 'jvs-home',
			icon: cfg.icon,
			attributes: cfg.attributes,
			supports: {
				html: false,
				align: ['wide', 'full']
			},
			example: {
				attributes: {}
			},
			edit: function (props) {
				var attributes = props.attributes;
				var setAttributes = props.setAttributes;
				var blockProps = useBlockProps({
					className: 'jvs-home-block-editor'
				});

				var controls = [];

				if (cfg.fields.indexOf('title') !== -1) {
					controls.push(el(TextControl, {
						key: 'title',
						label: 'Tiêu đề mục',
						help: 'Để trống để dùng tiêu đề mặc định.',
						value: attributes.title || '',
						onChange: function (val) {
							setAttributes({ title: val });
						}
					}));
				}

				if (cfg.fields.indexOf('hero_title') !== -1) {
					controls.push(el(TextControl, {
						key: 'hero_title',
						label: 'Tiêu đề Hero',
						help: 'Để trống để lấy từ WP Admin -> JVS Trang chủ.',
						value: attributes.title || '',
						onChange: function (val) {
							setAttributes({ title: val });
						}
					}));
				}

				if (cfg.fields.indexOf('hero_desc') !== -1) {
					controls.push(el(TextControl, {
						key: 'hero_desc',
						label: 'Mô tả Hero',
						value: attributes.desc || '',
						onChange: function (val) {
							setAttributes({ desc: val });
						}
					}));
				}

				if (cfg.fields.indexOf('cta_title') !== -1) {
					controls.push(el(TextControl, {
						key: 'cta_title',
						label: 'Tiêu đề CTA',
						help: 'Để trống để lấy từ WP Admin -> JVS Trang chủ.',
						value: attributes.title || '',
						onChange: function (val) {
							setAttributes({ title: val });
						}
					}));
				}

				if (cfg.fields.indexOf('cta_desc') !== -1) {
					controls.push(el(TextControl, {
						key: 'cta_desc',
						label: 'Mô tả CTA',
						value: attributes.desc || '',
						onChange: function (val) {
							setAttributes({ desc: val });
						}
					}));
				}

				if (cfg.fields.indexOf('heading') !== -1) {
					controls.push(el(TextControl, {
						key: 'heading',
						label: 'Tiêu đề Giải pháp',
						help: 'Để trống để lấy từ WP Admin -> JVS Trang chủ.',
						value: attributes.heading || '',
						onChange: function (val) {
							setAttributes({ heading: val });
						}
					}));
				}

				if (cfg.fields.indexOf('more_text') !== -1) {
					controls.push(el(TextControl, {
						key: 'more_text',
						label: 'Chữ link Xem tất cả',
						value: attributes.more_text || '',
						onChange: function (val) {
							setAttributes({ more_text: val });
						}
					}));
				}

				if (cfg.fields.indexOf('more_url') !== -1) {
					controls.push(el(TextControl, {
						key: 'more_url',
						label: 'Link Xem tất cả',
						help: 'Để trống để dẫn tới /giai-phap/.',
						value: attributes.more_url || '',
						onChange: function (val) {
							setAttributes({ more_url: val });
						}
					}));
				}

				if (cfg.fields.indexOf('btn_text') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_text',
						label: 'Chữ nút bấm',
						value: attributes.btn_text || '',
						onChange: function (val) {
							setAttributes({ btn_text: val });
						}
					}));
				}

				if (cfg.fields.indexOf('btn_url') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_url',
						label: 'Đường dẫn nút bấm',
						value: attributes.btn_url || '',
						onChange: function (val) {
							setAttributes({ btn_url: val });
						}
					}));
				}

				if (cfg.fields.indexOf('image') !== -1) {
					controls.push(el(TextControl, {
						key: 'image',
						label: 'URL ảnh nền Hero',
						help: 'Để trống để dùng ảnh trong JVS Trang chủ.',
						value: attributes.image || '',
						onChange: function (val) {
							setAttributes({ image: val });
						}
					}));
				}

				if (cfg.fields.indexOf('cat_count') !== -1) {
					controls.push(el(RangeControl, {
						key: 'cat_count',
						label: 'Số danh mục tối đa',
						value: attributes.count || 10,
						onChange: function (val) {
							setAttributes({ count: val });
						},
						min: 2,
						max: 20
					}));
				}

				if (cfg.fields.indexOf('news_count') !== -1) {
					controls.push(el(RangeControl, {
						key: 'news_count',
						label: 'Số bài viết hiển thị',
						value: attributes.count || 3,
						onChange: function (val) {
							setAttributes({ count: val });
						},
						min: 1,
						max: 12
					}));
				}

				if (cfg.fields.indexOf('category') !== -1) {
					controls.push(el(SelectControl, {
						key: 'category',
						label: 'Chuyên mục bài viết',
						value: attributes.category || '',
						options: categoryOptions,
						onChange: function (val) {
							setAttributes({ category: val });
						}
					}));
				}

				if (cfg.fields.indexOf('align') !== -1) {
					controls.push(el(SelectControl, {
						key: 'align',
						label: 'Căn lề tiêu đề',
						value: attributes.align || 'center',
						options: [
							{ label: 'Căn giữa', value: 'center' },
							{ label: 'Căn trái', value: 'left' }
						],
						onChange: function (val) {
							setAttributes({ align: val });
						}
					}));
				}

				if (cfg.fields.indexOf('show_hotline') !== -1) {
					controls.push(el(ToggleControl, {
						key: 'show_hotline',
						label: 'Hiển thị nút Hotline',
						checked: attributes.show_hotline !== false,
						onChange: function (val) {
							setAttributes({ show_hotline: val });
						}
					}));
				}

				return el(
					Fragment,
					null,
					el(
						InspectorControls,
						null,
						el(
							PanelBody,
							{ title: 'Cấu hình khối Trang chủ', initialOpen: true },
							controls
						)
					),
					el(
						'div',
						blockProps,
						el(ServerSideRender, {
							block: cfg.name,
							attributes: attributes
						})
					)
				);
			},
			save: function () {
				return null;
			}
		});
	});
})(window.wp);
