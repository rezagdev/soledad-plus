<?php
/**
 * Elementor Widget: Soledad-Plus Booking Section + Form Shortcode Support
 *
 * @package Soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Booking_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-booking';
    }

    public function get_title() {
        return __( 'رزرو نوبت دنتال پلاس', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'booking', 'form', 'رزرو', 'نوبت', 'فرم', 'iv', 'landing' );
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
                'default'     => 'رزرو نوبت',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'برای داشتن لبخندی زیباتر، قدم اول را بردارید',
                'label_block' => true,
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => __( 'زیرعنوان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اطلاعات خود را ثبت کنید تا برای هماهنگی و تعیین زمان مراجعه با شما تماس بگیریم.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: فرم‌ساز (Shortcode) — طبق بند ۵ سند
         * ========================================================= */
        $this->start_controls_section(
            'section_form_shortcode',
            array(
                'label' => __( 'فرم‌ساز (Shortcode)', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'form_shortcode',
            array(
                'label'       => __( 'Shortcode فرم', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'rows'        => 4,
                'label_block' => true,
                'description' => __( 'Shortcode فرم ساخته‌شده با Contact Form 7، WPForms یا هر فرم‌ساز سازگار با وردپرس. در صورت خالی بودن، فرم پیش‌فرض HTML نمایش داده می‌شود.', 'soledad-plus' ),
            )
        );

        $this->add_control(
            'form_shortcode_notice',
            array(
                'type'            => \Elementor\Controls_Manager::RAW_HTML,
                'raw'             => __( 'اگر Shortcode وارد شود، فرم پیش‌فرض HTML جایگزین می‌شود و خروجی فرم‌ساز دقیقاً در همان محل نمایش داده می‌شود.', 'soledad-plus' ),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: فرم پیش‌فرض — فیلدها
         * ========================================================= */
        $this->start_controls_section(
            'section_form_default',
            array(
                'label' => __( 'فرم پیش‌فرض (HTML)', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'name_label',
            array(
                'label'       => __( 'برچسب فیلد نام', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نام و نام خانوادگی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'name_placeholder',
            array(
                'label'       => __( 'Placeholder نام', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مثلاً: سارا محمدی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'phone_label',
            array(
                'label'       => __( 'برچسب فیلد تلفن', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'شماره تماس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'phone_placeholder',
            array(
                'label'       => __( 'Placeholder تلفن', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مثلاً: ۰۹۱۲۳۴۵۶۷۸۹',
                'label_block' => true,
            )
        );

        $this->add_control(
            'service_label',
            array(
                'label'       => __( 'برچسب فیلد خدمت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خدمت موردنظر',
                'label_block' => true,
            )
        );

        $this->add_control(
            'service_options',
            array(
                'label'       => __( 'گزینه‌های خدمت (هر خط یک گزینه)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => "ایمپلنت دندان\nلمینت و کامپوزیت\nارتودنسی\nبلیچینگ دندان\nدرمان ریشه\nترمیم و جرم‌گیری\nمشاوره عمومی",
                'rows'        => 8,
                'label_block' => true,
            )
        );

        $this->add_control(
            'day_label',
            array(
                'label'       => __( 'برچسب فیلد روز', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'روز پیشنهادی مراجعه',
                'label_block' => true,
            )
        );

        $this->add_control(
            'day_placeholder',
            array(
                'label'       => __( 'Placeholder روز', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مثلاً: شنبه هفته‌ی آینده',
                'label_block' => true,
            )
        );

        $this->add_control(
            'time_label',
            array(
                'label'       => __( 'برچسب فیلد ساعت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'ساعت پیشنهادی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'time_options',
            array(
                'label'       => __( 'گزینه‌های ساعت (هر خط یک گزینه)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => "صبح (۹ تا ۱۲)\nظهر (۱۲ تا ۱۵)\nعصر (۱۵ تا ۲۰)",
                'rows'        => 6,
                'label_block' => true,
            )
        );

        $this->add_control(
            'notes_label',
            array(
                'label'       => __( 'برچسب فیلد توضیحات', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'توضیحات تکمیلی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'notes_placeholder',
            array(
                'label'       => __( 'Placeholder توضیحات', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'اختیاری — مثلاً حساسیت دندانی یا سؤال شما',
                'label_block' => true,
            )
        );

        $this->add_control(
            'submit_text',
            array(
                'label'       => __( 'متن دکمه ارسال', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'درخواست رزرو نوبت',
                'label_block' => true,
            )
        );

        $this->add_control(
            'submit_icon',
            array(
                'label'            => __( 'آیکون دکمه ارسال', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'submit_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'hint_text',
            array(
                'label'       => __( 'متن راهنما زیر فرم', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'این فرم نمایشی است؛ هیچ نوبتی ثبت نمی‌شود و داده‌ای ذخیره یا ارسال نمی‌گردد. شماره‌ها و نشانی‌های صفحه نمونه‌اند و پیش از انتشار باید شخصی‌سازی شوند.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) استایل: سکشن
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
         * 5) استایل: کارت فرم
         * ========================================================= */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => __( 'کارت فرم', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'     => __( 'پس‌زمینه کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-check-card' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-check-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-check-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: برچسب کوچک (Eyebrow)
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

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: عنوان سکشن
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
                    'px' => array( 'min' => 16, 'max' => 60 ),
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

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: زیرعنوان
         * ========================================================= */
        $this->start_controls_section(
            'style_subtitle',
            array(
                'label' => __( 'زیرعنوان', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'subtitle_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 28 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'subtitle_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: فیلدهای فرم
         * ========================================================= */
        $this->start_controls_section(
            'style_fields',
            array(
                'label' => __( 'فیلدهای فرم', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'label_color',
            array(
                'label'     => __( 'رنگ برچسب فیلدها', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field label' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'label_font_size',
            array(
                'label'      => __( 'اندازه فونت برچسب', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field label' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'input_bg',
            array(
                'label'     => __( 'پس‌زمینه فیلدها', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-field select' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'input_color',
            array(
                'label'     => __( 'رنگ متن فیلدها', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-field select' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'input_border_color',
            array(
                'label'     => __( 'رنگ حاشیه فیلدها', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input' => 'border-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-field select' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'input_radius',
            array(
                'label'      => __( 'Border Radius فیلدها', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-field select' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'input_font_size',
            array(
                'label'      => __( 'اندازه فونت فیلدها', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-field select' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: دکمه ارسال
         * ========================================================= */
        $this->start_controls_section(
            'style_submit',
            array(
                'label' => __( 'دکمه ارسال', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'submit_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_hover_bg',
            array(
                'label'     => __( 'پس‌زمینه در Hover', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'submit_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 24 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_padding',
            array(
                'label'      => __( 'پدینگ دکمه', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 11) استایل: متن راهنما
         * ========================================================= */
        $this->start_controls_section(
            'style_hint',
            array(
                'label' => __( 'متن راهنما', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'hint_color',
            array(
                'label'     => __( 'رنگ متن راهنما', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-hint' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'hint_font_size',
            array(
                'label'      => __( 'اندازه فونت راهنما', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 18 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-hint' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * تبدیل رشته گزینه‌ها (هر خط یک گزینه) به آرایه
     *
     * @param string $raw
     * @return array
     */
    protected function parse_options( $raw ) {
        if ( empty( $raw ) ) {
            return array();
        }
        $lines = preg_split( '/\r\n|\r|\n/', $raw );
        $lines = array_map( 'trim', $lines );
        $lines = array_filter( $lines, function( $v ) { return '' !== $v; } );
        return array_values( $lines );
    }

    /**
     * رندر فرم پیش‌فرض HTML
     */
    protected function render_default_form( $settings ) {
        $service_options = $this->parse_options( $settings['service_options'] );
        $time_options    = $this->parse_options( $settings['time_options'] );
        ?>
        <form id="iv-booking-form" novalidate>
            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="iv-c-name"><?php echo esc_html( $settings['name_label'] ); ?></label>
                    <input type="text" id="iv-c-name" name="name" placeholder="<?php echo esc_attr( $settings['name_placeholder'] ); ?>" autocomplete="name" required>
                </div>
                <div class="iv-field">
                    <label for="iv-c-phone"><?php echo esc_html( $settings['phone_label'] ); ?></label>
                    <input type="tel" id="iv-c-phone" name="phone" placeholder="<?php echo esc_attr( $settings['phone_placeholder'] ); ?>" autocomplete="tel" inputmode="tel" required>
                </div>
            </div>
            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="iv-c-area"><?php echo esc_html( $settings['service_label'] ); ?></label>
                    <select id="iv-c-area" name="service">
                        <?php foreach ( $service_options as $opt ) : ?>
                            <option><?php echo esc_html( $opt ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="iv-field">
                    <label for="iv-c-day"><?php echo esc_html( $settings['day_label'] ); ?></label>
                    <input type="text" id="iv-c-day" name="day" placeholder="<?php echo esc_attr( $settings['day_placeholder'] ); ?>">
                </div>
            </div>
            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="iv-c-time"><?php echo esc_html( $settings['time_label'] ); ?></label>
                    <select id="iv-c-time" name="time">
                        <?php foreach ( $time_options as $opt ) : ?>
                            <option><?php echo esc_html( $opt ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="iv-field">
                    <label for="iv-c-msg"><?php echo esc_html( $settings['notes_label'] ); ?></label>
                    <input type="text" id="iv-c-msg" name="notes" placeholder="<?php echo esc_attr( $settings['notes_placeholder'] ); ?>">
                </div>
            </div>
            <div class="iv-form-actions">
                <button type="submit" class="iv-btn iv-btn-gold">
                    <span><?php echo esc_html( $settings['submit_text'] ); ?></span>
                    <?php
                    if ( ! empty( $settings['submit_icon'] ) && is_array( $settings['submit_icon'] ) ) {
                        \Elementor\Icons_Manager::render_icon(
                            $settings['submit_icon'],
                            array( 'aria-hidden' => 'true', 'class' => 'iv-flip' )
                        );
                    } else {
                        echo '<svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                    }
                    ?>
                </button>
            </div>
            <p class="iv-form-hint"><?php echo esc_html( $settings['hint_text'] ); ?></p>
            <div class="iv-form-out" id="iv-booking-out" aria-live="polite"></div>
        </form>
        <?php
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $shortcode = trim( $settings['form_shortcode'] );
        ?>
        <section class="iv-section" id="iv-booking" aria-labelledby="iv-booking-h">
            <div class="iv-container">
                <div class="iv-check-card iv-reveal" id="iv-form">
                    <div class="iv-section-head" style="margin-bottom:18px;">
                        <span class="iv-eyebrow iv-eyebrow-gold">
                            <span class="iv-dot"></span>
                            <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                        </span>
                        <h2 class="iv-section-title" id="iv-booking-h" style="font-size:clamp(22px,3vw,30px);"><?php echo esc_html( $settings['title'] ); ?></h2>
                        <p class="iv-section-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                    </div>

                    <?php
                    if ( '' !== $shortcode ) {
                        // نمایش فرم‌ساز از طریق Shortcode
                        echo do_shortcode( $shortcode );
                    } else {
                        // فرم پیش‌فرض HTML
                        $this->render_default_form( $settings );
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}