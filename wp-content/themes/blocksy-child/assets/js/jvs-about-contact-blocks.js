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
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var ServerSideRender = wp.serverSideRender;

	var wpformsOptions = (window.jvsAboutContactEditorData && Array.isArray(window.jvsAboutContactEditorData.wpforms))
		? window.jvsAboutContactEditorData.wpforms
		: [{ label: '— Mặc định (JVS Trang chủ -> Liên hệ) —', value: 0 }];

	var blocksConfig = [
		/* --- JVS - Liên hệ --- */
		{
			name: 'jvs/contact-form',
			category: 'jvs-contact',
			title: 'Liên hệ: Form gửi yêu cầu',
			description: 'Khối biểu mẫu liên hệ WPForms kèm tiêu đề và mô tả ngắn.',
			icon: 'feedback',
			attributes: {
				heading: { type: 'string', default: '' },
				lead: { type: 'string', default: '' },
				form_id: { type: 'number', default: 0 }
			},
			fields: ['contact_heading', 'lead', 'form_id']
		},
		{
			name: 'jvs/contact-map',
			category: 'jvs-contact',
			title: 'Liên hệ: Bản đồ & Thông tin',
			description: 'Bản đồ Google Maps cùng thẻ Địa chỉ, Giờ làm việc, Email và Hotline.',
			icon: 'location-alt',
			attributes: {
				address: { type: 'string', default: '' },
				hours: { type: 'string', default: '' },
				email: { type: 'string', default: '' },
				hotline: { type: 'string', default: '' },
				map_url: { type: 'string', default: '' }
			},
			fields: ['address', 'hours', 'email', 'hotline', 'map_url']
		},

		/* --- JVS - Giới thiệu --- */
		{
			name: 'jvs/about-hero',
			category: 'jvs-about',
			title: 'Giới thiệu: Hero & 4 chỉ số',
			description: 'Phần mở đầu trang Giới thiệu kèm 4 thẻ thống kê nổi bật.',
			icon: 'id-alt',
			attributes: {
				title: { type: 'string', default: 'Giới thiệu về JVS' },
				lead: { type: 'string', default: '' },
				btn_text: { type: 'string', default: 'Trao đổi với JVS →' },
				btn_url: { type: 'string', default: '' }
			},
			fields: ['title', 'lead', 'btn_text', 'btn_url']
		},
		{
			name: 'jvs/about-vision',
			category: 'jvs-about',
			title: 'Giới thiệu: Tầm nhìn – Sứ mệnh',
			description: '3 cột Tầm nhìn, Sứ mệnh và Giá trị cốt lõi của JVS.',
			icon: 'visibility',
			attributes: {
				heading: { type: 'string', default: 'Tầm nhìn – Sứ mệnh – Giá trị cốt lõi' },
				sub: { type: 'string', default: 'Định hướng phát triển bền vững của JVS trong lĩnh vực công nghệ giáo dục và văn phòng.' }
			},
			fields: ['heading', 'sub']
		},
		{
			name: 'jvs/about-capabilities',
			category: 'jvs-about',
			title: 'Giới thiệu: Năng lực cốt lõi',
			description: '4 thẻ Năng lực cốt lõi & Lý do chọn JVS.',
			icon: 'shield',
			attributes: {
				heading: { type: 'string', default: 'Năng lực cốt lõi & Lý do chọn JVS' },
				sub: { type: 'string', default: 'Với phương châm chia sẻ – hợp tác – cùng phát triển, JVS luôn thiết lập sự đồng hành lâu dài cùng các đơn vị.' }
			},
			fields: ['heading', 'sub']
		},
		{
			name: 'jvs/about-certificates',
			category: 'jvs-about',
			title: 'Giới thiệu: Chứng nhận phân phối',
			description: 'Lưới chứng nhận phân phối chính hãng (Boxlight, EIKI, Plustek, IQ, Magitech).',
			icon: 'awards',
			attributes: {
				heading: { type: 'string', default: 'Chứng nhận phân phối chính hãng' },
				sub: { type: 'string', default: 'JVS là đối tác phân phối ủy quyền chính thức của các thương hiệu thiết bị giáo dục và văn phòng hàng đầu.' }
			},
			fields: ['heading', 'sub']
		},
		{
			name: 'jvs/about-cta',
			category: 'jvs-about',
			title: 'Giới thiệu: Banner CTA cuối trang',
			description: 'Khối kêu gọi trao đổi nhu cầu thiết bị hoặc dự án với JVS.',
			icon: 'megaphone',
			attributes: {
				heading: { type: 'string', default: 'Trao đổi nhu cầu thiết bị hoặc dự án với JVS' },
				desc: { type: 'string', default: 'Đội ngũ B2B của JVS sẵn sàng tư vấn cấu hình, khảo sát và báo giá chi tiết.' },
				btn_text: { type: 'string', default: 'Trao đổi với JVS' },
				btn_url: { type: 'string', default: '' }
			},
			fields: ['heading', 'desc', 'btn_text', 'btn_url']
		}
	];

	blocksConfig.forEach(function (cfg) {
		registerBlockType(cfg.name, {
			apiVersion: 2,
			title: cfg.title,
			description: cfg.description,
			category: cfg.category,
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
					className: 'jvs-about-contact-block-editor'
				});

				var controls = [];

				if (cfg.fields.indexOf('contact_heading') !== -1) {
					controls.push(el(TextControl, {
						key: 'contact_heading',
						label: 'Tiêu đề Form',
						help: 'Để trống để dùng cấu hình JVS Trang chủ -> Liên hệ.',
						value: attributes.heading || '',
						onChange: function (val) { setAttributes({ heading: val }); }
					}));
				}

				if (cfg.fields.indexOf('title') !== -1) {
					controls.push(el(TextControl, {
						key: 'title',
						label: 'Tiêu đề chính',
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

				if (cfg.fields.indexOf('sub') !== -1) {
					controls.push(el(TextControl, {
						key: 'sub',
						label: 'Mô tả phụ',
						value: attributes.sub || '',
						onChange: function (val) { setAttributes({ sub: val }); }
					}));
				}

				if (cfg.fields.indexOf('lead') !== -1) {
					controls.push(el(TextControl, {
						key: 'lead',
						label: 'Mô tả ngắn',
						value: attributes.lead || '',
						onChange: function (val) { setAttributes({ lead: val }); }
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

				if (cfg.fields.indexOf('form_id') !== -1) {
					controls.push(el(SelectControl, {
						key: 'form_id',
						label: 'Chọn biểu mẫu WPForms',
						value: String(attributes.form_id || 0),
						options: wpformsOptions.map(function (o) {
							return { label: o.label, value: String(o.value) };
						}),
						onChange: function (val) { setAttributes({ form_id: parseInt(val, 10) || 0 }); }
					}));
				}

				if (cfg.fields.indexOf('address') !== -1) {
					controls.push(el(TextControl, {
						key: 'address',
						label: 'Địa chỉ',
						help: 'Để trống để dùng địa chỉ trong JVS Trang chủ -> Liên hệ.',
						value: attributes.address || '',
						onChange: function (val) { setAttributes({ address: val }); }
					}));
				}

				if (cfg.fields.indexOf('hours') !== -1) {
					controls.push(el(TextControl, {
						key: 'hours',
						label: 'Giờ làm việc',
						value: attributes.hours || '',
						onChange: function (val) { setAttributes({ hours: val }); }
					}));
				}

				if (cfg.fields.indexOf('email') !== -1) {
					controls.push(el(TextControl, {
						key: 'email',
						label: 'Email',
						value: attributes.email || '',
						onChange: function (val) { setAttributes({ email: val }); }
					}));
				}

				if (cfg.fields.indexOf('hotline') !== -1) {
					controls.push(el(TextControl, {
						key: 'hotline',
						label: 'Hotline',
						value: attributes.hotline || '',
						onChange: function (val) { setAttributes({ hotline: val }); }
					}));
				}

				if (cfg.fields.indexOf('map_url') !== -1) {
					controls.push(el(TextControl, {
						key: 'map_url',
						label: 'Link nhúng Google Maps (tùy chọn)',
						value: attributes.map_url || '',
						onChange: function (val) { setAttributes({ map_url: val }); }
					}));
				}

				if (cfg.fields.indexOf('btn_text') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_text',
						label: 'Chữ nút CTA',
						value: attributes.btn_text || '',
						onChange: function (val) { setAttributes({ btn_text: val }); }
					}));
				}

				if (cfg.fields.indexOf('btn_url') !== -1) {
					controls.push(el(TextControl, {
						key: 'btn_url',
						label: 'Link nút CTA',
						help: 'Để trống để dẫn tới /lien-he/.',
						value: attributes.btn_url || '',
						onChange: function (val) { setAttributes({ btn_url: val }); }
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
