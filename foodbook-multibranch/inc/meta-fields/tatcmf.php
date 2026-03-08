<?php 
 /**
  * 
  * @package    
  * @version    1.0
  * @author     Themelooks
  * @Websites: https://themelooks.com/
  *
  */
  
// Blocking direct access
  if( ! defined( 'ABSPATH' ) ) {
   exit;
  }

class TATCMF{

  function __construct() {
    add_action( 'init', [ $this, 'files_include' ] );
    add_action( 'admin_enqueue_scripts', [ $this, 'tatcmf_admin_scripts' ] );
  }
  
  public function tatcmf_admin_scripts() {
   wp_enqueue_media();

   wp_enqueue_style( 'select2', plugin_dir_url( __FILE__ ).'css/select2.min.css', array(), '1.0', false  );
   wp_enqueue_style( 'tatcmf-style', plugin_dir_url( __FILE__ ).'css/tatcmf-style.css', array(), '1.0', false  );
   wp_enqueue_script( 'select2', plugin_dir_url( __FILE__ ).'js/select2.min.js', array( 'jquery' ), '1.0', true  );
   wp_enqueue_script( 'tatcmf-script', plugin_dir_url( __FILE__ ).'js/tatcmf.js', array( 'jquery' ), '1.0', true  );
    
  }

  public function files_include() {

    $files = [
      'checkbox-fields.php',
      'color-fields.php',
      'date-fields.php',
      'email-fields.php',
      'info-fields.php',
      'media-fields.php',
      'number-fields.php',
      'radio-fields.php',
      'range-slider.php',
      'select-field.php',
      'textarea-fields.php',
      'autolocation-fields.php',
      'time-fields.php',
      'text-fields.php',
      'day-based-time.php',
      'select-field-multiple.php',
      'km-fee-repeater-field.php',
      'text-repeater-field.php',
      'text-multi-repeater-field.php'
    ];


    $folder_path = "fields";

    foreach( $files as $file ) {

      $path = plugin_dir_path( __FILE__ ).$folder_path.'/'.$file;

      if( file_exists( $path ) ) {
        require_once( $path );
      }

    }

  }

}

$obj = new TATCMF();
