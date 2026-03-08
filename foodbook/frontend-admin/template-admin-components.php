<?php
namespace FoodBook;

/**
 * Foodbook admin
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 *
 */

use \Automattic\WooCommerce\Utilities\OrderUtil;
if (!class_exists('Admin_Sub_Menu_Templates')) {

    class Admin_Sub_Menu_Templates
    {
        // Get current date using wp_date
        private static function getDisplayCurrentDate()
        {
            return foodbook_current_date(true);
        }
        private static function getCurrentDate()
        {
            return foodbook_current_date();
        }
        //
        public function kitchen_template($date = '')
        {

            $options = get_option('foodbook_options');
            // Init Components class
            $Components = new Components();
            // Get current date
            $currentDate = self::getCurrentDate();
            $displayCurrentDate = self::getDisplayCurrentDate();
            $date = !empty($date) ? esc_html($date) : esc_html($currentDate);

            // order query args
            $orderArgs = array(
                'limit' => '-1',
                'date_created' => sanitize_text_field($date),
            );

            //
            if (empty($options['kitchen-all-order'])) {

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $orderArgs['meta_query'][] = array(
                        'key' => '_order_tracking_status',
                        'value' => 'OP',
                        'compare' => '!=',
                    );

                } else {
                    // Traditional CPT-based orders are in use.
                    $orderArgs['meta_key'] = '_order_tracking_status';
                    $orderArgs['meta_value'] = 'OP';
                    $orderArgs['meta_compare'] = '!=';
                }

            }

            // Get User Id
            $currentUser = get_current_user_id();
            //
            // Only filter by branch for non-admins
            if (foodbook_is_multi_branch() && !current_user_can('administrator')) {

                // Get branch
                $args = array(
                    'post_type' => 'branches',
                    'post_status' => 'publish',
                    'meta_key' => 'foodbookkitchen_manager',
                    'meta_value' => esc_html($currentUser),
                    'meta_compare' => 'LIKE'
                );

                $getBranches = get_posts($args);
                $getBranchesId = array_column($getBranches, 'ID');
                $getBranchesId = !empty($getBranchesId[0]) ? $getBranchesId[0] : '';

                // Set branch id in order args

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $orderArgs['meta_query'][] = array(
                        'key' => '_fb_pickup_branch',
                        'value' => $getBranchesId,
                        'compare' => '=',
                    );
                } else {
                    // Traditional CPT-based orders are in use.
                    $orderArgs['branch'] = $getBranchesId;
                }

            }


            $orders = wc_get_orders($orderArgs);

            ?>
            <div class="kitchen-order">
                <div class="fb_row">
                    <div class="fb_col_12">
                        <div class="fb-order-notification"></div>
                    </div>
                </div>
            </div>
            <table class="wp-list-table widefat fixed responsive foodbook-order-data-table foodbook-order-list">
                <?php
                // Table header 
                self::data_table_header();
                // Table body
                self::data_table_body('kitchen-order-list', $orders);
                // Table footer
                self::data_table_footer();
                ?>
            </table>
            <?php
        }
        //
        public function branch_order_manage($date = '')
        {

            $Components = new Components();

            // Get current date
            $currentDate = self::getCurrentDate();
            $displayCurrentDate = self::getDisplayCurrentDate();
            $date = isset($date) && !empty($date) ? esc_html($date) : esc_html($currentDate);

            // Order query args
            $orderArgs = array(
                'limit' => '-1',
                'date_created' => sanitize_text_field($date)
            );

            // Get User ID
            $currentUser = get_current_user_id();

            // Check branch type - Only filter by branch for non-admins
            if (foodbook_is_multi_branch() && !current_user_can('administrator')) {

                $args = array(
                    'post_type' => 'branches',
                    'post_status' => 'publish',
                    'meta_key' => 'foodbookbranch_manager',
                    'meta_value' => esc_html($currentUser),
                    'meta_compare' => 'LIKE'
                );

                $getBranches = get_posts($args);

                $getBranchesId = array_column($getBranches, 'ID');
                $getBranchesId = !empty($getBranchesId[0]) ? $getBranchesId[0] : '';

                // Set branch id in order args

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $orderArgs['meta_query'][] = array(
                        'key' => '_fb_pickup_branch',
                        'value' => $getBranchesId,
                        'compare' => '=',
                    );
                } else {
                    // Traditional CPT-based orders are in use.
                    $orderArgs['branch'] = $getBranchesId;
                }

            }

            $orderArgs = apply_filters('foodbook_filter_frontend_admin_orders', $orderArgs);
            $orderArgs = apply_filters('foodbook_filter_manager_order_args', $orderArgs);

            $orders = wc_get_orders($orderArgs);

            ?>

            <div class="branch-order">
                <div class="statistics-area fb-stats-modern">
                    <div class="fb_row">
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-orders">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                        <line x1="3" y1="6" x2="21" y2="6"></line>
                                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value total_order-total_count">0</h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Total de Pedidos', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-completed">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value completed_order-total_count">0</h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Completados', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-cancelled">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <line x1="15" y1="9" x2="9" y2="15"></line>
                                        <line x1="9" y1="9" x2="15" y2="15"></line>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value cancel_order-total_count">0</h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Cancelados', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-value-total">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="12" y1="1" x2="12" y2="23"></line>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value"><span class="total_order-total_value">$0</span></h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Valor Total', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-value-completed">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                        <line x1="1" y1="10" x2="23" y2="10"></line>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value"><span class="completed_order-total_value">$0</span></h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Valor Completado', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                        <div class="fb_col_lg_4 fb_col_sm_6">
                            <div class="fb-single-Statistics fb-stat-value-cancelled">
                                <div class="fb-stat-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 4H3a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"></path>
                                        <path d="m9 10 2 2 4-4"></path>
                                    </svg>
                                </div>
                                <div class="fb-stat-content">
                                    <h3 class="fb-stat-value"><span class="cancel_order-total_value">$0</span></h3>
                                    <h5 class="fb-stat-label"><?php esc_html_e('Valor Cancelado', 'foodbook'); ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fb_row">
                    <div class="fb_col_12">
                        <div class="fb-order-notification"></div>
                    </div>
                </div>
            </div>
            <table class="wp-list-table widefat responsive foodbook-order-data-table fixed foodbook-order-list">
                <?php
                // Table header 
                self::data_table_header();
                // Table body
                self::data_table_body('branch-order-list', $orders);
                // Table footer
                self::data_table_footer();
                ?>
            </table>
            <?php
        }
        //
        public function delivery_order_manage($date = '')
        {
            // Get current date
            $currentDate = self::getCurrentDate();
            $displayCurrentDate = self::getDisplayCurrentDate();
            $currentUser = get_current_user_id();
            $date = !empty($date) ? foodbook_db_format_date_time($date) : foodbook_db_format_date_time($currentDate);

            // Get Orders
            $args = array(
                'limit' => '-1',
                'meta_query' => array(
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
                    // Include _order_tracking_status for sorting later
                    array(
                        'key' => '_order_tracking_status',
                        'compare' => 'EXISTS'
                    ),
                ),
            );

            // Adjust for custom orders table if necessary
            if (!OrderUtil::custom_orders_table_usage_is_enabled()) {
                // Traditional CPT-based orders
                /*
        $args['meta_key'] = '_order_delivery_boy_assign_date';
        $args['meta_value'] = sanitize_text_field($date);
        $args['meta_compare'] = '=';
        $args['delivery_boy'] = esc_html($currentUser)
        ;*/

                $args['meta_key'] = '_order_delivery_boy_assign_date';
                $args['meta_value'] = array(
                    sanitize_text_field($date . ' 00:00:00'), // Start of the day
                    sanitize_text_field($date . ' 23:59:59'), // End of the day
                );
                $args['meta_compare'] = 'BETWEEN';
                $args['meta_type'] = 'DATETIME';

                $args['delivery_boy'] = esc_html($currentUser);

            }
            /*if (!OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // Traditional CPT-based orders
                    $args['meta_query'][] = array(
                        'key' => '_order_delivery_boy_assign_date',
                        'value' => array(
                            sanitize_text_field($date . ' 00:00:00'), // Start of the day
                            sanitize_text_field($date . ' 23:59:59'), // End of the day
                        ),
                        'compare' => 'BETWEEN',
                        'type' => 'DATETIME',
                    );
                    $args['delivery_boy'] = esc_html($currentUser);
                }
                    */

            $orders = wc_get_orders($args);

            // Sort orders manually
            usort($orders, function ($a, $b) {
                $dateA = strtotime($a->get_meta('_order_delivery_boy_assign_date'));
                $dateB = strtotime($b->get_meta('_order_delivery_boy_assign_date'));
                $statusA = $a->get_meta('_order_tracking_status');
                $statusB = $b->get_meta('_order_tracking_status');

                // Sort by status first: non-DC before DC
                if ($statusA === 'DC' && $statusB !== 'DC') {
                    return 1;
                } elseif ($statusA !== 'DC' && $statusB === 'DC') {
                    return -1;
                }

                // If statuses are the same, sort by date
                return $dateA - $dateB;
            });

            ?>

            <table class="wp-list-table widefat responsive foodbook-order-data-table fixed foodbook-order-list">
                <?php
                // Table header 
                self::data_table_header();
                // Table body
                self::data_table_body('kitchen-order-list', $orders);
                // Table footer
                self::data_table_footer();
                ?>
            </table>
            <?php
        }

        //
        public function pre_order_date_filter($date = '', $preorder = '')
        {

            $wooArgs = ['limit' => '-1'];

            // Check branch type
            if (foodbook_is_multi_branch()) {

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $wooArgs['meta_query'][] = [
                        'key' => '_fb_pickup_branch',
                        'value' => sanitize_text_field(foodbook_get_current_branch_id_by_manager()), // Branch id
                        'compare' => '=',
                    ];
                } else {
                    // Traditional CPT-based orders are in use.
                    $wooArgs['branch'] = sanitize_text_field(foodbook_get_current_branch_id_by_manager()); // Branch id;
                }

            }

            //
            if (!empty($date) && !$preorder) {

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $wooArgs['meta_query'][] = [
                        'key' => '_delivery_date',
                        'value' => sanitize_text_field(foodbook_db_format_date_time($date)),
                        'compare' => '=',
                    ];
                } else {
                    // Traditional CPT-based orders are in use.
                    $wooArgs['delivery_date'] = sanitize_text_field(foodbook_db_format_date_time($date)); // Branch id;
                }
            }
            //
            if (!empty($preorder)) {

                if (OrderUtil::custom_orders_table_usage_is_enabled()) {
                    // HPOS usage is enabled.
                    $wooArgs['meta_query'][] = [
                        'key' => '_pre_order_status',
                        'value' => sanitize_text_field($preorder),
                        'compare' => '=',
                    ];
                } else {
                    // Traditional CPT-based orders are in use.
                    $wooArgs['pre_order_status'] = sanitize_text_field($preorder); // Branch id;
                }

            }

            $orders = wc_get_orders($wooArgs);

            ?>

            <table class="wp-list-table widefat responsive foodbook-order-data-table fixed foodbook-order-list">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Order Id', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Order Date', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Delivery Date/Time', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Delivery Type', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Tracking Status', 'foodbook'); ?></th>
                        <th><?php esc_html_e('View Order', 'foodbook'); ?></th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if (!empty($orders)) {

                        foreach ($orders as $order) {

                            $order_id = $order->get_id();
                            $paymentMethod = $order->get_payment_method_title();

                            $status = $order->get_meta('_order_tracking_status');
                            $preOrder = $order->get_meta('_pre_order_status');
                            $delivery_type = foodbook_get_delivery_type_name($order->get_meta('_delivery_type'));
                            $delivery_date = $order->get_meta('_delivery_date');
                            $delivery_time = $order->get_meta('_pickup_time');

                            $time = $order->get_meta('_order_tracking_status_time');

                            $getTime = foodbook_time_elapsed_string($time, true);
                            $orderDate = $order->get_date_created()->format('M-d-Y');

                            ?>
                            <tr id="datable-row-id-<?php echo esc_html($order->get_id()); ?>">
                                <td><?php echo esc_html('#' . absint($order_id)); ?></td>
                                <td><?php echo esc_html($orderDate); ?></td>
                                <td>
                                    <?php
                                    $preOrderClass = '';
                                    if (!empty($preOrder) && $preOrder == 'PO') {
                                        $preOrderClass = 'pre-order';
                                        echo esc_html(foodbook_date_format($delivery_date, '') . ' - ' . $delivery_time);
                                    } else {
                                        echo esc_html($orderDate);
                                    }
                                    ?>
                                </td>
                                <td><?php echo esc_html($delivery_type); ?></td>
                                <td>
                                    <span class="order-status"><?php echo esc_html(foodbook_converted_tracking_status($status)); ?></span>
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
                                    <button class="fb_btn_fill fill_sm fb-view-order"
                                        data-order-id="<?php echo esc_attr($order_id); ?>"><?php esc_html_e('View Details', 'foodbook'); ?></button>
                                </td>
                            </tr>
                            <?php

                        }

                    }
                    ?>

                </tbody>
                <tfoot>
                    <tr>
                        <th><?php esc_html_e('Order Id', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Order Date', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Delivery Date/Time', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Delivery Type', 'foodbook'); ?></th>
                        <th><?php esc_html_e('Tracking Status', 'foodbook'); ?></th>
                        <th><?php esc_html_e('View Order', 'foodbook'); ?></th>
                    </tr>
                </tfoot>

            </table>
            <?php

        }
        //
        public function admin_branches_manage()
        {
            // get current date
            $displayCurrentDate = self::getDisplayCurrentDate();
            ?>
            <div class="container-fluid">
                <div class="foodbook-wrapper">
                    <div class="fb-tab-content">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-12">
                                    <?php do_action('foodbook_branche_mange_header_name'); ?>
                                    <h2 class="current-date-title"><?php esc_html_e('Date:', 'foodbook'); ?> <span
                                            class="current-date"><?php echo esc_html($displayCurrentDate); ?></span></h2>
                                </div>
                                <div class="col-lg-6 col-12">
                                    <?php
                                    $Components = new Components();
                                    $Components->admin_filter_form_html();
                                    ?>
                                </div>
                                <div class="col-lg-6 col-12">
                                    <?php
                                    $Components->preorder_filter_form_html();
                                    ?>
                                </div>
                            </div>
                            <div class="statistics-area">
                                <div class="row">
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2 class="total_order-total_count"></h2>
                                            <h4><?php esc_html_e('Total de Pedidos', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2 class="completed_order-total_count"></h2>
                                            <h4><?php esc_html_e('Pedidos Completados', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2 class="cancel_order-total_count"></h2>
                                            <h4><?php esc_html_e('Pedidos Cancelados', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2><span class="total_order-total_value"></span></h2>
                                            <h4><?php esc_html_e('Valor Total', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2><span class="completed_order-total_value"></span></h2>
                                            <h4><?php esc_html_e('Valor Completado', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-6 col-12">
                                        <div class="fb-single-Statistics">
                                            <h2><span class="cancel_order-total_value"></span></h2>
                                            <h4><?php esc_html_e('Valor Cancelado', 'foodbook'); ?></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="order-tbl">
                                            <div class="branch-order">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="fb-order-notification"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="dtable"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        }

        /**
         * data_table_header  data table header markup
         * @return html
         */
        public static function data_table_header()
        {
            ?>
            <thead>
                <tr>
                    <th><?php esc_html_e('Order Id', 'foodbook'); ?></th>
                    <?php do_action('foodbook_after_order_id_th_in_manager_data') ?>
                    <th><?php esc_html_e('Order Date', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Delivery Date/Time', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Delivery Type', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Payment Method/Status', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Tracking Status', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Status Action', 'foodbook'); ?></th>
                    <th><?php esc_html_e('View Order', 'foodbook'); ?></th>
                </tr>
            </thead>
            <?php
        }
        /**
         * data_table_footer data table footer markup
         * @return html
         */
        public static function data_table_footer()
        {
            ?>
            <tfoot>
                <tr>
                    <th><?php esc_html_e('Order Id', 'foodbook'); ?></th>
                    <?php do_action('foodbook_after_order_id_th_in_manager_data') ?>
                    <th><?php esc_html_e('Order Date', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Delivery Date/Time', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Delivery Type', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Payment Method/Status', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Tracking Status', 'foodbook'); ?></th>
                    <th><?php esc_html_e('Status Action', 'foodbook'); ?></th>
                    <th><?php esc_html_e('View Order', 'foodbook'); ?></th>
                </tr>
            </tfoot>
            <?php
        }
        /**
         * data_table_body data table body
         * @param  [type] $orders [description]
         * @return html
         */
        public static function data_table_body($tableId, $orders)
        {
            ?>
            <tbody id="<?php echo esc_attr($tableId); ?>">
                <?php
                if (!empty($orders)) {

                    foreach ($orders as $order) {

                        $order_id = $order->get_id();
                        $paymentMethod = $order->get_payment_method_title();
                        $wcOrderStatus = $order->get_status();

                        $status = $order->get_meta('_order_tracking_status');
                        $preOrder = $order->get_meta('_pre_order_status');
                        $delivery_type = foodbook_get_delivery_type_name($order->get_meta('_delivery_type'));
                        $delivery_date = $order->get_meta('_delivery_date');
                        $deliveryDisplaydate = foodbook_display_date($delivery_date);
                        $delivery_time = $order->get_meta('_pickup_time');
                        $orderDate = $order->get_date_created()->format('M-d-Y');
                        $orderDisplayDate = foodbook_display_date($orderDate);
                        $orderTime = $order->get_date_created()->format(foodbook_time_format());
                        $time = $order->get_meta('_order_tracking_status_time');
                        $getTime = foodbook_time_elapsed_string($time, true);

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
                            do_action('foodbook_order_table_delivery_type_td', $order_id); ?>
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
                                <select data-orderid="<?php echo esc_attr($order_id); ?>" name="fb_quick_status_change">
                                    <option value=""><?php esc_html_e('Select Status', 'foodbook'); ?></option>
                                    <?php
                                    $getStatusList = foodbook_is_user_role('delivery_boy') ? foodbook_quick_status_change_delivery_admin() : apply_filters('foodbook_tracking_status_display', foodbook_tracking_status(), $status);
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

                    }

                }
                ?>
            </tbody>
            <?php
        }


    }

}
