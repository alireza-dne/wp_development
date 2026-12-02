<?php

if (!defined('ABSPATH')) {
    exit;
}

class CY_Theme_Settings
{
    const GENERAL_OPTION = 'cy_theme_general';
    const SOCIAL_OPTION  = 'cy_theme_socials';
    const CONTACT_OPTION = 'cy_theme_contact';

    const TAB_GROUP = 'cy_theme_settings_tabs';

    public function __construct()
    {
        add_action(
            'cmb2_admin_init',
            [$this, 'register_options_pages']
        );
    }

    /**
     * ثبت صفحات تنظیمات
     */
    public function register_options_pages()
    {
        /*
        |--------------------------------------------------------------------------
        | تب تنظیمات عمومی
        |--------------------------------------------------------------------------
        */

        $general = new_cmb2_box([

            'id'           => 'cy_theme_general_page',
            'title'        => 'تنظیمات قالب',
            'menu_title'   => 'تنظیمات قالب',

            'object_types' => ['options-page'],

            'option_key'   => self::GENERAL_OPTION,

            'parent_slug'  => 'themes.php',

            'capability'   => 'edit_theme_options',

            'tab_group'    => self::TAB_GROUP,
            'tab_title'    => 'تنظیمات عمومی',

            'display_cb'   => [$this, 'display_options_with_tabs'],

            'save_button' => 'ذخیره تنظیمات',

        ]);

        // لوگوی اصلی سایت
        $general->add_field([

            'name'        => 'لوگوی سایت',
            'desc'        => 'لوگوی اصلی سایت را از کتابخانه رسانه انتخاب کنید.',

            'id'          => 'logo',

            'type'        => 'file',

            'options'     => [
                'url' => false,
            ],

            'query_args'  => [
                'type' => 'image',
            ],

            'preview_size' => 'medium',

            'text' => [
                'add_upload_file_text' => 'انتخاب لوگو',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | تب تنظیمات شبکه های اجتماعی
        |--------------------------------------------------------------------------
        */

        $social = new_cmb2_box([

            'id'           => 'cy_theme_social_page',
            'title'        => 'تنظیمات شبکه های اجتماعی',
            'menu_title'   => 'تنظیمات شبکه های اجتماعی',

            'object_types' => ['options-page'],

            'option_key'   => self::SOCIAL_OPTION,

            'parent_slug'  => self::GENERAL_OPTION,

            'capability'   => 'edit_theme_options',

            'tab_group'    => self::TAB_GROUP,
            'tab_title'    => 'شبکه های اجتماعی',

            'display_cb'   => [$this, 'display_options_with_tabs'],

            'save_button' => 'ذخیره تنظیمات',

        ]);

        // گروه تکرارشونده شبکه های اجتماعی
        $social_group = $social->add_field([

            'id'          => 'social_links',

            'type'        => 'group',

            'description' => 'شبکه های اجتماعی مورد نظر خود را اضافه کنید.',

            'options'     => [

                'group_title'    => 'شبکه اجتماعی {#}',

                'add_button'     => 'افزودن شبکه اجتماعی',

                'remove_button'  => 'حذف شبکه اجتماعی',

                'sortable'       => true,

                'closed'         => false,

                'remove_confirm' => 'آیا از حذف این شبکه اجتماعی اطمینان دارید؟',

            ],

        ]);

        // کلاس آیکون
        $social->add_group_field($social_group, [

            'name' => 'کلاس آیکون',

            'desc' => 'مثال: fab fa-instagram',

            'id'   => 'icon_class',

            'type' => 'text',

        ]);

        // نام شبکه اجتماعی
        $social->add_group_field($social_group, [

            'name' => 'نام شبکه اجتماعی',

            'id'   => 'name',

            'type' => 'text',

        ]);

        // لینک شبکه اجتماعی
        $social->add_group_field($social_group, [

            'name' => 'لینک شبکه اجتماعی',

            'id'   => 'url',

            'type' => 'text_url',

        ]);


        /*
        |--------------------------------------------------------------------------
        | تب تنظیمات تماس با ما
        |--------------------------------------------------------------------------
        */

        $contact = new_cmb2_box([

            'id'           => 'cy_theme_contact_page',
            'title'        => 'تنظیمات صفحه تماس با ما',
            'menu_title'   => 'تنظیمات تماس با ما',

            'object_types' => ['options-page'],

            'option_key'   => self::CONTACT_OPTION,

            'parent_slug'  => self::GENERAL_OPTION,

            'capability'   => 'edit_theme_options',

            'tab_group'    => self::TAB_GROUP,
            'tab_title'    => 'تماس با ما',

            'display_cb'   => [$this, 'display_options_with_tabs'],

            'save_button' => 'ذخیره تنظیمات',

        ]);

        // آدرس
        $contact->add_field([

            'name' => 'آدرس',

            'id'   => 'address',

            'type' => 'textarea',

        ]);

        // ایمیل
        $contact->add_field([

            'name' => 'آدرس ایمیل',

            'id'   => 'email',

            'type' => 'text_email',

        ]);

        // تلفن ثابت
        $contact->add_field([

            'name' => 'تلفن ثابت',

            'desc' => 'مثال: 02112345678',

            'id'   => 'phone',

            'type' => 'text',

        ]);

        // موبایل
        $contact->add_field([

            'name' => 'شماره موبایل',

            'desc' => 'مثال: 09123456789',

            'id'   => 'mobile',

            'type' => 'text',

        ]);
    }

    /**
     * نمایش تب های تنظیمات
     */
    public function display_options_with_tabs($cmb_options)
    {
        $tabs = $this->get_options_tabs($cmb_options);

        $current_page = isset($_GET['page'])
            ? sanitize_key(wp_unslash($_GET['page']))
            : '';

?>

        <div class="wrap cmb2-options-page">

            <h1>تنظیمات قالب کدیاد</h1>

            <h2 class="nav-tab-wrapper">

                <?php foreach ($tabs as $option_key => $tab_title) : ?>

                    <a class="nav-tab <?php echo $current_page === $option_key ? 'nav-tab-active' : ''; ?>"
                        href="<?php echo esc_url(menu_page_url($option_key, false)); ?>">
                        <?php echo esc_html($tab_title); ?>
                    </a>

                <?php endforeach; ?>

            </h2>

            <form class="cmb-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST"
                id="<?php echo esc_attr($cmb_options->cmb->cmb_id); ?>" enctype="multipart/form-data">

                <input type="hidden" name="action" value="<?php echo esc_attr($cmb_options->option_key); ?>">

                <?php $cmb_options->options_page_metabox(); ?>

                <?php
                submit_button(
                    esc_attr($cmb_options->cmb->prop('save_button')),
                    'primary',
                    'submit-cmb'
                );
                ?>

            </form>

        </div>

<?php
    }

    /**
     * دریافت لیست تب ها
     */
    private function get_options_tabs($cmb_options)
    {
        $tab_group = $cmb_options->cmb->prop('tab_group');

        $tabs = [];

        foreach (CMB2_Boxes::get_all() as $cmb) {

            if ($tab_group !== $cmb->prop('tab_group')) {
                continue;
            }

            $page_keys = $cmb->options_page_keys();

            if (empty($page_keys)) {
                continue;
            }

            $option_key = $page_keys[0];

            $tabs[$option_key] = $cmb->prop('tab_title')
                ?: $cmb->prop('title');
        }

        return $tabs;
    }
}

new CY_Theme_Settings();
