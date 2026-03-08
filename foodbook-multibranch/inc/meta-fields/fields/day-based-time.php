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



function day_based_time_field( $args = array() ) {
	
	$default = array(
		'type' 		=> 'day_based_time',
		'class' 	=> '',
		'id' 		=> '',
		'label' 	=> 'Field Label',
	);
	
	$args = wp_parse_args( $args, $default );
	$getVal = get_post_meta( get_the_ID(), $args['id'] , true );
	$optionName = $args['id'];

	?>
	<div class="field-row foodbook-admin-field">
		<div class="field-col-8">
			<label><?php echo esc_html( $args['label'] ); ?></label>
			<div class="day-based-time">
	            <div class="field-wrapper-fd">
	                <?php
		            $days = foodbook_get_weekday();
	                ?>
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
	              			<p><?php esc_html_e( 'Days', 'foodbook' ); ?></p>
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[0][day]" value="0" />
	              			<input type="text" value="<?php echo esc_html( $days[0] ); ?>" readonly />
		                </div>
	                  
	                <div class="holy-day-checkbox">
	                	<p><?php esc_html_e( 'Holy Day?', 'foodbook' ); ?></p>
	                	<input type="checkbox" name="<?php echo esc_attr( $optionName ); ?>[0][is-holy-day]" value="yes" <?php checked( !empty( $getVal[0]['is-holy-day'] ) ? $getVal[0]['is-holy-day'] : '', 'yes' ); ?> />
	              	</div>
	              	<div class="day-field-group">
	              	  <p><?php esc_html_e( 'Opening Time', 'foodbook' ); ?></p>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[0][open-time]" value="<?php echo !empty( $getVal[0]['open-time'] ) ? $getVal[0]['open-time'] : '' ?>" />
	                </div>
	                <div class="day-field-group">
	                  <p><?php esc_html_e( 'Closing Time', 'foodbook' ); ?></p>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[0][end-time]" value="<?php echo !empty( $getVal[0]['end-time'] ) ? $getVal[0]['end-time'] : '' ?>" />
	                </div>
	                <div class="day-field-group">
	                  <p><?php esc_html_e( 'Break Start Time', 'foodbook' ); ?></p>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[0][break-time-from]" value="<?php echo !empty( $getVal[0]['break-time-from'] ) ? $getVal[0]['break-time-from'] : '' ?>" />
	                </div>
	                <div class="day-field-group">
	                  <p><?php esc_html_e( 'Break End Time', 'foodbook' ); ?></p>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[0][break-time-to]" value="<?php echo !empty( $getVal[0]['break-time-to'] ) ? $getVal[0]['break-time-to'] : '' ?>" />
	                </div>

	              	</div>
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[1][day]" value="1" />
	              			<input type="text" value="<?php echo esc_html( $days[1] ); ?>" readonly />
		                </div>

	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" name="<?php echo esc_attr( $optionName ); ?>[1][is-holy-day]" value="yes" <?php checked( !empty( $getVal[1]['is-holy-day'] ) ? $getVal[1]['is-holy-day'] : '', 'yes' ); ?> />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[1][open-time]" value="<?php echo !empty( $getVal[1]['open-time'] ) ? $getVal[1]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[1][end-time]" value="<?php echo !empty( $getVal[1]['end-time'] ) ? $getVal[1]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[1][break-time-from]" value="<?php echo !empty( $getVal[1]['break-time-from'] ) ? $getVal[1]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[1][break-time-to]" value="<?php echo !empty( $getVal[1]['break-time-to'] ) ? $getVal[1]['break-time-to'] : '' ?>" />
	              	</div>
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[2][day]" value="2" />
	              			<input type="text" value="<?php echo esc_html( $days[2] ); ?>" readonly />
		                </div>
	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" <?php checked( !empty( $getVal[2]['is-holy-day'] ) ? $getVal[2]['is-holy-day'] : '', 'yes' ); ?> name="<?php echo esc_attr( $optionName ); ?>[2][is-holy-day]" value="yes" />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[2][open-time]" value="<?php echo !empty( $getVal[2]['open-time'] ) ? $getVal[2]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[2][end-time]" value="<?php echo !empty( $getVal[2]['end-time'] ) ? $getVal[2]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[2][break-time-from]" value="<?php echo !empty( $getVal[2]['break-time-from'] ) ? $getVal[2]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[2][break-time-to]" value="<?php echo !empty( $getVal[2]['break-time-to'] ) ? $getVal[2]['break-time-to'] : '' ?>" />
	              	</div>
	              	
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[3][day]" value="3" />
	              			<input type="text" value="<?php echo esc_html( $days[3] ); ?>" readonly />
		                </div>

	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" <?php checked( !empty( $getVal[3]['is-holy-day'] ) ? $getVal[3]['is-holy-day'] : '', 'yes' ); ?> name="<?php echo esc_attr( $optionName ); ?>[3][is-holy-day]" value="yes" />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[3][open-time]" value="<?php echo !empty( $getVal[3]['open-time'] ) ? $getVal[3]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[3][end-time]" value="<?php echo !empty( $getVal[3]['end-time'] ) ? $getVal[3]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[3][break-time-from]" value="<?php echo !empty( $getVal[3]['break-time-from'] ) ? $getVal[3]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[3][break-time-to]" value="<?php echo !empty( $getVal[3]['break-time-to'] ) ? $getVal[3]['break-time-to'] : '' ?>" />
	              	</div>
	              	
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[4][day]" value="4" />
	              			<input type="text" value="<?php echo esc_html( $days[4] ); ?>" readonly />
		                </div>

	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" <?php checked( !empty( $getVal[4]['is-holy-day'] ) ? $getVal[4]['is-holy-day'] : '', 'yes' ); ?> name="<?php echo esc_attr( $optionName ); ?>[4][is-holy-day]" value="yes" />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[4][open-time]" value="<?php echo !empty( $getVal[4]['open-time'] ) ? $getVal[4]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[4][end-time]" value="<?php echo !empty( $getVal[4]['end-time'] ) ? $getVal[4]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[4][break-time-from]" value="<?php echo !empty( $getVal[4]['break-time-from'] ) ? $getVal[4]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[4][break-time-to]" value="<?php echo !empty( $getVal[4]['break-time-to'] ) ? $getVal[4]['break-time-to'] : '' ?>" />
	              	</div>
	              	
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[5][day]" value="5" />
	              			<input type="text" value="<?php echo esc_html( $days[5] ); ?>" readonly />
		                </div>

	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" <?php checked( !empty( $getVal[5]['is-holy-day'] ) ? $getVal[5]['is-holy-day'] : '', 'yes' ); ?> name="<?php echo esc_attr( $optionName ); ?>[5][is-holy-day]" value="yes" />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[5][open-time]" value="<?php echo !empty( $getVal[5]['open-time'] ) ? $getVal[5]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[5][end-time]" value="<?php echo !empty( $getVal[5]['end-time'] ) ? $getVal[5]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[5][break-time-from]" value="<?php echo !empty( $getVal[5]['break-time-from'] ) ? $getVal[5]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[5][break-time-to]" value="<?php echo !empty( $getVal[5]['break-time-to'] ) ? $getVal[5]['break-time-to'] : '' ?>" />
	              	</div>
	              	
	              	<div class="single-field-wrap fb-d-felx fb-align-items-center">
	              		<div class="day-field-group">
		              		<input type="hidden" name="<?php echo esc_attr( $optionName ); ?>[6][day]" value="6" />
	              			<input type="text" value="<?php echo esc_html( $days[6] ); ?>" readonly />
		                </div>
		                
	                  <div class="holy-day-checkbox">
	                	<input type="checkbox" <?php checked( !empty( $getVal[6]['is-holy-day'] ) ? $getVal[6]['is-holy-day'] : '', 'yes' ); ?> name="<?php echo esc_attr( $optionName ); ?>[6][is-holy-day]" value="yes" />
	              	  </div>
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[6][open-time]" value="<?php echo !empty( $getVal[6]['open-time'] ) ? $getVal[6]['open-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[6][end-time]" value="<?php echo !empty( $getVal[6]['end-time'] ) ? $getVal[6]['end-time'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[6][break-time-from]" value="<?php echo !empty( $getVal[6]['break-time-from'] ) ? $getVal[6]['break-time-from'] : '' ?>" />
	                  <input class="time-picker" type="text" name="<?php echo esc_attr( $optionName ); ?>[6][break-time-to]" value="<?php echo !empty( $getVal[6]['break-time-to'] ) ? $getVal[6]['break-time-to'] : '' ?>" />

	              	</div>

	            </div>
	        </div>
    	</div>
    </div>

	<?php
}