<script type="text/html" id="tmpl-fb_order_modal">
    <div class="fb__wrapper orderadmin_popup_modal" id="orderadmin_popup_modal">
        <div class="fb_popup_modal open">
            <div class="fbm-modal-container fb_modal_content">

                <!-- ========== STICKY HEADER ========== -->
                <div class="fbm-header">
                    <div class="fbm-header-left">
                        <div class="fbm-order-info">
                            <span class="fbm-order-number fb-copyable" data-copy="{{data.order_id}}" title="<?php esc_attr_e('Click to copy', 'foodbook'); ?>">#{{data.order_id}}</span>
                            <div class="fbm-total-price">
                                <span class="fbm-total-label"><?php esc_html_e('Total', 'foodbook'); ?></span>
                                <span class="fbm-total-amount">{{data.order_total}}</span>
                            </div>
                        </div>
                    </div>
                    <div class="fbm-header-actions print-btn-area">
                        <!-- Order Reminder Button -->
                        <div class="fbm-reminder-container" data-order-id="{{data.order_id}}">
                            <button type="button" class="fbm-btn fbm-btn-icon fbm-reminder-btn" id="fbm-reminder-toggle-{{data.order_id}}" style="background: transparent !important; background-color: transparent !important; background-image: none !important; font-size: 0 !important; line-height: 0 !important; padding: 0 !important; box-shadow: none !important; text-shadow: none !important; position: relative;">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span class="fbm-tooltip" style="display: none !important; opacity: 0 !important; visibility: hidden !important; position: absolute !important; font-size: 0 !important; line-height: 0 !important; width: 0 !important; height: 0 !important; overflow: hidden !important; clip: rect(0,0,0,0) !important; white-space: nowrap !important;"><?php esc_html_e('Establecer recordatorio', 'foodbook'); ?></span>
                            </button>
                            <div class="fbm-reminder-dropdown" id="fbm-reminder-dropdown-{{data.order_id}}" style="display:none;">
                                <div class="fbm-reminder-options">
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-bottom: 1px solid #e5e7eb; margin-bottom: 12px;">
                                        <span style="font-weight: 600; font-size: 14px; color: #1f2937;"><?php esc_html_e('Crear Alerta', 'foodbook'); ?></span>
                                        <button type="button" class="fbm-reminder-close" style="background: none; border: none; font-size: 20px; line-height: 1; color: #6b7280; cursor: pointer; padding: 0; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 6px;">×</button>
                                    </div>
                                    <button type="button" class="fbm-reminder-option" data-minutes="5">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <?php esc_html_e('5 minutos', 'foodbook'); ?>
                                    </button>
                                    <button type="button" class="fbm-reminder-option" data-minutes="30">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <?php esc_html_e('30 minutos', 'foodbook'); ?>
                                    </button>
                                    <button type="button" class="fbm-reminder-option" data-minutes="60">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <?php esc_html_e('1 hora', 'foodbook'); ?>
                                    </button>
                                    <div class="fbm-reminder-custom">
                                        <div class="fbm-custom-time-input">
                                            <input type="number" class="fbm-custom-time-value" min="1" max="999" placeholder="<?php esc_attr_e('Tiempo', 'foodbook'); ?>">
                                            <select class="fbm-custom-time-unit">
                                                <option value="minutos"><?php esc_html_e('Minutos', 'foodbook'); ?></option>
                                                <option value="horas"><?php esc_html_e('Horas', 'foodbook'); ?></option>
                                            </select>
                                        </div>
                                        <button type="button" class="fbm-reminder-custom-set">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                                            <?php esc_html_e('Crear', 'foodbook'); ?>
                                        </button>
                                    </div>
                                </div>
                                <div class="fbm-reminder-status" style="display:none;">
                                    <!-- Content generated dynamically by order-reminders.js -->
                                </div>
                            </div>
                        </div>
                        <span class="fbm-btn fbm-btn-outline fb-inv-print">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            <?php esc_html_e('Print', 'foodbook'); ?>
                        </span>
                        <span class="fbm-btn fbm-btn-outline fb-inv-back" style="display:none;">
                            <?php esc_html_e('Back', 'foodbook'); ?>
                        </span>
                        <button type="button" class="fbm-close-btn fb_close_modal" title="<?php esc_attr_e('Close', 'foodbook'); ?>">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- ========== INVOICE TEMPLATE (hidden by default) ========== -->
                <div class="fbm-invoice-area">
                    <?php
                    $invoiceType = foodbook_getOptionData('invoice_type');
                    $Components = new \FoodBook\Components();
                    if ($invoiceType != 'thermal') {
                        $Components->invoice_js_template();
                    } else {
                        $Components->thermal_printer_invoice_template();
                    }
                    ?>
                </div>

                <!-- ========== SCROLLABLE BODY ========== -->
                <div class="fbm-body content-inner-hide">

                    <!-- Order Info Grid -->
                    <div class="fbm-info-grid">
                        <div class="fbm-info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <div>
                                <span class="fbm-info-label"><?php esc_html_e('Order Date', 'foodbook'); ?></span>
                                <span class="fbm-info-value">{{data.created_date}} &middot; {{data.order_time}}</span>
                            </div>
                        </div>
                        <div class="fbm-info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                            <div>
                                <span class="fbm-info-label"><?php esc_html_e('Delivery Type', 'foodbook'); ?></span>
                                <span class="fbm-info-value">{{data.delivery_type}}</span>
                            </div>
                        </div>
                        <div class="fbm-info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <div>
                                <span class="fbm-info-label"><?php esc_html_e('Pickup/Delivery', 'foodbook'); ?></span>
                                <span class="fbm-info-value">{{data.delivery_date}} &middot; {{data.pickup_time}}</span>
                            </div>
                        </div>
                        <div class="fbm-info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                            <div>
                                <span class="fbm-info-label"><?php esc_html_e('Payment', 'foodbook'); ?></span>
                                <span class="fbm-info-value">{{data.payment_method}}</span>
                            </div>
                        </div>
                        <# if(data.inrestaurant_table_number) { #>
                        <div class="fbm-info-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h18v18H3z"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            <div>
                                <span class="fbm-info-label"><?php esc_html_e('Table', 'foodbook'); ?></span>
                                <span class="fbm-info-value">{{data.inrestaurant_table_number}}</span>
                            </div>
                        </div>
                        <# } #>
                    </div>
                    <?php do_action('foodbook_after_order_id_in_manager_modal'); ?>

                    <!-- Address Cards -->
                    <div class="fbm-address-row">
                        <div class="fbm-address-card">
                            <div class="fbm-address-header">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                <?php esc_html_e('Billing', 'foodbook'); ?>
                            </div>
                            <div class="fbm-address-body">
                                <# if(data.order_address.billing_name) { #>
                                <strong>{{data.order_address.billing_name}}</strong>
                                <# } #>
                                <# if(data.order_address.billing_phone) { #>
                                <div class="fbm-contact-row">
                                    <a href="tel:{{data.order_address.billing_phone ? data.order_address.billing_phone.trim() : ''}}" class="fbm-phone-link">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                        {{data.order_address.billing_phone ? data.order_address.billing_phone.trim() : ''}}
                                    </a>
                                    <button type="button" class="fbm-copy-btn" data-copy="{{data.order_address.billing_phone ? data.order_address.billing_phone.trim() : ''}}" title="<?php esc_attr_e('Copy', 'foodbook'); ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                </div>
                                <# } #>
                                <# if(data.order_address.billing_email) { #>
                                <div class="fbm-contact-row">
                                    <a href="mailto:{{data.order_address.billing_email}}" class="fbm-email-link">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                        {{data.order_address.billing_email}}
                                    </a>
                                    <button type="button" class="fbm-copy-btn" data-copy="{{data.order_address.billing_email}}" title="<?php esc_attr_e('Copy', 'foodbook'); ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                </div>
                                <# } #>
                                <# if(data.order_address.billing_address) { #>
                                <span class="fbm-address-text">{{data.order_address.billing_address}}</span>
                                <# } #>
                            </div>
                        </div>
                        <# if(data.order_address.shipping_address) { #>
                        <div class="fbm-address-card">
                            <div class="fbm-address-header">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <?php esc_html_e('Shipping', 'foodbook'); ?>
                            </div>
                            <div class="fbm-address-body">
                                <# if(data.order_address.shipping_name) { #>
                                <strong>{{data.order_address.shipping_name}}</strong>
                                <# } #>
                                <span class="fbm-address-text">{{data.order_address.shipping_address}}</span>
                            </div>
                        </div>
                        <# } #>
                    </div>

                    <!-- Direction Map -->
                    <?php
                    $show_direction_map = apply_filters('foodbook_show_direction_map', true);
                    if ($show_direction_map && !empty(foodbook_getOptionData('delivery-directions-map'))): ?>
                    <# if( !data.status_button.is_kitchen_manager && !data.status_button.is_branch_manager ){ #>
                    <div class="fbm-map-area">
                        <# var address = data.order_address.shipping_address_1 ? data.order_address.shipping_address_1 : data.order_address.billing_address_1;
                        var branchAddress = data.shop_address; #>
                        <iframe src="https://www.google.com/maps/embed/v1/directions?origin={{branchAddress}}&destination={{address}}&key=<?php echo foodbook_getOptionData('google-api-key'); ?>&mode=<?php echo esc_attr(foodbook_getOptionData('delivery-transport-mode', 'driving')); ?>" width="100%" height="250" allowfullscreen style="border:0;border-radius:12px;"></iframe>
                    </div>
                    <# } #>
                    <?php endif; ?>

                    <!-- Items Table -->
                    <div class="fbm-items-section">
                        <div class="fbm-section-title">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                            <?php esc_html_e('Order Items', 'foodbook'); ?>
                        </div>
                        <table class="fbm-table">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e('Item', 'foodbook'); ?></th>
                                    <th class="fbm-center"><?php esc_html_e('Qty', 'foodbook'); ?></th>
                                    <th><?php esc_html_e('Extras', 'foodbook'); ?></th>
                                    <th class="fbm-right"><?php esc_html_e('Price', 'foodbook'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <# _.each( data.order_items, function( item ) { #>
                                <tr>
                                    <td class="fbm-item-name">{{item.item_name}}</td>
                                    <td class="fbm-center"><span class="fbm-qty-badge">{{item.item_qty}}</span></td>
                                    <td class="fbm-extras">{{{item.item_meta_data}}}</td>
                                    <td class="fbm-right fbm-price">{{{item.item_total_price}}}</td>
                                </tr>
                                <# }) #>
                                <# if(data.customer_note) { #>
                                <tr class="fbm-notes-row">
                                    <td colspan="4">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                        <strong><?php esc_html_e('Note:', 'foodbook'); ?></strong> {{data.customer_note}}
                                    </td>
                                </tr>
                                <# } #>
                            </tbody>
                        </table>

                        <!-- Totals -->
                        <div class="fbm-totals">
                            <# if(data.item_total) { #>
                            <div class="fbm-total-row">
                                <span><?php esc_html_e('Subtotal', 'foodbook'); ?></span>
                                <span>{{{data.item_total}}}</span>
                            </div>
                            <# } #>
                            <# if(data.discount_display) { #>
                            <div class="fbm-total-row fbm-discount">
                                <span><?php esc_html_e('Discount', 'foodbook'); ?> <# if(data.used_coupons) { #>({{{data.used_coupons}}})<# } #></span>
                                <span>- {{{data.discount_display}}}</span>
                            </div>
                            <# } #>
                            <# if(data.order_total_fees) { _.each(data.get_fees, function(item) { #>
                            <div class="fbm-total-row">
                                <span>{{{item.name}}}</span>
                                <span>{{{item.amount}}}</span>
                            </div>
                            <# })} #>
                            <# if(data.get_tax_totals) { _.each(data.get_tax_totals, function(item) { #>
                            <div class="fbm-total-row">
                                <span>{{{item.label}}}</span>
                                <span>{{{item.formatted_amount}}}</span>
                            </div>
                            <# })} #>
                            <# if(data.order_shipping_total) { #>
                            <div class="fbm-total-row">
                                <span><?php esc_html_e('Shipping', 'foodbook'); ?></span>
                                <span>{{{data.order_shipping_total}}}</span>
                            </div>
                            <# } #>
                            <div class="fbm-total-row fbm-grand-total">
                                <span><?php esc_html_e('Total', 'foodbook'); ?></span>
                                <span>{{{data.order_total}}}</span>
                            </div>
                        </div>
                    </div>

                    <!-- ========== TRACKING STATUS ACTIONS ========== -->
                    <# if( data.status_button.order_status != 'OF' ){ #>
                    <div class="fbm-actions-section">
                        <div class="fbm-section-title">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            <?php esc_html_e('Order Actions', 'foodbook'); ?>
                        </div>
                        <# var getStatusData = data.status_button; #>

                        <!-- Primary Actions -->
                        <div class="fbm-actions-primary">
                            <# if( getStatusData.is_not_delivery_boy ) { #>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="AO" class="fbm-action-btn fbm-action-accept {{getStatusData.status_class.ao}}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                <?php
                                $statusText = foodbook_getStatusText();
                                echo esc_html($statusText['ao']); ?>
                            </span>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="OC" class="fbm-action-btn fbm-action-cancel {{getStatusData.status_class.oc}}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                                <?php echo esc_html($statusText['oc']); ?>
                            </span>
                            <# if( getStatusData.is_branch_manager ){ #>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="STC" class="fbm-action-btn fbm-action-status {{getStatusData.status_class.stc}}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <?php echo esc_html($statusText['stc']); ?>
                            </span>
                            <# } #>
                            <# if( getStatusData.is_kitchen_manager ){ #>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="AC" class="fbm-action-btn fbm-action-status {{getStatusData.status_class.ac}}">
                                <?php echo esc_html($statusText['ac']); ?>
                            </span>
                            <# } #>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="CC" class="fbm-action-btn fbm-action-status {{getStatusData.status_class.cc}}">
                                <?php echo esc_html($statusText['cc']); ?>
                            </span>
                            <# } #>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="OWD" class="fbm-action-btn fbm-action-status {{getStatusData.status_class.owd}}">
                                <?php echo esc_html($statusText['otw']); ?>
                            </span>
                            <span data-orderid="{{data.order_id}}" data-tracking-status="DC" class="fbm-action-btn fbm-action-complete {{getStatusData.status_class.dc}}">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <?php echo esc_html($statusText['dc']); ?>
                            </span>
                        </div>

                        <!-- Secondary: Assign & Transfer -->
                        <# if( getStatusData.is_not_delivery_boy ) { #>
                        <div class="fbm-secondary-actions">
                            <div class="fbm-assign-group">
                                <label><?php esc_html_e('Delivery Boy', 'foodbook'); ?></label>
                                <div class="fbm-inline-form">
                                    <select class="fbm-select" id="delivery_boy" name="delivery_boy">
                                        <# _.each( data.delivery_boies.boies, function( item, i ) {
                                        selected = ( i == data.delivery_boies.asigned_boy ) ? 'selected' : ''; #>
                                        <option value="{{i}}" {{selected}}>{{item}}</option>
                                        <# }) #>
                                    </select>
                                    <button class="fbm-btn fbm-btn-sm" id="delivery_assign" data-orderid="{{data.order_id}}"><?php esc_html_e('Assign', 'foodbook'); ?></button>
                                </div>
                            </div>
                            <# if(data.is_multi_branch) { #>
                            <div class="fbm-assign-group">
                                <label><?php esc_html_e('Transfer Branch', 'foodbook'); ?></label>
                                <div class="fbm-inline-form">
                                    <select class="fbm-select" id="branch_list" name="branch_id">
                                        <option value=""><?php esc_html_e('Select Branch', 'foodbook'); ?></option>
                                        <# _.each( data.branch_list.branches, function( item, i ) {
                                        selected = ( i == data.branch_list.asigned_branch ) ? 'selected' : ''; #>
                                        <option value="{{i}}" {{selected}}>{{item}}</option>
                                        <# }) #>
                                    </select>
                                    <button class="fbm-btn fbm-btn-sm" id="order_transfer" data-orderid="{{data.order_id}}"><?php esc_html_e('Transfer', 'foodbook'); ?></button>
                                </div>
                            </div>
                            <input type="hidden" name="assigned-branch-id-{{data.order_id}}" id="assigned-branch-id-{{data.order_id}}" value="{{data.branch_list.asigned_branch}}" />
                            <# } #>
                        </div>
                        <# } #>
                    </div>
                    <# } #>

                </div><!-- .fbm-body -->
            </div><!-- .fbm-modal-container -->
        </div>
    </div>
</script>