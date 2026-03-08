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

function tatCmf_km_fee_repeater_field( $args = array() ) {
	
	$default = array(
		'type' 		=> 'km_fee_repeater',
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

			        ?>
			          <div class="single-field km-single-field">
			          <input type="number" class="tatCmf-input-control <?php echo esc_attr( $args['class'] ); ?>" name="<?php echo esc_attr( $args['id'] ); ?>[<?php echo esc_attr( $key ); ?>][km]" step="0.1" value="<?php echo esc_attr( $value['km'] ); ?>" placeholder="Kilometer" />
			          <input type="number" class="tatCmf-input-control <?php echo esc_attr( $args['class'] ); ?>" name="<?php echo esc_attr( $args['id'] ); ?>[<?php echo esc_attr( $key ); ?>][fee]" step="0.1" value="<?php echo esc_attr( $value['fee'] ); ?>" placeholder="Fee" />
			          <span class="removeRepeaterField fb-admin-btn"><?php esc_html_e( 'Remove', 'foodbook' ); ?></span>
			          </div>
			        <?php 
			        endforeach;
			        endif
			        ?>
			        </div>
			        <span class="addkmRepeaterField fb-admin-btn"><?php esc_html_e( 'Add Fee On KM', 'foodbook' ); ?></span>
			    </div>
			</div>
			<?php			
		echo '</div>';
	echo '</div>';

}