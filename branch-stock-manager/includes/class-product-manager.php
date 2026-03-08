<?php
/**
 * Clase para gestión de productos por sucursal
 */

if (!defined('ABSPATH')) {
    exit;
}

class FBSM_Product_Manager {

    /**
     * Obtener estado de un producto en una sucursal
     */
    public static function get_product_status($product_id, $branch_id) {
        $availability = get_post_meta($product_id, '_fbsm_branch_availability', true);

        if (is_array($availability)) {
            if (isset($availability[$branch_id])) {
                return $availability[$branch_id];
            } elseif (isset($availability[intval($branch_id)])) {
                return $availability[intval($branch_id)];
            } elseif (isset($availability[strval($branch_id)])) {
                return $availability[strval($branch_id)];
            }
        }

        // Fallback legacy (solo por sede, sin flag global)
        $legacy = get_post_meta($product_id, '_fb_sold_out_branches', true);
        if (is_array($legacy)) {
            $legacy_value = null;
            if (isset($legacy[$branch_id])) {
                $legacy_value = $legacy[$branch_id];
            } elseif (isset($legacy[intval($branch_id)])) {
                $legacy_value = $legacy[intval($branch_id)];
            } elseif (isset($legacy[strval($branch_id)])) {
                $legacy_value = $legacy[strval($branch_id)];
            }
            if ($legacy_value === 'yes') {
                return [
                    'status' => 'unavailable',
                    'disable_type' => 'indefinite',
                    'reactivate_time' => '',
                    'updated_at' => ''
                ];
            }
        }

        return [
            'status' => 'available',
            'disable_type' => '',
            'reactivate_time' => '',
            'updated_at' => ''
        ];
    }

    /**
     * Establecer estado de un producto en una sucursal
     */
    public static function set_product_status($product_id, $branch_id, $status, $options = []) {
        $availability = get_post_meta($product_id, '_fbsm_branch_availability', true);

        if (!is_array($availability)) {
            $availability = [];
        }

        $availability[$branch_id] = [
            'status' => $status,
            'disable_type' => $options['disable_type'] ?? 'indefinite',
            'reactivate_time' => $options['reactivate_time'] ?? '',
            'updated_at' => current_time('mysql'),
            'updated_by' => get_current_user_id()
        ];

        update_post_meta($product_id, '_fbsm_branch_availability', $availability);

        // Registrar actividad
        self::log_activity($branch_id, $product_id, 'product_status_change', $status);

        // Log para debug
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log(sprintf(
                '[FBSM] set_product_status: Producto #%d en Branch #%d = %s',
                $product_id,
                $branch_id,
                $status
            ));
        }

        return true;
    }

    /**
     * Verificar si un producto está disponible en una sucursal
     */
    public static function is_product_available($product_id, $branch_id) {
        $status = self::get_product_status($product_id, $branch_id);
        return $status['status'] !== 'unavailable';
    }

    /**
     * Obtener todos los productos no disponibles de una sucursal
     */
    public static function get_unavailable_products($branch_id) {
        $products = get_posts([
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'fields' => 'ids'
        ]);

        $unavailable = [];

        foreach ($products as $product_id) {
            if (!self::is_product_available($product_id, $branch_id)) {
                $unavailable[] = $product_id;
            }
        }

        return $unavailable;
    }

    /**
     * Deshabilitar múltiples productos
     */
    public static function bulk_disable($product_ids, $branch_id, $options = []) {
        foreach ($product_ids as $product_id) {
            self::set_product_status($product_id, $branch_id, 'unavailable', $options);
        }

        return true;
    }

    /**
     * Habilitar múltiples productos
     */
    public static function bulk_enable($product_ids, $branch_id) {
        foreach ($product_ids as $product_id) {
            self::set_product_status($product_id, $branch_id, 'available');
        }

        return true;
    }

    /**
     * Obtener productos por categoría con su estado
     */
    public static function get_products_by_category($category_id, $branch_id) {
        $args = [
            'post_type' => 'product',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC'
        ];

        if ($category_id) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'product_cat',
                    'field' => 'term_id',
                    'terms' => $category_id
                ]
            ];
        }

        $products = get_posts($args);
        $result = [];

        foreach ($products as $product) {
            $status = self::get_product_status($product->ID, $branch_id);
            $wc_product = wc_get_product($product->ID);

            $result[] = [
                'id' => $product->ID,
                'name' => $product->post_title,
                'thumbnail' => get_the_post_thumbnail_url($product->ID, 'thumbnail') ?: '',
                'price' => $wc_product ? $wc_product->get_price_html() : '',
                'sku' => $wc_product ? $wc_product->get_sku() : '',
                'status' => $status['status'],
                'disable_type' => $status['disable_type'],
                'reactivate_time' => $status['reactivate_time'],
                'updated_at' => $status['updated_at']
            ];
        }

        return $result;
    }

    /**
     * Registrar actividad
     */
    private static function log_activity($branch_id, $product_id, $action, $status) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'fbsm_activity_log';

        // Verificar si la tabla existe
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $wpdb->insert(
                $table_name,
                [
                    'branch_id' => $branch_id,
                    'product_id' => $product_id,
                    'action' => $action,
                    'status' => $status,
                    'user_id' => get_current_user_id(),
                    'created_at' => current_time('mysql')
                ],
                ['%d', '%d', '%s', '%s', '%d', '%s']
            );
        }
    }

    /**
     * Obtener historial de actividad
     */
    public static function get_activity_log($branch_id, $limit = 50) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'fbsm_activity_log';

        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") !== $table_name) {
            return [];
        }

        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE branch_id = %d ORDER BY created_at DESC LIMIT %d",
            $branch_id,
            $limit
        ), ARRAY_A);

        return $results ?: [];
    }

    /**
     * Limpiar estados antiguos (mantenimiento)
     */
    public static function cleanup_old_data($days = 30) {
        global $wpdb;

        $table_name = $wpdb->prefix . 'fbsm_activity_log';

        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            $wpdb->query($wpdb->prepare(
                "DELETE FROM $table_name WHERE created_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
                $days
            ));
        }
    }
}
