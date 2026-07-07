<?php

namespace Elementor;

if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * RyanCV Skills (Dynamic) Widget.
 *
 * @since 1.0
 */

// this changed: Renamed the class to RyanCV_Skills_Dynamic_Widget to prevent overwriting during updates.
class RyanCV_Skills_Dynamic_Widget extends Widget_Base
{

	public function get_name()
	{
		// this changed: Updated internal widget name.
		return 'ryancv-skills-dynamic';
	}

	public function get_title()
	{
		// this changed: Updated widget title.
		return esc_html__('Skills (Dynamic)', 'ryancv-plugin');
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
		// this changed: Injected original wrapper class to maintain theme default CSS behavior.
		return parent::get_html_wrapper_class() . ' elementor-widget-ryancv-skills';
	}

	// this changed: Brought over helper methods for dynamic posts and replaced the fragile dynamic tag getter with a robust post_meta/ACF mapped value getter.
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

		// this changed: Added the dynamic post connection controls from the old version.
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

		$this->add_control(
			'image_field',
			[
				'label' => esc_html__('Image Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'skill_image',
				'description' => esc_html__('Custom field name for image', 'ryancv-plugin'),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$this->add_control(
			'progress_field',
			[
				'label' => esc_html__('Progress Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'skill_progress',
				'description' => esc_html__('Custom field name for progress percentage', 'ryancv-plugin'),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		// this changed: Added mapping fields for the new "link" feature when using dynamic posts.
		$this->add_control(
			'link_field',
			[
				'label' => esc_html__('Link URL Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'skill_link',
				'description' => esc_html__('Custom field name for URL', 'ryancv-plugin'),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$this->add_control(
			'link_target_field',
			[
				'label' => esc_html__('Link New Window Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'default' => 'skill_link_target',
				'description' => esc_html__('Custom field name for open in new window (yes/no)', 'ryancv-plugin'),
				'condition' => [
					'use_posts' => 'yes'
				]
			]
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'label',
			[
				'label'       => esc_html__('Label', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter label', 'ryancv-plugin'),
				'default' => esc_html__('Enter label', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'progress',
			[
				'label'       => esc_html__('Progress (in %)', 'ryancv-plugin'),
				'type'        => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 100,
				'step' => 1,
				'default' => 99,
			]
		);

		$repeater->add_control(
			'image',
			[
				'label' => esc_html__('Image', 'ryancv-plugin'),
				'type' => Controls_Manager::MEDIA,
			]
		);

		$repeater->add_control(
			'link',
			[
				'label' => esc_html__('URL', 'ryancv-plugin'),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'show_external' => true,
			]
		);

		$this->add_control(
			'items',
			[
				'label' => esc_html__('Items', 'ryancv-plugin'),
				'type' => Controls_Manager::REPEATER,
				'prevent_empty' => false,
				'fields' => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'condition' => [
					'use_posts!' => 'yes'
				],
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
			'type',
			[
				'label'       => esc_html__('Skills Type', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'percent',
				'options' => [
					'percent'  => __('Percent', 'ryancv-plugin'),
					'dotted' => __('Dotted', 'ryancv-plugin'),
					'circles' => __('Circles', 'ryancv-plugin'),
					'list' => __('Knowledges', 'ryancv-plugin'),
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
				'condition' => [
					'type' => ['percent', 'dotted', 'circles']
				]
			]
		);

		$this->add_control(
			'style_skin',
			[
				'label'       => esc_html__('Style Skin', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => 'style-1',
				'options' => [
					'style-1'  => __('Style-1', 'ryancv-plugin'),
					'style-2' => __('Style-2', 'ryancv-plugin'),
				],
				'condition' => [
					'type' => ['percent', 'dotted']
				]
			]
		);

		$this->add_control(
			'circles_count',
			[
				'label'       => esc_html__('Column', 'ryancv-plugin'),
				'type'        => Controls_Manager::SELECT,
				'default' => '2',
				'options' => [
					'2'  => __('2', 'ryancv-plugin'),
					'3' => __('3', 'ryancv-plugin'),
					'4' => __('4', 'ryancv-plugin'),
				],
				'condition' => [
					'type' => 'circles'
				]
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
					'{{WRAPPER}} .skill-title .name' => 'color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'title_color_d',
			[
				'label'     => esc_html__('Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skill-title .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .skill-title .name',
			]
		);

		$this->add_control(
			'title_icon_color',
			[
				'label'     => esc_html__('Icon Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .skill-title .icon' => 'color: {{VALUE}};',
					'{{WRAPPER}} .skill-title .icon svg' => 'fill: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'title_icon_color_d',
			[
				'label'     => esc_html__('Icon Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skill-title .icon' => 'color: {{VALUE}};',
					'body.body-style-dark {{WRAPPER}} .skill-title .icon svg' => 'fill: {{VALUE}};',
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
					'{{WRAPPER}} .styled-gradient .skills-list.circles ul li, {{WRAPPER}} .styled-gradient .skills-list.percent ul li .progress-img, {{WRAPPER}} .styled-gradient .skills-list.dotted ul li .progress-img' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_bg_color_d',
			[
				'label'     => esc_html__('BG Color - Gradient UI (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .styled-gradient .skills-list.circles ul li, body.body-style-dark {{WRAPPER}} .styled-gradient .skills-list.percent ul li .progress-img, body.body-style-dark {{WRAPPER}} .styled-gradient .skills-list.dotted ul li .progress-img' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_label_color',
			[
				'label' => esc_html__('Label Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list ul li .name' => 'color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_label_color_d',
			[
				'label' => esc_html__('Label Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list ul li .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_label_typography',
				'label' => esc_html__('Label Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .skills-list ul li .name',
			]
		);

		$this->add_control(
			'items_pline_color',
			[
				'label' => esc_html__('Progress-Line Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list ul li .progress' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_pline_color_d',
			[
				'label' => esc_html__('Progress-Line Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list ul li .progress' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_pline2_color',
			[
				'label' => esc_html__('Progress-Line Active Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list ul li .progress .percentage' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_pline2_color_d',
			[
				'label' => esc_html__('Progress-Line Active Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list ul li .progress .percentage' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_dg_color',
			[
				'label' => esc_html__('Progress-Dotted Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.dotted ul li .progress .dg span' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_dg_color_d',
			[
				'label' => esc_html__('Progress-Dotted Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.dotted ul li .progress .dg span' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_da_color',
			[
				'label' => esc_html__('Progress-Dotted Active Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.dotted ul li .progress .da span' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_da_color_d',
			[
				'label' => esc_html__('Progress-Dotted Active Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.dotted ul li .progress .da span' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_circle_bg_color',
			[
				'label' => esc_html__('Circle BG Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.circles .progress:after' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_circle_bg_color_d',
			[
				'label' => esc_html__('Circle BG Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.circles .progress:after' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_circle_color',
			[
				'label' => esc_html__('Progress-Circle Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.circles .progress' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_circle_color_d',
			[
				'label' => esc_html__('Progress-Circle Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.circles .progress' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_circle2_color',
			[
				'label' => esc_html__('Progress-Circle Active Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.circles .progress .bar, {{WRAPPER}} .skills-list.circles .progress .fill' => 'border-color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_circle2_color_d',
			[
				'label' => esc_html__('Progress-Circle Active Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.circles .progress .bar, body.body-style-dark {{WRAPPER}} .skills-list.circles .progress .fill' => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_list_icon_color',
			[
				'label' => esc_html__('List Icon Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .skills-list.list ul li .name:before' => 'color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark
		$this->add_control(
			'items_list_icon_color_d',
			[
				'label' => esc_html__('List Icon Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .skills-list.list ul li .name:before' => 'color: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();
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

		<!-- skill item -->
		<div class="skills-item<?php if ($settings['style_ui'] == 'gradient') : ?> styled-gradient<?php endif; ?><?php if ($settings['style_skin'] == 'style-2') : ?> skills-style-2<?php endif; ?>">
			<div class="skills-list <?php if ($settings['type']) : echo esc_attr($settings['type']);
									endif; ?><?php if ($settings['circles_count'] == '3') : ?> count-three<?php endif; ?><?php if ($settings['circles_count'] == '4') : ?> count-four<?php endif; ?>">
				<?php if ($settings['title']) : ?>
					<div class="skill-title border-line-h">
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

				<?php
				// this changed: Merged the dynamic WP_Query logic with the updated <a> wrapper structure from the newer widget version.
				if ($settings['use_posts'] === 'yes') :
					// this changed: Added limit tracking so items beyond the configured "Items Per Page" are
					// hidden and revealed via the Load More button below.
					$limit = ! empty($settings['posts_per_page']) ? (int) $settings['posts_per_page'] : 4;
					$skill_index = 0;
				?>
					<div class="ryancv-skills-list-container" data-limit="<?php echo esc_attr($limit); ?>">
						<ul>
							<?php
							$args = [
								'post_type' => $settings['post_type'],
								'posts_per_page' => -1,
							];

							if (!empty($settings['taxonomy_terms'])) {
								$args['tax_query'] = [
									[
										'taxonomy' => $settings['taxonomy_type'],
										'field' => 'term_id',
										'terms' => $settings['taxonomy_terms']
									]
								];
							}

							$query = new \WP_Query($args);
							$has_more = $query->post_count > $limit;

							if ($query->have_posts()) :
								while ($query->have_posts()) : $query->the_post();
									$post_id = get_the_ID();

									$image_raw = $this->get_mapped_field_value('image_field', $post_id);
									$progress = $this->get_mapped_field_value('progress_field', $post_id);
									$link_url = $this->get_mapped_field_value('link_field', $post_id);
									$link_target = $this->get_mapped_field_value('link_target_field', $post_id);

									$image = '';
									if (is_array($image_raw) && isset($image_raw['url'])) {
										$image = $image_raw['url'];
									} elseif (is_numeric($image_raw)) {
										$image = wp_get_attachment_image_url($image_raw, 'ryancv_92x92');
									} elseif (is_string($image_raw)) {
										$image = $image_raw;
									}

									// this changed: Items beyond the limit get a hidden class so the Load More script
									// below can target and reveal them.
									$skill_hidden_class = ($skill_index >= $limit) ? ' ryancv-hidden-item' : '';
							?>

									<li class="border-line-h<?php echo esc_attr($skill_hidden_class); ?><?php if ($image) : ?> skills-list-img<?php endif; ?>">
										<?php if (! empty($link_url)) : ?>
											<a href="<?php echo esc_url($link_url); ?>" <?php if ($link_target === 'yes' || $link_target == true || $link_target == '1') echo ' target="_blank"'; ?>>
											<?php endif; ?>

											<?php if ($settings['type'] == 'percent' || $settings['type'] == 'dotted') : ?>
												<?php if ($image) : ?>
													<span class="progress-img" style="background-image: url(<?php echo esc_url($image); ?>);"></span>
												<?php endif; ?>
											<?php endif; ?>

											<div class="name">
												<span><?php the_title(); ?></span>
											</div>

											<div class="progress <?php if ($settings['type'] == 'circles') : ?>p<?php echo esc_attr($progress); ?><?php endif; ?>">
												<div class="percentage" style="width:<?php echo esc_attr($progress); ?>%;"></div>
												<?php if ($settings['type'] == 'circles') : ?>
													<span <?php if ($image) : ?>class="progress-img" style="background-image: url(<?php echo esc_url($image); ?>);" <?php endif; ?>><?php echo esc_attr($progress); ?>%</span>
												<?php endif; ?>
												<?php if ($settings['style_skin'] == 'style-2' && ($settings['type'] == 'percent' || $settings['type'] == 'dotted')) : ?>
													<span class="progress-value"><?php echo esc_attr($progress); ?>%</span>
												<?php endif; ?>
											</div>

											<?php if (! empty($link_url)) : ?>
											</a>
										<?php endif; ?>
									</li>

							<?php
									$skill_index++;
								endwhile;
								wp_reset_postdata();
							endif;
							?>
						</ul>

						<?php
						// this changed: Load More button uses the theme's native .lnk/.button/.arrow markup inside
						// .bts.bts-center, so it inherits the same hover transition (accent color + arrow slide) as
						// the blog's own Load More button, straight from style.css.
						if ($has_more) : ?>
							<div class="bts bts-center ryancv-skills-load-more-wrap">
								<a href="#" class="lnk button load-more ryancv-skills-load-more-btn">
									<span class="text"><?php echo esc_html($settings['load_more_text']); ?></span>
									<span class="arrow"></span>
								</a>
							</div>
							<script>
								jQuery(document).ready(function($) {
									$('.ryancv-skills-list-container').each(function() {
										var $container = $(this);
										var limit = parseInt($container.attr('data-limit'), 10);
										var $btnWrap = $container.next('.ryancv-skills-load-more-wrap');

										$btnWrap.find('.ryancv-skills-load-more-btn').on('click', function(e) {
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
								});
							</script>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<?php if ($settings['items']) : ?>
						<ul>
							<?php foreach ($settings['items'] as $index => $item) :
								$item_label = $this->get_repeater_setting_key('label', 'items', $index);
								$this->add_inline_editing_attributes($item_label, 'basic');
							?>
								<?php
								$image = '';
								if (! empty($item['image'])) {
									if (! empty($item['image']['id'])) {
										$image = wp_get_attachment_image_url($item['image']['id'], 'ryancv_92x92');
									} elseif (! empty($item['image']['url'])) {
										$image = $item['image']['url'];
									}
								}
								?>
								<li class="border-line-h<?php if ($image) : ?> skills-list-img<?php endif; ?>">
									<?php if (! empty($item['link'])) : if (! empty($item['link']['url'])) : ?>
											<a <?php if ($item['link']['is_external']) : ?> target="_blank" <?php endif; ?><?php if ($item['link']['nofollow']) : ?> rel="nofollow" <?php endif; ?> href="<?php echo esc_url($item['link']['url']); ?>">
												<?php endif; ?><?php endif; ?>
												<?php if ($settings['type'] == 'percent' || $settings['type'] == 'dotted') : ?>
													<?php if ($image) : ?><span class="progress-img" style="background-image: url(<?php echo esc_url($image); ?>);"></span><?php endif; ?>
												<?php endif; ?>
												<?php if ($item['label']) : ?>
													<div class="name">
														<span <?php echo $this->get_render_attribute_string($item_label); ?>>
															<?php echo wp_kses_post($item['label']); ?>
														</span>
													</div>
												<?php endif; ?>
												<div class="progress <?php if ($settings['type'] == 'circles') : ?>p<?php echo esc_attr($item['progress']); ?><?php endif; ?>">
													<div class="percentage" <?php if ($item['progress']) : ?> style="width:<?php echo esc_attr($item['progress']); ?>%;" <?php endif; ?>></div>
													<?php if ($settings['type'] == 'circles') : ?>
														<span <?php if ($image) : ?>class="progress-img" style="background-image: url(<?php echo esc_url($image); ?>);" <?php endif; ?>><?php echo esc_attr($item['progress']); ?>%</span>
													<?php endif; ?>
													<?php if ($settings['style_skin'] == 'style-2' && ($settings['type'] == 'percent' || $settings['type'] == 'dotted')) : ?>
														<span class="progress-value"><?php echo esc_attr($item['progress']); ?>%</span>
													<?php endif; ?>
												</div>
												<?php if (! empty($item['link'])) : if (! empty($item['link']['url'])) : ?>
											</a>
											<?php endif; ?><?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>

<?php
	}
}

Plugin::instance()->widgets_manager->register(new RyanCV_Skills_Dynamic_Widget());
