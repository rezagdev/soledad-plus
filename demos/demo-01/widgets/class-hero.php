
<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'dental_plus_hero';
    }

    public function get_title(): string {
        return 'هیرو دنتال پلاس';
    }

    public function get_icon(): string {
        return 'eicon-banner';
    }

    public function get_categories(): array {
        return [ 'sp_dental_plus' ];
    }

    public function get_keywords(): array {
        return [ 'hero', 'banner', 'دنتال پلاس', 'هیرو', 'بنر' ];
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

        /* -------------------------------------------------
         * محتوا
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_hero_content',
                [
                        'label' => 'محتوای هیرو',
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
                'hero_image',
                [
                        'label'   => 'تصویر پس‌زمینه',
                        'type'    => \Elementor\Controls_Manager::MEDIA,
                        'default' => [
                                'url' => 'images/hero.webp',
                        ],
                ]
        );

        $this->add_control(
                'hero_image_alt',
                [
                        'label'   => 'متن جایگزین تصویر',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'فضای روشن و مدرن کلینیک دنتال پلاس با نور طبیعی',
                ]
        );

        $this->add_control(
                'eyebrow_text',
                [
                        'label'   => 'متن بالای عنوان',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'DENTAL PLUS | دنتال پلاس',
                ]
        );

        $this->add_control(
                'title',
                [
                        'label'       => 'عنوان اصلی',
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'        => 3,
                        'default'     => 'لبخندی زیبا، آغاز حس بهتر نسبت به خودتان',
                        'placeholder' => 'عنوان اصلی هیرو را وارد کنید',
                ]
        );

        $this->add_control(
                'description',
                [
                        'label'   => 'توضیحات',
                        'type'    => \Elementor\Controls_Manager::TEXTAREA,
                        'rows'    => 4,
                        'default' => 'در دنتال پلاس، سلامت و زیبایی لبخند شما با رویکردی تخصصی، تجهیزات مدرن و توجه به نیازهای فردی همراه است. تجربه‌ای متفاوت از مراقبت دندانپزشکی را با ما آغاز کنید.',
                ]
        );

        $this->add_control(
                'trust_text',
                [
                        'label'   => 'متن اعتمادسازی',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'سلامت لبخند شما، اولویت ماست.',
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * دکمه اول
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_primary_button',
                [
                        'label' => 'دکمه اصلی',
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
                'primary_button_text',
                [
                        'label'   => 'متن دکمه',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'رزرو نوبت',
                ]
        );

        $this->add_control(
                'primary_button_url',
                [
                        'label'       => 'لینک دکمه',
                        'type'        => \Elementor\Controls_Manager::URL,
                        'placeholder' => '#iv-booking',
                        'default'     => [
                                'url' => '#iv-booking',
                        ],
                        'options' => [ 'url', 'is_external', 'nofollow' ],
                ]
        );

        $this->add_control(
                'primary_button_icon',
                [
                        'label'   => 'آیکون دکمه',
                        'type'    => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                                'value'   => 'fas fa-chevron-left',
                                'library' => 'fa-solid',
                        ],
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * دکمه دوم
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_secondary_button',
                [
                        'label' => 'دکمه دوم',
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
                'secondary_button_text',
                [
                        'label'   => 'متن دکمه',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'مشاهده خدمات',
                ]
        );

        $this->add_control(
                'secondary_button_url',
                [
                        'label'       => 'لینک دکمه',
                        'type'        => \Elementor\Controls_Manager::URL,
                        'placeholder' => '#iv-services',
                        'default'     => [
                                'url' => '#iv-services',
                        ],
                        'options' => [ 'url', 'is_external', 'nofollow' ],
                ]
        );

        $this->add_control(
                'secondary_button_icon',
                [
                        'label'   => 'آیکون دکمه',
                        'type'    => \Elementor\Controls_Manager::ICONS,
                        'default' => [
                                'value'   => 'far fa-comment-dots',
                                'library' => 'fa-regular',
                        ],
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * تنظیمات نمایش
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_hero_settings',
                [
                        'label' => 'تنظیمات نمایش',
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $this->add_control(
                'show_pattern',
                [
                        'label'        => 'نمایش طرح تزئینی',
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => 'نمایش',
                        'label_off'    => 'مخفی',
                        'return_value' => 'yes',
                        'default'      => 'yes',
                ]
        );

        $this->add_control(
                'show_blobs',
                [
                        'label'        => 'نمایش عناصر تزئینی',
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => 'نمایش',
                        'label_off'    => 'مخفی',
                        'return_value' => 'yes',
                        'default'      => 'yes',
                ]
        );

        $this->add_control(
                'show_scroll',
                [
                        'label'        => 'نمایش راهنمای اسکرول',
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => 'نمایش',
                        'label_off'    => 'مخفی',
                        'return_value' => 'yes',
                        'default'      => 'yes',
                ]
        );

        $this->add_control(
                'scroll_text',
                [
                        'label'     => 'متن راهنمای اسکرول',
                        'type'      => \Elementor\Controls_Manager::TEXT,
                        'default'   => 'اسکرول',
                        'condition' => [
                                'show_scroll' => 'yes',
                        ],
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * استایل عنوان و متن
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_hero_style',
                [
                        'label' => 'استایل محتوای هیرو',
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_control(
                'eyebrow_color',
                [
                        'label'     => 'رنگ متن بالای عنوان',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-eyebrow' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'eyebrow_typography',
                        'label'    => 'تایپوگرافی متن بالای عنوان',
                        'selector' => '{{WRAPPER}} .iv-hero-eyebrow',
                ]
        );

        $this->add_control(
                'title_color',
                [
                        'label'     => 'رنگ عنوان',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-title' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'title_typography',
                        'label'    => 'تایپوگرافی عنوان',
                        'selector' => '{{WRAPPER}} .iv-hero-title',
                ]
        );

        $this->add_control(
                'description_color',
                [
                        'label'     => 'رنگ توضیحات',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-sub' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'description_typography',
                        'label'    => 'تایپوگرافی توضیحات',
                        'selector' => '{{WRAPPER}} .iv-hero-sub',
                ]
        );

        $this->add_control(
                'trust_color',
                [
                        'label'     => 'رنگ متن اعتمادسازی',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-trust' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'trust_typography',
                        'label'    => 'تایپوگرافی متن اعتمادسازی',
                        'selector' => '{{WRAPPER}} .iv-hero-trust',
                ]
        );

        $this->add_responsive_control(
                'content_alignment',
                [
                        'label'     => 'تراز محتوای هیرو',
                        'type'      => \Elementor\Controls_Manager::CHOOSE,
                        'options'   => [
                                'right' => [
                                        'title' => 'راست',
                                        'icon'  => 'eicon-text-align-right',
                                ],
                                'center' => [
                                        'title' => 'وسط',
                                        'icon'  => 'eicon-text-align-center',
                                ],
                                'left' => [
                                        'title' => 'چپ',
                                        'icon'  => 'eicon-text-align-left',
                                ],
                        ],
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-copy' => 'text-align: {{VALUE}};',
                        ],
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * استایل دکمه‌ها
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_buttons_style',
                [
                        'label' => 'استایل دکمه‌ها',
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_group_control(
                \Elementor\Group_Control_Typography::get_type(),
                [
                        'name'     => 'buttons_typography',
                        'label'    => 'تایپوگرافی دکمه‌ها',
                        'selector' => '{{WRAPPER}} .iv-hero-ctas .iv-btn',
                ]
        );

        $this->add_control(
                'primary_button_color',
                [
                        'label'     => 'رنگ متن دکمه اصلی',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'primary_button_background',
                [
                        'label'     => 'رنگ پس‌زمینه دکمه اصلی',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'background-color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'secondary_button_color',
                [
                        'label'     => 'رنگ متن دکمه دوم',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'secondary_button_border_color',
                [
                        'label'     => 'رنگ کادر دکمه دوم',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'border-color: {{VALUE}};',
                        ],
                ]
        );

        $this->end_controls_section();

        /* -------------------------------------------------
         * تنظیمات تصویر
         * ------------------------------------------------- */

        $this->start_controls_section(
                'section_image_style',
                [
                        'label' => 'تنظیمات تصویر',
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_responsive_control(
                'image_position',
                [
                        'label'       => 'موقعیت تصویر',
                        'type'        => \Elementor\Controls_Manager::SELECT,
                        'default'     => 'center center',
                        'options'     => [
                                'center center' => 'وسط',
                                'center top'    => 'بالا',
                                'center bottom' => 'پایین',
                                'right center'  => 'راست',
                                'left center'   => 'چپ',
                        ],
                        'selectors'   => [
                                '{{WRAPPER}} .iv-hero-media img' => 'object-position: {{VALUE}};',
                        ],
                ]
        );

        $this->end_controls_section();
    }

    /**
     * تولید HTML آیکون با کتابخانه Elementor.
     */
    private function render_icon( array $icon, string $class = '' ): void {

        if ( empty( $icon['value'] ) ) {
            return;
        }

        $attributes = [
                'aria-hidden' => 'true',
                'class'       => $class,
        ];

        \Elementor\Icons_Manager::render_icon(
                $icon,
                $attributes,
                'span'
        );
    }

    /**
     * ساخت ویژگی‌های لینک Elementor.
     */
    private function get_link_attributes( array $link ): string {

        $url = ! empty( $link['url'] ) ? $link['url'] : '#';

        $attributes = ' href="' . esc_url( $url ) . '"';

        if ( ! empty( $link['is_external'] ) ) {
            $attributes .= ' target="_blank"';
        }

        $rel = [];

        if ( ! empty( $link['nofollow'] ) ) {
            $rel[] = 'nofollow';
        }

        if ( ! empty( $link['is_external'] ) ) {
            $rel[] = 'noopener';
        }

        if ( $rel ) {
            $attributes .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
        }

        return $attributes;
    }

    protected function render(): void {

        $settings = $this->get_settings_for_display();

        $image_url = ! empty( $settings['hero_image']['url'] )
                ? $settings['hero_image']['url']
                : 'images/hero.webp';

        $image_alt = ! empty( $settings['hero_image_alt'] )
                ? $settings['hero_image_alt']
                : '';

        $primary_url = $settings['primary_button_url'] ?? [];
        $secondary_url = $settings['secondary_button_url'] ?? [];

        $show_pattern = ( $settings['show_pattern'] ?? 'yes' ) === 'yes';
        $show_blobs   = ( $settings['show_blobs'] ?? 'yes' ) === 'yes';
        $show_scroll  = ( $settings['show_scroll'] ?? 'yes' ) === 'yes';

        ?>

        <section class="iv-hero" id="iv-hero">

            <div class="iv-hero-media">
                <img
                        src="<?php echo esc_url( $image_url ); ?>"
                        alt="<?php echo esc_attr( $image_alt ); ?>"
                        fetchpriority="high"
                        decoding="async"
                        width="1600"
                        height="900"
                />
            </div>

            <div class="iv-hero-overlay" aria-hidden="true"></div>

            <?php if ( $show_pattern ) : ?>
                <div class="iv-hero-pattern" aria-hidden="true"></div>
            <?php endif; ?>

            <?php if ( $show_blobs ) : ?>
                <div class="iv-hero-blob iv-hero-blob-1" aria-hidden="true"></div>
                <div class="iv-hero-blob iv-hero-blob-2" aria-hidden="true"></div>
            <?php endif; ?>

            <div class="iv-container iv-hero-content">

                <div class="iv-hero-copy">

                    <div class="iv-hero-eyebrow">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ?? '' ); ?></span>
                    </div>

                    <?php if ( ! empty( $settings['title'] ) ) : ?>
                        <h1 class="iv-hero-title">
                            <?php echo esc_html( $settings['title'] ); ?>
                        </h1>
                    <?php endif; ?>

                    <?php if ( ! empty( $settings['description'] ) ) : ?>
                        <p class="iv-hero-sub">
                            <?php echo esc_html( $settings['description'] ); ?>
                        </p>
                    <?php endif; ?>

                    <div class="iv-hero-ctas">

                        <?php if ( ! empty( $settings['primary_button_text'] ) ) : ?>
                            <a
                                    class="iv-btn iv-btn-gold"
                                    <?php echo $this->get_link_attributes( $primary_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            >
								<span>
									<?php echo esc_html( $settings['primary_button_text'] ); ?>
								</span>

                                <?php
                                $this->render_icon(
                                        $settings['primary_button_icon'] ?? [],
                                        'iv-flip'
                                );
                                ?>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $settings['secondary_button_text'] ) ) : ?>
                            <a
                                    class="iv-btn iv-btn-ghost-light"
                                    <?php echo $this->get_link_attributes( $secondary_url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            >
								<span>
									<?php echo esc_html( $settings['secondary_button_text'] ); ?>
								</span>

                                <?php
                                $this->render_icon(
                                        $settings['secondary_button_icon'] ?? [],
                                        'iv-hero-secondary-icon'
                                );
                                ?>
                            </a>
                        <?php endif; ?>

                    </div>

                    <?php if ( ! empty( $settings['trust_text'] ) ) : ?>
                        <p class="iv-hero-trust">
                            <?php echo esc_html( $settings['trust_text'] ); ?>
                        </p>
                    <?php endif; ?>

                </div>

            </div>

            <?php if ( $show_scroll ) : ?>
                <div class="iv-hero-scroll" aria-hidden="true">
                    <?php echo esc_html( $settings['scroll_text'] ?? 'اسکرول' ); ?>
                </div>
            <?php endif; ?>

        </section>

        <?php
    }
}
