/**
 * FoodBook Branch Manager - Enhanced Functions
 * Modern UI improvements for Branch Manager system
 */

/**
 * Copy to clipboard functionality
 */
function fbCopyToClipboard(text, element) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            fbShowCopyTooltip();
        }).catch(function() {
            fbFallbackCopy(text);
        });
    } else {
        fbFallbackCopy(text);
    }
}

function fbFallbackCopy(text) {
    var textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-9999px';
    document.body.appendChild(textArea);
    textArea.select();
    try {
        document.execCommand('copy');
        fbShowCopyTooltip();
    } catch (err) {
        console.error('Copy failed:', err);
    }
    document.body.removeChild(textArea);
}

function fbShowCopyTooltip() {
    var tooltip = document.createElement('div');
    tooltip.className = 'fb-copied-tooltip';
    tooltip.textContent = '¡Copiado!';
    document.body.appendChild(tooltip);
    setTimeout(function() {
        if (tooltip.parentNode) {
            tooltip.parentNode.removeChild(tooltip);
        }
    }, 2000);
}

/**
 * Enhanced persistent search functionality
 */
function fbInitPersistentSearch() {
    var $ = jQuery;
    
    // Wait for DataTable to be initialized
    $(document).ready(function() {
        setTimeout(function() {
            var $notifiCount = $('.notifi-number-count');
            var $existingSearch = $('.fb-persistent-search');
            
            if ($notifiCount.length && !$existingSearch.length) {
                // Create enhanced search container
                var searchHtml = '<div class="fb-persistent-search">' +
                    '<div class="search-input-wrapper">' +
                    '<svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' +
                    '<circle cx="11" cy="11" r="8"/>' +
                    '<path d="m21 21-4.35-4.35"/>' +
                    '</svg>' +
                    '<input type="search" id="fb-global-search" placeholder="Buscar por pedido, teléfono, cliente..." autocomplete="off" />' +
                    '</div>' +
                    '</div>';
                
                $notifiCount.before(searchHtml);
                
                // Add "All Orders" button if it doesn't exist
                if (!$('.fb-all-orders').length) {
                    var allOrdersBtn = '<span class="fb-noti-inner fb-all-orders active" data-filter="">' +
                        'Todos los pedidos<span class="n-all">0</span></span>';
                    $notifiCount.prepend(allOrdersBtn);
                }
            }
            
            // Enhanced search functionality
            $(document).off('input.fbsearch').on('input.fbsearch', '#fb-global-search', function() {
                var searchValue = $(this).val();
                var $table = $('.foodbook-order-list');
                
                if ($.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
                    // Clear any column-specific filters when doing global search
                    if (searchValue) {
                        $('.fb-noti-inner').removeClass('active');
                        $table.DataTable().columns().search('');
                        $table.DataTable().search(searchValue).draw();
                    } else {
                        // If search is cleared, restore "All Orders" active state
                        $('.fb-noti-inner').removeClass('active');
                        $('.fb-all-orders').addClass('active');
                        $table.DataTable().search('').columns().search('').draw();
                    }
                }
            });
            
            // Always hide default DataTables search
            $('.dataTables_filter').hide();
            
        }, 300);
    });
}

/**
 * Enhanced notification filter with proper status matching
 */
function fbInitNotificationFilter() {
    var $ = jQuery;
    
    // The data-filter attribute contains the status text from PHP
    // We search for this text directly in the table's status column

    function getTrackingStatusColumnIndex(table) {
        try {
            var idx = -1;
            table.columns().every(function(i) {
                var headerText = $(this.header()).text().trim().toLowerCase();
                if (headerText === 'tracking status' || headerText === 'estado' || headerText.indexOf('tracking') !== -1) {
                    idx = i;
                }
            });
            return idx;
        } catch (e) {
            return -1;
        }
    }

    // Handle click on notification filter buttons
    $(document).off('click.fbfilter').on('click.fbfilter', '.fb-noti-inner', function(e) {
        e.preventDefault();
        var $this = $(this);
        var filterText = $this.data('filter') || '';
        
        // Clear any global search when filtering by status
        $('#fb-global-search').val('');
        
        // Update active state
        $('.fb-noti-inner').removeClass('active');
        $this.addClass('active');

        // Filter the DataTable
        var $table = $('.foodbook-order-list');
        if ($.fn.DataTable && $.fn.DataTable.isDataTable($table)) {
            var table = $table.DataTable();
            var trackingCol = getTrackingStatusColumnIndex(table);
            
            if (filterText === '' || $this.hasClass('fb-all-orders')) {
                // Show all orders
                table.search('').columns().search('').draw();
            } else {
                // Filter by status text in the Tracking Status column
                table.search('').columns().search('');
                if (trackingCol >= 0) {
                    table.column(trackingCol).search(filterText, false, false).draw();
                } else {
                    // Fallback: global search if we can't find the column
                    table.search(filterText).draw();
                }
            }
        }
    });

    // Update counters and total count
    function updateOrderCounts() {
        setTimeout(function() {
            var totalOrders = 0;
            $('.fb-noti-inner:not(.fb-all-orders) span').each(function() {
                var count = parseInt($(this).text()) || 0;
                totalOrders += count;
            });
            $('.n-all').text(totalOrders);
            
            // Add pulse animation to non-zero counters
            $('.fb-noti-inner span').each(function() {
                var $span = $(this);
                var count = parseInt($span.text()) || 0;
                if (count > 0) {
                    $span.addClass('has-orders');
                } else {
                    $span.removeClass('has-orders');
                }
            });
        }, 200);
    }
    
    // Update counts on AJAX completion
    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.data && (
            settings.data.indexOf('notification_number_action') !== -1 ||
            settings.data.indexOf('order_filter_by_date_action') !== -1
        )) {
            updateOrderCounts();
        }
    });
    
    // Initial count update
    updateOrderCounts();
}

/**
 * Format timestamps to compact format
 */
function fbFormatTimestamps() {
    var $ = jQuery;

    function formatTime(text) {
        if (!text) return text;

        // Parse "X hours, Y minutes, Z seconds ago" format
        var hours = 0, minutes = 0, seconds = 0, days = 0;

        var hoursMatch = text.match(/(\d+)\s*(hour|hora)/i);
        var minutesMatch = text.match(/(\d+)\s*(minute|minuto)/i);
        var secondsMatch = text.match(/(\d+)\s*(second|segundo)/i);
        var daysMatch = text.match(/(\d+)\s*(day|día)/i);

        if (daysMatch) days = parseInt(daysMatch[1]);
        if (hoursMatch) hours = parseInt(hoursMatch[1]);
        if (minutesMatch) minutes = parseInt(minutesMatch[1]);
        if (secondsMatch) seconds = parseInt(secondsMatch[1]);

        if (days > 0) {
            return days + 'd ' + (hours > 0 ? hours + 'h' : '');
        } else if (hours > 0) {
            return String(hours).padStart(2, '0') + 'h:' +
                   String(minutes).padStart(2, '0') + 'm';
        } else if (minutes > 0) {
            return String(minutes).padStart(2, '0') + 'm:' +
                   String(seconds).padStart(2, '0') + 's';
        } else {
            return String(seconds).padStart(2, '0') + 's';
        }
    }

    // Format existing timestamps
    $('.time-status').each(function() {
        var $this = $(this);
        var originalText = $this.text();
        var formattedText = formatTime(originalText);
        if (formattedText !== originalText) {
            $this.text(formattedText);
            $this.attr('title', originalText);
        }
    });
}

/**
 * Initialize copy functionality for modal elements
 */
function fbInitCopyFunctionality() {
    var $ = jQuery;
    
    // Add copy functionality to order numbers and customer names in modal
    $(document).on('click', '.fb-copyable', function() {
        var textToCopy = $(this).data('copy') || $(this).text().trim();
        fbCopyToClipboard(textToCopy, this);
    });
    
    // Add copy functionality for new modal copy buttons
    $(document).on('click', '.fbm-copy-btn', function(e) {
        e.preventDefault();
        var textToCopy = $(this).data('copy') || $(this).prev().text().trim();
        fbCopyToClipboard(textToCopy, this);
    });
    
    // Show copy icon on hover
    $(document).on('mouseenter', '.fb-copyable', function() {
        $(this).find('.copy-icon').css('opacity', '1');
    }).on('mouseleave', '.fb-copyable', function() {
        $(this).find('.copy-icon').css('opacity', '0.5');
    });
}

/**
 * Initialize all enhanced functions
 */
jQuery(document).ready(function($) {
    // Initialize all functions with delay to ensure DOM is ready
    setTimeout(function() {
        fbInitPersistentSearch();
        fbInitNotificationFilter();
        fbFormatTimestamps();
        fbInitCopyFunctionality();
    }, 500);
    
    // Re-run timestamp formatting after AJAX updates
    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.data && (
            settings.data.indexOf('order_filter_by_date_action') !== -1 ||
            settings.data.indexOf('get_order_row_content_by_id') !== -1
        )) {
            setTimeout(fbFormatTimestamps, 100);
        }
    });
});
