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

function tatCmf_text_repeater_field( $args = array() ) {
	
	$default = array(
		'type' 		=> 'text_repeater',
		'class' 	=> '',
		'id' 		=> '',
		'label' 	=> 'Field Label',
		'add_btn_text' => esc_html__( 'Add Zip Code', 'foodbook' ),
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
			          foreach ( $val as $value ) :
			        ?>
			          <div class="single-field">
			          <input type="text" class="tatCmf-input-control <?php echo esc_attr( $args['class'] ); ?>" name="<?php echo esc_attr( $args['id'] ); ?>[]" value="<?php echo esc_attr( $value ); ?>" />
			          <span class="removeRepeaterField fb-admin-btn"><?php esc_html_e( 'Remove', 'foodbook' ); ?></span>
			          </div>
			        <?php 
			        endforeach;
			        endif
			        ?>
			        </div>
			        <span class="addRepeaterField fb-admin-btn"><?php echo esc_html( $args['add_btn_text'] ); ?></span>
			    </div>
			</div>
			<?php			
		echo '</div>';
	echo '</div>';

}