<?php
namespace FoodBook;

/**
 * foodbook admin class
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

if( !class_exists('Admin_Menu') ) {
	class Admin_Menu {

		private static $getPermission;
		private static $instance = null;

		function __construct() {
			self::$getPermission = foodbookgetG();
			add_action( 'admin_menu', array( __CLASS__, 'admin_menu_page' ) );
			add_action( 'admin_init', array( __CLASS__, 'page_settings_init' ) );
				
		}
		

		public static function getInstance() {
			if( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		public static function admin_menu_page() {
			self::check_foodbook_lite_plugin() ;
			/*if( !self::$getPermission ) {
				return;
			}
			*/
			// add top level menu page
			add_menu_page(
				esc_html__( 'Foodbook Settings', 'foodbook' ),
				esc_html__( 'Foodbook', 'foodbook' ),
				'manage_options',
				'foodbook',
				array( __CLASS__, 'admin_view' )
			);
			add_submenu_page( 'foodbook', esc_html__( 'Foodbook Settings', 'foodbook' ), esc_html__( 'Settings', 'foodbook' ),'manage_options', 'foodbook');
			do_action('foodbook_admin_menu');
			add_submenu_page(
		        'foodbook',
		        esc_html__( 'Order Manage', 'foodbook' ), //page title
		        esc_html__( 'Orders', 'foodbook' ), //menu title
		        'manage_options', //capability,
		        'foodbook-branch-order',//menu slug
		        array( __CLASS__, 'branch_order_submenu_page' ) //callback function
		    );
		}
		public static function  check_foodbook_lite_plugin() {
			if ( !foodbook_is_dependecy_active()) {				// Add an admin notice
			
				add_action( 'admin_notices', array(  __CLASS__, 'foodbook_lite_admin_notice' ) );

				return false;
			}
			return true;
		}
		public static function foodbook_lite_admin_notice() {

			if (!current_user_can('manage_options')) {
				return;
			}
			
			$is_installed = foodbook_is_dependecy_installed();
			$is_active = foodbook_is_dependecy_active();
			$activation_url = admin_url('admin.php?page=foodbook');
			?>
				<div class="notice notice-warning is-dismissible fb-notice" >
					
						<?php if (!$is_installed): ?>
							<p><?php _e('FoodBook Version 4.6.0 and later versions require the plugin <a href="https://wordpress.org/plugins/foodbook-light-online-food-ordering-system/">FoodBook Lite - Online Food Ordering System</a> to be installed and activated.', 'foodbook'); ?></p>

							<p style=""><a  href="<?php echo esc_url($activation_url); ?>" class="button button-primary" style="text-decoration: none;"><?php _e('Install FoodBook Lite', 'foodbook'); ?></a></p>
						<?php elseif (!$is_active): ?>
							<p><?php _e('FoodBook Lite - Online Food Ordering System is not active. ', 'foodbook'); ?></p>
							<p><a href="<?php echo esc_url($activation_url); ?>" class="button button-primary"><?php _e('Activate FoodBook Lite', 'foodbook'); ?></a></p>
						<?php endif; ?>
					
				</div>
			<?php
		
		}
		public static function admin_view() {
			$Admin_Templates = new Admin_Templates_Map();
			$Admin_Templates->admin_page_init();
		}
		public static function page_settings_init() {
			register_setting(
	            'foodbook_settings_option_group', // Option group
	            'foodbook_options' // Option name
	        );  
		}

		public static function branch_order_submenu_page() {
			// 
			$obj = new Admin_Sub_Menu_Templates();
			$obj->admin_branches_manage();
		}

	}

	Admin_Menu::getInstance();
}