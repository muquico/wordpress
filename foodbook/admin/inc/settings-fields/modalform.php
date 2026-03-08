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
trait ModalForm {
    protected static $args;

    public function modalForm($args) {
        $default = [
            'button_title' => 'New',
            'modal_title'  => 'Create New POS Machine',
            'input_label'  => 'POS Machine Name',
            'input_placeholder' => 'Enter POS Machine Name',
            'save_button_label' => 'Save',
            'input_name' => 'pos_machine_name',
            'modal_id' => 'pos-machine-modal',
            'save_action' => 'create_pos_machine'
        ];

        self::$args = wp_parse_args($args, $default);
        
        self::modal_form_button_markup();
        self::modal_form_markup();
    }

    protected static function modal_form_button_markup() {
        ?>
        <div class="foodbook-admin-field">
            <div class="fb-field-group">
                <input type="button" class="fb-title-save-btn" id="open-modal-btn" value="<?php echo esc_attr(self::$args['button_title']); ?>">
            </div>
        </div>
        <?php
    }

    protected static function modal_form_markup() {
        ?>
        <div class="rb_popup_modal" id="<?php echo esc_attr(self::$args['modal_id']); ?>" style="display: none;">
            <div class="rb_modal_wrap">
                <div class="rb_modal">
                    <div class="rb_modal_inner">
                        <span class="rb_close_modal" id="close-modal">
                            <img src="<?php echo esc_url(plugins_url('/assets/img/icon/close.svg', __FILE__)); ?>" alt="close">
                        </span>
                        <div class="rb_modal_content">
                            <div class="rb_modal_title text-center">
                                <h3><?php echo esc_html(self::$args['modal_title']); ?></h3>
                            </div>
                            <div class="rb_modal_content_inner">
                                <label for="<?php echo esc_attr(self::$args['input_name']); ?>"><?php echo esc_html(self::$args['input_label']); ?>:</label>
                                <input type="text" id="<?php echo esc_attr(self::$args['input_name']); ?>" class="rb_input_style" placeholder="<?php echo esc_attr(self::$args['input_placeholder']); ?>">
                                <button id="save-pos-machine" class="rb_btn_fill"><?php echo esc_html(self::$args['save_button_label']); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        self::enqueue_modal_script();
    }
}
