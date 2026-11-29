<?php

add_post_type_support('post', 'comments');



function my_theme_comment_callback($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
?>

    <li <?php comment_class(); ?> id="comment-<?= get_comment_ID() ?>">

        <div class="comments-box">

            <div class="comments-avatar">
                <?= get_avatar($comment, 70, '', 'تصویر کاربر'); ?>
            </div>

            <div class="comments-text">

                <div class="avatar-name">

                    <h6 class="name">
                        <?= esc_html(get_comment_author()); ?>
                    </h6>

                    <span class="date">
                        <?= esc_html(get_comment_date('j F Y')); ?>
                    </span>

                </div>

                <p>
                    <?= wp_kses_post(get_comment_text()); ?>
                </p>

                <?php
                comment_reply_link(array_merge($args, [
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'reply_text' => 'پاسخ',
                    'add_below' => 'comment',
                    'before'    => '',
                    'after'     => '',
                ]));
                ?>

            </div>

        </div>

    </li>

<?php
}


// فعال کردن پاسخ به نظرات
add_action('wp_enqueue_scripts', function () {
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
});

// اجباری کردن ورود کاربران برای ثبت نظر
add_filter('pre_option_comment_registration', '__return_true');
