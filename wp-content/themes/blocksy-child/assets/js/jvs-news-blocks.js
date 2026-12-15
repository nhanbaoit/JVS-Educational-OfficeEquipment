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

	var categoryOptions = (window.jvsNewsEditorData && Array.isArray(window.jvsNewsEditorData.categories))
		? window.jvsNewsEditorData.categories
		: [{ label: '— Tất cả chuyên mục —', value: '' }];

	var blocksConfig = [
		{
			name: 'jvs/news-editorial',
			title: 'Tin tức Mẫu 1 (Editorial 3 cột)',
			description: '1 bài nổi bật có ảnh bên trái và 2 cột bài viết mới nhất bên phải.',
			icon: 'align-left',
			attributes: {
				count: { type: 'number', default: 7 },
				category: { type: 'string', default: '' }
			},
			fields: ['count', 'category']
		},
		{
			name: 'jvs/news-hover-zoom',
			title: 'Tin tức Mẫu 2 (Hover Zoom 2 cột)',
			description: 'Lưới 2 cột ảnh 16:12 phóng to khi rê chuột và nhãn chuyên mục.',
			icon: 'grid-view',
			attributes: {
				count: { type: 'number', default: 4 },
				category: { type: 'string', default: '' }
			},
			fields: ['count', 'category']
		},
		{
			name: 'jvs/news-image-overlay',
			title: 'Tin tức Mẫu 3 (Image Overlay 2 cột)',
			description: 'Lưới 2 cột ảnh phủ gradient tối, tác giả ở trên và tiêu đề ở dưới.',
			icon: 'format-image',
			attributes: {
				count: { type: 'number', default: 4 },
				category: { type: 'string', default: '' }
			},
			fields: ['count', 'category']
		},
		{
			name: 'jvs/news-card-grid',
			title: 'Tin tức Mẫu 4 (Card 3 cột có ảnh)',
			description: 'Lưới 3 cột thẻ có ảnh, nhãn chuyên mục, tác giả và thời gian đọc.',
			icon: 'screenoptions',
			attributes: {
				count: { type: 'number', default: 6 },
				category: { type: 'string', default: '' }
			},
			fields: ['count', 'category']
		},
		{
			name: 'jvs/news-minimal-cards',
			title: 'Tin tức Mẫu 5 (Card 2 cột tối giản)',
			description: 'Lưới 2 cột không ảnh, có nhãn chuyên mục, thời gian đăng và nút Đọc thêm.',
			icon: 'excerpt-view',
			attributes: {
				count: { type: 'number', default: 4 },
				category: { type: 'string', default: '' }
			},
			fields: ['count', 'category']
		},
		{
			name: 'jvs/news-paged',
			title: 'Danh sách bài viết + Phân trang',
			description: 'Lưới bài viết có phân trang và lọc theo chuyên mục (dùng cho cột chính).',
			icon: 'list-view',
			attributes: {
				per_page: { type: 'number', default: 6 },
				columns: { type: 'number', default: 2 },
				category: { type: 'string', default: '' }
			},
			fields: ['per_page', 'columns', 'category']
		},
		{
			name: 'jvs/news-categories',
			title: 'Sidebar: Danh mục bài viết',
			description: 'Hiển thị chuyên mục tin tức có đếm số bài và lọc khi bấm.',
			icon: 'category',
			attributes: {
				title: { type: 'string', default: 'Danh mục' }
			},
			fields: ['title']
		},
		{
			name: 'jvs/news-featured-list',
			title: 'Sidebar: Bài viết nổi bật',
			description: 'Danh sách tiêu đề và tóm tắt ngắn các bài viết mới nhất.',
			icon: 'star-filled',
			attributes: {
				title: { type: 'string', default: 'Bài viết nổi bật' },
				count: { type: 'number', default: 5 }
			},
			fields: ['title', 'count']
		},
		{
			name: 'jvs/news-follow-box',
			title: 'Sidebar: Theo dõi chúng tôi',
			description: 'Khối mạng xã hội và nút Liên hệ tư vấn cho cột Sidebar.',
			icon: 'share',
			attributes: {
				title: { type: 'string', default: 'Theo dõi chúng tôi' },
				subtitle: { type: 'string', default: 'Bạn đang cần giải pháp thiết bị & phòng học thông minh?' },
				btn_text: { type: 'string', default: 'Liên hệ tư vấn' },
				btn_url: { type: 'string', default: '/lien-he/' }
			},
			fields: ['title', 'subtitle', 'btn_text', 'btn_url']
		},
		{
			name: 'jvs/news-by-category',
			title: 'Tin theo Chuyên mục (Cụm nhỏ)',
			description: 'Hiển thị cụm bài viết theo chuyên mục đã chọn (ví dụ: Tin Thị Trường, Tin Doanh Nghiệp).',
			icon: 'feedback',
			attributes: {
				category: { type: 'string', default: '' },
				title: { type: 'string', default: '' },
				count: { type: 'number', default: 2 },
				columns: { type: 'number', default: 2 },
				show_more: { type: 'boolean', default: true }
			},
			fields: ['category', 'title', 'count', 'columns', 'show_more']
		},
		{
			name: 'jvs/news-sidebar-category',
			title: 'Sidebar: Tin chuyên mục (ảnh nhỏ)',
			description: 'Danh sách bài viết có ảnh nhỏ bên trái theo chuyên mục (ví dụ: Tin xem nhiều).',
			icon: 'media-document',
			attributes: {
				title: { type: 'string', default: 'Tin xem nhiều' },
				category: { type: 'string', default: '' },
				count: { type: 'number', default: 3 },
				orderby: { type: 'string', default: 'date' }
			},
			fields: ['title', 'category', 'count', 'orderby']
		},
		{
			name: 'jvs/news-sidebar-products',
			title: 'Sidebar: Sản phẩm nổi bật / bán chạy',
			description: 'Hiển thị danh sách sản phẩm bán chạy hoặc nổi bật từ WooCommerce ở cột Sidebar.',
			icon: 'products',
			attributes: {
				title: { type: 'string', default: 'Sản phẩm bán chạy' },
				count: { type: 'number', default: 4 },
				source: { type: 'string', default: 'best_selling' }
			},
			fields: ['title', 'count', 'source']
		}
	];

	function buildControl(field, attrs, setAttributes) {
		if (field === 'count') {
			return el(RangeControl, {
				key: 'count',
				label: 'Số bài viết hiển thị',
				value: attrs.count,
				min: 1,
				max: 12,
				onChange: function (val) { setAttributes({ count: val || 4 }); }
			});
		}
		if (field === 'per_page') {
			return el(RangeControl, {
				key: 'per_page',
				label: 'Số bài mỗi trang',
				value: attrs.per_page,
				min: 2,
				max: 16,
				onChange: function (val) { setAttributes({ per_page: val || 6 }); }
			});
		}
		if (field === 'columns') {
			return el(RangeControl, {
				key: 'columns',
				label: 'Số cột',
				value: attrs.columns,
				min: 1,
				max: 3,
				onChange: function (val) { setAttributes({ columns: val || 2 }); }
			});
		}
		if (field === 'category') {
			return el(SelectControl, {
				key: 'category',
				label: 'Chuyên mục bài viết',
				value: attrs.category || '',
				options: categoryOptions,
				onChange: function (val) { setAttributes({ category: val }); }
			});
		}
		if (field === 'show_more') {
			return el(ToggleControl, {
				key: 'show_more',
				label: 'Hiện nút "Xem tất cả"',
				checked: attrs.show_more !== false,
				onChange: function (val) { setAttributes({ show_more: !!val }); }
			});
		}
		if (field === 'orderby') {
			return el(SelectControl, {
				key: 'orderby',
				label: 'Sắp xếp theo',
				value: attrs.orderby || 'date',
				options: [
					{ label: 'Mới nhất', value: 'date' },
					{ label: 'Nhiều bình luận', value: 'comment_count' }
				],
				onChange: function (val) { setAttributes({ orderby: val }); }
			});
		}
		if (field === 'source') {
			return el(SelectControl, {
				key: 'source',
				label: 'Nguồn sản phẩm',
				value: attrs.source || 'best_selling',
				options: [
					{ label: 'Bán chạy nhất', value: 'best_selling' },
					{ label: 'Sản phẩm nổi bật', value: 'featured' },
					{ label: 'Mới nhất', value: 'latest' }
				],
				onChange: function (val) { setAttributes({ source: val }); }
			});
		}
		if (field === 'title') {
			return el(TextControl, {
				key: 'title',
				label: 'Tiêu đề khối',
				value: attrs.title || '',
				onChange: function (val) { setAttributes({ title: val }); }
			});
		}
		if (field === 'subtitle') {
			return el(TextControl, {
				key: 'subtitle',
				label: 'Mô tả ngắn',
				value: attrs.subtitle || '',
				onChange: function (val) { setAttributes({ subtitle: val }); }
			});
		}
		if (field === 'btn_text') {
			return el(TextControl, {
				key: 'btn_text',
				label: 'Chữ trên nút',
				value: attrs.btn_text || '',
				onChange: function (val) { setAttributes({ btn_text: val }); }
			});
		}
		if (field === 'btn_url') {
			return el(TextControl, {
				key: 'btn_url',
				label: 'Đường dẫn nút',
				value: attrs.btn_url || '',
				onChange: function (val) { setAttributes({ btn_url: val }); }
			});
		}
		return null;
	}

	blocksConfig.forEach(function (cfg) {
		var exampleAttrs = {};
		Object.keys(cfg.attributes).forEach(function (key) {
			exampleAttrs[key] = cfg.attributes[key].default;
		});
		if (exampleAttrs.count && exampleAttrs.count > 4) {
			exampleAttrs.count = 3;
		}
		if (exampleAttrs.per_page && exampleAttrs.per_page > 4) {
			exampleAttrs.per_page = 4;
		}

		registerBlockType(cfg.name, {
			apiVersion: 2,
			title: cfg.title,
			description: cfg.description,
			icon: cfg.icon,
			category: 'jvs-news',
			attributes: cfg.attributes,
			example: {
				attributes: exampleAttrs
			},
			supports: {
				html: false
			},
			edit: function (props) {
				var blockProps = useBlockProps();
				var controls = cfg.fields.map(function (field) {
					return buildControl(field, props.attributes, props.setAttributes);
				});

				return el(
					Fragment,
					null,
					el(
						InspectorControls,
						null,
						el(PanelBody, { title: 'Cài đặt hiển thị', initialOpen: true }, controls)
					),
					el(
						'div',
						blockProps,
						ServerSideRender
							? el(ServerSideRender, {
								block: cfg.name,
								attributes: props.attributes
							})
							: el('p', null, cfg.title)
					)
				);
			},
			save: function () {
				return null;
			}
		});
	});
})(window.wp);
