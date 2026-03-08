<?php
/**
 * Clase para gestión del estado de sucursales (Panic Button)
 */

if (!defined('ABSPATH')) {
    exit;
}

class FBSM_Branch_Status {

    const SERVICE_DELIVERY = 'delivery';
    const SERVICE_PICKUP = 'pickup';
    const SERVICE_DINE_IN = 'dine_in';

    const STATUS_OPEN = 'open';
    const STATUS_CLOSED = 'closed';
    const STATUS_BUSY = 'busy';

    /**
     * Obtener estado de una sucursal
     */
    public static function get_branch_status($branch_id) {
        $status = get_post_meta($branch_id, '_fbsm_branch_status', true);

        if (!is_array($status)) {
            $status = [];
        }

        return [
            self::SERVICE_DELIVERY => $status[self::SERVICE_DELIVERY] ?? ['status' => self::STATUS_OPEN],
            self::SERVICE_PICKUP => $status[self::SERVICE_PICKUP] ?? ['status' => self::STATUS_OPEN],
            self::SERVICE_DINE_IN => $status[self::SERVICE_DINE_IN] ?? ['status' => self::STATUS_OPEN]
        ];
    }

    /**
     * Establecer estado de un servicio de la sucursal
     */
    public static function set_service_status($branch_id, $service_type, $status, $options = []) {
        $branch_status = get_post_meta($branch_id, '_fbsm_branch_status', true);

        if (!is_array($branch_status)) {
            $branch_status = [];
        }

        $branch_status[$service_type] = [
            'status' => $status,
            'reason' => $options['reason'] ?? '',
            'message' => $options['message'] ?? '',
            'auto_reopen' => $options['auto_reopen'] ?? '',
            'updated_at' => current_time('mysql'),
            'updated_by' => get_current_user_id()
        ];

        update_post_meta($branch_id, '_fbsm_branch_status', $branch_status);

        // Registrar actividad
        self::log_branch_activity($branch_id, 'service_status_change', [
            'service' => $service_type,
            'status' => $status
        ]);

        // Disparar hook para integraciones
        do_action('fbsm_branch_status_changed', $branch_id, $service_type, $status);

        return true;
    }

    /**
     * Verificar si un servicio está disponible
     */
    public static function is_service_available($branch_id, $service_type) {
        $status = self::get_branch_status($branch_id);

        if (isset($status[$service_type])) {
            return $status[$service_type]['status'] === self::STATUS_OPEN;
        }

        return true;
    }

    /**
     * Cerrar todos los servicios de una sucursal (Panic Total)
     */
    public static function close_all_services($branch_id, $options = []) {
        $services = [self::SERVICE_DELIVERY, self::SERVICE_PICKUP, self::SERVICE_DINE_IN];

        foreach ($services as $service) {
            self::set_service_status($branch_id, $service, self::STATUS_CLOSED, $options);
        }

        return true;
    }

    /**
     * Abrir todos los servicios de una sucursal
     */
    public static function open_all_services($branch_id) {
        $services = [self::SERVICE_DELIVERY, self::SERVICE_PICKUP, self::SERVICE_DINE_IN];

        foreach ($services as $service) {
            self::set_service_status($branch_id, $service, self::STATUS_OPEN);
        }

        return true;
    }

    /**
     * Obtener mensaje de cierre para mostrar a clientes
     */
    public static function get_closure_message($branch_id, $service_type) {
        $status = self::get_branch_status($branch_id);

        if (isset($status[$service_type]) && $status[$service_type]['status'] !== self::STATUS_OPEN) {
            $custom_message = $status[$service_type]['message'] ?? '';

            if ($custom_message) {
                return $custom_message;
            }

            $branch_name = get_the_title($branch_id);
            $service_names = [
                self::SERVICE_DELIVERY => __('domicilios', 'fb-branch-stock'),
                self::SERVICE_PICKUP => __('recoger en tienda', 'fb-branch-stock'),
                self::SERVICE_DINE_IN => __('comer en restaurante', 'fb-branch-stock')
            ];

            return sprintf(
                __('%s no está aceptando pedidos de %s en este momento.', 'fb-branch-stock'),
                $branch_name,
                $service_names[$service_type] ?? $service_type
            );
        }

        return '';
    }

    /**
     * Obtener todas las sucursales con su estado
     */
    public static function get_all_branches_status() {
        $branches = get_posts([
            'post_type' => 'branches',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC'
        ]);

        $result = [];

        foreach ($branches as $branch) {
            $status = self::get_branch_status($branch->ID);

            $result[] = [
                'id' => $branch->ID,
                'name' => $branch->post_title,
                'delivery' => $status[self::SERVICE_DELIVERY],
                'pickup' => $status[self::SERVICE_PICKUP],
                'dine_in' => $status[self::SERVICE_DINE_IN]
            ];
        }

        return $result;
    }

    /**
     * Verificar y reabrir sucursales programadas
     */
    public static function check_scheduled_reopens() {
        $branches = get_posts([
            'post_type' => 'branches',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids'
        ]);

        $current_time = current_time('timestamp');

        foreach ($branches as $branch_id) {
            $status = get_post_meta($branch_id, '_fbsm_branch_status', true);

            if (!is_array($status)) continue;

            foreach ($status as $service => $data) {
                if (isset($data['auto_reopen']) && $data['auto_reopen']) {
                    $reopen_time = strtotime($data['auto_reopen']);

                    if ($current_time >= $reopen_time) {
                        self::set_service_status($branch_id, $service, self::STATUS_OPEN);
                    }
                }
            }
        }
    }

    /**
     * Registrar actividad de sucursal
     */
    private static function log_branch_activity($branch_id, $action, $data = []) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'fbsm_activity_log';

        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $wpdb->insert(
                $table_name,
                [
                    'branch_id' => $branch_id,
                    'product_id' => null,
                    'action' => $action,
                    'status' => json_encode($data),
                    'user_id' => get_current_user_id(),
                    'created_at' => current_time('mysql')
                ],
                ['%d', '%d', '%s', '%s', '%d', '%s']
            );
        }
    }

    /**
     * Obtener estadísticas de cierre
     */
    public static function get_closure_stats($branch_id, $days = 7) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'fbsm_activity_log';

        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return [];
        }

        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT action, status, COUNT(*) as count
             FROM $table_name
             WHERE branch_id = %d
             AND action = 'service_status_change'
             AND created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY action, status",
            $branch_id,
            $days
        ), ARRAY_A);

        return $results ?: [];
    }
}
