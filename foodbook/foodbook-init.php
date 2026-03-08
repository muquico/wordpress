<?php
/**
 *
 * @package     Foodbook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 */
// Include files
require_once( FOODBOOK_DIR_INC.'class-google-api.php' );
require_once( FOODBOOK_DIR_INC.'Mail_Sender.php' );
require_once( FOODBOOK_DIR_INC.'Delivery_Boy_Order_Assign_Mail.php' );
require_once( FOODBOOK_DIR_INC.'class-mail-notifier.php' );
require_once( FOODBOOK_DIR_INC.'class-text.php' );
require_once( FOODBOOK_DIR_INC.'custom-hooks.php' );
require_once( FOODBOOK_DIR_INC.'class-date-time-map.php' );
require_once( FOODBOOK_DIR_INC.'helper-functions.php' );
require_once( FOODBOOK_DIR_INC.'class-location-visitor.php' );
require_once( FOODBOOK_DIR_INC.'class-location-distance.php' );
require_once( FOODBOOK_DIR_INC.'class-ability-checker-form.php' );
require_once(FOODBOOK_DIR_INC . 'class-order-reminders-db.php');
require_once( FOODBOOK_DIR_INC.'class-components-ajax.php' );
require_once( FOODBOOK_DIR_INC.'class-components.php' );
require_once( FOODBOOK_DIR_INC.'class-product-layout.php');
require_once( FOODBOOK_DIR_INC.'class-products.php' );
require_once( FOODBOOK_DIR_INC.'class-hooks.php' );
require_once( FOODBOOK_DIR_INC.'class-woo-hooks.php' );
require_once( FOODBOOK_DIR_INC.'woo-product-tab/woo-product-tab.php' );
require_once( FOODBOOK_DIR_PATH.'frontend-admin/template-admin-components.php' );
require_once( FOODBOOK_DIR_INC.'class-order-metabox.php' );
require_once( FOODBOOK_DIR_INC.'enqueue.php' );
require_once( FOODBOOK_DIR_INC.'class-order-details-json.php' );
require_once( FOODBOOK_DIR_ADMIN.'admin.php' );

 /**
 * ============================================
 * BRANCH SYNC FIX - Sincronización de Sede - Personalizacion Elian
 * ============================================
 * Versión: 1.0.1 - Standalone
 */

// Registrar y encolar script de sincronización
add_action('wp_enqueue_scripts', function() {
    
    // Solo cargar en páginas relevantes
    if (!is_shop() && !is_product_category() && !is_product() && !is_page('pedir') && !is_page('order')) {
        return;
    }
    
    // Registrar script inline directamente en wp_footer
    add_action('wp_footer', function() {
        ?>
        <script type="text/javascript">
        (function() {
            'use strict';
            console.log('🔄 Branch Sync iniciado (v1.0.1)');
            
            function syncBranch() {
                try {
                    var stored = localStorage.getItem('muqui_location');
                    if (!stored) {
                        console.log('⚠️ No hay sede guardada en localStorage');
                        return;
                    }
                    
                    var data = JSON.parse(stored);
                    var branchName = data.name;
                    console.log('📍 Sede activa detectada:', branchName);
                    
                    // Selectores de FoodBook
                    var selectors = [
                        'select.get_product_by_branch.fb-select-branch.orderby-filter',
                        'select.fb-select-branch.orderby-filter',
                        'select.get_product_by_branch',
                        'select[name="branch_product"]',
                        '#order-branch',
                        'select.branch-selector'
                    ];
                    
                    var found = false;
                    
                    for (var i = 0; i < selectors.length && !found; i++) {
                        var selector = document.querySelector(selectors[i]);
                        
                        if (selector) {
                            console.log('🎯 Selector encontrado:', selectors[i]);
                            var options = selector.querySelectorAll('option');
                            
                            for (var j = 0; j < options.length; j++) {
                                var optText = options[j].textContent.toLowerCase().trim();
                                var optValue = options[j].value.toLowerCase();
                                var branchLower = branchName.toLowerCase();
                                
                                // Buscar coincidencia
                                if (optText.indexOf(branchLower) !== -1 || 
                                    optValue.indexOf(branchLower) !== -1 ||
                                    branchLower.indexOf(optText) !== -1) {
                                    
                                    console.log('✅ Opción encontrada:', options[j].textContent);
                                    
                                    // Aplicar valor
                                    selector.value = options[j].value;
                                    
                                    // Disparar eventos
                                    var changeEvent = new Event('change', {bubbles: true});
                                    selector.dispatchEvent(changeEvent);
                                    
                                    var inputEvent = new Event('input', {bubbles: true});
                                    selector.dispatchEvent(inputEvent);
                                    
                                    // jQuery fallback
                                    if (typeof jQuery !== 'undefined') {
                                        jQuery(selector).val(options[j].value).trigger('change').trigger('input');
                                    }
                                    
                                    found = true;
                                    console.log('🔄 Filtro de sede aplicado correctamente');
                                    break;
                                }
                            }
                        }
                    }
                    
                    // Si no encontró el selector, reintentar
                    if (!found) {
                        var retryCount = parseInt(sessionStorage.getItem('branch_sync_retry') || '0');
                        if (retryCount < 5) {
                            sessionStorage.setItem('branch_sync_retry', (retryCount + 1).toString());
                            console.log('⏳ Selector no encontrado aún, reintentando... (' + (retryCount + 1) + '/5)');
                            setTimeout(syncBranch, 800);
                        } else {
                            console.warn('⚠️ No se pudo encontrar selector después de 5 intentos');
                            sessionStorage.removeItem('branch_sync_retry');
                        }
                    } else {
                        // Éxito, resetear contador
                        sessionStorage.removeItem('branch_sync_retry');
                    }
                    
                } catch(e) {
                    console.error('❌ Error en Branch Sync:', e);
                }
            }
            
            // Ejecutar múltiples veces para asegurar sincronización
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', function() {
                    console.log('📄 DOMContentLoaded - Ejecutando sync');
                    syncBranch();
                });
            } else {
                console.log('📄 DOM ya cargado - Ejecutando sync inmediato');
                syncBranch();
            }
            
            // También después de load completo
            window.addEventListener('load', function() {
                console.log('🌐 Window Load - Ejecutando sync');
                setTimeout(syncBranch, 500);
            });
            
            // Escuchar cambios en el filtro de FoodBook
            document.addEventListener('change', function(e) {
                if (e.target && e.target.matches('select.fb-select-branch, select.get_product_by_branch')) {
                    console.log('🔄 Cambio detectado en selector de sede');
                }
            });
            
            console.log('✅ Branch Sync Fix completamente cargado');
            
        })();
        </script>
        <?php
    }, 9999);
    
}, 10);

// AJAX: Validar disponibilidad de producto en sede
add_action('wp_ajax_validate_product_branch', 'foodbook_ajax_validate_product_branch');
add_action('wp_ajax_nopriv_validate_product_branch', 'foodbook_ajax_validate_product_branch');

function foodbook_ajax_validate_product_branch() {
    
    // Verificar nonce básico
    $nonce = isset($_POST['security']) ? $_POST['security'] : '';
    if (empty($nonce)) {
        wp_send_json_success(['available' => true]);
        return;
    }
    
    $product_id = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
    $branch_name = isset($_POST['branch_name']) ? sanitize_text_field($_POST['branch_name']) : '';
    
    // Si faltan datos, permitir por defecto
    if (!$product_id || !$branch_name) {
        wp_send_json_success(['available' => true]);
        return;
    }
    
    // Buscar ID de la sede
    global $wpdb;
    $branch_id = $wpdb->get_var($wpdb->prepare(
        "SELECT ID FROM {$wpdb->posts} 
         WHERE post_type = 'branches' 
         AND post_status = 'publish' 
         AND post_title LIKE %s 
         LIMIT 1",
        '%' . $wpdb->esc_like($branch_name) . '%'
    ));
    
    // Si no se encuentra la sede, permitir
    if (!$branch_id) {
        wp_send_json_success(['available' => true]);
        return;
    }
    
    // Obtener sedes asignadas al producto
    $assigned_branches = get_post_meta($product_id, '_assigned_branches', true);
    
    // Si no hay restricción, está disponible en todas
    if (empty($assigned_branches)) {
        wp_send_json_success(['available' => true]);
        return;
    }
    
    // Verificar si la sede está en la lista
    $is_available = false;
    if (is_array($assigned_branches)) {
        $is_available = in_array($branch_id, $assigned_branches);
    } elseif (is_string($assigned_branches)) {
        $assigned_branches = maybe_unserialize($assigned_branches);
        if (is_array($assigned_branches)) {
            $is_available = in_array($branch_id, $assigned_branches);
        }
    }
    
    wp_send_json_success([
        'available' => $is_available,
        'product_id' => $product_id,
        'branch_id' => $branch_id,
        'branch_name' => $branch_name
    ]);
}