<?php

function child_enqueue_styles() {

	wp_enqueue_style( 'astra-child-theme-css', get_stylesheet_directory_uri() . '/style.css', array('astra-theme-css'), CHILD_THEME_ASTRA_CHILD_VERSION, 'all' );

	wp_enqueue_script('slick-scripts', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), '1.8.1', true);
	wp_enqueue_style('slick-styles', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), '1.8.1');

    wp_enqueue_script('custom-scripts', get_stylesheet_directory_uri() . '/js/scripts.js', array('jquery'), '1.0', true);
    
	wp_register_style('fontawesome-styles', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');
	wp_enqueue_style('fontawesome-styles');
}
add_action( 'wp_enqueue_scripts', 'child_enqueue_styles', 15 );

function hero_carousel_shortcode( $atts ) {

	$atts = shortcode_atts( array(
		'autoplay'       => 'true',
		'autoplay_speed' => '10000',
	), $atts, 'hero_carousel' );

	ob_start();
    include get_stylesheet_directory() . '/shortcodes/hero-carousel.php';
    // include get_stylesheet_directory() . '/shortcodes/hero-carousel-copy-static.php';
	return ob_get_clean();
}
add_shortcode( 'hero_carousel', 'hero_carousel_shortcode' );