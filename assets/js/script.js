/* ============================================================
 * Adzo - Shared JavaScript (assets/js/script.js)
 *
 * This file provides cross-page helper functions that are
 * referenced by inline scripts on the various pages:
 *   - togglePassword()    (login, register)
 *   - openForgotModal()   (login)
 *   - closeForgotModal()  (login)
 *   - handleForgotSubmit()(login)
 *   - initParticles()     (index, login, register)
 *
 * It also gracefully re-initialises Lucide icons whenever the
 * DOM changes (e.g. after dynamically injected content).
 * ============================================================ */

(function () {
    'use strict';

    // ====== PASSWORD TOGGLE (used by login.php & register.php) ======
    // Exposed globally because the inline onclick uses it directly.
    window.togglePassword = function (inputId, btn) {
        var input = document.getElementById(inputId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = '<i data-lucide="eye-off" style="width:18px;height:18px;"></i>';
        } else {
            input.type = 'password';
            btn.innerHTML = '<i data-lucide="eye" style="width:18px;height:18px;"></i>';
        }
        // Re-render the swapped icon
        if (window.lucide) lucide.createIcons();
    };

    // ====== FORGOT PASSWORD MODAL (login.php) ======
    window.openForgotModal = function () {
        var modal = document.getElementById('forgotModal');
        if (modal) {
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
            // Reset states
            var formState = document.getElementById('forgotFormState');
            var succState = document.getElementById('forgotSuccessState');
            if (formState)  formState.style.display = 'block';
            if (succState)  succState.classList.remove('visible');
            if (window.lucide) lucide.createIcons();
        }
    };

    window.closeForgotModal = function () {
        var modal = document.getElementById('forgotModal');
        if (modal) {
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }
    };

    window.handleForgotSubmit = function () {
        var emailInput = document.getElementById('forgotEmail');
        var errBox = document.getElementById('forgotEmailError');
        var btn = document.getElementById('forgotSubmitBtn');
        if (!emailInput || !btn) return;

        var email = emailInput.value.trim();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            if (errBox) errBox.classList.add('visible');
            return;
        }
        if (errBox) errBox.classList.remove('visible');

        btn.classList.add('loading');
        btn.disabled = true;

        // Simulate API call (in a real app this would POST to a PHP endpoint)
        setTimeout(function () {
            btn.classList.remove('loading');
            btn.disabled = false;
            var formState = document.getElementById('forgotFormState');
            var succState = document.getElementById('forgotSuccessState');
            if (formState)  formState.style.display = 'none';
            if (succState)  succState.classList.add('visible');
            if (window.lucide) lucide.createIcons();
        }, 1200);
    };

    // Close modal on overlay click
    document.addEventListener('click', function (e) {
        var modal = document.getElementById('forgotModal');
        if (modal && e.target === modal) {
            window.closeForgotModal();
        }
    });

    // Close modal on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var modal = document.getElementById('forgotModal');
            if (modal && modal.classList.contains('open')) {
                window.closeForgotModal();
            }
            // Also close the dashboard post-job modal if present
            var postModal = document.getElementById('postModal');
            if (postModal && postModal.classList.contains('open') && typeof window.closePostModal === 'function') {
                window.closePostModal();
            }
        }
    });

    // ====== PARTICLES BACKGROUND (index, login, register) ======
    // Only initialise if the canvas exists. Idempotent.
    window.initAdzoParticles = function () {
        var canvas = document.getElementById('particles');
        if (!canvas) return;
        if (canvas._adzoInit) return;  // prevent double-init
        canvas._adzoInit = true;

        var ctx = canvas.getContext('2d');
        var particles = [];
        var w, h;

        function resize() {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        function Particle() {
            this.reset();
        }
        Particle.prototype.reset = function () {
            this.x = Math.random() * w;
            this.y = Math.random() * h;
            this.size = Math.random() * 1.5 + 0.5;
            this.speedX = (Math.random() - 0.5) * 0.3;
            this.speedY = (Math.random() - 0.5) * 0.3;
            this.opacity = Math.random() * 0.4 + 0.1;
        };
        Particle.prototype.update = function () {
            this.x += this.speedX;
            this.y += this.speedY;
            if (this.x < 0 || this.x > w || this.y < 0 || this.y > h) {
                this.reset();
            }
        };
        Particle.prototype.draw = function () {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = 'rgba(249, 115, 22, ' + this.opacity + ')';
            ctx.fill();
        };

        var count = Math.min(60, Math.floor((w * h) / 20000));
        for (var i = 0; i < count; i++) {
            particles.push(new Particle());
        }

        function animate() {
            ctx.clearRect(0, 0, w, h);
            for (var j = 0; j < particles.length; j++) {
                particles[j].update();
                particles[j].draw();
            }
            requestAnimationFrame(animate);
        }
        animate();
    };

    // Auto-init particles on DOM ready (some pages already call it inline,
    // but this is a safe fallback that does nothing if the canvas is absent).
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.initAdzoParticles);
    } else {
        window.initAdzoParticles();
    }

    // ====== GLOBAL HELPERS ======

    // Re-init Lucide icons after any DOM mutation (cheap debounce)
    var _lucideTimer;
    if (window.MutationObserver && window.lucide) {
        var obs = new MutationObserver(function () {
            clearTimeout(_lucideTimer);
            _lucideTimer = setTimeout(function () {
                try { lucide.createIcons(); } catch (e) {}
            }, 50);
        });
        document.addEventListener('DOMContentLoaded', function () {
            obs.observe(document.body, { childList: true, subtree: true });
        });
    }

    // Helpful: format INR on the client (mirrors PHP rupee_short)
    window.formatINR = function (amount) {
        amount = Number(amount) || 0;
        if (amount >= 100000) return '\u20B9' + (amount / 100000).toFixed(1) + 'L';
        if (amount >= 1000)   return '\u20B9' + (amount / 1000).toFixed(1) + 'K';
        return '\u20B9' + amount.toLocaleString('en-IN');
    };

    // Console badge (developers love easter eggs)
    if (window.console && console.log) {
        console.log(
            '%cAdzo %cOn-Demand Local Advertisement Distribution',
            'color:#f97316;font-weight:800;font-size:18px;',
            'color:#9ca3af;font-size:12px;'
        );
    }
})();
