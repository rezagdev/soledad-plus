<?php
/**
 * Elementor Widget: IV Hero Section
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'demo-dental-plus-hero';
    }

    public function get_title() {
        return __( ' هیرو دنتال پلاس', 'iv-landing' );
    }

    public function get_icon() {
        return 'eicon-banner';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'hero', 'banner', 'هیرو', 'iv', 'landing' );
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
         * 1) محتوا: تصویر پس‌زمینه
         * ========================================================= */
        $this->start_controls_section(
                'section_bg',
                array(
                        'label' => __( 'تصویر پس‌زمینه', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'bg_source',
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
                'bg_image',
                array(
                        'label'     => __( 'انتخاب تصویر', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::MEDIA,
                        'default'   => array( 'url' => '' ),
                        'condition' => array( 'bg_source' => 'custom' ),
                )
        );

        $this->add_control(
                'bg_alt',
                array(
                        'label'       => __( 'متن جایگزین (Alt)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'فضای روشن و مدرن کلینیک دنتال پلاس با نور طبیعی',
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: متن‌ها
         * ========================================================= */
        $this->start_controls_section(
                'section_texts',
                array(
                        'label' => __( 'متن‌ها', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'eyebrow_text',
                array(
                        'label'       => __( 'برچسب کوچک (Eyebrow)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'DENTAL PLUS | دنتال پلاس',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'title',
                array(
                        'label'       => __( 'عنوان اصلی (H1)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'لبخندی زیبا، آغاز حس بهتر نسبت به خودتان',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'subtitle',
                array(
                        'label'       => __( 'زیرعنوان', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXTAREA,
                        'default'     => 'در دنتال پلاس، سلامت و زیبایی لبخند شما با رویکردی تخصصی، تجهیزات مدرن و توجه به نیازهای فردی همراه است. تجربه‌ای متفاوت از مراقبت دندانپزشکی را با ما آغاز کنید.',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'trust_text',
                array(
                        'label'       => __( 'متن اعتماد (پایین دکمه‌ها)', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'سلامت لبخند شما، اولویت ماست.',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'scroll_text',
                array(
                        'label'       => __( 'متن اسکرول', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'اسکرول',
                        'label_block' => true,
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: دکمه اول (Primary CTA)
         * ========================================================= */
        $this->start_controls_section(
                'section_cta_primary',
                array(
                        'label' => __( 'دکمه اصلی (رزرو نوبت)', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'cta1_text',
                array(
                        'label'       => __( 'متن دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'رزرو نوبت',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta1_link',
                array(
                        'label'       => __( 'لینک دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::URL,
                        'default'     => array(
                                'url'         => '#iv-booking',
                                'is_external' => false,
                                'nofollow'    => false,
                        ),
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta1_icon',
                array(
                        'label'            => __( 'آیکون دکمه', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'cta1_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-chevron-left',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) محتوا: دکمه دوم (Secondary CTA)
         * ========================================================= */
        $this->start_controls_section(
                'section_cta_secondary',
                array(
                        'label' => __( 'دکمه دوم (مشاهده خدمات)', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                )
        );

        $this->add_control(
                'cta2_text',
                array(
                        'label'       => __( 'متن دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::TEXT,
                        'default'     => 'مشاهده خدمات',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta2_link',
                array(
                        'label'       => __( 'لینک دکمه', 'iv-landing' ),
                        'type'        => \Elementor\Controls_Manager::URL,
                        'default'     => array(
                                'url'         => '#iv-services',
                                'is_external' => false,
                                'nofollow'    => false,
                        ),
                        'label_block' => true,
                )
        );

        $this->add_control(
                'cta2_icon',
                array(
                        'label'            => __( 'آیکون دکمه', 'iv-landing' ),
                        'type'             => \Elementor\Controls_Manager::ICONS,
                        'fa4compatibility' => 'cta2_icon_fa4',
                        'default'          => array(
                                'value'   => 'fas fa-comment-dots',
                                'library' => 'fa-solid',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 5) استایل: پس‌زمینه و Overlay
         * ========================================================= */
        $this->start_controls_section(
                'style_bg',
                array(
                        'label' => __( 'پس‌زمینه و Overlay', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'hero_height',
                array(
                        'label'      => __( 'ارتفاع سکشن', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'vh' ),
                        'range'      => array(
                                'px' => array( 'min' => 200, 'max' => 1200 ),
                                'vh' => array( 'min' => 30, 'max' => 100 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero' => 'min-height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'overlay_color',
                array(
                        'label'     => __( 'رنگ Overlay', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-overlay' => 'background: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'pattern_opacity',
                array(
                        'label'      => __( 'شفافیت Pattern', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( '%' ),
                        'range'      => array(
                                '%' => array( 'min' => 0, 'max' => 100 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-pattern' => 'opacity: calc({{SIZE}} / 100) !important;',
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
                                '{{WRAPPER}} .iv-hero-eyebrow' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'eyebrow_dot_color',
                array(
                        'label'     => __( 'رنگ نقطه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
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
                                '{{WRAPPER}} .iv-hero-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: عنوان H1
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
                                'px' => array( 'min' => 18, 'max' => 100 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'title_color',
                array(
                        'label'     => __( 'رنگ عنوان', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-title' => 'color: {{VALUE}} !important;',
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
                                '900' => '900',
                        ),
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-title' => 'font-weight: {{VALUE}} !important;',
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
                                'em' => array( 'min' => 0.9, 'max' => 2.5, 'step' => 0.05 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-title' => 'line-height: {{SIZE}}{{UNIT}} !important;',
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
                                '{{WRAPPER}} .iv-hero-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: زیرعنوان
         * ========================================================= */
        $this->start_controls_section(
                'style_subtitle',
                array(
                        'label' => __( 'زیرعنوان', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'subtitle_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array(
                                'px' => array( 'min' => 12, 'max' => 32 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'subtitle_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-sub' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'subtitle_line_height',
                array(
                        'label'      => __( 'ارتفاع خط', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'em', 'px' ),
                        'range'      => array(
                                'em' => array( 'min' => 1, 'max' => 3, 'step' => 0.05 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-sub' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: دکمه‌ها (عمومی)
         * ========================================================= */
        $this->start_controls_section(
                'style_buttons',
                array(
                        'label' => __( 'دکمه‌ها', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'btn_padding',
                array(
                        'label'      => __( 'پدینگ دکمه‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'btn_radius',
                array(
                        'label'      => __( 'Border Radius دکمه‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'btn_font_size',
                array(
                        'label'      => __( 'اندازه فونت دکمه‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 26 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'ctas_gap',
                array(
                        'label'      => __( 'فاصله بین دکمه‌ها', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 0, 'max' => 60 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-ctas' => 'gap: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta1_heading',
                array(
                        'label'     => __( 'دکمه اصلی', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::HEADING,
                        'separator' => 'before',
                )
        );

        $this->add_control(
                'cta1_bg',
                array(
                        'label'     => __( 'رنگ پس‌زمینه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta1_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta1_hover_bg',
                array(
                        'label'     => __( 'پس‌زمینه در Hover', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta2_heading',
                array(
                        'label'     => __( 'دکمه دوم', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::HEADING,
                        'separator' => 'before',
                )
        );

        $this->add_control(
                'cta2_bg',
                array(
                        'label'     => __( 'رنگ پس‌زمینه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta2_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'cta2_border_color',
                array(
                        'label'     => __( 'رنگ حاشیه', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'border-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: متن اعتماد
         * ========================================================= */
        $this->start_controls_section(
                'style_trust',
                array(
                        'label' => __( 'متن اعتماد', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'trust_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-trust' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'trust_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 10, 'max' => 22 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-trust' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 11) استایل: متن اسکرول
         * ========================================================= */
        $this->start_controls_section(
                'style_scroll',
                array(
                        'label' => __( 'متن اسکرول', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'scroll_color',
                array(
                        'label'     => __( 'رنگ متن', 'iv-landing' ),
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-hero-scroll' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'scroll_font_size',
                array(
                        'label'      => __( 'اندازه فونت', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em' ),
                        'range'      => array(
                                'px' => array( 'min' => 8, 'max' => 20 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-scroll' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* =========================================================
         * 12) استایل: چیدمان محتوا
         * ========================================================= */
        $this->start_controls_section(
                'style_content',
                array(
                        'label' => __( 'چیدمان محتوا', 'iv-landing' ),
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_responsive_control(
                'copy_max_width',
                array(
                        'label'      => __( 'حداکثر عرض محتوا', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => array( 'px', '%' ),
                        'range'      => array(
                                'px' => array( 'min' => 300, 'max' => 1200 ),
                                '%'  => array( 'min' => 30, 'max' => 100 ),
                        ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-copy' => 'max-width: {{SIZE}}{{UNIT}};',
                        ),
                )
        );

        $this->add_responsive_control(
                'content_padding',
                array(
                        'label'      => __( 'پدینگ محتوا', 'iv-landing' ),
                        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-hero-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                        ),
                )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // ----- تصویر پس‌زمینه -----
        if ( 'custom' === $settings['bg_source'] && ! empty( $settings['bg_image']['url'] ) ) {
            $bg_url = $settings['bg_image']['url'];
        } else {
            $bg_url = 'images/hero.webp';
        }

        // ----- لینک دکمه ۱ -----
        $cta1_url      = ! empty( $settings['cta1_link']['url'] ) ? $settings['cta1_link']['url'] : '#iv-booking';
        $cta1_target   = ! empty( $settings['cta1_link']['is_external'] ) ? ' target="_blank"' : '';
        $cta1_nofollow = ! empty( $settings['cta1_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        // ----- لینک دکمه ۲ -----
        $cta2_url      = ! empty( $settings['cta2_link']['url'] ) ? $settings['cta2_link']['url'] : '#iv-services';
        $cta2_target   = ! empty( $settings['cta2_link']['is_external'] ) ? ' target="_blank"' : '';
        $cta2_nofollow = ! empty( $settings['cta2_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        ?>
        <section class="iv-hero" id="iv-hero">
            <div class="iv-hero-media">
                <img src="<?php echo esc_url( $bg_url ); ?>" alt="<?php echo esc_attr( $settings['bg_alt'] ); ?>" fetchpriority="high" decoding="async" width="1600" height="900"/>
            </div>
            <div class="iv-hero-overlay" aria-hidden="true"></div>
            <div class="iv-hero-pattern" aria-hidden="true"></div>
            <div class="iv-hero-blob iv-hero-blob-1" aria-hidden="true"></div>
            <div class="iv-hero-blob iv-hero-blob-2" aria-hidden="true"></div>

            <div class="iv-container iv-hero-content">
                <div class="iv-hero-copy">
                    <div class="iv-hero-eyebrow">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </div>
                    <h1 class="iv-hero-title"><?php echo esc_html( $settings['title'] ); ?></h1>
                    <p class="iv-hero-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                    <div class="iv-hero-ctas">
                        <a href="<?php echo esc_url( $cta1_url ); ?>" class="iv-btn iv-btn-gold"<?php echo $cta1_target . $cta1_nofollow; ?>>
                            <span><?php echo esc_html( $settings['cta1_text'] ); ?></span>
                            <?php
                            if ( ! empty( $settings['cta1_icon'] ) && is_array( $settings['cta1_icon'] ) ) {
                                \Elementor\Icons_Manager::render_icon(
                                        $settings['cta1_icon'],
                                        array(
                                                'aria-hidden' => 'true',
                                                'class'       => 'iv-flip',
                                        )
                                );
                            } else {
                                ?>
                                <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                                    <polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <?php
                            }
                            ?>
                        </a>
                        <a href="<?php echo esc_url( $cta2_url ); ?>" class="iv-btn iv-btn-ghost-light"<?php echo $cta2_target . $cta2_nofollow; ?>>
                            <span><?php echo esc_html( $settings['cta2_text'] ); ?></span>
                            <?php
                            if ( ! empty( $settings['cta2_icon'] ) && is_array( $settings['cta2_icon'] ) ) {
                                \Elementor\Icons_Manager::render_icon(
                                        $settings['cta2_icon'],
                                        array( 'aria-hidden' => 'true' )
                                );
                            } else {
                                ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5c-1.1 0-2.2-.2-3.2-.6L4 20.5l1.2-4.5A8.5 8.5 0 1 1 21 11.5z" stroke-linejoin="round"/>
                                </svg>
                                <?php
                            }
                            ?>
                        </a>
                    </div>
                    <p class="iv-hero-trust"><?php echo esc_html( $settings['trust_text'] ); ?></p>
                </div>
            </div>
            <div class="iv-hero-scroll" aria-hidden="true"><?php echo esc_html( $settings['scroll_text'] ); ?></div>
        </section>
        <?php
    }
}