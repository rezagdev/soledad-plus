<?php
/**
 * Elementor Widget: IV Contact Section (Band)
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Contact_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-contact';
    }

    public function get_title() {
        return __( 'اطلاعات تماس دنتال پلاس', 'iv-landing' );
    }

    public function get_icon() {
        return 'eicon-phone';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'contact', 'تماس', 'اطلاعات', 'iv', 'landing' );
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
                'label' => __( 'سربرگ سکشن', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => __( 'برچسب کوچک (Eyebrow)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تماس با ما',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اطلاعات تماس دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => __( 'زیرعنوان', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'همه‌ی اطلاعات این بخش نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: کارت‌های اطلاعات (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_offices',
            array(
                'label' => __( 'کارت‌های اطلاعات', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'office_city',
            array(
                'label'       => __( 'عنوان کارت', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'office_country',
            array(
                'label'       => __( 'زیرعنوان کارت', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'office_addr',
            array(
                'label'       => __( 'متن کارت (می‌تواند شامل <br> باشد)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $this->add_control(
            'offices',
            array(
                'label'   => __( 'کارت‌های اطلاعات', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'office_city'    => 'دفتر کلینیک',
                        'office_country' => 'تهران',
                        'office_addr'    => 'تهران، خیابان ولیعصر، ساختمان پزشکی دنتال پلاس <br>(نشانی نمونه)',
                    ),
                    array(
                        'office_city'    => 'تلفن تماس',
                        'office_country' => 'شنبه تا چهارشنبه',
                        'office_addr'    => '۰۲۱-۱۲۳۴۵۶۷۸ (شماره‌ی نمونه) <br>پاسخ‌گویی در ساعات کاری',
                    ),
                    array(
                        'office_city'    => 'ساعات کاری',
                        'office_country' => 'شنبه تا پنجشنبه',
                        'office_addr'    => 'شنبه تا چهارشنبه: ۹ تا ۲۰ <br>پنجشنبه: ۹ تا ۱۵ (ساعات نمونه)',
                    ),
                ),
                'title_field' => '{{{ office_city }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: کانال‌های ارتباطی (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_channels',
            array(
                'label' => __( 'کانال‌های ارتباطی', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $ch_repeater = new \Elementor\Repeater();

        $ch_repeater->add_control(
            'channel_icon',
            array(
                'label'            => __( 'آیکون', 'iv-landing' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'channel_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-phone',
                    'library' => 'fa-solid',
                ),
            )
        );

        $ch_repeater->add_control(
            'channel_title',
            array(
                'label'       => __( 'عنوان کانال', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $ch_repeater->add_control(
            'channel_value',
            array(
                'label'       => __( 'مقدار / متن کانال', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $ch_repeater->add_control(
            'channel_link',
            array(
                'label'       => __( 'لینک کانال', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $ch_repeater->add_control(
            'channel_data_attr',
            array(
                'label'       => __( 'مقدار data-iv-contact (اختیاری)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
                'description' => __( 'برای سازگاری با JS پروژه؛ مثلاً phone یا whatsapp.', 'iv-landing' ),
            )
        );

        $this->add_control(
            'channels',
            array(
                'label'   => __( 'کانال‌های ارتباطی', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $ch_repeater->get_controls(),
                'default' => array(
                    array(
                        'channel_icon'      => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'channel_title'     => 'تماس تلفنی',
                        'channel_value'     => '۰۲۱-۱۲۳۴۵۶۷۸',
                        'channel_link'      => array( 'url' => 'tel:02112345678' ),
                        'channel_data_attr' => 'phone',
                    ),
                    array(
                        'channel_icon'      => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'channel_title'     => 'ایمیل',
                        'channel_value'     => 'info@dentalplus.example',
                        'channel_link'      => array( 'url' => 'mailto:info@dentalplus.example' ),
                        'channel_data_attr' => '',
                    ),
                    array(
                        'channel_icon'      => array( 'value' => 'fas fa-clock', 'library' => 'fa-solid' ),
                        'channel_title'     => 'رزرو آنلاین',
                        'channel_value'     => 'از فرم همین صفحه',
                        'channel_link'      => array( 'url' => '#iv-booking' ),
                        'channel_data_attr' => '',
                    ),
                ),
                'title_field' => '{{{ channel_title }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) استایل: سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_section',
            array(
                'label' => __( 'سکشن', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'section_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه سکشن', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'band_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه Band', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-band' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'section_padding',
            array(
                'label'      => __( 'پدینگ سکشن', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) استایل: برچسب کوچک (Eyebrow)
         * ========================================================= */
        $this->start_controls_section(
            'style_eyebrow',
            array(
                'label' => __( 'برچسب کوچک', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => __( 'رنگ متن', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => __( 'رنگ نقطه', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: عنوان سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_title',
            array(
                'label' => __( 'عنوان سکشن', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'title_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'iv-landing' ),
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
                'label'     => __( 'رنگ عنوان', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_font_weight',
            array(
                'label'     => __( 'وزن فونت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => array(
                    ''   => __( 'پیش‌فرض', 'iv-landing' ),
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
                'label'      => __( 'ارتفاع خط', 'iv-landing' ),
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
         * 7) استایل: زیرعنوان
         * ========================================================= */
        $this->start_controls_section(
            'style_subtitle',
            array(
                'label' => __( 'زیرعنوان', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'subtitle_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 32 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'subtitle_color',
            array(
                'label'     => __( 'رنگ متن', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: گرید کارت‌ها
         * ========================================================= */
        $this->start_controls_section(
            'style_offices_grid',
            array(
                'label' => __( 'گرید کارت‌های اطلاعات', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'offices_gap',
            array(
                'label'      => __( 'فاصله بین کارت‌ها', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-contact-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: کارت‌های اطلاعات
         * ========================================================= */
        $this->start_controls_section(
            'style_offices',
            array(
                'label' => __( 'کارت‌های اطلاعات', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'office_bg',
            array(
                'label'     => __( 'پس‌زمینه کارت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_radius',
            array(
                'label'      => __( 'Border Radius کارت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_padding',
            array(
                'label'      => __( 'پدینگ کارت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_city_color',
            array(
                'label'     => __( 'رنگ عنوان کارت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-city' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'office_city_font_size',
            array(
                'label'      => __( 'اندازه فونت عنوان کارت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 30 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-city' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_country_color',
            array(
                'label'     => __( 'رنگ زیرعنوان کارت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-country' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'office_country_font_size',
            array(
                'label'      => __( 'اندازه فونت زیرعنوان کارت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-country' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_addr_color',
            array(
                'label'     => __( 'رنگ متن کارت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-addr' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'office_addr_font_size',
            array(
                'label'      => __( 'اندازه فونت متن کارت', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-addr' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: کانال‌ها
         * ========================================================= */
        $this->start_controls_section(
            'style_channels',
            array(
                'label' => __( 'کانال‌های ارتباطی', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'channels_gap',
            array(
                'label'      => __( 'فاصله بین کانال‌ها', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channels' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_bg',
            array(
                'label'     => __( 'پس‌زمینه کانال', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_color',
            array(
                'label'     => __( 'رنگ متن کانال', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_hover_bg',
            array(
                'label'     => __( 'پس‌زمینه کانال در Hover', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_radius',
            array(
                'label'      => __( 'Border Radius کانال', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_padding',
            array(
                'label'      => __( 'پدینگ کانال', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_title_color',
            array(
                'label'     => __( 'رنگ عنوان کانال', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channel_title_font_size',
            array(
                'label'      => __( 'اندازه فونت عنوان کانال', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 24 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel-txt b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_value_color',
            array(
                'label'     => __( 'رنگ مقدار کانال', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channel_value_font_size',
            array(
                'label'      => __( 'اندازه فونت مقدار کانال', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel-txt span' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="iv-band" id="iv-contact-band">
            <section class="iv-section" id="iv-contact" aria-labelledby="iv-contact-h">
                <div class="iv-container">
                    <div class="iv-section-head iv-center iv-reveal">
                        <span class="iv-eyebrow iv-eyebrow-gold">
                            <span class="iv-dot"></span>
                            <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                        </span>
                        <h2 class="iv-section-title iv-light" id="iv-contact-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                        <p class="iv-section-sub iv-light"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                    </div>
                    <div class="iv-contact-grid" id="iv-offices">
                        <?php
                        if ( ! empty( $settings['offices'] ) && is_array( $settings['offices'] ) ) {
                            foreach ( $settings['offices'] as $index => $item ) {
                                $delay_value = $index * 0.08;
                                $delay_attr  = $index > 0 ? ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"' : '';
                                ?>
                                <div class="iv-office iv-reveal"<?php echo $delay_attr; ?>>
                                    <div class="iv-office-city"><?php echo esc_html( $item['office_city'] ); ?></div>
                                    <div class="iv-office-country"><?php echo esc_html( $item['office_country'] ); ?></div>
                                    <p class="iv-office-addr">
                                        <?php
                                        // اجازه به <br> در متن کارت (طبق HTML اصلی)
                                        echo wp_kses(
                                            $item['office_addr'],
                                            array( 'br' => array() )
                                        );
                                        ?>
                                    </p>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="iv-channels" id="iv-channels">
                        <?php
                        if ( ! empty( $settings['channels'] ) && is_array( $settings['channels'] ) ) {
                            foreach ( $settings['channels'] as $index => $item ) {

                                $link_url      = ! empty( $item['channel_link']['url'] ) ? $item['channel_link']['url'] : '#';
                                $link_target   = ! empty( $item['channel_link']['is_external'] ) ? ' target="_blank"' : '';
                                $link_nofollow = ! empty( $item['channel_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                                $data_attr     = ! empty( $item['channel_data_attr'] ) ? ' data-iv-contact="' . esc_attr( $item['channel_data_attr'] ) . '"' : '';

                                $delay_value = $index * 0.08;
                                $delay_attr  = $index > 0 ? ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"' : '';
                                ?>
                                <a class="iv-channel iv-reveal"<?php echo $delay_attr; ?> href="<?php echo esc_url( $link_url ); ?>"<?php echo $link_target . $link_nofollow . $data_attr; ?>>
                                    <?php
                                    if ( ! empty( $item['channel_icon'] ) && is_array( $item['channel_icon'] ) ) {
                                        \Elementor\Icons_Manager::render_icon(
                                            $item['channel_icon'],
                                            array( 'aria-hidden' => 'true' )
                                        );
                                    } else {
                                        echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                                    }
                                    ?>
                                    <span class="iv-channel-txt">
                                        <b><?php echo esc_html( $item['channel_title'] ); ?></b>
                                        <span><?php echo esc_html( $item['channel_value'] ); ?></span>
                                    </span>
                                </a>
                                <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            </section>
        </div>
        <?php
    }
}