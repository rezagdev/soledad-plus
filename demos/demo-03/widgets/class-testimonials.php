<?php
/**
 * Elementor Widget: IV Testimonials (سکشن نظرات مشتریان — کافه رُز)
 *
 * شامل: هدر سکشن (eyebrow + عنوان)، گرید کارت‌های نظر با Repeater.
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
 * کلاس ویجت نظرات مشتریان.
 */
class SP_Demo_Coffee_Rose_Testimonials_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-testimonials';
    }

    public function get_title() {
        return 'نظرات مشتریان کافه رُز';
    }

    public function get_icon() {
        return 'eicon-testimonial';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'testimonials', 'نظرات', 'تجربه مشتری', 'کافه', 'رز' );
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
                'default' => 'تجربه مشتریان',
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
            'section_title',
            array(
                'label'       => 'عنوان سکشن (H2)',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'مهمانان ما چه می‌گویند؟',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-testi-h',
            )
        );

        $this->add_control(
            'head_center',
            array(
                'label'        => 'وسط‌چین کردن هدر سکشن',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ---------- 2) کارت‌های نظر (Repeater) ---------- */
        $this->start_controls_section(
            'section_testis',
            array(
                'label' => 'کارت‌های نظر',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'card_avatar_icon',
            array(
                'label'   => 'آیکون آواتار',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'far fa-comment',
                    'library' => 'fa-regular',
                ),
            )
        );

        $repeater->add_control(
            'card_name',
            array(
                'label'   => 'نام مهمان',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'card_tag',
            array(
                'label'   => 'برچسب (Tag)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'نظر نمونه',
            )
        );

        $repeater->add_control(
            'card_tag_enabled',
            array(
                'label'        => 'نمایش برچسب',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $repeater->add_control(
            'card_quote',
            array(
                'label'   => 'متن نظر (Blockquote)',
                'type'    => Controls_Manager::TEXTAREA,
                'rows'    => 3,
                'default' => '',
            )
        );

        $repeater->add_control(
            'card_caption',
            array(
                'label'   => 'امضا (Figcaption)',
                'type'    => Controls_Manager::TEXT,
                'default' => '— نظر نمونه؛ این دیدگاه از مشتری واقعی نیست.',
            )
        );

        $repeater->add_control(
            'card_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '.08s',
                'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .08s',
            )
        );

        $this->add_control(
            'testis',
            array(
                'label'       => 'نظرات',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'card_avatar_icon' => array(
                            'value'   => 'far fa-comment',
                            'library' => 'fa-regular',
                        ),
                        'card_name'        => 'مهمان ۱',
                        'card_tag'         => 'نظر نمونه',
                        'card_tag_enabled' => 'yes',
                        'card_quote'       => '«کیفیت غذاها عالی بود؛ پاستا دقیقاً همان چیزی بود که انتظار داشتم.»',
                        'card_caption'     => '— نظر نمونه؛ این دیدگاه از مشتری واقعی نیست.',
                        'card_delay'       => '.0s',
                    ),
                    array(
                        'card_avatar_icon' => array(
                            'value'   => 'far fa-comment',
                            'library' => 'fa-regular',
                        ),
                        'card_name'        => 'مهمان ۲',
                        'card_tag'         => 'نظر نمونه',
                        'card_tag_enabled' => 'yes',
                        'card_quote'       => '«محیط کافه گرم و دنج بود؛ برای قرارهای دوستانه انتخاب خوبی است.»',
                        'card_caption'     => '— نظر نمونه؛ این دیدگاه از مشتری واقعی نیست.',
                        'card_delay'       => '.08s',
                    ),
                    array(
                        'card_avatar_icon' => array(
                            'value'   => 'far fa-comment',
                            'library' => 'fa-regular',
                        ),
                        'card_name'        => 'مهمان ۳',
                        'card_tag'         => 'نظر نمونه',
                        'card_tag_enabled' => 'yes',
                        'card_quote'       => '«برخورد کارکنان محترمانه بود و سفارش‌ها به‌موقع سر میز رسید.»',
                        'card_caption'     => '— نظر نمونه؛ این دیدگاه از مشتری واقعی نیست.',
                        'card_delay'       => '.16s',
                    ),
                ),
                'title_field' => '{{{ card_name }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 3) استایل هدر سکشن ---------- */
        $this->start_controls_section(
            'section_style_head',
            array(
                'label' => 'استایل هدر سکشن',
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

        /* ---------- 4) استایل کارت نظر ---------- */
        $this->start_controls_section(
            'section_style_card',
            array(
                'label' => 'استایل کارت نظر',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg',
            array(
                'label'     => 'پس‌زمینه کارت',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-testi-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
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
                    '{{WRAPPER}} .iv-testi-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_color',
            array(
                'label'     => 'رنگ آیکون آواتار',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar, {{WRAPPER}} .iv-testi-avatar svg, {{WRAPPER}} .iv-testi-avatar i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_bg',
            array(
                'label'     => 'پس‌زمینه کادر آواتار',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'avatar_size',
            array(
                'label'      => 'اندازه کادر آواتار',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-avatar' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'name_color',
            array(
                'label'     => 'رنگ نام مهمان',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-head b' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'name_size',
            array(
                'label'      => 'اندازه فونت نام مهمان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 26 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-head b' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_color',
            array(
                'label'     => 'رنگ برچسب (Tag)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'tag_bg',
            array(
                'label'     => 'پس‌زمینه برچسب (Tag)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-tag' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'quote_color',
            array(
                'label'     => 'رنگ متن نظر (Blockquote)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'quote_size',
            array(
                'label'      => 'اندازه فونت متن نظر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'quote_line_height',
            array(
                'label'     => 'ارتفاع خط متن نظر',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1.2, 'max' => 3, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card blockquote' => 'line-height: {{SIZE}} !important;',
                ),
            )
        );

        $this->add_control(
            'caption_color',
            array(
                'label'     => 'رنگ امضا (Figcaption)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'caption_size',
            array(
                'label'      => 'اندازه فونت امضا',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 20 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-card figcaption' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 5) چیدمان و واکنش‌گرا ---------- */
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
                'label'      => 'فاصله بین کارت‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-testi-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'grid_columns',
            array(
                'label'     => 'تعداد ستون‌ها',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '1' => '۱ ستون',
                    '2' => '۲ ستون',
                    '3' => '۳ ستون',
                    '4' => '۴ ستون',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr)) !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_align',
            array(
                'label'   => 'تراز محتوای کارت',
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
                'selectors' => array(
                    '{{WRAPPER}} .iv-testi-card' => 'text-align: {{VALUE}} !important;',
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

    /* =====================================================================
     *  رندر
     * ===================================================================== */

    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text     = isset( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $eyebrow_dot      = isset( $settings['eyebrow_dot_enabled'] ) && 'yes' === $settings['eyebrow_dot_enabled'];
        $section_title    = isset( $settings['section_title'] ) ? $settings['section_title'] : '';
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-testi-h';
        $head_center      = isset( $settings['head_center'] ) && 'yes' === $settings['head_center'];

        $testis = isset( $settings['testis'] ) && is_array( $settings['testis'] ) ? $settings['testis'] : array();

        $head_classes = 'iv-section-head iv-reveal';
        if ( $head_center ) {
            $head_classes .= ' iv-center';
        }
        ?>
        <section class="iv-section iv-pastel" id="iv-testimonials" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
            <div class="iv-container">
                <div class="<?php echo esc_attr( $head_classes ); ?>">
					<span class="iv-eyebrow">
						<?php if ( $eyebrow_dot ) : ?>
                            <span class="iv-dot"></span>
                        <?php endif; ?>
						<span><?php echo esc_html( $eyebrow_text ); ?></span>
					</span>
                    <h2 class="iv-section-title" id="<?php echo esc_attr( $section_title_id ); ?>">
                        <?php echo esc_html( $section_title ); ?>
                    </h2>
                </div>

                <?php if ( ! empty( $testis ) ) : ?>
                    <div class="iv-testi-grid">
                        <?php foreach ( $testis as $testi ) : ?>
                            <?php
                            $delay       = ! empty( $testi['card_delay'] ) ? $testi['card_delay'] : '.08s';
                            $name        = isset( $testi['card_name'] ) ? $testi['card_name'] : '';
                            $tag         = isset( $testi['card_tag'] ) ? $testi['card_tag'] : '';
                            $tag_enabled = isset( $testi['card_tag_enabled'] ) && 'yes' === $testi['card_tag_enabled'];
                            $quote       = isset( $testi['card_quote'] ) ? $testi['card_quote'] : '';
                            $caption     = isset( $testi['card_caption'] ) ? $testi['card_caption'] : '';

                            $avatar_icon = $this->render_icon(
                                isset( $testi['card_avatar_icon'] ) ? $testi['card_avatar_icon'] : array(),
                                array( 'aria-hidden' => 'true' ),
                                'far fa-comment'
                            );
                            ?>
                            <figure class="iv-testi-card iv-reveal" style="--d:<?php echo esc_attr( $delay ); ?>">
                                <div class="iv-testi-head">
                                    <span class="iv-testi-avatar"><?php echo $avatar_icon; // phpcs:ignore ?></span>
                                    <b>
                                        <?php echo esc_html( $name ); ?>
                                        <?php if ( $tag_enabled && $tag ) : ?>
                                            <span class="iv-testi-tag"><?php echo esc_html( $tag ); ?></span>
                                        <?php endif; ?>
                                    </b>
                                </div>
                                <blockquote><?php echo esc_html( $quote ); ?></blockquote>
                                <?php if ( $caption ) : ?>
                                    <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                                <?php endif; ?>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}