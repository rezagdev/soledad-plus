<?php
/**
 * Elementor Widget: IV Services (خدمات تخصصی)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Services_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'iv_services';
    }

    public function get_title() {
        return 'خدمات آریانا';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'services', 'خدمات', 'iv', 'grid' );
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
                'default'     => 'خدمات تخصصی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خدمات تخصصی پوست، مو و زیبایی',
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
                'default'     => 'مجموعه‌ای از خدمات مراقبتی و زیبایی با توجه به شرایط فردی و با راهنمایی متخصصان.',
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
         * 2) آیتم‌های خدمات (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_services',
            array(
                'label' => 'آیتم‌های خدمات',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_image',
            array(
                'label'   => 'تصویر خدمت',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $repeater->add_control(
            'item_image_alt',
            array(
                'label'       => 'متن جایگزین تصویر (alt)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_title',
            array(
                'label'       => 'عنوان خدمت',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'جوان‌سازی و مراقبت پوست',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_desc',
            array(
                'label'       => 'توضیح خدمت',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'ارزیابی وضعیت پوست و ارائه برنامه‌های مراقبتی و روش‌های تخصصی جوان‌سازی متناسب با نیاز هر مراجعه‌کننده.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_link',
            array(
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '#iv-booking',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_link_text',
            array(
                'label'       => 'متن دکمه',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دریافت مشاوره',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_icon',
            array(
                'label'   => 'آیکون دکمه',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $repeater->add_control(
            'item_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.06s)',
            )
        );

        $this->add_control(
            'services_items',
            array(
                'label'       => 'خدمات',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'item_title'     => 'جوان‌سازی و مراقبت پوست',
                        'item_desc'      => 'ارزیابی وضعیت پوست و ارائه برنامه‌های مراقبتی و روش‌های تخصصی جوان‌سازی متناسب با نیاز هر مراجعه‌کننده.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0s',
                    ),
                    array(
                        'item_title'     => 'لیزر و رفع موهای زائد',
                        'item_desc'      => 'ارائه خدمات لیزر با در نظر گرفتن نوع پوست، شرایط فردی و اصول ایمنی.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0.06s',
                    ),
                    array(
                        'item_title'     => 'تزریقات زیبایی',
                        'item_desc'      => 'مشاوره و ارائه خدمات تخصصی تزریقی با هدف حفظ تناسب چهره و دستیابی به نتایج طبیعی.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0.12s',
                    ),
                    array(
                        'item_title'     => 'درمان مشکلات پوست',
                        'item_desc'      => 'بررسی و ارزیابی مشکلات شایع پوستی و ارائه راهکارهای درمانی متناسب با تشخیص پزشک.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0.18s',
                    ),
                    array(
                        'item_title'     => 'مراقبت و تقویت مو',
                        'item_desc'      => 'ارزیابی وضعیت مو و پوست سر و ارائه راهکارهای تخصصی برای مراقبت و بهبود سلامت مو.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0.24s',
                    ),
                    array(
                        'item_title'     => 'پاک‌سازی و فیشیال',
                        'item_desc'      => 'خدمات پاک‌سازی و مراقبت حرفه‌ای پوست با توجه به نوع و نیازهای پوستی.',
                        'item_link'      => array( 'url' => '#iv-booking' ),
                        'item_link_text' => 'دریافت مشاوره',
                        'item_delay'     => '0.3s',
                    ),
                ),
                'title_field' => '{{{ item_title }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) چیدمان سکشن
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
            'grid_columns',
            array(
                'label'   => 'تعداد ستون‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => array(
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => 'فاصله بین کارت‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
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
         * 5) استایل: برچسب (Eyebrow)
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
         * 6) استایل: عنوان و زیرعنوان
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
         * 7) استایل: کارت خدمت (Article)
         * ============================================================ */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => 'کارت خدمت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .iv-svc-photo',
            )
        );

        $this->add_responsive_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-svc-photo' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .iv-svc-photo',
            )
        );

        $this->add_control(
            'card_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: تصویر کارت
         * ============================================================ */
        $this->start_controls_section(
            'style_card_media',
            array(
                'label' => 'تصویر کارت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'media_height',
            array(
                'label'      => 'ارتفاع تصویر',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 100, 'max' => 800 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-media' => 'height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'media_fit',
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
                    '{{WRAPPER}} .iv-svc-photo-media img' => 'object-fit: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'media_radius',
            array(
                'label'      => 'گردی گوشه تصویر',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'media_box_shadow',
                'selector' => '{{WRAPPER}} .iv-svc-photo-media',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: عنوان و توضیح کارت
         * ============================================================ */
        $this->start_controls_section(
            'style_card_text',
            array(
                'label' => 'متن کارت (عنوان و توضیح)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_title_color',
            array(
                'label'     => 'رنگ عنوان کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-body h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'card_title_typography',
                'selector' => '{{WRAPPER}} .iv-svc-photo-body h3',
            )
        );

        $this->add_responsive_control(
            'card_title_margin',
            array(
                'label'      => 'فاصله خارجی عنوان کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-body h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_desc_color',
            array(
                'label'     => 'رنگ توضیح کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-body p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'card_desc_typography',
                'selector' => '{{WRAPPER}} .iv-svc-photo-body p',
            )
        );

        $this->add_responsive_control(
            'card_desc_margin',
            array(
                'label'      => 'فاصله خارجی توضیح کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-body p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: دکمه «دریافت مشاوره»
         * ============================================================ */
        $this->start_controls_section(
            'style_more_link',
            array(
                'label' => 'دکمه دریافت مشاوره',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'more_link_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'more_link_typography',
                'selector' => '{{WRAPPER}} .iv-svc-photo-more',
            )
        );

        $this->add_responsive_control(
            'more_link_padding',
            array(
                'label'      => 'فاصله داخلی دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'more_link_radius',
            array(
                'label'      => 'گردی گوشه دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_color',
            array(
                'label'     => 'رنگ متن Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_icon_color',
            array(
                'label'     => 'رنگ آیکون دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-svc-photo-more i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'more_link_icon_size',
            array(
                'label'      => 'اندازه آیکون دکمه',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-more svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-svc-photo-more i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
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
        $items        = ! empty( $settings['services_items'] ) ? $settings['services_items'] : array();

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section iv-pastel" id="iv-services" aria-labelledby="iv-services-h">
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
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-services-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                <?php if ( '' !== $sub_text ) : ?>
                    <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="iv-svc-grid">
                <?php foreach ( $items as $item ) :
                    $img_url  = ! empty( $item['item_image']['url'] ) ? $item['item_image']['url'] : '';
                    $img_alt  = ! empty( $item['item_image_alt'] ) ? $item['item_image_alt'] : '';
                    $title    = ! empty( $item['item_title'] ) ? $item['item_title'] : '';
                    $desc     = ! empty( $item['item_desc'] ) ? $item['item_desc'] : '';
                    $link_txt = ! empty( $item['item_link_text'] ) ? $item['item_link_text'] : 'دریافت مشاوره';
                    $delay    = ! empty( $item['item_delay'] ) ? $item['item_delay'] : '';

                    // لینک
                    $link_url      = ! empty( $item['item_link']['url'] ) ? $item['item_link']['url'] : '#iv-booking';
                    $link_target   = ! empty( $item['item_link']['is_external'] ) ? ' target="_blank"' : '';
                    $link_nofollow = ! empty( $item['item_link']['nofollow'] ) ? ' rel="nofollow"' : '';

                    // استایل تأخیر انیمیشن
                    $style_attr = '';
                    if ( '' !== $delay && '0s' !== $delay ) {
                        $style_attr = ' style="--d:' . esc_attr( $delay ) . '"';
                    }
                    ?>
                    <article class="iv-svc-photo iv-reveal"<?php echo $style_attr; ?>>
                        <?php if ( '' !== $img_url ) : ?>
                            <div class="iv-svc-photo-media">
                                <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="900" height="620"/>
                            </div>
                        <?php endif; ?>
                        <div class="iv-svc-photo-body">
                            <?php if ( '' !== $title ) : ?>
                                <h3><?php echo esc_html( $title ); ?></h3>
                            <?php endif; ?>
                            <?php if ( '' !== $desc ) : ?>
                                <p><?php echo esc_html( $desc ); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" class="iv-svc-photo-more"<?php echo $link_target . $link_nofollow; ?>>
                                <span><?php echo esc_html( $link_txt ); ?></span>
                                <?php
                                if ( ! empty( $item['item_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $item['item_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                            'class'       => 'iv-flip',
                                        )
                                    );
                                } else {
                                    // پیش‌فرض: همان SVG اصلی HTML
                                    ?>
                                    <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php
                                }
                                ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            </div>
        </section>
        <?php
    }
}