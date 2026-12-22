<?php
/**
 * Elementor Widget: Soledad-Plus FAQ Section
 *
 * @package soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Faq_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-faq';
    }

    public function get_title() {
        return __( 'سوالات متداول دنتال پلاس', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-help-o';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'faq', 'questions', 'پرسش', 'سوالات', 'iv', 'landing' );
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
                'default'     => 'پرسش و پاسخ',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'پاسخ پرسش‌های شما',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: آیتم‌های پرسش و پاسخ (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_items',
            array(
                'label' => __( 'پرسش و پاسخ‌ها', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_question',
            array(
                'label'       => __( 'پرسش', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_answer',
            array(
                'label'       => __( 'پاسخ', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_chevron_icon',
            array(
                'label'            => __( 'آیکون فلش (Chevron)', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'item_chevron_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-chevron-down',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'items',
            array(
                'label'   => __( 'پرسش و پاسخ‌ها', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'item_question'     => 'چگونه می‌توانم نوبت دندانپزشکی رزرو کنم؟',
                        'item_answer'       => 'از فرم رزرو همین صفحه یا تماس تلفنی استفاده کنید؛ برای تعیین زمان مراجعه با شما هماهنگ می‌شود.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                    array(
                        'item_question'     => 'آیا قبل از شروع درمان معاینه انجام می‌شود؟',
                        'item_answer'       => 'بله؛ هر برنامه درمانی پس از معاینه و ارزیابی دندانپزشک تنظیم می‌شود.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                    array(
                        'item_question'     => 'هزینه خدمات دندانپزشکی چگونه تعیین می‌شود؟',
                        'item_answer'       => 'هزینه بر اساس نوع خدمت، پیچیدگی مورد و شرایط دندان‌ها پس از معاینه برآورد می‌شود.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                    array(
                        'item_question'     => 'آیا برای خدمات زیبایی مشاوره ارائه می‌شود؟',
                        'item_answer'       => 'بله؛ برای لمینت، کامپوزیت و طراحی لبخند، جلسه‌ی مشاوره و ارزیابی جداگانه در نظر گرفته می‌شود.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                    array(
                        'item_question'     => 'برای مراجعه به کلینیک چه مدارکی نیاز است؟',
                        'item_answer'       => 'معمولاً مدارک شناسایی و در صورت وجود، سوابق درمان یا تصاویر قبلی کافی است.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                    array(
                        'item_question'     => 'آیا امکان تغییر زمان نوبت وجود دارد؟',
                        'item_answer'       => 'بله؛ تا پیش از زمان نوبت، از راه‌های تماس صفحه امکان تغییر زمان وجود دارد.',
                        'item_chevron_icon' => array( 'value' => 'fas fa-chevron-down', 'library' => 'fa-solid' ),
                    ),
                ),
                'title_field' => '{{{ item_question }}}',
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
         * 6) استایل: آیتم‌های FAQ
         * ========================================================= */
        $this->start_controls_section(
            'style_items',
            array(
                'label' => __( 'آیتم‌های پرسش و پاسخ', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'item_bg',
            array(
                'label'     => __( 'پس‌زمینه آیتم', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-item' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_radius',
            array(
                'label'      => __( 'Border Radius آیتم', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_padding',
            array(
                'label'      => __( 'پدینگ آیتم', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_color',
            array(
                'label'     => __( 'رنگ متن پرسش', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_bg',
            array(
                'label'     => __( 'پس‌زمینه دکمه پرسش', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_hover_color',
            array(
                'label'     => __( 'رنگ پرسش در Hover', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'question_font_size',
            array(
                'label'      => __( 'اندازه فونت پرسش', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 28 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-q' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'chevron_color',
            array(
                'label'     => __( 'رنگ آیکون فلش', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-chevron' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_color',
            array(
                'label'     => __( 'رنگ متن پاسخ', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a-inner p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_bg',
            array(
                'label'     => __( 'پس‌زمینه پاسخ', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'answer_font_size',
            array(
                'label'      => __( 'اندازه فونت پاسخ', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-a-inner p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="iv-section iv-pastel" id="iv-faq" aria-labelledby="iv-faq-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <span class="iv-eyebrow">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </span>
                    <h2 class="iv-section-title" id="iv-faq-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                </div>
                <div class="iv-faq-wrap">
                    <div class="iv-faq-list">
                        <?php
                        if ( ! empty( $settings['items'] ) && is_array( $settings['items'] ) ) {
                            foreach ( $settings['items'] as $index => $item ) {
                                ?>
                                <div class="iv-faq-item">
                                    <button type="button" class="iv-faq-q" aria-expanded="false">
                                        <span><?php echo esc_html( $item['item_question'] ); ?></span>
                                        <span class="iv-faq-chevron">
                                            <?php
                                            if ( ! empty( $item['item_chevron_icon'] ) && is_array( $item['item_chevron_icon'] ) ) {
                                                \Elementor\Icons_Manager::render_icon(
                                                    $item['item_chevron_icon'],
                                                    array( 'aria-hidden' => 'true' )
                                                );
                                            } else {
                                                ?>
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                                    <polyline points="6 9 12 15 18 9" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <?php
                                            }
                                            ?>
                                        </span>
                                    </button>
                                    <div class="iv-faq-a">
                                        <div class="iv-faq-a-inner">
                                            <p><?php echo esc_html( $item['item_answer'] ); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}