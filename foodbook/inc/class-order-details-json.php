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

class Order_Details_Json
{

    /**
     * [$order description]
     * @var [object]
     */
    private static $order;

    /**
     * [$order_id description]
     * @var [int]
     */
    private static $orderID;

    /**
     * [$trackingStatus description]
     * @var [type]
     */
    private static $trackingStatus;

    function __construct($order_id)
    {
        self::$orderID = $order_id;
        $order = wc_get_order(self::$orderID);
        self::$order = $order;
        self::$trackingStatus = $order->get_meta('_order_tracking_status');
    }


    /**
     * [getOrderData description]
     * @return [array] [description]
     */
    public function getOrderData()
    {

        $order = self::$order;
        $order_id = self::$orderID;

        // Fees
        $getFees = [];
        if (!empty($order->get_total_fees())) {
            foreach ($order->get_items('fee') as $fee) {
                $getFees[] = [
                    'name' => $fee->get_name(),
                    'amount' => esc_html(foodbook_price_number_formating($fee->get_total()))
                ];
            }
        }


        //
        $deliveryDate = !empty($order->get_meta('_delivery_date')) ? $order->get_meta('_delivery_date') : $order->get_date_created()->format('M-d-Y');

        $branchName = '';

        if (foodbook_is_multi_branch()) {
            $branchID = $order->get_meta('_fb_pickup_branch');
            $branchName = get_the_title($branchID);
        }

        //
        $orderData = [
            'order_id' => $order_id,
            'created_date' => foodbook_display_date($order->get_date_created()->format('M-d-Y')),
            'created_time' => $order->get_date_created()->format(foodbook_time_format()),
            'order_total_fees' => foodbook_price_number_formating($order->get_total_fees()),
            'get_fees' => $getFees,
            'order_shipping_total' => foodbook_price_number_formating($order->get_shipping_total()),
            'order_total' => foodbook_price_number_formating($order->get_total()),
            'payment_method' => $order->get_payment_method_title(),
            'pickup_time' => $order->get_meta('_pickup_time'),
            'delivery_date' => foodbook_display_date($deliveryDate),
            'delivery_type' => foodbook_get_delivery_type_name($order->get_meta('_delivery_type')),
            'tracking_status' => self::$trackingStatus,
            'shop_address' => esc_html(self::shopAddress()),
            'order_items' => self::getOrderItems(),
            'order_address' => self::getOrderBillingShippingDetails(),
            'delivery_boies' => self::deliveryBoies(),
            'branch_list' => self::branchList(),
            'branch_name' => $branchName,
            'is_multi_branch' => foodbook_is_multi_branch(),
            'get_tax_totals' => $order->get_tax_totals(),
            'discount_tax' => $order->get_discount_tax(),
            'discount_display' => $order->get_discount_to_display(),
            'discount_total' => $order->get_discount_total(),
            'total_discount' => $order->get_total_discount(),
            'used_coupons' => $order->get_coupon_codes(),
            'item_total' => foodbook_price_number_formating($order->get_subtotal()),
            'customer_note' => $order->get_customer_note(),
            'status_button' => self::statusButton(),
            'order_time' => $order->get_date_created()->format(foodbook_time_format())
        ];

        $getOrderData = apply_filters('foodbook_order_data', $orderData, $order, $order_id);

        return json_encode($getOrderData);

    }


    /**
     * [getOrderItems description]
     * @return {array} with order items data
     */
    private static function getOrderItems()
    {

        $order = self::$order;
        $itemsData = [];

        foreach ($order->get_items() as $item_id => $item) {
            //
            $itemsData[] = [
                'item_name' => $item->get_name(),
                'item_qty' => $item->get_quantity(),
                'item_total_price' => foodbook_price_number_formating($item->get_total()),
                'item_meta_data' => wc_display_item_meta($item, ['echo' => false])
            ];

        }

        return $itemsData;

    }

    /**
     * [setOrderBillingShippingDetails description]
     * @return {array} Order Billing Shipping Details
     */

    private static function getOrderBillingShippingDetails()
    {

        $order = self::$order;

        $billingName = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
        $shippingName = $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name();
        $billingPhone = $order->get_billing_phone();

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


        $filterBillingAddress = array_filter($billingAddress);
        $filterShippingAddress = array_filter($shippingAddress);

        // Check Billing Address
        $getBillingAddress = '';
        if (!empty($filterBillingAddress)) {
            $getBillingAddress = implode(', ', array_filter($billingAddress));
        }

        // Check Shipping Address
        $getShippingAddress = '';
        if (!empty($filterShippingAddress)) {
            $getShippingAddress = implode(', ', array_filter($shippingAddress));
        }

        return [
            'billing_name' => trim($billingName),
            'shipping_name' => trim($shippingName),
            'billing_phone' => $billingPhone,
            'billing_email' => $order->get_billing_email(),
            'billing_address' => $getBillingAddress,
            'billing_address_1' => $order->get_billing_address_1(),
            'shipping_address' => $getShippingAddress ?? '',
            'shipping_address_1' => $order->get_shipping_address_1() ?? ''
        ];

    }

    private static function getInvoiceData()
    {

        $order = self::$order;
        $order_id = self::$orderID;

        $order_id = $order->get_id();
        $paymentMethod = $order->get_payment_method_title();
        $pickup_time = $order->get_meta('_pickup_time');
        $delivery_type = $order->get_meta('_delivery_type');


        $itemsData = [];

        foreach ($order->get_items() as $item_id => $item) {

            $itemMetaData = [];

            foreach ($item->get_meta_data() as $val) {

                $data = $val->get_data();

                $itemMetaData[] = [
                    'meta_key' => str_replace(['pa_', '-', ':'], ['', ' ', ''], $data['key']),
                    'meta_value' => $data['value']
                ];

            }

            //
            $itemsData[] = [
                'item_name' => $item->get_name(),
                'item_total_price' => foodbook_price_number_formating($item->get_total()),
                'item_meta_data' => $itemMetaData
            ];

        }

        return [

            'order-date' => $order->get_date_created()->format('M-d-Y'),
            'address' => self::getOrderBillingShippingDetails(),

        ];

    }

    public static function deliveryBoies()
    {

        $branch_id = '';
        $order = self::$order;
        $boies = foodbook_get_branch_delivery_boy($branch_id);
        $asigned_boy = $order->get_meta('_order_delivery_boy');

        return [
            'boies' => $boies,
            'asigned_boy' => $asigned_boy
        ];

    }

    /**
     * [branchList description]
     * @return [type] [description]
     */
    public static function branchList()
    {

        $order = self::$order;

        $asigned_branch = $order->get_meta('_fb_pickup_branch');

        return [
            'branches' => foodbook_branch_list(),
            'asigned_branch' => $asigned_branch
        ];
    }

    public static function statusButton()
    {

        $status = self::$trackingStatus;


        $ao = $oc = $stc = $ac = $cc = $OWD = $DC = '';

        //
        if ($status == 'OC') {
            $oc = 'status-active';
            $stc = $ac = $cc = $OWD = $DC = 'fb-d-none';
        }
        // 
        if ($status == 'AO') {
            $ao = 'status-active';
        }
        // 
        if ($status == 'STC') {
            $oc = 'fb-d-none';
            $stc = 'status-active';
        }
        // 
        if ($status == 'AC') {
            $oc = $stc = 'fb-d-none';
            $ac = 'status-active';
        }
        // 
        if ($status == 'CC') {
            $oc = $stc = $ac = 'fb-d-none';
            $cc = 'status-active';
        }
        // 
        if ($status == 'OWD') {
            $oc = $stc = $ac = $cc = 'fb-d-none';
            $OWD = 'status-active';
        }
        // 
        if ($status == 'DC') {
            $oc = $stc = $ac = $cc = $OWD = 'fb-d-none';
            $DC = 'status-active';
        }

        // user role
        $isDeliveryBoy = !foodbook_is_user_role('delivery_boy') ? true : false;
        $isBranchManagerAdmin = foodbook_is_user_role('branch_manager') ? true : false;
        $isKitchenManagerAdmin = foodbook_is_user_role('kitchen_manager') ? true : false;

        return [

            'is_not_delivery_boy' => $isDeliveryBoy,
            'is_branch_manager' => $isBranchManagerAdmin,
            'is_kitchen_manager' => $isKitchenManagerAdmin,
            'order_status' => $status,
            'status_class' => ['ao' => $ao, 'oc' => $oc, 'stc' => $stc, 'ac' => $ac, 'cc' => $cc, 'owd' => $OWD, 'dc' => $DC]
        ];


    }
    public static function shopAddress()
    {
        // get shop address
        $shopAddress = foodbook_getOptionData('branch-location');
        if (foodbook_is_multi_branch()) {

            $order = self::$order;

            $branchId = $order->get_meta('_fb_pickup_branch');
            $shopAddress = get_post_meta(absint($branchId), 'foodbookbranch_location', true);
        }
        return $shopAddress;
    }


}
