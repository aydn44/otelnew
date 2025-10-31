class ReservationWidget {
    constructor(config = {}) {
        this.config = {
            position: config.position || 'right',
            accentColor: config.accentColor || '#3b82f6',
            backgroundColor: config.backgroundColor || '#ffffff',
            fontFamily: config.fontFamily || 'Inter',
            opacity: config.opacity || 0.95,
            borderRadius: config.borderRadius || 15,
            hoverBehavior: config.hoverBehavior || 'auto',
            showContact: config.showContact !== false,
            contactPhone: config.contactPhone || '+90 (212) 555-0123',
            contactEmail: config.contactEmail || 'info@hotelmarina.com',
            redirectUrl: config.redirectUrl || '/rezervasyon.php',
            language: config.language || 'en',
            ...config
        };
        
        this.isCollapsed = true;
        this.isVisible = true;
        this.isLoading = false;
        
        this.init();
    }

    init() {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                this.loadCSS();
                this.createWidget();
                this.bindEvents();
            });
        } else {
            this.loadCSS();
            this.createWidget();
            this.bindEvents();
        }
    }

    loadCSS() {
        const css = `
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
            
            .rw-widget {
                font-family: ${this.config.fontFamily}, sans-serif;
                position: fixed;
                z-index: 999999;
                background: ${this.config.backgroundColor};
                opacity: ${this.config.opacity};
                backdrop-filter: blur(10px);
                border: 1px solid rgba(229, 231, 235, 0.8);
                border-radius: ${this.config.borderRadius}px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                width: 350px;
                max-height: 80vh;
                overflow-y: auto;
                color: #1f2937;
            }
            
            .rw-widget.rw-position-right {
                right: 20px;
                top: 50%;
                transform: translateY(-50%);
            }
            
            .rw-widget.rw-position-left {
                left: 20px;
                top: 50%;
                transform: translateY(-50%);
            }
            
            .rw-widget.rw-position-top {
                top: 20px;
                right: 20px;
                transform: none;
            }
            
            .rw-widget.rw-position-bottom {
                bottom: 20px;
                right: 20px;
                transform: none;
            }
            
            .rw-widget.rw-collapsed {
                width: 60px !important;
                height: 60px !important;
                overflow: hidden;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50% !important;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }
            
            .rw-widget.rw-collapsed:hover {
                transform: translateY(-50%) scale(1.1);
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            }
            
            .rw-widget.rw-position-top.rw-collapsed:hover,
            .rw-widget.rw-position-bottom.rw-collapsed:hover {
                transform: scale(1.1);
            }
            
            .rw-form-input, .rw-form-select, .rw-form-textarea {
                background: rgba(255, 255, 255, 0.95);
                border: 2px solid #e5e7eb;
                border-radius: 8px;
                padding: 12px;
                font-size: 14px;
                transition: all 0.3s ease;
                width: 100%;
                font-family: inherit;
            }
            
            .rw-form-input:focus, .rw-form-select:focus, .rw-form-textarea:focus {
                outline: none;
                border-color: ${this.config.accentColor};
                box-shadow: 0 0 0 3px ${this.config.accentColor}20;
            }
            
            .rw-btn {
                background: ${this.config.accentColor};
                color: white;
                border: none;
                border-radius: 8px;
                padding: 12px 20px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                width: 100%;
                font-family: inherit;
                font-size: 14px;
            }
            
            .rw-btn:hover {
                background: ${this.adjustColor(this.config.accentColor, -20)};
                transform: translateY(-2px);
                box-shadow: 0 10px 25px ${this.config.accentColor}50;
            }
            
            .rw-btn:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none;
            }
            
            .rw-btn-secondary {
                background: #6b7280;
                color: white;
                flex: 1;
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 12px;
                margin: 2px;
                border: none;
                cursor: pointer;
            }
            
            .rw-btn-secondary:hover {
                background: #4b5563;
            }
            
            .rw-grid {
                display: grid;
                gap: 12px;
            }
            
            .rw-grid-2 {
                grid-template-columns: 1fr 1fr;
            }
            
            .rw-hidden {
                display: none !important;
            }
            
            @media (max-width: 768px) {
                .rw-widget {
                    width: calc(100vw - 40px) !important;
                    left: 20px !important;
                    right: 20px !important;
                    bottom: 20px !important;
                    top: auto !important;
                    transform: none !important;
                    max-height: 70vh;
                }
                
                .rw-widget.rw-collapsed {
                    width: 60px !important;
                    right: 20px !important;
                    left: auto !important;
                    bottom: 20px !important;
                }
                
                .rw-grid-2 {
                    grid-template-columns: 1fr;
                }
            }
        `;
        
        const style = document.createElement('style');
        style.textContent = css;
        document.head.appendChild(style);
    }

    createWidget() {
        const widget = document.createElement('div');
        widget.className = `rw-widget rw-position-${this.config.position} rw-collapsed`;
        widget.id = 'reservation-widget';
        
        widget.innerHTML = `
            <!-- Collapsed State -->
            <div id="rw-collapsed" class="rw-collapsed-content">
                <svg width="24" height="24" fill="${this.config.accentColor}" viewBox="0 0 24 24">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
            </div>

            <!-- Expanded State -->
            <div id="rw-expanded" class="rw-hidden" style="padding: 24px;">
                <!-- Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px;">
                    <div>
                        <h3 style="font-size: 20px; font-weight: bold; margin: 0 0 4px 0; color: #1f2937;">
                            🏨 Reservation
                        </h3>
                        <p style="font-size: 14px; margin: 0; opacity: 0.7; color: #6b7280;">
                            Find the best rates
                        </p>
                    </div>
                    <button onclick="window.reservationWidget.toggle()" style="background: none; border: none; color: #6b7280; cursor: pointer; font-size: 18px; padding: 4px;">
                        ×
                    </button>
                </div>

                <!-- Form -->
                <form id="rw-form" style="display: flex; flex-direction: column; gap: 16px;">
                    <!-- Check-in Date -->
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151;">
                            📅 Check-in Date
                        </label>
                        <input type="date" id="rw-checkin" class="rw-form-input" required>
                    </div>

                    <!-- Check-out Date -->
                    <div>
                        <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151;">
                            📅 Check-out Date
                        </label>
                        <input type="date" id="rw-checkout" class="rw-form-input" required>
                    </div>

                    <!-- Guests -->
                    <div class="rw-grid rw-grid-2">
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151;">
                                👥 Adults
                            </label>
                            <select id="rw-adults" class="rw-form-select">
                                <option value="1">1 Person</option>
                                <option value="2" selected>2 Persons</option>
                                <option value="3">3 Persons</option>
                                <option value="4">4 Persons</option>
                            </select>
                        </div>
                        <div>
                            <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #374151;">
                                👶 Children
                            </label>
                            <select id="rw-children" class="rw-form-select">
                                <option value="0" selected>0 Children</option>
                                <option value="1">1 Child</option>
                                <option value="2">2 Children</option>
                            </select>
                        </div>
                    </div>

                    <!-- Search Button -->
                    <button type="button" onclick="window.reservationWidget.search()" class="rw-btn" id="rw-search-btn">
                        <span id="rw-search-text">🔍 Search Available Rooms</span>
                        <span id="rw-search-loading" class="rw-hidden">🔄 Searching...</span>
                    </button>

                    <!-- Quick Actions -->
                    <div style="display: flex; gap: 4px; padding-top: 8px;">
                        <button type="button" onclick="window.reservationWidget.setToday()" class="rw-btn-secondary">
                            Today
                        </button>
                        <button type="button" onclick="window.reservationWidget.setTomorrow()" class="rw-btn-secondary">
                            Tomorrow
                        </button>
                        <button type="button" onclick="window.reservationWidget.setWeekend()" class="rw-btn-secondary">
                            Weekend
                        </button>
                    </div>

                    ${this.config.showContact ? `
                    <!-- Contact Info -->
                    <div style="background: #f9fafb; border-radius: 8px; padding: 12px; margin-top: 16px;">
                        <div style="font-size: 12px; color: #6b7280; text-align: center;">
                            <p style="margin: 0 0 4px 0;">📞 ${this.config.contactPhone}</p>
                            <p style="margin: 0;">📧 ${this.config.contactEmail}</p>
                        </div>
                    </div>
                    ` : ''}
                </form>
            </div>
        `;
        
        document.body.appendChild(widget);
        this.widget = widget;
    }

    bindEvents() {
        if (this.config.hoverBehavior === 'auto') {
            this.widget.addEventListener('mouseenter', () => this.expand());
            this.widget.addEventListener('mouseleave', () => this.collapse());
        } else if (this.config.hoverBehavior === 'click') {
            this.widget.addEventListener('click', () => this.toggle());
        } else if (this.config.hoverBehavior === 'always') {
            this.expand();
        }

        this.setDefaultDates();
    }

    expand() {
        if (!this.isCollapsed) return;
        
        this.widget.classList.remove('rw-collapsed');
        document.getElementById('rw-collapsed').classList.add('rw-hidden');
        document.getElementById('rw-expanded').classList.remove('rw-hidden');
        
        this.isCollapsed = false;
    }

    collapse() {
        if (this.isCollapsed) return;
        
        this.widget.classList.add('rw-collapsed');
        document.getElementById('rw-expanded').classList.add('rw-hidden');
        document.getElementById('rw-collapsed').classList.remove('rw-hidden');
        
        this.isCollapsed = true;
    }

    toggle() {
        if (this.isCollapsed) {
            this.expand();
        } else {
            this.collapse();
        }
    }

    setDefaultDates() {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        document.getElementById('rw-checkin').value = this.formatDate(today);
        document.getElementById('rw-checkout').value = this.formatDate(tomorrow);
    }

    setToday() {
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(tomorrow.getDate() + 1);
        
        document.getElementById('rw-checkin').value = this.formatDate(today);
        document.getElementById('rw-checkout').value = this.formatDate(tomorrow);
    }

    setTomorrow() {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const dayAfter = new Date(tomorrow);
        dayAfter.setDate(dayAfter.getDate() + 1);
        
        document.getElementById('rw-checkin').value = this.formatDate(tomorrow);
        document.getElementById('rw-checkout').value = this.formatDate(dayAfter);
    }

    setWeekend() {
        const today = new Date();
        const friday = new Date(today);
        const daysUntilFriday = (5 - today.getDay() + 7) % 7;
        friday.setDate(today.getDate() + daysUntilFriday);
        
        const sunday = new Date(friday);
        sunday.setDate(friday.getDate() + 2);
        
        document.getElementById('rw-checkin').value = this.formatDate(friday);
        document.getElementById('rw-checkout').value = this.formatDate(sunday);
    }

    formatDate(date) {
        return date.toISOString().split('T')[0];
    }

    search() {
        const checkin = document.getElementById('rw-checkin').value;
        const checkout = document.getElementById('rw-checkout').value;
        const adults = document.getElementById('rw-adults').value;
        const children = document.getElementById('rw-children').value;
        
        if (!checkin || !checkout) {
            alert('Please select check-in and check-out dates.');
            return;
        }
        
        if (new Date(checkin) >= new Date(checkout)) {
            alert('Check-out date must be after check-in date.');
            return;
        }
        
        this.setLoading(true);
        
        const params = new URLSearchParams({
            checkin,
            checkout,
            adults,
            children
        });
        
        setTimeout(() => {
            window.location.href = `${this.config.redirectUrl}?${params.toString()}`;
        }, 1000);
    }

    setLoading(loading) {
        this.isLoading = loading;
        const btn = document.getElementById('rw-search-btn');
        const text = document.getElementById('rw-search-text');
        const loadingText = document.getElementById('rw-search-loading');
        
        if (loading) {
            btn.disabled = true;
            text.classList.add('rw-hidden');
            loadingText.classList.remove('rw-hidden');
        } else {
            btn.disabled = false;
            text.classList.remove('rw-hidden');
            loadingText.classList.add('rw-hidden');
        }
    }

    adjustColor(color, amount) {
        const usePound = color[0] === '#';
        const col = usePound ? color.slice(1) : color;
        const num = parseInt(col, 16);
        let r = (num >> 16) + amount;
        let g = (num >> 8 & 0x00FF) + amount;
        let b = (num & 0x0000FF) + amount;
        r = r > 255 ? 255 : r < 0 ? 0 : r;
        g = g > 255 ? 255 : g < 0 ? 0 : g;
        b = b > 255 ? 255 : b < 0 ? 0 : b;
        return (usePound ? '#' : '') + (r << 16 | g << 8 | b).toString(16).padStart(6, '0');
    }
}

window.ReservationWidget = ReservationWidget;

document.addEventListener('DOMContentLoaded', function() {
    if (typeof window.reservationWidgetConfig !== 'undefined') {
        window.reservationWidget = new ReservationWidget(window.reservationWidgetConfig);
    }
});