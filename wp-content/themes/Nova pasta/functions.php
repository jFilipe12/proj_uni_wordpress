<?php

function load_stylesheets(){
	
	wp_register_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css', array(), false, 'all');
	wp_enqueue_style('bootstrap');
	
	wp_register_style('style', get_template_directory_uri() . '/style.css', array(), false, 'all');
	wp_enqueue_style('style');	
}
add_action('wp_enqueue_scripts', 'load_stylesheets');

function loadjs(){
	
	wp_enqueue_script('jquery');
	wp_register_script('bootstrapjs', get_template_directory_uri() . '/js/bootstrap.min.js', 'jquery', false, true);
	wp_enqueue_script('bootstrapjs');		
}
add_action('wp_enqueue_scripts', 'loadjs');

add_theme_support('menus');

add_theme_support('post-thumbnails');

register_nav_menus(

	array(
			
		'top-menu' => __('Top Menu'),
		'menu-uni' => __('Menu_Uni'),
		'footer-menu' => __('Footer Menu')
	)
);

add_image_size('smallest', 180, 120, true);
add_image_size('largest', 800, 800, true);

function widgets(){
	
	register_sidebar( array(
		'name' => 'Sidebar',
		'id' => 'sidebar1',
		'before_widget' => '<div class="widget-item">',
		'after_widget' => '</div>'
	));	
	register_sidebar( array(
		'name' => 'Sidebar 2',
		'id' => 'sidebar2',
		'before_widget' => '<div class="widget-item">',
		'after_widget' => '</div>'
	));	
	register_sidebar( array(
		'name' => 'Footer 1',
		'id' => 'footer1',
		'before_widget' => '<div class="widget-item">',
		'after_widget' => '</div>'
	));	
	register_sidebar( array(
		'name' => 'Footer 2',
		'id' => 'footer2',
		'before_widget' => '<div class="widget-item">',
		'after_widget' => '</div>'
	));	
}
add_action('widgets_init', 'widgets');

?>
