<?php
/**
 * Clase para mostrar productos agotados en el frontend
 */

if (!defined('ABSPATH')) {
    exit;
}

class FBSM_Frontend_Display {

        public function __construct() {
            add_action('wp_head', [$this, 'inject_soldout_data']);
            add_action('wp_footer', [$this, 'render_soldout_overlay_script']);
            add_action('wp_footer', [$this, 'render_branch_closed_notice']);
            add_action('wp_footer', [$this, 'render_service_blocking_script']);

            // Filtros de WooCommerce (solo frontend)
            add_filter('woocommerce_loop_add_to_cart_link', [$this, 'modify_add_to_cart_button'], 20, 2);
            add_action('woocommerce_single_product_summary', [$this, 'show_soldout_notice'], 5);

            // Hook para interceptar checkout si servicios están cerrados
            add_action('woocommerce_checkout_process', [$this, 'validate_checkout_services']);
            // REMOVIDO: woocommerce_add_to_cart_validation ya está en branch-stock-manager.php
            // Duplicarlo causaba doble validación y posibles bloqueos
        }

        /**
         * Validar servicios antes de agregar al carrito
         */
        public function validate_cart_services($passed, $product_id, $quantity) {
            $branch_id = $this->get_current_branch_id();
            if (!$branch_id) return $passed;

            $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
            $delivery_closed = ($branch_status['delivery']['status'] ?? 'open') === 'closed';
            $pickup_closed = ($branch_status['pickup']['status'] ?? 'open') === 'closed';

            // Si ambos servicios están cerrados, bloquear
            if ($delivery_closed && $pickup_closed) {
                $branch_name = get_the_title($branch_id);
                wc_add_notice(
                    sprintf(__('Lo sentimos, %s no está recibiendo pedidos en este momento.', 'fb-branch-stock'), $branch_name),
                    'error'
                );
                return false;
            }

            return $passed;
        }

        /**
         * Validar servicios en checkout
         */
        public function validate_checkout_services() {
            $branch_id = $this->get_current_branch_id();
            if (!$branch_id) return;

            $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
            $delivery_closed = ($branch_status['delivery']['status'] ?? 'open') === 'closed';
            $pickup_closed = ($branch_status['pickup']['status'] ?? 'open') === 'closed';

            if ($delivery_closed && $pickup_closed) {
                $branch_name = get_the_title($branch_id);
                wc_add_notice(
                    sprintf(__('Lo sentimos, %s no está recibiendo pedidos en este momento.', 'fb-branch-stock'), $branch_name),
                    'error'
                );
            }
        }

        /**
         * Inyectar datos de productos agotados para JavaScript
         */
        public function inject_soldout_data() {
            $branch_id = $this->get_current_branch_id();

            if (!$branch_id) return;

            // Obtener productos no disponibles
            $unavailable_products = FBSM_Product_Manager::get_unavailable_products($branch_id);

            // Obtener estado de la sucursal
            $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
            $branch_name = get_the_title($branch_id);

            ?>
            <script type="text/javascript">
            window.fbsmFrontend = {
                ajaxUrl: <?php echo json_encode(admin_url('admin-ajax.php')); ?>,
                branchId: <?php echo intval($branch_id); ?>,
                branchName: <?php echo json_encode($branch_name); ?>,
                unavailableProducts: <?php echo json_encode(array_map('intval', $unavailable_products)); ?>,
                branchStatus: <?php echo json_encode($branch_status); ?>,
                strings: {
                    soldout: <?php echo json_encode(__('Agotado', 'fb-branch-stock')); ?>,
                    unavailable: <?php echo json_encode(__('No disponible', 'fb-branch-stock')); ?>,
                    branchClosed: <?php echo json_encode(__('Sucursal cerrada', 'fb-branch-stock')); ?>
                }
            };
            </script>
            <?php
        }

        /**
         * Script para mostrar overlay en productos agotados
         * DINÁMICO: se actualiza cuando el usuario cambia de sede sin recargar página
         */
        public function render_soldout_overlay_script() {
            ?>
            <script type="text/javascript">
            (function() {
                'use strict';

                if (!window.fbsmFrontend) return;

                var fbsm = window.fbsmFrontend;
                var unavailableIds = fbsm.unavailableProducts || [];
                var strings = fbsm.strings || {};
                var currentBranchId = fbsm.branchId;
                var ajaxUrl = fbsm.ajaxUrl;
                var fetchInProgress = false;

                // =============================================
                // OVERLAY: aplicar y limpiar
                // =============================================
                function clearAllOverlays() {
                    document.querySelectorAll('.fbsm-soldout-overlay').forEach(function(el) {
                        el.remove();
                    });
                    document.querySelectorAll('.fbsm-unavailable').forEach(function(el) {
                        el.classList.remove('fbsm-unavailable');
                        delete el.dataset.fbsmProcessed;
                    });
                    document.querySelectorAll('.fbsm-disabled').forEach(function(btn) {
                        btn.style.pointerEvents = '';
                        btn.style.opacity = '';
                        btn.style.cursor = '';
                        btn.classList.remove('fbsm-disabled');
                    });
                    document.querySelectorAll('.fb_product_title[data-pid]').forEach(function(title) {
                        title.style.pointerEvents = '';
                        title.style.cursor = '';
                    });
                    // Limpiar processed flags de todas las cards
                    document.querySelectorAll('[data-fbsm-processed]').forEach(function(el) {
                        delete el.dataset.fbsmProcessed;
                    });
                }

                function applyOverlays() {
                    if (!unavailableIds.length) return;

                    document.querySelectorAll('.fb_single_product_item').forEach(function(card) {
                        if (card.dataset.fbsmProcessed) return;
                        card.dataset.fbsmProcessed = '1';

                        var pidEl = card.querySelector('[data-pid]');
                        if (!pidEl) return;

                        var productId = parseInt(pidEl.getAttribute('data-pid'));
                        if (!productId || unavailableIds.indexOf(productId) === -1) return;

                        applyOverlayToCard(card);
                    });

                    document.querySelectorAll('.product').forEach(function(el) {
                        if (el.dataset.fbsmProcessed) return;
                        el.dataset.fbsmProcessed = '1';

                        var match = el.className.match(/post-(\d+)/);
                        if (!match) return;

                        var productId = parseInt(match[1]);
                        if (unavailableIds.indexOf(productId) === -1) return;

                        applyOverlayToCard(el);
                    });
                }

                function applyOverlayToCard(card) {
                    card.classList.add('fbsm-unavailable');

                    var imgContainer = card.querySelector('.fb_product_top');
                    if (!imgContainer) {
                        imgContainer = card.querySelector('.woocommerce-LoopProduct-link, .attachment-woocommerce_thumbnail');
                        if (imgContainer) imgContainer = imgContainer.parentElement;
                    }

                    if (imgContainer) {
                        imgContainer.style.position = 'relative';

                        var overlay = document.createElement('div');
                        overlay.className = 'fbsm-soldout-overlay';
                        overlay.innerHTML = '<div class="fbsm-soldout-badge">' +
                            '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>' +
                            '<span>' + (strings.soldout || 'Agotado') + '</span>' +
                            '</div>';
                        imgContainer.appendChild(overlay);
                    }

                    card.querySelectorAll('.fb_order_button, .fb_order_cart_button, .add_to_cart_button, button[type="submit"]').forEach(function(btn) {
                        btn.style.pointerEvents = 'none';
                        btn.style.opacity = '0.4';
                        btn.style.cursor = 'not-allowed';
                        btn.classList.add('fbsm-disabled');
                    });

                    card.querySelectorAll('.fb_product_title[data-pid]').forEach(function(title) {
                        title.style.pointerEvents = 'none';
                        title.style.cursor = 'not-allowed';
                    });
                }

                // =============================================
                // FETCH: obtener productos agotados por branch
                // =============================================
                function fetchUnavailableForBranch(branchId, callback) {
                    if (fetchInProgress) return;
                    fetchInProgress = true;

                    console.log('[FBSM] Fetching unavailable products for branch:', branchId);

                    var formData = new FormData();
                    formData.append('action', 'fbsm_get_unavailable_products');
                    formData.append('branch_id', branchId);

                    fetch(ajaxUrl, {
                        method: 'POST',
                        body: formData
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        fetchInProgress = false;
                        if (data.success) {
                            unavailableIds = data.data.unavailableProducts || [];
                            currentBranchId = branchId;
                            // Actualizar el objeto global
                            fbsm.branchId = branchId;
                            fbsm.unavailableProducts = unavailableIds;
                            console.log('[FBSM] Branch', branchId, '- unavailable:', unavailableIds);
                            if (callback) callback();
                        }
                    })
                    .catch(function(err) {
                        fetchInProgress = false;
                        console.error('[FBSM] Error fetching unavailable products:', err);
                    });
                }

                // =============================================
                // BRANCH CHANGE DETECTION
                // =============================================
                function onBranchChanged(newBranchId) {
                    newBranchId = parseInt(newBranchId);
                    if (!newBranchId || newBranchId === currentBranchId) return;

                    console.log('[FBSM] Branch changed:', currentBranchId, '->', newBranchId);

                    // Limpiar overlays viejos inmediatamente
                    clearAllOverlays();

                    // Fetch nuevos datos y aplicar
                    fetchUnavailableForBranch(newBranchId, function() {
                        // Esperar a que FoodBook termine de recargar productos
                        setTimeout(applyOverlays, 600);
                        setTimeout(applyOverlays, 1200);
                    });
                }

                // 1. Escuchar cambio en el select de FoodBook (selector de sede)
                if (typeof jQuery !== 'undefined') {
                    jQuery(document).on('change', '.get_product_by_branch, .fb-select-branch, select[name="branch_product"]', function() {
                        var newBranch = jQuery(this).val();
                        if (newBranch) {
                            onBranchChanged(newBranch);
                        }
                    });
                }

                // 2. Monitorear localStorage.fb_selected_branch (FoodBook lo actualiza al cambiar sede)
                var lastKnownBranch = localStorage.getItem('fb_selected_branch') || String(currentBranchId);

                var lsCheckInterval = setInterval(function() {
                    var current = localStorage.getItem('fb_selected_branch');
                    if (current && current !== lastKnownBranch) {
                        lastKnownBranch = current;
                        onBranchChanged(current);
                    }
                }, 1000);

                // 3. Interceptar localStorage.setItem para detección inmediata
                var originalSetItem = localStorage.setItem.bind(localStorage);
                localStorage.setItem = function(key, value) {
                    originalSetItem(key, value);
                    if (key === 'fb_selected_branch' && value !== String(currentBranchId)) {
                        onBranchChanged(value);
                    }
                };

                // =============================================
                // INITIAL LOAD + AJAX/MutationObserver
                // =============================================
                function initFBSMSoldOut() {
                    // Verificar si localStorage tiene un branch diferente al inyectado por PHP
                    var storedBranch = localStorage.getItem('fb_selected_branch');
                    if (storedBranch && parseInt(storedBranch) !== currentBranchId) {
                        // El usuario ya tiene otra sede seleccionada, fetch correcto
                        onBranchChanged(storedBranch);
                        return;
                    }
                    applyOverlays();
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initFBSMSoldOut);
                } else {
                    initFBSMSoldOut();
                }

                // Re-aplicar overlays después de AJAX (FoodBook recarga productos)
                if (typeof jQuery !== 'undefined') {
                    jQuery(document).ajaxComplete(function() {
                        setTimeout(applyOverlays, 500);
                    });
                }

                // MutationObserver en .foodbook-products para contenido dinámico
                var targetNode = document.querySelector('.foodbook-products') || document.body;
                var observer = new MutationObserver(function(mutations) {
                    var hasNew = false;
                    for (var i = 0; i < mutations.length; i++) {
                        if (mutations[i].addedNodes.length > 0) { hasNew = true; break; }
                    }
                    if (hasNew) {
                        setTimeout(applyOverlays, 400);
                    }
                });

                observer.observe(targetNode, { childList: true, subtree: true });

            })();
            </script>

            <style type="text/css">
            .fbsm-soldout-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 74, 255, 0.25);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
                border-radius: 8px;
                backdrop-filter: blur(4px);
                -webkit-backdrop-filter: blur(4px);
            }

            .fbsm-soldout-badge {
                background: rgba(255, 255, 255, 0.95);
                color: #004AFF;
                padding: 10px 20px;
                border-radius: 50px;
                font-weight: 700;
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 1px;
                display: flex;
                align-items: center;
                gap: 6px;
                box-shadow: 0 4px 20px rgba(0, 74, 255, 0.25);
                border: 1.5px solid rgba(0, 74, 255, 0.3);
            }

            .fbsm-unavailable {
                opacity: 1;
            }

            .fbsm-unavailable img {
                filter: grayscale(20%) brightness(0.95);
            }

            .fbsm-disabled {
                cursor: not-allowed !important;
            }

            /* Badge alternativo más pequeño */
            .fbsm-mini-badge {
                position: absolute;
                top: 10px;
                right: 10px;
                background: #dc3545;
                color: white;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 10px;
                font-weight: 600;
                z-index: 11;
            }

            @media (max-width: 768px) {
                .fbsm-soldout-badge {
                    padding: 8px 16px;
                    font-size: 12px;
                }
            }
            </style>
            <?php
        }

        /**
         * Mostrar aviso si la sucursal está cerrada
         */
        public function render_branch_closed_notice() {
            $branch_id = $this->get_current_branch_id();

            if (!$branch_id) return;

            $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
            $delivery_closed = ($branch_status['delivery']['status'] ?? 'open') !== 'open';
            $pickup_closed = ($branch_status['pickup']['status'] ?? 'open') !== 'open';

            if (!$delivery_closed && !$pickup_closed) return;

            $branch_name = get_the_title($branch_id);
            $messages = [];

            if ($delivery_closed) {
                $messages[] = FBSM_Branch_Status::get_closure_message($branch_id, 'delivery');
            }

            if ($pickup_closed) {
                $messages[] = FBSM_Branch_Status::get_closure_message($branch_id, 'pickup');
            }

            ?>
            <div class="fbsm-branch-notice" id="fbsm-branch-closed-notice">
                <div class="fbsm-notice-content">
                    <span class="fbsm-notice-icon">⚠️</span>
                    <div class="fbsm-notice-text">
                        <?php foreach ($messages as $message): ?>
                            <p><?php echo esc_html($message); ?></p>
                        <?php endforeach; ?>
                    </div>
                    <button class="fbsm-notice-close" onclick="this.parentElement.parentElement.style.display='none'">×</button>
                </div>
            </div>

            <style type="text/css">
            .fbsm-branch-notice {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                color: white;
                z-index: 9999;
                padding: 12px 20px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }

            .fbsm-notice-content {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .fbsm-notice-icon {
                font-size: 24px;
            }

            .fbsm-notice-text {
                flex: 1;
            }

            .fbsm-notice-text p {
                margin: 0;
                font-weight: 500;
            }

            .fbsm-notice-close {
                background: rgba(255,255,255,0.2);
                border: none;
                color: white;
                width: 30px;
                height: 30px;
                border-radius: 50%;
                cursor: pointer;
                font-size: 20px;
                line-height: 1;
            }

            .fbsm-notice-close:hover {
                background: rgba(255,255,255,0.3);
            }

            body.admin-bar .fbsm-branch-notice {
                top: 32px;
            }
            </style>
            <?php
        }

        /**
         * Modificar botón de agregar al carrito
         */
        public function modify_add_to_cart_button($html, $product) {
            $branch_id = $this->get_current_branch_id();

            if (!$branch_id) return $html;

            if (!FBSM_Product_Manager::is_product_available($product->get_id(), $branch_id)) {
                return '<span class="fbsm-soldout-button">' . __('No disponible', 'fb-branch-stock') . '</span>';
            }

            return $html;
        }

        /**
         * Mostrar aviso en página de producto individual
         */
        public function show_soldout_notice() {
            global $product;

            if (!$product) return;

            $branch_id = $this->get_current_branch_id();

            if (!$branch_id) return;

            if (!FBSM_Product_Manager::is_product_available($product->get_id(), $branch_id)) {
                $branch_name = get_the_title($branch_id);
                ?>
                <div class="fbsm-product-notice woocommerce-info">
                    <?php printf(
                        __('Este producto no está disponible actualmente en %s.', 'fb-branch-stock'),
                        '<strong>' . esc_html($branch_name) . '</strong>'
                    ); ?>
                </div>
                <?php
            }
        }

        /**
         * Script para bloquear servicios cerrados en el frontend de FoodBook
         */
        public function render_service_blocking_script() {
            $branch_id = $this->get_current_branch_id();
            if (!$branch_id) return;

            $branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
            $delivery_closed = ($branch_status['delivery']['status'] ?? 'open') === 'closed';
            $pickup_closed = ($branch_status['pickup']['status'] ?? 'open') === 'closed';

            // Si ningún servicio está cerrado, no hacer nada
            if (!$delivery_closed && !$pickup_closed) return;

            $branch_name = get_the_title($branch_id);
            ?>
            <script type="text/javascript">
            (function() {
                'use strict';

                var deliveryClosed = <?php echo $delivery_closed ? 'true' : 'false'; ?>;
                var pickupClosed = <?php echo $pickup_closed ? 'true' : 'false'; ?>;
                var branchName = <?php echo json_encode($branch_name); ?>;

                function blockClosedServices() {
                    // FoodBook: Botones de tipo de orden (delivery/pickup)
                    // Normalmente están en .fb_order_type_selector o similar

                    // Bloquear botón de delivery si está cerrado
                    if (deliveryClosed) {
                        document.querySelectorAll('[data-order-type="delivery"], .fb_delivery_btn, .delivery-option, #delivery-tab, [href*="delivery"]').forEach(function(el) {
                            el.style.opacity = '0.4';
                            el.style.pointerEvents = 'none';
                            el.style.cursor = 'not-allowed';
                            el.classList.add('fbsm-service-disabled');

                            // Agregar tooltip
                            el.setAttribute('title', 'Domicilios no disponible en ' + branchName);
                        });

                        // Deshabilitar radio buttons de delivery
                        document.querySelectorAll('input[value="delivery"], input[name="order_type"][value="delivery"]').forEach(function(radio) {
                            radio.disabled = true;
                            var label = radio.closest('label') || document.querySelector('label[for="' + radio.id + '"]');
                            if (label) {
                                label.style.opacity = '0.4';
                                label.style.cursor = 'not-allowed';
                            }
                        });
                    }

                    // Bloquear botón de pickup si está cerrado
                    if (pickupClosed) {
                        document.querySelectorAll('[data-order-type="pickup"], .fb_pickup_btn, .pickup-option, #pickup-tab, [href*="pickup"], [data-order-type="collection"]').forEach(function(el) {
                            el.style.opacity = '0.4';
                            el.style.pointerEvents = 'none';
                            el.style.cursor = 'not-allowed';
                            el.classList.add('fbsm-service-disabled');

                            el.setAttribute('title', 'Recoger en tienda no disponible en ' + branchName);
                        });

                        document.querySelectorAll('input[value="pickup"], input[value="collection"], input[name="order_type"][value="pickup"]').forEach(function(radio) {
                            radio.disabled = true;
                            var label = radio.closest('label') || document.querySelector('label[for="' + radio.id + '"]');
                            if (label) {
                                label.style.opacity = '0.4';
                                label.style.cursor = 'not-allowed';
                            }
                        });
                    }

                    // Si AMBOS están cerrados, bloquear todo el proceso de orden
                    if (deliveryClosed && pickupClosed) {
                        // Bloquear botones de agregar al carrito
                        document.querySelectorAll('.fb_order_cart_button, .fb_order_button, .add_to_cart_button, .single_add_to_cart_button').forEach(function(btn) {
                            btn.style.opacity = '0.4';
                            btn.style.pointerEvents = 'none';
                            btn.style.cursor = 'not-allowed';
                            btn.classList.add('fbsm-service-disabled');
                        });

                        // Mostrar mensaje en el carrito si existe
                        var cartContainer = document.querySelector('.fb_cart_wrapper, .woocommerce-cart, .cart_totals');
                        if (cartContainer && !cartContainer.querySelector('.fbsm-closed-message')) {
                            var msg = document.createElement('div');
                            msg.className = 'fbsm-closed-message';
                            msg.innerHTML = '<div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:12px 16px;border-radius:8px;margin:10px 0;text-align:center;font-weight:500;">' +
                                '<span style="margin-right:8px;">⚠️</span>' +
                                branchName + ' no está recibiendo pedidos en este momento.' +
                                '</div>';
                            cartContainer.insertBefore(msg, cartContainer.firstChild);
                        }
                    }
                }

                // Ejecutar al cargar
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', blockClosedServices);
                } else {
                    blockClosedServices();
                }

                // Re-ejecutar después de AJAX (FoodBook carga dinámicamente)
                if (typeof jQuery !== 'undefined') {
                    jQuery(document).ajaxComplete(function() {
                        setTimeout(blockClosedServices, 300);
                    });
                }

                // MutationObserver para contenido dinámico
                var observer = new MutationObserver(function(mutations) {
                    var shouldRerun = mutations.some(function(m) { return m.addedNodes.length > 0; });
                    if (shouldRerun) {
                        setTimeout(blockClosedServices, 200);
                    }
                });
                observer.observe(document.body, { childList: true, subtree: true });

            })();
            </script>

            <style type="text/css">
            .fbsm-service-disabled {
                position: relative;
            }
            .fbsm-service-disabled::after {
                content: '✕';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                font-size: 24px;
                color: #dc2626;
                font-weight: bold;
                pointer-events: none;
            }
            </style>
            <?php
        }

        /**
         * Obtener branch ID actual del frontend
         */
        private function get_current_branch_id() {
            // Cache estático para evitar múltiples lookups en el mismo request
            static $cached = null;
            if ($cached !== null) return $cached;

            // 1. Cookie principal de FoodBook: foodbook_branch
            if (!empty($_COOKIE['foodbook_branch'])) {
                $cached = intval($_COOKIE['foodbook_branch']);
                return $cached;
            }

            // 2. Cookie de Muqui
            if (!empty($_COOKIE['muqui_branch_id'])) {
                $cached = intval($_COOKIE['muqui_branch_id']);
                return $cached;
            }

            // 3. Cookie legacy fb_branch_id
            if (!empty($_COOKIE['fb_branch_id'])) {
                $cached = intval($_COOKIE['fb_branch_id']);
                return $cached;
            }

            // 4. Cookie dinámica de FoodBook: branchId_{sitename}
            $sitename = str_replace('-', '_', sanitize_title(get_bloginfo('name')));
            $dynamic_cookie = 'branchId_' . $sitename;
            if (!empty($_COOKIE[$dynamic_cookie])) {
                $cached = intval($_COOKIE[$dynamic_cookie]);
                return $cached;
            }

            // 5. Sin cookie = no filtrar (retornar 0)
            $cached = 0;
            return 0;
        }
    }

    // Inicializar
    new FBSM_Frontend_Display();
