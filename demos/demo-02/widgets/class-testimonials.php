<?php
/**
 * Elementor Widget: IV Testimonials (تجربه مراجعه‌کنندگان)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Testimonials_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-testimonials';
    }

    public function get_title() {
        return ' نظرات مشتریان';
    }

    public function get_icon() {
        return 'eicon-testimonial';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'testimonials', 'تجربه', 'نظرات', 'iv', 'مراجعه‌کنندگان' );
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
                'default'     => 'تجربه مراجعه‌کنندگان',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تجربه مراجعه‌کنندگان، معیار اعتماد ما',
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
                'default'     => 'رضایت و تجربه مراجعه‌کنندگان بخش مهمی از مسیر بهبود کیفیت خدمات در کلینیک آریانا است.',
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
         * 2) آیتم‌های تجربه (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_testimonials',
            array(
                'label' => 'تجربه‌های مراجعه‌کنندگان',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'testi_name',
            array(
                'label'       => 'نام مراجع',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مراجع ۱',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'testi_tag',
            array(
                'label'       => 'برچسب کنار نام',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نظر نمونه',
                'description' => 'در صورت خالی بودن، برچسب اصلاً رندر نمی‌شود.',
            )
        );

        $repeater->add_control(
            'testi_quote',
            array(
                'label'       => 'متن نظر (نقل‌قول)',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '«فرایند مشاوره بسیار دقیق بود و تمام مراحل برای من توضیح داده شد.»',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'testi_caption',
            array(
                'label'       => 'متن پایین (figcaption)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '— متن فرضی برای نمایش نمونه؛ این دیدگاه از مراجع واقعی نیست.',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'testi_avatar',
            array(
                'label'   => 'آیکون آواتار',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-comment-dots',
                    'library' => 'fa-solid',
                ),
            )
        );

        $repeater->add_control(
            'testi_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.08s)',
            )
        );

        $this->add_control(
            'testimonials_items',
            array(
                'label'       => 'تجربه‌ها',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'testi_name'    => 'مراجع ۱',
                        'testi_tag'     => 'نظر نمونه',
                        'testi_quote'   => '«فرایند مشاوره بسیار دقیق بود و تمام مراحل برای من توضیح داده شد.»',
                        'testi_caption' => '— متن فرضی برای نمایش نمونه؛ این دیدگاه از مراجع واقعی نیست.',
                        'testi_delay'   => '0s',
                    ),
                    array(
                        'testi_name'    => 'مراجع ۲',
                        'testi_tag'     => 'نظر نمونه',
                        'testi_quote'   => '«برخورد حرفه‌ای پرسنل و نظم مجموعه برایم تجربه خوبی ایجاد کرد.»',
                        'testi_caption' => '— متن فرضی برای نمایش نمونه؛ این دیدگاه از مراجع واقعی نیست.',
                        'testi_delay'   => '0.08s',
                    ),
                    array(
                        'testi_name'    => 'مراجع ۳',
                        'testi_tag'     => 'نظر نمونه',
                        'testi_quote'   => '«پیش از دریافت خدمات، درباره روش مناسب و مراقبت‌های لازم راهنمایی شدم.»',
                        'testi_caption' => '— متن فرضی برای نمایش نمونه؛ این دیدگاه از مراجع واقعی نیست.',
                        'testi_delay'   => '0.16s',
                    ),
                ),
                'title_field' => '{{{ testi_name }}}',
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
                    '{{WRAPPER}} .iv-testi-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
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
                    '{{WRAPPER}} .iv-testi-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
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
         * 7) استایل: کارت تجربه
         * ============================================================ */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => 'کارت تجربه',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .iv-testi-card',
            )
        );

        $this->add_responsive_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-testi-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .iv-testi-card',
            )
        );

        $this->add_control(
            'card_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: هد کارت (آواتار، نام، برچسب)
         * ============================================================ */
        $this->start_controls_section(
            'style_card_head',
            array(
                'label' => 'هد کارت (آواتار، نام، برچسب)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'avatar_color',
            array(
                'label'     => 'رنگ آیکون آواتار',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه آواتار',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'avatar_border',
                'selector' => '{{WRAPPER}} .iv-testi-avatar',
            )
        );

        $this->add_responsive_control(
            'avatar_radius',
            array(
                'label'      => 'گردی گوشه آواتار',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'avatar_size',
            array(
                'label'      => 'ابعاد آواتار',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 20, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'avatar_icon_size',
            array(
                'label'      => 'اندازه آیکون آواتار',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-avatar i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-testi-avatar svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'name_color',
            array(
                'label'     => 'رنگ نام مراجع',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-head b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .iv-testi-head b',
            )
        );

        $this->add_control(
            'tag_color',
            array(
                'label'     => 'رنگ متن برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_border_color',
            array(
                'label'     => 'رنگ حاشیه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'tag_typography',
                'selector' => '{{WRAPPER}} .iv-testi-tag',
            )
        );

        $this->add_responsive_control(
            'tag_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'tag_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'head_gap',
            array(
                'label'      => 'فاصله آواتار تا نام',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 40 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-head' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: نقل‌قول و figcaption
         * ============================================================ */
        $this->start_controls_section(
            'style_quote',
            array(
                'label' => 'نقل‌قول و متن پایین',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'quote_color',
            array(
                'label'     => 'رنگ متن نقل‌قول',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'quote_typography',
                'selector' => '{{WRAPPER}} .iv-testi-card blockquote',
            )
        );

        $this->add_responsive_control(
            'quote_margin',
            array(
                'label'      => 'فاصله خارجی نقل‌قول',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'caption_color',
            array(
                'label'     => 'رنگ متن پایین (figcaption)',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'caption_typography',
                'selector' => '{{WRAPPER}} .iv-testi-card figcaption',
            )
        );

        $this->add_responsive_control(
            'caption_margin',
            array(
                'label'      => 'فاصله خارجی متن پایین',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
        $items        = ! empty( $settings['testimonials_items'] ) ? $settings['testimonials_items'] : array();

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section iv-pastel" id="iv-testimonials" aria-labelledby="iv-testi-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <?php if ( '' !== $eyebrow_text ) : ?>
                        <span class="iv-eyebrow">
                            <?php if ( $show_dot ) : ?>
                                <span class="iv-dot"></span>
                            <?php endif; ?>
                            <span><?php echo esc_html( $eyebrow_text ); ?></span>
                        </span>
                    <?php endif; ?>

                    <?php if ( '' !== $heading_text ) : ?>
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-testi-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                <?php if ( '' !== $sub_text ) : ?>
                    <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="iv-testi-grid">
                <?php foreach ( $items as $item ) :
                    $name    = ! empty( $item['testi_name'] ) ? $item['testi_name'] : '';
                    $tag     = ! empty( $item['testi_tag'] ) ? $item['testi_tag'] : '';
                    $quote   = ! empty( $item['testi_quote'] ) ? $item['testi_quote'] : '';
                    $caption = ! empty( $item['testi_caption'] ) ? $item['testi_caption'] : '';
                    $delay   = ! empty( $item['testi_delay'] ) ? $item['testi_delay'] : '';

                    $style_attr = '';
                    if ( '' !== $delay && '0s' !== $delay ) {
                        $style_attr = ' style="--d:' . esc_attr( $delay ) . '"';
                    }
                    ?>
                    <figure class="iv-testi-card iv-reveal"<?php echo $style_attr; ?>>
                        <div class="iv-testi-head">
                                <span class="iv-testi-avatar">
                                    <?php
                                    if ( ! empty( $item['testi_avatar']['value'] ) ) {
                                        \Elementor\Icons_Manager::render_icon(
                                            $item['testi_avatar'],
                                            array(
                                                'aria-hidden' => 'true',
                                            )
                                        );
                                    } else {
                                        // پیش‌فرض: همان SVG اصلی HTML
                                        ?>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.1 0-2.2-.2-3.2-.6L4 20.5l1.2-4.5A8.5 8.5 0 1 1 21 11.5z" stroke-linejoin="round"/></svg>
                                        <?php
                                    }
                                    ?>
                                </span>
                            <b><?php echo esc_html( $name ); ?><?php if ( '' !== $tag ) : ?><span class="iv-testi-tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?></b>
                        </div>
                        <?php if ( '' !== $quote ) : ?>
                            <blockquote><?php echo esc_html( $quote ); ?></blockquote>
                        <?php endif; ?>
                        <?php if ( '' !== $caption ) : ?>
                            <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endforeach; ?>
            </div>
            </div>
        </section>
        <?php
    }
}