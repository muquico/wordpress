<?php
namespace FoodBook\Admin;
 /**
  * 
  * @package    FoodBook 
  * @since      3.0.0
  * @version    3.0.0
  * @author     ThemeLooks
  * @Websites:  http://themelooks.com/
  *
  */
 
abstract class Settings_Fields_Base {

  public static  $optionName;

  public static $getOptionData;

  use \FoodBook\Admin\Field\Checkbox;
  use \FoodBook\Admin\Field\Colorpicker;
  use \FoodBook\Admin\Field\MediaUpload;
  use \FoodBook\Admin\Field\Timepicker;
  use \FoodBook\Admin\Field\Textarea;
  use \FoodBook\Admin\Field\Text;
  use \FoodBook\Admin\Field\Selectbox;
  use \FoodBook\Admin\Field\Number;
  use \FoodBook\Admin\Field\TimezoneSelect;
  use \FoodBook\Admin\Field\Zipcode;
  use \FoodBook\Admin\Field\LocationSearch;
  use \FoodBook\Admin\Field\MultipleSelect;
  use \FoodBook\Admin\Field\Day_Based_Time;
  use \FoodBook\Admin\Field\kmFeeRepeater;
  use \FoodBook\Admin\Field\ZipcodeMultiInput;
  use \FoodBook\Admin\Field\Heading;
  use \FoodBook\Admin\Field\Button;
  use \FoodBook\Admin\Field\ModalForm;
  use \FoodBook\Admin\Field\Row;
  public function __construct() {

    self::$optionName = $this->get_option_name();
    self::$getOptionData = get_option(self::$optionName);

    $this->tab_setting_fields();

  }

  public function get_option_name() {}
  public function tab_setting_fields() {}

  public function start_fields_section( $args ) {

    $default = [
      'title'     => esc_html__( 'Title goes here', 'foodbook' ),
      'class'     => '',
      'icon'      => '',
      'id'        => '',
      'display'   => 'none',
    ];

    $args = wp_parse_args( $args, $default );

    ?>
    <div id="<?php echo esc_attr( $args['id'] ); ?>" data-tab="<?php echo esc_attr( $args['id'] ); ?>" class="<?php echo esc_attr( $args['class'] ); ?>" style="display: <?php echo esc_attr( $args['display'] ); ?>;">
      <div class="container">
        <div class="dashboard-content-wrap">
    <?php
    //
    if( !empty( $args['title'] ) ) {
      $icon = !empty( $args['icon'] ) ? '<i class="'.esc_attr( $args['icon'] ).'"></i>' : '';
      echo '<h2 class="tab-content-section-title">';
      echo $icon.esc_html( $args['title'] );
      do_action("foodbook_before_content_section_title_ends");
      echo '</h2>';
      
    }
    
    
    // Inner Tab
    if( !empty( $args['tabs'] ) ) {
      echo '<div class="child-tabs-wrap"><ul>';
      $i = 0;
      foreach( $args['tabs'] as $key => $tab ) {
        $i++;
        $activeClass = $i == 1 ? 'active' : '';
        echo '<li data-innertab="'.esc_attr( $key ).'" class="'.esc_attr( $activeClass ).'">'.esc_html( $tab ).'</li>';
      }
      echo '</ul></div>';
    }
  

  }

  public function end_fields_section() {
    echo '</div></div></div>';
  }
  
  public function tab_section_open( $args ) {
  
    echo '<div id="'.esc_attr( $args['id'] ).'" data-innertab-content="'.esc_attr( $args['id'] ).'" class="settings-inner-tab-content" style="display: none">';

      if( !empty( $args['title'] ) ) {
        echo '<h2>'.esc_html( $args['title'] ).'</h2>';
      }
    
  }

  public function tab_section_end($args = null) {
    $tab_id = $args['id'] ?? null;
    do_action("foodbook_before_tab_section_end", $tab_id);
    echo '</div>';
  }

}