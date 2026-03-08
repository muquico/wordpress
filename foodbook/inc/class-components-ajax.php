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

use \Automattic\WooCommerce\Utilities\OrderUtil;

class Components_Ajax
{

    function __construct()
    {


        add_action('wp_ajax_login_action', [$this, 'login']);
        add_action('wp_ajax_nopriv_login_action', [$this, 'login']);

        add_action('wp_ajax_registration_action', [$this, 'registration']);
        add_action('wp_ajax_nopriv_registration_action', [$this, 'registration']);

        add_action('wp_ajax_woo_search_product', [$this, 'search_product']);
        add_action('wp_ajax_nopriv_woo_search_product', [$this, 'search_product']);

        add_action('wp_ajax_invitation_mail_action', [$this, 'invitation_mail']);
        add_action('wp_ajax_nopriv_invitation_mail_action', [$this, 'invitation_mail']);

        add_action('wp_ajax_order_tracking_status_action', [$this, 'order_tracking_status']);
        
        add_action('wp_ajax_notification_number_action', [$this, 'notification_number']);

        add_action('wp_ajax_order_delivery_boy_assign_action', [$this, 'order_delivery_boy_assign']);

        add_action('wp_ajax_order_filter_by_date_action', [$this, 'order_filter_by_date']);

        add_action('wp_ajax_order_branch_transfer_action', [$this, 'order_branch_transfer']);

        add_action('wp_ajax_order_statistic_action', [$this, 'order_statistic']);

        add_action('wp_ajax_update_order_review_action', [$this, 'update_order_review']);
        add_action('wp_ajax_nopriv_update_order_review_action', [$this, 'update_order_review']);

        add_action('wp_ajax_new_order_push_notification_action', [$this, 'new_order_push_notification']);
        
        add_action('wp_ajax_branch_manager_data_action', [$this, 'branch_manager_data']);
        
        add_action('wp_ajax_order_data_action', [$this, 'order_data']);
        
        add_action('wp_ajax_manager_date_filter_data_action', [$this, 'manager_date_filter_data']);

        add_action('wp_ajax_preorder_date_filter_data_action', [$this, 'preorder_date_filter_data']);
        
        add_action('wp_ajax_order_time_lists_action', [$this, 'order_time_lists']);
        add_action('wp_ajax_nopriv_order_time_lists_action', [$this, 'order_time_lists']);

        add_action('wp_ajax_client_location_action', [$this, 'client_location']);
        add_action('wp_ajax_nopriv_client_location_action', [$this, 'client_location']);

        add_action('wp_ajax_location_availability_check_action', [$this, 'location_availability_check']);
        add_action('wp_ajax_nopriv_location_availability_check_action', [$this, 'location_availability_check']);

        add_action('wp_ajax_get_branch_location_action', [$this, 'get_branch_location']);
        add_action('wp_ajax_nopriv_get_branch_location_action', [$this, 'get_branch_location']);

        add_action('wp_ajax_visitor_address_from_cookie_action', [$this, 'visitor_address_from_cookie']);
        add_action('wp_ajax_nopriv_visitor_address_from_cookie_action', [$this, 'visitor_address_from_cookie']);

        add_action('wp_ajax_get_branch_location_by_id_action', [__CLASS__, 'get_branch_location_by_id']);
        add_action('wp_ajax_nopriv_get_branch_location_by_id_action', [__CLASS__, 'get_branch_location_by_id']);

        add_action('wp_ajax_get_branch_table_number', [__CLASS__, 'get_branch_table_numbers']);
        add_action('wp_ajax_nopriv_get_branch_table_number', [__CLASS__, 'get_branch_table_numbers']);

        add_action('wp_ajax_holy_day_check_action', [__CLASS__, 'holy_day_check']);
        add_action('wp_ajax_nopriv_holy_day_check_action', [__CLASS__, 'holy_day_check']);

        add_action('wp_ajax_get_order_row_content_by_id', [$this, 'get_order_row_content_by_id']);
        add_action('wp_ajax_manager_get_order_row_content_by_id', [$this, 'manager_get_order_row_content_by_id']);

        add_action('wp_ajax_check_for_change_in_order_list_by_date_and_delivery_boy_id', [$this, 'check_for_change_in_order_list_by_date_and_delivery_boy_id']);
        add_action('wp_ajax_nopriv_check_for_change_in_order_list_by_date_and_delivery_boy_id', [$this, 'check_for_change_in_order_list_by_date_and_delivery_boy_id']);

        add_action('wp_ajax_foodbook_install_or_activate_dependency', [$this, 'foodbook_install_or_activate_dependency']);

        add_action('wp_ajax_retrive_order_report', [$this, 'retrive_order_report']);

        add_action('wp_ajax_foodbook_wc_single_add_to_cart', [$this, 'foodbook_wc_single_add_to_cart']);
        add_action('wp_ajax_nopriv_foodbook_wc_single_add_to_cart', [$this, 'foodbook_wc_single_add_to_cart']);

        add_action('wp_ajax_foodbook_category_update_by_branch', [$this, 'foodbook_category_update_by_branch']);
        add_action('wp_ajax_nopriv_foodbook_category_update_by_branch', [$this, 'foodbook_category_update_by_branch']);

        add_action('wp_ajax_foodbook_specialoffer_update_by_branch', [$this, 'foodbook_specialoffer_update_by_branch']);
        add_action('wp_ajax_nopriv_foodbook_specialoffer_update_by_branch', [$this, 'foodbook_specialoffer_update_by_branch']);

        // Order Reminders
        add_action('wp_ajax_set_order_reminder', [$this, 'set_order_reminder']);
        add_action('wp_ajax_cancel_order_reminder', [$this, 'cancel_order_reminder']);
        add_action('wp_ajax_check_due_reminders', [$this, 'check_due_reminders']);
        add_action('wp_ajax_dismiss_order_reminder', [$this, 'dismiss_order_reminder']);
        add_action('wp_ajax_get_order_reminder_status', [$this, 'get_order_reminder_status']);
        add_action('wp_ajax_delete_individual_reminder', [$this, 'delete_individual_reminder']);


    }


    /**
     * [foodbook_install_or_activate_dependency]
     * @return json object
     */
    function foodbook_install_or_activate_dependency()
    {
        check_ajax_referer('dependency_install_nonce', 'nonce');
        // Check if the logged-in user has the 'administrator' role
        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('You do not have sufficient permissions to perform this action.', 'foodbook'));
            wp_die();
        }
        // Check if the plugin is installed
        if (!foodbook_is_dependecy_installed()) {
            // Install the plugin
            $install_result = foodbook_install_dependency();

            if (is_wp_error($install_result)) {
                wp_send_json_error('Installation failed: ' . $install_result->get_error_message());
            } else {
                wp_send_json_success(array('action' => 'installed', 'message' => __('Plugin installed successfully.', 'foodbook')));
            }
        } else {
            // Check if the plugin is active
            if (!foodbook_is_dependecy_active()) {
                // Activate the plugin
                $activate_result = foodbook_activate_dependency();

                if (is_wp_error($activate_result)) {
                    wp_send_json_error('Activation failed: ' . $activate_result->get_error_message());
                } else {
                    update_option('rf_wcs_status', 'yes');
                    wp_send_json_success(array('action' => 'activated', 'message' => __('Plugin activated successfully.', 'foodbook')));
                }
            } else if (foodbook_is_dependecy_active()) {
                wp_send_json_success(array('action' => 'activated', 'message' => __('Plugin activated successfully.', 'foodbook')));
            }
        }

        wp_die(); // Only call wp_die() once at the end
    }


    /**
     * [order_data description]
     * @return json object
     */
    public function order_data()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (isset($_POST['order_id'])) {
            $obj = new Order_Details_Json( wp_unslash( $_POST['order_id'] ) );
            echo $obj->getOrderData();
        }

        wp_die();

    }

    public function login()
    {

        if( isset( $_POST['security'] ) && wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook-login-nonce' )  ) {

            // First check the nonce, if it fails the function will break
            $formData = isset($_POST['data']) ? wp_unslash( $_POST['data'] ) : '';
            $parms = [];
            parse_str($formData, $parms);
            // Nonce is checked, get the POST data and sign user on
            $info = [];
            $info['user_login'] = $parms['uname'];
            $info['user_password'] = $parms['paw'];
            $info['remember'] = true;

            $user_signon = wp_signon($info, false);

            if (is_wp_error($user_signon)) {
                $s = array('loggedin' => false, 'message' => esc_html__('Wrong username or password.', 'foodbook'));
            } else {
                $s = array('loggedin' => true, 'message' => esc_html__('Login successful, redirecting...', 'foodbook'));
            }

            wp_send_json_success($s);

        } else {
            $s = array( 'loggedin' => false, 'message' => esc_html__( 'Sorry, your request is not verify.', 'foodbook') );
            wp_send_json_success($s);
        }

        exit();

    }

    public function registration()
    {

        if( isset( $_POST['security'] ) && wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook-signup-nonce' )  ) {

            $formData = isset($_POST['data']) ? $_POST['data'] : '';

            $parms = [];

            parse_str($formData, $parms);

            $new_user_login = stripcslashes($parms['username']);
            $new_user_email = stripcslashes($parms['useremail']);
            $new_user_password = $parms['password'];

            $user_data = array(
                'user_login' => $new_user_login,
                'user_email' => $new_user_email,
                'user_pass' => $new_user_password,
                'role' => 'customer'
            );

            $user_id = wp_insert_user($user_data);
            //
            $status = [];

            if (!is_wp_error($user_id)) {

                wp_set_current_user($user_id);
                wp_set_auth_cookie($user_id);

                $status = ['loggedin' => true, 'user_id' => $user_id, 'message' => esc_html__('Wrong username or password.', 'foodbook')];

            } else {

                if (isset($user_id->errors['empty_user_login'])) {

                    $status = ['loggedin' => false, 'message' => esc_html__('User Name and Email are mandatory', 'foodbook')];

                } elseif (isset($user_id->errors['existing_user_login'])) {

                    $status = ['loggedin' => false, 'message' => esc_html__('User name already exixts.', 'foodbook')];

                } else {

                    $status = ['loggedin' => false, 'message' => esc_html__('Error Occured please fill up the sign up form carefully.', 'foodbook')];


                }

            }

            wp_send_json_success($status);

        } else {
            $status = ['loggedin' => false, 'message' => esc_html__('Sorry, your request is not verify.', 'foodbook')];
            wp_send_json_success($status);
        }

        exit;

    }

    public function search_product()
    {

        global $wpdb, $woocommerce;

        if( !isset($_POST['security']) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' )   ) {
            esc_html_e('Sorry, your request is not verify.', 'foodbook');
            die();
        }

        if (isset($_POST['keyword']) && !empty($_POST['keyword'])) {

            $keyword = $_POST['keyword'];
            $getLayout = $_POST['layout'];
            $additionalSearchComparison = apply_filters('foodbook_additional_search_comparison', "");
            // Check multibranch
            if (foodbook_is_multi_branch()) {
                $branchId = isset($_POST['branch']) ? $_POST['branch'] : '';

                $querystr = "SELECT DISTINCT $wpdb->posts.*
        FROM $wpdb->posts, $wpdb->postmeta
        WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
        AND (
            ($wpdb->postmeta.meta_key = '_sku' AND $wpdb->postmeta.meta_value LIKE '%{$keyword}%')
            OR
            ($wpdb->posts.post_content LIKE '%{$keyword}%')
            OR
            ($wpdb->posts.post_title LIKE '%{$keyword}%')
           
        )
        AND ($wpdb->postmeta.meta_key = 'foodbookbranch_list' AND $wpdb->postmeta.meta_value LIKE '%{$branchId}%')
        AND $wpdb->posts.post_status = 'publish'
        AND $wpdb->posts.post_type = 'product'
        ORDER BY $wpdb->posts.post_date DESC";
                //fix for pos barcodesearch for multi branch
                $querystr = apply_filters('foodbook_filter_search_sql', $querystr);
            } else {

                $querystr = "SELECT DISTINCT $wpdb->posts.*
        FROM $wpdb->posts, $wpdb->postmeta
        WHERE $wpdb->posts.ID = $wpdb->postmeta.post_id
        AND (
            ($wpdb->postmeta.meta_key = '_sku' AND $wpdb->postmeta.meta_value LIKE '%{$keyword}%')
            OR
            ($wpdb->posts.post_content LIKE '%{$keyword}%')
            OR
            ($wpdb->posts.post_title LIKE '%{$keyword}%')
            $additionalSearchComparison 
        )
        AND $wpdb->posts.post_status = 'publish'
        AND $wpdb->posts.post_type = 'product'
        ORDER BY $wpdb->posts.post_date DESC";

            }

            $query_results = $wpdb->get_results($querystr);
            ob_start();
            if (!empty($query_results)) {

                ob_start();

                $layout = new Product_Layout();
                $product_seach_result = "";
                foreach ($query_results as $result) {


                    $display_price = get_post_meta($result->ID, '_price');
                    $price = get_post_meta($result->ID, '_regular_price');
                    $price_sale = get_post_meta($result->ID, '_sale_price');
                    $currency = get_woocommerce_currency_symbol();

                    $sku = get_post_meta($result->ID, '_sku');
                    $stock = get_post_meta($result->ID, '_stock_status');

                    $product = get_product($result->ID);

                    $categories = wp_get_post_terms($result->ID, 'product_cat');

                    if (!apply_filters('foodbook_pos_is_request_for_pos', false)) {
                        if ($getLayout != 'grid') {
                            $product_seach_result .= $layout->product_search_list_layout($result, $product, $price, $price_sale, $display_price);
                        } else {
                            $product_seach_result .= $layout->product_search_grid_layout($result, $product, $price, $price_sale, $display_price);
                        }
                    } else {
                        $product_seach_result .= $layout->product_search_grid_layout($result, $product, $price, $price_sale, $display_price);
                    }

                }
                echo $product_seach_result;

            } else {
                esc_html_e('Product not found.', 'foodbook');
            }

            $search_result = ob_get_clean();
            $search_result = apply_filters('foodbook_filter_product_search_result', $search_result);
            echo $search_result;
        }
        die();
    }


    /**
     * order_delivery_boy_assign
     *
     * 
     */

    public function order_delivery_boy_assign()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_send_json_error();
            wp_die();
        }

        if (isset($_POST['boy_id']) && isset($_POST['orderId'])) {

            $options = get_option('foodbook_options');

            $boyId = $_POST['boy_id'];
            $orderId = $_POST['orderId'];
            $order = wc_get_order($orderId);

            //$date = foodbook_current_date();
            $date = foodbook_current_date_time();


            $order->update_meta_data('_order_delivery_boy', sanitize_text_field($boyId));
            $order->update_meta_data('_order_delivery_boy_assign_date', sanitize_text_field(foodbook_db_format_date_time($date, true)));
            $res = $order->save();

            // Order data
            $addNewOrders = [];
            $newOrder = sanitize_text_field($orderId);
            $getOrders = get_user_meta(absint($boyId), '_delivery_boy_orders', true);

            if (!empty($getOrders)) {
                $addNewOrders = $getOrders;
            }
            // Update Order
            if (!in_array($newOrder, $addNewOrders)) {
                array_push($addNewOrders, $newOrder);
                update_user_meta(absint($boyId), '_delivery_boy_orders', $addNewOrders);

            }

            // Mail Send to delivery boy
            if (!empty($options['active-order-assign-mail-notification'])) {
                $mailNotifier = new \FoodBook\Inc\Delivery_Boy_Order_Assign_Mail();
                $mailNotifier->setBoyId($boyId)->setReceiverEmail()->setOrderId($orderId)->mailFunc();
            }

            //
            if (!is_wp_error($res)) {
                wp_send_json_success();
            } else {
                wp_send_json_error();
            }

        } else {
            wp_send_json_error();
        }

        wp_die();

    }

    /**
     * order tracking status change
     *
     * 
     */

    public function order_tracking_status()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            echo 'error';
            wp_die();
        }

        $options = get_option('foodbook_options');

        if (isset($_POST['orderId']) && isset($_POST['status'])) {

            $order = wc_get_order(absint($_POST['orderId']));
            $time = current_time("Y-m-d H:i:s");

            // Order cancel status update in woocommerce 
            if ($_POST['status'] == 'OC') {
                // Status without the "wc-" prefix
                $order->update_status('wc-cancelled');

            }

            // Order Delivery Complete status update in woocommerce 
            if ($_POST['status'] == 'DC') {
                // Status without the "wc-" prefix
                $order->update_status('wc-completed');

            }

            //
            //$order->update_meta_data( '_pre_order_status', sanitize_text_field( 'mf' ) );
            $order->update_meta_data('_order_tracking_status', sanitize_text_field($_POST['status']));
            $order->update_meta_data('_order_tracking_status_time', sanitize_text_field($time));
            $order->save();

            $transientStatus = get_transient( 'foodbook_status_update_action' );

            $getOrderId = absint( $_POST['orderId'] );

            $newTransientStatus = [ $getOrderId => time() ];

            if( !empty( $transientStatus ) ) {

                if( !empty( $transientStatus[$getOrderId] ) ) {
                    $newTransientStatus = $transientStatus;
                } else {
                    $transientStatus[$getOrderId] = time();
                    $newTransientStatus = $transientStatus;
                }
            }

            set_transient( 'foodbook_status_update_action', $newTransientStatus );


            // Mail notification
            if (!empty($options['active-e-notification'])) {
                $mailNotifier = new \FoodBook\Inc\Mail_Notifier();
                $mailNotifier->setOrderData($order)->setReceiverEmail()->setStatus(esc_html($_POST['status']))->mailFunc();
            }
            echo 'success';
        }

        wp_die();

    }

    /**
     *  Notification
     * 
     */

    public function notification_number()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            esc_html_e( 'Sorry, your request is not verify.', 'foodbook' );
            wp_die();
        }

        try {
            $options = get_option('foodbook_options');
            $currentUser = get_current_user_id();
            $user_meta = get_userdata($currentUser);
            $user_roles = ( $user_meta && !empty($user_meta->roles) && is_array($user_meta->roles) ) ? $user_meta->roles : array();

            $toDay = function_exists('foodbook_current_date') ? foodbook_current_date() : current_time('m/d/Y');

            if (isset($_POST['date']) && !empty($_POST['date'])) {
                $toDay = wp_unslash($_POST['date']);
            }

            $branche_id = '';
            if (isset($_POST['branche_id']) && $_POST['branche_id'] !== '') {
                $branche_id = absint($_POST['branche_id']);
            }

            $is_kitchen = in_array('kitchen_manager', $user_roles, true) ? 1 : 0;

            $timestamp = strtotime($toDay);
            if (!$timestamp) {
                $timestamp = time();
            }
            $dayStart = gmdate('Y-m-d 00:00:00', $timestamp);
            $dayEnd = gmdate('Y-m-d 23:59:59', $timestamp);

            $args = array(
                'limit' => '-1',
                'date_created' => array(
                    'after' => $dayStart,
                    'before' => $dayEnd,
                    'inclusive' => true,
                ),
            );

            if ( function_exists('foodbook_is_multi_branch') && foodbook_is_multi_branch() ) {
                $isAdmin = current_user_can('manage_options');
                $meta_key = '';

                if (in_array('branch_manager', $user_roles, true)) {
                    $meta_key = 'foodbookbranch_manager';
                } elseif (in_array('kitchen_manager', $user_roles, true)) {
                    $meta_key = 'foodbookkitchen_manager';
                }

                if ( !$isAdmin && $meta_key ) {
                    $branchArgs = array(
                        'post_type' => 'branches',
                        'post_status' => 'publish',
                        'meta_key' => $meta_key,
                        'meta_value' => absint($currentUser),
                        'meta_compare' => 'LIKE'
                    );

                    $getBranchesId = get_posts($branchArgs);
                    $getBranchesId = array_column($getBranchesId, 'ID');
                    $branchesId = !empty($getBranchesId) ? absint($getBranchesId[0]) : 0;

                    if ( empty($branchesId) ) {
                        $statusText = function_exists('foodbook_getStatusText') ? foodbook_getStatusText() : array('op' => 'OP', 'no' => 'New', 'ac' => 'AC', 'cc' => 'CC', 'owd' => 'OWD', 'otw' => 'OTW', 'dc' => 'DC');
                        echo '<div class="notifi-number-count">';
                        echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['op']) . '">' . esc_html($statusText['no']) . '<span class="n-new">0</span></span>';
                        echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['ac']) . '">' . esc_html($statusText['ac']) . '<span class="n-cooking">0</span></span>';
                        echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['cc']) . '">' . esc_html($statusText['cc']) . '<span class="n-cook-completed">0</span></span>';
                        echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['owd']) . '">' . esc_html($statusText['otw']) . '<span class="n-on-the-way">0</span></span>';
                        echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['dc']) . '">' . esc_html($statusText['dc']) . '<span class="n-delivered">0</span></span>';
                        echo '</div>';
                        wp_die();
                    }
                } else {
                    $branchesId = $isAdmin ? absint($branche_id) : 0;
                }

                if ( !empty($branchesId) ) {
                    if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                        $args['meta_query'][] = [
                            'key' => '_fb_pickup_branch',
                            'value' => absint($branchesId),
                            'compare' => '='
                        ];
                    } else {
                        $args['branch'] = absint($branchesId);
                    }
                }
            }

            $args = apply_filters('foodbook_filter_notification_number_args', $args);
            $orders = wc_get_orders($args);

            ob_start();

            $statusText = function_exists('foodbook_getStatusText') ? foodbook_getStatusText() : array('op' => 'OP', 'no' => 'New', 'ac' => 'AC', 'cc' => 'CC', 'owd' => 'OWD', 'otw' => 'OTW', 'dc' => 'DC');

            $new = $ac = $cc = $dc = $owd = 0;

            foreach ($orders as $order) {

                $status = $order->get_meta('_order_tracking_status');
                $wcStatus = method_exists($order, 'get_status') ? $order->get_status() : '';

                if (empty($status)) {
                    if (in_array($wcStatus, array('completed'), true)) {
                        $status = 'DC';
                    } elseif (in_array($wcStatus, array('cancelled', 'failed', 'refunded'), true)) {
                        $status = 'OC';
                    } else {
                        $status = 'OP';
                    }
                }

                if ($is_kitchen == 1) {

                    if (empty($options['kitchen-all-order'])) {

                        if ($status == 'STC') {
                            $new = $new + 1;
                        }

                    } else {

                        if ($status == 'OP' || $status == 'STC') {
                            $new = $new + 1;
                        }

                    }

                } else {

                    if ($status == 'OP') {
                        $new = $new + 1;
                    }

                }


                if ($status == 'CC') {
                    $cc = $cc + 1;
                }
                if ($status == 'AC') {
                    $ac = $ac + 1;
                }
                if ($status == 'OWD') {
                    $owd = $owd + 1;
                }
                if ($status == 'DC') {
                    $dc = $dc + 1;
                }


            }

            echo '<div class="notifi-number-count">';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['op']) . '">' . esc_html($statusText['no']) . '<span class="n-new">' . esc_html($new) . '</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['ac']) . '">' . esc_html($statusText['ac']) . '<span class="n-cooking">' . esc_html($ac) . '</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['cc']) . '">' . esc_html($statusText['cc']) . '<span class="n-cook-completed">' . esc_html($cc) . '</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['owd']) . '">' . esc_html($statusText['otw']) . '<span class="n-on-the-way">' . esc_html($owd) . '</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['dc']) . '">' . esc_html($statusText['dc']) . '<span class="n-delivered">' . esc_html($dc) . '</span></span>';

            echo '</div>';

            echo ob_get_clean();

            exit;
        } catch (\Throwable $e) {
            error_log('[FoodBook][notification_number] Error: ' . $e->getMessage());
            $statusText = function_exists('foodbook_getStatusText') ? foodbook_getStatusText() : array('op' => 'OP', 'no' => 'New', 'ac' => 'AC', 'cc' => 'CC', 'owd' => 'OWD', 'otw' => 'OTW', 'dc' => 'DC');
            echo '<div class="notifi-number-count">';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['op']) . '">' . esc_html($statusText['no']) . '<span class="n-new">0</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['ac']) . '">' . esc_html($statusText['ac']) . '<span class="n-cooking">0</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['cc']) . '">' . esc_html($statusText['cc']) . '<span class="n-cook-completed">0</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['owd']) . '">' . esc_html($statusText['otw']) . '<span class="n-on-the-way">0</span></span>';
            echo '<span class="fb-noti-inner" data-filter="' . esc_attr($statusText['dc']) . '">' . esc_html($statusText['dc']) . '<span class="n-delivered">0</span></span>';
            echo '</div>';
            wp_die();
        }


    }


    /**
     * 
     * @return [string] [description]
     */
    public function invitation_mail()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            esc_html_e('Invite failed, please try again.', 'foodbook');
            wp_die();
        }

        $getData = get_option('foodbook_options');

        $headerMail = !empty($getData['invitation-from-email']) ? $getData['invitation-from-email'] : get_option('admin_email');
        $subject = !empty($getData['invitation-subject']) ? $getData['invitation-subject'] : "";
        $message = !empty($getData['invitation-message']) ? $getData['invitation-message'] : "";
        // Mail header
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= 'From: <' . $headerMail . '>' . "\r\n";

        if (isset($_POST['mail'])) {

            $res = wp_mail(sanitize_email($_POST['mail']), esc_html($subject), $message, $headers);

            if ($res) {
                esc_html_e('Thanks for sending invitation', 'foodbook');
            } else {
                esc_html_e('Invite failed, please try again.', 'foodbook');
            }

        } else {
            esc_html_e('E-mail id not found.', 'foodbook');
        }

        wp_die();

    }

    /**
     * order_filter_by_date for wp admin foodfook manager
     * @return
     * 
     */

    public function order_filter_by_date()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            esc_html_e('Sorry, your request is not verify.', 'foodbook');
            wp_die();
        }

        $toDay = foodbook_current_date();
        $Components = new Components();
        $currency_symbol = get_woocommerce_currency_symbol();

        $date = isset($_POST['date']) ? esc_html($_POST['date']) : esc_html($toDay);
        $preorder = isset($_POST['preorder']) ? esc_html($_POST['preorder']) : '';
        $deliveryDate = foodbook_date_format($date, 'd-m-Y');

        $is_multi_branch = false;

        // Order Args
        $orderargs = ['limit' => '-1'];
        // Branch meta query
        $branch = '';
        if (foodbook_is_multi_branch()) {

            $is_multi_branch = true;

            // Branch meta query

            if (!empty($_POST['branch'])) {

                if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                    // HPOS usage is enabled.

                    $orderargs['meta_query'][] = [
                        'key' => '_fb_pickup_branch',
                        'value' => esc_html($_POST['branch']),
                        'compare' => '='
                    ];

                } else {
                    // Traditional CPT-based orders are in use.
                    $orderargs['branch'] = esc_html($_POST['branch']);
                }

            }

        }

        // order status, delivery date, created date meta query
        if (isset($_POST['queryType']) && 'preorder' == $_POST['queryType']) {

            // Add delivery date in order args
            if (!empty($deliveryDate) && !$preorder) {

                if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                    // HPOS usage is enabled.

                    $orderargs['meta_query'][] = [
                        'key' => '_delivery_date',
                        'value' => sanitize_text_field(foodbook_db_format_date_time($deliveryDate)),
                        'compare' => '='
                    ];

                } else {
                    // Traditional CPT-based orders are in use.
                    $orderargs['delivery_date'] = sanitize_text_field(foodbook_db_format_date_time($deliveryDate));
                }

            }
            // Add pre order status in order args
            if (!empty($preorder)) {

                if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                    // HPOS usage is enabled.

                    $orderargs['meta_query'][] = [
                        'key' => '_pre_order_status',
                        'value' => sanitize_text_field($preorder),
                        'compare' => '='
                    ];

                } else {
                    // Traditional CPT-based orders are in use.
                    $orderargs['pre_order_status'] = sanitize_text_field($preorder);
                }

            }

        } else {
            $orderargs['date_created'] = $date;
        }
        $orderargs = apply_filters('foodbook_filter_order_args', $orderargs);

        $orders = wc_get_orders($orderargs);

        ob_start();

        if (!empty($orders)) {
            ?>

            <table class="wp-list-table widefat responsive fixed foodbook-order-list dataTable">
                <?php
                // Table header
                \FoodBook\Admin_Sub_Menu_Templates::data_table_header();
                ?>
                <tbody id="admin-branch-order-list">
                    <?php

                    foreach ($orders as $order) {

                        $paymentMethod = $order->get_payment_method_title();
                        $wcOrderStatus = $order->get_status();

                        $orderId = $order->get_id();

                        $status = $order->get_meta('_order_tracking_status');
                        $preOrder = $order->get_meta('_pre_order_status');
                        $pickup_time = $order->get_meta('_pickup_time');

                        $orderDate = $order->get_date_created()->format('M-d-Y');
                        $delivery_date = $order->get_meta('_delivery_date');
                        $delivery_display_date = !empty($delivery_date) ? foodbook_display_date($delivery_date) : $orderDate;

                        $delivery_time = $order->get_meta('_pickup_time');

                        $delivery_time = !empty($delivery_time) ? ' - ' . $delivery_time : '';

                        $delivery_type = foodbook_get_delivery_type_name($order->get_meta('_delivery_type'));

                        if ($is_multi_branch) {
                            $branch = $branchID = $order->get_meta('_fb_pickup_branch');
                            $branchName = get_the_title($branchID);
                        }

                        $time = $order->get_meta('_order_tracking_status_time');

                        $orderDisplayDate = foodbook_display_date($orderDate);

                        $orderTime = $order->get_date_created()->format(foodbook_time_format());

                        $getTime = foodbook_time_elapsed_string($time, true);


                        $oc = $stc = $cc = $OWD = $DC = '';

                        // 
                        if ($status == 'OC') {
                            $oc = 'status-active';
                        }
                        // 
                        if ($status == 'STC') {
                            $stc = 'status-active';
                        }
                        // 
                        if ($status == 'CC') {
                            $cc = 'status-active';
                        }
                        // 
                        if ($status == 'OWD') {
                            $OWD = 'status-active';
                        }
                        // 
                        if ($status == 'DC') {
                            $DC = 'status-active';
                        }

                        ?>
                        <tr id="datable-row-id-<?php echo esc_html($order->get_id()); ?>">
                            <td><?php echo esc_html('#' . $order->get_id()); ?></td>
                            <?php do_action('foodbook_after_order_id_td_in_admin_data', $order); ?>
                            <td><?php echo esc_html($orderDisplayDate . ' - ' . $orderTime); ?></td>
                            <td>
                                <?php
                                $preOrderClass = '';
                                if (!empty($preOrder) && $preOrder == 'PO') {
                                    $preOrderClass = 'pre-order';
                                    echo esc_html($delivery_display_date . $delivery_time);
                                } else {
                                    echo esc_html($orderDisplayDate . $delivery_time);
                                }
                                ?>
                            </td>
                            <td><?php echo esc_html($delivery_type);
                            do_action('foodbook_order_table_delivery_type_td', $orderId); ?>
                            </td>
                            <td>
                                <?php
                                echo sprintf(esc_html__("Method: %s", "foodbook"), $paymentMethod);
                                echo '<br>';
                                echo sprintf(esc_html__("Status: %s", "foodbook"), $wcOrderStatus);
                                ?>
                            </td>
                            <td>
                                <span class="fb-status-code" style="display:none;"><?php echo esc_html($status); ?></span>
                                <span
                                    class="order-status <?php echo esc_attr(strtolower($status) . '-status'); ?>"><?php echo esc_html(foodbook_converted_tracking_status($status)); ?></span>

                                <?php
                                if (!empty($preOrder) && $preOrder == 'PO'):
                                    ?>
                                    <span
                                        class="order-status <?php echo esc_html($preOrderClass); ?>"><?php echo esc_html(foodbook_converted_tracking_status($preOrder)); ?></span>
                                    <?php
                                endif;
                                ?>
                                <br>
                                <span class="time-status"><?php echo esc_html($getTime); ?></span>
                            </td>
                            <td>
                                <select data-orderid="<?php echo esc_attr($orderId); ?>" name="fb_quick_status_change">
                                    <option value=""><?php esc_html_e('Select Status', 'foodbook'); ?></option>
                                    <?php
                                    $getStatusList = apply_filters('foodbook_tracking_status_display', foodbook_tracking_status(), $status);

                                    foreach ($getStatusList as $key => $sta) {
                                        $selected = "";
                                        if ($status == $key)
                                            $selected = " SELECTED ";
                                        echo '<option ' . $selected . ' value="' . esc_attr($key) . '">' . esc_html($sta) . '</option>';
                                    }
                                    ?>
                                </select>
                                <div class="loading-area"></div>
                            </td>
                            <td>
                                <button class="fb-view-order" data-order-id="<?php echo esc_attr($orderId); ?>" title="<?php esc_attr_e('View Details', 'foodbook'); ?>"><?php esc_html_e('View Details', 'foodbook'); ?></button>
                            </td>
                        </tr>
                        <?php

                    }

                    ?>
                </tbody>
                <?php
                // Table footer
                \FoodBook\Admin_Sub_Menu_Templates::data_table_footer();
                ?>

            </table>
            <?php


        } else {
            echo '<h4 class="order-notfound">' . esc_html('Order Not found', 'foodbook') . '</h4>';
        }

        echo ob_get_clean();

        exit;



    }

    /**
     * get_order_row_content_by_id for wp admin manager
     * @return
     * 
     */


    public function get_order_row_content_by_id()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $order_id = abs(intval($_POST['orderId']));
        $Components = new Components();
        $branch = '';
        $order = wc_get_order($order_id);
        $paymentMethod = $order->get_payment_method_title();
        $wcOrderStatus = wc_get_order_status_name($order->get_status());
        $orderId = $order->get_id();
        $status = $order->get_meta('_order_tracking_status');
        $preOrder = $order->get_meta('_pre_order_status');
        $pickup_time = $order->get_meta('_pickup_time');
        $delivery_date = $order->get_meta('_delivery_date');
        $delivery_display_date = foodbook_display_date($delivery_date);
        $delivery_time = $order->get_meta('_pickup_time');
        $delivery_time = !empty($delivery_time) ? ' - ' . $delivery_time : '';
        $delivery_type = $order->get_meta('_delivery_type');
        $is_multi_branch = false;
        if (foodbook_is_multi_branch()) {
            $is_multi_branch = true;
            $branch = $branchID = $order->get_meta('_fb_pickup_branch');
            $branchName = get_the_title($branchID);
        }
        $time = $order->get_meta('_order_tracking_status_time');
        $orderDate = $order->get_date_created()->format('M-d-Y');
        $orderDisplayDate = foodbook_display_date($orderDate);
        $orderTime = $order->get_date_created()->format(foodbook_time_format());
        $getTime = foodbook_time_elapsed_string($time, true);

        $oc = $stc = $cc = $OWD = $DC = '';
        //
        if ($status == 'OC') {
            $oc = 'status-active';
        }
        //
        if ($status == 'STC') {
            $stc = 'status-active';
        }
        //
        if ($status == 'CC') {
            $cc = 'status-active';
        }
        //
        if ($status == 'OWD') {
            $OWD = 'status-active';
        }
        //
        if ($status == 'DC') {
            $DC = 'status-active';
        }
        ob_start();
        ?>
        <tr id="datable-row-id-<?php echo esc_html($order->get_id()); ?>">
            <td><?php echo esc_html('#' . $order->get_id()); ?></td>
            <?php do_action('foodbook_after_order_id_td_in_admin_data', $order); ?>
            <td><?php echo esc_html($orderDisplayDate . ' - ' . $orderTime); ?></td>
            <td>
                <?php
                $preOrderClass = '';
                if (!empty($preOrder) && $preOrder == 'PO') {
                    $preOrderClass = 'pre-order';
                    echo esc_html($delivery_display_date . $delivery_time);
                } else {
                    echo esc_html($orderDisplayDate . $delivery_time);
                }
                ?>
            </td>
            <td><?php echo esc_html($delivery_type);
            do_action('foodbook_order_table_delivery_type_td', $orderId); ?></td>
            <td>
                <?php
                echo sprintf(esc_html__("Method: %s", "foodbook"), $paymentMethod);
                echo '<br>';
                echo sprintf(esc_html__("Status: %s", "foodbook"), $wcOrderStatus);
                ?>
            </td>
            <td>
                <span class="fb-status-code" style="display:none;"><?php echo esc_html($status); ?></span>
                <span
                    class="order-status <?php echo esc_attr(strtolower($status) . '-status'); ?>"><?php echo esc_html(foodbook_converted_tracking_status($status)); ?></span>

                <?php
                if (!empty($preOrder) && $preOrder == 'PO'):
                    ?>
                    <span
                        class="order-status <?php echo esc_html($preOrderClass); ?>"><?php echo esc_html(foodbook_converted_tracking_status($preOrder)); ?></span>
                    <?php
                endif;
                ?>
                <br>
                <span class="time-status"><?php echo esc_html($getTime); ?></span>
            </td>
            <td>
                <select data-orderid="<?php echo esc_attr($orderId); ?>" name="fb_quick_status_change">
                    <option value=""><?php esc_html_e('Select Status', 'foodbook'); ?></option>
                    <?php

                    $getStatusList = apply_filters('foodbook_tracking_status_display', foodbook_tracking_status(), $status);
                    foreach ($getStatusList as $key => $sta) {
                        $selected = "";
                        if ($status == $key)
                            $selected = " SELECTED ";
                        echo '<option ' . $selected . ' value="' . esc_attr($key) . '">' . esc_html($sta) . '</option>';
                    }
                    ?>
                </select>
                <div class="loading-area"></div>
            </td>
            <td>
                <span class="fb-view-order"><?php esc_html_e('View Details', 'foodbook'); ?></span>
                
            </td>
        </tr>

        <?php
        echo ob_get_clean();
        exit();
    }


    /**
     * manager_get_order_row_content_by_id for frontend admin
     * @return
     * 
     */

    public function manager_get_order_row_content_by_id()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $order_id = abs(intval($_POST['orderId']));

        $Components = new Components();
        $branch = '';
        $order = wc_get_order($order_id);
        $orderId = $order->get_id();
        $paymentMethod = $order->get_payment_method_title();
        $wcOrderStatus = wc_get_order_status_name($order->get_status());

        $status = $order->get_meta('_order_tracking_status');
        $preOrder = $order->get_meta('_pre_order_status');
        $delivery_type = $order->get_meta('_delivery_type');
        $delivery_date = $order->get_meta('_delivery_date');
        $deliveryDisplaydate = foodbook_display_date($delivery_date);
        $delivery_time = $order->get_meta('_pickup_time');
        $orderDate = $order->get_date_created()->format('M-d-Y');
        $orderDisplayDate = foodbook_display_date($orderDate);
        $orderTime = $order->get_date_created()->format(foodbook_time_format());
        $time = $order->get_meta('_order_tracking_status_time');
        $getTime = foodbook_time_elapsed_string($time, true);

        ob_start();
        ?>
        <tr id="datable-row-id-<?php echo esc_html($order->get_id()); ?>">
            <td><?php echo esc_html('#' . absint($order_id)); ?></td>
            <?php do_action('foodbook_after_order_id_td_in_manager_data', $order) ?>
            <td><?php echo esc_html($orderDisplayDate . ' ' . $orderTime); ?></td>
            <td>
                <?php
                $preOrderClass = '';
                if (!empty($preOrder) && $preOrder == 'PO') {
                    $preOrderClass = 'pre-order';
                    echo esc_html($deliveryDisplaydate . ' - ' . $delivery_time);
                } else {
                    echo esc_html($orderDisplayDate . ' - ' . $delivery_time);
                }
                ?>
            </td>
            <td><?php echo esc_html($delivery_type);
            do_action('foodbook_order_table_delivery_type_td', $order_id); ?></td>
            <td>
                <?php
                echo sprintf(esc_html__("Method: %s", "foodbook"), $paymentMethod);
                echo '<br>';
                echo sprintf(esc_html__("Status: %s", "foodbook"), $wcOrderStatus);
                ?>
            </td>
            <td>
                <span class="fb-status-code" style="display:none;"><?php echo esc_html($status); ?></span>
                <span
                    class="order-status <?php echo esc_attr(strtolower($status) . '-status'); ?>"><?php echo esc_html(foodbook_converted_tracking_status($status)); ?></span>
                <?php
                if (!empty($preOrder) && $preOrder == 'PO'):
                    ?>
                    <span
                        class="order-status <?php echo esc_html($preOrderClass); ?>"><?php echo esc_html(foodbook_converted_tracking_status($preOrder)); ?></span>
                    <?php
                endif;
                ?>
                <br>
                <span class="time-status"><?php echo esc_html($getTime); ?></span>
            </td>
            <td>
                <select data-orderid="<?php echo esc_attr($orderId); ?>" name="fb_quick_status_change">
                    <option value=""><?php esc_html_e('Select Status', 'foodbook'); ?></option>
                    <?php
                    $getStatusList = apply_filters('foodbook_tracking_status_display', foodbook_tracking_status(), $status);


                    foreach ($getStatusList as $key => $sta) {
                        $selected = "";
                        if ($status == $key)
                            $selected = " SELECTED ";
                        echo '<option ' . $selected . ' value="' . esc_attr($key) . '">' . esc_html($sta) . '</option>';
                    }
                    ?>
                </select>
                <div class="loading-area"></div>
            </td>
            <td>
                <button class="fb-view-order"
                    data-order-id="<?php echo esc_attr($order_id); ?>"
                    title="<?php esc_attr_e('View Details', 'foodbook'); ?>"><?php esc_html_e('View Details', 'foodbook'); ?></button>
            </td>
        </tr>
        <?php
        echo ob_get_clean();
    
        exit();
    }

    /**
     * order_branch_transfer
     * @return [type] [description]
     */
    public function order_branch_transfer()
    {

        $logPrefix = '[FoodBook][order_branch_transfer] ';
        error_log($logPrefix . 'START');

        if ( ! isset($_POST['security']) || ! wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security') ) {
            error_log($logPrefix . 'Nonce invalid or missing');
            wp_send_json_error([
                'message' => esc_html__('Security check failed. Please refresh and try again.', 'foodbook'),
            ], 403);
        }

        if ( ! is_user_logged_in() ) {
            error_log($logPrefix . 'User not logged in');
            wp_send_json_error([
                'message' => esc_html__('You must be logged in to perform this action.', 'foodbook'),
            ], 401);
        }

        $currentUserId = get_current_user_id();
        $user = get_userdata($currentUserId);
        $userLogin = $user ? $user->user_login : '';
        $userRoles = $user && is_array($user->roles) ? implode(',', $user->roles) : '';

        $orderId = isset($_POST['orderId']) ? absint($_POST['orderId']) : 0;
        $branchId = isset($_POST['branch_id']) ? absint($_POST['branch_id']) : 0;

        error_log($logPrefix . 'Request data: orderId=' . $orderId . ' branch_id=' . $branchId . ' user=' . $userLogin . ' roles=' . $userRoles);

        $hasPermission = false;
        if ( current_user_can('manage_options') || current_user_can('manage_woocommerce') ) {
            $hasPermission = true;
        } elseif ( function_exists('foodbook_is_user_role') && foodbook_is_user_role('branch_manager') ) {
            $hasPermission = true;
        }

        if ( ! $hasPermission ) {
            error_log($logPrefix . 'Permission denied for user=' . $userLogin);
            wp_send_json_error([
                'message' => esc_html__('You do not have permission to transfer orders.', 'foodbook'),
            ], 403);
        }

        if ( ! $orderId || ! $branchId ) {
            error_log($logPrefix . 'Validation failed: missing orderId or branch_id');
            wp_send_json_error([
                'message' => esc_html__('Invalid request. Missing order or target branch.', 'foodbook'),
            ], 400);
        }

        if ( get_post_type($branchId) !== 'branches' || get_post_status($branchId) !== 'publish' ) {
            error_log($logPrefix . 'Invalid branch: id=' . $branchId . ' post_type=' . get_post_type($branchId) . ' status=' . get_post_status($branchId));
            wp_send_json_error([
                'message' => esc_html__('Target branch is invalid or inactive.', 'foodbook'),
            ], 400);
        }

        $order = wc_get_order($orderId);
        if ( ! $order ) {
            error_log($logPrefix . 'Order not found: ' . $orderId);
            wp_send_json_error([
                'message' => esc_html__('Order not found.', 'foodbook'),
            ], 404);
        }

        $orderStatus = method_exists($order, 'get_status') ? $order->get_status() : '';
        error_log($logPrefix . 'Order status=' . $orderStatus);

        if ( in_array($orderStatus, ['completed', 'cancelled', 'refunded', 'failed'], true) ) {
            error_log($logPrefix . 'Blocked by order status=' . $orderStatus);
            wp_send_json_error([
                'message' => esc_html__('This order cannot be transferred due to its current status.', 'foodbook'),
            ], 409);
        }

        $currentBranchId = absint($order->get_meta('_fb_pickup_branch'));
        if ( $currentBranchId === $branchId ) {
            error_log($logPrefix . 'Same branch transfer attempted: ' . $branchId);
            wp_send_json_error([
                'message' => esc_html__('Please select a different branch to transfer.', 'foodbook'),
            ], 409);
        }

        $deliveryType = sanitize_title($order->get_meta('_delivery_type'));
        if ( class_exists('FBSM_Branch_Status') ) {
            $serviceType = $deliveryType;
            if ( $serviceType === 'in-restaurant' ) {
                $serviceType = 'dine_in';
            }

            if ( $serviceType ) {
                $available = \FBSM_Branch_Status::is_service_available($branchId, $serviceType);
                error_log($logPrefix . 'Branch availability service=' . $serviceType . ' available=' . ( $available ? '1' : '0' ));
                if ( ! $available ) {
                    $closureMsg = '';
                    if ( method_exists('FBSM_Branch_Status', 'get_closure_message') ) {
                        $closureMsg = \FBSM_Branch_Status::get_closure_message($branchId, $serviceType);
                    }
                    wp_send_json_error([
                        'message' => $closureMsg ? $closureMsg : esc_html__('Target branch is not accepting this order type right now.', 'foodbook'),
                    ], 409);
                }
            }
        }

        $oldBranchName = $currentBranchId ? get_the_title($currentBranchId) : '';
        $newBranchName = get_the_title($branchId);
        error_log($logPrefix . 'Updating order meta: oldBranch=' . $currentBranchId . ' newBranch=' . $branchId);

        $order->update_meta_data('_fb_pickup_branch', $branchId);
        $order->update_meta_data('_order_delivery_boy', '');

        if ( ! class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') || ! OrderUtil::custom_orders_table_usage_is_enabled() ) {
            update_post_meta($orderId, '_fb_pickup_branch', $branchId);
            update_post_meta($orderId, '_order_delivery_boy', '');
        }

        $note = sprintf(
            /* translators: 1: old branch name, 2: new branch name, 3: username */
            esc_html__('Order transferred from %1$s to %2$s by %3$s', 'foodbook'),
            $oldBranchName ? $oldBranchName : esc_html__('(unassigned)', 'foodbook'),
            $newBranchName ? $newBranchName : ('#' . $branchId),
            $userLogin ? $userLogin : ('user#' . $currentUserId)
        );
        if ( method_exists($order, 'add_order_note') ) {
            $order->add_order_note($note);
        }

        try {
            $saveResult = $order->save();
            error_log($logPrefix . 'Save result=' . (is_scalar($saveResult) ? $saveResult : gettype($saveResult)));
        } catch (\Exception $e) {
            error_log($logPrefix . 'Exception during save: ' . $e->getMessage());
            wp_send_json_error([
                'message' => esc_html__('Unexpected error while saving order. Please check server logs.', 'foodbook'),
            ], 500);
        }

        error_log($logPrefix . 'SUCCESS orderId=' . $orderId . ' newBranch=' . $branchId);
        wp_send_json_success([
            'message' => sprintf(
                /* translators: %s: branch name */
                esc_html__('Order transferred successfully to %s', 'foodbook'),
                $newBranchName ? $newBranchName : ('#' . $branchId)
            ),
            'orderId' => $orderId,
            'old_branch_id' => $currentBranchId,
            'new_branch_id' => $branchId,
            'new_branch_name' => $newBranchName,
        ]);

    }

    /**
     * order_statistic
     * @return array
     */
    public function order_statistic()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_send_json_error();
            wp_die();
        }

        $toDay = foodbook_current_date();

        if (isset($_POST['date']) && !empty($_POST['date'])) {
            $toDay = $_POST['date'];
        }

        // branch type check
        if (foodbook_is_multi_branch()) {

            // check admin
            if (!current_user_can('manage_options')) {
                // Get Branch order
                $currentUser = get_current_user_id();
                // User data
                $user_meta = get_userdata($currentUser);
                $user_roles = $user_meta->roles;
                $meta_key = '';

                if ($user_roles[0] == 'branch_manager') {
                    $meta_key = 'foodbookbranch_manager';
                }

                // Get branch
                $args = array(
                    'post_type' => 'branches',
                    'post_status' => 'publish',
                    'meta_key' => $meta_key,
                    'meta_value' => esc_html($currentUser),
                    'meta_compare' => 'LIKE'
                );

                $getBranchesId = get_posts($args);

                $getBranchesId = array_column($getBranchesId, 'ID');

                $getBranchesId = $getBranchesId[0];

            } else {
                $getBranchesId = isset($_POST['branchId']) ? $_POST['branchId'] : '';
            }



            $args = array(
                'limit' => '-1',
                'date_created' => esc_html($toDay),
            );

            if (!empty($getBranchesId)) {
                if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                    // HPOS usage is enabled.
                    $args['meta_query'][] = [
                        'key' => '_fb_pickup_branch',
                        'value' => esc_html($getBranchesId),
                        'compare' => '='
                    ];

                } else {
                    // Traditional CPT-based orders are in use.
                    $args['branch'] = esc_html($getBranchesId);
                }

            }
            $args = apply_filters('foodbook_filter_admin_statistic_args', $args);
            $orders = wc_get_orders($args);


        } else {

            $args = array(
                'limit' => '-1',
                'date_created' => esc_html($toDay)
            );
            $args = apply_filters('foodbook_filter_admin_statistic_args', $args);
            $orders = wc_get_orders($args);

        }


        $totalOrder = $totalCompletedOrder = $totalCancelOrder = [];

        foreach ($orders as $order) {

            $getStatus = $order->get_meta('_order_tracking_status');

            $orderId = $order->get_id();
            $orderTotal = $order->get_total();

            //
            $totalOrder[] = [
                'count' => 1,
                'value' => $order->get_total()
            ];


            if ($getStatus == 'OC') {

                $totalCancelOrder[] = [
                    'count' => 1,
                    'value' => $order->get_total()

                ];

            } else if ($getStatus == 'DC') {

                $totalCompletedOrder[] = [
                    'count' => 1,
                    'value' => $order->get_total()

                ];

            }

        }

        //

        $getTotalCancelOrder = [
            "total_count" => count($totalCancelOrder),
            "total_value" => foodbook_price_number_formating(array_sum(array_column($totalCancelOrder, 'value'))) ? foodbook_price_number_formating(array_sum(array_column($totalCancelOrder, 'value'))) : 0
        ];

        $getTotalCompletedOrder = [
            "total_count" => count($totalCompletedOrder),
            "total_value" => foodbook_price_number_formating(array_sum(array_column($totalCompletedOrder, 'value'))) ? foodbook_price_number_formating(array_sum(array_column($totalCompletedOrder, 'value'))) : 0
        ];

        $getTotalOrder = [
            "total_count" => count($totalOrder),
            "total_value" => foodbook_price_number_formating(array_sum(array_column($totalOrder, 'value'))) ? foodbook_price_number_formating(array_sum(array_column($totalOrder, 'value'))) : 0
        ];


        $getData = [

            "total_order" => $getTotalOrder,
            "completed_order" => $getTotalCompletedOrder,
            "cancel_order" => $getTotalCancelOrder

        ];


        wp_send_json_success($getData);


        wp_die();

    }

    /**
     * update_order_review
     * @return
     * 
     */
    public function update_order_review()
    {

        WC()->cart->calculate_shipping();
        WC()->cart->calculate_totals();

        wp_die();
    }

    public function new_order_push_notification()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $options = get_option('foodbook_options');

        $toDay = foodbook_current_date();

        // Get User role
        $currentUser = get_current_user_id();
        // User data
        $user_meta = get_userdata($currentUser);
        $user_roles = $user_meta->roles;


        // Check Is kitchen
        $is_kitchen = 0;
        if ($user_roles[0] == 'kitchen_manager') {
            $is_kitchen = 1;
        }

        $args = array(
            'limit' => '-1',
            'date_created' => esc_html($toDay)
        );

        // branch type check

        if (foodbook_is_multi_branch()) {

            $branche_id = $_POST['branche_id'] ?? '';

            // Get Branch order

            $meta_key = '';

            if ($user_roles[0] == 'branch_manager') {
                $meta_key = 'foodbookbranch_manager';
            }
            //
            if ($user_roles[0] == 'kitchen_manager') {
                $meta_key = 'foodbookkitchen_manager';
            }

            // Get branch
            $branchArgs = array(
                'post_type' => 'branches',
                'post_status' => 'publish',
                'meta_key' => $meta_key,
                'meta_value' => esc_html($currentUser),
                'meta_compare' => 'LIKE'
            );

            $getBranchesId = get_posts($branchArgs);

            $getBranchesId = array_column($getBranchesId, 'ID');

            // Check Admin
            if (!current_user_can('manage_options')) {
                $branchesId = $getBranchesId[0];
            } else {
                $branchesId = $branche_id;
            }

            if ($branchesId) {

                if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
                    // HPOS usage is enabled.

                    $args['meta_query'][] = [
                        'key' => '_fb_pickup_branch',
                        'value' => esc_html($branchesId),
                        'compare' => '='
                    ];

                } else {
                    // Traditional CPT-based orders are in use.
                    $args['branch'] = esc_html($branchesId);
                }

            }

        }
        $args = apply_filters("foodbook_filter_new_order_push_notification_args", $args);
        $orders = wc_get_orders($args);

        // Status Code 

        $new = 0;

        foreach ($orders as $order) {

            $status = $order->get_meta('_order_tracking_status');

            if ($is_kitchen == 1) {

                if (empty($options['kitchen-all-order'])) {

                    if ($status == 'STC') {
                        $new = $new + 1;
                    }

                } else {

                    if ($status == 'OP' || $status == 'STC') {
                        $new = $new + 1;
                    }

                }


            } else {

                if ($status == 'OP') {
                    $new = $new + 1;
                }

            }


        }

        echo $new;


        wp_die();

    }

    public function branch_manager_data()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $date = isset($_POST['date']) ? wp_unslash( $_POST['date'] ) : '';

        if (isset($_POST['managertype']) && $_POST['managertype'] == 'branch-manager') {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->branch_order_manage($date);

        } elseif (isset($_POST['managertype']) && $_POST['managertype'] == 'kitchen-manager') {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->kitchen_template($date);
        } else {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->delivery_order_manage($date);
        }

        wp_die();
    }

    /**
     * [manager_date_filter_data description]
     * @return [type] [description]
     */
    public function manager_date_filter_data()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $date = isset($_POST['date']) ? $_POST['date'] : '';

        if (isset($_POST['managertype']) && $_POST['managertype'] == 'branch-manager') {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->branch_order_manage($date);

        } elseif (isset($_POST['managertype']) && $_POST['managertype'] == 'kitchen-manager') {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->kitchen_template($date);
        } else {
            $obj = new \FoodBook\Admin_Sub_Menu_Templates();
            $obj->delivery_order_manage($date);
        }

        wp_die();

    }

    /**
     * [preorder_date_filter_data description]
     * @return [type] [description]
     */
    public function preorder_date_filter_data()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        //Pre order date filter
        $date = isset($_POST['date']) ? foodbook_date_format($_POST['date'], 'd-m-Y') : '';
        $preorder = isset($_POST['preorder']) ? $_POST['preorder'] : '';

        $obj = new \FoodBook\Admin_Sub_Menu_Templates();
        $obj->pre_order_date_filter($date, $preorder);

        wp_die();
    }

    /**
     * [order_time_lists description]
     * @return [type] [description]
     */
    public function order_time_lists()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $date = isset($_POST['date']) ? $_POST['date'] : '';
        $branchid = isset($_POST['branchid']) ? $_POST['branchid'] : '';
        $timeList = \FoodBook\Date_Time_Map::getTimes($date, $branchid);
        foodbook_time_solt_options_html($timeList);
        die();
    }

    /**
     * [client_location description]
     * @return [type] [description]
     */
    public function client_location()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            echo 'Sorry, This is not verified request.';
            wp_die();
        }

        $lat = isset($_POST['lat']) ? $_POST['lat'] : '';
        $long = isset($_POST['long']) ? $_POST['long'] : '';

        if ($lat && $long) {
            echo \FoodBook\Inc\Location::longLatToAddress($lat, $long);
            exit;
        }

    }

    /**
     * [location_availability_check description]
     * @return 
     */
    public function location_availability_check()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $getText = \Foodbook\Inc\Text::getText();
        $options = \get_option('foodbook_options');
        $multideliveryfees = \get_option('foodbook_multideliveryfees_option');

        // Location type check

        if (foodbook_is_location_type_address()) {

            //
            if (foodbook_is_multi_branch()) {
                $DistanceRestrict = get_post_meta($_POST['branchId'], 'foodbookbranch_distance_restrict', true);
            } else {
                $DistanceRestrict = $options['distance-restrict'];
            }

            $branchLocation = isset($_POST['branchLocation']) ? $_POST['branchLocation'] : '';
            $visitorLocation = isset($_POST['visitorLocation']) ? $_POST['visitorLocation'] : '';

            $getLocationDistance = \Foodbook\Inc\Location_Distance::longLatToAddress(esc_html($branchLocation), esc_html($visitorLocation));

            //
            if (!empty($getLocationDistance)) {

                $getLocationDistance = explode(' ', $getLocationDistance);
                $locationDistance = str_replace(',', '', $getLocationDistance[0]);

                //
                if (in_array('m', $getLocationDistance)) {

                    if (!empty($locationDistance)) {

                        // Restrict distance kilometer to meter
                        $restrictDistanceKmTom = $DistanceRestrict * 1000;

                        // Check visitor area in Restrict distance
                        if ($locationDistance <= $restrictDistanceKmTom) {

                            $status = true;

                        } else {
                            $status = false;
                        }

                    }

                } else {

                    // Check visitor area in Restrict distance
                    if ($locationDistance <= $DistanceRestrict) {
                        $status = true;
                    } else {
                        $status = false;
                    }

                }

            } else {
                $status = false;
            }

        } else {

            $zipCode = isset($_POST['zipcode']) ? $_POST['zipcode'] : '';

            if (foodbook_is_multi_branch()) {

                if (!empty($multideliveryfees) && $multideliveryfees == 'yes') {

                    $getZipCodes = get_post_meta($_POST['branchId'], 'foodbookbranch_zipcode_with_fee', true);
                    $zipCodes = array_column($getZipCodes, 'code');

                } else {
                    $zipCodes = get_post_meta($_POST['branchId'], 'foodbookbranch_zipcode', true);
                }

            } else {

                if (!empty($multideliveryfees) && $multideliveryfees == 'yes') {

                    $getZipCodes = !empty($options['zip-delivery-fee']) ? $options['zip-delivery-fee'] : '';

                    $zipCodes = array_column($getZipCodes, 'code');

                } else {
                    $zipCodes = !empty($options['delivery_zip']) ? $options['delivery_zip'] : '';
                }

            }

            //
            if (in_array($zipCode, $zipCodes)) {
                $status = true;
            } else {
                $status = false;
            }

        }

        $cookieTime = time() + DAY_IN_SECONDS;
        // Check status
        if ($status) {

            // Set ookie for visior location
            setcookie('foodbook_visitor_location', $visitorLocation, $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            setcookie('d_availability_status', 'yes', $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            // Set location distance
            setcookie('fb_location_distance', esc_html($locationDistance), $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            // If Multibranch
            if (foodbook_is_multi_branch()) {
                setcookie('fb_branch_id', esc_html($_POST['branchId']), $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            }
            // ZipCode Set in cookie
            if (!empty($zipCode)) {
                setcookie('fb_selected_zipcode', esc_html($zipCode), $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            }

            echo json_encode(['status' => 'success', 'msg' => esc_html($getText['delivery_available_success'])]);

        } else {
            setcookie('d_availability_status', 'no', $cookieTime, COOKIEPATH, COOKIE_DOMAIN);
            echo json_encode(['status' => 'error', 'msg' => esc_html($getText['delivery_available_error'])]);
        }

        exit;
    }

    /**
     * [get_branch_location description]
     * @return [type] [description]
     */
    public static function get_branch_location()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $getBranch = isset($_POST['branchId']) ? $_POST['branchId'] : '';
        $branchLocation = get_post_meta($getBranch, 'foodbookbranch_location', true);
        //$distanceRestrict = get_post_meta( $getBranch, 'foodbookbranch_distance', true );
        echo $branchLocation;
        exit;

    }

    /**
     * [visitor_address_from_cookie description]
     * @return [type] [description]
     */
    public static function visitor_address_from_cookie()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (isset($_COOKIE['foodbook_visitor_location'])) {
            echo $_COOKIE['foodbook_visitor_location'];
        }

        exit;

    }
    /**
     * [get_branch_location_by_id description]
     * @return [type] [description]
     */
    public static function get_branch_location_by_id()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (!isset($_POST['branchId']))
            return;

        $locationType = get_option('foodbook_options');
        $multideliveryfees = get_option('foodbook_multideliveryfees_option');
        $location = '';

        if (!empty($locationType['location_type']) && $locationType['location_type'] == 'address') {

            $address = get_post_meta(esc_html($_POST['branchId']), 'foodbookbranch_location', true);
            $location = json_encode(['type' => 'address', 'address' => $address]);

        } else {

            if (!empty($multideliveryfees) && $multideliveryfees == 'yes') {

                $zipCodes = get_post_meta(esc_html($_POST['branchId']), 'foodbookbranch_zipcode_with_fee', true);
                $zipCodes = array_column($zipCodes, 'code');

            } else {
                $zipCodes = get_post_meta(esc_html($_POST['branchId']), 'foodbookbranch_zipcode', true);
            }

            $location = json_encode(['type' => 'zip', 'zipcode' => $zipCodes]);

        }

        echo $location;

        wp_die();
    }
    /**
     * [get_branch_table_numbers description]
     * @return [type] [description]
     */
    public static function get_branch_table_numbers()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (foodbook_is_multi_branch() && isset($_POST['branchId'])) {
            $tabls = get_post_meta(esc_html($_POST['branchId']), 'foodbookbranch_restaurant_table_number', true);
        } else {
            $opt = get_option('foodbook_options');
            $tabls = !empty($opt['restaurant-table-number']) ? $opt['restaurant-table-number'] : '';
        }

        echo json_encode($tabls);

        wp_die();
    }

    /**
     * [holy_day_check description]
     * @return [type] [description]
     */
    public static function holy_day_check()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $date = $_POST['date'] ? $_POST['date'] : '';
        $branch_id = $_POST['branch_id'] ? $_POST['branch_id'] : '';

        echo Date_Time_Map::is_holy_day($date, $branch_id);
        wp_die();
    }



    /**
     * check_for_change_in_order_list_by_date_and_delivery_boy_id for frontend admin
     * @return
     * 
     */

    public function check_for_change_in_order_list_by_date_and_delivery_boy_id()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        $date = isset($_POST['date']) ? $_POST['date'] : '';
        $currentDate = foodbook_current_date();

        $currentUser = get_current_user_id(); // delivery_boy_id
        $orderIds = isset($_POST['orderIds']) ? $_POST['orderIds'] : array();
        $date = !empty($date) ? foodbook_db_format_date_time($date) : foodbook_db_format_date_time($currentDate);

        // Get Orders
        $args = array(
            'limit' => '-1'
        );

        if ( class_exists('Automattic\\WooCommerce\\Utilities\\OrderUtil') && OrderUtil::custom_orders_table_usage_is_enabled() ) {
            // HPOS usage is enabled.
            $args['meta_query'] = array(
                'relation' => 'AND',
                array(
                    'key' => '_order_delivery_boy_assign_date',
                    'value' => array(sanitize_text_field($date), sanitize_text_field($date . ' 23:59:59')), // Range for the whole day
                    'compare' => 'BETWEEN',
                    'type' => 'DATETIME', // Ensure it's treated as datetime for correct comparison
                ),
                array(
                    'key' => '_order_delivery_boy',
                    'value' => esc_html($currentUser),
                    'compare' => '='
                ),
            );
        } else {
            // Traditional CPT-based orders are in use.
            /*$args['meta_key']        = '_order_delivery_boy_assign_date';
            $args['meta_value']      = sanitize_text_field( $date );
            $args['meta_compare'] = '=';
            $args['delivery_boy']  = esc_html( $currentUser );*/

            $args['meta_key'] = '_order_delivery_boy_assign_date';
            $args['meta_value'] = array(
                sanitize_text_field($date . ' 00:00:00'), // Start of the day
                sanitize_text_field($date . ' 23:59:59'), // End of the day
            );
            $args['meta_compare'] = 'BETWEEN';
            $args['meta_type'] = 'DATETIME';

            $args['delivery_boy'] = esc_html($currentUser);

        }

        $orders = wc_get_orders($args);
        $order_ids_changed = false;

        // Get order IDs from retrieved orders
        $retrieved_order_ids = array();
        foreach ($orders as $order) {
            $retrieved_order_ids[] = $order->get_id() . '';
        }

        if (count($orderIds) !== count($retrieved_order_ids)) {
            $order_ids_changed = true;
        } else {
            sort($orderIds);
            sort($retrieved_order_ids);
            if ($orderIds !== $retrieved_order_ids) {
                $order_ids_changed = true;
            }
        }

        // Output response
        echo json_encode(array('orders_changed' => $order_ids_changed));
        exit();

    }

    public function retrive_order_report()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        global $wpdb;
        $order_report = [];
        $total_order_value = 0;
        $cancelled_or_refunded = 0;
        $start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
        $end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';

        if ($start_date && $end_date) {
            $start_date = foodbook_db_format_date(foodbook_date_format($start_date, 'd-m-Y'));
            $end_date = foodbook_db_format_date(foodbook_date_format($end_date, 'd-m-Y'));
            //wp_send_json_success([$start_date ,$end_date]);
            //wp_die();
            /* $start_date = (foodbook_date_format($start_date, 'd-m-Y'));
           $end_date = (foodbook_date_format($end_date, 'd-m-Y'));*/

            // Query WooCommerce orders between the start and end dates
            $query_args = [
                'limit' => -1, // Retrieve all matching orders
                'date_created' => $start_date . '...' . $end_date,
                'status' => 'any'

            ];
            /*$orders = wc_get_orders($query_args);
             wp_send_json_success($wpdb->queries);
             wp_die();;*/
            if (foodbook_is_multi_branch()) {
                $selected_branch = isset($_POST['selected_branch']) ? $_POST['selected_branch'] : '';
                if ($selected_branch)
                    $query_args['meta_query'][] = [
                        'key' => '_fb_pickup_branch',
                        'value' => esc_html($selected_branch),
                        'compare' => '='
                    ];
            }
            //wp_send_json_success([ 'orders' => $query_args ]);
            //exit();
            $orders = wc_get_orders($query_args);
            foreach ($orders as $order) {
                if ($order) {
                    $order_status = $order->get_status();
                    $order_total = (float) $order->get_total();

                    // Include the order in the report if it does not have a "cancelled" or "refunded" status
                    if (!in_array($order_status, ['cancelled', 'refunded'], true)) {
                        $total_order_value += $order_total;
                    } else {
                        $cancelled_or_refunded += $order_total;
                    }

                    $order_report[] = [
                        'order_id' => $order->get_id(),
                        'order_status' => $order_status,
                        'order_total' => $order_total,
                        'order_date' => $order->get_date_created()->date('Y-m-d'),
                        'order_time' => $order->get_date_created()->date('H:i:s'),
                        'utm_source' => $order->get_meta('_wc_order_attribution_utm_source'), // Replace with actual meta key if different
                    ];
                }
            }
            $order_report[] = [
                'order_id' => '',
                'order_status' => 'Total',
                'order_total' => number_format($total_order_value + $cancelled_or_refunded, 2, '.', ''),
                'order_date' => '',
                'order_time' => '',
                'utm_source' => '',
            ];

            $order_report[] = [
                'order_id' => '',
                'order_status' => 'Cancelled/Refunded',
                'order_total' => number_format($cancelled_or_refunded, 2, '.', ''),
                'order_date' => '',
                'order_time' => '',
                'utm_source' => '',
            ];
            // Add a summary row for the total value of non-cancelled and non-refunded orders
            $order_report[] = [
                'order_id' => '',
                'order_status' => 'Net',
                'order_total' => number_format($total_order_value, 2, '.', ''),
                'order_date' => '',
                'order_time' => '',
                'utm_source' => '',
            ];
        }
        wp_send_json_success(['orders' => $order_report]);
        exit();

    }
    /**
     * [foodbook_wc_single_add_to_cart description]
     * @return [type] [description]
     */
    public function foodbook_wc_single_add_to_cart()
    {
        //
        \WC_AJAX::get_refreshed_fragments();
        wp_die();

    }

    public function foodbook_category_update_by_branch()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (!empty($_POST['branch'])) {
            echo foodbook_branch_category_list($_POST['branch']);
        }
        wp_die();

    }
    public function foodbook_specialoffer_update_by_branch()
    {

        if( !isset( $_POST['security'] ) || !wp_verify_nonce( wp_unslash( $_POST['security'] ) , 'foodbook_ajax_security' ) ) {
            wp_die();
        }

        if (!empty($_POST['branch'])) {
            echo foodbook_specialoffer_catlist_by_branch($_POST['branch']);
        }
        wp_die();

    }

    /**
     * Set order reminder
     */
    public function set_order_reminder() {
        $logPrefix = '[FoodBook][set_order_reminder] ';
        error_log($logPrefix . 'START');

        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            error_log($logPrefix . 'Security check failed');
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
            return;
        }

        if (!is_user_logged_in()) {
            error_log($logPrefix . 'User not logged in');
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
            return;
        }

        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;
        $minutes = isset($_POST['minutes']) ? absint($_POST['minutes']) : 0;

        error_log($logPrefix . 'order_id=' . $order_id . ' minutes=' . $minutes);

        if (!$order_id || !$minutes) {
            error_log($logPrefix . 'Invalid parameters');
            wp_send_json_error(['message' => esc_html__('Invalid parameters', 'foodbook')], 400);
            return;
        }

        $order = wc_get_order($order_id);
        if (!$order) {
            error_log($logPrefix . 'Order not found');
            wp_send_json_error(['message' => esc_html__('Order not found', 'foodbook')], 404);
            return;
        }

        try {
            // Ensure table exists
            \FoodBook\Order_Reminders_DB::create_table();
            
            $reminder_time = date('Y-m-d H:i:s', current_time('timestamp') + ($minutes * 60));
            $user_id = get_current_user_id();

            $reminder_id = \FoodBook\Order_Reminders_DB::set_reminder($order_id, $reminder_time, $user_id);

            if ($reminder_id) {
                error_log($logPrefix . 'SUCCESS reminder_id=' . $reminder_id);
                wp_send_json_success([
                    'message' => sprintf(esc_html__('Reminder set for %d minutes', 'foodbook'), $minutes),
                    'reminder_id' => $reminder_id,
                    'reminder_time' => $reminder_time,
                    'order_id' => $order_id
                ]);
            } else {
                error_log($logPrefix . 'Failed to set reminder - no ID returned');
                wp_send_json_error(['message' => esc_html__('Failed to set reminder', 'foodbook')], 500);
            }
        } catch (\Exception $e) {
            error_log($logPrefix . 'Exception: ' . $e->getMessage());
            wp_send_json_error(['message' => esc_html__('Error: ', 'foodbook') . $e->getMessage()], 500);
        }
    }

    /**
     * Cancel order reminder
     */
    public function cancel_order_reminder() {
        $logPrefix = '[FoodBook][cancel_order_reminder] ';
        error_log($logPrefix . 'START');

        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
        }

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
        }

        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;

        if (!$order_id) {
            wp_send_json_error(['message' => esc_html__('Invalid order ID', 'foodbook')], 400);
        }

        $result = \FoodBook\Order_Reminders_DB::cancel_reminder($order_id);

        if ($result) {
            error_log($logPrefix . 'SUCCESS order_id=' . $order_id);
            wp_send_json_success(['message' => esc_html__('Reminder cancelled', 'foodbook')]);
        } else {
            wp_send_json_error(['message' => esc_html__('Failed to cancel reminder', 'foodbook')], 500);
        }
    }

    /**
     * Check for due reminders
     */
    public function check_due_reminders() {
        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
        }

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
        }

        $due_reminders = \FoodBook\Order_Reminders_DB::get_due_reminders();
        $reminders_data = [];

        foreach ($due_reminders as $reminder) {
            // Mark as triggered if not already
            if ($reminder->status === 'active') {
                \FoodBook\Order_Reminders_DB::mark_as_triggered($reminder->id);
            }

            $order = wc_get_order($reminder->order_id);
            if ($order) {
                $reminders_data[] = [
                    'id' => $reminder->id,
                    'order_id' => $reminder->order_id,
                    'reminder_time' => $reminder->reminder_time,
                    'order_number' => $order->get_order_number(),
                    'order_total' => $order->get_formatted_order_total(),
                    'customer_name' => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name()
                ];
            }
        }

        wp_send_json_success(['reminders' => $reminders_data]);
    }

    /**
     * Dismiss order reminder
     */
    public function dismiss_order_reminder() {
        $logPrefix = '[FoodBook][dismiss_order_reminder] ';
        error_log($logPrefix . 'START');

        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
        }

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
        }

        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;

        if (!$order_id) {
            wp_send_json_error(['message' => esc_html__('Invalid order ID', 'foodbook')], 400);
        }

        $result = \FoodBook\Order_Reminders_DB::dismiss_reminder($order_id);

        if ($result) {
            error_log($logPrefix . 'SUCCESS order_id=' . $order_id);
            wp_send_json_success(['message' => esc_html__('Reminder dismissed', 'foodbook')]);
        } else {
            wp_send_json_error(['message' => esc_html__('Failed to dismiss reminder', 'foodbook')], 500);
        }
    }

    /**
     * Get order reminder status - supports multiple reminders
     */
    public function get_order_reminder_status() {
        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
        }

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
        }

        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;

        if (!$order_id) {
            wp_send_json_error(['message' => esc_html__('Invalid order ID', 'foodbook')], 400);
        }

        // Get all active reminders for this order
        $reminders = \FoodBook\Order_Reminders_DB::get_all_active_reminders($order_id);

        if (!empty($reminders)) {
            $current_time = current_time('timestamp');
            $reminders_data = [];
            
            foreach ($reminders as $reminder) {
                $reminder_timestamp = strtotime($reminder->reminder_time);
                $time_remaining = $reminder_timestamp - $current_time;
                
                $reminders_data[] = [
                    'id' => $reminder->id,
                    'reminder_time' => $reminder->reminder_time,
                    'time_remaining_seconds' => max(0, $time_remaining),
                    'created_at' => $reminder->created_at
                ];
            }

            wp_send_json_success([
                'has_reminder' => true,
                'reminders' => $reminders_data
            ]);
        } else {
            wp_send_json_success(['has_reminder' => false]);
        }
    }

    /**
     * Delete individual reminder
     */
    public function delete_individual_reminder() {
        if (!isset($_POST['security']) || !wp_verify_nonce(wp_unslash($_POST['security']), 'foodbook_ajax_security')) {
            wp_send_json_error(['message' => esc_html__('Security check failed', 'foodbook')], 403);
        }

        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => esc_html__('You must be logged in', 'foodbook')], 401);
        }

        $reminder_id = isset($_POST['reminder_id']) ? absint($_POST['reminder_id']) : 0;
        $order_id = isset($_POST['order_id']) ? absint($_POST['order_id']) : 0;

        if (!$reminder_id || !$order_id) {
            wp_send_json_error(['message' => esc_html__('Invalid reminder or order ID', 'foodbook')], 400);
        }

        $result = \FoodBook\Order_Reminders_DB::delete_reminder($reminder_id);

        if ($result) {
            wp_send_json_success(['message' => esc_html__('Reminder deleted successfully', 'foodbook')]);
        } else {
            wp_send_json_error(['message' => esc_html__('Failed to delete reminder', 'foodbook')], 500);
        }
    }

}

// Components_Ajax Class init
new Components_Ajax();
