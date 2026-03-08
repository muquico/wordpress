/**
 * Smart Notifications System for Foodbook v2.5
 *
 * SOLUCION ROBUSTA para el error HTTP 429 "Too Many Requests"
 *
 * v2.5 Changes:
 * - localStorage persistence for audio unlock (no re-prompt on reload)
 * - localStorage persistence for notification permission prompt
 * - Audio unlock state survives page reloads and navigation
 *
 * v2.4 Changes:
 * - FIX: Title blink ahora funciona (usa originalSetInterval)
 * - Color gradiente actualizado a #004AFF / #CCECFC
 * - Audio loop mejorado con evento 'ended'
 * - Audio intenta reproducirse también en background
 * - Método stopAudio() para detener cuando no hay pedidos
 */

(function($) {
    'use strict';

    if (window.FoodbookSmartNotificationsInitialized) {
        console.log('Smart Notifications: Already initialized, skipping...');
        return;
    }

    window.FoodbookSmartNotifications = {

        version: '2.5.0',

        config: {
            pollIntervalActive: 60000,
            pollIntervalBackground: 120000,
            minPollInterval: 30000,
            maxRetries: 3,
            notificationIcon: '',
            ajaxUrl: '',
            ajaxSecurity: '',
            siteName: 'Foodbook'
        },

        state: {
            initialized: false,
            isPageVisible: true,
            lastOrderCount: 0,
            stopAudioLoop: 0,
            pollInterval: null,
            notificationPermission: 'default',
            isRequestPending: false,
            consecutiveErrors: 0,
            isOnline: navigator.onLine,
            originalSetInterval: null,
            clearedOriginalIntervals: false,
            audioUnlocked: false,
            audioElement: null,
            originalTitle: document.title,
            originalFavicon: null,
            titleBlinkInterval: null,
            pendingOrdersWhileBackground: 0,
            processedOrders: {},
            currentOrderCount: 0
        },

        init: function(options) {
            var self = this;

            if (this.state.initialized) {
                console.log('Smart Notifications: Already initialized');
                return;
            }

            if (options) {
                if (options.pollIntervalActive) {
                    options.pollIntervalActive = Math.max(options.pollIntervalActive, this.config.minPollInterval);
                }
                if (options.pollIntervalBackground) {
                    options.pollIntervalBackground = Math.max(options.pollIntervalBackground, this.config.minPollInterval);
                }
                $.extend(this.config, options);
            }

            console.log('Smart Notifications v' + this.version + ': Initializing...');

            // Guardar titulo y favicon originales
            this.state.originalTitle = document.title;
            this.state.originalFavicon = this.getCurrentFavicon();

            this.clearAllOriginalIntervals();
            this.setupAudioSystem();
            this.requestNotificationPermission();
            this.setupVisibilityDetection();
            this.setupConnectionDetection();
            this.disableHeartbeatEvents();
            this.setupStatusChangeListeners();
            this.startSmartPolling();

            setTimeout(function() {
                self.checkForNewOrders();
            }, 2000);

            this.state.initialized = true;
            window.FoodbookSmartNotificationsInitialized = true;

            console.log('Smart Notifications: Ready');
            console.log('  - Active interval: ' + (this.config.pollIntervalActive / 1000) + 's');
            console.log('  - Background interval: ' + (this.config.pollIntervalBackground / 1000) + 's');
            console.log('  - Audio loop: ' + this.isAudioLoopEnabled());
        },

        // ==========================================
        // FAVICON Y TITULO DE PESTAÑA
        // ==========================================

        getCurrentFavicon: function() {
            var link = document.querySelector("link[rel*='icon']");
            return link ? link.href : '/favicon.ico';
        },

        setFaviconWithBadge: function(count) {
            var canvas = document.createElement('canvas');
            canvas.width = 32;
            canvas.height = 32;
            var ctx = canvas.getContext('2d');

            var img = new Image();
            img.crossOrigin = 'anonymous';
            var self = this;

            img.onload = function() {
                // Dibujar favicon original
                ctx.drawImage(img, 0, 0, 32, 32);

                if (count > 0) {
                    // Dibujar circulo rojo
                    ctx.beginPath();
                    ctx.arc(24, 8, 10, 0, 2 * Math.PI);
                    ctx.fillStyle = '#ff0000';
                    ctx.fill();

                    // Dibujar numero
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 14px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(count > 9 ? '9+' : count.toString(), 24, 9);
                }

                // Aplicar nuevo favicon
                self.applyFavicon(canvas.toDataURL('image/png'));
            };

            img.onerror = function() {
                // Si falla cargar imagen, crear favicon simple con badge
                ctx.fillStyle = '#004AFF';
                ctx.fillRect(0, 0, 32, 32);

                if (count > 0) {
                    ctx.beginPath();
                    ctx.arc(24, 8, 10, 0, 2 * Math.PI);
                    ctx.fillStyle = '#ff0000';
                    ctx.fill();

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 14px Arial';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(count > 9 ? '9+' : count.toString(), 24, 9);
                }

                self.applyFavicon(canvas.toDataURL('image/png'));
            };

            img.src = this.state.originalFavicon;
        },

        applyFavicon: function(dataUrl) {
            var link = document.querySelector("link[rel*='icon']");
            if (!link) {
                link = document.createElement('link');
                link.rel = 'icon';
                document.head.appendChild(link);
            }
            link.href = dataUrl;
        },

        restoreOriginalFavicon: function() {
            this.applyFavicon(this.state.originalFavicon);
        },

        updatePageTitle: function(count) {
            if (count > 0) {
                document.title = '(' + count + ') NUEVO PEDIDO! - ' + this.state.originalTitle;
            } else {
                document.title = this.state.originalTitle;
            }
        },

        startTitleBlink: function(count) {
            var self = this;

            // Limpiar intervalo anterior
            this.stopTitleBlink();

            var showAlert = true;
            // IMPORTANTE: Usar originalSetInterval para evitar que nuestro interceptor lo bloquee
            var setIntervalFn = this.state.originalSetInterval || window._fbOriginalSetInterval || window.setInterval;

            this.state.titleBlinkInterval = setIntervalFn.call(window, function() {
                if (showAlert) {
                    document.title = '⚠️ (' + count + ') NUEVO PEDIDO! ⚠️';
                } else {
                    document.title = '🔔 ' + count + ' pedido(s) pendiente(s)';
                }
                showAlert = !showAlert;
            }, 1000);

            console.log('Smart Notifications: Title blink started with interval ID: ' + self.state.titleBlinkInterval);
        },

        stopTitleBlink: function() {
            if (this.state.titleBlinkInterval) {
                clearInterval(this.state.titleBlinkInterval);
                this.state.titleBlinkInterval = null;
            }
            document.title = this.state.originalTitle;
        },

        // ==========================================
        // AUDIO SYSTEM
        // ==========================================

        setupAudioSystem: function() {
            var self = this;
            var audioUrl = this.getAudioUrl();

            if (!audioUrl) {
                console.log('Smart Notifications: No audio URL configured');
                return;
            }

            // Check localStorage for previously unlocked audio
            try {
                if (localStorage.getItem('fb_audio_unlocked') === '1') {
                    this.state.audioUnlocked = true;
                    console.log('Smart Notifications: Audio previously unlocked (localStorage)');
                }
            } catch(e) {}

            this.state.audioElement = new Audio(audioUrl);
            this.state.audioElement.preload = 'auto';
            this.state.audioElement.volume = 1.0;

            // Configurar loop para audio continuo mientras hay pedidos
            this.state.audioElement.addEventListener('ended', function() {
                // Si el loop está activo y hay pedidos pendientes, reproducir de nuevo
                if (self.isAudioLoopEnabled() && self.state.stopAudioLoop > 0) {
                    console.log('Smart Notifications: Audio loop - replaying');
                    self.state.audioElement.currentTime = 0;
                    self.state.audioElement.play().catch(function(e) {
                        console.log('Smart Notifications: Audio loop blocked - ' + e.message);
                    });
                }
            });

            var unlockAudio = function() {
                if (self.state.audioUnlocked) return;

                var silentPlay = self.state.audioElement.play();
                if (silentPlay !== undefined) {
                    silentPlay.then(function() {
                        self.state.audioElement.pause();
                        self.state.audioElement.currentTime = 0;
                        self.state.audioUnlocked = true;
                        try { localStorage.setItem('fb_audio_unlocked', '1'); } catch(e) {}
                        console.log('Smart Notifications: Audio unlocked!');
                        $('#fb-audio-unlock-banner').slideUp(200, function() { $(this).remove(); });
                    }).catch(function() {
                        // Only show banner if not previously unlocked via localStorage
                        try {
                            if (localStorage.getItem('fb_audio_unlocked') === '1') {
                                self.state.audioUnlocked = true;
                                return;
                            }
                        } catch(e) {}
                        self.showAudioUnlockBanner();
                    });
                }
            };

            ['click', 'touchstart', 'keydown', 'scroll'].forEach(function(event) {
                document.addEventListener(event, unlockAudio, { once: false, passive: true });
            });

            unlockAudio();
        },

        showAudioUnlockBanner: function() {
            var self = this;

            if ($('#fb-audio-unlock-banner').length || this.state.audioUnlocked) {
                return;
            }

            // Skip banner if audio was previously unlocked in localStorage
            try {
                if (localStorage.getItem('fb_audio_unlocked') === '1') {
                    this.state.audioUnlocked = true;
                    return;
                }
            } catch(e) {}

            var $banner = $('<div id="fb-audio-unlock-banner">' +
                '<div class="fb-unlock-content">' +
                '<span>🔊</span> ' +
                '<span>Haz clic aquí para activar las alertas de sonido</span>' +
                '<button class="fb-unlock-btn">Activar Sonido</button>' +
                '</div></div>');

            $('body').prepend($banner);

            $banner.css({
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'right': '0',
                'background': '#ff9800',
                'color': '#fff',
                'padding': '10px 20px',
                'z-index': '999998',
                'text-align': 'center',
                'font-family': '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
                'font-size': '14px',
                'cursor': 'pointer'
            });

            $banner.find('.fb-unlock-content').css({
                'display': 'flex',
                'align-items': 'center',
                'justify-content': 'center',
                'gap': '10px',
                'flex-wrap': 'wrap'
            });

            $banner.find('.fb-unlock-btn').css({
                'background': '#fff',
                'color': '#ff9800',
                'border': 'none',
                'padding': '8px 16px',
                'border-radius': '4px',
                'font-weight': 'bold',
                'cursor': 'pointer'
            });

            $banner.on('click', function() {
                self.playAudio();
                self.state.audioUnlocked = true;
                try { localStorage.setItem('fb_audio_unlocked', '1'); } catch(e) {}
                $banner.slideUp(200, function() { $(this).remove(); });
            });
        },

        playAudio: function() {
            var self = this;

            if (!this.state.audioElement) {
                var audioUrl = this.getAudioUrl();
                if (audioUrl) {
                    var $audio = $('<audio autoplay><source src="' + audioUrl + '" type="audio/mpeg"></audio>');
                    $('body').append($audio);
                    setTimeout(function() { $audio.remove(); }, 5000);
                }
                return;
            }

            try {
                this.state.audioElement.currentTime = 0;
                var playPromise = this.state.audioElement.play();

                if (playPromise !== undefined) {
                    playPromise.then(function() {
                        self.state.audioUnlocked = true;
                        try { localStorage.setItem('fb_audio_unlocked', '1'); } catch(e) {}
                        console.log('Smart Notifications: Audio playing');
                    }).catch(function(error) {
                        console.log('Smart Notifications: Audio blocked - ' + error.message);
                        // Intentar fallback HTML
                        var audioUrl = self.getAudioUrl();
                        if (audioUrl) {
                            var $audio = $('<audio autoplay><source src="' + audioUrl + '" type="audio/mpeg"></audio>');
                            $('body').append($audio);
                            setTimeout(function() { $audio.remove(); }, 5000);
                        }
                    });
                }
            } catch (error) {
                console.log('Smart Notifications: Audio error');
            }
        },

        // ==========================================
        // HELPERS
        // ==========================================

        isAudioLoopEnabled: function() {
            return (typeof foodbookobj !== 'undefined' && foodbookobj.noti_audio_loop === 'yes');
        },

        getAudioUrl: function() {
            if (typeof foodbookobj !== 'undefined' && foodbookobj.notification_audio) {
                return foodbookobj.notification_audio;
            }
            return this.config.notificationAudio || '';
        },

        getNotificationText: function() {
            if (typeof foodbookobj !== 'undefined' && foodbookobj.get_text && foodbookobj.get_text.new_order_placed) {
                return foodbookobj.get_text.new_order_placed;
            }
            return 'pedido(s) nuevo(s)';
        },

        // ==========================================
        // INTERVAL MANAGEMENT
        // ==========================================

        clearAllOriginalIntervals: function() {
            if (this.state.clearedOriginalIntervals) return;

            console.log('Smart Notifications: Clearing original intervals...');

            var highestId = window.setTimeout(function() {}, 0);
            for (var i = 1; i <= highestId; i++) {
                try {
                    window.clearInterval(i);
                    window.clearTimeout(i);
                } catch(e) {}
            }

            if (!this.state.originalSetInterval) {
                this.state.originalSetInterval = window.setInterval;
                var self = this;
                var minInterval = this.config.minPollInterval;

                window.setInterval = function(callback, delay) {
                    if (delay < minInterval) {
                        console.log('Smart Notifications: Blocked interval of ' + delay + 'ms');
                        return self.state.originalSetInterval(function() {}, 999999999);
                    }
                    return self.state.originalSetInterval(callback, delay);
                };
            }

            this.state.clearedOriginalIntervals = true;
            console.log('Smart Notifications: Original intervals cleared');
        },

        disableHeartbeatEvents: function() {
            $(document).off('heartbeat-send.foodbook');
            $(document).off('heartbeat-tick.foodbook');

            $(document).on('heartbeat-send', function(e, data) {
                delete data.get_order_status_updates;
            });

            if (typeof wp !== 'undefined' && wp.heartbeat) {
                try { wp.heartbeat.interval('slow'); } catch(e) {}
            }

            console.log('Smart Notifications: Heartbeat events disabled');
        },

        // ==========================================
        // NOTIFICATION PERMISSION
        // ==========================================

        requestNotificationPermission: function() {
            var self = this;

            if (!('Notification' in window)) {
                console.log('Smart Notifications: Browser does not support notifications');
                return;
            }

            if (Notification.permission === 'granted') {
                self.state.notificationPermission = 'granted';
                console.log('Smart Notifications: Permission already granted');
            } else if (Notification.permission !== 'denied') {
                this.showPermissionPrompt();
            }
        },

        showPermissionPrompt: function() {
            var self = this;

            if (localStorage.getItem('fb_notification_prompt_shown')) return;
            localStorage.setItem('fb_notification_prompt_shown', 'true');

            var $banner = $('<div class="fb-notification-permission-banner" id="fb-permission-banner">' +
                '<div class="fb-permission-content">' +
                '<span class="fb-permission-icon">🔔</span>' +
                '<span class="fb-permission-text">Activa las notificaciones para recibir alertas en segundo plano</span>' +
                '<button class="fb-permission-btn fb-permission-allow">Activar</button>' +
                '<button class="fb-permission-btn fb-permission-dismiss">×</button>' +
                '</div></div>');

            $('#fb-permission-banner').remove();
            $('body').prepend($banner);

            $banner.css({
                'position': 'fixed',
                'top': '0',
                'left': '0',
                'right': '0',
                'background': 'linear-gradient(135deg, #004AFF 0%, #CCECFC 100%)',
                'color': '#fff',
                'padding': '12px 20px',
                'z-index': '999999',
                'box-shadow': '0 4px 15px rgba(0,74,255,0.3)',
                'font-family': '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
                'font-size': '14px'
            });

            $banner.find('.fb-permission-content').css({
                'display': 'flex',
                'align-items': 'center',
                'justify-content': 'center',
                'flex-wrap': 'wrap',
                'gap': '12px',
                'max-width': '1200px',
                'margin': '0 auto'
            });

            $banner.find('.fb-permission-btn').css({
                'padding': '8px 16px',
                'border': 'none',
                'border-radius': '4px',
                'cursor': 'pointer',
                'font-weight': '600'
            });

            $banner.find('.fb-permission-allow').css({ 'background': '#fff', 'color': '#004AFF' });
            $banner.find('.fb-permission-dismiss').css({ 'background': 'transparent', 'color': '#fff', 'font-size': '18px' });

            $banner.find('.fb-permission-allow').on('click', function() {
                Notification.requestPermission().then(function(permission) {
                    self.state.notificationPermission = permission;
                });
                $banner.slideUp(200, function() { $(this).remove(); });
            });

            $banner.find('.fb-permission-dismiss').on('click', function() {
                $banner.slideUp(200, function() { $(this).remove(); });
            });

            setTimeout(function() {
                $banner.slideUp(200, function() { $(this).remove(); });
            }, 15000);
        },

        // ==========================================
        // VISIBILITY DETECTION
        // ==========================================

        setupVisibilityDetection: function() {
            var self = this;
            var hidden, visibilityChange;

            if (typeof document.hidden !== 'undefined') {
                hidden = 'hidden';
                visibilityChange = 'visibilitychange';
            } else if (typeof document.msHidden !== 'undefined') {
                hidden = 'msHidden';
                visibilityChange = 'msvisibilitychange';
            } else if (typeof document.webkitHidden !== 'undefined') {
                hidden = 'webkitHidden';
                visibilityChange = 'webkitvisibilitychange';
            }

            if (typeof document[hidden] !== 'undefined') {
                document.addEventListener(visibilityChange, function() {
                    var wasVisible = self.state.isPageVisible;
                    self.state.isPageVisible = !document[hidden];
                    if (wasVisible !== self.state.isPageVisible) {
                        self.onVisibilityChange();
                    }
                }, false);
            }

            $(window).on('focus.fbsmart', function() {
                if (!self.state.isPageVisible) {
                    self.state.isPageVisible = true;
                    self.onVisibilityChange();
                }
            });

            $(window).on('blur.fbsmart', function() {
                if (self.state.isPageVisible) {
                    self.state.isPageVisible = false;
                    self.onVisibilityChange();
                }
            });
        },

        setupConnectionDetection: function() {
            var self = this;

            window.addEventListener('online', function() {
                console.log('Smart Notifications: Connection restored');
                self.state.isOnline = true;
                self.state.consecutiveErrors = 0;
                self.checkForNewOrders();
            });

            window.addEventListener('offline', function() {
                console.log('Smart Notifications: Connection lost');
                self.state.isOnline = false;
            });
        },

        onVisibilityChange: function() {
            var self = this;
            var status = this.state.isPageVisible ? 'ACTIVE' : 'BACKGROUND';
            console.log('Smart Notifications: Page is now ' + status);

            this.startSmartPolling();

            if (this.state.isPageVisible) {
                // VOLVIMOS A LA TAB - Parar parpadeo del titulo
                this.stopTitleBlink();

                // Si habia pedidos pendientes mientras estabamos en background
                if (this.state.pendingOrdersWhileBackground > 0) {
                    console.log('Smart Notifications: Returning to tab with ' + this.state.pendingOrdersWhileBackground + ' pending orders');

                    // Reproducir audio inmediatamente
                    this.playAudio();

                    // Mostrar notificacion
                    this.showInPageNotification(this.state.pendingOrdersWhileBackground);

                    // Actualizar titulo con contador
                    this.updatePageTitle(this.state.pendingOrdersWhileBackground);

                    // Actualizar favicon con badge
                    this.setFaviconWithBadge(this.state.pendingOrdersWhileBackground);
                }

                // Verificar pedidos inmediatamente
                this.checkForNewOrders();
            }
        },

        // ==========================================
        // POLLING
        // ==========================================

        startSmartPolling: function() {
            var self = this;

            if (this.state.pollInterval) {
                clearInterval(this.state.pollInterval);
                this.state.pollInterval = null;
            }

            var interval = this.state.isPageVisible
                ? this.config.pollIntervalActive
                : this.config.pollIntervalBackground;

            console.log('Smart Notifications: Polling every ' + (interval / 1000) + ' seconds');

            var setIntervalFn = this.state.originalSetInterval || window.setInterval;

            this.state.pollInterval = setIntervalFn.call(window, function() {
                self.checkForNewOrders();
            }, interval);
        },

        checkForNewOrders: function() {
            var self = this;

            if (!this.state.isOnline || this.state.isRequestPending) return;

            this.state.isRequestPending = true;

            var ajaxUrl = (typeof foodbookobj !== 'undefined' && foodbookobj.ajaxurl)
                ? foodbookobj.ajaxurl : this.config.ajaxUrl;

            var ajaxSecurity = (typeof foodbookobj !== 'undefined' && foodbookobj.ajaxSecurity)
                ? foodbookobj.ajaxSecurity : this.config.ajaxSecurity;

            $.ajax({
                type: 'POST',
                url: ajaxUrl,
                data: {
                    action: 'new_order_push_notification_action',
                    security: ajaxSecurity
                },
                timeout: 15000,
                success: function(res) {
                    self.state.isRequestPending = false;
                    self.state.consecutiveErrors = 0;

                    var orderCount = parseInt(res, 10) || 0;

                    if (orderCount > 0) {
                        self.handleNewOrders(orderCount);
                    } else {
                        self.handleNoOrders();
                    }
                },
                error: function(xhr, status, error) {
                    self.state.isRequestPending = false;
                    self.state.consecutiveErrors++;

                    if (self.state.consecutiveErrors >= self.config.maxRetries) {
                        self.config.pollIntervalActive = Math.min(self.config.pollIntervalActive * 2, 300000);
                        self.config.pollIntervalBackground = Math.min(self.config.pollIntervalBackground * 2, 600000);
                        self.startSmartPolling();
                    }
                }
            });
        },

        // ==========================================
        // ORDER HANDLING
        // ==========================================

        handleNewOrders: function(orderCount) {
            var shouldPlayAudio = false;
            var shouldRefresh = false;

            console.log('Smart Notifications: ' + orderCount + ' order(s) pending, stopAudioLoop: ' + this.state.stopAudioLoop);

            // Detectar cambio en numero de pedidos
            if (this.state.stopAudioLoop < orderCount || this.state.stopAudioLoop > orderCount) {
                shouldPlayAudio = true;
                shouldRefresh = true;
                this.state.stopAudioLoop = orderCount;
            }

            // Audio loop: SIEMPRE reproducir mientras haya pedidos
            if (this.isAudioLoopEnabled() && orderCount > 0) {
                shouldPlayAudio = true;
            }

            // Actualizar titulo y favicon SIEMPRE
            this.updatePageTitle(orderCount);
            this.setFaviconWithBadge(orderCount);

            if (this.state.isPageVisible) {
                // TAB ACTIVA
                this.showInPageNotification(orderCount);

                if (shouldPlayAudio) {
                    this.playAudio();
                }

                if (shouldRefresh) {
                    this.refreshOrderList();
                }
            } else {
                // TAB EN BACKGROUND
                this.state.pendingOrdersWhileBackground = orderCount;

                // Iniciar parpadeo del titulo
                this.startTitleBlink(orderCount);

                // Mostrar notificacion del sistema
                this.showSystemNotification(orderCount);

                // INTENTAR reproducir audio en background
                // El navegador puede bloquearlo, pero si el audio ya estaba reproduciéndose continuará
                if (shouldPlayAudio || this.isAudioLoopEnabled()) {
                    console.log('Smart Notifications: Attempting audio in background');
                    this.playAudio();
                }
            }
        },

        handleNoOrders: function() {
            this.state.stopAudioLoop = 0;
            this.state.pendingOrdersWhileBackground = 0;

            // Detener audio si está reproduciéndose
            this.stopAudio();

            // Restaurar titulo y favicon originales
            this.stopTitleBlink();
            this.updatePageTitle(0);
            this.restoreOriginalFavicon();

            // Remover notificacion visual
            this.removeNotification();
        },

        stopAudio: function() {
            if (this.state.audioElement) {
                try {
                    this.state.audioElement.pause();
                    this.state.audioElement.currentTime = 0;
                    console.log('Smart Notifications: Audio stopped');
                } catch (e) {
                    // Ignorar errores al detener
                }
            }
        },

        // ==========================================
        // STATUS CHANGE DETECTION & NOTIFICATION STOP
        // ==========================================

        setupStatusChangeListeners: function() {
            var self = this;
            console.log('Smart Notifications: Setting up status change listeners');

            // Usar delegación de eventos para capturar clicks en botones de estado
            $(document).on('click', '.status-button-area span, .fbm-action-btn, .accept-order, .order-cancel, .fb-step-btn', function(e) {
                console.log('Smart Notifications: Status change button clicked');
                self.onOrderStatusChanged();
            });

            // Detectar cambios en modales
            $(document).on('click', '.fb_modal_content .status-button-area span', function(e) {
                console.log('Smart Notifications: Modal status button clicked');
                setTimeout(function() {
                    self.onOrderStatusChanged();
                }, 500);
            });

            // Detectar cuando se cierra el modal (posible cambio de estado)
            $(document).on('click', '.fb_close_modal', function(e) {
                console.log('Smart Notifications: Modal closed, checking for changes');
                setTimeout(function() {
                    self.checkForNewOrders();
                }, 1000);
            });

            // Detectar actualizaciones AJAX exitosas
            $(document).ajaxSuccess(function(event, xhr, settings) {
                if (settings.data && typeof settings.data === 'string') {
                    // Detectar acciones relacionadas con cambio de estado
                    if (settings.data.indexOf('order_status_update') !== -1 ||
                        settings.data.indexOf('change_order_status') !== -1 ||
                        settings.data.indexOf('update_order_status') !== -1 ||
                        settings.data.indexOf('accept_order') !== -1 ||
                        settings.data.indexOf('cancel_order') !== -1) {
                        console.log('Smart Notifications: Order status AJAX detected');
                        self.onOrderStatusChanged();
                    }
                }
            });

            console.log('Smart Notifications: Status change listeners ready');
        },

        onOrderStatusChanged: function() {
            var self = this;
            console.log('Smart Notifications: Order status changed - stopping notifications');

            // Detener audio inmediatamente
            this.stopAudio();

            // Decrementar contador de pedidos pendientes
            if (this.state.stopAudioLoop > 0) {
                this.state.stopAudioLoop--;
                this.state.currentOrderCount = this.state.stopAudioLoop;
                console.log('Smart Notifications: Order count decremented to ' + this.state.stopAudioLoop);
            }

            if (this.state.pendingOrdersWhileBackground > 0) {
                this.state.pendingOrdersWhileBackground--;
            }

            // Actualizar UI inmediatamente
            this.updatePageTitle(this.state.stopAudioLoop);
            this.setFaviconWithBadge(this.state.stopAudioLoop);

            // Si no quedan pedidos, limpiar todo
            if (this.state.stopAudioLoop === 0) {
                this.handleNoOrders();
            }

            // Verificar estado real después de un delay
            setTimeout(function() {
                self.checkForNewOrders();
            }, 2000);
        },

        stopNotificationForOrder: function(orderId) {
            console.log('Smart Notifications: Marking order ' + orderId + ' as processed');

            // Marcar pedido como procesado
            this.state.processedOrders[orderId] = {
                timestamp: Date.now(),
                processed: true
            };

            // Limpiar pedidos procesados antiguos (más de 1 hora)
            this.cleanupProcessedOrders();

            // Detener notificaciones para este pedido
            this.onOrderStatusChanged();
        },

        cleanupProcessedOrders: function() {
            var now = Date.now();
            var oneHour = 60 * 60 * 1000;

            for (var orderId in this.state.processedOrders) {
                if (this.state.processedOrders.hasOwnProperty(orderId)) {
                    var order = this.state.processedOrders[orderId];
                    if (now - order.timestamp > oneHour) {
                        delete this.state.processedOrders[orderId];
                    }
                }
            }
        },

        isOrderProcessed: function(orderId) {
            return this.state.processedOrders.hasOwnProperty(orderId) && 
                   this.state.processedOrders[orderId].processed === true;
        },

        // ==========================================
        // IN-PAGE NOTIFICATION
        // ==========================================

        showInPageNotification: function(orderCount) {
            var self = this;
            var text = this.getNotificationText();

            var $existing = $('.fb-admin-order-push-notification');
            if ($existing.length) {
                $existing.find('p').text(orderCount + ' ' + text);
                $existing.find('.fb-admin-order-push-notification-inner')
                    .css('animation', 'none')
                    .offset();
                $existing.find('.fb-admin-order-push-notification-inner')
                    .css('animation', 'fbPulse 0.5s ease');
                return;
            }

            var $notification = $(
                '<div class="fb-admin-order-push-notification">' +
                    '<div class="fb-admin-order-push-notification-inner" style="display:none;">' +
                        '<p>' + orderCount + ' ' + text + '</p>' +
                    '</div>' +
                '</div>'
            );

            $('body').append($notification);
            $notification.find('.fb-admin-order-push-notification-inner').fadeIn('slow');
        },

        removeNotification: function() {
            $('.fb-admin-order-push-notification').remove();
        },

        // ==========================================
        // SYSTEM NOTIFICATION
        // ==========================================

        showSystemNotification: function(orderCount) {
            if (this.state.notificationPermission !== 'granted') return;

            var self = this;

            try {
                var notification = new Notification('🔔 NUEVO PEDIDO!', {
                    body: orderCount + ' pedido(s) pendiente(s) - Haz clic para ver',
                    icon: this.config.notificationIcon,
                    tag: 'foodbook-order',
                    requireInteraction: true,
                    silent: false
                });

                notification.onclick = function() {
                    window.focus();
                    notification.close();
                    self.playAudio();
                    self.refreshOrderList();
                };

                setTimeout(function() {
                    try { notification.close(); } catch(e) {}
                }, 30000);
            } catch (error) {
                console.log('Smart Notifications: System notification error');
            }
        },

        // ==========================================
        // REFRESH ORDER LIST
        // ==========================================

        refreshOrderList: function() {
            var self = this;

            console.log('Smart Notifications: Refreshing order list...');

            if (typeof foodbookFrontendAdmin !== 'undefined' && typeof foodbookFrontendAdmin.ajaxBranchManager === 'function') {
                console.log('Smart Notifications: Using foodbookFrontendAdmin.ajaxBranchManager()');
                foodbookFrontendAdmin.ajaxBranchManager();
                return;
            }

            if (typeof foodbookobj !== 'undefined') {
                var $date = $(document).find('.order-date').data('getdate');

                if (!$date) {
                    var today = new Date();
                    $date = (today.getMonth() + 1) + '/' + today.getDate() + '/' + today.getFullYear();
                }

                $.ajax({
                    type: 'POST',
                    url: foodbookobj.ajaxurl,
                    data: {
                        action: 'branch_manager_data_action',
                        managertype: foodbookobj.managerType || 'branch_manager',
                        date: $date,
                        security: foodbookobj.ajaxSecurity
                    },
                    success: function(res) {
                        console.log('Smart Notifications: Order list refreshed via AJAX');
                        var $container = $('.foodbook-admin-order-data-wrapper, .foodbook-branch-manager-wrapper');
                        if ($container.length && res) {
                            $container.html(res);
                            if ($.fn.DataTable && $('.foodbook-order-data-table').length) {
                                try { $('.foodbook-order-data-table').DataTable(); } catch(e) {}
                            }
                        }
                    },
                    error: function() {
                        self.clickFilterButton();
                    }
                });
                return;
            }

            this.clickFilterButton();
        },

        clickFilterButton: function() {
            var selectors = ['.admin-order-date-filter', '#admin-order-date-filter', '.order-date-filter', '.preorder-date-filter', '.admin-current-orders'];

            for (var i = 0; i < selectors.length; i++) {
                var $btn = $(selectors[i]);
                if ($btn.length && $btn.is(':visible')) {
                    console.log('Smart Notifications: Clicking ' + selectors[i]);
                    $btn.first().trigger('click');
                    return true;
                }
            }
            return false;
        },

        // ==========================================
        // UTILITY FUNCTIONS
        // ==========================================

        stop: function() {
            if (this.state.pollInterval) {
                clearInterval(this.state.pollInterval);
                this.state.pollInterval = null;
            }
            this.stopTitleBlink();
            this.restoreOriginalFavicon();
            this.state.initialized = false;
            window.FoodbookSmartNotificationsInitialized = false;
            console.log('Smart Notifications: Stopped');
        },

        getStatus: function() {
            return {
                version: this.version,
                initialized: this.state.initialized,
                isPageVisible: this.state.isPageVisible,
                isOnline: this.state.isOnline,
                stopAudioLoop: this.state.stopAudioLoop,
                pendingOrdersWhileBackground: this.state.pendingOrdersWhileBackground,
                audioLoopEnabled: this.isAudioLoopEnabled(),
                audioUnlocked: this.state.audioUnlocked,
                audioUrl: this.getAudioUrl(),
                isRequestPending: this.state.isRequestPending,
                pollIntervalActive: this.config.pollIntervalActive / 1000 + 's',
                pollIntervalBackground: this.config.pollIntervalBackground / 1000 + 's',
                notificationPermission: this.state.notificationPermission
            };
        },

        testAudio: function() {
            this.playAudio();
            console.log('Smart Notifications: Testing audio');
        },

        testNotification: function() {
            this.showInPageNotification(1);
            this.playAudio();
            console.log('Smart Notifications: Test notification triggered');
        },

        testRefresh: function() {
            this.refreshOrderList();
        },

        testTitleBlink: function() {
            this.startTitleBlink(3);
            console.log('Smart Notifications: Title blink started (will stop in 10s)');
            var self = this;
            setTimeout(function() { self.stopTitleBlink(); }, 10000);
        },

        testFaviconBadge: function() {
            this.setFaviconWithBadge(5);
            console.log('Smart Notifications: Favicon badge set to 5');
        },

        // ==========================================
        // PUBLIC API FOR EXTERNAL SCRIPTS
        // ==========================================

        markOrderAsProcessed: function(orderId) {
            console.log('Smart Notifications: Public API - marking order ' + orderId + ' as processed');
            this.stopNotificationForOrder(orderId);
        },

        forceStopNotifications: function() {
            console.log('Smart Notifications: Public API - force stopping all notifications');
            this.onOrderStatusChanged();
        }
    };

    // Exponer funciones públicas globalmente
    window.FBNotifications = {
        stopForOrder: function(orderId) {
            if (window.FoodbookSmartNotifications) {
                window.FoodbookSmartNotifications.markOrderAsProcessed(orderId);
            }
        },
        stopAll: function() {
            if (window.FoodbookSmartNotifications) {
                window.FoodbookSmartNotifications.forceStopNotifications();
            }
        },
        getStatus: function() {
            if (window.FoodbookSmartNotifications) {
                return window.FoodbookSmartNotifications.getStatus();
            }
            return null;
        }
    };

})(jQuery);
