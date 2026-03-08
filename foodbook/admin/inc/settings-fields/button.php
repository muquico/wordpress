<?php 
namespace FoodBook\Admin\Field;
 /**
  * 
  * @package    FoodBook 
  * @since      3.0.0
  * @version    3.0.0
  * @author     ThemeLooks
  * @Websites:  http://themelooks.com/
  *
  */

trait Button {

	protected static $args;

	public function button( $args ) {

		$default = [
			'title' => '',
			'name'	=> '',
			'description'	=> '',
			'class'			=> '',
			'condition'		=> ''
		];

		self::$args = wp_parse_args( $args, $default );

		self::button_markup();
		
	}

	protected static function button_markup() {

		$optionName = self::$optionName;
	    $args = self::$args;
	    $getData = self::$getOptionData;
	    $fieldName  = $args['name'];
	    $value = !empty( $getData[$fieldName] ) ? $getData[$fieldName] : '';

	    $conditionAttr = '';
	    if( !empty( $args['condition'] ) ) {
	      $conditionData = json_encode( $args['condition'] );
	      $conditionAttr = 'data-condition="'.esc_html( $conditionData ).'"';
	    }
		?>
		<div class="foodbook-admin-field" <?php echo $conditionAttr; ?>>
			<h4><?php echo esc_html( $args['title'] ); ?></h4>
			<div class="fb-field-group">
				
				<div class="fb-button-wrap">
				  <input type="button" class="fb-title-save-btn" name="<?php echo esc_attr( $optionName ).'['.$fieldName.']'; ?>" value="New" >
			   
				</div>

			<?php 
			if( !empty( $args['description'] ) ) {
				echo '<p>'.esc_html( $args['description'] ).'</p>';
			}
			?>
			</div>
		</div>
		<?php
	}
}
