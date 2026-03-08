/**
 * FoodBook Branch Stock Manager - JavaScript Principal
 * Maneja la interfaz de gestión de productos y Panic Button
 */

(function() {
    'use strict';

    // Verificar datos
    if (typeof fbsmData === 'undefined') {
        console.error('FBSM: No se encontraron datos de configuración');
        return;
    }

    const FBSM = {
        branchId: fbsmData.branchId,
        ajaxUrl: fbsmData.ajaxUrl,
        nonce: fbsmData.nonce,
        strings: fbsmData.strings,
        products: [],
        selectedProducts: [],

        /**
         * Inicialización
         */
        init() {
            console.log('FBSM: Inicializando Stock Manager para Branch #' + this.branchId);

            this.bindEvents();
            this.loadProducts();
            this.loadBranchStatus();
        },

        /**
         * Vincular eventos
         */
        bindEvents() {
            // Panic Buttons
            document.querySelectorAll('.fbsm-big-switch, .fbsm-panic-btn[data-service]').forEach(btn => {
                btn.addEventListener('click', (e) => this.handlePanicToggle(e));
            });

            // Quick Panic Buttons (sidebar flotante)
            document.querySelectorAll('.fbsm-quick-btn').forEach(btn => {
                btn.addEventListener('click', (e) => this.handlePanicToggle(e));
            });

            // Emergency Close All
            const emergencyBtn = document.getElementById('fbsm-emergency-close');
            if (emergencyBtn) {
                emergencyBtn.addEventListener('click', () => this.handleEmergencyClose());
            }

            // Búsqueda - ahora usa applyFilters para respetar el estado activo
            const searchInput = document.getElementById('fbsm-product-search') ||
                               document.getElementById('fbsm-search') ||
                               document.getElementById('fbsm-panel-search');
            if (searchInput) {
                let searchTimeout;
                searchInput.addEventListener('input', () => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => this.applyFilters(), 300);
                });
            }

            // Filtro de categoría
            const categoryFilter = document.getElementById('fbsm-category-filter') ||
                                   document.getElementById('fbsm-category');
            if (categoryFilter) {
                categoryFilter.addEventListener('change', () => this.loadProducts());
            }

            // Filtro de estado - chips de botones (event delegation)
            // Solo aplica a chips fuera del panel integrado (el panel integrado usa su propio sistema en enqueue.php)
            document.addEventListener('click', (e) => {
                const chip = e.target.closest('.fbsm-chip[data-status]');
                if (chip && !chip.closest('#fbsm-integrated-panel')) {
                    document.querySelectorAll('.fbsm-chip[data-status]:not(#fbsm-integrated-panel .fbsm-chip)').forEach(c => c.classList.remove('active'));
                    chip.classList.add('active');
                    this.applyFilters();
                }
            });

            // Refresh
            const refreshBtn = document.getElementById('fbsm-refresh-products') ||
                               document.getElementById('fbsm-refresh');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', () => this.loadProducts());
            }

            // Select All
            const selectAll = document.getElementById('fbsm-select-all-products') ||
                              document.getElementById('fbsm-select-all');
            if (selectAll) {
                selectAll.addEventListener('change', (e) => this.handleSelectAll(e.target.checked));
            }

            // Bulk Actions
            const bulkDisable = document.getElementById('fbsm-bulk-disable');
            const bulkEnable = document.getElementById('fbsm-bulk-enable');

            if (bulkDisable) {
                bulkDisable.addEventListener('click', () => this.bulkAction('unavailable'));
            }

            if (bulkEnable) {
                bulkEnable.addEventListener('click', () => this.bulkAction('available'));
            }

            // Modal
            this.bindModalEvents();
        },

        /**
         * Eventos del modal
         */
        bindModalEvents() {
            const overlay = document.getElementById('fbsm-modal-overlay') ||
                           document.querySelector('.fbsm-modal-overlay');
            const closeBtn = document.getElementById('fbsm-modal-close') ||
                            document.querySelector('.fbsm-modal-close');
            const cancelBtn = document.getElementById('fbsm-modal-cancel') ||
                             document.querySelector('.fbsm-modal-cancel');

            if (overlay) {
                overlay.addEventListener('click', (e) => {
                    if (e.target === overlay) this.closeModal();
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', () => this.closeModal());
            }

            if (cancelBtn) {
                cancelBtn.addEventListener('click', () => this.closeModal());
            }

            // Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.closeModal();
            });

            // Radio buttons para tipo de deshabilitación
            document.querySelectorAll('input[name="disable_type"]').forEach(radio => {
                radio.addEventListener('change', (e) => {
                    const timePicker = document.getElementById('fbsm-time-picker');
                    if (timePicker) {
                        timePicker.style.display = e.target.value === 'temporary' ? 'block' : 'none';
                    }
                });
            });
        },

        /**
         * Cargar productos
         */
        async loadProducts() {
            const grid = document.getElementById('fbsm-products-grid') ||
                        document.getElementById('fbsm-products-list');

            if (!grid) return;

            grid.innerHTML = `
                <div class="fbsm-loading">
                    <div class="fbsm-spinner"></div>
                    <span>Cargando productos...</span>
                </div>
            `;

            const categoryFilter = document.getElementById('fbsm-category-filter') ||
                                   document.getElementById('fbsm-category');
            const categoryId = categoryFilter ? categoryFilter.value : '';

            try {
                const response = await fetch(this.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'fbsm_get_products',
                        nonce: this.nonce,
                        branch_id: this.branchId,
                        category_id: categoryId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.products = data.data.products;
                    this.renderProducts(this.products);
                    this.updateStats();
                } else {
                    grid.innerHTML = '<p style="text-align:center;color:#ef4444;">Error al cargar productos</p>';
                }
            } catch (error) {
                console.error('FBSM Error:', error);
                grid.innerHTML = '<p style="text-align:center;color:#ef4444;">Error de conexión</p>';
            }
        },

        /**
         * Renderizar productos
         */
        renderProducts(products) {
            const grid = document.getElementById('fbsm-products-grid') ||
                        document.getElementById('fbsm-products-list');

            if (!grid) return;

            if (products.length === 0) {
                grid.innerHTML = '<p style="text-align:center;color:#6b7280;padding:40px;">No se encontraron productos</p>';
                return;
            }

            grid.innerHTML = products.map(product => this.productCardHTML(product)).join('');

            // Bind toggle events
            grid.querySelectorAll('.fbsm-product-toggle, .fbsm-sidebar-toggle').forEach(toggle => {
                toggle.addEventListener('click', (e) => this.handleProductToggle(e));
            });

            // Bind checkbox events
            grid.querySelectorAll('.fbsm-product-checkbox input').forEach(checkbox => {
                checkbox.addEventListener('change', () => this.handleProductSelect());
            });
        },

        /**
         * HTML de tarjeta de producto
         */
        productCardHTML(product) {
            const isAvailable = product.status === 'available';
            const statusClass = isAvailable ? 'available' : 'unavailable';
            const toggleClass = isAvailable ? 'is-available' : 'is-unavailable';

            // Si es panel compacto (sidebar)
            if (document.getElementById('fbsm-sidebar-products')) {
                return `
                    <div class="fbsm-sidebar-product ${isAvailable ? '' : 'is-unavailable'}" data-product-id="${product.id}">
                        <img src="${product.thumbnail || 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2244%22 height=%2244%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2244%22 height=%2244%22/%3E%3C/svg%3E'}" alt="" class="fbsm-sidebar-product-img">
                        <div class="fbsm-sidebar-product-info">
                            <p class="fbsm-sidebar-product-name">${product.name}</p>
                            <p class="fbsm-sidebar-product-price">${product.price}</p>
                        </div>
                        <button type="button" class="fbsm-sidebar-toggle ${toggleClass}" data-product-id="${product.id}"></button>
                    </div>
                `;
            }

            // Panel completo
            return `
                <div class="fbsm-product-card ${isAvailable ? '' : 'is-unavailable'}" data-product-id="${product.id}">
                    <label class="fbsm-product-checkbox">
                        <input type="checkbox" value="${product.id}">
                    </label>
                    <img src="${product.thumbnail || 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2270%22 height=%2270%22%3E%3Crect fill=%22%23e5e7eb%22 width=%2270%22 height=%2270%22/%3E%3C/svg%3E'}" alt="" class="fbsm-product-img">
                    <div class="fbsm-product-info">
                        <p class="fbsm-product-name">${product.name}</p>
                        <p class="fbsm-product-price">${product.price}</p>
                        <span class="fbsm-product-status-badge ${statusClass}">
                            ${isAvailable ? '✓ Disponible' : '✕ Agotado'}
                        </span>
                        ${product.disable_type === 'temporary' && product.reactivate_time ?
                            `<small style="display:block;margin-top:4px;color:#6b7280;">Reactiva: ${product.reactivate_time}</small>` : ''}
                    </div>
                    <button type="button" class="fbsm-product-toggle ${toggleClass}" data-product-id="${product.id}"></button>
                </div>
            `;
        },

        /**
         * Manejar toggle de producto
         */
        async handleProductToggle(e) {
            const btn = e.currentTarget;
            const productId = btn.dataset.productId;
            const isAvailable = btn.classList.contains('is-available');
            const newStatus = isAvailable ? 'unavailable' : 'available';

            // Si va a deshabilitar, mostrar modal de opciones
            if (newStatus === 'unavailable') {
                const product = this.products.find(p => p.id == productId);
                this.showDisableModal(productId, product?.name || 'Producto');
                return;
            }

            // Si va a habilitar, hacerlo directamente
            await this.toggleProduct(productId, 'available');
        },

        /**
         * Toggle producto (AJAX)
         */
        async toggleProduct(productId, status, disableType = 'indefinite', reactivateTime = '') {
            try {
                const response = await fetch(this.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'fbsm_toggle_product',
                        nonce: this.nonce,
                        product_id: productId,
                        branch_id: this.branchId,
                        status: status,
                        disable_type: disableType,
                        reactivate_time: reactivateTime
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar UI
                    const product = this.products.find(p => p.id == productId);
                    if (product) {
                        product.status = status;
                        product.disable_type = disableType;
                        product.reactivate_time = reactivateTime;
                    }

                    this.renderProducts(this.products);
                    this.updateStats();
                    this.showToast(data.data.message, 'success');

                    // Sincronizar con modal de ubicaciones si existe
                    this.syncWithMuquiModal();
                } else {
                    this.showToast(data.data?.message || 'Error', 'error');
                }
            } catch (error) {
                console.error('FBSM Error:', error);
                this.showToast('Error de conexión', 'error');
            }
        },

        /**
         * Manejar Panic Button
         */
        async handlePanicToggle(e) {
            const btn = e.currentTarget;
            const service = btn.dataset.service;
            const branchId = btn.dataset.branch || this.branchId;
            const isOpen = btn.classList.contains('is-open') || btn.classList.contains('is-on');
            const newStatus = isOpen ? 'closed' : 'open';

            // Confirmación
            const confirmMsg = isOpen
                ? `¿Cerrar ${service === 'delivery' ? 'domicilios' : 'pickup'} para esta sucursal?`
                : `¿Abrir ${service === 'delivery' ? 'domicilios' : 'pickup'} para esta sucursal?`;

            if (!confirm(confirmMsg)) return;

            btn.disabled = true;

            try {
                const response = await fetch(this.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'fbsm_toggle_branch_status',
                        nonce: this.nonce,
                        branch_id: branchId,
                        service_type: service,
                        status: newStatus
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar UI
                    btn.classList.toggle('is-open');
                    btn.classList.toggle('is-closed');
                    btn.classList.toggle('is-on');
                    btn.classList.toggle('is-off');

                    const statusSpan = btn.querySelector('.fbsm-switch-status, .fbsm-panic-status');
                    if (statusSpan) {
                        statusSpan.textContent = newStatus === 'open' ? 'ACTIVO' : 'CERRADO';
                    }

                    this.showToast(data.data.message, 'success');

                    // Sincronizar con modal de ubicaciones
                    this.syncWithMuquiModal(service, newStatus);
                } else {
                    this.showToast(data.data?.message || 'Error', 'error');
                }
            } catch (error) {
                console.error('FBSM Error:', error);
                this.showToast('Error de conexión', 'error');
            } finally {
                btn.disabled = false;
            }
        },

        /**
         * Cerrar todo (Emergency)
         */
        async handleEmergencyClose() {
            if (!confirm('¿CERRAR TODOS LOS SERVICIOS? Esta acción detendrá todos los pedidos.')) {
                return;
            }

            // Cerrar delivery
            await this.toggleBranchService('delivery', 'closed');
            // Cerrar pickup
            await this.toggleBranchService('pickup', 'closed');

            this.showToast('Todos los servicios han sido cerrados', 'warning');
            this.loadBranchStatus();
        },

        /**
         * Toggle servicio de sucursal
         */
        async toggleBranchService(service, status) {
            try {
                await fetch(this.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'fbsm_toggle_branch_status',
                        nonce: this.nonce,
                        branch_id: this.branchId,
                        service_type: service,
                        status: status
                    })
                });
            } catch (error) {
                console.error('FBSM Error:', error);
            }
        },

        /**
         * Cargar estado de sucursal
         */
        async loadBranchStatus() {
            try {
                const response = await fetch(this.ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        action: 'fbsm_get_branch_status',
                        nonce: this.nonce,
                        branch_id: this.branchId
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Actualizar UI de panic buttons
                    ['delivery', 'pickup'].forEach(service => {
                        const status = data.data[service]?.status || 'open';
                        const btn = document.querySelector(`[data-service="${service}"]`);

                        if (btn) {
                            btn.classList.remove('is-open', 'is-closed', 'is-on', 'is-off');
                            btn.classList.add(status === 'open' ? 'is-open' : 'is-closed');
                            btn.classList.add(status === 'open' ? 'is-on' : 'is-off');

                            const statusSpan = btn.querySelector('.fbsm-switch-status, .fbsm-panic-status, .fbsm-quick-status');
                            if (statusSpan) {
                                statusSpan.textContent = status === 'open' ? 'ACTIVO' : 'CERRADO';
                            }
                        }
                    });
                }
            } catch (error) {
                console.error('FBSM Error:', error);
            }
        },

        /**
         * Sincronizar con modal de ubicaciones Muqui
         */
        syncWithMuquiModal(service = null, status = null) {
            // Si el modal de Muqui está presente, actualizar su estado
            if (typeof window.muquiLocationsData !== 'undefined' && window.muquiModal) {
                console.log('FBSM: Sincronizando con Modal Muqui');

                // Buscar la sucursal actual en los datos de Muqui
                const branchName = document.querySelector('.fbsm-branch-label, .fbsm-branch-name')?.textContent;

                if (branchName) {
                    const muquiLocation = window.muquiLocationsData.find(loc =>
                        loc.selector_name.includes(branchName) ||
                        branchName.includes(loc.name)
                    );

                    if (muquiLocation && service === 'delivery' && status === 'closed') {
                        // Marcar como sin domicilios en el modal
                        muquiLocation.domicilios_disponible = false;
                        console.log('FBSM: Domicilios desactivados en Modal Muqui para', muquiLocation.selector_name);
                    } else if (muquiLocation && service === 'delivery' && status === 'open') {
                        muquiLocation.domicilios_disponible = true;
                        console.log('FBSM: Domicilios activados en Modal Muqui para', muquiLocation.selector_name);
                    }
                }
            }
        },

        /**
         * Aplicar todos los filtros activos (búsqueda + estatus + categoría)
         */
        applyFilters() {
            const searchInput = document.getElementById('fbsm-product-search') ||
                               document.getElementById('fbsm-search') ||
                               document.getElementById('fbsm-panel-search');
            const activeChip = document.querySelector('.fbsm-chip[data-status].active');
            const statusValue = activeChip ? activeChip.dataset.status : '';

            let filtered = [...this.products];

            // Filtrar por búsqueda de texto
            if (searchInput && searchInput.value.trim()) {
                const query = searchInput.value.toLowerCase().trim();
                filtered = filtered.filter(p => p.name.toLowerCase().includes(query));
            }

            // Filtrar por estatus (chip activo)
            if (statusValue) {
                filtered = filtered.filter(p => p.status === statusValue);
            }

            this.renderFilteredProducts(filtered, statusValue);
        },

        /**
         * Resetear todos los filtros
         */
        resetFilters() {
            // Resetear chips
            document.querySelectorAll('.fbsm-chip[data-status]').forEach(c => c.classList.remove('active'));
            const chipAll = document.querySelector('.fbsm-chip[data-status=""]');
            if (chipAll) chipAll.classList.add('active');

            // Limpiar búsqueda
            const searchInput = document.getElementById('fbsm-product-search') ||
                               document.getElementById('fbsm-search') ||
                               document.getElementById('fbsm-panel-search');
            if (searchInput) searchInput.value = '';

            // Aplicar filtros (mostrará todos)
            this.applyFilters();
        },

        /**
         * Renderizar productos filtrados con mensaje si no hay resultados
         */
        renderFilteredProducts(products, statusFilter) {
            const grid = document.getElementById('fbsm-products-grid') ||
                        document.getElementById('fbsm-products-list');
            if (!grid) return;

            if (products.length === 0) {
                const statusLabels = { available: 'activos', unavailable: 'inactivos', '': '' };
                const label = statusLabels[statusFilter] || '';
                const searchInput = document.getElementById('fbsm-product-search') ||
                                   document.getElementById('fbsm-search') ||
                                   document.getElementById('fbsm-panel-search');
                const query = searchInput && searchInput.value.trim() ? `"${searchInput.value.trim()}"` : '';

                let msg = 'No se encontraron productos';
                if (query && label) msg = `No hay productos ${label} que coincidan con ${query}`;
                else if (query) msg = `No hay productos que coincidan con ${query}`;
                else if (label) msg = `No hay productos ${label} en este momento`;

                grid.innerHTML = `
                    <div class="fbsm-empty-state">
                        <span class="fbsm-empty-icon">${statusFilter === 'unavailable' ? '✅' : statusFilter === 'available' ? '📦' : '🔍'}</span>
                        <p class="fbsm-empty-msg">${msg}</p>
                        ${statusFilter ? '<button type="button" class="fbsm-empty-reset" onclick="window.FBSM && window.FBSM.resetFilters()">Ver todos los productos</button>' : ''}
                    </div>
                `;
                return;
            }

            this.renderProducts(products);
        },

        /**
         * Seleccionar todos
         */
        handleSelectAll(checked) {
            const checkboxes = document.querySelectorAll('.fbsm-product-checkbox input');
            checkboxes.forEach(cb => cb.checked = checked);
            this.handleProductSelect();
        },

        /**
         * Manejar selección de producto
         */
        handleProductSelect() {
            const checkboxes = document.querySelectorAll('.fbsm-product-checkbox input:checked');
            this.selectedProducts = Array.from(checkboxes).map(cb => cb.value);

            const bulkDisable = document.getElementById('fbsm-bulk-disable');
            const bulkEnable = document.getElementById('fbsm-bulk-enable');

            if (bulkDisable) bulkDisable.disabled = this.selectedProducts.length === 0;
            if (bulkEnable) bulkEnable.disabled = this.selectedProducts.length === 0;
        },

        /**
         * Acción masiva
         */
        async bulkAction(status) {
            if (this.selectedProducts.length === 0) return;

            const action = status === 'unavailable' ? 'agotar' : 'activar';
            if (!confirm(`¿${action.charAt(0).toUpperCase() + action.slice(1)} ${this.selectedProducts.length} productos?`)) {
                return;
            }

            for (const productId of this.selectedProducts) {
                await this.toggleProduct(productId, status);
            }

            this.selectedProducts = [];
            this.handleProductSelect();
        },

        /**
         * Actualizar estadísticas y contadores de chips
         */
        updateStats() {
            const total = this.products.length;
            const available = this.products.filter(p => p.status === 'available').length;
            const unavailable = total - available;

            // Panel completo
            const statTotal = document.getElementById('fbsm-stat-total') ||
                             document.getElementById('fbsm-total-products');
            const statAvailable = document.getElementById('fbsm-stat-available') ||
                                 document.getElementById('fbsm-available-products');
            const statUnavailable = document.getElementById('fbsm-stat-unavailable') ||
                                   document.getElementById('fbsm-unavailable-products');

            if (statTotal) statTotal.textContent = total;
            if (statAvailable) statAvailable.textContent = available;
            if (statUnavailable) statUnavailable.textContent = unavailable;

            // Contadores en chips (standalone/full panel)
            const chipCountActive = document.getElementById('fbsm-chip-count-active');
            const chipCountInactive = document.getElementById('fbsm-chip-count-inactive');
            if (chipCountActive) chipCountActive.textContent = available > 0 ? available : '';
            if (chipCountInactive) chipCountInactive.textContent = unavailable > 0 ? unavailable : '';

            // Contadores en chips (integrated panel)
            const chipCountActivePan = document.getElementById('fbsm-panel-chip-count-active');
            const chipCountInactivePan = document.getElementById('fbsm-panel-chip-count-inactive');
            if (chipCountActivePan) chipCountActivePan.textContent = available > 0 ? available : '';
            if (chipCountInactivePan) chipCountInactivePan.textContent = unavailable > 0 ? unavailable : '';

            // Integrated panel footer stats
            const panelAvailable = document.getElementById('fbsm-panel-available');
            const panelUnavailable = document.getElementById('fbsm-panel-unavailable');
            if (panelAvailable) panelAvailable.textContent = available;
            if (panelUnavailable) panelUnavailable.textContent = unavailable;

            // Sidebar
            const sidebarAvailable = document.getElementById('fbsm-sidebar-available');
            const sidebarUnavailable = document.getElementById('fbsm-sidebar-unavailable');
            const badgeCount = document.getElementById('fbsm-unavailable-count');

            if (sidebarAvailable) sidebarAvailable.textContent = available;
            if (sidebarUnavailable) sidebarUnavailable.textContent = unavailable;
            if (badgeCount) badgeCount.textContent = unavailable;
        },

        /**
         * Mostrar modal de deshabilitación
         */
        showDisableModal(productId, productName) {
            const overlay = document.getElementById('fbsm-modal-overlay') ||
                           document.getElementById('fbsm-disable-modal');
            const nameEl = document.getElementById('fbsm-modal-product-name');
            const idInput = document.getElementById('fbsm-modal-product-id');
            const confirmBtn = document.getElementById('fbsm-modal-confirm') ||
                              document.getElementById('fbsm-confirm-disable');

            if (nameEl) nameEl.textContent = productName;
            if (idInput) idInput.value = productId;

            if (overlay) {
                overlay.classList.add('is-visible');
                overlay.style.display = 'flex';
            }

            // Bind confirm
            if (confirmBtn) {
                confirmBtn.onclick = () => this.confirmDisable();
            }
        },

        /**
         * Confirmar deshabilitación
         */
        async confirmDisable() {
            const productId = document.getElementById('fbsm-modal-product-id')?.value;
            const disableType = document.querySelector('input[name="disable_type"]:checked')?.value || 'indefinite';
            let reactivateTime = '';

            if (disableType === 'temporary') {
                reactivateTime = document.getElementById('fbsm-reactivate-time')?.value || '';
                if (!reactivateTime) {
                    this.showToast('Selecciona una hora de reactivación', 'warning');
                    return;
                }
                // Convertir a datetime
                const today = new Date().toISOString().split('T')[0];
                reactivateTime = `${today} ${reactivateTime}:00`;
            } else if (disableType === 'end_of_day') {
                // Fin del día actual (23:59)
                const today = new Date().toISOString().split('T')[0];
                reactivateTime = `${today} 23:59:59`;
            }

            await this.toggleProduct(productId, 'unavailable', disableType, reactivateTime);
            this.closeModal();
        },

        /**
         * Cerrar modal
         */
        closeModal() {
            const overlays = document.querySelectorAll('.fbsm-modal-overlay, .fbsm-modal');
            overlays.forEach(el => {
                el.classList.remove('is-visible');
                if (el.id === 'fbsm-disable-modal') {
                    el.style.display = 'none';
                }
            });
        },

        /**
         * Mostrar toast notification
         */
        showToast(message, type = 'success') {
            const container = document.getElementById('fbsm-toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = `fbsm-toast ${type}`;
            toast.innerHTML = `
                <span>${type === 'success' ? '✓' : type === 'error' ? '✕' : '⚠'}</span>
                <span>${message}</span>
            `;

            container.appendChild(toast);

            // Auto remove
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
    };

    // Inicializar cuando el DOM esté listo
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => FBSM.init());
    } else {
        FBSM.init();
    }

    // Exponer para uso externo
    window.FBSM = FBSM;
})();
