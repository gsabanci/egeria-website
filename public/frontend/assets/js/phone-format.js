/**
 * Ülkeye duyarlı telefon biçimlendirici (site ve admin paneli ortak kullanır).
 *
 *   +90  -> +90 (532) 123 45 67      (Türkiye, 10 haneli ulusal numara)
 *   +359 -> +359 87 694 7755         (Bulgaristan, mobil / bölge kodlu)
 *           +359 2 123 4567          (Bulgaristan, Sofya sabit hat)
 *   diğer -> +<ülke kodu ve numara>  (en fazla 15 hane, E.164)
 *
 * Kullanıcı "+" ile başlamazsa varsayılan ülke kodu eklenir. Varsayılan kod sırasıyla:
 *   1) aynı formdaki <select name="lang_code"> değeri (bg -> 359)
 *   2) inputtaki data-default-country="359" özniteliği
 *   3) sayfanın <html lang> değeri (bg -> 359)
 *   4) 90
 * Başında 0 olan yerel numaralar (0532..., 0887...) varsayılan ülke koduna çevrilir.
 */
(function (window, $) {
  'use strict';

  var LANG_TO_CODE = { tr: '90', bg: '359' };
  var KNOWN_CODES = ['359', '90'];

  function groupDigits(digits, sizes) {
    var parts = [];
    var i = 0;
    for (var g = 0; g < sizes.length && i < digits.length; g++) {
      parts.push(digits.slice(i, i + sizes[g]));
      i += sizes[g];
    }
    return parts;
  }

  function formatTR(national) {
    national = national.slice(0, 10);
    if (!national) return '+90';
    var p = groupDigits(national, [3, 3, 2, 2]);
    var out = '+90 (' + p[0];
    if (p.length > 1) out += ') ' + p.slice(1).join(' ');
    return out;
  }

  function formatBG(national) {
    if (!national) return '+359';
    // Sofya sabit hatları "2" ile başlar ve 8 hanedir; diğerleri (mobil vb.) 9 hane
    var sizes = national.charAt(0) === '2' ? [1, 3, 4] : [2, 3, 4];
    national = national.slice(0, sizes[0] + sizes[1] + sizes[2]);
    return '+359 ' + groupDigits(national, sizes).join(' ');
  }

  function format(raw, defaultCode) {
    raw = (raw || '').trim();
    var digits = raw.replace(/\D/g, '');
    if (!digits) return raw.charAt(0) === '+' ? '+' : '';

    defaultCode = defaultCode || '90';

    if (raw.charAt(0) !== '+') {
      if (digits.indexOf('00') === 0) {
        digits = digits.slice(2);                       // 00359... -> 359...
      } else if (digits.charAt(0) === '0') {
        digits = defaultCode + digits.slice(1);         // 0532... -> 90532...
      } else if (!startsWithKnownCode(digits)) {
        digits = defaultCode + digits;                  // 532... -> 90532...
      }
    }

    if (digits.indexOf('90') === 0) return formatTR(digits.slice(2));
    if (digits.indexOf('359') === 0) return formatBG(digits.slice(3));
    return '+' + digits.slice(0, 15);
  }

  function startsWithKnownCode(digits) {
    for (var i = 0; i < KNOWN_CODES.length; i++) {
      if (digits.indexOf(KNOWN_CODES[i]) === 0) return true;
    }
    return false;
  }

  /** "tel:" bağlantısı için sadece rakam ve baştaki + işaretini bırakır */
  function toTel(formatted) {
    var d = (formatted || '').replace(/[^\d+]/g, '');
    return d.charAt(0) === '+' ? d : '+90' + d.replace(/^0/, '');
  }

  function defaultCodeFor(input) {
    var $input = $(input);
    var langSelect = $input.closest('form').find('select[name="lang_code"]').val();
    if (langSelect && LANG_TO_CODE[langSelect]) return LANG_TO_CODE[langSelect];

    var explicit = $input.data('default-country');
    if (explicit) return String(explicit).replace(/\D/g, '');

    var pageLang = (document.documentElement.lang || '').slice(0, 2).toLowerCase();
    return LANG_TO_CODE[pageLang] || '90';
  }

  function placeholderFor(code) {
    return code === '359' ? '+359 XX XXX XXXX' : code === '90' ? '+90 (5XX) XXX XX XX' : '+' + code + ' ...';
  }

  function applyPlaceholder(input) {
    if (input.getAttribute('data-phone-placeholder') === 'off') return;
    input.setAttribute('placeholder', placeholderFor(defaultCodeFor(input)));
  }

  var SELECTOR = 'input.phone, input.js-phone';

  $(document).on('input', SELECTOR, function () {
    var code = defaultCodeFor(this);
    var typed = this.value;
    var formatted = format(typed, code);
    if (formatted !== this.value) this.value = formatted;
    this.setAttribute('data-applied-code', code);
    // Dil değişince kesilen hane kaybolmasın: yazılan ulusal numarayı (baştaki 0 olmadan) sakla
    var digits = typed.replace(/\D/g, '');
    if (typed.trim().charAt(0) !== '+' && digits.indexOf('00') !== 0) {
      this.setAttribute('data-national', digits.replace(/^0/, '').replace(new RegExp('^' + code), ''));
    } else {
      this.removeAttribute('data-national');
    }
  });

  // Ofis dili değişince (admin) yer tutucu güncellenir; numara önceki dilin koduyla
  // otomatik biçimlendirildiyse yeni ülke koduna taşınır: +90 87 ... -> +359 87 ...
  $(document).on('change', 'select[name="lang_code"]', function () {
    $(this).closest('form').find(SELECTOR).each(function () {
      var oldCode = this.getAttribute('data-applied-code') || '';
      var newCode = defaultCodeFor(this);
      applyPlaceholder(this);
      var digits = (this.value || '').replace(/\D/g, '');
      if (oldCode && oldCode !== newCode && digits.indexOf(oldCode) === 0) {
        var national = this.getAttribute('data-national') || digits.slice(oldCode.length);
        this.value = format('+' + newCode + national, newCode);
      }
      this.setAttribute('data-applied-code', newCode);
    });
  });

  $(function () {
    $(SELECTOR).each(function () {
      applyPlaceholder(this);
      if (this.value) this.value = format(this.value, defaultCodeFor(this));
    });
  });

  window.EgeriaPhone = { format: format, toTel: toTel };
})(window, jQuery);
