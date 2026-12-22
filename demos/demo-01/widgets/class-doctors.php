<?php
/**
 * Elementor Widget: IV Doctors Section
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Doctors_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental_plus_doctors';
    }

    public function get_title() {
        return __( 'دکتر ها دنتال پلاس ', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'doctors', 'پزشکان', 'تیم', 'iv', 'landing' );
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
                'default'     => 'تیم درمان',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'آشنایی با تیم درمان',
                'label_block' => true,
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => __( 'زیرعنوان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'اعضای تیم، مسیر درمان شما را همراهی می‌کنند.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: کارت‌های پزشکان (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_doctors',
            array(
                'label' => __( 'کارت‌های پزشکان', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'doc_image',
            array(
                'label'   => __( 'تصویر پزشک', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array( 'url' => '' ),
            )
        );

        $repeater->add_control(
            'doc_image_alt',
            array(
                'label'       => __( 'متن جایگزین تصویر (Alt)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_badge',
            array(
                'label'       => __( 'نشان (Badge)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'نمونه',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_name',
            array(
                'label'       => __( 'نام پزشک', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_role',
            array(
                'label'       => __( 'تخصص / نقش', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_desc',
            array(
                'label'       => __( 'توضیح کوتاه', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_more_text',
            array(
                'label'       => __( 'متن لینک «مشاهده پروفایل»', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مشاهده پروفایل',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'doc_more_link',
            array(
                'label'       => __( 'لینک «مشاهده پروفایل»', 'soledad-plus' ),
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
            'doc_more_icon',
            array(
                'label'            => __( 'آیکون لینک «مشاهده پروفایل»', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'doc_more_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'doctors',
            array(
                'label'   => __( 'کارت‌های پزشکان', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'doc_image'     => array( 'url' => 'images/doc-arman.webp' ),
                        'doc_image_alt' => 'دکتر آرمان رضایی — دندانپزشک عمومی (تصویر نمونه)',
                        'doc_badge'     => 'نمونه',
                        'doc_name'      => 'دکتر آرمان رضایی',
                        'doc_role'      => 'دندانپزشک عمومی',
                        'doc_desc'      => 'پذیرش، معاینه‌ی دوره‌ای و خدمات پایه‌ی دندانپزشکی عمومی.',
                        'doc_more_text' => 'مشاهده پروفایل',
                        'doc_more_link' => array( 'url' => '#iv-booking' ),
                    ),
                    array(
                        'doc_image'     => array( 'url' => 'images/doc-nazanin.webp' ),
                        'doc_image_alt' => 'دکتر نازنین احمدی — دندانپزشک زیبایی (تصویر نمونه)',
                        'doc_badge'     => 'نمونه',
                        'doc_name'      => 'دکتر نازنین احمدی',
                        'doc_role'      => 'دندانپزشک زیبایی',
                        'doc_desc'      => 'لمینت، کامپوزیت و طراحی لبخند متناسب با چهره.',
                        'doc_more_text' => 'مشاهده پروفایل',
                        'doc_more_link' => array( 'url' => '#iv-booking' ),
                    ),
                    array(
                        'doc_image'     => array( 'url' => 'images/doc-sara.webp' ),
                        'doc_image_alt' => 'دکتر سارا محمدی — متخصص ارتودنسی (تصویر نمونه)',
                        'doc_badge'     => 'نمونه',
                        'doc_name'      => 'دکتر سارا محمدی',
                        'doc_role'      => 'متخصص ارتودنسی',
                        'doc_desc'      => 'بررسی ناهنجاری‌های دندانی و فکی و انتخاب روش مناسب.',
                        'doc_more_text' => 'مشاهده پروفایل',
                        'doc_more_link' => array( 'url' => '#iv-booking' ),
                    ),
                ),
                'title_field' => '{{{ doc_name }}}',
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 3) محتوا: یادداشت پایین
         * ========================================================= */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => __( 'یادداشت پایین', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'note_text',
            array(
                'label'       => __( 'متن یادداشت', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'تمام اسامی، تخصص‌ها و تصاویر این قسمت صرفاً برای نمایش نمونه هستند و به‌عنوان پزشکان واقعی معرفی نمی‌شوند.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 4) استایل: سکشن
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
         * 5) استایل: برچسب کوچک (Eyebrow)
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
         * 6) استایل: عنوان سکشن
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
         * 7) استایل: زیرعنوان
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
         * 8) استایل: گرید کارت‌ها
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
                    '{{WRAPPER}} .iv-doc-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: کارت‌ها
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
                    '{{WRAPPER}} .iv-doc-card' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-doc-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_body_padding',
            array(
                'label'      => __( 'پدینگ بدنه کارت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-doc-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important; overflow: hidden !important;',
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
                    'px' => array( 'min' => 100, 'max' => 600 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-media img' => 'height: {{SIZE}}{{UNIT}} !important; object-fit: cover !important; width: 100% !important;',
                ),
            )
        );

        $this->add_control(
            'badge_color',
            array(
                'label'     => __( 'رنگ متن نشان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_bg',
            array(
                'label'     => __( 'پس‌زمینه نشان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-badge' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_name_color',
            array(
                'label'     => __( 'رنگ نام پزشک', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-body h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_name_font_size',
            array(
                'label'      => __( 'اندازه فونت نام پزشک', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 12, 'max' => 30 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-body h3' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_role_color',
            array(
                'label'     => __( 'رنگ تخصص', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-role' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_role_font_size',
            array(
                'label'      => __( 'اندازه فونت تخصص', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-role' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_desc_color',
            array(
                'label'     => __( 'رنگ توضیح', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-body p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_desc_font_size',
            array(
                'label'      => __( 'اندازه فونت توضیح', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 22 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-body p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_more_color',
            array(
                'label'     => __( 'رنگ لینک «مشاهده پروفایل»', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_more_hover_color',
            array(
                'label'     => __( 'رنگ لینک در Hover', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-more:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 10) استایل: یادداشت پایین
         * ========================================================= */
        $this->start_controls_section(
            'style_note',
            array(
                'label' => __( 'یادداشت پایین', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'note_color',
            array(
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-doc-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'note_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 20 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-note' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'note_margin_top',
            array(
                'label'      => __( 'فاصله از بالا', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-doc-note' => 'margin-top: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="iv-section" id="iv-doctors" aria-labelledby="iv-doctors-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <span class="iv-eyebrow iv-eyebrow-gold">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </span>
                    <h2 class="iv-section-title" id="iv-doctors-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                    <p class="iv-section-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                </div>
                <div class="iv-doc-grid">
                    <?php
                    if ( ! empty( $settings['doctors'] ) && is_array( $settings['doctors'] ) ) {
                        foreach ( $settings['doctors'] as $index => $item ) {

                            $img_url = ! empty( $item['doc_image']['url'] ) ? $item['doc_image']['url'] : '';
                            $img_alt = ! empty( $item['doc_image_alt'] ) ? $item['doc_image_alt'] : '';

                            $more_url      = ! empty( $item['doc_more_link']['url'] ) ? $item['doc_more_link']['url'] : '#iv-booking';
                            $more_target   = ! empty( $item['doc_more_link']['is_external'] ) ? ' target="_blank"' : '';
                            $more_nofollow = ! empty( $item['doc_more_link']['nofollow'] ) ? ' rel="nofollow"' : '';

                            $delay_value = $index * 0.08;
                            $delay_attr  = $index > 0 ? ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"' : '';
                            ?>
                            <article class="iv-doc-card iv-reveal"<?php echo $delay_attr; ?>>
                                <div class="iv-doc-media">
                                    <?php if ( ! empty( $img_url ) ) : ?>
                                        <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="640" height="854"/>
                                    <?php endif; ?>
                                </div>
                                <?php if ( ! empty( $item['doc_badge'] ) ) : ?>
                                    <span class="iv-doc-badge"><?php echo esc_html( $item['doc_badge'] ); ?></span>
                                <?php endif; ?>
                                <div class="iv-doc-body">
                                    <h3><?php echo esc_html( $item['doc_name'] ); ?></h3>
                                    <span class="iv-doc-role"><?php echo esc_html( $item['doc_role'] ); ?></span>
                                    <p><?php echo esc_html( $item['doc_desc'] ); ?></p>
                                    <a href="<?php echo esc_url( $more_url ); ?>" class="iv-doc-more"<?php echo $more_target . $more_nofollow; ?>>
                                        <span><?php echo esc_html( $item['doc_more_text'] ); ?></span>
                                        <?php
                                        if ( ! empty( $item['doc_more_icon'] ) && is_array( $item['doc_more_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $item['doc_more_icon'],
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
                <?php if ( ! empty( $settings['note_text'] ) ) : ?>
                    <p class="iv-doc-note"><?php echo esc_html( $settings['note_text'] ); ?></p>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}