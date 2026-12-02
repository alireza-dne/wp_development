<?php

class SocialLinksWidget extends WP_Widget
{
    public function __construct()
    {
        parent::__construct(
            'cy_social_links_widget',
            'شبکه های اجتماعی کدیاد',
            [
                'description' => 'نمایش لینک شبکه های اجتماعی'
            ]
        );
    }

    private function networks()
    {
        return [
            'facebook' => [
                'label' => 'فیس بوک',
                'icon'  => 'fab fa-facebook-f'
            ],
            'twitter' => [
                'label' => 'توییتر',
                'icon'  => 'fab fa-twitter'
            ],
            'instagram' => [
                'label' => 'اینستاگرام',
                'icon'  => 'fab fa-instagram'
            ],
            'youtube' => [
                'label' => 'یوتیوب',
                'icon'  => 'fab fa-youtube'
            ],
            'linkedin' => [
                'label' => 'لینکدین',
                'icon'  => 'fab fa-linkedin-in'
            ],
            'pinterest' => [
                'label' => 'پانترست',
                'icon'  => 'fab fa-pinterest-p'
            ],
        ];
    }

    public function widget($args, $instance)
    {
        $title = !empty($instance['title'])
            ? $instance['title']
            : 'مشترک و پیروان';

        $networks = $this->networks();

        $social_links = [];

        foreach ($networks as $key => $network) {
            if (!empty($instance[$key])) {
                $social_links[$key] = $network;
                $social_links[$key]['url'] = $instance[$key];
            }
        }

        if (empty($social_links)) {
            return;
        }

        echo $args['before_widget'];
?>

        <div class="sidebar-widget sidebar-widget-two mt-5">

            <div class="widget-title mb-25">
                <h2 class="title">
                    <?php echo esc_html($title); ?>
                </h2>

                <div class="section-title-line"></div>
            </div>

            <div class="sidebar-social-wrap">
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
                                    <?php echo esc_html($name); ?>

                                </a>
                            </li>
                    <?php
                        endforeach;
                    endif;

                    ?>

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
            : 'مشترک و پیروان';
    ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                عنوان ویجت:
            </label>

            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text"
                value="<?php echo esc_attr($title); ?>">
        </p>

        <hr>

        <?php foreach ($this->networks() as $key => $network) : ?>

            <p>
                <label for="<?php echo esc_attr($this->get_field_id($key)); ?>">
                    لینک <?php echo esc_html($network['label']); ?>:
                </label>

                <input class="widefat" id="<?php echo esc_attr($this->get_field_id($key)); ?>"
                    name="<?php echo esc_attr($this->get_field_name($key)); ?>" type="url" placeholder="https://example.com"
                    value="<?php echo esc_attr($instance[$key] ?? ''); ?>">
            </p>

<?php endforeach;
    }

    public function update($new_instance, $old_instance)
    {
        $instance = [];

        $instance['title'] = sanitize_text_field(
            $new_instance['title'] ?? ''
        );

        foreach ($this->networks() as $key => $network) {
            $instance[$key] = esc_url_raw(
                $new_instance[$key] ?? ''
            );
        }

        return $instance;
    }
}
