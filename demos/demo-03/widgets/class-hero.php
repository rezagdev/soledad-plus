<?php
/**
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Icons_Manager;

/**
 * کلاس ویجت هیرو.
 */
class SP_Demo_coffee_Rose_Hero_Widget extends Widget_Base {

    /**
     * نام ویجت.
     *
     * @return string
     */
    public function get_name() {
        return 'coffee-rose_hero';
    }

    /**
     * عنوان ویجت.
     *
     * @return string
     */
    public function get_title() {
        return 'هیرو کافه رُز';
    }

    /**
     * آیکون ویجت.
     *
     * @return string
     */
    public function get_icon() {
        return 'eicon-image-rollover';
    }

    /**
     * دسته‌بندی ویجت.
     *
     * @return array
     */
    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    /**
     * کلمات کلیدی جستجو.
     *
     * @return array
     */
    public function get_keywords() {
        return array( 'hero', 'هیرو', 'بنر', 'banner', 'کافه', 'رز' );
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

    /**
     * ثبت کنترل‌ها.
     */
    protected function register_controls() {

        /* ============================================================
         * 1) بخش تصویر پس‌زمینه
         * ============================================================ */
        $this->start_controls_section(
            'section_background',
            array(
                'label' => 'تصویر پس‌زمینه',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'bg_source',
            array(
                'label'   => 'منبع تصویر پس‌زمینه',
                'type'    => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => array(
                    'default' => 'تصویر پیش‌فرض طرح (images/hero.webp)',
                    'image'   => 'تصویر سفارشی (Media Library)',
                ),
            )
        );

        $this->add_control(
            'bg_image',
            array(
                'label'     => 'تصویر پس‌زمینه',
                'type'      => Controls_Manager::MEDIA,
                'default'   => array( 'url' => '' ),
                'condition' => array( 'bg_source' => 'image' ),
            )
        );

        $this->add_control(
            'bg_image_alt',
            array(
                'label'     => 'متن جایگزین تصویر (alt)',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'میز غذای حرفه‌ای در محیطی شیک و گرم — کافه رُز',
                'condition' => array( 'bg_source' => 'image' ),
            )
        );

        $this->add_control(
            'bg_image_size',
            array(
                'label'     => 'اندازه تصویر (سایز وردپرس)',
                'type'      => Controls_Manager::SELECT,
                'default'   => 'full',
                'options'   => array(
                    'full'      => 'کامل (Full)',
                    'large'     => 'بزرگ (Large)',
                    'medium_large' => 'متوسط بزرگ',
                    'medium'    => 'متوسط',
                    'thumbnail' => 'بندانگشتی',
                ),
                'condition' => array( 'bg_source' => 'image' ),
            )
        );

        $this->add_control(
            'bg_alt_behavior',
            array(
                'label'     => 'رفتار جایگزینی',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'bg_fit',
            array(
                'label'   => 'نحوه نمایش تصویر',
                'type'    => Controls_Manager::SELECT,
                'default' => 'cover',
                'options' => array(
                    'cover'   => 'Cover (پوشش کامل)',
                    'contain' => 'Contain (جاگیری کامل)',
                    'fill'    => 'Fill (کشیده)',
                    'none'    => 'None (اندازه اصلی)',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-media img' => 'object-fit: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'bg_position',
            array(
                'label'   => 'موقعیت تصویر',
                'type'    => Controls_Manager::SELECT,
                'default' => 'center center',
                'options' => array(
                    'center center' => 'وسط',
                    'center top'    => 'بالا',
                    'center bottom' => 'پایین',
                    'left center'   => 'چپ',
                    'right center'  => 'راست',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-media img' => 'object-position: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) بخش محتوای کپی (eyebrow، عنوان، زیرعنوان)
         * ============================================================ */
        $this->start_controls_section(
            'section_copy',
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
                'default' => 'CAFE ROSE | کافه رُز',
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
            'title_text',
            array(
                'label'       => 'عنوان اصلی (H1)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'طعم لحظه‌های دوست‌داشتنی، در کافه رُز',
                'label_block' => true,
            )
        );

        $this->add_control(
            'sub_text',
            array(
                'label'       => 'زیرعنوان',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 3,
                'default'     => 'از عطر قهوه تازه تا طعم غذاهای خاص؛ اینجا هر لحظه فرصتی برای لذت بردن از یک تجربه متفاوت است.',
                'label_block' => true,
            )
        );

        $this->add_control(
            'scroll_label',
            array(
                'label'   => 'برچسب اسکرول',
                'type'    => Controls_Manager::TEXT,
                'default' => 'اسکرول',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) بخش دکمه‌های CTA
         * ============================================================ */
        $this->start_controls_section(
            'section_ctas',
            array(
                'label' => 'دکمه‌های CTA',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'cta1_heading',
            array(
                'label' => 'دکمه اصلی (طلایی)',
                'type'  => Controls_Manager::HEADING,
            )
        );

        $this->add_control(
            'cta1_enabled',
            array(
                'label'        => 'نمایش دکمه اصلی',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'cta1_text',
            array(
                'label'   => 'متن دکمه اصلی',
                'type'    => Controls_Manager::TEXT,
                'default' => 'مشاهده منو',
            )
        );

        $this->add_control(
            'cta1_link',
            array(
                'label'       => 'لینک دکمه اصلی',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-menu' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'cta1_icon',
            array(
                'label'   => 'آیکون دکمه اصلی',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'cta2_heading',
            array(
                'label'     => 'دکمه دوم (شفاف)',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'cta2_enabled',
            array(
                'label'        => 'نمایش دکمه دوم',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'cta2_text',
            array(
                'label'   => 'متن دکمه دوم',
                'type'    => Controls_Manager::TEXT,
                'default' => 'رزرو میز',
            )
        );

        $this->add_control(
            'cta2_link',
            array(
                'label'       => 'لینک دکمه دوم',
                'type'        => Controls_Manager::URL,
                'default'     => array( 'url' => '#iv-reserve-sec' ),
                'label_block' => true,
            )
        );

        $this->add_control(
            'cta2_icon',
            array(
                'label'   => 'آیکون دکمه دوم',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'far fa-comment',
                    'library' => 'fa-regular',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) استایل کلی سکشن و پس‌زمینه
         * ============================================================ */
        $this->start_controls_section(
            'section_style_section',
            array(
                'label' => 'استایل سکشن',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'hero_min_height',
            array(
                'label'      => 'حداقل ارتفاع سکشن',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh', 'vh' ),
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
            'overlay_bg',
            array(
                'label'     => 'رنگ اورلی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-overlay' => 'background: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'overlay_opacity',
            array(
                'label'     => 'شفافیت اورلی',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-overlay' => 'opacity: {{SIZE}} !important;',
                ),
            )
        );

        $this->add_control(
            'pattern_opacity',
            array(
                'label'     => 'شفافیت الگوی تزئینی',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-pattern' => 'opacity: {{SIZE}} !important;',
                ),
            )
        );

        $this->add_control(
            'blob1_bg',
            array(
                'label'     => 'رنگ حباب تزئینی ۱',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-blob-1' => 'background: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'blob2_bg',
            array(
                'label'     => 'رنگ حباب تزئینی ۲',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-blob-2' => 'background: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل Eyebrow
         * ============================================================ */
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
                    '{{WRAPPER}} .iv-hero-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => 'رنگ نقطه تزئینی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_size',
            array(
                'label'      => 'اندازه فونت Eyebrow',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-hero-eyebrow' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_letter_spacing',
            array(
                'label'      => 'فاصله حروف Eyebrow',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array( 'px' => array( 'min' => -2, 'max' => 10, 'step' => 0.1 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-eyebrow' => 'letter-spacing: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل عنوان اصلی (H1)
         * ============================================================ */
        $this->start_controls_section(
            'section_style_title',
            array(
                'label' => 'استایل عنوان اصلی',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'title_color',
            array(
                'label'     => 'رنگ عنوان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'title_size',
            array(
                'label'      => 'اندازه فونت عنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem', 'vw' ),
                'range'      => array( 'px' => array( 'min' => 20, 'max' => 120 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-hero-title' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'title_line_height',
            array(
                'label'     => 'ارتفاع خط عنوان',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-title' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل زیرعنوان
         * ============================================================ */
        $this->start_controls_section(
            'section_style_sub',
            array(
                'label' => 'استایل زیرعنوان',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'sub_color',
            array(
                'label'     => 'رنگ زیرعنوان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'sub_size',
            array(
                'label'      => 'اندازه فونت زیرعنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 40 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'sub_weight',
            array(
                'label'     => 'وزن فونت زیرعنوان',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '300' => '300',
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-sub' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'sub_line_height',
            array(
                'label'     => 'ارتفاع خط زیرعنوان',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1, 'max' => 3, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-sub' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل دکمه‌های CTA
         * ============================================================ */
        $this->start_controls_section(
            'section_style_ctas',
            array(
                'label' => 'استایل دکمه‌های CTA',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'cta1_style_heading',
            array(
                'label' => 'دکمه اصلی (طلایی)',
                'type'  => Controls_Manager::HEADING,
            )
        );

        $this->add_control(
            'cta1_bg',
            array(
                'label'     => 'پس‌زمینه دکمه اصلی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta1_color',
            array(
                'label'     => 'رنگ متن دکمه اصلی',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta1_hover_bg',
            array(
                'label'     => 'پس‌زمینه دکمه اصلی در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta1_size',
            array(
                'label'      => 'اندازه فونت دکمه اصلی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta1_radius',
            array(
                'label'      => 'گردی گوشه دکمه اصلی',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-gold' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_style_heading',
            array(
                'label'     => 'دکمه دوم (شفاف)',
                'type'      => Controls_Manager::HEADING,
                'separator' => 'before',
            )
        );

        $this->add_control(
            'cta2_bg',
            array(
                'label'     => 'پس‌زمینه دکمه دوم',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_color',
            array(
                'label'     => 'رنگ متن دکمه دوم',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_border_color',
            array(
                'label'     => 'رنگ حاشیه دکمه دوم',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_hover_bg',
            array(
                'label'     => 'پس‌زمینه دکمه دوم در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_size',
            array(
                'label'      => 'اندازه فونت دکمه دوم',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta2_radius',
            array(
                'label'      => 'گردی گوشه دکمه دوم',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas .iv-btn-ghost-light' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'ctas_gap',
            array(
                'label'      => 'فاصله بین دکمه‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-ctas' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) چیدمان و واکنش‌گرا
         * ============================================================ */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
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
                    '{{WRAPPER}} .iv-hero-content' => 'text-align: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'content_padding',
            array(
                'label'      => 'فاصله داخلی محتوا',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'copy_max_width',
            array(
                'label'      => 'حداکثر عرض کپی',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', '%', 'vw' ),
                'range'      => array(
                    'px' => array( 'min' => 200, 'max' => 900 ),
                    '%'  => array( 'min' => 20, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-copy' => 'max-width: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل برچسب اسکرول
         * ============================================================ */
        $this->start_controls_section(
            'section_style_scroll',
            array(
                'label' => 'برچسب اسکرول',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'scroll_color',
            array(
                'label'     => 'رنگ متن اسکرول',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-hero-scroll' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'scroll_size',
            array(
                'label'      => 'اندازه فونت اسکرول',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 8, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-hero-scroll' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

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
            $fallback_icon = array(
                'value'   => $fallback,
                'library' => $library,
            );
            ob_start();
            Icons_Manager::render_icon( $fallback_icon, $attrs );
            return ob_get_clean();
        }

        return '';
    }

    /**
     * رندر تصویر پس‌زمینه.
     *
     * @return string
     */
    protected function render_bg_image() {
        $settings = $this->get_settings_for_display();
        $source   = isset( $settings['bg_source'] ) ? $settings['bg_source'] : 'default';
        $alt      = isset( $settings['bg_image_alt'] ) ? $settings['bg_image_alt'] : '';

        if ( 'image' === $source && ! empty( $settings['bg_image']['url'] ) ) {
            $id   = ! empty( $settings['bg_image']['id'] ) ? absint( $settings['bg_image']['id'] ) : 0;
            $size = isset( $settings['bg_image_size'] ) ? $settings['bg_image_size'] : 'full';

            if ( $id ) {
                $img = wp_get_attachment_image(
                    $id,
                    $size,
                    false,
                    array(
                        'fetchpriority' => 'high',
                        'decoding'      => 'async',
                        'alt'           => $alt,
                    )
                );
                if ( $img ) {
                    return $img;
                }
            }

            return '<img src="' . esc_url( $settings['bg_image']['url'] ) . '" alt="' . esc_attr( $alt ) . '" fetchpriority="high" decoding="async" />';
        }

        // تصویر پیش‌فرض طرح.
        $default_src = 'images/hero.webp';
        return '<img src="' . esc_url( $default_src ) . '" alt="' . esc_attr( $alt ? $alt : 'میز غذای حرفه‌ای در محیطی شیک و گرم — کافه رُز' ) . '" fetchpriority="high" decoding="async" width="1600" height="900" />';
    }

    /**
     * رندر ویجت.
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text    = isset( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $eyebrow_dot     = isset( $settings['eyebrow_dot_enabled'] ) && 'yes' === $settings['eyebrow_dot_enabled'];
        $title_text      = isset( $settings['title_text'] ) ? $settings['title_text'] : '';
        $sub_text        = isset( $settings['sub_text'] ) ? $settings['sub_text'] : '';
        $scroll_label    = isset( $settings['scroll_label'] ) ? $settings['scroll_label'] : '';

        $cta1_enabled = isset( $settings['cta1_enabled'] ) && 'yes' === $settings['cta1_enabled'];
        $cta2_enabled = isset( $settings['cta2_enabled'] ) && 'yes' === $settings['cta2_enabled'];

        $cta1_link = isset( $settings['cta1_link'] ) ? $settings['cta1_link'] : array();
        $cta1_url  = ! empty( $cta1_link['url'] ) ? $cta1_link['url'] : '#iv-menu';
        $cta1_attrs = '';
        if ( ! empty( $cta1_link['is_external'] ) ) {
            $cta1_attrs .= ' target="_blank"';
        }
        if ( ! empty( $cta1_link['nofollow'] ) ) {
            $cta1_attrs .= ' rel="nofollow"';
        }

        $cta2_link = isset( $settings['cta2_link'] ) ? $settings['cta2_link'] : array();
        $cta2_url  = ! empty( $cta2_link['url'] ) ? $cta2_link['url'] : '#iv-reserve-sec';
        $cta2_attrs = '';
        if ( ! empty( $cta2_link['is_external'] ) ) {
            $cta2_attrs .= ' target="_blank"';
        }
        if ( ! empty( $cta2_link['nofollow'] ) ) {
            $cta2_attrs .= ' rel="nofollow"';
        }

        $cta1_icon = $this->render_icon(
            isset( $settings['cta1_icon'] ) ? $settings['cta1_icon'] : array(),
            array( 'class' => 'iv-flip', 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );

        $cta2_icon = $this->render_icon(
            isset( $settings['cta2_icon'] ) ? $settings['cta2_icon'] : array(),
            array( 'aria-hidden' => 'true' ),
            'far fa-comment'
        );

        $bg_image_html = $this->render_bg_image();
        ?>
        <section class="iv-hero" id="iv-hero">
            <div class="iv-hero-media">
                <?php echo $bg_image_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <div class="iv-hero-overlay" aria-hidden="true"></div>
            <div class="iv-hero-pattern" aria-hidden="true"></div>
            <div class="iv-hero-blob iv-hero-blob-1" aria-hidden="true"></div>
            <div class="iv-hero-blob iv-hero-blob-2" aria-hidden="true"></div>

            <div class="iv-container iv-hero-content">
                <div class="iv-hero-copy">
                    <div class="iv-hero-eyebrow">
                        <?php if ( $eyebrow_dot ) : ?>
                            <span class="iv-dot"></span>
                        <?php endif; ?>
                        <span><?php echo esc_html( $eyebrow_text ); ?></span>
                    </div>

                    <h1 class="iv-hero-title"><?php echo esc_html( $title_text ); ?></h1>
                    <p class="iv-hero-sub"><?php echo esc_html( $sub_text ); ?></p>

                    <?php if ( $cta1_enabled || $cta2_enabled ) : ?>
                        <div class="iv-hero-ctas">
                            <?php if ( $cta1_enabled ) : ?>
                                <a href="<?php echo esc_url( $cta1_url ); ?>" class="iv-btn iv-btn-gold"<?php echo $cta1_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                    <span><?php echo esc_html( isset( $settings['cta1_text'] ) ? $settings['cta1_text'] : 'مشاهده منو' ); ?></span>
                                    <?php echo $cta1_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </a>
                            <?php endif; ?>

                            <?php if ( $cta2_enabled ) : ?>
                                <a href="<?php echo esc_url( $cta2_url ); ?>" class="iv-btn iv-btn-ghost-light"<?php echo $cta2_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                    <span><?php echo esc_html( isset( $settings['cta2_text'] ) ? $settings['cta2_text'] : 'رزرو میز' ); ?></span>
                                    <?php echo $cta2_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ( $scroll_label ) : ?>
                <div class="iv-hero-scroll" aria-hidden="true"><?php echo esc_html( $scroll_label ); ?></div>
            <?php endif; ?>
        </section>
        <?php
    }
}