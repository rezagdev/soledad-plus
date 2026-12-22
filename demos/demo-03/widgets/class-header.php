<?php
/**
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

/**
 * کلاس ویجت هدر.
 */
class SP_Demo_coffee_Rose_Header_Widget extends Widget_Base {

    /**
     * نام ویجت.
     *
     * @return string
     */
    public function get_name() {
        return 'coffee-rose-header';
    }

    /**
     * عنوان ویجت.
     *
     * @return string
     */
    public function get_title() {
        return 'هدر کافه رُز';
    }

    /**
     * آیکون ویجت.
     *
     * @return string
     */
    public function get_icon() {
        return 'eicon-header';
    }

    /**
     * دسته‌بندی ویجت.
     *
     * @return array
     */
    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    /**
     * کلمات کلیدی جستجو.
     *
     * @return array
     */
    public function get_keywords() {
        return array( 'header', 'هدر', 'menu', 'منو', 'navigation', 'کافه', 'رز' );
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

    /**
     * فهرست‌های ناوبری ثبت‌شده در وردپرس.
     *
     * @return array
     */
    protected function get_nav_menu_options() {
        $options = array( '' => '— انتخاب فهرست —' );
        $menus   = wp_get_nav_menus();

        if ( ! empty( $menus ) && ! is_wp_error( $menus ) ) {
            foreach ( $menus as $menu ) {
                $options[ $menu->term_id ] = $menu->name;
            }
        }

        return $options;
    }

    /**
     * ثبت کنترل‌ها.
     */
    protected function register_controls() {

        /* ============================================================
         * 1) بخش لوگو و برند
         * ============================================================ */
        $this->start_controls_section(
            'section_brand',
            array(
                'label' => 'لوگو و برند',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'brand_source',
            array(
                'label'   => 'منبع نشان برند',
                'type'    => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => array(
                    'default' => 'نشان پیش‌فرض طرح (SVG اصلی)',
                    'image'   => 'تصویر سفارشی (Media Library)',
                    'svg'     => 'کد SVG سفارشی',
                ),
            )
        );

        $this->add_control(
            'brand_image',
            array(
                'label'     => 'تصویر نشان',
                'type'      => Controls_Manager::MEDIA,
                'default'   => array( 'url' => '' ),
                'condition' => array( 'brand_source' => 'image' ),
            )
        );

        $this->add_control(
            'brand_svg',
            array(
                'label'       => 'کد SVG سفارشی',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 8,
                'placeholder' => '<svg viewBox="0 0 64 64">...</svg>',
                'description' => 'فقط تگ‌ها و ویژگی‌های مجاز SVG پذیرفته می‌شوند. script و foreignObject و رویدادها حذف می‌شوند.',
                'condition'   => array( 'brand_source' => 'svg' ),
            )
        );

        $this->add_control(
            'brand_name',
            array(
                'label'   => 'نام برند',
                'type'    => Controls_Manager::TEXT,
                'default' => 'کافه رُز',
            )
        );

        $this->add_control(
            'brand_sub',
            array(
                'label'   => 'زیرعنوان برند',
                'type'    => Controls_Manager::TEXT,
                'default' => 'CAFE ROSE',
            )
        );

        $this->add_control(
            'brand_link',
            array(
                'label'         => 'لینک برند',
                'type'          => Controls_Manager::URL,
                'default'       => array( 'url' => '#iv-hero' ),
                'label_block'   => true,
            )
        );

        $this->add_control(
            'brand_aria_label',
            array(
                'label'   => 'برچسب دسترس‌پذیری برند',
                'type'    => Controls_Manager::TEXT,
                'default' => 'کافه رُز — خانه',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) بخش منوها (وردپرس)
         * ============================================================ */
        $this->start_controls_section(
            'section_menus',
            array(
                'label' => 'منوها (فهرست‌های وردپرس)',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $menus = $this->get_nav_menu_options();

        if ( count( $menus ) <= 1 ) {
            $this->add_control(
                'menu_notice',
                array(
                    'type'            => Controls_Manager::RAW_HTML,
                    'raw'             => '<div style="padding:10px;border:1px solid #f0b849;background:#fff8e5;border-radius:4px;font-size:12px;">هنوز هیچ فهرستی در وردپرس ساخته نشده است. از مسیر <strong>نمایش → فهرست‌ها</strong> یک فهرست ایجاد کنید، سپس در اینجا آن را انتخاب کنید.</div>',
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
                )
            );
        }

        $this->add_control(
            'desktop_menu_id',
            array(
                'label'       => 'فهرست منوی دسکتاپ',
                'type'        => Controls_Manager::SELECT,
                'options'     => $menus,
                'default'     => '',
                'label_block' => true,
                'description' => 'از فهرست‌های واقعی وردپرس انتخاب کنید.',
            )
        );

        $this->add_control(
            'mobile_menu_id',
            array(
                'label'       => 'فهرست منوی موبایل',
                'type'        => Controls_Manager::SELECT,
                'options'     => $menus,
                'default'     => '',
                'label_block' => true,
                'description' => 'اگر خالی بماند، از همان فهرست دسکتاپ استفاده می‌شود.',
            )
        );

        $this->add_control(
            'menu_depth',
            array(
                'label'   => 'حداکثر عمق منو',
                'type'    => Controls_Manager::NUMBER,
                'min'     => 1,
                'max'     => 5,
                'default' => 2,
            )
        );

        $this->add_control(
            'desktop_menu_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری منوی دسکتاپ',
                'type'    => Controls_Manager::TEXT,
                'default' => 'ناوبری اصلی',
            )
        );

        $this->add_control(
            'mobile_menu_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری منوی موبایل',
                'type'    => Controls_Manager::TEXT,
                'default' => 'ناوبری موبایل',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) بخش دکمه‌های هدر (تم + رزرو + برگر)
         * ============================================================ */
        $this->start_controls_section(
            'section_header_actions',
            array(
                'label' => 'دکمه‌های هدر',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'theme_toggle_heading',
            array(
                'label' => 'دکمه تغییر تم',
                'type'  => Controls_Manager::HEADING,
            )
        );

        $this->add_control(
            'theme_toggle_enabled',
            array(
                'label'        => 'نمایش دکمه تغییر تم',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'theme_toggle_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری دکمه تم',
                'type'    => Controls_Manager::TEXT,
                'default' => 'تغییر حالت روشن/تاریک',
            )
        );

        $this->add_control(
            'cta_heading',
            array(
                'label' => 'دکمه رزرو',
                'type'  => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'cta_enabled',
            array(
                'label'        => 'نمایش دکمه رزرو',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'cta_text',
            array(
                'label'   => 'متن دکمه رزرو',
                'type'    => Controls_Manager::TEXT,
                'default' => 'رزرو میز',
            )
        );

        $this->add_control(
            'cta_link',
            array(
                'label'       => 'لینک دکمه رزرو',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-contact' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'cta_icon',
            array(
                'label'   => 'آیکون دکمه رزرو',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'burger_heading',
            array(
                'label'     => 'دکمه برگر (موبایل)',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'burger_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری دکمه برگر',
                'type'    => Controls_Manager::TEXT,
                'default' => 'باز و بسته کردن منوی اصلی',
            )
        );

        $this->add_control(
            'burger_icon',
            array(
                'label'   => 'آیکون دکمه برگر',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-bars',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) بخش منوی موبایل (محتوا)
         * ============================================================ */
        $this->start_controls_section(
            'section_mobile_menu',
            array(
                'label' => 'منوی موبایل',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'mmenu_close_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری دکمه بستن',
                'type'    => Controls_Manager::TEXT,
                'default' => 'بستن منو',
            )
        );

        $this->add_control(
            'mmenu_dialog_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری دیالوگ موبایل',
                'type'    => Controls_Manager::TEXT,
                'default' => 'منوی موبایل',
            )
        );

        $this->add_control(
            'mmenu_chevron_icon',
            array(
                'label'   => 'آیکون فلش کنار آیتم‌های منوی موبایل',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'mmenu_contact_heading',
            array(
                'label'     => 'مخاطب‌های منوی موبایل',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'phone',
            array(
                'label'   => 'شماره تلفن',
                'type'    => Controls_Manager::TEXT,
                'default' => '+985130000000',
            )
        );

        $this->add_control(
            'phone_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری تلفن',
                'type'    => Controls_Manager::TEXT,
                'default' => 'تماس تلفنی',
            )
        );

        $this->add_control(
            'phone_icon',
            array(
                'label'   => 'آیکون تلفن',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-phone-alt',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'whatsapp',
            array(
                'label'   => 'لینک واتساپ',
                'type'    => Controls_Manager::TEXT,
                'default' => 'https://wa.me/985130000000',
            )
        );

        $this->add_control(
            'whatsapp_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری واتساپ',
                'type'    => Controls_Manager::TEXT,
                'default' => 'گفتگو در واتساپ',
            )
        );

        $this->add_control(
            'whatsapp_icon',
            array(
                'label'   => 'آیکون واتساپ',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fab fa-whatsapp',
                    'library' => 'fa-brands',
                ),
            )
        );

        $this->add_control(
            'email',
            array(
                'label'   => 'ایمیل',
                'type'    => Controls_Manager::TEXT,
                'default' => 'info@example.ir',
            )
        );

        $this->add_control(
            'email_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری ایمیل',
                'type'    => Controls_Manager::TEXT,
                'default' => 'ارسال ایمیل',
            )
        );

        $this->add_control(
            'email_icon',
            array(
                'label'   => 'آیکون ایمیل',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-envelope',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'mmenu_cta_heading',
            array(
                'label'     => 'دکمه رزرو در منوی موبایل',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'mmenu_cta_text',
            array(
                'label'   => 'متن دکمه',
                'type'    => Controls_Manager::TEXT,
                'default' => 'رزرو میز',
            )
        );

        $this->add_control(
            'mmenu_cta_link',
            array(
                'label'       => 'لینک دکمه',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-contact' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'mmenu_cta_icon',
            array(
                'label'   => 'آیکون دکمه',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل هدر (پس‌زمینه، حاشیه، سایه)
         * ============================================================ */
        $this->start_controls_section(
            'section_style_header',
            array(
                'label' => 'استایل هدر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'header_bg',
            array(
                'label'     => 'پس‌زمینه هدر',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-site-header' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'header_padding',
            array(
                'label'      => 'فاصله داخلی هدر',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-site-header' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            array(
                'name'     => 'header_border',
                'selector' => '{{WRAPPER}} .iv-site-header',
            )
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'header_shadow',
                'selector' => '{{WRAPPER}} .iv-site-header',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل برند
         * ============================================================ */
        $this->start_controls_section(
            'section_style_brand',
            array(
                'label' => 'استایل برند',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'brand_mark_width',
            array(
                'label'      => 'عرض نشان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 20, 'max' => 160 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}} !important; height: auto !important;',
                ),
            )
        );

        $this->add_control(
            'brand_name_color',
            array(
                'label'     => 'رنگ نام برند',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-name' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_sub_color',
            array(
                'label'     => 'رنگ زیرعنوان برند',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_name_size',
            array(
                'label'      => 'اندازه فونت نام برند',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 48 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-name' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_sub_size',
            array(
                'label'      => 'اندازه فونت زیرعنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 8, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل لینک‌های منوی دسکتاپ
         * ============================================================ */
        $this->start_controls_section(
            'section_style_desktop_nav',
            array(
                'label' => 'استایل منوی دسکتاپ',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'nav_link_color',
            array(
                'label'     => 'رنگ لینک',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'nav_link_hover_color',
            array(
                'label'     => 'رنگ لینک در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'nav_link_active_color',
            array(
                'label'     => 'رنگ لینک فعال (current-menu-item)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link.current-menu-item' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'nav_link_size',
            array(
                'label'      => 'اندازه فونت لینک',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'nav_link_weight',
            array(
                'label'     => 'وزن فونت لینک',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '300' => '300',
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                    '800' => '800',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'nav_link_gap',
            array(
                'label'      => 'فاصله بین لینک‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-desktop-nav' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل دکمه‌های هدر (تم + رزرو + برگر)
         * ============================================================ */
        $this->start_controls_section(
            'section_style_header_actions',
            array(
                'label' => 'استایل دکمه‌های هدر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'icon_btn_color',
            array(
                'label'     => 'رنگ آیکون دکمه‌ها (تم/برگر)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-header-actions .iv-icon-btn' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'icon_btn_bg',
            array(
                'label'     => 'پس‌زمینه دکمه‌های آیکونی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-header-actions .iv-icon-btn' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_bg',
            array(
                'label'     => 'پس‌زمینه دکمه رزرو',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_color',
            array(
                'label'     => 'رنگ متن دکمه رزرو',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_hover_bg',
            array(
                'label'     => 'پس‌زمینه دکمه رزرو در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-header-actions .iv-cta-btn:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_border_radius',
            array(
                'label'      => 'گردی گوشه دکمه رزرو',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_font_size',
            array(
                'label'      => 'اندازه فونت دکمه رزرو',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-header-actions .iv-cta-btn' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل منوی موبایل
         * ============================================================ */
        $this->start_controls_section(
            'section_style_mobile_menu',
            array(
                'label' => 'استایل منوی موبایل',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'mmenu_panel_bg',
            array(
                'label'     => 'پس‌زمینه پنل موبایل',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-panel' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_backdrop_bg',
            array(
                'label'     => 'پس‌زمینه پرده (backdrop)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-backdrop' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_link_color',
            array(
                'label'     => 'رنگ لینک‌های منوی موبایل',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-nav a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_link_size',
            array(
                'label'      => 'اندازه فونت لینک‌های موبایل',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-mmenu-nav a' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_contact_color',
            array(
                'label'     => 'رنگ آیکون‌های تماس موبایل',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-contact a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_cta_bg',
            array(
                'label'     => 'پس‌زمینه دکمه رزرو موبایل',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-cta' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'mmenu_cta_color',
            array(
                'label'     => 'رنگ متن دکمه رزرو موبایل',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-mmenu-cta' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل واکنش‌گرا (فاصله‌ها و اندازه در تبلت/موبایل)
         * ============================================================ */
        $this->start_controls_section(
            'section_style_responsive',
            array(
                'label' => 'استایل واکنش‌گرا',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'header_inner_gap',
            array(
                'label'      => 'فاصله افقی بین اجزای هدر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-header-inner' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'brand_mark_width_resp',
            array(
                'label'      => 'عرض نشان (واکنش‌گرا)',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 20, 'max' => 160 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}} !important; height: auto !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'nav_link_size_resp',
            array(
                'label'      => 'اندازه فونت لینک منو (واکنش‌گرا)',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-desktop-nav .iv-nav-link' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * اعتبارسنجی و پاک‌سازی SVG سفارشی.
     *
     * فقط تگ‌ها و ویژگی‌های مجاز SVG پذیرفته می‌شوند.
     * تگ‌های script و foreignObject و رویدادها و آدرس‌های ناامن حذف می‌شوند.
     *
     * @param string $svg کد SVG ورودی.
     * @return string SVG پاک‌شده یا رشته خالی.
     */
    protected function sanitize_svg( $svg ) {
        $svg = trim( (string) $svg );

        if ( '' === $svg ) {
            return '';
        }

        $allowed_tags = array(
            'svg', 'g', 'defs', 'symbol', 'use', 'title', 'desc',
            'path', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'rect',
            'lineargradient', 'radialgradient', 'stop', 'clippath', 'mask', 'pattern',
            'text', 'tspan', 'filter', 'fegaussianblur', 'feoffset', 'feblend', 'fecolormatrix', 'fecomponenttransfer',
        );

        $allowed_attrs = array(
            'id', 'class', 'style', 'xmlns', 'version', 'width', 'height', 'viewbox', 'preserveaspectratio',
            'fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-opacity', 'stroke-linecap',
            'stroke-linejoin', 'stroke-dasharray', 'stroke-dashoffset', 'opacity', 'transform', 'd',
            'cx', 'cy', 'r', 'rx', 'ry', 'fx', 'fy', 'x', 'y', 'x1', 'y1', 'x2', 'y2', 'points',
            'offset', 'stop-color', 'stop-opacity', 'gradientunits', 'gradienttransform',
            'clip-path', 'mask', 'filter', 'patternunits', 'href', 'xlink:href',
            'font-family', 'font-size', 'font-weight', 'text-anchor', 'dominant-baseline', 'dx', 'dy',
            'stddeviation', 'in', 'in2', 'mode', 'type', 'values', 'result',
        );

        $dom = new DOMDocument( '1.0', 'UTF-8' );
        $prev = libxml_use_internal_errors( true );
        $loaded = $dom->loadXML( $svg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
        libxml_clear_errors();
        libxml_use_internal_errors( $prev );

        if ( ! $loaded || ! $dom->documentElement ) {
            return '';
        }

        $root = $dom->documentElement;
        if ( 'svg' !== strtolower( $root->nodeName ) ) {
            return '';
        }

        $this->clean_svg_node( $root, $allowed_tags, $allowed_attrs );

        $output = $dom->saveXML( $root );
        return $output ? $output : '';
    }

    /**
     * پاک‌سازی بازگشتی گره‌های SVG.
     *
     * @param DOMNode $node     گره.
     * @param array   $tags     تگ‌های مجاز.
     * @param array   $attrs    ویژگی‌های مجاز.
     */
    protected function clean_svg_node( $node, $tags, $attrs ) {
        $remove = array();

        foreach ( $node->childNodes as $child ) {
            if ( XML_ELEMENT_NODE === $child->nodeType ) {
                $name = strtolower( $child->nodeName );

                if ( ! in_array( $name, $tags, true ) ) {
                    $remove[] = $child;
                    continue;
                }

                // حذف ویژگی‌های غیرمجاز و رویدادها.
                $attr_names = array();
                foreach ( $child->attributes as $attr ) {
                    $attr_names[] = $attr->nodeName;
                }

                foreach ( $attr_names as $attr_name ) {
                    $lower = strtolower( $attr_name );

                    // رویدادها (on*).
                    if ( 0 === strpos( $lower, 'on' ) ) {
                        $child->removeAttribute( $attr_name );
                        continue;
                    }

                    // آدرس‌های ناامن.
                    $val = $child->getAttribute( $attr_name );
                    if ( preg_match( '/javascript\s*:/i', $val ) ) {
                        $child->removeAttribute( $attr_name );
                        continue;
                    }

                    if ( ! in_array( $lower, $attrs, true ) ) {
                        $child->removeAttribute( $attr_name );
                    }
                }

                $this->clean_svg_node( $child, $tags, $attrs );
            } elseif ( XML_TEXT_NODE !== $child->nodeType && XML_COMMENT_NODE !== $child->nodeType ) {
                // حذف سایر انواع گره (مثل PI).
                $remove[] = $child;
            }
        }

        foreach ( $remove as $rem ) {
            $node->removeChild( $rem );
        }
    }

    /**
     * رندر نشان پیش‌فرض طرح (SVG اصلی HTML).
     *
     * @return string
     */
    protected function render_default_brand_mark() {
        ob_start();
        ?>
        <svg class="iv-brand-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
            <rect x="1" y="1" width="62" height="62" rx="15" fill="var(--iv-mark-bg)" stroke="var(--iv-mark-fg)" stroke-opacity=".55" stroke-width="1.5"/>
            <path d="M32 44c-1.6-3.4-4-5.9-7.2-7.6-4.4-2.3-6.8-6-6.8-11.2 0-3.4.9-6.4 2.6-9.2l4.9 2.8c1.4.8 3 .8 4.4 0l4.1-2.3 4.1 2.3c1.4.8 3 .8 4.4 0l4.9-2.8c1.7 2.8 2.6 5.8 2.6 9.2 0 5.2-2.4 8.9-6.8 11.2-3.2 1.7-5.6 4.2-7.2 7.6z" fill="none" stroke="var(--iv-mark-fg)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" opacity=".92"/>
            <path d="M32 50c0-2.8 1.2-5 3.6-6.6M32 50c0-2.8-1.2-5-3.6-6.6" fill="none" stroke="var(--iv-mark-fg)" stroke-width="1.8" stroke-linecap="round" opacity=".85"/>
            <circle cx="32" cy="15" r="2.2" fill="var(--iv-mark-fg)"/>
        </svg>
        <?php
        return ob_get_clean();
    }

    /**
     * رندر نشان برند بر اساس منبع انتخاب‌شده.
     *
     * @return string
     */
    protected function render_brand_mark() {
        $settings = $this->get_settings_for_display();
        $source   = isset( $settings['brand_source'] ) ? $settings['brand_source'] : 'default';

        if ( 'image' === $source ) {
            $url = ! empty( $settings['brand_image']['url'] ) ? $settings['brand_image']['url'] : '';
            if ( $url ) {
                $id  = ! empty( $settings['brand_image']['id'] ) ? absint( $settings['brand_image']['id'] ) : 0;
                $alt = ! empty( $settings['brand_image']['alt'] ) ? $settings['brand_image']['alt'] : '';
                $img = wp_get_attachment_image(
                    $id,
                    'full',
                    false,
                    array(
                        'class' => 'iv-brand-mark',
                        'alt'   => $alt,
                    )
                );
                if ( $img ) {
                    return $img;
                }
                return '<img class="iv-brand-mark" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" />';
            }
        }

        if ( 'svg' === $source ) {
            $raw = isset( $settings['brand_svg'] ) ? $settings['brand_svg'] : '';
            $svg = $this->sanitize_svg( $raw );
            if ( '' !== $svg ) {
                // SVG قبلاً اعتبارسنجی و پاک‌سازی شده است.
                // برای افزودن کلاس به svg، از جایگزینی امن تگ اول استفاده می‌کنیم.
                if ( false === strpos( $svg, 'class=' ) ) {
                    $svg = preg_replace( '/^<svg\b/i', '<svg class="iv-brand-mark"', $svg, 1 );
                }
                return $svg;
            }
        }

        return $this->render_default_brand_mark();
    }

    /**
     * رندر آیکون با Icons_Manager.
     *
     * @param array  $icon     آیکون.
     * @param array  $attrs    ویژگی‌های اضافی.
     * @param string $fallback آیکون جایگزین در صورت خالی بودن.
     * @return string
     */
    protected function render_icon( $icon, $attrs = array(), $fallback = '' ) {
        if ( ! empty( $icon['value'] ) ) {
            ob_start();
            Icons_Manager::render_icon( $icon, $attrs );
            return ob_get_clean();
        }

        if ( $fallback ) {
            $fallback_icon = array(
                'value'   => $fallback,
                'library' => 0 === strpos( $fallback, 'fab ' ) ? 'fa-brands' : 'fa-solid',
            );
            ob_start();
            Icons_Manager::render_icon( $fallback_icon, $attrs );
            return ob_get_clean();
        }

        return '';
    }

    /**
     * رندر منوی وردپرس برای دسکتاپ یا موبایل.
     *
     * @param int    $menu_id شناسه فهرست.
     * @param array  $args    آرگومان‌های wp_nav_menu.
     * @return string
     */
    protected function render_wp_menu( $menu_id, $args ) {
        $menu_id = absint( $menu_id );
        if ( ! $menu_id ) {
            return '';
        }

        $defaults = array(
            'echo'        => false,
            'container'   => false,
            'menu_id'     => '',
            'menu_class'  => '',
            'depth'       => 2,
            'fallback_cb' => false,
        );

        $args = wp_parse_args( $args, $defaults );

        $output = wp_nav_menu( $args );

        if ( is_wp_error( $output ) || empty( $output ) ) {
            return '';
        }

        return $output;
    }

    /**
     * رندر ویجت.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $desktop_menu_id = isset( $settings['desktop_menu_id'] ) ? absint( $settings['desktop_menu_id'] ) : 0;
        $mobile_menu_id  = isset( $settings['mobile_menu_id'] ) ? absint( $settings['mobile_menu_id'] ) : 0;

        if ( ! $mobile_menu_id ) {
            $mobile_menu_id = $desktop_menu_id;
        }

        $depth = isset( $settings['menu_depth'] ) ? absint( $settings['menu_depth'] ) : 2;
        if ( $depth < 1 ) {
            $depth = 2;
        }

        $desktop_aria = isset( $settings['desktop_menu_aria'] ) ? $settings['desktop_menu_aria'] : 'ناوبری اصلی';
        $mobile_aria  = isset( $settings['mobile_menu_aria'] ) ? $settings['mobile_menu_aria'] : 'ناوبری موبایل';

        $brand_link = isset( $settings['brand_link'] ) ? $settings['brand_link'] : array();
        $brand_url  = ! empty( $brand_link['url'] ) ? $brand_link['url'] : '#iv-hero';
        $brand_attrs = '';
        if ( ! empty( $brand_link['is_external'] ) ) {
            $brand_attrs .= ' target="_blank"';
        }
        if ( ! empty( $brand_link['nofollow'] ) ) {
            $brand_attrs .= ' rel="nofollow"';
        }

        $theme_enabled = isset( $settings['theme_toggle_enabled'] ) && 'yes' === $settings['theme_toggle_enabled'];
        $cta_enabled   = isset( $settings['cta_enabled'] ) && 'yes' === $settings['cta_enabled'];

        $cta_link = isset( $settings['cta_link'] ) ? $settings['cta_link'] : array();
        $cta_url  = ! empty( $cta_link['url'] ) ? $cta_link['url'] : '#iv-contact';
        $cta_attrs = '';
        if ( ! empty( $cta_link['is_external'] ) ) {
            $cta_attrs .= ' target="_blank"';
        }
        if ( ! empty( $cta_link['nofollow'] ) ) {
            $cta_attrs .= ' rel="nofollow"';
        }

        $mmenu_cta_link = isset( $settings['mmenu_cta_link'] ) ? $settings['mmenu_cta_link'] : array();
        $mmenu_cta_url  = ! empty( $mmenu_cta_link['url'] ) ? $mmenu_cta_link['url'] : '#iv-contact';
        $mmenu_cta_attrs = '';
        if ( ! empty( $mmenu_cta_link['is_external'] ) ) {
            $mmenu_cta_attrs .= ' target="_blank"';
        }
        if ( ! empty( $mmenu_cta_link['nofollow'] ) ) {
            $mmenu_cta_attrs .= ' rel="nofollow"';
        }

        $brand_name = isset( $settings['brand_name'] ) ? $settings['brand_name'] : '';
        $brand_sub  = isset( $settings['brand_sub'] ) ? $settings['brand_sub'] : '';
        $brand_aria = isset( $settings['brand_aria_label'] ) ? $settings['brand_aria_label'] : '';

        $burger_aria = isset( $settings['burger_aria'] ) ? $settings['burger_aria'] : '';
        $theme_aria  = isset( $settings['theme_toggle_aria'] ) ? $settings['theme_toggle_aria'] : '';
        $mmenu_close_aria  = isset( $settings['mmenu_close_aria'] ) ? $settings['mmenu_close_aria'] : '';
        $mmenu_dialog_aria = isset( $settings['mmenu_dialog_aria'] ) ? $settings['mmenu_dialog_aria'] : '';

        $phone       = isset( $settings['phone'] ) ? $settings['phone'] : '';
        $phone_aria  = isset( $settings['phone_aria'] ) ? $settings['phone_aria'] : '';
        $whatsapp    = isset( $settings['whatsapp'] ) ? $settings['whatsapp'] : '';
        $whatsapp_aria = isset( $settings['whatsapp_aria'] ) ? $settings['whatsapp_aria'] : '';
        $email       = isset( $settings['email'] ) ? $settings['email'] : '';
        $email_aria  = isset( $settings['email_aria'] ) ? $settings['email_aria'] : '';

        $mmenu_cta_text = isset( $settings['mmenu_cta_text'] ) ? $settings['mmenu_cta_text'] : '';

        $brand_mark = $this->render_brand_mark();

        // آیکون‌های دکمه تم (خورشید/ماه) - ثابت مطابق طرح اصلی.
        $icon_sun = '<svg class="iv-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M4.9 4.9l1.7 1.7M17.4 17.4l1.7 1.7M4.9 19.1l1.7-1.7M17.4 6.6l1.7-1.7" stroke-linecap="round"/></svg>';
        $icon_moon = '<svg class="iv-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 1 1 9.5 3.5a7 7 0 0 0 11 11z" stroke-linejoin="round"/></svg>';

        // آیکون برگر.
        $burger_icon = $this->render_icon(
            isset( $settings['burger_icon'] ) ? $settings['burger_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'fas fa-bars'
        );

        // آیکون دکمه رزرو.
        $cta_icon = $this->render_icon(
            isset( $settings['cta_icon'] ) ? $settings['cta_icon'] : array(),
            array( 'class' => 'iv-flip', 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );

        // آیکون ممنو CTA.
        $mmenu_cta_icon = $this->render_icon(
            isset( $settings['mmenu_cta_icon'] ) ? $settings['mmenu_cta_icon'] : array(),
            array( 'class' => 'iv-flip', 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );

        // آیکون فلش منوی موبایل.
        $mmenu_chevron = $this->render_icon(
            isset( $settings['mmenu_chevron_icon'] ) ? $settings['mmenu_chevron_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );

        // آیکون‌های تماس.
        $phone_icon = $this->render_icon(
            isset( $settings['phone_icon'] ) ? $settings['phone_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'fas fa-phone-alt'
        );
        $whatsapp_icon = $this->render_icon(
            isset( $settings['whatsapp_icon'] ) ? $settings['whatsapp_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'fab fa-whatsapp'
        );
        $email_icon = $this->render_icon(
            isset( $settings['email_icon'] ) ? $settings['email_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'fas fa-envelope'
        );

        // منوی دسکتاپ.
        $desktop_menu_html = '';
        if ( $desktop_menu_id ) {
            $desktop_menu_html = $this->render_wp_menu(
                $desktop_menu_id,
                array(
                    'theme_location' => '',
                    'menu'           => $desktop_menu_id,
                    'menu_class'     => 'iv-nav-list',
                    'container'      => false,
                    'depth'          => $depth,
                )
            );
        }

        // منوی موبایل.
        $mobile_menu_html = '';
        if ( $mobile_menu_id ) {
            $mobile_menu_html = $this->render_wp_menu(
                $mobile_menu_id,
                array(
                    'theme_location' => '',
                    'menu'           => $mobile_menu_id,
                    'menu_class'     => 'iv-mmenu-list',
                    'container'      => false,
                    'depth'          => $depth,
                )
            );
        }

        $is_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();
        ?>

        <header class="iv-site-header" id="iv-site-header">
            <div class="iv-container iv-header-inner">
                <a href="<?php echo esc_url( $brand_url ); ?>" class="iv-brand" aria-label="<?php echo esc_attr( $brand_aria ); ?>"<?php echo $brand_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                    <?php echo $brand_mark; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="iv-brand-text">
						<span class="iv-brand-name"><?php echo esc_html( $brand_name ); ?></span>
						<span class="iv-brand-sub"><?php echo esc_html( $brand_sub ); ?></span>
					</span>
                </a>

                <nav class="iv-desktop-nav" aria-label="<?php echo esc_attr( $desktop_aria ); ?>">
                    <?php
                    if ( '' !== $desktop_menu_html ) {
                        echo $desktop_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    } elseif ( $is_editor ) {
                        echo '<span class="iv-editor-hint" style="font-size:12px;opacity:.7;">فهرست منوی دسکتاپ را از تنظیمات ویجت انتخاب کنید.</span>';
                    }
                    ?>
                </nav>

                <div class="iv-header-actions">
                    <?php if ( $theme_enabled ) : ?>
                        <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="<?php echo esc_attr( $theme_aria ); ?>">
                            <?php echo $icon_sun; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php echo $icon_moon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </button>
                    <?php endif; ?>

                    <?php if ( $cta_enabled ) : ?>
                        <a href="<?php echo esc_url( $cta_url ); ?>" class="iv-cta-btn"<?php echo $cta_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                            <span><?php echo esc_html( isset( $settings['cta_text'] ) ? $settings['cta_text'] : 'رزرو میز' ); ?></span>
                            <?php echo $cta_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </a>
                    <?php endif; ?>

                    <button type="button" class="iv-burger" id="iv-burger" aria-label="<?php echo esc_attr( $burger_aria ); ?>" aria-expanded="false" aria-controls="iv-mmenu">
                        <?php echo $burger_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </button>
                </div>
            </div>
        </header>

        <!-- ============================ منوی موبایل ============================ -->
        <div class="iv-mmenu" id="iv-mmenu" aria-hidden="true">
            <div class="iv-mmenu-backdrop" data-iv-mmenu-close></div>
            <div class="iv-mmenu-panel" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $mmenu_dialog_aria ); ?>">
                <div class="iv-mmenu-head">
                    <?php echo $brand_mark; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <button type="button" class="iv-mmenu-close" data-iv-mmenu-close aria-label="<?php echo esc_attr( $mmenu_close_aria ); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <nav class="iv-mmenu-nav" aria-label="<?php echo esc_attr( $mobile_aria ); ?>">
                    <?php
                    if ( '' !== $mobile_menu_html ) {
                        echo $mobile_menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    } elseif ( $is_editor ) {
                        echo '<span class="iv-editor-hint" style="font-size:12px;opacity:.7;padding:10px;display:block;">فهرست منوی موبایل را از تنظیمات ویجت انتخاب کنید.</span>';
                    }
                    ?>
                </nav>

                <div class="iv-mmenu-tools">
                    <?php if ( $theme_enabled ) : ?>
                        <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="<?php echo esc_attr( $theme_aria ); ?>">
                            <?php echo $icon_sun; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <?php echo $icon_moon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </button>
                    <?php endif; ?>
                </div>

                <div class="iv-mmenu-foot">
                    <div class="iv-mmenu-contact">
                        <?php if ( $phone ) : ?>
                            <a href="tel:<?php echo esc_attr( $phone ); ?>" data-iv-contact="phone" aria-label="<?php echo esc_attr( $phone_aria ); ?>">
                                <?php echo $phone_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php endif; ?>
                        <?php if ( $whatsapp ) : ?>
                            <a href="<?php echo esc_url( $whatsapp ); ?>" data-iv-contact="whatsapp" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $whatsapp_aria ); ?>">
                                <?php echo $whatsapp_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                            <a href="mailto:<?php echo esc_attr( $email ); ?>" aria-label="<?php echo esc_attr( $email_aria ); ?>">
                                <?php echo $email_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo esc_url( $mmenu_cta_url ); ?>" class="iv-mmenu-cta"<?php echo $mmenu_cta_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                        <span><?php echo esc_html( $mmenu_cta_text ); ?></span>
                        <?php echo $mmenu_cta_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
}