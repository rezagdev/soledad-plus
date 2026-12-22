<?php
/**
 * Elementor Widget: IV Contact (سکشن تماس با ما — کافه رُز)
 *
 * شامل: هدر سکشن، گرید دفاتر/اطلاعات تماس (Repeater) و کانال‌های ارتباطی (Repeater).
 * ساختار div.iv-band#iv-contact-band > section.iv-section#iv-contact حفظ شده است.
 *
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Icons_Manager;

/**
 * کلاس ویجت تماس با ما.
 */
class SP_Demo_Coffee_Rose_Contact_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-contact';
    }

    public function get_title() {
        return 'تماس با ما — کافه رُز';
    }

    public function get_icon() {
        return 'eicon-map-pin';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'contact', 'تماس', 'ارتباط', 'آدرس', 'کافه', 'رز' );
    }

    /**
     * Register style.
     */
    public function get_style_depends(): array{
        return array("sp-demo-03-style" );
    }
    /**
     * Register script.
     */
    public function get_script_depends(): array{
        return array( 'sp-demo-03-script' );
    }

    /* =====================================================================
     *  کنترل‌ها
     * ===================================================================== */

    protected function register_controls() {

        /* ---------- 1) هدر سکشن ---------- */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => 'هدر سکشن',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'   => 'متن Eyebrow',
                'type'    => Controls_Manager::TEXT,
                'default' => 'تماس با ما',
            )
        );

        $this->add_control(
            'eyebrow_dot_enabled',
            array(
                'label'        => 'نمایش نقطه تزئینی کنار Eyebrow',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'eyebrow_gold',
            array(
                'label'        => 'استفاده از استایل طلایی (iv-eyebrow-gold)',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'section_title',
            array(
                'label'       => 'عنوان سکشن (H2)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'اطلاعات تماس کافه رُز',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-contact-h',
            )
        );

        $this->add_control(
            'title_light',
            array(
                'label'        => 'استایل روشن عنوان (iv-light)',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => 'در طرح اصلی این سکشن روی پس‌زمینه تیره قرار دارد و عنوان روشن است.',
            )
        );

        $this->add_control(
            'section_sub',
            array(
                'label'       => 'زیرعنوان سکشن',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'همه‌ی اطلاعات این بخش نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
                'label_block' => true,
            )
        );

        $this->add_control(
            'sub_light',
            array(
                'label'        => 'استایل روشن زیرعنوان (iv-light)',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'head_center',
            array(
                'label'        => 'وسط‌چین کردن هدر سکشن',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ---------- 2) دفاتر / کارت‌های اطلاعات تماس (Repeater) ---------- */
        $this->start_controls_section(
            'section_offices',
            array(
                'label' => 'کارت‌های اطلاعات تماس',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $office_rep = new Repeater();

        $office_rep->add_control(
            'office_city',
            array(
                'label'   => 'عنوان بالایی (City)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $office_rep->add_control(
            'office_country',
            array(
                'label'   => 'زیرعنوان (Country)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $office_rep->add_control(
            'office_addr',
            array(
                'label'       => 'متن آدرس/جزئیات',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => '',
                'description' => 'می‌توانید از تگ <br> برای شکست خط استفاده کنید.',
            )
        );

        $office_rep->add_control(
            'office_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '.08s',
                'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .08s',
            )
        );

        $this->add_control(
            'offices',
            array(
                'label'       => 'کارت‌ها',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $office_rep->get_controls(),
                'default'     => array(
                    array(
                        'office_city'    => 'نشانی کافه',
                        'office_country' => 'تهران',
                        'office_addr'    => 'تهران، خیابان ولیعصر، خیابان نمونه، کافه رُز <br>(نشانی نمونه)',
                        'office_delay'   => '.0s',
                    ),
                    array(
                        'office_city'    => 'تلفن رزرو',
                        'office_country' => 'پاسخ‌گویی رزرو',
                        'office_addr'    => '۰۲۱-۱۲۳۴۵۶۷۸ (شماره‌ی نمونه) <br>در ساعات فعالیت پاسخ می‌دهیم',
                        'office_delay'   => '.08s',
                    ),
                    array(
                        'office_city'    => 'ساعات فعالیت',
                        'office_country' => 'همه‌روزه',
                        'office_addr'    => '۹ صبح تا ۱۱ شب <br>(ساعات نمونه)',
                        'office_delay'   => '.16s',
                    ),
                ),
                'title_field' => '{{{ office_city }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 3) کانال‌های ارتباطی (Repeater) ---------- */
        $this->start_controls_section(
            'section_channels',
            array(
                'label' => 'کانال‌های ارتباطی',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $channel_rep = new Repeater();

        $channel_rep->add_control(
            'channel_icon',
            array(
                'label'   => 'آیکون کانال',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-phone-alt',
                    'library' => 'fa-solid',
                ),
            )
        );

        $channel_rep->add_control(
            'channel_title',
            array(
                'label'   => 'عنوان کانال',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $channel_rep->add_control(
            'channel_value',
            array(
                'label'   => 'مقدار نمایشی (زیرعنوان)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $channel_rep->add_control(
            'channel_link',
            array(
                'label'       => 'لینک کانال',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '' ),
                'label_block' => true,
                'description' => 'مثال: tel:02112345678 ، mailto:info@site.com ، https://instagram.com/...',
            )
        );

        $channel_rep->add_control(
            'channel_contact_type',
            array(
                'label'       => 'نوع data-iv-contact (اختیاری)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'برای هماهنگی با اسکریپت پروژه (مثلاً phone). در صورت خالی بودن، ویژگی داده‌ای اضافه نمی‌شود.',
            )
        );

        $channel_rep->add_control(
            'channel_contact_value_key',
            array(
                'label'       => 'کلید data-iv-contact-value (اختیاری)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'مثلاً phone. اگر پر شود، روی span مقدار نمایشی ویژگی data-iv-contact-value اضافه می‌شود.',
            )
        );

        $channel_rep->add_control(
            'channel_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '.08s',
                'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .08s',
            )
        );

        $this->add_control(
            'channels',
            array(
                'label'       => 'کانال‌ها',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $channel_rep->get_controls(),
                'default'     => array(
                    array(
                        'channel_icon'              => array(
                            'value'   => 'fas fa-phone-alt',
                            'library' => 'fa-solid',
                        ),
                        'channel_title'             => 'تماس تلفنی',
                        'channel_value'             => '۰۲۱-۱۲۳۴۵۶۷۸',
                        'channel_link'              => array( 'url' => 'tel:02112345678' ),
                        'channel_contact_type'      => 'phone',
                        'channel_contact_value_key' => 'phone',
                        'channel_delay'             => '.0s',
                    ),
                    array(
                        'channel_icon'              => array(
                            'value'   => 'far fa-envelope',
                            'library' => 'fa-regular',
                        ),
                        'channel_title'             => 'ایمیل',
                        'channel_value'             => 'info@caferose.example',
                        'channel_link'              => array( 'url' => 'mailto:info@caferose.example' ),
                        'channel_contact_type'      => '',
                        'channel_contact_value_key' => '',
                        'channel_delay'             => '.08s',
                    ),
                    array(
                        'channel_icon'              => array(
                            'value'   => 'fab fa-instagram',
                            'library' => 'fa-brands',
                        ),
                        'channel_title'             => 'اینستاگرام',
                        'channel_value'             => '@caferose',
                        'channel_link'              => array( 'url' => 'https://instagram.com/caferose.example' ),
                        'channel_contact_type'      => '',
                        'channel_contact_value_key' => '',
                        'channel_delay'             => '.16s',
                    ),
                ),
                'title_field' => '{{{ channel_title }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 4) استایل هدر سکشن ---------- */
        $this->start_controls_section(
            'section_style_head',
            array(
                'label' => 'استایل هدر سکشن',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => 'رنگ متن Eyebrow',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => 'رنگ نقطه تزئینی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_size',
            array(
                'label'      => 'اندازه فونت Eyebrow',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_weight',
            array(
                'label'     => 'وزن فونت Eyebrow',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '300' => '300',
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label'     => 'رنگ عنوان سکشن',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'title_size',
            array(
                'label'      => 'اندازه فونت عنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 18, 'max' => 64 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_weight',
            array(
                'label'     => 'وزن فونت عنوان',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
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

        $this->add_control(
            'sub_color',
            array(
                'label'     => 'رنگ زیرعنوان سکشن',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'sub_size',
            array(
                'label'      => 'اندازه فونت زیرعنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 5) استایل کارت‌های اطلاعات ---------- */
        $this->start_controls_section(
            'section_style_offices',
            array(
                'label' => 'استایل کارت‌های اطلاعات',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'office_bg',
            array(
                'label'     => 'پس‌زمینه کارت',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_padding',
            array(
                'label'      => 'فاصله داخلی کارت',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_city_color',
            array(
                'label'     => 'رنگ عنوان بالایی (City)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-city' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_city_size',
            array(
                'label'      => 'اندازه فونت عنوان بالایی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-city' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_country_color',
            array(
                'label'     => 'رنگ زیرعنوان (Country)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-country' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_country_size',
            array(
                'label'      => 'اندازه فونت زیرعنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 20 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-country' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_addr_color',
            array(
                'label'     => 'رنگ متن آدرس',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-addr' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_addr_size',
            array(
                'label'      => 'اندازه فونت آدرس',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-office-addr' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'office_addr_line_height',
            array(
                'label'     => 'ارتفاع خط آدرس',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1.2, 'max' => 3, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-office-addr' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 6) استایل کانال‌ها ---------- */
        $this->start_controls_section(
            'section_style_channels',
            array(
                'label' => 'استایل کانال‌های ارتباطی',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'channel_bg',
            array(
                'label'     => 'پس‌زمینه کانال',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_hover_bg',
            array(
                'label'     => 'پس‌زمینه کانال در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_radius',
            array(
                'label'      => 'گردی گوشه کانال',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_padding',
            array(
                'label'      => 'فاصله داخلی کانال',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_icon_color',
            array(
                'label'     => 'رنگ آیکون کانال',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel svg, {{WRAPPER}} .iv-channel i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_icon_size',
            array(
                'label'      => 'اندازه آیکون کانال',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 48 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel svg, {{WRAPPER}} .iv-channel i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_title_color',
            array(
                'label'     => 'رنگ عنوان کانال',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_title_size',
            array(
                'label'      => 'اندازه فونت عنوان کانال',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel-txt b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_value_color',
            array(
                'label'     => 'رنگ مقدار نمایشی کانال',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-channel-txt span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'channel_value_size',
            array(
                'label'      => 'اندازه فونت مقدار نمایشی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channel-txt span' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 7) چیدمان و واکنش‌گرا ---------- */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'offices_gap',
            array(
                'label'      => 'فاصله بین کارت‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-contact-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'offices_columns',
            array(
                'label'     => 'تعداد ستون‌های کارت‌ها',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '1' => '۱ ستون',
                    '2' => '۲ ستون',
                    '3' => '۳ ستون',
                    '4' => '۴ ستون',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-contact-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr)) !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channels_gap',
            array(
                'label'      => 'فاصله بین کانال‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-channels' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'channels_direction',
            array(
                'label'   => 'جهت چیدمان کانال‌ها',
                'type'    => Controls_Manager::SELECT,
                'options' => array(
                    'row'    => 'افقی (Row)',
                    'column' => 'عمودی (Column)',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-channels' => 'flex-direction: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /* =====================================================================
     *  ابزار کمکی
     * ===================================================================== */

    /**
     * رندر آیکون با Icons_Manager.
     *
     * @param array  $icon     آیکون.
     * @param array  $attrs    ویژگی‌های اضافی.
     * @param string $fallback آیکون جایگزین.
     * @return string
     */
    protected function render_icon( $icon, $attrs = array(), $fallback = '' ) {
        if ( ! empty( $icon['value'] ) ) {
            ob_start();
            Icons_Manager::render_icon( $icon, $attrs );
            return ob_get_clean();
        }

        if ( $fallback ) {
            $library = 0 === strpos( $fallback, 'fab ' ) ? 'fa-brands' : ( 0 === strpos( $fallback, 'far ' ) ? 'fa-regular' : 'fa-solid' );
            $fi = array(
                'value'   => $fallback,
                'library' => $library,
            );
            ob_start();
            Icons_Manager::render_icon( $fi, $attrs );
            return ob_get_clean();
        }

        return '';
    }

    /* =====================================================================
     *  رندر
     * ===================================================================== */

    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text     = isset( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $eyebrow_dot      = isset( $settings['eyebrow_dot_enabled'] ) && 'yes' === $settings['eyebrow_dot_enabled'];
        $eyebrow_gold     = isset( $settings['eyebrow_gold'] ) && 'yes' === $settings['eyebrow_gold'];
        $section_title    = isset( $settings['section_title'] ) ? $settings['section_title'] : '';
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-contact-h';
        $title_light      = isset( $settings['title_light'] ) && 'yes' === $settings['title_light'];
        $section_sub      = isset( $settings['section_sub'] ) ? $settings['section_sub'] : '';
        $sub_light        = isset( $settings['sub_light'] ) && 'yes' === $settings['sub_light'];
        $head_center      = isset( $settings['head_center'] ) && 'yes' === $settings['head_center'];

        $offices  = isset( $settings['offices'] ) && is_array( $settings['offices'] ) ? $settings['offices'] : array();
        $channels = isset( $settings['channels'] ) && is_array( $settings['channels'] ) ? $settings['channels'] : array();

        $head_classes = 'iv-section-head iv-reveal';
        if ( $head_center ) {
            $head_classes .= ' iv-center';
        }

        $title_classes = 'iv-section-title';
        if ( $title_light ) {
            $title_classes .= ' iv-light';
        }

        $sub_classes = 'iv-section-sub';
        if ( $sub_light ) {
            $sub_classes .= ' iv-light';
        }

        $eyebrow_classes = 'iv-eyebrow';
        if ( $eyebrow_gold ) {
            $eyebrow_classes .= ' iv-eyebrow-gold';
        }
        ?>
        <div class="iv-band" id="iv-contact-band">
            <section class="iv-section" id="iv-contact" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
                <div class="iv-container">
                    <div class="<?php echo esc_attr( $head_classes ); ?>">
						<span class="<?php echo esc_attr( $eyebrow_classes ); ?>">
							<?php if ( $eyebrow_dot ) : ?>
                                <span class="iv-dot"></span>
                            <?php endif; ?>
							<span><?php echo esc_html( $eyebrow_text ); ?></span>
						</span>
                        <h2 class="<?php echo esc_attr( $title_classes ); ?>" id="<?php echo esc_attr( $section_title_id ); ?>">
                            <?php echo esc_html( $section_title ); ?>
                        </h2>
                        <?php if ( $section_sub ) : ?>
                            <p class="<?php echo esc_attr( $sub_classes ); ?>"><?php echo esc_html( $section_sub ); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php if ( ! empty( $offices ) ) : ?>
                        <div class="iv-contact-grid" id="iv-offices">
                            <?php foreach ( $offices as $office ) : ?>
                                <?php
                                $delay = ! empty( $office['office_delay'] ) ? $office['office_delay'] : '.08s';
                                $city    = isset( $office['office_city'] ) ? $office['office_city'] : '';
                                $country = isset( $office['office_country'] ) ? $office['office_country'] : '';
                                $addr    = isset( $office['office_addr'] ) ? $office['office_addr'] : '';
                                ?>
                                <div class="iv-office iv-reveal" style="--d:<?php echo esc_attr( $delay ); ?>">
                                    <div class="iv-office-city"><?php echo esc_html( $city ); ?></div>
                                    <div class="iv-office-country"><?php echo esc_html( $country ); ?></div>
                                    <p class="iv-office-addr"><?php echo wp_kses( $addr, array( 'br' => array() ) ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $channels ) ) : ?>
                        <div class="iv-channels" id="iv-channels">
                            <?php foreach ( $channels as $channel ) : ?>
                                <?php
                                $delay = ! empty( $channel['channel_delay'] ) ? $channel['channel_delay'] : '.08s';
                                $c_title = isset( $channel['channel_title'] ) ? $channel['channel_title'] : '';
                                $c_value = isset( $channel['channel_value'] ) ? $channel['channel_value'] : '';

                                $c_link = isset( $channel['channel_link'] ) ? $channel['channel_link'] : array();
                                $c_url  = ! empty( $c_link['url'] ) ? $c_link['url'] : '';
                                $c_attrs = '';
                                if ( ! empty( $c_link['is_external'] ) ) {
                                    $c_attrs .= ' target="_blank"';
                                }
                                if ( ! empty( $c_link['nofollow'] ) ) {
                                    $c_attrs .= ' rel="nofollow"';
                                }

                                $c_type = isset( $channel['channel_contact_type'] ) ? trim( (string) $channel['channel_contact_type'] ) : '';
                                $c_vkey = isset( $channel['channel_contact_value_key'] ) ? trim( (string) $channel['channel_contact_value_key'] ) : '';

                                $c_icon = $this->render_icon(
                                    isset( $channel['channel_icon'] ) ? $channel['channel_icon'] : array(),
                                    array( 'aria-hidden' => 'true' ),
                                    'fas fa-link'
                                );
                                ?>
                                <a class="iv-channel iv-reveal" style="--d:<?php echo esc_attr( $delay ); ?>" href="<?php echo esc_url( $c_url ); ?>"<?php echo $c_attrs; // phpcs:ignore ?> data-iv-contact="<?php echo esc_attr( $c_type ); ?>">
                                    <?php echo $c_icon; // phpcs:ignore ?>
                                    <span class="iv-channel-txt">
										<b><?php echo esc_html( $c_title ); ?></b>
										<span<?php echo $c_vkey ? ' data-iv-contact-value="' . esc_attr( $c_vkey ) . '"' : ''; ?>>
											<?php echo esc_html( $c_value ); ?>
										</span>
									</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        <?php
    }
}