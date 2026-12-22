<?php
/**
 * Elementor Widget: soledad-plus About Section
 *
 * @package soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_About_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'demo-dental-plus-about';
    }

    public function get_title() {
        return __( 'درباره ما دنتال پلاس', 'iv-landing' );
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'about', 'درباره', 'iv', 'landing' );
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
         * 1) محتوا: تصویر
         * ========================================================= */
        $this->start_controls_section(
                'section_image',
                array(
                        'label' => __( 'تصویر', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'image_source',
                array(
                        'label'   => __( 'منبع تصویر', 'iv-landing' ),
                        'type'    => \Elementor\Controls_Manager::SELECT,
                        'default' => 'default',
                        'options' => array(
                                'default' => __( 'تصویر پیش‌فرض طرح', 'iv-landing' ),
                                'custom'  => __( 'تصویر سفارشی', 'iv-landing' ),
                        ),
                )
        );

        $this->add_control(
                'image_custom',
                array(
                        'label'     => __( 'انتخاب تصویر', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::MEDIA,
                        'default'   => array( 'url' => '' ),
                        'condition' => array( 'image_source' => 'custom' ),
                )
        );

        $this->add_control(
                'image_alt',
                array(
                        'label'       => __( 'متن جایگزین (Alt)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'فضای داخلی آرامش‌بخش کلینیک دنتال پلاس',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'image_width',
                array(
                        'label'      => __( 'عرض تصویر', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', '%' ),
                        'range'      => array(
                                'px' => array( 'min' => 100, 'max' => 1200 ),
                                '%'  => array( 'min' => 10, 'max' => 100 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-media img' => 'width: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'image_radius',
                array(
                        'label'      => __( 'Border Radius تصویر', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-media img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: نشان (Badge)
         * ========================================================= */
        $this->start_controls_section(
                'section_badge',
                array(
                        'label' => __( 'نشان روی تصویر', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'badge_text',
                array(
                        'label'       => __( 'متن نشان', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'محیطی آرام و استاندارد',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'badge_icon',
                array(
                        'label'            => __( 'آیکون نشان', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'badge_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-star',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: عنوان و متن
         * ========================================================= */
        $this->start_controls_section(
                'section_text',
                array(
                        'label' => __( 'متن سکشن', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'eyebrow_text',
                array(
                        'label'       => __( 'متن برچسب کوچک (Eyebrow)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'درباره کلینیک',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'title',
                array(
                        'label'       => __( 'عنوان اصلی', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'تجربه‌ای متفاوت از مراقبت دندانپزشکی',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'paragraph_1',
                array(
                        'label'       => __( 'پاراگراف اول', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'ما در دنتال پلاس معتقدیم مراقبت از دندان‌ها فراتر از یک درمان ساده است. توجه به نیازهای فردی، مشاوره دقیق، محیطی آرام و استفاده از روش‌های به‌روز، بخش مهمی از تجربه‌ای است که برای مراجعان خود فراهم می‌کنیم.',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'paragraph_2',
                array(
                        'label'       => __( 'پاراگراف دوم', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'هدف ما همراهی با شما در مسیر حفظ سلامت دهان و دندان و دستیابی به لبخندی زیبا و طبیعی است.',
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) محتوا: نقاط کلیدی (Repeater)
         * ========================================================= */
        $this->start_controls_section(
                'section_points',
                array(
                        'label' => __( 'نقاط کلیدی', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
                'point_icon',
                array(
                        'label'            => __( 'آیکون', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'point_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-check',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $repeater->add_control(
                'point_title',
                array(
                        'label'       => __( 'عنوان', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'مشاوره دقیق',
                        'label_block' => true,
                )
        );

        $repeater->add_control(
                'point_desc',
                array(
                        'label'       => __( 'توضیح', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'پیش از هر درمان، شرایط شما بررسی و توضیح داده می‌شود.',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'points',
                array(
                        'label'   => __( 'نقاط کلیدی', 'iv-landing' ),
                        'type'    => \Elementor\Controls_Manager::REPEATER,
                        'fields'  => $repeater->get_controls(),
                        'default' => array(
                                array(
                                        'point_icon'  => array( 'value' => 'fas fa-comment-dots', 'library' => 'fa-solid' ),
                                        'point_title' => 'مشاوره دقیق',
                                        'point_desc'  => 'پیش از هر درمان، شرایط شما بررسی و توضیح داده می‌شود.',
                                ),
                                array(
                                        'point_icon'  => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                                        'point_title' => 'روش‌های به‌روز',
                                        'point_desc'  => 'استفاده از تجهیزات مدرن و رویکردهای روز دندانپزشکی.',
                                ),
                        ),
                        'title_field' => '{{{ point_title }}}',
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) استایل: چیدمان کلی
         * ========================================================= */
        $this->start_controls_section(
                'style_layout',
                array(
                        'label' => __( 'چیدمان', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'grid_gap',
                array(
                        'label'      => __( 'فاصله بین دو ستون', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', '%', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 0, 'max' => 200 ),
                                'em' => array( 'min' => 0, 'max' => 10 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'section_padding',
                array(
                        'label'      => __( 'پدینگ سکشن', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ),
                )
        );

        $this->add_control(
                'section_bg',
                array(
                        'label'     => __( 'رنگ پس‌زمینه سکشن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-section' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: برچسب کوچک (Eyebrow)
         * ========================================================= */
        $this->start_controls_section(
                'style_eyebrow',
                array(
                        'label' => __( 'برچسب کوچک', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'eyebrow_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'eyebrow_dot_color',
                array(
                        'label'     => __( 'رنگ نقطه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'eyebrow_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 28 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: عنوان
         * ========================================================= */
        $this->start_controls_section(
                'style_title',
                array(
                        'label' => __( 'عنوان اصلی', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'title_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array(
                                'px' => array( 'min' => 14, 'max' => 80 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'title_color',
                array(
                        'label'     => __( 'رنگ عنوان', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'title_font_weight',
                array(
                        'label'     => __( 'وزن فونت', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::SELECT,
                        'options'   => array(
                                ''   => __( 'پیش‌فرض', 'iv-landing' ),
                                '400' => '400',
                                '500' => '500',
                                '600' => '600',
                                '700' => '700',
                                '800' => '800',
                        ),
                        'selectors' => array(
                                '{{WRAPPER}} .iv-section-title' => 'font-weight: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'title_line_height',
                array(
                        'label'      => __( 'ارتفاع خط', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'em', 'px' ),
                        'range'      => array(
                                'em' => array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-section-title' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'title_margin',
                array(
                        'label'      => __( 'فاصله عنوان', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: پاراگراف‌ها
         * ========================================================= */
        $this->start_controls_section(
                'style_paragraphs',
                array(
                        'label' => __( 'پاراگراف‌ها', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'para_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array(
                                'px' => array( 'min' => 12, 'max' => 30 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-text > p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'para_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-text > p' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'para_line_height',
                array(
                        'label'      => __( 'ارتفاع خط', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'em', 'px' ),
                        'range'      => array(
                                'em' => array( 'min' => 1, 'max' => 3, 'step' => 0.05 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-text > p' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'para_spacing',
                array(
                        'label'      => __( 'فاصله بین پاراگراف‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 0, 'max' => 60 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-text > p' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: نقاط کلیدی
         * ========================================================= */
        $this->start_controls_section(
                'style_points',
                array(
                        'label' => __( 'نقاط کلیدی', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'point_icon_color',
                array(
                        'label'     => __( 'رنگ آیکون', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-point > svg' => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-trust-point > i'   => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-trust-point > .iv-icon svg' => 'color: {{VALUE}} !important;',
                                '{{WRAPPER}} .iv-trust-point > .iv-icon i'   => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'point_icon_size',
                array(
                        'label'      => __( 'اندازه آیکون', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 60 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-point > svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                                '{{WRAPPER}} .iv-trust-point > i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                                '{{WRAPPER}} .iv-trust-point > .iv-icon svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                                '{{WRAPPER}} .iv-trust-point > .iv-icon i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'point_title_color',
                array(
                        'label'     => __( 'رنگ عنوان نقطه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-point b' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'point_title_font_size',
                array(
                        'label'      => __( 'اندازه فونت عنوان نقطه', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 12, 'max' => 30 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-point b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'point_desc_color',
                array(
                        'label'     => __( 'رنگ توضیح نقطه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-point span' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'point_desc_font_size',
                array(
                        'label'      => __( 'اندازه فونت توضیح نقطه', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 24 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-point span' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'points_gap',
                array(
                        'label'      => __( 'فاصله بین نقاط', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 0, 'max' => 80 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-points' => 'gap: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: نشان (Badge)
         * ========================================================= */
        $this->start_controls_section(
                'style_badge',
                array(
                        'label' => __( 'نشان روی تصویر', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'badge_bg',
                array(
                        'label'     => __( 'پس‌زمینه نشان', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-badge' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'badge_color',
                array(
                        'label'     => __( 'رنگ متن نشان', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-trust-badge' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'badge_font_size',
                array(
                        'label'      => __( 'اندازه فونت نشان', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 22 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-trust-badge' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // ----- تصویر -----
        if ( 'custom' === $settings['image_source'] && ! empty( $settings['image_custom']['url'] ) ) {
            $image_url = $settings['image_custom']['url'];
        } else {
            $image_url = 'images/about.webp';
        }
        ?>
        <section class="iv-section iv-pastel" id="iv-about" aria-labelledby="iv-about-h">
            <div class="iv-container">
                <div class="iv-trust-grid">
                    <div class="iv-trust-media iv-reveal">
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $settings['image_alt'] ); ?>" loading="lazy" decoding="async" width="880" height="1100"/>
                        <span class="iv-trust-badge">
                            <?php
                            // آیکون نشان با Icons_Manager
                            if ( ! empty( $settings['badge_icon'] ) && is_array( $settings['badge_icon'] ) ) {
                                \Elementor\Icons_Manager::render_icon( $settings['badge_icon'], array( 'aria-hidden' => 'true' ) );
                            } else {
                                // Fallback به SVG اصلی
                                ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" stroke-linejoin="round"/>
                                    <path d="M19 16.5l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8.8-2.2z" stroke-linejoin="round"/>
                                </svg>
                                <?php
                            }
                            ?>
                            <?php echo esc_html( $settings['badge_text'] ); ?>
                        </span>
                    </div>
                    <div class="iv-trust-text">
                        <div class="iv-section-head iv-reveal" style="margin-bottom:18px;">
                            <span class="iv-eyebrow">
                                <span class="iv-dot"></span>
                                <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                            </span>
                            <h2 class="iv-section-title" id="iv-about-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                        </div>
                        <p class="iv-reveal"><?php echo esc_html( $settings['paragraph_1'] ); ?></p>
                        <p class="iv-reveal" style="--d:.08s"><?php echo esc_html( $settings['paragraph_2'] ); ?></p>
                        <div class="iv-trust-points">
                            <?php
                            if ( ! empty( $settings['points'] ) && is_array( $settings['points'] ) ) {
                                foreach ( $settings['points'] as $index => $point ) {
                                    $delay = 0.1 + ( $index * 0.06 );
                                    ?>
                                    <div class="iv-trust-point iv-reveal" style="--d:<?php echo esc_attr( number_format( $delay, 2 ) ); ?>s">
                                        <?php
                                        if ( ! empty( $point['point_icon'] ) && is_array( $point['point_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon( $point['point_icon'], array( 'aria-hidden' => 'true' ) );
                                        } else {
                                            // Fallback SVG
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M4.5 12.5l5 5 10-11" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <?php
                                        }
                                        ?>
                                        <div>
                                            <b><?php echo esc_html( $point['point_title'] ); ?></b>
                                            <span><?php echo esc_html( $point['point_desc'] ); ?></span>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}