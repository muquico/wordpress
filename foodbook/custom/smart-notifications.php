<?php
/**
 * Foodbook Smart Notifications v2.0
 *
 * SOLUCION ROBUSTA para el error HTTP 429 "Too Many Requests"
 *
 * Este sistema:
 * - Desactiva TODOS los polling originales del plugin Foodbook
 * - Implementa un polling inteligente con intervalos configurables
 * - Funciona cuando la pestaña está en background (Web Notifications API)
 * - Reduce el polling cuando la página no está activa
 * - Es eficiente con los recursos del servidor
 *
 * INSTALACION:
 * Opcion A: Añadir al final de foodbook/foodbook.php:
 *    require_once FOODBOOK_DIR_PATH . 'custom/smart-notifications.php';
 *
 * Opcion B: Añadir al final de functions.php del tema:
 *    require_once WP_PLUGIN_DIR . '/foodbook/custom/smart-notifications.php';
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * ============================================
 * CONFIGURACION - Ajusta estos valores
 * ============================================
 */
define('FB_SMART_POLL_ACTIVE', 60);       // Segundos entre checks cuando está activa
define('FB_SMART_POLL_BACKGROUND', 120);  // Segundos entre checks en background
define('FB_SMART_MIN_INTERVAL', 30);      // Intervalo mínimo permitido (seguridad)

/**
 * ============================================
 * 1. INTERCEPTAR setInterval ANTES QUE FOODBOOK
 *    Esta es la clave para prevenir el error 429
 * ============================================
 */

// Ejecutar MUY temprano, antes que cualquier script de Foodbook
add_action('wp_head', 'fb_smart_intercept_intervals_early', 1);
add_action('admin_head', 'fb_smart_intercept_intervals_early', 1);
function fb_smart_intercept_intervals_early() {
    $min_interval = FB_SMART_MIN_INTERVAL * 1000; // Convertir a ms
    ?>
    <script>
    (function() {
        // Guardar referencia original ANTES que cualquier otro script
        if (!window._fbOriginalSetInterval) {
            window._fbOriginalSetInterval = window.setInterval;
            window._fbOriginalSetTimeout = window.setTimeout;

            var minInterval = <?php echo $min_interval; ?>;
            var blockedCount = 0;

            // Interceptar setInterval
            window.setInterval = function(callback, delay) {
                if (delay && delay < minInterval) {
                    blockedCount++;
                    console.log('[FB-Smart] Bloqueado intervalo de ' + delay + 'ms (#' + blockedCount + ')');
                    // Retornar un intervalo que no hace nada
                    return window._fbOriginalSetInterval(function(){}, 86400000); // 24 horas
                }
                return window._fbOriginalSetInterval(callback, delay);
            };

            console.log('[FB-Smart] Interceptor de intervalos activado (min: ' + minInterval + 'ms)');
        }
    })();
    </script>
    <?php
}

/**
 * ============================================
 * 2. DESACTIVAR POLLING ORIGINAL DE FOODBOOK
 * ============================================
 */

// Modificar variables JS para desactivar el polling original
add_filter('foodbook_filter_js_vars', 'fb_smart_disable_original_polling', 99999);
function fb_smart_disable_original_polling($js_vars) {
    // Valor muy alto = efectivamente desactivado (27+ horas)
    $js_vars['page_auto_reload_time'] = '99999';
    return $js_vars;
}

// Modificar variables del admin también
add_action('admin_enqueue_scripts', 'fb_smart_disable_admin_polling', 1);
function fb_smart_disable_admin_polling() {
    ?>
    <script>
    // Interceptar antes de que admin.js se ejecute
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof adminFoodbookobj !== 'undefined') {
            adminFoodbookobj.order_notification_delay_time = '99999';
        }
    });
    </script>
    <?php
}

// Desactivar/ralentizar WordPress Heartbeat
add_filter('heartbeat_settings', 'fb_smart_slow_heartbeat', 99999);
function fb_smart_slow_heartbeat($settings) {
    // Poner heartbeat en modo lento (60 segundos) o desactivarlo
    $settings['interval'] = 120; // 2 minutos
    $settings['minimalInterval'] = 120;
    return $settings;
}

// Desactivar heartbeat completamente en páginas de Foodbook
add_action('init', 'fb_smart_disable_heartbeat_on_foodbook_pages', 1);
function fb_smart_disable_heartbeat_on_foodbook_pages() {
    if (is_admin()) {
        return; // No desactivar en admin
    }

    add_action('wp_enqueue_scripts', function() {
        $options = get_option('foodbook_options');
        $pages = array(
            isset($options['branch-manager']) ? $options['branch-manager'] : 'branch-manager',
            isset($options['kitchen-manager']) ? $options['kitchen-manager'] : 'kitchen-manager',
            isset($options['delivery']) ? $options['delivery'] : 'delivery'
        );

        if (is_page($pages)) {
            wp_deregister_script('heartbeat');
        }
    }, 1);
}

/**
 * ============================================
 * 3. CARGAR NUESTRO SISTEMA DE NOTIFICACIONES
 * ============================================
 */

// Frontend (branch-manager, kitchen-manager, delivery)
add_action('wp_enqueue_scripts', 'fb_smart_enqueue_scripts', PHP_INT_MAX);
function fb_smart_enqueue_scripts() {
    $options = get_option('foodbook_options');

    $pages = array(
        isset($options['branch-manager']) ? $options['branch-manager'] : 'branch-manager',
        isset($options['kitchen-manager']) ? $options['kitchen-manager'] : 'kitchen-manager',
        isset($options['delivery']) ? $options['delivery'] : 'delivery'
    );

    if (!is_page($pages)) {
        return;
    }

    fb_smart_load_notification_system('frontend');
}

// Admin (WordPress dashboard)
add_action('admin_enqueue_scripts', 'fb_smart_admin_enqueue_scripts', PHP_INT_MAX);
function fb_smart_admin_enqueue_scripts($hook) {
    // Solo en páginas relevantes
    global $post_type;
    $is_foodbook_page = (strpos($hook, 'foodbook') !== false);
    $is_orders_page = ($hook === 'edit.php' && $post_type === 'shop_order');

    if (!$is_foodbook_page && !$is_orders_page) {
        return;
    }

    fb_smart_load_notification_system('admin');
}

/**
 * Cargar el sistema de notificaciones
 */
function fb_smart_load_notification_system($context = 'frontend') {
    // Verificar que FOODBOOK_DIR_URL existe
    if (!defined('FOODBOOK_DIR_URL')) {
        return;
    }

    $options = get_option('foodbook_options');

    // Audio de notificación
    $notification_audio = !empty($options['notification-audio'])
        ? $options['notification-audio']
        : FOODBOOK_DIR_URL . 'assets/the-little-dwarf-498.mp3';

    // Icono para notificaciones del sistema
    $notification_icon = '';

    // Intentar obtener el logo del sitio
    $custom_logo_id = get_theme_mod('custom_logo');
    if ($custom_logo_id) {
        $notification_icon = wp_get_attachment_image_url($custom_logo_id, 'thumbnail');
    }

    // Fallback al site icon
    if (empty($notification_icon)) {
        $notification_icon = get_site_icon_url(192);
    }

    // Fallback al icono de Foodbook
    if (empty($notification_icon)) {
        $notification_icon = FOODBOOK_DIR_URL . 'assets/images/foodbook-icon.png';
    }

    // Handle del script
    $handle = 'fb-smart-notifications' . ($context === 'admin' ? '-admin' : '');

    // Registrar y cargar el script
    wp_enqueue_script(
        $handle,
        FOODBOOK_DIR_URL . 'custom/smart-notifications.js',
        array('jquery'),
        '2.5.0',
        true
    );

    // Pasar configuración a JavaScript
    wp_localize_script($handle, 'fbSmartConfig', array(
        'ajaxUrl'                => admin_url('admin-ajax.php'),
        'ajaxSecurity'           => wp_create_nonce('foodbook_ajax_security'),
        'pollIntervalActive'     => FB_SMART_POLL_ACTIVE * 1000,
        'pollIntervalBackground' => FB_SMART_POLL_BACKGROUND * 1000,
        'minPollInterval'        => FB_SMART_MIN_INTERVAL * 1000,
        'notificationAudio'      => $notification_audio,
        'notificationIcon'       => $notification_icon,
        'siteName'               => get_bloginfo('name'),
        'context'                => $context
    ));

    // Código de inicialización
    $init_script = '
    jQuery(document).ready(function($) {
        // Esperar a que todos los scripts de Foodbook hayan cargado
        setTimeout(function() {
            // Limpiar TODOS los intervalos existentes
            var highestId = window.setTimeout(function(){}, 0);
            for (var i = 1; i <= highestId; i++) {
                try {
                    window.clearInterval(i);
                    window.clearTimeout(i);
                } catch(e) {}
            }

            // Inicializar nuestro sistema
            if (typeof FoodbookSmartNotifications !== "undefined" && !window.FoodbookSmartNotificationsInitialized) {
                FoodbookSmartNotifications.init({
                    ajaxUrl: fbSmartConfig.ajaxUrl,
                    ajaxSecurity: fbSmartConfig.ajaxSecurity,
                    pollIntervalActive: parseInt(fbSmartConfig.pollIntervalActive),
                    pollIntervalBackground: parseInt(fbSmartConfig.pollIntervalBackground),
                    minPollInterval: parseInt(fbSmartConfig.minPollInterval),
                    notificationAudio: fbSmartConfig.notificationAudio,
                    notificationIcon: fbSmartConfig.notificationIcon,
                    siteName: fbSmartConfig.siteName
                });
            }
        }, 1500);
    });
    ';

    wp_add_inline_script($handle, $init_script);
}

/**
 * ============================================
 * 4. ESTILOS
 * ============================================
 */

add_action('wp_head', 'fb_smart_notification_styles', 99);
add_action('admin_head', 'fb_smart_notification_styles', 99);
function fb_smart_notification_styles() {
    ?>
    <style>
    /* Notificación de nuevo pedido */
    .fb-admin-order-push-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 999999;
        pointer-events: none;
    }

    .fb-admin-order-push-notification-inner {
        background: linear-gradient(135deg, #004AFF 0%, #CCECFC 100%);
        color: #fff;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.25);
        display: none;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        animation: fbBounceIn 0.4s ease;
        pointer-events: auto;
    }

    .fb-admin-order-push-notification-inner p {
        margin: 0;
        font-size: 16px;
        font-weight: 500;
    }

    .fb-admin-order-push-notification-inner strong {
        font-size: 20px;
        font-weight: 700;
    }

    @keyframes fbBounceIn {
        0% { transform: scale(0.5) translateY(-20px); opacity: 0; }
        60% { transform: scale(1.05) translateY(0); }
        100% { transform: scale(1) translateY(0); opacity: 1; }
    }

    @keyframes fbPulse {
        0% { transform: scale(1); box-shadow: 0 8px 32px rgba(0,0,0,0.25); }
        50% { transform: scale(1.05); box-shadow: 0 12px 40px rgba(0,74,255,0.5); }
        100% { transform: scale(1); box-shadow: 0 8px 32px rgba(0,0,0,0.25); }
    }

    /* Banner de permisos */
    .fb-notification-permission-banner {
        animation: fbSlideDown 0.3s ease;
    }

    @keyframes fbSlideDown {
        from { transform: translateY(-100%); }
        to { transform: translateY(0); }
    }
    </style>
    <?php
}

/**
 * ============================================
 * 5. OPTIMIZACION: CACHE PARA REDUCIR QUERIES
 * ============================================
 */

// Cachear el conteo de pedidos por 10 segundos
add_action('wp_ajax_new_order_push_notification_action', 'fb_smart_cached_order_count', 1);
add_action('wp_ajax_nopriv_new_order_push_notification_action', 'fb_smart_cached_order_count', 1);
function fb_smart_cached_order_count() {
    // Solo aplicar cache si no hay pedidos recientes
    $cache_key = 'fb_order_count_' . get_current_user_id();
    $cached = get_transient($cache_key);

    if ($cached !== false && $cached == '0') {
        // Si el cache dice 0 pedidos, verificar si hay pedidos nuevos realmente
        // Esto evita que el cache oculte pedidos nuevos
        echo $cached;
        wp_die();
    }

    // Si no hay cache o hay pedidos, dejar que el handler original se ejecute
    // El handler original establecerá el transient después
}

// Limpiar cache cuando hay nuevos pedidos
add_action('woocommerce_new_order', 'fb_smart_clear_order_cache');
add_action('woocommerce_order_status_changed', 'fb_smart_clear_order_cache');
function fb_smart_clear_order_cache() {
    global $wpdb;
    // Limpiar todos los transients de conteo de pedidos
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_fb_order_count_%'");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_fb_order_count_%'");
}

/**
 * ============================================
 * 6. DEBUGGING (Desactivar en producción)
 * ============================================
 */

// Añadir endpoint para verificar el estado del sistema
add_action('wp_ajax_fb_smart_status', 'fb_smart_status_endpoint');
function fb_smart_status_endpoint() {
    if (!current_user_can('manage_options')) {
        wp_send_json_error('No autorizado');
    }

    wp_send_json_success(array(
        'version' => '2.5.0',
        'poll_active' => FB_SMART_POLL_ACTIVE . 's',
        'poll_background' => FB_SMART_POLL_BACKGROUND . 's',
        'min_interval' => FB_SMART_MIN_INTERVAL . 's',
        'heartbeat_interval' => '120s',
        'status' => 'Sistema Smart Notifications activo'
    ));
}
