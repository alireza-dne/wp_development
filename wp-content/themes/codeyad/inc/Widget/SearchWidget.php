<?php

class SearchWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'cy_search_widget',
            'فرم جستجو کدیاد',
            [
                'description' => 'ویجت جستجوی مطالب وبلاگ کدیاد'
            ]
        );
    }

    public function widget($args, $instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : '';

        echo $args['before_widget'];

        if (!empty($title)) {
            echo $args['before_title'];
            echo esc_html($title);
            echo $args['after_title'];
        }
?>

        <div class="sidebar-search">
            <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
                <input type="search" name="s" placeholder="جستجو کردن . . ."
                    value="<?php echo esc_attr(get_search_query()); ?>">

                <button type="submit">
                    <i class="flaticon-search"></i>
                </button>
            </form>
        </div>

    <?php
        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : '';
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
            'title' => sanitize_text_field($new_instance['title'] ?? '')
        ];
    }
}
