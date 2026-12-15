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

	var projectGroupOptions = (window.jvsPageEditorData && Array.isArray(window.jvsPageEditorData.projectGroups))
		? window.jvsPageEditorData.projectGroups
		: [{ label: 'Tất cả dự án', value: '' }];

	var blocksConfig = [
		{
			name: 'jvs/solutions-list',
			title: 'Giải pháp: 4 Nhóm giải pháp',
			description: 'Hiển thị 4 gói giải pháp B2B (Giáo dục, Phòng họp, Số hóa, Camera).',
			icon: 'lightbulb',
			attributes: {
				show_quote_btn: { type: 'boolean', default: true }
			},
			fields: ['show_quote_btn']
		},
		{
			name: 'jvs/solutions-process',
			title: 'Giải pháp: Quy trình 4 bước',
			description: 'Hiển thị quy trình triển khai trọn gói 4 bước từ khảo sát đến bảo trì.',
			icon: 'editor-ol',
			attributes: {
				heading: { type: 'string', default: 'Quy trình triển khai trọn gói' },
				subtitle: { type: 'string', default: 'Đồng bộ từ khảo sát mặt bằng đến bảo trì chính hãng' }
			},
			fields: ['heading', 'subtitle']
		},
		{
			name: 'jvs/solutions-related-projects',
			title: 'Giải pháp: Công trình liên quan',
			description: 'Lưới 3 công trình tiêu biểu liên quan đến các nhóm giải pháp.',
			icon: 'portfolio',
			attributes: {
				heading: { type: 'string', default: 'Công trình liên quan' },
				more_text: { type: 'string', default: 'Xem tất cả dự án' }
			},
			fields: ['heading', 'more_text']
		},
		{
			name: 'jvs/solutions-consult-form',
			title: 'Giải pháp: Form tư vấn cấu hình',
			description: 'Biểu mẫu đăng ký tư vấn cấu hình B2B (gửi mail & lưu log tự động).',
			icon: 'feedback',
			attributes: {
				eyebrow: { type: 'string', default: 'TƯ VẤN DỰ ÁN B2B' },
				heading: { type: 'string', default: 'Cần đề xuất cấu hình thiết bị theo mặt bằng thực tế?' },
				desc: { type: 'string', default: 'Đội ngũ kỹ sư giải pháp JVS hỗ trợ đánh giá mặt bằng, lựa chọn cấu hình thiết bị tối ưu chi phí đầu tư và đảm bảo khả năng mở rộng lâu dài cho đơn vị của bạn.' },
				form_title: { type: 'string', default: 'Đăng ký nhận tư vấn cấu hình' },
				btn_text: { type: 'string', default: 'Gửi yêu cầu tư vấn' }
			},
			fields: ['eyebrow', 'heading', 'desc', 'form_title', 'btn_text']
		},
		{
			name: 'jvs/projects-archive',
			title: 'Dự án: Danh sách & Bộ lọc',
			description: 'Hiển thị toàn bộ công trình đã nghiệm thu kèm thanh lọc theo nhóm giải pháp.',
			icon: 'building',
			attributes: {
				group: { type: 'string', default: '' },
				show_filter: { type: 'boolean', default: true },
				count: { type: 'number', default: 0 }
			},
			fields: ['group', 'show_filter', 'count']
		},
		{
			name: 'jvs/inner-cta-band',
			title: 'Trang trong: Banner CTA đỏ',
			description: 'Dải banner kêu gọi liên hệ/gửi yêu cầu dự án dùng cho các trang nội dung.',
			icon: 'megaphone',
			attributes: {
				title: { type: 'string', default: 'Trao đổi về dự án của bạn' },
				desc: { type: 'string', default: 'Gửi thông tin mặt bằng hoặc danh mục thiết bị dự kiến để JVS tư vấn phương án phù hợp.' },
				btn_text: { type: 'string', default: 'Gửi yêu cầu dự án' },
				btn_url: { type: 'string', default: '' }
			},
			fields: ['title', 'desc', 'btn_text', 'btn_url']
		}
	];

	blocksConfig.forEach(function (cfg) {
		registerBlockType(cfg.name, {
			apiVersion: 2,
			title: cfg.title,
			description: cfg.description,
			category: 'jvs-pages',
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
					className: 'jvs-page-block-editor'
				});

				var controls = [];

				if (cfg.fields.indexOf('eyebrow') !== -1) {
					controls.push(el(TextControl, {
						key: 'eyebrow',
						label: 'Nhãn trên tiêu đề',
						value: attributes.eyebrow || '',
						onChange: function (val) { setAttributes({ eyebrow: val }); }
					}));
				}

				if (cfg.fields.indexOf('title') !== -1) {
					controls.push(el(TextControl, {
						key: 'title',
						label: 'Tiêu đề',
						value: attributes.title || '',
						onChange: function (val) { setAttributes({ title: val }); }
					}));
				}

				if (cfg.fields.indexOf('heading') !== -1) {
					controls.push(el(TextControl, {
						key: 'heading',
						label: 'Tiêu đề mục',
						value: attributes.heading || '',
						onChange: function (val) { setAttributes({ heading: val }); }
					}));
				}

				if (cfg.fields.indexOf('subtitle') !== -1) {
					controls.push(el(TextControl, {
						key: 'subtitle',
						label: 'Mô tả phụ',
						value: attributes.subtitle || '',
						onChange: function (val) { setAttributes({ subtitle: val }); }
					}));
				}

				if (cfg.fields.indexOf('desc') !== -1) {
					controls.push(el(TextControl, {
						key: 'desc',
						label: 'Mô tả',
						value: attributes.desc || '',
						onChange: function (val) { setAttributes({ desc: val }); }
					}));
				}

				if (cfg.fields.indexOf('more_text') !== -1) {
					controls.push(el(TextControl, {
						key: 'more_text',
						label: 'Chữ link Xem tất cả',
						value: attributes.more_text || '',
						onChange: function (val) { setAttributes({ more_text: val }); }
					}));
				}

				if (cfg.fields.indexOf('form_title') !== -1) {
					controls.push(el(TextControl, {
						key: 'form_title',
						label: 'Tiêu đề khung form',
						value: attributes.form_title || '',
						onChange: function (val) { setAttributes({ form_title: val }); }
					}));
				}

				if (cfg.fields.indexOf('btn_text') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_text',
						label: 'Chữ nút bấm',
						value: attributes.btn_text || '',
						onChange: function (val) { setAttributes({ btn_text: val }); }
					}));
				}

				if (cfg.fields.indexOf('btn_url') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_url',
						label: 'Link nút bấm',
						help: 'Để trống để dẫn tới /lien-he/.',
						value: attributes.btn_url || '',
						onChange: function (val) { setAttributes({ btn_url: val }); }
					}));
				}

				if (cfg.fields.indexOf('show_quote_btn') !== -1) {
					controls.push(el(ToggleControl, {
						key: 'show_quote_btn',
						label: 'Hiện nút Tư vấn cấu hình',
						checked: attributes.show_quote_btn !== false,
						onChange: function (val) { setAttributes({ show_quote_btn: val }); }
					}));
				}

				if (cfg.fields.indexOf('group') !== -1) {
					controls.push(el(SelectControl, {
						key: 'group',
						label: 'Nhóm giải pháp mặc định',
						value: attributes.group || '',
						options: projectGroupOptions,
						onChange: function (val) { setAttributes({ group: val }); }
					}));
				}

				if (cfg.fields.indexOf('show_filter') !== -1) {
					controls.push(el(ToggleControl, {
						key: 'show_filter',
						label: 'Hiện thanh lọc nhóm',
						checked: attributes.show_filter !== false,
						onChange: function (val) { setAttributes({ show_filter: val }); }
					}));
				}

				if (cfg.fields.indexOf('count') !== -1) {
					controls.push(el(RangeControl, {
						key: 'count',
						label: 'Số dự án tối đa (0 = tất cả)',
						value: attributes.count || 0,
						onChange: function (val) { setAttributes({ count: val }); },
						min: 0,
						max: 24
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
							{ title: 'Cấu hình khối', initialOpen: true },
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
