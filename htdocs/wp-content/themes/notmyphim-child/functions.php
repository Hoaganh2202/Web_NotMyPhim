<?php
// Enqueue parent and child styles
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'astra-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_uri(), array('astra-style') );
});

add_action('astra_primary_navigation_after', function () {
    echo do_shortcode('[genre_dropdown_menu]');
});

?>

