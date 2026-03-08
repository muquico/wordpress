<?php
/**
 * Template: Panel completo de gestión de stock (para página independiente)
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

// Verificar integración con modal de horarios
$muqui_locations = function_exists('muqui_get_locations_data') ? muqui_get_locations_data() : [];
$branch_mapping = [];
foreach ($muqui_locations as $index => $loc) {
    $branch_mapping[$loc['selector_name']] = $index;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo esc_html__('Gestión de Stock', 'fb-branch-stock'); ?> - <?php echo esc_html($branch_name); ?></title>
    <?php wp_head(); ?>
</head>
<body class="fbsm-standalone-panel">

<div class="fbsm-full-panel" id="fbsm-full-panel">
    <!-- Header Principal -->
    <header class="fbsm-main-header">
        <div class="fbsm-header-left">
            <h1>
                <span class="fbsm-logo">📦</span>
                <?php esc_html_e('Stock Manager', 'fb-branch-stock'); ?>
            </h1>
            <div class="fbsm-branch-info">
                <span class="fbsm-branch-icon">🏪</span>
                <span class="fbsm-branch-label"><?php echo esc_html($branch_name); ?></span>
            </div>
        </div>
        <div class="fbsm-header-right">
            <span class="fbsm-time" id="fbsm-current-time"></span>
            <a href="<?php echo esc_url(home_url()); ?>" class="fbsm-back-btn">
                ← <?php esc_html_e('Volver', 'fb-branch-stock'); ?>
            </a>
        </div>
    </header>

    <!-- Sección de Panic Buttons -->
    <section class="fbsm-panic-section">
        <h2 class="fbsm-section-title">
            <span>🚨</span>
            <?php esc_html_e('Control de Servicios', 'fb-branch-stock'); ?>
        </h2>

        <div class="fbsm-panic-grid">
            <!-- Domicilios -->
            <div class="fbsm-panic-card" data-service="delivery">
                <div class="fbsm-panic-icon">🛵</div>
                <div class="fbsm-panic-info">
                    <h3><?php esc_html_e('Domicilios', 'fb-branch-stock'); ?></h3>
                    <p class="fbsm-panic-description"><?php esc_html_e('Pedidos a domicilio', 'fb-branch-stock'); ?></p>
                </div>
                <div class="fbsm-panic-switch">
                    <button
                        type="button"
                        class="fbsm-big-switch <?php echo ($branch_status['delivery']['status'] ?? 'open') === 'open' ? 'is-on' : 'is-off'; ?>"
                        data-service="delivery"
                        data-branch="<?php echo esc_attr($branch_id); ?>"
                        id="fbsm-switch-delivery"
                    >
                        <span class="fbsm-switch-track"></span>
                        <span class="fbsm-switch-thumb"></span>
                        <span class="fbsm-switch-status">
                            <?php echo ($branch_status['delivery']['status'] ?? 'open') === 'open'
                                ? __('ACTIVO', 'fb-branch-stock')
                                : __('CERRADO', 'fb-branch-stock'); ?>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Recoger en tienda -->
            <div class="fbsm-panic-card" data-service="pickup">
                <div class="fbsm-panic-icon">🏃</div>
                <div class="fbsm-panic-info">
                    <h3><?php esc_html_e('Recoger', 'fb-branch-stock'); ?></h3>
                    <p class="fbsm-panic-description"><?php esc_html_e('Pedidos para recoger', 'fb-branch-stock'); ?></p>
                </div>
                <div class="fbsm-panic-switch">
                    <button
                        type="button"
                        class="fbsm-big-switch <?php echo ($branch_status['pickup']['status'] ?? 'open') === 'open' ? 'is-on' : 'is-off'; ?>"
                        data-service="pickup"
                        data-branch="<?php echo esc_attr($branch_id); ?>"
                        id="fbsm-switch-pickup"
                    >
                        <span class="fbsm-switch-track"></span>
                        <span class="fbsm-switch-thumb"></span>
                        <span class="fbsm-switch-status">
                            <?php echo ($branch_status['pickup']['status'] ?? 'open') === 'open'
                                ? __('ACTIVO', 'fb-branch-stock')
                                : __('CERRADO', 'fb-branch-stock'); ?>
                        </span>
                    </button>
                </div>
            </div>

            <!-- Botón de Emergencia -->
            <div class="fbsm-panic-card fbsm-panic-emergency">
                <div class="fbsm-panic-icon">⚠️</div>
                <div class="fbsm-panic-info">
                    <h3><?php esc_html_e('Cerrar Todo', 'fb-branch-stock'); ?></h3>
                    <p class="fbsm-panic-description"><?php esc_html_e('Cierra todos los servicios', 'fb-branch-stock'); ?></p>
                </div>
                <button
                    type="button"
                    class="fbsm-emergency-btn"
                    data-branch="<?php echo esc_attr($branch_id); ?>"
                    id="fbsm-emergency-close"
                >
                    <?php esc_html_e('CERRAR TIENDA', 'fb-branch-stock'); ?>
                </button>
            </div>
        </div>
    </section>

    <!-- Sección de Productos -->
    <section class="fbsm-products-section">
        <div class="fbsm-products-header">
            <h2 class="fbsm-section-title">
                <span>📦</span>
                <?php esc_html_e('Gestión de Productos', 'fb-branch-stock'); ?>
            </h2>

            <div class="fbsm-products-controls">
                <!-- Búsqueda -->
                <div class="fbsm-search-wrapper">
                    <input
                        type="text"
                        id="fbsm-product-search"
                        class="fbsm-input"
                        placeholder="<?php esc_attr_e('Buscar producto...', 'fb-branch-stock'); ?>"
                    >
                    <span class="fbsm-search-icon">🔍</span>
                </div>

                <!-- Filtro por categoría -->
                <select id="fbsm-category-filter" class="fbsm-select">
                    <option value=""><?php esc_html_e('Todas las categorías', 'fb-branch-stock'); ?></option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo esc_attr($cat->term_id); ?>">
                            <?php echo esc_html($cat->name); ?> (<?php echo esc_html($cat->count); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Filtro por estado - Chips modernos -->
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

                <!-- Actualizar -->
                <button type="button" class="fbsm-btn fbsm-btn-icon" id="fbsm-refresh-products">
                    🔄
                </button>
            </div>
        </div>

        <!-- Acciones masivas -->
        <div class="fbsm-bulk-bar">
            <label class="fbsm-checkbox-wrapper">
                <input type="checkbox" id="fbsm-select-all-products">
                <span><?php esc_html_e('Seleccionar todos', 'fb-branch-stock'); ?></span>
            </label>

            <div class="fbsm-bulk-actions">
                <button type="button" class="fbsm-btn fbsm-btn-danger fbsm-btn-sm" id="fbsm-bulk-disable" disabled>
                    🚫 <?php esc_html_e('Agotar seleccionados', 'fb-branch-stock'); ?>
                </button>
                <button type="button" class="fbsm-btn fbsm-btn-success fbsm-btn-sm" id="fbsm-bulk-enable" disabled>
                    ✅ <?php esc_html_e('Activar seleccionados', 'fb-branch-stock'); ?>
                </button>
            </div>

            <div class="fbsm-products-stats">
                <span class="fbsm-stat">
                    <strong id="fbsm-stat-total">0</strong> <?php esc_html_e('total', 'fb-branch-stock'); ?>
                </span>
                <span class="fbsm-stat fbsm-stat-green">
                    <strong id="fbsm-stat-available">0</strong> <?php esc_html_e('disponibles', 'fb-branch-stock'); ?>
                </span>
                <span class="fbsm-stat fbsm-stat-red">
                    <strong id="fbsm-stat-unavailable">0</strong> <?php esc_html_e('agotados', 'fb-branch-stock'); ?>
                </span>
            </div>
        </div>

        <!-- Grid de productos -->
        <div class="fbsm-products-grid" id="fbsm-products-grid">
            <div class="fbsm-loading">
                <div class="fbsm-spinner"></div>
                <span><?php esc_html_e('Cargando productos...', 'fb-branch-stock'); ?></span>
            </div>
        </div>
    </section>
</div>

<!-- Modal de confirmación -->
<div class="fbsm-modal-overlay" id="fbsm-modal-overlay">
    <div class="fbsm-modal" id="fbsm-modal">
        <div class="fbsm-modal-header">
            <h3 id="fbsm-modal-title"><?php esc_html_e('Confirmar acción', 'fb-branch-stock'); ?></h3>
            <button type="button" class="fbsm-modal-close" id="fbsm-modal-close">&times;</button>
        </div>
        <div class="fbsm-modal-body" id="fbsm-modal-body">
            <!-- Contenido dinámico -->
        </div>
        <div class="fbsm-modal-footer">
            <button type="button" class="fbsm-btn fbsm-btn-secondary" id="fbsm-modal-cancel">
                <?php esc_html_e('Cancelar', 'fb-branch-stock'); ?>
            </button>
            <button type="button" class="fbsm-btn fbsm-btn-primary" id="fbsm-modal-confirm">
                <?php esc_html_e('Confirmar', 'fb-branch-stock'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Toast container -->
<div class="fbsm-toast-container" id="fbsm-toast-container"></div>

<?php wp_footer(); ?>

<script>
// Reloj en tiempo real
function updateClock() {
    const now = new Date();
    const timeStr = now.toLocaleTimeString('es-CO', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    document.getElementById('fbsm-current-time').textContent = timeStr;
}
setInterval(updateClock, 1000);
updateClock();
</script>

</body>
</html>
