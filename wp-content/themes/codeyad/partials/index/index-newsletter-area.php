    <section class="newsletter-area-three">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="newsletter-wrap-three">
                        <div class="newsletter-content">
                            <h2 class="title">بروزرسانی های جدید را دریافت کنید !</h2>
                        </div>
                        <div class="newsletter-form">
                            <form action="index-3.html#">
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
                                <?php
                                $social_options = get_option('cy_theme_socials', []);
                                $socials = $social_options['social_links'] ?? [];
                                if (!empty($socials)) :
                                    foreach ($socials as $social) :
                                        $icon = $social['icon_class'] ?? '';
                                        $name = $social['name'] ?? '';
                                        $url  = $social['url'] ?? '';
                                        if (empty($icon) || empty($name) || empty($url)) {
                                            continue;
                                        }

                                ?>
                                <li>
                                    <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                                        <i class="<?php echo esc_attr($icon); ?>"></i>

                                    </a>
                                </li>
                                <?php
                                    endforeach;
                                endif;

                                ?>


                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>