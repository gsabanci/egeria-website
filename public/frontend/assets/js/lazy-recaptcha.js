/**
 * reCAPTCHA'yı yalnızca gerektiğinde yükler (her sayfada ~400 KB Google betiği indirilmesin diye).
 *
 * Yükleme tetikleyicileri:
 *   - .g-recaptcha içeren bir modal açıldığında (demo talebi, iletişim popup'ı)
 *   - sayfa içindeki bir .g-recaptcha görünür alana yaklaştığında (iletişim / başvuru sayfaları)
 *   - .g-recaptcha içeren bir formdaki alana odaklanıldığında
 * Widget ayarları (data-callback, data-expired-callback) elementin kendi özniteliklerinden okunur.
 */
(function (window, document, $) {
  'use strict';

  var siteKey = window.RECAPTCHA_SITE_KEY;
  var state = 'idle'; // idle | loading | ready
  var queue = [];

  function renderNow(el) {
    if (!el || el.getAttribute('data-rendered') === '1') return;
    el.setAttribute('data-rendered', '1');
    // Koyu zeminli formlar data-theme="dark" ile koyu kutucuk kullanır
    var id = window.grecaptcha.render(el, { sitekey: siteKey, theme: el.getAttribute('data-theme') === 'dark' ? 'dark' : 'light' });
    el.setAttribute('data-widget-id', id); // formlar yanıtı/sıfırlamayı bu kimlikle yapar
  }

  function ensure(el) {
    if (!siteKey) {
      if (window.console) console.warn('reCAPTCHA Site Key not configured');
      return;
    }
    if (state === 'ready') return renderNow(el);
    queue.push(el);
    if (state === 'loading') return;
    state = 'loading';
    var s = document.createElement('script');
    s.src = 'https://www.google.com/recaptcha/api.js?onload=egeriaRecaptchaReady&render=explicit';
    s.async = true;
    s.defer = true;
    document.head.appendChild(s);
  }

  window.egeriaRecaptchaReady = function () {
    state = 'ready';
    var pending = queue;
    queue = [];
    pending.forEach(renderNow);
  };

  function ensureWithin(root) {
    $(root).find('.g-recaptcha').each(function () { ensure(this); });
  }

  // Modal açılınca içindeki widget'ı yükle
  $(document).on('show.bs.modal', '.modal', function () { ensureWithin(this); });

  // Forma odaklanınca (klavye ile gelenler için)
  $(document).on('focusin', 'form', function () { ensureWithin(this); });

  $(function () {
    var inline = $('.g-recaptcha').filter(function () { return !$(this).closest('.modal').length; }).get();
    if (!inline.length) return;
    if (!('IntersectionObserver' in window)) { inline.forEach(ensure); return; }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { io.unobserve(e.target); ensure(e.target); }
      });
    }, { rootMargin: '600px 0px' });
    inline.forEach(function (el) { io.observe(el); });
  });
})(window, document, jQuery);
