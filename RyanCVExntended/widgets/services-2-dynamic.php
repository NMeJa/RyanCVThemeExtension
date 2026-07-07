<?php

namespace Elementor;

if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * RyanCV Services Two Dynamic Widget.
 *
 * Same card markup/styling as "Services Two", but the items are pulled
 * from the WordPress database (any post type) instead of being entered
 * manually. Each widget instance runs its own query, so several of these
 * can sit on the same page without interfering with each other.
 *
 * @since 1.0
 */

class RyanCV_Services_Two_Dynamic_Widget extends Widget_Base
{

	public function get_name()
	{
		return 'ryancv-services-two-dynamic';
	}

	public function get_title()
	{
		return esc_html__('Services Two (Dynamic)', 'ryancv-plugin');
	}

	public function get_icon()
	{
		return 'eicon-parallax';
	}

	public function get_categories()
	{
		return ['ryancv-category'];
	}

	public function get_keywords()
	{
		return ['services', 'loop', 'grid', 'posts', 'query'];
	}

	/**
	 * Register widget controls.
	 *
	 * @since 1.0
	 */
	protected function register_controls()
	{

		/* =====================================================
		 * CONTENT TAB — Query
		 * =================================================== */
		$this->start_controls_section(
			'query_tab',
			[
				'label' => esc_html__('Query', 'ryancv-plugin'),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'post_type',
			[
				'label'   => esc_html__('Post Type', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'options' => $this->get_post_type_options(),
				'default' => 'post',
			]
		);

		$this->add_control(
			'posts_per_page',
			[
				'label'   => esc_html__('Posts Per Page', 'ryancv-plugin'),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
			]
		);

		$this->add_control(
			'enable_load_more',
			[
				'label'        => esc_html__('Enable Load More', 'ryancv-plugin'),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'ryancv-plugin'),
				'label_off'    => esc_html__('No', 'ryancv-plugin'),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'order_by',
			[
				'label'   => esc_html__('Order By', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'date'       => esc_html__('Date', 'ryancv-plugin'),
					'title'      => esc_html__('Title', 'ryancv-plugin'),
					'menu_order' => esc_html__('Menu Order', 'ryancv-plugin'),
					'rand'       => esc_html__('Random', 'ryancv-plugin'),
					'modified'   => esc_html__('Last Modified', 'ryancv-plugin'),
				],
				'default' => 'date',
			]
		);

		$this->add_control(
			'order',
			[
				'label'   => esc_html__('Order', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'DESC' => esc_html__('Descending', 'ryancv-plugin'),
					'ASC'  => esc_html__('Ascending', 'ryancv-plugin'),
				],
				'default' => 'DESC',
			]
		);

		$this->add_control(
			'offset',
			[
				'label'   => esc_html__('Offset', 'ryancv-plugin'),
				'type'    => Controls_Manager::NUMBER,
				'default' => 0,
				'min'     => 0,
			]
		);

		$this->add_control(
			'exclude_current_post',
			[
				'label'        => esc_html__('Exclude Current Post', 'ryancv-plugin'),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__('Yes', 'ryancv-plugin'),
				'label_off'    => esc_html__('No', 'ryancv-plugin'),
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'taxonomy',
			[
				'label'       => esc_html__('Filter by Taxonomy (slug)', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. service_category', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'terms',
			[
				'label'       => esc_html__('Terms (comma-separated slugs)', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. design, development', 'ryancv-plugin'),
				'condition'   => ['taxonomy!' => ''],
			]
		);

		$this->add_control(
			'no_posts_message',
			[
				'label'   => esc_html__('No Posts Message', 'ryancv-plugin'),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__('No services found.', 'ryancv-plugin'),
			]
		);

		$this->end_controls_section();

		/* =====================================================
		 * CONTENT TAB — Field Mapping
		 * =================================================== */
		$this->start_controls_section(
			'field_mapping_tab',
			[
				'label' => esc_html__('Field Mapping', 'ryancv-plugin'),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'title_tag',
			[
				'label'   => esc_html__('Title Tag', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => [
					'h1'  => __('H1', 'ryancv-plugin'),
					'h2'  => __('H2', 'ryancv-plugin'),
					'h3'  => __('H3', 'ryancv-plugin'),
					'h4'  => __('H4', 'ryancv-plugin'),
					'h5'  => __('H5', 'ryancv-plugin'),
					'h6'  => __('H6', 'ryancv-plugin'),
					'div' => __('DIV', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'align',
			[
				'label'   => esc_html__('Alignment', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'left',
				'options' => [
					'left'   => __('Left', 'ryancv-plugin'),
					'center' => __('Center', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'image_heading',
			[
				'label'     => esc_html__('Icon / Image', 'ryancv-plugin'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'image_source',
			[
				'label'   => esc_html__('Image Source', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'featured_image',
				'options' => [
					'featured_image' => esc_html__('Featured Image', 'ryancv-plugin'),
					'custom_field'   => esc_html__('Custom Field / ACF', 'ryancv-plugin'),
					'none'           => esc_html__('None', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'image_meta_key',
			[
				'label'       => esc_html__('Image Meta Key', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. service_image', 'ryancv-plugin'),
				'description' => esc_html__('Type the exact ACF field name or meta key. Dynamic tags are disabled here because they do not resolve per-post.', 'ryancv-plugin'),
				'condition'   => ['image_source' => 'custom_field'],
			]
		);

		$this->add_control(
			'subtitle_heading',
			[
				'label'     => esc_html__('Subtitle', 'ryancv-plugin'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'subtitle_source',
			[
				'label'   => esc_html__('Subtitle Source', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'none',
				'options' => [
					'none'         => esc_html__('None', 'ryancv-plugin'),
					'custom_field' => esc_html__('Custom Field / ACF', 'ryancv-plugin'),
					'taxonomy'     => esc_html__('Taxonomy Term', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'subtitle_meta_key',
			[
				'label'       => esc_html__('Subtitle Meta Key', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. subtitle', 'ryancv-plugin'),
				'description' => esc_html__('Type the exact ACF field name or meta key.', 'ryancv-plugin'),
				'condition'   => ['subtitle_source' => 'custom_field'],
			]
		);

		$this->add_control(
			'subtitle_taxonomy',
			[
				'label'       => esc_html__('Subtitle Taxonomy (slug)', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. service_category', 'ryancv-plugin'),
				'condition'   => ['subtitle_source' => 'taxonomy'],
			]
		);

		$this->add_control(
			'description_heading',
			[
				'label'     => esc_html__('Description', 'ryancv-plugin'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'description_source',
			[
				'label'   => esc_html__('Description Source', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'excerpt',
				'options' => [
					'excerpt'      => esc_html__('Excerpt', 'ryancv-plugin'),
					'content'      => esc_html__('Full Content', 'ryancv-plugin'),
					'custom_field' => esc_html__('Custom Field / ACF', 'ryancv-plugin'),
					'none'         => esc_html__('None', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'description_meta_key',
			[
				'label'       => esc_html__('Description Meta Key', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. short_description', 'ryancv-plugin'),
				'description' => esc_html__('Type the exact ACF field name or meta key.', 'ryancv-plugin'),
				'condition'   => ['description_source' => 'custom_field'],
			]
		);

		$this->add_control(
			'button_heading',
			[
				'label'     => esc_html__('Button / Link', 'ryancv-plugin'),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'btn_label',
			[
				'label'       => esc_html__('Button Label', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('Read More', 'ryancv-plugin'),
				'default'     => esc_html__('Read More', 'ryancv-plugin'),
			]
		);

		$this->add_control(
			'link_source',
			[
				'label'   => esc_html__('Link Source', 'ryancv-plugin'),
				'type'    => Controls_Manager::SELECT,
				'default' => 'custom',
				'options' => [
					'custom'       => esc_html__('Custom URL (same for every item)', 'ryancv-plugin'),
					'permalink'    => esc_html__('Post Permalink', 'ryancv-plugin'),
					'custom_field' => esc_html__('Custom Field (per post)', 'ryancv-plugin'),
				],
			]
		);

		$this->add_control(
			'link_custom_url',
			[
				'label'         => esc_html__('URL', 'ryancv-plugin'),
				'type'          => Controls_Manager::URL,
				'dynamic'       => ['active' => true],
				'show_external' => true,
				'placeholder'   => esc_html__('https://your-link.com', 'ryancv-plugin'),
				'condition'     => ['link_source' => 'custom'],
			]
		);

		$this->add_control(
			'link_meta_key',
			[
				'label'       => esc_html__('Link Meta Key', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__('e.g. external_link', 'ryancv-plugin'),
				'condition'   => ['link_source' => 'custom_field'],
			]
		);

		$this->end_controls_section();

		/* =====================================================
		 * CONTENT TAB — Layout
		 * =================================================== */
		$this->start_controls_section(
			'layout_tab',
			[
				'label' => esc_html__('Layout', 'ryancv-plugin'),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'          => esc_html__('Columns', 'ryancv-plugin'),
				'type'           => Controls_Manager::SELECT,
				'default'        => '3',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
				'selectors'      => [
					'{{WRAPPER}} .ar-services-grid' => 'display: grid; grid-template-columns: repeat({{VALUE}}, 1fr);',
				],
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label'      => esc_html__('Gap', 'ryancv-plugin'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', 'em'],
				'range'      => [
					'px' => ['min' => 0, 'max' => 100],
					'em' => ['min' => 0, 'max' => 10],
				],
				'default'    => ['unit' => 'px', 'size' => 20],
				'selectors'  => [
					'{{WRAPPER}} .ar-services-grid' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();

		/* =====================================================
		 * STYLE TAB — Items (identical to Services Two, plus spacing)
		 * =================================================== */
		$this->start_controls_section(
			'items_styling',
			[
				'label' => esc_html__('Items', 'ryancv-plugin'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'items_bg_color',
			[
				'label'     => esc_html__('BG Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .styled-gradient.styled-gradient-border .box-item' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_bg_color_d',
			[
				'label'     => esc_html__('BG Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .styled-gradient.styled-gradient-border .box-item' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_subtitle_color',
			[
				'label'     => esc_html__('Subtitle Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-serv-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_subtitle_color_d',
			[
				'label'     => esc_html__('Subtitle Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-serv-subtitle' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_subtitle_typography',
				'label'    => esc_html__('Subtitle Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-serv-subtitle',
			]
		);

		$this->add_control(
			'items_title_color',
			[
				'label'     => esc_html__('Title Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-serv-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_title_color_d',
			[
				'label'     => esc_html__('Title Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-serv-title' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_title_typography',
				'label'    => esc_html__('Title Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-serv-title',
			]
		);

		$this->add_control(
			'items_text_color',
			[
				'label'     => esc_html__('Text Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-serv-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_text_color_d',
			[
				'label'     => esc_html__('Text Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-serv-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_text_typography',
				'label'    => esc_html__('Text Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-serv-text',
			]
		);

		$this->add_control(
			'items_lnk_color',
			[
				'label'     => esc_html__('Link Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-serv-lnk, .elementor {{WRAPPER}} .ar-serv-lnk' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_lnk_color_d',
			[
				'label'     => esc_html__('Link Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-serv-lnk, .theme-style-dark .elementor {{WRAPPER}} .ar-serv-lnk' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_lnk_typography',
				'label'    => esc_html__('Link Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-serv-lnk, .elementor {{WRAPPER}} .ar-serv-lnk',
			]
		);

		$this->add_responsive_control(
			'items_lnk_spacing',
			[
				'label'      => esc_html__('Space Above Button', 'ryancv-plugin'),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => ['px', 'em'],
				'range'      => [
					'px' => ['min' => 0, 'max' => 100],
					'em' => ['min' => 0, 'max' => 6],
				],
				'default'    => ['unit' => 'px', 'size' => 24],
				'description' => esc_html__('Adds breathing room between the description text and the button below it.', 'ryancv-plugin'),
				'selectors'  => [
					'{{WRAPPER}} .ar-serv-lnk' => 'margin-top: {{SIZE}}{{UNIT}}; display: inline-block;',
				],
			]
		);

		$this->end_controls_section();
	}

	/* -----------------------------------------------------------
	 * Option helper: post types
	 * --------------------------------------------------------- */
	private function get_post_type_options()
	{
		$post_types = get_post_types(['public' => true], 'objects');
		$options    = [];

		foreach ($post_types as $post_type) {
			if (in_array($post_type->name, ['attachment', 'elementor_library', 'e-landing-page'], true)) {
				continue;
			}
			$options[$post_type->name] = $post_type->labels->singular_name;
		}

		return $options;
	}

	/**
	 * Resolve a "meta key" style control for the given post.
	 */
	private function get_mapped_value($control_name, $post_id)
	{
		$settings = $this->get_settings_for_display();
		$meta_key = isset($settings[$control_name]) ? $settings[$control_name] : '';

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

	/* -----------------------------------------------------------
	 * Per-post field resolvers
	 * --------------------------------------------------------- */
	private function get_item_image($post_id, $settings)
	{
		if ('none' === $settings['image_source']) {
			return '';
		}

		if ('custom_field' === $settings['image_source']) {
			$value = $this->get_mapped_value('image_meta_key', $post_id);
			if ($value) {
				if (is_array($value) && isset($value['url'])) {
					return $value['url'];
				}
				return is_numeric($value) ? wp_get_attachment_image_url($value, 'ryancv_92x92') : $value;
			}
		}

		if (has_post_thumbnail($post_id)) {
			return get_the_post_thumbnail_url($post_id, 'ryancv_92x92');
		}

		return '';
	}

	private function get_item_subtitle($post_id, $settings)
	{
		if ('custom_field' === $settings['subtitle_source']) {
			$value = $this->get_mapped_value('subtitle_meta_key', $post_id);
			if ($value) {
				return $value;
			}
		}

		if ('taxonomy' === $settings['subtitle_source'] && ! empty($settings['subtitle_taxonomy'])) {
			$terms = get_the_terms($post_id, $settings['subtitle_taxonomy']);
			if ($terms && ! is_wp_error($terms)) {
				return $terms[0]->name;
			}
		}

		return '';
	}

	private function get_item_description($post_id, $settings)
	{
		switch ($settings['description_source']) {
			case 'content':
				return apply_filters('the_content', get_the_content(null, false, $post_id));
			case 'custom_field':
				return $this->get_mapped_value('description_meta_key', $post_id);
			case 'none':
				return '';
			case 'excerpt':
			default:
				return get_the_excerpt($post_id);
		}
	}

	private function get_item_link_data($post_id, $settings)
	{
		$data = [
			'url'         => '',
			'is_external' => false,
			'nofollow'    => false,
		];

		if ('custom' === $settings['link_source']) {
			if (! empty($settings['link_custom_url']['url'])) {
				$data['url']         = $settings['link_custom_url']['url'];
				$data['is_external'] = ! empty($settings['link_custom_url']['is_external']);
				$data['nofollow']    = ! empty($settings['link_custom_url']['nofollow']);
			}
			return $data;
		}

		if ('custom_field' === $settings['link_source'] && ! empty($settings['link_meta_key'])) {
			$value = get_post_meta($post_id, $settings['link_meta_key'], true);
			if ($value) {
				$data['url'] = $value;
				return $data;
			}
		}

		$data['url'] = get_permalink($post_id);
		return $data;
	}

	/**
	 * Render widget output on the frontend.
	 *
	 * @since 1.0
	 */
	protected function render()
	{
		$settings = $this->get_settings_for_display();

		$post_type = ! empty($settings['post_type']) ? $settings['post_type'] : 'post';

		$posts_per_page = ! empty($settings['posts_per_page']) ? intval($settings['posts_per_page']) : 4;
		$is_load_more   = ! empty($settings['enable_load_more']) && 'yes' === $settings['enable_load_more'];

		$query_args = [
			'post_type'           => $post_type,
			'posts_per_page'      => $is_load_more ? -1 : $posts_per_page,
			'orderby'             => ! empty($settings['order_by']) ? $settings['order_by'] : 'date',
			'order'               => ! empty($settings['order']) ? $settings['order'] : 'DESC',
			'offset'              => ! empty($settings['offset']) ? intval($settings['offset']) : 0,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
		];

		if (! empty($settings['exclude_current_post']) && 'yes' === $settings['exclude_current_post'] && is_singular()) {
			$query_args['post__not_in'] = [get_the_ID()];
		}

		if (! empty($settings['taxonomy']) && ! empty($settings['terms'])) {
			$terms = array_filter(array_map('trim', explode(',', $settings['terms'])));
			if ($terms) {
				$query_args['tax_query'] = [ // phpcs:ignore
					[
						'taxonomy' => sanitize_key($settings['taxonomy']),
						'field'    => 'slug',
						'terms'    => $terms,
					],
				];
			}
		}

		$query = new \WP_Query($query_args);

		if (! $query->have_posts()) {
			echo '<div class="ar-services-empty">' . esc_html(! empty($settings['no_posts_message']) ? $settings['no_posts_message'] : esc_html__('No services found.', 'ryancv-plugin')) . '</div>';
			wp_reset_postdata();
			return;
		}

		$align_class = ('left' === $settings['align']) ? ' align-left' : '';

		echo '<div class="ar-services-grid">';

		$index = 0;
		while ($query->have_posts()) {
			$query->the_post();
			$post_id = get_the_ID();

			$image       = $this->get_item_image($post_id, $settings);
			$subtitle    = $this->get_item_subtitle($post_id, $settings);
			$title       = get_the_title($post_id);
			$description = $this->get_item_description($post_id, $settings);
			$btn         = ! empty($settings['btn_label']) ? $settings['btn_label'] : esc_html__('Read More', 'ryancv-plugin');
			$link_data   = $this->get_item_link_data($post_id, $settings);

			$hidden_class = ($is_load_more && $index >= $posts_per_page) ? ' ryancv-hidden-item' : '';

?>
			<!-- services item -->
			<div class="styled-gradient styled-gradient-border<?php echo esc_attr($hidden_class); ?>">
				<div class="ar-service-item box-item<?php echo esc_attr($align_class); ?>">
					<?php if ($subtitle || $title || $image) : ?>
						<div class="ar-serv-top">
							<?php if ($image) : ?>
								<div class="ar-serv-icon">
									<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>" />
								</div>
							<?php endif; ?>
							<?php if ($subtitle || $title) : ?>
								<div class="ar-serv-head">
									<?php if ($subtitle) : ?>
										<div class="ar-serv-subtitle">
											<span><?php echo wp_kses_post($subtitle); ?></span>
										</div>
									<?php endif; ?>
									<?php if ($title) : ?>
										<<?php echo esc_attr($settings['title_tag']); ?> class="ar-serv-title">
											<span><?php echo wp_kses_post($title); ?></span>
										</<?php echo esc_attr($settings['title_tag']); ?>>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ($description) : ?>
						<div class="ar-serv-text">
							<?php echo wp_kses_post($description); ?>
						</div>
					<?php endif; ?>
					<?php if ($link_data['url'] && $btn) : ?>
						<a class="ar-serv-lnk custom-lnk" <?php if ($link_data['is_external']) : ?> target="_blank" <?php endif; ?><?php if ($link_data['nofollow']) : ?> rel="nofollow" <?php endif; ?> href="<?php echo esc_url($link_data['url']); ?>">
							<span><?php echo wp_kses_post($btn); ?></span>
							<i class="fas fa-angle-right"></i>
						</a>
					<?php endif; ?>
				</div>
			</div>
		<?php
			$index++;
		}

		echo '</div>';

		if ($is_load_more && $query->post_count > $posts_per_page) {
			$widget_id = $this->get_id();
		?>
			<!-- this changed: Swapped the generic .btn.custom-btn for the theme's native .lnk/.button/.arrow
				 markup, wrapped in the same .bts.bts-center container the theme's own blog Load More button
				 uses. This inherits the theme's built-in hover transition (text + arrow turn accent color,
				 arrow slides 4px right) straight from style.css with zero extra CSS needed. -->
			<div class="bts bts-center ar-load-more-wrap" id="load-more-wrap-<?php echo esc_attr($widget_id); ?>">
				<a href="#" class="lnk button load-more" id="load-more-<?php echo esc_attr($widget_id); ?>">
					<span class="text"><?php esc_html_e('Load More', 'ryancv-plugin'); ?></span>
					<span class="arrow"></span>
				</a>
			</div>
			<style>
				.ryancv-hidden-item {
					display: none !important;
				}

				.ar-load-more-wrap {
					transition: opacity 0.5s ease;
				}
			</style>
			<script>
				document.addEventListener('DOMContentLoaded', function() {
					var btn = document.getElementById('load-more-<?php echo esc_attr($widget_id); ?>');
					var wrap = document.getElementById('load-more-wrap-<?php echo esc_attr($widget_id); ?>');
					if (btn) {
						btn.addEventListener('click', function(e) {
							e.preventDefault();
							var grid = btn.closest('.elementor-widget-container').querySelector('.ar-services-grid');
							var hiddenItems = grid.querySelectorAll('.ryancv-hidden-item');
							var itemsToShow = <?php echo intval($posts_per_page); ?>;

							// this changed: Reveal now uses the theme's own animate.css classes (fadeInUpTwo)
							// instead of a flat display toggle, so newly revealed items rise + scale in the
							// same way other reveals do elsewhere in the theme.
							for (var i = 0; i < itemsToShow && i < hiddenItems.length; i++) {
								var item = hiddenItems[i];
								item.classList.remove('ryancv-hidden-item');
								item.classList.remove('animated', 'fadeInUpTwo');
								void item.offsetWidth; // force reflow so the animation restarts cleanly
								item.classList.add('animated', 'fadeInUpTwo');
							}

							// this changed: fadeOut(500)-style close on the button wrap when exhausted,
							// matching the blog Load More button's own end-of-list behavior exactly.
							if (grid.querySelectorAll('.ryancv-hidden-item').length === 0 && wrap) {
								wrap.style.opacity = '0';
								setTimeout(function() {
									wrap.style.display = 'none';
								}, 500);
							}
						});
					}
				});
			</script>
<?php
		}

		wp_reset_postdata();
	}
}

Plugin::instance()->widgets_manager->register(new RyanCV_Services_Two_Dynamic_Widget());
