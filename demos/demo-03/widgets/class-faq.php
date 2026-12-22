<?php
/**
 * Elementor Widget: IV FAQ (سکشن پرسش و پاسخ — کافه رُز)
 *
 * شامل: هدر سکشن (eyebrow طلایی + عنوان)، آکاردئون پرسش‌وپاسخ با Repeater.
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
 * کلاس ویجت پرسش و پاسخ.
 */
class SP_Demo_Coffee_Rose_Faq_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-faq';
    }

    public function get_title() {
        return 'سوالات متداول کافه رُز';
    }

    public function get_icon() {
        return 'eicon-help-o';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'faq', 'پرسش', 'سوالات متداول', 'آکاردئون', 'کافه', 'رز' );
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
                'default' => 'پرسش و پاسخ',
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
                'default'     => 'سؤالات متداول',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-faq-h',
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

        /* ---------- 2) آیتم‌های پرسش‌وپاسخ (Repeater) ---------- */
        $this->start_controls_section(
            'section_faq',
            array(
                'label' => 'آیتم‌های پرسش و پاسخ',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'faq_question',
            array(
                'label'   => 'پرسش',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'faq_answer',
            array(
                'label'   => 'پاسخ',
                'type'    => Controls_Manager::TEXTAREA,
                'rows'    => 4,
                'default' => '',
            )
        );

        $repeater->add_control(
            'faq_icon',
            array(
                'label'   => 'آیکون فلش (Chevron)',
                'type'    => Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-down',
                    'library' => 'fa-solid',
                ),
            )
        );

        $this->add_control(
            'faqs',
            array(
                'label'       => 'پرسش‌ها',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'faq_question' => 'چگونه میز رزرو کنیم؟',
                        'faq_answer'   => 'از فرم رزرو همین صفحه یا تماس تلفنی؛ برای تأیید نهایی میز با شما تماس گرفته می‌شود.',
                        'faq_icon'     => array(
                            'value'   => 'fas fa-chevron-down',
                            'library' => 'fa-solid',
                        ),
                    ),
                    array(
                        'faq_question' => 'آیا امکان برگزاری جشن تولد وجود دارد؟',
                        'faq_answer'   => 'بله؛ برای مناسبت‌ها از بخش رویدادها درخواست هماهنگی ثبت کنید تا جزئیات با شما نهایی شود.',
                        'faq_icon'     => array(
                            'value'   => 'fas fa-chevron-down',
                            'library' => 'fa-solid',
                        ),
                    ),
                    array(
                        'faq_question' => 'آیا منوی کامل قابل مشاهده است؟',
                        'faq_answer'   => 'پیشنهادهای ویژه در همین صفحه آمده است؛ منوی کامل در کافه ارائه می‌شود.',
                        'faq_icon'     => array(
                            'value'   => 'fas fa-chevron-down',
                            'library' => 'fa-solid',
                        ),
                    ),
                    array(
                        'faq_question' => 'آیا امکان سفارش بیرون‌بر وجود دارد؟',
                        'faq_answer'   => 'برای بررسی سفارش بیرون‌بر با شماره‌ی کافه تماس بگیرید؛ پاسخ بر اساس نوع سفارش اعلام می‌شود.',
                        'faq_icon'     => array(
                            'value'   => 'fas fa-chevron-down',
                            'library' => 'fa-solid',
                        ),
                    ),
                    array(
                        'faq_question' => 'ساعات فعالیت مجموعه چیست؟',
                        'faq_answer'   => 'همه‌روزه از ۹ صبح تا ۱۱ شب (ساعات نمونه؛ در مناسبت‌ها ممکن است تغییر کند).',
                        'faq_icon'     => array(
                            'value'   => 'fas fa-chevron-down',
                            'library' => 'fa-solid',
                        ),
                    ),
                ),
                'title_field' => '{{{ faq_question }}}',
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

        /* ---------- 4) استایل آیتم‌های FAQ ---------- */
        $this->start_controls_section(
            'section_style_items',
            array(
                'label' => 'استایل آیتم‌های FAQ',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'item_bg',
            array(
                'label'     => 'پس‌زمینه آیتم',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-item' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_radius',
            array(
                'label'      => 'گردی گوشه آیتم',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_padding',
            array(
                'label'      => 'فاصله داخلی آیتم',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_color',
            array(
                'label'     => 'رنگ متن پرسش',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_size',
            array(
                'label'      => 'اندازه فونت پرسش',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-q' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'question_weight',
            array(
                'label'     => 'وزن فونت پرسش',
                'type'      => Controls_Manager::SELECT,
                'options'   => array(
                    '400' => '400',
                    '500' => '500',
                    '600' => '600',
                    '700' => '700',
                    '800' => '800',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-q' => 'font-weight: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chevron_color',
            array(
                'label'     => 'رنگ آیکون فلش',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-chevron, {{WRAPPER}} .iv-faq-chevron svg, {{WRAPPER}} .iv-faq-chevron i' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'chevron_size',
            array(
                'label'      => 'اندازه آیکون فلش',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 32 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-chevron svg, {{WRAPPER}} .iv-faq-chevron i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_color',
            array(
                'label'     => 'رنگ متن پاسخ',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a-inner, {{WRAPPER}} .iv-faq-a-inner p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_size',
            array(
                'label'      => 'اندازه فونت پاسخ',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 24 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-a-inner, {{WRAPPER}} .iv-faq-a-inner p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'answer_line_height',
            array(
                'label'     => 'ارتفاع خط پاسخ',
                'type'      => Controls_Manager::SLIDER,
                'range'     => array( 'px' => array( 'min' => 1.2, 'max' => 3, 'step' => 0.05 ) ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-a-inner, {{WRAPPER}} .iv-faq-a-inner p' => 'line-height: {{SIZE}} !important;',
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
            'list_gap',
            array(
                'label'      => 'فاصله بین آیتم‌ها',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-list' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'wrap_max_width',
            array(
                'label'      => 'حداکثر عرض کانتینر FAQ',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', '%', 'vw' ),
                'range'      => array(
                    'px' => array( 'min' => 300, 'max' => 1400 ),
                    '%'  => array( 'min' => 30, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-faq-wrap' => 'max-width: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'wrap_margin_auto',
            array(
                'label'     => 'وسط‌چین کردن کانتینر FAQ',
                'type'      => Controls_Manager::SWITCHER,
                'label_on'  => 'بله',
                'label_off' => 'خیر',
                'selectors' => array(
                    '{{WRAPPER}} .iv-faq-wrap' => 'margin-left: auto !important; margin-right: auto !important;',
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
        $eyebrow_gold     = isset( $settings['eyebrow_gold'] ) && 'yes' === $settings['eyebrow_gold'];
        $section_title    = isset( $settings['section_title'] ) ? $settings['section_title'] : '';
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-faq-h';
        $head_center      = isset( $settings['head_center'] ) && 'yes' === $settings['head_center'];

        $faqs = isset( $settings['faqs'] ) && is_array( $settings['faqs'] ) ? $settings['faqs'] : array();

        $head_classes = 'iv-section-head iv-reveal';
        if ( $head_center ) {
            $head_classes .= ' iv-center';
        }

        $eyebrow_classes = 'iv-eyebrow';
        if ( $eyebrow_gold ) {
            $eyebrow_classes .= ' iv-eyebrow-gold';
        }
        ?>
        <section class="iv-section" id="iv-faq" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
            <div class="iv-container">
                <div class="<?php echo esc_attr( $head_classes ); ?>">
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

                <?php if ( ! empty( $faqs ) ) : ?>
                    <div class="iv-faq-wrap">
                        <div class="iv-faq-list">
                            <?php foreach ( $faqs as $faq ) : ?>
                                <?php
                                $question = isset( $faq['faq_question'] ) ? $faq['faq_question'] : '';
                                $answer   = isset( $faq['faq_answer'] ) ? $faq['faq_answer'] : '';
                                $icon     = $this->render_icon(
                                    isset( $faq['faq_icon'] ) ? $faq['faq_icon'] : array(),
                                    array( 'aria-hidden' => 'true' ),
                                    'fas fa-chevron-down'
                                );
                                ?>
                                <div class="iv-faq-item">
                                    <button type="button" class="iv-faq-q" aria-expanded="false">
                                        <span><?php echo esc_html( $question ); ?></span>
                                        <span class="iv-faq-chevron"><?php echo $icon; // phpcs:ignore ?></span>
                                    </button>
                                    <div class="iv-faq-a">
                                        <div class="iv-faq-a-inner">
                                            <p><?php echo esc_html( $answer ); ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}