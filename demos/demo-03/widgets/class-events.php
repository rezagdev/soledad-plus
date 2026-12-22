<?php
/**
 * Elementor Widget: IV Events (سکشن رویدادها — کافه رُز)
 *
 * شامل: تصویر با نشان، هدر سکشن (eyebrow طلایی + عنوان)، پاراگراف،
 * لیست نقاط (Repeater) و دکمه CTA.
 *
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Icons_Manager;

/**
 * کلاس ویجت رویدادها.
 */
class SP_Demo_Coffee_Rose_Events_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-events';
    }

    public function get_title() {
        return ' رویدادها  کافه رُز';
    }

    public function get_icon() {
        return 'eicon-calendar';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'events', 'رویداد', 'جشن', 'مراسم', 'کافه', 'رز' );
    }

    /**
     * Register style.
     */
    public function get_style_depends(): array{
        return array("sp-demo-03-style" );
    }
    /**
     * Register script.
     */
    public function get_script_depends(): array{
        return array( 'sp-demo-03-script' );
    }

    /* =====================================================================
     *  کنترل‌ها
     * ===================================================================== */

    protected function register_controls() {

        /* ---------- 1) تصویر و نشان ---------- */
        $this->start_controls_section(
            'section_media',
            array(
                'label' => 'تصویر سکشن',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'event_image',
            array(
                'label'       => 'تصویر',
                'type'        => Controls_Manager::MEDIA,
                'default'     => array( 'url' => '' ),
                'description' => 'اگر خالی بماند، تصویر پیش‌فرض طرح (images/event.webp) نمایش داده می‌شود.',
            )
        );

        $this->add_control(
            'event_image_alt',
            array(
                'label'   => 'متن جایگزین تصویر (alt)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'فضای جشن و دورهمی در کافه رُز',
            )
        );

        $this->add_control(
            'event_image_size',
            array(
                'label'   => 'اندازه تصویر (سایز وردپرس)',
                'type'    => Controls_Manager::SELECT,
                'default' => 'full',
                'options' => array(
                    'full'         => 'کامل (Full)',
                    'large'        => 'بزرگ (Large)',
                    'medium_large' => 'متوسط بزرگ',
                    'medium'       => 'متوسط',
                    'thumbnail'    => 'بندانگشتی',
                ),
            )
        );

        $this->add_control(
            'badge_enabled',
            array(
                'label'        => 'نمایش نشان روی تصویر',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'badge_text',
            array(
                'label'     => 'متن نشان روی تصویر',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'فضایی برای جشن‌های خاص',
                'condition' => array( 'badge_enabled' => 'yes' ),
            )
        );

        $this->add_control(
            'badge_icon',
            array(
                'label'     => 'آیکون نشان',
                'type'      => Controls_Manager::ICONS,
                'default'   => array(
                    'value'   => 'far fa-clock',
                    'library' => 'fa-regular',
                ),
                'condition' => array( 'badge_enabled' => 'yes' ),
            )
        );

        $this->end_controls_section();

        /* ---------- 2) محتوای متنی ---------- */
        $this->start_controls_section(
            'section_text',
            array(
                'label' => 'محتوای متنی',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'   => 'متن Eyebrow',
                'type'    => Controls_Manager::TEXT,
                'default' => 'رویدادها',
            )
        );

        $this->add_control(
            'eyebrow_dot_enabled',
            array(
                'label'        => 'نمایش نقطه تزئینی کنار Eyebrow',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'eyebrow_gold',
            array(
                'label'        => 'استفاده از استایل طلایی (iv-eyebrow-gold)',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
                'description'  => 'در طرح اصلی این سکشن از واریانت طلایی Eyebrow استفاده می‌کند.',
            )
        );

        $this->add_control(
            'section_title',
            array(
                'label'       => 'عنوان سکشن (H2)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'لحظه‌های خاص را با ما جشن بگیرید',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-events-h',
            )
        );

        $this->add_control(
            'description',
            array(
                'label'       => 'پاراگراف توضیحات',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 5,
                'default'     => 'برای دورهمی‌های دوستانه، جشن تولد و مناسبت‌های خاص، فضایی دلنشین و خاطره‌انگیز در کافه رُز تجربه کنید.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ---------- 3) نقاط کلیدی (Repeater) ---------- */
        $this->start_controls_section(
            'section_points',
            array(
                'label' => 'نقاط کلیدی (لیست)',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'point_icon',
            array(
                'label'   => 'آیکون',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-star',
                    'library' => 'fa-solid',
                ),
            )
        );

        $repeater->add_control(
            'point_title',
            array(
                'label'   => 'عنوان',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'point_desc',
            array(
                'label'   => 'توضیح',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'point_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '.08s',
                'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .08s',
            )
        );

        $this->add_control(
            'points',
            array(
                'label'       => 'نقاط',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'point_icon'  => array(
                            'value'   => 'fas fa-star',
                            'library' => 'fa-solid',
                        ),
                        'point_title' => 'جشن تولد',
                        'point_desc'  => 'هماهنگی تزیین میز و پیشنهاد دسر ویژه.',
                        'point_delay' => '.08s',
                    ),
                    array(
                        'point_icon'  => array(
                            'value'   => 'far fa-comment',
                            'library' => 'fa-regular',
                        ),
                        'point_title' => 'دورهمی‌های دوستانه',
                        'point_desc'  => 'میزهای کنار هم برای گروه‌های بزرگ.',
                        'point_delay' => '.14s',
                    ),
                ),
                'title_field' => '{{{ point_title }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 4) دکمه CTA ---------- */
        $this->start_controls_section(
            'section_cta',
            array(
                'label' => 'دکمه CTA',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'cta_enabled',
            array(
                'label'        => 'نمایش دکمه CTA',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'cta_text',
            array(
                'label'     => 'متن دکمه',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'هماهنگی برای مراسم',
                'condition' => array( 'cta_enabled' => 'yes' ),
            )
        );

        $this->add_control(
            'cta_link',
            array(
                'label'       => 'لینک دکمه',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-reserve-sec' ),
                'label_block' => true,
                'condition'   => array( 'cta_enabled' => 'yes' ),
            )
        );

        $this->add_control(
            'cta_icon',
            array(
                'label'     => 'آیکون دکمه',
                'type'      => Controls_Manager::ICONS,
                'default'   => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
                'condition' => array( 'cta_enabled' => 'yes' ),
            )
        );

        $this->end_controls_section();

        /* ---------- 5) استایل تصویر ---------- */
        $this->start_controls_section(
            'section_style_media',
            array(
                'label' => 'استایل تصویر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'media_radius',
            array(
                'label'      => 'گردی گوشه تصویر',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-media img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'media_width',
            array(
                'label'      => 'عرض تصویر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( '%', 'px' ),
                'range'      => array(
                    '%'  => array( 'min' => 20, 'max' => 100 ),
                    'px' => array( 'min' => 100, 'max' => 900 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-media img' => 'width: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'media_max_height',
            array(
                'label'      => 'حداکثر ارتفاع تصویر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh' ),
                'range'      => array(
                    'px' => array( 'min' => 100, 'max' => 1200 ),
                    'vh' => array( 'min' => 20, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-media img' => 'max-height: {{SIZE}}{{UNIT}} !important; object-fit: cover !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 6) استایل نشان ---------- */
        $this->start_controls_section(
            'section_style_badge',
            array(
                'label' => 'استایل نشان روی تصویر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'badge_bg',
            array(
                'label'     => 'پس‌زمینه نشان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-badge' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_color',
            array(
                'label'     => 'رنگ متن نشان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-badge' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_icon_color',
            array(
                'label'     => 'رنگ آیکون نشان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-badge svg, {{WRAPPER}} .iv-ev-badge i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_font_size',
            array(
                'label'      => 'اندازه فونت نشان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-badge' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_radius',
            array(
                'label'      => 'گردی گوشه نشان',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-badge' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 7) استایل Eyebrow ---------- */
        $this->start_controls_section(
            'section_style_eyebrow',
            array(
                'label' => 'استایل Eyebrow',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => 'رنگ متن Eyebrow',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => 'رنگ نقطه تزئینی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_size',
            array(
                'label'      => 'اندازه فونت Eyebrow',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_weight',
            array(
                'label'     => 'وزن فونت Eyebrow',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '300' => '300',
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 8) استایل عنوان ---------- */
        $this->start_controls_section(
            'section_style_title',
            array(
                'label' => 'استایل عنوان سکشن',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label'     => 'رنگ عنوان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'title_size',
            array(
                'label'      => 'اندازه فونت عنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 18, 'max' => 72 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_weight',
            array(
                'label'     => 'وزن فونت عنوان',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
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

        $this->add_control(
            'title_line_height',
            array(
                'label'     => 'ارتفاع خط عنوان',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1, 'max' => 2.5, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'head_margin_bottom',
            array(
                'label'      => 'فاصله پایین هدر سکشن',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-head' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 9) استایل پاراگراف ---------- */
        $this->start_controls_section(
            'section_style_desc',
            array(
                'label' => 'استایل پاراگراف',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'desc_color',
            array(
                'label'     => 'رنگ پاراگراف',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-desc' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'desc_size',
            array(
                'label'      => 'اندازه فونت پاراگراف',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-desc' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'desc_line_height',
            array(
                'label'     => 'ارتفاع خط پاراگراف',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1.2, 'max' => 3, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-desc' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'desc_margin_bottom',
            array(
                'label'      => 'فاصله پایین پاراگراف',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-desc' => 'margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 10) استایل نقاط ---------- */
        $this->start_controls_section(
            'section_style_points',
            array(
                'label' => 'استایل نقاط کلیدی',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'point_icon_color',
            array(
                'label'     => 'رنگ آیکون نقاط',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-point svg, {{WRAPPER}} .iv-ev-point i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_title_color',
            array(
                'label'     => 'رنگ عنوان نقاط',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-point b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_desc_color',
            array(
                'label'     => 'رنگ توضیح نقاط',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-point span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_title_size',
            array(
                'label'      => 'اندازه فونت عنوان نقاط',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-point b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_desc_size',
            array(
                'label'      => 'اندازه فونت توضیح نقاط',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-point span' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_icon_size',
            array(
                'label'      => 'اندازه آیکون نقاط',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 48 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-point svg, {{WRAPPER}} .iv-ev-point i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'points_gap',
            array(
                'label'      => 'فاصله بین نقاط',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-points' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 11) استایل دکمه CTA ---------- */
        $this->start_controls_section(
            'section_style_cta',
            array(
                'label' => 'استایل دکمه CTA',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'cta_bg',
            array(
                'label'     => 'پس‌زمینه دکمه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_hover_bg',
            array(
                'label'     => 'پس‌زمینه دکمه در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_size',
            array(
                'label'      => 'اندازه فونت دکمه',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_radius',
            array(
                'label'      => 'گردی گوشه دکمه',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'ctas_margin_top',
            array(
                'label'      => 'فاصله بالای دکمه',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas' => 'margin-top: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 12) چیدمان و واکنش‌گرا ---------- */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => 'فاصله بین ستون‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-ev-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'content_align',
            array(
                'label'   => 'تراز محتوا',
                'type'    => Controls_Manager::CHOOSE,
                'options' => array(
                    'right' => array(
                        'title' => 'راست‌چین',
                        'icon'  => 'eicon-text-align-right',
                    ),
                    'center' => array(
                        'title' => 'وسط‌چین',
                        'icon'  => 'eicon-text-align-center',
                    ),
                    'left' => array(
                        'title' => 'چپ‌چین',
                        'icon'  => 'eicon-text-align-left',
                    ),
                ),
                'default'   => 'right',
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-grid > div' => 'text-align: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'points_direction',
            array(
                'label'   => 'جهت چیدمان نقاط',
                'type'    => Controls_Manager::SELECT,
                'options' => array(
                    'row'    => 'افقی (Row)',
                    'column' => 'عمودی (Column)',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-ev-points' => 'flex-direction: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /* =====================================================================
     *  ابزار کمکی
     * ===================================================================== */

    /**
     * رندر آیکون با Icons_Manager.
     *
     * @param array  $icon     آیکون.
     * @param array  $attrs    ویژگی‌های اضافی.
     * @param string $fallback آیکون جایگزین.
     * @return string
     */
    protected function render_icon( $icon, $attrs = array(), $fallback = '' ) {
        if ( ! empty( $icon['value'] ) ) {
            ob_start();
            Icons_Manager::render_icon( $icon, $attrs );
            return ob_get_clean();
        }

        if ( $fallback ) {
            $library = 0 === strpos( $fallback, 'fab ' ) ? 'fa-brands' : ( 0 === strpos( $fallback, 'far ' ) ? 'fa-regular' : 'fa-solid' );
            $fi = array(
                'value'   => $fallback,
                'library' => $library,
            );
            ob_start();
            Icons_Manager::render_icon( $fi, $attrs );
            return ob_get_clean();
        }

        return '';
    }

    /**
     * رندر تصویر سکشن.
     *
     * @return string
     */
    protected function render_event_image() {
        $settings = $this->get_settings_for_display();
        $alt      = isset( $settings['event_image_alt'] ) ? $settings['event_image_alt'] : '';
        $size     = isset( $settings['event_image_size'] ) ? $settings['event_image_size'] : 'full';

        if ( ! empty( $settings['event_image']['url'] ) ) {
            $id = ! empty( $settings['event_image']['id'] ) ? absint( $settings['event_image']['id'] ) : 0;

            if ( $id ) {
                $img = wp_get_attachment_image(
                    $id,
                    $size,
                    false,
                    array(
                        'loading'  => 'lazy',
                        'decoding' => 'async',
                        'alt'      => $alt,
                    )
                );
                if ( $img ) {
                    return $img;
                }
            }

            return '<img src="' . esc_url( $settings['event_image']['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async" />';
        }

        return '<img src="' . esc_url( 'images/event.webp' ) . '" alt="' . esc_attr( $alt ? $alt : 'فضای جشن و دورهمی در کافه رُز' ) . '" loading="lazy" decoding="async" width="880" height="1100" />';
    }

    /* =====================================================================
     *  رندر
     * ===================================================================== */

    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text     = isset( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $eyebrow_dot      = isset( $settings['eyebrow_dot_enabled'] ) && 'yes' === $settings['eyebrow_dot_enabled'];
        $eyebrow_gold     = isset( $settings['eyebrow_gold'] ) && 'yes' === $settings['eyebrow_gold'];
        $section_title    = isset( $settings['section_title'] ) ? $settings['section_title'] : '';
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-events-h';
        $description      = isset( $settings['description'] ) ? $settings['description'] : '';

        $badge_enabled = isset( $settings['badge_enabled'] ) && 'yes' === $settings['badge_enabled'];
        $badge_text    = isset( $settings['badge_text'] ) ? $settings['badge_text'] : '';
        $badge_icon    = $this->render_icon(
            isset( $settings['badge_icon'] ) ? $settings['badge_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'far fa-clock'
        );

        $cta_enabled = isset( $settings['cta_enabled'] ) && 'yes' === $settings['cta_enabled'];
        $cta_link    = isset( $settings['cta_link'] ) ? $settings['cta_link'] : array();
        $cta_url     = ! empty( $cta_link['url'] ) ? $cta_link['url'] : '#iv-reserve-sec';
        $cta_attrs   = '';
        if ( ! empty( $cta_link['is_external'] ) ) {
            $cta_attrs .= ' target="_blank"';
        }
        if ( ! empty( $cta_link['nofollow'] ) ) {
            $cta_attrs .= ' rel="nofollow"';
        }

        $cta_icon = $this->render_icon(
            isset( $settings['cta_icon'] ) ? $settings['cta_icon'] : array(),
            array( 'class' => 'iv-flip', 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );

        $points = isset( $settings['points'] ) && is_array( $settings['points'] ) ? $settings['points'] : array();

        $image_html = $this->render_event_image();

        $eyebrow_classes = 'iv-eyebrow';
        if ( $eyebrow_gold ) {
            $eyebrow_classes .= ' iv-eyebrow-gold';
        }
        ?>
        <section class="iv-section" id="iv-events" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
            <div class="iv-container">
                <div class="iv-ev-grid">
                    <div class="iv-ev-media iv-reveal">
                        <?php echo $image_html; // phpcs:ignore ?>
                        <?php if ( $badge_enabled ) : ?>
                            <span class="iv-ev-badge">
								<?php echo $badge_icon; // phpcs:ignore ?>
                                <?php echo esc_html( $badge_text ); ?>
							</span>
                        <?php endif; ?>
                    </div>

                    <div>
                        <div class="iv-section-head iv-reveal" style="margin-bottom:18px;">
							<span class="<?php echo esc_attr( $eyebrow_classes ); ?>">
								<?php if ( $eyebrow_dot ) : ?>
                                    <span class="iv-dot"></span>
                                <?php endif; ?>
								<span><?php echo esc_html( $eyebrow_text ); ?></span>
							</span>
                            <h2 class="iv-section-title" id="<?php echo esc_attr( $section_title_id ); ?>">
                                <?php echo esc_html( $section_title ); ?>
                            </h2>
                        </div>

                        <p class="iv-ev-desc iv-reveal">
                            <?php echo esc_html( $description ); ?>
                        </p>

                        <?php if ( ! empty( $points ) ) : ?>
                            <div class="iv-ev-points">
                                <?php foreach ( $points as $point ) : ?>
                                    <?php
                                    $delay = ! empty( $point['point_delay'] ) ? $point['point_delay'] : '.08s';
                                    $point_icon = $this->render_icon(
                                        isset( $point['point_icon'] ) ? $point['point_icon'] : array(),
                                        array( 'aria-hidden' => 'true' ),
                                        'fas fa-star'
                                    );
                                    ?>
                                    <div class="iv-ev-point iv-reveal" style="--d:<?php echo esc_attr( $delay ); ?>">
                                        <?php echo $point_icon; // phpcs:ignore ?>
                                        <div>
                                            <b><?php echo esc_html( isset( $point['point_title'] ) ? $point['point_title'] : '' ); ?></b>
                                            <span><?php echo esc_html( isset( $point['point_desc'] ) ? $point['point_desc'] : '' ); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $cta_enabled ) : ?>
                            <div class="iv-hero-ctas" style="margin-top:26px;">
                                <a href="<?php echo esc_url( $cta_url ); ?>" class="iv-btn iv-btn-gold"<?php echo $cta_attrs; // phpcs:ignore ?>>
                                    <span><?php echo esc_html( isset( $settings['cta_text'] ) ? $settings['cta_text'] : 'هماهنگی برای مراسم' ); ?></span>
                                    <?php echo $cta_icon; // phpcs:ignore ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}