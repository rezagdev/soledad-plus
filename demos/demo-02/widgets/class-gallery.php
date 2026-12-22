<?php
/**
 * Elementor Widget: IV Gallery (نمونه‌کارها) — گالری + فیلتر + لایت‌باکس
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Gallery_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-gallery';
    }

    public function get_title() {
        return 'گالری نمونه‌کارها آریانا';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'gallery', 'گالری', 'lightbox', 'filter', 'iv', 'نمونه‌کار' );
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
                'default'     => 'نمونه‌کارها',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نگاهی به خدمات و تجربه‌های آریانا',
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
                'default'     => 'در این بخش می‌توانید نمونه‌هایی از محیط کلینیک، تجهیزات، خدمات و نتایج قابل ارائه را مشاهده کنید. برای مشاهده‌ی هر تصویر در اندازه‌ی بزرگ، روی آن کلیک کنید.',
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
         * 2) دسته‌بندی‌های فیلتر (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_filters',
            array(
                'label' => 'دسته‌بندی‌های فیلتر',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $filter_repeater = new \Elementor\Repeater();

        $filter_repeater->add_control(
            'filter_key',
            array(
                'label'       => 'کلید فیلتر',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'skin',
                'description' => 'کلید یکتا (انگلیسی) که در آیتم‌های گالری به‌عنوان data-cat استفاده می‌شود.',
            )
        );

        $filter_repeater->add_control(
            'filter_label',
            array(
                'label'       => 'برچسب فیلتر',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خدمات پوست',
                'label_block' => true,
            )
        );

        $this->add_control(
            'filters',
            array(
                'label'       => 'دسته‌بندی‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $filter_repeater->get_controls(),
                'default'     => array(
                    array(
                        'filter_key'   => 'skin',
                        'filter_label' => 'خدمات پوست',
                    ),
                    array(
                        'filter_key'   => 'rejuven',
                        'filter_label' => 'مراقبت و جوان‌سازی',
                    ),
                    array(
                        'filter_key'   => 'hair',
                        'filter_label' => 'خدمات مو',
                    ),
                    array(
                        'filter_key'   => 'clinic',
                        'filter_label' => 'محیط کلینیک',
                    ),
                ),
                'title_field' => '{{{ filter_label }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) آیتم‌های گالری (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_items',
            array(
                'label' => 'آیتم‌های گالری',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $item_repeater = new \Elementor\Repeater();

        $item_repeater->add_control(
            'item_image',
            array(
                'label'   => 'تصویر (بندانگشتی)',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $item_repeater->add_control(
            'item_full_image',
            array(
                'label'       => 'تصویر بزرگ (لایت‌باکس)',
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'description' => 'در صورت خالی بودن، همان تصویر بندانگشتی استفاده می‌شود.',
            )
        );

        $item_repeater->add_control(
            'item_alt',
            array(
                'label'       => 'متن جایگزین تصویر (alt)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $item_repeater->add_control(
            'item_lightbox_alt',
            array(
                'label'       => 'alt لایت‌باکس (data-alt)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $item_repeater->add_control(
            'item_caption',
            array(
                'label'       => 'عنوان روی تصویر (Caption)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خدمات تخصصی پوست',
                'label_block' => true,
            )
        );

        $item_repeater->add_control(
            'item_cat',
            array(
                'label'       => 'دسته‌بندی (data-cat)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'skin',
                'description' => 'کلید دسته باید با یکی از کلیدهای فیلتر بالا مطابقت داشته باشد.',
            )
        );

        $item_repeater->add_control(
            'item_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.05s)',
            )
        );

        $this->add_control(
            'gallery_items',
            array(
                'label'       => 'تصاویر گالری',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $item_repeater->get_controls(),
                'default'     => array(
                    array(
                        'item_caption'      => 'خدمات تخصصی پوست',
                        'item_cat'          => 'skin',
                        'item_alt'          => 'اجرای روش تخصصی خدمات پوست در آریانا',
                        'item_lightbox_alt' => 'خدمات تخصصی پوست',
                        'item_delay'        => '0s',
                    ),
                    array(
                        'item_caption'      => 'مراقبت تخصصی پوست',
                        'item_cat'          => 'skin',
                        'item_alt'          => 'مراقبت تخصصی پوست با درمال‌رولر',
                        'item_lightbox_alt' => 'مراقبت از پوست با روش‌های تخصصی',
                        'item_delay'        => '0.05s',
                    ),
                    array(
                        'item_caption'      => 'مراقبت و جوان‌سازی',
                        'item_cat'          => 'rejuven',
                        'item_alt'          => 'جوان‌سازی پوست با ماسک تخصصی',
                        'item_lightbox_alt' => 'جوان‌سازی و ماسک تخصصی',
                        'item_delay'        => '0.1s',
                    ),
                    array(
                        'item_caption'      => 'فیشیال تخصصی',
                        'item_cat'          => 'rejuven',
                        'item_alt'          => 'فیشیال تخصصی جوان‌سازی پوست',
                        'item_lightbox_alt' => 'فیشیال و جوان‌سازی پوست',
                        'item_delay'        => '0.15s',
                    ),
                    array(
                        'item_caption'      => 'خدمات مراقبت از مو',
                        'item_cat'          => 'hair',
                        'item_alt'          => 'مراقبت و برس‌کشی مو در آریانا',
                        'item_lightbox_alt' => 'خدمات مراقبت از مو',
                        'item_delay'        => '0.2s',
                    ),
                    array(
                        'item_caption'      => 'سلامت و تقویت مو',
                        'item_cat'          => 'hair',
                        'item_alt'          => 'ارزیابی سلامت و تقویت مو',
                        'item_lightbox_alt' => 'سلامت و تقویت مو',
                        'item_delay'        => '0.25s',
                    ),
                    array(
                        'item_caption'      => 'فضای پذیرش',
                        'item_cat'          => 'clinic',
                        'item_alt'          => 'فضای مدرن پذیرش کلینیک آریانا',
                        'item_lightbox_alt' => 'فضای پذیرش کلینیک آریانا',
                        'item_delay'        => '0.3s',
                    ),
                    array(
                        'item_caption'      => 'اتاق‌های درمان',
                        'item_cat'          => 'clinic',
                        'item_alt'          => 'اتاق‌های درمان آرام کلینیک',
                        'item_lightbox_alt' => 'اتاق‌های درمان کلینیک',
                        'item_delay'        => '0.35s',
                    ),
                ),
                'title_field' => '{{{ item_caption }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) یادداشت پایین
         * ============================================================ */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => 'یادداشت پایین',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'show_note',
            array(
                'label'        => 'نمایش یادداشت',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'note_text',
            array(
                'label'       => 'متن یادداشت',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'تصاویر این بخش نمونه‌اند و به نتایج درمان یا فضای واقعی کلینیک فرضی آریانا اشاره ندارند؛ هیچ ادعای قبل/بعد در این نسخه ارائه نمی‌شود.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) چیدمان سکشن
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

        $this->add_control(
            'filter_all_label',
            array(
                'label'       => 'برچسب دکمه «همه»',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'همه',
                'label_block' => true,
            )
        );

        $this->add_responsive_control(
            'grid_columns',
            array(
                'label'   => 'تعداد ستون‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => array(
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => 'فاصله بین تصاویر',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 60 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل: پس‌زمینه و فاصله سکشن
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
         * 7) استایل: برچسب (Eyebrow)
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

        $this->add_responsive_control(
            'eyebrow_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: عنوان و زیرعنوان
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

        $this->add_responsive_control(
            'heading_margin',
            array(
                'label'      => 'فاصله خارجی عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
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

        $this->add_responsive_control(
            'sub_margin',
            array(
                'label'      => 'فاصله خارجی زیرعنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: دکمه‌های فیلتر (Chips)
         * ============================================================ */
        $this->start_controls_section(
            'style_chips',
            array(
                'label' => 'دکمه‌های فیلتر (Chips)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'chip_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_border_color',
            array(
                'label'     => 'رنگ حاشیه دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'chip_typography',
                'selector' => '{{WRAPPER}} .iv-svc-chip',
            )
        );

        $this->add_responsive_control(
            'chip_padding',
            array(
                'label'      => 'فاصله داخلی دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-chip' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chip_radius',
            array(
                'label'      => 'گردی گوشه دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-chip' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chips_gap',
            array(
                'label'      => 'فاصله بین دکمه‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 40 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-chips' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'chips_margin_bottom',
            array(
                'label'      => 'فاصله پایین فیلترها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-chips' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_active_color',
            array(
                'label'     => 'رنگ متن دکمه فعال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip.iv-on' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_active_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه فعال',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip.iv-on' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_hover_color',
            array(
                'label'     => 'رنگ متن Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chip_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-chip:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: آیتم گالری
         * ============================================================ */
        $this->start_controls_section(
            'style_gallery_item',
            array(
                'label' => 'آیتم گالری',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'gal_item_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-item' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'gal_item_border',
                'selector' => '{{WRAPPER}} .iv-gal-item',
            )
        );

        $this->add_responsive_control(
            'gal_item_radius',
            array(
                'label'      => 'گردی گوشه آیتم',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'gal_item_height',
            array(
                'label'      => 'ارتفاع آیتم',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 100, 'max' => 600 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item' => 'height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'gal_img_fit',
            array(
                'label'   => 'نحوه نمایش تصویر',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => array(
                    ''        => 'پیش‌فرض طرح',
                    'cover'   => 'Cover',
                    'contain' => 'Contain',
                    'fill'    => 'Fill',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-item img' => 'object-fit: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'gal_item_box_shadow',
                'selector' => '{{WRAPPER}} .iv-gal-item',
            )
        );

        $this->add_control(
            'gal_item_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-item:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'gal_item_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-item:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: عنوان روی تصویر (Caption)
         * ============================================================ */
        $this->start_controls_section(
            'style_gallery_caption',
            array(
                'label' => 'عنوان روی تصویر (Caption)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'gal_cap_color',
            array(
                'label'     => 'رنگ متن عنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'gal_cap_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه عنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'gal_cap_typography',
                'selector' => '{{WRAPPER}} .iv-gal-cap',
            )
        );

        $this->add_responsive_control(
            'gal_cap_padding',
            array(
                'label'      => 'فاصله داخلی عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'gal_cap_radius',
            array(
                'label'      => 'گردی گوشه عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 12) استایل: یادداشت
         * ============================================================ */
        $this->start_controls_section(
            'style_note',
            array(
                'label' => 'یادداشت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'note_color',
            array(
                'label'     => 'رنگ متن یادداشت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'note_typography',
                'selector' => '{{WRAPPER}} .iv-gal-note',
            )
        );

        $this->add_responsive_control(
            'note_margin',
            array(
                'label'      => 'فاصله خارجی یادداشت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 13) استایل: لایت‌باکس
         * ============================================================ */
        $this->start_controls_section(
            'style_lightbox',
            array(
                'label' => 'لایت‌باکس',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'lightbox_back_color',
            array(
                'label'     => 'رنگ پس‌زمینه (Backdrop)',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-back' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_close_color',
            array(
                'label'     => 'رنگ آیکون دکمه بستن',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_close_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه بستن',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_cap_color',
            array(
                'label'     => 'رنگ متن عنوان لایت‌باکس',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_cap_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه عنوان لایت‌باکس',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-cap' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'lightbox_img_radius',
            array(
                'label'      => 'گردی گوشه تصویر لایت‌باکس',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-lightbox-fig img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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

        $eyebrow_text   = ! empty( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $heading_text   = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : '';
        $heading_tag    = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        $sub_text       = ! empty( $settings['sub_text'] ) ? $settings['sub_text'] : '';
        $show_dot       = ( 'yes' === $settings['show_eyebrow_dot'] );
        $filters        = ! empty( $settings['filters'] ) ? $settings['filters'] : array();
        $items          = ! empty( $settings['gallery_items'] ) ? $settings['gallery_items'] : array();
        $show_note      = ( 'yes' === $settings['show_note'] );
        $note_text      = ! empty( $settings['note_text'] ) ? $settings['note_text'] : '';
        $all_label      = ! empty( $settings['filter_all_label'] ) ? $settings['filter_all_label'] : 'همه';

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section" id="iv-gallery" aria-labelledby="iv-gallery-h">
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
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-gallery-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                <?php if ( '' !== $sub_text ) : ?>
                    <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="iv-gal-chips iv-reveal">
                <button type="button" class="iv-svc-chip iv-on" data-f="all" aria-pressed="true"><?php echo esc_html( $all_label ); ?></button>
                <?php foreach ( $filters as $filter ) :
                    $f_key = ! empty( $filter['filter_key'] ) ? $filter['filter_key'] : '';
                    $f_lbl = ! empty( $filter['filter_label'] ) ? $filter['filter_label'] : '';
                    if ( '' === $f_key || '' === $f_lbl ) {
                        continue;
                    }
                    ?>
                    <button type="button" class="iv-svc-chip" data-f="<?php echo esc_attr( $f_key ); ?>" aria-pressed="false"><?php echo esc_html( $f_lbl ); ?></button>
                <?php endforeach; ?>
            </div>

            <div class="iv-gal-grid">
                <?php foreach ( $items as $item ) :
                    $thumb_url   = ! empty( $item['item_image']['url'] ) ? $item['item_image']['url'] : '';
                    $full_url    = ! empty( $item['item_full_image']['url'] ) ? $item['item_full_image']['url'] : $thumb_url;
                    $img_alt     = ! empty( $item['item_alt'] ) ? $item['item_alt'] : '';
                    $lb_alt      = ! empty( $item['item_lightbox_alt'] ) ? $item['item_lightbox_alt'] : $img_alt;
                    $caption     = ! empty( $item['item_caption'] ) ? $item['item_caption'] : '';
                    $cat         = ! empty( $item['item_cat'] ) ? $item['item_cat'] : '';
                    $delay       = ! empty( $item['item_delay'] ) ? $item['item_delay'] : '';

                    if ( '' === $thumb_url ) {
                        continue;
                    }

                    $style_attr = '';
                    if ( '' !== $delay && '0s' !== $delay ) {
                        $style_attr = ' style="--d:' . esc_attr( $delay ) . '"';
                    }
                    ?>
                    <button type="button" class="iv-gal-item iv-reveal"<?php echo $style_attr; ?> data-cat="<?php echo esc_attr( $cat ); ?>" data-filter-item data-full="<?php echo esc_url( $full_url ); ?>" data-alt="<?php echo esc_attr( $lb_alt ); ?>">
                        <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="1200" height="900"/>
                        <?php if ( '' !== $caption ) : ?>
                            <span class="iv-gal-cap"><?php echo esc_html( $caption ); ?></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <?php if ( $show_note && '' !== $note_text ) : ?>
                <p class="iv-gal-note"><?php echo esc_html( $note_text ); ?></p>
            <?php endif; ?>
            </div>
        </section>

        <div class="iv-lightbox" id="iv-lightbox" hidden role="dialog" aria-modal="true" aria-label="نمایش بزرگ تصویر گالری">
            <div class="iv-lightbox-back" aria-hidden="true"></div>
            <figure class="iv-lightbox-fig">
                <button type="button" class="iv-lightbox-x" aria-label="بستن"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/></svg></button>
                <img src="" alt="">
                <figcaption class="iv-lightbox-cap"><span></span></figcaption>
            </figure>
        </div>
        <?php
    }
}