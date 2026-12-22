<?php
/**
 * Elementor Widget: IV Features (سکشن ویژگی‌ها — کافه رُز)
 *
 * شامل: هدر سکشن (eyebrow + عنوان)، گرید کارت‌های ویژگی با Repeater.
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
 * کلاس ویجت ویژگی‌ها.
 */
class SP_Demo_Coffee_Rose_Features_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-features';
    }

    public function get_title() {
        return ',ویژگی ها کافه رُز';
    }

    public function get_icon() {
        return 'eicon-bullet-list';
    }

    public function get_categories() {
        return array( 'iv-widgets', 'general' );
    }

    public function get_keywords() {
        return array( 'features', 'ویژگی', 'امکانات', 'کافه', 'رز' );
    }

    /**
     * هندل استایل پروژه.
     *
     * @return array
     */
    public function get_style_depends(): array {
        return array( 'iv-landing-style' );
    }

    /**
     * هندل اسکریپت پروژه.
     *
     * @return array
     */
    public function get_script_depends(): array {
        return array( 'iv-landing-script' );
    }

    /* =====================================================================
     *  کنترل‌ها
     * ===================================================================== */

    protected function register_controls() {

        /* ---------- 1) بخش هدر سکشن ---------- */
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
                        'default' => 'ویژگی‌ها',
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
                        'default'     => 'چرا کافه رُز؟',
                        'label_block' => true,
                )
        );

        $this->add_control(
                'section_title_id',
                array(
                        'label'   => 'شناسه عنوان (aria-labelledby)',
                        'type'    => Controls_Manager::TEXT,
                        'default' => 'iv-features-h',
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

        /* ---------- 2) بخش کارت‌های ویژگی (Repeater) ---------- */
        $this->start_controls_section(
                'section_features',
                array(
                        'label' => 'کارت‌های ویژگی',
                        'tab'   => Controls_Manager::TAB_CONTENT,
                )
        );

        $repeater = new Repeater();

        $repeater->add_control(
                'feat_icon',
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
                'feat_title',
                array(
                        'label'   => 'عنوان',
                        'type'    => Controls_Manager::TEXT,
                        'default' => '',
                )
        );

        $repeater->add_control(
                'feat_desc',
                array(
                        'label'   => 'توضیح',
                        'type'    => Controls_Manager::TEXTAREA,
                        'rows'    => 3,
                        'default' => '',
                )
        );

        $repeater->add_control(
                'feat_delay',
                array(
                        'label'       => 'تأخیر انیمیشن (--d)',
                        'type'        => Controls_Manager::TEXT,
                        'default'     => '.05s',
                        'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .05s',
                )
        );

        $this->add_control(
                'features',
                array(
                        'label'       => 'ویژگی‌ها',
                        'type'        => Controls_Manager::REPEATER,
                        'fields'      => $repeater->get_controls(),
                        'default'     => array(
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'fas fa-star',
                                                'library' => 'fa-solid',
                                        ),
                                        'feat_title' => 'مواد اولیه باکیفیت',
                                        'feat_desc'  => 'انتخاب دقیق و روزانه‌ی مواد، طعم تازه را به هر وعده می‌آورد.',
                                        'feat_delay' => '.0s',
                                ),
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'far fa-comment',
                                                'library' => 'fa-regular',
                                        ),
                                        'feat_title' => 'تنوع غذا و نوشیدنی',
                                        'feat_desc'  => 'از صبحانه تا دسر؛ برای هر سلیقه‌ای گزینه‌ای هست.',
                                        'feat_delay' => '.05s',
                                ),
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'fas fa-check',
                                                'library' => 'fa-solid',
                                        ),
                                        'feat_title' => 'محیط زیبا و آرام',
                                        'feat_desc'  => 'فضایی گرم با نور و دکور دلنشین برای حضور طولانی.',
                                        'feat_delay' => '.1s',
                                ),
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'far fa-clock',
                                                'library' => 'fa-regular',
                                        ),
                                        'feat_title' => 'مناسب قرارهای دوستانه و خانوادگی',
                                        'feat_desc'  => 'میزهای متنوع برای گروه‌های کوچک و بزرگ.',
                                        'feat_delay' => '.15s',
                                ),
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'fas fa-phone-alt',
                                                'library' => 'fa-solid',
                                        ),
                                        'feat_title' => 'سرویس‌دهی حرفه‌ای',
                                        'feat_desc'  => 'تیم آموزش‌دیده از لحظه‌ی ورود تا پایان حضور کنار شماست.',
                                        'feat_delay' => '.2s',
                                ),
                                array(
                                        'feat_icon'  => array(
                                                'value'   => 'far fa-envelope',
                                                'library' => 'fa-regular',
                                        ),
                                        'feat_title' => 'توجه به تجربه و رضایت مشتری',
                                        'feat_desc'  => 'بازخورد شما در بهترشدن هر روز ما مؤثر است.',
                                        'feat_delay' => '.25s',
                                ),
                        ),
                        'title_field' => '{{{ feat_title }}}',
                )
        );

        $this->end_controls_section();

        /* ---------- 3) استایل Eyebrow ---------- */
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

        /* ---------- 4) استایل عنوان سکشن ---------- */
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

        /* ---------- 5) استایل کارت‌های ویژگی ---------- */
        $this->start_controls_section(
                'section_style_feat',
                array(
                        'label' => 'استایل کارت‌های ویژگی',
                        'tab'   => Controls_Manager::TAB_STYLE,
                )
        );

        $this->add_control(
                'feat_bg',
                array(
                        'label'     => 'پس‌زمینه کارت',
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_icon_color',
                array(
                        'label'     => 'رنگ آیکون کارت',
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat-icon, {{WRAPPER}} .iv-feat-icon svg, {{WRAPPER}} .iv-feat-icon i' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_icon_bg',
                array(
                        'label'     => 'پس‌زمینه کادر آیکون',
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat-icon' => 'background-color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_icon_size',
                array(
                        'label'      => 'اندازه آیکون کارت',
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array( 'px' => array( 'min' => 12, 'max' => 56 ) ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat-icon svg, {{WRAPPER}} .iv-feat-icon i' => 'font-size: {{SIZE}}{{UNIT}} !important; width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_icon_box_size',
                array(
                        'label'      => 'اندازه کادر آیکون',
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array( 'px' => array( 'min' => 24, 'max' => 96 ) ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat-icon' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_icon_radius',
                array(
                        'label'      => 'گردی گوشه کادر آیکون',
                        'type'       => Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_title_color',
                array(
                        'label'     => 'رنگ عنوان کارت',
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat h3' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_title_size',
                array(
                        'label'      => 'اندازه فونت عنوان کارت',
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array( 'px' => array( 'min' => 12, 'max' => 32 ) ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat h3' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_title_weight',
                array(
                        'label'     => 'وزن فونت عنوان کارت',
                        'type'      => Controls_Manager::SELECT,
                        'options'   => array(
                                '400' => '400',
                                '500' => '500',
                                '600' => '600',
                                '700' => '700',
                                '800' => '800',
                        ),
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat h3' => 'font-weight: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_desc_color',
                array(
                        'label'     => 'رنگ توضیح کارت',
                        'type'      => Controls_Manager::COLOR,
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat p' => 'color: {{VALUE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_desc_size',
                array(
                        'label'      => 'اندازه فونت توضیح کارت',
                        'type'       => Controls_Manager::SLIDER,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'range'      => array( 'px' => array( 'min' => 10, 'max' => 24 ) ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat p' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_desc_line_height',
                array(
                        'label'     => 'ارتفاع خط توضیح کارت',
                        'type'      => Controls_Manager::SLIDER,
                        'range'     => array( 'px' => array( 'min' => 1.2, 'max' => 3, 'step' => 0.05 ) ),
                        'selectors' => array(
                                '{{WRAPPER}} .iv-feat p' => 'line-height: {{SIZE}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_radius',
                array(
                        'label'      => 'گردی گوشه کارت',
                        'type'       => Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', '%' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_control(
                'feat_padding',
                array(
                        'label'      => 'فاصله داخلی کارت',
                        'type'       => Controls_Manager::DIMENSIONS,
                        'size_units' => array( 'px', 'em', 'rem' ),
                        'selectors'  => array(
                                '{{WRAPPER}} .iv-feat' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->end_controls_section();

        /* ---------- 6) چیدمان و واکنش‌گرا ---------- */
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
                                '{{WRAPPER}} .iv-feat-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                        ),
                )
        );

        $this->add_responsive_control(
                'feat_align',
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
                                '{{WRAPPER}} .iv-feat' => 'text-align: {{VALUE}} !important;',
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

        $eyebrow_text  = isset( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $eyebrow_dot   = isset( $settings['eyebrow_dot_enabled'] ) && 'yes' === $settings['eyebrow_dot_enabled'];
        $section_title = isset( $settings['section_title'] ) ? $settings['section_title'] : '';
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-features-h';
        $head_center   = isset( $settings['head_center'] ) && 'yes' === $settings['head_center'];

        $features = isset( $settings['features'] ) && is_array( $settings['features'] ) ? $settings['features'] : array();

        $head_classes = 'iv-section-head iv-reveal';
        if ( $head_center ) {
            $head_classes .= ' iv-center';
        }
        ?>
        <section class="iv-section iv-pastel" id="iv-features" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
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

                <?php if ( ! empty( $features ) ) : ?>
                    <div class="iv-feat-grid">
                        <?php foreach ( $features as $feat ) : ?>
                            <?php
                            $delay      = ! empty( $feat['feat_delay'] ) ? $feat['feat_delay'] : '.05s';
                            $feat_icon  = $this->render_icon(
                                    isset( $feat['feat_icon'] ) ? $feat['feat_icon'] : array(),
                                    array( 'aria-hidden' => 'true' ),
                                    'fas fa-star'
                            );
                            ?>
                            <div class="iv-feat iv-reveal" style="--d:<?php echo esc_attr( $delay ); ?>">
                                <span class="iv-feat-icon"><?php echo $feat_icon; // phpcs:ignore ?></span>
                                <div>
                                    <h3><?php echo esc_html( isset( $feat['feat_title'] ) ? $feat['feat_title'] : '' ); ?></h3>
                                    <p><?php echo esc_html( isset( $feat['feat_desc'] ) ? $feat['feat_desc'] : '' ); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    }
}