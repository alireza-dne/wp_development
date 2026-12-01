<?php

if (!defined('ABSPATH')) {
    exit;
}

class CY_Theme_Settings
{
    const PAGE_SLUG = 'cy-theme-settings';

    const GENERAL_OPTION = 'cy_theme_general';
    const SOCIAL_OPTION  = 'cy_theme_socials';

    const GENERAL_GROUP = 'cy_theme_general_group';
    const SOCIAL_GROUP  = 'cy_theme_social_group';

    public function __construct()
    {
        add_action('admin_menu', [$this, 'register_menu']);

        add_action('admin_init', [$this, 'register_settings']);

        add_action(
            'admin_enqueue_scripts',
            [$this, 'enqueue_assets']
        );

        add_filter(
            'option_page_capability_' . self::GENERAL_GROUP,
            [$this, 'settings_capability']
        );

        add_filter(
            'option_page_capability_' . self::SOCIAL_GROUP,
            [$this, 'settings_capability']
        );
    }

    /**
     * ثبت منوی تنظیمات قالب
     */
    public function register_menu()
    {
        add_theme_page(
            'تنظیمات قالب',
            'تنظیمات قالب',
            'edit_theme_options',
            self::PAGE_SLUG,
            [$this, 'render_page']
        );
    }

    /**
     * سطح دسترسی ذخیره تنظیمات
     */
    public function settings_capability()
    {
        return 'edit_theme_options';
    }

    /**
     * ثبت تنظیمات وردپرس
     */
    public function register_settings()
    {
        register_setting(
            self::GENERAL_GROUP,
            self::GENERAL_OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize_general'],
                'default'           => [],
            ]
        );

        register_setting(
            self::SOCIAL_GROUP,
            self::SOCIAL_OPTION,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize_socials'],
                'default'           => [],
            ]
        );
    }

    /**
     * پاکسازی تنظیمات عمومی
     */
    public function sanitize_general($input)
    {
        if (!is_array($input)) {
            return [];
        }

        $logo_id = isset($input['logo_id'])
            ? absint($input['logo_id'])
            : 0;

        // فقط تصویر معتبر از کتابخانه رسانه پذیرفته شود
        if (
            $logo_id &&
            (
                get_post_type($logo_id) !== 'attachment' ||
                !wp_attachment_is_image($logo_id)
            )
        ) {
            $logo_id = 0;
        }

        return [
            'logo_id' => $logo_id,
        ];
    }

    /**
     * پاکسازی کلاس آیکون
     */
    private function sanitize_icon_class($icon)
    {
        $icon = is_string($icon) ? trim($icon) : '';

        if ($icon === '') {
            return '';
        }

        $classes = preg_split('/\s+/', $icon);

        $classes = array_map('sanitize_html_class', $classes);

        $classes = array_filter($classes);

        return implode(' ', $classes);
    }

    /**
     * پاکسازی شبکه های اجتماعی
     */
    public function sanitize_socials($input)
    {
        if (!is_array($input)) {
            return [];
        }

        $socials = [];

        foreach ($input as $item) {

            if (!is_array($item)) {
                continue;
            }

            $icon = $this->sanitize_icon_class(
                $item['icon'] ?? ''
            );

            $name = sanitize_text_field(
                $item['name'] ?? ''
            );

            $url = esc_url_raw(
                $item['url'] ?? '',
                ['http', 'https']
            );

            // فقط ردیف های کامل ذخیره شوند
            if ($icon === '' || $name === '' || $url === '') {
                continue;
            }

            $socials[] = [
                'icon' => $icon,
                'name' => $name,
                'url'  => $url,
            ];
        }

        return $socials;
    }

    /**
     * بارگذاری فایل های مورد نیاز پنل
     */
    public function enqueue_assets($hook)
    {
        if ($hook !== 'appearance_page_' . self::PAGE_SLUG) {
            return;
        }

        // کتابخانه رسانه وردپرس
        wp_enqueue_media();

        wp_enqueue_script(
            'cy-theme-settings',
            get_theme_file_uri('/assets/js/theme-settings.js'),
            ['jquery'],
            '1.0.0',
            true
        );
    }

    /**
     * آدرس تب ها
     */
    private function tab_url($tab)
    {
        return add_query_arg(
            [
                'page' => self::PAGE_SLUG,
                'tab'  => $tab,
            ],
            admin_url('themes.php')
        );
    }

    /**
     * نمایش صفحه تنظیمات
     */
    public function render_page()
    {
        if (!current_user_can('edit_theme_options')) {
            wp_die('شما اجازه دسترسی به این بخش را ندارید.');
        }

        $tab = isset($_GET['tab'])
            ? sanitize_key(wp_unslash($_GET['tab']))
            : 'general';

        if (!in_array($tab, ['general', 'social'], true)) {
            $tab = 'general';
        }

        $general = get_option(self::GENERAL_OPTION, []);
        $socials = get_option(self::SOCIAL_OPTION, []);

        $logo_id = absint($general['logo_id'] ?? 0);

        $logo_url = $logo_id
            ? wp_get_attachment_image_url($logo_id, 'full')
            : '';

        if (!is_array($socials)) {
            $socials = [];
        }

?>

        <div class="wrap">

            <h1>تنظیمات قالب کدیاد</h1>

            <h2 class="nav-tab-wrapper">

                <a href="<?php echo esc_url($this->tab_url('general')); ?>"
                    class="nav-tab <?php echo $tab === 'general' ? 'nav-tab-active' : ''; ?>">
                    تنظیمات عمومی
                </a>

                <a href="<?php echo esc_url($this->tab_url('social')); ?>"
                    class="nav-tab <?php echo $tab === 'social' ? 'nav-tab-active' : ''; ?>">
                    تنظیمات شبکه های مجازی
                </a>

            </h2>

            <?php settings_errors(); ?>

            <?php if ($tab === 'general') : ?>

                <?php $this->render_general_tab($logo_id, $logo_url); ?>

            <?php elseif ($tab === 'social') : ?>

                <?php $this->render_social_tab($socials); ?>

            <?php endif; ?>

        </div>

    <?php
    }

    /**
     * تب تنظیمات عمومی
     */
    private function render_general_tab($logo_id, $logo_url)
    {
    ?>

        <form method="post" action="options.php">

            <?php settings_fields(self::GENERAL_GROUP); ?>

            <table class="form-table">

                <tbody>

                    <tr>
                        <th scope="row">
                            <label>لوگوی قالب</label>
                        </th>

                        <td>

                            <div id="cy-theme-logo-preview" style="margin-bottom:15px;">

                                <?php if ($logo_url) : ?>

                                    <img src="<?php echo esc_url($logo_url); ?>" alt="لوگوی قالب"
                                        style="max-width:250px;max-height:150px;object-fit:contain;">

                                <?php else : ?>

                                    <span>هنوز لوگویی انتخاب نشده است.</span>

                                <?php endif; ?>

                            </div>

                            <input type="hidden" id="cy-theme-logo-id"
                                name="<?php echo esc_attr(self::GENERAL_OPTION); ?>[logo_id]"
                                value="<?php echo esc_attr($logo_id); ?>">

                            <button type="button" class="button button-primary" id="cy-select-logo">
                                انتخاب لوگو
                            </button>

                            <button type="button" class="button" id="cy-remove-logo">
                                حذف لوگو
                            </button>

                            <p class="description">
                                لوگوی اصلی قالب را از کتابخانه رسانه وردپرس انتخاب کنید.
                            </p>

                        </td>
                    </tr>

                </tbody>

            </table>

            <?php submit_button('ذخیره تنظیمات عمومی'); ?>

        </form>

    <?php
    }

    /**
     * نمایش یک ردیف شبکه اجتماعی
     */
    private function render_social_row($index, $social = [])
    {
        $icon = $social['icon'] ?? '';
        $name = $social['name'] ?? '';
        $url  = $social['url'] ?? '';

    ?>

        <div class="cy-social-row">

            <div>
                <label>کلاس آیکون</label>

                <input type="text" class="regular-text"
                    name="<?php echo esc_attr(self::SOCIAL_OPTION); ?>[<?php echo esc_attr($index); ?>][icon]"
                    value="<?php echo esc_attr($icon); ?>" placeholder="fab fa-instagram">
            </div>

            <div>
                <label>نام شبکه اجتماعی</label>

                <input type="text" class="regular-text"
                    name="<?php echo esc_attr(self::SOCIAL_OPTION); ?>[<?php echo esc_attr($index); ?>][name]"
                    value="<?php echo esc_attr($name); ?>" placeholder="اینستاگرام">
            </div>

            <div>
                <label>لینک شبکه اجتماعی</label>

                <input type="url" class="regular-text"
                    name="<?php echo esc_attr(self::SOCIAL_OPTION); ?>[<?php echo esc_attr($index); ?>][url]"
                    value="<?php echo esc_attr($url); ?>" placeholder="https://instagram.com/...">
            </div>

            <div>
                <button type="button" class="button button-link-delete cy-remove-social">
                    حذف
                </button>
            </div>

        </div>

    <?php
    }

    /**
     * تب تنظیمات شبکه های اجتماعی
     */
    private function render_social_tab($socials)
    {
        $next_index = empty($socials)
            ? 0
            : max(array_keys($socials)) + 1;

    ?>

        <form method="post" action="options.php">

            <?php settings_fields(self::SOCIAL_GROUP); ?>

            <h2>شبکه های اجتماعی</h2>

            <p>
                کلاس آیکون، نام و لینک هر شبکه اجتماعی را وارد کنید.
                برای کلاس آیکون می‌توانید از کلاس‌های Font Awesome یا آیکون‌های قالب استفاده کنید.
            </p>

            <div id="cy-social-rows" data-next-index="<?php echo esc_attr($next_index); ?>">

                <?php if (!empty($socials)) : ?>

                    <?php foreach ($socials as $index => $social) : ?>

                        <?php $this->render_social_row($index, $social); ?>

                    <?php endforeach; ?>

                <?php else : ?>

                    <?php $this->render_social_row(0); ?>

                <?php endif; ?>

            </div>

            <button type="button" class="button" id="cy-add-social">
                + افزودن شبکه اجتماعی
            </button>

            <hr>

            <?php submit_button('ذخیره شبکه های اجتماعی'); ?>

        </form>

        <!-- الگوی ساخت ردیف جدید -->
        <script type="text/template" id="cy-social-row-template">

            <?php $this->render_social_row('__INDEX__'); ?>

        </script>

<?php
    }
}

new CY_Theme_Settings();
