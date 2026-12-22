<?php
/**
 * Elementor Widget: Soledad-plus Footer
 *
 * @package soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Footer_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-footer';
    }

    public function get_title() {
        return __( ' فوتر دنتال پلاس', 'iv-landing' );
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'footer', 'فوتر', 'پاورقی', 'iv', 'landing' );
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
         * 1) محتوا: برند (لوگو + نام + توضیح)
         * ========================================================= */
        $this->start_controls_section(
            'section_brand',
            array(
                'label' => __( 'برند', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'brand_mark_source',
            array(
                'label'   => __( 'منبع نشان (Mark)', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => array(
                    'default' => __( 'SVG پیش‌فرض طرح', 'iv-landing' ),
                    'custom'  => __( 'SVG سفارشی', 'iv-landing' ),
                    'image'   => __( 'تصویر سفارشی', 'iv-landing' ),
                ),
            )
        );

        $this->add_control(
            'brand_mark_svg',
            array(
                'label'       => __( 'کد SVG سفارشی', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'rows'        => 10,
                'condition'   => array( 'brand_mark_source' => 'custom' ),
                'description' => __( 'فقط تگ‌های مجاز SVG پذیرفته می‌شوند.', 'iv-landing' ),
            )
        );

        $this->add_control(
            'brand_mark_image',
            array(
                'label'     => __( 'تصویر نشان', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'default'   => array( 'url' => '' ),
                'condition' => array( 'brand_mark_source' => 'image' ),
            )
        );

        $this->add_control(
            'brand_mark_width',
            array(
                'label'      => __( 'عرض نشان', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array(
                    'px' => array( 'min' => 20, 'max' => 120 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}} !important; height: auto !important;',
                ),
            )
        );

        $this->add_control(
            'brand_name',
            array(
                'label'       => __( 'نام برند', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_sub',
            array(
                'label'       => __( 'زیرنام برند', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'DENTAL PLUS',
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_link',
            array(
                'label'       => __( 'لینک برند', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '#iv-hero',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_blurb',
            array(
                'label'       => __( 'متن توضیح برند', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'دنتال پلاس، کلینیک دندانپزشکی مدرن برای حفظ سلامت و زیبایی لبخند شما؛ از مشاوره‌ی اولیه تا پیگیری پس از درمان. (نسخه‌ی نمونه)',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: شبکه‌های اجتماعی
         * ========================================================= */
        $this->start_controls_section(
            'section_social',
            array(
                'label' => __( 'شبکه‌های اجتماعی', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $social_repeater = new \Elementor\Repeater();

        $social_repeater->add_control(
            'social_icon',
            array(
                'label'            => __( 'آیکون', 'iv-landing' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'social_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-phone',
                    'library' => 'fa-solid',
                ),
            )
        );

        $social_repeater->add_control(
            'social_link',
            array(
                'label'       => __( 'لینک', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $social_repeater->add_control(
            'social_aria_label',
            array(
                'label'       => __( 'aria-label', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $social_repeater->add_control(
            'social_data_attr',
            array(
                'label'       => __( 'مقدار data-iv-contact (اختیاری)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $this->add_control(
            'socials',
            array(
                'label'   => __( 'شبکه‌های اجتماعی', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $social_repeater->get_controls(),
                'default' => array(
                    array(
                        'social_icon'       => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'social_link'       => array( 'url' => 'tel:+985130000000' ),
                        'social_aria_label' => 'تماس تلفنی',
                        'social_data_attr'  => 'phone',
                    ),
                    array(
                        'social_icon'       => array( 'value' => 'fab fa-whatsapp', 'library' => 'fa-brands' ),
                        'social_link'       => array( 'url' => 'https://wa.me/985130000000', 'is_external' => true, 'nofollow' => true ),
                        'social_aria_label' => 'واتساپ',
                        'social_data_attr'  => 'whatsapp',
                    ),
                    array(
                        'social_icon'       => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'social_link'       => array( 'url' => 'mailto:info@example.ir' ),
                        'social_aria_label' => 'ایمیل',
                        'social_data_attr'  => '',
                    ),
                ),
                'title_field' => '{{{ social_aria_label }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: ستون‌های لینک (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_columns',
            array(
                'label' => __( 'ستون‌های لینک', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $col_repeater = new \Elementor\Repeater();

        $col_repeater->add_control(
            'col_title',
            array(
                'label'       => __( 'عنوان ستون', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $col_repeater->add_control(
            'col_items',
            array(
                'label'       => __( 'آیتم‌ها (هر خط: متن | لینک)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'rows'        => 8,
                'label_block' => true,
                'description' => __( 'هر خط یک آیتم. فرمت: متن لینک | آدرس لینک. مثال: خدمات | #iv-services', 'iv-landing' ),
            )
        );

        $this->add_control(
            'columns',
            array(
                'label'   => __( 'ستون‌های لینک', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $col_repeater->get_controls(),
                'default' => array(
                    array(
                        'col_title' => 'دسترسی سریع',
                        'col_items' => "خدمات | #iv-services\nپزشکان | #iv-doctors\nگالری | #iv-gallery\nدرباره کلینیک | #iv-about\nرزرو نوبت | #iv-booking\nتماس با ما | #iv-contact\nاینستاگرام | https://instagram.com/dentalplus.example",
                    ),
                    array(
                        'col_title' => 'خدمات',
                        'col_items' => "ایمپلنت دندان | #iv-services\nلمینت و کامپوزیت | #iv-services\nارتودنسی | #iv-services\nبلیچینگ دندان | #iv-services\nدرمان ریشه | #iv-services\nترمیم و جرم‌گیری | #iv-services",
                    ),
                ),
                'title_field' => '{{{ col_title }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) محتوا: ستون آدرس دفتر
         * ========================================================= */
        $this->start_controls_section(
            'section_contact_col',
            array(
                'label' => __( 'ستون آدرس دفتر', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'contact_col_title',
            array(
                'label'       => __( 'عنوان ستون', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آدرس دفتر',
                'label_block' => true,
            )
        );

        $contact_repeater = new \Elementor\Repeater();

        $contact_repeater->add_control(
            'contact_icon',
            array(
                'label'            => __( 'آیکون', 'iv-landing' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'contact_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-map-marker-alt',
                    'library' => 'fa-solid',
                ),
            )
        );

        $contact_repeater->add_control(
            'contact_text',
            array(
                'label'       => __( 'متن', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $contact_repeater->add_control(
            'contact_data_attr',
            array(
                'label'       => __( 'data-iv-contact-value (اختیاری)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $this->add_control(
            'contact_items',
            array(
                'label'   => __( 'آیتم‌های ستون آدرس', 'iv-landing' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $contact_repeater->get_controls(),
                'default' => array(
                    array(
                        'contact_icon'      => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ),
                        'contact_text'      => 'دفتر کلینیک — تهران، خیابان ولیعصر، ساختمان پزشکی دنتال پلاس (نشانی نمونه)',
                        'contact_data_attr' => '',
                    ),
                    array(
                        'contact_icon'      => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ),
                        'contact_text'      => 'ساعات کاری — شنبه تا چهارشنبه ۹ تا ۲۰؛ پنجشنبه ۹ تا ۱۵ (ساعات نمونه)',
                        'contact_data_attr' => '',
                    ),
                    array(
                        'contact_icon'      => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'contact_text'      => '+98 51 3000 0000',
                        'contact_data_attr' => 'phone',
                    ),
                    array(
                        'contact_icon'      => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'contact_text'      => 'info@example.ir',
                        'contact_data_attr' => 'email',
                    ),
                ),
                'title_field' => '{{{ contact_text }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) محتوا: نوار پایین (Copyright)
         * ========================================================= */
        $this->start_controls_section(
            'section_bottom',
            array(
                'label' => __( 'نوار پایین (Copyright)', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'copyright_text',
            array(
                'label'       => __( 'متن کپی‌رایت (قبل از نام برند)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '© ۱۴۰۵',
                'label_block' => true,
            )
        );

        $this->add_control(
            'copyright_brand',
            array(
                'label'       => __( 'نام برند در کپی‌رایت', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'copyright_after',
            array(
                'label'       => __( 'متن بعد از نام برند', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '— تمامی حقوق محفوظ است.',
                'label_block' => true,
            )
        );

        $this->add_control(
            'sample_text',
            array(
                'label'       => __( 'متن نمونه (پایین فوتر)', 'iv-landing' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اطلاعات تماس و نشانی‌ها در این نسخه نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: فوتر (کلی)
         * ========================================================= */
        $this->start_controls_section(
            'style_footer',
            array(
                'label' => __( 'فوتر', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'footer_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه فوتر', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'footer_padding',
            array(
                'label'      => __( 'پدینگ فوتر', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: برند (نام و زیرنام)
         * ========================================================= */
        $this->start_controls_section(
            'style_brand',
            array(
                'label' => __( 'برند', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'brand_name_color',
            array(
                'label'     => __( 'رنگ نام برند', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-name' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_sub_color',
            array(
                'label'     => __( 'رنگ زیرنام برند', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mark_fg_color',
            array(
                'label'     => __( 'رنگ نشان (fg)', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-mark' => '--iv-mark-fg: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mark_bg_color',
            array(
                'label'     => __( 'رنگ پس‌زمینه نشان (bg)', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-mark' => '--iv-mark-bg: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'blurb_color',
            array(
                'label'     => __( 'رنگ متن توضیح برند', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-blurb' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'blurb_font_size',
            array(
                'label'      => __( 'اندازه فونت توضیح برند', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-blurb' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: شبکه‌های اجتماعی
         * ========================================================= */
        $this->start_controls_section(
            'style_social',
            array(
                'label' => __( 'شبکه‌های اجتماعی', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'social_color',
            array(
                'label'     => __( 'رنگ آیکون', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_hover_color',
            array(
                'label'     => __( 'رنگ آیکون در Hover', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_bg',
            array(
                'label'     => __( 'پس‌زمینه دکمه', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'social_icon_size',
            array(
                'label'      => __( 'اندازه آیکون', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 32 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-social a svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-footer-social a i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: عنوان ستون‌ها
         * ========================================================= */
        $this->start_controls_section(
            'style_col_titles',
            array(
                'label' => __( 'عنوان ستون‌ها', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'col_title_color',
            array(
                'label'     => __( 'رنگ عنوان ستون', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'col_title_font_size',
            array(
                'label'      => __( 'اندازه فونت عنوان ستون', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 26 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-col h3' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: لینک‌های فوتر
         * ========================================================= */
        $this->start_controls_section(
            'style_links',
            array(
                'label' => __( 'لینک‌ها', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'link_color',
            array(
                'label'     => __( 'رنگ لینک', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul li a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'link_hover_color',
            array(
                'label'     => __( 'رنگ لینک در Hover', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul li a:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'link_font_size',
            array(
                'label'      => __( 'اندازه فونت لینک', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-col ul li a' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'link_gap',
            array(
                'label'      => __( 'فاصله بین لینک‌ها', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 40 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-col ul li' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 11) استایل: ستون آدرس دفتر
         * ========================================================= */
        $this->start_controls_section(
            'style_contact_col',
            array(
                'label' => __( 'ستون آدرس دفتر', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'contact_text_color',
            array(
                'label'     => __( 'رنگ متن', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'contact_icon_color',
            array(
                'label'     => __( 'رنگ آیکون', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li svg' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-footer-contact li i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'contact_font_size',
            array(
                'label'      => __( 'اندازه فونت متن', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-contact li span' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 12) استایل: نوار پایین (Copyright)
         * ========================================================= */
        $this->start_controls_section(
            'style_bottom',
            array(
                'label' => __( 'نوار پایین (Copyright)', 'iv-landing' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'bottom_color',
            array(
                'label'     => __( 'رنگ متن کپی‌رایت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-bottom' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'bottom_brand_color',
            array(
                'label'     => __( 'رنگ نام برند در کپی‌رایت', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-bottom b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'sample_color',
            array(
                'label'     => __( 'رنگ متن نمونه', 'iv-landing' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-sample' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'bottom_font_size',
            array(
                'label'      => __( 'اندازه فونت نوار پایین', 'iv-landing' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 18 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-bottom' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * دریافت فهرست‌های ثبت‌شده در وردپرس (در صورت نیاز در آینده)
     * (در این ویجت استفاده نشده چون لینک‌ها در Repeater هستند)
     */

    /**
     * پاک‌سازی امن SVG سفارشی
     */
    protected function sanitize_svg( $svg ) {
        if ( empty( $svg ) ) {
            return '';
        }

        $allowed_tags = array(
            'svg'        => array(
                'xmlns'        => true,
                'viewbox'      => true,
                'width'        => true,
                'height'       => true,
                'fill'         => true,
                'stroke'       => true,
                'class'        => true,
                'aria-hidden'  => true,
                'focusable'    => true,
                'role'         => true,
                'preserveaspectratio' => true,
            ),
            'g'          => array( 'fill' => true, 'stroke' => true, 'class' => true, 'opacity' => true, 'transform' => true ),
            'path'       => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'opacity' => true ),
            'circle'     => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'opacity' => true ),
            'rect'       => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'opacity' => true ),
            'line'       => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true ),
            'polyline'   => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
            'polygon'    => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
            'ellipse'    => array( 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
            'defs'       => array(),
            'lineargradient' => array( 'id' => true, 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ),
            'radialgradient' => array( 'id' => true, 'cx' => true, 'cy' => true, 'r' => true ),
            'stop'       => array( 'offset' => true, 'stop-color' => true, 'stop-opacity' => true ),
            'title'      => array(),
            'desc'       => array(),
        );

        $svg = preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $svg );
        $svg = preg_replace( '#<foreignObject\b[^>]*>.*?</foreignObject>#is', '', $svg );
        $svg = preg_replace( '#<iframe\b[^>]*>.*?</iframe>#is', '', $svg );
        $svg = preg_replace( '#<object\b[^>]*>.*?</object>#is', '', $svg );
        $svg = preg_replace( '#<embed\b[^>]*>.*?</embed>#is', '', $svg );

        $clean = wp_kses( $svg, $allowed_tags );
        $clean = preg_replace( '/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean );
        $clean = preg_replace( '/javascript\s*:/i', '', $clean );

        return $clean;
    }

    /**
     * پردازش خطوط "متن | لینک" به آرایه
     */
    protected function parse_items( $raw ) {
        if ( empty( $raw ) ) {
            return array();
        }
        $lines = preg_split( '/\r\n|\r|\n/', $raw );
        $items = array();
        foreach ( $lines as $line ) {
            $line = trim( $line );
            if ( '' === $line ) {
                continue;
            }
            $parts = explode( '|', $line, 2 );
            $text  = trim( $parts[0] );
            $url   = isset( $parts[1] ) ? trim( $parts[1] ) : '';
            if ( '' === $text ) {
                continue;
            }
            $items[] = array( 'text' => $text, 'url' => $url );
        }
        return $items;
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // ----- لوگو (Mark) -----
        $mark_html = '';
        if ( 'custom' === $settings['brand_mark_source'] && ! empty( $settings['brand_mark_svg'] ) ) {
            $mark_html = $this->sanitize_svg( $settings['brand_mark_svg'] );
        } elseif ( 'image' === $settings['brand_mark_source'] && ! empty( $settings['brand_mark_image']['url'] ) ) {
            $mark_html = sprintf(
                '<img class="iv-brand-mark" src="%s" alt="" aria-hidden="true" />',
                esc_url( $settings['brand_mark_image']['url'] )
            );
        }
        if ( empty( $mark_html ) ) {
            $mark_html = '<svg class="iv-brand-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
                <rect x="1" y="1" width="62" height="62" rx="15" fill="var(--iv-mark-bg)" stroke="var(--iv-mark-fg)" stroke-opacity=".55" stroke-width="1.5"/>
                <path d="M22 44c-3.5-1.8-5.5-5-5.5-9.5 0-3 .8-5.6 2.2-8.2 1-1.9 1.6-4 1.7-6.3l4.6 2.6c1.6.9 3.5.9 5.1 0l4.6-2.6c.1 2.3.7 4.4 1.7 6.3 1.4 2.6 2.2 5.2 2.2 8.2 0 4.5-2 7.7-5.5 9.5-2.5 1.3-4.4 3.2-5.5 5.6-1.1-2.4-3-4.3-5.6-5.6z" fill="none" stroke="var(--iv-mark-fg)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" opacity=".9"/>
                <circle cx="32" cy="16" r="2.2" fill="var(--iv-mark-fg)"/>
            </svg>';
        }

        // ----- لینک برند -----
        $brand_url      = ! empty( $settings['brand_link']['url'] ) ? $settings['brand_link']['url'] : '#iv-hero';
        $brand_target   = ! empty( $settings['brand_link']['is_external'] ) ? ' target="_blank"' : '';
        $brand_nofollow = ! empty( $settings['brand_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        ?>
        <footer class="iv-footer">
            <div class="iv-hairline-gold"></div>
            <div class="iv-container iv-footer-inner">
                <div class="iv-footer-grid">
                    <div class="iv-footer-col iv-footer-brand">
                        <a href="<?php echo esc_url( $brand_url ); ?>" class="iv-brand"<?php echo $brand_target . $brand_nofollow; ?>>
                            <?php echo $mark_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                            <span class="iv-brand-text">
                                <span class="iv-brand-name"><?php echo esc_html( $settings['brand_name'] ); ?></span>
                                <span class="iv-brand-sub"><?php echo esc_html( $settings['brand_sub'] ); ?></span>
                            </span>
                        </a>
                        <p class="iv-footer-blurb"><?php echo esc_html( $settings['brand_blurb'] ); ?></p>
                        <div class="iv-footer-social">
                            <?php
                            if ( ! empty( $settings['socials'] ) && is_array( $settings['socials'] ) ) {
                                foreach ( $settings['socials'] as $item ) {
                                    $s_url      = ! empty( $item['social_link']['url'] ) ? $item['social_link']['url'] : '#';
                                    $s_target   = ! empty( $item['social_link']['is_external'] ) ? ' target="_blank"' : '';
                                    $s_nofollow = ! empty( $item['social_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                                    $s_aria     = ! empty( $item['social_aria_label'] ) ? $item['social_aria_label'] : '';
                                    $s_data     = ! empty( $item['social_data_attr'] ) ? ' data-iv-contact="' . esc_attr( $item['social_data_attr'] ) . '"' : '';
                                    ?>
                                    <a href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_target . $s_nofollow . $s_data; ?> aria-label="<?php echo esc_attr( $s_aria ); ?>">
                                        <?php
                                        if ( ! empty( $item['social_icon'] ) && is_array( $item['social_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['social_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        }
                                        ?>
                                    </a>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <?php
                    // ستون‌های لینک
                    if ( ! empty( $settings['columns'] ) && is_array( $settings['columns'] ) ) {
                        foreach ( $settings['columns'] as $col ) {
                            $items = $this->parse_items( $col['col_items'] );
                            ?>
                            <div class="iv-footer-col">
                                <h3><?php echo esc_html( $col['col_title'] ); ?></h3>
                                <ul>
                                    <?php foreach ( $items as $item ) : ?>
                                        <li>
                                            <?php if ( ! empty( $item['url'] ) ) : ?>
                                                <a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a>
                                            <?php else : ?>
                                                <span><?php echo esc_html( $item['text'] ); ?></span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php
                        }
                    }
                    ?>

                    <div class="iv-footer-col">
                        <h3><?php echo esc_html( $settings['contact_col_title'] ); ?></h3>
                        <ul class="iv-footer-contact">
                            <?php
                            if ( ! empty( $settings['contact_items'] ) && is_array( $settings['contact_items'] ) ) {
                                foreach ( $settings['contact_items'] as $item ) {
                                    $data_attr = ! empty( $item['contact_data_attr'] ) ? ' data-iv-contact-value="' . esc_attr( $item['contact_data_attr'] ) . '"' : '';
                                    ?>
                                    <li>
                                        <?php
                                        if ( ! empty( $item['contact_icon'] ) && is_array( $item['contact_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['contact_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        }
                                        ?>
                                        <span<?php echo $data_attr; ?>><?php echo esc_html( $item['contact_text'] ); ?></span>
                                    </li>
                                    <?php
                                }
                            }
                            ?>
                        </ul>
                    </div>
                </div>

                <div class="iv-footer-bottom">
                    <div>
                        <?php echo esc_html( $settings['copyright_text'] ); ?>
                        <b><?php echo esc_html( $settings['copyright_brand'] ); ?></b>
                        <?php echo esc_html( $settings['copyright_after'] ); ?>
                    </div>
                    <?php if ( ! empty( $settings['sample_text'] ) ) : ?>
                        <div class="iv-footer-sample"><?php echo esc_html( $settings['sample_text'] ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
        <?php
    }
}