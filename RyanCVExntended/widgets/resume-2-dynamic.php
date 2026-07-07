<?php
namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * RyanCV Resume Two (Dynamic) Widget.
 *
 * @since 1.0
 */
class RyanCV_Resume_Two_Dynamic_Widget extends Widget_Base {

	public function get_name() {
		return 'ryancv-resume-two-dynamic';
	}

	public function get_title() {
		return esc_html__( 'Resume Two (Dynamic)', 'ryancv-plugin' );
	}

	public function get_icon() {
		return 'eicon-parallax';
	}

	public function get_categories() {
		return [ 'ryancv-category' ];
	}

    private function get_field_name_from_dynamic_tag($setting_key) {
        $settings = $this->get_settings_for_display();
        
        if (isset($settings['__dynamic__'][$setting_key])) {
            $dynamic_tag = $settings['__dynamic__'][$setting_key];
            preg_match('/settings="(.*?)"/', $dynamic_tag, $matches);
            $decoded_settings = urldecode($matches[1]);
            $settings_array = json_decode($decoded_settings, true);
            $field_parts = explode(':', $settings_array['key']);
            return end($field_parts);
        }
        return false;
    }
    private function get_field_value($setting_key) {
        $field_name = $this->get_field_name_from_dynamic_tag($setting_key);
        return $field_name ? get_field($field_name) : get_field($settings[$setting_key]);
    }
	protected function register_controls() {
		$this->start_controls_section(
			'content_tab',
			[
				'label' => esc_html__( 'Content', 'ryancv-plugin' ),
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
				'options' => $this->get_post_types(),
				'default' => 'post',
				'condition' => [
					'use_posts' => 'yes',
				],
			]
		);

		$this->add_control(
			'dynamic_fields_info',
			[
				'type' => Controls_Manager::RAW_HTML,
				'raw' => esc_html__('Please enter the exact meta field names used in your post metadata. These fields will dynamically retrieve values based on the names entered.', 'ryancv-plugin'),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
				'condition' => [
					'use_posts' => 'yes',
				],
			]
		);

		$this->add_control(
			'dynamic_date',
			[
				'label' => esc_html__('Date Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'condition' => [
					'use_posts' => 'yes',
				],
                'dynamic' => [
                    'active' => true,
                    'categories' => ['text', 'acf_field']
                ],
			]
		);

		$this->add_control(
			'dynamic_role',
			[
				'label' => esc_html__('Role Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'condition' => [
					'use_posts' => 'yes',
				],
                'dynamic' => [
                    'active' => true,
                    'categories' => ['text', 'acf_field']
                ],
			]
		);
        
        $this->add_control(
            'dynamic_role_link_field',
            [
                'label' => esc_html__('Button Link Field', 'ryancv-plugin'),
                'type' => Controls_Manager::TEXT,
                'default' => 'button_link',
                'description' => esc_html__('Custom field name for button link URL', 'ryancv-plugin'),
                'dynamic' => [
                    'active' => true,
                    'categories' => ['url', 'text', 'acf_field']
                ],
            ]
        );

		$this->add_control(
			'dynamic_text',
			[
				'label' => esc_html__('Text Field', 'ryancv-plugin'),
				'type' => Controls_Manager::TEXT,
				'condition' => [
					'use_posts' => 'yes',
				],
                'dynamic' => [
                    'active' => true,
                    'categories' => ['text', 'acf_field']
                ],
			]
		);

		$this->add_control(
			'items',
			[
				'label' => esc_html__( 'Items', 'ryancv-plugin' ),
				'type' => Controls_Manager::REPEATER,
				'prevent_empty' => false,
				'fields' => $this->get_repeater_controls(),
				'title_field' => '{{{ name }}}',
				'condition' => [
					'use_posts' => '',
				],
			]
		);

		$this->add_control(
			'align',
			[
				'label'       => esc_html__( 'Alignment', 'ryancv-plugin' ),
				'type'        => Controls_Manager::SELECT,
				'default' => 'center',
				'options' => [
					'center'  => __( 'Center', 'ryancv-plugin' ),
					'left' => __( 'Left', 'ryancv-plugin' ),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'settings_tab',
			[
				'label' => esc_html__( 'Settings', 'ryancv-plugin' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'is_autoplay',
			[
				'label' => esc_html__( 'Autoplay', 'ryancv-plugin' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'ryancv-plugin' ),
				'label_off' => esc_html__( 'No', 'ryancv-plugin' ),
				'return_value' => 1,
				'default' => 0,
			]
		);

		$this->add_control(
			'is_autoplaytime',
			[
				'label' => esc_html__( 'Autoplay Time', 'ryancv-plugin' ),
				'type' => Controls_Manager::NUMBER,
				'min' => 0,
				'max' => 50000,
				'step' => 100,
				'default' => 5000,
			]
		);

		$this->add_control(
			'is_dots',
			[
				'label' => esc_html__( 'Dots', 'ryancv-plugin' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'ryancv-plugin' ),
				'label_off' => esc_html__( 'No', 'ryancv-plugin' ),
				'return_value' => 1,
				'default' => 1,
			]
		);

		$this->add_control(
			'is_loop',
			[
				'label' => esc_html__( 'Loop', 'ryancv-plugin' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'ryancv-plugin' ),
				'label_off' => esc_html__( 'No', 'ryancv-plugin' ),
				'return_value' => 1,
				'default' => 0,
			]
		);

		$this->add_control(
			'is_count',
			[
				'label'       => esc_html__( 'Slides per view', 'ryancv-plugin' ),
				'type'        => Controls_Manager::SELECT,
				'default' => '2',
				'options' => [
					'1'  => __( '1', 'ryancv-plugin' ),
					'2' => __( '2', 'ryancv-plugin' ),
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'items_styling',
			[
				'label'     => esc_html__( 'Items', 'ryancv-plugin' ),
				'tab'       => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'items_text_color',
			[
				'label'     => esc_html__( 'Text Color', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .ar-resume-item .text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_text_color_d',
			[
				'label'     => esc_html__( 'Text Color (Dark)', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-resume-item .text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_text_typography',
				'label'     => esc_html__( 'Text Typography', 'ryancv-plugin' ),
				'selector' => '{{WRAPPER}} .ar-resume-item .text',
			]
		);

		$this->add_control(
			'items_date_color',
			[
				'label'     => esc_html__( 'Date Color', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .ar-resume-item .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_date_color_d',
			[
				'label'     => esc_html__( 'Date Color (Dark)', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-resume-item .date' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_date_typography',
				'label'     => esc_html__( 'Date Typography', 'ryancv-plugin' ),
				'selector' => '{{WRAPPER}} .ar-resume-item .date',
			]
		);

		$this->add_control(
			'items_name_color',
			[
				'label'     => esc_html__( 'Name Color', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .ar-resume-item .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_name_color_d',
			[
				'label'     => esc_html__( 'Name Color (Dark)', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-resume-item .name' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_name_typography',
				'label'     => esc_html__( 'Name Typography', 'ryancv-plugin' ),
				'selector' => '{{WRAPPER}} .ar-resume-item .name',
			]
		);

		$this->add_control(
			'items_role_color',
			[
				'label'     => esc_html__( 'Role Color', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'{{WRAPPER}} .ar-resume-item .company' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'items_role_color_d',
			[
				'label'     => esc_html__( 'Role Color (Dark)', 'ryancv-plugin' ),
				'type'      => Controls_Manager::COLOR,
				'default'	=> '',
				'selectors' => [
					'.theme-style-dark {{WRAPPER}} .ar-resume-item .company' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'items_role_typography',
				'label'     => esc_html__( 'Role Typography', 'ryancv-plugin' ),
				'selector' => '{{WRAPPER}} .ar-resume-item .company',
			]
		);

		$this->end_controls_section();
	}
    
    protected function get_custom_meta_keys($post_type) {
        global $wpdb;
    
        // Query for existing metadata keys associated with this post type
        $meta_keys = $wpdb->get_col( $wpdb->prepare(
            "SELECT DISTINCT meta_key 
             FROM $wpdb->postmeta 
             LEFT JOIN $wpdb->posts ON $wpdb->posts.ID = $wpdb->postmeta.post_id 
             WHERE post_type = %s", 
             $post_type
        ));
    
        return $meta_keys;
    }

	protected function get_repeater_controls() {
		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'date', [
				'label'       => esc_html__('Date', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'placeholder' => esc_html__('Enter date', 'ryancv-plugin'),
				'default'     => esc_html__('Enter date', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'name', [
				'label'       => esc_html__('Name', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'placeholder' => esc_html__('Enter name', 'ryancv-plugin'),
				'default'     => esc_html__('Enter name', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'role', [
				'label'       => esc_html__('Role', 'ryancv-plugin'),
				'type'        => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'placeholder' => esc_html__('Enter role', 'ryancv-plugin'),
				'default'     => esc_html__('Enter role', 'ryancv-plugin'),
			]
		);

		$repeater->add_control(
			'text', [
				'label'       => esc_html__('Text', 'ryancv-plugin'),
				'type'        => Controls_Manager::WYSIWYG,
				'placeholder' => esc_html__('Enter text', 'ryancv-plugin'),
				'default'     => esc_html__('Enter text', 'ryancv-plugin'),
			]
		);

		return $repeater->get_controls();
	}

	protected function get_post_types() {
		$args = [
			'public' => true,
		];
		$output = 'names';
		$operator = 'and';
		$post_types = get_post_types($args, $output, $operator);

		return $post_types;
	}

	protected function render() {
		$settings = $this->get_settings_for_display();

		if ('yes' === $settings['use_posts']) {
			// Query posts and display using dynamic field connections
			$args = [
				'post_type' => $settings['post_type'],
				'posts_per_page' => -1, // Adjust as needed
			];

			$query = new \WP_Query($args);

			if ($query->have_posts()) : ?>
				<div class="ar-resume-carousel<?php if ($settings['is_dots'] == 0) : ?> ar-hide-dots<?php endif; ?>">
					<div class="swiper-container" data-swiper-autoplay="<?php echo esc_attr($settings['is_autoplay']); ?>" data-swiper-delay="<?php echo esc_attr($settings['is_autoplaytime']); ?>" data-swiper-loop="<?php echo esc_attr($settings['is_loop']); ?>" data-swiper-count="<?php echo esc_attr($settings['is_count']); ?>">
						<div class="swiper-wrapper">
							<?php while ($query->have_posts()) : $query->the_post(); ?>
								<div class="swiper-slide">
									<div class="ar-resume-item<?php if ($settings['align'] == 'left') : ?> align-left<?php endif; ?>">
                                    
                                        <div class="date">
                                            <?php 
                                            $date = $this->get_field_value('dynamic_date');
                                            if ($date) {
                                                echo esc_html($date);
                                            }
                                            ?>
                                        </div>
                                        
                                        <div class="name">
                                            <?php echo esc_html(get_the_title()); ?>
                                        </div>
                                        
                                        <div class="company">
                                            <?php 
                                            $role = $this->get_field_value('dynamic_role');
                                            $role_link = $this->get_field_value('dynamic_role_link_field');
                                            
                                            if ($role) {
                                                if ($role_link) {
                                                    echo '<a href="' . esc_url($role_link) . '" target="_blank">' . 
                                                         esc_html($role) . 
                                                         '</a>';
                                                } else {
                                                    echo esc_html($role);
                                                }
                                            }
                                            ?>
                                        </div>

                                        <div class="text">
                                            <?php 
                                            $text = $this->get_field_value('dynamic_text');
                                            if ($text) {
                                                echo wp_kses_post($text);
                                            }
                                            ?>
                                        </div>

									</div>
								</div>
							<?php endwhile; wp_reset_postdata(); ?>
						</div>
						<div class="swiper-pagination"></div>
					</div>
				</div>
			<?php endif;
		} else {
			// Display default static items
			if ($settings['items']) : ?>
				<div class="ar-resume-carousel<?php if ($settings['is_dots'] == 0) : ?> ar-hide-dots<?php endif; ?>">
					<div class="swiper-container" data-swiper-autoplay="<?php echo esc_attr($settings['is_autoplay']); ?>" data-swiper-delay="<?php echo esc_attr($settings['is_autoplaytime']); ?>" data-swiper-loop="<?php echo esc_attr($settings['is_loop']); ?>" data-swiper-count="<?php echo esc_attr($settings['is_count']); ?>">
						<div class="swiper-wrapper">
							<?php foreach ($settings['items'] as $index => $item) :
								$item_date = $this->get_repeater_setting_key('date', 'items', $index);
								$this->add_inline_editing_attributes($item_date, 'none');

								$item_name = $this->get_repeater_setting_key('name', 'items', $index);
								$this->add_inline_editing_attributes($item_name, 'none');

								$item_role = $this->get_repeater_setting_key('role', 'items', $index);
								$this->add_inline_editing_attributes($item_role, 'none');

								$item_text = $this->get_repeater_setting_key('text', 'items', $index);
								$this->add_inline_editing_attributes($item_text, 'basic');
							?>
								<div class="swiper-slide">
									<div class="ar-resume-item<?php if ($settings['align'] == 'left') : ?> align-left<?php endif; ?>">
										<?php if ($item['date']) : ?>
											<div class="date">
												<span <?php echo $this->get_render_attribute_string($item_date); ?>>
													<?php echo wp_kses_post($item['date']); ?>
												</span>
											</div>
										<?php endif; ?>
										<?php if ($item['name']) : ?>
											<div class="name">
												<span <?php echo $this->get_render_attribute_string($item_name); ?>>
													<?php echo wp_kses_post($item['name']); ?>
												</span>
											</div>
										<?php endif; ?>
										<?php if ($item['role']) : ?>
											<div class="company">
												<span <?php echo $this->get_render_attribute_string($item_role); ?>>
													<?php echo wp_kses_post($item['role']); ?>
												</span>
											</div>
										<?php endif; ?>
										<?php if ($item['text']) : ?>
											<div class="text">
												<div <?php echo $this->get_render_attribute_string($item_text); ?>>
													<?php echo wp_kses_post($item['text']); ?>
												</div>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<div class="swiper-pagination"></div>
					</div>
				</div>
			<?php endif;
		}
	}
}

Plugin::instance()->widgets_manager->register(new RyanCV_Resume_Two_Dynamic_Widget());
