<?php
/**
 * Elementor Widget: IV Booking (رزرو نوبت)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Booking_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-booking';
    }

    public function get_title() {
        return 'رزرو نوبت آریانا';
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'booking', 'رزرو', 'فرم', 'form', 'iv' );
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
                'default'     => 'رزرو نوبت',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'میز شما برای مشاوره تخصصی آماده است',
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
            'sub_text',
            array(
                'label'       => 'متن زیرعنوان',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اطلاعات خود را ثبت کنید تا برای هماهنگی و تعیین زمان مراجعه با شما تماس بگیریم.',
                'rows'        => 3,
                'label_block' => true,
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
         * 2) حالت فرم (پیش‌فرض یا Shortcode)
         * ============================================================ */
        $this->start_controls_section(
            'section_form_source',
            array(
                'label' => 'منبع فرم',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'form_shortcode',
            array(
                'label'       => 'Shortcode فرم‌ساز (اختیاری)',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'placeholder' => '[contact-form-7 id="123" title="رزرو نوبت"]',
                'description' => 'در صورت وارد کردن Shortcode، فرم پیش‌فرض با خروجی فرم‌ساز جایگزین می‌شود. اگر خالی باشد، فرم پیش‌فرض نمایش داده می‌شود.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->add_control(
            'shortcode_heading',
            array(
                'label'     => 'راهنما',
                'type'      => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'shortcode_notice',
            array(
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '<p style="font-size:12px;color:#666;">با افزونه‌های Contact Form 7، WPForms، Gravity Forms، Ninja Forms و هر افزونه‌ای که Shortcode ارائه می‌دهد سازگار است. خروجی Shortcode دقیقاً در محل فرم اصلی نمایش داده می‌شود.</p>',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) فیلدهای فرم پیش‌فرض
         * ============================================================ */
        $this->start_controls_section(
            'section_form_fields',
            array(
                'label' => 'فیلدهای فرم پیش‌فرض',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'form_fields_note',
            array(
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '<p style="font-size:12px;color:#666;">این بخش فقط در حالتی اعمال می‌شود که Shortcode وارد نشده باشد. برای تغییر گزینه‌های Select، گزینه‌ها را با کاما (,) جدا کنید.</p>',
            )
        );

        $this->add_control(
            'label_name',
            array(
                'label'   => 'برچسب فیلد نام',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'نام و نام خانوادگی',
            )
        );

        $this->add_control(
            'placeholder_name',
            array(
                'label'   => 'Placeholder نام',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مثلاً: نگار کریمی',
            )
        );

        $this->add_control(
            'label_phone',
            array(
                'label'   => 'برچسب فیلد تماس',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'شماره تماس',
            )
        );

        $this->add_control(
            'placeholder_phone',
            array(
                'label'   => 'Placeholder تماس',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مثلاً: ۰۹۱۲۳۴۵۶۷۸۹',
            )
        );

        $this->add_control(
            'label_service',
            array(
                'label'   => 'برچسب فیلد خدمت',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'خدمت موردنظر',
            )
        );

        $this->add_control(
            'options_service',
            array(
                'label'       => 'گزینه‌های خدمت (با کاما جدا شود)',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'جوان‌سازی و مراقبت پوست,لیزر و رفع موهای زائد,تزریقات زیبایی,درمان مشکلات پوست,مراقبت و تقویت مو,پاک‌سازی و فیشیال,مشاوره عمومی',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->add_control(
            'label_day',
            array(
                'label'   => 'برچسب فیلد زمان پیشنهادی',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'زمان پیشنهادی مراجعه',
            )
        );

        $this->add_control(
            'placeholder_day',
            array(
                'label'   => 'Placeholder زمان پیشنهادی',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'مثلاً: پنجشنبه این هفته',
            )
        );

        $this->add_control(
            'label_time',
            array(
                'label'   => 'برچسب فیلد ساعت پیشنهادی',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'ساعت پیشنهادی',
            )
        );

        $this->add_control(
            'options_time',
            array(
                'label'       => 'گزینه‌های ساعت (با کاما جدا شود)',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'صبح (۹ تا ۱۲),ظهر (۱۲ تا ۱۶),عصر (۱۶ تا ۲۰)',
                'rows'        => 2,
                'label_block' => true,
            )
        );

        $this->add_control(
            'label_notes',
            array(
                'label'   => 'برچسب فیلد توضیحات',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'توضیحات تکمیلی',
            )
        );

        $this->add_control(
            'placeholder_notes',
            array(
                'label'   => 'Placeholder توضیحات',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'اختیاری — مثلاً سابقه حساسیت پوستی یا سؤال شما',
            )
        );

        $this->add_control(
            'submit_text',
            array(
                'label'   => 'متن دکمه ارسال',
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'ثبت درخواست رزرو نوبت',
            )
        );

        $this->add_control(
            'submit_icon',
            array(
                'label'   => 'آیکون دکمه ارسال',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'submit_icon_flip',
            array(
                'label'        => 'اعمال کلاس iv-flip روی آیکون',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'show_hint',
            array(
                'label'        => 'نمایش متن راهنمای زیر فرم',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'hint_text',
            array(
                'label'       => 'متن راهنما',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'این فرم نمایشی است؛ هیچ نوبتی ثبت نمی‌شود و داده‌ای ذخیره یا ارسال نمی‌گردد. اطلاعات تماس صفحه نمونه‌اند و پیش از انتشار باید شخصی‌سازی شوند.',
                'rows'        => 3,
                'label_block' => true,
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
         * 5) استایل: کارت فرم (iv-check-card)
         * ============================================================ */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => 'کارت فرم',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-check-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .iv-check-card',
            )
        );

        $this->add_responsive_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-check-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_padding',
            array(
                'label'      => 'فاصله داخلی کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-check-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .iv-check-card',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل: برچسب (Eyebrow)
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

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل: عنوان و زیرعنوان
         * ============================================================ */
        $this->start_controls_section(
            'style_heading',
            array(
                'label' => 'عنوان و زیرعنوان سکشن',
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

        $this->add_control(
            'sub_color',
            array(
                'label'     => 'رنگ زیرعنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'sub_typography',
                'selector' => '{{WRAPPER}} .iv-section-sub',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: ردیف‌ها و فیلدها
         * ============================================================ */
        $this->start_controls_section(
            'style_fields',
            array(
                'label' => 'ردیف‌ها و فیلدها',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'form_row_gap',
            array(
                'label'      => 'فاصله بین ردیف‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 60 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-row' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_label_color',
            array(
                'label'     => 'رنگ برچسب فیلد',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field label' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'field_label_typography',
                'selector' => '{{WRAPPER}} .iv-field label',
            )
        );

        $this->add_control(
            'field_input_color',
            array(
                'label'     => 'رنگ متن فیلد',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_input_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه فیلد',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_input_border_color',
            array(
                'label'     => 'رنگ حاشیه فیلد',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'field_input_typography',
                'selector' => '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea',
            )
        );

        $this->add_responsive_control(
            'field_input_padding',
            array(
                'label'      => 'فاصله داخلی فیلد',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'field_input_radius',
            array(
                'label'      => 'گردی گوشه فیلد',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: دکمه ارسال (iv-btn-gold)
         * ============================================================ */
        $this->start_controls_section(
            'style_submit',
            array(
                'label' => 'دکمه ارسال',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'submit_color',
            array(
                'label'     => 'رنگ متن',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_border_color',
            array(
                'label'     => 'رنگ حاشیه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'submit_typography',
                'selector' => '{{WRAPPER}} .iv-btn-gold',
            )
        );

        $this->add_responsive_control(
            'submit_padding',
            array(
                'label'      => 'فاصله داخلی',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'submit_radius',
            array(
                'label'      => 'گردی گوشه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_hover_color',
            array(
                'label'     => 'رنگ متن Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'submit_icon_color',
            array(
                'label'     => 'رنگ آیکون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-btn-gold i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'submit_icon_size',
            array(
                'label'      => 'اندازه آیکون',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-btn-gold i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: متن راهنما و خروجی
         * ============================================================ */
        $this->start_controls_section(
            'style_hint',
            array(
                'label' => 'متن راهنما و خروجی',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'hint_color',
            array(
                'label'     => 'رنگ متن راهنما',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-hint' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'hint_typography',
                'selector' => '{{WRAPPER}} .iv-form-hint',
            )
        );

        $this->add_responsive_control(
            'hint_margin',
            array(
                'label'      => 'فاصله خارجی متن راهنما',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-hint' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
        $sub_text     = ! empty( $settings['sub_text'] ) ? $settings['sub_text'] : '';
        $show_dot     = ( 'yes' === $settings['show_eyebrow_dot'] );

        $form_shortcode = isset( $settings['form_shortcode'] ) ? trim( $settings['form_shortcode'] ) : '';

        $show_hint  = ( 'yes' === $settings['show_hint'] );
        $hint_text  = ! empty( $settings['hint_text'] ) ? $settings['hint_text'] : '';
        $submit_txt = ! empty( $settings['submit_text'] ) ? $settings['submit_text'] : 'ثبت درخواست رزرو نوبت';
        $submit_flip = ( 'yes' === $settings['submit_icon_flip'] );

        // گزینه‌های Select
        $service_options = ! empty( $settings['options_service'] ) ? array_map( 'trim', explode( ',', $settings['options_service'] ) ) : array();
        $time_options    = ! empty( $settings['options_time'] ) ? array_map( 'trim', explode( ',', $settings['options_time'] ) ) : array();

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section iv-pastel" id="iv-booking" aria-labelledby="iv-booking-h">
            <div class="iv-container">
                <div class="iv-check-card iv-reveal" id="iv-form">
                    <div class="iv-section-head" style="margin-bottom:18px;">
                        <?php if ( '' !== $eyebrow_text ) : ?>
                            <span class="iv-eyebrow iv-eyebrow-gold">
                                <?php if ( $show_dot ) : ?>
                                    <span class="iv-dot"></span>
                                <?php endif; ?>
                                <span><?php echo esc_html( $eyebrow_text ); ?></span>
                            </span>
                        <?php endif; ?>

                        <?php if ( '' !== $heading_text ) : ?>
                        <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-booking-h" style="font-size:clamp(22px,3vw,30px);">
                        <?php echo esc_html( $heading_text ); ?>
                    </<?php echo $heading_tag; ?>>
                    <?php endif; ?>

                    <?php if ( '' !== $sub_text ) : ?>
                        <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                    <?php endif; ?>
                </div>

                <?php if ( '' !== $form_shortcode ) : ?>
                    <?php
                    // اجرای Shortcode فرم‌ساز در محل فرم اصلی
                    echo do_shortcode( $form_shortcode );
                    ?>
                <?php else : ?>
                    <form id="iv-booking-form" novalidate>
                        <div class="iv-form-row">
                            <div class="iv-field">
                                <label for="iv-c-name"><?php echo esc_html( $settings['label_name'] ); ?></label>
                                <input type="text" id="iv-c-name" name="name" placeholder="<?php echo esc_attr( $settings['placeholder_name'] ); ?>" autocomplete="name" required>
                            </div>
                            <div class="iv-field">
                                <label for="iv-c-phone"><?php echo esc_html( $settings['label_phone'] ); ?></label>
                                <input type="tel" id="iv-c-phone" name="phone" placeholder="<?php echo esc_attr( $settings['placeholder_phone'] ); ?>" autocomplete="tel" inputmode="tel" required>
                            </div>
                        </div>
                        <div class="iv-form-row">
                            <div class="iv-field">
                                <label for="iv-c-area"><?php echo esc_html( $settings['label_service'] ); ?></label>
                                <select id="iv-c-area" name="service">
                                    <?php foreach ( $service_options as $opt ) : ?>
                                        <option><?php echo esc_html( $opt ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="iv-field">
                                <label for="iv-c-day"><?php echo esc_html( $settings['label_day'] ); ?></label>
                                <input type="text" id="iv-c-day" name="day" placeholder="<?php echo esc_attr( $settings['placeholder_day'] ); ?>">
                            </div>
                        </div>
                        <div class="iv-form-row">
                            <div class="iv-field">
                                <label for="iv-c-time"><?php echo esc_html( $settings['label_time'] ); ?></label>
                                <select id="iv-c-time" name="time">
                                    <?php foreach ( $time_options as $opt ) : ?>
                                        <option><?php echo esc_html( $opt ); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="iv-field">
                                <label for="iv-c-msg"><?php echo esc_html( $settings['label_notes'] ); ?></label>
                                <input type="text" id="iv-c-msg" name="notes" placeholder="<?php echo esc_attr( $settings['placeholder_notes'] ); ?>">
                            </div>
                        </div>
                        <div class="iv-form-actions">
                            <button type="submit" class="iv-btn iv-btn-gold">
                                <span><?php echo esc_html( $submit_txt ); ?></span>
                                <?php
                                if ( ! empty( $settings['submit_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $settings['submit_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                            'class'       => $submit_flip ? 'iv-flip' : '',
                                        )
                                    );
                                } else {
                                    ?>
                                    <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php
                                }
                                ?>
                            </button>
                        </div>
                        <?php if ( $show_hint && '' !== $hint_text ) : ?>
                            <p class="iv-form-hint"><?php echo esc_html( $hint_text ); ?></p>
                        <?php endif; ?>
                        <div class="iv-form-out" id="iv-booking-out" aria-live="polite"></div>
                    </form>
                <?php endif; ?>
            </div>
            </div>
        </section>
        <?php
    }
}