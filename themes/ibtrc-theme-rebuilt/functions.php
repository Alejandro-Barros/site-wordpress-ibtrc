
<?php

function ibtrc_theme_setup(){

add_theme_support('title-tag');
add_theme_support('post-thumbnails');

register_nav_menus([
'primary' => 'Menu Principal'
]);

}

add_action('after_setup_theme','ibtrc_theme_setup');

function ibtrc_assets(){

wp_enqueue_style('ibtrc-style', get_stylesheet_uri());

}

add_action('wp_enqueue_scripts','ibtrc_assets');
