<?php

class HotCategoriesWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'cy_hot_categories_widget',
            'دسته های داغ کدیاد',
            [
                'description' => 'نمایش دسته‌بندی‌های محبوب بر اساس تعداد مطالب'
            ]
        );
    }

    public function widget($args, $instance)
    {
        $categories = get_categories([
            'taxonomy'   => 'category',
            'hide_empty' => true,
            'orderby'    => 'count',
            'order'      => 'DESC',
            'number'     => 5,
        ]);

        if (empty($categories) || is_wp_error($categories)) {
            return;
        }

        $title = !empty($instance['title'])
            ? $instance['title']
            : 'دسته های داغ';

        echo $args['before_widget'];
?>

        <div class="sidebar-widget sidebar-widget-two mt-5">

            <div class="widget-title mb-30">
                <h6 class="title">
                    <?php echo esc_html($title); ?>
                </h6>

                <div class="section-title-line"></div>
            </div>

            <div class="sidebar-categories">
                <ul class="list-wrap">

                    <?php foreach ($categories as $category) :

                        // دریافت تصویر دسته‌بندی
                        $image = get_term_meta(
                            $category->term_id,
                            'cy_category_image',
                            true
                        );

                        // پشتیبانی از آرایه تصویر
                        if (is_array($image)) {
                            if (!empty($image['url'])) {
                                $image = $image['url'];
                            } elseif (!empty($image['ID'])) {
                                $image = wp_get_attachment_image_url(
                                    $image['ID'],
                                    'full'
                                );
                            } elseif (!empty($image['id'])) {
                                $image = wp_get_attachment_image_url(
                                    $image['id'],
                                    'full'
                                );
                            } else {
                                $image = '';
                            }
                        }

                        // پشتیبانی از شناسه فایل در کتابخانه رسانه
                        if (is_numeric($image) && $image > 0) {
                            $image = wp_get_attachment_image_url(
                                (int) $image,
                                'full'
                            );
                        }

                        $category_link = get_category_link(
                            $category->term_id
                        );

                    ?>

                        <li>
                            <a href="<?php echo esc_url($category_link); ?>" <?php if (!empty($image)) : ?>
                                data-background="<?php echo esc_url($image); ?>" <?php endif; ?>>

                                <span class="post-tag post-tag-three">
                                    <?php echo esc_html($category->name); ?>
                                </span>

                                <span class="right-arrow">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">

                                        <path
                                            d="M1.72308 16L0 14.2769L11.8154 2.46154H1.23077V0H16V14.7692H13.5385V4.18462L1.72308 16Z"
                                            fill="currentcolor">
                                        </path>

                                        <path
                                            d="M1.72308 16L0 14.2769L11.8154 2.46154H1.23077V0H16V14.7692H13.5385V4.18462L1.72308 16Z"
                                            fill="currentcolor">
                                        </path>

                                    </svg>
                                </span>

                            </a>
                        </li>

                    <?php endforeach; ?>

                </ul>
            </div>

        </div>

    <?php

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : 'دسته های داغ';
    ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                عنوان ویجت:
            </label>

            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
                value="<?php echo esc_attr($title); ?>">
        </p>

<?php
    }

    public function update($new_instance, $old_instance)
    {
        return [
            'title' => sanitize_text_field(
                $new_instance['title'] ?? ''
            )
        ];
    }
}
