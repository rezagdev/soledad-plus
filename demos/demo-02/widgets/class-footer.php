<?php
/**
 * Elementor Widget: IV Footer (فوتر)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Footer_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-footer';
    }

    public function get_title() {
        return 'فوتر آریانا';
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'footer', 'فوتر', 'menu', 'iv' );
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
    /**
     * پاک‌سازی امن SVG سفارشی (فهرست مجاز تگ‌ها و ویژگی‌ها)
     *
     * @param string $svg کد SVG خام.
     * @return string SVG پاک‌سازی‌شده یا رشته خالی.
     */
    private function sanitize_svg( $svg ) {
        $svg = trim( (string) $svg );
        if ( '' === $svg ) {
            return '';
        }

        // تگ‌های مجاز SVG
        $allowed_tags = array(
            'svg'             => array(
                'xmlns'       => true,
                'viewbox'     => true,
                'width'       => true,
                'height'      => true,
                'fill'        => true,
                'stroke'      => true,
                'stroke-width'=> true,
                'aria-hidden' => true,
                'focusable'   => true,
                'class'       => true,
                'role'        => true,
            ),
            'g'               => array( 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'opacity' => true, 'transform' => true ),
            'path'            => array( 'd' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'opacity' => true ),
            'rect'            => array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-opacity' => true, 'opacity' => true ),
            'circle'          => array( 'cx' => true, 'cy' => true, 'r' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'opacity' => true ),
            'ellipse'         => array( 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'opacity' => true ),
            'line'            => array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true ),
            'polyline'        => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true ),
            'polygon'         => array( 'points' => true, 'fill' => true, 'stroke' => true, 'stroke-width' => true ),
            'defs'            => array(),
            'lineargradient'  => array( 'id' => true, 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ),
            'radialgradient'  => array( 'id' => true, 'cx' => true, 'cy' => true, 'r' => true ),
            'stop'            => array( 'offset' => true, 'stop-color' => true, 'stop-opacity' => true ),
        );

        // تگ‌های خطرناک حذف شوند
        $svg = preg_replace( '#<\s*(script|foreignObject|iframe|object|embed)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $svg );
        $svg = preg_replace( '#<\s*(script|foreignObject|iframe|object|embed)[^>]*/?>#is', '', $svg );

        // حذف ویژگی‌های رویدادی (on*) و href/xlink:href ناامن
        $svg = preg_replace( '#\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#i', '', $svg );
        $svg = preg_replace( '#\s+(xlink:href|href)\s*=\s*("|\')\s*(javascript:|data:text/html)[^"\']*("|\')#i', '', $svg );

        // پاک‌سازی با wp_kses
        $clean = wp_kses( $svg, $allowed_tags );

        return $clean;
    }

    protected function register_controls() {

        /* ============================================================
         * 1) برند (لوگو + نام + توضیح)
         * ============================================================ */
        $this->start_controls_section(
            'section_brand',
            array(
                'label' => 'برند (لوگو و معرفی)',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'brand_link',
            array(
                'label'       => 'لینک برند',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-hero' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'logo_source',
            array(
                'label'   => 'منبع لوگو',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => array(
                    'default' => 'پیش‌فرض طرح (SVG اصلی)',
                    'image'   => 'تصویر سفارشی',
                    'svg'     => 'SVG سفارشی',
                ),
            )
        );

        $this->add_control(
            'logo_image',
            array(
                'label'     => 'تصویر لوگو',
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'condition' => array( 'logo_source' => 'image' ),
            )
        );

        $this->add_control(
            'logo_svg',
            array(
                'label'       => 'کد SVG سفارشی',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'rows'        => 6,
                'description' => 'کد SVG خام را وارد کنید. تگ‌های خطرناک و ویژگی‌های رویدادی حذف می‌شوند.',
                'condition'   => array( 'logo_source' => 'svg' ),
            )
        );

        $this->add_control(
            'brand_name',
            array(
                'label'       => 'نام برند',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آریانا',
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_sub',
            array(
                'label'       => 'زیرعنوان برند (لاتین)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'ARIANA',
                'label_block' => true,
            )
        );

        $this->add_control(
            'brand_blurb',
            array(
                'label'       => 'متن معرفی برند',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'ارائه خدمات تخصصی پوست، مو و زیبایی با تمرکز بر کیفیت، مراقبت و رضایت مراجعه‌کنندگان. (نسخه‌ی نمونه)',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) شبکه‌های اجتماعی
         * ============================================================ */
        $this->start_controls_section(
            'section_social',
            array(
                'label' => 'شبکه‌های اجتماعی',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $social_repeater = new \Elementor\Repeater();

        $social_repeater->add_control(
            'social_icon',
            array(
                'label'   => 'آیکون',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-phone',
                    'library' => 'fa-solid',
                ),
            )
        );

        $social_repeater->add_control(
            'social_link',
            array(
                'label'       => 'لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array( 'url' => '#' ),
                'label_block' => true,
            )
        );

        $social_repeater->add_control(
            'social_label',
            array(
                'label'       => 'برچسب دسترس‌پذیری (aria-label)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تماس تلفنی',
                'label_block' => true,
            )
        );

        $social_repeater->add_control(
            'social_data_key',
            array(
                'label'       => 'کلید data-iv-contact (اختیاری)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'مثلاً phone یا whatsapp؛ در صورت وارد کردن، صفت data-iv-contact روی لینک اضافه می‌شود.',
            )
        );

        $this->add_control(
            'social_items',
            array(
                'label'       => 'آیتم‌های شبکه‌های اجتماعی',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $social_repeater->get_controls(),
                'default'     => array(
                    array(
                        'social_icon'     => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'social_link'     => array( 'url' => 'tel:+985130000000' ),
                        'social_label'    => 'تماس تلفنی',
                        'social_data_key' => 'phone',
                    ),
                    array(
                        'social_icon'     => array( 'value' => 'fab fa-whatsapp', 'library' => 'fa-brands' ),
                        'social_link'     => array( 'url' => 'https://wa.me/985130000000', 'is_external' => true, 'nofollow' => true ),
                        'social_label'    => 'واتساپ',
                        'social_data_key' => 'whatsapp',
                    ),
                    array(
                        'social_icon'     => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'social_link'     => array( 'url' => 'mailto:info@example.ir' ),
                        'social_label'    => 'ایمیل',
                        'social_data_key' => '',
                    ),
                ),
                'title_field' => '{{{ social_label }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) ستون‌های لینک (Repeater — هر ستون می‌تواند از منوی وردپرس یا لینک دستی تغذیه شود)
         * ============================================================ */
        $this->start_controls_section(
            'section_link_columns',
            array(
                'label' => 'ستون‌های لینک',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        // دریافت فهرست‌های واقعی وردپرس
        $menus_options = array( '' => '— انتخاب فهرست —' );
        $menus         = wp_get_nav_menus();
        if ( ! empty( $menus ) && ! is_wp_error( $menus ) ) {
            foreach ( $menus as $menu ) {
                $menus_options[ $menu->term_id ] = $menu->name;
            }
        }

        $col_repeater = new \Elementor\Repeater();

        $col_repeater->add_control(
            'col_title',
            array(
                'label'       => 'عنوان ستون',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دسترسی سریع',
                'label_block' => true,
            )
        );

        $col_repeater->add_control(
            'col_source',
            array(
                'label'   => 'منبع لینک‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'manual',
                'options' => array(
                    'manual' => 'لینک‌های دستی (Repeater)',
                    'menu'   => 'فهرست وردپرس',
                ),
            )
        );

        $col_repeater->add_control(
            'col_menu_id',
            array(
                'label'     => 'انتخاب فهرست وردپرس',
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => $menus_options,
                'default'   => '',
                'condition' => array( 'col_source' => 'menu' ),
            )
        );

        $col_repeater->add_control(
            'col_menu_depth',
            array(
                'label'     => 'عمق منو',
                'type'      => \Elementor\Controls_Manager::NUMBER,
                'default'   => 1,
                'min'       => 1,
                'max'       => 3,
                'condition' => array( 'col_source' => 'menu' ),
            )
        );

        $link_repeater = new \Elementor\Repeater();

        $link_repeater->add_control(
            'link_text',
            array(
                'label'       => 'متن لینک',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'درباره کلینیک',
                'label_block' => true,
            )
        );

        $link_repeater->add_control(
            'link_url',
            array(
                'label'       => 'آدرس لینک',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array( 'url' => '#' ),
                'label_block' => true,
            )
        );

        $col_repeater->add_control(
            'col_links',
            array(
                'label'       => 'لینک‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $link_repeater->get_controls(),
                'default'     => array(
                    array(
                        'link_text' => 'درباره کلینیک',
                        'link_url'  => array( 'url' => '#iv-about' ),
                    ),
                ),
                'title_field' => '{{{ link_text }}}',
                'condition'   => array( 'col_source' => 'manual' ),
            )
        );

        $this->add_control(
            'link_columns',
            array(
                'label'       => 'ستون‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $col_repeater->get_controls(),
                'default'     => array(
                    array(
                        'col_title'  => 'دسترسی سریع',
                        'col_source' => 'manual',
                        'col_links'  => array(
                            array( 'link_text' => 'درباره کلینیک', 'link_url' => array( 'url' => '#iv-about' ) ),
                            array( 'link_text' => 'خدمات', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'پزشکان', 'link_url' => array( 'url' => '#iv-doctors' ) ),
                            array( 'link_text' => 'مقالات', 'link_url' => array( 'url' => '#iv-articles' ) ),
                            array( 'link_text' => 'تماس با ما', 'link_url' => array( 'url' => '#iv-contact' ) ),
                            array( 'link_text' => 'اینستاگرام', 'link_url' => array( 'url' => 'https://instagram.com/ariana-clinic.example' ) ),
                        ),
                    ),
                    array(
                        'col_title'  => 'خدمات',
                        'col_source' => 'manual',
                        'col_links'  => array(
                            array( 'link_text' => 'جوان‌سازی و مراقبت پوست', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'لیزر و رفع موهای زائد', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'تزریقات زیبایی', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'درمان مشکلات پوست', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'مراقبت و تقویت مو', 'link_url' => array( 'url' => '#iv-services' ) ),
                            array( 'link_text' => 'پاک‌سازی و فیشیال', 'link_url' => array( 'url' => '#iv-services' ) ),
                        ),
                    ),
                ),
                'title_field' => '{{{ col_title }}}',
            )
        );

        $this->add_control(
            'menus_notice',
            array(
                'type' => \Elementor\Controls_Manager::RAW_HTML,
                'raw'  => '<p style="font-size:12px;color:#666;">اگر هنوز فهرستی در وردپرس نساخته‌اید، از «نمایش > فهرست‌ها» یک فهرست ایجاد کنید. لینک‌های فهرست انتخاب‌شده با <code>wp_nav_menu()</code> در همان محل ستون رندر می‌شوند.</p>',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) ستون اطلاعات تماس
         * ============================================================ */
        $this->start_controls_section(
            'section_contact_col',
            array(
                'label' => 'ستون اطلاعات تماس',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'contact_col_title',
            array(
                'label'       => 'عنوان ستون',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آدرس دفتر',
                'label_block' => true,
            )
        );

        $contact_repeater = new \Elementor\Repeater();

        $contact_repeater->add_control(
            'contact_icon',
            array(
                'label'   => 'آیکون',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-map-marker-alt',
                    'library' => 'fa-solid',
                ),
            )
        );

        $contact_repeater->add_control(
            'contact_text',
            array(
                'label'       => 'متن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'آدرس کلینیک — تهران، خیابان نمونه، کلینیک تخصصی آریانا (نشانی نمونه)',
                'label_block' => true,
            )
        );

        $contact_repeater->add_control(
            'contact_data_key',
            array(
                'label'       => 'کلید data-iv-contact-value (اختیاری)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'مثلاً phone یا email؛ در صورت وارد کردن، صفت data-iv-contact-value روی span اضافه می‌شود.',
            )
        );

        $this->add_control(
            'contact_items',
            array(
                'label'       => 'آیتم‌های اطلاعات تماس',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $contact_repeater->get_controls(),
                'default'     => array(
                    array(
                        'contact_icon'     => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ),
                        'contact_text'     => 'آدرس کلینیک — تهران، خیابان نمونه، کلینیک تخصصی آریانا (نشانی نمونه)',
                        'contact_data_key' => '',
                    ),
                    array(
                        'contact_icon'     => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ),
                        'contact_text'     => 'ساعات فعالیت — شنبه تا پنجشنبه: ۹ تا ۲۰ (ساعات نمونه)',
                        'contact_data_key' => '',
                    ),
                    array(
                        'contact_icon'     => array( 'value' => 'fas fa-phone', 'library' => 'fa-solid' ),
                        'contact_text'     => '+98 51 3000 0000',
                        'contact_data_key' => 'phone',
                    ),
                    array(
                        'contact_icon'     => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ),
                        'contact_text'     => 'info@example.ir',
                        'contact_data_key' => 'email',
                    ),
                ),
                'title_field' => '{{{ contact_text }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) نوار پایین (کپی‌رایت + یادداشت)
         * ============================================================ */
        $this->start_controls_section(
            'section_bottom',
            array(
                'label' => 'نوار پایین',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'copyright_text',
            array(
                'label'       => 'متن کپی‌رایت',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '© ۱۴۰۵ آریانا — تمامی حقوق محفوظ است.',
                'label_block' => true,
            )
        );

        $this->add_control(
            'show_sample_note',
            array(
                'label'        => 'نمایش یادداشت نمونه',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'sample_note',
            array(
                'label'       => 'متن یادداشت نمونه',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اطلاعات تماس و نشانی‌ها در این نسخه نمونه است و باید پیش از انتشار شخصی‌سازی شود.',
                'rows'        => 2,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل: پس‌زمینه و فاصله فوتر
         * ============================================================ */
        $this->start_controls_section(
            'style_footer',
            array(
                'label' => 'پس‌زمینه و فاصله فوتر',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            array(
                'name'     => 'footer_bg',
                'types'    => array( 'classic', 'gradient' ),
                'selector' => '{{WRAPPER}}.iv-footer',
            )
        );

        $this->add_responsive_control(
            'footer_padding',
            array(
                'label'      => 'فاصله داخلی فوتر',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-footer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'hairline_color',
            array(
                'label'     => 'رنگ خط طلایی بالا',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hairline-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل: برند
         * ============================================================ */
        $this->start_controls_section(
            'style_brand',
            array(
                'label' => 'برند',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'brand_mark_size',
            array(
                'label'      => 'ابعاد نشان (SVG/تصویر)',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 20, 'max' => 120 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_name_color',
            array(
                'label'     => 'رنگ نام برند',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-name' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'brand_name_typography',
                'selector' => '{{WRAPPER}} .iv-brand-name',
            )
        );

        $this->add_control(
            'brand_sub_color',
            array(
                'label'     => 'رنگ زیرعنوان برند',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-brand-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'brand_blurb_color',
            array(
                'label'     => 'رنگ متن معرفی',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-blurb' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'brand_blurb_typography',
                'selector' => '{{WRAPPER}} .iv-footer-blurb',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: شبکه‌های اجتماعی
         * ============================================================ */
        $this->start_controls_section(
            'style_social',
            array(
                'label' => 'شبکه‌های اجتماعی',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'social_color',
            array(
                'label'     => 'رنگ آیکون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a'     => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-footer-social a svg' => 'stroke: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'social_size',
            array(
                'label'      => 'ابعاد دکمه اجتماعی',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 20, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-footer-social a' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_hover_color',
            array(
                'label'     => 'رنگ آیکون Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a:hover'     => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-footer-social a:hover svg' => 'stroke: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'social_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-social a:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: ستون‌های لینک
         * ============================================================ */
        $this->start_controls_section(
            'style_link_columns',
            array(
                'label' => 'ستون‌های لینک',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'col_title_color',
            array(
                'label'     => 'رنگ عنوان ستون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'col_title_typography',
                'selector' => '{{WRAPPER}} .iv-footer-col h3',
            )
        );

        $this->add_control(
            'link_color',
            array(
                'label'     => 'رنگ لینک‌ها',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul a' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'link_typography',
                'selector' => '{{WRAPPER}} .iv-footer-col ul a',
            )
        );

        $this->add_control(
            'link_hover_color',
            array(
                'label'     => 'رنگ لینک Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-col ul a:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: ستون اطلاعات تماس
         * ============================================================ */
        $this->start_controls_section(
            'style_contact_col',
            array(
                'label' => 'ستون اطلاعات تماس',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'contact_icon_color',
            array(
                'label'     => 'رنگ آیکون‌ها',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-footer-contact li i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'contact_text_color',
            array(
                'label'     => 'رنگ متن اطلاعات',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-contact li span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'contact_text_typography',
                'selector' => '{{WRAPPER}} .iv-footer-contact li span',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: نوار پایین
         * ============================================================ */
        $this->start_controls_section(
            'style_bottom',
            array(
                'label' => 'نوار پایین',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'copyright_color',
            array(
                'label'     => 'رنگ متن کپی‌رایت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-bottom' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'copyright_typography',
                'selector' => '{{WRAPPER}} .iv-footer-bottom',
            )
        );

        $this->add_control(
            'sample_note_color',
            array(
                'label'     => 'رنگ یادداشت نمونه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-footer-sample' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'sample_note_typography',
                'selector' => '{{WRAPPER}} .iv-footer-sample',
            )
        );

        $this->end_controls_section();
    }

    /**
     * رندر ستون لینک (دستی یا منوی وردپرس)
     */
    private function render_link_column( $column ) {
        $title  = ! empty( $column['col_title'] ) ? $column['col_title'] : '';
        $source = ! empty( $column['col_source'] ) ? $column['col_source'] : 'manual';
        ?>
        <div class="iv-footer-col">
            <?php if ( '' !== $title ) : ?>
                <h3><?php echo esc_html( $title ); ?></h3>
            <?php endif; ?>

            <?php if ( 'menu' === $source ) :
                $menu_id = ! empty( $column['col_menu_id'] ) ? absint( $column['col_menu_id'] ) : 0;
                $depth   = ! empty( $column['col_menu_depth'] ) ? absint( $column['col_menu_depth'] ) : 1;

                if ( $menu_id ) {
                    wp_nav_menu(
                        array(
                            'menu'        => $menu_id,
                            'container'   => false,
                            'menu_class'  => '',
                            'menu_id'     => '',
                            'depth'       => $depth,
                            'fallback_cb' => false,
                            'echo'        => true,
                        )
                    );
                } elseif ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                    echo '<p style="font-size:12px;color:#999;">فهرستی انتخاب نشده است.</p>';
                }
                ?>
            <?php else :
                $links = ! empty( $column['col_links'] ) ? $column['col_links'] : array();
                if ( ! empty( $links ) ) : ?>
                    <ul>
                        <?php foreach ( $links as $link ) :
                            $l_text = ! empty( $link['link_text'] ) ? $link['link_text'] : '';
                            $l_url  = ! empty( $link['link_url']['url'] ) ? $link['link_url']['url'] : '#';
                            $l_tgt  = ! empty( $link['link_url']['is_external'] ) ? ' target="_blank"' : '';
                            $l_nf   = ! empty( $link['link_url']['nofollow'] ) ? ' rel="nofollow"' : '';
                            if ( '' === $l_text ) {
                                continue;
                            }
                            ?>
                            <li><a href="<?php echo esc_url( $l_url ); ?>"<?php echo $l_tgt . $l_nf; ?>><?php echo esc_html( $l_text ); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php
    }

    /**
     * رندر خروجی
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $brand_url    = ! empty( $settings['brand_link']['url'] ) ? $settings['brand_link']['url'] : '#iv-hero';
        $brand_tgt    = ! empty( $settings['brand_link']['is_external'] ) ? ' target="_blank"' : '';
        $brand_nf     = ! empty( $settings['brand_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        $logo_source  = ! empty( $settings['logo_source'] ) ? $settings['logo_source'] : 'default';
        $brand_name   = ! empty( $settings['brand_name'] ) ? $settings['brand_name'] : '';
        $brand_sub    = ! empty( $settings['brand_sub'] ) ? $settings['brand_sub'] : '';
        $brand_blurb  = ! empty( $settings['brand_blurb'] ) ? $settings['brand_blurb'] : '';

        $social_items = ! empty( $settings['social_items'] ) ? $settings['social_items'] : array();
        $link_cols    = ! empty( $settings['link_columns'] ) ? $settings['link_columns'] : array();
        $contact_col  = ! empty( $settings['contact_col_title'] ) ? $settings['contact_col_title'] : '';
        $contact_items= ! empty( $settings['contact_items'] ) ? $settings['contact_items'] : array();

        $copyright    = ! empty( $settings['copyright_text'] ) ? $settings['copyright_text'] : '';
        $show_sample  = ( 'yes' === $settings['show_sample_note'] );
        $sample_note  = ! empty( $settings['sample_note'] ) ? $settings['sample_note'] : '';

        // SVG پیش‌فرض لوگو (عیناً از HTML اصلی)
        $default_logo_svg = '<svg class="iv-brand-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
        <rect x="1" y="1" width="62" height="62" rx="15" fill="var(--iv-mark-bg)" stroke="var(--iv-mark-fg)" stroke-opacity=".55" stroke-width="1.5"/>
        <path d="M32 44c-7 1.5-12-2-12-7.5 0-4 2.6-7.3 6-9.5 1.6-1 2.2-2.3 2.4-4l.7-5c.6 2.3 1.6 4 2.9 5 3.4 2.2 6 5.5 6 9.5 0 5.5-5 9-12 7.5z" fill="none" stroke="var(--iv-mark-fg)" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" opacity=".95"/>
        <path d="M32 18c3.2-2.6 7-1.8 8.2 1.2 3-.8 5.6 1.4 4.8 4.4 2.6 1.6 2.4 5-.6 6.2" fill="none" stroke="var(--iv-mark-fg)" stroke-width="1.7" stroke-linecap="round" opacity=".75"/>
        <path d="M32 29v10M27 34h10" stroke="var(--iv-mark-fg)" stroke-width="2.3" stroke-linecap="round"/>
      </svg>';

        // انتخاب خروجی لوگو
        $logo_html = $default_logo_svg;
        if ( 'image' === $logo_source && ! empty( $settings['logo_image']['url'] ) ) {
            $logo_html = '<img class="iv-brand-mark" src="' . esc_url( $settings['logo_image']['url'] ) . '" alt="' . esc_attr( $brand_name ) . '" loading="lazy" decoding="async"/>';
        } elseif ( 'svg' === $logo_source && ! empty( $settings['logo_svg'] ) ) {
            $clean_svg = $this->sanitize_svg( $settings['logo_svg'] );
            if ( '' !== $clean_svg ) {
                // اطمینان از داشتن کلاس iv-brand-mark برای استایل‌دهی
                if ( false === strpos( $clean_svg, 'iv-brand-mark' ) ) {
                    $clean_svg = preg_replace( '/<svg\b/i', '<svg class="iv-brand-mark"', $clean_svg, 1 );
                }
                $logo_html = $clean_svg;
            }
        }
        ?>
        <footer class="iv-footer">
            <div class="iv-hairline-gold"></div>
            <div class="iv-container iv-footer-inner">
                <div class="iv-footer-grid">

                    <!-- ستون برند -->
                    <div class="iv-footer-col iv-footer-brand">
                        <a href="<?php echo esc_url( $brand_url ); ?>" class="iv-brand"<?php echo $brand_tgt . $brand_nf; ?>>
                            <?php echo $logo_html; // SVG پاک‌سازی‌شده یا تصویر ?>
                            <span class="iv-brand-text">
                                <?php if ( '' !== $brand_name ) : ?>
                                    <span class="iv-brand-name"><?php echo esc_html( $brand_name ); ?></span>
                                <?php endif; ?>
                                <?php if ( '' !== $brand_sub ) : ?>
                                    <span class="iv-brand-sub"><?php echo esc_html( $brand_sub ); ?></span>
                                <?php endif; ?>
                            </span>
                        </a>

                        <?php if ( '' !== $brand_blurb ) : ?>
                            <p class="iv-footer-blurb"><?php echo esc_html( $brand_blurb ); ?></p>
                        <?php endif; ?>

                        <?php if ( ! empty( $social_items ) ) : ?>
                            <div class="iv-footer-social">
                                <?php foreach ( $social_items as $social ) :
                                    $s_url  = ! empty( $social['social_link']['url'] ) ? $social['social_link']['url'] : '#';
                                    $s_tgt  = ! empty( $social['social_link']['is_external'] ) ? ' target="_blank"' : '';
                                    $s_nf   = ! empty( $social['social_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                                    $s_lbl  = ! empty( $social['social_label'] ) ? $social['social_label'] : '';
                                    $s_dkey = ! empty( $social['social_data_key'] ) ? $social['social_data_key'] : '';

                                    $data_attr = ( '' !== $s_dkey ) ? ' data-iv-contact="' . esc_attr( $s_dkey ) . '"' : '';
                                    ?>
                                    <a href="<?php echo esc_url( $s_url ); ?>"<?php echo $s_tgt . $s_nf . $data_attr; ?> aria-label="<?php echo esc_attr( $s_lbl ); ?>">
                                        <?php
                                        if ( ! empty( $social['social_icon']['value'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $social['social_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        } else {
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            <?php
                                        }
                                        ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- ستون‌های لینک -->
                    <?php foreach ( $link_cols as $column ) :
                        $this->render_link_column( $column );
                    endforeach; ?>

                    <!-- ستون اطلاعات تماس -->
                    <div class="iv-footer-col">
                        <?php if ( '' !== $contact_col ) : ?>
                            <h3><?php echo esc_html( $contact_col ); ?></h3>
                        <?php endif; ?>
                        <?php if ( ! empty( $contact_items ) ) : ?>
                            <ul class="iv-footer-contact">
                                <?php foreach ( $contact_items as $contact ) :
                                    $c_text = ! empty( $contact['contact_text'] ) ? $contact['contact_text'] : '';
                                    $c_dkey = ! empty( $contact['contact_data_key'] ) ? $contact['contact_data_key'] : '';

                                    $data_attr = ( '' !== $c_dkey ) ? ' data-iv-contact-value="' . esc_attr( $c_dkey ) . '"' : '';
                                    if ( '' === $c_text ) {
                                        continue;
                                    }
                                    ?>
                                    <li>
                                        <?php
                                        if ( ! empty( $contact['contact_icon']['value'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $contact['contact_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        } else {
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21.5S5.5 15.6 5.5 10.5a6.5 6.5 0 1 1 13 0c0 5.1-6.5 11-6.5 11z" stroke-linejoin="round"/><circle cx="12" cy="10.5" r="2.6"/></svg>
                                            <?php
                                        }
                                        ?>
                                        <span<?php echo $data_attr; ?>><?php echo esc_html( $c_text ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                </div>

                <div class="iv-footer-bottom">
                    <?php if ( '' !== $copyright ) : ?>
                        <div><?php echo esc_html( $copyright ); ?></div>
                    <?php endif; ?>
                    <?php if ( $show_sample && '' !== $sample_note ) : ?>
                        <div class="iv-footer-sample"><?php echo esc_html( $sample_note ); ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </footer>
        <?php
    }
}