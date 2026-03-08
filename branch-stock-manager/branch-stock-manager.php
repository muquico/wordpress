<?php
/**
 * Plugin Name: FoodBook Branch Stock Manager
 * Description: Sistema de gestión de disponibilidad de productos por sucursal con interfaz frontend
 * Version: 1.1.0
 * Author: Cascade
 * Text Domain: fb-branch-stock
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * REEMPLAZA: soldout.php (corrige el error de propagación global)
 */

if (!defined('ABSPATH')) {
    exit;
}

// TEMPORAL: Plugin desactivado para evitar conflictos
// INSTRUCCIONES: Para activar el plugin, cambia este valor a false
if (!defined('FBSM_FORCE_ENABLE')) {
    define('FBSM_FORCE_ENABLE', true); // Cambiar a true para activar
}

if (!FBSM_FORCE_ENABLE) {
    // Plugin deshabilitado temporalmente
    add_action('admin_notices', function() {
        if (current_user_can('manage_options')) {
            echo '<div class="notice notice-warning"><p><strong>FBSM Plugin:</strong> Deshabilitado temporalmente. Para activar, edita branch-stock-manager.php y cambia FBSM_FORCE_ENABLE a true.</p></div>';
        }
    });
    return;
}

define('FBSM_VERSION', '1.0.2');
define('FBSM_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FBSM_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Clase principal del plugin
 */
class FoodBook_Branch_Stock_Manager {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        try {
            $this->init_hooks();
            $this->load_dependencies();
        } catch (Exception $e) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] CRITICAL ERROR in constructor: ' . $e->getMessage());
                error_log('[FBSM] Stack trace: ' . $e->getTraceAsString());
            }
            // No re-throw aquí para evitar fatal error que bloquee todo WordPress
        }
    }

    private function init_hooks() {
        add_action('init', [$this, 'init']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);

        // AJAX handlers
        add_action('wp_ajax_fbsm_toggle_product', [$this, 'ajax_toggle_product']);
        add_action('wp_ajax_fbsm_toggle_branch_status', [$this, 'ajax_toggle_branch_status']);
        add_action('wp_ajax_fbsm_get_products', [$this, 'ajax_get_products']);
        add_action('wp_ajax_fbsm_set_temporary_disable', [$this, 'ajax_set_temporary_disable']);
        add_action('wp_ajax_fbsm_get_branch_status', [$this, 'ajax_get_branch_status']);

        // Public AJAX endpoint (no auth required) for frontend branch-switch refresh
        add_action('wp_ajax_fbsm_get_unavailable_products', [$this, 'ajax_get_unavailable_products']);
        add_action('wp_ajax_nopriv_fbsm_get_unavailable_products', [$this, 'ajax_get_unavailable_products']);

        // Cron para reactivar productos temporales
        add_action('fbsm_reactivate_products', [$this, 'reactivate_temporary_products']);

        // WooCommerce hooks - Alta prioridad para asegurar que se ejecuten
        add_filter('woocommerce_product_is_in_stock', [$this, 'check_product_stock'], 99, 2);
        add_filter('woocommerce_is_purchasable', [$this, 'check_product_purchasable'], 99, 2);
        add_filter('woocommerce_add_to_cart_validation', [$this, 'validate_add_to_cart'], 99, 3);
        add_filter('woocommerce_variation_is_purchasable', [$this, 'check_product_purchasable'], 99, 2);
        add_filter('woocommerce_available_variation', [$this, 'filter_variation_availability'], 99, 3);

        // Shortcode para el panel
        add_shortcode('fbsm_manager_panel', [$this, 'render_manager_panel']);

        // Hook para agregar pestaña en el panel de FoodBook
        add_action('foodbook_manager_sidebar_menu', [$this, 'add_sidebar_menu_item']);
        add_action('foodbook_manager_content_area', [$this, 'render_manager_content']);

        // Inyectar en página de FoodBook Manager
        // NOTA: Removido wp_footer hook para evitar conflictos con cookies/headers
        // En su lugar, usar el hook 'foodbook_after_manager_content' en el template
        add_action('foodbook_after_manager_content', [$this, 'inject_manager_panel'], 10);
    }

    private function load_dependencies() {
        try {
            require_once FBSM_PLUGIN_DIR . 'includes/class-product-manager.php';
            require_once FBSM_PLUGIN_DIR . 'includes/class-branch-status.php';
            require_once FBSM_PLUGIN_DIR . 'includes/class-frontend-display.php';
            require_once FBSM_PLUGIN_DIR . 'includes/class-muqui-integration.php';
        } catch (Exception $e) {
            // Log error y mostrar mensaje
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] Error loading dependencies: ' . $e->getMessage());
                error_log('[FBSM] Stack trace: ' . $e->getTraceAsString());
            }
            // Si estamos en admin, mostrar error al usuario
            if (is_admin()) {
                add_action('admin_notices', function() use ($e) {
                    echo '<div class="error"><p><strong>FBSM Plugin Error:</strong> ' . esc_html($e->getMessage()) . '</p></div>';
                });
            }
            throw $e; // Re-throw para detener ejecución del plugin
        }
    }

    public function init() {
        // Registrar cron si no existe
        if (!wp_next_scheduled('fbsm_reactivate_products')) {
            wp_schedule_event(time(), 'hourly', 'fbsm_reactivate_products');
        }

        // Verificar permisos de branch manager
        $this->setup_capabilities();
    }

    private function setup_capabilities() {
        $role = get_role('administrator');
        if ($role) {
            $role->add_cap('manage_branch_stock');
        }
    }

    public function enqueue_frontend_assets() {
        try {
            // Solo enqueue para usuarios autenticados en páginas manager
            if (!is_user_logged_in()) {
                return;
            }

            if ($this->is_manager_page()) {
                wp_enqueue_style(
                    'fbsm-manager-styles',
                    FBSM_PLUGIN_URL . 'assets/css/manager-panel.css',
                    [],
                    FBSM_VERSION
                );

                wp_enqueue_script(
                    'fbsm-manager-script',
                    FBSM_PLUGIN_URL . 'assets/js/manager-panel.js',
                    ['jquery'],
                    FBSM_VERSION,
                    true
                );

                wp_localize_script('fbsm-manager-script', 'fbsmData', [
                    'ajaxUrl' => admin_url('admin-ajax.php'),
                    'nonce' => wp_create_nonce('fbsm_nonce'),
                    'branchId' => $this->get_current_user_branch_id(),
                    'strings' => [
                        'confirmDisable' => __('¿Desactivar este producto?', 'fb-branch-stock'),
                        'confirmEnable' => __('¿Activar este producto?', 'fb-branch-stock'),
                        'confirmPanic' => __('¿Cerrar domicilios para esta sucursal?', 'fb-branch-stock'),
                        'confirmOpen' => __('¿Abrir domicilios para esta sucursal?', 'fb-branch-stock'),
                        'saving' => __('Guardando...', 'fb-branch-stock'),
                        'saved' => __('Guardado', 'fb-branch-stock'),
                        'error' => __('Error al guardar', 'fb-branch-stock'),
                    ]
                ]);
            }
        } catch (Exception $e) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] Error in enqueue_frontend_assets: ' . $e->getMessage());
            }
            // No detener ejecución
        }
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'branch-stock') !== false) {
            wp_enqueue_style(
                'fbsm-admin-styles',
                FBSM_PLUGIN_URL . 'assets/css/admin.css',
                [],
                FBSM_VERSION
            );
        }
    }

    private function is_manager_page() {
        // No ejecutar durante peticiones de autenticación
        if (is_admin() || defined('DOING_CRON') || defined('XMLRPC_REQUEST')) {
            return false;
        }

        // SEGURIDAD: Wrap en try-catch para evitar errores fatales
        try {
            global $post;

            // Verificar si estamos en una página de FoodBook manager
            if (is_page() && $post && isset($post->ID)) {
                $template = get_page_template_slug($post->ID);
                if ($template && (strpos($template, 'kitchen') !== false ||
                    strpos($template, 'branch') !== false ||
                    strpos($template, 'manager') !== false)) {
                    return true;
                }
            }

            // Verificar por URL solo si REQUEST_URI está disponible
            if (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])) {
                $current_url = sanitize_text_field($_SERVER['REQUEST_URI']);
                if (strpos($current_url, 'kitchen') !== false ||
                    strpos($current_url, 'branch-manager') !== false ||
                    strpos($current_url, 'order-manager') !== false) {
                    return true;
                }
            }
        } catch (Exception $e) {
            // Log error pero no detener ejecución
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] Error in is_manager_page: ' . $e->getMessage());
            }
        }

        return false;
    }

    public function get_current_user_branch_id() {
        try {
            $user_id = get_current_user_id();

            if (!$user_id) {
                return 0;
            }

            // Buscar branch donde el usuario es manager
            $branches = get_posts([
                'post_type' => 'branches',
                'post_status' => 'publish',
                'posts_per_page' => 1,
                'meta_query' => [
                    'relation' => 'OR',
                    [
                        'key' => 'foodbookbranch_manager',
                        'value' => $user_id,
                        'compare' => 'LIKE'
                    ],
                    [
                        'key' => 'foodbookkitchen_manager',
                        'value' => $user_id,
                        'compare' => 'LIKE'
                    ]
                ]
            ]);

            return !empty($branches) ? $branches[0]->ID : 0;
        } catch (Exception $e) {
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] Error in get_current_user_branch_id: ' . $e->getMessage());
            }
            return 0;
        }
    }

    /**
     * AJAX: Toggle producto activo/inactivo por sucursal
     */
    public function ajax_toggle_product() {
        check_ajax_referer('fbsm_nonce', 'nonce');

        if (!current_user_can('manage_branch_stock') && !$this->user_can_manage_branch()) {
            wp_send_json_error(['message' => 'Sin permisos']);
        }

        $product_id = intval($_POST['product_id'] ?? 0);
        $branch_id = intval($_POST['branch_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? 'available');
        $disable_type = sanitize_text_field($_POST['disable_type'] ?? 'indefinite');
        $reactivate_time = sanitize_text_field($_POST['reactivate_time'] ?? '');

        if (!$product_id || !$branch_id) {
            wp_send_json_error(['message' => 'Datos inválidos', 'product_id' => $product_id, 'branch_id' => $branch_id]);
        }

        $availability = get_post_meta($product_id, '_fbsm_branch_availability', true);
        if (!is_array($availability)) {
            $availability = [];
        }

        $availability[$branch_id] = [
            'status' => $status,
            'disable_type' => $disable_type,
            'reactivate_time' => $reactivate_time,
            'updated_at' => current_time('mysql'),
            'updated_by' => get_current_user_id()
        ];

        update_post_meta($product_id, '_fbsm_branch_availability', $availability);

        // Si es temporal, programar reactivación
        if ($status === 'unavailable' && $disable_type === 'temporary' && $reactivate_time) {
            $this->schedule_reactivation($product_id, $branch_id, $reactivate_time);
        }

        // Log para debug
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log(sprintf(
                '[FBSM] ajax_toggle_product: Producto #%d en Branch #%d = %s',
                $product_id,
                $branch_id,
                $status
            ));
        }

        wp_send_json_success([
            'message' => $status === 'available' ? 'Producto activado' : 'Producto desactivado',
            'product_id' => $product_id,
            'branch_id' => $branch_id,
            'status' => $status
        ]);
    }

    /**
     * AJAX: Toggle estado de la sucursal (Panic Button)
     */
    public function ajax_toggle_branch_status() {
        check_ajax_referer('fbsm_nonce', 'nonce');

        if (!current_user_can('manage_branch_stock') && !$this->user_can_manage_branch()) {
            wp_send_json_error(['message' => 'Sin permisos']);
        }

        $branch_id = intval($_POST['branch_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? 'open');
        $service_type = sanitize_text_field($_POST['service_type'] ?? 'delivery');

        if (!$branch_id) {
            wp_send_json_error(['message' => 'Branch ID inválido']);
        }

        // Guardar estado de la sucursal
        $branch_status = get_post_meta($branch_id, '_fbsm_branch_status', true);
        if (!is_array($branch_status)) {
            $branch_status = [];
        }

        $branch_status[$service_type] = [
            'status' => $status,
            'updated_at' => current_time('mysql'),
            'updated_by' => get_current_user_id()
        ];

        update_post_meta($branch_id, '_fbsm_branch_status', $branch_status);

        // Log
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log(sprintf(
                '[FBSM] Branch #%d %s: %s',
                $branch_id,
                $service_type,
                $status
            ));
        }

        wp_send_json_success([
            'message' => $status === 'open' ? 'Sucursal abierta' : 'Sucursal cerrada',
            'branch_id' => $branch_id,
            'status' => $status,
            'service_type' => $service_type
        ]);
    }

    /**
     * AJAX: Obtener productos con su estado
     */
    public function ajax_get_products() {
        check_ajax_referer('fbsm_nonce', 'nonce');

        $branch_id = intval($_POST['branch_id'] ?? 0);
        $category_id = intval($_POST['category_id'] ?? 0);
        $search = sanitize_text_field($_POST['search'] ?? '');

        if (!$branch_id) {
            $branch_id = $this->get_current_user_branch_id();
        }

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

        if ($search) {
            $args['s'] = $search;
        }

        $products = get_posts($args);
        $result = [];

        foreach ($products as $product) {
            // Usar is_product_available que verifica AMBOS sistemas de meta keys
            $is_available = FBSM_Product_Manager::is_product_available($product->ID, $branch_id);
            $product_status = FBSM_Product_Manager::get_product_status($product->ID, $branch_id);

            $thumbnail = get_the_post_thumbnail_url($product->ID, 'thumbnail') ?: '';

            $wc_product = wc_get_product($product->ID);
            $price = $wc_product ? $wc_product->get_price_html() : '';

            $result[] = [
                'id' => $product->ID,
                'name' => $product->post_title,
                'thumbnail' => $thumbnail,
                'price' => $price,
                'status' => $is_available ? 'available' : 'unavailable',
                'disable_type' => $product_status['disable_type'] ?? '',
                'reactivate_time' => $product_status['reactivate_time'] ?? '',
                'updated_at' => $product_status['updated_at'] ?? ''
            ];
        }

        wp_send_json_success([
            'products' => $result,
            'branch_id' => $branch_id,
            'total' => count($result)
        ]);
    }

    /**
     * AJAX: Obtener estado de la sucursal
     */
    public function ajax_get_branch_status() {
        check_ajax_referer('fbsm_nonce', 'nonce');

        $branch_id = intval($_POST['branch_id'] ?? 0);

        if (!$branch_id) {
            $branch_id = $this->get_current_user_branch_id();
        }

        $branch_status = get_post_meta($branch_id, '_fbsm_branch_status', true);
        $branch_name = get_the_title($branch_id);

        wp_send_json_success([
            'branch_id' => $branch_id,
            'branch_name' => $branch_name,
            'delivery' => $branch_status['delivery'] ?? ['status' => 'open'],
            'pickup' => $branch_status['pickup'] ?? ['status' => 'open'],
            'dine_in' => $branch_status['dine_in'] ?? ['status' => 'open']
        ]);
    }

    /**
     * AJAX público: Obtener productos no disponibles para un branch_id
     * Se usa desde el frontend cuando el usuario cambia de sede sin recargar página
     */
    public function ajax_get_unavailable_products() {
        $branch_id = intval($_POST['branch_id'] ?? $_GET['branch_id'] ?? 0);

        if (!$branch_id) {
            wp_send_json_error(['message' => 'branch_id requerido']);
        }

        $unavailable = FBSM_Product_Manager::get_unavailable_products($branch_id);

        wp_send_json_success([
            'branch_id' => $branch_id,
            'unavailableProducts' => array_map('intval', $unavailable)
        ]);
    }

    /**
     * Programar reactivación de producto
     */
    private function schedule_reactivation($product_id, $branch_id, $reactivate_time) {
        $scheduled = get_option('fbsm_scheduled_reactivations', []);

        $scheduled[] = [
            'product_id' => $product_id,
            'branch_id' => $branch_id,
            'reactivate_time' => $reactivate_time
        ];

        update_option('fbsm_scheduled_reactivations', $scheduled);
    }

    /**
     * Cron: Reactivar productos temporalmente deshabilitados
     */
    public function reactivate_temporary_products() {
        $scheduled = get_option('fbsm_scheduled_reactivations', []);
        $current_time = current_time('timestamp');
        $updated = [];

        foreach ($scheduled as $item) {
            $reactivate_timestamp = strtotime($item['reactivate_time']);

            if ($current_time >= $reactivate_timestamp) {
                // Reactivar producto
                $availability = get_post_meta($item['product_id'], '_fbsm_branch_availability', true);
                if (is_array($availability) && isset($availability[$item['branch_id']])) {
                    $availability[$item['branch_id']]['status'] = 'available';
                    $availability[$item['branch_id']]['disable_type'] = '';
                    $availability[$item['branch_id']]['reactivate_time'] = '';
                    $availability[$item['branch_id']]['updated_at'] = current_time('mysql');
                    $availability[$item['branch_id']]['auto_reactivated'] = true;

                    update_post_meta($item['product_id'], '_fbsm_branch_availability', $availability);
                }
            } else {
                $updated[] = $item;
            }
        }

        update_option('fbsm_scheduled_reactivations', $updated);
    }

    /**
     * WooCommerce: Verificar stock por sucursal
     * GUARD: Solo en frontend, nunca en admin
     * FIX CRÍTICO: Detener completamente filtros durante AJAX de variaciones
     */
    public function check_product_stock($is_in_stock, $product) {
        if (is_admin() && !wp_doing_ajax()) return $is_in_stock;
        if (!$is_in_stock) return false;

        // FIX CRÍTICO: Si estamos en AJAX de obtención de variaciones, NUNCA filtrar
        // porque WooCommerce necesita datos completos
        if (defined('DOING_AJAX') && DOING_AJAX) {
            $action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : '';
            // Estas acciones JAMÁS deben ser filtradas
            if (in_array($action, [
                'woo_get_variation_data',
                'woocommerce_get_variation',
                'woocommerce_get_available_variations',
                'woocommerce_variation_select'
            ], true)) {
                return $is_in_stock;
            }
        }

        $branch_id = $this->get_frontend_branch_id();
        if (!$branch_id) return $is_in_stock;

        $product_id = is_object($product) ? $product->get_id() : intval($product);

        // Para variaciones, verificar el producto padre
        if (is_object($product) && $product->is_type('variation')) {
            $product_id = $product->get_parent_id();
        }

        if ($this->is_product_unavailable_for_branch($product_id, $branch_id)) {
            return false;
        }

        return $is_in_stock;
    }

    /**
     * WooCommerce: Verificar si es comprable
     * GUARD: Solo en frontend, nunca en admin
     * FIX CRÍTICO: No bloquear durante AJAX de variaciones
     */
    public function check_product_purchasable($is_purchasable, $product) {
        if (is_admin() && !wp_doing_ajax()) return $is_purchasable;
        if (!$is_purchasable) return false;

        // FIX CRÍTICO: Si estamos en AJAX de obtención de variaciones, NUNCA bloquear
        if (defined('DOING_AJAX') && DOING_AJAX) {
            $action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : '';
            // JAMÁS filtrar estas acciones - el plugin foodbook las necesita intactas
            if (in_array($action, [
                'woo_get_variation_data',
                'woocommerce_get_variation',
                'woocommerce_get_available_variations',
                'woocommerce_variation_select',
                'woo_fb_ajax_add_to_cart'  // Permitir obtener datos en AJAX de carrito
            ], true)) {
                return $is_purchasable;
            }
        }

        $branch_id = $this->get_frontend_branch_id();
        if (!$branch_id) return $is_purchasable;

        // NO filtrar variaciones individuales — solo producto padre
        if (is_object($product) && $product->is_type('variation')) {
            $product_id = $product->get_parent_id();
        } else {
            $product_id = is_object($product) ? $product->get_id() : intval($product);
        }

        // Verificar si la sucursal está cerrada (ambos servicios)
        if ($this->is_branch_closed($branch_id, 'delivery') && $this->is_branch_closed($branch_id, 'pickup')) {
            return false;
        }

        if ($this->is_product_unavailable_for_branch($product_id, $branch_id)) {
            return false;
        }

        return $is_purchasable;
    }

    /**
     * WooCommerce: Validar antes de agregar al carrito
     * GUARD: Solo en frontend
     */
    public function validate_add_to_cart($passed, $product_id, $quantity) {
        if (is_admin() && !wp_doing_ajax()) return $passed;

        $branch_id = $this->get_frontend_branch_id();
        if (!$branch_id) return $passed;

        // Verificar sucursal cerrada
        if ($this->is_branch_closed($branch_id, 'delivery') && $this->is_branch_closed($branch_id, 'pickup')) {
            $branch_name = get_the_title($branch_id);
            wc_add_notice(
                sprintf(__('Lo sentimos, %s no está recibiendo pedidos en este momento.', 'fb-branch-stock'), $branch_name),
                'error'
            );
            return false;
        }

        // Verificar producto
        if ($this->is_product_unavailable_for_branch(intval($product_id), $branch_id)) {
            $branch_name = get_the_title($branch_id);
            wc_add_notice(
                sprintf(__('Este producto no está disponible en %s.', 'fb-branch-stock'), $branch_name),
                'error'
            );
            return false;
        }

        return $passed;
    }

    /**
     * Verificar si un producto no está disponible para una sucursal
     * Maneja tanto claves int como string en el array de disponibilidad
     */
    private function is_product_unavailable_for_branch($product_id, $branch_id) {
        $availability = get_post_meta($product_id, '_fbsm_branch_availability', true);

        if (!is_array($availability)) return false;

        $branch_data = null;
        if (isset($availability[$branch_id])) {
            $branch_data = $availability[$branch_id];
        } elseif (isset($availability[strval($branch_id)])) {
            $branch_data = $availability[strval($branch_id)];
        } elseif (isset($availability[intval($branch_id)])) {
            $branch_data = $availability[intval($branch_id)];
        }

        if ($branch_data && isset($branch_data['status']) && $branch_data['status'] === 'unavailable') {
            return true;
        }

        return false;
    }

    /**
     * Verificar si sucursal está cerrada
     */
    private function is_branch_closed($branch_id, $service_type = 'delivery') {
        $branch_status = get_post_meta($branch_id, '_fbsm_branch_status', true);

        if (is_array($branch_status) && isset($branch_status[$service_type])) {
            return $branch_status[$service_type]['status'] === 'closed';
        }

        return false;
    }

    /**
     * Filtrar disponibilidad de variaciones
     * FIX CRÍTICO: NO HACER NADA AQUÍ SI ESTAMOS EN AJAX
     * porque rompe get_available_variations() y causa error en foodbook.js
     *
     * La validación REAL ocurre en validate_add_to_cart() y check_product_purchasable()
     *
     * GUARD: Solo en frontend, NUNCA en AJAX de FoodBook
     */
    public function filter_variation_availability($variation_data, $product, $variation) {
        if (is_admin() && !wp_doing_ajax()) return $variation_data;

        // FIX CRÍTICO: Si estamos en AJAX, no modificar NADA
        // Esto permite que FoodBook obtenga datos puros de WooCommerce
        if (defined('DOING_AJAX') && DOING_AJAX) {
            $action = isset($_REQUEST['action']) ? sanitize_text_field($_REQUEST['action']) : '';
            if (in_array($action, [
                'woo_get_variation_data',
                'woocommerce_get_variation',
                'woocommerce_get_available_variations'
            ], true)) {
                return $variation_data; // Retornar sin modificar
            }
        }

        $branch_id = $this->get_frontend_branch_id();
        if (!$branch_id) return $variation_data;

        // Solo en frontend: agregar flag informativo (sin bloquear)
        $parent_id = $variation->get_parent_id();
        if ($this->is_product_unavailable_for_branch($parent_id, $branch_id)) {
            $variation_data['fbsm_unavailable'] = true;
        }

        return $variation_data;
    }

    /**
     * Obtener branch ID del frontend
     * FIX: Si no hay cookie, retornar 0 (no filtrar) en lugar de hacer query pesada.
     * Esto previene: (a) parálisis de wp-admin, (b) queries innecesarias en AJAX,
     * (c) falsos positivos cuando el usuario aún no ha seleccionado sede.
     */
    private function get_frontend_branch_id() {
        // Cache estático para evitar múltiples lookups en el mismo request
        static $cached_branch_id = null;
        if ($cached_branch_id !== null) {
            return $cached_branch_id;
        }

        // 1. Cookie principal de FoodBook: foodbook_branch
        if (!empty($_COOKIE['foodbook_branch'])) {
            $cached_branch_id = intval($_COOKIE['foodbook_branch']);
            return $cached_branch_id;
        }

        // 2. Cookie de Muqui
        if (!empty($_COOKIE['muqui_branch_id'])) {
            $cached_branch_id = intval($_COOKIE['muqui_branch_id']);
            return $cached_branch_id;
        }

        // 3. Cookie legacy fb_branch_id
        if (!empty($_COOKIE['fb_branch_id'])) {
            $cached_branch_id = intval($_COOKIE['fb_branch_id']);
            return $cached_branch_id;
        }

        // 4. Cookie dinámica de FoodBook: branchId_{sitename}
        $sitename = str_replace('-', '_', sanitize_title(get_bloginfo('name')));
        $dynamic_cookie = 'branchId_' . $sitename;
        if (!empty($_COOKIE[$dynamic_cookie])) {
            $cached_branch_id = intval($_COOKIE[$dynamic_cookie]);
            return $cached_branch_id;
        }

        // 5. Sin cookie = no filtrar (retornar 0)
        // NO hacer get_posts() fallback — causa queries pesadas en admin y AJAX
        $cached_branch_id = 0;
        return 0;
    }

    /**
     * Verificar si usuario puede gestionar su branch
     */
    private function user_can_manage_branch() {
        return $this->get_current_user_branch_id() > 0;
    }

    /**
     * Agregar item al sidebar de FoodBook Manager
     */
    public function add_sidebar_menu_item() {
        ?>
        <div id="stock-manager" class="pos-menu-item">
            <a href="#" data-panel="stock-manager">
                <span class="menu-icon">📦</span>
                <?php esc_html_e('Gestión Stock', 'fb-branch-stock'); ?>
            </a>
        </div>
        <?php
    }

    /**
     * Renderizar contenido del panel
     */
    public function render_manager_content() {
        include FBSM_PLUGIN_DIR . 'templates/manager-panel.php';
    }

    /**
     * Inyectar panel en páginas de FoodBook Manager
     * Se ejecuta vía el hook 'foodbook_after_manager_content' desde el template
     */
    public function inject_manager_panel() {
        try {
            if (function_exists('wp_doing_ajax') && wp_doing_ajax()) {
                return;
            }

            if (defined('REST_REQUEST') && REST_REQUEST) {
                return;
            }

            if (!$this->is_manager_page()) {
                return;
            }

            // Verificar autenticación
            if (!is_user_logged_in()) {
                return;
            }

            // Verificar permisos
            if (!$this->user_can_manage_branch() && !current_user_can('manage_branch_stock')) {
                return;
            }

            // Verificar que las clases necesarias existan antes de incluir el template
            if (!class_exists('FBSM_Branch_Status')) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('[FBSM] Class FBSM_Branch_Status not found');
                }
                return;
            }

            // Verificar que el archivo del template exista
            $template_path = FBSM_PLUGIN_DIR . 'templates/floating-panel.php';
            if (!file_exists($template_path)) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('[FBSM] Template file not found: ' . $template_path);
                }
                return;
            }

            ob_start();
            include $template_path;
            $html = ob_get_clean();

            if (!empty($html)) {
                echo $html;
            }
        } catch (Exception $e) {
            // Log error pero no detener la página completa
            if (defined('WP_DEBUG') && WP_DEBUG) {
                error_log('[FBSM] Error in inject_manager_panel: ' . $e->getMessage());
                error_log('[FBSM] Stack trace: ' . $e->getTraceAsString());
            }
            // Mostrar error discreto en HTML (solo si DEBUG está activo)
            if (defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY) {
                echo '<!-- FBSM Error: ' . esc_html($e->getMessage()) . ' -->';
            }
        }
    }

    /**
     * Shortcode para panel independiente
     */
    public function render_manager_panel($atts) {
        if (!is_user_logged_in()) {
            return '<p>' . __('Debes iniciar sesión para acceder.', 'fb-branch-stock') . '</p>';
        }

        if (!$this->user_can_manage_branch() && !current_user_can('manage_branch_stock')) {
            return '<p>' . __('No tienes permisos para acceder a esta sección.', 'fb-branch-stock') . '</p>';
        }

        ob_start();
        include FBSM_PLUGIN_DIR . 'templates/manager-panel-full.php';
        return ob_get_clean();
    }
}

if (defined('WP_DEBUG') && WP_DEBUG) {
    add_action('plugins_loaded', function() {
        register_shutdown_function(function() {
            $e = error_get_last();
            if (!$e) {
                return;
            }

            $fatal_types = [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR];
            if (!in_array($e['type'], $fatal_types, true)) {
                return;
            }

            error_log('[FBSM] Fatal error: ' . ($e['message'] ?? '')); 
            error_log('[FBSM] Fatal file: ' . ($e['file'] ?? '') . ':' . ($e['line'] ?? '')); 
        });
    }, 0);
}

// Inicializar plugin
function fbsm_init() {
    return FoodBook_Branch_Stock_Manager::get_instance();
}
add_action('plugins_loaded', 'fbsm_init');

// Activación
register_activation_hook(__FILE__, function() {
    // Crear tabla de logs si es necesario
    global $wpdb;

    $table_name = $wpdb->prefix . 'fbsm_activity_log';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        branch_id bigint(20) NOT NULL,
        product_id bigint(20) DEFAULT NULL,
        action varchar(50) NOT NULL,
        status varchar(20) NOT NULL,
        user_id bigint(20) NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY branch_id (branch_id),
        KEY product_id (product_id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);

    // Flush rewrite rules
    flush_rewrite_rules();
});

// Desactivación
register_deactivation_hook(__FILE__, function() {
    wp_clear_scheduled_hook('fbsm_reactivate_products');
    flush_rewrite_rules();
});
