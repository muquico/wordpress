<?php
/**
 * Snippet ID: 4697
 * Title: Bloquear Paginas Menu Woocomerce
 * Status: publish
 * Exported from WPCode
 */

/**\n * Bloquea el acceso directo a las páginas individuales de productos de Foodbook (WooCommerce).\n * Redirige a los usuarios que intentan acceder a una página de 'single product' a la página del menú.\n */\nfunction fb_bloquear_acceso_producto_individual() {\n    // 1. Verifica si la página actual es una página de producto individual de WooCommerce.\n    if ( is_singular( 'product' ) ) {\n        \n        // 2. Define la URL de destino (la página del menú/tienda de Foodbook).\n        // *********************************************************************************\n        // ?? ATENCIÓN: DEBES CAMBIAR 'https://muqui.co/pedir/' por la URL REAL de tu página de pedidos/menú.\n        // *********************************************************************************\n        $url_destino = 'https://muqui.co/pedir/';\n\n        // 3. Ejecuta la redirección y termina el proceso.\n        wp_safe_redirect( $url_destino, 302 );\n        exit;\n    }\n}\n// Enganchamos la función a 'template_redirect' para que se ejecute antes de cargar la plantilla.\nadd_action( 'template_redirect', 'fb_bloquear_acceso_producto_individual' );
