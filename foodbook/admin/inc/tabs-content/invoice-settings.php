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


class Invoice_Settings_Tab extends Settings_Fields_Base {

  public function get_option_name() {
    return 'foodbook_options'; // set option name it will be same or different name
  }

   public function tab_setting_fields() {

        $this->start_fields_section([
            'title'   => esc_html__( 'Invoice Settings', 'foodbook' ),
            'icon'    => 'fas fa-file-invoice',
            'id'      => 'invoicesettings'
        ]);

        $this->selectbox(
          [
          'title' => esc_html__( 'Invoice Type', 'foodbook' ),
          'name'  => 'invoice_type',
          'options'   => [
            'normal' => esc_html__('Normal Printer', 'foodbook'),
            'thermal' => esc_html__('Thermal/Receipt Printer', 'foodbook'),
          ]
          ]
        );
        $this->media(
          [
            'title' => esc_html__( 'Logo Upload', 'foodbook' ),
            'name'  => 'invoice_logo',
          ]
        );
        $this->text(
          [
          'title' => esc_html__( 'Invoice header restaurant name', 'foodbook' ),
          'name'  => 'header_restaurant_name',
          ]
        );
        $this->text(
          [
          'title' => esc_html__( 'Invoice header restaurant Address', 'foodbook' ),
          'name'  => 'header_restaurant_address',
          ]
        );
        $this->text(
          [
          'title' => esc_html__( 'Invoice Footer Text', 'foodbook' ),
          'name'  => 'invoice_footer_text',
          ]
        );
        $this->number(
          [
          'title' => esc_html__( 'Thermal Invoice Width', 'foodbook' ),
          'name'  => 'thermal_invoice_width',
          'placeholder' => '270',
          'description' => esc_html__( 'Default width 270px based on 2inc thermal paper.', 'foodbook' )
          ]
        );
        $this->number(
          [
            'title' => esc_html__( 'Order details Font Size', 'foodbook' ),
            'name'  => 'ginv_main_font_size',
            'default'   => '16',
            'placeholder'   => '16'
          ]
        );
        $this->number(
          [
            'title' => esc_html__( 'Table Font Size', 'foodbook' ),
            'name'  => 'ginv_table_font_size',
            'default'   => '16',
            'placeholder'   => '16',
            'description' => esc_html__( '', 'foodbook' )
          ]
        );
		
        $this->number(
          [
            'title' => esc_html__( 'Header Text Font Size', 'foodbook' ),
            'name'  => 'ginv_header_text_font_size',
            'default'   => '18',
            'placeholder'   => '18',
          ]
        );
        $this->number(
          [
            'title' => esc_html__( 'Footer Text Font Size', 'foodbook' ),
            'name'  => 'ginv_footer_text_font_size',
            'default'   => '18',
            'placeholder'   => '18',
          ]
        );
     
        $this->checkbox(
          [
            'title' => esc_html__( 'Show Delivery Type', 'foodbook' ),
            'name'  => 'ginv_show_delivery_type'
          ]
        );
        $this->checkbox(
          [
            'title' => esc_html__( 'Show Payment Method', 'foodbook' ),
            'name'  => 'ginv_show_payment_method'
          ] 
        );
        $this->checkbox(
          [
            'title' => esc_html__( 'Show Billing Info Heading', 'foodbook' ),
            'name'  => 'ginv_show_billing_info_heading'
          ]
        );
        $this->checkbox(
          [
            'title' => esc_html__( 'Show Shipping Info ', 'foodbook' ),
            'name'  => 'ginv_show_shipping_info'
          ]
        );

        $this->end_fields_section(); // End fields section
   }
}

new Invoice_Settings_Tab();