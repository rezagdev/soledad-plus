<?php
/**
 * Elementor Widget: soledad-plus Trust Section
 *
 * @package soledad-plus
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Trust_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental-plus-trust';
    }

    public function get_title() {
        return __( 'اعتماد سازی دنتال پلاس ', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-lock-user';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'trust', 'اعتماد', 'اعتمادسازی', 'iv', 'landing' );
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
                'label' => __( 'تصویر', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'image_source',
            array(
                'label'   => __( 'منبع تصویر', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => array(
                    'default' => __( 'تصویر پیش‌فرض طرح', 'soledad-plus' ),
                    'custom'  => __( 'تصویر سفارشی', 'soledad-plus' ),
                ),
            )
        );

        $this->add_control(
            'image_custom',
            array(
                'label'     => __( 'انتخاب تصویر', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::MEDIA,
                'default'   => array( 'url' => '' ),
                'condition' => array( 'image_source' => 'custom' ),
            )
        );

        $this->add_control(
            'image_alt',
            array(
                'label'       => __( 'متن جایگزین (Alt)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'محیط درمانی مدرن کلینیک دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'image_width',
            array(
                'label'      => __( 'عرض تصویر', 'soledad-plus' ),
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
                'label'      => __( 'Border Radius تصویر', 'soledad-plus' ),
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
                'label' => __( 'نشان روی تصویر', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'badge_text',
            array(
                'label'       => __( 'متن نشان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'اصول بهداشتی و همراهی کامل',
                'label_block' => true,
            )
        );

        $this->add_control(
            'badge_icon',
            array(
                'label'            => __( 'آیکون نشان', 'soledad-plus' ),
                'type'             => \Elementor\Controls_Manager::ICONS,
                'fa4compatibility' => 'badge_icon_fa4',
                'default'          => array(
                    'value'   => 'fas fa-check',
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
                'label' => __( 'متن سکشن', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => __( 'متن برچسب کوچک (Eyebrow)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'اعتمادسازی',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'سلامت و آرامش شما، اولویت ماست',
                'label_block' => true,
            )
        );

        $this->add_control(
            'paragraph',
            array(
                'label'       => __( 'پاراگراف', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'در دنتال پلاس، هر برنامه درمانی باید بر اساس معاینه، شرایط فردی و نظر دندانپزشک تنظیم شود. ما به ارائه اطلاعات روشن، رعایت اصول بهداشتی و همراهی با مراجعان در تمام مراحل درمان اهمیت می‌دهیم.',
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
                'label' => __( 'نقاط کلیدی', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'point_icon',
            array(
                'label'            => __( 'آیکون', 'soledad-plus' ),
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
                'label'       => __( 'عنوان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'point_desc',
            array(
                'label'       => __( 'توضیح', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => '',
                'label_block' => true,
            )
        );

        $this->add_control(
            'points',
            array(
                'label'   => __( 'نقاط کلیدی', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'point_icon'  => array( 'value' => 'fas fa-check', 'library' => 'fa-solid' ),
                        'point_title' => 'برنامه درمانی شخصی',
                        'point_desc'  => 'تنظیم طرح درمان بر پایه‌ی معاینه و شرایط فردی.',
                    ),
                    array(
                        'point_icon'  => array( 'value' => 'fas fa-exclamation-triangle', 'library' => 'fa-solid' ),
                        'point_title' => 'بدون ادعای تضمین',
                        'point_desc'  => 'هیچ نتیجه‌ی درمانی تضمین نمی‌شود؛ فقط اطلاعات شفاف.',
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
                'label' => __( 'چیدمان', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => __( 'فاصله بین دو ستون', 'soledad-plus' ),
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
                'label'      => __( 'پدینگ سکشن', 'soledad-plus' ),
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
                'label'     => __( 'رنگ پس‌زمینه سکشن', 'soledad-plus' ),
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
         * 7) استایل: عنوان
         * ========================================================= */
        $this->start_controls_section(
            'style_title',
            array(
                'label' => __( 'عنوان اصلی', 'soledad-plus' ),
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
                    'em' => array( 'min' => 0.8, 'max' => 2.5, 'step' => 0.05 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'line-height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 8) استایل: پاراگراف
         * ========================================================= */
        $this->start_controls_section(
            'style_paragraph',
            array(
                'label' => __( 'پاراگراف', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'para_font_size',
            array(
                'label'      => __( 'اندازه فونت', 'soledad-plus' ),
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
                'label'     => __( 'رنگ متن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-text > p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'para_line_height',
            array(
                'label'      => __( 'ارتفاع خط', 'soledad-plus' ),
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

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: نقاط کلیدی
         * ========================================================= */
        $this->start_controls_section(
            'style_points',
            array(
                'label' => __( 'نقاط کلیدی', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'point_icon_color',
            array(
                'label'     => __( 'رنگ آیکون', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-point > svg' => 'color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-trust-point > i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'point_icon_size',
            array(
                'label'      => __( 'اندازه آیکون', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 10, 'max' => 60 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-trust-point > svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-trust-point > i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'point_title_color',
            array(
                'label'     => __( 'رنگ عنوان نقطه', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-point b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'point_title_font_size',
            array(
                'label'      => __( 'اندازه فونت عنوان نقطه', 'soledad-plus' ),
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
                'label'     => __( 'رنگ توضیح نقطه', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-point span' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'point_desc_font_size',
            array(
                'label'      => __( 'اندازه فونت توضیح نقطه', 'soledad-plus' ),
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
                'label'      => __( 'فاصله بین نقاط', 'soledad-plus' ),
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
                'label' => __( 'نشان روی تصویر', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'badge_bg',
            array(
                'label'     => __( 'پس‌زمینه نشان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-badge' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'badge_color',
            array(
                'label'     => __( 'رنگ متن نشان', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-trust-badge' => 'color: {{VALUE}} !important;',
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
            $image_url = 'images/trust.webp';
        }
        $image_alt = ! empty( $settings['image_alt'] ) ? $settings['image_alt'] : '';
        ?>
        <section class="iv-section iv-pastel" id="iv-trust" aria-labelledby="iv-trust-h">
            <div class="iv-container">
                <div class="iv-trust-grid">
                    <div class="iv-trust-media iv-reveal">
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>" loading="lazy" decoding="async" width="880" height="1100"/>
                        <span class="iv-trust-badge">
                            <?php
                            if ( ! empty( $settings['badge_icon'] ) && is_array( $settings['badge_icon'] ) ) {
                                \Elementor\Icons_Manager::render_icon(
                                    $settings['badge_icon'],
                                    array( 'aria-hidden' => 'true' )
                                );
                            } else {
                                ?>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                                    <path d="M4.5 12.5l5 5 10-11" stroke-linecap="round" stroke-linejoin="round"/>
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
                            <h2 class="iv-section-title" id="iv-trust-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                        </div>
                        <p class="iv-reveal"><?php echo esc_html( $settings['paragraph'] ); ?></p>
                        <div class="iv-trust-points">
                            <?php
                            if ( ! empty( $settings['points'] ) && is_array( $settings['points'] ) ) {
                                foreach ( $settings['points'] as $index => $point ) {
                                    $delay_value = 0.08 + ( $index * 0.06 );
                                    $delay_attr  = ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"';
                                    ?>
                                    <div class="iv-trust-point iv-reveal"<?php echo $delay_attr; ?>>
                                        <?php
                                        if ( ! empty( $point['point_icon'] ) && is_array( $point['point_icon'] ) ) {
                                            \Elementor\Icons_Manager::render_icon(
                                                $point['point_icon'],
                                                array( 'aria-hidden' => 'true' )
                                            );
                                        } else {
                                            ?>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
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