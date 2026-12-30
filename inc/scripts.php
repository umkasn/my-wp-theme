<?php

/**
 * Enqueue scripts and styles.
 */
function frag_scripts() {
	wp_enqueue_style( 'frag-photoswipe', get_template_directory_uri() . '/libs/photoswipe/photoswipe.css', array(), _S_VERSION );
	wp_enqueue_style( 'frag-normalize', get_template_directory_uri() . '/css/normalize.min.css', array(), _S_VERSION );
	wp_enqueue_style( 'frag-bootstrap-grid', get_template_directory_uri() . '/css/bootstrap-grid.min.css', array(), _S_VERSION );
	wp_enqueue_style( 'frag-slick', get_template_directory_uri() . '/libs/slick/slick.css', array(), _S_VERSION );
	wp_enqueue_style( 'frag-slick-theme', get_template_directory_uri() . '/libs/slick/slick-theme.css', array(), _S_VERSION );

	wp_enqueue_style( 'frag-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'frag-style', 'rtl', 'replace' );

	wp_deregister_script( 'jquery' );
	wp_register_script( 'jquery', get_template_directory_uri() . '/libs/jquery/jquery.min.js', false, null, false );
	wp_enqueue_script( 'jquery' );

	wp_enqueue_script( 'frag-mask', get_template_directory_uri() . '/libs/jquery/jquery.mask.min.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'frag-mask', get_template_directory_uri() . '/libs/jquery/jquery.detect_swipe.min.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'frag-notiflix', get_template_directory_uri() . '/libs/notiflix/notiflix-notify-aio-3.2.5.min.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'frag-slick', get_template_directory_uri() . '/libs/slick/slick.min.js', array('jquery'), _S_VERSION, true );
	wp_enqueue_script( 'frag-photoswipe', get_template_directory_uri() . '/libs/photoswipe/photoswipe.umd.min.js', array(), _S_VERSION, false );
	wp_enqueue_script( 'frag-photoswipe-lightbox', get_template_directory_uri() . '/libs/photoswipe/photoswipe-lightbox.umd.min.js', array(), _S_VERSION, false );
	wp_enqueue_script( 'frag-main', get_template_directory_uri() . '/js/main.js', array('jquery'), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'frag_scripts' );