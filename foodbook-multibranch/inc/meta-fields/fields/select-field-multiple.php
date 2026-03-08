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


function tatCmf_select2_field_multiple( $args = array() ){
	
	$default = array(
		'type' 		=> 'select2_multiple',
		'class' 	=> '',
		'id' 		=> '',
		'label' 	=> 'Field Label',
	);
	
	
	$args = wp_parse_args( $args, $default );
	
	$val = get_post_meta( get_the_ID(), $args['id'] , true );

	$val = is_array($val) && !empty( $val ) ? $val : [];
		
	echo '<div class="field-row '.esc_attr( $args['class'] ).'">';
		
		echo '<div class="field-col-8">';
			echo '<label>'.esc_html( $args['label'] ).'</label>';
			echo '<select multiple="multiple"  name="'.esc_attr( $args['id'] ).'[]" id="'.esc_attr( $args['id'] ).'" class="tatcmf-select2 tatCmf-'.esc_attr( $args['type'] ).'-field '.esc_attr( $args['class'] ).'">';

				foreach( $args['options'] as $key => $option ) {

					$v = '';
					if( in_array( $key , $val ) ) {
						$v = $key;
					}

					echo '<option value="'.esc_attr( $key ).'" '.selected( $key, $v, false ).'>'.esc_html( $option ).'</option>';
				}
			echo '</select>';

		echo '</div>';
	echo '</div>';

}
