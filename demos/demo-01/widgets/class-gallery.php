<?php
/**
 * Elementor Widget: IV Gallery Section + Lightbox
 *
 * @package IV_Landing
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Gallery_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'dental_plus_gallery';
    }

    public function get_title() {
        return __( 'گالری دنتال پلاس ', 'soledad-plus' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array( 'sp_dental_plus' );
    }

    public function get_keywords() {
        return array( 'gallery', 'lightbox', 'گالری', 'iv', 'landing' );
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
                'default'     => 'گالری',
                'label_block' => true,
            )
        );

        $this->add_control(
            'title',
            array(
                'label'       => __( 'عنوان اصلی', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'نگاهی به محیط دنتال پلاس',
                'label_block' => true,
            )
        );

        $this->add_control(
            'subtitle',
            array(
                'label'       => __( 'زیرعنوان', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'برای مشاهده‌ی هر تصویر در اندازه‌ی بزرگ، روی آن کلیک کنید.',
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 2) محتوا: آیتم‌های گالری (Repeater)
         * ========================================================= */
        $this->start_controls_section(
            'section_items',
            array(
                'label' => __( 'آیتم‌های گالری', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'item_image',
            array(
                'label'   => __( 'تصویر', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array( 'url' => '' ),
            )
        );

        $repeater->add_control(
            'item_alt',
            array(
                'label'       => __( 'متن جایگزین تصویر (Alt)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_caption',
            array(
                'label'       => __( 'عنوان روی تصویر (Caption)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'item_full_image',
            array(
                'label'       => __( 'تصویر بزرگ (برای لایت‌باکس)', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::MEDIA,
                'default'     => array( 'url' => '' ),
                'description' => __( 'در صورت خالی بودن، همان تصویر اصلی استفاده می‌شود.', 'soledad-plus' ),
            )
        );

        $repeater->add_control(
            'item_full_alt',
            array(
                'label'       => __( 'Alt تصویر بزرگ', 'soledad-plus' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
                'description' => __( 'در صورت خالی بودن، از Alt تصویر اصلی استفاده می‌شود.', 'soledad-plus' ),
            )
        );

        $this->add_control(
            'items',
            array(
                'label'   => __( 'آیتم‌های گالری', 'soledad-plus' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => array(
                    array(
                        'item_image'   => array( 'url' => 'images/gal-reception.webp' ),
                        'item_alt'     => 'فضای پذیرش کلینیک دنتال پلاس',
                        'item_caption' => 'فضای پذیرش',
                        'item_full_image' => array( 'url' => 'images/gal-reception.webp' ),
                        'item_full_alt'   => 'فضای پذیرش کلینیک',
                    ),
                    array(
                        'item_image'   => array( 'url' => 'images/gal-room.webp' ),
                        'item_alt'     => 'اتاق درمان مدرن کلینیک',
                        'item_caption' => 'اتاق‌های درمان',
                        'item_full_image' => array( 'url' => 'images/gal-room.webp' ),
                        'item_full_alt'   => 'اتاق درمان',
                    ),
                    array(
                        'item_image'   => array( 'url' => 'images/gal-equipment.webp' ),
                        'item_alt'     => 'تجهیزات مدرن دندانپزشکی',
                        'item_caption' => 'تجهیزات دندانپزشکی',
                        'item_full_image' => array( 'url' => 'images/gal-equipment.webp' ),
                        'item_full_alt'   => 'تجهیزات دندانپزشکی',
                    ),
                    array(
                        'item_image'   => array( 'url' => 'images/gal-waiting.webp' ),
                        'item_alt'     => 'فضای انتظار آرام کلینیک',
                        'item_caption' => 'فضای انتظار',
                        'item_full_image' => array( 'url' => 'images/gal-waiting.webp' ),
                        'item_full_alt'   => 'فضای انتظار',
                    ),
                    array(
                        'item_image'   => array( 'url' => 'images/gal-smile.webp' ),
                        'item_alt'     => 'خدمات زیبایی دندان در دنتال پلاس',
                        'item_caption' => 'خدمات زیبایی دندان',
                        'item_full_image' => array( 'url' => 'images/gal-smile.webp' ),
                        'item_full_alt'   => 'خدمات زیبایی دندان',
                    ),
                    array(
                        'item_image'   => array( 'url' => 'images/gal-clinic.webp' ),
                        'item_alt'     => 'فضای داخلی کلینیک دنتال پلاس',
                        'item_caption' => 'فضای کلینیک',
                        'item_full_image' => array( 'url' => 'images/gal-clinic.webp' ),
                        'item_full_alt'   => 'فضای کلینیک',
                    ),
                ),
                'title_field' => '{{{ item_caption }}}',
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
                'default'     => 'تصاویر گالری نمونه‌اند و از محیط واقعی کلینیک فرضی دنتال پلاس نیستند.',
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
         * 8) استایل: گرید گالری
         * ========================================================= */
        $this->start_controls_section(
            'style_grid',
            array(
                'label' => __( 'گرید گالری', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => __( 'فاصله بین تصاویر', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 80 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 9) استایل: آیتم‌های گالری
         * ========================================================= */
        $this->start_controls_section(
            'style_items',
            array(
                'label' => __( 'آیتم‌های گالری', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'item_radius',
            array(
                'label'      => __( 'Border Radius آیتم', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important; overflow: hidden !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'item_height',
            array(
                'label'      => __( 'ارتفاع تصویر', 'soledad-plus' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh' ),
                'range'      => array(
                    'px' => array( 'min' => 100, 'max' => 600 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item img' => 'height: {{SIZE}}{{UNIT}} !important; object-fit: cover !important; width: 100% !important;',
                ),
            )
        );

        $this->add_control(
            'cap_color',
            array(
                'label'     => __( 'رنگ متن Caption', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cap_bg',
            array(
                'label'     => __( 'پس‌زمینه Caption', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'background-color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-gal-note' => 'color: {{VALUE}} !important;',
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
                    '{{WRAPPER}} .iv-gal-note' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* =========================================================
         * 11) استایل: لایت‌باکس
         * ========================================================= */
        $this->start_controls_section(
            'style_lightbox',
            array(
                'label' => __( 'لایت‌باکس', 'soledad-plus' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'lightbox_backdrop_color',
            array(
                'label'     => __( 'رنگ پس‌زمینه لایت‌باکس', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox' => 'background-color: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-lightbox-back' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_close_color',
            array(
                'label'     => __( 'رنگ دکمه بستن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_close_bg',
            array(
                'label'     => __( 'پس‌زمینه دکمه بستن', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lightbox_cap_color',
            array(
                'label'     => __( 'رنگ متن Caption در لایت‌باکس', 'soledad-plus' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // شناسه یونیک برای جلوگیری از تداخل چند نمونه
        $widget_id  = $this->get_id();
        $lightbox_id = 'iv-lightbox-' . $widget_id;
        ?>
        <section class="iv-section iv-pastel" id="iv-gallery" aria-labelledby="iv-gallery-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <span class="iv-eyebrow">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html( $settings['eyebrow_text'] ); ?></span>
                    </span>
                    <h2 class="iv-section-title" id="iv-gallery-h"><?php echo esc_html( $settings['title'] ); ?></h2>
                    <p class="iv-section-sub"><?php echo esc_html( $settings['subtitle'] ); ?></p>
                </div>
                <div class="iv-gal-grid">
                    <?php
                    if ( ! empty( $settings['items'] ) && is_array( $settings['items'] ) ) {
                        foreach ( $settings['items'] as $index => $item ) {

                            $img_url  = ! empty( $item['item_image']['url'] ) ? $item['item_image']['url'] : '';
                            $img_alt  = ! empty( $item['item_alt'] ) ? $item['item_alt'] : '';
                            $caption  = ! empty( $item['item_caption'] ) ? $item['item_caption'] : '';

                            // تصویر بزرگ برای لایت‌باکس
                            $full_url = ! empty( $item['item_full_image']['url'] ) ? $item['item_full_image']['url'] : $img_url;
                            $full_alt = ! empty( $item['item_full_alt'] ) ? $item['item_full_alt'] : $caption;

                            $delay_value = $index * 0.05;
                            $delay_attr  = $index > 0 ? ' style="--d:' . esc_attr( number_format( $delay_value, 2 ) ) . 's"' : '';
                            ?>
                            <button type="button"
                                    class="iv-gal-item iv-reveal"
                                    data-full="<?php echo esc_url( $full_url ); ?>"
                                    data-alt="<?php echo esc_attr( $full_alt ); ?>"
                                <?php echo $delay_attr; ?>>
                                <?php if ( ! empty( $img_url ) ) : ?>
                                    <img src="<?php echo esc_url( $img_url ); ?>"
                                         alt="<?php echo esc_attr( $img_alt ); ?>"
                                         loading="lazy"
                                         decoding="async"
                                         width="1200"
                                         height="900"/>
                                <?php endif; ?>
                                <?php if ( ! empty( $caption ) ) : ?>
                                    <span class="iv-gal-cap"><?php echo esc_html( $caption ); ?></span>
                                <?php endif; ?>
                            </button>
                            <?php
                        }
                    }
                    ?>
                </div>
                <?php if ( ! empty( $settings['note_text'] ) ) : ?>
                    <p class="iv-gal-note"><?php echo esc_html( $settings['note_text'] ); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <!-- لایت‌باکس گالری -->
        <div class="iv-lightbox" id="<?php echo esc_attr( $lightbox_id ); ?>" hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'نمایش بزرگ تصویر گالری', 'soledad-plus' ); ?>">
            <div class="iv-lightbox-back" aria-hidden="true"></div>
            <figure class="iv-lightbox-fig">
                <button type="button" class="iv-lightbox-x" aria-label="<?php esc_attr_e( 'بستن', 'soledad-plus' ); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/>
                        <line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/>
                    </svg>
                </button>
                <img src="" alt="">
                <figcaption class="iv-lightbox-cap"><span></span></figcaption>
            </figure>
        </div>
        <?php
    }
}