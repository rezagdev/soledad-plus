<?php
/**
 * Elementor Widget: IV Articles (مجله سلامت)
 *
 * @package IV_Landing
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Ariana_Articles_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'ariana-articles';
    }

    public function get_title() {
        return 'مجله  آریانا';
    }

    public function get_icon() {
        return 'eicon-post-list';
    }

    public function get_categories() {
        return array( 'sp_ariana' );
    }

    public function get_keywords() {
        return array( 'articles', 'مجله', 'مقالات', 'blog', 'iv' );
    }

    /**
     * Register style.
     */
    public function get_style_depends(): array
    {
        return array("sp-demo-02-style" );

    }

    /**
     * Register script.
     */
    public function get_script_depends(): array{
        return array( 'sp-demo-02-script' );
    }

    protected function register_controls() {

        /* ============================================================
         * 1) هدر سکشن
         * ============================================================ */
        $this->start_controls_section(
            'section_head',
            array(
                'label' => 'هدر سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'eyebrow_text',
            array(
                'label'       => 'متن برچسب (Eyebrow)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مجله سلامت',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_text',
            array(
                'label'       => 'عنوان سکشن',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مجله سلامت و زیبایی آریانا',
                'label_block' => true,
            )
        );

        $this->add_control(
            'heading_tag',
            array(
                'label'   => 'تگ عنوان',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'h2',
                'options' => array(
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'div' => 'DIV',
                ),
            )
        );

        $this->add_control(
            'sub_text',
            array(
                'label'       => 'متن زیرعنوان',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'نکته‌های کاربردی برای مراقبت روزانه از پوست و مو.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->add_control(
            'show_eyebrow_dot',
            array(
                'label'        => 'نمایش نقطه تزئینی برچسب',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 2) آیتم‌های مقاله (Repeater)
         * ============================================================ */
        $this->start_controls_section(
            'section_articles',
            array(
                'label' => 'مقالات',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'art_image',
            array(
                'label'   => 'تصویر مقاله',
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        $repeater->add_control(
            'art_image_alt',
            array(
                'label'       => 'متن جایگزین تصویر (alt)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'art_kicker',
            array(
                'label'       => 'برچسب روی تصویر (Kicker)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مراقبت پوست',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'art_title',
            array(
                'label'       => 'عنوان مقاله',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'اصول مراقبت روزانه از پوست و انتخاب روتین مناسب',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'art_desc',
            array(
                'label'       => 'توضیح مقاله',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'معرفی گام‌های ساده‌ی روتین پوستی و نکته‌هایی برای انتخاب محصولات متناسب با نوع پوست.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'art_link',
            array(
                'label'       => 'لینک دکمه',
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
            'art_link_text',
            array(
                'label'       => 'متن دکمه',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => 'مطالعه مقاله',
                'label_block' => true,
            )
        );

        $repeater->add_control(
            'art_icon',
            array(
                'label'   => 'آیکون دکمه',
                'type'    => \Elementor\Controls_Manager::ICONS,
                'default' => array(
                    'value'   => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ),
            )
        );

        $repeater->add_control(
            'art_delay',
            array(
                'label'       => 'تأخیر انیمیشن (--d)',
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '0s',
                'description' => 'مقدار متغیر CSS --d برای انیمیشن ورود (مثلاً 0.06s)',
            )
        );

        $this->add_control(
            'articles_items',
            array(
                'label'       => 'مقالات',
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => array(
                    array(
                        'art_kicker'    => 'مراقبت پوست',
                        'art_title'     => 'اصول مراقبت روزانه از پوست و انتخاب روتین مناسب',
                        'art_desc'      => 'معرفی گام‌های ساده‌ی روتین پوستی و نکته‌هایی برای انتخاب محصولات متناسب با نوع پوست.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0s',
                    ),
                    array(
                        'art_kicker'    => 'سلامت پوست',
                        'art_title'     => 'عوامل مؤثر بر سلامت و شادابی پوست',
                        'art_desc'      => 'از تغذیه و خواب تا محیط و استرس؛ مروری بر عواملی که بر ظاهر پوست اثر می‌گذارند.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0.06s',
                    ),
                    array(
                        'art_kicker'    => 'پیشگیری',
                        'art_title'     => 'روش‌های پیشگیری از آسیب‌های پوستی ناشی از نور خورشید',
                        'art_desc'      => 'چرا ضدآفتاب مهم است و چگونه از پوست در برابر آسیب‌های نور محافظت کنیم.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0.12s',
                    ),
                    array(
                        'art_kicker'    => 'مراقبت مو',
                        'art_title'     => 'راهنمای مراقبت از مو و پوست سر',
                        'art_desc'      => 'عادت‌های ساده برای حفظ سلامت مو و پیشگیری از آسیب‌های رایج.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0.18s',
                    ),
                    array(
                        'art_kicker'    => 'راهنمای مراجعه',
                        'art_title'     => 'نکات مهم پیش از انجام خدمات زیبایی',
                        'art_desc'      => 'آنچه پیش از جلسه‌ی خدمت باید بدانید؛ از مشاوره تا مراقبت‌های اولیه.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0.24s',
                    ),
                    array(
                        'art_kicker'    => 'جوان‌سازی',
                        'art_title'     => 'تفاوت روش‌های مراقبت و جوان‌سازی پوست',
                        'art_desc'      => 'مروری بر خانواده‌ی روش‌های مراقبتی و جوان‌سازی و تفاوت‌های کلی آن‌ها.',
                        'art_link'      => array( 'url' => '#iv-booking' ),
                        'art_link_text' => 'مطالعه مقاله',
                        'art_delay'     => '0.3s',
                    ),
                ),
                'title_field' => '{{{ art_title }}}',
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 3) یادداشت پایین
         * ============================================================ */
        $this->start_controls_section(
            'section_note',
            array(
                'label' => 'یادداشت پایین',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_control(
            'show_note',
            array(
                'label'        => 'نمایش یادداشت',
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => 'نمایش',
                'label_off'    => 'مخفی',
                'return_value' => 'yes',
                'default'      => 'yes',
            )
        );

        $this->add_control(
            'note_text',
            array(
                'label'       => 'متن یادداشت',
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => 'مقالات این بخش محتوای نمونه برای نمایش ساختار صفحه‌اند و جایگزین توصیه پزشک نیستند.',
                'rows'        => 3,
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 4) چیدمان سکشن
         * ============================================================ */
        $this->start_controls_section(
            'section_layout',
            array(
                'label' => 'چیدمان سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        $this->add_responsive_control(
            'head_align',
            array(
                'label'     => 'تراز هدر سکشن',
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => array(
                    'right'  => array(
                        'title' => 'راست‌چین',
                        'icon'  => 'eicon-text-align-right',
                    ),
                    'center' => array(
                        'title' => 'وسط‌چین',
                        'icon'  => 'eicon-text-align-center',
                    ),
                    'left'   => array(
                        'title' => 'چپ‌چین',
                        'icon'  => 'eicon-text-align-left',
                    ),
                ),
                'default'   => 'center',
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-head' => 'text-align: {{VALUE}};',
                ),
            )
        );

        $this->add_responsive_control(
            'grid_columns',
            array(
                'label'   => 'تعداد ستون‌ها',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => array(
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-grid' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));',
                ),
            )
        );

        $this->add_responsive_control(
            'grid_gap',
            array(
                'label'      => 'فاصله بین کارت‌ها',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em', 'rem' ),
                'range'      => array(
                    'px' => array( 'min' => 0, 'max' => 100 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-grid' => 'gap: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 5) استایل: پس‌زمینه و فاصله سکشن
         * ============================================================ */
        $this->start_controls_section(
            'style_section',
            array(
                'label' => 'پس‌زمینه و فاصله سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            array(
                'name'     => 'section_bg',
                'types'    => array( 'classic', 'gradient' ),
                'selector' => '{{WRAPPER}}.iv-section',
            )
        );

        $this->add_responsive_control(
            'section_padding',
            array(
                'label'      => 'فاصله داخلی سکشن',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'section_margin',
            array(
                'label'      => 'فاصله خارجی سکشن',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}}.iv-section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 6) استایل: برچسب (Eyebrow)
         * ============================================================ */
        $this->start_controls_section(
            'style_eyebrow',
            array(
                'label' => 'برچسب (Eyebrow)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'eyebrow_color',
            array(
                'label'     => 'رنگ متن برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_dot_color',
            array(
                'label'     => 'رنگ نقطه تزئینی',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow .iv-dot' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'eyebrow_border_color',
            array(
                'label'     => 'رنگ حاشیه برچسب',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_font_size',
            array(
                'label'      => 'اندازه فونت برچسب',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'rem', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 48 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'eyebrow_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-eyebrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 7) استایل: عنوان و زیرعنوان
         * ============================================================ */
        $this->start_controls_section(
            'style_heading',
            array(
                'label' => 'عنوان و زیرعنوان سکشن',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'heading_color',
            array(
                'label'     => 'رنگ عنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-title' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'heading_typography',
                'selector' => '{{WRAPPER}} .iv-section-title',
            )
        );

        $this->add_responsive_control(
            'heading_margin',
            array(
                'label'      => 'فاصله خارجی عنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'sub_color',
            array(
                'label'     => 'رنگ زیرعنوان',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-section-sub' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'sub_typography',
                'selector' => '{{WRAPPER}} .iv-section-sub',
            )
        );

        $this->add_responsive_control(
            'sub_margin',
            array(
                'label'      => 'فاصله خارجی زیرعنوان',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-section-sub' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 8) استایل: کارت مقاله
         * ============================================================ */
        $this->start_controls_section(
            'style_card',
            array(
                'label' => 'کارت مقاله',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-card' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .iv-art-card',
            )
        );

        $this->add_responsive_control(
            'card_radius',
            array(
                'label'      => 'گردی گوشه کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'card_padding',
            array(
                'label'      => 'فاصله داخلی کارت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .iv-art-card',
            )
        );

        $this->add_control(
            'card_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-card:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_hover_border_color',
            array(
                'label'     => 'رنگ حاشیه Hover کارت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-card:hover' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 9) استایل: تصویر و برچسب روی تصویر (Kicker)
         * ============================================================ */
        $this->start_controls_section(
            'style_card_media',
            array(
                'label' => 'تصویر و برچسب روی تصویر',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_responsive_control(
            'media_height',
            array(
                'label'      => 'ارتفاع تصویر',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'vh', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 100, 'max' => 600 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-media' => 'height: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'media_fit',
            array(
                'label'   => 'نحوه نمایش تصویر',
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => array(
                    ''        => 'پیش‌فرض طرح',
                    'cover'   => 'Cover',
                    'contain' => 'Contain',
                    'fill'    => 'Fill',
                ),
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-media img' => 'object-fit: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'media_radius',
            array(
                'label'      => 'گردی گوشه تصویر',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-media' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'media_box_shadow',
                'selector' => '{{WRAPPER}} .iv-art-media',
            )
        );

        $this->add_control(
            'kicker_color',
            array(
                'label'     => 'رنگ متن برچسب روی تصویر',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-kicker' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'kicker_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه برچسب روی تصویر',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-kicker' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'kicker_border_color',
            array(
                'label'     => 'رنگ حاشیه برچسب روی تصویر',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-kicker' => 'border-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'kicker_typography',
                'selector' => '{{WRAPPER}} .iv-art-kicker',
            )
        );

        $this->add_responsive_control(
            'kicker_padding',
            array(
                'label'      => 'فاصله داخلی برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-kicker' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'kicker_radius',
            array(
                'label'      => 'گردی گوشه برچسب',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-kicker' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 10) استایل: عنوان و توضیح مقاله
         * ============================================================ */
        $this->start_controls_section(
            'style_card_text',
            array(
                'label' => 'متن کارت (عنوان و توضیح)',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_title_color',
            array(
                'label'     => 'رنگ عنوان مقاله',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-body h3' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'card_title_typography',
                'selector' => '{{WRAPPER}} .iv-art-body h3',
            )
        );

        $this->add_responsive_control(
            'card_title_margin',
            array(
                'label'      => 'فاصله خارجی عنوان مقاله',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-body h3' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'card_desc_color',
            array(
                'label'     => 'رنگ توضیح مقاله',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-body p' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'card_desc_typography',
                'selector' => '{{WRAPPER}} .iv-art-body p',
            )
        );

        $this->add_responsive_control(
            'card_desc_margin',
            array(
                'label'      => 'فاصله خارجی توضیح مقاله',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-body p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 11) استایل: دکمه «مطالعه مقاله»
         * ============================================================ */
        $this->start_controls_section(
            'style_more_link',
            array(
                'label' => 'دکمه مطالعه مقاله',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'more_link_color',
            array(
                'label'     => 'رنگ متن دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-more' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-more' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'more_link_typography',
                'selector' => '{{WRAPPER}} .iv-art-more',
            )
        );

        $this->add_responsive_control(
            'more_link_padding',
            array(
                'label'      => 'فاصله داخلی دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-more' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'more_link_radius',
            array(
                'label'      => 'گردی گوشه دکمه',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-more' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_color',
            array(
                'label'     => 'رنگ متن Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-more:hover' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_hover_bg_color',
            array(
                'label'     => 'رنگ پس‌زمینه Hover دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-more:hover' => 'background-color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_control(
            'more_link_icon_color',
            array(
                'label'     => 'رنگ آیکون دکمه',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-more svg' => 'stroke: {{VALUE}} !important;',
                    '{{WRAPPER}} .iv-art-more i'   => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_responsive_control(
            'more_link_icon_size',
            array(
                'label'      => 'اندازه آیکون دکمه',
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px', 'em' ),
                'range'      => array(
                    'px' => array( 'min' => 8, 'max' => 64 ),
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-more svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
                    '{{WRAPPER}} .iv-art-more i'   => 'font-size: {{SIZE}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();

        /* ============================================================
         * 12) استایل: یادداشت
         * ============================================================ */
        $this->start_controls_section(
            'style_note',
            array(
                'label' => 'یادداشت',
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'note_color',
            array(
                'label'     => 'رنگ متن یادداشت',
                'type'      => \Elementor\Controls_Manager::COLOR,
                'selectors' => array(
                    '{{WRAPPER}} .iv-art-note' => 'color: {{VALUE}} !important;',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'note_typography',
                'selector' => '{{WRAPPER}} .iv-art-note',
            )
        );

        $this->add_responsive_control(
            'note_margin',
            array(
                'label'      => 'فاصله خارجی یادداشت',
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', 'rem' ),
                'selectors'  => array(
                    '{{WRAPPER}} .iv-art-note' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ),
            )
        );

        $this->end_controls_section();
    }

    /**
     * رندر خروجی
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        $eyebrow_text = ! empty( $settings['eyebrow_text'] ) ? $settings['eyebrow_text'] : '';
        $heading_text = ! empty( $settings['heading_text'] ) ? $settings['heading_text'] : '';
        $heading_tag  = ! empty( $settings['heading_tag'] ) ? $settings['heading_tag'] : 'h2';
        $sub_text     = ! empty( $settings['sub_text'] ) ? $settings['sub_text'] : '';
        $show_dot     = ( 'yes' === $settings['show_eyebrow_dot'] );
        $items        = ! empty( $settings['articles_items'] ) ? $settings['articles_items'] : array();
        $show_note    = ( 'yes' === $settings['show_note'] );
        $note_text    = ! empty( $settings['note_text'] ) ? $settings['note_text'] : '';

        $allowed_tags = array( 'h1', 'h2', 'h3', 'h4', 'div' );
        $heading_tag  = in_array( $heading_tag, $allowed_tags, true ) ? $heading_tag : 'h2';
        ?>
        <section class="iv-section iv-pastel" id="iv-articles" aria-labelledby="iv-articles-h">
            <div class="iv-container">
                <div class="iv-section-head iv-center iv-reveal">
                    <?php if ( '' !== $eyebrow_text ) : ?>
                        <span class="iv-eyebrow">
                            <?php if ( $show_dot ) : ?>
                                <span class="iv-dot"></span>
                            <?php endif; ?>
                            <span><?php echo esc_html( $eyebrow_text ); ?></span>
                        </span>
                    <?php endif; ?>

                    <?php if ( '' !== $heading_text ) : ?>
                    <<?php echo $heading_tag; ?> class="iv-section-title" id="iv-articles-h">
                    <?php echo esc_html( $heading_text ); ?>
                </<?php echo $heading_tag; ?>>
                <?php endif; ?>

                <?php if ( '' !== $sub_text ) : ?>
                    <p class="iv-section-sub"><?php echo esc_html( $sub_text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="iv-art-grid">
                <?php foreach ( $items as $item ) :
                    $img_url   = ! empty( $item['art_image']['url'] ) ? $item['art_image']['url'] : '';
                    $img_alt   = ! empty( $item['art_image_alt'] ) ? $item['art_image_alt'] : '';
                    $kicker    = ! empty( $item['art_kicker'] ) ? $item['art_kicker'] : '';
                    $title     = ! empty( $item['art_title'] ) ? $item['art_title'] : '';
                    $desc      = ! empty( $item['art_desc'] ) ? $item['art_desc'] : '';
                    $link_txt  = ! empty( $item['art_link_text'] ) ? $item['art_link_text'] : 'مطالعه مقاله';
                    $delay     = ! empty( $item['art_delay'] ) ? $item['art_delay'] : '';

                    $link_url      = ! empty( $item['art_link']['url'] ) ? $item['art_link']['url'] : '#iv-booking';
                    $link_target   = ! empty( $item['art_link']['is_external'] ) ? ' target="_blank"' : '';
                    $link_nofollow = ! empty( $item['art_link']['nofollow'] ) ? ' rel="nofollow"' : '';

                    $style_attr = '';
                    if ( '' !== $delay && '0s' !== $delay ) {
                        $style_attr = ' style="--d:' . esc_attr( $delay ) . '"';
                    }
                    ?>
                    <article class="iv-art-card iv-reveal"<?php echo $style_attr; ?>>
                        <?php if ( '' !== $img_url ) : ?>
                            <div class="iv-art-media">
                                <img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy" decoding="async" width="1200" height="780"/>
                                <?php if ( '' !== $kicker ) : ?>
                                    <span class="iv-art-kicker"><?php echo esc_html( $kicker ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <div class="iv-art-body">
                            <?php if ( '' !== $title ) : ?>
                                <h3><?php echo esc_html( $title ); ?></h3>
                            <?php endif; ?>
                            <?php if ( '' !== $desc ) : ?>
                                <p><?php echo esc_html( $desc ); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $link_url ); ?>" class="iv-art-more"<?php echo $link_target . $link_nofollow; ?>>
                                <span><?php echo esc_html( $link_txt ); ?></span>
                                <?php
                                if ( ! empty( $item['art_icon']['value'] ) ) {
                                    \Elementor\Icons_Manager::render_icon(
                                        $item['art_icon'],
                                        array(
                                            'aria-hidden' => 'true',
                                            'class'       => 'iv-flip',
                                        )
                                    );
                                } else {
                                    // پیش‌فرض: همان SVG اصلی HTML
                                    ?>
                                    <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    <?php
                                }
                                ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ( $show_note && '' !== $note_text ) : ?>
                <p class="iv-art-note"><?php echo esc_html( $note_text ); ?></p>
            <?php endif; ?>
            </div>
        </section>
        <?php
    }
}