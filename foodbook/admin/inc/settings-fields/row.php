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

trait Row {

	protected static $args;

	public function row( $args ) {

		$default = [
			'title' => '',
			'name'	=> '',
			'description'	=> '',
			'class'			=> '',
			'condition'		=> '',
			'placeholder'	=> ''
		];

		self::$args = wp_parse_args( $args, $default );

		self::row_markup();
		
	}

	protected static function row_markup() {

		$optionName = self::$optionName;
	    $args = self::$args;
	    $getData = self::$getOptionData;
	    $fieldName  = $args['name'];
	    $value = !empty( $getData[$fieldName] ) ? $getData[$fieldName] : '';

	    $conditionAttr = '';
	    if( !empty( $args['condition'] ) ) {
	      $conditionData = json_encode( $args['condition'] );
	      $conditionAttr = 'data-condition="'.esc_html($conditionData).'"';
	    }
		$field_name = $args['name'] ?? '';
		?>
		<div class="foodbook-admin-field <?php echo esc_attr( $args['class'] ); ?>" <?php echo $conditionAttr; ?>>


			<?php do_action("foodbook_tab_field_row_before_end",$field_name); ?>
		<!--
			<h4><?php echo esc_html( $args['title'] ); ?></h4>
			<div class="fb-field-group">
			<input type="number" name="<?php echo esc_attr( $optionName ).'['.$fieldName.']'; ?>" placeholder="<?php echo esc_attr( $args['placeholder'] );  ?>" value="<?php echo esc_attr( $value ); ?>" />
			<?php
			if( !empty( $args['description'] ) ) {
				echo '<p>'.esc_html( $args['description'] ).'</p>';
			}
			?>
			</div>

		-->
		</div>
		<?php
	}

	
}
