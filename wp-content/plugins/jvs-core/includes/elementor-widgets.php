<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register "JVS Components" category in Elementor left panel.
 */
function jvs_register_elementor_category( $elements_manager ) {
	$elements_manager->add_category(
		'jvs-components',
		array(
			'title' => 'JVS Components (Kéo thả)',
			'icon'  => 'fa fa-plug',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'jvs_register_elementor_category' );

/**
 * Register custom JVS Elementor widgets when Elementor loads.
 */
function jvs_register_elementor_widgets( $widgets_manager ) {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	class JVS_Elementor_Hero_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_hero_widget'; }
		public function get_title() { return 'JVS Hero & Danh mục'; }
		public function get_icon() { return 'eicon-banner'; }
		public function get_categories() { return array( 'jvs-components' ); }
		protected function render() { echo jvs_section_hero(); }
	}

	class JVS_Elementor_Trust_Brands_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_trust_brands_widget'; }
		public function get_title() { return 'JVS Cam kết & Thương hiệu'; }
		public function get_icon() { return 'eicon-gallery-grid'; }
		public function get_categories() { return array( 'jvs-components' ); }
		protected function render() {
			echo jvs_section_trust();
			echo jvs_section_brands();
		}
	}

	class JVS_Elementor_Products_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_products_widget'; }
		public function get_title() { return 'JVS Khối Sản phẩm'; }
		public function get_icon() { return 'eicon-products'; }
		public function get_categories() { return array( 'jvs-components' ); }

		protected function register_controls() {
			$this->start_controls_section( 'section_content', array( 'label' => 'Cấu hình khối sản phẩm' ) );
			$this->add_control(
				'title',
				array(
					'label'   => 'Tiêu đề khối',
					'type'    => \Elementor\Controls_Manager::TEXT,
					'default' => 'MÀN HÌNH TƯƠNG TÁC',
				)
			);

			$cat_options = array();
			$terms       = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
			if ( ! is_wp_error( $terms ) ) {
				foreach ( $terms as $t ) {
					$cat_options[ $t->name ] = $t->name;
				}
			}

			$this->add_control(
				'cat',
				array(
					'label'   => 'Danh mục sản phẩm',
					'type'    => \Elementor\Controls_Manager::SELECT,
					'options' => $cat_options,
					'default' => 'Màn hình tương tác',
				)
			);
			$this->add_control(
				'limit',
				array(
					'label'   => 'Số lượng hiển thị',
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 4,
					'min'     => 1,
					'max'     => 12,
				)
			);
			$this->add_control(
				'banner',
				array(
					'label'        => 'Hiện banner bên trái',
					'type'         => \Elementor\Controls_Manager::SWITCHER,
					'label_on'     => 'Có',
					'label_off'    => 'Không',
					'return_value' => 'yes',
					'default'      => '',
				)
			);
			$this->end_controls_section();
		}

		protected function render() {
			$s = $this->get_settings_for_display();
			echo jvs_section_products(
				array(
					'title'  => $s['title'],
					'cat'    => $s['cat'],
					'limit'  => $s['limit'],
					'banner' => ( 'yes' === $s['banner'] ) ? 'yes' : 'no',
				)
			);
		}
	}

	class JVS_Elementor_Projects_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_projects_widget'; }
		public function get_title() { return 'JVS Công trình tiêu biểu'; }
		public function get_icon() { return 'eicon-posts-grid'; }
		public function get_categories() { return array( 'jvs-components' ); }
		protected function render() { echo jvs_section_projects(); }
	}

	class JVS_Elementor_Certs_News_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_certs_news_widget'; }
		public function get_title() { return 'JVS Chứng nhận & Tin tức'; }
		public function get_icon() { return 'eicon-archive-posts'; }
		public function get_categories() { return array( 'jvs-components' ); }
		protected function render() {
			echo jvs_section_certificates();
			echo jvs_section_news();
		}
	}

	class JVS_Elementor_CTA_Widget extends \Elementor\Widget_Base {
		public function get_name() { return 'jvs_cta_widget'; }
		public function get_title() { return 'JVS Banner Báo giá (CTA)'; }
		public function get_icon() { return 'eicon-call-to-action'; }
		public function get_categories() { return array( 'jvs-components' ); }
		protected function render() { echo jvs_section_cta(); }
	}

	$widgets_manager->register( new JVS_Elementor_Hero_Widget() );
	$widgets_manager->register( new JVS_Elementor_Trust_Brands_Widget() );
	$widgets_manager->register( new JVS_Elementor_Products_Widget() );
	$widgets_manager->register( new JVS_Elementor_Projects_Widget() );
	$widgets_manager->register( new JVS_Elementor_Certs_News_Widget() );
	$widgets_manager->register( new JVS_Elementor_CTA_Widget() );
}
add_action( 'elementor/widgets/register', 'jvs_register_elementor_widgets' );
