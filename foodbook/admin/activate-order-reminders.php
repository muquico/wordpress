<?php
/**
 * Manual activation script for Order Reminders
 * 
 * Run this file once to create the order reminders table
 * Access via: /wp-admin/admin.php?page=foodbook-activate-reminders
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Add admin menu item
add_action('admin_menu', function() {
    add_submenu_page(
        null, // Hidden from menu
        'Activate Order Reminders',
        'Activate Order Reminders',
        'manage_options',
        'foodbook-activate-reminders',
        'foodbook_activate_reminders_page'
    );
});

function foodbook_activate_reminders_page() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized access');
    }

    echo '<div class="wrap">';
    echo '<h1>FoodBook - Activar Sistema de Recordatorios</h1>';

    if (isset($_POST['activate_reminders']) && check_admin_referer('foodbook_activate_reminders')) {
        require_once FOODBOOK_DIR_INC . 'class-order-reminders-db.php';
        \FoodBook\Order_Reminders_DB::create_table();
        
        echo '<div class="notice notice-success"><p><strong>✓ Tabla de recordatorios creada exitosamente!</strong></p></div>';
        echo '<p>El sistema de recordatorios de pedidos está ahora activo.</p>';
    } else {
        echo '<div class="notice notice-info"><p>Este script creará la tabla necesaria para el sistema de recordatorios de pedidos.</p></div>';
        echo '<form method="post">';
        wp_nonce_field('foodbook_activate_reminders');
        echo '<p><button type="submit" name="activate_reminders" class="button button-primary">Crear Tabla de Recordatorios</button></p>';
        echo '</form>';
    }

    echo '</div>';
}
