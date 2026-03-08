<?php
/**
 * Plugin Name:       Foodbook Multibranch
 * Plugin URI:        https://themelooks.net/demo/foodbook/
 * Description:       FoodBook Multibranch is a Multi branch support addon of FoodBook Online Food Ordering System.
 * Version:           1.9.3
 * Author:            ThemeLooks
 * Author URI:        https://themelooks.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       foodbook-multibranch
 * Domain Path:       /languages
 */

/**
 * Define all constant
 *
 */


// Version constant
if( !defined( 'FOODBOOK_MULTIBRANCH_VERSION' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_VERSION', '1.9.3' );
}

// Plugin dir path constant
if( !defined( 'FOODBOOK_MULTIBRANCH_DIR_PATH' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_DIR_PATH', trailingslashit( plugin_dir_path( __FILE__ ) ) );
}
// Plugin dir url constant
if( !defined( 'FOODBOOK_MULTIBRANCH_DIR_URL' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_DIR_URL', trailingslashit( plugin_dir_url( __FILE__ ) ) );
}
// Plugin dir admin assets url constant
if( !defined( 'FOODBOOK_MULTIBRANCH_DIR_ADMIN_ASSETS_URL' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_DIR_ADMIN_ASSETS_URL', trailingslashit( FOODBOOK_MULTIBRANCH_DIR_URL . 'admin/assets' ) );
}
// Admin dir path
if( !defined( 'FOODBOOK_MULTIBRANCH_DIR_ADMIN' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_DIR_ADMIN', trailingslashit( FOODBOOK_MULTIBRANCH_DIR_PATH.'admin' ) );
}
// Inc dir path
if( !defined( 'FOODBOOK_MULTIBRANCH_DIR_INC' ) ) {
	define( 'FOODBOOK_MULTIBRANCH_DIR_INC', trailingslashit( FOODBOOK_MULTIBRANCH_DIR_PATH.'inc' ) );
}

require_once "foodbookmultibranchBase.php";

final class FoodbookMultibranch {

	private static $instance = null;
	
	// For License
	public $plugin_file	=__FILE__;
    public $showMessage	=	false;
    public $slug		=	"foodbook-multibranch-addon";
    public $responseObj;
    public $licenseMessage;
	
	function __construct() {

		add_action( 'init', [ $this, 'load_textdomain' ] );
		
		register_activation_hook( __FILE__, [ $this, 'foodbook_multibrance_admin_notice_activation_hook' ] );
		add_action( 'admin_notices',[ $this, 'foodbook_multibrance_plugin_activated_notices' ] );
		
		// For License 
		add_action( 'admin_print_styles', [ $this, 'SetAdminStyle' ] );
        $licenseKey	=	get_option( "foodbook-multibranch_lic_Key", "" );
        $liceEmail	=	get_option( "foodbook-multibranch_lic_email", "" );
		
        foodbookmultibranchBase::addOnDelete(function(){
           delete_option( "foodbook-multibranch_lic_Key" );
        });
		
        if( foodbookmultibranchBase::CheckWPPlugin( $licenseKey, $liceEmail, $this->licenseMessage, $this->responseObj, __FILE__ ) ){
            add_action( 'admin_menu', [ $this, 'ActiveAdminMenu' ], 99999 );
			
            add_action( 'admin_post_foodbook-multibranch_el_deactivate_license', [ $this, 'action_deactivate_license' ] );
            
			// Transfer Plugins Loaded Action
			add_action( 'plugins_loaded', [ $this, 'plugin_loaded' ], 99 );

			add_action( 'foodbook_admin_menu', [ $this, 'foodbook_admin_menu_page' ] );

			add_action( 'foodbook_branche_mange_header_name', [ $this, 'foodbook_branche_mange_header_name_callback' ] );

			add_action( 'admin_notices', [ $this, 'activation_admin_notice' ] );
			
			delete_transient( 'foodbook-multibranch-admin-notice' );
        }else{
            if( ! empty( $licenseKey ) && ! empty( $this->licenseMessage ) ){
               $this->showMessage = true;
            }
            update_option( "foodbook-multibranch_lic_Key", "" ) || add_option( "foodbook-multibranch_lic_Key", "" );
            add_action( 'admin_post_foodbook-multibranch_el_activate_license', [ $this, 'action_activate_license' ] );
            add_action( 'admin_menu', [ $this, 'InactiveMenu' ] );
        }
	}

	public static function getInstance() {

		if( is_null( self::$instance ) ) {
			self::$instance = new self;
		}

		return self::$instance;
	}
	
	// Initial Notice
	public function foodbook_multibrance_admin_notice_activation_hook(  ){
        set_transient( 'foodbook-multibranch-admin-notice', 'yes', 0 );
    }
	
	public function foodbook_multibrance_plugin_activated_notices( ) {
        if( get_transient( 'foodbook-multibranch-admin-notice' ) ){
            printf('<div class="notice notice-warning is-dismissible"><h3>Warning!</h3><p><strong>'.esc_html__('Please activate your license to get full access to the Plugin, updates, premium support, etc.','foodbook-multibranch').'</strong></p><p><a class="button button-primary" href="'.admin_url('/admin.php?page=foodbook-multibranch-addon').'">'.esc_html__('Active License','foodbook').'</a></p></div>');
        }
    }
	
	public function isParentPluginActive() {
		
		$licenseKey = get_option( "foodbook_plugin_lic_Key");
		
		if( $licenseKey && class_exists('Foodbook') && class_exists( 'woocommerce' ) ) {
			return true;
		} else {
			return false;
		}

	}
	/**
	 * Load plugin textdomain.
	 */
	public function load_textdomain() {
	    load_plugin_textdomain( 'foodbook-multibranch', false, FOODBOOK_MULTIBRANCH_DIR_PATH . 'languages' ); 
	}
	
	public function plugin_loaded() {
		//
		if( $this->isParentPluginActive() ) {
			$this->fileIncluded();
		}
		
	}

	public function fileIncluded() {
		require_once( FOODBOOK_MULTIBRANCH_DIR_INC.'helper-functions.php' );
		require_once( FOODBOOK_MULTIBRANCH_DIR_INC.'class-hooks.php' );
		require_once( FOODBOOK_MULTIBRANCH_DIR_INC.'class-branch-management.php' );
		require_once( FOODBOOK_MULTIBRANCH_DIR_INC.'meta-fields/tatcmf-config.php' );
	}

	public function foodbook_admin_menu_page() {

		$options = get_option('foodbook_options');

		if( !empty( $options['brunch-type'] ) && $options['brunch-type'] == 'multi' ) {

			add_submenu_page(
			    'foodbook',
			    esc_html__( 'Branches', 'foodbook-multibranch' ), //page title
			    esc_html__( 'Branches', 'foodbook-multibranch' ), //menu title
			    'manage_options', //capability,
			    'edit.php?post_type=branches' //menu slug
			);

		}

	}

	public function foodbook_branche_mange_header_name_callback() {
		echo '<h2 class="branch-name current-date-title">'.esc_html__( 'All Branches', 'foodbook-multibranch' ).'</h2>';
	}
	
	public function activation_admin_notice() {

		if( ! $this->isParentPluginActive() ):
		$url = "https://codecanyon.net/item/foodbook-online-food-ordering-system-for-wordpress/27669182?s_rank=2";
	    ?>
	    <div class="notice notice-error is-dismissible">
	        <h4><?php echo sprintf( esc_html__( 'FoodBook Multibranch Addon requires the Foodbook and WooCommerce plugin to be installed and active. You can download %s Foodbook %s here. Thanks.', 'foodbook-multibranch' ), '<a href="'.esc_url( $url ).'" target="_blank">','</a>' ); ?></h4>
	    </div>
	    <?php
		endif;
		
	}
	
	public function SetAdminStyle() {
        wp_register_style( "foodbook-multibranchLic", plugins_url("assets/css/license-style.css",$this->plugin_file),10);
        wp_enqueue_style( "foodbook-multibranchLic" );
    }
	
    public function ActiveAdminMenu(){
		add_menu_page ( "Multibranch Licensing", "Multibranch Licensing", "activate_plugins", $this->slug, [$this,"Activated"], plugins_url( 'foodbook-multibranch/assets/img/favicon.png' ) );
    }
	
    public function InactiveMenu() {
        add_menu_page( "Multibranch Licensing", "Multibranch Licensing", 'activate_plugins', $this->slug,  [$this,"LicenseForm"], plugins_url( 'foodbook-multibranch/assets/img/favicon.png' ) );
    }
	
    public function action_activate_license(){
        check_admin_referer( 'el-license' );
        $licenseKey		= ! empty( $_POST['el_license_key'] ) ? $_POST['el_license_key']: "";
        $licenseEmail	= ! empty( $_POST['el_license_email'] ) ? $_POST['el_license_email']: "";
		
        update_option( "foodbook-multibranch_lic_Key", $licenseKey) || add_option( "foodbook-multibranch_lic_Key", $licenseKey );
        update_option( "foodbook-multibranch_lic_email", $licenseEmail ) || add_option( "foodbook-multibranch_lic_email", $licenseEmail );
        update_option( '_site_transient_update_plugins', '' );
        wp_safe_redirect( admin_url( 'admin.php?page='.$this->slug ) );
    }
	
    public function action_deactivate_license() {
        check_admin_referer( 'el-license' );
        $message="";
        if( foodbookmultibranchBase::RemoveLicenseKey( __FILE__, $message ) ){
            update_option( "foodbook-multibranch_lic_Key", "" ) || add_option( "foodbook-multibranch_lic_Key", "" );
            update_option( '_site_transient_update_plugins', '' );
			deactivate_plugins( '/foodbook-multibranch/foodbook-multibranch.php' );
			wp_safe_redirect( admin_url( 'plugins.php' ) );
        }else{
			wp_safe_redirect( admin_url( 'admin.php?page='.$this->slug ) );
		}
    }
	
    public function Activated(){
        ?>
        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
            <input type="hidden" name="action" value="foodbook-multibranch_el_deactivate_license"/>
            <div class="el-license-container">
                <h3 class="el-license-title"><i class="dashicons-before dashicons-star-filled"></i> <?php _e( "Foodbook Multibranch License Info",$this->slug);?> </h3>
                <hr>
                <ul class="el-license-info">
                <li>
                    <div>
                        <span class="el-license-info-title"><?php _e( "Status", $this->slug );?></span>

                        <?php if ( $this->responseObj->is_valid ) : ?>
                            <span class="el-license-valid"><?php _e( "Valid", $this->slug );?></span>
                        <?php else : ?>
                            <span class="el-license-valid"><?php _e( "Invalid", $this->slug );?></span>
                        <?php endif; ?>
                    </div>
                </li>

                <li>
                    <div>
                        <span class="el-license-info-title"><?php _e( "License Type", $this->slug );?></span>
                        <?php echo $this->responseObj->license_title; ?>
                    </div>
                </li>

                <li>
                   <div>
                       <span class="el-license-info-title"><?php _e("License Expired on",$this->slug);?></span>
                       <?php echo $this->responseObj->expire_date;
                       if(!empty($this->responseObj->expire_renew_link)){
                           ?>
                           <a target="_blank" class="el-blue-btn" href="<?php echo $this->responseObj->expire_renew_link; ?>">Renew</a>
                           <?php
                       }
                       ?>
                   </div>
                </li>

                <li>
                   <div>
                       <span class="el-license-info-title"><?php _e("Support Expired on",$this->slug);?></span>
                       <?php
                           echo $this->responseObj->support_end;
                        if(!empty($this->responseObj->support_renew_link)){
                            ?>
                               <a target="_blank" class="el-blue-btn" href="<?php echo $this->responseObj->support_renew_link; ?>">Renew</a>
                            <?php
                        }
                       ?>
                    </div>
                </li>
                <li>
                    <div>
                        <span class="el-license-info-title"><?php _e( "Your License Key", $this->slug );?></span>
                        <span class="el-license-key"><?php echo esc_attr( substr($this->responseObj->license_key,0,9)."XXXXXXXX-XXXXXXXX".substr($this->responseObj->license_key,-9) ); ?></span>
                    </div>
                </li>
                </ul>
                <div class="el-license-active-btn">
                    <?php wp_nonce_field( 'el-license' ); ?>
                    <?php submit_button('Deactivate'); ?>
                </div>
            </div>
        </form>
    <?php
    }

    function LicenseForm() {
        ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	        <input type="hidden" name="action" value="foodbook-multibranch_el_activate_license"/>
	        <div class="el-license-container">
	            <h3 class="el-license-title"><i class="dashicons-before dashicons-star-filled"></i> <?php _e("Foodbook MultiBranch Licensing",'foodbook-multibranch');?></h3>
	            <hr>
	            <?php
	            	if( !empty( $this->showMessage ) && !empty( $this->licenseMessage ) ){
	            ?>
	                <div class="notice notice-error is-dismissible">
	                    <p><?php echo _e( $this->licenseMessage, 'foodbook-multibranch' ); ?></p>
	                </div>
	            <?php
	            	}
	            ?>
	            <p><?php _e( "Enter your license key here, to activate the product, and get full feature updates and premium support.", 'foodbook-multibranch' );?></p>
	            <div class="license-wrapper">
	                <div class="single-license-wrapper">
	                    <h3><?php _e( "Regular License", 'foodbook-multibranch' );?></h3>
	                    <ol>
	                        <li><?php echo esc_html__( 'Login To Your ', 'foodbook-multibranch' ).'<a href="'.esc_url( 'https://account.envato.com/' ).'">'.esc_html__('Envato Account','foodbook-multibranch').'</a>'; ?></li>
	                        <li><?php echo esc_html__( 'Download your License certificate & purchase code (text) from here ','foodbook-multibranch').'<a target="_blank" href="'.esc_url( 'https://themeforest.net/downloads' ).'">'.esc_html__( 'themeforest.net/downloads', 'foodbook-multibranch' ).'</a>'; ?>
	                        <?php echo esc_html__( '(Check out the ', 'foodbook-multibranch' ).'<a target="_blank" href="'.esc_url( 'http://prntscr.com/gja0gk' ).'">'.esc_html__( 'Screenshot', 'foodbook-multibranch' ).'</a>'; ?></li>
	                        <li><?php _e( "Get Your License Key", 'foodbook-multibranch' );?></li>
	                    </ol>
	                </div>
	                <div class="membership-license-wrapper">
	                    <h3><?php _e( "Extended License", 'foodbook-multibranch' );?></h3>
	                    <ol>
	                        <li><?php echo esc_html__( 'Login To Your ', 'foodbook-multibranch' ).'<a href="'.esc_url( 'https://account.envato.com/' ).'">'.esc_html__( 'Envato Account', 'foodbook-multibranch' ).'</a>'; ?></li>
	                        <li><?php echo esc_html__( 'Download your License certificate & purchase code (text) from here ','foodbook-multibranch').'<a target="_blank" href="'.esc_url( 'https://themeforest.net/downloads' ).'">'.esc_html__( 'themeforest.net/downloads', 'foodbook-multibranch' ).'</a>'; ?>
	                        <?php echo esc_html__( '(Check out the ', 'foodbook-multibranch' ).'<a target="_blank" href="'.esc_url( 'http://prntscr.com/gja0gk' ).'">'.esc_html__( 'Screenshot', 'foodbook-multibranch' ).'</a>'; ?></li>
	                        <li><?php _e( "Get Your License Key", 'foodbook-multibranch' );?></li>
	                    </ol>
	                </div>
	            </div>
	            <hr/>
	            <div class="el-license-field">
	                <label for="el_license_key"><?php _e( "License code", 'foodbook-multibranch' );?></label>
	                <input type="text" class="regular-text code" name="el_license_key" size="50" placeholder="<?php echo esc_attr__( 'xxxxxxxx-xxxxxxxx-xxxxxxxx-xxxxxxxx', 'foodbook-multibranch' );?>" required="required">
	            </div>
	            <div class="el-license-field">
	                <label for="el_license_key"><?php _e( "Email Address", 'foodbook-multibranch' );?></label>
	                <?php
	                    $purchaseEmail   = get_option( "foodbook-multibranch_plugin_lic_email", get_bloginfo( 'admin_email' ));
	                ?>
	                <input type="text" class="regular-text code" name="el_license_email" size="50" value="<?php echo $purchaseEmail; ?>" placeholder="" required="required">
	                <div><small><?php _e( "We will send update news of this product by this email address, don't worry, we hate spam", 'foodbook-multibranch' );?></small></div>
	            </div>
	            <div class="el-license-active-btn">
	                <?php wp_nonce_field( 'el-license' ); ?>
	                <?php submit_button( 'Activate' ); ?>
	            </div>
	        </div>
	    </form>
        <?php
    }

}

// init
FoodbookMultibranch::getInstance();