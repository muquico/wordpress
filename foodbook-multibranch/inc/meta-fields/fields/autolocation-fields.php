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



function tatCmf_autolocation_field( $args = array() ){
	
	$default = array(
		'type' 		=> 'autolocation',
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
			<div class="autolocation-field-wrapper">
				<div class="pac-card" id="pac-card">
	                <div>
	                  <div id="title"> <?php esc_html_e( 'Search Shop Location', 'foodbook' ); ?> </div>
	                </div>
	                <div id="pac-container">
	                  <input id="pac-input" class="pac-input" style="width: 320px" type="text" name="<?php echo esc_attr( $args['id'] ); ?>" placeholder="<?php esc_html_e( 'Enter a location', 'foodbook' ); ?>" value="<?php echo esc_html( $val ); ?>" />
	                </div>
	          	</div>
				<div id="infowindow-content">
					<img src="" width="16" height="16" id="place-icon" />
					<span id="place-name" class="title"></span><br />
					<span id="place-address"></span>
				</div>
			</div>
			<?php

		echo '</div>';
	
	echo '</div>';
}

