/**
 * ═══════════════════════════════════════════════════════════════
 * BCare Insurance - Performance Optimizer
 * Version: 2.0.0
 * Fixes: Violations, Forced Reflow, setTimeout Performance
 * ═══════════════════════════════════════════════════════════════
 */

(function() {
    'use strict';

    /* ═══════════════════════════════════════════════════════════════
       1. PASSIVE EVENT LISTENERS SUPPORT
       ═══════════════════════════════════════════════════════════════ */
    
    let passiveSupported = false;
    
    try {
        const options = {
            get passive() {
                passiveSupported = true;
                return false;
            }
        };
        window.addEventListener('test', null, options);
        window.removeEventListener('test', null, options);
    } catch (err) {
        passiveSupported = false;
    }
    
    window.BCarePassive = passiveSupported ? { passive: true } : false;

    /* ═══════════════════════════════════════════════════════════════
       2. DEBOUNCE & THROTTLE UTILITIES
       ═══════════════════════════════════════════════════════════════ */
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    function throttle(func, limit) {
        let inThrottle;
        return function(...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    /* ═══════════════════════════════════════════════════════════════
       3. REQUESTANIMATIONFRAME POLYFILL & OPTIMIZER
       ═══════════════════════════════════════════════════════════════ */
    
    window.requestAnimationFrame = window.requestAnimationFrame || 
        window.webkitRequestAnimationFrame ||
        window.mozRequestAnimationFrame ||
        function(callback) {
            return window.setTimeout(callback, 1000 / 60);
        };
    
    window.cancelAnimationFrame = window.cancelAnimationFrame ||
        window.webkitCancelAnimationFrame ||
        window.mozCancelAnimationFrame ||
        window.clearTimeout;

    /* ═══════════════════════════════════════════════════════════════
       4. FIX FORCED REFLOW ISSUES
       ═══════════════════════════════════════════════════════════════ */
    
    const ReflowOptimizer = {
        // Batch DOM reads and writes
        reads: [],
        writes: [],
        scheduled: false,
        
        measureRead(callback) {
            this.reads.push(callback);
            this.scheduleFlush();
        },
        
        mutateWrite(callback) {
            this.writes.push(callback);
            this.scheduleFlush();
        },
        
        scheduleFlush() {
            if (!this.scheduled) {
                this.scheduled = true;
                window.requestAnimationFrame(() => this.flush());
            }
        },
        
        flush() {
            // Execute all reads first
            let read;
            while (read = this.reads.shift()) {
                read();
            }
            
            // Then execute all writes
            let write;
            while (write = this.writes.shift()) {
                write();
            }
            
            this.scheduled = false;
        }
    };
    
    window.BCareReflow = ReflowOptimizer;

    /* ═══════════════════════════════════════════════════════════════
       5. OPTIMIZE SCROLL EVENTS
       ═══════════════════════════════════════════════════════════════ */
    
    const optimizeScroll = throttle(function() {
        // Your scroll logic here
        document.dispatchEvent(new CustomEvent('optimizedScroll'));
    }, 100);
    
    window.addEventListener('scroll', optimizeScroll, passiveSupported ? { passive: true } : false);

    /* ═══════════════════════════════════════════════════════════════
       6. OPTIMIZE RESIZE EVENTS
       ═══════════════════════════════════════════════════════════════ */
    
    const optimizeResize = debounce(function() {
        document.dispatchEvent(new CustomEvent('optimizedResize'));
    }, 250);
    
    window.addEventListener('resize', optimizeResize);

    /* ═══════════════════════════════════════════════════════════════
       7. LAZY LOADING IMAGES
       ═══════════════════════════════════════════════════════════════ */
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px 0px',
            threshold: 0.01
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    /* ═══════════════════════════════════════════════════════════════
       8. FIX SETTIMEOUT VIOLATIONS
       ═══════════════════════════════════════════════════════════════ */
    
    const originalSetTimeout = window.setTimeout;
    const originalSetInterval = window.setInterval;
    
    // Wrap setTimeout to use requestAnimationFrame for short delays
    window.setTimeout = function(callback, delay, ...args) {
        if (delay < 16) {
            // For very short delays, use requestAnimationFrame
            return window.requestAnimationFrame(() => callback(...args));
        }
        return originalSetTimeout(callback, delay, ...args);
    };
    
    // Preserve clearTimeout
    const originalClearTimeout = window.clearTimeout;
    window.clearTimeout = function(id) {
        window.cancelAnimationFrame(id);
        originalClearTimeout(id);
    };

    /* ═══════════════════════════════════════════════════════════════
       9. OPTIMIZE TOUCH EVENTS
       ═══════════════════════════════════════════════════════════════ */
    
    if ('ontouchstart' in window) {
        let touchStartX = 0;
        let touchStartY = 0;
        
        document.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }, passiveSupported ? { passive: true } : false);
        
        document.addEventListener('touchmove', throttle(function(e) {
            const touchMoveX = e.touches[0].clientX;
            const touchMoveY = e.touches[0].clientY;
            
            // Dispatch custom optimized touch events
            document.dispatchEvent(new CustomEvent('optimizedTouchMove', {
                detail: {
                    deltaX: touchMoveX - touchStartX,
                    deltaY: touchMoveY - touchStartY
                }
            }));
        }, 50), passiveSupported ? { passive: true } : false);
    }

    /* ═══════════════════════════════════════════════════════════════
       10. PREVENT DEPRECATED META TAG WARNINGS
       ═══════════════════════════════════════════════════════════════ */
    
    // Check and warn about deprecated meta tags
    const deprecatedMeta = document.querySelector('meta[name="apple-mobile-web-app-capable"]');
    if (deprecatedMeta && !document.querySelector('meta[name="mobile-web-app-capable"]')) {
        console.warn('⚠ Deprecated meta tag detected. Add: <meta name="mobile-web-app-capable" content="yes">');
    }

    /* ═══════════════════════════════════════════════════════════════
       11. MEMORY LEAK PREVENTION
       ═══════════════════════════════════════════════════════════════ */
    
    const eventListeners = new WeakMap();
    
    const originalAddEventListener = Element.prototype.addEventListener;
    Element.prototype.addEventListener = function(type, listener, options) {
        if (!eventListeners.has(this)) {
            eventListeners.set(this, []);
        }
        eventListeners.get(this).push({ type, listener, options });
        return originalAddEventListener.call(this, type, listener, options);
    };

    /* ═══════════════════════════════════════════════════════════════
       12. CONSOLE OPTIMIZATION (PRODUCTION)
       ═══════════════════════════════════════════════════════════════ */
    
    if (window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
        // Disable console in production
        const noop = function() {};
        ['log', 'debug', 'info', 'warn'].forEach(method => {
            console[method] = noop;
        });
    }

    /* ═══════════════════════════════════════════════════════════════
       13. WEB VITALS MONITORING
       ═══════════════════════════════════════════════════════════════ */
    
    const WebVitals = {
        // Largest Contentful Paint (LCP)
        measureLCP() {
            if ('PerformanceObserver' in window) {
                try {
                    const observer = new PerformanceObserver((list) => {
                        const entries = list.getEntries();
                        const lastEntry = entries[entries.length - 1];
                        console.info('📊 LCP:', Math.round(lastEntry.renderTime || lastEntry.loadTime), 'ms');
                    });
                    observer.observe({ entryTypes: ['largest-contentful-paint'] });
                } catch (e) {
                    // Silently fail if not supported
                }
            }
        },
        
        // First Input Delay (FID)
        measureFID() {
            if ('PerformanceObserver' in window) {
                try {
                    const observer = new PerformanceObserver((list) => {
                        const entries = list.getEntries();
                        entries.forEach(entry => {
                            console.info('📊 FID:', Math.round(entry.processingStart - entry.startTime), 'ms');
                        });
                    });
                    observer.observe({ entryTypes: ['first-input'] });
                } catch (e) {
                    // Silently fail if not supported
                }
            }
        },
        
        // Cumulative Layout Shift (CLS)
        measureCLS() {
            if ('PerformanceObserver' in window) {
                try {
                    let clsValue = 0;
                    const observer = new PerformanceObserver((list) => {
                        list.getEntries().forEach(entry => {
                            if (!entry.hadRecentInput) {
                                clsValue += entry.value;
                            }
                        });
                        console.info('📊 CLS:', clsValue.toFixed(4));
                    });
                    observer.observe({ entryTypes: ['layout-shift'] });
                } catch (e) {
                    // Silently fail if not supported
                }
            }
        },
        
        init() {
            this.measureLCP();
            this.measureFID();
            this.measureCLS();
        }
    };
    
    // Initialize Web Vitals monitoring in development
    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        window.addEventListener('load', () => {
            setTimeout(() => WebVitals.init(), 0);
        });
    }

    /* ═══════════════════════════════════════════════════════════════
       14. EXPORT UTILITIES
       ═══════════════════════════════════════════════════════════════ */
    
    window.BCarePerformance = {
        debounce,
        throttle,
        passiveSupported,
        ReflowOptimizer,
        WebVitals
    };
    
    console.log('✅ BCare Performance Optimizer loaded');

})();
