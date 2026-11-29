<?php

class RecentPostsWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'cy_recent_posts_widget',
            'اخبار اخیر کدیاد',
            [
                'description' => 'نمایش آخرین مطالب وبلاگ'
            ]
        );
    }

    public function widget($args, $instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : 'اخبار اخیر';

        $posts = new WP_Query([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
            'no_found_rows'  => true,
        ]);

        if (!$posts->have_posts()) {
            return;
        }

        echo $args['before_widget'];
?>

        <div class="sidebar-widget sidebar-widget-two mt-5">

            <div class="widget-title mb-30">
                <h6 class="title">
                    <?php echo esc_html($title); ?>
                </h6>

                <div class="section-title-line"></div>
            </div>

            <div class="hot-post-wrap">

                <?php
                $index = 0;

                while ($posts->have_posts()) :
                    $posts->the_post();

                    $post_id = get_the_ID();

                    // دریافت دسته‌بندی مطلب
                    $categories = get_the_category($post_id);

                    $category = !empty($categories)
                        ? $categories[0]
                        : null;

                    // محاسبه زمان تقریبی مطالعه
                    $content = get_post_field('post_content', $post_id);
                    $content = strip_shortcodes($content);
                    $content = wp_strip_all_tags($content);

                    $words = preg_split(
                        '/\s+/u',
                        trim($content),
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    );

                    $reading_time = max(
                        1,
                        (int) ceil(count($words) / 200)
                    );
                ?>

                    <div class="hot-post-item">

                        <?php if ($index === 0 && has_post_thumbnail()) : ?>

                            <div class="hot-post-thumb">
                                <a href="<?php the_permalink(); ?>">
                                    <?php
                                    the_post_thumbnail('medium', [
                                        'alt' => get_the_title()
                                    ]);
                                    ?>
                                </a>
                            </div>

                        <?php endif; ?>

                        <div class="hot-post-content">

                            <?php if ($category) : ?>

                                <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="post-tag">
                                    <?php echo esc_html($category->name); ?>
                                </a>

                            <?php endif; ?>

                            <h4 class="post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h4>

                            <div class="blog-post-meta">
                                <ul class="list-wrap">

                                    <li>
                                        <i class="flaticon-calendar"></i>
                                        <?php echo esc_html(get_the_date('j F Y')); ?>
                                    </li>

                                    <li>
                                        <i class="flaticon-history"></i>
                                        <?php echo esc_html($reading_time); ?> دقیقه
                                    </li>

                                </ul>
                            </div>

                        </div>

                    </div>

                <?php
                    $index++;

                endwhile;

                wp_reset_postdata();
                ?>

            </div>

        </div>

    <?php

        echo $args['after_widget'];
    }

    public function form($instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : 'اخبار اخیر';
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
