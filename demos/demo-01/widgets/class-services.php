<?php
/**
 * Elementor Widget: IV Services Section
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * کلاس ویجت سکشن خدمات دندانپزشکی
 */
class SP_Demo_Dental_Plus_Services_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental_plus_services';
    }

    public function get_title() {
        return __( 'خدمات دنتال پلاس', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'services', 'خدمات', 'iv', 'landing' );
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


    /**
     * ثبت کنترل‌ها
     */
    protected function register_controls() {

        /* =========================================================
         * 1) محتوا: سربرگ سکشن
         * ========================================================= */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => __( 'سربرگ سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => __( 'برچسب کوچک (Eyebrow)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'خدمات تخصصی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'خدمات دندانپزشکی در دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => __( 'زیرعنوان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'راهکارهای متنوع برای حفظ سلامت و زیبایی لبخند شما',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: کارت‌های خدمات (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_services',
            array(
                'label' => __( 'کارت‌های خدمات', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'card_image',
            array(
                'label'   => __( 'تصویر کارت', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array( 'url' => '' ),
            )
        );

        $repeater->add_control(
            'card_image_alt',
            array(
                'label'       => __( 'متن جایگزین تصویر (Alt)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_num',
            array(
                'label'       => __( 'شماره کارت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '۰۱',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_title',
            array(
                'label'       => __( 'عنوان کارت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_desc',
            array(
                'label'       => __( 'توضیح کارت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_more_text',
            array(
                'label'       => __( 'متن لینک «اطلاعات بیشتر»', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'اطلاعات بیشتر',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_more_link',
            array(
                'label'       => __( 'لینک «اطلاعات بیشتر»', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'default'     => array(
                    'url'         => '#iv-faq',
                    'is_external' => false,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'card_more_icon',
            array(
                'label'            => __( 'آیکون لینک «اطلاعات بیشتر»', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'card_more_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'services',
            array(
                'label'   => __( 'کارت‌های خدمات', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'card_image'     => array( 'url' => 'images/svc-implant.webp' ),
                        'card_image_alt' => 'ایمپلنت دندان — مدل آموزشی ایمپلنت',
                        'card_num'       => '۰۱',
                        'card_title'     => 'ایمپلنت دندان',
                        'card_desc'      => 'جایگزینی دندان‌های ازدست‌رفته با بررسی شرایط استخوان و وضعیت دهان و دندان.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                    array(
                        'card_image'     => array( 'url' => 'images/svc-veneer.webp' ),
                        'card_image_alt' => 'لمینت و کامپوزیت — طراحی لبخند طبیعی',
                        'card_num'       => '۰۲',
                        'card_title'     => 'لمینت و کامپوزیت',
                        'card_desc'      => 'بهبود ظاهر دندان‌ها و طراحی لبخند متناسب با ویژگی‌های چهره.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                    array(
                        'card_image'     => array( 'url' => 'images/svc-ortho.webp' ),
                        'card_image_alt' => 'ارتودنسی — پلاک شفاف و روش‌های متناسب',
                        'card_num'       => '۰۳',
                        'card_title'     => 'ارتودنسی',
                        'card_desc'      => 'بررسی و اصلاح ناهنجاری‌های دندانی و فکی با روش‌های متناسب با شرایط بیمار.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                    array(
                        'card_image'     => array( 'url' => 'images/svc-bleaching.webp' ),
                        'card_image_alt' => 'بلیچینگ — سفید کردن تخصصی دندان',
                        'card_num'       => '۰۴',
                        'card_title'     => 'بلیچینگ دندان',
                        'card_desc'      => 'سفید کردن دندان‌ها با روش‌های تخصصی و پس از ارزیابی سلامت دندان.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                    array(
                        'card_image'     => array( 'url' => 'images/svc-root.webp' ),
                        'card_image_alt' => 'درمان ریشه — حفظ دندان طبیعی',
                        'card_num'       => '۰۵',
                        'card_title'     => 'درمان ریشه',
                        'card_desc'      => 'درمان مشکلات پالپ دندان با هدف حفظ دندان طبیعی.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                    array(
                        'card_image'     => array( 'url' => 'images/svc-cleaning.webp' ),
                        'card_image_alt' => 'ترمیم و جرم‌گیری — مراقبت از سلامت دندان‌ها',
                        'card_num'       => '۰۶',
                        'card_title'     => 'ترمیم و جرم‌گیری',
                        'card_desc'      => 'مراقبت از سلامت دندان‌ها، ترمیم پوسیدگی و پاک‌سازی جرم‌های دندانی.',
                        'card_more_text' => 'اطلاعات بیشتر',
                        'card_more_link' => array( 'url' => '#iv-faq' ),
                    ),
                ),
                'title_field' => '{{{ card_title }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) استایل: سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_section',
            array(
                'label' => __( 'سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'section_bg',
            array(
                'label'     => __( 'رنگ پس‌زمینه سکشن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'section_padding',
            array(
                'label'      => __( 'پدینگ سکشن', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) استایل: برچسب کوچک (Eyebrow)
         * ========================================================= */
        $this->start_controls_section(
            'style_eyebrow',
            array(
                'label' => __( 'برچسب کوچک', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => __( 'رنگ نقطه', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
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
         * 5) استایل: عنوان سکشن
         * ========================================================= */
        $this->start_controls_section(
            'style_title',
            array(
                'label' => __( 'عنوان سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'title_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 16, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label'     => __( 'رنگ عنوان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_font_weight',
            array(
                'label'     => __( 'وزن فونت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::SELECT,
                'options'   => array(
                    ''   => __( 'پیش‌فرض', 'soledad-plus' ),
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                    '800' => '800',
                    '900' => '900',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'title_line_height',
            array(
                'label'      => __( 'ارتفاع خط', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'em', 'px' ),
                'range'      => array(
                    'em' => array( 'min' => 0.9, 'max' => 2.5, 'step' => 0.05 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 6) استایل: زیرعنوان
         * ========================================================= */
        $this->start_controls_section(
            'style_subtitle',
            array(
                'label' => __( 'زیرعنوان', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'subtitle_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 32 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'subtitle_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 7) استایل: گرید کارت‌ها
         * ========================================================= */
        $this->start_controls_section(
            'style_grid',
            array(
                'label' => __( 'گرید کارت‌ها', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => __( 'فاصله بین کارت‌ها', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: کارت‌ها (عمومی)
         * ========================================================= */
        $this->start_controls_section(
            'style_cards',
            array(
                'label' => __( 'کارت‌ها', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'     => __( 'پس‌زمینه کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_radius',
            array(
                'label'      => __( 'Border Radius کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_padding',
            array(
                'label'      => __( 'پدینگ کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_shadow',
            array(
                'label'     => __( 'Box Shadow', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::BOX_SHADOW,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_img_radius',
            array(
                'label'      => __( 'Border Radius تصویر', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important; overflow: hidden !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_img_height',
            array(
                'label'      => __( 'ارتفاع تصویر کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh' ),
                'range'      => array(
                    'px' => array( 'min' => 80, 'max' => 500 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-media img' => 'height: {{SIZE}}{{UNIT}} !important; object-fit: cover !important; width: 100% !important;',
                ),
            )
        );

        $this->add_control(
            'card_num_color',
            array(
                'label'     => __( 'رنگ شماره کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-num' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_num_bg',
            array(
                'label'     => __( 'پس‌زمینه شماره کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-num' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_title_color',
            array(
                'label'     => __( 'رنگ عنوان کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-body h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_title_font_size',
            array(
                'label'      => __( 'اندازه فونت عنوان کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 30 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-body h3' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_desc_color',
            array(
                'label'     => __( 'رنگ توضیح کارت', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-body p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_desc_font_size',
            array(
                'label'      => __( 'اندازه فونت توضیح کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-svc-photo-body p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_more_color',
            array(
                'label'     => __( 'رنگ لینک «اطلاعات بیشتر»', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_more_hover_color',
            array(
                'label'     => __( 'رنگ لینک در Hover', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-svc-photo-more:hover' => 'color: {{VALUE}} !important;',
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
        ?>
        <section class="iv-section" id="iv-services" aria-labelledby="iv-services-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <span class="iv-eyebrow iv-eyebrow-gold">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </span>
                    <h2 class="iv-section-title" id="iv-services-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                    <p class="iv-section-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                </div>
                <div class="iv-svc-grid">
                    <?php
                    if ( ! empty( $settings['services'] ) && is_array( $settings['services'] ) ) {
                        foreach ( $settings['services'] as $index => $item ) {

                            // تصویر
                            $img_url = ! empty( $item['card_image']['url'] ) ? $item['card_image']['url'] : '';
                            $img_alt = ! empty( $item['card_image_alt'] ) ? $item['card_image_alt'] : '';

                            // لینک «اطلاعات بیشتر»
                            $more_url      = ! empty( $item['card_more_link']['url'] ) ? $item['card_more_link']['url'] : '#iv-faq';
                            $more_target   = ! empty( $item['card_more_link']['is_external'] ) ? ' target="_blank"' : '';
                            $more_nofollow = ! empty( $item['card_more_link']['nofollow'] ) ? ' rel="nofollow"' : '';

                            // تاخیر انیمیشن
                            $delay_attr = $index > 0 ? ' style="--d:' . esc_attr( number_format( $index * 0.06, 2 ) ) . 's"' : '';
                            ?>
                            <article class="iv-svc-photo iv-reveal"<?php echo $delay_attr; ?>>
                                <div class="iv-svc-photo-media">
                                    <?php if ( ! empty( $img_url ) ) : ?>
                                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="900" height="620"/>
                                    <?php endif; ?>
                                </div>
                                <span class="iv-svc-photo-num"><?php echo esc_html( $item['card_num'] ); ?></span>
                                <div class="iv-svc-photo-body">
                                    <h3><?php echo esc_html( $item['card_title'] ); ?></h3>
                                    <p><?php echo esc_html( $item['card_desc'] ); ?></p>
                                    <a href="<?php echo esc_url( $more_url ); ?>" class="iv-svc-photo-more"<?php echo $more_target . $more_nofollow; ?>>
                                        <span><?php echo esc_html( $item['card_more_text'] ); ?></span>
                                        <?php
                                        if ( ! empty( $item['card_more_icon'] ) && is_array( $item['card_more_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['card_more_icon'],
                                                array( 'aria-hidden' => 'true', 'class' => 'iv-flip' )
                                            );
                                        } else {
                                            echo '<svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>';
                                        }
                                        ?>
                                    </a>
                                </div>
                            </article>
                            <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}