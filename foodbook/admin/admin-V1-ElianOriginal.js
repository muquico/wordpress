(function ($) {
    "use strict";
    
    var foodbookAdmin = {
        lastButtonClicked: 'admin-order-date-filter',
        pendingRowActions:[],
        pendingListActions:[],

        init: function () {


            var $this = this;

            /**
             * datepicker init for Date filter x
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

            // pre order data filter
            $this.preOrderDataFilter();

            // pre order data filter
            $this.deliveryDateFilter();


            // pre order data filter
            $this.currentOrdersFilter();

            // admin Default order list
            $this.adminDefaultOrderList();

            // admin order list by filter
            $this.adminFilterOrderList();

            // Order Tracking status chnage 
            $this.orderTrackingStatusChange();

            // Delivery boy assign ajax handler
            $this.deliveryAssign();

            // Order branch transfer ajax handler
            $this.OrderBranchTransfer();

            // invoice print
            $this.invoicePrint();

            // Shortcode Generator
            $this.shortcodeGenerator();

            $this.notificationClickedHandler();

            // Admin new order notification 
            if( adminFoodbookobj.is_branch_order ) {
                $this.newOrderNotification();
            } 
            $(document).on('click','.fb-admin-btn, .delivery-date-filter, .preorder-date-filter, .current-orders-filter', function () {
                $this.recordButtonClick(this.id);
                
            });
        
            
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
            $('.fb-color-field').wpColorPicker();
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
        OrderViewModal: function () {
            let $this = this;
            // Modal Open Event
            $(document).on('click', '.fb-view-order', function () {

                $(this).parent().find('.fb_popup_modal').addClass('open').fadeIn('300');
                $("body").addClass('fbPopupModal-opened');

                $this.pendingRowActions= [];
                $this.pendingListActions= [];

            });

            function removeModal() {
                $('.fb_popup_modal').removeClass('open').fadeOut('300')
                $("body").removeClass('fbPopupModal-opened');

                if($this.pendingListActions.length > 0) //    whole list will be updated, row updation is not needed
                    $this.pendingListActions[0]();
                else if($this.pendingRowActions.length > 0 && $this.pendingListActions.length == 0 )//update    
                    $this.pendingRowActions[0]();
                $this.pendingRowActions= [];
                $this.pendingListActions= [];
            }

            // Modal Close event
            $(document).on('click', '.fb_close_modal', removeModal)

            $(document).on('click', '.fb_popup_modal', function (e) {
                let isShow = e.target === e.currentTarget;

                if (isShow) {
                    removeModal();
                }
            })

            $(document).on('keydown', function (e) {
                if (e.key === 'Escape') {
                    removeModal();
                }
            })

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
                    },
                    beforeSend: function () {
                        if(!(wasPendingCall === true)){  
                            $('#admin-branch-order-list').html('<h3 class="order-loading">Loading.........</h3>')
                        }
                    },
                    success: function (res) {

                        $('#dtable').html(res)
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
                        optionalParameter:  JSON.stringify(optionalParameter) 
                    },
                    beforeSend: function () {
                        $('#admin-branch-order-list').html('<h3 class="order-loading">Loading.........</h3>')
                    },
                    success: function (res) {
                        
                        $('.branch-order').show();
                        $('.statistics-area').show();

                        $('.branch-name').text( $branchName );
                        $('#dtable').html(res)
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

                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "order_tracking_status_action",
                        orderId: $orderID,
                        status: $status
                    },
                    success: function (res) {
                        $('.status-active').removeClass('status-active')
                        $this.addClass('status-active')
                        $this.prevAll().addClass("fb-d-none")
                        //$that.notificationCount();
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
                            optionalParameter:  JSON.stringify(optionalParameter)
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
                    action: "get_order_row_content_by_id",
                    orderId: $order_id,
                  
                },
                success: function (res) {                                    
                    $('#datable-row-id-'+ $order_id).html($(res).html());
                 
                }
            });  

        },
        updateOrderColumnByid:function( $order_id){
            $.ajax({
                type: "POST",
                url: adminFoodbookobj.ajaxurl,
                data: {
                    action: "get_order_row_content_by_id",
                    orderId: $order_id,
                  
                },
                success: function (res) { 
                    var $responseHtml = $(res);                    
                    var $orderRow = $('#datable-row-id-' + $order_id);                                  
                    $orderRow.find('td:eq(5)').html($responseHtml.find('td:eq(5)').html());         
                    $orderRow.find('td:eq(6)').html($responseHtml.find('td:eq(6)').html());             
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
                        queryType: 'preorder'
                    },
                    success: function ( res ) {
                        $('.branch-order').hide();
                        $('.statistics-area').hide();
                        $('#dtable').html(res);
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
                        queryType: 'preorder'
                    },
                    success: function ( res ) {
                        $('.branch-order').hide();
                        $('.statistics-area').hide();
                        
                        $('#dtable').html(res);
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
                    date: today
                  
                    },
                    success: function ( res ) {
        
                        $('.branch-order').show();
                        $('.statistics-area').show();
                        $('#dtable').html(res);                  
            
                        $this.orderStatistic(today);
                        // update order status notification number
                        $this.notificationCount(today);
                        // update Data table
                       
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
                    optionalParameter:JSON.stringify(optionalParameter)
                },
                success: function (res) {
                    $('.fb-order-notification').html(res)
                    
                }
            })

        },
        deliveryAssign: function () {

            $(document).on('click', '#delivery_assign', function () {

                var $this = $(this),
                    $parent = $this.parent(),
                    $boy_id = $this.parent().find('#delivery_boy').val(),
                    $orderId = $this.data('orderid');


                $.ajax({
                    type: "POST",
                    url: adminFoodbookobj.ajaxurl,
                    data: {
                        action: "order_delivery_boy_assign_action",
                        boy_id: $boy_id,
                        orderId: $orderId
                    },
                    success: function (res) {

                        $('.assigned-alert').remove();

                        if (res.success == true) {

                            $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.boy_assigned_success+'</p>');

                        } else {
                            $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.boy_assigned_failed+'</p>');
                        }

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
                    // Create a new option element
                    var option = $('<option></option>')
                        .attr('value', userId)
                        .text(userName);
        
                   
                    $deliveryBoySelect.append(option);
                });
        
               
            } 
        },
        OrderBranchTransfer: function () {
            var $that = this;
            $(document).on('click', '#order_transfer', function () {

                var $this = $(this),
                    $parent = $this.parent(),
                    $new_branch_id = parseInt( $this.parent().find('#branch_list').val()),
                    $orderId = $this.data('orderid');
                var $assigned_branch_id = parseInt( $('#assigned-branch-id-'+$orderId).val());
                
                if($new_branch_id != $assigned_branch_id)
                    $.ajax({
                        type: "POST",
                        url: adminFoodbookobj.ajaxurl,
                        data: {
                            action: "order_branch_transfer_action",
                            branch_id: $new_branch_id,
                            orderId: $orderId
                        },
                        success: function (res) {

                            $('.assigned-alert').remove();

                            if (res.success == true) {

                                $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.Order_transfer_success+'</p>');
                                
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

                                //Should remove the branch??
                                //assume selected_branch is assigned branch

                                var selected_branch_id = $assigned_branch_id ;
                                var $parent_element = null
                                
                                //decide which branch is selected from the top row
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
                                    selected_branch_id = parseInt($select.val()); // get the branch that is used to filter the main list
                                }                              
                                
                                if( selected_branch_id != $new_branch_id && selected_branch_id !=0 ){   //  The order needs to be removed
                                    $('.fb_close_modal').click()                                        //  Close the modal
                                    $("#datable-row-id-"+ $orderId).remove();                           //  Remove the row  
                                    
                                }else if(selected_branch_id ==0 || selected_branch_id == $new_branch_id){
                                    if($that.pendingRowActions.length==0)       //only one order will be updated, need to avoid multiple call in modal close event
                                        $that.pendingRowActions.push(function(){
                                            $that.updateOrderRowByid($orderId);
                                        })
                                }
                                

                            } else {
                                $parent.append('<p class="assigned-alert">'+adminFoodbookobj.get_text.Order_transfer_failed+'</p>');
                            }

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
                    optionalParameter:JSON.stringify(optionalParameter)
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
                        action: "new_order_push_notification_action"
                    },
                    success: function ( res ) {
                        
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


        }


    }

//*[Notificaciones]
//*@Elian
(function($) {
    "use strict";
    
    // Configuración de notificaciones
    const CHECK_INTERVAL = 10000; // 10 segundos
    const SOUND_URL = foodbookobj.notification_audio || 'https://muqui.co/wp-content/uploads/2025/03/Wonderful-Sms-Alert-MobCup.vip_.mp3';
    const orderSound = new Audio(SOUND_URL);
    let notifiedOrders = [];

    // Función para mostrar notificación
    function showNewOrderNotification(orderId) {
        if (Notification.permission === "granted" && !notifiedOrders.includes(orderId)) {
            new Notification("📦 Nuevo Pedido", {
                body: `Pedido #${orderId} recibido`,
                icon: "https://cdn-icons-png.flaticon.com/512/992/992700.png"
            });
            
            orderSound.play().catch(e => console.warn("Error en sonido:", e));
            notifiedOrders.push(orderId);
            
            // Limitar array a 30 elementos
            if (notifiedOrders.length > 30) {
                notifiedOrders.shift();
            }
        }
    }

    // Función para verificar nuevos pedidos
    function checkNewOrders() {
        $.ajax({
            url: foodbookobj.ajaxurl,
            method: 'POST',
            data: {
                action: 'foodbook_check_new_orders',
                nonce: foodbookobj.nonce,
                last_check: localStorage.getItem('lastCheck') || 0
            },
            success: function(response) {
                if (response.success && response.data.new_orders.length > 0) {
                    response.data.new_orders.forEach(order => {
                        showNewOrderNotification(order.id);
                    });
                    localStorage.setItem('lastCheck', response.data.timestamp);
                }
            },
            error: function(xhr) {
                console.error("Error en AJAX:", xhr.responseText);
            }
        });
    }

    // Iniciar el sistema de notificaciones
    function initNotifications() {
        // Solicitar permisos al primer clic
        if (Notification.permission === "default") {
            $(document).one("click", function() {
                Notification.requestPermission().then(permission => {
                    console.log("Permiso de notificaciones:", permission);
                });
            });
        }

        // Iniciar intervalo
        setInterval(checkNewOrders, CHECK_INTERVAL);
        checkNewOrders(); // Primera verificación inmediata
    }

    // Inicializar cuando el DOM esté listo
    $(document).ready(function() {
        if (foodbookobj.is_manager_page || foodbookobj.is_delivery_boy) {
            initNotifications();
        }
    });

})(jQuery);

//*@Elian

    // Init object

    foodbookAdmin.init();

})(jQuery)