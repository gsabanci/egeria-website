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
        if (document.querySelector('.c-hero, .c-page-hero')) {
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

    /* ---- Yetenekler slaytı ([data-fslider]) ---- */
    function initFeatureSliders() {
        all('[data-fslider]').forEach(function (root) {
            var slides = Array.prototype.slice.call(root.querySelectorAll('.c-fslider__slide'));
            var dots = Array.prototype.slice.call(root.querySelectorAll('[data-fslider-dot]'));
            if (slides.length < 2) return;
            var interval = 6000, current = 0, timer = null;
            var paused = reduceMotion;
            root.style.setProperty('--fslider-interval', interval / 1000 + 's');
            if (paused) root.classList.add('is-paused');

            function show(i) {
                current = (i + slides.length) % slides.length;
                slides.forEach(function (s, k) {
                    var on = k === current;
                    s.classList.toggle('is-active', on);
                    s.setAttribute('aria-hidden', on ? 'false' : 'true');
                    Array.prototype.forEach.call(s.querySelectorAll('a'), function (a) { a.tabIndex = on ? 0 : -1; });
                });
                dots.forEach(function (d, k) {
                    d.classList.remove('is-active');
                    if (k === current) { void d.offsetWidth; d.classList.add('is-active'); } // dolum animasyonu baştan
                    d.setAttribute('aria-current', k === current ? 'true' : 'false');
                });
                restart();
            }
            function restart() {
                window.clearTimeout(timer);
                if (!paused) timer = window.setTimeout(function () { show(current + 1); }, interval);
            }
            function setPaused(p) {
                paused = p;
                root.classList.toggle('is-paused', p);
                restart();
                if (!p) show(current);
            }

            dots.forEach(function (d, k) { d.addEventListener('click', function () { show(k); }); });
            var prev = root.querySelector('[data-fslider-prev]'), next = root.querySelector('[data-fslider-next]');
            var play = root.querySelector('[data-fslider-play]');
            if (prev) prev.addEventListener('click', function () { show(current - 1); });
            if (next) next.addEventListener('click', function () { show(current + 1); });
            if (play) play.addEventListener('click', function () { setPaused(!paused); });

            // kaydırma (dokunmatik)
            var startX = null;
            root.addEventListener('touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
            root.addEventListener('touchend', function (e) {
                if (startX === null) return;
                var dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 45) show(current + (dx < 0 ? 1 : -1));
                startX = null;
            });

            // ekranda değilken dönmesin
            if (hasObserver) {
                new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) { if (!paused) show(current); } else { window.clearTimeout(timer); }
                    });
                }, { threshold: 0.25 }).observe(root);
            } else {
                restart();
            }
        });
    }

    /* ---- "Nasıl çalışır?" katman şeması: tıklanan katmanın açıklaması; görünürken kendiliğinden döner ---- */
    function initHowDiagrams() {
        all('[data-how]').forEach(function (section) {
            var layers = Array.prototype.slice.call(section.querySelectorAll('[data-how-layer]'));
            var panels = Array.prototype.slice.call(section.querySelectorAll('[data-how-panel]'));
            var bars = Array.prototype.slice.call(section.querySelectorAll('[data-how-bar]'));
            if (layers.length < 2) return;
            var interval = 6000, current = 0, timer = null, inView = false;
            var auto = !reduceMotion; // kullanıcı bir katmana tıklayınca otomatik geçiş durur
            section.style.setProperty('--how-dur', interval / 1000 + 's');

            function show(i) {
                current = (i + layers.length) % layers.length;
                layers.forEach(function (l, k) {
                    l.classList.toggle('is-active', k === current);
                    l.setAttribute('aria-pressed', k === current ? 'true' : 'false');
                });
                panels.forEach(function (p, k) {
                    var on = k === current;
                    p.classList.toggle('is-active', on);
                    p.hidden = !on;
                });
                bars.forEach(function (b, k) {
                    b.classList.remove('is-active');
                    if (k === current) { void b.offsetWidth; b.classList.add('is-active'); } // dolum baştan
                });
                schedule();
            }
            function schedule() {
                window.clearTimeout(timer);
                section.classList.toggle('is-playing', auto && inView);
                if (auto && inView) timer = window.setTimeout(function () { show(current + 1); }, interval);
            }

            layers.forEach(function (l, k) {
                l.addEventListener('click', function () { auto = false; show(k); });
            });

            if (hasObserver && auto) {
                new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        var was = inView;
                        inView = en.isIntersecting;
                        if (inView && !was) show(current); else if (!inView) schedule();
                    });
                }, { threshold: 0.35 }).observe(section);
            }
        });
    }

    // Haber detayındaki "bağlantıyı kopyala" butonu
    function initCopyLinks() {
        document.querySelectorAll('[data-copy-link]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = btn.getAttribute('data-copy-link');
                var done = function () {
                    btn.classList.add('is-copied');
                    btn.setAttribute('data-tip', btn.getAttribute('data-copied-label') || 'OK');
                    setTimeout(function () {
                        btn.classList.remove('is-copied');
                        btn.removeAttribute('data-tip');
                    }, 1800);
                };
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url).then(done, function () { window.prompt('', url); });
                } else {
                    window.prompt('', url);
                }
            });
        });
    }

    // Logo duvarı: logo dosyalarının etrafındaki boş alanı kırpar ve
    // logoları görsel ağırlıkları eşit olacak şekilde ölçekler (geniş logo daha alçak, kare logo daha yüksek).
    function initLogoWall() {
        var imgs = document.querySelectorAll('[data-logo-fit] img');
        if (!imgs.length) return;

        function fit(img) {
            if (img.dataset.fitted) return;
            img.dataset.fitted = '1';
            var w = img.naturalWidth, h = img.naturalHeight;
            if (!w || !h) return;
            var box = { x: 0, y: 0, w: w, h: h };
            try {
                var scale = Math.min(1, 600 / Math.max(w, h));
                var cw = Math.max(1, Math.round(w * scale)), ch = Math.max(1, Math.round(h * scale));
                var c = document.createElement('canvas');
                c.width = cw; c.height = ch;
                var ctx = c.getContext('2d');
                ctx.drawImage(img, 0, 0, cw, ch);
                var d = ctx.getImageData(0, 0, cw, ch).data;
                var minX = cw, minY = ch, maxX = -1, maxY = -1;
                for (var y = 0; y < ch; y++) {
                    for (var x = 0; x < cw; x++) {
                        var i = (y * cw + x) * 4;
                        // saydam ya da beyaza çok yakın pikseller boşluk sayılır
                        if (d[i + 3] > 24 && (d[i] < 235 || d[i + 1] < 235 || d[i + 2] < 235)) {
                            if (x < minX) minX = x;
                            if (x > maxX) maxX = x;
                            if (y < minY) minY = y;
                            if (y > maxY) maxY = y;
                        }
                    }
                }
                if (maxX >= minX && maxY >= minY) {
                    box = { x: minX / scale, y: minY / scale, w: (maxX - minX + 1) / scale, h: (maxY - minY + 1) / scale };
                    var out = document.createElement('canvas');
                    out.width = Math.round(box.w); out.height = Math.round(box.h);
                    out.getContext('2d').drawImage(img, box.x, box.y, box.w, box.h, 0, 0, out.width, out.height);
                    img.src = out.toDataURL('image/png');
                }
            } catch (e) { /* farklı kaynaktan gelen görsel: kırpmadan devam */ }

            // eşit görsel alan: hedef alan ~ 150x52 piksel, sınırlar içinde
            var ratio = box.w / box.h;
            var area = 150 * 52;
            var hh = Math.sqrt(area / ratio);
            var ww = hh * ratio;
            var maxW = 170, maxH = 70;
            var k = Math.min(1, maxW / ww, maxH / hh);
            img.style.width = Math.round(ww * k) + 'px';
            img.style.height = Math.round(hh * k) + 'px';
            img.classList.add('is-fitted');
        }

        imgs.forEach(function (img) {
            if (img.complete && img.naturalWidth) fit(img);
            else img.addEventListener('load', function () { fit(img); }, { once: true });
        });
    }

    function init() {
        root.classList.add('motion-ready');
        initSplit();
        initNavbar();
        initReveal();
        initCounters();
        initMarquee();
        initFeatureSliders();
        initHowDiagrams();
        initCopyLinks();
        initLogoWall();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})(window, document);
