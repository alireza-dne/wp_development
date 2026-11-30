<?php
/*
Template Name: درباره ما
*/ ?>
<?php

$args = [
    'role__in'           => ['editor', 'administrator'],
    'has_published_posts' => true,
    'number'             => 15,
    'orderby'            => 'registered',
    'order'              => 'DESC',
];

$editors = new WP_User_Query($args);

// echo '<pre>';
// var_dump($editors->get_results());
// echo '</pre>';
?>


<?php get_header() ?>

<main>

    <!-- breadcrumb-area -->
    <div class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb-content">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= home_url() ?>">خانه</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= get_the_title() ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb-area-end -->

    <!-- about-area -->
    <section class="about-area pt-80 pb-80">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7 col-md-10 order-0 order-lg-2">
                    <div class="about-img">
                        <div class="left-img">
                            <img src="<?= ASSET . "zaira/assets/" ?>img/images/about_img01.jpg" alt="">
                            <img src="<?= ASSET . "zaira/assets/" ?>img/images/about_img02.jpg" alt="">
                        </div>
                        <div class="right-img">
                            <img src="<?= ASSET . "zaira/assets/" ?>img/images/about_img03.jpg" alt="">
                        </div>
                        <img src="<?= ASSET . "zaira/assets/" ?>img/images/about_shape.png" alt="" class="shape">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="about-content">
                        <?= get_the_content() ?>

                        <div class="view-all-btn">
                            <a href="<?= esc_url(home_url('contact-us')) ?>" class="btn btn-two link-btn">بیشتر بخوانید
                                <span class="svg-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 10 10" fill="none">
                                        <path
                                            d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z"
                                            fill="currentColor" />
                                        <path
                                            d="M1.07692 10L0 8.92308L7.38462 1.53846H0.769231V0H10V9.23077H8.46154V2.61538L1.07692 10Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->

    <!-- team-area -->
    <section class="team-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="section-title-five text-center mb-30">
                        <span class="sub-title">تیمی که داریم</span>
                        <h2 class="title">در مورد تیم پرانرژی ما</h2>
                        <p>به زودی با خبر های بهتری تیم بهتری میسازیم <br> اخیراً با انتشار دسک تاپ </p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">

                <?php foreach ($editors->get_results() as $editor): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-10">
                        <div class="team-item">
                            <div class="team-thumb">
                                <img src="<?= get_avatar_url($editor->ID) ?>"
                                    alt="<?= get_the_author_meta('display_name', $editor->ID) ?>">
                                <div class="team-social">
                                    <ul class="list-wrap">
                                        <li><a href="about.html#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="about.html#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="about.html#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="about.html#"><i class="fab fa-linkedin-in"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="team-content">
                                <h4 class="title"><?= get_the_author_meta('display_name', $editor->ID) ?></h4>
                                <span><?= get_the_author_meta('description', $editor->ID) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>


            </div>
        </div>
    </section>
    <!-- team-area-end -->

    <!-- newsletter-area -->
    <section class="newsletter-area-three">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="newsletter-wrap-three">
                        <div class="newsletter-content">
                            <h2 class="title">آخرین اخبار و به روز رسانی ما را دریافت کنید</h2>
                        </div>
                        <div class="newsletter-form">
                            <form action="about.html#">
                                <div class="form-grp">
                                    <input type="text" placeholder="نام">
                                </div>
                                <div class="form-grp">
                                    <input type="email" placeholder="ایمیل">
                                </div>
                                <button type="submit" class="btn">اکنون ارسال کنید</button>
                            </form>
                        </div>
                        <div class="newsletter-social">
                            <h4 class="title">ما را دنبال کنید:</h4>
                            <ul class="list-wrap">
                                <li><a href="about.html#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="about.html#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="about.html#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="about.html#"><i class="fab fa-linkedin-in"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- newsletter-area-end -->

</main>

<?php get_footer() ?>