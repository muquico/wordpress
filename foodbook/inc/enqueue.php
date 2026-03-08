<?php
/**
 * Enqueue scripts
 * @return 
 * 
 */

add_action('wp_enqueue_scripts', 'foodbook_enqueue_scripts', PHP_INT_MAX);
function foodbook_enqueue_scripts()
{

    $getText = \Foodbook\Inc\Text::getText();
    $options = get_option('foodbook_options');
    $getDateFormat = get_option('date_format');

    $branch_manager_page = !empty($options['branch-manager']) ? $options['branch-manager'] : 'branch-manager';
    $kitchen_manager_page = !empty($options['kitchen-manager']) ? $options['kitchen-manager'] : 'kitchen-manager';
    $delivery_page = !empty($options['delivery']) ? $options['delivery'] : 'delivery';
    $availabilityCheckerModal = !empty($options['availability-checker-modal']) ? $options['availability-checker-modal'] : 'no';
    $autoreload = !empty($options['page-autoreload']) ? $options['page-autoreload'] : '6';
    $availabilityCheckerActive = !empty($options['availability-checker-active']) ? $options['availability-checker-active'] : 'no';
    $checkoutDeliveryOption = !empty($options['checkout-delivery-option']) ? $options['checkout-delivery-option'] : 'no';
    $checkoutDeliveryTimeSwitch = !empty($options['pickup-time-switch']) ? $options['pickup-time-switch'] : 'no';
    $deliveryOptions = !empty($options['delivery-options']) ? $options['delivery-options'] : 'all';
    $audioLoop = !empty($options['audio-loop']) ? $options['audio-loop'] : 'no';
    $preOrderActive = !empty($options['pre-order-active']) ? $options['pre-order-active'] : '';
    $modalCloseBtn = !empty($options['modal-close-btn-show']) ? $options['modal-close-btn-show'] : '';
    $notificationAudio = !empty($options['notification-audio']) ? $options['notification-audio'] : FOODBOOK_DIR_URL . 'assets/the-little-dwarf-498.mp3';

    $show_extra_feature_in_single_product = !empty($options['show-extra-feature-in-single-product']) ? $options['show-extra-feature-in-single-product'] : '';
    // Is custom admin pages
    $is_page = false;
    if (is_page(array($branch_manager_page, $kitchen_manager_page, $delivery_page))) {
        $is_page = true;
    }

    // Is manager pages
    $is_manager_page = false;
    if (is_page(array($branch_manager_page, $kitchen_manager_page))) {
        $is_manager_page = true;
    }

    // Check manager template
    $managerType = '';
    if (is_page($kitchen_manager_page)) {
        $managerType = 'kitchen-manager';
    } elseif (is_page($branch_manager_page)) {
        $managerType = 'branch-manager';
    }
    $is_delivery_boy = false;
    if (is_page(array($delivery_page))) {
        $is_delivery_boy = true;
    }

    //  Style enqueue
    wp_enqueue_style('fb-font-awesome', FOODBOOK_DIR_URL . 'assets/css/font-awesome.min.css', array(), '4.7.0', 'all');
    wp_enqueue_style('datatables', FOODBOOK_DIR_URL . 'assets/css/datatables.css', array(), '1.10.18', 'all');
    wp_enqueue_style('fbMyAccount', FOODBOOK_DIR_URL . 'assets/css/fbMyAccount.min.css', array(), '1.0.0', 'all');
    wp_enqueue_style('flexslider', FOODBOOK_DIR_URL . 'assets/css/flexslider.css', array(), '1.0.0', 'all');
    wp_enqueue_style('foodbook', FOODBOOK_DIR_URL . 'assets/css/app.css', array(), '1.0.1', 'all');

    wp_register_script('googleapis-place', '//maps.googleapis.com/maps/api/js?key=' . \FoodBook\Inc\Google_API::getApiKey() . '&callback=initMap&libraries=places&v=weekly', array('location'), '1.0.0', true);
    wp_register_script('location', FOODBOOK_DIR_URL . 'assets/js/location.js', array('jquery'), '1.0.0', true);
    // Scripts enqueue
    if (!empty($options['location_type']) && 'address' == $options['location_type']) {

        if (is_page($availabilityCheckerModal) || is_checkout()) {
            wp_enqueue_script('googleapis-place');
            wp_enqueue_script('location');
        }
    }

    wp_enqueue_script('datatables', FOODBOOK_DIR_URL . 'assets/js/datatables.js', array('jquery'), '1.10.18', true);

    wp_enqueue_script('print', FOODBOOK_DIR_URL . 'assets/js/jQuery.print.js', array('jquery'), '1.6.0', true);

    wp_enqueue_script('flexslider', FOODBOOK_DIR_URL . 'assets/js/jquery.flexslider-min.js', array('jquery'), '1.10.18', true);
    wp_enqueue_script('foodbook-update', FOODBOOK_DIR_URL . 'assets/js/foodbook-update.js', [], '1.0.0', true);
    wp_enqueue_script('foodbook', FOODBOOK_DIR_URL . 'assets/js/foodbook.js', array( 'jquery', 'wp-util', 'underscore', 'jquery-ui-datepicker', 'jquery-effects-core' ), '1.0.6', true);

    if (is_page($kitchen_manager_page) || is_page($branch_manager_page)) {
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_style('mdtimepicker', FOODBOOK_DIR_URL . 'admin/assets/mdtimepicker.css', array(), '1.0.0', false);
        wp_enqueue_style('datatables-admin', FOODBOOK_DIR_URL . 'admin/assets/datatables.css', array(), '1.0.0', false);
        wp_enqueue_style('foodbook-admin', FOODBOOK_DIR_URL . 'admin/assets/admin.css', array(), '1.0.0', false);

        $fbm_modern_css_path = FOODBOOK_DIR_PATH . 'admin/assets/branch-manager-modern.css';
        $fbm_modern_css_ver = file_exists($fbm_modern_css_path) ? filemtime($fbm_modern_css_path) : '2.0.0';
        wp_enqueue_style('foodbook-admin-modern', FOODBOOK_DIR_URL . 'admin/assets/branch-manager-modern.css', array('foodbook-admin'), $fbm_modern_css_ver, false);
        
        // Order Reminders CSS
        $fbm_reminders_css_path = FOODBOOK_DIR_PATH . 'custom/order-reminders.css';
        $fbm_reminders_css_ver = file_exists($fbm_reminders_css_path) ? filemtime($fbm_reminders_css_path) : '1.0.1';
        wp_enqueue_style('foodbook-order-reminders', FOODBOOK_DIR_URL . 'custom/order-reminders.css', array(), $fbm_reminders_css_ver, false);
        
        wp_enqueue_script('wp-color-picker');
        wp_enqueue_script('mdtimepicker', FOODBOOK_DIR_URL . 'admin/assets/mdtimepicker.min.js', array('jquery'), '1.0.0', true);
        wp_enqueue_script('datatables-admin', FOODBOOK_DIR_URL . 'admin/assets/datatables.js', array('jquery'), '1.10.18', true);
        $fbm_admin_js_path = FOODBOOK_DIR_PATH . 'admin/assets/admin.js';
        $fbm_admin_js_ver = file_exists($fbm_admin_js_path) ? filemtime($fbm_admin_js_path) : '1.0.0';
        wp_enqueue_script('foodbook-admin', FOODBOOK_DIR_URL . 'admin/assets/admin.js', array('jquery', 'wp-util', 'underscore', 'jquery-ui-datepicker', 'jquery-effects-core'), $fbm_admin_js_ver, true);
        $fbm_functions_js_path = FOODBOOK_DIR_PATH . 'admin/assets/admin-functions.js';
        $fbm_functions_js_ver = file_exists($fbm_functions_js_path) ? filemtime($fbm_functions_js_path) : '2.0.0';
        wp_enqueue_script('foodbook-admin-functions', FOODBOOK_DIR_URL . 'admin/assets/admin-functions.js', array('jquery', 'foodbook-admin'), $fbm_functions_js_ver, true);
        
        // Order Reminders JS
        $fbm_reminders_js_path = FOODBOOK_DIR_PATH . 'custom/order-reminders.js';
        $fbm_reminders_js_ver = file_exists($fbm_reminders_js_path) ? filemtime($fbm_reminders_js_path) : '1.0.1';
        wp_enqueue_script('foodbook-order-reminders', FOODBOOK_DIR_URL . 'custom/order-reminders.js', array('jquery'), $fbm_reminders_js_ver, true);
        
        // Order Reminders Helpers - Extended functionality
        $fbm_reminders_helpers_path = FOODBOOK_DIR_PATH . 'custom/order-reminders-helpers.js';
        $fbm_reminders_helpers_ver = file_exists($fbm_reminders_helpers_path) ? filemtime($fbm_reminders_helpers_path) : '1.0.0';
        wp_enqueue_script('foodbook-order-reminders-helpers', FOODBOOK_DIR_URL . 'custom/order-reminders-helpers.js', array('jquery', 'foodbook-order-reminders'), $fbm_reminders_helpers_ver, true);
    }

    do_action('foodbook_after_enqueue_script');
    $js_vars = array(

        "ajaxurl" => admin_url('admin-ajax.php'),
        "ajaxSecurity" => wp_create_nonce('foodbook_ajax_security'),
        "foodbook" => [],
        'currency' => get_woocommerce_currency_symbol(),
        'currency_pos' => get_option('woocommerce_currency_pos'),
        'datepicker_format' => foodbook_datepicker_format(esc_html($getDateFormat)),
        'is_page_custom_admin' => $is_page,
        'is_manager_page' => $is_manager_page,
        'managerType' => $managerType,
        'page_auto_reload_time' => $autoreload,
        'is_login' => is_user_logged_in(),
        'woo_guest_user_allow' => get_option('woocommerce_enable_guest_checkout'),
        'enable_signup_for_checkout' => get_option('woocommerce_enable_signup_and_login_from_checkout'),
        'is_enable_reviews' => get_option('woocommerce_enable_reviews'),
        'is_rating_verification_required' => get_option('woocommerce_review_rating_verification_required'),
        'cart_url' => wc_get_checkout_url(),
        'get_text' => $getText,
        'view_cart_btn_text' => esc_html($getText['view_cart']),
        'buy_more_btn_text' => esc_html($getText['buy_more']),
        'dont_cart_msg' => esc_html($getText['cart_added_error']),
        'is_checkout' => is_checkout(),
        'is_multi_branch' => foodbook_is_multi_branch(),
        'characters' => !empty($options['desc-characters']) ? $options['desc-characters'] : '100',
        'wc_decimal_separator' => wc_get_price_decimal_separator(),
        'wc_thousand_separator' => wc_get_price_thousand_separator(),
        'price_decimals' => wc_get_price_decimals(),
        'noti_audio_loop' => $audioLoop,
        'is_location_type_address' => foodbook_is_location_type_address(),
        'is_active_location' => foodbook_getOptionData('popup-location-active'),
        'notification_audio' => $notificationAudio,
        'is_availability_checker_active' => $availabilityCheckerActive,
        'is_checkout_delivery_option' => $checkoutDeliveryOption,
        'is_pre_order_active' => $preOrderActive,
        'is_active_modal_close_btn' => $modalCloseBtn,
        'delivery_options' => $deliveryOptions,
        'is_multideliveryfees' => get_option('foodbook_multideliveryfees_option'),
        'is_active_inrestaurant' => foodbook_is_active_inrestaurant(),
        'is_checkout_delivery_time_switch' => $checkoutDeliveryTimeSwitch,
        'is_delivery_boy' => $is_delivery_boy,
        'show_extra_feature_in_single_product' => $show_extra_feature_in_single_product,
        'sitename' => sanitize_title(get_bloginfo('name'))

    );
    if (is_page($kitchen_manager_page) || is_page($branch_manager_page)) {
        $js_vars['branch_delivery_boys'] = get_branch_delivery_boys();
    }
    $js_vars = apply_filters('foodbook_filter_js_vars', $js_vars);
    wp_localize_script(
        'foodbook',
        'foodbookobj',
        $js_vars
    );
    wp_localize_script(
        'foodbook-update',
        'foodbookUpdateObj',
        $js_vars
    );
    
    if (is_page($kitchen_manager_page) || is_page($branch_manager_page)) {
        wp_localize_script(
            'foodbook',
            'adminFoodbookobj',
            $js_vars
        );
        wp_localize_script(
            'foodbook-admin',
            'adminFoodbookobj',
            $js_vars
        );
    }

    wp_add_inline_script(
        'jquery',
        "(function($){\n" .
        "  if (window.__fbModalUtilsBound) return;\n" .
        "  window.__fbModalUtilsBound = true;\n" .
        "  console.log('FoodBook: Modal utilities active');\n" .
        "  \n" .
        "  // Modal close function\n" .
        "  window.fbRemoveModal = function(){\n" .
        "    try {\n" .
        "      $('.fb_popup_modal').removeClass('open').fadeOut(300);\n" .
        "      $('body').removeClass('fbPopupModal-opened');\n" .
        "      setTimeout(function(){ $('.orderadmin_popup_modal').remove(); }, 350);\n" .
        "    } catch(e) {}\n" .
        "  };\n" .
        "  \n" .
        "  // Ensure modal can close\n" .
        "  $(document).on('click', '.fb_close_modal', function(e){ e.preventDefault(); fbRemoveModal(); });\n" .
        "  $(document).on('click', '.fb_popup_modal', function(e){ if (e.target === e.currentTarget) fbRemoveModal(); });\n" .
        "  $(document).on('keydown', function(e){ if (e.key === 'Escape') fbRemoveModal(); });\n" .
        "  \n" .
        "  // Compact copy notification\n" .
        "  $(document).on('click', '.fbm-copy-btn, .fb-copyable', function(e){\n" .
        "    e.preventDefault(); e.stopPropagation();\n" .
        "    var btn = $(this), txt = btn.data('copy');\n" .
        "    if(!txt) return;\n" .
        "    // Remove any existing toast to prevent duplicates\n" .
        "    $('.fb-copy-toast').remove();\n" .
        "    if(navigator.clipboard && navigator.clipboard.writeText){\n" .
        "      navigator.clipboard.writeText(txt).then(function(){\n" .
        "        var toast = $('<div class=\"fb-copy-toast\">✓ Copiado</div>');\n" .
        "        $('body').append(toast);\n" .
        "        setTimeout(function(){ toast.addClass('show'); }, 10);\n" .
        "        setTimeout(function(){ toast.removeClass('show'); setTimeout(function(){ toast.remove(); }, 300); }, 1500);\n" .
        "      });\n" .
        "    } else {\n" .
        "      var ta = document.createElement('textarea'); ta.value = txt; ta.style.position='fixed'; ta.style.opacity='0';\n" .
        "      document.body.appendChild(ta); ta.select(); document.execCommand('copy'); document.body.removeChild(ta);\n" .
        "      var toast = $('<div class=\"fb-copy-toast\">✓ Copiado</div>');\n" .
        "      $('body').append(toast);\n" .
        "      setTimeout(function(){ toast.addClass('show'); }, 10);\n" .
        "      setTimeout(function(){ toast.removeClass('show'); setTimeout(function(){ toast.remove(); }, 300); }, 1500);\n" .
        "    }\n" .
        "  });\n" .
        "  \n" .
        "  // Toggle buttons\n" .
        "  $(document).ready(function(){\n" .
        "    $('.current-orders-filter').addClass('active');\n" .
        "    $('.preorder-date-filter').removeClass('active');\n" .
        "  });\n" .
        "  $(document).on('click', '.preorder-date-filter', function(e){\n" .
        "    e.preventDefault();\n" .
        "    $('.current-orders-filter').removeClass('active');\n" .
        "    $(this).addClass('active');\n" .
        "  });\n" .
        "  $(document).on('click', '.current-orders-filter', function(e){\n" .
        "    e.preventDefault();\n" .
        "    $('.preorder-date-filter').removeClass('active');\n" .
        "    $(this).addClass('active');\n" .
        "  });\n" .
        "})(jQuery);",
        'after'
    );

    wp_add_inline_script(
        'jquery',
        "(function($){\n" .
        "  if (window.__fbNotiLoaderBound) return;\n" .
        "  window.__fbNotiLoaderBound = true;\n" .
        "  console.log('FoodBook: inline notification loader active');\n" .
        "  function fbGetDateStr(){\n" .
        "    var d = new Date();\n" .
        "    return (d.getMonth()+1) + '/' + d.getDate() + '/' + d.getFullYear();\n" .
        "  }\n" .
        "  function fbLoadNotifications(){\n" .
        "    try {\n" .
        "      var xwrap = $('.fb-order-notification');\n" .
        "      if (!xwrap.length) return;\n" .
        "      if (typeof window.foodbookobj === 'undefined') { console.error('FoodBook: foodbookobj missing (notifications)'); return; }\n" .
        "      $.ajax({\n" .
        "        type: 'POST',\n" .
        "        url: foodbookobj.ajaxurl,\n" .
        "        data: { action: 'notification_number_action', date: fbGetDateStr(), security: foodbookobj.ajaxSecurity },\n" .
        "        success: function(html){\n" .
        "          console.log('FoodBook: notification_number_action OK');\n" .
        "          xwrap.html(html);\n" .
        "        },\n" .
        "        error: function(xhr,status,err){ console.error('FoodBook: notification_number_action failed', err); }\n" .
        "      });\n" .
        "    } catch(e){ console.error('FoodBook: fbLoadNotifications error', e); }\n" .
        "  }\n" .
        "  /* Self-scheduling loop: immune to smart-notifications.js clearing all intervals.\n" .
        "     Each cycle creates a NEW setTimeout, so a one-time clearAll cannot kill it. */\n" .
        "  function fbNotiLoop(){\n" .
        "    fbLoadNotifications();\n" .
        "    setTimeout(fbNotiLoop, 30000);\n" .
        "  }\n" .
        "  $(document).ready(function(){\n" .
        "    /* Delay first load 3s so smart-notifications.js finishes its bulk clearAll first */\n" .
        "    setTimeout(function(){ fbNotiLoop(); }, 3000);\n" .
        "  });\n" .
        "})(jQuery);",
        'after'
    );

    // Sidebar navigation + integrated stock panel logic (v5 collapsible)
    wp_add_inline_script(
        'jquery',
        "(function($){\n" .
        "  if(window.__fbSidebarBound) return;\n" .
        "  window.__fbSidebarBound = true;\n" .
        "\n" .
        "  var sidebar = null;\n" .
        "\n" .
        "  /* ---- Initialize sidebar when DOM is ready ---- */\n" .
        "  $(document).ready(function(){\n" .
        "    sidebar = $('#fb-sidebar');\n" .
        "    console.log('Sidebar initialized:', sidebar.length, sidebar[0]);\n" .
        "    try {\n" .
        "      var saved = localStorage.getItem('fb_sidebar_collapsed');\n" .
        "      if(saved === '0') sidebar.removeClass('is-collapsed');\n" .
        "      console.log('Sidebar state restored from localStorage:', saved);\n" .
        "    } catch(ex){}\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Auto-close: click outside sidebar collapses it ---- */\n" .
        "  $(document).on('click', function(e){\n" .
        "    if(!sidebar) return;\n" .
        "    // Si el click es dentro del sidebar, no hacer nada\n" .
        "    if($(e.target).closest('#fb-sidebar').length) return;\n" .
        "    // Si el sidebar está expandido, colapsarlo\n" .
        "    if(!sidebar.hasClass('is-collapsed')){\n" .
        "      console.log('Sidebar is not collapsed, collapsing...');\n" .
        "      sidebar.addClass('is-collapsed');\n" .
        "      try { localStorage.setItem('fb_sidebar_collapsed', '1'); } catch(ex){}\n" .
        "    }\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Sidebar Toggle ---- */\n" .
        "  $(document).on('click', '#sidebar-toggle', function(e){\n" .
        "    e.preventDefault();\n" .
        "    e.stopPropagation();\n" .
        "    if(!sidebar) {\n" .
        "      console.log('Sidebar not initialized yet, trying to find it...');\n" .
        "      sidebar = $('#fb-sidebar');\n" .
        "    }\n" .
        "    console.log('Toggle clicked - sidebar element:', sidebar.length, sidebar[0]);\n" .
        "    console.log('Before toggle - classes:', sidebar[0].className);\n" .
        "    sidebar.toggleClass('is-collapsed');\n" .
        "    var isCollapsed = sidebar.hasClass('is-collapsed');\n" .
        "    console.log('After toggle - classes:', sidebar[0].className);\n" .
        "    console.log('isCollapsed:', isCollapsed);\n" .
        "    $(this).attr('title', isCollapsed ? 'Expandir menú' : 'Contraer menú');\n" .
        "    try { localStorage.setItem('fb_sidebar_collapsed', isCollapsed ? '1' : '0'); } catch(ex){}\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Tab Navigation ---- */\n" .
        "  $(document).on('click', '.sidebar-nav-item', function(e){\n" .
        "    e.preventDefault();\n" .
        "    var tab = $(this).data('tab');\n" .
        "    $('.sidebar-nav-item').removeClass('active');\n" .
        "    $(this).addClass('active');\n" .
        "    if(tab === 'stock'){\n" .
        "      fbsmOpenPanel();\n" .
        "    } else {\n" .
        "      fbsmClosePanel();\n" .
        "    }\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Back button ---- */\n" .
        "  $(document).on('click', '#fbsm-panel-back', function(e){\n" .
        "    e.preventDefault();\n" .
        "    $('.sidebar-nav-item').removeClass('active');\n" .
        "    $('.sidebar-nav-item[data-tab=\"orders\"]').addClass('active');\n" .
        "    fbsmClosePanel();\n" .
        "  });\n" .
        "\n" .
        "  function fbsmOpenPanel(){\n" .
        "    var p = $('#fbsm-integrated-panel');\n" .
        "    if(!p.length) return;\n" .
        "    p.addClass('is-open');\n" .
        "    $('.fb__manager-admin-wrap').addClass('stock-panel-open');\n" .
        "    fbsmLoadProducts();\n" .
        "  }\n" .
        "\n" .
        "  function fbsmClosePanel(){\n" .
        "    $('#fbsm-integrated-panel').removeClass('is-open');\n" .
        "    $('.fb__manager-admin-wrap').removeClass('stock-panel-open');\n" .
        "  }\n" .
        "\n" .
        "  /* ---- Load Products ---- */\n" .
        "  function fbsmLoadProducts(){\n" .
        "    var c = $('#fbsm-panel-products');\n" .
        "    if(!c.length || typeof window.fbsmData === 'undefined') return;\n" .
        "    c.html('<div class=\"fbsm-panel-loading\"><span class=\"fbsm-spinner-small\"></span> Cargando...</div>');\n" .
        "    $.post(fbsmData.ajaxUrl, {\n" .
        "      action: 'fbsm_get_products',\n" .
        "      nonce: fbsmData.nonce,\n" .
        "      branch_id: fbsmData.branchId\n" .
        "    }, function(data){\n" .
        "      if(data.success) fbsmRenderProducts(data.data.products);\n" .
        "      else c.html('<p style=\"text-align:center;color:#ef4444;\">Error al cargar</p>');\n" .
        "    }).fail(function(){\n" .
        "      c.html('<p style=\"text-align:center;color:#ef4444;\">Error de conexión</p>');\n" .
        "    });\n" .
        "  }\n" .
        "\n" .
        "  var fbsmAllProducts = [];\n" .
        "\n" .
        "  function fbsmRenderProducts(products){\n" .
        "    fbsmAllProducts = products;\n" .
        "    var avail=0, unavail=0;\n" .
        "    $.each(products, function(i,p){ if(p.status==='available') avail++; else unavail++; });\n" .
        "    $('#fbsm-panel-chip-count-active').text(avail>0?avail:'');\n" .
        "    $('#fbsm-panel-chip-count-inactive').text(unavail>0?unavail:'');\n" .
        "    fbsmApplyFilters();\n" .
        "  }\n" .
        "\n" .
        "  function fbsmApplyFilters(){\n" .
        "    var c = $('#fbsm-panel-products');\n" .
        "    if(!c.length) return;\n" .
        "    var query = $('#fbsm-panel-search').val().toLowerCase().trim();\n" .
        "    var activeChip = $('.fbsm-panel-chips .fbsm-chip.active');\n" .
        "    var statusFilter = activeChip.length ? (activeChip.data('status')||'') : '';\n" .
        "    var filtered = fbsmAllProducts.filter(function(p){\n" .
        "      var matchSearch = !query || p.name.toLowerCase().indexOf(query)!==-1;\n" .
        "      var matchStatus = !statusFilter || p.status===statusFilter;\n" .
        "      return matchSearch && matchStatus;\n" .
        "    });\n" .
        "    if(!filtered.length){\n" .
        "      var msg='No se encontraron productos';\n" .
        "      if(statusFilter==='available'&&query) msg='No hay productos disponibles con \"'+query+'\"';\n" .
        "      else if(statusFilter==='available') msg='No hay productos disponibles en este momento';\n" .
        "      else if(statusFilter==='unavailable'&&query) msg='No hay productos agotados con \"'+query+'\"';\n" .
        "      else if(statusFilter==='unavailable') msg='No hay productos agotados en este momento';\n" .
        "      else if(query) msg='No hay productos que coincidan con \"'+query+'\"';\n" .
        "      var icon=statusFilter==='unavailable'?'✅':statusFilter==='available'?'📦':'🔍';\n" .
        "      c.html('<div class=\"fbsm-empty-state\"><span class=\"fbsm-empty-icon\">'+icon+'</span><p class=\"fbsm-empty-msg\">'+msg+'</p></div>');\n" .
        "      return;\n" .
        "    }\n" .
        "    var avail=0, unavail=0, html='';\n" .
        "    $.each(filtered, function(i,p){\n" .
        "      var ok=p.status==='available';\n" .
        "      if(ok) avail++; else unavail++;\n" .
        "      var img=p.thumbnail||'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2240%22 height=%2240%22%3E%3Crect fill=%22%23e2e8f0%22 width=%2240%22 height=%2240%22/%3E%3C/svg%3E';\n" .
        "      html+='<div class=\"fbsm-panel-product '+(ok?'':'is-unavailable')+'\" data-product-id=\"'+p.id+'\">';\n" .
        "      html+='<img src=\"'+img+'\" alt=\"\" class=\"fbsm-panel-product-img\">';\n" .
        "      html+='<div class=\"fbsm-panel-product-info\"><p class=\"fbsm-panel-product-name\">'+p.name+'</p><p class=\"fbsm-panel-product-price\">'+p.price+'</p></div>';\n" .
        "      html+='<button type=\"button\" class=\"fbsm-panel-toggle '+(ok?'is-available':'is-unavailable')+'\" data-product-id=\"'+p.id+'\"></button>';\n" .
        "      html+='</div>';\n" .
        "    });\n" .
        "    c.html(html);\n" .
        "    $('#fbsm-panel-available').text(avail);\n" .
        "    $('#fbsm-panel-unavailable').text(unavail);\n" .
        "    fbsmUpdateBadge(fbsmAllProducts.filter(function(p){return p.status!=='available';}).length);\n" .
        "  }\n" .
        "\n" .
        "  function fbsmUpdateBadge(count){\n" .
        "    var b = $('#sidebar-stock-badge');\n" .
        "    if(!b.length) return;\n" .
        "    if(count > 0){\n" .
        "      b.text(count).addClass('has-count');\n" .
        "    } else {\n" .
        "      b.text('').removeClass('has-count');\n" .
        "    }\n" .
        "  }\n" .
        "\n" .
        "  /* ---- Toggle Product ---- */\n" .
        "  $(document).on('click', '.fbsm-panel-toggle', function(){\n" .
        "    var btn = $(this);\n" .
        "    if(btn.prop('disabled') || typeof window.fbsmData === 'undefined') return;\n" .
        "    var pid = btn.data('product-id');\n" .
        "    var isAvail = btn.hasClass('is-available');\n" .
        "    var newStatus = isAvail ? 'unavailable' : 'available';\n" .
        "    btn.prop('disabled', true);\n" .
        "    $.post(fbsmData.ajaxUrl, {\n" .
        "      action: 'fbsm_toggle_product',\n" .
        "      nonce: fbsmData.nonce,\n" .
        "      product_id: pid,\n" .
        "      branch_id: fbsmData.branchId,\n" .
        "      status: newStatus,\n" .
        "      disable_type: 'indefinite'\n" .
        "    }, function(data){\n" .
        "      btn.prop('disabled', false);\n" .
        "      if(data.success) fbsmLoadProducts();\n" .
        "    }).fail(function(){ btn.prop('disabled', false); });\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Chip Filter ---- */\n" .
        "  $(document).on('click', '.fbsm-panel-chips .fbsm-chip[data-status]', function(e){\n" .
        "    e.stopPropagation();\n" .
        "    $('.fbsm-panel-chips .fbsm-chip[data-status]').removeClass('active');\n" .
        "    $(this).addClass('active');\n" .
        "    fbsmApplyFilters();\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Search ---- */\n" .
        "  var searchTimer;\n" .
        "  $(document).on('input', '#fbsm-panel-search', function(){\n" .
        "    clearTimeout(searchTimer);\n" .
        "    searchTimer = setTimeout(function(){ fbsmApplyFilters(); }, 250);\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Panic Buttons (sidebar) ---- */\n" .
        "  $(document).on('click', '.sidebar-panic-btn', function(e){\n" .
        "    e.preventDefault();\n" .
        "    e.stopPropagation();\n" .
        "    var btn = $(this);\n" .
        "    if(btn.data('loading') || typeof window.fbsmData === 'undefined') return;\n" .
        "    var service = btn.data('service');\n" .
        "    var branchId = btn.data('branch');\n" .
        "    var isOpen = btn.hasClass('is-open');\n" .
        "    var newStatus = isOpen ? 'closed' : 'open';\n" .
        "    var names = {delivery:'Domicilios', pickup:'Pickup'};\n" .
        "    var action = newStatus === 'closed' ? 'CERRAR' : 'ABRIR';\n" .
        "    var msg = '¿' + action + ' ' + (names[service]||service) + '?';\n" .
        "    if(newStatus === 'closed') msg += '\\n\\nLos clientes no podrán ordenar por este método.';\n" .
        "    if(!confirm(msg)) return;\n" .
        "    btn.data('loading', true).css('opacity','0.5');\n" .
        "    $.post(fbsmData.ajaxUrl, {\n" .
        "      action: 'fbsm_toggle_branch_status',\n" .
        "      nonce: fbsmData.nonce,\n" .
        "      branch_id: branchId,\n" .
        "      service_type: service,\n" .
        "      status: newStatus\n" .
        "    }, function(data){\n" .
        "      btn.data('loading', false).css('opacity','1');\n" .
        "      if(data.success){\n" .
        "        btn.removeClass('is-open is-closed').addClass(newStatus==='open'?'is-open':'is-closed');\n" .
        "        btn.find('.sidebar-panic-status').text(newStatus==='open'?'ABIERTO':'CERRADO');\n" .
        "      } else {\n" .
        "        alert('Error: ' + (data.data && data.data.message ? data.data.message : 'No se pudo cambiar'));\n" .
        "      }\n" .
        "    }).fail(function(){\n" .
        "      btn.data('loading', false).css('opacity','1');\n" .
        "      alert('Error de conexión.');\n" .
        "    });\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Initial badge load ---- */\n" .
        "  $(document).ready(function(){\n" .
        "    if(typeof window.fbsmData !== 'undefined' && $('#sidebar-stock-badge').length){\n" .
        "      $.post(fbsmData.ajaxUrl, {\n" .
        "        action: 'fbsm_get_products',\n" .
        "        nonce: fbsmData.nonce,\n" .
        "        branch_id: fbsmData.branchId\n" .
        "      }, function(data){\n" .
        "        if(data.success){\n" .
        "          var u = 0;\n" .
        "          $.each(data.data.products, function(i,p){ if(p.status !== 'available') u++; });\n" .
        "          fbsmUpdateBadge(u);\n" .
        "        }\n" .
        "      });\n" .
        "    }\n" .
        "  });\n" .
        "\n" .
        "  /* ---- Escape key closes panel ---- */\n" .
        "  $(document).on('keydown', function(e){\n" .
        "    if(e.key === 'Escape'){\n" .
        "      if($('#fbsm-integrated-panel').hasClass('is-open')){\n" .
        "        $('.sidebar-nav-item').removeClass('active');\n" .
        "        $('.sidebar-nav-item[data-tab=\"orders\"]').addClass('active');\n" .
        "        fbsmClosePanel();\n" .
        "      }\n" .
        "      if(!sidebar.hasClass('is-collapsed')){\n" .
        "        sidebar.addClass('is-collapsed');\n" .
        "        try { localStorage.setItem('fb_sidebar_collapsed', '1'); } catch(ex){}\n" .
        "      }\n" .
        "    }\n" .
        "  });\n" .
        "})(jQuery);",
        'after'
    );

    /**
     * Inline css for custom style
     *  
     */


    $mainColor = !empty($options['main-color']) ? esc_html($options['main-color']) : '';

    // Order Button
    $btnBgColor = !empty($options['btn-bg-color']) ? esc_html($options['btn-bg-color']) : '';
    $btnColor = !empty($options['btn-color']) ? esc_html($options['btn-color']) : '';
    $btnHoverBgColor = !empty($options['btn-hover-bg-color']) ? esc_html($options['btn-hover-bg-color']) : '';
    $btnHoverColor = !empty($options['btn-hover-color']) ? esc_html($options['btn-hover-color']) : '';

    // Global Button
    $gobBtnBgColor = !empty($options['gob-btn-bg-color']) ? esc_html($options['gob-btn-bg-color']) : '';
    $gobBtnColor = !empty($options['gob-btn-color']) ? esc_html($options['gob-btn-color']) : '';
    $gobBtnHoverBgColor = !empty($options['gob-btn-hover-bg-color']) ? esc_html($options['gob-btn-hover-bg-color']) : '';
    $gobBtnHoverColor = !empty($options['gob-btn-hover-color']) ? esc_html($options['gob-btn-hover-color']) : '';

    $cartBtnBg = !empty($options['cart-btn-bg']) ? esc_html($options['cart-btn-bg']) : '';
    $cartBtnCountBg = !empty($options['cart-btn-count-bg']) ? esc_html($options['cart-btn-count-bg']) : '';
    $cartBtnCountColor = !empty($options['cart-btn-count-color']) ? esc_html($options['cart-btn-count-color']) : '';

    $categoryItemOddBg = !empty($options['category-item-odd-bg']) ? esc_html($options['category-item-odd-bg']) : '';
    $categoryItemColor = !empty($options['category-item-color']) ? esc_html($options['category-item-color']) : '';

    $matBg = !empty($options['mat-bg']) ? esc_html($options['mat-bg']) : '';
    $matTextColor = !empty($options['mat-text-color']) ? esc_html($options['mat-text-color']) : '';
    $matHoverBg = !empty($options['mat-hover-bg']) ? esc_html($options['mat-hover-bg']) : '';
    $matHoverTextColor = !empty($options['mat-hover-text-color']) ? esc_html($options['mat-hover-text-color']) : '';

    $custom_css = "
            .fb_category_list .fb_category_item .fb_category_quantity:before,
            .fb_custom_checkbox label .fb_custom_checkmark:after,
            .fb_pagination_list .fb_pagination_list_item.active, 
            .fb_pagination_list .fb_pagination_list_item:hover,
            .fb_single_product_item .fb_product_top .fb_badge {
                background-color: {$mainColor};
            }
            .fb_category_list .fb_category_item .fb_category_quantity,
            .fb_pagination_list .fb_pagination_list_item,
            .fb_custom_checkbox label input:checked~.fb_input_text, 
            .fb_custom_checkbox label input:checked~.fb_label_title .fb_input_text {
                color: {$mainColor};
            }
            .fb_custom_checkbox label input:checked~.fb_custom_checkmark,
            .fb_pagination_list .fb_pagination_list_item {
                border-color: {$mainColor};
            }
            .fb_order_button {
                background-color: {$btnBgColor};
                color: {$btnColor};
            }
            .fb_order_button:hover {
                background-color: {$btnHoverBgColor};
                color: {$btnHoverColor};
            }
            .fb_btn_fill:not(.toggle) {
                background-color: {$gobBtnBgColor};
                color: {$gobBtnColor};
            }
            .fb_btn_fill:not(.toggle):active, 
            .fb_btn_fill:not(.toggle):focus, 
            .fb_btn_fill:not(.toggle):hover {
                background-color: {$gobBtnHoverBgColor};
                color: {$gobBtnHoverColor};
            }
            .fb_cart_count_btn {
                background-color: {$cartBtnBg}
            }
            .fb_cart_count {
                background-color: {$cartBtnCountBg};
                color: {$cartBtnCountColor}
            }
            .fb_category_list .fb_category_item:nth-of-type(odd) {
                background-color: {$categoryItemOddBg}
            }
            .fb_category_list .fb_category_item {
                color: {$categoryItemColor}
            }
            .foodbook-checkout .woocommerce-MyAccount-navigation {
                background-color: {$matBg};
            }
            .foodbook-checkout .woocommerce-MyAccount-navigation ul li a {
                color: {$matTextColor}
            }
            .foodbook-checkout .woocommerce-MyAccount-navigation ul li.is-active > a, 
            .foodbook-checkout .woocommerce-MyAccount-navigation ul li:hover > a {
                background-color: {$matHoverBg};
                color: {$matHoverTextColor}
            }
            
            ";




    //
    wp_enqueue_style(
        'custom-style',
        FOODBOOK_DIR_URL . 'assets/css/custom.css',
        array(),
        '6.4.1'  // Version
    );
    wp_add_inline_style('custom-style', $custom_css);

    // Initialize Order Reminders on manager pages
    if (is_page($kitchen_manager_page) || is_page($branch_manager_page)) {
        wp_add_inline_script(
            'foodbook-order-reminders',
            "jQuery(document).ready(function() {
                if (typeof window.FoodbookOrderReminders !== 'undefined') {
                    try {
                        window.FoodbookOrderReminders.init({
                            ajaxUrl: '" . admin_url('admin-ajax.php') . "',
                            ajaxSecurity: '" . wp_create_nonce('foodbook_ajax_security') . "',
                            checkInterval: 30000
                        });
                    } catch (error) {}
                }
            });",
            'after'
        );
    }

}