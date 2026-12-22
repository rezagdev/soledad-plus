<?php
/**
 * Elementor Widget: IV Doctors (تیم درمان)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Doctors_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana_doctors';
    }

    public function get_title() {
        return 'تیم درمان آریانا';
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'doctors', 'تیم درمان', 'پزشکان', 'iv', 'team' );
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
                'default'     => 'تیم درمان',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'متخصصانی در کنار شما',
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
                'default'     => 'اعضای تیم آریانا با تکیه بر دانش تخصصی، تجربه حرفه‌ای و توجه به نیازهای هر مراجعه‌کننده، در مسیر انتخاب روش مناسب مراقبت و درمان همراه شما هستند.',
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
         * 2) آیتم‌های پزشکان (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_doctors',
            array(
                'label' => 'اعضای تیم',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'doc_image',
            array(
                'label'   => 'تصویر پزشک',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $repeater->add_control(
            'doc_image_alt',
            array(
                'label'       => 'متن جایگزین تصویر (alt)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_badge_text',
            array(
                'label'       => 'متن برچسب (Badge)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نمونه',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_name',
            array(
                'label'       => 'نام پزشک',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'دکتر نازنین رضایی',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_role',
            array(
                'label'       => 'تخصص / نقش',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'متخصص پوست و مو',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_desc',
            array(
                'label'       => 'توضیح (حوزه فعالیت)',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'حوزه فعالیت: تشخیص و درمان بیماری‌های پوستی، مراقبت‌های تخصصی و خدمات زیبایی.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_link',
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
            'doc_link_text',
            array(
                'label'       => 'متن دکمه',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'رزرو نوبت',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_icon',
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
            'doc_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.08s)',
            )
        );

        $this->add_control(
            'doctors_items',
            array(
                'label'       => 'پزشکان',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'doc_name'      => 'دکتر نازنین رضایی',
                        'doc_role'      => 'متخصص پوست و مو',
                        'doc_desc'      => 'حوزه فعالیت: تشخیص و درمان بیماری‌های پوستی، مراقبت‌های تخصصی و خدمات زیبایی.',
                        'doc_badge_text' => 'نمونه',
                        'doc_link'      => array( 'url' => '#iv-booking' ),
                        'doc_link_text' => 'رزرو نوبت',
                        'doc_delay'     => '0s',
                    ),
                    array(
                        'doc_name'      => 'دکتر مریم کیانی',
                        'doc_role'      => 'متخصص پزشکی زیبایی',
                        'doc_desc'      => 'حوزه فعالیت: تزریقات زیبایی، جوان‌سازی و طراحی برنامه‌های مراقبت متناسب با چهره.',
                        'doc_badge_text' => 'نمونه',
                        'doc_link'      => array( 'url' => '#iv-booking' ),
                        'doc_link_text' => 'رزرو نوبت',
                        'doc_delay'     => '0.08s',
                    ),
                    array(
                        'doc_name'      => 'دکتر سارا توکلی',
                        'doc_role'      => 'مشاور تخصصی پوست و مو',
                        'doc_desc'      => 'حوزه فعالیت: ارزیابی وضعیت پوست و مو و طراحی برنامه‌های مراقبتی فردی.',
                        'doc_badge_text' => 'نمونه',
                        'doc_link'      => array( 'url' => '#iv-booking' ),
                        'doc_link_text' => 'رزرو نوبت',
                        'doc_delay'     => '0.16s',
                    ),
                ),
                'title_field' => '{{{ doc_name }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) یادداشت زیر بخش
         * ============================================================ */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => 'یادداشت زیر بخش',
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
                'default'     => 'نام‌ها، تخصص‌ها و تصاویر این بخش صرفاً برای نمایش نمونه درج شده‌اند و به افراد واقعی اشاره ندارند.',
                'rows'        => 3,
                'label_block' => true,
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
                    '{{WRAPPER}} .iv-doc-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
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
                    '{{WRAPPER}} .iv-doc-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل: پس‌زمینه و فاصله سکشن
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
         * 8) استایل: کارت پزشک
         * ============================================================ */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => 'کارت پزشک',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .iv-doc-card',
            )
        );

        $this->add_responsive_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-doc-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .iv-doc-card',
            )
        );

        $this->add_control(
            'card_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-card:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-card:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: تصویر پزشک
         * ============================================================ */
        $this->start_controls_section(
            'style_card_media',
            array(
                'label' => 'تصویر پزشک',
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
                    'px' => array( 'min' => 100, 'max' => 900 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-media' => 'height: {{SIZE}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-doc-media img' => 'object-fit: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-doc-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'media_box_shadow',
                'selector' => '{{WRAPPER}} .iv-doc-media',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: برچسب (Badge) پزشک
         * ============================================================ */
        $this->start_controls_section(
            'style_badge',
            array(
                'label' => 'برچسب (Badge)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'badge_color',
            array(
                'label'     => 'رنگ متن برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_border_color',
            array(
                'label'     => 'رنگ حاشیه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'badge_typography',
                'selector' => '{{WRAPPER}} .iv-doc-badge',
            )
        );

        $this->add_responsive_control(
            'badge_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'badge_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: نام، نقش و توضیح پزشک
         * ============================================================ */
        $this->start_controls_section(
            'style_card_text',
            array(
                'label' => 'متن کارت (نام، نقش، توضیح)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'doc_name_color',
            array(
                'label'     => 'رنگ نام پزشک',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-body h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'doc_name_typography',
                'selector' => '{{WRAPPER}} .iv-doc-body h3',
            )
        );

        $this->add_responsive_control(
            'doc_name_margin',
            array(
                'label'      => 'فاصله خارجی نام پزشک',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-body h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'doc_role_color',
            array(
                'label'     => 'رنگ نقش / تخصص',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-role' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'doc_role_typography',
                'selector' => '{{WRAPPER}} .iv-doc-role',
            )
        );

        $this->add_responsive_control(
            'doc_role_margin',
            array(
                'label'      => 'فاصله خارجی نقش',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-role' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'doc_desc_color',
            array(
                'label'     => 'رنگ توضیح',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-body p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'doc_desc_typography',
                'selector' => '{{WRAPPER}} .iv-doc-body p',
            )
        );

        $this->add_responsive_control(
            'doc_desc_margin',
            array(
                'label'      => 'فاصله خارجی توضیح',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-body p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 12) استایل: دکمه «رزرو نوبت»
         * ============================================================ */
        $this->start_controls_section(
            'style_more_link',
            array(
                'label' => 'دکمه رزرو نوبت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'more_link_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'more_link_typography',
                'selector' => '{{WRAPPER}} .iv-doc-more',
            )
        );

        $this->add_responsive_control(
            'more_link_padding',
            array(
                'label'      => 'فاصله داخلی دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-doc-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_color',
            array(
                'label'     => 'رنگ متن Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_icon_color',
            array(
                'label'     => 'رنگ آیکون دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-doc-more i'   => 'color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-doc-more svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-doc-more i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 13) استایل: یادداشت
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
                    '{{WRAPPER}} .iv-doc-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'note_typography',
                'selector' => '{{WRAPPER}} .iv-doc-note',
            )
        );

        $this->add_responsive_control(
            'note_margin',
            array(
                'label'      => 'فاصله خارجی یادداشت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'note_align',
            array(
                'label'   => 'تراز یادداشت',
                'type'    => \Elementor\Controls_Manager::CHOOSE,
                'options' => array(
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
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-note' => 'text-align: {{VALUE}};',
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
        $items        = ! empty( $settings['doctors_items'] ) ? $settings['doctors_items'] : array();
        $show_note    = ( 'yes' === $settings['show_note'] );
        $note_text    = ! empty( $settings['note_text'] ) ? $settings['note_text'] : '';

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section" id="iv-doctors" aria-labelledby="iv-doctors-h">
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
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-doctors-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                <?php if ( '' !== $sub_text ) : ?>
                    <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="iv-doc-grid">
                <?php foreach ( $items as $item ) :
                    $img_url   = ! empty( $item['doc_image']['url'] ) ? $item['doc_image']['url'] : '';
                    $img_alt   = ! empty( $item['doc_image_alt'] ) ? $item['doc_image_alt'] : '';
                    $badge     = ! empty( $item['doc_badge_text'] ) ? $item['doc_badge_text'] : '';
                    $name      = ! empty( $item['doc_name'] ) ? $item['doc_name'] : '';
                    $role      = ! empty( $item['doc_role'] ) ? $item['doc_role'] : '';
                    $desc      = ! empty( $item['doc_desc'] ) ? $item['doc_desc'] : '';
                    $link_txt  = ! empty( $item['doc_link_text'] ) ? $item['doc_link_text'] : 'رزرو نوبت';
                    $delay     = ! empty( $item['doc_delay'] ) ? $item['doc_delay'] : '';

                    $link_url      = ! empty( $item['doc_link']['url'] ) ? $item['doc_link']['url'] : '#iv-booking';
                    $link_target   = ! empty( $item['doc_link']['is_external'] ) ? ' target="_blank"' : '';
                    $link_nofollow = ! empty( $item['doc_link']['nofollow'] ) ? ' rel="nofollow"' : '';

                    $style_attr = '';
                    if ( '' !== $delay && '0s' !== $delay ) {
                        $style_attr = ' style="--d:' . esc_attr( $delay ) . '"';
                    }
                    ?>
                    <article class="iv-doc-card iv-reveal"<?php echo $style_attr; ?>>
                        <?php if ( '' !== $img_url ) : ?>
                            <div class="iv-doc-media">
                                <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="640" height="854"/>
                            </div>
                        <?php endif; ?>

                        <?php if ( '' !== $badge ) : ?>
                            <span class="iv-doc-badge"><?php echo esc_html( $badge ); ?></span>
                        <?php endif; ?>

                        <div class="iv-doc-body">
                            <?php if ( '' !== $name ) : ?>
                                <h3><?php echo esc_html( $name ); ?></h3>
                            <?php endif; ?>
                            <?php if ( '' !== $role ) : ?>
                                <span class="iv-doc-role"><?php echo esc_html( $role ); ?></span>
                            <?php endif; ?>
                            <?php if ( '' !== $desc ) : ?>
                                <p><?php echo esc_html( $desc ); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" class="iv-doc-more"<?php echo $link_target . $link_nofollow; ?>>
                                <span><?php echo esc_html( $link_txt ); ?></span>
                                <?php
                                if ( ! empty( $item['doc_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $item['doc_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                            'class'       => 'iv-flip',
                                        )
                                    );
                                } else {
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

            <?php if ( $show_note && '' !== $note_text ) : ?>
                <p class="iv-doc-note"><?php echo esc_html( $note_text ); ?></p>
            <?php endif; ?>
            </div>
        </section>
        <?php
    }
}