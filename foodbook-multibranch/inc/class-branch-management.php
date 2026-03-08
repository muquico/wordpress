<?php
namespace FoodBook;
/**
 *
 * @package     FoodBook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 */

class Branch_Management {

	function __construct() {

		$options = get_option('foodbook_options');

		if( !empty( $options['brunch-type'] ) && $options['brunch-type'] == 'multi' ) {
			add_action( 'init', [ $this, 'create_branch_post_type'] );
			add_filter( 'enter_title_here', [$this, 'change_post_title_placeholder'] );
		}

	}

	public function create_branch_post_type() {

		$labels = array(
	        'name'                  => esc_html__( 'Branches', 'foodbook' ),
	        'singular_name'         => esc_html__( 'Branch', 'foodbook' ),
	        'menu_name'             => esc_html__( 'Branches', 'foodbook' ),
	        'name_admin_bar'        => esc_html__( 'Branch', 'foodbook' ),
	        'add_new_item'          => esc_html__( 'Add New Branch', 'foodbook' ),
        	'new_item'              => esc_html__( 'New Branch', 'foodbook' ),
        	'edit_item'             => esc_html__( 'Edit Branch', 'foodbook' ),
        	'view_item'             => esc_html__( 'View Branch', 'foodbook' ),
        	'all_items'             => esc_html__( 'All Branches', 'foodbook' ),
	    );
	 
	    $args = array(
	        'labels'             => $labels,
	        'public'             => true,
	        'publicly_queryable' => true,
	        'show_ui'            => true,
	        'show_in_menu'       => false,
	        'query_var'          => true,
	        'rewrite'            => array( 'slug' => 'branches' ),
	        'capability_type'    => 'post',
	        'has_archive'        => true,
	        'hierarchical'       => false,
	        'supports'           => array( 'title' ),
	    );
	 
	    register_post_type( 'branches', $args );

	}

	function change_post_title_placeholder( $title ) {

     $screen = get_current_screen();
  
     if  ( 'branches' == $screen->post_type ) {
         $title = esc_html__( 'Enter Branch Name', 'foodbook' );
     }
  
     return $title;

	}
	
}

// Init Branch_Management
new Branch_Management();
