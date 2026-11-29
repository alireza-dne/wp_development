<?php
if (post_password_required()) {
    return;
}
?>

<div class="comments-wrap">

    <h3 class="comments-wrap-title">
        <?= number_format_i18n(get_comments_number()) ?> نظر
    </h3>

    <div class="latest-comments">
        <ul class="list-wrap">

            <?php
            wp_list_comments([
                'style'       => 'ul',
                'type'        => 'comment',
                'avatar_size' => 70,
                'max_depth'   => 5,
                'callback'    => 'my_theme_comment_callback',
            ]);
            ?>

        </ul>
    </div>

</div>

<?php if (comments_open()): ?>

    <div class="comment-respond">

        <h3 class="comment-reply-title">ارسال نظر</h3>

        <?php if (is_user_logged_in()): ?>

            <?php
            comment_form([
                'title_reply'          => '',
                'label_submit'         => 'ارسال نظر',
                'class_form'           => 'comment-form',

                'comment_field'        => '
                    <div class="form-grp">
                        <textarea
                            name="comment"
                            placeholder="نظر خود را بنویسید..."
                            required
                        ></textarea>
                    </div>
                ',

                'submit_button'        => '
                    <button type="submit" class="btn btn-two">
                        ارسال نظر
                    </button>
                ',

                'logged_in_as'         => '',
                'comment_notes_before' => '',
                'comment_notes_after'  => '',
                'cancel_reply_link'    => 'لغو پاسخ',

                'fields'               => [],
            ]);
            ?>

        <?php else: ?>

            <p>
                برای ارسال نظر ابتدا باید وارد حساب کاربری خود شوید.
                <a href="<?= esc_url(wp_login_url(get_permalink())) ?>">
                    ورود به حساب کاربری
                </a>
            </p>

        <?php endif; ?>

    </div>

<?php endif; ?>