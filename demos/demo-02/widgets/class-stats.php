<?php
/**
 * Elementor Widget: IV Stats (آمار کلینیک)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Stats_Widget extends \Elementor\Widget_Base {

    /**
     * نام ویجت
     */
    public function get_name() {
        return 'ariana-stats';
    }

    /**
     * عنوان ویجت
     */
    public function get_title() {
        return 'آمار آریانا';
    }

    /**
     * آیکون ویجت
     */
    public function get_icon() {
        return 'eicon-counter';
    }

    /**
     * دسته‌بندی ویجت
     */
    public function get_categories() {
        return array( 'sp_ariana' );
    }

    /**
     * کلیدواژه‌ها
     */
    public function get_keywords() {
        return array( 'stats', 'آمار', 'counter', 'شمارنده', 'iv' );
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
     * ثبت کنترل‌ها
     */
    protected function register_controls() {

        /* ============================================================
         * 1) محتوای هدر سکشن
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
                'default'     => 'آمار کلینیک',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تجربه‌ای مبتنی بر تخصص و اعتماد',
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
         * 2) آیتم‌های آمار (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_stats',
            array(
                'label' => 'آیتم‌های آمار',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'stat_number',
            array(
                'label'   => 'عدد آمار',
                'type'    => \Elementor\Controls_Manager::NUMBER,
                'default' => 10,
                'min'     => 0,
                'step'    => 1,
            )
        );

        $repeater->add_control(
            'stat_suffix',
            array(
                'label'       => 'پسوند عدد',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '+',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'stat_label',
            array(
                'label'       => 'برچسب آمار',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'سال تجربه فعالیت حرفه‌ای',
                'label_block' => true,
            )
        );

        $this->add_control(
            'stats_items',
            array(
                'label'       => 'آیتم‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'stat_number' => 10,
                        'stat_suffix' => '+',
                        'stat_label'  => 'سال تجربه فعالیت حرفه‌ای',
                    ),
                    array(
                        'stat_number' => 15,
                        'stat_suffix' => '+',
                        'stat_label'  => 'خدمت تخصصی',
                    ),
                    array(
                        'stat_number' => 5,
                        'stat_suffix' => '+',
                        'stat_label'  => 'متخصص و کادر درمانی',
                    ),
                    array(
                        'stat_number' => 95,
                        'stat_suffix' => '٪',
                        'stat_label'  => 'رضایت مراجعان',
                    ),
                ),
                'title_field' => '{{{ stat_label }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) یادداشت زیر آمار
         * ============================================================ */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => 'یادداشت زیر آمار',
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
                'default'     => 'ارقام بالا صرفاً برای نمایش نمونه درج شده‌اند و به آمار واقعی اشاره ندارند.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) تنظیمات چیدمان کلی سکشن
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
            'stats_columns',
            array(
                'label'   => 'تعداد ستون‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'options' => array(
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-stats-band' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل: پس‌زمینه سکشن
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
         * 7) استایل: عنوان سکشن
         * ============================================================ */
        $this->start_controls_section(
            'style_heading',
            array(
                'label' => 'عنوان سکشن',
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

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: نوار آمار
         * ============================================================ */
        $this->start_controls_section(
            'style_band',
            array(
                'label' => 'نوار آمار',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'band_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه نوار',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-stats-band' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'band_border',
                'selector' => '{{WRAPPER}} .iv-stats-band',
            )
        );

        $this->add_responsive_control(
            'band_radius',
            array(
                'label'      => 'گردی گوشه نوار',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stats-band' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'band_padding',
            array(
                'label'      => 'فاصله داخلی نوار',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stats-band' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'band_gap',
            array(
                'label'      => 'فاصله بین ستون‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stats-band' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'band_box_shadow',
                'selector' => '{{WRAPPER}} .iv-stats-band',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: آیتم آمار (عدد و برچسب)
         * ============================================================ */
        $this->start_controls_section(
            'style_stat_item',
            array(
                'label' => 'آیتم آمار',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'stat_item_align',
            array(
                'label'   => 'تراز محتوای آیتم',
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
                    '{{WRAPPER}} .iv-stat' => 'text-align: {{VALUE}};',
                ),
            )
        );

        $this->add_responsive_control(
            'stat_item_padding',
            array(
                'label'      => 'فاصله داخلی آیتم',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stat' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'stat_item_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-stat' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'stat_item_border',
                'selector' => '{{WRAPPER}} .iv-stat',
            )
        );

        $this->add_responsive_control(
            'stat_item_radius',
            array(
                'label'      => 'گردی گوشه آیتم',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stat' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'stat_item_divider_color',
            array(
                'label'     => 'رنگ خط جداکننده آیتم',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-stat' => 'border-color: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: عدد آمار
         * ============================================================ */
        $this->start_controls_section(
            'style_stat_num',
            array(
                'label' => 'عدد آمار',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'stat_num_color',
            array(
                'label'     => 'رنگ عدد',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-stat-num' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'stat_num_typography',
                'selector' => '{{WRAPPER}} .iv-stat-num',
            )
        );

        $this->add_responsive_control(
            'stat_num_margin',
            array(
                'label'      => 'فاصله خارجی عدد',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stat-num' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: برچسب آمار
         * ============================================================ */
        $this->start_controls_section(
            'style_stat_label',
            array(
                'label' => 'برچسب آمار',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'stat_label_color',
            array(
                'label'     => 'رنگ برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-stat-label' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'stat_label_typography',
                'selector' => '{{WRAPPER}} .iv-stat-label',
            )
        );

        $this->add_responsive_control(
            'stat_label_margin',
            array(
                'label'      => 'فاصله خارجی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stat-label' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-stat-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'note_typography',
                'selector' => '{{WRAPPER}} .iv-stat-note',
            )
        );

        $this->add_responsive_control(
            'note_margin',
            array(
                'label'      => 'فاصله خارجی یادداشت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-stat-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-stat-note' => 'text-align: {{VALUE}};',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * تبدیل عدد لاتین به ارقام فارسی (اختیاری، برای هماهنگی با طرح اصلی)
     */
    private function to_persian_digits( $number ) {
        $en = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );
        $fa = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
        return str_replace( $en, $fa, (string) $number );
    }

    /**
     * رندر خروجی
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text = ! empty( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $heading_text = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : '';
        $heading_tag  = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        $show_dot     = ( 'yes' === $settings['show_eyebrow_dot'] );
        $stats_items  = ! empty( $settings['stats_items'] ) ? $settings['stats_items'] : array();
        $show_note    = ( 'yes' === $settings['show_note'] );
        $note_text    = ! empty( $settings['note_text'] ) ? $settings['note_text'] : '';

        // تگ امن برای عنوان
        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section" id="iv-stats" aria-labelledby="iv-stats-h">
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
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-stats-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>
            </div>

            <div class="iv-stats-band iv-reveal">
                <?php foreach ( $stats_items as $item ) :
                    $number = isset( $item['stat_number'] ) ? $item['stat_number'] : 0;
                    $suffix = isset( $item['stat_suffix'] ) ? $item['stat_suffix'] : '';
                    $label  = isset( $item['stat_label'] ) ? $item['stat_label'] : '';

                    // عدد به صورت لاتین برای data-count (منطق شمارنده JS پروژه)
                    $number_for_attr = is_numeric( $number ) ? (string) $number : '0';
                    ?>
                    <div class="iv-stat">
                        <span class="iv-stat-num" data-count="<?php echo esc_attr( $number_for_attr ); ?>" data-suffix="<?php echo esc_attr( $suffix ); ?>">۰</span>
                        <span class="iv-stat-label"><?php echo esc_html( $label ); ?></span>
                    </div>
                <?php endforeach; ?>

                <?php if ( $show_note && '' !== $note_text ) : ?>
                    <p class="iv-stat-note"><?php echo esc_html( $note_text ); ?></p>
                <?php endif; ?>
            </div>
            </div>
        </section>
        <?php
    }
}