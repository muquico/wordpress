    (function ($) {
        "use strict";
        
        var foodbookAdmin = {
            lastButtonClicked: 'admin-order-date-filter',
            pendingRowActions:[],
            pendingListActions:[],

            init: function () {
                console.log('[FoodBook] admin.js init started');
                var $this = this;

                console.log('[FoodBook] Checking if wp.colorPicker is available:', typeof wp.colorPicker !== 'undefined');
                
                /**
                 * datepicker init for Date filter 
                 * { dateFormat: 'dd-mm-yy' }
                 * 
                 */

                var currentDate = new Date();
                var formattedDate = (currentDate.getMonth() + 1) + '/' + currentDate.getDate() + '/' + currentDate.getFullYear();
                $("#admin-order-date-picker").datepicker({
                    dateFormat: adminFoodbookobj.datepicker_format,
                        inline: true,
                        defaultDate: currentDate,
                    onSelect: function(dateText, inst) { 
                        var date = $(this).datepicker('getDate'),
                            day  = date.getDate(),  
                            month = date.getMonth() + 1,              
                            year =  date.getFullYear();

                        $(this).data( 'getdate', month+ '/' + day + '/' + year );
                    }
                }).data('getdate', formattedDate);
                
                $("#admin-delivery-date-picker").datepicker({
                    dateFormat: adminFoodbookobj.datepicker_format,
                        inline: true,
                        defaultDate: currentDate,
                    onSelect: function(dateText, inst) { 
                        var date = $(this).datepicker('getDate'),
                            day  = date.getDate(),  
                            month = date.getMonth() + 1,              
                            year =  date.getFullYear();

                        $(this).data( 'getdate', month+ '/' + day + '/' + year );
                        
                    }
                }).data('getdate', formattedDate);
                // Time picker
                let $timeFormat = 'h:mm tt';;

                if( adminFoodbookobj.time_format == '24' ) {
                    $timeFormat = 'hh:mm tt';
                }
                        
                $('.time-picker').mdtimepicker({
                    // format of the input value
                    format: $timeFormat,
                    clearBtn: true,
                });

                // admin settings conditional field
                $this.conditionalField();

                // admin settings tab
                $this.adminSettingsTab();

                // zip code repeter
                $this.zipCodeRepeater();

                // Zip code repeter multi input
                $this.zipCodeRepeaterMultiInput();

                // km Delivery Fee repeter
                $this.kmDeliveryFeeRepeaterField();
                
                // add branch repeter
                $this.addBranchRepeater();

                // Media uploader
                $this.mediaUploader();

                // color picker
                $this.colorPicker();

                // Order view modal
                $this.OrderViewModal();
                $this.OrderViewModalClose();

                // pre order data filter
                $this.preOrderDataFilter();

                // pre order data filter
                $this.deliveryDateFilter();
                
                // pre order data filter
                $this.currentOrdersFilter();

                // Toggle switch: Current Orders ↔ Preorders
                $this.orderTypeToggleSwitch();

                // admin Default order list
                $this.adminDefaultOrderList();

                // admin order list by filter
                $this.adminFilterOrderList();

                // Order Tracking status chnage 
                $this.orderTrackingStatusChange();

                // Delivery boy assign ajax handler
                $this.deliveryAssign();

                console.log('[FoodBook] Calling OrderBranchTransfer...');
                // Order branch transfer ajax handler
                $this.OrderBranchTransfer();
                console.log('[FoodBook] OrderBranchTransfer called.');

                // invoice print
                $this.invoicePrint();

                // Shortcode Generator
                $this.shortcodeGenerator();

                $this.notificationClickedHandler();

                // Admin new order notification 
                if( adminFoodbookobj.is_branch_order ) {
                    $this.newOrderNotification();
                    $this.realtimeUpdateOrderStatus();
                } 
                $(document).on('click','.fb-admin-btn, .delivery-date-filter, .preorder-date-filter, .current-orders-filter', function () {
                    $this.recordButtonClick(this.id);
                    
                });

                $(document).ready(function () {
                    $this.handleDateRangePickerInit();               
                    var $rangeEl = $('#foodbook-report-date-range');
                    var drp = $rangeEl.length ? $rangeEl.data('daterangepicker') : null;
                    if (drp && drp.startDate && drp.endDate) {
                        const startDate = drp.startDate.format('MM/DD/YYYY');
                        const endDate = drp.endDate.format('MM/DD/YYYY');
                        const selectedBranch = $('#fb_pickup_branch').val();
                        $this.retriveOrderReportByDateAndBranch(startDate, endDate, selectedBranch);
                    }
                });

                $this.retriveOrderReport();
                $this.handleReportDonwloadClick();
            
                
            },
            handleDateRangePickerInit: function() {
                const dateRangePicker = $("#foodbook-report-date-range");
                // Check if daterangepicker library is loaded before initializing
                if (dateRangePicker.length && typeof $.fn.daterangepicker === 'function') {
                    dateRangePicker.daterangepicker({
                        locale: {
                            format: "MM/DD/YYYY"
                        },
                        opens: "left"
                    }, function(start, end, label) {
                        $('#foodbook-report-date-range span').html(
                            start.format('MM/DD/YYYY') + ' - ' + end.format('MM/DD/YYYY')
                        );
                    });
            
                    const today = moment();
                    $('#foodbook-report-date-range span').html(
                        today.format('MM/DD/YYYY') + ' - ' + today.format('MM/DD/YYYY')
                    );
                }
            },
            recordButtonClick: function (buttonId) {
                this.lastButtonClicked = buttonId;
            },
            notificationClickedHandler: function() {
                let $this = this;
                $(document).on( 'click', '.fb-admin-order-push-notification', function() {
                    $this.recordButtonClick("admin-current-orders");
                    $(document).find('.current-orders-filter').click();
                });
            },
            colorPicker: function () {
            try {
                if (typeof jQuery.fn.wpColorPicker === 'function') {
                    $('.fb-color-field').wpColorPicker();
                }
            } catch(e) {
                console.warn('[FoodBook] wpColorPicker not available:', e.message);
            }
        },
        conditionalField: function () {

            /**
             * Conditional field for settings option
             */

                let addressFields = $('.fb-address-conditional-field'),
                    zipFields     = $('.fb-zip-conditional-field'),
                    branchAddressFields = $('.tatCmf-branch-address-field'),
                    branchZipFields     = $('.tatCmf-branch-zip-code-field');

                // Onchange event
                $('[name="foodbook_options[location_type]"]').on( 'change', function() {

                    let $this = $(this);

                    if( $this.val() == 'address' ) {
                    addressFields.show('slow');
                    zipFields.hide('slow');
                    }else {
                        addressFields.hide('slow');
                        zipFields.show('slow');
                    }

                } )

                // Default
                
                if( $('[name="foodbook_options[location_type]"]').val() == 'address' ) {
                    addressFields.show('slow');
                    zipFields.hide('slow');
                } else {
                    addressFields.hide('slow');
                    zipFields.show('slow');
                }

                /**
                 * Conditional field for add/edit branch option 
                 */

                if( adminFoodbookobj.location_type == 'zip' ) {
                    branchAddressFields.hide();
                    branchZipFields.show();
                } else {
                    branchAddressFields.show();
                    branchZipFields.hide();
                }


            },
            adminSettingsTab: function () {

                // Tab
                var tabSelect = $('[data-tab-select]');
                var tab = $('[data-tab]');
                tabSelect.each(function () {
                    var tabText = $(this).data('tab-select');
                    $(this).on('click', function () {
                        localStorage.setItem("tabActivation", tabText);
                        
                        $(this).addClass('active').siblings().removeClass('active');
                        tab.each(function () {
                            if (tabText === $(this).data('tab')) {
                                $(this).fadeIn(500).siblings().hide(); // for click
                                // $(this).fadeIn(500).siblings().stop().hide(); // active if hover
                                $(this).addClass('active').siblings().removeClass('active');
                            }
                        });
                    });
                    if ($(this).hasClass('active')) {
                        tab.each(function () {
                            if (tabText === $(this).data('tab')) {
                                $(this).addClass('active');
                            }
                            if ($(this).hasClass('active')) {
                                $(this).show().siblings().hide();

                            }
                        });
                    }
                });

                // localStorage.removeItem("tabActivation");
                
                // Check active tab
                let activateTab = localStorage.getItem("tabActivation");

                if( activateTab ) {
                    $('[data-tab-select="'+activateTab+'"]').addClass('active').siblings().removeClass('active');
                    $('[data-tab="'+activateTab+'"]').show().siblings().hide();
                }

                /*******************************
                 * Inner Tabs
                 * *****************************/

                let innerTabSelect = $('[data-innertab]'),
                tabContent = $('[data-innertab-content]');

                innerTabSelect.on('click', function() {
                    
                    let tabId = $(this).data('innertab');
                    localStorage.setItem("innertabActivation", tabId);
                    $(this).addClass('active').siblings().removeClass('active');
                    $('[data-innertab-content="'+tabId+'"]').addClass('active').fadeIn(500).siblings('.settings-inner-tab-content').removeClass('active').hide();

                });

                // Check active tab
                let innerActivatedTab = localStorage.getItem("innertabActivation");
                if( innerActivatedTab ) {
                    $('[data-innertab="'+innerActivatedTab+'"]').addClass('active').siblings().removeClass('active');
                    $('[data-innertab-content="'+innerActivatedTab+'"]').show().siblings('.settings-inner-tab-content').hide();
                } 

                //
                $('[data-innertab].active').each( function() {
                    let t = $(this).data('innertab');
                    $('#'+t).show()
                } )   

            },
            zipCodeRepeater: function () {

                $(document).on('click', '.addtime', function (e) {

                    e.preventDefault();

                    var $this = $(this);

                    var inner = $this.parent().find('.field-wrapper'),
                        $name = inner.data('name');
                        
                    var $new_repeater = '';
                    $new_repeater += '<div class="single-field">';
                    $new_repeater += '<input type="text" name="foodbook_options['+$name+'][]" />';
                    $new_repeater += '<span class="removetime fb-admin-btn">Remove</span>';
                    $new_repeater += '</div>';

                    inner.append($new_repeater);

                })

                //
                $(document).on('click', '.removetime', function () {
                    var $this = $(this);
                    $this.parent().remove();
                })


            },
            zipCodeRepeaterMultiInput: function () {

                $(document).on('click', '.addRepeaterFieldMultiInput', function (e) {

                    e.preventDefault();

                    var $this = $(this);

                    var inner = $this.parent().find('.field-wrapper'),
                        $name = inner.data('name');

                    var $count = inner.find( '.single-field' ).length;

                    var $new_repeater = '';
                    $new_repeater += '<div class="single-field">';
                    $new_repeater += '<input type="text" name="'+$name+'['+$count+'][code]" placeholder="Zip Code" />';
                    $new_repeater += '<input type="text" name="'+$name+'['+$count+'][fee]" placeholder="fee" />';
                    $new_repeater += '<span class="removetime fb-admin-btn">Remove</span>';
                    $new_repeater += '</div>';

                    inner.append($new_repeater);

                    $count++;

                })

                //
                $(document).on('click', '.removetime', function () {
                    var $this = $(this);
                    $this.parent().remove();
                })


            },
            kmDeliveryFeeRepeaterField: function() {

                var $count = $( '.km-single-field' ).length;
                // Text Repeater Field
                $(document).on('click', '.addkmRepeaterField', function (e) {

                    var inner = $(this).parent().find('.field-wrapper'),
                        $name = inner.data('name');

                    var $new_repeater = '';
                    $new_repeater += '<div class="single-field">';
                    $new_repeater += '<input type="number" name="'+$name+'['+$count+'][km]" placeholder="Kilometer" step="0.1" />';
                    $new_repeater += '<input type="number" name="'+$name+'['+$count+'][fee]" placeholder="Fee" step="0.1" />';
                    $new_repeater += '<span class="removeRepeaterField fb-admin-btn">Remove</span>';
                    $new_repeater += '</div>';

                    $count++;
                    inner.append($new_repeater);

                })
                //
                $(document).on('click', '.removeRepeaterField', function () {
                    var $this = $(this);
                    $this.parent().remove();
                })

            },
            addBranchRepeater: function () {

                $(document).on('click', '.addbranch', function (e) {

                    e.preventDefault();

                    var $this = $(this);

                    var inner = $this.parent().find('.field-wrapper');

                    var $new_repeater = '';
                    $new_repeater += '<div class="single-field">';
                    $new_repeater += '<input type="text" name="foodbook_options[branch_name][]" />';
                    $new_repeater += '<span class="removebranch fb-admin-btn">Remove</span>';
                    $new_repeater += '</div>';

                    inner.append($new_repeater);

                })

                //
                $(document).on('click', '.removebranch', function () {
                    var $this = $(this);
                    $this.parent().remove();
                })
            },
            mediaUploader: function () {

                // Media Upload
                var mediaUploader, t;

                $('.foodbook_image_upload_btn').on('click', function (e) {

                    e.preventDefault();

                    t = $(this).parent().find('.foodbook_background_image');

                    if (mediaUploader) {
                        mediaUploader.open();
                        return;
                    }
                    mediaUploader = wp.media.frames.file_frame = wp.media({
                        title: 'Choose Image',
                        button: {
                            text: 'Choose Image'
                        }, multiple: false
                    });
                    mediaUploader.on('select', function () {
                        var attachment = mediaUploader.state().get('selection').first().toJSON();

                        t.val(attachment.url)

                    });
                    mediaUploader.open();
                });

            },
            // OrderViewModal: function () {
            //     let $this = this;
            //     // Modal Open Event
            //     $(document).on('click', '.fb-view-order', function () {

            //         console.log( $(this).parent().find('.fb_popup_modal') );

            //         $(this).parent().find('.fb_popup_modal').addClass('open').fadeIn('300');
            //         $("body").addClass('fbPopupModal-opened');

            //         $this.pendingRowActions= [];
            //         $this.pendingListActions= [];

            //     });

            //     function removeModal() {
            //         $('.fb_popup_modal').removeClass('open').fadeOut('300')
            //         $("body").removeClass('fbPopupModal-opened');

            //         if($this.pendingListActions.length > 0) //    whole list will be updated, row updation is not needed
            //             $this.pendingListActions[0]();
            //         else if($this.pendingRowActions.length > 0 && $this.pendingListActions.length == 0 )//update    
            //             $this.pendingRowActions[0]();
            //         $this.pendingRowActions= [];
            //         $this.pendingListActions= [];
            //     }

            //     // Modal Close event
            //     $(document).on('click', '.fb_close_modal', removeModal)

            //     $(document).on('click', '.fb_popup_modal', function (e) {
            //         let isShow = e.target === e.currentTarget;

            //         if (isShow) {
            //             removeModal();
            //         }
            //     })

            //     $(document).on('keydown', function (e) {
            //         if (e.key === 'Escape') {
            //             removeModal();
            //         }
            //     })

            // },
            OrderViewModal: function () {
                let $that = this;
                
                // Use admin-specific guard to avoid conflict with foodbook.js
                if (window.__fbAdminViewOrderBound) {
                    return;
                }
                window.__fbAdminViewOrderBound = true;
                
                $(document).on("click", ".fb-view-order", function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    let $this = $(this),
                        $body = $("body"),
                        $id = $this.data("order-id");
                    
                    if (!$id) {
                        console.error("[FoodBook Admin] No order ID found");
                        return;
                    }
                    
                    // Prevent double clicks
                    if ($this.prop("disabled") || $this.hasClass("loading")) {
                        return;
                    }
                    
                    // Remove any existing modal
                    $(".orderadmin_popup_modal").remove();
                    $body.removeClass("fbPopupModal-opened");
                    
                    // Show loading state
                    $this.addClass("loading").prop("disabled", true);
                    var originalText = $this.text();
                    $this.text("Loading...");

                    $.ajax({
                        type: "post",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_data_action",
                            order_id: $id,
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function (res) {
                            try {
                                let r = typeof res === "object" ? res : JSON.parse(res);
                                // Modal wrapper
                                let modalTemp = wp.template("fb_order_modal");
                                let modal = modalTemp(r);

                                $body.append(modal);
                                $body.addClass("fbPopupModal-opened");
                                $body.find(".fb_popup_modal").fadeIn("300");

                                // Re-bind reminder events after modal is loaded
                                if (typeof window.FoodbookOrderReminders !== 'undefined' && window.FoodbookOrderReminders.bindUIEvents) {
                                    window.FoodbookOrderReminders.bindUIEvents();
                                }
                            } catch (err) {
                                console.error("[FoodBook Admin] Error parsing order data:", err);
                                alert("Error loading order details. Please try again.");
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error("[FoodBook Admin] AJAX error:", error);
                            alert("Error loading order details. Please check your connection.");
                        },
                        complete: function () {
                            $this.removeClass("loading").prop("disabled", false).text(originalText);
                        }
                    });
                });
            },
            OrderViewModalClose: function () {
                function removeModal() {
                    $(".fb_popup_modal").removeClass("open").fadeOut("300", function () {
                        // Remove from DOM immediately after fade-out completes to prevent flash
                        $(document).find(".orderadmin_popup_modal").remove();
                    });
                    $("body").removeClass("fbPopupModal-opened");
                }

                //
                $(document).on("click", ".fb_close_modal", removeModal);

                if (adminFoodbookobj.is_active_modal_close_btn) {
                    $(".fb_popup_modal").on("click", function (e) {
                        let isShow = e.target === e.currentTarget;

                        if (isShow) {
                            removeModal();
                        }
                    });

                    $(document).on("keydown", function (e) {
                        if (e.key === "Escape") {
                            removeModal();
                        }
                    });
                }
            },
            adminDefaultOrderList: function (wasPendingCall) {

                let $this = this;

                if ( $('#foodbook_filter').length ) {

                    // DataTable Default
                    $.ajax({

                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_filter_by_date_action",
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        beforeSend: function () {
                            if(!(wasPendingCall === true)){  
                                $('#admin-branch-order-list').html('<h3 class="order-loading">Loading.........</h3>')
                            }
                        },
                        success: function (res) {

                            $('#dtable').html(res)

                            // Destroy existing DataTable if it exists
                            if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                $('.foodbook-order-list').DataTable().destroy();
                            }

                            $('.foodbook-order-list').DataTable({
                                order: [[0, "desc"]],
                                language: {
                                    emptyTable: adminFoodbookobj.get_text.no_order_found   // Customize your message here
                                }
                            })

                            // Order statistic
                            $this.orderStatistic();
                            // ajax get order status notification count
                            $this.notificationCount();

                        }

                    })

                    // Click filter
                    $(document).on('click', '[data-filter]', function () {

                        var t = $(this).data('filter');
                        
                        $('.foodbook-order-list').DataTable().column(5).search(t,false, false).draw();

                    })

                }

            },
            adminFilterOrderList: function () {

                var $that = this;

                $(document).on('submit', '#foodbook_filter', function (e) {

                    e.preventDefault();
                    //
                    $that.orderStatistic();

                    var $date       = $('.order-date').val(),
                        $formatedDate = $('[data-getdate]').data('getdate'),
                        $branch     = $('#order-branch').val(),
                        $branchName = $('#order-branch option:selected').text();
                    var today = new Date().toLocaleDateString('en-US', { month: 'numeric', day: 'numeric', year: 'numeric' });  
                    var optionalParameter= { orderType: $("#foodbook_pos_order_types").val(),posMachine:$("#foodbook_admin_pos_machine").val() };
                    
        

                    $('.current-date').text($date);

                    // AJAX 
                    $.ajax({

                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_filter_by_date_action",
                            date: $formatedDate,
                            branch: $branch,
                            optionalParameter: JSON.stringify(optionalParameter),
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        beforeSend: function () {
                            $('#admin-branch-order-list').html('<h3 class="order-loading">Loading.........</h3>')
                        },
                        success: function (res) {
                            
                            $('.branch-order').show();
                            $('.statistics-area').show();

                            $('.branch-name').text( $branchName );
                            $('#dtable').html(res)

                            // Destroy existing DataTable if it exists
                            if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                $('.foodbook-order-list').DataTable().destroy();
                            }

                            $('.foodbook-order-list').DataTable({
                                order: [[0, "desc"]],
                                language: {
                                    emptyTable: adminFoodbookobj.get_text.no_order_found   // Customize your message here
                                }
                            })
                            $that.orderStatistic(null,optionalParameter);
                            $that.notificationCount(null,optionalParameter);

                        }

                    })

                })


            },
            orderTrackingStatusChange: function () {

                var $that = this;

                $(document).on('click', '[data-tracking-status]', function () {

                    var $this = $(this),
                        $orderID = $this.data('orderid'),
                        $status = $this.data('tracking-status');
                        var optionalParameter= { orderType: $("#foodbook_pos_order_types").val(),posMachine:$("#foodbook_admin_pos_machine").val() };
                    
                    $.ajax({
                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_tracking_status_action",
                            orderId: $orderID,
                            status: $status,
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function (res) {
                            $('.status-active').removeClass('status-active')
                            $this.addClass('status-active')
                            $this.prevAll().addClass("fb-d-none")

                            $that.orderStatistic();
                            $that.notificationCount();
                            $that.updateOrderColumnByid($orderID);
                        }
                    })

                })
                // Status Change from table
                $(document).on( 'change', '[name="fb_quick_status_change"]', function (e) {

                    e.preventDefault();

                    let $this = $(this),
                        $order_id = $this.data('orderid'),
                        $order_status = $this.val();
                    var optionalParameter= { orderType: $("#foodbook_pos_order_types").val(),posMachine:$("#foodbook_admin_pos_machine").val() };    
                    if($order_status != '')
                        $.ajax({
                            type: "POST",
                            url: adminFoodbookobj.ajaxurl,
                            data: {
                                action: "order_tracking_status_action",
                                orderId: $order_id,
                                status: $order_status,
                                optionalParameter: JSON.stringify(optionalParameter),
                                security: adminFoodbookobj.ajaxSecurity
                            },
                            beforeSend: function() {
                                var workingText = adminFoodbookobj.get_text.working || "Working";
                                $this.closest('td').find('.loading-area').empty().append('<p style="color:green;font-weight:600;">'+workingText+'..........</p>');
                            },
                            success: function (res) {
                                
                                if( res == 'success' ) {
                                
                                    var statusChangeText = adminFoodbookobj.get_text.status_has_been_changed || "Status has been changed";                      
                                    $this.closest('td').find('.loading-area').empty().append('<p style="color:green;font-weight:600;">'+statusChangeText+'.</p>');  
                                    $that.orderStatistic(null,optionalParameter);
                                    $that.notificationCount(null,optionalParameter);
                                    $that.updateOrderRowByid($order_id);
                                    //$that.updateOrderColumnByid($order_id);
                                        
                                // location.reload(true);
                                }
                            }
                        })

                })

            },
            updateOrderRowByid:function( $order_id){
                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "manager_get_order_row_content_by_id",
                        orderId: $order_id,
                        security: adminFoodbookobj.ajaxSecurity
                    
                    },
                    success: function (res) {
                        $('#datable-row-id-'+ $order_id).html($(res).html());
                    
                    }
                });  

            },
            realtimeUpdateOrderStatus: function () {

                let $that = this;
                
                // Ask server for updates every tick
                $(document).on('heartbeat-send', function (e, data) {
                    
                    data.get_order_status_updates = true;
                });

                // Receive updates
                $(document).on('heartbeat-tick', function (e, data) {
                    
                    if (data.fb_status_update) {

                        $.each(data.fb_status_update, function (orderId, timestamp) {
                            
                            $that.updateOrderRowByid(orderId);

                        });

                    }

                });

                // Make it refresh faster (15s default, 5s here)
                wp.heartbeat.interval('fast');
                
            },
            updateOrderColumnByid:function( $order_id){
                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "get_order_row_content_by_id",
                        orderId: $order_id,
                        security: adminFoodbookobj.ajaxSecurity
                    
                    },
                    success: function (res) {
                        var $responseHtml = $(res);                    
                        var $orderRow = $('#datable-row-id-' + $order_id);                                  
                        $orderRow.find('td:eq(5)').html($responseHtml.find('td:eq(5)').html());         
                        $orderRow.find('td:eq(6)').html($responseHtml.find('td:eq(6)').html());
                        
                        // If active pos plugin
                        if ( $orderRow[0].cells.length == 9 ) {
                            $orderRow.find('td:eq(7)').html($responseHtml.find('td:eq(7)').html());
                        }

                    }
                });  

            },
            preOrderDataFilter: function() {

                let filter = $(document).find('.preorder-date-filter'),
                    current_orders_filter = $(document).find('.current-orders-filter'),
                    $this = this;

                filter.on( 'click', function( e ) {

                    e.preventDefault();
                    

                    let $this   = $( this ),
                        $date   = $this.closest('.fb_input_wrapper').find('[data-getdate]').data('getdate'),
                        $branch = $this.closest('.fb_input_wrapper').find('#order-branch').val(),
                        $allPreorder = $this.data('all-preorder');
                    
                    $.ajax({

                        type: "post",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_filter_by_date_action",
                            date: $date,
                            branch: $branch,
                            preorder: $allPreorder,
                            queryType: 'preorder',
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function ( res ) {
                            $('.branch-order').hide();
                            $('.statistics-area').hide();
                            $('#dtable').html(res);

                            // Destroy existing DataTable if it exists
                            if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                $('.foodbook-order-list').DataTable().destroy();
                            }

                            $('.foodbook-order-list').DataTable({responsive: true, order: [[0, "desc"]],
                            language: {
                                emptyTable: adminFoodbookobj.get_text.no_order_found   // Customize your message here
                            } })
                        }

                    })

                } )

            },
            deliveryDateFilter: function() {

                let filter = $(document).find('.delivery-date-filter'),
                    current_orders_filter = $(document).find('.current-orders-filter'),
                    $this = this;

                filter.on( 'click', function( e ) {
                
                    e.preventDefault();

                    let $this   = $( this ),
                        $date   =   $("#admin-delivery-date-picker").data('getdate'),
                        $branch = $this.closest('.fb_input_wrapper').find('#order-branch').val(),
                        $allPreorder = $this.data('all-preorder');

                    $.ajax({

                        type: "post",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_filter_by_date_action",
                            date: $date,
                            branch: $branch,
                            preorder: $allPreorder,
                            queryType: 'preorder',
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function ( res ) {
                            $('.branch-order').hide();
                            $('.statistics-area').hide();

                            $('#dtable').html(res);

                            // Destroy existing DataTable if it exists
                            if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                $('.foodbook-order-list').DataTable().destroy();
                            }

                            $('.foodbook-order-list').DataTable({
                                order: [[0, "desc"]],
                                language: {
                                    emptyTable: adminFoodbookobj.get_text.no_order_found   // Customize your message here
                                }
                            })
                            
                        }

                    })

                } )

            },
            currentOrdersFilter: function() {

                var filter = $(document).find('.preorder-date-filter'),
                current_orders_filter = $(document).find('.current-orders-filter'),
                $this = this;
            
                current_orders_filter.on( 'click', function( e ) {        
                e.preventDefault();        
                
            
                var today = new Date().toLocaleDateString('en-US', { month: 'numeric', day: 'numeric', year: 'numeric' });         
                //$('.order-date').datepicker('setDate', new Date());
                var currentDate = new Date();
                var formattedDate = (currentDate.getMonth() + 1) + '/' + currentDate.getDate() + '/' + currentDate.getFullYear();
                $("#admin-order-date-picker").datepicker({
                        dateFormat: adminFoodbookobj.datepicker_format,
                        inline: true,
                        defaultDate: currentDate,
                        onSelect: function(dateText, inst) { 
                            var date = $(this).datepicker('getDate'),
                                day  = date.getDate(),  
                                month = date.getMonth() + 1,              
                                year =  date.getFullYear();

                            $(this).data( 'getdate', month+ '/' + day + '/' + year );
                        }
                    }).data('getdate', formattedDate);
                
            
            
                $.ajax({        
                        type: "post",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                        action: "order_filter_by_date_action",
                        date: today,
                        security: adminFoodbookobj.ajaxSecurity
                    
                        },
                        success: function ( res ) {
            
                            $('.branch-order').show();
                            $('.statistics-area').show();
                            $('#dtable').html(res);                  
                
                            $this.orderStatistic(today);
                            // update order status notification number
                            $this.notificationCount(today);
                            // update Data table

                            // Destroy existing DataTable if it exists
                            if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                $('.foodbook-order-list').DataTable().destroy();
                            }

                            $('.foodbook-order-list').DataTable({
                                order: [[0, "desc"]],
                                language: {
                                    emptyTable: adminFoodbookobj.get_text.no_order_found   // Customize your message here
                                }
                            })
                
                        }
            
                    })
            
                })
            
            },

            /**
             * Toggle Switch: Current Orders ↔ Preorders
             * Switches between current day orders and scheduled preorders
             */
            orderTypeToggleSwitch: function() {
                var $this = this;
                var $toggle = $('#order-type-switch');
                var $preorderDatePicker = $("#admin-delivery-date-picker");
                var $orderDatePicker = $("#admin-order-date-picker");

                $toggle.on('change', function() {
                    var isPreorder = $(this).is(':checked');

                    if (isPreorder) {
                        // Switch to PREORDERS mode
                        var deliveryDate = $preorderDatePicker.data('getdate') || foodbook_current_date();

                        $.ajax({
                            type: "post",
                            url: adminFoodbookobj.ajaxurl,
                            data: {
                                action: "order_filter_by_date_action",
                                date: deliveryDate,
                                preorder: "PO",
                                queryType: 'preorder',
                                security: adminFoodbookobj.ajaxSecurity
                            },
                            success: function(res) {
                                $('.branch-order').hide();
                                $('.statistics-area').hide();
                                $('#dtable').html(res);

                                // Destroy existing DataTable if it exists
                                if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                    $('.foodbook-order-list').DataTable().destroy();
                                }

                                $('.foodbook-order-list').DataTable({
                                    responsive: true,
                                    order: [[0, "desc"]]
                                });
                            }
                        });

                    } else {
                        // Switch to CURRENT ORDERS mode
                        var today = new Date().toLocaleDateString('en-US', {
                            month: 'numeric', day: 'numeric', year: 'numeric'
                        });

                        // Reset order date picker to today
                        var currentDate = new Date();
                        var formattedDate = (currentDate.getMonth() + 1) + '/' +
                                            currentDate.getDate() + '/' +
                                            currentDate.getFullYear();

                        $orderDatePicker.datepicker('setDate', currentDate);
                        $orderDatePicker.data('getdate', formattedDate);

                        $.ajax({
                            type: "post",
                            url: adminFoodbookobj.ajaxurl,
                            data: {
                                action: "order_filter_by_date_action",
                                date: today,
                                security: adminFoodbookobj.ajaxSecurity
                            },
                            success: function(res) {
                                $('.branch-order').show();
                                $('.statistics-area').show();
                                $('#dtable').html(res);

                                $this.orderStatistic(today);
                                $this.notificationCount(today);

                                // Destroy existing DataTable if it exists
                                if ($.fn.DataTable.isDataTable('.foodbook-order-list')) {
                                    $('.foodbook-order-list').DataTable().destroy();
                                }

                                $('.foodbook-order-list').DataTable({
                                    order: [[0, "desc"]]
                                });
                            }
                        });
                    }
                });
            },

            notificationCount: function (optionalDate=null,optionalParameter=null) {

                var $date = optionalDate || $('[data-getdate]').data('getdate'),
                    $branch = $('#order-branch').val();

                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "notification_number_action",
                        date: $date,
                        branche_id: $branch,
                        optionalParameter: JSON.stringify(optionalParameter),
                        security: adminFoodbookobj.ajaxSecurity
                    },
                    success: function (res) {
                        $('.fb-order-notification').html(res)
                        
                    }
                })

            },
            deliveryAssign: function () {

                $(document).on('click', '#delivery_assign', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var $this = $(this),
                        $parent = $this.parent(),
                        $deliverySelect = $this.parent().find('#delivery_boy'),
                        $boy_id = $deliverySelect.val(),
                        $orderId = $this.data('orderid');

                    // Validación: verificar que boy_id y orderId existan
                    if (!$boy_id || !$orderId) {
                        $('.assigned-alert').remove();
                        $parent.append('<p class="assigned-alert" style="color:#ef4444;">Error: Seleccione un domiciliario</p>');
                        setTimeout(function() { $('.assigned-alert').remove(); }, 3000);
                        return;
                    }

                    $.ajax({
                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_delivery_boy_assign_action",
                            boy_id: $boy_id,
                            orderId: $orderId,
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function (res) {

                            $('.assigned-alert').remove();

                            if (res.success == true) {

                                $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.boy_assigned_success+'</p>');

                            } else {
                                $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.boy_assigned_failed+'</p>');
                            }

                            // Auto-remover mensaje después de 3 segundos
                            setTimeout(function() { $('.assigned-alert').remove(); }, 3000);

                        },
                        error: function(xhr, status, error) {
                            $('.assigned-alert').remove();
                            $parent.append('<p class="assigned-alert" style="color:#ef4444;">Error de conexión</p>');
                            setTimeout(function() { $('.assigned-alert').remove(); }, 3000);
                        }
                    })

                })

            },
            repopulateDeliveryBoySelect: function(branchId, orderId) {
                var branchDeliveryBoys = adminFoodbookobj.branch_delivery_boys[branchId];
                var $assignedBranchIdElement = $('#assigned-branch-id-' + orderId);
                var $deliveryBoySelect = $assignedBranchIdElement.closest('.fb_modal_content').find('#delivery_boy');

                // Clear the delivery boy select options
                $deliveryBoySelect.empty();
                if (branchDeliveryBoys) {
                    $.each(branchDeliveryBoys, function(userId, userName) {
                        var option = $('<option></option>')
                            .attr('value', userId)
                            .text(userName);
                        $deliveryBoySelect.append(option);
                    });
                }
            },
            OrderBranchTransfer: function () {
                var $that = this;
                $(document).on('click', '#order_transfer', function (e) {
                    e.preventDefault();
                    e.stopPropagation();

                    var $this = $(this),
                        $parent = $this.parent(),
                        $branchSelect = $this.parent().find('#branch_list'),
                        $new_branch_id = parseInt($branchSelect.val()),
                        $orderId = $this.data('orderid');

                    var $assigned_branch_id = parseInt( $('#assigned-branch-id-'+$orderId).val());

                    try {
                        console.log('[FoodBook][OrderBranchTransfer] click', {
                            orderId: $orderId,
                            selected_branch_raw: $branchSelect.val(),
                            selected_branch_id: $new_branch_id,
                            assigned_branch_raw: $('#assigned-branch-id-'+$orderId).val(),
                            assigned_branch_id: $assigned_branch_id,
                            ajaxurl: (typeof adminFoodbookobj !== 'undefined') ? adminFoodbookobj.ajaxurl : undefined,
                            has_nonce: (typeof adminFoodbookobj !== 'undefined') ? !!adminFoodbookobj.ajaxSecurity : false
                        });
                    } catch(ex) {}

                    if (isNaN($new_branch_id) || !$orderId) {
                        $('.assigned-alert').remove();
                        $parent.append('<p class="assigned-alert" style="color:#ef4444;">Error: Seleccione una sede válida</p>');
                        setTimeout(function() { $('.assigned-alert').remove(); }, 3000);
                        return;
                    }

                    if (isNaN($assigned_branch_id)) {
                        $assigned_branch_id = 0;
                    }

                    if ($new_branch_id === $assigned_branch_id) {
                        $('.assigned-alert').remove();
                        $parent.append('<p class="assigned-alert" style="color:#f59e0b;">Seleccione una sede diferente para transferir</p>');
                        setTimeout(function() { $('.assigned-alert').remove(); }, 3000);
                        return;
                    }

                    var $branchName = '';
                    try {
                        $branchName = $branchSelect.find('option:selected').text() || '';
                    } catch(ex) {}

                    if (!confirm('¿Transferir el pedido #' + $orderId + ' a ' + ($branchName ? $branchName : ('sucursal #' + $new_branch_id)) + '?')) {
                        return;
                    }

                    var originalBtnHtml = $this.html();
                    $this.prop('disabled', true);
                    $branchSelect.prop('disabled', true);
                    $this.html('Transfiriendo...');

                    $.ajax({
                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_branch_transfer_action",
                            branch_id: $new_branch_id,
                            orderId: $orderId,
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        dataType: 'json',
                        beforeSend: function() {
                            try {
                                console.log('[FoodBook][OrderBranchTransfer] ajax beforeSend', {
                                    url: adminFoodbookobj.ajaxurl,
                                    action: 'order_branch_transfer_action',
                                    branch_id: $new_branch_id,
                                    orderId: $orderId
                                });
                            } catch(ex) {}
                        },
                        success: function (res) {

                            $('.assigned-alert').remove();

                            try {
                                console.log('[FoodBook][OrderBranchTransfer] ajax success', res);
                            } catch(ex) {}

                            if (res && res.success == true) {

                                var okMsg = adminFoodbookobj.get_text.Order_transfer_success;
                                if (res.data && res.data.message) {
                                    okMsg = res.data.message;
                                }
                                $parent.append('<p class="assigned-alert" style="color:#22c55e;">'+ okMsg +'</p>');
                                
                                $('#assigned-branch-id-'+$orderId).val($new_branch_id)
                                $that.repopulateDeliveryBoySelect($new_branch_id,$orderId);


                                if($that.lastButtonClicked=="admin-order-date-filter" ){  // update the statistics and count with selected   date                                
                                    $that.orderStatistic($('#admin-order-date-picker').data('getdate'));                                    
                                    $that.notificationCount($('#admin-order-date-picker').data('getdate'));
                                }else if( $that.lastButtonClicked=="admin-current-orders"){ // update the statistics and count with today
                                    var today = new Date().toLocaleDateString('en-US', { month: 'numeric', day: 'numeric', year: 'numeric' });                                   
                                    $that.orderStatistic(today);                                    
                                    $that.notificationCount(today);
                                }

                                var selected_branch_id = $assigned_branch_id ;
                                var $parent_element = null
                                
                                if($that.lastButtonClicked=="admin-order-date-filter"||$that.lastButtonClicked=="admin-current-orders"){
                                
                                    var $button = $('#' + $that.lastButtonClicked);
                                    if ($button.length) {
                                        $parent_element = $button.closest('form');
                                    }

                                }else if($that.lastButtonClicked=="admin-delivery-date-filter"||$that.lastButtonClicked=="admin-all-pre-order"){
                                    
                                    var $button = $('#' + $that.lastButtonClicked);
                                    if ($button.length) {
                                        $parent_element = $button.closest('.fb_input_wrapper');
                                    }
                                    
                                }

                                if($parent_element != null){
                                    var $select = $parent_element.find('select');
                                    selected_branch_id = parseInt($select.val());
                                }                              
                                
                                if( selected_branch_id != $new_branch_id && selected_branch_id !=0 ){
                                    $('.fb_close_modal').click();
                                    $("#datable-row-id-"+ $orderId).remove();
                                }else if(selected_branch_id ==0 || selected_branch_id == $new_branch_id){
                                    if($that.pendingRowActions.length==0)
                                        $that.pendingRowActions.push(function(){
                                            $that.updateOrderRowByid($orderId);
                                        })
                                }

                            } else {
                                var errMsg = adminFoodbookobj.get_text.Order_transfer_failed;
                                if (res && res.data && res.data.message) {
                                    errMsg = res.data.message;
                                }
                                $parent.append('<p class="assigned-alert" style="color:#ef4444;">'+ errMsg +'</p>');
                            }

                            setTimeout(function() { $('.assigned-alert').remove(); }, 3000);

                        },
                        error: function(xhr, status, error) {
                            $('.assigned-alert').remove();
                            try {
                                console.error('[FoodBook][OrderBranchTransfer] ajax error', {
                                    status: status,
                                    error: error,
                                    httpStatus: xhr.status,
                                    responseText: xhr.responseText,
                                    responseJSON: xhr.responseJSON
                                });
                            } catch(ex) {}

                            var msg = 'Error de conexión';
                            if (xhr && xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
                                msg = xhr.responseJSON.data.message;
                            }
                            $parent.append('<p class="assigned-alert" style="color:#ef4444;">'+ msg +'</p>');
                            setTimeout(function() { $('.assigned-alert').remove(); }, 3000);
                        },
                        complete: function() {
                            try {
                                $this.prop('disabled', false);
                                $branchSelect.prop('disabled', false);
                                $this.html(originalBtnHtml);
                            } catch(ex) {}
                        }
                    })
                })

            },

            orderStatistic: function (optionalToday = null, optionalParameter = null) {

                var $that = this,
                    $date =  optionalToday || $('[data-getdate]').data('getdate'),
                    $branchId = $('#order-branch').val();

                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "order_statistic_action",
                        date: $date,
                        branchId: $branchId,
                        optionalParameter: JSON.stringify(optionalParameter),
                        security: adminFoodbookobj.ajaxSecurity
                    },
                    success: function (res) {

                        $.each(res.data, function ( index, item ) {

                            $('.' + index + '-total_count').text(item.total_count)
                            $('.' + index + '-total_value').html( item.total_value )

                        })

                    }
                })

            },

            invoicePrint: function() {

                // Print event             
                $( document ).on( 'click', '.fb-inv-print', function() {

                    var t = $(this).closest( '.fb_modal_content' ),
                        i = $(t).find(".content-inner-hide"),
                        e = $(t).find(".fb-invoice-template");

                    i.hide();
                    e.show();
                    $( '.fb-inv-back' ).show();
                    e.print({addGlobalStyles: true});


                } )

                // Print Preview
                $( document ).on( 'click', '.fb-inv-back', function() {

                    var t = $(this).closest( '.fb_modal_content' ),
                        i = $(t).find(".content-inner-hide"),
                        e = $(t).find(".fb-invoice-template");
                        
                        i.show('slow')
                        e.hide('slow')
                        $(this).hide('slow')

                } )

            },
            currency_symbol_position: function( price = '' ) {

                var currency_pos = adminFoodbookobj.currency_pos,
                    $currency = adminFoodbookobj.currency,
                    $price;


                switch( currency_pos ) {
                case 'right':
                    $price = price+$currency;
                    break;
                case 'left_space':
                    $price = $currency+' '+price;
                    break;
                case 'right_space':
                    $price = price+' '+$currency;
                    break;
                default:
                    $price = $currency+price;
                    break;
                    // code block
                }

                return $price;

            },
            newOrderNotification: function() {

                let time = adminFoodbookobj.order_notification_delay_time,
                    text = adminFoodbookobj.get_text.new_order_placed,
                    $this = this;                
                            
                    let  $audio = '<audio autoplay><source src="'+adminFoodbookobj.notification_audio+'" type="audio/mpeg"></audio>';

                let stopAudioLoop =  0;


                setInterval( function(){

                    setTimeout( function(){

                        $(document).find('.fb-admin-order-push-notification-inner').slideUp('slow', function() {
                            $(this).parent().remove()
                        });

                    }, 4000);
                    var today = new Date().toLocaleDateString('en-US', { month: 'numeric', day: 'numeric', year: 'numeric' });  
                    let current_orders_filter = $(document).find('.current-orders-filter');            
                
                    $.ajax({
                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "new_order_push_notification_action",
                            security: adminFoodbookobj.ajaxSecurity
                        },
                        success: function (res) {
                                                    
                            //
                            if( res != 0 ) {

                                let audioHtml = '';

                                if( stopAudioLoop < res || stopAudioLoop > res ) {
                                    //
                                    if( adminFoodbookobj.noti_audio_loop != 'yes' && stopAudioLoop < res ) {
                                        audioHtml = $audio;  
                                    }
                                    
                                
                                    //
                                    if(today == $('#admin-order-date-picker').data('getdate') && ($this.lastButtonClicked == "admin-order-date-filter" ||  $this.lastButtonClicked == "admin-current-orders" ||   $this.lastButtonClicked == "admin-delivery-date-filter" ) ){
                                        //
                                        if( stopAudioLoop > 0 || res == 1 ) {

                                            // update Branch Manager Data
                                            if ( !$('.fb_popup_modal').hasClass('open') ) 
                                                $this.adminDefaultOrderList(); 
                                            else if ( $('.fb_popup_modal').hasClass('open') ){  
                                                if($this.pendingListActions.length==0)       //only one call is enough= to update the list
                                                    $this.pendingListActions.push(function(){
                                                        $this.adminDefaultOrderList(); 
                                                    });
                                            }

                                        }
                                    }else if($this.lastButtonClicked=="admin-all-pre-order"  ){
                                    
                                        if ( !$('.fb_popup_modal').hasClass('open') ) 
                                            $(document).find('.preorder-date-filter').click();
                                        else if ( $('.fb_popup_modal').hasClass('open') ){  
                                            if($this.pendingListActions.length==0)       //only one call is enough= to update the list
                                                $this.pendingListActions.push(function(){
                                                    $(document).find('.preorder-date-filter').click();
                                                });
                                        }

                                    }
                                    stopAudioLoop = res;
                                }

                                // Audio loop active
                                if( adminFoodbookobj.noti_audio_loop == 'yes' ) {
                                audioHtml = $audio;                            
                                
                                }

                                $('body').append('<div class="fb-admin-order-push-notification"><div class="fb-admin-order-push-notification-inner" >'+audioHtml+'<p>'+res+' '+text+'</p></div></div>');

                                $(document).find('.fb-admin-order-push-notification-inner').fadeIn('slow');                     
                            }
                            //
                            if( res == 0 ) {
                                stopAudioLoop = 0;
                            }
                            
                        }
                    })

                }, time+'000');
        
            },
            shortcodeGenerator: function() {

                /*********************************
                    Shortcode Generator Options
                **********************************/
                
                // Selectors 
                let $shortcodeType  = $('#shortcodeType'),
                    $column         = $('#column'),
                    $layout         = $('#layout'),
                    $shortcodeNote  = $('.shortcode-note'),
                    $limit          = $('#limit'),
                    $sidebar        = $('#sidebar'),
                    $search         = $('#search'),
                    $padding_top    = $("#padding_top"),
                    $padding_bottom = $("#padding_bottom"),
                    $categories     = $("#categories"),
                    $branch_list    = $("#branch_list"),
                    $search_text    = $("#search_text"),
                    $buttonArea     = $('.button-area'),
                    $scodeShow      = $('.scode-show'),
                    $scodeCopy      = $( '#scode-copy' ),
                    $selectAll      = $('.shortcode-attr-single-field'),
                    $selectProdutAttr      = $('.produt-attr-field'),
                    $selectAbilityChecker  = $('.ability-checker-attr-field');



                // Default events
                $buttonArea.hide();

                if( $shortcodeType.val() == '' ) {
                    $selectAll.hide()
                }

                $scodeCopy.hide();

                // Review Type on change events
                
                $shortcodeType.on( 'change', function() {

                    $buttonArea.show();

                    if( $(this).val() == 'foodbook_products' ) {
                        $selectProdutAttr.show();
                        $shortcodeNote.show();
                        $selectAbilityChecker.hide();
                        $limit.hide();
                    }else if( $(this).val() == 'foodbook_delivery_ability_checker' ) {
                        $selectAbilityChecker.show();
                        $shortcodeNote.hide();
                        $selectProdutAttr.hide();
                    } else if( $(this).val() == 'fb_only_product' ) {
                        $selectAbilityChecker.hide();
                        $selectProdutAttr.show();
                        $sidebar.hide();
                        $search.hide();
                        $search_text.hide();
                        $shortcodeNote.hide();
                        
                    }else {
                        $selectAll.hide();
                        $shortcodeNote.hide();
                    }
                    
                });  
                
                $( '#scodegenerate' ).on( 'click', function() {

                    let $attr ='';

                    let $getShortcode = $shortcodeType.val();

                    //
                    if( $column.is(":visible") ) {
                        $attr += ' col="'+$column.val()+'"';
                    }
                    //
                    if( $layout.is(":visible") && $layout ) {
                        $attr += ' layout="'+$layout.val()+'"';
                    }
                    //
                    if( $limit.is(":visible") && $limit ) {
                        $attr += ' limit="'+$limit.val()+'"';
                    }
                    //
                    if( $sidebar.is(":visible") ) {
                        $attr += ' sidebar="'+$sidebar.val()+'"';
                    }
                    //
                    if( $search.is(":visible") ) {
                        $attr += ' search="'+$search.val()+'"';
                    }
                    //
                    if( $padding_top.is(":visible") ) {
                        $attr += ' padding_top="'+$padding_top.val()+'"';
                    }
                    //
                    if( $padding_bottom.is(":visible") ) {
                        $attr += ' padding_bottom="'+$padding_bottom.val()+'"';
                    }
                    //
                    if( $categories.is(":visible") ) {
                        $attr += ' cat="'+$categories.val()+'"';
                    }
                    //
                    if( $search_text.is(":visible") ) {
                        $attr += ' button_text="'+$search_text.val()+'"';
                    }
                    //
                    if( $branch_list.is(":visible") ) {
                        $attr += ' branch_id="'+$branch_list.val()+'"';
                    }

                    $scodeShow.fadeIn('slow');
                    $scodeCopy.show();
                    $scodeShow.html( '<p class="shortcodearea"><code>['+$getShortcode+' '+$attr+']</code></p>' );

                });


                // Copy shortcode
                $scodeCopy.on( 'click', function() {

                    var $shortcode = $('.shortcodearea');

                    var $temp = $("<input>");
                    $("body").append($temp);
                    $temp.val($shortcode.text()).select();
                    document.execCommand("copy");
                    $temp.remove();

                    $scodeShow.fadeIn('slow').fadeOut('slow');
                    $(this).fadeOut('slow');


                } );


            },

            retriveOrderReport:function(){
                let $this = this;
                $(document).on('click', '#filter_foodbook_report', function (e) {
                    e.preventDefault();

                    const startDate = $('#foodbook-report-date-range').data('daterangepicker').startDate.format('MM/DD/YYYY');
                    const endDate = $('#foodbook-report-date-range').data('daterangepicker').endDate.format('MM/DD/YYYY');
                    const selectedBranch = $('#fb_pickup_branch').val();                
                    $this.retriveOrderReportByDateAndBranch(startDate,endDate,selectedBranch);
                });
            },
            retriveOrderReportByDateAndBranch:function(start_date,end_date,branch){
                let $this = this;
                const data = {
                    action: 'retrive_order_report',
                    start_date: start_date,
                    end_date: end_date,
                    selected_branch: branch,
                    security: adminFoodbookobj.ajaxSecurity
                    //pos_machine: pos_id
                };
            
                $.ajax({

                    type: "post",
                    url: adminFoodbookobj.ajaxurl,
                    data: data,
                    success: function ( res ) {
                
                        $('#tbl_foodbook_report tbody').empty();
                    
                        if ($.fn.dataTable.isDataTable('#tbl_foodbook_report')) {
                            $('#tbl_foodbook_report').DataTable().clear().destroy();
                        }
                        
                        const orders = res.data.orders;
                        orders.forEach(function (order) {
                            $this.createReportRow(order);
                        });
                        $('#tbl_foodbook_report').DataTable({
                            paging: false,   // Disable pagination
                            searching: false, // Disable searching
                            info: false, // Disable table info (e.g., "Showing 1 to 10 of 50 entries")
                            order: [] // Disable default sorting
                        });
                        
                    }

                })

            },
            createReportRow : (order) =>{
                const row = $('<tr>');
                row.append(`<td>${order.order_id}</td>`);
                row.append(`<td>${order.order_status}</td>`);
                row.append(`<td>${order.order_total}</td>`);
                row.append(`<td>${order.order_date}</td>`);
                row.append(`<td>${order.order_time}</td>`);
                row.append(`<td>${order.utm_source}</td>`);			
                $('#tbl_foodbook_report tbody').append(row);
            },
            handleReportDonwloadClick:function (){
                let $this = this;
            $('.foodbook-report-filter-button-container .fa-download').parent().on('click', function (e) {
                e.preventDefault();
            
                // Function to convert table data to CSV format
                

                // Get the selected POS machine
                let branchName = $('#fb_pickup_branch').val();                
                
                // Get the selected date range from the date range picker
                let dateRange = $('#foodbook-report-date-range span').text().trim();
                
                // Format the filename as 'pos_machine-startdate-enddate.csv'
                let startDate = dateRange.split(' - ')[0];  // Extract start date
                let endDate = dateRange.split(' - ')[1];    // Extract end date

                let formattedFilename = `report-${branchName}-${startDate}-${endDate}.csv`;

                // Generate CSV and create a download link
                let csvData = $this.downloadCSV();
                let blob = new Blob([csvData], { type: 'text/csv;charset=utf-8;' });
                let link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = formattedFilename; // Set the dynamic filename

                // Append link, trigger download, then remove link
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
            },
            downloadCSV:function (){
            
                let csv = [];
                let rows = $('#tbl_foodbook_report tr');

                // Loop through each row and construct CSV content
                rows.each(function () {
                    let row = [];
                    $(this).find('th, td').each(function () {
                        let cellText = $(this).text().trim().replace(/"/g, '""'); // Escape double quotes
                        row.push(`"${cellText}"`); // Wrap each cell in quotes
                    });
                    csv.push(row.join(','));
                });

                // Join all rows with newlines
                return csv.join('\n');
            },
        }

        // Init object
        foodbookAdmin.init();

        // Fallback: Ensure OrderBranchTransfer handler is always registered
        $(document).ready(function() {
            setTimeout(function() {
                var docEvents = $._data(document, 'events');
                var hasTransferHandler = false;

                if (docEvents && docEvents.click) {
                    hasTransferHandler = docEvents.click.some(function(h) {
                        return h.selector === '#order_transfer';
                    });
                }

                if (!hasTransferHandler) {
                    console.log('[FoodBook] Fallback: Registering OrderBranchTransfer handler');
                    foodbookAdmin.OrderBranchTransfer();
                }
            }, 500);
        });

    })(jQuery);