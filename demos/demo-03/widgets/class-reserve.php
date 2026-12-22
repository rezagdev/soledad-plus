<?php
/**
 * Elementor Widget: IV Reserve (سکشن رزرو میز — کافه رُز)
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

/**
 * کلاس ویجت رزرو میز.
 */
class SP_Demo_Coffee_Rose_Reserve_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-reserve';
    }

    public function get_title() {
        return ' رزرو میز کافه رُز';
    }

    public function get_icon() {
        return 'eicon-form-horizontal';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'reserve', 'رزرو', 'فرم', 'form', 'کافه', 'رز' );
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

        /* ---------- 1) هدر سکشن ---------- */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => 'هدر سکشن',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'   => 'متن Eyebrow',
                'type'    => Controls_Manager::TEXT,
                'default' => 'رزرو میز',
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
            )
        );

        $this->add_control(
            'section_title',
            array(
                'label'       => 'عنوان سکشن (H2)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'میز شما آماده یک تجربه دلنشین است',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-reserve-h',
            )
        );

        $this->add_control(
            'section_sub',
            array(
                'label'       => 'زیرعنوان سکشن',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'اطلاعات خود را ثبت کنید تا برای تأیید و هماهنگی نهایی با شما تماس بگیریم.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ---------- 2) منبع فرم (پیش‌فرض یا Shortcode) ---------- */
        $this->start_controls_section(
            'section_form_source',
            array(
                'label' => 'فرم',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'form_shortcode',
            array(
                'label'       => 'Shortcode فرم‌ساز (اختیاری)',
                'type'        => Controls_Manager::TEXT,
                'placeholder' => '[contact-form-7 id="123"]',
                'label_block' => true,
                'description' => 'اگر این فیلد را پر کنید، فرم تولیدشده توسط افزونه فرم‌ساز به‌جای فرم پیش‌فرض نمایش داده می‌شود. در صورت خالی بودن، فرم پیش‌فرض طرح نمایش می‌یابد.',
            )
        );

        $this->add_control(
            'form_shortcode_notice',
            array(
                'type'            => Controls_Manager::RAW_HTML,
                'raw'             => '<div style="padding:8px;border:1px solid #d5d8dc;background:#f8f9f9;border-radius:4px;font-size:11px;line-height:1.7;">با افزونه‌های Contact Form 7، WPForms، Forminator، Gravity Forms و هر افزونه دارای Shortcode سازگار است. فقط کافی است Shortcode فرم را در فیلد بالا وارد کنید.</div>',
                'content_classes' => 'elementor-panel-alert',
            )
        );

        $this->end_controls_section();

        /* ---------- 3) محتوای فرم پیش‌فرض ---------- */
        $this->start_controls_section(
            'section_form_content',
            array(
                'label'     => 'فرم پیش‌فرض (HTML اصلی)',
                'tab'       => Controls_Manager::TAB_CONTENT,
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'form_id',
            array(
                'label'     => 'شناسه فرم',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'iv-reserve',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_name',
            array(
                'label'     => 'برچسب فیلد نام',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'نام و نام خانوادگی',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'placeholder_name',
            array(
                'label'     => 'Placeholder نام',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'مثلاً: نگار کریمی',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_phone',
            array(
                'label'     => 'برچسب فیلد تلفن',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'شماره تماس',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'placeholder_phone',
            array(
                'label'     => 'Placeholder تلفن',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'مثلاً: ۰۹۱۲۳۴۵۶۷۸۹',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_date',
            array(
                'label'     => 'برچسب فیلد تاریخ',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'تاریخ مراجعه',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'placeholder_date',
            array(
                'label'     => 'Placeholder تاریخ',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'مثلاً: پنجشنبه این هفته',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_time',
            array(
                'label'     => 'برچسب فیلد ساعت',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'ساعت پیشنهادی',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'options_time',
            array(
                'label'       => 'گزینه‌های ساعت (هر خط یک گزینه)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => "صبح (۹ تا ۱۲)\nظهر (۱۲ تا ۱۶)\nعصر (۱۶ تا ۱۹)\nشب (۱۹ تا 23)",
                'label_block' => true,
                'condition'   => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_guests',
            array(
                'label'     => 'برچسب فیلد نفرات',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'تعداد نفرات',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'options_guests',
            array(
                'label'       => 'گزینه‌های نفرات (هر خط یک گزینه)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 4,
                'default'     => "۲ نفر\n۳ تا ۴ نفر\n۵ تا ۸ نفر\nبیش از ۸ نفر (مراسم)",
                'label_block' => true,
                'condition'   => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'label_notes',
            array(
                'label'     => 'برچسب فیلد توضیحات',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'توضیحات تکمیلی',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'placeholder_notes',
            array(
                'label'     => 'Placeholder توضیحات',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'اختیاری — مثلاً جشن تولد یا میز کنار پنجره',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'cta_text',
            array(
                'label'     => 'متن دکمه ثبت',
                'type'      => Controls_Manager::TEXT,
                'default'   => 'ثبت درخواست رزرو',
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'cta_icon',
            array(
                'label'     => 'آیکون دکمه ثبت',
                'type'      => Controls_Manager::ICONS,
                'default'   => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
                'condition' => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'hint_text',
            array(
                'label'       => 'متن یادداشت زیر فرم',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'این فرم نمایشی است؛ هیچ رزروی ثبت نمی‌شود و داده‌ای ذخیره یا ارسال نمی‌گردد. قیمت‌ها و اطلاعات تماس صفحه نمونه‌اند و پیش از انتشار باید شخصی‌سازی شوند.',
                'label_block' => true,
                'condition'   => array( 'form_shortcode' => '' ),
            )
        );

        $this->add_control(
            'out_id',
            array(
                'label'       => 'شناسه ناحیه خروجی پیام',
                'type'        => Controls_Manager::TEXT,
                'default'     => 'iv-reserve-out',
                'description' => 'ناحیه‌ای که اسکریپت پروژه پیام‌های پس از ارسال را در آن نمایش می‌دهد (aria-live).',
                'condition'   => array( 'form_shortcode' => '' ),
            )
        );

        $this->end_controls_section();

        /* ---------- 4) استایل کانتینر و هدر سکشن ---------- */
        $this->start_controls_section(
            'section_style_card',
            array(
                'label' => 'استایل کارت و هدر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'     => 'پس‌زمینه کارت',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-check-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-check-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_padding',
            array(
                'label'      => 'فاصله داخلی کارت',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-check-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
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
            'title_color',
            array(
                'label'     => 'رنگ عنوان سکشن',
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
                'range'      => array( 'px' => array( 'min' => 18, 'max' => 48 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'sub_color',
            array(
                'label'     => 'رنگ زیرعنوان سکشن',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 5) استایل فیلدهای فرم ---------- */
        $this->start_controls_section(
            'section_style_fields',
            array(
                'label' => 'استایل فیلدهای فرم',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'field_row_gap',
            array(
                'label'      => 'فاصله بین ردیف‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-row' => 'gap: {{SIZE}}{{UNIT}} !important; margin-bottom: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_label_color',
            array(
                'label'     => 'رنگ برچسب فیلد',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field label' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_label_size',
            array(
                'label'      => 'اندازه فونت برچسب',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 20 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field label' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_bg',
            array(
                'label'     => 'پس‌زمینه فیلد',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_color',
            array(
                'label'     => 'رنگ متن فیلد',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_border_color',
            array(
                'label'     => 'رنگ حاشیه فیلد',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_radius',
            array(
                'label'      => 'گردی گوشه فیلد',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'field_size',
            array(
                'label'      => 'اندازه فونت فیلد',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-field input, {{WRAPPER}} .iv-field select, {{WRAPPER}} .iv-field textarea' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 6) استایل دکمه ---------- */
        $this->start_controls_section(
            'section_style_cta',
            array(
                'label' => 'استایل دکمه ثبت',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'cta_bg',
            array(
                'label'     => 'پس‌زمینه دکمه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cta_hover_bg',
            array(
                'label'     => 'پس‌زمینه دکمه در Hover',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold:hover' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'font-size: {{SIZE}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-form-actions .iv-btn-gold' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'hint_color',
            array(
                'label'     => 'رنگ یادداشت زیر فرم',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-form-hint' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'hint_size',
            array(
                'label'      => 'اندازه فونت یادداشت',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 18 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-form-hint' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 7) چیدمان و واکنش‌گرا ---------- */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'card_max_width',
            array(
                'label'      => 'حداکثر عرض کارت',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', '%', 'vw' ),
                'range'      => array(
                    'px' => array( 'min' => 320, 'max' => 1400 ),
                    '%'  => array( 'min' => 40, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-check-card' => 'max-width: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_margin_auto',
            array(
                'label'     => 'وسط‌چین کردن کارت',
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => 'بله',
                'label_off' => 'خیر',
                'selectors' => array(
                    '{{WRAPPER}} .iv-check-card' => 'margin-left: auto !important; margin-right: auto !important;',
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
     * تجزیه گزینه‌های Select از رشته چندخطی.
     *
     * @param string $raw متن هر خط یک گزینه.
     * @return array
     */
    protected function parse_select_options( $raw ) {
        $raw     = (string) $raw;
        $lines   = preg_split( '/\r\n|\r|\n/', $raw );
        $options = array();

        if ( is_array( $lines ) ) {
            foreach ( $lines as $line ) {
                $line = trim( $line );
                if ( '' !== $line ) {
                    $options[] = $line;
                }
            }
        }

        return $options;
    }

    /**
     * رندر فرم پیش‌فرض طرح.
     */
    protected function render_default_form() {
        $settings = $this->get_settings_for_display();

        $form_id    = ! empty( $settings['form_id'] ) ? $settings['form_id'] : 'iv-reserve';
        $out_id     = ! empty( $settings['out_id'] ) ? $settings['out_id'] : 'iv-reserve-out';
        $cta_text   = isset( $settings['cta_text'] ) ? $settings['cta_text'] : 'ثبت درخواست رزرو';
        $hint_text  = isset( $settings['hint_text'] ) ? $settings['hint_text'] : '';

        $time_options   = $this->parse_select_options( isset( $settings['options_time'] ) ? $settings['options_time'] : '' );
        $guests_options = $this->parse_select_options( isset( $settings['options_guests'] ) ? $settings['options_guests'] : '' );

        $cta_icon = $this->render_icon(
            isset( $settings['cta_icon'] ) ? $settings['cta_icon'] : array(),
            array( 'class' => 'iv-flip', 'aria-hidden' => 'true' ),
            'fas fa-chevron-left'
        );
        ?>
        <form id="<?php echo esc_attr( $form_id ); ?>" novalidate>
            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-name"><?php echo esc_html( isset( $settings['label_name'] ) ? $settings['label_name'] : '' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $form_id ); ?>-name" name="name" placeholder="<?php echo esc_attr( isset( $settings['placeholder_name'] ) ? $settings['placeholder_name'] : '' ); ?>" autocomplete="name" required>
                </div>
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-phone"><?php echo esc_html( isset( $settings['label_phone'] ) ? $settings['label_phone'] : '' ); ?></label>
                    <input type="tel" id="<?php echo esc_attr( $form_id ); ?>-phone" name="phone" placeholder="<?php echo esc_attr( isset( $settings['placeholder_phone'] ) ? $settings['placeholder_phone'] : '' ); ?>" autocomplete="tel" inputmode="tel" required>
                </div>
            </div>

            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-date"><?php echo esc_html( isset( $settings['label_date'] ) ? $settings['label_date'] : '' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $form_id ); ?>-date" name="date" placeholder="<?php echo esc_attr( isset( $settings['placeholder_date'] ) ? $settings['placeholder_date'] : '' ); ?>">
                </div>
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-time"><?php echo esc_html( isset( $settings['label_time'] ) ? $settings['label_time'] : '' ); ?></label>
                    <select id="<?php echo esc_attr( $form_id ); ?>-time" name="time">
                        <?php foreach ( $time_options as $opt ) : ?>
                            <option><?php echo esc_html( $opt ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="iv-form-row">
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-guests"><?php echo esc_html( isset( $settings['label_guests'] ) ? $settings['label_guests'] : '' ); ?></label>
                    <select id="<?php echo esc_attr( $form_id ); ?>-guests" name="guests">
                        <?php foreach ( $guests_options as $opt ) : ?>
                            <option><?php echo esc_html( $opt ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="iv-field">
                    <label for="<?php echo esc_attr( $form_id ); ?>-msg"><?php echo esc_html( isset( $settings['label_notes'] ) ? $settings['label_notes'] : '' ); ?></label>
                    <input type="text" id="<?php echo esc_attr( $form_id ); ?>-msg" name="notes" placeholder="<?php echo esc_attr( isset( $settings['placeholder_notes'] ) ? $settings['placeholder_notes'] : '' ); ?>">
                </div>
            </div>

            <div class="iv-form-actions">
                <button type="submit" class="iv-btn iv-btn-gold">
                    <span><?php echo esc_html( $cta_text ); ?></span>
                    <?php echo $cta_icon; // phpcs:ignore ?>
                </button>
            </div>

            <?php if ( $hint_text ) : ?>
                <p class="iv-form-hint"><?php echo esc_html( $hint_text ); ?></p>
            <?php endif; ?>

            <div class="iv-form-out" id="<?php echo esc_attr( $out_id ); ?>" aria-live="polite"></div>
        </form>
        <?php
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
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-reserve-h';
        $section_sub      = isset( $settings['section_sub'] ) ? $settings['section_sub'] : '';

        $form_shortcode = isset( $settings['form_shortcode'] ) ? trim( (string) $settings['form_shortcode'] ) : '';
        $has_shortcode  = '' !== $form_shortcode;

        $eyebrow_classes = 'iv-eyebrow';
        if ( $eyebrow_gold ) {
            $eyebrow_classes .= ' iv-eyebrow-gold';
        }

        $is_editor = \Elementor\Plugin::$instance->editor->is_edit_mode();
        ?>
        <section class="iv-section iv-pastel" id="iv-reserve-sec" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
            <div class="iv-container">
                <div class="iv-check-card iv-reveal">
                    <div class="iv-section-head" style="margin-bottom:18px;">
						<span class="<?php echo esc_attr( $eyebrow_classes ); ?>">
							<?php if ( $eyebrow_dot ) : ?>
                                <span class="iv-dot"></span>
                            <?php endif; ?>
							<span><?php echo esc_html( $eyebrow_text ); ?></span>
						</span>
                        <h2 class="iv-section-title" id="<?php echo esc_attr( $section_title_id ); ?>" style="font-size:clamp(22px,3vw,30px);">
                            <?php echo esc_html( $section_title ); ?>
                        </h2>
                        <?php if ( $section_sub ) : ?>
                            <p class="iv-section-sub"><?php echo esc_html( $section_sub ); ?></p>
                        <?php endif; ?>
                    </div>

                    <?php
                    if ( $has_shortcode ) {
                        // اجرای امن Shortcode فرم‌ساز (خروجی نباید esc_html شود).
                        echo do_shortcode( $form_shortcode ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    } else {
                        $this->render_default_form();
                    }
                    ?>
                </div>
            </div>
        </section>
        <?php
    }
}