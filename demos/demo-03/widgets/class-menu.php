
<?php
if (!defined('ABSPATH')) {
    exit;
}

class SP_Demo_coffee_Rose_Menu_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'coffeero-rose-menu';
    }

    public function get_title()
    {
        return 'منوی کافه رُز';
    }

    public function get_icon()
    {
        return 'eicon-menu-card';
    }

    public function get_categories()
    {
        return ['sp_coffee_rose'];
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

    protected function register_controls()
    {
        /*
         * Section Content
         */
        $this->start_controls_section(
            'section_heading',
            [
                'label' => 'محتوای سربرگ',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'eyebrow',
            [
                'label' => 'متن بالای عنوان',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'منوی کافه رُز',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'heading',
            [
                'label' => 'عنوان',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'پیشنهادهای ویژه‌ی ما',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => 'توضیحات',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'یکی از دسته‌ها را انتخاب کنید تا پیشنهادهای مرتبط را ببینید.',
                'rows' => 3,
            ]
        );

        $this->end_controls_section();

        /*
         * Categories
         */
        $this->start_controls_section(
            'section_categories',
            [
                'label' => 'دسته‌بندی‌های منو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $category_repeater = new \Elementor\Repeater();

        $category_repeater->add_control(
            'category_slug',
            [
                'label' => 'شناسه دسته‌بندی',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'breakfast',
                'description' => 'شناسه انگلیسی و یکتا؛ بدون فاصله.',
            ]
        );

        $category_repeater->add_control(
            'category_title',
            [
                'label' => 'عنوان دسته‌بندی',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'صبحانه و میان‌وعده',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'categories',
            [
                'label' => 'دسته‌بندی‌ها',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $category_repeater->get_controls(),
                'title_field' => '{{{ category_title }}}',
                'default' => [
                    [
                        'category_slug' => 'breakfast',
                        'category_title' => 'صبحانه و میان‌وعده',
                    ],
                    [
                        'category_slug' => 'main',
                        'category_title' => 'غذاهای اصلی',
                    ],
                    [
                        'category_slug' => 'pasta',
                        'category_title' => 'پاستا و ایتالیایی',
                    ],
                    [
                        'category_slug' => 'burger',
                        'category_title' => 'برگر و ساندویچ',
                    ],
                    [
                        'category_slug' => 'hotdrink',
                        'category_title' => 'نوشیدنی گرم',
                    ],
                    [
                        'category_slug' => 'colddrink',
                        'category_title' => 'نوشیدنی سرد',
                    ],
                    [
                        'category_slug' => 'dessert',
                        'category_title' => 'دسر و کیک',
                    ],
                ],
            ]
        );

        $this->add_control(
            'show_categories',
            [
                'label' => 'نمایش فیلتر دسته‌بندی',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => 'نمایش',
                'label_off' => 'مخفی',
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'all_category_label',
            [
                'label' => 'عنوان دسته همه',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'همه',
                'condition' => [
                    'show_categories' => 'yes',
                ],
            ]
        );

        $this->end_controls_section();

        /*
         * Dishes
         */
        $this->start_controls_section(
            'section_dishes',
            [
                'label' => 'آیتم‌های منو',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $dish_repeater = new \Elementor\Repeater();

        $dish_repeater->add_control(
            'dish_image',
            [
                'label' => 'تصویر غذا',
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [],
            ]
        );

        $dish_repeater->add_control(
            'dish_default_image',
            [
                'label' => 'مسیر تصویر پیش‌فرض',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
                'description' => 'در صورت خالی بودن تصویر انتخابی، از این مسیر استفاده می‌شود.',
            ]
        );

        $dish_repeater->add_control(
            'dish_name',
            [
                'label' => 'نام غذا',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'نام غذا',
                'label_block' => true,
            ]
        );

        $dish_repeater->add_control(
            'dish_description',
            [
                'label' => 'توضیحات غذا',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '',
                'rows' => 3,
            ]
        );

        $dish_repeater->add_control(
            'dish_price',
            [
                'label' => 'قیمت',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $dish_repeater->add_control(
            'dish_category',
            [
                'label' => 'دسته‌بندی',
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'pasta',
                'options' => [
                    'breakfast' => 'صبحانه و میان‌وعده',
                    'main' => 'غذاهای اصلی',
                    'pasta' => 'پاستا و ایتالیایی',
                    'burger' => 'برگر و ساندویچ',
                    'hotdrink' => 'نوشیدنی گرم',
                    'colddrink' => 'نوشیدنی سرد',
                    'dessert' => 'دسر و کیک',
                ],
            ]
        );

        $dish_repeater->add_control(
            'dish_alt',
            [
                'label' => 'متن جایگزین تصویر',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '',
            ]
        );

        $dish_repeater->add_control(
            'dish_link',
            [
                'label' => 'لینک سفارش',
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#iv-reserve-sec',
                ],
                'placeholder' => '#iv-reserve-sec',
                'options' => ['url', 'is_external', 'nofollow'],
            ]
        );

        $dish_repeater->add_control(
            'dish_link_text',
            [
                'label' => 'متن لینک سفارش',
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'سفارش در رزرو',
            ]
        );

        $this->add_control(
            'dishes',
            [
                'label' => 'غذاها و نوشیدنی‌ها',
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $dish_repeater->get_controls(),
                'title_field' => '{{{ dish_name }}}',
                'default' => [
                    [
                        'dish_name' => 'پاستا آلفردو',
                        'dish_description' => 'پاستای خامه‌ای با قارچ و مرغ؛ ترکیبی نرم و خامه‌ای برای یک ناهار آرام.',
                        'dish_price' => '۳۹۰ هزار تومان',
                        'dish_category' => 'pasta',
                        'dish_default_image' => 'images/dish-pasta.webp',
                        'dish_alt' => 'پاستا آلفردو — پاستا و ایتالیایی',
                    ],
                    [
                        'dish_name' => 'برگر مخصوص رُز',
                        'dish_description' => 'برگر دست‌ساز با پنیر و سس اختصاصی؛ انتخابی محبوب برای قرارهای دوستانه.',
                        'dish_price' => '۳۲۰ هزار تومان',
                        'dish_category' => 'burger',
                        'dish_default_image' => 'images/dish-burger.webp',
                        'dish_alt' => 'برگر مخصوص رُز — برگر و ساندویچ',
                    ],
                    [
                        'dish_name' => 'استیک گریل',
                        'dish_description' => 'استیک با سبزیجات و دورچین؛ برای لحظه‌هایی که می‌خواهید متفاوت باشد.',
                        'dish_price' => '۷۸۰ هزار تومان',
                        'dish_category' => 'main',
                        'dish_default_image' => 'images/dish-steak.webp',
                        'dish_alt' => 'استیک گریل — غذاهای اصلی',
                    ],
                    [
                        'dish_name' => 'لاته کلاسیک',
                        'dish_description' => 'اسپرسو و شیر بخار داده‌شده؛ فنجانی گرم برای آغاز یک روز خوب.',
                        'dish_price' => '۱۵۰ هزار تومان',
                        'dish_category' => 'hotdrink',
                        'dish_default_image' => 'images/dish-latte.webp',
                        'dish_alt' => 'لاته کلاسیک — نوشیدنی گرم',
                    ],
                    [
                        'dish_name' => 'چیزکیک توت‌فرنگی',
                        'dish_description' => 'دسر خامه‌ای با سس توت‌فرنگی؛ پایان شیرین برای یک وعده‌ی خوش.',
                        'dish_price' => '۱۸۰ هزار تومان',
                        'dish_category' => 'dessert',
                        'dish_default_image' => 'images/dish-cake.webp',
                        'dish_alt' => 'چیزکیک توت‌فرنگی — دسر و کیک',
                    ],
                    [
                        'dish_name' => 'موهیتو',
                        'dish_description' => 'نوشیدنی خنک نعناع و لیمو؛ همراهِ روزهای گرم و گفت‌وگوهای طولانی.',
                        'dish_price' => '۱۶۰ هزار تومان',
                        'dish_category' => 'colddrink',
                        'dish_default_image' => 'images/dish-mojito.webp',
                        'dish_alt' => 'موهیتو — نوشیدنی سرد',
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        /*
         * Footer Note
         */
        $this->start_controls_section(
            'section_note',
            [
                'label' => 'توضیحات پایانی',
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'menu_note',
            [
                'label' => 'متن توضیحات',
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'قیمت‌ها فرضی و صرفاً نمایشی هستند. این بخش پیشنهادهای نمونه است؛ منوی کامل در کافه ارائه می‌شود.',
                'rows' => 3,
            ]
        );

        $this->add_control(
            'show_note',
            [
                'label' => 'نمایش توضیحات پایانی',
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        /*
         * Style: Heading
         */
        $this->start_controls_section(
            'style_heading',
            [
                'label' => 'سربرگ',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'heading_color',
            [
                'label' => 'رنگ عنوان',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-section-title' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'heading_typography',
                'selector' => '{{WRAPPER}} #iv-menu .iv-section-title',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => 'رنگ توضیحات',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-section-sub' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'selector' => '{{WRAPPER}} #iv-menu .iv-section-sub',
            ]
        );

        $this->end_controls_section();

        /*
         * Style: Categories
         */
        $this->start_controls_section(
            'style_categories',
            [
                'label' => 'دسته‌بندی‌ها',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'category_text_color',
            [
                'label' => 'رنگ متن',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-svc-chip' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'category_background',
            [
                'label' => 'پس‌زمینه',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-svc-chip' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'category_active_color',
            [
                'label' => 'رنگ متن فعال',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-svc-chip.iv-on' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'category_active_background',
            [
                'label' => 'پس‌زمینه فعال',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-svc-chip.iv-on' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
         * Style: Dishes
         */
        $this->start_controls_section(
            'style_dishes',
            [
                'label' => 'کارت غذا',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'dish_title_color',
            [
                'label' => 'رنگ نام غذا',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-dish-body h3' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'dish_title_typography',
                'selector' => '{{WRAPPER}} #iv-menu .iv-dish-body h3',
            ]
        );

        $this->add_control(
            'dish_description_color',
            [
                'label' => 'رنگ توضیحات غذا',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-dish-body p' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'dish_description_typography',
                'selector' => '{{WRAPPER}} #iv-menu .iv-dish-body p',
            ]
        );

        $this->add_control(
            'dish_price_color',
            [
                'label' => 'رنگ قیمت',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-dish-price, {{WRAPPER}} #iv-menu .iv-dish-price2' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'dish_category_color',
            [
                'label' => 'رنگ عنوان دسته غذا',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-dish-cat' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'dish_link_color',
            [
                'label' => 'رنگ لینک سفارش',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-dish-more' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->end_controls_section();

        /*
         * Style: Footer Note
         */
        $this->start_controls_section(
            'style_note',
            [
                'label' => 'توضیحات پایانی',
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'note_color',
            [
                'label' => 'رنگ متن',
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} #iv-menu .iv-menu-note' => 'color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'note_typography',
                'selector' => '{{WRAPPER}} #iv-menu .iv-menu-note',
            ]
        );

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();

        $categories = !empty($settings['categories'])
            ? $settings['categories']
            : [];

        $dishes = !empty($settings['dishes'])
            ? $settings['dishes']
            : [];

        $widget_id = $this->get_id();

        ?>

        <section
            class="iv-section"
            id="iv-menu"
            aria-labelledby="iv-menu-h-<?php echo esc_attr($widget_id); ?>"
            data-iv-menu-instance="<?php echo esc_attr($widget_id); ?>"
        >
            <div class="iv-container">

                <div class="iv-section-head iv-center iv-reveal">

                    <span class="iv-eyebrow iv-eyebrow-gold">
                        <span class="iv-dot"></span>
                        <span><?php echo esc_html($settings['eyebrow']); ?></span>
                    </span>

                    <h2
                        class="iv-section-title"
                        id="iv-menu-h-<?php echo esc_attr($widget_id); ?>"
                    >
                        <?php echo esc_html($settings['heading']); ?>
                    </h2>

                    <?php if (!empty($settings['description'])) : ?>
                        <p class="iv-section-sub">
                            <?php echo esc_html($settings['description']); ?>
                        </p>
                    <?php endif; ?>

                </div>

                <?php if ('yes' === $settings['show_categories']) : ?>

                    <div
                        class="iv-menu-cats"
                        role="group"
                        aria-label="دسته‌بندی منو"
                    >

                        <button
                            type="button"
                            class="iv-svc-chip iv-on"
                            data-f="all"
                            aria-pressed="true"
                        >
                            <span>
                                <?php echo esc_html($settings['all_category_label']); ?>
                            </span>
                        </button>

                        <?php foreach ($categories as $category) :

                            $slug = sanitize_title($category['category_slug'] ?? '');

                            if (empty($slug) || empty($category['category_title'])) {
                                continue;
                            }

                            ?>

                            <button
                                type="button"
                                class="iv-svc-chip"
                                data-f="<?php echo esc_attr($slug); ?>"
                                aria-pressed="false"
                            >
                                <span>
                                    <?php echo esc_html($category['category_title']); ?>
                                </span>
                            </button>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

                <div class="iv-dish-grid" id="iv-dishes">

                    <?php foreach ($dishes as $dish) :

                        $name = $dish['dish_name'] ?? '';
                        $description = $dish['dish_description'] ?? '';
                        $price = $dish['dish_price'] ?? '';
                        $category_slug = sanitize_title($dish['dish_category'] ?? '');

                        $image_url = !empty($dish['dish_image']['url'])
                            ? $dish['dish_image']['url']
                            : ($dish['dish_default_image'] ?? '');

                        $image_alt = !empty($dish['dish_alt'])
                            ? $dish['dish_alt']
                            : $name;

                        $link = $dish['dish_link']['url'] ?? '#iv-reserve-sec';

                        $link_attributes = [
                            'class' => 'iv-dish-more',
                            'href' => !empty($link) ? $link : '#iv-reserve-sec',
                        ];

                        if (!empty($dish['dish_link']['is_external'])) {
                            $link_attributes['target'] = '_blank';
                        }

                        if (!empty($dish['dish_link']['nofollow'])) {
                            $link_attributes['rel'] = 'nofollow';
                        }

                        $link_attributes_string = '';

                        foreach ($link_attributes as $attribute => $value) {
                            $link_attributes_string .= sprintf(
                                ' %s="%s"',
                                esc_attr($attribute),
                                esc_attr($value)
                            );
                        }

                        ?>

                        <article
                            class="iv-dish iv-reveal"
                            data-cat="<?php echo esc_attr($category_slug); ?>"
                        >

                            <div class="iv-dish-media">

                                <?php if (!empty($image_url)) : ?>

                                    <img
                                        src="<?php echo esc_url($image_url); ?>"
                                        alt="<?php echo esc_attr($image_alt); ?>"
                                        loading="lazy"
                                        decoding="async"
                                        width="900"
                                        height="620"
                                    />

                                <?php endif; ?>

                            </div>

                            <?php if (!empty($price)) : ?>
                                <span class="iv-dish-price">
                                    <?php echo esc_html($price); ?>
                                </span>
                            <?php endif; ?>

                            <span class="iv-dish-cat">
                                <?php
                                foreach ($categories as $category) {
                                    if (
                                        sanitize_title($category['category_slug'] ?? '') === $category_slug
                                    ) {
                                        echo esc_html($category['category_title']);
                                        break;
                                    }
                                }
                                ?>
                            </span>

                            <div class="iv-dish-body">

                                <h3><?php echo esc_html($name); ?></h3>

                                <?php if (!empty($description)) : ?>
                                    <p><?php echo esc_html($description); ?></p>
                                <?php endif; ?>

                                <div class="iv-dish-foot">

                                    <?php if (!empty($price)) : ?>
                                        <span class="iv-dish-price2">
                                            <?php echo esc_html($price); ?>
                                        </span>
                                    <?php endif; ?>

                                    <a<?php echo $link_attributes_string; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
                                        <span>
                                            <?php
                                            echo esc_html(
                                                $dish['dish_link_text'] ?? 'سفارش در رزرو'
                                            );
                                            ?>
                                        </span>

                                        <svg
                                            class="iv-flip"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.4"
                                            aria-hidden="true"
                                        >
                                            <polyline
                                                points="14 6 8 12 14 18"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            />
                                        </svg>

                                    </a>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <?php if (
                    'yes' === $settings['show_note']
                    && !empty($settings['menu_note'])
                ) : ?>

                    <p class="iv-menu-note">
                        <?php echo esc_html($settings['menu_note']); ?>
                    </p>

                <?php endif; ?>

            </div>
        </section>

        <?php
    }
}
