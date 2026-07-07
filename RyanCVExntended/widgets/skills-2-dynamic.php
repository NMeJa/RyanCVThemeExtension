<?php

namespace Elementor;

if (! defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * RyanCV Skills Two (Dynamic) Widget.
 *
 * @since 1.0
 */

// this changed: Renamed the class to RyanCV_Skills_Two_Dynamic_Widget to prevent it from being overwritten during theme updates.
class RyanCV_Skills_Two_Dynamic_Widget extends Widget_Base
{

	public function get_name()
	{
		// this changed: Updated the internal widget name.
		return 'ryancv-skills-two-dynamic';
	}

	public function get_title()
	{
		// this changed: Updated the title displayed in the Elementor editor.
		return esc_html__('Skills Two (Dynamic)', 'ryancv-plugin');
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
		// this changed: Added the original widget's wrapper class so the theme's default CSS (and dark mode logic) still applies to this new custom widget.
		return parent::get_html_wrapper_class() . ' elementor-widget-ryancv-skills-two';
	}

	// this changed: Added helper method to retrieve post types for the dynamic loop.
	private function get_post_types()
	{
		$post_types = get_post_types(['public' => true], 'objects');
		$options = [];
		foreach ($post_types as $post_type) {
			$options[$post_type->name] = $post_type->label;
		}
		return $options;
	}

	// this changed: Added helper method to retrieve taxonomies for the dynamic loop.
	private function get_taxonomies()
	{
		$taxonomies = get_taxonomies(['public' => true], 'objects');
		$options = [];
		foreach ($taxonomies as $taxonomy) {
			$options[$taxonomy->name] = $taxonomy->label;
		}
		return $options;
	}

	// this changed: Added helper method to retrieve taxonomy terms for filtering.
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

	// this changed: Added helper method to robustly fetch mapped ACF fields or post meta for the loop.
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

		$this->start_controls_section(
			'content_tab',
			[
				'label' => esc_html__('Content', 'ryancv-plugin'),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		// this changed: Added 'use_posts' switcher and related loop controls for grid functionality.
		$this->add_control(
			'use_posts',
			[
				'label' => esc_html__('Use Posts (Loop Grid)', 'ryancv-plugin'),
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

		// this changed: Added pagination control to limit initial view and trigger the load more logic.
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

		// this changed: Mapped fields for ACF pulling during the loop.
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

		$this->add_control(
			'image',
			[
				'label' => esc_html__('Icon', 'ryancv-plugin'),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => \Elementor\Utils::get_placeholder_image_src(),
				],
				'dynamic' => [
					'active' => true,
					'categories' => [
						\Elementor\Modules\DynamicTags\Module::MEDIA_CATEGORY,
						\Elementor\Modules\DynamicTags\Module::IMAGE_CATEGORY
					]
				],
				'condition' => [
					'use_posts!' => 'yes'
				]
			]
		);

		$this->add_control(
			'label',
			[
				'label'       => esc_html__('Label', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => esc_html__('Enter label', 'ryancv-plugin'),
				'default' => esc_html__('Enter label', 'ryancv-plugin'),
				'dynamic' => [
					'active' => true,
					'categories' => [
						\Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY
					]
				],
				'condition' => [
					'use_posts!' => 'yes'
				]
			]
		);

		$this->add_control(
			'progress',
			[
				'label'       => esc_html__('Progress (in %)', 'ryancv-plugin'),
				'type'        => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 100,
				'step' => 1,
				'default' => 99,
				'dynamic' => [
					'active' => true,
					'categories' => [
						\Elementor\Modules\DynamicTags\Module::NUMBER_CATEGORY,
						\Elementor\Modules\DynamicTags\Module::POST_META_CATEGORY
					]
				],
				'condition' => [
					'use_posts!' => 'yes'
				]
			]
		);

		// this changed: Brought over the custom 'link' control from your old widget version to allow dynamic URL routing for the entire skill box.
		$this->add_control(
			'link',
			[
				'label' => esc_html__('URL', 'ryancv-plugin'),
				'type' => Controls_Manager::URL,
				'dynamic' => [
					'active' => true,
				],
				'show_external' => true,
				'condition' => [
					'use_posts!' => 'yes'
				]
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
				'label'     => esc_html__('BG Color', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .styled-gradient.styled-gradient-border .box-item' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_bg_color_d',
			[
				'label'     => esc_html__('BG Color (Dark)', 'ryancv-plugin'),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .styled-gradient.styled-gradient-border .box-item' => 'background: {{VALUE}};',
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
					'{{WRAPPER}} .ar-skill-label' => 'color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_label_color_d',
			[
				'label' => esc_html__('Label Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .ar-skill-label' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_label_typography',
				'label' => esc_html__('Label Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-skill-label',
			]
		);

		$this->add_control(
			'items_pline_color',
			[
				'label' => esc_html__('Progress Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-skill-progress' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_pline_color_d',
			[
				'label' => esc_html__('Progress Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .ar-skill-progress' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_pline2_color',
			[
				'label' => esc_html__('Progress Active Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-skill-progress .progres' => 'background: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_pline2_color_d',
			[
				'label' => esc_html__('Progress Active Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .ar-skill-progress .progres' => 'background: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_value_color',
			[
				'label' => esc_html__('Value Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-skill-value' => 'color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_value_color_d',
			[
				'label' => esc_html__('Value Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .ar-skill-value' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'items_value_typography',
				'label' => esc_html__('Value Typography:', 'ryancv-plugin'),
				'selector' => '{{WRAPPER}} .ar-skill-value',
			]
		);

		$this->add_control(
			'items_value_b_color',
			[
				'label' => esc_html__('Value Border Color', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'{{WRAPPER}} .ar-skill-value' => 'border-color: {{VALUE}};',
				],
			]
		);

		// this changed: Updated .theme-style-dark to body.body-style-dark to fix color swapping globally.
		$this->add_control(
			'items_value_b_color_d',
			[
				'label' => esc_html__('Value Border Color (Dark)', 'ryancv-plugin'),
				'type' => Controls_Manager::COLOR,
				'default'   => '',
				'selectors' => [
					'body.body-style-dark {{WRAPPER}} .ar-skill-value' => 'border-color: {{VALUE}};',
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

		$this->add_inline_editing_attributes('label', 'basic');

		// this changed: Added WP_Query loop to handle posts routing if the 'Use Posts' switcher is active.
		if ($settings['use_posts'] === 'yes') {
			$args = [
				'post_type' => $settings['post_type'],
				'posts_per_page' => -1, // Query all items so JS can handle the Load More reveal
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
			$limit = !empty($settings['posts_per_page']) ? (int)$settings['posts_per_page'] : 4;
			$has_more = $query->post_count > $limit;

			if ($query->have_posts()) :
				echo '<div class="ryancv-skills-two-loop-container" data-limit="' . esc_attr($limit) . '">';
				echo '<div class="ryancv-skills-two-grid" style="display: flex; flex-wrap: wrap; gap: 20px;">';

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
?>
					<!-- this changed: Wrapped each item with a common class to target via JS -->
					<div class="ryancv-skill-item-wrap" style="flex: 1 1 calc(50% - 20px); min-width: 250px;">
						<div class="styled-gradient styled-gradient-border">
							<div class="ar-skill-item box-item align-left">
								<?php if (! empty($link_url)) : ?>
									<a href="<?php echo esc_url($link_url); ?>" <?php if ($link_target === 'yes' || $link_target == true || $link_target == '1') echo ' target="_blank"'; ?>>
									<?php endif; ?>

									<?php if (get_the_title() || $image) : ?>
										<div class="ar-skill-top">
											<?php if ($image) : ?>
												<div class="ar-skill-img">
													<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" />
												</div>
											<?php endif; ?>
											<?php if (get_the_title()) : ?>
												<div class="ar-skill-label">
													<span><?php the_title(); ?></span>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									<div class="ar-skill-progress">
										<span class="progres" <?php if ($progress) : ?> style="width: <?php echo esc_attr($progress); ?>%;" <?php endif; ?>></span>
									</div>
									<?php if ($progress) : ?><span class="ar-skill-value"><?php echo esc_attr($progress); ?>%</span><?php endif; ?>

									<?php if (! empty($link_url)) : ?>
									</a>
								<?php endif; ?>
							</div>
						</div>
					</div>
				<?php
				endwhile;

				echo '</div>'; // End grid

				// this changed: Swapped the icon-based button for the theme's native .lnk/.button/.arrow markup,
				// wrapped in the same .bts.bts-center container the theme's own Load More button uses, so it
				// automatically inherits the theme's built-in hover transition (text + arrow turn accent color,
				// arrow slides 4px right) with zero extra CSS needed.
				if ($has_more) : ?>
					<div class="bts bts-center ryancv-load-more-wrap">
						<a href="#" class="lnk button load-more ryancv-load-more-btn">
							<span class="text"><?php echo esc_html($settings['load_more_text']); ?></span>
							<span class="arrow"></span>
						</a>
					</div>
				<?php endif;

				echo '</div>'; // End container
				wp_reset_postdata();

				// this changed: Reveal now uses the theme's own animate.css classes (fadeInUpTwo) instead of a flat
				// jQuery fadeIn, so newly revealed items get the same "open" motion (rise + scale-in) used
				// elsewhere in the theme. The button wrap also fadeOut(500)s when exhausted, matching the
				// blog Load More button's own end-of-list behavior exactly.
				if ($has_more) : ?>
					<script>
						jQuery(document).ready(function($) {
							$('.ryancv-skills-two-loop-container').each(function() {
								var $container = $(this);
								var limit = parseInt($container.attr('data-limit'), 10);
								var $items = $container.find('.ryancv-skill-item-wrap');
								var $btnWrap = $container.find('.ryancv-load-more-wrap');

								if ($items.length > limit) {
									$items.slice(limit).hide();
								} else {
									$btnWrap.hide();
								}

								$container.find('.ryancv-load-more-btn').on('click', function(e) {
									e.preventDefault();
									var $hidden = $container.find('.ryancv-skill-item-wrap:hidden');
									var $toShow = $hidden.slice(0, limit);

									// remove any leftover animation classes from a previous reveal, then
									// force reflow so the animation restarts cleanly on re-trigger
									$toShow.removeClass('animated fadeInUpTwo').show();
									void $toShow[0].offsetWidth;
									$toShow.addClass('animated fadeInUpTwo');

									if ($container.find('.ryancv-skill-item-wrap:hidden').length === 0) {
										$btnWrap.fadeOut(500);
									}
								});
							});
						});
					</script>
			<?php endif;
			endif;
		} else {
			// this changed: Standard static block rendering remains unchanged.
			?>
			<!-- skill item -->
			<div class="styled-gradient styled-gradient-border">
				<div class="ar-skill-item box-item align-left">
					<?php
					// this changed: Restored your custom image rendering logic to ensure it falls back to URL output properly if dynamic tags are used.
					$image = '';
					if (! empty($settings['image'])) {
						if (! empty($settings['image']['id'])) {
							$image = wp_get_attachment_image_url($settings['image']['id'], 'ryancv_92x92');
						} elseif (! empty($settings['image']['url'])) {
							$image = $settings['image']['url'];
						}
					}
					?>
					<?php
					// this changed: Added the opening anchor tag wrapper around the skill item content if a link is provided.
					if (! empty($settings['link'])) : if (! empty($settings['link']['url'])) : ?>
							<a <?php if ($settings['link']['is_external']) : ?> target="_blank" <?php endif; ?><?php if ($settings['link']['nofollow']) : ?> rel="nofollow" <?php endif; ?> href="<?php echo esc_url($settings['link']['url']); ?>">
								<?php endif; ?><?php endif; ?>

								<?php if ($settings['label'] || $image) : ?>
									<div class="ar-skill-top">
										<?php if ($image) : ?>
											<div class="ar-skill-img">
												<img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($settings['label']); ?>" />
											</div>
										<?php endif; ?>
										<?php if ($settings['label']) : ?>
											<div class="ar-skill-label">
												<span <?php echo $this->get_render_attribute_string('label'); ?>><?php echo wp_kses_post($settings['label']); ?></span>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<div class="ar-skill-progress">
									<span class="progres" <?php if ($settings['progress']) : ?> style="width: <?php echo esc_attr($settings['progress']); ?>%;" <?php endif; ?>></span>
								</div>
								<?php if ($settings['progress']) : ?><span class="ar-skill-value"><?php echo esc_attr($settings['progress']); ?>%</span><?php endif; ?>

								<?php
								// this changed: Added the closing anchor tag for the dynamic link wrapper.
								if (! empty($settings['link'])) : if (! empty($settings['link']['url'])) : ?>
							</a>
							<?php endif; ?><?php endif; ?>
				</div>
			</div>
<?php
		}
	}
}

// this changed: Updated the registration instance to use the newly named class.
Plugin::instance()->widgets_manager->register(new RyanCV_Skills_Two_Dynamic_Widget());
