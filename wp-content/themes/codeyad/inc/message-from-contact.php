<?php



add_action('wp_ajax_cy_submit_message', 'cy_handle_contact_form_ajax');
add_action('wp_ajax_nopriv_cy_submit_message', 'cy_handle_contact_form_ajax');


function cy_handle_contact_form_ajax()
{
    global $wpdb;

    // بررسی امنیت درخواست
    if (
        !isset($_POST['nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['nonce'])),
            'cy_submit_message'
        )
    ) {
        wp_send_json_error([
            'message' => 'درخواست نامعتبر است. صفحه را مجدداً بارگذاری کنید.'
        ], 403);
    }

    // دریافت و پاکسازی اطلاعات
    $name = isset($_POST['name']) && is_string($_POST['name'])
        ? sanitize_text_field(wp_unslash($_POST['name']))
        : '';

    $email = isset($_POST['email']) && is_string($_POST['email'])
        ? sanitize_email(wp_unslash($_POST['email']))
        : '';

    $phone = isset($_POST['phone']) && is_string($_POST['phone'])
        ? sanitize_text_field(wp_unslash($_POST['phone']))
        : '';

    $message = isset($_POST['message']) && is_string($_POST['message'])
        ? sanitize_textarea_field(wp_unslash($_POST['message']))
        : '';

    // بررسی الزامی بودن تمام فیلدها
    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($message)
    ) {
        wp_send_json_error([
            'message' => 'لطفاً تمام فیلدها را تکمیل کنید.'
        ], 400);
    }

    // اعتبارسنجی ایمیل
    if (!is_email($email)) {
        wp_send_json_error([
            'message' => 'آدرس ایمیل وارد شده معتبر نیست.'
        ], 400);
    }

    // نام جدول
    $table_name = $wpdb->prefix . 'messages';

    // ذخیره اطلاعات
    $result = $wpdb->insert(
        $table_name,
        [
            'name'    => $name,
            'email'   => $email,
            'phone'   => $phone,
            'message' => $message,
        ],
        [
            '%s',
            '%s',
            '%s',
            '%s',
        ]
    );

    if ($result === false) {
        wp_send_json_error([
            'message' => 'ذخیره اطلاعات با خطا مواجه شد.'
        ], 500);
    }

    wp_send_json_success([
        'message' => 'پیام شما با موفقیت ثبت شد.'
    ]);
}
