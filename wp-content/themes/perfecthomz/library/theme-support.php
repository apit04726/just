<?php

function custom_theme_setup()
{
    add_theme_support("title-tag");
    add_theme_support("custom-logo");
    add_theme_support("post-thumbnails");
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'script',
            'style',
            'navigation-widgets',
        )
    );

    register_nav_menus(
        array(
            'Primary Menu' => __('Primary Menu', 'custom'),
            'Footer Menu' => __('Secondary Menu', 'custom'),
        )
    );
}

add_action("after_setup_theme", "custom_theme_setup");