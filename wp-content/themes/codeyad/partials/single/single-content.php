<?php


$categories = get_the_category();

$author = get_post_field('post_author', get_the_ID());
$prev_post = get_previous_post();
$next_post = get_next_post();

// echo '<pre>';
// var_dump(get_the_author());
// echo '</pre>';



?>



<div class="col-70">
    <div class="blog-details-wrap">
        <div class="blog-details-content">
            <div class="blog-details-content-top">
                <div class="d-flex gap-1">
                    <?php foreach ($categories as $category) : ?>
                        <a href="<?= esc_url(get_category_link($category->term_id)) ?>" class="post-tag">
                            <?= esc_html($category->name) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <h2 class="post-title bold-underline"><?= esc_html(get_the_title()) ?></h2>
                <div class="bd-content-inner">
                    <div class="blog-post-meta">
                        <ul class="list-wrap">

                            <li>
                                <i class="flaticon-user"></i>
                                توسط
                                <a href="<?= esc_url(get_author_posts_url($author)) ?>">
                                    <?= esc_html(get_the_author_meta('display_name', $author)) ?>
                                </a>
                            </li>


                            <li>
                                <i class="flaticon-calendar"></i>
                                <?= esc_html(get_the_date()) ?>
                            </li>

                            <li>
                                <i class="flaticon-history"></i>
                                <?= esc_html(calcReadingTime(get_the_content())) ?> دقیقه
                            </li>


                            <li><i class="flaticon-chat"></i><a href="blog-details.html"><?= get_comments_number() ?>
                        </ul>
                    </div>
                    <div class="blog-details-social">
                        <ul class="list-wrap">
                            <li><a href="blog-details.html#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="blog-details.html#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="blog-details.html#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="blog-details.html#"><i class="fab fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="blog-details-thumb">
                <img src="<?= esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')) ?>"
                    alt="<?= esc_html(get_the_title()) ?>">
            </div>
            <p><?= get_the_content() ?></p>
            <div class="blog-details-bottom">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="post-tags">
                            <h5 class="title">برچسب ها:</h5>
                            <ul class="list-wrap">
                                <li><a href="blog.html">طراحی هنری</a></li>
                                <li><a href="blog.html">ویدئو</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="post-share">
                            <h5 class="title">اشتراک گذاری:</h5>
                            <ul class="list-wrap">
                                <li><a href="blog-details.html#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="blog-details.html#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="blog-details.html#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="blog-details.html#"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="blog-details.html#"><i class="fab fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="author-wrap">
            <div class="author-thumb">
                <img src="<?= esc_url(get_avatar_url($author)) ?>"
                    alt="<?= esc_html(get_the_author_meta('display_name', $author)) ?>">
            </div>
            <div class="author-content">
                <h4 class="name"><?= esc_html(get_the_author_meta('display_name', $author)) ?></h4>
                <p><?= esc_html(get_the_author_meta('description', $author)) ?></p>
                <div class="author-social">
                    <ul class="list-wrap">
                        <li><a href="author.html#"><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href="author.html#"><i class="fab fa-twitter"></i></a></li>
                        <li><a href="author.html#"><i class="fab fa-instagram"></i></a></li>
                        <li><a href="author.html#"><i class="fab fa-linkedin-in"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="pev-next-post-wrap">
            <div class="row">


                <?php if ($prev_post): ?>
                    <div class="col-md-6">
                        <div class="post-item">
                            <div class="thumb">
                                <a href="<?= esc_url(get_permalink($prev_post->ID)) ?>">
                                    <?= get_the_post_thumbnail($prev_post->ID, 'medium') ?>
                                </a>
                            </div>
                            <div class="content">
                                <span>پست قبلی</span>
                                <h5 class="post-title">
                                    <a href="<?= esc_url(get_permalink($prev_post->ID)) ?>">
                                        <?= esc_html(get_the_title($prev_post->ID)) ?>
                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($next_post): ?>
                    <div class="col-md-6">
                        <div class="post-item next-post">
                            <div class="thumb">
                                <a href="<?= esc_url(get_permalink($next_post->ID)) ?>">
                                    <?= get_the_post_thumbnail($next_post->ID, 'medium') ?>
                                </a>
                            </div>
                            <div class="content">
                                <span>پست بعدی</span>
                                <h5 class="post-title">
                                    <a href="<?= esc_url(get_permalink($next_post->ID)) ?>">
                                        <?= esc_html(get_the_title($next_post->ID)) ?>
                                    </a>
                                </h5>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <?php comments_template(); ?>



    </div>
</div>