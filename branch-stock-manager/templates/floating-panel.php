<?php
/**
 * Template: Panel flotante para inyectar en páginas de FoodBook Manager
 */

if (!defined('ABSPATH')) {
    exit;
}

// Verificación de seguridad: asegurar que las clases existan
if (!class_exists('FoodBook_Branch_Stock_Manager') || !class_exists('FBSM_Branch_Status')) {
    return;
}

$manager_instance = FoodBook_Branch_Stock_Manager::get_instance();
if (!$manager_instance) {
    return;
}

$branch_id = $manager_instance->get_current_user_branch_id();
$branch_name = $branch_id ? get_the_title($branch_id) : __('Sin asignar', 'fb-branch-stock');
$branch_status = FBSM_Branch_Status::get_branch_status($branch_id);
?>

<!-- Botón flotante para abrir el panel -->
<button type="button" class="fbsm-floating-trigger" id="fbsm-floating-trigger">
    <span class="fbsm-trigger-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></span>
    <span class="fbsm-trigger-badge" id="fbsm-unavailable-count">0</span>
</button>

<!-- Panel lateral deslizable -->
<div class="fbsm-sidebar-panel" id="fbsm-sidebar-panel">
    <div class="fbsm-sidebar-header">
        <div class="fbsm-sidebar-title">
            <h3>
                <span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg></span>
                <?php esc_html_e('Stock Manager', 'fb-branch-stock'); ?>
            </h3>
            <span class="fbsm-sidebar-branch"><?php echo esc_html($branch_name); ?></span>
        </div>
        <button type="button" class="fbsm-sidebar-close" id="fbsm-sidebar-close"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
    </div>

    <!-- Quick Panic Buttons -->
    <div class="fbsm-quick-panic">
        <div class="fbsm-quick-panic-title">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg> <?php esc_html_e('Control Rápido', 'fb-branch-stock'); ?>
        </div>
        <div class="fbsm-quick-panic-btns">
            <button
                type="button"
                class="fbsm-quick-btn <?php echo ($branch_status['delivery']['status'] ?? 'open') === 'closed' ? 'is-closed' : 'is-open'; ?>"
                data-service="delivery"
                data-branch="<?php echo esc_attr($branch_id); ?>"
            >
                <span class="fbsm-quick-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="19" cy="17" r="2"></circle><circle cx="5" cy="17" r="2"></circle><path d="M13 5h3l3 5h-6z"></path><path d="M3 17h2V9h8l4 8H7"></path></svg></span>
                <span class="fbsm-quick-label"><?php esc_html_e('Domicilios', 'fb-branch-stock'); ?></span>
                <span class="fbsm-quick-status"><?php echo ($branch_status['delivery']['status'] ?? 'open') === 'closed' ? 'CERRADO' : 'ABIERTO'; ?></span>
            </button>
            <button
                type="button"
                class="fbsm-quick-btn <?php echo ($branch_status['pickup']['status'] ?? 'open') === 'closed' ? 'is-closed' : 'is-open'; ?>"
                data-service="pickup"
                data-branch="<?php echo esc_attr($branch_id); ?>"
            >
                <span class="fbsm-quick-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg></span>
                <span class="fbsm-quick-label"><?php esc_html_e('Pickup', 'fb-branch-stock'); ?></span>
                <span class="fbsm-quick-status"><?php echo ($branch_status['pickup']['status'] ?? 'open') === 'closed' ? 'CERRADO' : 'ABIERTO'; ?></span>
            </button>
        </div>
    </div>

    <!-- Búsqueda rápida -->
    <div class="fbsm-sidebar-search">
        <input
            type="text"
            id="fbsm-sidebar-search"
            placeholder="<?php esc_attr_e('Buscar producto...', 'fb-branch-stock'); ?>"
        >
    </div>

    <!-- Lista compacta de productos -->
    <div class="fbsm-sidebar-products" id="fbsm-sidebar-products">
        <div class="fbsm-sidebar-loading">
            <span class="fbsm-spinner-small"></span>
            <?php esc_html_e('Cargando...', 'fb-branch-stock'); ?>
        </div>
    </div>

    <!-- Footer con stats -->
    <div class="fbsm-sidebar-footer">
        <div class="fbsm-sidebar-stats">
            <span class="fbsm-stat-mini fbsm-stat-available">
                <strong id="fbsm-sidebar-available">0</strong> <?php esc_html_e('disponibles', 'fb-branch-stock'); ?>
            </span>
            <span class="fbsm-stat-mini fbsm-stat-unavailable">
                <strong id="fbsm-sidebar-unavailable">0</strong> <?php esc_html_e('agotados', 'fb-branch-stock'); ?>
            </span>
        </div>
        <a href="<?php echo esc_url(home_url('/branch-manager/')); ?>" class="fbsm-btn-expand" id="fbsm-expand-panel">
            <?php esc_html_e('Ver panel completo', 'fb-branch-stock'); ?> →
        </a>
    </div>
</div>

<!-- Overlay -->
<div class="fbsm-sidebar-overlay" id="fbsm-sidebar-overlay"></div>

<style>
/* Botón flotante */
.fbsm-floating-trigger {
    position: fixed;
    bottom: 100px;
    right: 20px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #004AFF 0%, #0039CC 100%);
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(0, 74, 255, 0.4);
    z-index: 9998;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.fbsm-floating-trigger:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(0, 74, 255, 0.5);
}

.fbsm-trigger-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}

.fbsm-trigger-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #ef4444;
    color: white;
    font-size: 12px;
    font-weight: 700;
    min-width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 6px;
}

.fbsm-trigger-badge:empty {
    display: none;
}

/* Ocultar badge cuando el contenido es "0" */
.fbsm-trigger-badge.fbsm-hidden {
    display: none !important;
}

/* Panel lateral */
.fbsm-sidebar-panel {
    position: fixed;
    top: 0;
    right: -400px;
    width: 380px;
    height: 100vh;
    background: #ffffff;
    box-shadow: -5px 0 30px rgba(0, 0, 0, 0.15);
    z-index: 10000;
    display: flex;
    flex-direction: column;
    transition: right 0.3s ease;
}

.fbsm-sidebar-panel.is-open {
    right: 0;
}

body.admin-bar .fbsm-sidebar-panel {
    top: 32px;
    height: calc(100vh - 32px);
}

.fbsm-sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.fbsm-sidebar-overlay.is-visible {
    opacity: 1;
    visibility: visible;
}

/* Header del sidebar */
.fbsm-sidebar-header {
    padding: 16px 20px;
    background: linear-gradient(135deg, #004AFF 0%, #0039CC 100%);
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.fbsm-sidebar-title h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.fbsm-sidebar-branch {
    font-size: 13px;
    opacity: 0.8;
    display: block;
    margin-top: 4px;
}

.fbsm-sidebar-close {
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 36px;
    height: 36px;
    min-width: 36px;
    min-height: 36px;
    max-width: 36px;
    max-height: 36px;
    border-radius: 50%;
    cursor: pointer;
    padding: 0;
    margin: 0;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
    flex-shrink: 0;
}

.fbsm-sidebar-close:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Quick Panic */
.fbsm-quick-panic {
    padding: 16px 20px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
}

.fbsm-quick-panic-title {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.fbsm-quick-panic-btns {
    display: flex;
    gap: 10px;
}

.fbsm-quick-btn {
    flex: 1;
    padding: 12px;
    border-radius: 10px;
    border: 2px solid;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    transition: all 0.2s ease;
    font-family: inherit;
}

.fbsm-quick-btn.is-open {
    background: #dcfce7;
    border-color: #22c55e;
    color: #166534;
}

.fbsm-quick-btn.is-closed {
    background: #fef2f2;
    border-color: #ef4444;
    color: #dc2626;
}

.fbsm-quick-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.fbsm-quick-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}

.fbsm-quick-label {
    font-size: 12px;
    font-weight: 600;
}

.fbsm-quick-status {
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    display: block;
    min-height: 14px;
}

/* Búsqueda */
.fbsm-sidebar-search {
    padding: 12px 20px;
    border-bottom: 1px solid #e2e8f0;
}

.fbsm-sidebar-search input {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s;
}

.fbsm-sidebar-search input:focus {
    outline: none;
    border-color: #004AFF;
    box-shadow: 0 0 0 3px rgba(0, 74, 255, 0.1);
}

/* Lista de productos */
.fbsm-sidebar-products {
    flex: 1;
    overflow-y: auto;
    padding: 12px 20px;
}

.fbsm-sidebar-loading {
    text-align: center;
    padding: 40px;
    color: #64748b;
}

.fbsm-spinner-small {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #e2e8f0;
    border-top-color: #004AFF;
    border-radius: 50%;
    animation: fbsm-spin 0.8s linear infinite;
    margin-right: 8px;
    vertical-align: middle;
}

/* Producto individual */
.fbsm-sidebar-product {
    display: flex;
    align-items: center;
    padding: 10px;
    margin-bottom: 8px;
    background: #f8fafc;
    border-radius: 10px;
    transition: all 0.2s ease;
}

.fbsm-sidebar-product:hover {
    background: #f1f5f9;
}

.fbsm-sidebar-product.is-unavailable {
    opacity: 0.6;
}

.fbsm-sidebar-product-img {
    width: 44px;
    height: 44px;
    border-radius: 8px;
    object-fit: cover;
    margin-right: 12px;
}

.fbsm-sidebar-product-info {
    flex: 1;
    min-width: 0;
}

.fbsm-sidebar-product-name {
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin: 0;
}

.fbsm-sidebar-product-price {
    font-size: 12px;
    color: #64748b;
    margin: 2px 0 0;
}

.fbsm-sidebar-toggle {
    width: 52px;
    height: 30px;
    border-radius: 15px;
    border: none;
    cursor: pointer;
    position: relative;
    transition: background 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    flex-shrink: 0;
    outline: none;
    padding: 0;
    -webkit-appearance: none;
    appearance: none;
}

.fbsm-sidebar-toggle.is-available {
    background: linear-gradient(135deg, #34d399, #22c55e);
    box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.15), inset 0 1px 2px rgba(0,0,0,0.06);
}

.fbsm-sidebar-toggle.is-unavailable {
    background: linear-gradient(135deg, #fca5a5, #f87171);
    box-shadow: 0 0 0 1px rgba(248, 113, 113, 0.15), inset 0 1px 2px rgba(0,0,0,0.06);
}

.fbsm-sidebar-toggle::after {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #fff;
    transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15), 0 1px 2px rgba(0, 0, 0, 0.1);
}

.fbsm-sidebar-toggle.is-available::after {
    transform: translateX(22px);
}

.fbsm-sidebar-toggle.is-unavailable::after {
    transform: translateX(0);
}

.fbsm-sidebar-toggle:active::after {
    width: 28px;
}

/* Footer */
.fbsm-sidebar-footer {
    padding: 16px 20px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
}

.fbsm-sidebar-stats {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 12px;
}

.fbsm-stat-mini {
    font-size: 13px;
    color: #64748b;
}

.fbsm-stat-mini strong {
    font-size: 16px;
    margin-right: 4px;
}

.fbsm-stat-mini.fbsm-stat-available strong {
    color: #22c55e;
}

.fbsm-stat-mini.fbsm-stat-unavailable strong {
    color: #ef4444;
}

.fbsm-btn-expand {
    display: block;
    width: 100%;
    padding: 10px;
    background: #004AFF;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
    text-align: center;
    text-decoration: none;
    box-sizing: border-box;
}

.fbsm-btn-expand:hover {
    background: #0039CC;
    color: white;
    text-decoration: none;
}

@keyframes fbsm-spin {
    to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 480px) {
    .fbsm-sidebar-panel {
        width: 100%;
        right: -100%;
    }

    .fbsm-floating-trigger {
        bottom: 80px;
        right: 16px;
        width: 56px;
        height: 56px;
    }
    
    .fbsm-trigger-icon {
        font-size: 24px;
    }
}
</style>

<script>
(function() {
    'use strict';

    const trigger = document.getElementById('fbsm-floating-trigger');
    const panel = document.getElementById('fbsm-sidebar-panel');
    const overlay = document.getElementById('fbsm-sidebar-overlay');
    const closeBtn = document.getElementById('fbsm-sidebar-close');

    // Abrir panel
    trigger?.addEventListener('click', function() {
        panel?.classList.add('is-open');
        overlay?.classList.add('is-visible');
        loadSidebarProducts();
    });

    // Cerrar panel
    function closePanel() {
        panel?.classList.remove('is-open');
        overlay?.classList.remove('is-visible');
    }

    closeBtn?.addEventListener('click', closePanel);
    overlay?.addEventListener('click', closePanel);

    // Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && panel?.classList.contains('is-open')) {
            closePanel();
        }
    });

    // Cargar productos
    function loadSidebarProducts() {
        const container = document.getElementById('fbsm-sidebar-products');
        if (!container || !window.fbsmData) return;

        container.innerHTML = '<div class="fbsm-sidebar-loading"><span class="fbsm-spinner-small"></span> Cargando...</div>';

        fetch(fbsmData.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'fbsm_get_products',
                nonce: fbsmData.nonce,
                branch_id: fbsmData.branchId
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                renderSidebarProducts(data.data.products);
            }
        })
        .catch(err => {
            container.innerHTML = '<p style="text-align:center;color:#ef4444;">Error al cargar</p>';
        });
    }

    function renderSidebarProducts(products) {
        const container = document.getElementById('fbsm-sidebar-products');
        if (!container) return;

        let available = 0;
        let unavailable = 0;

        let html = '';
        products.forEach(product => {
            const isAvailable = product.status === 'available';
            if (isAvailable) available++; else unavailable++;

            html += `
                <div class="fbsm-sidebar-product ${isAvailable ? '' : 'is-unavailable'}" data-product-id="${product.id}">
                    <img src="${product.thumbnail || 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2244%22 height=%2244%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2244%22 height=%2244%22/%3E%3C/svg%3E'}" alt="" class="fbsm-sidebar-product-img">
                    <div class="fbsm-sidebar-product-info">
                        <p class="fbsm-sidebar-product-name">${product.name}</p>
                        <p class="fbsm-sidebar-product-price">${product.price}</p>
                    </div>
                    <button type="button" class="fbsm-sidebar-toggle ${isAvailable ? 'is-available' : 'is-unavailable'}" data-product-id="${product.id}"></button>
                </div>
            `;
        });

        container.innerHTML = html || '<p style="text-align:center;color:#64748b;">No hay productos</p>';

        // Actualizar stats
        document.getElementById('fbsm-sidebar-available').textContent = available;
        document.getElementById('fbsm-sidebar-unavailable').textContent = unavailable;
        document.getElementById('fbsm-unavailable-count').textContent = unavailable;

        // Event listeners para toggles
        container.querySelectorAll('.fbsm-sidebar-toggle').forEach(btn => {
            btn.addEventListener('click', function() {
                toggleProduct(this);
            });
        });
    }

    function toggleProduct(btn) {
        const productId = btn.dataset.productId;
        const isAvailable = btn.classList.contains('is-available');
        const newStatus = isAvailable ? 'unavailable' : 'available';

        btn.disabled = true;

        fetch(fbsmData.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'fbsm_toggle_product',
                nonce: fbsmData.nonce,
                product_id: productId,
                branch_id: fbsmData.branchId,
                status: newStatus,
                disable_type: 'indefinite'
            })
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            if (data.success) {
                btn.classList.toggle('is-available');
                btn.classList.toggle('is-unavailable');
                btn.closest('.fbsm-sidebar-product').classList.toggle('is-unavailable');
                loadSidebarProducts(); // Refresh counts
            }
        })
        .catch(() => {
            btn.disabled = false;
        });
    }

    // Quick panic buttons - con confirmación y manejo correcto de estados
    var panicContainer = document.querySelector('.fbsm-quick-panic-btns');
    if (panicContainer) {
        panicContainer.addEventListener('click', function(e) {
            var btn = e.target.closest('.fbsm-quick-btn');
            if (!btn || btn.dataset.loading === '1') return;
            e.preventDefault();
            e.stopPropagation();

            var service = btn.dataset.service;
            var branchId = btn.dataset.branch;
            var isOpen = btn.classList.contains('is-open');
            var newStatus = isOpen ? 'closed' : 'open';

            // Nombres amigables para el mensaje
            var serviceNames = {
                'delivery': 'Domicilios',
                'pickup': 'Pickup / Recoger'
            };
            var serviceName = serviceNames[service] || service;
            var actionText = newStatus === 'closed' ? 'CERRAR' : 'ABRIR';

            // CONFIRMACIÓN antes de ejecutar
            var confirmMsg = '¿Estás seguro de ' + actionText + ' ' + serviceName + '?';
            if (newStatus === 'closed') {
                confirmMsg += '\n\nEsto impedirá que los clientes puedan ordenar por este método.';
            }

            if (!confirm(confirmMsg)) {
                // Usuario canceló - NO hacer nada
                return;
            }

            // Marcar como cargando
            btn.dataset.loading = '1';
            btn.style.opacity = '0.5';
            btn.style.pointerEvents = 'none';

            // Guardar estado original por si hay error
            var originalIsOpen = isOpen;
            var originalStatusText = btn.querySelector('.fbsm-quick-status').textContent;

            fetch(fbsmData.ajaxUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({
                    action: 'fbsm_toggle_branch_status',
                    nonce: fbsmData.nonce,
                    branch_id: branchId,
                    service_type: service,
                    status: newStatus
                })
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                btn.dataset.loading = '0';
                btn.style.opacity = '1';
                btn.style.pointerEvents = '';

                if (data.success) {
                    // SOLO cambiar UI si el servidor confirmó éxito
                    btn.classList.remove('is-open', 'is-closed');
                    btn.classList.add(newStatus === 'open' ? 'is-open' : 'is-closed');
                    var statusSpan = btn.querySelector('.fbsm-quick-status');
                    if (statusSpan) {
                        statusSpan.textContent = newStatus === 'open' ? 'ABIERTO' : 'CERRADO';
                    }

                    // Notificación visual de éxito
                    btn.style.transform = 'scale(1.05)';
                    setTimeout(function() {
                        btn.style.transform = '';
                    }, 200);
                } else {
                    // Error del servidor - mostrar mensaje
                    alert('Error: ' + (data.data?.message || 'No se pudo cambiar el estado'));
                }
            })
            .catch(function(err) {
                btn.dataset.loading = '0';
                btn.style.opacity = '1';
                btn.style.pointerEvents = '';
                alert('Error de conexión. Intenta de nuevo.');
                console.error('Panic button error:', err);
            });
        });
    }

    // Búsqueda
    const searchInput = document.getElementById('fbsm-sidebar-search');
    let searchTimeout;

    searchInput?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            filterSidebarProducts(this.value);
        }, 300);
    });

    function filterSidebarProducts(query) {
        const products = document.querySelectorAll('.fbsm-sidebar-product');
        query = query.toLowerCase();

        products.forEach(product => {
            const name = product.querySelector('.fbsm-sidebar-product-name').textContent.toLowerCase();
            product.style.display = name.includes(query) ? '' : 'none';
        });
    }

    // Función para actualizar el badge
    function updateBadge(count) {
        var badge = document.getElementById('fbsm-unavailable-count');
        if (badge) {
            badge.textContent = count;
            if (count === 0 || count === '0') {
                badge.classList.add('fbsm-hidden');
            } else {
                badge.classList.remove('fbsm-hidden');
            }
        }
    }

    // Cargar al inicio si ya hay datos
    if (window.fbsmData) {
        // Actualizar badge inicial
        fetch(fbsmData.ajaxUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'fbsm_get_products',
                nonce: fbsmData.nonce,
                branch_id: fbsmData.branchId
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                var unavailable = data.data.products.filter(p => p.status !== 'available').length;
                updateBadge(unavailable);
            }
        });
    }
})();
</script>
