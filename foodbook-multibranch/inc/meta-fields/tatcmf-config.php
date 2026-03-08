<?php 
 /**
  * 
  * @package    Foodbook
  * @version    1.1
  * @author     Themelooks
  * @Websites: https://themelooks.com/
  *
  */
  
	// Blocking direct access
	if( ! defined( 'ABSPATH' ) ) {
		exit;
	}
		
	require_once( plugin_dir_path( __FILE__ ).'tatcmf.php' );
	require_once( plugin_dir_path( __FILE__ ).'main-meta.php' );

	// Metabox fields object  Blood Request
	function metabox_field_obj(){
		return $obj = new Main_MetaBox();
	}
	
	// Prefix
	$prefix = 'foodbook';
	

	/**
	 *  Meta field for custom  post type
	 * 
	 */

	// Init meta object
	$obj = metabox_field_obj();
	
	// Meta Box Create
	$obj->SetMetaBox = array(
		'uniq_id' 	=> 'foodbook_foodbook_meta_field',
		'title' 	=> esc_html__( 'Add Branch Information', 'foodbook'),
		'type' 		=> array( 'branches' ),
	);
	

	// Meta Fields
	$fields = array(

		array(
			'type' 	=> 'select2_multiple',
			'id' 	=> $prefix.'branch_manager',
			'label' => esc_html__( 'Add Branch Manager', 'foodbook' ),
			'options' => foodbook_get_users_role_branch_manager()
		),
		array(
			'type' 	=> 'select2_multiple',
			'id' 	=> $prefix.'kitchen_manager',
			'label' => esc_html__( 'Add Kitchen Manager', 'foodbook' ),
			'options' => foodbook_get_users_role_kitchen_manager()
		),
		array(
			'type' 	=> 'select2_multiple',
			'id' 	=> $prefix.'delivery_boy',
			'label' => esc_html__( 'Add Delivery Boy', 'foodbook' ),
			'multiple' => true,
			'options' => foodbook_get_users_role_delivery_manager()
		),
		array(
			'type' 	=> 'text',
			'id' 	=> $prefix.'branch_code_number',
			'label' => esc_html__( 'Branch Code Number', 'foodbook' ),
		),
		array(
			'type' 	=> 'number',
			'id' 	=> $prefix.'barnch_order_limit_time_slot',
			'class' => 'tatCmf-branch-order-limit',
			'label' => esc_html__( 'Number Of Orders Per Time Slot', 'foodbook' ),
			'step'  => 1
		),
		array(
			'type' 	=> 'text',
			'id' 	=> $prefix.'printnode_printer_id',
			'label' => esc_html__( 'Printer Id', 'foodbook' ),
			'desc' => sprintf( esc_html__( 'Get %sPrinter Id%s', 'foodbook' ), '<a target="_blank" href="https://api.printnode.com/app/devices">', '</a>' )
			
		),
		array(
			'type' 	=> 'day_based_time',
			'id' 	=> $prefix.'branch_day_based_time',
			'label' => esc_html__( 'Day Based Time', 'foodbook' )
		),
		array(
			'type' 	=> 'text',
			'id' 	=> $prefix.'branch_phone_number',
			'label' => esc_html__( 'Phone Number', 'foodbook' ),
		),
		array(
			'type' 	=> 'text',
			'id' 	=> $prefix.'branch_email',
			'label' => esc_html__( 'Email ID', 'foodbook' ),
		),
		array(
			'type' 	=> 'autolocation',
			'id' 	=> $prefix.'branch_location',
			'class' => 'tatCmf-branch-address-field',
			'label' => esc_html__( 'Location', 'foodbook' ),
		),
		array(
            'type'  => 'number',
            'id'    => $prefix.'delivery_fee_on_branch',
            'class' => 'tatCmf-branch-delivery-fee-field',
            'label' => esc_html__( 'Set branch delivery fee', 'foodbook' ),
            'step'  => foodbook_multibranch_get_decimal_step_value()
		),		
		array(
			'type' 	=> 'number',
			'id' 	=> $prefix.'branch_distance_restrict',
			'class' => 'tatCmf-branch-distance-restrict-field tatCmf-branch-address-field',
			'label' => esc_html__( 'Set Distance Restrict (KM)', 'foodbook' ),
		)

	);
	
	$obj->SetMetaFields = apply_filters( 'foodbook_multibranch_meta_fields', $fields, $prefix );

	/**
	 * Meta field for woocommerce product post type
	 */

	// Init meta object
	$obj = metabox_field_obj();
	
	// Meta Box Create
	$obj->SetMetaBox = array(
		'uniq_id' 	=> 'foodbook_product_meta_field',
		'title' 	=> esc_html__( 'Add Branch', 'foodbook'),
		'type' 		=> array( 'product' ),
		'context' 	=> 'side',
		'priority' 	=> 'high'
	);
	$obj->SetMetaFields = array(
		
		array(
			'type' 	=> 'select2_multiple',
			'id' 	=> $prefix.'branch_list',
			'label' => esc_html__( 'Add Branch', 'foodbook' ),
			'options' => foodbook_branch_list()
		),
	);