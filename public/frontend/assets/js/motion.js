/**
 * Egeria — hareket katmanı (stiller: public/frontend/assets/css/motion.css)
 *
 *   [data-reveal]        görünür alana girince belirir (fade | left | right | zoom; varsayılan: aşağıdan)
 *   [data-reveal-delay]  saniye cinsinden gecikme (ör. 0.15)
 *   [data-count]         "100+" gibi değeri görünür olunca 0'dan sayar
 *   [data-split]         başlığı kelimelere böler, kelimeler sırayla belirir
 *   .c-marquee           referans şeridi: yaklaşınca logolar yüklenir
 *
 * <html> üzerindeki "js-motion" sınıfı <head> içinde erkenden eklenir (titreme olmasın diye).
 * "Hareketi azalt" tercihi olan kullanıcılarda her şey anında son hâliyle gösterilir.
 */
(function (window, document) {
    'use strict';

    var root = document.documentElement;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasObserver = 'IntersectionObserver' in window;

    root.classList.add('js-motion');

    function onVisible(elements, callback, options) {
        if (!elements.length) return;
        if (!hasObserver) {
            elements.forEach(callback);
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    io.unobserve(entry.target);
                    callback(entry.target);
                }
            });
        }, options || { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });
        elements.forEach(function (el) { io.observe(el); });
    }

    function all(selector) {
        return Array.prototype.slice.call(document.querySelectorAll(selector));
    }

    /* ---- Kaydırınca belirme ---- */
    function initReveal() {
        var items = all('[data-reveal]');
        items.forEach(function (el) {
            var delay = el.getAttribute('data-reveal-delay');
            if (delay) el.style.setProperty('--reveal-delay', delay + 's');
        });
        if (reduceMotion) {
            items.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }
        onVisible(items, function (el) { el.classList.add('is-visible'); });
    }

    /* ---- Sayaçlar ---- */
    function animateCount(el) {
        var text = (el.getAttribute('data-count') || el.textContent).trim();
        var match = text.match(/^(\D*)(\d+)(\D*)$/); // yalnızca düz tam sayılar sayılır ("1.000" gibi değerler olduğu gibi kalır)
        if (!match || reduceMotion) {
            el.textContent = text;
            return;
        }
        var prefix = match[1], target = parseInt(match[2], 10), suffix = match[3];
        var duration = 1600, start = null;

        function frame(now) {
            if (start === null) start = now;
            var progress = Math.min((now - start) / duration, 1);
            var eased = progress === 1 ? 1 : 1 - Math.pow(2, -10 * progress); // easeOutExpo
            el.textContent = prefix + Math.round(target * eased) + suffix;
            if (progress < 1) window.requestAnimationFrame(frame);
        }
        el.textContent = prefix + '0' + suffix;
        window.requestAnimationFrame(frame);
    }

    function initCounters() {
        onVisible(all('[data-count]'), animateCount, { threshold: 0.5 });
    }

    /* ---- Başlığı kelimelere böl ---- */
    function initSplit() {
        all('[data-split]').forEach(function (el) {
            var words = el.textContent.trim().split(/\s+/);
            if (!words.length || reduceMotion) return;
            el.setAttribute('aria-label', words.join(' '));
            el.textContent = '';
            words.forEach(function (word, i) {
                var span = document.createElement('span');
                span.className = 'c-hero__word';
                span.setAttribute('aria-hidden', 'true');
                span.style.setProperty('--i', i);
                span.textContent = word;
                el.appendChild(span);
                if (i < words.length - 1) el.appendChild(document.createTextNode(' '));
            });
        });
    }

    /* ---- Referans şeridi: yaklaşınca tüm logoları yükle ---- */
    function initMarquee() {
        onVisible(all('.c-marquee'), function (marquee) {
            Array.prototype.forEach.call(marquee.querySelectorAll('img[loading="lazy"]'), function (img) {
                img.loading = 'eager';
            });
        }, { rootMargin: '600px 0px' });
    }

    /* ---- Menü: kaydırma durumu ve hero altına uzanma ---- */
    function initNavbar() {
        var body = document.body;
        if (document.querySelector('.c-hero')) {
            body.classList.add('has-hero');
            var syncOffset = function () {
                root.style.setProperty('--body-offset', window.getComputedStyle(body).paddingTop);
            };
            syncOffset();
            window.addEventListener('resize', syncOffset, { passive: true });
        }

        var ticking = false;
        var update = function () {
            body.classList.toggle('is-scrolled', window.scrollY > 12);
            ticking = false;
        };
        window.addEventListener('scroll', function () {
            if (!ticking) {
                ticking = true;
                window.requestAnimationFrame(update);
            }
        }, { passive: true });
        update();
    }

    function init() {
        root.classList.add('motion-ready');
        initSplit();
        initNavbar();
        initReveal();
        initCounters();
        initMarquee();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})(window, document);
