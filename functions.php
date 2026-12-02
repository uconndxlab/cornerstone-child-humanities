<?php

require_once 'inc/acf.php';

function link_parent_theme_style()
{
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'link_parent_theme_style');




/** version */
define('CORNERSTONE_CHILD_HUMANITIES', '1.1.0');




function sandc_titlebar_register( $wp_customize ){
    
	
	// Add color options
	$wp_customize->add_setting( 'themeColor', //Give it a SERIALIZED name (so all theme settings can live under one db record)
		array(
			'default' => 'bs-color-husky-blue', //Default setting/value to save
			'type' => 'theme_mod', //Is this an 'option' or a 'theme_mod'?
			'capability' => 'edit_theme_options', //Optional. Special permissions for accessing this setting.
			'transport' => 'refresh'
			)
		);
	$wp_customize->add_control('themeColor', array(
        'type' => 'radio',
        'label' => 'Accent Color',
        'section' => 'colors',
        'choices' => array(
			'bs-color-husky-blue' => 'Husky Blue',
			//'bs-color-royal-blue' => 'Royal Blue',
			'bs-color-imperial-purple' => 'Imperial Purple',
			'bs-color-pumpkin-orange' => 'Pumpkin Orange',
            'bs-color-emerald-green' => 'Emerald Green',
            'bs-color-ruby-red' => 'Ruby Red'
            
        	)
    	)
	);
	
	
	 // Add font options
	$wp_customize->add_section( 'fontStyle', array(
	  'title' => __( 'Font Style' ),
	  'description' => __( 'Select from pre-defined font combinations' ),
	  'panel' => '', // Not typically needed.
	  'priority' => 41,
	  'capability' => 'edit_theme_options',
	  'theme_supports' => '', // Rarely needed.
	) );
	
	$wp_customize->add_setting( 'fontSelect', //Give it a SERIALIZED name (so all theme settings can live under one db record)
		array(
			'default' => 'bs-font-sans', //Default setting/value to save
			'type' => 'theme_mod', //Is this an 'option' or a 'theme_mod'?
			'capability' => 'edit_theme_options', //Optional. Special permissions for accessing this setting.
			'transport' => 'refresh'
			)
		);
	$wp_customize->add_control('fontSelect', array(
        'type' => 'radio',
        'label' => '',
        'section' => 'fontStyle',
        'choices' => array(
			'bs-font-sans' => 'UConn Brand Standard',
            'bs-font-plex' => 'Plex', 
			'bs-font-serif' => 'Newsworthy',
            'bs-font-book' => 'Book',
            'bs-font-compressed' => 'Compressed' 
        	)
    	)
	);
}
add_action( 'customize_register', 'sandc_titlebar_register' , 34);


function beecher_stowe_scripts() {
	wp_enqueue_script( 'bs-js', get_stylesheet_directory_uri() . '/js/custom.js', array( 'jquery' ));	
	$stylesheet = get_theme_mod('themeColor');
	if( $stylesheet ){
		wp_enqueue_style( $stylesheet, get_stylesheet_directory_uri() . '/css/'.$stylesheet.'.css', array('cs-style') );
	} else {
		wp_enqueue_style( 'bs-husky-blue', get_stylesheet_directory_uri() . '/css/bs-color-husky-blue.css', array('cs-style') );
	}
	
	$stylesheet = get_theme_mod('fontSelect');
	if( $stylesheet ){
		wp_enqueue_style( $stylesheet, get_stylesheet_directory_uri() . '/css/'.$stylesheet.'.css', array('cs-style') );
	} else {
		wp_enqueue_style( 'bs-sans', get_stylesheet_directory_uri() . '/css/bs-font-sans.css', array('cs-style') );
	}
}

add_action( 'wp_enqueue_scripts', 'beecher_stowe_scripts', 50);

// enqueue scripts htmx cdn
add_action('wp_enqueue_scripts', 'conerstone_child_humanities_enqueue_scripts');

function conerstone_child_humanities_enqueue_scripts()
{
    wp_enqueue_script('htmx', 'https://unpkg.com/htmx.org/dist/htmx.min.js', array(), CORNERSTONE_CHILD_HUMANITIES, true);
}


/**
 * Humanities Archive
 */

define('HUMANITIES_VERSION', '1.0.0');
define('HUMANITIES_DIR', get_stylesheet_directory());
define('HUMANITIES_URI', get_stylesheet_directory_uri());

/**
 * Archive functionality
 */

require_once HUMANITIES_DIR . '/inc/permissions.php';
require_once HUMANITIES_DIR . '/inc/archive-queries.php';
require_once HUMANITIES_DIR . '/inc/shortcodes.php';
require_once HUMANITIES_DIR . '/inc/archive-forms.php';

/**
 * Archive styles and scripts
 */

function humanities_enqueue_assets() {

  // Public archive, essay detail, and management pages.
  if (
    is_page('browse-archive') ||
    is_singular('essay') ||
    is_page('manage-archive')
  ) {
    wp_enqueue_style(
      'humanities-archive',
      HUMANITIES_URI . '/assets/css/archive.css',
      [],
      filemtime(
        HUMANITIES_DIR . '/assets/css/archive.css'
      )
    );
  }

  // Archive listing and search.
  if (is_page('browse-archive')) {
    wp_enqueue_script(
      'humanities-archive-list',
      HUMANITIES_URI . '/assets/js/archive-list.js',
      [],
      filemtime(
        HUMANITIES_DIR . '/assets/js/archive-list.js'
      ),
      true
    );
  }

  // Archive management.
  if (is_page('manage-archive')) {
    wp_enqueue_style(
      'humanities-management',
      HUMANITIES_URI . '/assets/css/management.css',
      ['humanities-archive'],
      filemtime(
        HUMANITIES_DIR . '/assets/css/management.css'
      )
    );
  }

  if(is_singular('essay')) {
    wp_enqueue_script(
      'humanities-single-essay',
      HUMANITIES_URI . '/assets/js/single-essay.js',
      [],
      filemtime(HUMANITIES_DIR . '/assets/js/single-essay.js'),
      true
    );
  }
}

add_action(
  'wp_enqueue_scripts',
  'humanities_enqueue_assets',
  100
);

