<?php
/**
 * Elementor Widget: soledad-plus Testimonials Section
 *
 * @package soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Testimonials_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-testimonials';
    }

    public function get_title() {
        return __( ' نظرات مشتریان دنتال پلاس', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-testimonial';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'testimonials', 'نظرات', 'تجربه', 'iv', 'landing' );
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


    protected function register_controls() {

        /* =========================================================
         * 1) محتوا: سربرگ سکشن
         * ========================================================= */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => __( 'سربرگ سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => __( 'برچسب کوچک (Eyebrow)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تجربه مراجعان',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'تجربه مراجعان دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: کارت‌های نظر (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_items',
            array(
                'label' => __( 'کارت‌های نظر', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_avatar_icon',
            array(
                'label'            => __( 'آیکون آواتار', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'item_avatar_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-comment-dots',
                    'library' => 'fa-solid',
                ),
            )
        );

        $repeater->add_control(
            'item_name',
            array(
                'label'       => __( 'نام مراجع', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_tag',
            array(
                'label'       => __( 'برچسب (Tag)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_quote',
            array(
                'label'       => __( 'متن نظر', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_figcaption',
            array(
                'label'       => __( 'متن پایین (Figcaption)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $this->add_control(
            'items',
            array(
                'label'   => __( 'کارت‌های نظر', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'item_avatar_icon' => array( 'value' => 'fas fa-comment-dots', 'library' => 'fa-solid' ),
                        'item_name'        => 'مراجع ۱',
                        'item_tag'         => 'نظر فرضی برای نمایش نمونه',
                        'item_quote'       => '«محیط کلینیک بسیار آرام و مرتب بود. توضیحات پزشک درباره روند درمان برای من بسیار مفید بود.»',
                        'item_figcaption'  => '— تجربه‌ی فرضی؛ این نظر از مراجع واقعی نیست.',
                    ),
                    array(
                        'item_avatar_icon' => array( 'value' => 'fas fa-comment-dots', 'library' => 'fa-solid' ),
                        'item_name'        => 'مراجع ۲',
                        'item_tag'         => 'نظر فرضی برای نمایش نمونه',
                        'item_quote'       => '«فرایند پذیرش و هماهنگی نوبت منظم بود و تجربه خوبی از مراجعه داشتم.»',
                        'item_figcaption'  => '— تجربه‌ی فرضی؛ این نظر از مراجع واقعی نیست.',
                    ),
                    array(
                        'item_avatar_icon' => array( 'value' => 'fas fa-comment-dots', 'library' => 'fa-solid' ),
                        'item_name'        => 'مراجع ۳',
                        'item_tag'         => 'نظر فرضی برای نمایش نمونه',
                        'item_quote'       => '«برخورد کارکنان حرفه‌ای بود و قبل از شروع درمان، اطلاعات لازم در اختیارم قرار گرفت.»',
                        'item_figcaption'  => '— تجربه‌ی فرضی؛ این نظر از مراجع واقعی نیست.',
                    ),
                ),
                'title_field' => '{{{ item_name }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) استایل: سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_section',
            array(
                'label' => __( 'سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'section_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه سکشن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'section_padding',
            array(
                'label'      => __( 'پدینگ سکشن', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) استایل: برچسب کوچک (Eyebrow)
         * ========================================================= */
        $this->start_controls_section(
            'style_eyebrow',
            array(
                'label' => __( 'برچسب کوچک', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => __( 'رنگ نقطه', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 28 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) استایل: عنوان سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_title',
            array(
                'label' => __( 'عنوان سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'title_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 16, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label'     => __( 'رنگ عنوان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_font_weight',
            array(
                'label'     => __( 'وزن فونت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => array(
                    ''   => __( 'پیش‌فرض', 'soledad-plus' ),
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                    '800' => '800',
                    '900' => '900',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'title_line_height',
            array(
                'label'      => __( 'ارتفاع خط', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'em', 'px' ),
                'range'      => array(
                    'em' => array( 'min' => 0.9, 'max' => 2.5, 'step' => 0.05 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: گرید کارت‌ها
         * ========================================================= */
        $this->start_controls_section(
            'style_grid',
            array(
                'label' => __( 'گرید کارت‌ها', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => __( 'فاصله بین کارت‌ها', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: کارت‌های نظر
         * ========================================================= */
        $this->start_controls_section(
            'style_cards',
            array(
                'label' => __( 'کارت‌های نظر', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'     => __( 'پس‌زمینه کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_radius',
            array(
                'label'      => __( 'Border Radius کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_padding',
            array(
                'label'      => __( 'پدینگ کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_color',
            array(
                'label'     => __( 'رنگ آیکون آواتار', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_bg',
            array(
                'label'     => __( 'پس‌زمینه آواتار', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'name_color',
            array(
                'label'     => __( 'رنگ نام مراجع', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-head b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'name_font_size',
            array(
                'label'      => __( 'اندازه فونت نام مراجع', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 26 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-head b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_color',
            array(
                'label'     => __( 'رنگ برچسب (Tag)', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_bg',
            array(
                'label'     => __( 'پس‌زمینه برچسب (Tag)', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'quote_color',
            array(
                'label'     => __( 'رنگ متن نظر', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'quote_font_size',
            array(
                'label'      => __( 'اندازه فونت متن نظر', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 28 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'figcaption_color',
            array(
                'label'     => __( 'رنگ Figcaption', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'figcaption_font_size',
            array(
                'label'      => __( 'اندازه فونت Figcaption', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="iv-section" id="iv-testimonials" aria-labelledby="iv-testi-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <span class="iv-eyebrow iv-eyebrow-gold">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </span>
                    <h2 class="iv-section-title" id="iv-testi-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                </div>
                <div class="iv-testi-grid">
                    <?php
                    if ( ! empty( $settings['items'] ) && is_array( $settings['items'] ) ) {
                        foreach ( $settings['items'] as $index => $item ) {

                            $delay_value = $index * 0.08;
                            $delay_attr  = $index > 0 ? ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"' : '';
                            ?>
                            <figure class="iv-testi-card iv-reveal"<?php echo $delay_attr; ?>>
                                <div class="iv-testi-head">
                                    <span class="iv-testi-avatar">
                                        <?php
                                        if ( ! empty( $item['item_avatar_icon'] ) && is_array( $item['item_avatar_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['item_avatar_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        } else {
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.1 0-2.2-.2-3.2-.6L4 20.5l1.2-4.5A8.5 8.5 0 1 1 21 11.5z" stroke-linejoin="round"/>
                                            </svg>
                                            <?php
                                        }
                                        ?>
                                    </span>
                                    <b>
                                        <?php echo esc_html( $item['item_name'] ); ?>
                                        <?php if ( ! empty( $item['item_tag'] ) ) : ?>
                                            <span class="iv-testi-tag"><?php echo esc_html( $item['item_tag'] ); ?></span>
                                        <?php endif; ?>
                                    </b>
                                </div>
                                <blockquote><?php echo esc_html( $item['item_quote'] ); ?></blockquote>
                                <?php if ( ! empty( $item['item_figcaption'] ) ) : ?>
                                    <figcaption><?php echo esc_html( $item['item_figcaption'] ); ?></figcaption>
                                <?php endif; ?>
                            </figure>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}