
<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_About_Widget extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'dental_plus_about';
    }

    public function get_title(): string {
        return esc_html__( 'معرفی کلینیک', 'dental-plus' );
    }

    public function get_icon(): string {
        return 'eicon-info-box';
    }

    public function get_categories(): array {
        return [ 'sp_dental_plus' ];
    }

    public function get_keywords(): array {
        return [ 'دنتال پلاس', 'درباره کلینیک', 'معرفی', 'about' ];
    }

    /**
     * Register style.
     */
    public function get_style_depends(): array
    {
        return array("sp-demo-01-style" );

    }

    /**
     * Register script.
     */
    public function get_script_depends(): array{
        return array( 'sp-demo-01-script' );
    }


    protected function register_controls(): void {

        $this->start_controls_section(
                'section_content',
                [
                        'label' => esc_html__( 'محتوای معرفی کلینیک', 'dental-plus' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
                'image',
                [
                        'label'   => esc_html__( 'تصویر کلینیک', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                                'url' => plugins_url( '../images/about.webp', __FILE__ ),
                        ],
                ]
        );

        $this->add_control(
                'image_alt',
                [
                        'label'   => esc_html__( 'متن جایگزین تصویر', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'فضای داخلی آرامش‌بخش کلینیک دنتال پلاس',
                ]
        );

        $this->add_control(
                'badge_text',
                [
                        'label'   => esc_html__( 'متن نشان روی تصویر', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'محیطی آرام و استاندارد',
                ]
        );

        $this->add_control(
                'badge_icon',
                [
                        'label'   => esc_html__( 'آیکون نشان تصویر', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                                'value'   => 'eicon-star',
                                'library' => 'eicons',
                        ],
                ]
        );

        $this->add_control(
                'eyebrow',
                [
                        'label'   => esc_html__( 'متن بالای عنوان', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'درباره کلینیک',
                ]
        );

        $this->add_control(
                'title',
                [
                        'label'   => esc_html__( 'عنوان اصلی', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'تجربه‌ای متفاوت از مراقبت دندانپزشکی',
                ]
        );

        $this->add_control(
                'description_1',
                [
                        'label'   => esc_html__( 'پاراگراف اول', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'    => 4,
                        'default' => 'ما در دنتال پلاس معتقدیم مراقبت از دندان‌ها فراتر از یک درمان ساده است. توجه به نیازهای فردی، مشاوره دقیق، محیطی آرام و استفاده از روش‌های به‌روز، بخش مهمی از تجربه‌ای است که برای مراجعان خود فراهم می‌کنیم.',
                ]
        );

        $this->add_control(
                'description_2',
                [
                        'label'   => esc_html__( 'پاراگراف دوم', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'    => 3,
                        'default' => 'هدف ما همراهی با شما در مسیر حفظ سلامت دهان و دندان و دستیابی به لبخندی زیبا و طبیعی است.',
                ]
        );

        $this->add_control(
                'point_1_title',
                [
                        'label'   => esc_html__( 'عنوان مزیت اول', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'مشاوره دقیق',
                ]
        );

        $this->add_control(
                'point_1_description',
                [
                        'label'   => esc_html__( 'توضیح مزیت اول', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'    => 2,
                        'default' => 'پیش از هر درمان، شرایط شما بررسی و توضیح داده می‌شود.',
                ]
        );

        $this->add_control(
                'point_1_icon',
                [
                        'label'   => esc_html__( 'آیکون مزیت اول', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                                'value'   => 'eicon-commenting',
                                'library' => 'eicons',
                        ],
                ]
        );

        $this->add_control(
                'point_2_title',
                [
                        'label'   => esc_html__( 'عنوان مزیت دوم', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'روش‌های به‌روز',
                ]
        );

        $this->add_control(
                'point_2_description',
                [
                        'label'   => esc_html__( 'توضیح مزیت دوم', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'    => 2,
                        'default' => 'استفاده از تجهیزات مدرن و رویکردهای روز دندانپزشکی.',
                ]
        );

        $this->add_control(
                'point_2_icon',
                [
                        'label'   => esc_html__( 'آیکون مزیت دوم', 'dental-plus' ),
                        'type'    => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                                'value'   => 'eicon-check',
                                'library' => 'eicons',
                        ],
                ]
        );

        $this->end_controls_section();

        /*
         * تنظیمات تصویر
         */
        $this->start_controls_section(
                'section_image_style',
                [
                        'label' => esc_html__( 'استایل تصویر', 'dental-plus' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_responsive_control(
                'image_width',
                [
                        'label'      => esc_html__( 'عرض تصویر', 'dental-plus' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ '%', 'px' ],
                        'range'      => [
                                '%' => [
                                        'min' => 20,
                                        'max' => 100,
                                ],
                                'px' => [
                                        'min' => 100,
                                        'max' => 1000,
                                ],
                        ],
                        'selectors'  => [
                                '{{WRAPPER}} .iv-trust-media img' => 'width: {{SIZE}}{{UNIT}};',
                        ],
                ]
        );

        $this->add_control(
                'image_border_radius',
                [
                        'label'      => esc_html__( 'گردی گوشه‌های تصویر', 'dental-plus' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => [ 'px', '%' ],
                        'selectors'  => [
                                '{{WRAPPER}} .iv-trust-media img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ],
                ]
        );

        $this->add_control(
                'badge_background',
                [
                        'label'     => esc_html__( 'رنگ پس‌زمینه نشان', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-badge' => 'background-color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'badge_color',
                [
                        'label'     => esc_html__( 'رنگ متن و آیکون نشان', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-badge' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->end_controls_section();

        /*
         * استایل متن
         */
        $this->start_controls_section(
                'section_text_style',
                [
                        'label' => esc_html__( 'استایل متن‌ها', 'dental-plus' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'title_typography',
                        'label'    => esc_html__( 'تایپوگرافی عنوان', 'dental-plus' ),
                        'selector' => '{{WRAPPER}} .iv-trust-text .iv-section-title',
                ]
        );

        $this->add_control(
                'title_color',
                [
                        'label'     => esc_html__( 'رنگ عنوان', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-text .iv-section-title' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'description_typography',
                        'label'    => esc_html__( 'تایپوگرافی توضیحات', 'dental-plus' ),
                        'selector' => '{{WRAPPER}} .iv-trust-text > p',
                ]
        );

        $this->add_control(
                'description_color',
                [
                        'label'     => esc_html__( 'رنگ توضیحات', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-text > p' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'eyebrow_color',
                [
                        'label'     => esc_html__( 'رنگ متن بالای عنوان', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-text .iv-eyebrow' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->end_controls_section();

        /*
         * استایل مزیت‌ها
         */
        $this->start_controls_section(
                'section_points_style',
                [
                        'label' => esc_html__( 'استایل مزیت‌ها', 'dental-plus' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'point_title_typography',
                        'label'    => esc_html__( 'تایپوگرافی عنوان مزیت‌ها', 'dental-plus' ),
                        'selector' => '{{WRAPPER}} .iv-trust-point b',
                ]
        );

        $this->add_control(
                'point_title_color',
                [
                        'label'     => esc_html__( 'رنگ عنوان مزیت‌ها', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-point b' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'point_description_typography',
                        'label'    => esc_html__( 'تایپوگرافی توضیح مزیت‌ها', 'dental-plus' ),
                        'selector' => '{{WRAPPER}} .iv-trust-point span',
                ]
        );

        $this->add_control(
                'point_description_color',
                [
                        'label'     => esc_html__( 'رنگ توضیح مزیت‌ها', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-point span' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'point_icon_color',
                [
                        'label'     => esc_html__( 'رنگ آیکون مزیت‌ها', 'dental-plus' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-trust-point .elementor-icon' => 'color: {{VALUE}};',
                                '{{WRAPPER}} .iv-trust-point .elementor-icon svg' => 'fill: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'point_icon_size',
                [
                        'label'      => esc_html__( 'اندازه آیکون مزیت‌ها', 'dental-plus' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px' ],
                        'range'      => [
                                'px' => [
                                        'min' => 10,
                                        'max' => 80,
                                ],
                        ],
                        'selectors'  => [
                                '{{WRAPPER}} .iv-trust-point .elementor-icon' => 'font-size: {{SIZE}}{{UNIT}};',
                                '{{WRAPPER}} .iv-trust-point .elementor-icon svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                        ],
                ]
        );

        $this->end_controls_section();

    }

    /**
     * رندر آیکون با استفاده از کتابخانه Elementor
     */
    private function render_icon( array $icon ): void {
        if ( ! empty( $icon['value'] ) ) {
            \Elementor\Icons_Manager::render_icon(
                    $icon,
                    [
                            'aria-hidden' => 'true',
                    ]
            );
        }
    }

    protected function render(): void {

        $settings = $this->get_settings_for_display();

        $image_url = ! empty( $settings['image']['url'] )
                ? $settings['image']['url']
                : plugins_url( '../images/about.webp', __FILE__ );

        $image_alt = ! empty( $settings['image_alt'] )
                ? $settings['image_alt']
                : '';

        ?>

        <section class="iv-section iv-pastel" id="iv-about" aria-labelledby="iv-about-h">
            <div class="iv-container">

                <div class="iv-trust-grid">

                    <div class="iv-trust-media iv-reveal">

                        <?php if ( $image_url ) : ?>
                            <img
                                    src="<?php echo esc_url( $image_url ); ?>"
                                    alt="<?php echo esc_attr( $image_alt ); ?>"
                                    loading="lazy"
                                    decoding="async"
                                    width="880"
                                    height="1100"
                            />
                        <?php endif; ?>

                        <?php if ( ! empty( $settings['badge_text'] ) ) : ?>
                            <span class="iv-trust-badge">
								<?php
                                if ( ! empty( $settings['badge_icon']['value'] ) ) {
                                    $this->render_icon( $settings['badge_icon'] );
                                }
                                ?>
                                <?php echo esc_html( $settings['badge_text'] ); ?>
							</span>
                        <?php endif; ?>

                    </div>

                    <div class="iv-trust-text">

                        <div class="iv-section-head iv-reveal">

                            <?php if ( ! empty( $settings['eyebrow'] ) ) : ?>
                                <span class="iv-eyebrow">
									<span class="iv-dot"></span>
									<span><?php echo esc_html( $settings['eyebrow'] ); ?></span>
								</span>
                            <?php endif; ?>

                            <?php if ( ! empty( $settings['title'] ) ) : ?>
                                <h2 class="iv-section-title" id="iv-about-h">
                                    <?php echo esc_html( $settings['title'] ); ?>
                                </h2>
                            <?php endif; ?>

                        </div>

                        <?php if ( ! empty( $settings['description_1'] ) ) : ?>
                            <p class="iv-reveal">
                                <?php echo esc_html( $settings['description_1'] ); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ( ! empty( $settings['description_2'] ) ) : ?>
                            <p class="iv-reveal">
                                <?php echo esc_html( $settings['description_2'] ); ?>
                            </p>
                        <?php endif; ?>

                        <div class="iv-trust-points">

                            <?php if ( ! empty( $settings['point_1_title'] ) || ! empty( $settings['point_1_description'] ) ) : ?>
                                <div class="iv-trust-point iv-reveal">

                                    <?php if ( ! empty( $settings['point_1_icon']['value'] ) ) : ?>
                                        <span class="elementor-icon">
											<?php $this->render_icon( $settings['point_1_icon'] ); ?>
										</span>
                                    <?php endif; ?>

                                    <div>
                                        <?php if ( ! empty( $settings['point_1_title'] ) ) : ?>
                                            <b><?php echo esc_html( $settings['point_1_title'] ); ?></b>
                                        <?php endif; ?>

                                        <?php if ( ! empty( $settings['point_1_description'] ) ) : ?>
                                            <span><?php echo esc_html( $settings['point_1_description'] ); ?></span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            <?php endif; ?>

                            <?php if ( ! empty( $settings['point_2_title'] ) || ! empty( $settings['point_2_description'] ) ) : ?>
                                <div class="iv-trust-point iv-reveal">

                                    <?php if ( ! empty( $settings['point_2_icon']['value'] ) ) : ?>
                                        <span class="elementor-icon">
											<?php $this->render_icon( $settings['point_2_icon'] ); ?>
										</span>
                                    <?php endif; ?>

                                    <div>
                                        <?php if ( ! empty( $settings['point_2_title'] ) ) : ?>
                                            <b><?php echo esc_html( $settings['point_2_title'] ); ?></b>
                                        <?php endif; ?>

                                        <?php if ( ! empty( $settings['point_2_description'] ) ) : ?>
                                            <span><?php echo esc_html( $settings['point_2_description'] ); ?></span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>
        </section>

        <?php
    }
}
