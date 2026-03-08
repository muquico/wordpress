<?php
/**
 * Snippet ID: 3604
 * Title: Redireccionar a Pedir Menu -Redirecionar Admin
 * Status: publish
 * Exported from WPCode
 */

// Obtiene la ruta de la solicitud actual\n$request_uri = $_SERVER['REQUEST_URI'];\n\n// Redirección 1: /menu ? https://muqui.co/pedir\nif ($request_uri === '/menu' || $request_uri === '/menu/') {\n    header("Location: https://muqui.co/pedir", true, 301);\n    exit();\n}\n\n// Redirección 2: /horarios ? https://muqui.co/ubicaciones\nif ($request_uri === '/horarios' || $request_uri === '/horarios/') {\n    header("Location: https://muqui.co/ubicaciones", true, 301);\n    exit();\n}\n\nadd_action('template_redirect', function () {\n    // Solo si el usuario no ha iniciado sesión\n    if (!is_user_logged_in()) {\n        // Verifica si estamos en la página /branch-manager/\n        if (stripos($_SERVER['REQUEST_URI'], '/branch-manager') !== false) {\n            // Redirige a /admin/\n            wp_redirect(home_url('/admin/'));\n            exit;\n        }\n    }\n});\n
