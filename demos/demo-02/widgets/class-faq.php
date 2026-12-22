<?php
/**
 * Elementor Widget: IV FAQ (پرسش‌های متداول)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Faq_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-faq';
    }

    public function get_title() {
        return 'پرسش‌های متداول آریانا';
    }

    public function get_icon() {
        return 'eicon-help-o';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'faq', 'پرسش', 'سوالات متداول', 'accordion', 'iv' );
    }

    /**
     * Register style.
     */
    public function get_style_depends(): array
    {
        return array("sp-demo-02-style" );

    }

    /**
     * Register script.
     */
    public function get_script_depends(): array{
        return array( 'sp-demo-02-script' );
    }

    protected function register_controls() {

        /* ============================================================
         * 1) هدر سکشن
         * ============================================================ */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => 'هدر سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => 'متن برچسب (Eyebrow)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'راهنما',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'پرسش‌های متداول',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_tag',
            array(
                'label'   => 'تگ عنوان',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'h2',
                'options' => array(
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'div' => 'DIV',
                ),
            )
        );

        $this->add_control(
            'show_eyebrow_dot',
            array(
                'label'        => 'نمایش نقطه تزئینی برچسب',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) آیتم‌های پرسش (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_faq',
            array(
                'label' => 'پرسش و پاسخ‌ها',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'faq_question',
            array(
                'label'       => 'متن پرسش',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آیا پیش از دریافت خدمات امکان مشاوره وجود دارد؟',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'faq_answer',
            array(
                'label'       => 'متن پاسخ',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'بله، مراجعه‌کنندگان می‌توانند پیش از انتخاب خدمات، درخواست مشاوره و بررسی شرایط خود را ثبت کنند.',
                'rows'        => 4,
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'faq_icon',
            array(
                'label'   => 'آیکون شورون (Chevron)',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-down',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'faq_items',
            array(
                'label'       => 'پرسش‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'faq_question' => 'آیا پیش از دریافت خدمات امکان مشاوره وجود دارد؟',
                        'faq_answer'   => 'بله، مراجعه‌کنندگان می‌توانند پیش از انتخاب خدمات، درخواست مشاوره و بررسی شرایط خود را ثبت کنند.',
                    ),
                    array(
                        'faq_question' => 'چگونه می‌توان نوبت رزرو کرد؟',
                        'faq_answer'   => 'از طریق فرم رزرو آنلاین یا تماس با واحد پذیرش کلینیک می‌توانید درخواست خود را ثبت کنید.',
                    ),
                    array(
                        'faq_question' => 'آیا تمام خدمات برای همه افراد مناسب هستند؟',
                        'faq_answer'   => 'خیر. انتخاب روش مناسب به شرایط جسمانی، وضعیت پوست یا مو و ارزیابی متخصص بستگی دارد.',
                    ),
                    array(
                        'faq_question' => 'آیا پس از دریافت خدمات نیاز به مراقبت وجود دارد؟',
                        'faq_answer'   => 'بسته به نوع خدمت، ممکن است رعایت توصیه‌های مراقبتی و مراجعه پیگیری ضروری باشد.',
                    ),
                    array(
                        'faq_question' => 'چگونه از هزینه خدمات مطلع شویم؟',
                        'faq_answer'   => 'هزینه‌ها با توجه به نوع خدمت و شرایط هر مراجعه‌کننده تعیین می‌شوند و از طریق واحد پذیرش قابل استعلام هستند.',
                    ),
                ),
                'title_field' => '{{{ faq_question }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) چیدمان سکشن
         * ============================================================ */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_responsive_control(
            'head_align',
            array(
                'label'     => 'تراز هدر سکشن',
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => array(
                    'right'  => array(
                        'title' => 'راست‌چین',
                        'icon'  => 'eicon-text-align-right',
                    ),
                    'center' => array(
                        'title' => 'وسط‌چین',
                        'icon'  => 'eicon-text-align-center',
                    ),
                    'left'   => array(
                        'title' => 'چپ‌چین',
                        'icon'  => 'eicon-text-align-left',
                    ),
                ),
                'default'   => 'center',
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-head' => 'text-align: {{VALUE}};',
                ),
            )
        );

        $this->add_responsive_control(
            'list_gap',
            array(
                'label'      => 'فاصله بین آیتم‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 60 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-list' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) استایل: پس‌زمینه و فاصله سکشن
         * ============================================================ */
        $this->start_controls_section(
            'style_section',
            array(
                'label' => 'پس‌زمینه و فاصله سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            array(
                'name'     => 'section_bg',
                'types'    => array( 'classic', 'gradient' ),
                'selector' => '{{WRAPPER}}.iv-section',
            )
        );

        $this->add_responsive_control(
            'section_padding',
            array(
                'label'      => 'فاصله داخلی سکشن',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'section_margin',
            array(
                'label'      => 'فاصله خارجی سکشن',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل: برچسب (Eyebrow)
         * ============================================================ */
        $this->start_controls_section(
            'style_eyebrow',
            array(
                'label' => 'برچسب (Eyebrow)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => 'رنگ متن برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => 'رنگ نقطه تزئینی',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_border_color',
            array(
                'label'     => 'رنگ حاشیه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_font_size',
            array(
                'label'      => 'اندازه فونت برچسب',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'rem', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 48 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل: عنوان سکشن
         * ============================================================ */
        $this->start_controls_section(
            'style_heading',
            array(
                'label' => 'عنوان سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'heading_color',
            array(
                'label'     => 'رنگ عنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'heading_typography',
                'selector' => '{{WRAPPER}} .iv-section-title',
            )
        );

        $this->add_responsive_control(
            'heading_margin',
            array(
                'label'      => 'فاصله خارجی عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل: آیتم پرسش (جعبه)
         * ============================================================ */
        $this->start_controls_section(
            'style_faq_item',
            array(
                'label' => 'آیتم پرسش',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'item_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-item' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'item_border',
                'selector' => '{{WRAPPER}} .iv-faq-item',
            )
        );

        $this->add_responsive_control(
            'item_radius',
            array(
                'label'      => 'گردی گوشه آیتم',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'item_box_shadow',
                'selector' => '{{WRAPPER}} .iv-faq-item',
            )
        );

        $this->add_control(
            'item_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-item:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-item:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: دکمه پرسش (iv-faq-q)
         * ============================================================ */
        $this->start_controls_section(
            'style_faq_question',
            array(
                'label' => 'دکمه پرسش',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'question_color',
            array(
                'label'     => 'رنگ متن پرسش',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه پرسش',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'question_typography',
                'selector' => '{{WRAPPER}} .iv-faq-q',
            )
        );

        $this->add_responsive_control(
            'question_padding',
            array(
                'label'      => 'فاصله داخلی دکمه پرسش',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-q' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'question_radius',
            array(
                'label'      => 'گردی گوشه دکمه پرسش',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-q' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_hover_color',
            array(
                'label'     => 'رنگ متن Hover پرسش',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover پرسش',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: آیکون شورون
         * ============================================================ */
        $this->start_controls_section(
            'style_faq_chevron',
            array(
                'label' => 'آیکون شورون',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'chevron_color',
            array(
                'label'     => 'رنگ آیکون شورون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-chevron'       => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-faq-chevron svg'   => 'stroke: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chevron_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه آیکون شورون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-chevron' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chevron_size',
            array(
                'label'      => 'اندازه آیکون شورون',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-chevron svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-faq-chevron i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chevron_padding',
            array(
                'label'      => 'فاصله داخلی آیکون',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-chevron' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chevron_radius',
            array(
                'label'      => 'گردی گوشه آیکون',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-chevron' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: متن پاسخ (iv-faq-a)
         * ============================================================ */
        $this->start_controls_section(
            'style_faq_answer',
            array(
                'label' => 'متن پاسخ',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'answer_color',
            array(
                'label'     => 'رنگ متن پاسخ',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a-inner'   => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-faq-a-inner p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه پاسخ',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a'       => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-faq-a-inner' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'answer_typography',
                'selector' => '{{WRAPPER}} .iv-faq-a-inner, {{WRAPPER}} .iv-faq-a-inner p',
            )
        );

        $this->add_responsive_control(
            'answer_padding',
            array(
                'label'      => 'فاصله داخلی پاسخ',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-a-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'answer_margin',
            array(
                'label'      => 'فاصله خارجی پاسخ',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * رندر خروجی
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text = ! empty( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $heading_text = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : '';
        $heading_tag  = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        $show_dot     = ( 'yes' === $settings['show_eyebrow_dot'] );
        $items        = ! empty( $settings['faq_items'] ) ? $settings['faq_items'] : array();

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section" id="iv-faq" aria-labelledby="iv-faq-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <?php if ( '' !== $eyebrow_text ) : ?>
                        <span class="iv-eyebrow iv-eyebrow-gold">
                            <?php if ( $show_dot ) : ?>
                                <span class="iv-dot"></span>
                            <?php endif; ?>
                            <span><?php echo esc_html( $eyebrow_text ); ?></span>
                        </span>
                    <?php endif; ?>

                    <?php if ( '' !== $heading_text ) : ?>
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-faq-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>
            </div>

            <div class="iv-faq-wrap">
                <div class="iv-faq-list">
                    <?php foreach ( $items as $item ) :
                        $question = ! empty( $item['faq_question'] ) ? $item['faq_question'] : '';
                        $answer   = ! empty( $item['faq_answer'] ) ? $item['faq_answer'] : '';
                        ?>
                        <div class="iv-faq-item">
                            <button type="button" class="iv-faq-q" aria-expanded="false">
                                <span><?php echo esc_html( $question ); ?></span>
                                <span class="iv-faq-chevron">
                                        <?php
                                        if ( ! empty( $item['faq_icon']['value'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['faq_icon'],
                                                array(
                                                    'aria-hidden' => 'true',
                                                )
                                            );
                                        } else {
                                            // پیش‌فرض: همان SVG اصلی HTML
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="6 9 12 15 18 9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <?php
                                        }
                                        ?>
                                    </span>
                            </button>
                            <div class="iv-faq-a">
                                <div class="iv-faq-a-inner">
                                    <?php if ( '' !== $answer ) : ?>
                                        <p><?php echo esc_html( $answer ); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            </div>
        </section>
        <?php
    }
}