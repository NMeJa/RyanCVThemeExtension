<?php

namespace Elementor;

if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * RyanCV Resume (Dynamic) Widget.
 *
 * @since 1.0
 */

class RyanCV_Resume_Dynamic_Widget extends Widget_Base
{

	public function get_name()
	{
		return 'ryancv-resume-dynamic';
	}

	public function get_title()
	{
		return esc_html__('Resume (Dynamic)', 'ryancv-plugin');
	}

	public function get_icon()
	{
		return 'eicon-parallax';
	}

	public function get_categories()
	{
		return ['ryancv-category'];
	}

	public function get_html_wrapper_class()
	{
		return parent::get_html_wrapper_class() . ' elementor-widget-ryancv-resume';
	}
	/**
	 * Register widget controls.
	 *
	 * @since 1.0
	 */
	protected function register_controls()
	{
		if (function_exists('get_field')) {
			$fa_version = get_field('fa_version', 'option');
		} else {
			$fa_version = false;
		}

		$this->start_controls_section(
			'heading_tab',
			[
				'label' => esc_html__('Title', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title',
			[
				'label'       => esc_html__('Title', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'dynamic' => [
					'active' => true,
				],
				'placeholder' => esc_html__('Enter title', 'ryancv-plugin'),
				'default'     => esc_html__('Title', 'ryancv-plugin'),
			]
		);

		if (! $fa_version) {
			$this->add_control(
				'title_icon',
				[
					'label'       => esc_html__('Title Icon', 'ryancv-plugin'),
					'type'        => Controls_Manager::ICON,
				]
			);
		} else {
			$this->add_control(
				'title_icon',
				[
					'label'       => esc_html__('Title Icon', 'ryancv-plugin'),
					'type'        => Controls_Manager::ICONS,
				]
			);
		}

		$this->end_controls_section();

		$this->start_controls_section(
			'content_tab',
			[
				'label' => esc_html__('Content', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'use_posts',
			[
				'label' => esc_html__('Use Posts', 'ryancv-plugin'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'ryancv-plugin'),
				'label_off' => esc_html__('No', 'ryancv-plugin'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$this->add_control(
			'post_type',
			[
				'label' => esc_html__('Post Type', 'ryancv-plugin'),
				'type' => Controls_Manager::SELECT,
				'default' => 'post',
				'options' => $this->get_post_types(),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$this->add_control(
			'taxonomy_type',
			[
				'label' => esc_html__('Taxonomy', 'ryancv-plugin'),
				'type' => Controls_Manager::SELECT,
				'default' => 'category',
				'options' => $this->get_taxonomies(),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$this->add_control(
			'taxonomy_terms',
			[
				'label' => esc_html__('Terms', 'ryancv-plugin'),
				'type' => Controls_Manager::SELECT2,
				'multiple' => true,
				'options' => $this->get_taxonomy_terms(),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		// this changed: Added pagination controls so a Load More button can be shown once results exceed the limit.
		$this->add_control(
			'posts_per_page',
			[
				'label' => esc_html__('Items Per Page', 'ryancv-plugin'),
				'type' => Controls_Manager::NUMBER,
				'default' => 4,
				'condition' => [
					'use_posts' => 'yes'
				],
			]
		);

		$this->add_control(
			'load_more_text',
			[
				'label' => esc_html__('Load More Button Text', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => esc_html__('Load More', 'ryancv-plugin'),
				'condition' => [
					'use_posts' => 'yes'
				],
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'active',
			[
				'label' => esc_html__('Active', 'ryancv-plugin'),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__('Yes', 'ryancv-plugin'),
				'label_off' => esc_html__('No', 'ryancv-plugin'),
				'return_value' => 'yes',
				'default' => 'no',
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__('Image', 'ryancv-plugin'),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => '',
				],
			]
		);

		$repeater->add_control(
			'years',
			[
				'label'       => esc_html__('Years', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter years', 'ryancv-plugin'),
				'default' => esc_html__('Enter years', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'       => esc_html__('Title', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter title', 'ryancv-plugin'),
				'default' => esc_html__('Enter title', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'subtitle',
			[
				'label'       => esc_html__('Subtitle', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter subtitle', 'ryancv-plugin'),
				'default' => esc_html__('Enter subtitle', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'text',
			[
				'label'       => esc_html__('Text', 'ryancv-plugin'),
				'type'        => Controls_Manager::WYSIWYG,
				'placeholder' => esc_html__('Enter text', 'ryancv-plugin'),
				'default' => esc_html__('Enter text', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'button_type',
			[
				'label'       => esc_html__('Button (Type)', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'hide',
				'options' => [
					'hide'  => __('Hide', 'ryancv-plugin'),
					'link'  => __('Link', 'ryancv-plugin'),
					'image' => __('Image', 'ryancv-plugin'),
				],
			]
		);

		$repeater->add_control(
			'button_label',
			[
				'label'       => esc_html__('Button (Label)', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('Button Label', 'ryancv-plugin'),
				'default'	=> esc_html__('Button', 'ryancv-plugin'),
				'condition' => [
					'button_type' => ['link', 'image']
				]
			]
		);

		$repeater->add_control(
			'button_link',
			[
				'label'       => esc_html__('Button (Link)', 'ryancv-plugin'),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'show_external' => true,
				'condition' => [
					'button_type' => 'link'
				]
			]
		);

		$repeater->add_control(
			'button_image',
			[
				'label'       => esc_html__('Image', 'ryancv-plugin'),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'button_type' => 'image'
				]
			]
		);

		$this->add_control(
			'items',
			[
				'label' => esc_html__('Items', 'ryancv-plugin'),
				'type' => Controls_Manager::REPEATER,
				'prevent_empty' => false,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'condition' => [
					'use_posts!' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'field_mapping_section',
			[
				'label' => esc_html__('Field Mapping', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_CONTENT,
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$this->add_control(
			'active_field',
			[
				'label' => esc_html__('Active Status Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'is_active',
				'description' => esc_html__('Type the exact ACF field name or meta key for active status (should return yes/no).', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'image_field',
			[
				'label' => esc_html__('Image Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'resume_image',
				'description' => esc_html__('Type the exact ACF field name or meta key for image.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'years_field',
			[
				'label' => esc_html__('Years Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'years',
				'description' => esc_html__('Type the exact ACF field name or meta key for years.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'subtitle_field',
			[
				'label' => esc_html__('Subtitle Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'subtitle',
				'description' => esc_html__('Type the exact ACF field name or meta key for subtitle.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'description_field',
			[
				'label' => esc_html__('Description Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'description',
				'description' => esc_html__('Type the exact ACF field name or meta key for description.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'button_type_field',
			[
				'label' => esc_html__('Button Type Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'button_type',
				'description' => esc_html__('Type the exact ACF field name for button type (should return: hide/link/image).', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'button_label_field',
			[
				'label' => esc_html__('Button Label Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'button_label',
				'description' => esc_html__('Type the exact ACF field name or meta key for button label.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'button_link_field',
			[
				'label' => esc_html__('Button Link Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'button_link',
				'description' => esc_html__('Type the exact ACF field name or meta key for button link URL.', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'button_new_window_field',
			[
				'label' => esc_html__('Button New Window Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'button_new_window',
				'description' => esc_html__('Type the exact ACF field name for open in new window (should return yes/no).', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'button_image_field',
			[
				'label' => esc_html__('Button Image Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'button_image',
				'description' => esc_html__('Type the exact ACF field name or meta key for button image.', 'ryancv-plugin'),
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'settings_tab',
			[
				'label' => esc_html__('Settings', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'layout',
			[
				'label'       => esc_html__('Layout', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'  => __('Style-1', 'ryancv-plugin'),
					'style-2' => __('Style-2', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'style_ui',
			[
				'label'       => esc_html__('Style UI', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'default',
				'options' => [
					'default'  => __('Default', 'ryancv-plugin'),
					'gradient' => __('Gradient', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'timeline',
			[
				'label'       => esc_html__('Timeline', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'yes',
				'options' => [
					'no'  => __('Hide', 'ryancv-plugin'),
					'yes' => __('Show', 'ryancv-plugin'),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'title_styling',
			[
				'label'     => esc_html__('Title', 'ryancv-plugin'),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => esc_html__('Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .resume-title .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_color_d',
			[
				'label'     => esc_html__('Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-title .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .resume-title .name',
			]
		);

		$this->add_control(
			'title_icon_color',
			[
				'label'     => esc_html__('Icon Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .resume-title .icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .resume-title .icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'title_icon_color_d',
			[
				'label'     => esc_html__('Icon Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-title .icon' => 'color: {{VALUE}};',
					'.theme-style-dark {{WRAPPER}} .resume-title .icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'items_styling',
			[
				'label' => esc_html__('Items', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'items_bg_color',
			[
				'label'     => esc_html__('BG Color - Gradient UI', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .styled-gradient .resume-items .resume-item' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_bg_color_d',
			[
				'label'     => esc_html__('BG Color - Gradient UI (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .styled-gradient .resume-items .resume-item' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_date_color',
			[
				'label' => esc_html__('Date Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_date_color_d',
			[
				'label' => esc_html__('Date Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_date2_color',
			[
				'label' => esc_html__('Date Active Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item.active .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_date2_color_d',
			[
				'label' => esc_html__('Date Active Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item.active .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_date_typography',
				'label' => esc_html__('Date Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .resume-items .resume-item .date',
			]
		);

		$this->add_control(
			'items_title_color',
			[
				'label' => esc_html__('Title Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_title_color_d',
			[
				'label' => esc_html__('Title Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_title_typography',
				'label' => esc_html__('Title Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .resume-items .resume-item .name',
			]
		);

		$this->add_control(
			'items_subtitle_color',
			[
				'label' => esc_html__('Subtitle Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item .company' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_subtitle_color_d',
			[
				'label' => esc_html__('Subtitle Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item .company' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_subtitle_typography',
				'label' => esc_html__('Subtitle Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .resume-items .resume-item .company',
			]
		);

		$this->add_control(
			'items_text_color',
			[
				'label' => esc_html__('Text Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item .single-post-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_text_color_d',
			[
				'label' => esc_html__('Text Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item .single-post-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_text_typography',
				'label' => esc_html__('Text Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .resume-items .resume-item .single-post-text',
			]
		);

		$this->add_control(
			'item_button_color',
			[
				'label'     => esc_html__('Button Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .resume-items .resume-item .single-post-text .lnk' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'item_button_color_d',
			[
				'label'     => esc_html__('Button Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .resume-items .resume-item .single-post-text .lnk' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'item_button_typography',
				'label'     => esc_html__('Button Typography', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .resume-items .resume-item .single-post-text .lnk',
			]
		);

		$this->end_controls_section();
	}

	private function get_post_types()
	{
		$post_types = get_post_types(['public' => true], 'objects');
		$options = [];

		foreach ($post_types as $post_type) {
			$options[$post_type->name] = $post_type->label;
		}

		return $options;
	}

	private function get_taxonomies()
	{
		$taxonomies = get_taxonomies(['public' => true], 'objects');
		$options = [];

		foreach ($taxonomies as $taxonomy) {
			$options[$taxonomy->name] = $taxonomy->label;
		}

		return $options;
	}

	private function get_taxonomy_terms()
	{
		$terms = get_terms();
		$options = [];

		if (!empty($terms) && !is_wp_error($terms)) {
			foreach ($terms as $term) {
				$options[$term->term_id] = $term->name;
			}
		}

		return $options;
	}

	private function get_mapped_field_value($setting_key, $post_id)
	{
		$settings = $this->get_settings_for_display();
		$meta_key = isset($settings[$setting_key]) ? $settings[$setting_key] : '';

		if (empty($meta_key)) {
			return '';
		}

		if (function_exists('get_field')) {
			$acf_value = get_field($meta_key, $post_id);
			if (! empty($acf_value)) {
				return $acf_value;
			}
		}

		return get_post_meta($post_id, $meta_key, true);
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * @since 1.0
	 */
	protected function render()
	{
		$settings = $this->get_settings_for_display();

		$this->add_inline_editing_attributes('title', 'basic');

		if (function_exists('get_field')) {
			$fa_version = get_field('fa_version', 'option');
		} else {
			$fa_version = false;
		}

?>

		<!-- resume item -->
		<div class="resume-item<?php if ($settings['style_ui'] == 'gradient') : ?> styled-gradient<?php endif; ?>">

			<?php if ($settings['title']) : ?>
				<div class="resume-title border-line-h">
					<?php if (! empty($settings['title_icon'])) : ?>
						<div class="icon">
							<?php if (! $fa_version) : ?>
								<i class="<?php echo esc_attr($settings['title_icon']); ?>"></i>
							<?php else : ?>
								<?php \Elementor\Icons_Manager::render_icon($settings['title_icon'], ['aria-hidden' => 'true']); ?>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<div class="name">
						<span <?php echo $this->get_render_attribute_string('title'); ?>><?php echo wp_kses_post($settings['title']); ?></span>
					</div>
				</div>
			<?php endif; ?>

			<?php if ($settings['use_posts'] === 'yes') :
				// this changed: Added limit tracking so items beyond the configured "Items Per Page" are
				// hidden and revealed via the Load More button below.
				$resume_limit = ! empty($settings['posts_per_page']) ? (int) $settings['posts_per_page'] : 4;
				$resume_index = 0;
			?>
				<!-- Dynamic Content -->
				<div class="resume-items ryancv-resume-list-container<?php if ($settings['timeline'] == 'yes') : ?> line-timeline<?php endif; ?>" data-limit="<?php echo esc_attr($resume_limit); ?>">
					<?php
					$args = [
						'post_type' => $settings['post_type'],
						'posts_per_page' => -1,
					];

					if (! empty($settings['taxonomy_terms'])) {
						$args['tax_query'] = [
							[
								'taxonomy' => $settings['taxonomy_type'],
								'field'    => 'term_id',
								'terms'    => $settings['taxonomy_terms']
							]
						];
					}

					$query = new \WP_Query($args);
					$resume_has_more = $query->post_count > $resume_limit;

					if ($query->have_posts()) :
						while ($query->have_posts()) : $query->the_post();
							$post_id = get_the_ID();

							$is_active = $this->get_mapped_field_value('active_field', $post_id);
							$is_active_status = in_array($is_active, ['yes', '1', 1, true, 'true'], true);

							$image_raw = $this->get_mapped_field_value('image_field', $post_id);
							$image_url = '';
							if (is_array($image_raw) && isset($image_raw['url'])) {
								$image_url = $image_raw['url'];
							} elseif (is_numeric($image_raw)) {
								$image_url = wp_get_attachment_image_url($image_raw, 'full');
							} elseif (is_string($image_raw)) {
								$image_url = $image_raw;
							}

							$years = $this->get_mapped_field_value('years_field', $post_id);
							$subtitle = $this->get_mapped_field_value('subtitle_field', $post_id);
							$description = $this->get_mapped_field_value('description_field', $post_id);
							$button_type = $this->get_mapped_field_value('button_type_field', $post_id);
							$button_label = $this->get_mapped_field_value('button_label_field', $post_id);
							$button_link = $this->get_mapped_field_value('button_link_field', $post_id);
							$button_new_window = $this->get_mapped_field_value('button_new_window_field', $post_id);

							$button_image_raw = $this->get_mapped_field_value('button_image_field', $post_id);
							$button_image_url = '';
							if (is_array($button_image_raw) && isset($button_image_raw['url'])) {
								$button_image_url = $button_image_raw['url'];
							} elseif (is_numeric($button_image_raw)) {
								$button_image_url = wp_get_attachment_image_url($button_image_raw, 'full');
							} elseif (is_string($button_image_raw)) {
								$button_image_url = $button_image_raw;
							}

							$new_window_status = in_array($button_new_window, ['yes', '1', 1, true, 'true'], true);

							// this changed: Items beyond the limit get a hidden class so the Load More script
							// below can target and reveal them.
							$resume_hidden_class = ($resume_index >= $resume_limit) ? ' ryancv-hidden-item' : '';
					?>

							<div class="resume-item border-line-h<?php echo esc_attr($resume_hidden_class); ?><?php if ($is_active_status) : ?> active<?php endif; ?><?php if ($settings['layout'] == 'style-2') : ?> resume-style-two<?php endif; ?>">
								<?php if ($settings['layout'] == 'style-2') : ?><div class="info"><?php endif; ?>
									<?php if ($image_url) : ?>
										<div class="image">
											<?php if (! empty($button_link) && $button_type == 'link') : ?>
												<a href="<?php echo esc_url($button_link); ?>" <?php if ($new_window_status) echo ' target="_blank"'; ?>>
												<?php endif; ?>
												<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
												<?php if (! empty($button_link) && $button_type == 'link') : ?>
												</a>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									<?php if ($years) : ?>
										<?php if ($settings['layout'] == 'style-2') : ?><div class="date-row"><?php endif; ?>
											<div class="date">
												<span><?php echo wp_kses_post($years); ?></span>
											</div>
											<?php if ($settings['layout'] == 'style-2') : ?>
											</div><?php endif; ?>
									<?php endif; ?>

									<div class="name">
										<span><?php echo wp_kses_post(get_the_title()); ?></span>
									</div>

									<?php if ($subtitle) : ?>
										<div class="company">
											<span><?php echo wp_kses_post($subtitle); ?></span>
										</div>
									<?php endif; ?>
									<?php if ($settings['layout'] == 'style-2') : ?>
									</div><?php endif; ?>

								<?php if ($settings['layout'] == 'style-2') : ?><div class="desc"><?php endif; ?>
									<?php if ($description) : ?>
										<div class="single-post-text">
											<div><?php echo wp_kses_post($description); ?></div>
										</div>
									<?php endif; ?>

									<?php if (! empty($button_image_url) && $button_label && $button_type == 'image') : ?>
										<a href="<?php echo esc_url($button_image_url); ?>" class="lnk lnk-2">
											<span class="text"><?php echo esc_html($button_label); ?></span>
											<i class="fas fa-angle-right"></i>
										</a>
									<?php endif; ?>

									<?php if (! empty($button_link) && $button_label && $button_type == 'link') : ?>
										<a href="<?php echo esc_url($button_link); ?>" class="lnk lnk-2" <?php if ($new_window_status) echo ' target="_blank"'; ?>>
											<span class="text"><?php echo esc_html($button_label); ?></span>
											<i class="fas fa-angle-right"></i>
										</a>
									<?php endif; ?>
									<?php if ($settings['layout'] == 'style-2') : ?>
									</div><?php endif; ?>
							</div>
					<?php
							$resume_index++;
						endwhile;
						wp_reset_postdata();
					endif; ?>
				</div>

				<?php
				// this changed: Load More button uses the theme's native .lnk/.button/.arrow markup inside
				// .bts.bts-center, so it inherits the same hover transition (accent color + arrow slide) as
				// the blog's own Load More button, straight from style.css.
				if ($resume_has_more) : ?>
					<div class="bts bts-center ryancv-resume-load-more-wrap">
						<a href="#" class="lnk button load-more ryancv-resume-load-more-btn">
							<span class="text"><?php echo esc_html($settings['load_more_text']); ?></span>
							<span class="arrow"></span>
						</a>
					</div>
					<style>
						.ryancv-resume-list-container .ryancv-hidden-item {
							display: none !important;
						}
					</style>
					<script>
						jQuery(document).ready(function($) {
							var $container = $('.ryancv-resume-list-container[data-limit]').last();
							var limit = parseInt($container.attr('data-limit'), 10);
							var $btnWrap = $container.next('.ryancv-resume-load-more-wrap');

							$btnWrap.find('.ryancv-resume-load-more-btn').on('click', function(e) {
								e.preventDefault();
								var $hidden = $container.find('.ryancv-hidden-item');
								var $toShow = $hidden.slice(0, limit);

								// this changed: Reveal uses the theme's own animate.css classes (fadeInUpTwo)
								// instead of an instant show, so newly revealed items rise + scale in, matching
								// motion used elsewhere in the theme.
								$toShow.removeClass('ryancv-hidden-item animated fadeInUpTwo').show();
								void $toShow[0].offsetWidth; // force reflow so the animation restarts cleanly
								$toShow.addClass('animated fadeInUpTwo');

								// this changed: fadeOut(500) close on exhaustion, matching the blog Load More
								// button's own end-of-list behavior exactly.
								if ($container.find('.ryancv-hidden-item').length === 0) {
									$btnWrap.fadeOut(500);
								}
							});
						});
					</script>
				<?php endif; ?>

			<?php elseif ($settings['items']) : ?>
				<!-- Static Content -->
				<div class="resume-items<?php if ($settings['timeline'] == 'yes') : ?> line-timeline<?php endif; ?>">
					<?php foreach ($settings['items'] as $index => $item) :
						$item_years = $this->get_repeater_setting_key('years', 'items', $index);
						$this->add_inline_editing_attributes($item_years, 'basic');

						$item_title = $this->get_repeater_setting_key('title', 'items', $index);
						$this->add_inline_editing_attributes($item_title, 'basic');

						$item_subtitle = $this->get_repeater_setting_key('subtitle', 'items', $index);
						$this->add_inline_editing_attributes($item_subtitle, 'basic');

						$item_text = $this->get_repeater_setting_key('text', 'items', $index);
						$this->add_inline_editing_attributes($item_text, 'advanced');

						$item_button = $this->get_repeater_setting_key('button_label', 'items', $index);
						$this->add_inline_editing_attributes($item_button, 'none');
					?>
						<div class="resume-item border-line-h<?php if ($item['active'] == 'yes') : ?> active<?php endif; ?><?php if ($settings['layout'] == 'style-2') : ?> resume-style-two<?php endif; ?>">
							<?php if ($settings['layout'] == 'style-2') : ?><div class="info"><?php endif; ?>
								<?php
								$image = '';
								if (! empty($item['image'])) {
									if (! empty($item['image']['id'])) {
										$image = wp_get_attachment_image_url($item['image']['id'], 'full');
									} elseif (! empty($item['image']['url'])) {
										$image = $item['image']['url'];
									}
								}
								if ($image) :
								?>
									<div class="image">
										<?php if (! empty($item['button_link']) && $item['button_type'] == 'link') : if (! empty($item['button_link']['url'])) : ?>
												<a <?php if ($item['button_link']) : if ($item['button_link']['is_external']) : ?> target="_blank" <?php endif; ?><?php if ($item['button_link']['nofollow']) : ?> rel="nofollow" <?php endif; ?> href="<?php echo esc_url($item['button_link']['url']); ?>" <?php endif; ?>>
													<?php endif; ?><?php endif; ?>
													<img src="<?php echo esc_url($image); ?>" <?php if ($item['title']) : ?> alt="<?php echo esc_attr($item['title']); ?>" <?php endif; ?> />
													<?php if (! empty($item['button_link']) && $item['button_type'] == 'link') : if (! empty($item['button_link']['url'])) : ?>
												</a>
												<?php endif; ?><?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ($item['years']) : ?>
									<?php if ($settings['layout'] == 'style-2') : ?><div class="date-row"><?php endif; ?>
										<div class="date">
											<span <?php echo $this->get_render_attribute_string($item_years); ?>>
												<?php echo wp_kses_post($item['years']); ?>
											</span>
										</div>
										<?php if ($settings['layout'] == 'style-2') : ?>
										</div><?php endif; ?>
								<?php endif; ?>
								<?php if ($item['title']) : ?>
									<div class="name">
										<span <?php echo $this->get_render_attribute_string($item_title); ?>>
											<?php echo wp_kses_post($item['title']); ?>
										</span>
									</div>
								<?php endif; ?>
								<?php if ($item['subtitle']) : ?>
									<div class="company">
										<span <?php echo $this->get_render_attribute_string($item_subtitle); ?>>
											<?php echo wp_kses_post($item['subtitle']); ?>
										</span>
									</div>
								<?php endif; ?>
								<?php if ($settings['layout'] == 'style-2') : ?>
								</div><?php endif; ?>
							<?php if ($settings['layout'] == 'style-2') : ?><div class="desc"><?php endif; ?>
								<?php if ($item['text']) : ?>
									<div class="single-post-text">
										<div <?php echo $this->get_render_attribute_string($item_text); ?>>
											<?php echo wp_kses_post($item['text']); ?>
										</div>
									</div>
								<?php endif; ?>
								<?php if (! empty($item['button_image']) && $item['button_label'] && $item['button_type'] == 'image') : if (! empty($item['button_image']['url'])) : ?>
										<a href="<?php echo esc_url($item['button_image']['url']); ?>" class="lnk lnk-2">
											<span class="text" <?php echo $this->get_render_attribute_string($item_button); ?>>
												<?php echo esc_html($item['button_label']); ?>
											</span>
											<i class="fas fa-angle-right"></i>
										</a>
										<?php endif; ?><?php endif; ?>
										<?php if (! empty($item['button_link']) && $item['button_label'] && $item['button_type'] == 'link') : if (! empty($item['button_link']['url'])) : ?>
												<a <?php if ($item['button_link']) : if ($item['button_link']['is_external']) : ?> target="_blank" <?php endif; ?><?php if ($item['button_link']['nofollow']) : ?> rel="nofollow" <?php endif; ?> href="<?php echo esc_url($item['button_link']['url']); ?>" <?php endif; ?> class="lnk lnk-2">
													<span class="text" <?php echo $this->get_render_attribute_string($item_button); ?>>
														<?php echo esc_html($item['button_label']); ?>
													</span>
													<i class="fas fa-angle-right"></i>
												</a>
												<?php endif; ?><?php endif; ?>
												<?php if ($settings['layout'] == 'style-2') : ?>
								</div><?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>

<?php
	}
}

Plugin::instance()->widgets_manager->register(new RyanCV_Resume_Dynamic_Widget());
