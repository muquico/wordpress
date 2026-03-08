<?php
/**
 * Integración con el sistema de Modal de Ubicaciones (Muqui)
 *
 * Esta clase sincroniza el estado de las sucursales entre:
 * - Branch Stock Manager (panel de administración)
 * - Modal de ubicaciones (frontend del cliente)
 */

if (!defined('ABSPATH')) {
    exit;
}

class FBSM_Muqui_Integration {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Filtrar los datos de ubicaciones del modal
        add_filter('muqui_locations_data', [$this, 'filter_locations_data'], 10, 1);

        // Inyectar estado de sucursales en JavaScript
        add_action('wp_head', [$this, 'inject_branch_status_data'], 6);

        // Hook cuando se cambia el estado de una sucursal
        add_action('fbsm_branch_status_changed', [$this, 'on_branch_status_changed'], 10, 3);

        // AJAX para sincronización en tiempo real
        add_action('wp_ajax_fbsm_sync_muqui', [$this, 'ajax_sync_muqui']);
        add_action('wp_ajax_nopriv_fbsm_sync_muqui', [$this, 'ajax_sync_muqui']);
    }

    /**
     * Filtrar datos de ubicaciones para reflejar el estado actual
     */
    public function filter_locations_data($locations) {
        if (!is_array($locations)) {
            return $locations;
        }

        // Obtener mapping de nombres a branch IDs
        $branch_mapping = $this->get_branch_mapping();

        foreach ($locations as &$location) {
            $selector_name = $location['selector_name'] ?? '';
            $branch_id = $this->find_branch_id($selector_name, $branch_mapping);

            if ($branch_id) {
                $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);

                // Si los domicilios están cerrados desde el panel, marcar como no disponible
                if (isset($branch_status['delivery']) && $branch_status['delivery']['status'] === 'closed') {
                    $location['domicilios_disponible'] = false;
                    $location['_fbsm_closed'] = true;
                    $location['_fbsm_closed_reason'] = 'panel_admin';
                }

                // Agregar datos adicionales del branch
                $location['_branch_id'] = $branch_id;
                $location['_branch_status'] = $branch_status;
            }
        }

        return $locations;
    }

    /**
     * Inyectar datos de estado de sucursales en JavaScript
     */
    public function inject_branch_status_data() {
        if (!$this->is_relevant_page()) {
            return;
        }

        $branches = get_posts([
            'post_type' => 'branches',
            'post_status' => 'publish',
            'posts_per_page' => -1
        ]);

        $branch_status_data = [];

        foreach ($branches as $branch) {
            $status = FBSM_Branch_Status::get_branch_status($branch->ID);

            $branch_status_data[$branch->ID] = [
                'id' => $branch->ID,
                'name' => $branch->post_title,
                'delivery' => $status['delivery']['status'] ?? 'open',
                'pickup' => $status['pickup']['status'] ?? 'open',
                'dine_in' => $status['dine_in']['status'] ?? 'open'
            ];

            // También indexar por nombre para facilitar la búsqueda
            $branch_status_data[$branch->post_title] = $branch_status_data[$branch->ID];
        }

        ?>
        <script type="text/javascript">
        window.fbsmBranchStatus = <?php echo json_encode($branch_status_data); ?>;

        // Función para verificar si una sucursal tiene domicilios disponibles
        window.fbsmCheckDeliveryAvailable = function(branchNameOrId) {
            if (!window.fbsmBranchStatus) return true;

            var status = window.fbsmBranchStatus[branchNameOrId];
            if (!status) {
                // Buscar por nombre parcial
                for (var key in window.fbsmBranchStatus) {
                    if (typeof key === 'string' && key.toLowerCase().includes(branchNameOrId.toLowerCase())) {
                        status = window.fbsmBranchStatus[key];
                        break;
                    }
                }
            }

            return status ? status.delivery === 'open' : true;
        };

        // Modificar muqui_check_delivery_available si existe
        if (typeof window.muquiLocationsData !== 'undefined') {
            console.log('FBSM: Sincronizando estados con Modal Muqui');

            window.muquiLocationsData.forEach(function(location, index) {
                var isDeliveryOpen = window.fbsmCheckDeliveryAvailable(location.selector_name);

                if (!isDeliveryOpen) {
                    window.muquiLocationsData[index].domicilios_disponible = false;
                    window.muquiLocationsData[index]._fbsm_closed = true;
                    console.log('FBSM: Domicilios cerrados para', location.selector_name);
                }
            });
        }
        </script>
        <?php
    }

    /**
     * Callback cuando cambia el estado de una sucursal
     */
    public function on_branch_status_changed($branch_id, $service_type, $status) {
        // Log del cambio
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log(sprintf(
                '[FBSM-Muqui] Branch #%d - %s: %s',
                $branch_id,
                $service_type,
                $status
            ));
        }

        // Invalidar cache si existe
        if (function_exists('wp_cache_delete')) {
            wp_cache_delete('muqui_locations_data', 'fbsm');
        }

        // Notificar a otros sistemas
        do_action('fbsm_muqui_sync_required', $branch_id, $service_type, $status);
    }

    /**
     * AJAX: Sincronización en tiempo real
     */
    public function ajax_sync_muqui() {
        $branches = get_posts([
            'post_type' => 'branches',
            'post_status' => 'publish',
            'posts_per_page' => -1
        ]);

        $data = [];

        foreach ($branches as $branch) {
            $status = FBSM_Branch_Status::get_branch_status($branch->ID);

            $data[] = [
                'id' => $branch->ID,
                'name' => $branch->post_title,
                'delivery_open' => ($status['delivery']['status'] ?? 'open') === 'open',
                'pickup_open' => ($status['pickup']['status'] ?? 'open') === 'open'
            ];
        }

        wp_send_json_success([
            'branches' => $data,
            'timestamp' => current_time('timestamp')
        ]);
    }

    /**
     * Obtener mapping de nombres de branches a IDs
     */
    private function get_branch_mapping() {
        $branches = get_posts([
            'post_type' => 'branches',
            'post_status' => 'publish',
            'posts_per_page' => -1
        ]);

        $mapping = [];

        foreach ($branches as $branch) {
            $title = $branch->post_title;
            $mapping[$title] = $branch->ID;

            // Variantes del nombre
            if (strpos($title, ' - ') !== false) {
                $parts = explode(' - ', $title);
                if (count($parts) === 2) {
                    $mapping['Cc ' . trim($parts[1])] = $branch->ID;
                    $mapping[trim($parts[1])] = $branch->ID;
                }
            }
        }

        return $mapping;
    }

    /**
     * Encontrar branch ID por nombre
     */
    private function find_branch_id($selector_name, $mapping) {
        // Búsqueda exacta
        if (isset($mapping[$selector_name])) {
            return $mapping[$selector_name];
        }

        // Búsqueda parcial
        foreach ($mapping as $name => $id) {
            if (stripos($selector_name, $name) !== false || stripos($name, $selector_name) !== false) {
                return $id;
            }
        }

        return null;
    }

    /**
     * Verificar si es una página relevante
     */
    private function is_relevant_page() {
        if (is_admin()) {
            return false;
        }

        $current_url = $_SERVER['REQUEST_URI'] ?? '';
        $relevant_pages = ['/pedir', '/product', '/cart', '/menu', '/carta', '/checkout'];

        foreach ($relevant_pages as $page) {
            if (strpos($current_url, $page) !== false) {
                return true;
            }
        }

        // Páginas de WooCommerce
        if (function_exists('is_shop') && is_shop()) {
            return true;
        }

        if (function_exists('is_product') && is_product()) {
            return true;
        }

        if (function_exists('is_cart') && is_cart()) {
            return true;
        }

        if (function_exists('is_checkout') && is_checkout()) {
            return true;
        }

        return false;
    }
}

// Inicializar
FBSM_Muqui_Integration::get_instance();
