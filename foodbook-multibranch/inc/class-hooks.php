<?php
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */ 

class Custom_Hooks {

	function __construct() {
		add_action( 'foodbook_product_page_branch_selectbox', [ __CLASS__, 'product_page_branch_selectbox' ], 10, 1 );
		add_action( 'foodbook_shortcode_branch_list', [ __CLASS__, 'get_branch_list' ], 10, 1 );
		add_action( 'foodbook_multibranch_meta_fields', [ __CLASS__, 'multibranch_zipcode_meta_field' ], 10, 2 );
		add_filter( 'foodbook_get_printnode_printer_id',[ __CLASS__, 'get_printnode_printer_id' ], 10, 2 );
		add_filter( 'foodbook_get_order_limit_time_slot',[ __CLASS__, 'get_branch_order_limit_time_slot' ], 10, 2 );
	
	}

	public static function product_page_branch_selectbox( $is_shortcode ) {
		if ( !foodbook_is_multi_branch() ) 
			return;
		
		if( !$is_shortcode ) {
		?>
		<select class="get_product_by_branch fb-select-branch orderby-filter" name="branch_product">
          <?php
          $selectedBranch = isset( $_COOKIE['fb_branch_id'] ) ? $_COOKIE['fb_branch_id'] : '';
          echo foodbook_branch_list_html( esc_html__( 'Product Sorting By Branch', 'foodbook' ), '', $selectedBranch );
          ?>
        </select>
		<?php
		}
	}
	
	public static function get_branch_list() {
		?>
		<select id="branch_list" class="single-field shortcode-attr-single-field produt-attr-field">
          <?php echo foodbook_branch_list_html( esc_html__( 'Select Branch', 'foodbook' ), '', '' ) ?>
      	</select>
		<?php
		
	}

	public static function multibranch_zipcode_meta_field( $fields, $prefix ) {
		
		if( !get_option('foodbook_multideliveryfees_option') ) {

			$fields[] = array(
				'type' 	=> 'text_repeater',
				'id' 	=> $prefix.'branch_zipcode',
				'class' => 'tatCmf-branch-zip-code-field',
				'label' => esc_html__( 'Zip Code', 'foodbook' ),
			);

		}

		return $fields;
		
	}
	public static function  get_printnode_printer_id( $printer_id ,$order_id ) {
		if ( foodbook_is_multi_branch() ) {
		$order = new \WC_Order( $order_id );
		$branch_id = $order->get_meta('_fb_pickup_branch');	
		$branch_printer_id = get_post_meta( $branch_id, 'foodbookprintnode_printer_id', true );		
		if($branch_printer_id )
			return $branch_printer_id;
		
		}
		return $printer_id;
	}
	public static function  get_branch_order_limit_time_slot ($order_limit_on_time_slot,$branch_id) {
		if ( foodbook_is_multi_branch() ) {		
			$branch_order_limit = get_post_meta( $branch_id, 'foodbookbarnch_order_limit_time_slot', true );		
			return $branch_order_limit;
		}else{
			return $order_limit_on_time_slot;
		}

	}

}

new Custom_Hooks();