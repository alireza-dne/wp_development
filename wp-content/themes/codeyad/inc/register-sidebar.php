<?php

require_once INC . 'Widget/SearchWidget.php';
require_once INC . 'Widget/HotCategoriesWidget.php';
require_once INC . 'Widget/RecentPostsWidget.php';
require_once INC . 'Widget/SocialLinksWidget.php';
require_once INC . 'Widget/NewsletterWidget.php';

add_action("widgets_init", "cyRegisterSidebar");


function cyRegisterSidebar()
{
    register_sidebar([
        'name' => 'single-post',
        'id' => 'single-post-id',
    ]);

    register_sidebar([
        'name' => 'index',
        'id' => 'index-id',
    ]);

    register_widget(SearchWidget::class);
    register_widget(HotCategoriesWidget::class);
    register_widget(RecentPostsWidget::class);
    register_widget(SocialLinksWidget::class);
    register_widget(NewsletterWidget::class);
}
