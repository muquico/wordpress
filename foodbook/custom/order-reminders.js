/**
 * Order Reminders System for Foodbook
 * Manages order reminders with smart polling (only when active reminders exist)
 * @version 2.0.0
 */

(function(window, document) {
    'use strict';

    if (window.FoodbookOrderRemindersInitialized) {
        return;
    }

    var $ = window.jQuery;

    window.FoodbookOrderReminders = {

        version: '2.0.0',

        config: {
            checkInterval: 30000,
            badgeUpdateInterval: 1000,
            ajaxUrl: '',
            ajaxSecurity: ''
        },

        state: {
            initialized: false,
            checkIntervalId: null,
            badgeIntervalId: null,
            activeReminders: {},
            triggeredReminders: {},
            audioElement: null,
            audioUnlocked: false,
            isPlayingAlert: false,
            currentAlertOrderId: null,
            hasActiveReminders: false
        },

        init: function(options) {
            if (this.state.initialized) {
                this.bindUIEvents();
                return;
            }

            if (options) {
                $.extend(this.config, options);
            }

            this.setupAudioSystem();
            this.bindUIEvents();

            this.state.initialized = true;
        },

        setupAudioSystem: function() {
            if (window.FoodbookSmartNotifications && window.FoodbookSmartNotifications.state.audioElement) {
                this.state.audioElement = window.FoodbookSmartNotifications.state.audioElement;
                this.state.audioUnlocked = window.FoodbookSmartNotifications.state.audioUnlocked;
            } else {
                var audioUrl = this.getAudioUrl();
                if (audioUrl) {
                    this.state.audioElement = new Audio(audioUrl);
                    this.state.audioElement.preload = 'auto';
                    this.state.audioElement.volume = 1.0;
                    var self = this;
                    this.state.audioElement.addEventListener('ended', function() {
                        if (self.state.isPlayingAlert) {
                            self.state.audioElement.currentTime = 0;
                            self.state.audioElement.play().catch(function() {});
                        }
                    });
                }
            }
        },

        bindUIEvents: function() {
            var self = this;

            $(document).off('click.reminderSystem');

            $(document).on('click.reminderSystem', '.fbm-reminder-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                var $btn = $(this);
                var $container = $btn.closest('.fbm-reminder-container');
                var orderId = $container.data('order-id');

                if (!orderId) return;

                var $dropdown = $container.find('.fbm-reminder-dropdown');
                if (!$dropdown.length) return;

                $('.fbm-reminder-dropdown').not($dropdown).hide();

                var isVisible = $dropdown.is(':visible');
                if (isVisible) {
                    $dropdown.hide();
                } else {
                    $dropdown.show().css({
                        'display': 'block',
                        'visibility': 'visible',
                        'opacity': '1'
                    });
                    self.loadReminderStatus(orderId);
                }

                return false;
            });

            $(document).on('click.reminderSystem', '.fbm-reminder-close', function(e) {
                e.preventDefault();
                e.stopPropagation();
                $(this).closest('.fbm-reminder-dropdown').hide();
            });

            $(document).on('click.reminderSystem', '.fbm-reminder-option', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var $btn = $(this);
                var minutes = parseInt($btn.data('minutes'));
                var orderId = $btn.closest('.fbm-reminder-container').data('order-id');

                if (!orderId || !minutes) return;

                self.setReminder(orderId, minutes);
            });

            $(document).on('click.reminderSystem', '.fbm-reminder-custom-set', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var $btn = $(this);
                var $container = $btn.closest('.fbm-reminder-container');
                var orderId = $container.data('order-id');
                var $dropdown = $container.find('.fbm-reminder-dropdown');

                var timeValue = parseInt($dropdown.find('.fbm-custom-time-value').val());
                var timeUnit = $dropdown.find('.fbm-custom-time-unit').val();

                if (!timeValue || timeValue < 1) {
                    alert('Por favor ingresa un valor válido (mínimo 1)');
                    return;
                }

                if (!orderId) return;

                var minutes = timeUnit === 'hours' ? timeValue * 60 : timeValue;
                self.setReminder(orderId, minutes);

                $dropdown.find('.fbm-custom-time-value').val('');
            });

            $(document).on('click.reminderSystem', '.fbm-reminder-cancel', function(e) {
                e.preventDefault();
                e.stopPropagation();

                var orderId = $(this).closest('.fbm-reminder-container').data('order-id');
                if (!orderId) return;

                self.cancelReminder(orderId);
            });

            $(document).on('click.reminderSystem', function(e) {
                if (!$(e.target).closest('.fbm-reminder-container').length) {
                    $('.fbm-reminder-dropdown').hide();
                }
            });
        },

        setReminder: function(orderId, minutes) {
            var self = this;

            $.ajax({
                type: 'POST',
                url: this.config.ajaxUrl,
                data: {
                    action: 'set_order_reminder',
                    order_id: orderId,
                    minutes: minutes,
                    security: this.config.ajaxSecurity
                },
                success: function(response) {
                    if (response.success) {
                        self.showReminderActive(orderId, minutes);
                        self.showNotification('Recordatorio configurado para ' + minutes + ' minutos', 'success');
                        self.ensurePollingActive();
                    } else {
                        self.showNotification('Error al configurar recordatorio', 'error');
                    }
                },
                error: function() {
                    self.showNotification('Error de conexión', 'error');
                }
            });
        },

        cancelReminder: function(orderId) {
            var self = this;

            $.ajax({
                type: 'POST',
                url: this.config.ajaxUrl,
                data: {
                    action: 'cancel_order_reminder',
                    order_id: orderId,
                    security: this.config.ajaxSecurity
                },
                success: function(response) {
                    if (response.success) {
                        self.hideReminderActive(orderId);
                        self.showNotification('Recordatorio cancelado', 'success');
                        self.checkIfShouldStopPolling();
                    }
                },
                error: function() {}
            });
        },

        loadReminderStatus: function(orderId) {
            var self = this;

            $.ajax({
                type: 'POST',
                url: this.config.ajaxUrl,
                data: {
                    action: 'get_order_reminder_status',
                    order_id: orderId,
                    security: this.config.ajaxSecurity
                },
                success: function(response) {
                    if (response.success && response.data.has_reminder) {
                        var timeRemaining = response.data.time_remaining_seconds;
                        var minutes = Math.ceil(timeRemaining / 60);
                        self.showReminderActive(orderId, minutes);
                    } else {
                        self.hideReminderActive(orderId);
                    }
                },
                error: function() {}
            });
        },

        showReminderActive: function(orderId, minutes) {
            var $container = $('.fbm-reminder-container[data-order-id="' + orderId + '"]');
            var $dropdown = $('#fbm-reminder-dropdown-' + orderId);
            var $options = $dropdown.find('.fbm-reminder-options');
            var $status = $dropdown.find('.fbm-reminder-status');
            var $btn = $container.find('.fbm-reminder-btn');

            $options.hide();
            $status.html('<p class="fbm-reminder-time">Recordatorio en ' + minutes + ' min</p><button type="button" class="fbm-reminder-cancel">Cancelar</button>').show();

            $btn.addClass('fbm-reminder-active');

            this.updateBadge($btn, minutes);

            this.state.activeReminders[orderId] = {
                minutes: minutes,
                setAt: Date.now()
            };

            this.ensurePollingActive();
        },

        hideReminderActive: function(orderId) {
            var $container = $('.fbm-reminder-container[data-order-id="' + orderId + '"]');
            var $dropdown = $('#fbm-reminder-dropdown-' + orderId);
            var $options = $dropdown.find('.fbm-reminder-options');
            var $status = $dropdown.find('.fbm-reminder-status');
            var $btn = $container.find('.fbm-reminder-btn');

            $options.show();
            $status.hide();

            $btn.removeClass('fbm-reminder-active');
            $btn.find('.fbm-reminder-badge').remove();

            delete this.state.activeReminders[orderId];

            this.checkIfShouldStopPolling();
        },

        updateBadge: function($btn, minutes) {
            var $badge = $btn.find('.fbm-reminder-badge');
            if (!$badge.length) {
                $badge = $('<span class="fbm-reminder-badge"></span>');
                $btn.append($badge);
            }
            $badge.text(minutes + 'm');
        },

        ensurePollingActive: function() {
            if (!this.state.hasActiveReminders) {
                this.state.hasActiveReminders = true;
                this.startReminderCheck();
                this.startBadgeUpdate();
            }
        },

        checkIfShouldStopPolling: function() {
            if (Object.keys(this.state.activeReminders).length === 0) {
                this.state.hasActiveReminders = false;
                this.stopReminderCheck();
                this.stopBadgeUpdate();
            }
        },

        startReminderCheck: function() {
            if (this.state.checkIntervalId) return;

            var self = this;
            this.checkDueReminders();
            this.state.checkIntervalId = setInterval(function() {
                self.checkDueReminders();
            }, this.config.checkInterval);
        },

        stopReminderCheck: function() {
            if (this.state.checkIntervalId) {
                clearInterval(this.state.checkIntervalId);
                this.state.checkIntervalId = null;
            }
        },

        startBadgeUpdate: function() {
            if (this.state.badgeIntervalId) return;

            var self = this;
            this.state.badgeIntervalId = setInterval(function() {
                self.updateAllBadges();
            }, this.config.badgeUpdateInterval);
        },

        stopBadgeUpdate: function() {
            if (this.state.badgeIntervalId) {
                clearInterval(this.state.badgeIntervalId);
                this.state.badgeIntervalId = null;
            }
        },

        updateAllBadges: function() {
            var self = this;
            $.each(this.state.activeReminders, function(orderId, reminder) {
                var elapsed = Date.now() - reminder.setAt;
                var remaining = (reminder.minutes * 60000) - elapsed;
                var minutesLeft = Math.ceil(remaining / 60000);

                if (minutesLeft < 0) minutesLeft = 0;

                var $btn = $('.fbm-reminder-container[data-order-id="' + orderId + '"] .fbm-reminder-btn');
                self.updateBadge($btn, minutesLeft);
            });
        },

        checkDueReminders: function() {
            var self = this;

            $.ajax({
                type: 'POST',
                url: this.config.ajaxUrl,
                data: {
                    action: 'check_due_reminders',
                    security: this.config.ajaxSecurity
                },
                success: function(response) {
                    if (response.success && response.data.reminders && response.data.reminders.length > 0) {
                        response.data.reminders.forEach(function(reminder) {
                            if (!self.state.triggeredReminders[reminder.order_id]) {
                                self.triggerReminderAlert(reminder);
                            }
                        });
                    }
                },
                error: function() {}
            });
        },

        triggerReminderAlert: function(reminder) {
            this.state.triggeredReminders[reminder.order_id] = reminder;
            this.showReminderAlertModal(reminder);
            this.playReminderAudio(reminder.order_id);
        },

        showReminderAlertModal: function(reminder) {
            var self = this;

            $('#fbm-reminder-alert-modal').remove();

            var $modal = $('<div id="fbm-reminder-alert-modal" class="fbm-reminder-alert-overlay">' +
                '<div class="fbm-reminder-alert-modal">' +
                    '<div class="fbm-reminder-alert-header">' +
                        '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>' +
                        '<h3>⏰ Recordatorio de Pedido</h3>' +
                    '</div>' +
                    '<div class="fbm-reminder-alert-body">' +
                        '<p class="fbm-reminder-alert-order">Pedido #' + reminder.order_number + '</p>' +
                        '<p class="fbm-reminder-alert-customer">' + reminder.customer_name + '</p>' +
                        '<p class="fbm-reminder-alert-total">' + reminder.order_total + '</p>' +
                        '<p class="fbm-reminder-alert-message">Este pedido requiere tu atención</p>' +
                    '</div>' +
                    '<div class="fbm-reminder-alert-actions">' +
                        '<button type="button" class="fbm-reminder-alert-btn fbm-reminder-alert-dismiss" data-order-id="' + reminder.order_id + '">Atendido</button>' +
                        '<button type="button" class="fbm-reminder-alert-btn fbm-reminder-alert-snooze" data-order-id="' + reminder.order_id + '">Posponer 5 min</button>' +
                    '</div>' +
                '</div>' +
            '</div>');

            $('body').append($modal);

            $modal.find('.fbm-reminder-alert-dismiss').on('click', function() {
                var orderId = $(this).data('order-id');
                self.dismissReminder(orderId);
            });

            $modal.find('.fbm-reminder-alert-snooze').on('click', function() {
                var orderId = $(this).data('order-id');
                self.snoozeReminder(orderId);
            });

            setTimeout(function() {
                $modal.addClass('fbm-reminder-alert-show');
            }, 10);
        },

        dismissReminder: function(orderId) {
            this.stopReminderAudio();

            $('#fbm-reminder-alert-modal').removeClass('fbm-reminder-alert-show');
            setTimeout(function() {
                $('#fbm-reminder-alert-modal').remove();
            }, 300);

            delete this.state.triggeredReminders[orderId];

            $.ajax({
                type: 'POST',
                url: this.config.ajaxUrl,
                data: {
                    action: 'dismiss_order_reminder',
                    order_id: orderId,
                    security: this.config.ajaxSecurity
                },
                success: function() {},
                error: function() {}
            });
        },

        snoozeReminder: function(orderId) {
            this.stopReminderAudio();

            $('#fbm-reminder-alert-modal').removeClass('fbm-reminder-alert-show');
            setTimeout(function() {
                $('#fbm-reminder-alert-modal').remove();
            }, 300);

            delete this.state.triggeredReminders[orderId];
            this.setReminder(orderId, 5);
        },

        playReminderAudio: function(orderId) {
            if (!this.state.audioElement) return;

            this.state.isPlayingAlert = true;
            this.state.currentAlertOrderId = orderId;

            try {
                this.state.audioElement.currentTime = 0;
                var playPromise = this.state.audioElement.play();
                if (playPromise !== undefined) {
                    playPromise.then(function() {}).catch(function() {});
                }
            } catch (error) {}
        },

        stopReminderAudio: function() {
            if (this.state.audioElement && this.state.isPlayingAlert) {
                try {
                    this.state.audioElement.pause();
                    this.state.audioElement.currentTime = 0;
                    this.state.isPlayingAlert = false;
                    this.state.currentAlertOrderId = null;
                } catch (error) {}
            }
        },

        showNotification: function(message, type) {
            var $toast = $('<div class="fbm-reminder-toast fbm-reminder-toast-' + type + '">' + message + '</div>');
            $('body').append($toast);

            setTimeout(function() {
                $toast.addClass('fbm-reminder-toast-show');
            }, 10);

            setTimeout(function() {
                $toast.removeClass('fbm-reminder-toast-show');
                setTimeout(function() {
                    $toast.remove();
                }, 300);
            }, 3000);
        },

        getAudioUrl: function() {
            if (typeof foodbookobj !== 'undefined' && foodbookobj.notification_audio) {
                return foodbookobj.notification_audio;
            }
            if (typeof adminFoodbookobj !== 'undefined' && adminFoodbookobj.notification_audio) {
                return adminFoodbookobj.notification_audio;
            }
            return '';
        }
    };

    window.FoodbookOrderRemindersInitialized = true;

})(window, document);
