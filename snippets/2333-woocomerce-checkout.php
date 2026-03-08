<?php
/**
 * Snippet ID: 2333
 * Title: Woocomerce Checkout
 * Status: publish
 * Exported from WPCode
 */

function custom_add_cart_data_to_js() {\n    ?>\n    <script type="text/javascript">\n        var cart_data = <?php echo json_encode(WC()->cart->get_cart()); ?>;\n        var cart_total = '<?php echo esc_js(WC()->cart->get_cart_total()); ?>';\n    </script>\n    <?php\n}\nadd_action('wp_footer', 'custom_add_cart_data_to_js');
