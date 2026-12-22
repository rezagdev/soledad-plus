<?php
/**
 * Elementor Widget: IV Header (Desktop + Mobile Menu)
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Header_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-header';
    }

    public function get_title() {
        return __( 'هدر دنتال پلاس ', 'iv-landing' );
    }

    public function get_icon() {
        return 'eicon-header';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'header', 'menu', 'navigation', 'هدر', 'منو', 'iv' );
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
         * 1) محتوا: لوگو / برند
         * ========================================================= */
        $this->start_controls_section(
                'section_brand',
                array(
                        'label' => __( 'لوگو / برند', 'iv-landing' ),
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
                        'description' => __( 'فقط تگ‌های مجاز SVG پذیرفته می‌شوند (script و foreignObject حذف می‌شوند).', 'iv-landing' ),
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
                                '{{WRAPPER}} .iv-header-inner .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}} !important; height: auto !important;',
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
                'brand_aria_label',
                array(
                        'label'       => __( 'برچسب دسترس‌پذیری (aria-label)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'دنتال پلاس — خانه',
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: منوی ناوبری (وردپرس)
         * ========================================================= */
        $this->start_controls_section(
                'section_nav',
                array(
                        'label' => __( 'منوی ناوبری', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $menus = $this->get_available_menus();

        if ( ! empty( $menus ) ) {
            $this->add_control(
                    'nav_menu',
                    array(
                            'label'        => __( 'انتخاب فهرست', 'iv-landing' ),
                            'type'         => \Elementor\Controls_Manager::SELECT,
                            'options'      => $menus,
                            'default'      => array_key_first( $menus ),
                            'label_block'  => true,
                            'save_as_term' => true,
                            'description'  => __( 'منوی دسکتاپ و موبایل هر دو از این فهرست تغذیه می‌شوند. مدیریت آیتم‌ها در «نمایش > فهرست‌ها» انجام می‌شود.', 'iv-landing' ),
                    )
            );
        } else {
            $this->add_control(
                    'nav_menu_notice',
                    array(
                            'type'            => \Elementor\Controls_Manager::RAW_HTML,
                            'raw'             => sprintf(
                                    __( 'هیچ فهرستی در وردپرس ثبت نشده است. برای ساخت فهرست به <a href="%s" target="_blank">نمایش > فهرست‌ها</a> بروید.', 'iv-landing' ),
                                    esc_url( admin_url( 'nav-menus.php' ) )
                            ),
                            'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
                    )
            );
        }

        $this->add_control(
                'nav_depth',
                array(
                        'label'   => __( 'عمق منو', 'iv-landing' ),
                        'type'    => \Elementor\Controls_Manager::NUMBER,
                        'min'     => 1,
                        'max'     => 5,
                        'default' => 2,
                )
        );

        $this->add_control(
                'desktop_aria_label',
                array(
                        'label'       => __( 'aria-label منوی دسکتاپ', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'ناوبری اصلی',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'mobile_aria_label',
                array(
                        'label'       => __( 'aria-label منوی موبایل', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'ناوبری موبایل',
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: دکمه رزرو (هدر)
         * ========================================================= */
        $this->start_controls_section(
                'section_header_cta',
                array(
                        'label' => __( 'دکمه رزرو (هدر)', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'cta_text',
                array(
                        'label'       => __( 'متن دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'رزرو نوبت',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta_link',
                array(
                        'label'       => __( 'لینک دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::URL,
                        'default'     => array(
                                'url'         => '#iv-contact',
                                'is_external' => false,
                                'nofollow'    => false,
                        ),
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta_icon',
                array(
                        'label'            => __( 'آیکون دکمه', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'cta_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-chevron-left',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) محتوا: آیکون‌های هدر
         * ========================================================= */
        $this->start_controls_section(
                'section_header_icons',
                array(
                        'label' => __( 'آیکون‌های هدر', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'theme_sun_icon',
                array(
                        'label'            => __( 'آیکون حالت روشن (خورشید)', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'theme_sun_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-sun',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->add_control(
                'theme_moon_icon',
                array(
                        'label'            => __( 'آیکون حالت تاریک (ماه)', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'theme_moon_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-moon',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->add_control(
                'burger_icon',
                array(
                        'label'            => __( 'آیکون دکمه برگر', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'burger_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-bars',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->add_control(
                'close_icon',
                array(
                        'label'            => __( 'آیکون بستن منوی موبایل', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'close_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-times',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) محتوا: فوتر منوی موبایل
         * ========================================================= */
        $this->start_controls_section(
                'section_mobile_footer',
                array(
                        'label' => __( 'فوتر منوی موبایل', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'phone',
                array(
                        'label'       => __( 'شماره تماس', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => '+985130000000',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'whatsapp',
                array(
                        'label'       => __( 'لینک واتساپ', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'https://wa.me/985130000000',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'email',
                array(
                        'label'       => __( 'ایمیل', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'info@example.ir',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'mmenu_cta_text',
                array(
                        'label'       => __( 'متن دکمه CTA موبایل', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'رزرو نوبت',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'mmenu_cta_link',
                array(
                        'label'       => __( 'لینک دکمه CTA موبایل', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::URL,
                        'default'     => array(
                                'url'         => '#iv-contact',
                                'is_external' => false,
                                'nofollow'    => false,
                        ),
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: هدر
         * ========================================================= */
        $this->start_controls_section(
                'style_header',
                array(
                        'label' => __( 'هدر', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'header_bg',
                array(
                        'label'     => __( 'رنگ پس‌زمینه هدر', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-site-header' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'header_padding',
                array(
                        'label'      => __( 'پدینگ هدر', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-header-inner' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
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

        $this->add_responsive_control(
                'brand_name_font_size',
                array(
                        'label'      => __( 'اندازه فونت نام برند', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 12, 'max' => 40 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-brand-name' => 'font-size: {{SIZE}}{{UNIT}} !important;',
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

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: لینک‌های منوی دسکتاپ
         * ========================================================= */
        $this->start_controls_section(
                'style_nav_links',
                array(
                        'label' => __( 'لینک‌های منو (دسکتاپ)', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'nav_color',
                array(
                        'label'     => __( 'رنگ لینک', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'nav_hover_color',
                array(
                        'label'     => __( 'رنگ لینک در Hover', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-desktop-nav .iv-nav-link:hover' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'nav_font_size',
                array(
                        'label'      => __( 'اندازه فونت لینک', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 26 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'nav_gap',
                array(
                        'label'      => __( 'فاصله بین لینک‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 0, 'max' => 80 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-desktop-nav' => 'gap: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: دکمه رزرو
         * ========================================================= */
        $this->start_controls_section(
                'style_cta',
                array(
                        'label' => __( 'دکمه رزرو', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'cta_bg',
                array(
                        'label'     => __( 'رنگ پس‌زمینه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta_hover_bg',
                array(
                        'label'     => __( 'پس‌زمینه در Hover', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-header-actions .iv-cta-btn:hover' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'cta_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 22 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'cta_padding',
                array(
                        'label'      => __( 'پدینگ', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: دکمه‌های آیکونی
         * ========================================================= */
        $this->start_controls_section(
                'style_icon_buttons',
                array(
                        'label' => __( 'دکمه‌های آیکونی (تم / برگر)', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'icon_btn_color',
                array(
                        'label'     => __( 'رنگ آیکون', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-icon-btn' => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-burger'   => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'icon_btn_hover_color',
                array(
                        'label'     => __( 'رنگ آیکون در Hover', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-icon-btn:hover' => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-burger:hover'   => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'icon_btn_bg',
                array(
                        'label'     => __( 'پس‌زمینه دکمه آیکونی', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-icon-btn' => 'background-color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-burger'   => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'icon_btn_radius',
                array(
                        'label'      => __( 'Border Radius دکمه آیکونی', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-icon-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                                '{{WRAPPER}} .iv-burger'   => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: منوی موبایل
         * ========================================================= */
        $this->start_controls_section(
                'style_mmenu',
                array(
                        'label' => __( 'منوی موبایل', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'mmenu_panel_bg',
                array(
                        'label'     => __( 'پس‌زمینه پنل', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-panel' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'mmenu_backdrop_bg',
                array(
                        'label'     => __( 'رنگ Backdrop', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-backdrop' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'mmenu_link_color',
                array(
                        'label'     => __( 'رنگ لینک‌های موبایل', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-nav .iv-mmenu-link' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'mmenu_link_hover_color',
                array(
                        'label'     => __( 'رنگ لینک در Hover', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-nav .iv-mmenu-link:hover' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'mmenu_font_size',
                array(
                        'label'      => __( 'اندازه فونت لینک‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 12, 'max' => 28 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-mmenu-nav .iv-mmenu-link' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'mmenu_cta_bg',
                array(
                        'label'     => __( 'پس‌زمینه CTA موبایل', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-cta' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'mmenu_cta_color',
                array(
                        'label'     => __( 'رنگ متن CTA موبایل', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-mmenu-cta' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->end_controls_section();
    }

    /**
     * دریافت فهرست‌های ثبت‌شده در وردپرس
     */
    protected function get_available_menus() {
        $menus   = wp_get_nav_menus();
        $options = array();

        if ( ! empty( $menus ) ) {
            foreach ( $menus as $menu ) {
                $options[ $menu->term_id ] = $menu->name;
            }
        }

        return $options;
    }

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

        // ----- لینک CTA هدر -----
        $cta_url      = ! empty( $settings['cta_link']['url'] ) ? $settings['cta_link']['url'] : '#iv-contact';
        $cta_target   = ! empty( $settings['cta_link']['is_external'] ) ? ' target="_blank"' : '';
        $cta_nofollow = ! empty( $settings['cta_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        // ----- لینک CTA موبایل -----
        $mcta_url      = ! empty( $settings['mmenu_cta_link']['url'] ) ? $settings['mmenu_cta_link']['url'] : '#iv-contact';
        $mcta_target   = ! empty( $settings['mmenu_cta_link']['is_external'] ) ? ' target="_blank"' : '';
        $mcta_nofollow = ! empty( $settings['mmenu_cta_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        // ----- منو -----
        $menu_id = ! empty( $settings['nav_menu'] ) ? (int) $settings['nav_menu'] : 0;
        $depth   = ! empty( $settings['nav_depth'] ) ? (int) $settings['nav_depth'] : 2;

        // شناسه‌های یونیک
        $widget_id = $this->get_id();
        $burger_id = 'iv-burger-' . $widget_id;
        $mmenu_id  = 'iv-mmenu-' . $widget_id;
        ?>
        <header class="iv-site-header" id="iv-site-header">
            <div class="iv-container iv-header-inner">

                <a href="<?php echo esc_url( $brand_url ); ?>" class="iv-brand" aria-label="<?php echo esc_attr( $settings['brand_aria_label'] ); ?>"<?php echo $brand_target . $brand_nofollow; ?>>
                    <?php echo $mark_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                    <span class="iv-brand-text">
                        <span class="iv-brand-name"><?php echo esc_html( $settings['brand_name'] ); ?></span>
                        <span class="iv-brand-sub"><?php echo esc_html( $settings['brand_sub'] ); ?></span>
                    </span>
                </a>

                <?php
                // منوی دسکتاپ از فهرست وردپرس
                if ( $menu_id ) {
                    wp_nav_menu(
                            array(
                                    'menu'                 => $menu_id,
                                    'menu_id'              => '',
                                    'container'            => 'nav',
                                    'container_class'      => 'iv-desktop-nav',
                                    'container_aria_label' => $settings['desktop_aria_label'],
                                    'menu_class'           => 'iv-nav-menu',
                                    'depth'                => $depth,
                                    'fallback_cb'          => false,
                                    'echo'                 => true,
                            )
                    );
                } elseif ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                    printf(
                            '<nav class="iv-desktop-nav"><span class="iv-nav-notice">%s</span></nav>',
                            esc_html__( 'فهرستی انتخاب نشده یا فهرست خالی است.', 'iv-landing' )
                    );
                }
                ?>

                <div class="iv-header-actions">
                    <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="<?php esc_attr_e( 'تغییر حالت روشن/تاریک', 'iv-landing' ); ?>">
                        <?php
                        if ( ! empty( $settings['theme_sun_icon'] ) && is_array( $settings['theme_sun_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['theme_sun_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-icon-sun' )
                            );
                        } else {
                            echo '<svg class="iv-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M4.9 4.9l1.7 1.7M17.4 17.4l1.7 1.7M4.9 19.1l1.7-1.7M17.4 6.6l1.7-1.7" stroke-linecap="round"/></svg>';
                        }

                        if ( ! empty( $settings['theme_moon_icon'] ) && is_array( $settings['theme_moon_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['theme_moon_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-icon-moon' )
                            );
                        } else {
                            echo '<svg class="iv-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 1 1 9.5 3.5a7 7 0 0 0 11 11z" stroke-linejoin="round"/></svg>';
                        }
                        ?>
                    </button>

                    <a href="<?php echo esc_url( $cta_url ); ?>" class="iv-cta-btn"<?php echo $cta_target . $cta_nofollow; ?>>
                        <span><?php echo esc_html( $settings['cta_text'] ); ?></span>
                        <?php
                        if ( ! empty( $settings['cta_icon'] ) && is_array( $settings['cta_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['cta_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-flip' )
                            );
                        } else {
                            echo '<svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                        }
                        ?>
                    </a>

                    <button type="button" class="iv-burger" id="<?php echo esc_attr( $burger_id ); ?>" aria-label="<?php esc_attr_e( 'باز و بسته کردن منوی اصلی', 'iv-landing' ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $mmenu_id ); ?>">
                        <?php
                        if ( ! empty( $settings['burger_icon'] ) && is_array( $settings['burger_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['burger_icon'],
                                    array( 'aria-hidden' => 'true' )
                            );
                        } else {
                            echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3.5" y1="6.5" x2="20.5" y2="6.5" stroke-linecap="round"/><line x1="3.5" y1="12" x2="20.5" y2="12" stroke-linecap="round"/><line x1="3.5" y1="17.5" x2="20.5" y2="17.5" stroke-linecap="round"/></svg>';
                        }
                        ?>
                    </button>
                </div>
            </div>
        </header>

        <div class="iv-mmenu" id="<?php echo esc_attr( $mmenu_id ); ?>" aria-hidden="true">
            <div class="iv-mmenu-backdrop" data-iv-mmenu-close></div>
            <div class="iv-mmenu-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'منوی موبایل', 'iv-landing' ); ?>">
                <div class="iv-mmenu-head">
                    <?php echo $mark_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                    <button type="button" class="iv-mmenu-close" data-iv-mmenu-close aria-label="<?php esc_attr_e( 'بستن منو', 'iv-landing' ); ?>">
                        <?php
                        if ( ! empty( $settings['close_icon'] ) && is_array( $settings['close_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['close_icon'],
                                    array( 'aria-hidden' => 'true' )
                            );
                        } else {
                            echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/></svg>';
                        }
                        ?>
                    </button>
                </div>

                <?php
                // منوی موبایل از همان فهرست وردپرس با Walker سفارشی
                if ( $menu_id && class_exists( 'IV_Mobile_Menu_Walker' ) ) {
                    wp_nav_menu(
                            array(
                                    'menu'                 => $menu_id,
                                    'menu_id'              => '',
                                    'container'            => 'nav',
                                    'container_class'      => 'iv-mmenu-nav',
                                    'container_aria_label' => $settings['mobile_aria_label'],
                                    'menu_class'           => 'iv-mmenu-menu',
                                    'depth'                => $depth,
                                    'walker'               => new \IV_Mobile_Menu_Walker(),
                                    'fallback_cb'          => false,
                                    'echo'                 => true,
                            )
                    );
                } elseif ( $menu_id ) {
                    // Fallback: اگر Walker تعریف نشده بود
                    wp_nav_menu(
                            array(
                                    'menu'                 => $menu_id,
                                    'menu_id'              => '',
                                    'container'            => 'nav',
                                    'container_class'      => 'iv-mmenu-nav',
                                    'container_aria_label' => $settings['mobile_aria_label'],
                                    'menu_class'           => 'iv-mmenu-menu',
                                    'depth'                => $depth,
                                    'fallback_cb'          => false,
                                    'echo'                 => true,
                            )
                    );
                } elseif ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                    printf(
                            '<nav class="iv-mmenu-nav"><span class="iv-nav-notice">%s</span></nav>',
                            esc_html__( 'فهرستی انتخاب نشده یا فهرست خالی است.', 'iv-landing' )
                    );
                }
                ?>

                <div class="iv-mmenu-tools">
                    <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="<?php esc_attr_e( 'تغییر حالت روشن/تاریک', 'iv-landing' ); ?>">
                        <?php
                        if ( ! empty( $settings['theme_sun_icon'] ) && is_array( $settings['theme_sun_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['theme_sun_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-icon-sun' )
                            );
                        }
                        if ( ! empty( $settings['theme_moon_icon'] ) && is_array( $settings['theme_moon_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['theme_moon_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-icon-moon' )
                            );
                        }
                        ?>
                    </button>
                </div>

                <div class="iv-mmenu-foot">
                    <div class="iv-mmenu-contact">
                        <?php if ( ! empty( $settings['phone'] ) ) : ?>
                            <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $settings['phone'] ) ); ?>" data-iv-contact="phone" aria-label="<?php esc_attr_e( 'تماس تلفنی', 'iv-landing' ); ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $settings['whatsapp'] ) ) : ?>
                            <a href="<?php echo esc_url( $settings['whatsapp'] ); ?>" data-iv-contact="whatsapp" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'گفتگو در واتساپ', 'iv-landing' ); ?>">
                                <svg viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94.2-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/></svg>
                            </a>
                        <?php endif; ?>

                        <?php if ( ! empty( $settings['email'] ) ) : ?>
                            <a href="mailto:<?php echo esc_attr( $settings['email'] ); ?>" aria-label="<?php esc_attr_e( 'ارسال ایمیل', 'iv-landing' ); ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="3"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo esc_url( $mcta_url ); ?>" class="iv-mmenu-cta"<?php echo $mcta_target . $mcta_nofollow; ?>>
                        <span><?php echo esc_html( $settings['mmenu_cta_text'] ); ?></span>
                        <?php
                        if ( ! empty( $settings['cta_icon'] ) && is_array( $settings['cta_icon'] ) ) {
                            \Elementor\Icons_Manager::render_icon(
                                    $settings['cta_icon'],
                                    array( 'aria-hidden' => 'true', 'class' => 'iv-flip' )
                            );
                        } else {
                            echo '<svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                        }
                        ?>
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
}