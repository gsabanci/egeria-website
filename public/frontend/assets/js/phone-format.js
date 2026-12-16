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

    // Yalnızca "0" ya da "00" yazıldıysa henüz karar verme: 0532... (yerel) mi 00359... (uluslararası) mı belli değil
    if (raw.charAt(0) !== '+' && (digits === '0' || digits === '00')) return digits;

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

  /** Biçimlendirilmiş metinde, baştan n. rakamın hemen arkasındaki konum */
  function caretAfterDigits(value, n) {
    if (n <= 0) return value.charAt(0) === '+' ? 1 : 0;
    var seen = 0;
    for (var i = 0; i < value.length; i++) {
      if (/\d/.test(value.charAt(i)) && ++seen === n) return i + 1;
    }
    return value.length;
  }

  function setCaret(input, pos) {
    try { input.setSelectionRange(pos, pos); } catch (e) { /* bazı input türleri desteklemez */ }
  }

  // Boşluk/parantez gibi biçim işaretlerinin arkasından silinince işaret biçimlendirmede geri geldiği için
  // tuş "çalışmıyor" gibi görünüyordu: bu durumda imlecin solundaki/sağındaki ilk rakam silinir.
  $(document).on('keydown', SELECTOR, function (e) {
    if (e.key !== 'Backspace' && e.key !== 'Delete') return;
    var v = this.value, s = this.selectionStart, end = this.selectionEnd;
    if (s === null || s !== end) return;
    var j;
    if (e.key === 'Backspace') {
      if (s === 0 || /\d/.test(v.charAt(s - 1))) return;
      for (j = s - 1; j >= 0 && !/\d/.test(v.charAt(j)); j--);
    } else {
      if (s >= v.length || /\d/.test(v.charAt(s))) return;
      for (j = s; j < v.length && !/\d/.test(v.charAt(j)); j++);
      if (j >= v.length) return;
    }
    if (j < 0) return;
    e.preventDefault();
    this.value = v.slice(0, j) + v.slice(j + 1);
    setCaret(this, j);
    $(this).trigger({ type: 'input', deleting: true });
  });

  $(document).on('input', SELECTOR, function (e) {
    var code = defaultCodeFor(this);
    var typed = this.value;
    var inputType = (e.originalEvent && e.originalEvent.inputType) || '';
    var deleting = e.deleting || inputType.indexOf('delete') === 0;

    // İmleçten önceki rakam sayısı: biçimlendirmeden sonra imleç aynı rakamın arkasına konur
    var caret = this.selectionStart === null ? typed.length : this.selectionStart;
    var typedDigits = typed.replace(/\D/g, '');
    var digitsBefore = typed.slice(0, caret).replace(/\D/g, '').length;

    var formatted = format(typed, code);
    var formattedDigits = formatted.replace(/\D/g, '');

    // Silerken yalnızca ülke kodu (veya bir parçası: +9, +90, +35...) kaldıysa alanı tamamen temizle
    if (deleting && formatted.charAt(0) === '+' &&
        ('90'.indexOf(formattedDigits) === 0 || '359'.indexOf(formattedDigits) === 0)) {
      formatted = '';
      formattedDigits = '';
    }

    if (formatted !== this.value) {
      this.value = formatted;
      // Başa eklenen/çıkarılan ülke kodu kadar kaydır: 0532 -> +90 532 (+1), 532 -> +90 532 (+2), 00359 -> +359 (-2)
      var shift = 0;
      if (digitsBefore > 0 && typed.trim().charAt(0) !== '+') {
        if (typedDigits.indexOf('00') === 0) shift = -2;
        else if (typedDigits.charAt(0) === '0') shift = code.length - 1;
        else if (!startsWithKnownCode(typedDigits)) shift = code.length;
      }
      if (document.activeElement === this) {
        setCaret(this, caretAfterDigits(formatted, Math.min(digitsBefore + shift, formattedDigits.length)));
      }
    }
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
