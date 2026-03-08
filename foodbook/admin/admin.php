<?php
namespace FoodBook;
/**
 * FoodBook admin class
 *
 * @package     FoodBook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

if( !class_exists('Admin') ) {
	class Admin {

		private static $instance = null;

		function __construct() {
			
			add_action( 'admin_enqueue_scripts', [ __CLASS__, 'admin_scripts' ] );
			self::include_file();
			
			// Include Order Reminders activation script
			require_once FOODBOOK_DIR_ADMIN . 'activate-order-reminders.php';
		}
		public static function getInstance() {

			if( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}
		public static function admin_scripts( $hooks ) {
			
			wp_enqueue_style( 'foodbook-admin-notice',trailingslashit(plugin_dir_url( __FILE__ )). 'assets/foodbook-admin-notice.css', array(), '1.0.0', false );
			wp_enqueue_script('foodbook-dependency-install',  trailingslashit(plugin_dir_url( __FILE__ )). 'assets/dependency-install.js', array('jquery'), null, true);
		
			wp_localize_script(
				'foodbook-dependency-install', 
				'dependencyInstallObj', 
				array(
					'ajaxurl'                      => admin_url('admin-ajax.php'),
					'get_text'                     => array(
						'installing'                => isset($getText['installing']) ? $getText['installing'] : esc_html__( 'Installing', 'foodbook' ),
						'activating'                => isset($getText['activating']) ? $getText['activating'] : esc_html__( 'Activating', 'foodbook' ),
						'try_again'                 => isset($getText['try_again']) ? $getText['try_again'] : esc_html__( 'Try Again', 'foodbook' ),
						'activate_plugin'           => isset($getText['activate_plugin']) ? $getText['activate_plugin'] : esc_html__( 'Activate Plugin', 'foodbook' ),
						'installation_failed'       => isset($getText['installation_failed']) ? $getText['installation_failed'] : esc_html__( 'Installation Failed', 'foodbook' ),
						'an_unexpected_error_occurred' => isset($getText['an_unexpected_error_occurred']) ? $getText['an_unexpected_error_occurred'] : esc_html__( 'An unexpected error occurred', 'foodbook' ),
					),
					'dependency_install_nonce'     => wp_create_nonce('dependency_install_nonce'),
				) 
			);
			
			if( $hooks != 'toplevel_page_foodbook' && $hooks != 'foodbook_page_foodbook-branch-order' && get_post_type() != 'branches' && $hooks != 'foodbook_page_foodbook-report-page' ) {
				return;
			}


			$getText = \Foodbook\Inc\Text::getText();
			$getDateFormat = get_option('date_format');
			$pluginDirUrl = plugin_dir_url( __FILE__ );
			// WP Admin branch order page
			$isBranchOrder = false;
			$getAdminSlug = strstr( $hooks, 'foodbook-branch-order' );
			
			if( $getAdminSlug == 'foodbook-branch-order' ) {
				$isBranchOrder = true;
			}

			$options = get_option('foodbook_options');

			$delay_time = !empty( $options['page-autoreload'] ) ? $options['page-autoreload'] : '6';
			$audioLoop            = !empty( $options['audio-loop'] ) ? $options['audio-loop'] : 'no';
    		$notificationAudio    = !empty( $options['notification-audio'] ) ? $options['notification-audio'] : FOODBOOK_DIR_URL.'assets/the-little-dwarf-498.mp3';
    		$locationType = !empty( $options['location_type'] ) ? $options['location_type'] : '';
			$timeFormat           = !empty( $options['delivery-time-format'] ) ? $options['delivery-time-format'] : '12';
			

			// 
			wp_enqueue_media();
			// Add the color picker css file       
        	wp_enqueue_style( 'wp-color-picker' );

        	if( !empty( $options['location_type'] ) && 'address' == $options['location_type'] ) {

        		if( $hooks == 'toplevel_page_foodbook' || $hooks == 'post.php' || $hooks == 'post-new.php' ) {

		        wp_enqueue_script( 'googleapis-place','//maps.googleapis.com/maps/api/js?key='.\FoodBook\Inc\Google_API::getApiKey().'&callback=initMap&libraries=places&v=weekly', array('location'), '1.0.0', true );
		        wp_enqueue_script( 'location', FOODBOOK_DIR_URL.'assets/js/location.js', array('jquery' ), '1.0.0', true );

		        }

		    }

			wp_enqueue_style( 'datatables-admin', $pluginDirUrl. 'assets/datatables.css', array(), '1.0.0', false );
			wp_enqueue_style( 'font-awesome', $pluginDirUrl. 'assets/font-awesome.min.css', array(), '5.13.0', false );
			wp_enqueue_style( 'mdtimepicker', $pluginDirUrl. 'assets/mdtimepicker.css', array(), '1.0.0', false );
			wp_enqueue_style( 'foodbook-admin', $pluginDirUrl. 'assets/admin.css', array(), '1.0.0', false );
			$fbm_modern_css_path = FOODBOOK_DIR_PATH . 'admin/assets/branch-manager-modern.css';
			$fbm_modern_css_ver = file_exists($fbm_modern_css_path) ? filemtime($fbm_modern_css_path) : '2.0.0';
			wp_enqueue_style( 'foodbook-admin-modern', $pluginDirUrl. 'assets/branch-manager-modern.css', array('foodbook-admin'), $fbm_modern_css_ver, false );
			wp_enqueue_script( 'foodbook-print', $pluginDirUrl. 'assets/jQuery.print.js', array( 'jquery' ), '1.0.0', true );
			wp_enqueue_script( 'mdtimepicker', $pluginDirUrl. 'assets/mdtimepicker.min.js', array( 'jquery' ), '1.0.0', true );
			wp_enqueue_script( 'datatables-admin', $pluginDirUrl. 'assets/datatables.js', array( 'jquery' ), '1.0.0', true );
			$fbm_admin_js_path = FOODBOOK_DIR_PATH . 'admin/assets/admin.js';
			$fbm_admin_js_ver = file_exists($fbm_admin_js_path) ? filemtime($fbm_admin_js_path) : '1.0.0';
			wp_enqueue_script( 'foodbook-admin', $pluginDirUrl. 'assets/admin.js', array('jquery', 'wp-util', 'underscore', 'jquery-ui-datepicker', 'wp-color-picker', 'heartbeat' ), $fbm_admin_js_ver, true );
			$fbm_functions_js_path = FOODBOOK_DIR_PATH . 'admin/assets/admin-functions.js';
			$fbm_functions_js_ver = file_exists($fbm_functions_js_path) ? filemtime($fbm_functions_js_path) : '2.0.0';
			wp_enqueue_script( 'foodbook-admin-functions', $pluginDirUrl. 'assets/admin-functions.js', array('jquery', 'foodbook-admin'), $fbm_functions_js_ver, true );
			
			do_action( 'foodbook_admin_after_enqueue_script' );

			wp_localize_script(
				'foodbook-admin', 
				'adminFoodbookobj', 
				array(
					"ajaxurl"			=> admin_url('admin-ajax.php'),
                    "ajaxSecurity"      => wp_create_nonce('foodbook_ajax_security'),
					'foodbook_admin' 	=> [],
					"currency"			=> get_woocommerce_currency_symbol(),
					'datepicker_format' => foodbook_datepicker_format( esc_html( $getDateFormat ) ),
					"currency_pos"		=> get_option( 'woocommerce_currency_pos' ),
					"is_branch_order"	=> $isBranchOrder,
					"order_notification_delay_time" => $delay_time,
					'noti_audio_loop'       => $audioLoop,
            		'notification_audio'    => $notificationAudio,
					'get_text'              => $getText,
					'location_type'			=> esc_html( $locationType ),
					'time_format' => $timeFormat,
					'branch_delivery_boys'      => get_branch_delivery_boys()  ,
					'dependency_install_nonce' => wp_create_nonce('dependency_install_nonce'),
					
				) 
			);

			if( $hooks == 'foodbook_page_foodbook-report-page' ){
				wp_enqueue_script( 'foodbook-moment-js', FOODBOOK_DIR_URL . 'assets/js/moment.min.js', array( 'jquery' ), '2.29.1', true );

				// Enqueue Date Range Picker CSS
				wp_enqueue_style( 'foodbook-daterangepicker-style', FOODBOOK_DIR_URL . 'assets/css/daterangepicker.css', array(), '3.14.1', 'all' );
			
				// Enqueue Date Range Picker JS, with Moment.js as a dependency
				wp_enqueue_script( 'foodbook-daterangepicker-js', FOODBOOK_DIR_URL . 'assets/js/daterangepicker.min.js', array( 'foodbook-moment-js', 'jquery' ), '3.14.1', true );
			
				wp_enqueue_style( 'foodbook-report-style', $pluginDirUrl. 'assets/foodbook-report.css', array(), '1.0.0', false );
				
			
				
			}
			
			
		}
		public static function include_file() {

			if( !get_option( \foodbookBase::loptionid(), "" ) ) {
				return;
			}
			/**
			 * Include files
			 *
			 */ 
			require_once( FOODBOOK_DIR_ADMIN.'inc/settings-fields/class-settings-fields.php' );
			require_once( FOODBOOK_DIR_ADMIN.'inc/class-admin-menu.php' );
			require_once( FOODBOOK_DIR_ADMIN.'inc/admin-template.php' );
			require_once( FOODBOOK_DIR_ADMIN.'inc/Welcome_Setup.php' );

		}

	}

	Admin::getInstance();
}
