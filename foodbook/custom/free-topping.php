/**
 * ✅ PROMOCIÓN TOPPINGS GRATIS - VERSIÓN CON BADGE EN TAMAÑO GRANDE
 * 
 * CARACTERÍSTICAS:
 * ✅ Badge "PROMO" en opción de tamaño Grande (solo Ma-Mi)
 * ✅ Badge en modal del producto
 * ✅ Precio tachado en modal (antes/después)
 * ✅ Badge en carrito
 * ✅ Badge en checkout
 * ✅ Línea de descuento en checkout (SIN DUPLICAR)
 * ✅ Descuento del topping más barato
 * 
 * DÍAS ACTIVOS: Martes, Miércoles
 */

// ============================================
// 1. CSS
// ============================================
add_action('wp_head', function() {
    ?>
    <style>
    /* Badge PROMO en opción de tamaño Grande */
    .fb-size-promo-badge {
        background: linear-gradient(135deg, #004AFF 0%, #0545c6 100%);
        color: white;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        margin-left: 6px;
        display: inline-block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.4);
        animation: glow-promo 2s ease-in-out infinite;
        vertical-align: middle;
    }
    
    @keyframes glow-promo {
        0%, 100% { 
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4),
                        0 0 0 0 rgba(16, 185, 129, 0);
        }
        50% { 
            box-shadow: 0 2px 12px rgba(16, 185, 129, 0.6),
                        0 0 15px 2px rgba(16, 185, 129, 0.3);
        }
    }
    
    /* Badge Modal Toppings */
    [data-promo-badge="topping"] {
        background: #004AFF;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 8px;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        animation: pulse-promo 2s ease-in-out infinite;
    }
    
    @keyframes pulse-promo {
        0%, 100% { box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3); }
        50% { box-shadow: 0 2px 12px rgba(16, 185, 129, 0.6); }
    }
    
    /* Precio Tachado en Modal */
    #fb-promo-price-wrapper {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        margin-left: 8px !important;
    }
    
    #fb-promo-price-original {
        text-decoration: line-through !important;
        color: #dc2626 !important;
        font-size: 0.95em !important;
        opacity: 0.8 !important;
    }
    
    #fb-promo-price-discount {
        color: #10b981 !important;
        font-weight: 700 !important;
        font-size: 1.1em !important;
    }
    
    /* Badge Carrito */
    .fb-topping-badge-cart {
        background: #10b981;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        margin-left: 8px;
        display: inline-block;
        font-weight: 600;
    }
    
    /* Badge Checkout */
    .fb-promo-badge-checkout {
        background: #10b981;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        margin-right: 8px;
        display: inline-block;
        font-weight: 600;
    }
    </style>
    <?php
});

// ============================================
// 2. JS - Badge PROMO en Tamaño Grande + Resto
// ============================================
add_action('wp_footer', function() {
    if (is_admin()) return;
    
    $today = date('w');
    if (!in_array($today, [2, 3])) return;
    
    ?>
    <script>
    (function() {
        
        // ========================================
        // NUEVO: Badge PROMO en opción Grande
        // ========================================
        function addSizePromoBadge() {
            // Buscar todos los labels de radio buttons
            var labels = document.querySelectorAll('label');
            
            for (var i = 0; i < labels.length; i++) {
                var label = labels[i];
                var text = (label.textContent || '').toLowerCase();
                
                // Si el label contiene "grande" o "large"
                if (text.includes('grande') || text.includes('large')) {
                    
                    // Evitar duplicación
                    if (label.querySelector('.fb-size-promo-badge')) {
                        continue;
                    }
                    
                    // Crear badge
                    var badge = document.createElement('span');
                    badge.className = 'fb-size-promo-badge';
                    badge.textContent = '🔥 Promo';
                    
                    // Agregarlo al label
                    label.appendChild(badge);
                }
            }
        }
        
        // ========================================
        // Funciones originales (sin cambios)
        // ========================================
        function isLargeSize() {
            var radios = document.querySelectorAll('input[type="radio"]:checked');
            for (var i = 0; i < radios.length; i++) {
                var val = (radios[i].value || '').toLowerCase();
                if (val.includes('grande') || val.includes('large')) {
                    return true;
                }
            }
            return false;
        }
        
        function findToppingTitle() {
            var labels = document.querySelectorAll('.input_list_title, .fb_input_label, label, h4, h5');
            for (var i = 0; i < labels.length; i++) {
                var text = (labels[i].textContent || '').toLowerCase();
                if (text.includes('topping') || text.includes('adicional')) {
                    return labels[i];
                }
            }
            return null;
        }
        
        function getSelectedToppings() {
            var checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
            var prices = [];
            
            for (var i = 0; i < checkboxes.length; i++) {
                var price = parseFloat(checkboxes[i].getAttribute('data-price') || checkboxes[i].value || 0);
                if (price > 0) {
                    prices.push(price);
                }
            }
            
            return prices;
        }
        
        function formatPrice(num) {
            return '$ ' + num.toLocaleString('es-CO');
        }
        
        function updatePriceDisplay() {
            var priceEl = document.querySelector('.fb_total_Price') || 
                          document.querySelector('[data-item-price]');
            
            if (!priceEl) return;
            
            var isLarge = isLargeSize();
            var toppingPrices = getSelectedToppings();
            
            // Limpiar wrapper previo
            var oldWrapper = document.getElementById('fb-promo-price-wrapper');
            if (oldWrapper) oldWrapper.remove();
            
            // Si no es grande o no hay toppings, mostrar precio normal
            if (!isLarge || toppingPrices.length === 0) {
                priceEl.style.display = '';
                return;
            }
            
            // Calcular descuento
            var basePrice = parseFloat(priceEl.getAttribute('data-item-price') || 0);
            var totalToppings = toppingPrices.reduce(function(a, b) { return a + b; }, 0);
            var minTopping = Math.min.apply(null, toppingPrices);
            
            var originalTotal = basePrice + totalToppings;
            var discountedTotal = originalTotal - minTopping;
            
            // Crear wrapper con precios
            var wrapper = document.createElement('span');
            wrapper.id = 'fb-promo-price-wrapper';
            wrapper.innerHTML = 
                '<span id="fb-promo-price-original">' + formatPrice(originalTotal) + '</span>' +
                '<span id="fb-promo-price-discount">' + formatPrice(discountedTotal) + '</span>';
            
            // Ocultar precio original y mostrar wrapper
            priceEl.style.display = 'none';
            if (priceEl.parentNode) {
                priceEl.parentNode.insertBefore(wrapper, priceEl.nextSibling);
            }
        }
        
        function manageBadge() {
            var toppingTitle = findToppingTitle();
            if (!toppingTitle) return;
            
            var existingBadge = toppingTitle.querySelector('[data-promo-badge="topping"]');
            var shouldShow = isLargeSize();
            
            if (shouldShow && !existingBadge) {
                var badge = document.createElement('span');
                badge.setAttribute('data-promo-badge', 'topping');
                badge.textContent = '🎉 1 Gratis';
                toppingTitle.appendChild(badge);
            } else if (!shouldShow && existingBadge) {
                existingBadge.remove();
            }
        }
        
        function updateAll() {
            addSizePromoBadge(); // ✅ NUEVO: Agregar badge a opción Grande
            manageBadge();
            updatePriceDisplay();
        }
        
        // Ejecutar cada 500ms (captura cambios de modal)
        setInterval(updateAll, 500);
        setTimeout(updateAll, 300);
        
        // Escuchar cambios en checkboxes y radios
        document.addEventListener('change', function(e) {
            if (e.target.type === 'checkbox' || e.target.type === 'radio') {
                setTimeout(updateAll, 100);
            }
        });
        
    })();
    </script>
    <?php
}, 999);

// ============================================
// 3. FUNCIÓN HELPER: Parsear Precio
// ============================================
function fb_parse_topping_prices($extra_options_text) {
    if (empty($extra_options_text)) return [];
    
    $prices = [];
    $parts = explode('|', $extra_options_text);
    
    foreach ($parts as $part) {
        // Buscar patrón: "Nombre : $ 3.000" o "Nombre +$3.000"
        if (preg_match('/[:+]\s*\$?\s*([\d\.,]+)/', $part, $matches)) {
            $clean = str_replace(['.', ','], ['', '.'], $matches[1]);
            $price = floatval($clean);
            
            if ($price > 0) {
                $prices[] = $price;
            }
        }
    }
    
    return $prices;
}

// ============================================
// 4. DESCUENTO EN CARRITO
// ============================================
add_action('woocommerce_cart_calculate_fees', function() {
    if (is_admin()) return;
    
    $today = date('w');
    if (!in_array($today, [2, 3])) return;
    
    $total_discount = 0;
    $promo_items = 0;
    
    foreach (WC()->cart->get_cart() as $cart_item) {
        
        // Verificar tamaño GRANDE
        $size = null;
        
        if (isset($cart_item['variation']) && is_array($cart_item['variation'])) {
            foreach ($cart_item['variation'] as $key => $value) {
                if (stripos($key, 'tamano') !== false || stripos($key, 'size') !== false) {
                    $size = strtolower(trim($value));
                    break;
                }
            }
        }
        
        if (!$size || $size !== 'grande') {
            continue;
        }
        
        // Parsear precios desde extra_options
        $extra_options_text = isset($cart_item['extra_options']) 
            ? $cart_item['extra_options'] 
            : '';
        
        $topping_prices = fb_parse_topping_prices($extra_options_text);
        
        if (empty($topping_prices)) {
            continue;
        }
        
        // Descontar el topping MÁS BARATO
        $min_price = min($topping_prices);
        $discount = $min_price * $cart_item['quantity'];
        
        $total_discount += $discount;
        $promo_items++;
    }
    
    if ($total_discount > 0) {
        WC()->cart->add_fee(
            sprintf(__('🎉 Promoción: 1 Topping Gratis (%d bebidas)', 'woocommerce'), $promo_items),
            -$total_discount
        );
    }
}, 10);

// ============================================
// 5. Badge en Carrito
// ============================================
add_filter('woocommerce_cart_item_name', function($name, $cart_item, $cart_item_key) {
    $today = date('w');
    if (!in_array($today, [2, 3])) return $name;
    
    // Verificar tamaño
    $size = null;
    if (isset($cart_item['variation']) && is_array($cart_item['variation'])) {
        foreach ($cart_item['variation'] as $key => $value) {
            if (stripos($key, 'tamano') !== false) {
                $size = strtolower(trim($value));
                break;
            }
        }
    }
    
    if (!$size || $size !== 'grande') return $name;
    
    // Verificar toppings
    $extra_options = isset($cart_item['extra_options']) ? $cart_item['extra_options'] : '';
    $topping_prices = fb_parse_topping_prices($extra_options);
    
    if (empty($topping_prices)) return $name;
    
    return '<span class="fb-topping-badge-cart">🎉 1 Topping Gratis</span> ' . $name;
}, 10, 3);

// ============================================
// 6. Badge en Checkout
// ============================================
add_filter('woocommerce_order_item_name', function($name, $item, $is_visible) {
    $today = date('w');
    if (!in_array($today, [2, 3])) return $name;
    
    // Buscar tamaño
    $size = null;
    $variation_data = $item->get_formatted_meta_data('_');
    foreach ($variation_data as $meta) {
        if (stripos($meta->key, 'tamano') !== false) {
            $size = strtolower(trim($meta->value));
            break;
        }
    }
    
    if ($size !== 'grande') return $name;
    
    // Verificar toppings
    $extra_options = $item->get_meta('extra_options');
    $topping_prices = fb_parse_topping_prices($extra_options);
    
    if (empty($topping_prices)) return $name;
    
    return '<span class="fb-promo-badge-checkout">🎉 1 Topping Gratis</span> ' . $name;
}, 10, 3);

// ============================================
// 7. RESUMEN EN CHECKOUT (SIN DUPLICAR)
// ============================================
add_action('woocommerce_review_order_after_shipping', function() {
    $today = date('w');
    if (!in_array($today, [2, 3])) return;
    
    if (!WC()->cart) return;
    
    // CRÍTICO: Prevenir duplicación con variable estática
    static $already_displayed = false;
    if ($already_displayed) return;
    $already_displayed = true;
    
    $total_discount = 0;
    $promo_items = 0;
    
    foreach (WC()->cart->get_cart() as $cart_item) {
        $size = null;
        if (isset($cart_item['variation']) && is_array($cart_item['variation'])) {
            foreach ($cart_item['variation'] as $key => $value) {
                if (stripos($key, 'tamano') !== false) {
                    $size = strtolower(trim($value));
                    break;
                }
            }
        }
        
        if ($size !== 'grande') continue;
        
        $extra_options = isset($cart_item['extra_options']) ? $cart_item['extra_options'] : '';
        $topping_prices = fb_parse_topping_prices($extra_options);
        
        if (empty($topping_prices)) continue;
        
        $min_price = min($topping_prices);
        $discount = $min_price * $cart_item['quantity'];
        
        $total_discount += $discount;
        $promo_items++;
    }
    
}, 15);

// ============================================
// 8. LIMPIAR DUPLICADOS EN CHECKOUT (Seguridad Extra)
// ============================================
add_action('woocommerce_review_order_before_submit', function() {
    ?>
    <script>
    (function() {
        // Eliminar filas duplicadas de promo
        var promoRows = document.querySelectorAll('.fb-promo-checkout-row');
        if (promoRows.length > 1) {
            for (var i = 1; i < promoRows.length; i++) {
                promoRows[i].remove();
            }
        }
    })();
    </script>
    <?php
}, 999);

// ============================================
// 9. DEBUG (Solo para Admins)
// ============================================
add_action('woocommerce_before_cart', function() {
    if (!current_user_can('manage_options')) return;
    
    $today = date('w');
    $day_names = ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
    $is_promo_day = in_array($today, [2, 3]);
    
    echo '<div style="background: #1e293b; color: #f1f5f9; padding: 15px; margin-bottom: 20px; border-radius: 6px; font-family: monospace; font-size: 12px;">';
    echo '<strong style="color: #10b981;">🔍 DEBUG RÁPIDO (Solo Admins):</strong><br>';
    echo '• Hoy: ' . $day_names[$today] . ' (día ' . $today . ')<br>';
    echo '• Promo: ' . ($is_promo_day ? '<span style="color: #10b981;">✅ ACTIVA</span>' : '<span style="color: #ef4444;">❌ INACTIVA</span>') . '<br>';
    
    foreach (WC()->cart->get_cart() as $cart_item) {
        $extra_options = isset($cart_item['extra_options']) ? $cart_item['extra_options'] : '';
        $prices = fb_parse_topping_prices($extra_options);
        
        if (!empty($prices)) {
            echo '• Toppings: ' . implode(', ', array_map(function($p) { return '$' . number_format($p, 0, ',', '.'); }, $prices)) . '<br>';
            echo '• Descuento: <span style="color: #10b981;">-$' . number_format(min($prices), 0, ',', '.') . '</span><br>';
        }
    }
    
    echo '</div>';
}, 5);