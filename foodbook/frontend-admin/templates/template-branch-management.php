<?php
namespace FoodBook;
/**
 *
 * @package     FoodBook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 */

// Forzar recarga de class-components.php (evita problemas de cache de OPcache)
if (\function_exists('opcache_invalidate')) {
    \opcache_invalidate(__DIR__ . '/../../inc/class-components.php', true);
}

\foodbook_page_permission('branch_manager');
if (!\wp_is_block_theme()) {
    \wp_head();
} else {
    \wp_head();
    echo \do_blocks('<!-- wp:template-part {"slug":"header"} /-->');
}

$Components = new \FoodBook\Components();

// User data for sidebar
$current_user = \wp_get_current_user();
$user_avatar = \get_avatar_url($current_user->ID, ['size' => 80]);
$options = \get_option('foodbook_options');
$admin_page = !empty($options['admin']) ? $options['admin'] : 'admin';
$redirectUrl = \home_url($admin_page);
$user_role = !empty($current_user->roles) ? $current_user->roles[0] : '';

// Branch status data for panic buttons (if FBSM is active)
$fbsm_active = \class_exists('FoodBook_Branch_Stock_Manager') && \class_exists('FBSM_Branch_Status');
$branch_id = 0;
$branch_name = '';
$branch_status = ['delivery' => ['status' => 'open'], 'pickup' => ['status' => 'open']];
if ($fbsm_active) {
    $manager_instance = \FoodBook_Branch_Stock_Manager::get_instance();
    if ($manager_instance) {
        $branch_id = $manager_instance->get_current_user_branch_id();
        $branch_name = $branch_id ? \get_the_title($branch_id) : '';
        $branch_status = \FBSM_Branch_Status::get_branch_status($branch_id);
    }
}
$delivery_closed = ($branch_status['delivery']['status'] ?? 'open') === 'closed';
$pickup_closed = ($branch_status['pickup']['status'] ?? 'open') === 'closed';
?>
<div class="fb__manager-admin-wrap">
    <!-- ============ SIDEBAR ============ -->
    <div class="fb__manager-admin-sidebar is-collapsed" id="fb-sidebar">
        <!-- Logo -->
        <div id="pos-logo">
            <?php
            $pos_logo = \foodbook_getOptionData('pos_logo');
            if ($pos_logo) {
                echo '<img src="' . \esc_url($pos_logo) . '" alt="POS Logo" />';
            } elseif (\has_custom_logo()) {
                \the_custom_logo();
            } else {
                $site_icon = \get_site_icon_url(128);
                if ($site_icon) {
                    echo '<img src="' . \esc_url($site_icon) . '" alt="' . \esc_attr(\get_bloginfo('name')) . '" />';
                } else {
                    echo '<span class="pos-logo-text">' . \esc_html(\get_bloginfo('name')) . '</span>';
                }
            }
            ?>
        </div>

        <!-- Toggle Button -->
        <button type="button" class="sidebar-toggle-btn" id="sidebar-toggle" title="Expandir menú">
            <svg class="sidebar-toggle-icon sidebar-toggle-expand" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 6 15 12 9 18"></polyline></svg>
            <svg class="sidebar-toggle-icon sidebar-toggle-collapse" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>

        <!-- Navigation Tabs -->
        <nav class="sidebar-nav">
            <a href="#" class="sidebar-nav-item active" data-tab="orders" title="<?php \esc_attr_e('Pedidos', 'foodbook'); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <span class="sidebar-nav-label"><?php \esc_html_e('Pedidos', 'foodbook'); ?></span>
            </a>
            <?php if ($fbsm_active): ?>
            <a href="#" class="sidebar-nav-item" data-tab="stock" title="<?php echo \esc_attr($branch_name ? $branch_name : __('Productos', 'foodbook')); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <span class="sidebar-nav-label"><?php echo \esc_html($branch_name ? $branch_name : __('Productos', 'foodbook')); ?></span>
                <span class="sidebar-nav-badge" id="sidebar-stock-badge"></span>
            </a>
            <?php endif; ?>
        </nav>

        <!-- Spacer pushes bottom section down -->
        <div class="sidebar-spacer"></div>

        <?php if ($fbsm_active): ?>
        <!-- Panic Buttons -->
        <div class="sidebar-panic-section">
            <div class="sidebar-panic-title">
                <div class="sidebar-panic-info-icon">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <div class="sidebar-panic-tooltip">
                        <?php \esc_html_e('Usa estos botones para activar o desactivar rápidamente los servicios de domicilio y pickup', 'foodbook'); ?>
                    </div>
                </div>
                <span class="sidebar-panic-title-text"><?php \esc_html_e('Control Rápido', 'foodbook'); ?></span>
            </div>
            <div class="sidebar-panic-buttons">
                <button type="button"
                    class="sidebar-panic-btn <?php echo $delivery_closed ? 'is-closed' : 'is-open'; ?>"
                    data-service="delivery"
                    data-branch="<?php echo \esc_attr($branch_id); ?>"
                    title="<?php \esc_attr_e('Apagar/Encender servicio de domicilios', 'foodbook'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="19" cy="17" r="2"></circle><circle cx="5" cy="17" r="2"></circle><path d="M13 5h3l3 5h-6z"></path><path d="M3 17h2V9h8l4 8H7"></path></svg>
                    <span class="sidebar-panic-label"><?php \esc_html_e('Domicilios', 'foodbook'); ?></span>
                    <span class="sidebar-panic-status"><?php echo $delivery_closed ? 'CERRADO' : 'ABIERTO'; ?></span>
                </button>
                <button type="button"
                    class="sidebar-panic-btn <?php echo $pickup_closed ? 'is-closed' : 'is-open'; ?>"
                    data-service="pickup"
                    data-branch="<?php echo \esc_attr($branch_id); ?>"
                    title="<?php \esc_attr_e('Apagar/Encender servicio de pickup', 'foodbook'); ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                    <span class="sidebar-panic-label"><?php \esc_html_e('Pickup', 'foodbook'); ?></span>
                    <span class="sidebar-panic-status"><?php echo $pickup_closed ? 'CERRADO' : 'ABIERTO'; ?></span>
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- User Profile -->
        <div class="sidebar-user-profile">
            <div class="sidebar-user-avatar" title="<?php echo \esc_attr($current_user->display_name); ?>">
                <img src="<?php echo \esc_url($user_avatar); ?>" alt="<?php echo \esc_attr($current_user->display_name); ?>" />
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?php echo \esc_html($current_user->display_name); ?></div>
                <div class="sidebar-user-role"><?php echo \esc_html(\ucfirst(\str_replace('_', ' ', $user_role))); ?></div>
            </div>
            <a href="<?php echo \esc_url(\wp_logout_url($redirectUrl)); ?>" class="sidebar-logout-btn" title="<?php \esc_attr_e('Cerrar sesión', 'foodbook'); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
    </div>

    <!-- ============ STOCK MANAGER SLIDE-IN PANEL ============ -->
    <?php if ($fbsm_active): ?>
    <div class="fbsm-integrated-panel" id="fbsm-integrated-panel">
        <div class="fbsm-panel-header">
            <button type="button" class="fbsm-panel-back" id="fbsm-panel-back">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
                <?php \esc_html_e('Volver a Pedidos', 'foodbook'); ?>
            </button>
            <h3 class="fbsm-panel-title">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                    <line x1="12" y1="22.08" x2="12" y2="12"></line>
                </svg>
                <?php \esc_html_e('Gestión de Productos', 'foodbook'); ?>
                <?php if ($branch_name): ?>
                    <span class="fbsm-panel-branch">— <?php echo \esc_html($branch_name); ?></span>
                <?php endif; ?>
            </h3>
        </div>

        <!-- Search -->
        <div class="fbsm-panel-search">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>
            <input type="text" id="fbsm-panel-search" placeholder="<?php \esc_attr_e('Buscar producto...', 'foodbook'); ?>">
        </div>

        <!-- Status Filter Chips -->
        <div class="fbsm-status-chips fbsm-panel-chips" role="group" aria-label="<?php \esc_attr_e('Filtrar por estatus', 'foodbook'); ?>">
            <button type="button" class="fbsm-chip fbsm-chip-all active" data-status="" id="fbsm-panel-chip-all">
                <?php \esc_html_e('Todos', 'foodbook'); ?>
            </button>
            <button type="button" class="fbsm-chip fbsm-chip-active" data-status="available" id="fbsm-panel-chip-active">
                <span class="fbsm-chip-dot"></span>
                <?php \esc_html_e('Disponible', 'foodbook'); ?>
                <span class="fbsm-chip-count" id="fbsm-panel-chip-count-active"></span>
            </button>
            <button type="button" class="fbsm-chip fbsm-chip-inactive" data-status="unavailable" id="fbsm-panel-chip-inactive">
                <span class="fbsm-chip-dot"></span>
                <?php \esc_html_e('Agotado', 'foodbook'); ?>
                <span class="fbsm-chip-count" id="fbsm-panel-chip-count-inactive"></span>
            </button>
        </div>

        <!-- Products list -->
        <div class="fbsm-panel-products" id="fbsm-panel-products">
            <div class="fbsm-panel-loading">
                <span class="fbsm-spinner-small"></span>
                <?php \esc_html_e('Cargando productos...', 'foodbook'); ?>
            </div>
        </div>

        <!-- Footer stats -->
        <div class="fbsm-panel-footer">
            <span class="fbsm-panel-stat fbsm-stat-ok">
                <strong id="fbsm-panel-available">0</strong> <?php \esc_html_e('disponibles', 'foodbook'); ?>
            </span>
            <span class="fbsm-panel-stat fbsm-stat-off">
                <strong id="fbsm-panel-unavailable">0</strong> <?php \esc_html_e('agotados', 'foodbook'); ?>
            </span>
        </div>
    </div>
    <?php endif; ?>

    <!-- ============ MAIN CONTENT ============ -->
    <div class="fb__manager-admin-content" id="fb-main-content">
        <?php $Components->manager_page_topbar(\esc_html__('Branch Manager', 'foodbook'), 'branch'); ?>
        <div class="fb_manager_admin_content">
            <div class="fb_col_12">
                <?php $Components->filter_area(); ?>
            </div>
            <div class="fb_col_12 foodbook-manager-data">
                <?php
                $obj = new \FoodBook\Admin_Sub_Menu_Templates();
                $obj->branch_order_manage();
                ?>
            </div>
        </div>
    </div>
</div>
<?php
// Hook para que plugins inyecten contenido
\do_action('foodbook_after_manager_content');

if (!\wp_is_block_theme()) {
    \wp_footer();
} else {
    echo \do_blocks('<!-- wp:template-part {"slug":"footer"} /-->');
    \wp_footer();
}