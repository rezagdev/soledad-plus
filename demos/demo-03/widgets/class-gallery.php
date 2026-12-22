<?php
/**
 * Elementor Widget: IV Gallery (سکشن گالری + لایت‌باکس — کافه رُز)
 *
 * شامل: هدر سکشن، گرید گالری با Repeater، توضیح پایینی و لایت‌باکس اختصاصی.
 *
 * @package IV_Elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * کلاس ویجت گالری.
 */
class SP_Demo_Coffee_Rose_Gallery_Widget extends Widget_Base {

    public function get_name() {
        return 'coffee-rose-gallery';
    }

    public function get_title() {
        return 'گالری کافه رُز';
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return array( 'sp_coffee_rose' );
    }

    public function get_keywords() {
        return array( 'gallery', 'گالری', 'lightbox', 'لایت‌باکس', 'کافه', 'رز' );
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
                'default' => 'گالری',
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
                'default'     => 'نگاهی به کافه رُز',
                'label_block' => true,
            )
        );

        $this->add_control(
            'section_title_id',
            array(
                'label'   => 'شناسه عنوان (aria-labelledby)',
                'type'    => Controls_Manager::TEXT,
                'default' => 'iv-gallery-h',
            )
        );

        $this->add_control(
            'section_sub',
            array(
                'label'       => 'زیرعنوان سکشن',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'برای مشاهده‌ی هر تصویر در اندازه‌ی بزرگ، روی آن کلیک کنید.',
                'label_block' => true,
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

        /* ---------- 2) آیتم‌های گالری (Repeater) ---------- */
        $this->start_controls_section(
            'section_gallery',
            array(
                'label' => 'آیتم‌های گالری',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'item_thumb',
            array(
                'label'   => 'تصویر بندانگشتی',
                'type'    => Controls_Manager::MEDIA,
                'default' => array( 'url' => '' ),
            )
        );

        $repeater->add_control(
            'item_full',
            array(
                'label'       => 'تصویر بزرگ (Lightbox)',
                'type'        => Controls_Manager::MEDIA,
                'default'     => array( 'url' => '' ),
                'description' => 'اگر خالی بماند، همان تصویر بندانگشتی (در سایز کامل) استفاده می‌شود.',
            )
        );

        $repeater->add_control(
            'item_alt',
            array(
                'label'   => 'متن جایگزین تصویر (alt)',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'item_full_alt',
            array(
                'label'       => 'متن جایگزین تصویر بزرگ (data-alt)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '',
                'description' => 'اگر خالی بماند، از همان alt تصویر بندانگشتی استفاده می‌شود.',
            )
        );

        $repeater->add_control(
            'item_caption',
            array(
                'label'   => 'برچسب روی تصویر',
                'type'    => Controls_Manager::TEXT,
                'default' => '',
            )
        );

        $repeater->add_control(
            'item_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => Controls_Manager::TEXT,
                'default'     => '.05s',
                'description' => 'مقدار متغیر CSS --d برای تأخیر انیمیشن reveal. مثال: .05s',
            )
        );

        $this->add_control(
            'gallery_items',
            array(
                'label'       => 'آیتم‌ها',
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-food.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-food.webp' ),
                        'item_alt'     => 'غذای ویژه کافه رُز',
                        'item_full_alt'=> 'غذاهای ویژه',
                        'item_caption' => 'غذاها',
                        'item_delay'   => '.0s',
                    ),
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-dessert.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-dessert.webp' ),
                        'item_alt'     => 'دسر و چیزکیک کافه رُز',
                        'item_full_alt'=> 'دسرها',
                        'item_caption' => 'دسرها',
                        'item_delay'   => '.05s',
                    ),
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-coffee.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-coffee.webp' ),
                        'item_alt'     => 'لاته و قهوه تازه کافه رُز',
                        'item_full_alt'=> 'قهوه تازه',
                        'item_caption' => 'قهوه',
                        'item_delay'   => '.1s',
                    ),
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-interior.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-interior.webp' ),
                        'item_alt'     => 'فضای داخلی کافه رُز',
                        'item_full_alt'=> 'فضای داخلی',
                        'item_caption' => 'فضای داخلی',
                        'item_delay'   => '.15s',
                    ),
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-table.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-table.webp' ),
                        'item_alt'     => 'میزهای چیده‌شده‌ی کافه رُز',
                        'item_full_alt'=> 'میزهای رستوران',
                        'item_caption' => 'میزها',
                        'item_delay'   => '.2s',
                    ),
                    array(
                        'item_thumb'   => array( 'url' => 'images/gal-decor.webp' ),
                        'item_full'    => array( 'url' => 'images/gal-decor.webp' ),
                        'item_alt'     => 'جزئیات دکوراسیون کافه رُز',
                        'item_full_alt'=> 'جزئیات دکوراسیون',
                        'item_caption' => 'دکوراسیون',
                        'item_delay'   => '.25s',
                    ),
                ),
                'title_field' => '{{{ item_caption }}}',
            )
        );

        $this->end_controls_section();

        /* ---------- 3) یادداشت پایین گالری ---------- */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => 'یادداشت پایین گالری',
                'tab'   => Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'note_enabled',
            array(
                'label'        => 'نمایش یادداشت',
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => 'بله',
                'label_off'    => 'خیر',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'note_text',
            array(
                'label'       => 'متن یادداشت',
                'type'        => Controls_Manager::TEXTAREA,
                'rows'        => 2,
                'default'     => 'تصاویر گالری نمونه‌اند و از محیط واقعی کافه‌ی فرضی رُز نیستند.',
                'label_block' => true,
                'condition'   => array( 'note_enabled' => 'yes' ),
            )
        );

        $this->end_controls_section();

        /* ---------- 4) استایل هدر سکشن ---------- */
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

        $this->add_control(
            'sub_size',
            array(
                'label'      => 'اندازه فونت زیرعنوان',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 12, 'max' => 28 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'font-size: {{SIZE}}{{UNIT}} !important;',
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

        /* ---------- 5) استایل آیتم‌های گالری ---------- */
        $this->start_controls_section(
            'section_style_items',
            array(
                'label' => 'استایل آیتم‌های گالری',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => 'فاصله بین تصاویر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_radius',
            array(
                'label'      => 'گردی گوشه تصاویر',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-gal-item img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'item_ratio',
            array(
                'label'      => 'نسبت ابعاد تصویر',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array( 'px' => array( 'min' => 0.5, 'max' => 2, 'step' => 0.05 ) ),
                'description' => 'مقدار aspect-ratio برای تصاویر (مثلاً 1.33 برای 4:3).',
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-item img' => 'aspect-ratio: {{SIZE}} !important; object-fit: cover !important;',
                ),
            )
        );

        $this->add_control(
            'item_hover_bg',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب (Hover)',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-item:hover .iv-gal-cap' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cap_color',
            array(
                'label'     => 'رنگ متن برچسب',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cap_bg',
            array(
                'label'     => 'پس‌زمینه برچسب',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'cap_size',
            array(
                'label'      => 'اندازه فونت برچسب',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-cap' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 6) استایل یادداشت ---------- */
        $this->start_controls_section(
            'section_style_note',
            array(
                'label' => 'استایل یادداشت پایین',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'note_color',
            array(
                'label'     => 'رنگ متن یادداشت',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'note_size',
            array(
                'label'      => 'اندازه فونت یادداشت',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 10, 'max' => 22 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-note' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'note_margin_top',
            array(
                'label'      => 'فاصله بالای یادداشت',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-gal-note' => 'margin-top: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 7) استایل لایت‌باکس ---------- */
        $this->start_controls_section(
            'section_style_lightbox',
            array(
                'label' => 'استایل لایت‌باکس',
                'tab'   => Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'lb_backdrop_bg',
            array(
                'label'     => 'رنگ پرده پس‌زمینه',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-back' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lb_cap_color',
            array(
                'label'     => 'رنگ متن شرح تصویر',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-cap' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lb_close_color',
            array(
                'label'     => 'رنگ دکمه بستن',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lb_close_bg',
            array(
                'label'     => 'پس‌زمینه دکمه بستن',
                'type'      => Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-lightbox-x' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'lb_img_radius',
            array(
                'label'      => 'گردی گوشه تصویر بزرگ',
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-lightbox-fig img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'lb_img_max_width',
            array(
                'label'      => 'حداکثر عرض تصویر بزرگ',
                'type'       => Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vw', '%' ),
                'range'      => array(
                    'px' => array( 'min' => 300, 'max' => 2000 ),
                    'vw' => array( 'min' => 30, 'max' => 100 ),
                    '%'  => array( 'min' => 30, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-lightbox-fig img' => 'max-width: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ---------- 8) چیدمان و واکنش‌گرا ---------- */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان و تراز',
                'tab'   => Controls_Manager::TAB_STYLE,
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
                    '5' => '۵ ستون',
                    '6' => '۶ ستون',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-gal-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr)) !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'item_align',
            array(
                'label'   => 'تراز محتوای هدر',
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
                    '{{WRAPPER}} .iv-section-head' => 'text-align: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /* =====================================================================
     *  ابزار کمکی
     * ===================================================================== */

    /**
     * رندر تصویر بندانگشتی (Thumbnail).
     *
     * @param array  $item    آیتم Repeater.
     * @param string $alt     alt.
     * @return string
     */
    protected function render_thumb_image( $item, $alt ) {
        if ( ! empty( $item['item_thumb']['url'] ) ) {
            $id = ! empty( $item['item_thumb']['id'] ) ? absint( $item['item_thumb']['id'] ) : 0;

            if ( $id ) {
                $img = wp_get_attachment_image(
                    $id,
                    'large',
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

            return '<img src="' . esc_url( $item['item_thumb']['url'] ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy" decoding="async" />';
        }

        return '';
    }

    /**
     * تعیین URL تصویر بزرگ.
     *
     * @param array $item آیتم Repeater.
     * @return string
     */
    protected function get_full_url( $item ) {
        if ( ! empty( $item['item_full']['url'] ) ) {
            return $item['item_full']['url'];
        }
        if ( ! empty( $item['item_thumb']['url'] ) ) {
            return $item['item_thumb']['url'];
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
        $section_title_id = isset( $settings['section_title_id'] ) ? $settings['section_title_id'] : 'iv-gallery-h';
        $section_sub      = isset( $settings['section_sub'] ) ? $settings['section_sub'] : '';
        $head_center      = isset( $settings['head_center'] ) && 'yes' === $settings['head_center'];

        $note_enabled = isset( $settings['note_enabled'] ) && 'yes' === $settings['note_enabled'];
        $note_text    = isset( $settings['note_text'] ) ? $settings['note_text'] : '';

        $items = isset( $settings['gallery_items'] ) && is_array( $settings['gallery_items'] ) ? $settings['gallery_items'] : array();

        $head_classes = 'iv-section-head iv-reveal';
        if ( $head_center ) {
            $head_classes .= ' iv-center';
        }

        $lightbox_id = 'iv-lightbox';
        ?>
        <section class="iv-section iv-pastel" id="iv-gallery" aria-labelledby="<?php echo esc_attr( $section_title_id ); ?>">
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
                    <?php if ( $section_sub ) : ?>
                        <p class="iv-section-sub"><?php echo esc_html( $section_sub ); ?></p>
                    <?php endif; ?>
                </div>

                <?php if ( ! empty( $items ) ) : ?>
                    <div class="iv-gal-grid">
                        <?php foreach ( $items as $item ) : ?>
                            <?php
                            $delay = ! empty( $item['item_delay'] ) ? $item['item_delay'] : '.05s';
                            $alt_thumb = ! empty( $item['item_alt'] ) ? $item['item_alt'] : '';
                            $alt_full  = ! empty( $item['item_full_alt'] ) ? $item['item_full_alt'] : $alt_thumb;
                            $full_url  = $this->get_full_url( $item );
                            $caption   = ! empty( $item['item_caption'] ) ? $item['item_caption'] : '';

                            $thumb_html = $this->render_thumb_image( $item, $alt_thumb );
                            ?>
                            <button
                                type="button"
                                class="iv-gal-item iv-reveal"
                                style="--d:<?php echo esc_attr( $delay ); ?>"
                                data-full="<?php echo esc_url( $full_url ); ?>"
                                data-alt="<?php echo esc_attr( $alt_full ); ?>"
                            >
                                <?php echo $thumb_html; // phpcs:ignore ?>
                                <?php if ( $caption ) : ?>
                                    <span class="iv-gal-cap"><?php echo esc_html( $caption ); ?></span>
                                <?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $note_enabled && $note_text ) : ?>
                    <p class="iv-gal-note"><?php echo esc_html( $note_text ); ?></p>
                <?php endif; ?>
            </div>

            <!-- لایت‌باکس گالری -->
            <div class="iv-lightbox" id="<?php echo esc_attr( $lightbox_id ); ?>" hidden role="dialog" aria-modal="true" aria-label="نمایش بزرگ تصویر گالری">
                <div class="iv-lightbox-back" aria-hidden="true"></div>
                <figure class="iv-lightbox-fig">
                    <button type="button" class="iv-lightbox-x" aria-label="بستن">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/>
                            <line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/>
                        </svg>
                    </button>
                    <img src="" alt="">
                    <figcaption class="iv-lightbox-cap"><span></span></figcaption>
                </figure>
            </div>
        </section>
        <?php
    }
}