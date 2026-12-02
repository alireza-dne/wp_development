<?php
/*
Template Name: تماس با ما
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


$contact = get_option('cy_theme_contact', []);

$address = $contact['address'] ?? '';
$email   = $contact['email'] ?? '';
$phone   = $contact['phone'] ?? '';
$mobile  = $contact['mobile'] ?? '';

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

    <!-- contact-area -->
    <section class="contact-area pt-80 pb-50">
        <div class="container">
            <div class="contact-info-wrap">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-6">
                        <div class="contact-info-item">
                            <div class="icon">
                                <img src="<?= ASSET . "zaira/assets/" ?>img/icon/contact_icon01.svg" alt="">
                            </div>
                            <div class="content">
                                <h5 class="title">محل</h5>
                                <p><?php echo nl2br(esc_html($address)); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6">
                        <div class="contact-info-item">
                            <div class="icon">
                                <img src="<?= ASSET . "zaira/assets/" ?>img/icon/contact_icon02.svg" alt="">
                            </div>
                            <div class="content">
                                <h5 class="title">پست الکترونیک</h5>
                                <p><a href="mailto:<?php echo esc_attr($email); ?>">
                                        <?php echo esc_html($email); ?>
                                    </a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6">
                        <div class="contact-info-item">
                            <div class="icon">
                                <img src="<?= ASSET . "zaira/assets/" ?>img/icon/contact_icon03.svg" alt="">
                            </div>
                            <div class="content">
                                <h5 class="title">تلفن</h5>
                                <p><a href="tel:<?php echo esc_attr($phone); ?>">
                                        <?php echo esc_html($phone); ?>
                                    </a>

                                    <a href="tel:<?php echo esc_attr($mobile); ?>">
                                        <?php echo esc_html($mobile); ?>
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-10">
                    <div class="contact-img">
                        <img src="<?= get_the_post_thumbnail_url() ?>" alt="<?= get_the_title() ?>">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-form">
                        <p><?= get_the_content() ?></p>

                        <form id="contact-form" action="" method="POST">

                            <?php wp_nonce_field('cy_submit_message', 'nonce'); ?>

                            <div class="form-message" role="status" aria-live="polite"></div>

                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-grp">
                                        <input type="text" name="name" placeholder="نام *" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-grp">
                                        <input type="email" name="email" placeholder="پست الکترونیک *" required>
                                    </div>
                                </div>

                            </div>

                            <div class="form-grp">
                                <input type="tel" name="phone" placeholder="تلفن *" required>
                            </div>

                            <div class="form-grp">
                                <textarea name="message" placeholder="پیام *" required></textarea>
                            </div>

                            <button type="submit" class="btn btn-two">
                                اکنون ارسال کنید
                            </button>

                        </form>

                        <p class="ajax-response mb-0"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- contact-area-end -->

    <!-- contact-map -->
    <div class="contact-map">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3152.332792000835!2d144.96011341744386!3d-37.805673299999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad65d4c2b349649%3A0xb6899234e561db11!2sEnvato!5e0!3m2!1sen!2sbd!4v1685027435635!5m2!1sen!2sbd"
            allowfullscreen loading="lazy"></iframe>
    </div>
    <!-- contact-map-end -->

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
                            <form action="contact.html#">
                                <div class="form-grp">
                                    <input type="text" placeholder="نام">
                                </div>
                                <div class="form-grp">
                                    <input type="email" placeholder="پست الکترونیک">
                                </div>
                                <button type="submit" class="btn">اکنون ارسال کنید</button>
                            </form>
                        </div>
                        <div class="newsletter-social">
                            <h4 class="title">ما را دنبال کنید:</h4>
                            <ul class="list-wrap">
                                <li><a href="contact.html#"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="contact.html#"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="contact.html#"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="contact.html#"><i class="fab fa-linkedin-in"></i></a></li>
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