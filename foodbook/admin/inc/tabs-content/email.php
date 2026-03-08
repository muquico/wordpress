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


class Email_Settings_Tab extends Settings_Fields_Base {

  public function get_option_name() {
    return 'foodbook_options'; // set option name it will be same or different name
  }

   public function tab_setting_fields() {

        $this->start_fields_section([
            'title'   => esc_html__( 'Email Settings', 'foodbook' ),
            'icon'    => 'fa fa-envelope',
            'id'      => 'emailsettings'
        ]);

        $this->checkbox(
          [
            'title' => esc_html__( 'Active Email Notification', 'foodbook' ),
            'name'  => 'active-e-notification'
          ]
        );
        $this->checkbox(
          [
            'title' => esc_html__( 'Active Delivery Boy Assign Email Notification', 'foodbook' ),
            'name'  => 'active-order-assign-mail-notification'
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Subject Text', 'foodbook' ),
            'name'        => 'subject-text',
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Order Cancel Notification Text', 'foodbook' ),
            'name'        => 'on-cancel-text',
            'default'     => esc_html__( 'Order Cancel', 'foodbook' ),
            'placeholder' => esc_html__( 'Order Cancel', 'foodbook' ),
          ]
        );
      
        $this->text(
          [
            'title'       => esc_html__( 'Send To Cooking Notification Text', 'foodbook' ),
            'name'        => 'on-stc-text',
            'default'     => esc_html__( 'Send To Cooking', 'foodbook' ),
            'placeholder' => esc_html__( 'Send To Cooking', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Accept Cooking Notification Text', 'foodbook' ),
            'name'        => 'on-ac-text',
            'default'     => esc_html__( 'Accepted Cooking', 'foodbook' ),
            'placeholder' => esc_html__( 'Accepted Cooking', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Cooking Complete Notification Text', 'foodbook' ),
            'name'        => 'on-cc-text',
            'default'     => esc_html__( 'Cooking Completed', 'foodbook' ),
            'placeholder' => esc_html__( 'Cooking Completed', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'On The Way Notification Text', 'foodbook' ),
            'name'        => 'on-owd-text',
            'default'     => esc_html__( 'On The Way To Delivery', 'foodbook' ),
            'placeholder' => esc_html__( 'On The Way To Delivery', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Delivery Complete Notification Text', 'foodbook' ),
            'name'        => 'on-dc-text',
            'default'     => esc_html__( 'Delivery Completed', 'foodbook' ),
            'placeholder' => esc_html__( 'Delivery Completed', 'foodbook' ),
          ]
        );

        $this->text(
          [
            'title'       => esc_html__( 'Order Accepted Notification Text', 'foodbook' ),
            'name'        => 'on-ao-text',
            'default'     => esc_html__( 'Accept Order', 'foodbook' ),
            'placeholder' => esc_html__( 'Accept Order', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Order Failed Notification Text', 'foodbook' ),
            'name'        => 'on-of-text',
            'default'     => esc_html__( 'Order Failed', 'foodbook' ),
            'placeholder' => esc_html__( 'Order Failed', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Pre Order Notification Text', 'foodbook' ),
            'name'        => 'on-po-text',
            'default'     => esc_html__( 'Pre Order', 'foodbook' ),
            'placeholder' => esc_html__( 'Pre Order', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Order Processing Notification Text', 'foodbook' ),
            'name'        => 'on-p-text',
            'default'     => esc_html__( 'Processing', 'foodbook' ),
            'placeholder' => esc_html__( 'Processing', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Ready To Deliver Notification Text', 'foodbook' ),
            'name'        => 'on-rtd-text',
            'default'     => esc_html__( 'Ready To Delivery', 'foodbook' ),
            'placeholder' => esc_html__( 'Ready To Delivery', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Ready To Pickup Notification Text', 'foodbook' ),
            'name'        => 'on-rtp-text',
            'default'     => esc_html__( 'Ready To Pickup', 'foodbook' ),
            'placeholder' => esc_html__( 'Ready To Pickup', 'foodbook' ),
          ]
        ); 
        $this->text(
              [
                'title'       => esc_html__( 'Order Placed Notification Text', 'foodbook' ),
                'name'        => 'on-op-text',
                'default'     => esc_html__( 'Order Placed', 'foodbook' ),
                'placeholder' => esc_html__( 'Order Placed', 'foodbook' ),
              ]
        );
        
        $this->text(
          [
            'title'       => esc_html__( 'Email Template Header Text', 'foodbook' ),
            'name'        => 'et-header-text',
            'default'     => esc_html__( 'Thanks for shopping with us.', 'foodbook' ),
            'placeholder' => esc_html__( 'Thanks for shopping with us.', 'foodbook' ),
          ]
        );
        $this->text(
          [
            'title'       => esc_html__( 'Email Template Footer Text', 'foodbook' ),
            'name'        => 'et-footer-text',
            'default'     => esc_html__( 'Thanks for shopping with us.', 'foodbook' ),
            'placeholder' => esc_html__( 'Thanks for shopping with us.', 'foodbook' ),
          ]
        );
        $this->colorpicker(
          [
            'title'       => esc_html__( 'Email Template Header Background Color', 'foodbook' ),
            'name'        => 'et-bg-color',
          ]
        );

        $this->end_fields_section(); // End fields section
   }
}

new Email_Settings_Tab();