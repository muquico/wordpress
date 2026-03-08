<?php
/**
 *
 * @package     FoodBook
 * @author      ThemeLooks
 * @copyright   2020 ThemeLooks
 * @license     GPL-2.0-or-later
 *
 */

foodbook_page_permission('delivery_boy');
if (!wp_is_block_theme()) {
    wp_head();
} else {
    wp_head();
    echo do_blocks('<!-- wp:template-part {"slug":"header"} /-->');
}

$Components = new \Foodbook\Components();
?>

<div class="fb__manager-admin-wrap">
    <!-- Sidebar --->
    <div class="fb__manager-admin-sidebar">
        <div id="pos-logo">
            <?php
            $pos_logo = foodbook_getOptionData('pos_logo');
            if ($pos_logo) {
                echo '<img src="' . esc_url($pos_logo) . '" alt="POS Logo" />';
            } else {
                echo 'LOGO';
            }
            ?>
        </div>
        <div class="pos-menu-section">
            <div id="new-order" class="pos-menu-item selected">
                <a href="#">
                    <?php esc_html_e('Pedidos', 'foodbook'); ?>
                </a>
            </div>
        </div>

        <!-- User Profile Block -->
        <?php
        $current_user = wp_get_current_user();
        $user_avatar = get_avatar_url($current_user->ID, ['size' => 80]);
        $options = get_option('foodbook_options');
        $admin_page = !empty($options['admin']) ? $options['admin'] : 'admin';
        $redirectUrl = home_url($admin_page);
        ?>
        <div class="sidebar-user-profile">
            <div class="sidebar-user-avatar">
                <img src="<?php echo esc_url($user_avatar); ?>" alt="<?php echo esc_attr($current_user->display_name); ?>" />
            </div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?php echo esc_html($current_user->display_name); ?></div>
                <div class="sidebar-user-role"><?php
                    $role = !empty($current_user->roles) ? $current_user->roles[0] : '';
                    echo esc_html(ucfirst(str_replace('_', ' ', $role)));
                ?></div>
            </div>
            <a href="<?php echo esc_url(wp_logout_url($redirectUrl)); ?>" class="sidebar-logout-btn" title="<?php esc_attr_e('Cerrar sesión', 'foodbook'); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span><?php esc_html_e('Cerrar sesión', 'foodbook'); ?></span>
            </a>
        </div>
    </div>
    <!-- Content--->
    <div class="fb__manager-admin-content">

        <?php $Components->manager_page_topbar(esc_html__('Delivery Admin', 'foodbook'), 'delivery'); ?>

        <div class="fb_manager_admin_content">

            <div class="fb_col_12">
                <?php $Components->filter_area(); ?>
            </div>
            <div class="fb_col_12 foodbook-manager-data">
                <?php
                $obj = new \FoodBook\Admin_Sub_Menu_Templates();
                $obj->delivery_order_manage();
                ?>
            </div>

        </div>

    </div>

</div>

<?php
if (!wp_is_block_theme()) {
    wp_footer();
} else {
    echo do_blocks('<!-- wp:template-part {"slug":"footer"} /-->');
    wp_footer();

}