<?php
/**
 * Script de Debug para FBSM Plugin
 *
 * INSTRUCCIONES:
 * 1. Subir este archivo al servidor en la carpeta del plugin
 * 2. Acceder vía: https://tu-sitio.com/wp-content/plugins/branch-stock-manager/debug-plugin.php
 * 3. Revisar los errores que se muestran
 */

// Activar display de errores
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h1>FBSM Plugin Debug</h1>";
echo "<hr>";

// Paso 1: Verificar WordPress
echo "<h2>1. Verificando carga de WordPress...</h2>";
$wp_load_path = '../../../wp-load.php';
if (file_exists($wp_load_path)) {
    echo "✓ wp-load.php encontrado<br>";
    require_once($wp_load_path);
    echo "✓ WordPress cargado correctamente<br>";
} else {
    die("✗ No se pudo encontrar wp-load.php");
}

// Paso 2: Verificar archivos del plugin
echo "<hr><h2>2. Verificando archivos del plugin...</h2>";
$files_to_check = [
    'branch-stock-manager.php',
    'includes/class-product-manager.php',
    'includes/class-branch-status.php',
    'includes/class-frontend-display.php',
    'includes/class-muqui-integration.php',
    'templates/floating-panel.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✓ {$file} existe<br>";
    } else {
        echo "✗ {$file} NO EXISTE<br>";
    }
}

// Paso 3: Intentar cargar el plugin principal
echo "<hr><h2>3. Intentando cargar el plugin...</h2>";
try {
    require_once('branch-stock-manager.php');
    echo "✓ Plugin cargado sin errores de sintaxis<br>";
} catch (Exception $e) {
    echo "✗ ERROR al cargar plugin: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Paso 4: Verificar clase principal
echo "<hr><h2>4. Verificando clase principal...</h2>";
if (class_exists('FoodBook_Branch_Stock_Manager')) {
    echo "✓ Clase FoodBook_Branch_Stock_Manager existe<br>";

    try {
        $instance = FoodBook_Branch_Stock_Manager::get_instance();
        echo "✓ Instancia creada correctamente<br>";
    } catch (Exception $e) {
        echo "✗ ERROR al crear instancia: " . $e->getMessage() . "<br>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
} else {
    echo "✗ Clase FoodBook_Branch_Stock_Manager NO EXISTE<br>";
}

// Paso 5: Verificar clases dependientes
echo "<hr><h2>5. Verificando clases dependientes...</h2>";
$classes_to_check = [
    'FBSM_Product_Manager',
    'FBSM_Branch_Status',
    'FBSM_Frontend_Display',
    'FBSM_Muqui_Integration'
];

foreach ($classes_to_check as $class) {
    if (class_exists($class)) {
        echo "✓ {$class} existe<br>";
    } else {
        echo "✗ {$class} NO EXISTE<br>";
    }
}

// Paso 6: Verificar usuario y permisos
echo "<hr><h2>6. Verificando usuario actual...</h2>";
if (is_user_logged_in()) {
    $user = wp_get_current_user();
    echo "✓ Usuario logueado: {$user->user_login}<br>";
    echo "Roles: " . implode(', ', $user->roles) . "<br>";

    if (current_user_can('manage_branch_stock')) {
        echo "✓ Usuario tiene permiso 'manage_branch_stock'<br>";
    } else {
        echo "✗ Usuario NO tiene permiso 'manage_branch_stock'<br>";
    }
} else {
    echo "✗ Usuario NO está logueado<br>";
}

// Paso 7: Verificar función foodbook_page_permission
echo "<hr><h2>7. Verificando función foodbook_page_permission...</h2>";
if (function_exists('foodbook_page_permission')) {
    echo "✓ Función foodbook_page_permission existe<br>";

    // Simular la llamada pero sin hacer redirect
    echo "Probando función (sin redirect)...<br>";
    if (is_user_logged_in()) {
        $user = wp_get_current_user();
        if (user_can($user, 'manage_options')) {
            echo "✓ Usuario es administrador - pasaría verificación<br>";
        } else {
            $roles = $user->roles;
            if (in_array('branch_manager', $roles, true)) {
                echo "✓ Usuario tiene rol 'branch_manager' - pasaría verificación<br>";
            } else {
                echo "✗ Usuario NO tiene rol 'branch_manager' - FALLARÍA verificación<br>";
                echo "Roles del usuario: " . implode(', ', $roles) . "<br>";
            }
        }
    }
} else {
    echo "✗ Función foodbook_page_permission NO EXISTE<br>";
}

// Paso 8: Verificar WooCommerce y OrderUtil
echo "<hr><h2>8. Verificando WooCommerce...</h2>";
if (class_exists('WooCommerce')) {
    echo "✓ WooCommerce está activo<br>";

    if (class_exists('Automattic\WooCommerce\Utilities\OrderUtil')) {
        echo "✓ OrderUtil existe<br>";
        try {
            $is_hpos = \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
            echo "HPOS habilitado: " . ($is_hpos ? 'Sí' : 'No') . "<br>";
        } catch (Exception $e) {
            echo "✗ ERROR al verificar HPOS: " . $e->getMessage() . "<br>";
        }
    } else {
        echo "⚠ OrderUtil NO existe (versión antigua de WooCommerce)<br>";
    }
} else {
    echo "✗ WooCommerce NO está activo<br>";
}

// Paso 9: Verificar hooks registrados
echo "<hr><h2>9. Verificando hooks registrados...</h2>";
global $wp_filter;
if (isset($wp_filter['foodbook_after_manager_content'])) {
    echo "✓ Hook 'foodbook_after_manager_content' registrado<br>";
    $callbacks = $wp_filter['foodbook_after_manager_content']->callbacks;
    echo "Callbacks registrados: <pre>" . print_r($callbacks, true) . "</pre>";
} else {
    echo "✗ Hook 'foodbook_after_manager_content' NO registrado<br>";
}

echo "<hr><h2>Debug completado</h2>";
echo "<p>Si todos los checks son ✓, el problema podría ser:</p>";
echo "<ul>";
echo "<li>Conflicto con otro plugin</li>";
echo "<li>Problema de permisos de archivo en el servidor</li>";
echo "<li>Cache de OPcache/server</li>";
echo "<li>Error en tiempo de ejecución que no se captura aquí</li>";
echo "</ul>";
