<?php
/**
 * Template: Panel de gestión de stock integrado
 */

if (!defined('ABSPATH')) {
    exit;
}

$branch_id = FoodBook_Branch_Stock_Manager::get_instance()->get_current_user_branch_id();
$branch_name = $branch_id ? get_the_title($branch_id) : __('Sin asignar', 'fb-branch-stock');
$branch_status = FBSM_Branch_Status::get_branch_status($branch_id);

// Obtener categorías de productos
$categories = get_terms([
    'taxonomy' => 'product_cat',
    'hide_empty' => true,
    'orderby' => 'name'
]);
?>

<div class="fbsm-panel" id="fbsm-manager-panel">

    <!-- Header con Panic Buttons -->
    <div class="fbsm-header">
        <div class="fbsm-header-info">
            <h2 class="fbsm-title">
                <span class="fbsm-icon">📦</span>
                <?php esc_html_e('Gestión de Stock', 'fb-branch-stock'); ?>
            </h2>
            <p class="fbsm-branch-name">
                <span class="fbsm-branch-icon">🏪</span>
                <?php echo esc_html($branch_name); ?>
            </p>
        </div>

        <div class="fbsm-panic-controls">
            <!-- Panic Button: Domicilios -->
            <div class="fbsm-panic-btn-wrapper">
                <button
                    type="button"
                    class="fbsm-panic-btn <?php echo ($branch_status['delivery']['status'] ?? 'open') === 'closed' ? 'is-closed' : 'is-open'; ?>"
                    data-service="delivery"
                    data-branch="<?php echo esc_attr($branch_id); ?>"
                    id="fbsm-panic-delivery"
                >
                    <span class="fbsm-panic-icon">🛵</span>
                    <span class="fbsm-panic-label"><?php esc_html_e('Domicilios', 'fb-branch-stock'); ?></span>
                    <span class="fbsm-panic-status">
                        <?php echo ($branch_status['delivery']['status'] ?? 'open') === 'closed'
                            ? __('CERRADO', 'fb-branch-stock')
                            : __('ABIERTO', 'fb-branch-stock'); ?>
                    </span>
                </button>
            </div>

            <!-- Panic Button: Recoger -->
            <div class="fbsm-panic-btn-wrapper">
                <button
                    type="button"
                    class="fbsm-panic-btn <?php echo ($branch_status['pickup']['status'] ?? 'open') === 'closed' ? 'is-closed' : 'is-open'; ?>"
                    data-service="pickup"
                    data-branch="<?php echo esc_attr($branch_id); ?>"
                    id="fbsm-panic-pickup"
                >
                    <span class="fbsm-panic-icon">🏃</span>
                    <span class="fbsm-panic-label"><?php esc_html_e('Recoger', 'fb-branch-stock'); ?></span>
                    <span class="fbsm-panic-status">
                        <?php echo ($branch_status['pickup']['status'] ?? 'open') === 'closed'
                            ? __('CERRADO', 'fb-branch-stock')
                            : __('ABIERTO', 'fb-branch-stock'); ?>
                    </span>
                </button>
            </div>

            <!-- Panic Button Total -->
            <div class="fbsm-panic-btn-wrapper">
                <button
                    type="button"
                    class="fbsm-panic-btn fbsm-panic-total"
                    data-service="all"
                    data-branch="<?php echo esc_attr($branch_id); ?>"
                    id="fbsm-panic-all"
                >
                    <span class="fbsm-panic-icon">🚨</span>
                    <span class="fbsm-panic-label"><?php esc_html_e('CERRAR TODO', 'fb-branch-stock'); ?></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="fbsm-filters">
        <div class="fbsm-search-box">
            <input
                type="text"
                id="fbsm-search"
                class="fbsm-search-input"
                placeholder="<?php esc_attr_e('Buscar producto...', 'fb-branch-stock'); ?>"
            >
            <span class="fbsm-search-icon">🔍</span>
        </div>

        <div class="fbsm-category-filter">
            <select id="fbsm-category" class="fbsm-select">
                <option value=""><?php esc_html_e('Todas las categorías', 'fb-branch-stock'); ?></option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->term_id); ?>">
                        <?php echo esc_html($cat->name); ?> (<?php echo esc_html($cat->count); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="fbsm-status-chips" role="group" aria-label="<?php esc_attr_e('Filtrar por estatus', 'fb-branch-stock'); ?>">
            <button type="button" class="fbsm-chip fbsm-chip-all active" data-status="" id="fbsm-chip-all">
                <?php esc_html_e('Todos', 'fb-branch-stock'); ?>
            </button>
            <button type="button" class="fbsm-chip fbsm-chip-active" data-status="available" id="fbsm-chip-active">
                <span class="fbsm-chip-dot"></span>
                <?php esc_html_e('Disponible', 'fb-branch-stock'); ?>
                <span class="fbsm-chip-count" id="fbsm-chip-count-active"></span>
            </button>
            <button type="button" class="fbsm-chip fbsm-chip-inactive" data-status="unavailable" id="fbsm-chip-inactive">
                <span class="fbsm-chip-dot"></span>
                <?php esc_html_e('Agotado', 'fb-branch-stock'); ?>
                <span class="fbsm-chip-count" id="fbsm-chip-count-inactive"></span>
            </button>
        </div>

        <button type="button" class="fbsm-btn fbsm-btn-refresh" id="fbsm-refresh">
            <span>🔄</span> <?php esc_html_e('Actualizar', 'fb-branch-stock'); ?>
        </button>
    </div>

    <!-- Acciones masivas -->
    <div class="fbsm-bulk-actions">
        <label class="fbsm-checkbox-all">
            <input type="checkbox" id="fbsm-select-all">
            <span><?php esc_html_e('Seleccionar todos', 'fb-branch-stock'); ?></span>
        </label>

        <div class="fbsm-bulk-btns">
            <button type="button" class="fbsm-btn fbsm-btn-danger" id="fbsm-bulk-disable" disabled>
                <span>🚫</span> <?php esc_html_e('Deshabilitar seleccionados', 'fb-branch-stock'); ?>
            </button>
            <button type="button" class="fbsm-btn fbsm-btn-success" id="fbsm-bulk-enable" disabled>
                <span>✅</span> <?php esc_html_e('Habilitar seleccionados', 'fb-branch-stock'); ?>
            </button>
        </div>
    </div>

    <!-- Lista de productos -->
    <div class="fbsm-products-container">
        <div class="fbsm-products-grid" id="fbsm-products-list">
            <div class="fbsm-loading">
                <span class="fbsm-spinner"></span>
                <span><?php esc_html_e('Cargando productos...', 'fb-branch-stock'); ?></span>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="fbsm-stats">
        <div class="fbsm-stat-item">
            <span class="fbsm-stat-value" id="fbsm-total-products">0</span>
            <span class="fbsm-stat-label"><?php esc_html_e('Total', 'fb-branch-stock'); ?></span>
        </div>
        <div class="fbsm-stat-item fbsm-stat-available">
            <span class="fbsm-stat-value" id="fbsm-available-products">0</span>
            <span class="fbsm-stat-label"><?php esc_html_e('Disponibles', 'fb-branch-stock'); ?></span>
        </div>
        <div class="fbsm-stat-item fbsm-stat-unavailable">
            <span class="fbsm-stat-value" id="fbsm-unavailable-products">0</span>
            <span class="fbsm-stat-label"><?php esc_html_e('Agotados', 'fb-branch-stock'); ?></span>
        </div>
    </div>

</div>

<!-- Modal para deshabilitación temporal -->
<div class="fbsm-modal" id="fbsm-disable-modal">
    <div class="fbsm-modal-overlay"></div>
    <div class="fbsm-modal-content">
        <div class="fbsm-modal-header">
            <h3><?php esc_html_e('Deshabilitar producto', 'fb-branch-stock'); ?></h3>
            <button type="button" class="fbsm-modal-close">&times;</button>
        </div>
        <div class="fbsm-modal-body">
            <p class="fbsm-modal-product-name" id="fbsm-modal-product-name"></p>

            <div class="fbsm-disable-options">
                <label class="fbsm-radio-option">
                    <input type="radio" name="disable_type" value="indefinite" checked>
                    <span class="fbsm-radio-label">
                        <strong><?php esc_html_e('Indefinido', 'fb-branch-stock'); ?></strong>
                        <small><?php esc_html_e('Hasta que lo reactive manualmente', 'fb-branch-stock'); ?></small>
                    </span>
                </label>

                <label class="fbsm-radio-option">
                    <input type="radio" name="disable_type" value="end_of_day">
                    <span class="fbsm-radio-label">
                        <strong><?php esc_html_e('Resto del día', 'fb-branch-stock'); ?></strong>
                        <small><?php esc_html_e('Se reactiva automáticamente mañana', 'fb-branch-stock'); ?></small>
                    </span>
                </label>

                <label class="fbsm-radio-option">
                    <input type="radio" name="disable_type" value="temporary">
                    <span class="fbsm-radio-label">
                        <strong><?php esc_html_e('Temporal', 'fb-branch-stock'); ?></strong>
                        <small><?php esc_html_e('Especificar hora de reactivación', 'fb-branch-stock'); ?></small>
                    </span>
                </label>

                <div class="fbsm-time-picker" id="fbsm-time-picker" style="display: none;">
                    <label><?php esc_html_e('Reactivar a las:', 'fb-branch-stock'); ?></label>
                    <input type="time" id="fbsm-reactivate-time" value="">
                </div>
            </div>
        </div>
        <div class="fbsm-modal-footer">
            <button type="button" class="fbsm-btn fbsm-btn-secondary fbsm-modal-cancel">
                <?php esc_html_e('Cancelar', 'fb-branch-stock'); ?>
            </button>
            <button type="button" class="fbsm-btn fbsm-btn-danger" id="fbsm-confirm-disable">
                <?php esc_html_e('Deshabilitar', 'fb-branch-stock'); ?>
            </button>
        </div>
        <input type="hidden" id="fbsm-modal-product-id" value="">
    </div>
</div>

<!-- Toast notifications -->
<div class="fbsm-toast-container" id="fbsm-toast-container"></div>
