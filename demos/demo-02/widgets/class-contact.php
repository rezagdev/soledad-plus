<?php
/**
 * Elementor Widget: IV Contact (تماس با ما)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Contact_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-contact';
    }

    public function get_title() {
        return 'تماس با ما آریانا';
    }

    public function get_icon() {
        return 'eicon-contact';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'contact', 'تماس', 'office', 'channel', 'iv' );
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
                'default'     => 'تماس با ما',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'ارتباط با کلینیک آریانا',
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
                'default'     => 'همه‌ی اطلاعات این بخش نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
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
         * 2) اطلاعات دفتر/شعبه (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_offices',
            array(
                'label' => 'اطلاعات تماس (کارت‌ها)',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $office_repeater = new \Elementor\Repeater();

        $office_repeater->add_control(
            'office_city',
            array(
                'label'       => 'عنوان اصلی (City)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آدرس کلینیک',
                'label_block' => true,
            )
        );

        $office_repeater->add_control(
            'office_country',
            array(
                'label'       => 'زیرعنوان (Country)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تهران',
                'label_block' => true,
            )
        );

        $office_repeater->add_control(
            'office_addr',
            array(
                'label'       => 'متن آدرس/اطلاعات',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'تهران، خیابان نمونه، کلینیک تخصصی آریانا <br>(نشانی نمونه)',
                'description' => 'برای شکست خط می‌توانید از <br> استفاده کنید.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $office_repeater->add_control(
            'office_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.08s)',
            )
        );

        $this->add_control(
            'offices_items',
            array(
                'label'       => 'کارت‌های اطلاعات تماس',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $office_repeater->get_controls(),
                'default'     => array(
                    array(
                        'office_city'    => 'آدرس کلینیک',
                        'office_country' => 'تهران',
                        'office_addr'    => 'تهران، خیابان نمونه، کلینیک تخصصی آریانا <br>(نشانی نمونه)',
                        'office_delay'   => '0s',
                    ),
                    array(
                        'office_city'    => 'تلفن تماس',
                        'office_country' => 'پذیرش',
                        'office_addr'    => '۰۲۱-۱۲۳۴۵۶۷۸ (شماره‌ی نمونه) <br>در ساعات فعالیت پاسخ می‌دهیم',
                        'office_delay'   => '0.08s',
                    ),
                    array(
                        'office_city'    => 'ساعات فعالیت',
                        'office_country' => 'شنبه تا پنجشنبه',
                        'office_addr'    => 'شنبه تا پنجشنبه: ۹ تا ۲۰ <br>(ساعات نمونه)',
                        'office_delay'   => '0.16s',
                    ),
                ),
                'title_field' => '{{{ office_city }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) کانال‌های ارتباطی (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_channels',
            array(
                'label' => 'کانال‌های ارتباطی',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $channel_repeater = new \Elementor\Repeater();

        $channel_repeater->add_control(
            'channel_title',
            array(
                'label'       => 'عنوان کانال',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تماس تلفنی',
                'label_block' => true,
            )
        );

        $channel_repeater->add_control(
            'channel_value',
            array(
                'label'       => 'مقدار نمایشی',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '۰۲۱-۱۲۳۴۵۶۷۸',
                'label_block' => true,
            )
        );

        $channel_repeater->add_control(
            'channel_link',
            array(
                'label'       => 'لینک کانال',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => 'tel:02112345678',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $channel_repeater->add_control(
            'channel_icon',
            array(
                'label'   => 'آیکون کانال',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-phone',
                    'library' => 'fa-solid',
                ),
            )
        );

        $channel_repeater->add_control(
            'channel_data_key',
            array(
                'label'       => 'کلید data-iv-contact (اختیاری)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'در صورت وارد کردن، صفت data-iv-contact روی لینک اضافه می‌شود (مثلاً phone).',
            )
        );

        $channel_repeater->add_control(
            'channel_value_data_key',
            array(
                'label'       => 'کلید data-iv-contact-value (اختیاری)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'در صورت وارد کردن، صفت data-iv-contact-value روی span مقدار اضافه می‌شود.',
            )
        );

        $channel_repeater->add_control(
            'channel_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
            )
        );

        $this->add_control(
            'channels_items',
            array(
                'label'       => 'کانال‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $channel_repeater->get_controls(),
                'default'     => array(
                    array(
                        'channel_title'          => 'تماس تلفنی',
                        'channel_value'          => '۰۲۱-۱۲۳۴۵۶۷۸',
                        'channel_link'           => array( 'url' => 'tel:02112345678' ),
                        'channel_icon'           => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'channel_data_key'       => 'phone',
                        'channel_value_data_key' => 'phone',
                        'channel_delay'          => '0s',
                    ),
                    array(
                        'channel_title'          => 'ایمیل',
                        'channel_value'          => 'info@ariana-clinic.example',
                        'channel_link'           => array( 'url' => 'mailto:info@ariana-clinic.example' ),
                        'channel_icon'           => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'channel_data_key'       => '',
                        'channel_value_data_key' => '',
                        'channel_delay'          => '0.08s',
                    ),
                    array(
                        'channel_title'          => 'رزرو آنلاین',
                        'channel_value'          => 'از فرم همین صفحه',
                        'channel_link'           => array( 'url' => '#iv-booking' ),
                        'channel_icon'           => array( 'value' => 'fas fa-clock', 'library' => 'fa-solid' ),
                        'channel_data_key'       => '',
                        'channel_value_data_key' => '',
                        'channel_delay'          => '0.16s',
                    ),
                ),
                'title_field' => '{{{ channel_title }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) چیدمان سکشن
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
            'office_columns',
            array(
                'label'   => 'تعداد ستون‌های کارت‌های تماس',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => array(
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-contact-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->add_responsive_control(
            'office_grid_gap',
            array(
                'label'      => 'فاصله بین کارت‌های تماس',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-contact-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channels_columns',
            array(
                'label'   => 'تعداد ستون‌های کانال‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => array(
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-channels' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->add_responsive_control(
            'channels_gap',
            array(
                'label'      => 'فاصله بین کانال‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channels' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل: بند (iv-band)
         * ============================================================ */
        $this->start_controls_section(
            'style_band',
            array(
                'label' => 'بند تماس (Background)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            array(
                'name'     => 'band_bg',
                'types'    => array( 'classic', 'gradient' ),
                'selector' => '{{WRAPPER}}.iv-band',
            )
        );

        $this->add_responsive_control(
            'band_padding',
            array(
                'label'      => 'فاصله داخلی بند',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-band' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'band_margin',
            array(
                'label'      => 'فاصله خارجی بند',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-band' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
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
         * 8) استایل: کارت اطلاعات تماس (iv-office)
         * ============================================================ */
        $this->start_controls_section(
            'style_office',
            array(
                'label' => 'کارت‌های تماس (Office)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'office_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'office_border',
                'selector' => '{{WRAPPER}} .iv-office',
            )
        );

        $this->add_responsive_control(
            'office_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'office_padding',
            array(
                'label'      => 'فاصله داخلی کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'office_box_shadow',
                'selector' => '{{WRAPPER}} .iv-office',
            )
        );

        $this->add_control(
            'office_city_color',
            array(
                'label'     => 'رنگ عنوان اصلی (City)',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-city' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'office_city_typography',
                'selector' => '{{WRAPPER}} .iv-office-city',
            )
        );

        $this->add_control(
            'office_country_color',
            array(
                'label'     => 'رنگ زیرعنوان (Country)',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-country' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'office_country_typography',
                'selector' => '{{WRAPPER}} .iv-office-country',
            )
        );

        $this->add_control(
            'office_addr_color',
            array(
                'label'     => 'رنگ متن آدرس',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-addr' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'office_addr_typography',
                'selector' => '{{WRAPPER}} .iv-office-addr',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: کانال‌های ارتباطی (iv-channel)
         * ============================================================ */
        $this->start_controls_section(
            'style_channel',
            array(
                'label' => 'کانال‌های ارتباطی',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'channel_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_border_color',
            array(
                'label'     => 'رنگ حاشیه کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channel_radius',
            array(
                'label'      => 'گردی گوشه کانال',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channel_padding',
            array(
                'label'      => 'فاصله داخلی کانال',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_title_color',
            array(
                'label'     => 'رنگ عنوان کانال (b)',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_value_color',
            array(
                'label'     => 'رنگ مقدار کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'channel_value_typography',
                'selector' => '{{WRAPPER}} .iv-channel-txt span',
            )
        );

        $this->add_control(
            'channel_icon_color',
            array(
                'label'     => 'رنگ آیکون کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel > svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-channel > i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channel_icon_size',
            array(
                'label'      => 'اندازه آیکون کانال',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel > svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-channel > i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_hover_text_color',
            array(
                'label'     => 'رنگ متن Hover کانال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel:hover .iv-channel-txt b' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-channel:hover .iv-channel-txt span' => 'color: {{VALUE}} !important;',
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

        $offices  = ! empty( $settings['offices_items'] ) ? $settings['offices_items'] : array();
        $channels = ! empty( $settings['channels_items'] ) ? $settings['channels_items'] : array();

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <div class="iv-band" id="iv-contact-band">
            <section class="iv-section" id="iv-contact" aria-labelledby="iv-contact-h">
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
                        <<?php echo $heading_tag; ?> class="iv-section-title iv-light" id="iv-contact-h">
                        <?php echo esc_html( $heading_text ); ?>
                    </<?php echo $heading_tag; ?>>
                    <?php endif; ?>

                    <?php if ( '' !== $sub_text ) : ?>
                        <p class="iv-section-sub iv-light"><?php echo esc_html( $sub_text ); ?></p>
                    <?php endif; ?>
                </div>

                <div class="iv-contact-grid" id="iv-offices">
                    <?php foreach ( $offices as $office ) :
                        $o_city    = ! empty( $office['office_city'] ) ? $office['office_city'] : '';
                        $o_country = ! empty( $office['office_country'] ) ? $office['office_country'] : '';
                        $o_addr    = ! empty( $office['office_addr'] ) ? $office['office_addr'] : '';
                        $o_delay   = ! empty( $office['office_delay'] ) ? $office['office_delay'] : '';

                        $style_attr = '';
                        if ( '' !== $o_delay && '0s' !== $o_delay ) {
                            $style_attr = ' style="--d:' . esc_attr( $o_delay ) . '"';
                        }
                        ?>
                        <div class="iv-office iv-reveal"<?php echo $style_attr; ?>>
                            <?php if ( '' !== $o_city ) : ?>
                                <div class="iv-office-city"><?php echo esc_html( $o_city ); ?></div>
                            <?php endif; ?>
                            <?php if ( '' !== $o_country ) : ?>
                                <div class="iv-office-country"><?php echo esc_html( $o_country ); ?></div>
                            <?php endif; ?>
                            <?php if ( '' !== $o_addr ) : ?>
                                <p class="iv-office-addr"><?php echo wp_kses_post( $o_addr ); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="iv-channels" id="iv-channels">
                    <?php foreach ( $channels as $channel ) :
                        $c_title  = ! empty( $channel['channel_title'] ) ? $channel['channel_title'] : '';
                        $c_value  = ! empty( $channel['channel_value'] ) ? $channel['channel_value'] : '';
                        $c_url    = ! empty( $channel['channel_link']['url'] ) ? $channel['channel_link']['url'] : '#';
                        $c_tgt    = ! empty( $channel['channel_link']['is_external'] ) ? ' target="_blank"' : '';
                        $c_nf     = ! empty( $channel['channel_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                        $c_dkey   = ! empty( $channel['channel_data_key'] ) ? $channel['channel_data_key'] : '';
                        $c_vdkey  = ! empty( $channel['channel_value_data_key'] ) ? $channel['channel_value_data_key'] : '';
                        $c_delay  = ! empty( $channel['channel_delay'] ) ? $channel['channel_delay'] : '';

                        $style_attr = '';
                        if ( '' !== $c_delay && '0s' !== $c_delay ) {
                            $style_attr = ' style="--d:' . esc_attr( $c_delay ) . '"';
                        }

                        $data_contact_attr = ( '' !== $c_dkey ) ? ' data-iv-contact="' . esc_attr( $c_dkey ) . '"' : '';
                        $data_value_attr   = ( '' !== $c_vdkey ) ? ' data-iv-contact-value="' . esc_attr( $c_vdkey ) . '"' : '';
                        ?>
                        <a class="iv-channel iv-reveal"<?php echo $style_attr; ?> href="<?php echo esc_url( $c_url ); ?>"<?php echo $c_tgt . $c_nf . $data_contact_attr; ?>>
                            <?php
                            if ( ! empty( $channel['channel_icon']['value'] ) ) {
                                \Elementor\Icons_Manager::render_icon(
                                    $channel['channel_icon'],
                                    array(
                                        'aria-hidden' => 'true',
                                    )
                                );
                            } else {
                                // پیش‌فرض: همان SVG اصلی HTML
                                ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <?php
                            }
                            ?>
                            <span class="iv-channel-txt">
                                    <?php if ( '' !== $c_title ) : ?>
                                        <b><?php echo esc_html( $c_title ); ?></b>
                                    <?php endif; ?>
                                <?php if ( '' !== $c_value ) : ?>
                                    <span<?php echo $data_value_attr; ?>><?php echo esc_html( $c_value ); ?></span>
                                <?php endif; ?>
                                </span>
                        </a>
                    <?php endforeach; ?>
                </div>
        </div>
        </section>
        </div>
        <?php
    }
}