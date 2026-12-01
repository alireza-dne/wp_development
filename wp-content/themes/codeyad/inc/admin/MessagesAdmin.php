<?php

if (!defined('ABSPATH')) {
    exit;
}

class CY_Messages_Admin
{
    private $table;

    public function __construct()
    {
        global $wpdb;

        $this->table = $wpdb->prefix . 'messages';

        // ثبت منوی مدیریت
        add_action('admin_menu', [$this, 'register_menu']);

        // عملیات حذف پیام
        add_action('admin_post_cy_delete_message', [$this, 'delete_message']);
    }

    /**
     * ثبت منوی مدیریت
     */
    public function register_menu()
    {
        add_menu_page(
            'پیام های مخاطبین',
            'پیام های مخاطبین',
            'manage_options',
            'cy-messages',
            [$this, 'render_page'],
            'dashicons-email-alt',
            26
        );
    }

    /**
     * نمایش لیست پیام ها
     */
    public function render_page()
    {
        if (!current_user_can('manage_options')) {
            wp_die('شما اجازه دسترسی به این بخش را ندارید.');
        }

        global $wpdb;

        // تنظیمات صفحه بندی
        $per_page = 15;

        $current_page = isset($_GET['paged'])
            ? max(1, absint($_GET['paged']))
            : 1;

        $offset = ($current_page - 1) * $per_page;

        // تعداد کل پیام ها
        $total_items = (int) $wpdb->get_var(
            "SELECT COUNT(*) FROM {$this->table}"
        );

        $total_pages = max(
            1,
            (int) ceil($total_items / $per_page)
        );

        // دریافت پیام های صفحه جاری
        $messages = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT *
                 FROM {$this->table}
                 ORDER BY id DESC
                 LIMIT %d OFFSET %d",
                $per_page,
                $offset
            )
        );

?>

        <div class="wrap">

            <h1 class="wp-heading-inline">
                پیام های مخاطبین
            </h1>

            <hr class="wp-header-end">

            <?php if (isset($_GET['deleted'])) : ?>

                <?php if ($_GET['deleted'] === '1') : ?>

                    <div class="notice notice-success is-dismissible">
                        <p>پیام با موفقیت حذف شد.</p>
                    </div>

                <?php else : ?>

                    <div class="notice notice-error is-dismissible">
                        <p>حذف پیام انجام نشد.</p>
                    </div>

                <?php endif; ?>

            <?php endif; ?>

            <p>
                تعداد کل پیام ها:
                <strong><?php echo esc_html($total_items); ?></strong>
            </p>

            <table class="wp-list-table widefat fixed striped">

                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th width="120">نام</th>
                        <th width="160">ایمیل</th>
                        <th width="120">تلفن</th>
                        <th>متن پیام</th>
                        <th width="150">تاریخ ثبت</th>
                        <th width="70">عملیات</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($messages)) : ?>

                        <?php foreach ($messages as $message) : ?>

                            <?php

                            // تبدیل تاریخ میلادی به شمسی
                            $date = '';

                            if (!empty($message->created_at)) {

                                if (function_exists('parsidate')) {

                                    $date = parsidate(
                                        'Y/m/d H:i',
                                        $message->created_at
                                    );
                                } else {

                                    $date = $message->created_at;
                                }
                            }

                            // لینک حذف امن
                            $delete_url = wp_nonce_url(
                                add_query_arg(
                                    [
                                        'action' => 'cy_delete_message',
                                        'id'     => (int) $message->id,
                                    ],
                                    admin_url('admin-post.php')
                                ),
                                'cy_delete_message_' . (int) $message->id
                            );

                            ?>

                            <tr>

                                <td>
                                    <?php echo esc_html($message->id); ?>
                                </td>

                                <td>
                                    <?php echo esc_html($message->name); ?>
                                </td>

                                <td>
                                    <a href="<?php echo esc_url('mailto:' . $message->email); ?>">
                                        <?php echo esc_html($message->email); ?>
                                    </a>
                                </td>

                                <td>
                                    <?php echo esc_html($message->phone); ?>
                                </td>

                                <td>
                                    <div style="max-width: 400px; white-space: normal; line-height: 1.8;">
                                        <?php echo nl2br(esc_html($message->message)); ?>
                                    </div>
                                </td>

                                <td>
                                    <?php echo esc_html($date); ?>
                                </td>

                                <td>
                                    <a href="<?php echo esc_url($delete_url); ?>" class="button button-small button-link-delete"
                                        onclick="return confirm('آیا از حذف این پیام اطمینان دارید؟');">
                                        حذف
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="7">
                                هنوز پیامی ثبت نشده است.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <?php if ($total_pages > 1) : ?>

                <div class="tablenav bottom">

                    <div class="tablenav-pages">

                        <?php

                        echo paginate_links([
                            'base'      => add_query_arg(
                                'paged',
                                '%#%',
                                admin_url('admin.php?page=cy-messages')
                            ),

                            'format'    => '',
                            'current'   => $current_page,
                            'total'     => $total_pages,
                            'prev_text' => 'صفحه قبل',
                            'next_text' => 'صفحه بعد',
                            'type'      => 'plain',
                        ]);

                        ?>

                    </div>

                </div>

            <?php endif; ?>

        </div>

<?php
    }

    /**
     * حذف پیام
     */
    public function delete_message()
    {
        global $wpdb;

        // بررسی سطح دسترسی
        if (!current_user_can('manage_options')) {
            wp_die('شما اجازه حذف پیام را ندارید.', 403);
        }

        $id = isset($_GET['id'])
            ? absint($_GET['id'])
            : 0;

        if (!$id) {
            wp_die('شناسه پیام معتبر نیست.');
        }

        // بررسی nonce
        check_admin_referer('cy_delete_message_' . $id);

        // حذف پیام از دیتابیس
        $result = $wpdb->delete(
            $this->table,
            [
                'id' => $id
            ],
            [
                '%d'
            ]
        );

        // بازگشت به صفحه پیام ها
        wp_safe_redirect(
            add_query_arg(
                [
                    'page'    => 'cy-messages',
                    'deleted' => $result ? '1' : '0',
                ],
                admin_url('admin.php')
            )
        );

        exit;
    }
}


// اجرای کلاس
new CY_Messages_Admin();
