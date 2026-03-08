<?php 
 /**
  * 
  * @package    Foodbook
  * @version    1.0
  * @author     Themelooks
  * @Websites: https://themelooks.com/
  *
  */
  
// Blocking direct access
if( ! defined( 'ABSPATH' ) ) {
    die ( FOODBOOK_ALERT_MSG );
}


class Main_MetaBox {
	
	public $SetMetaBox;
	public $SetMetaFields = array();
	
	function __construct(){
		add_action( 'add_meta_boxes', array( $this, 'add_new_metabox' ) );
		add_action('save_post', array( $this, 'save_metadata' ) );
	}
	
	public function add_new_metabox(){
		
		$args = $this->SetMetaBox;
		
		// Meta box default argument
		$default = array(
			'uniq_id' 	=> 'post_meta_id',
			'title' 	=> 'Post meta box',
			'callback' 	=> array( $this, 'metabox_html_field' ),
			'type' 		=> array( 'post' ),
			'context' 	=> 'normal', // 'normal', 'side', and 'advanced'
			'priority' 	=> 'default', // 'high', 'core', 'default', or 'low'.
		);
		
		$args = wp_parse_args( $args, $default );
		
		foreach( $args['type'] as $screen ){
		
			add_meta_box(
				$args['uniq_id'],	// Uniq ID
				$args['title'],	// Box Title
				$args['callback'],	// Content Callback
				$screen,	// Post Type
				$args['context'],
				$args['priority']
			);
		}
		
	}
	
	// Content callback
	public function metabox_html_field(){
		
		foreach( $this->SetMetaFields as $fieldtype ){
				
			switch( $fieldtype['type'] ){
				case 'text':
					tatCmf_text_field( $fieldtype );
					break;
				case 'number':
					tatCmf_number_field( $fieldtype );
					break;
				case 'select':
					tatCmf_select_field( $fieldtype );
					break;
				case 'select2_multiple':
					tatCmf_select2_field_multiple( $fieldtype );
					break;
				case 'radio':
					tatCmf_radio_field( $fieldtype );
					break;
				case 'media':
					tatCmf_media_field( $fieldtype );
					break;
				case 'color':
					tatCmf_color_field( $fieldtype );
					break;
				case 'rangeslider':
					tatCmf_rangeslider_field( $fieldtype );
					break;
				case 'date':
					tatCmf_date_field( $fieldtype );
					break;
				case 'info':
					tatCmf_info_field( $fieldtype );
					break;
				case 'day_based_time':
					day_based_time_field( $fieldtype );
					break;
				case 'time':
					tatCmf_time_field( $fieldtype );
					break;
				case 'textarea':
					tatCmf_textarea_field( $fieldtype );
					break;
				case 'autolocation':
					tatCmf_autolocation_field( $fieldtype );
					break;
				case 'text_repeater':
					tatCmf_text_repeater_field( $fieldtype );
					break;
				case 'km_fee_repeater':
					tatCmf_km_fee_repeater_field( $fieldtype );
					break;
				case 'multi_text_repeater':
					tatCmf_multi_text_repeater_field( $fieldtype );
					break;
			}
			
		}
	}

	// Save Data
	public function save_metadata( $post_id ) {
		if(is_array($this->SetMetaFields))		
			foreach( $this->SetMetaFields as $fieldname ) {

				$getValue = '';
				if( isset( $_POST[$fieldname['id']] ) ) {
					$getValue = $_POST[$fieldname['id']];
				}

				update_post_meta( $post_id, $fieldname['id'], $getValue );
			}

	}
	
}

