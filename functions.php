<?php
/**
 * frag functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package frag
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}


use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action( 'carbon_fields_register_fields', 'crb_attach_theme_options' );
function crb_attach_theme_options() {

    Container::make('post_meta', 'Налаштування')
    	->show_on_post_type( 'product' )

    	->add_tab('Відгуки', array(

	        Field::make( 'complex', 'pro-reviews', 'Відгуки' )

	            ->add_fields( array(

	                    Field::make( 'text', 'author', 'Автор' ),                    
	                    Field::make( 'textarea', 'desc', 'Текст' ),
	                    Field::make( 'date', 'date', 'Дата публікації' ),
	                    Field::make( 'text', 'rate', 'Оцінка (0-5)' )

	                )

	            )

	    ))

    	->add_tab('Сертифікати', array(

	        Field::make( 'complex', 'pro-cert', 'Сертифікати' )

	            ->add_fields( array(

	                    Field::make( 'image', 'img', 'Зображення' )
	                    	->set_value_type( 'url' )

	                )

	            )

	    ));
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function frag_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on frag, use a find and replace
		* to change 'frag' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'frag', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'header' => esc_html__( 'Header', 'frag' ),
			'header-products' => esc_html__( 'Header Products', 'frag' ),
			'footer-1' => esc_html__( 'Footer-1', 'frag' ),
			'footer-2' => esc_html__( 'Footer-2', 'frag' ),
			'footer-3' => esc_html__( 'Footer-3', 'frag' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'frag_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'frag_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function frag_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'frag_content_width', 640 );
}
add_action( 'after_setup_theme', 'frag_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function frag_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'frag' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'frag' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'frag_widgets_init' );

# Scripts and Styles
require_once get_template_directory() . '/inc/scripts.php';

add_action('wp_ajax_nopriv_productReviewHandling', 'productReviewHandling');
add_action('wp_ajax_productReviewHandling', 'productReviewHandling');

function productReviewHandling() 
{
	if( isset( $_POST['rate'] ) && isset( $_POST['page_id'] ) )
	{
		$reviews = carbon_get_post_meta( $_POST['page_id'], 'pro-reviews' );
		
		$reviews[] = array(
			'_type' => '_',
			'author' => $_POST['name'],
			'desc' => $_POST['comment'],
			'date' => date('Y-m-d'),
			'rate' => $_POST['rate']
		);

		carbon_set_post_meta( $_POST['page_id'], 'pro-reviews', $reviews);
	}
}