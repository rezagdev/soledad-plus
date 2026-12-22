<?php
/**
 * Elementor Widget: IV Footer (فوتر کافه رُز)
 *
 * شامل: نشان برند، توضیح کوتاه، شبکه‌های اجتماعی، ستون‌های لینک (Repeater)،
 * ستون آدرس دفتر (Repeater)، نوار پایینی کپی‌رایت.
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
 * کلاس ویجت فوتر.
 */
class SP_Demo_Coffee_Rose_Footer_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-footer';
    }

    public function get_title() {
        return 'فوتر کافه رُز';
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'footer', 'فوتر', 'کافه', 'رز' );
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

        /* ---------- 1) نشان برند ---------- */
        $this->start_controls_section(
            'section_brand',
            array(
                'label' => 'نشان برند',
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
                'label'       => 'لینک برند',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-hero' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_blurb',
            array(
                'label'       => 'توضیح کوتاه زیر برند',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'کافه رُز؛ طعم لحظه‌های دوست‌داشتنی. رستوران و کافه با غذاهای بین‌المللی و نوشیدنی‌های تخصصی. (نسخه‌ی نمونه)',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ---------- 2) شبکه‌های اجتماعی ---------- */
        $this->start_controls_section(
            'section_social',
            array(
                'label' => 'شبکه‌های اجتماعی',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $social_rep = new Repeater();

        $social_rep->add_control(
            'social_icon',
            array(
                'label'   => 'آیکون',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-link',
                    'library' => 'fa-solid',
                ),
            )
        );

        $social_rep->add_control(
            'social_link',
            array(
                'label'       => 'لینک',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '' ),
                'label_block' => true,
            )
        );

        $social_rep->add_control(
            'social_aria',
            array(
                'label'   => 'برچسب دسترس‌پذیری (aria-label)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $social_rep->add_control(
            'social_contact_type',
            array(
                'label'       => 'نوع data-iv-contact (اختیاری)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'برای هماهنگی با اسکریپت پروژه (مثلاً phone یا whatsapp).',
            )
        );

        $this->add_control(
            'socials',
            array(
                'label'       => 'آیتم‌های شبکه‌های اجتماعی',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $social_rep->get_controls(),
                'default'     => array(
                    array(
                        'social_icon'         => array(
                            'value'   => 'fas fa-phone-alt',
                            'library' => 'fa-solid',
                        ),
                        'social_link'         => array( 'url' => 'tel:+985130000000' ),
                        'social_aria'         => 'تماس تلفنی',
                        'social_contact_type' => 'phone',
                    ),
                    array(
                        'social_icon'         => array(
                            'value'   => 'fab fa-whatsapp',
                            'library' => 'fa-brands',
                        ),
                        'social_link'         => array(
                            'url'         => 'https://wa.me/985130000000',
                            'is_external' => true,
                            'nofollow'    => true,
                        ),
                        'social_aria'         => 'واتساپ',
                        'social_contact_type' => 'whatsapp',
                    ),
                    array(
                        'social_icon'         => array(
                            'value'   => 'far fa-envelope',
                            'library' => 'fa-regular',
                        ),
                        'social_link'         => array( 'url' => 'mailto:info@example.ir' ),
                        'social_aria'         => 'ایمیل',
                        'social_contact_type' => '',
                    ),
                ),
                'title_field' => '{{{ social_aria }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 3) ستون «دسترسی سریع» ---------- */
        $this->start_controls_section(
            'section_quick',
            array(
                'label' => 'ستون دسترسی سریع',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'quick_title',
            array(
                'label'   => 'عنوان ستون',
                'type'    => Controls_Manager::TEXT,
                'default' => 'دسترسی سریع',
            )
        );

        $quick_rep = new Repeater();

        $quick_rep->add_control(
            'q_label',
            array(
                'label'   => 'عنوان لینک',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $quick_rep->add_control(
            'q_link',
            array(
                'label'       => 'لینک',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'quick_links',
            array(
                'label'       => 'لینک‌های دسترسی سریع',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $quick_rep->get_controls(),
                'default'     => array(
                    array( 'q_label' => 'منو',       'q_link' => array( 'url' => '#iv-menu' ) ),
                    array( 'q_label' => 'درباره ما', 'q_link' => array( 'url' => '#iv-about' ) ),
                    array( 'q_label' => 'گالری',     'q_link' => array( 'url' => '#iv-gallery' ) ),
                    array( 'q_label' => 'رزرو میز',  'q_link' => array( 'url' => '#iv-reserve-sec' ) ),
                    array( 'q_label' => 'تماس با ما','q_link' => array( 'url' => '#iv-contact' ) ),
                    array( 'q_label' => 'اینستاگرام','q_link' => array( 'url' => 'https://instagram.com/caferose.example' ) ),
                ),
                'title_field' => '{{{ q_label }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 4) ستون «خدمات» ---------- */
        $this->start_controls_section(
            'section_services',
            array(
                'label' => 'ستون خدمات',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'services_title',
            array(
                'label'   => 'عنوان ستون',
                'type'    => Controls_Manager::TEXT,
                'default' => 'خدمات',
            )
        );

        $services_rep = new Repeater();

        $services_rep->add_control(
            's_label',
            array(
                'label'   => 'عنوان لینک',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $services_rep->add_control(
            's_link',
            array(
                'label'       => 'لینک',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'services_links',
            array(
                'label'       => 'لینک‌های خدمات',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $services_rep->get_controls(),
                'default'     => array(
                    array( 's_label' => 'پیشنهادهای ویژه', 's_link' => array( 'url' => '#iv-menu' ) ),
                    array( 's_label' => 'نوشیدنی‌ها',      's_link' => array( 'url' => '#iv-menu' ) ),
                    array( 's_label' => 'دسرها',          's_link' => array( 'url' => '#iv-menu' ) ),
                    array( 's_label' => 'مراسم‌ها',       's_link' => array( 'url' => '#iv-events' ) ),
                    array( 's_label' => 'رزرو میز',       's_link' => array( 'url' => '#iv-reserve-sec' ) ),
                ),
                'title_field' => '{{{ s_label }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 5) ستون «آدرس دفتر» ---------- */
        $this->start_controls_section(
            'section_contact_col',
            array(
                'label' => 'ستون آدرس دفتر',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'contact_title',
            array(
                'label'   => 'عنوان ستون',
                'type'    => Controls_Manager::TEXT,
                'default' => 'آدرس دفتر',
            )
        );

        $contact_rep = new Repeater();

        $contact_rep->add_control(
            'c_icon',
            array(
                'label'   => 'آیکون',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-map-marker-alt',
                    'library' => 'fa-solid',
                ),
            )
        );

        $contact_rep->add_control(
            'c_text',
            array(
                'label'   => 'متن',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $contact_rep->add_control(
            'c_contact_value_key',
            array(
                'label'       => 'کلید data-iv-contact-value (اختیاری)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'مثلاً phone یا email. در صورت پر بودن، روی span اضافه می‌شود.',
            )
        );

        $this->add_control(
            'contact_items',
            array(
                'label'       => 'آیتم‌های آدرس دفتر',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $contact_rep->get_controls(),
                'default'     => array(
                    array(
                        'c_icon'                => array(
                            'value'   => 'fas fa-map-marker-alt',
                            'library' => 'fa-solid',
                        ),
                        'c_text'                => 'نشانی کافه — تهران، خیابان ولیعصر، خیابان نمونه، کافه رُز (نشانی نمونه)',
                        'c_contact_value_key'   => '',
                    ),
                    array(
                        'c_icon'                => array(
                            'value'   => 'far fa-clock',
                            'library' => 'fa-regular',
                        ),
                        'c_text'                => 'ساعات فعالیت — همه‌روزه ۹ تا ۲۳ (ساعات نمونه)',
                        'c_contact_value_key'   => '',
                    ),
                    array(
                        'c_icon'                => array(
                            'value'   => 'fas fa-phone-alt',
                            'library' => 'fa-solid',
                        ),
                        'c_text'                => '+98 51 3000 0000',
                        'c_contact_value_key'   => 'phone',
                    ),
                    array(
                        'c_icon'                => array(
                            'value'   => 'far fa-envelope',
                            'library' => 'fa-regular',
                        ),
                        'c_text'                => 'info@example.ir',
                        'c_contact_value_key'   => 'email',
                    ),
                ),
                'title_field' => '{{{ c_text }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 6) نوار پایینی ---------- */
        $this->start_controls_section(
            'section_bottom',
            array(
                'label' => 'نوار پایینی (کپی‌رایت)',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'copyright_year',
            array(
                'label'   => 'سال کپی‌رایت',
                'type'    => Controls_Manager::TEXT,
                'default' => '۱۴۰۵',
            )
        );

        $this->add_control(
            'copyright_brand',
            array(
                'label'   => 'نام برند در کپی‌رایت (پررنگ)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'کافه رُز',
            )
        );

        $this->add_control(
            'copyright_suffix',
            array(
                'label'   => 'متن ادامه کپی‌رایت',
                'type'    => Controls_Manager::TEXT,
                'default' => '— تمامی حقوق محفوظ است.',
            )
        );

        $this->add_control(
            'sample_notice_enabled',
            array(
                'label'        => 'نمایش یادداشت نمونه بودن',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'sample_notice',
            array(
                'label'       => 'متن یادداشت نمونه',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'اطلاعات تماس و نشانی‌ها در این نسخه نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
                'label_block' => true,
                'condition'   => array( 'sample_notice_enabled' => 'yes' ),
            )
        );

        $this->end_controls_section();

        /* ---------- 7) استایل کلی فوتر ---------- */
        $this->start_controls_section(
            'section_style_footer',
            array(
                'label' => 'استایل کلی فوتر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'footer_bg',
            array(
                'label'     => 'پس‌زمینه فوتر',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'footer_padding',
            array(
                'label'      => 'فاصله داخلی فوتر',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-inner' => 'padding-top: {{TOP}}{{UNIT}} !important; padding-bottom: {{BOTTOM}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 8) استایل برند و شبکه‌های اجتماعی ---------- */
        $this->start_controls_section(
            'section_style_brand',
            array(
                'label' => 'استایل برند و شبکه‌های اجتماعی',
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
            'blurb_color',
            array(
                'label'     => 'رنگ متن توضیح کوتاه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-blurb' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'blurb_size',
            array(
                'label'      => 'اندازه فونت توضیح کوتاه',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 20 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-blurb' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_color',
            array(
                'label'     => 'رنگ آیکون شبکه‌های اجتماعی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a, {{WRAPPER}} .iv-footer-social a svg, {{WRAPPER}} .iv-footer-social a i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_hover_color',
            array(
                'label'     => 'رنگ آیکون شبکه‌های اجتماعی در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a:hover, {{WRAPPER}} .iv-footer-social a:hover svg, {{WRAPPER}} .iv-footer-social a:hover i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_icon_size',
            array(
                'label'      => 'اندازه آیکون شبکه‌های اجتماعی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 40 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-social a svg, {{WRAPPER}} .iv-footer-social a i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 9) استایل ستون‌های لینک ---------- */
        $this->start_controls_section(
            'section_style_cols',
            array(
                'label' => 'استایل ستون‌های لینک',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'col_title_color',
            array(
                'label'     => 'رنگ عنوان ستون (h3)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'col_title_size',
            array(
                'label'      => 'اندازه فونت عنوان ستون',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 26 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-col h3' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'col_link_color',
            array(
                'label'     => 'رنگ لینک‌های ستون',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul li a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'col_link_hover_color',
            array(
                'label'     => 'رنگ لینک‌های ستون در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul li a:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'col_link_size',
            array(
                'label'      => 'اندازه فونت لینک‌های ستون',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-col ul li a' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'contact_text_color',
            array(
                'label'     => 'رنگ متن ستون آدرس دفتر',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'contact_icon_color',
            array(
                'label'     => 'رنگ آیکون ستون آدرس دفتر',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li svg, {{WRAPPER}} .iv-footer-contact li i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'contact_icon_size',
            array(
                'label'      => 'اندازه آیکون ستون آدرس دفتر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-contact li svg, {{WRAPPER}} .iv-footer-contact li i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 10) استایل نوار پایینی ---------- */
        $this->start_controls_section(
            'section_style_bottom',
            array(
                'label' => 'استایل نوار پایینی',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'bottom_text_color',
            array(
                'label'     => 'رنگ متن کپی‌رایت',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-bottom' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'bottom_size',
            array(
                'label'      => 'اندازه فونت نوار پایینی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 18 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-bottom' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 11) چیدمان و واکنش‌گرا ---------- */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'footer_grid_gap',
            array(
                'label'      => 'فاصله بین ستون‌های فوتر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'footer_columns',
            array(
                'label'     => 'تعداد ستون‌های فوتر',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '1' => '۱ ستون',
                    '2' => '۲ ستون',
                    '3' => '۳ ستون',
                    '4' => '۴ ستون',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr)) !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /* =====================================================================
     *  ابزار کمکی
     * ===================================================================== */

    /**
     * اعتبارسنجی و پاک‌سازی SVG سفارشی.
     *
     * @param string $svg کد SVG ورودی.
     * @return string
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

        $dom  = new DOMDocument( '1.0', 'UTF-8' );
        $prev = libxml_use_internal_errors( true );
        $ok   = $dom->loadXML( $svg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
        libxml_clear_errors();
        libxml_use_internal_errors( $prev );

        if ( ! $ok || ! $dom->documentElement || 'svg' !== strtolower( $dom->documentElement->nodeName ) ) {
            return '';
        }

        $this->clean_svg_node( $dom->documentElement, $allowed_tags, $allowed_attrs );
        $out = $dom->saveXML( $dom->documentElement );
        return $out ? $out : '';
    }

    /**
     * پاک‌سازی بازگشتی گره‌های SVG.
     *
     * @param DOMNode $node  گره.
     * @param array   $tags  تگ‌های مجاز.
     * @param array   $attrs ویژگی‌های مجاز.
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
                $attr_names = array();
                foreach ( $child->attributes as $attr ) {
                    $attr_names[] = $attr->nodeName;
                }
                foreach ( $attr_names as $attr_name ) {
                    $lower = strtolower( $attr_name );
                    if ( 0 === strpos( $lower, 'on' ) ) {
                        $child->removeAttribute( $attr_name );
                        continue;
                    }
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
                $remove[] = $child;
            }
        }
        foreach ( $remove as $rem ) {
            $node->removeChild( $rem );
        }
    }

    /**
     * رندر نشان پیش‌فرض طرح.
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

        if ( 'image' === $source && ! empty( $settings['brand_image']['url'] ) ) {
            $id  = ! empty( $settings['brand_image']['id'] ) ? absint( $settings['brand_image']['id'] ) : 0;
            $alt = ! empty( $settings['brand_image']['alt'] ) ? $settings['brand_image']['alt'] : '';

            if ( $id ) {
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
            }
            return '<img class="iv-brand-mark" src="' . esc_url( $settings['brand_image']['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" />';
        }

        if ( 'svg' === $source ) {
            $raw = isset( $settings['brand_svg'] ) ? $settings['brand_svg'] : '';
            $svg = $this->sanitize_svg( $raw );
            if ( '' !== $svg ) {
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

    /**
     * ساخت رشته ویژگی‌های لینک (target/rel).
     *
     * @param array $link لینک.
     * @return string
     */
    protected function link_attrs( $link ) {
        $attrs = '';
        if ( ! empty( $link['is_external'] ) ) {
            $attrs .= ' target="_blank"';
        }
        if ( ! empty( $link['nofollow'] ) ) {
            $attrs .= ' rel="nofollow"';
        }
        return $attrs;
    }

    /* =====================================================================
     *  رندر
     * ===================================================================== */

    protected function render() {
        $settings = $this->get_settings_for_display();

        $brand_link = isset( $settings['brand_link'] ) ? $settings['brand_link'] : array();
        $brand_url  = ! empty( $brand_link['url'] ) ? $brand_link['url'] : '#iv-hero';
        $brand_attrs = $this->link_attrs( $brand_link );

        $brand_name  = isset( $settings['brand_name'] ) ? $settings['brand_name'] : '';
        $brand_sub   = isset( $settings['brand_sub'] ) ? $settings['brand_sub'] : '';
        $brand_blurb = isset( $settings['brand_blurb'] ) ? $settings['brand_blurb'] : '';
        $brand_mark  = $this->render_brand_mark();

        $socials  = isset( $settings['socials'] ) && is_array( $settings['socials'] ) ? $settings['socials'] : array();
        $quick_links    = isset( $settings['quick_links'] ) && is_array( $settings['quick_links'] ) ? $settings['quick_links'] : array();
        $services_links = isset( $settings['services_links'] ) && is_array( $settings['services_links'] ) ? $settings['services_links'] : array();
        $contact_items  = isset( $settings['contact_items'] ) && is_array( $settings['contact_items'] ) ? $settings['contact_items'] : array();

        $quick_title    = isset( $settings['quick_title'] ) ? $settings['quick_title'] : '';
        $services_title = isset( $settings['services_title'] ) ? $settings['services_title'] : '';
        $contact_title  = isset( $settings['contact_title'] ) ? $settings['contact_title'] : '';

        $copyright_year   = isset( $settings['copyright_year'] ) ? $settings['copyright_year'] : '';
        $copyright_brand  = isset( $settings['copyright_brand'] ) ? $settings['copyright_brand'] : '';
        $copyright_suffix = isset( $settings['copyright_suffix'] ) ? $settings['copyright_suffix'] : '';

        $sample_notice_enabled = isset( $settings['sample_notice_enabled'] ) && 'yes' === $settings['sample_notice_enabled'];
        $sample_notice         = isset( $settings['sample_notice'] ) ? $settings['sample_notice'] : '';
        ?>
        <footer class="iv-footer">
            <div class="iv-hairline-gold"></div>
            <div class="iv-container iv-footer-inner">
                <div class="iv-footer-grid">

                    <div class="iv-footer-col iv-footer-brand">
                        <a href="<?php echo esc_url( $brand_url ); ?>" class="iv-brand"<?php echo $brand_attrs; // phpcs:ignore ?>>
                            <?php echo $brand_mark; // phpcs:ignore ?>
                            <span class="iv-brand-text">
								<span class="iv-brand-name"><?php echo esc_html( $brand_name ); ?></span>
								<span class="iv-brand-sub"><?php echo esc_html( $brand_sub ); ?></span>
							</span>
                        </a>
                        <?php if ( $brand_blurb ) : ?>
                            <p class="iv-footer-blurb"><?php echo esc_html( $brand_blurb ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $socials ) ) : ?>
                            <div class="iv-footer-social">
                                <?php foreach ( $socials as $social ) : ?>
                                    <?php
                                    $s_link = isset( $social['social_link'] ) ? $social['social_link'] : array();
                                    $s_url  = ! empty( $s_link['url'] ) ? $s_link['url'] : '#';
                                    $s_attrs = $this->link_attrs( $s_link );
                                    $s_aria = isset( $social['social_aria'] ) ? $social['social_aria'] : '';
                                    $s_type = isset( $social['social_contact_type'] ) ? trim( (string) $social['social_contact_type'] ) : '';

                                    $s_icon = $this->render_icon(
                                        isset( $social['social_icon'] ) ? $social['social_icon'] : array(),
                                        array( 'aria-hidden' => 'true' ),
                                        'fas fa-link'
                                    );
                                    ?>
                                    <a href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_attrs; // phpcs:ignore ?> aria-label="<?php echo esc_attr( $s_aria ); ?>"<?php echo '' !== $s_type ? ' data-iv-contact="' . esc_attr( $s_type ) . '"' : ''; ?>>
                                        <?php echo $s_icon; // phpcs:ignore ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ( ! empty( $quick_links ) ) : ?>
                        <div class="iv-footer-col">
                            <h3><?php echo esc_html( $quick_title ); ?></h3>
                            <ul>
                                <?php foreach ( $quick_links as $q ) : ?>
                                    <?php
                                    $q_link = isset( $q['q_link'] ) ? $q['q_link'] : array();
                                    $q_url  = ! empty( $q_link['url'] ) ? $q_link['url'] : '#';
                                    $q_attrs = $this->link_attrs( $q_link );
                                    ?>
                                    <li>
                                        <a href="<?php echo esc_url( $q_url ); ?>"<?php echo $q_attrs; // phpcs:ignore ?>>
                                            <?php echo esc_html( isset( $q['q_label'] ) ? $q['q_label'] : '' ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $services_links ) ) : ?>
                        <div class="iv-footer-col">
                            <h3><?php echo esc_html( $services_title ); ?></h3>
                            <ul>
                                <?php foreach ( $services_links as $s ) : ?>
                                    <?php
                                    $s_link = isset( $s['s_link'] ) ? $s['s_link'] : array();
                                    $s_url  = ! empty( $s_link['url'] ) ? $s_link['url'] : '#';
                                    $s_attrs = $this->link_attrs( $s_link );
                                    ?>
                                    <li>
                                        <a href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_attrs; // phpcs:ignore ?>>
                                            <?php echo esc_html( isset( $s['s_label'] ) ? $s['s_label'] : '' ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $contact_items ) ) : ?>
                        <div class="iv-footer-col">
                            <h3><?php echo esc_html( $contact_title ); ?></h3>
                            <ul class="iv-footer-contact">
                                <?php foreach ( $contact_items as $ci ) : ?>
                                    <?php
                                    $c_text = isset( $ci['c_text'] ) ? $ci['c_text'] : '';
                                    $c_key  = isset( $ci['c_contact_value_key'] ) ? trim( (string) $ci['c_contact_value_key'] ) : '';

                                    $c_icon = $this->render_icon(
                                        isset( $ci['c_icon'] ) ? $ci['c_icon'] : array(),
                                        array( 'aria-hidden' => 'true' ),
                                        'fas fa-map-marker-alt'
                                    );
                                    ?>
                                    <li>
                                        <?php echo $c_icon; // phpcs:ignore ?>
                                        <span<?php echo '' !== $c_key ? ' data-iv-contact-value="' . esc_attr( $c_key ) . '"' : ''; ?>>
											<?php echo esc_html( $c_text ); ?>
										</span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="iv-footer-bottom">
                    <div>© <?php echo esc_html( $copyright_year ); ?> <b><?php echo esc_html( $copyright_brand ); ?></b> <?php echo esc_html( $copyright_suffix ); ?></div>
                    <?php if ( $sample_notice_enabled && $sample_notice ) : ?>
                        <div class="iv-footer-sample"><?php echo esc_html( $sample_notice ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
        <?php
    }
}