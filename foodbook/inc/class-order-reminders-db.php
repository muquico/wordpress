<?php
namespace FoodBook;

/**
 * Order Reminders Database Handler
 * 
 * Manages database table for order reminders
 * 
 * @package Foodbook
 */

class Order_Reminders_DB {

    private static $table_name = 'foodbook_order_reminders';

    /**
     * Create reminders table on plugin activation
     */
    public static function create_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . self::$table_name;
        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            order_id bigint(20) UNSIGNED NOT NULL,
            reminder_time datetime NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'active',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            triggered_at datetime DEFAULT NULL,
            dismissed_at datetime DEFAULT NULL,
            created_by bigint(20) UNSIGNED NOT NULL,
            PRIMARY KEY (id),
            KEY order_id (order_id),
            KEY reminder_time (reminder_time),
            KEY status (status)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        error_log('[FoodBook][Order_Reminders_DB] Table created/verified: ' . $table_name);
    }

    /**
     * Get table name with prefix
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . self::$table_name;
    }

    /**
     * Set a reminder for an order
     */
    public static function set_reminder($order_id, $reminder_time, $user_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        // Cancel any existing active reminders for this order
        self::cancel_reminder($order_id);
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'order_id' => $order_id,
                'reminder_time' => $reminder_time,
                'status' => 'active',
                'created_by' => $user_id
            ),
            array('%d', '%s', '%s', '%d')
        );
        
        if ($result === false) {
            error_log('[FoodBook][Order_Reminders_DB] Failed to set reminder: ' . $wpdb->last_error);
            return false;
        }
        
        error_log('[FoodBook][Order_Reminders_DB] Reminder set for order #' . $order_id . ' at ' . $reminder_time);
        return $wpdb->insert_id;
    }

    /**
     * Cancel a reminder for an order
     */
    public static function cancel_reminder($order_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $result = $wpdb->update(
            $table_name,
            array(
                'status' => 'cancelled',
                'dismissed_at' => current_time('mysql')
            ),
            array(
                'order_id' => $order_id,
                'status' => 'active'
            ),
            array('%s', '%s'),
            array('%d', '%s')
        );
        
        if ($result !== false) {
            error_log('[FoodBook][Order_Reminders_DB] Reminder cancelled for order #' . $order_id);
        }
        
        return $result !== false;
    }

    /**
     * Get active reminder for an order
     */
    public static function get_active_reminder($order_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $reminder = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE order_id = %d AND status = 'active' ORDER BY id DESC LIMIT 1",
            $order_id
        ));
        
        return $reminder;
    }

    /**
     * Get all due reminders (past their reminder_time and still active)
     */
    public static function get_due_reminders() {
        global $wpdb;
        
        $table_name = self::get_table_name();
        $current_time = current_time('mysql');
        
        $reminders = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE status = 'active' AND reminder_time <= %s ORDER BY reminder_time ASC",
            $current_time
        ));
        
        return $reminders;
    }

    /**
     * Mark reminder as triggered
     */
    public static function mark_as_triggered($reminder_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $result = $wpdb->update(
            $table_name,
            array(
                'status' => 'triggered',
                'triggered_at' => current_time('mysql')
            ),
            array('id' => $reminder_id),
            array('%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }

    /**
     * Dismiss a triggered reminder
     */
    public static function dismiss_reminder($order_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $result = $wpdb->update(
            $table_name,
            array(
                'status' => 'dismissed',
                'dismissed_at' => current_time('mysql')
            ),
            array(
                'order_id' => $order_id,
                'status' => 'triggered'
            ),
            array('%s', '%s'),
            array('%d', '%s')
        );
        
        return $result !== false;
    }

    /**
     * Get all active reminders for a branch
     */
    public static function get_branch_active_reminders($branch_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $reminders = $wpdb->get_results($wpdb->prepare(
            "SELECT r.*, p.post_status 
            FROM $table_name r
            INNER JOIN {$wpdb->prefix}postmeta pm ON r.order_id = pm.post_id
            INNER JOIN {$wpdb->posts} p ON r.order_id = p.ID
            WHERE pm.meta_key = '_fb_pickup_branch' 
            AND pm.meta_value = %d
            AND r.status IN ('active', 'triggered')
            AND p.post_type = 'shop_order'
            ORDER BY r.reminder_time ASC",
            $branch_id
        ));
        
        return $reminders;
    }

    /**
     * Get all active reminders for an order (supports multiple reminders)
     */
    public static function get_all_active_reminders($order_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $reminders = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE order_id = %d AND status = 'active' ORDER BY reminder_time ASC",
            $order_id
        ));
        
        return $reminders;
    }

    /**
     * Delete a specific reminder by ID
     */
    public static function delete_reminder($reminder_id) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        $result = $wpdb->delete(
            $table_name,
            array('id' => $reminder_id),
            array('%d')
        );
        
        if ($result !== false) {
            error_log('[FoodBook][Order_Reminders_DB] Reminder deleted: ID #' . $reminder_id);
        }
        
        return $result !== false;
    }
}
