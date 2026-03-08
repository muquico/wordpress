<?php
namespace FoodBook;
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

class Components
{

    /**
     * delivery_boy_assign_component 
     * @param  [obj] $order 
     * @return html        
     */

    public function delivery_boy_assign_component($order, $branch_id = '')
    {

        ?>
        <div class="delivery-boy fb_input_wrapper">
            <?php
            $boies = foodbook_get_branch_delivery_boy($branch_id);
            $asigned_boy = $order->get_meta('_order_delivery_boy');
            ?>
            <select class="fb_input_style" id="delivery_boy" name="delivery_boy">

                <?php
                foreach ($boies as $key => $boy) {
                    echo '<option value="' . esc_html($key) . '" ' . selected($key, $asigned_boy, false) . ' >' . esc_html($boy) . '</option>';
                }
                ?>
            </select>
            <button class="fb_btn_fill" id="delivery_assign" data-orderid="<?php echo esc_attr($order->get_id()); ?>">
                <?php esc_html_e('Assign', 'foodbook'); ?> </button>
        </div>
        <?php

    }

    /**
     * order_transfer_component 
     * 
     * @return html
     */
    public function order_transfer_component($order)
    {
        $branchID = $order->get_meta('_fb_pickup_branch');
        ?>
        <div class="order-transfer fb_input_wrapper">
            <?php
            $branch = foodbook_branch_list();
            ?>
            <select class="fb_input_style" id="branch_list" name="branch_id">
                <option value=""><?php esc_html_e('Select Branch', 'foodbook'); ?></option>
                <?php
                foreach ($branch as $key => $value) {
                    $selected = $branchID == esc_html($key) ? " selected " : "";
                    echo '<option value="' . esc_html($key) . '" ' . $selected . '>' . esc_html($value) . '</option>';
                }
                ?>
            </select>
            <button class="fb_btn_fill" id="order_transfer" data-orderid="<?php echo esc_attr($order->get_id()); ?>">
                <?php esc_html_e('Transfer', 'foodbook'); ?> </button>
        </div>
        <?php

    }

    /**
     * logout_url_html 
     * @return 
     */
    public function logout_url_html()
    {

        $options = get_option('foodbook_options');
        $admin_page = !empty($options['admin']) ? $options['admin'] : 'admin';

        $redirectUrl = home_url($admin_page);
        $logoutAnchor = '<a class="fb_btn_fill" href="' . esc_url(wp_logout_url($redirectUrl)) . '">' . esc_html__('Log Out', 'foodbook') . '</a>';
        $logoutAnchor = apply_filters('foodbook_filter_logout_anchor', $logoutAnchor);
        echo $logoutAnchor;
    }

    /**
     * filter_form_html  
     * Order Date filter html form 
     * @return
     */

    public function filter_form_html()
    {

        $currentDate = foodbook_current_date(true);
        $date = isset($_GET['date']) ? $_GET['date'] : $currentDate;

        $cssclass = apply_filters('foodbook_manager_input_css_class', "");
        $cssFilterBtnclass = apply_filters('foodbook_manager_filter_btn_css_class', "");

        ?>
        <div class="order-filter fb_mb_30 fb_mb_md_0">
            <label> <?php esc_html_e('Fecha de pedido:', 'foodbook'); ?> </label>
            <div class="filter-form-inner">
                <div class="fb_input_wrapper">
                    <input type="text" class="fb_input_style datepicker order-date <?php echo esc_attr($cssclass); ?> "
                        value="<?php echo esc_html($date); ?>" data-getdate="" name="date" required
                        id="admin-order-date-picker" />
                    <?php do_action("foodbook_before_manager_order_date_filter_button", foodbook_get_current_branch_id()); ?>
                    <button class="fb_btn_fill order-date-filter <?php echo esc_attr($cssFilterBtnclass); ?>" type="submit"
                        id="admin-order-date-filter"><?php esc_html_e('Filter', 'foodbook'); ?></button>
                </div>
            </div>
        </div>
        <?php

    }

    /**
     * [preorder_filter_form_html description]
     * @return [type] [description]
     */
    public function preorder_filter_form_html()
    {
        $currentDate = foodbook_current_date(true);
        ?>
        <div class="order-filter fb_mb_30 fb_mb_md_0">
            <label> <?php esc_html_e('Fecha de entrega:', 'foodbook'); ?> </label>
            <div class="filter-form-inner">
                <div class="fb_input_wrapper">
                    <input type="text" class="fb_input_style datepicker preorder-date"
                        value="<?php echo esc_html($currentDate); ?>" data-getdate="" name="date" required
                        id="admin-delivery-date-picker" />
                    <?php
                    if (foodbook_is_multi_branch() && current_user_can('administrator')):
                        ?>
                        <?php
                        $branch = foodbook_branch_list();
                        ?>
                        <select class="w-100" id="order-branch" name="branch" required>
                            <option value="0"><?php esc_html_e('All Branches', 'foodbook'); ?></option>
                            <?php
                            foreach ($branch as $key => $value)
                                echo '<option value="' . esc_attr($key) . '">' . esc_html($value) . '</option>';
                            ?>
                        </select>
                        <?php
                    endif;
                    ?>
                    <button class="fb_btn_fill delivery-date-filter" type="submit"
                        id="admin-delivery-date-filter"><?php esc_html_e('Filter', 'foodbook'); ?></button>
                    <?php if (apply_filters("foodbook_pos_should_display_pre_order_button", true)) { ?>
                        <!-- Toggle Switch: Current Orders ↔ Preorders -->
                        <div class="fb-order-type-toggle">
                            <span class="toggle-label-left"><?php esc_html_e('Pedidos actuales', 'foodbook'); ?></span>
                            <input type="checkbox" id="order-type-switch" class="toggle-switch-input" />
                            <label for="order-type-switch" class="toggle-switch-label">
                                <span class="toggle-switch-slider"></span>
                            </label>
                            <span class="toggle-label-right"><?php esc_html_e('Pedidos anticipados', 'foodbook'); ?></span>
                        </div>
                    <?php } ?>
                    <?php do_action("foodbook_after_preorder_filter_button") ?>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * [filter_area description]
     * @return [type] [description]
     */
    public function filter_area()
    {
        ?>
        <!-- Filtros por fecha -->
        <div class="fb_row admin-filter-area fb_align_items_end fb_mb_50">
            <div class="fb_col_md_6 <?php echo foodbook_is_user_role('delivery_boy') ? 'offset-3' : ''; ?>">
                <?php
                $this->filter_form_html();
                ?>
            </div>
            <?php
            if (!foodbook_is_user_role('delivery_boy')) {
                echo '<div class="fb_col_md_6">';
                $this->preorder_filter_form_html();
                echo '</div>';
            }
            ?>
        </div>
        <?php
    }


    /**
     * admin_filter_form_html  
     * Date admin filter html form 
     * @return
     */

    public function admin_filter_form_html()
    {

        $currentDate = foodbook_current_date(true);

        $date = isset($_GET['date']) ? $_GET['date'] : $currentDate;
        $admin_date_filter_css_class = apply_filters('foodbook_admin_date_filter_css_class', " col-md-6 col-12 ");
        $admin_branch_dropdown_css_class = apply_filters('foodbook_admin_branch_dropdown_css_class', " col-md-3 col-6 ");
        $admin_filter_button_css_class = apply_filters('foodbook_admin_filter_button_css_class', "   col-md-3 col-6 ");
        ?>
        <label> <?php esc_html_e('Filter By Order Date:', 'foodbook'); ?> </label>
        <form action="#" id="foodbook_filter" method="post">
            <div class="filter-form-inner row">
                <div class="input-group <?php echo esc_attr($admin_date_filter_css_class); ?>">
                    <input type="text" class="w-100 datepicker order-date" value="<?php echo esc_html($date); ?>"
                        data-getdate="" name="date" required id="admin-order-date-picker" />
                    <?php do_action("foodbook_after_order_date_picker") ?>
                </div>
                <?php
                if (foodbook_is_multi_branch()):
                    ?>
                    <div class="input-group col-md-3 col-6 <?php echo esc_attr($admin_branch_dropdown_css_class); ?>">
                        <?php
                        $branch = foodbook_branch_list();
                        ?>
                        <select class="w-100" id="order-branch" name="branch" required>
                            <option value="0"><?php esc_html_e('All Branches', 'foodbook'); ?></option>
                            <?php
                            foreach ($branch as $key => $value)
                                echo '<option value="' . esc_attr($key) . '">' . esc_html($value) . '</option>';
                            ?>
                        </select>
                    </div>
                    <?php
                endif;
                ?>
                <?php do_action('foodbook_before_admin_order_date_filter_button'); ?>
                <div class="input-group   <?php echo esc_attr($admin_filter_button_css_class); ?>">
                    <button class="w-100 fb-admin-btn" type="submit"
                        id="admin-order-date-filter"><?php esc_html_e('Filter', 'foodbook'); ?></button>
                </div>
            </div>
        </form>
        <?php

    }

    /**
     * status_button_html
     * @return html
     */
    public function status_button_html($order_id, $status)
    {

        $statusText = foodbook_getStatusText();

        $ao = $oc = $stc = $ac = $cc = $OWD = $DC = '';

        //
        if ($status == 'OC') {
            $oc = 'status-active';
            $ao = $stc = $ac = $cc = $OWD = $DC = 'fb-d-none';
        }

        // 
        if ($status == 'STC') {
            $ao = $oc = 'fb-d-none';
            $stc = 'status-active';
        }
        //
        if ($status == 'AO') {
            $ao = 'status-active';
        }
        // 
        if ($status == 'AC') {
            $ao = $oc = $stc = 'fb-d-none';
            $ac = 'status-active';
        }
        // 
        if ($status == 'CC') {
            $ao = $oc = $stc = $ac = 'fb-d-none';
            $cc = 'status-active';
        }
        // 
        if ($status == 'OWD') {
            $ao = $oc = $stc = $ac = $cc = 'fb-d-none';
            $OWD = 'status-active';
        }
        // 
        if ($status == 'DC') {
            $ao = $oc = $stc = $ac = $cc = $OWD = 'fb-d-none';
            $DC = 'status-active';
        }


        // // Don't show if user  delivery boy
        if (!foodbook_is_user_role('delivery_boy')):
            ?>
            <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="AO"
                class="accept-order  <?php echo esc_attr($ao); ?>"><?php echo esc_html($statusText['ao']); ?></span>
            <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="OC"
                class="order-cancel <?php echo esc_attr($oc); ?>"><?php echo esc_html($statusText['oc']); ?></span>

            <?php
            // Don't show if user not branch manager

            if (foodbook_is_user_role('branch_manager') || is_admin()):
                ?>
                <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="STC"
                    class="status-btn send-to-cooking <?php echo esc_attr($stc); ?>"><?php echo esc_html($statusText['stc']); ?></span>
                <?php
            endif;
            // Don't show if user not kitchen manager
            if (foodbook_is_user_role('kitchen_manager') || is_admin()):
                ?>
                <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="AC"
                    class="cooking-accept status-btn <?php echo esc_attr($ac); ?>"><?php echo esc_html($statusText['ac']); ?></span>
                <?php
            endif;
            ?>

            <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="CC"
                class="cooking-complete status-btn <?php echo esc_attr($cc); ?>"><?php echo esc_html($statusText['cc']); ?></span>

            <?php
        endif// end check Delivery boy user
        ?>

        <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="OWD"
            class="status-btn <?php echo esc_attr($OWD); ?>"><?php echo esc_html($statusText['otw']); ?></span>

        <span data-orderid="<?php echo esc_html($order_id); ?>" data-tracking-status="DC"
            class="cooking-accept status-btn <?php echo esc_attr($DC); ?>"><?php echo esc_html_e($statusText['dc']); ?></span>


        <?php

    }

    /**
     * status_button_html
     * @return html
     */

    function order_billing_shipping_details($order)
    {

        $billingName = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
        $shippingName = $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name();

        $billingAddress = [
            $order->get_billing_address_1(),
            $order->get_billing_address_2(),
            $order->get_billing_city(),
            $order->get_billing_postcode()
        ];

        $shippingAddress = [
            $order->get_shipping_address_1(),
            $order->get_shipping_address_2(),
            $order->get_shipping_city(),
            $order->get_shipping_postcode()
        ];

        ?>
        <div class="fb-address-wrapper">
            <div class="row">
                <div class="col-md-6">
                    <div class="fb-billing-address">
                        <h4><?php esc_html_e('Billing Information', 'foodbook'); ?></h4>
                        <?php
                        if (!empty(trim($billingName))) {
                            echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), $billingName) . '</p>';
                        }
                        echo '<p>' . sprintf(esc_html__('Phone: ', 'foodbook') . '<a href="tel:%1$s">%1$s</a>', $order->get_billing_phone()) . '</p>';

                        echo '<p>' . esc_html__('Address: ', 'foodbook') . esc_html(implode(', ', $billingAddress)) . '</p>';

                        ?>
                    </div>
                </div>

                <?php
                $checkAddress = array_filter($shippingAddress);
                if (!empty($checkAddress)):
                    ?>
                    <div class="col-md-6">
                        <div class="fb-shipping-address">
                            <h4><?php esc_html_e('Shipping Information', 'foodbook'); ?></h4>
                            <?php
                            if (!empty(trim($shippingName))) {
                                echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), $shippingName) . '</p>';
                            }
                            //
                            if (!empty($checkAddress)) {
                                //
                                echo '<p>' . esc_html__('Address: ', 'foodbook') . esc_html(implode(', ', $shippingAddress)) . '</p>';
                            }

                            ?>
                        </div>
                    </div>
                    <?php
                endif;
                ?>

            </div>
        </div>
        <?php
    }

    /**
     * [invoice_js_template description]
     * @return HTML
     */
    public function invoice_js_template()
    {

        ?>
        <div class="fb-invoice-template fb_modal_content_inner fb-modal-content-front-end-normal-print" style="display: none;">
            <style>
                @media print {
                    .fb-modal-content-front-end-normal-print {
                        margin: 50px !important;
                    }
                }

                .fb-modal-content-front-end-normal-print {
                    font-family: Arial, Helvetica, sans-serif !important;
                }

                .inv-address {
                    max-width: 50% !important;
                    width: 50% !important;
                    word-wrap: break-word !important;
                    overflow-wrap: break-word !important;
                }

                .inv-address .fb-billing-address *,
                .inv-address .fb-shipping-address * {
                    width: 100%;
                    max-width: 100%;
                    word-wrap: break-word !important;
                    overflow-wrap: break-word !important;
                }

                /*.fb-invoice-template.fb_modal_content_inner div.fb_order_table table,*/
                .fb-invoice-template.fb_modal_content_inner div.fb_order_table table thead tr th,
                .fb-invoice-template.fb_modal_content_inner div.fb_order_table table tbody tr td,
                .fb-invoice-template.fb_modal_content_inner div.fb_order_table table tfoot tr th {
                    <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                        padding: 10px 5px !important;
                    <?php else: ?>
                        padding: 10px 18px !important;
                    <?php endif; ?>
                    border-collapse: collapse !important;
                    text-align: left;
                    border: 1px solid #111 !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                        !important;
                }

                .fb-invoice-template div.fb_order_table thead tr th:last-child,
                .fb-invoice-template div.fb_order_table tbody tr td:last-child,
                .fb-invoice-template div.fb_order_table tfoot tr th:last-child {
                    width: 20% !important;
                    text-align: right !important;
                }

                .fb-invoice-template div.fb_order_table thead tr th:first-child,
                .fb-invoice-template div.fb_order_table tbody tr td:first-child,
                .fb-invoice-template div.fb_order_table tfoot tr th:first-child {
                    width: 35% !important;

                }

                .fb-modal-content-front-end-normal-print div.fb_order_table table tfoot tr th {
                    font-weight: normal;
                }

                .fb-invoice-template.fb_modal_content_inner div.inv-header-info div.inv-order-info p:first-child {
                    margin-top: 8px;
                }

                .fb-invoice-template.fb_modal_content_inner div.inv-header-info div.inv-order-info p,
                .fb-invoice-template.fb_modal_content_inner>div.inv-header-info div.inv-address .fb-billing-address p,
                .fb-invoice-template.fb_modal_content_inner>div.inv-header-info div.inv-address .fb-shipping-address p {
                    margin-top: 0px;
                    margin-bottom: 0px;
                    line-height: 1.25;
                    font-size:
                        <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                        !important;
                }

                p.restaurant_name {
                    margin-top: 10px !important;
                    margin-bottom: 0px !important;
                    line-height: 1.25;
                    font-size:
                        <?= foodbook_getOptionData("ginv_header_text_font_size", "18") . "px" ?>
                        !important;
                }

                p.restaurant_address {
                    margin-top: 5px !important;
                    margin-bottom: 0px !important;
                    line-height: 1.25;
                    font-size:
                        <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                        !important;

                }

                p.customer_note {
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                        !important;
                    line-height: 1.25;
                }

                p.invoice_footer_text {
                    margin-top: 14px !important;
                    margin-bottom: 0px !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_footer_text_font_size", "18") . "px" ?>
                        !important;
                    line-height: 1.25;
                }

                .fb-invoice-template.fb_modal_content_inner .fb_order_table table {
                    margin-bottom: 32px !important;
                }

                .fb-modal-content-front-end-normal-print .fb_order_table table tbody tr td ul.wc-item-meta {
                    list-style: none !important;
                    padding-left: 0px;
                    padding-bottom: 0px;
                    margin-bottom: 0px;
                    margin-top: 0px !important;
                    padding-top: 0px !important;

                }

                .fb-modal-content-front-end-normal-print .fb_order_table tbody tr td ul.wc-item-meta li {
                    line-height: 1.25 !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                        !important;
                    display: list-item !important;

                }

                .fb-modal-content-front-end-normal-print .fb_order_table table tbody tr td ul.wc-item-meta li::before {
                    content: none !important;
                }

                .fb-modal-content-front-end-normal-print .fb_order_table table tbody tr td ul.wc-item-meta li p {
                    margin-top: 0px !important;
                    margin-bottom: 10px !important;
                    line-height: 1.25 !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                        !important;
                    display: block !important;

                }

                .fb-modal-content-front-end-normal-print .fb_order_table table tbody tr td ul.wc-item-meta li strong.wc-item-meta-label {
                    display: block !important;
                    float: left !important;
                    line-height: 1.25 !important;
                    clear: both !important;
                    margin-bottom: 0px !important;
                    font-size:
                        <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                        !important;
                }

                .fb-modal-content-front-end-normal-print .fb_order_table table tbody tr td ul.wc-item-meta li:last-child p {
                    margin-bottom: 0px !important;
                }

                .fb-invoice-template.fb_modal_content_inner .fb_order_table table tbody tr td ul.wc-item-meta {
                    list-style: none;
                    margin: 0;
                    padding: 0;
                }

                p.customer_note {
                    margin-top: 0px !important;
                    margin-bottom: 0px !important;
                    font-size: 14px !important;
                    line-height: 1.25;
                }

                .fb-invoice-template.fb_modal_content_inner .fb_order_table table tbody tr td ul.wc-item-meta li {
                    margin-bottom: 0px !important;
                    display: list-item !important;
                }

                .fb-invoice-template.fb_modal_content_inner .fb_order_table table tbody tr td ul.wc-item-meta li strong {
                    display: inline-block;
                    margin-bottom: 0px;
                }

                .fb-invoice-template.fb_modal_content_inner .fb_order_table table tbody tr td ul.wc-item-meta li p {
                    display: inline-block;
                    margin-top: 0px;
                }

                .fb-invoice-template.fb_modal_content_inner .inv-header-info .inv-address .fb-billing-address {
                    margin-bottom: 10px !important;
                }
            </style>
            <?php
            $orderIdHtml = '<p class="order-id">' . esc_html__('Order ID: #', 'foodbook') . ' {{data.order_id}}</p>';

            $orderIdHtml = apply_filters("foodbook_filter_order_id_html_in_print", $orderIdHtml);
            $showDeliveryPickupTime = true;
            $showDeliveryPickupTime = apply_filters("foodbook_filter_show_delivery_pickup_time", $showDeliveryPickupTime);


            // Logo
            $this->invoice_logo();
            // Header text restaurant name
            $this->invoice_header_text();

            ?>

            <div class="inv-header-info">
                <div class="inv-order-info" style="float: left">
                    <?php echo $orderIdHtml; ?>
                    <# if(data.is_multi_branch) { #>
                        <p class="order-id"><?php esc_html_e('Branch Name: ', 'foodbook'); ?>{{data.branch_name}} </p>
                        <# } #>
                            <p class="order-id"><?php esc_html_e('Order Date:', 'foodbook'); ?> {{data.created_date}} /
                                {{data.order_time}}</p>
                            <?php if (!empty(foodbook_getOptionData("ginv_show_delivery_type"))): ?>
                                <p class="order-id">
                                    <?php echo sprintf(esc_html__('Delivery Type: %s', 'foodbook'), "{{data.delivery_type}}"); ?>
                                </p>
                            <?php endif; ?>
                            <# if( data.inrestaurant_table_number ){ #>
                                <p class="order-id">
                                    <?php echo sprintf(esc_html__('Table Number: %s', 'foodbook'), "{{data.inrestaurant_table_number}}"); ?>
                                </p>
                                <# } #>
                                    <?php if ($showDeliveryPickupTime): ?>
                                        <p class="order-id">
                                            <?php echo sprintf(esc_html__('Order Delivery/Pickup Time: %s', 'foodbook'), "{{data.delivery_date+' / '+data.pickup_time}}"); ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if (!empty(foodbook_getOptionData("ginv_show_payment_method"))): ?>
                                        <p class="order-id">
                                            <?php echo sprintf(esc_html__('Payment Method: %s', 'foodbook'), "{{data.payment_method}}"); ?>
                                        </p>
                                    <?php endif; ?>
                </div>
                <div class="inv-address" style="float: right">
                    <div class="fb-billing-address">
                        <?php if (!empty(foodbook_getOptionData("ginv_show_billing_info_heading"))): ?>
                            <p><b><?php esc_html_e('Billing Information', 'foodbook'); ?></b></p>
                        <?php endif; ?>
                        <# if( data.order_address.billing_name ){ #>
                            <?php echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), "{{data.order_address.billing_name}}") . '</p>'; ?>
                            <# } if( data.order_address.billing_name ){ #>
                                <?php echo '<p>' . sprintf(esc_html__('Phone: ', 'foodbook') . '<a href="tel:%1$s">%1$s</a>', "{{data.order_address.billing_phone}}") . '</p>'; ?>
                                <# } #>
                                    <?php echo '<p>' . esc_html__('Address: ', 'foodbook') . '{{data.order_address.billing_address}}</p>'; ?>
                    </div>
                    <?php if (!empty(foodbook_getOptionData("ginv_show_shipping_info"))): ?>
                        <# if( data.order_address.shipping_address ) { #>
                            <div class="fb-shipping-address">
                                <p><b><?php esc_html_e('Shipping Information', 'foodbook'); ?></b></p>
                                <?php
                                echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), "{{data.order_address.shipping_name}}") . '</p>';
                                echo '<p>' . esc_html__('Address: ', 'foodbook') . '{{data.order_address.shipping_address}}</p>';

                                ?>
                            </div>
                            <#}#>
                            <?php endif; ?>

                </div>
            </div>

            <div class="fb_order_table">
                <table>
                    <thead>
                        <tr>
                            <th><?php esc_html_e('Item Name', 'foodbook'); ?></th>
                            <th><?php esc_html_e('Extra Item', 'foodbook'); ?></th>
                            <th><?php esc_html_e('Total', 'foodbook'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <# _.each( data.order_items, function( item ) { #>
                            <tr>
                                <td>{{item.item_name}} X {{item.item_qty}}</td>
                                <td>{{{item.item_meta_data}}}</td>
                                <td>{{{item.item_total_price}}}</td>
                            </tr>
                            <# } ) #>
                    </tbody>
                    <tfoot>
                        <# if( data.discount_display ) { #>
                            <tr>
                                <th rowspan="1" colspan="1"></th>
                                <th rowspan="1" colspan="1"><?php esc_html_e('Discount:', 'foodbook'); ?></th>
                                <th rowspan="1" colspan="1">- {{{data.discount_display}}}</th>
                            </tr>
                            <# } #>

                                <# if( data.order_shipping_total ) { #>
                                    <tr>
                                        <th rowspan="1" colspan="1"></th>
                                        <th rowspan="1" colspan="1"><?php esc_html_e('Shipping Fee', 'foodbook'); ?></th>
                                        <th rowspan="1" colspan="1">{{{data.order_shipping_total}}}</th>
                                    </tr>
                                    <# } #>
                                        <# if( data.order_total_fees ) { _.each( data.get_fees, function( item ) { #>
                                            <tr>
                                                <th rowspan="1" colspan="1"></th>
                                                <th rowspan="1" colspan="1">{{{item.name}}}</th>
                                                <th rowspan="1" colspan="1">{{{item.amount}}}</th>
                                            </tr>
                                            <# })} <!-- Tax -->
                                                if( data.get_tax_totals ) {
                                                _.each( data.get_tax_totals, function( item ) {
                                                #>
                                                <tr>
                                                    <th rowspan="1" colspan="1"></th>
                                                    <th rowspan="1" colspan="1">{{{item.label}}}</th>
                                                    <th rowspan="1" colspan="1">{{{item.formatted_amount}}}</th>
                                                </tr>
                                                <# } )} #>
                                                    <tr>
                                                        <th rowspan="1" colspan="1"></th>
                                                        <th rowspan="1" colspan="1"><?php esc_html_e('Total', 'foodbook'); ?>
                                                        </th>
                                                        <th rowspan="1" colspan="1">{{{data.order_total}}}</th>
                                                    </tr>
                                                    <?php do_action("foodbook_after_total_row_print"); ?>
                    </tfoot>
                </table>
                <?php do_action("foodbook_after_fb_order_table_print"); ?>
                <# if( data.customer_note ){ #>
                    <p class="customer_note"><?php esc_html_e('Note:', 'foodbook'); ?> {{data.customer_note}}</p>
                    <# } #>
            </div>
            <?php
            // Footer text
            $this->invoice_footer_text();
            ?>
        </div>
        <?php

    }

    /**
     * [thermal_printer_invoice_template description]
     * @return HTML
     */
    public function thermal_printer_invoice_template()
    {
        $thermalInvoiceWidth = foodbook_getOptionData('thermal_invoice_width', '270');


        ?>
        <div style="padding: 0px 15px;">
            <div class="fb-invoice-template thermal-printer-receipt fb_modal_content_inner thermal-printer-receipt-frontend-admin"
                style="display: none;">
                <style>
                    @page {
                        margin: 30px 2px;
                    }

                    .thermal-printer-receipt {
                        width:<?php echo $thermalInvoiceWidth ? $thermalInvoiceWidth.'px;' : '270px;'; ?>
                        padding: 50px 0px !important;
                    }

                    .fb_order_table table,
                    .fb_order_table table th,
                    .fb_order_table table td {
                        border: 1px solid #111 !important;
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            padding: 10px 5px !important;
                        <?php else: ?>
                            padding: 10px 18px !important;
                        <?php endif; ?>
                        border-collapse: collapse !important
                    }

                    .fb_order_table_frontend_admin,
                    .fb_order_table_frontend_admin>* {
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            width: <?php echo $thermalInvoiceWidth; ?>px !important;
                            max-width: <?php echo $thermalInvoiceWidth; ?>px !important;
                        <?php else: ?>
                            width: 100% !important;
                            max-width: 100% !important;
                        <?php endif; ?>

                    }

                    .fb_order_table_frontend_admin table {
                        border-collapse: collapse !important;
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            margin-bottom: 15px !important;
                        <?php else: ?>
                            margin-bottom: 32px !important;
                        <?php endif; ?>
                    }

                    .fb_order_table_frontend_admin table tbody tr td:last-child,
                    .fb_order_table_frontend_admin table thead tr th:last-child,
                    .fb_order_table_frontend_admin table tfoot tr th:last-child {
                        text-align: right !important;

                    }

                    .fb_order_table_frontend_admin table tbody tr td,
                    .fb_order_table_frontend_admin table thead tr th,
                    .fb_order_table_frontend_admin table tfoot tr th {
                        font-weight: normal !important;
                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;

                    }

                    .fb_order_table_frontend_admin table thead tr th {
                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;
                    }

                    .thermal-printer-receipt *,
                    .fb_order_table_frontend_admin * {
                        overflow-wrap: break-word !important;
                        word-wrap: break-word !important;
                        font-family: Arial, Helvetica, monospace !important;
                    }

                    <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>

                        .thermal-printer-receipt-frontend-admin .inv-header-info {
                            width: <?php echo $thermalInvoiceWidth . 'px !important;'; ?>
                            max-width: <?php echo $thermalInvoiceWidth . 'px !important;'; ?>
                        }

                    <?php endif; ?>
                    .fb_order_table_frontend_admin table tbody tr td ul.wc-item-meta {
                        list-style: none !important;
                        padding-left: 0px;
                        padding-bottom: 0px;
                        margin-bottom: 0px;
                        margin-top: 0px !important;
                        padding-top: 0px !important;


                    }

                    .fb_order_table_frontend_admin table tbody tr td ul.wc-item-meta li {
                        line-height: 1.25 !important;
                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;
                        display: list-item !important;

                    }

                    .fb_order_table_frontend_admin table tbody tr td ul.wc-item-meta li::before {
                        content: none !important;
                    }

                    .fb_order_table_frontend_admin table table tbody tr td ul.wc-item-meta li p {
                        margin-top: 0px !important;
                        margin-bottom: 10px !important;
                        line-height: 1.25 !important;
                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;
                        display: block !important;

                    }

                    .fb_order_table_frontend_admin table table tbody tr td ul.wc-item-meta li strong.wc-item-meta-label {
                        display: block !important;
                        float: left !important;
                        line-height: 1.25 !important;
                        clear: both !important;
                        margin-bottom: 0px !important;
                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;
                    }

                    .fb_order_table_frontend_admin table table tbody tr td ul.wc-item-meta li:last-child p {
                        margin-bottom: 0px !important;
                    }

                    .fb_order_table_frontend_admin table table tbody tr td ul.wc-item-meta li:first-child {
                        margin-top: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;

                    }

                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-order-info p,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-billing-address p,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-shipping-address p {
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        line-height: 1.25 !important;
                        font-size: <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?> !important;
                    }

                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-billing-address>p:first-child b,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-shipping-address>p:first-child b {
                        font-size: <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?> !important;
                    }

                    .fb_order_table_frontend_admin,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-order-info>p:first-child,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-billing-address>p:first-child,
                    .thermal-printer-receipt-frontend-admin .inv-header-info .inv-address .fb-shipping-address>p:first-child {
                        margin-top: 14px !important;
                        margin-bottom: 3px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        line-height: 1.25 !important;
                    }

                    .fb_modal_content.fb_modal_content_inner h4 {
                        margin-bottom: 0px !important;
                    }

                    .thermal-printer-receipt-frontend-admin p.restaurant_name {
                        margin-top: 10px !important;
                        margin-bottom: 0px !important;
                        line-height: 1.25;
                        font-size: <?= foodbook_getOptionData("ginv_header_text_font_size", "18") . "px" ?> !important;
                    }

                    .thermal-printer-receipt-frontend-admin p.invoice_footer_text {
                        margin-top: 14px !important;
                        margin-bottom: 0px !important;
                        font-size: <?= foodbook_getOptionData("ginv_footer_text_font_size", "18") . "px" ?> !important;
                        line-height: 1.25;
                    }

                    .thermal-printer-receipt-frontend-admin p.customer_note {
                        margin-top: 14px !important;
                        margin-bottom: 0px !important;
                        font-size: <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?> !important;
                        line-height: 1.25;
                    }

                    .thermal-printer-receipt-frontend-admin p.restaurant_address {
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        font-size: <?= foodbook_getOptionData("ginv_main_font_size", "18") . "px" ?> !important;
                        line-height: 1.25;
                    }
                </style>
                <div class="inv-header-info">
                    <?php
                    $orderIdHtml = '<p class="order-id">' . esc_html__('Order ID: #', 'foodbook') . ' {{data.order_id}}</p>';

                    $orderIdHtml = apply_filters("foodbook_filter_order_id_html_in_print", $orderIdHtml);
                    $showDeliveryPickupTime = true;
                    $showDeliveryPickupTime = apply_filters("foodbook_filter_show_delivery_pickup_time", $showDeliveryPickupTime);
                    // Logo
                    $this->invoice_logo();
                    // Header text restaurant name
                    $this->invoice_header_text();
                    ?>
                    <div class="inv-order-info">
                        <?php echo $orderIdHtml; ?>
                        <# if(data.is_multi_branch) { #>
                            <p class="order-id"><?php esc_html_e('Branch Name: ', 'foodbook'); ?>{{data.branch_name}} </p>
                            <# } #>
                                <p class="order-id"><?php esc_html_e('Order Date:', 'foodbook'); ?> {{data.created_date}} /
                                    {{data.order_time}}</p>
                                <?php if (!empty(foodbook_getOptionData("ginv_show_delivery_type"))): ?>
                                    <p class="order-id">
                                        <?php echo sprintf(esc_html__('Delivery Type: %s', 'foodbook'), "{{data.delivery_type}}"); ?>
                                    </p>
                                <?php endif; ?>
                                <# if( data.inrestaurant_table_number ){ #>
                                    <p class="order-tble-number">
                                        <?php echo sprintf(esc_html__('Table Number: %s', 'foodbook'), "{{data.inrestaurant_table_number}}"); ?>
                                    </p>
                                    <# } #>
                                        <?php if ($showDeliveryPickupTime): ?>
                                            <p class="order-id">
                                                <?php echo sprintf(esc_html__('Order Delivery/Pickup Time: %s', 'foodbook'), "{{data.delivery_date+' / '+data.pickup_time}}"); ?>
                                            </p>
                                        <?php endif; ?>

                                        <?php if (!empty(foodbook_getOptionData("ginv_show_payment_method"))): ?>
                                            <p class="order-id">
                                                <?php echo sprintf(esc_html__('Payment Method: %s', 'foodbook'), "{{data.payment_method}}"); ?>
                                            </p>
                                        <?php endif; ?>
                    </div>
                    <div class="inv-address">
                        <div class="fb-billing-address">
                            <?php if (!empty(foodbook_getOptionData("ginv_show_billing_info_heading"))): ?>
                                <p><b><?php esc_html_e('Billing Information', 'foodbook'); ?></b></p>
                            <?php endif; ?>
                            <# if( data.order_address.billing_name ){ #>
                                <?php echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), "{{data.order_address.billing_name}}") . '</p>'; ?>
                                <# } if( data.order_address.billing_name ){ #>
                                    <?php echo '<p>' . sprintf(esc_html__('Phone: ', 'foodbook') . '%1$s', "{{data.order_address.billing_phone}}") . '</p>'; ?>
                                    <# } #>
                                        <?php echo '<p>' . esc_html__('Address: ', 'foodbook') . '{{data.order_address.billing_address}}</p>'; ?>
                        </div>
                        <?php if (!empty(foodbook_getOptionData("ginv_show_shipping_info"))): ?>

                            <# if( data.order_address.shipping_address ) { #>
                                <div class="fb-shipping-address">
                                    <p><b><?php esc_html_e('Shipping Information', 'foodbook'); ?></b></p>
                                    <?php
                                    echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), "{{data.order_address.shipping_name}}") . '</p>';
                                    echo '<p>' . esc_html__('Address: ', 'foodbook') . '{{data.order_address.shipping_address}}</p>';
                                    ?>
                                </div>
                                <#}#>

                        </div>
                    <?php endif; ?>
                </div>

                <div class="fb_order_table fb_order_table_frontend_admin" style="page-break-inside: avoid">
                    <table>
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Item Name', 'foodbook'); ?></th>

                                <th><?php esc_html_e('Total', 'foodbook'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <# _.each( data.order_items, function( item ) { #>
                                <tr>
                                    <td>
                                        {{item.item_name}} X {{item.item_qty}}

                                        {{{item.item_meta_data}}}
                                    </td>

                                    <td>{{{item.item_total_price}}}</td>
                                </tr>
                                <# } ) #>
                        </tbody>
                        <tfoot>
                            <# if( data.discount_display ) { #>
                                <tr>
                                    <th rowspan="1" colspan="1"><?php esc_html_e('Discount:', 'foodbook'); ?></th>
                                    <th rowspan="1" colspan="1">- {{{data.discount_display}}}</th>
                                </tr>
                                <# } #>

                                    <# if( data.order_shipping_total ) { #>
                                        <tr>
                                            <th rowspan="1" colspan="1"><?php esc_html_e('Shipping Fee', 'foodbook'); ?></th>
                                            <th rowspan="1" colspan="1">{{{data.order_shipping_total}}}</th>
                                        </tr>
                                        <# } #>
                                            <# if( data.get_fees ) { _.each( data.get_fees, function( item ) { #>
                                                <tr>
                                                    <th rowspan="1" colspan="1">{{{item.name}}}</th>
                                                    <th rowspan="1" colspan="1">{{{item.amount}}}</th>
                                                </tr>
                                                <# } )} <!-- Tax -->
                                                    if( data.get_tax_totals ) {
                                                    _.each( data.get_tax_totals, function( item ) {
                                                    #>
                                                    <tr>
                                                        <th rowspan="1" colspan="1">{{{item.label}}}</th>
                                                        <th rowspan="1" colspan="1">{{{item.formatted_amount}}}</th>
                                                    </tr>
                                                    <# } )} #>
                                                        <tr>
                                                            <th rowspan="1" colspan="1">
                                                                <?php esc_html_e('Total', 'foodbook'); ?>
                                                            </th>
                                                            <th rowspan="1" colspan="1">{{{data.order_total}}}</th>
                                                        </tr>
                                                        <?php do_action("foodbook_after_total_row_print"); ?>
                        </tfoot>
                    </table>
                    <?php do_action("foodbook_after_fb_order_table_print"); ?>
                    <# if( data.customer_note ){ #>
                        <p class="customer_note"><?php esc_html_e('Note:', 'foodbook'); ?> {{data.customer_note}}</p>
                        <# } #>

                </div>
                <?php
                // restaurant footer text
                $this->invoice_footer_text();
                ?>
            </div>
        </div>
        <?php

    }


    /**
     * invoice_template
     * @return html
     */
    public function invoice_template_wpadmin($order)
    {



        $order_id = $order->get_id();
        $paymentMethod = $order->get_payment_method_title();
        $pickup_time = $order->get_meta('_pickup_time');
        $delivery_type = foodbook_get_delivery_type_name($order->get_meta('_delivery_type'));
        $tableNumber = $order->get_meta('_inrestaurant_table_number');

        // address
        $billingName = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
        $shippingName = $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name();

        $billingAddress = [
            $order->get_billing_address_1(),
            $order->get_billing_address_2(),
            $order->get_billing_city(),
            $order->get_billing_postcode()
        ];

        $shippingAddress = [
            $order->get_shipping_address_1(),
            $order->get_shipping_address_2(),
            $order->get_shipping_city(),
            $order->get_shipping_postcode()
        ];

        // Check print type
        $invoiceType = foodbook_getOptionData('invoice_type');

        if ($invoiceType != 'thermal') {
            $pinterType = '';
        } else {
            $pinterType = ' thermal-printer-receipt';
        }

        $thermalInvoiceWidth = foodbook_getOptionData('thermal_invoice_width', '270');
        ?>
        <style type="text/css">
            .thermal-printer-receipt {
                width: <?php echo $thermalInvoiceWidth ? $thermalInvoiceWidth.'px;' : '270px;'; ?>
            }
        </style>
        <div class="" style="padding:0px 15px">

            <div class="fb-invoice-template fb_modal_content_inner<?php echo esc_html($pinterType); ?> thermal-printer-receipt-backend-admin "
                style="display: none;">
                <style>
                    @page {
                        margin: 30px 2px;
                    }

                    .thermal-printer-receipt {
                        width:<?php echo $thermalInvoiceWidth ? $thermalInvoiceWidth : '270'; ?>px;
                        padding: 50px 0px !important;
                    }

                    .fb_order_table table,
                    .fb_order_table table th,
                    .fb_order_table table td {
                        border: 1px solid #111 !important;
                    }

                    .fb_order_table_backend_admin,
                    .fb_order_table_backend_admin>* {
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            width: <?php echo $thermalInvoiceWidth; ?>px !important;
                            max-width: <?php echo $thermalInvoiceWidth; ?> px !important;
                        <?php else: ?>
                            width: 100% !important;
                            max-width: 100% !important;
                        <?php endif; ?>
                    }

                    .fb_order_table_backend_admin table {
                        border-collapse: collapse !important;
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            margin-bottom: 15px !important;
                        <?php else: ?>
                            margin-top: 15px !important;
                            margin-bottom: 32px !important;
                        <?php endif; ?>
                    }

                    .fb_order_table_backend_admin table tbody tr td:last-child,
                    .fb_order_table_backend_admin table thead tr th:last-child,
                    .fb_order_table_backend_admin table tfoot tr th:last-child {
                        text-align: right !important;
                        width: 40% !important;
                        max-width: 40% !important;
                    }

                    .fb_order_table_backend_admin table tbody tr td,
                    .fb_order_table_backend_admin table thead tr th,
                    .fb_order_table_backend_admin table tfoot tr th {

                        font-size: <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?> !important;
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            padding: 10px 5px !important;
                        <?php else: ?>
                            padding: 10px 18px !important;
                        <?php endif; ?>

                    }

                    .fb_order_table_backend_admin table tfoot tr th {
                        font-weight: normal !important;
                    }

                    .thermal-printer-receipt-backend-admin,
                    .thermal-printer-receipt *,
                    .fb_order_table_backend_admin * {
                        overflow-wrap: break-word !important;
                        word-wrap: break-word !important;
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            font-family: Arial, Helvetica, monospace !important;
                        <?php else: ?>
                            font-family: Arial, Helvetica, sans-serif !important;
                        <?php endif; ?>

                    }

                    <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                        .thermal-printer-receipt-backend-admin .inv-header-info {
                            width:
                                <?php echo $thermalInvoiceWidth; ?>
                                px !important;
                            max-width:
                                <?php echo $thermalInvoiceWidth; ?>
                                px !important;
                        }

                    <?php endif; ?>

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta {
                        list-style: none !important;
                        padding-left: 0px;
                        padding-bottom: 0px;
                        margin-bottom: 0px;
                        margin-top: 0px !important;
                        padding-top: 0px !important;

                    }

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li {
                        line-height: 1.25 !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                            !important;
                        display: list-item !important;
                    }

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li::before {
                        content: none !important;
                    }

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li p {
                        margin-top: 0px !important;
                        margin-bottom: 10px !important;
                        line-height: 1.25 !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                            !important;
                        display: block !important;

                    }

                    .fb_order_table_backend_admin table tbody tr td ul li strong.wc-item-meta-label {
                        display: block !important;
                        float: left !important;
                        line-height: 1.25 !important;
                        clear: both !important;
                        margin-bottom: 0px !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                            !important;
                    }

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li:last-child {
                        margin-bottom: 0px !important;

                    }

                    .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li p:last-child {
                        margin-top: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;

                    }

                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-order-info p,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-billing-address p,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-shipping-address p {
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        line-height: 1.25 !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                            !important;
                    }

                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-billing-address>p:first-child b,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-shipping-address>p:first-child b {
                        font-size:
                            <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                            !important;
                    }


                    .fb_order_table_backend_admin,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-order-info>p:first-child,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-billing-address>p:first-child,
                    .thermal-printer-receipt-backend-admin .inv-header-info .inv-address .fb-shipping-address>p:first-child {
                        margin-top: 14px !important;
                        margin-bottom: 3px !important;
                        padding-top: 0px !important;
                        padding-bottom: 0px !important;
                        line-height: 1.25 !important;
                    }

                    .fb_modal_content.fb_modal_content_inner h4 {
                        margin-bottom: 0px !important;
                    }

                    .thermal-printer-receipt-backend-admin p.restaurant_name {
                        margin-top: 10px !important;
                        margin-bottom: 0px !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_header_text_font_size", "18") . "px" ?>
                            !important;
                        line-height: 1.25;
                    }

                    .thermal-printer-receipt-backend-admin p.invoice_footer_text {
                        margin-top: 14px !important;
                        margin-bottom: 0px !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_footer_text_font_size", "18") . "px" ?>
                            !important;
                        line-height: 1.25;
                    }

                    .thermal-printer-receipt-backend-admin p.customer_note {
                        margin-top: 0px !important;
                        margin-bottom: 0px !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                            !important;
                        line-height: 1.25;
                    }

                    .thermal-printer-receipt-backend-admin p.restaurant_address {
                        <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                            margin-top: 0px !important;
                        <?php else: ?>
                            margin-top: 5px !important;
                        <?php endif; ?>
                        margin-bottom: 0px !important;
                        font-size:
                            <?= foodbook_getOptionData("ginv_main_font_size", "16") . "px" ?>
                            !important;
                        line-height: 1.25;
                    }

                    <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>

                        .thermal-printer-receipt-backend-admin .inv-header-info .inv-order-info,
                        .thermal-printer-receipt-backend-admin .inv-header-info .inv-address {
                            width: 50% !important;
                            max-width: 50% !important;
                        }

                        .fb_order_table_backend_admin table thead tr th,
                        .fb_order_table_backend_admin table tbody tr td,
                        .fb_order_table_backend_admin table tfoot tr th {
                            word-wrap: break-word !important;
                            overflow-wrap: break-word !important;
                            <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                                padding: 10px 5px !important;
                            <?php else: ?>
                                padding: 10px 18px !important;
                            <?php endif; ?>
                        }

                        .fb_order_table_backend_admin table thead tr th:first-child,
                        .fb_order_table_backend_admin table tbody tr td:first-child,
                        .fb_order_table_backend_admin table tfoot tr th:first-child {
                            width: 35% !important;
                            max-width: 35% !important;
                        }

                        .fb_order_table_backend_admin table thead tr th:last-child,
                        .fb_order_table_backend_admin table tbody tr td:last-child,
                        .fb_order_table_backend_admin table tfoot tr th:last-child {
                            width: 20% !important;
                            max-width: 20% !important;
                            text-align: right !important;
                        }

                        .fb_order_table_backend_admin table tfoot tr th {
                            font-weight: normal !important;
                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta {
                            list-style: none !important;
                            padding-left: 0px;
                            padding-bottom: 0px;
                            margin-bottom: 0px;
                            margin-top: 0px !important;
                            padding-top: 0px !important;

                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li {
                            line-height: 1.25 !important;
                            font-size:
                                <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                                !important;
                            display: list-item;
                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li::before {
                            content: none !important;
                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li p {
                            margin-top: 0px !important;
                            margin-bottom: 10px !important;
                            line-height: 1.25 !important;
                            font-size:
                                <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                                !important;
                            display: block !important;

                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li strong.wc-item-meta-label {
                            display: block !important;
                            float: left !important;
                            line-height: 1.25 !important;
                            clear: both !important;
                            margin-bottom: 0px !important;
                            font-size:
                                <?= foodbook_getOptionData("ginv_table_font_size", "16") . "px" ?>
                                !important;
                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li:last-child p {
                            margin-bottom: 0px !important;
                        }

                        .fb_order_table_backend_admin table tbody tr td ul.wc-item-meta li:first-child {
                            margin-top: 0px !important;
                            padding-top: 0px !important;
                            padding-bottom: 0px !important;

                        }

                        .inv-header-info .inv-address .fb-billing-address {
                            margin-bottom: 10px !important;
                        }

                        @media print {
                            .thermal-printer-receipt-backend-admin {
                                margin: 50px !important;
                                <?php if (foodbook_getOptionData('invoice_type') == 'thermal'): ?>
                                    font-family: Arial, Helvetica, monospace !important;
                                <?php else: ?>
                                    font-family: Arial, Helvetica, sans-serif !important;
                                <?php endif; ?>
                            }
                        }

                    <?php endif; ?>
                </style>

                <?php
                // Logo
                $this->invoice_logo();
                // Header text restaurant name
                $this->invoice_header_text();
                $currrent_order = wc_get_order($order_id);
                ?>
                <div class="inv-header-info">
                    <div class="inv-order-info" style="float: left">
                        <p class="order-id detail-text"><?php esc_html_e('Order ID:', 'foodbook'); ?>
                            <?php echo esc_html('#' . absint($order_id)); ?>
                        </p>
                        <?php do_action('foodbook_admin_invoice_print_order_id', $currrent_order); ?>
                        <p class="order-id"><?php esc_html_e('Order Date:', 'foodbook'); ?>
                            <?php echo esc_html($order->get_date_created()->format('M-d-Y')); ?> /
                            <?php echo esc_html($order->get_date_created()->format(foodbook_time_format())); ?>
                        </p>

                        <?php
                        if (!empty($tableNumber)) {
                            echo '<p class="table-number">' . sprintf(esc_html__('Table Number: %s', 'foodbook'), esc_html(implode(', ', $tableNumber))) . '</p>';
                        }
                        ?>



                        <p class="order-id">
                            <?php echo sprintf(esc_html__('Order Delivery/Pickup Time: %s', 'foodbook'), esc_html($pickup_time)); ?>
                        </p>


                        <?php if (!empty(foodbook_getOptionData("ginv_show_delivery_type"))): ?>
                            <p class="order-id">
                                <?php echo sprintf(esc_html__('Delivery Type: %s', 'foodbook'), esc_html($delivery_type)); ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty(foodbook_getOptionData("ginv_show_payment_method"))): ?>
                            <p class="order-id">
                                <?php echo sprintf(esc_html__('Payment Method: %s', 'foodbook'), esc_html($paymentMethod)); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="inv-address" style="float: right">

                        <div class="fb-billing-address">


                            <?php if (!empty(foodbook_getOptionData("ginv_show_billing_info_heading"))): ?>
                                <p><b><?php esc_html_e('Billing Information', 'foodbook'); ?></b></p>
                            <?php endif; ?>
                            <?php
                            if (!empty(trim($billingName))) {
                                echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), $billingName) . '</p>';
                            }
                            echo '<p>' . sprintf(esc_html__('Phone: ', 'foodbook') . '%1$s', $order->get_billing_phone()) . '</p>';
                            echo '<p>' . esc_html__('Address: ', 'foodbook') . esc_html(implode(', ', $billingAddress)) . '</p>';

                            ?>
                        </div>


                        <?php
                        // Shipping address
                        $checkAddress = array_filter($shippingAddress);
                        if (!empty($checkAddress) && !empty(foodbook_getOptionData("ginv_show_shipping_info"))):
                            ?>
                            <div class="fb-shipping-address">
                                <p><b><?php esc_html_e('Shipping Information', 'foodbook'); ?></b></p>
                                <?php
                                if (!empty(trim($shippingName))) {
                                    echo '<p>' . sprintf(esc_html__('Name: %s', 'foodbook'), $shippingName) . '</p>';
                                }
                                //
                                if (!empty($checkAddress)) {
                                    //
                                    echo '<p>' . esc_html__('Address: ', 'foodbook') . esc_html(implode(', ', $shippingAddress)) . '</p>';
                                }

                                ?>
                            </div>
                            <?php
                        endif;
                        ?>
                    </div>
                </div>

                <div class="fb_order_table fb_order_table_backend_admin"
                    style="<?php echo foodbook_getOptionData('invoice_type') == 'thermal' ? ' page-break-inside: avoid ' : '' ?>">
                    <table>
                        <thead>
                            <tr>
                                <th><?php esc_html_e('Item Name', 'foodbook'); ?></th>
                                <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                    <th><?php esc_html_e('Extra Item', 'foodbook'); ?></th>
                                <?php endif; ?>
                                <th><?php esc_html_e('Total', 'foodbook'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($order->get_items() as $item_id => $item) {
                                ?>
                                <tr>
                                    <td>

                                        <?php
                                        echo esc_html($item->get_name() . ' X ' . $item->get_quantity());
                                        if (foodbook_getOptionData('invoice_type') == 'thermal') {

                                            wc_display_item_meta($item, ['echo' => true]);
                                        }
                                        ?>
                                    </td>
                                    <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                        <td><?php wc_display_item_meta($item, ['echo' => true]); ?></td>
                                    <?php endif; ?>
                                    <td><?php echo esc_html(foodbook_price_number_formating($item->get_total())); ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <?php
                            if ($order->get_discount_to_display()):
                                ?>
                                <tr>
                                    <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                        <th></th>
                                    <?php endif; ?>
                                    <th rowspan="1" colspan="1"><?php esc_html_e('Discount:', 'foodbook'); ?></th>
                                    <th rowspan="1" colspan="1"><?php echo '-' . $order->get_discount_to_display(); ?></th>
                                </tr>
                                <?php
                            endif;
                            //
                            if ($order->get_shipping_total()):
                                ?>
                                <tr>
                                    <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                        <th></th>
                                    <?php endif; ?>
                                    <th rowspan="1" colspan="1"><?php esc_html_e('Shipping Fee', 'foodbook'); ?></th>
                                    <th rowspan="1" colspan="1">
                                        <?php echo esc_html(foodbook_price_number_formating($order->get_shipping_total())); ?>
                                    </th>
                                </tr>
                                <?php
                            endif;
                            // Fees
                            if (!empty($order->get_total_fees())) {
                                foreach ($order->get_items('fee') as $fee) {
                                    ?>
                                    <tr>
                                        <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                            <th></th>
                                        <?php endif; ?>
                                        <th rowspan="1" colspan="1"><?php echo esc_html($fee->get_name()); ?></th>
                                        <th rowspan="1" colspan="1">
                                            <?php echo esc_html(foodbook_price_number_formating($fee->get_total())); ?>
                                        </th>
                                    </tr>
                                    <?php
                                } // end foreach
                            } // end if
                            ?>
                            <?php
                            // Tax Fee
                            if (wc_tax_enabled()) {
                                foreach ($order->get_tax_totals() as $tax) {
                                    ?>
                                    <tr>
                                        <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                            <th></th>
                                        <?php endif; ?>
                                        <th rowspan="1" colspan="1"><?php echo esc_html($tax->label); ?></th>
                                        <th rowspan="1" colspan="1"><?php echo $tax->formatted_amount; ?></th>
                                    </tr>
                                    <?php
                                }// End tax foreach
                            }// end if
                            ?>
                            <tr>
                                <?php if (foodbook_getOptionData('invoice_type') != 'thermal'): ?>
                                    <th></th>
                                <?php endif; ?>
                                <th rowspan="1" colspan="1"><?php esc_html_e('Total', 'foodbook'); ?></th>
                                <th rowspan="1" colspan="1">
                                    <?php echo esc_html(foodbook_price_number_formating($order->get_total())); ?>
                                </th>
                            </tr>
                            <?php do_action("foodbook_admin_invoice_print_after_total_row", $currrent_order); ?>
                        </tfoot>
                    </table>
                    <?php do_action("foodbook_admin_invoice_print_after_table", $currrent_order); ?>
                    <?php
                    if ($order->get_customer_note()) {
                        echo '<p class="customer_note">' . esc_html__('Note:', 'foodbook') . ' ' . esc_html($order->get_customer_note()) . '</p>';
                    }
                    ?>

                </div>
                <?php
                // restaurant footer text
                $this->invoice_footer_text();
                ?>
            </div>
        </div>
        <?php


    }

    /**
     * Invoice header text ( Restaurant name and address )
     * @return void
     */
    public function invoice_header_text()
    {
        // restaurant name
        if (foodbook_getOptionData('header_restaurant_name')) {
            echo '<p class="restaurant_name"><b>' . esc_html(foodbook_getOptionData('header_restaurant_name')) . '</b></p>';
        }
        // restaurant address
        if (foodbook_getOptionData('header_restaurant_address')) {
            echo '<p class="restaurant_address">' . esc_html(foodbook_getOptionData('header_restaurant_address')) . '</p>';
        }
    }

    /**
     * Invoice footer text
     * @return void
     */
    public function invoice_footer_text()
    {
        if (foodbook_getOptionData('invoice_footer_text')) {
            echo '<p class="invoice_footer_text">' . esc_html(foodbook_getOptionData('invoice_footer_text')) . '</p>';
        }
    }

    /**
     * [invoice_logo description]
     * @return [type] [description]
     */
    public function invoice_logo()
    {

        if (foodbook_getOptionData('invoice_logo')) {
            echo '<img src="' . esc_url(foodbook_getOptionData('invoice_logo')) . '" />';
        }

    }

    public function manager_page_topbar($managerPage = '', $page = '')
    {
        $current_user = wp_get_current_user();


        $getBranchesName = '';
        if (foodbook_is_multi_branch()) {

            if ($page == 'kitchen') {
                $meta_key = 'foodbookkitchen_manager';
            }
            if ($page == 'branch') {
                $meta_key = 'foodbookbranch_manager';
            }
            if ($page == 'delivery') {
                $meta_key = 'foodbookdelivery_boy';
            }

            // Get branch
            $args = array(
                'post_type' => 'branches',
                'post_status' => 'publish',
                'meta_key' => $meta_key,
                'meta_value' => esc_html($current_user->ID),
                'meta_compare' => 'LIKE'
            );

            $getBranches = get_posts($args);
            $getBranchesId = array_column($getBranches, 'ID');
            $getBranchesId = !empty($getBranchesId[0]) ? $getBranchesId[0] : '';
            $getBranchesName = array_column($getBranches, 'post_title');
            $getBranchesName = !empty($getBranchesName[0]) ? $getBranchesName[0] : '';
            // Set branch id in order args

        }

        ?>

        <div class="fb_manager_top_bar">

            <div class="fbm-topbar-title"><?php echo esc_html($managerPage);
            echo !empty($getBranchesName) ? ' | ' . esc_html($getBranchesName) : ''; ?>
            </div>
            <div class="">
                <h4 class="bf-order-title">
                    <?php echo sprintf(esc_html__('Fecha de hoy: %s', 'foodbook'), foodbook_current_date()); ?>
                </h4>
            </div>
        </div>
        <?php

    }


}