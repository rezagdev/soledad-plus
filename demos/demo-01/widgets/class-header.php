
<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SP_Demo_Dental_Plus_Header_Widget extends \Elementor\Widget_Base {

    public function get_name(): string {
        return 'dental_plus_header';
    }

    public function get_title(): string {
        return 'هدر دنتال پلاس';
    }

    public function get_icon(): string {
        return 'eicon-header';
    }

    public function get_categories(): array {
        return [ 'sp_dental_plus' ];
    }

    public function get_keywords(): array {
        return [ 'header', 'menu', 'navigation', 'دنتال پلاس', 'هدر' ];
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


    protected function register_controls(): void {

        $this->start_controls_section(
                'section_content',
                [
                        'label' => 'تنظیمات هدر',
                        'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
        );

        $menus   = wp_get_nav_menus();
        $options = [ '' => 'انتخاب فهرست وردپرس' ];

        foreach ( $menus as $menu ) {
            $options[ (string) $menu->term_id ] = $menu->name;
        }

        $this->add_control(
                'menu_id',
                [
                        'label'   => 'فهرست ناوبری',
                        'type'    => \Elementor\Controls_Manager::SELECT,
                        'options' => $options,
                        'default' => '',
                ]
        );

        if ( empty( $menus ) ) {
            $this->add_control(
                    'menu_notice',
                    [
                            'type'            => \Elementor\Controls_Manager::RAW_HTML,
                            'raw'             => '<p>هنوز فهرستی در وردپرس ساخته نشده است. ابتدا از بخش نمایش ← فهرست‌ها یک فهرست ایجاد کنید.</p>',
                            'content_classes' => 'elementor-panel-alert elementor-panel-alert-warning',
                    ]
            );
        }

        $this->add_control(
                'brand_name',
                [
                        'label'   => 'نام برند',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'دنتال پلاس',
                ]
        );

        $this->add_control(
                'brand_subtitle',
                [
                        'label'   => 'عنوان انگلیسی برند',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'DENTAL PLUS',
                ]
        );

        $this->add_control(
                'logo_source',
                [
                        'label'   => 'منبع لوگو',
                        'type'    => \Elementor\Controls_Manager::SELECT,
                        'default' => 'default',
                        'options' => [
                                'default' => 'لوگوی اصلی طرح',
                                'image'   => 'تصویر سفارشی',
                                'svg'     => 'کد SVG سفارشی',
                        ],
                ]
        );

        $this->add_control(
                'logo_image',
                [
                        'label'     => 'تصویر لوگو',
                        'type'      => \Elementor\Controls_Manager::MEDIA,
                        'default'   => [],
                        'condition' => [ 'logo_source' => 'image' ],
                ]
        );

        $this->add_control(
                'logo_svg',
                [
                        'label'       => 'کد SVG لوگو',
                        'type'        => \Elementor\Controls_Manager::CODE,
                        'language'    => 'html',
                        'rows'        => 12,
                        'condition'   => [ 'logo_source' => 'svg' ],
                        'description' => 'فقط عناصر و ویژگی‌های مجاز SVG پذیرفته می‌شوند.',
                ]
        );

        $this->add_control(
                'booking_text',
                [
                        'label'   => 'متن دکمه رزرو',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'رزرو نوبت',
                ]
        );

        $this->add_control(
                'booking_url',
                [
                        'label'       => 'لینک دکمه رزرو',
                        'type'        => \Elementor\Controls_Manager::URL,
                        'placeholder' => '#iv-contact',
                        'default'     => [ 'url' => '#iv-contact' ],
                ]
        );

        $this->add_control(
                'theme_toggle',
                [
                        'label'        => 'نمایش دکمه تغییر تم',
                        'type'         => \Elementor\Controls_Manager::SWITCHER,
                        'label_on'     => 'نمایش',
                        'label_off'    => 'مخفی',
                        'return_value' => 'yes',
                        'default'      => 'yes',
                ]
        );

        $this->add_control(
                'phone',
                [
                        'label'   => 'شماره تماس',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => '+985130000000',
                ]
        );

        $this->add_control(
                'whatsapp',
                [
                        'label'   => 'شماره واتساپ',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => '985130000000',
                ]
        );

        $this->add_control(
                'email',
                [
                        'label'   => 'ایمیل',
                        'type'    => \Elementor\Controls_Manager::TEXT,
                        'default' => 'info@example.ir',
                ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
                'section_style',
                [
                        'label' => 'استایل هدر',
                        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
                ]
        );

        $this->add_control(
                'brand_color',
                [
                        'label'     => 'رنگ نام برند',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-brand-name' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'nav_color',
                [
                        'label'     => 'رنگ لینک‌های منو',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-nav-link' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_control(
                'nav_hover_color',
                [
                        'label'     => 'رنگ Hover منو',
                        'type'      => \Elementor\Controls_Manager::COLOR,
                        'selectors' => [
                                '{{WRAPPER}} .iv-nav-link:hover' => 'color: {{VALUE}};',
                        ],
                ]
        );

        $this->add_responsive_control(
                'logo_width',
                [
                        'label'      => 'عرض لوگو',
                        'type'       => \Elementor\Controls_Manager::SLIDER,
                        'size_units' => [ 'px', '%' ],
                        'range'      => [
                                'px' => [ 'min' => 24, 'max' => 300 ],
                                '%'  => [ 'min' => 5, 'max' => 100 ],
                        ],
                        'selectors'  => [
                                '{{WRAPPER}} .iv-brand-mark' => 'width: {{SIZE}}{{UNIT}};',
                        ],
                ]
        );

        $this->end_controls_section();
    }

    /**
     * SVG مجاز برای لوگوی اصلی.
     */
    private function get_default_logo(): string {
        return '<svg class="iv-brand-mark" viewBox="0 0 64 64" aria-hidden="true" focusable="false">
			<rect x="1" y="1" width="62" height="62" rx="15" fill="var(--iv-mark-bg)" stroke="var(--iv-mark-fg)" stroke-opacity=".55" stroke-width="1.5"/>
			<path d="M22 44c-3.5-1.8-5.5-5-5.5-9.5 0-3 .8-5.6 2.2-8.2 1-1.9 1.6-4 1.7-6.3l4.6 2.6c1.6.9 3.5.9 5.1 0l4.6-2.6c.1 2.3.7 4.4 1.7 6.3 1.4 2.6 2.2 5.2 2.2 8.2 0 4.5-2 7.7-5.5 9.5-2.5 1.3-4.4 3.2-5.5 5.6-1.1-2.4-3-4.3-5.6-5.6z" fill="none" stroke="var(--iv-mark-fg)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" opacity=".9"/>
			<circle cx="32" cy="16" r="2.2" fill="var(--iv-mark-fg)"/>
		</svg>';
    }

    /**
     * پاک‌سازی SVG سفارشی با allowlist.
     */
    private function sanitize_custom_svg( string $svg ): string {
        $allowed = [
                'svg' => [
                        'xmlns'               => true,
                        'viewBox'             => true,
                        'width'               => true,
                        'height'              => true,
                        'class'               => true,
                        'fill'                => true,
                        'stroke'              => true,
                        'stroke-width'        => true,
                        'stroke-linecap'      => true,
                        'stroke-linejoin'     => true,
                        'role'                => true,
                        'aria-hidden'         => true,
                        'focusable'           => true,
                        'preserveAspectRatio' => true,
                ],
                'g' => [
                        'fill' => true, 'stroke' => true, 'stroke-width' => true,
                        'transform' => true, 'opacity' => true, 'class' => true,
                ],
                'path' => [
                        'd' => true, 'fill' => true, 'stroke' => true,
                        'stroke-width' => true, 'stroke-linecap' => true,
                        'stroke-linejoin' => true, 'opacity' => true,
                        'transform' => true, 'class' => true,
                ],
                'rect' => [
                        'x' => true, 'y' => true, 'width' => true, 'height' => true,
                        'rx' => true, 'ry' => true, 'fill' => true, 'stroke' => true,
                        'stroke-width' => true, 'opacity' => true,
                ],
                'circle' => [
                        'cx' => true, 'cy' => true, 'r' => true,
                        'fill' => true, 'stroke' => true, 'stroke-width' => true,
                ],
                'line' => [
                        'x1' => true, 'x2' => true, 'y1' => true, 'y2' => true,
                        'stroke' => true, 'stroke-width' => true,
                ],
                'polyline' => [
                        'points' => true, 'fill' => true, 'stroke' => true,
                        'stroke-width' => true, 'stroke-linecap' => true,
                        'stroke-linejoin' => true,
                ],
                'polygon' => [
                        'points' => true, 'fill' => true, 'stroke' => true,
                        'stroke-width' => true,
                ],
        ];

        $svg = trim( $svg );

        if ( ! preg_match( '/^<svg\b/i', $svg ) ) {
            return '';
        }

        return wp_kses( $svg, $allowed );
    }

    private function render_logo( array $settings, bool $mobile = false ): void {
        $source = $settings['logo_source'] ?? 'default';

        if ( 'image' === $source && ! empty( $settings['logo_image']['url'] ) ) {
            echo '<img class="iv-brand-mark" src="' . esc_url( $settings['logo_image']['url'] ) . '" alt="' . esc_attr( $settings['brand_name'] ?? 'دنتال پلاس' ) . '">';
            return;
        }

        if ( 'svg' === $source && ! empty( $settings['logo_svg'] ) ) {
            $svg = $this->sanitize_custom_svg( $settings['logo_svg'] );

            if ( $svg ) {
                echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                return;
            }
        }

        echo $this->get_default_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    /**
     * رندر فهرست انتخاب‌شده با کلاس‌های سازگار با HTML اصلی.
     */
    private function render_menu( int $menu_id, string $mode ): void {
        if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<span class="iv-menu-notice">برای نمایش منو، یک فهرست وردپرس انتخاب کنید.</span>';
            }
            return;
        }

        $walker = new class( $mode ) extends \Walker_Nav_Menu {
            private string $mode;

            public function __construct( string $mode ) {
                $this->mode = $mode;
            }

            public function start_lvl( &$output, $depth = 0, $args = null ): void {
                $output .= '<ul class="sub-menu">';
            }

            public function end_lvl( &$output, $depth = 0, $args = null ): void {
                $output .= '</ul>';
            }

            public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ): void {
                $classes = 'desktop' === $this->mode ? 'iv-nav-link' : '';
                $title   = apply_filters( 'the_title', $item->title, $item->ID );
                $attrs   = [
                        'href'   => ! empty( $item->url ) ? $item->url : '',
                        'target' => ! empty( $item->target ) ? $item->target : '',
                        'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
                        'class'  => $classes,
                ];

                $attributes = '';
                foreach ( $attrs as $name => $value ) {
                    if ( '' !== $value ) {
                        $attributes .= ' ' . $name . '="' . ( 'href' === $name ? esc_url( $value ) : esc_attr( $value ) ) . '"';
                    }
                }

                if ( 'mobile' === $this->mode ) {
                    $output .= '<a' . $attributes . '><span>' . esc_html( $title ) . '</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg></a>';
                } else {
                    $output .= '<a' . $attributes . '>' . esc_html( $title ) . '</a>';
                }
            }

            public function end_el( &$output, $item, $depth = 0, $args = null ): void {}
        };

        wp_nav_menu(
                [
                        'menu'        => $menu_id,
                        'container'   => false,
                        'echo'        => true,
                        'fallback_cb' => false,
                        'depth'       => 0,
                        'items_wrap'  => '%3$s',
                        'walker'      => $walker,
                ]
        );
    }

    protected function render(): void {
        $settings = $this->get_settings_for_display();
        $menu_id  = absint( $settings['menu_id'] ?? 0 );
        $name     = $settings['brand_name'] ?? 'دنتال پلاس';
        $subtitle = $settings['brand_subtitle'] ?? 'DENTAL PLUS';
        $booking  = $settings['booking_url'] ?? [];
        $booking_url = ! empty( $booking['url'] ) ? $booking['url'] : '#iv-contact';

        $target = ! empty( $booking['is_external'] ) ? ' target="_blank"' : '';
        $nofollow = ! empty( $booking['nofollow'] ) ? ' rel="nofollow"' : '';

        ?>
        <header class="iv-site-header" id="iv-site-header">
            <div class="iv-container iv-header-inner">

                <a href="#iv-hero" class="iv-brand" aria-label="<?php echo esc_attr( $name . ' — خانه' ); ?>">
                    <?php $this->render_logo( $settings ); ?>
                    <span class="iv-brand-text">
						<span class="iv-brand-name"><?php echo esc_html( $name ); ?></span>
						<span class="iv-brand-sub"><?php echo esc_html( $subtitle ); ?></span>
					</span>
                </a>

                <nav class="iv-desktop-nav" aria-label="ناوبری اصلی">
                    <?php $this->render_menu( $menu_id, 'desktop' ); ?>
                </nav>

                <div class="iv-header-actions">
                    <?php if ( 'yes' === ( $settings['theme_toggle'] ?? 'yes' ) ) : ?>
                        <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="تغییر حالت روشن/تاریک">
                            <svg class="iv-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M4.9 4.9l1.7 1.7M17.4 17.4l1.7 1.7M4.9 19.1l-1.7 1.7M17.4 6.6l1.7-1.7" stroke-linecap="round"/></svg>
                            <svg class="iv-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 1 1 9.5 3.5a7 7 0 0 0 11 11z" stroke-linejoin="round"/></svg>
                        </button>
                    <?php endif; ?>

                    <a href="<?php echo esc_url( $booking_url ); ?>" class="iv-cta-btn"<?php echo $target . $nofollow; ?>>
                        <span><?php echo esc_html( $settings['booking_text'] ?? 'رزرو نوبت' ); ?></span>
                        <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>

                    <button type="button" class="iv-burger" id="iv-burger" aria-label="باز و بسته کردن منوی اصلی" aria-expanded="false" aria-controls="iv-mmenu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3.5" y1="6.5" x2="20.5" y2="6.5" stroke-linecap="round"/><line x1="3.5" y1="12" x2="20.5" y2="12" stroke-linecap="round"/><line x1="3.5" y1="17.5" x2="20.5" y2="17.5" stroke-linecap="round"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <div class="iv-mmenu" id="iv-mmenu" aria-hidden="true">
            <div class="iv-mmenu-backdrop" data-iv-mmenu-close></div>
            <div class="iv-mmenu-panel" role="dialog" aria-modal="true" aria-label="منوی موبایل">
                <div class="iv-mmenu-head">
                    <?php $this->render_logo( $settings, true ); ?>
                    <button type="button" class="iv-mmenu-close" data-iv-mmenu-close aria-label="بستن منو">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18" stroke-linecap="round"/><line x1="6" y1="6" x2="18" y2="18" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <nav class="iv-mmenu-nav" aria-label="ناوبری موبایل">
                    <?php $this->render_menu( $menu_id, 'mobile' ); ?>
                </nav>

                <div class="iv-mmenu-tools">
                    <?php if ( 'yes' === ( $settings['theme_toggle'] ?? 'yes' ) ) : ?>
                        <button type="button" class="iv-icon-btn iv-theme-toggle" aria-label="تغییر حالت روشن/تاریک">
                            <svg class="iv-icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2.5v2.4M12 19.1v2.4M2.5 12h2.4M19.1 12h2.4M4.9 4.9l1.7 1.7M17.4 17.4l1.7 1.7M4.9 19.1l-1.7-1.7M17.4 6.6l1.7-1.7" stroke-linecap="round"/></svg>
                            <svg class="iv-icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20.5 14.5A8.5 8.5 0 1 1 9.5 3.5a7 7 0 0 0 11 11z" stroke-linejoin="round"/></svg>
                        </button>
                    <?php endif; ?>
                </div>

                <div class="iv-mmenu-foot">
                    <div class="iv-mmenu-contact">
                        <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $settings['phone'] ?? '' ) ); ?>" data-iv-contact="phone" aria-label="تماس تلفنی">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                        <a href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $settings['whatsapp'] ?? '' ) ); ?>" data-iv-contact="whatsapp" target="_blank" rel="noopener noreferrer" aria-label="گفتگو در واتساپ">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 2a9.5 9.5 0 0 0-8.2 14.3L2.5 22l5.8-1.3A9.5 9.5 0 1 0 12 2z"/></svg>
                        </a>
                        <a href="<?php echo esc_url( 'mailto:' . sanitize_email( $settings['email'] ?? '' ) ); ?>" aria-label="ارسال ایمیل">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="3"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>

                    <a href="<?php echo esc_url( $booking_url ); ?>" class="iv-mmenu-cta"<?php echo $target . $nofollow; ?>>
                        <span><?php echo esc_html( $settings['booking_text'] ?? 'رزرو نوبت' ); ?></span>
                        <svg class="iv-flip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><polyline points="14 6 8 12 14 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
}
