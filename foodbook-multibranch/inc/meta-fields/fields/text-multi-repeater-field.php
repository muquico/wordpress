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

function tatCmf_multi_text_repeater_field( $args = array() ) {
	
	$default = array(
		'type' 		=> 'multi_text_repeater',
		'class' 	=> '',
		'id' 		=> '',
		'label' 	=> 'Field Label',
	);
	
	
	$args = wp_parse_args( $args, $default );
	
	$val = get_post_meta( get_the_ID(), $args['id'] , true );
	
	echo '<div class="field-row '.esc_attr( $args['class'] ).'">';
		echo '<div class="field-col-8">';
			echo '<label>'.esc_html( $args['label'] ).'</label>';
			?>
			<div class="foodbook-admin-field text-repeater">
				<div class="pickup-time-repeater">
			        <div class="field-wrapper" data-name="<?php echo esc_attr( $args['id'] ); ?>">
			        <?php
			        if( !empty( $val ) ):
			          foreach ( $val as $key => $value ) :
			          	$code = !empty( $value['code'] ) ? $value['code'] : '';
			          	$fee  = !empty( $value['fee'] ) ? $value['fee'] : '';
			        ?>
			          <div class="single-field">
			          <input type="text" class="tatCmf-input-control <?php echo esc_attr( $args['class'] ); ?>" name="<?php echo esc_attr( $args['id'].'['.$key.']' ); ?>[code]" value="<?php echo esc_attr( $code ); ?>" placeholder="Zip Code" />
			          <input type="text" class="tatCmf-input-control <?php echo esc_attr( $args['class'] ); ?>" name="<?php echo esc_attr( $args['id'].'['.$key.']' ); ?>[fee]" value="<?php echo esc_attr( $fee ); ?>" placeholder="fee" />
			          <span class="removeRepeaterField fb-admin-btn"><?php esc_html_e( 'Remove', 'foodbook' ); ?></span>
			          </div>
			        <?php 
			        endforeach;
			        endif
			        ?>
			        </div>
			        <span class="addRepeaterFieldMultiInput fb-admin-btn"><?php esc_html_e( 'Add Zip Code', 'foodbook' ); ?></span>
			    </div>
			</div>
			<?php			
		echo '</div>';
	echo '</div>';

}