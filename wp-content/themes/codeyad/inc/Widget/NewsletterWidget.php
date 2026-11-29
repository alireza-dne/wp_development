<?php

class NewsletterWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'cy_newsletter_widget',
            'خبرنامه کدیاد',
            [
                'description' => 'نمایش فرم عضویت در خبرنامه'
            ]
        );
    }

    public function widget($args, $instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : 'خبرنامه';

        $description = !empty($instance['description'])
            ? $instance['description']
            : 'برای پیگیری تمام داستانهای برتر از وبلاگ ها دریافت کنید.';

        $button_text = !empty($instance['button_text'])
            ? $instance['button_text']
            : 'هم اکنون مشترک شوید';

        $action_url = !empty($instance['action_url'])
            ? $instance['action_url']
            : '';

        echo $args['before_widget'];
?>

<div class="sidebar-widget sidebar-widget-two mt-5">

    <div class="sidebar-newsletter">

        <div class="icon">
            <i class="flaticon-envelope"></i>
        </div>

        <h4 class="title">
            <?php echo esc_html($title); ?>
        </h4>

        <p>
            <?php echo esc_html($description); ?>
        </p>

        <div class="sidebar-newsletter-form-two">

            <form action="<?php echo esc_url($action_url); ?>" method="post">

                <div class="form-grp">

                    <input type="email" name="email" placeholder="ایمیل خود را وارد کنید" required>

                    <button type="submit" class="btn">
                        <?php echo esc_html($button_text); ?>
                    </button>

                </div>

                <div class="form-check">

                    <input type="checkbox" class="form-check-input"
                        id="<?php echo esc_attr($this->get_field_id('terms')); ?>" name="terms" value="1" required>

                    <label for="<?php echo esc_attr($this->get_field_id('terms')); ?>">
                        من با شرایط و قوانین موافق هستم
                    </label>

                </div>

            </form>

        </div>

    </div>

</div>

<?php

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = $instance['title'] ?? 'خبرنامه';

        $description = $instance['description']
            ?? 'برای پیگیری تمام داستانهای برتر از وبلاگ ها دریافت کنید.';

        $button_text = $instance['button_text']
            ?? 'هم اکنون مشترک شوید';

        $action_url = $instance['action_url'] ?? '';
    ?>

<p>
    <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
        عنوان:
    </label>

    <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
        name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
        value="<?php echo esc_attr($title); ?>">
</p>

<p>
    <label for="<?php echo esc_attr($this->get_field_id('description')); ?>">
        توضیحات:
    </label>

    <textarea class="widefat" rows="3" id="<?php echo esc_attr($this->get_field_id('description')); ?>"
        name="<?php echo esc_attr($this->get_field_name('description')); ?>"><?php echo esc_textarea($description); ?></textarea>
</p>

<p>
    <label for="<?php echo esc_attr($this->get_field_id('button_text')); ?>">
        متن دکمه:
    </label>

    <input class="widefat" id="<?php echo esc_attr($this->get_field_id('button_text')); ?>"
        name="<?php echo esc_attr($this->get_field_name('button_text')); ?>" type="text"
        value="<?php echo esc_attr($button_text); ?>">
</p>

<p>
    <label for="<?php echo esc_attr($this->get_field_id('action_url')); ?>">
        آدرس ارسال فرم:
    </label>

    <input class="widefat" id="<?php echo esc_attr($this->get_field_id('action_url')); ?>"
        name="<?php echo esc_attr($this->get_field_name('action_url')); ?>" type="url"
        placeholder="https://example.com/subscribe" value="<?php echo esc_attr($action_url); ?>">
</p>

<?php
    }

    public function update($new_instance, $old_instance)
    {
        return [
            'title' => sanitize_text_field(
                $new_instance['title'] ?? ''
            ),

            'description' => sanitize_textarea_field(
                $new_instance['description'] ?? ''
            ),

            'button_text' => sanitize_text_field(
                $new_instance['button_text'] ?? ''
            ),

            'action_url' => esc_url_raw(
                $new_instance['action_url'] ?? ''
            ),
        ];
    }
}