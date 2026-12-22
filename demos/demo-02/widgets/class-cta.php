<?php
/**
 * Elementor Widget: IV CTA (فراخوان به اقدام)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Cta_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-cta';
    }

    public function get_title() {
        return 'ویجت فراخوان';
    }

    public function get_icon() {
        return 'eicon-call-to-action';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'cta', 'call to action', 'فراخوان', 'رزرو', 'iv' );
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
         * 1) محتوای اصلی (عنوان، توضیح، یادداشت)
         * ============================================================ */
        $this->start_controls_section(
            'section_content',
            array(
                'label' => 'محتوای اصلی',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'برای مراقبت از سلامت و زیبایی خود، آگاهانه قدم بردارید.',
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
            'desc_text',
            array(
                'label'       => 'متن توضیح',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'برای دریافت مشاوره، آشنایی با خدمات و انتخاب مسیر مناسب، با کارشناسان کلینیک آریانا در ارتباط باشید.',
                'rows'        => 3,
                'label_block' => true,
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
                'default'     => 'این بخش صرفاً نمایشی است؛ شماره‌ی تماس و نشانی باید پیش از انتشار شخصی‌سازی شوند.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) تصویر بخش CTA
         * ============================================================ */
        $this->start_controls_section(
            'section_media',
            array(
                'label' => 'تصویر بخش CTA',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'cta_image',
            array(
                'label'   => 'تصویر',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $this->add_control(
            'show_media',
            array(
                'label'        => 'نمایش تصویر',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) دکمه اول (اصلی)
         * ============================================================ */
        $this->start_controls_section(
            'section_btn_primary',
            array(
                'label' => 'دکمه اول (اصلی)',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'btn1_text',
            array(
                'label'       => 'متن دکمه',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'رزرو نوبت',
                'label_block' => true,
            )
        );

        $this->add_control(
            'btn1_link',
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

        $this->add_control(
            'btn1_icon',
            array(
                'label'   => 'آیکون دکمه',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'btn1_icon_flip',
            array(
                'label'        => 'اعمال کلاس iv-flip روی آیکون',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) دکمه دوم
         * ============================================================ */
        $this->start_controls_section(
            'section_btn_secondary',
            array(
                'label' => 'دکمه دوم',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'show_btn2',
            array(
                'label'        => 'نمایش دکمه دوم',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'btn2_text',
            array(
                'label'       => 'متن دکمه',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'تماس با کلینیک',
                'label_block' => true,
            )
        );

        $this->add_control(
            'btn2_link',
            array(
                'label'       => 'لینک دکمه',
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '#iv-contact',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'btn2_icon',
            array(
                'label'   => 'آیکون دکمه',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-phone',
                    'library' => 'fa-solid',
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
         * 6) استایل: نوار CTA (iv-cta-band)
         * ============================================================ */
        $this->start_controls_section(
            'style_band',
            array(
                'label' => 'نوار CTA',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'band_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه نوار',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-cta-band' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'band_border',
                'selector' => '{{WRAPPER}} .iv-cta-band',
            )
        );

        $this->add_responsive_control(
            'band_radius',
            array(
                'label'      => 'گردی گوشه نوار',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-band' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-cta-band' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'band_box_shadow',
                'selector' => '{{WRAPPER}} .iv-cta-band',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل: تصویر CTA
         * ============================================================ */
        $this->start_controls_section(
            'style_media',
            array(
                'label' => 'تصویر CTA',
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
                    '{{WRAPPER}} .iv-cta-media' => 'height: {{SIZE}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-cta-media img' => 'object-fit: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-cta-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: عنوان و توضیح
         * ============================================================ */
        $this->start_controls_section(
            'style_heading',
            array(
                'label' => 'عنوان و توضیح',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'heading_color',
            array(
                'label'     => 'رنگ عنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-cta-inner h2' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'heading_typography',
                'selector' => '{{WRAPPER}} .iv-cta-inner h2',
            )
        );

        $this->add_responsive_control(
            'heading_margin',
            array(
                'label'      => 'فاصله خارجی عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-inner h2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'desc_color',
            array(
                'label'     => 'رنگ توضیح',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-cta-inner p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'desc_typography',
                'selector' => '{{WRAPPER}} .iv-cta-inner p',
            )
        );

        $this->add_responsive_control(
            'desc_margin',
            array(
                'label'      => 'فاصله خارجی توضیح',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-inner p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: دکمه اصلی (iv-btn-gold)
         * ============================================================ */
        $this->start_controls_section(
            'style_btn_primary',
            array(
                'label' => 'دکمه اول (اصلی)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'btn1_color',
            array(
                'label'     => 'رنگ متن',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn1_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn1_border_color',
            array(
                'label'     => 'رنگ حاشیه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'btn1_typography',
                'selector' => '{{WRAPPER}} .iv-btn-gold',
            )
        );

        $this->add_responsive_control(
            'btn1_padding',
            array(
                'label'      => 'فاصله داخلی',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'btn1_radius',
            array(
                'label'      => 'گردی گوشه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn1_hover_color',
            array(
                'label'     => 'رنگ متن Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn1_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn1_icon_color',
            array(
                'label'     => 'رنگ آیکون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-gold svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-btn-gold i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'btn1_icon_size',
            array(
                'label'      => 'اندازه آیکون',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-gold svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-btn-gold i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: دکمه دوم (iv-btn-outline-light)
         * ============================================================ */
        $this->start_controls_section(
            'style_btn_secondary',
            array(
                'label' => 'دکمه دوم',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'btn2_color',
            array(
                'label'     => 'رنگ متن',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn2_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn2_border_color',
            array(
                'label'     => 'رنگ حاشیه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'btn2_typography',
                'selector' => '{{WRAPPER}} .iv-btn-outline-light',
            )
        );

        $this->add_responsive_control(
            'btn2_padding',
            array(
                'label'      => 'فاصله داخلی',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-outline-light' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'btn2_radius',
            array(
                'label'      => 'گردی گوشه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-outline-light' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn2_hover_color',
            array(
                'label'     => 'رنگ متن Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn2_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'btn2_icon_color',
            array(
                'label'     => 'رنگ آیکون',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-btn-outline-light svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-btn-outline-light i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'btn2_icon_size',
            array(
                'label'      => 'اندازه آیکون',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-btn-outline-light svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-btn-outline-light i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: فاصله بین دکمه‌ها و یادداشت
         * ============================================================ */
        $this->start_controls_section(
            'style_actions_note',
            array(
                'label' => 'فاصله دکمه‌ها و یادداشت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'actions_gap',
            array(
                'label'      => 'فاصله بین دکمه‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 60 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-actions' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'actions_margin_top',
            array(
                'label'      => 'فاصله بالای دکمه‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-actions' => 'margin-top: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'note_color',
            array(
                'label'     => 'رنگ متن یادداشت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-cta-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'note_typography',
                'selector' => '{{WRAPPER}} .iv-cta-note',
            )
        );

        $this->add_responsive_control(
            'note_margin',
            array(
                'label'      => 'فاصله خارجی یادداشت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-cta-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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

        $heading_text = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : '';
        $heading_tag  = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        $desc_text    = ! empty( $settings['desc_text'] ) ? $settings['desc_text'] : '';
        $show_note    = ( 'yes' === $settings['show_note'] );
        $note_text    = ! empty( $settings['note_text'] ) ? $settings['note_text'] : '';

        $show_media = ( 'yes' === $settings['show_media'] );
        $img_url    = ! empty( $settings['cta_image']['url'] ) ? $settings['cta_image']['url'] : '';

        // دکمه اول
        $btn1_text = ! empty( $settings['btn1_text'] ) ? $settings['btn1_text'] : '';
        $btn1_url  = ! empty( $settings['btn1_link']['url'] ) ? $settings['btn1_link']['url'] : '#iv-booking';
        $btn1_tgt  = ! empty( $settings['btn1_link']['is_external'] ) ? ' target="_blank"' : '';
        $btn1_nf   = ! empty( $settings['btn1_link']['nofollow'] ) ? ' rel="nofollow"' : '';
        $btn1_flip = ( 'yes' === $settings['btn1_icon_flip'] );

        // دکمه دوم
        $show_btn2 = ( 'yes' === $settings['show_btn2'] );
        $btn2_text = ! empty( $settings['btn2_text'] ) ? $settings['btn2_text'] : '';
        $btn2_url  = ! empty( $settings['btn2_link']['url'] ) ? $settings['btn2_link']['url'] : '#iv-contact';
        $btn2_tgt  = ! empty( $settings['btn2_link']['is_external'] ) ? ' target="_blank"' : '';
        $btn2_nf   = ! empty( $settings['btn2_link']['nofollow'] ) ? ' rel="nofollow"' : '';

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section" id="iv-cta" aria-labelledby="iv-cta-h">
            <div class="iv-container">
                <div class="iv-cta-band iv-reveal">
                    <?php if ( $show_media && '' !== $img_url ) : ?>
                        <div class="iv-cta-media" aria-hidden="true">
                            <img src="<?php echo esc_url( $img_url ); ?>" alt="" loading="lazy" decoding="async" width="880" height="1100"/>
                        </div>
                    <?php endif; ?>

                    <div class="iv-cta-inner">
                        <?php if ( '' !== $heading_text ) : ?>
                        <<?php echo $heading_tag; ?> id="iv-cta-h">
                        <?php echo esc_html( $heading_text ); ?>
                    </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                    <?php if ( '' !== $desc_text ) : ?>
                        <p><?php echo esc_html( $desc_text ); ?></p>
                    <?php endif; ?>

                    <div class="iv-cta-actions">
                        <?php if ( '' !== $btn1_text ) : ?>
                            <a href="<?php echo esc_url( $btn1_url ); ?>" class="iv-btn iv-btn-gold"<?php echo $btn1_tgt . $btn1_nf; ?>>
                                <span><?php echo esc_html( $btn1_text ); ?></span>
                                <?php
                                if ( ! empty( $settings['btn1_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $settings['btn1_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                            'class'       => $btn1_flip ? 'iv-flip' : '',
                                        )
                                    );
                                } else {
                                    ?>
                                    <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php
                                }
                                ?>
                            </a>
                        <?php endif; ?>

                        <?php if ( $show_btn2 && '' !== $btn2_text ) : ?>
                            <a href="<?php echo esc_url( $btn2_url ); ?>" class="iv-btn iv-btn-outline-light"<?php echo $btn2_tgt . $btn2_nf; ?>>
                                <span><?php echo esc_html( $btn2_text ); ?></span>
                                <?php
                                if ( ! empty( $settings['btn2_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $settings['btn2_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                        )
                                    );
                                } else {
                                    ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php
                                }
                                ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ( $show_note && '' !== $note_text ) : ?>
                    <p class="iv-cta-note"><?php echo esc_html( $note_text ); ?></p>
                <?php endif; ?>
            </div>
            </div>
        </section>
        <?php
    }
}