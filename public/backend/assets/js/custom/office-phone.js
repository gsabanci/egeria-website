/**
 * Ofis formu: önce ülke seçilir; şehir listesi o ülkeye göre süzülür,
 * telefon ön eki otomatik gelir ve kullanıcı sadece numarayı yazar.
 *   <select class="js-city"> seçeneklerinde data-country="BG" bulunur
 *   <select class="js-country"> seçeneklerinde data-dial="359" bulunur
 *   <span class="js-dial"> ön eki gösterir, <input class="js-national-phone"> ulusal numaradır
 * Gruplama kuralları app/Support/Phone.php::groupNational ile aynıdır.
 */
(function ($) {
  'use strict';

  var KEEP_LEADING_ZERO = ['IT', 'SM'];

  function maxNational(dial) {
    return dial === '90' ? 10 : dial === '359' ? 9 : 15 - dial.length;
  }

  function group(digits, sizes) {
    var parts = [], i = 0;
    for (var g = 0; g < sizes.length && i < digits.length; g++) {
      parts.push(digits.slice(i, i + sizes[g]));
      i += sizes[g];
    }
    return parts;
  }

  function groupNational(dial, n) {
    if (!n) return '';
    if (dial === '90') {
      var p = group(n, [3, 3, 2, 2]);
      // 3 hanede kapanış parantezi eklenmez; yoksa geri silerken ")" silinemez
      return '(' + p[0] + (p.length > 1 ? ') ' + p.slice(1).join(' ') : '');
    }
    if (dial === '359') return group(n, n.charAt(0) === '2' ? [1, 3, 4] : [2, 3, 4]).join(' ');
    var parts = n.match(/.{1,3}/g);
    if (parts.length > 1 && parts[parts.length - 1].length === 1) {
      parts[parts.length - 2] += parts.pop();
    }
    return parts.join(' ');
  }

  function placeholder(dial) {
    return dial === '90' ? '(5XX) XXX XX XX' : dial === '359' ? 'XX XXX XXXX' : 'Numara';
  }

  /** Alanları içeren kapsayıcı: form (geçerli HTML'de) ya da modal */
  function scope(el) {
    var $f = $(el).closest('form');
    return $f.length && $f.find('select.js-country').length ? $f : $(el).closest('.modal');
  }

  function parts($form) {
    var $select = $form.find('select.js-country');
    var $opt = $select.find('option:selected');
    return {
      $select: $select,
      iso: String($select.val() || ''),
      dial: String($opt.data('dial') || ''),
      $input: $form.find('input.js-national-phone'),
      $dial: $form.find('.js-dial')
    };
  }

  /** Yapıştırılan "+359 ..." / "00359 ..." numarasından ülkeyi bul (en uzun eşleşen kod) */
  function detectCountry($select, digits) {
    var best = null;
    $select.find('option[data-dial]').each(function () {
      var d = String($(this).data('dial'));
      if (digits.indexOf(d) === 0 && (!best || d.length > best.dial.length)) best = { iso: this.value, dial: d };
    });
    // aynı kodu paylaşan ülkelerde mevcut seçimi koru
    var current = $select.find('option:selected');
    if (best && String(current.data('dial')) === best.dial) best.iso = current.val();
    return best;
  }

  function normalize($form, fromCountryChange) {
    var f = parts($form);
    if (!f.$input.length || !f.dial) return;
    var raw = f.$input.val() || '';
    var digits = raw.replace(/\D/g, '');
    // Ülke değiştiğinde, önceki ülkenin uzunluk sınırı yüzünden kesilen haneleri geri al
    var typed = f.$input.attr('data-typed') || '';
    if (fromCountryChange && typed && typed.indexOf(digits) === 0) {
      digits = typed;
    } else if (!fromCountryChange) {
      f.$input.attr('data-typed', digits);
    }
    var international = raw.trim().charAt(0) === '+' || digits.indexOf('00') === 0;

    if (international) {
      digits = digits.replace(/^00/, '');
      var found = detectCountry(f.$select, digits);
      if (found) {
        if (found.iso !== f.iso) { f.$select.val(found.iso); f = parts($form); refreshPrefix($form); }
        digits = digits.slice(found.dial.length);
      }
    }
    if (KEEP_LEADING_ZERO.indexOf(f.iso) === -1) digits = digits.replace(/^0+/, '');
    digits = digits.slice(0, maxNational(f.dial));

    var formatted = groupNational(f.dial, digits);
    if (formatted !== raw) f.$input.val(formatted);
  }

  function refreshPrefix($form) {
    var f = parts($form);
    f.$dial.text(f.dial ? '+' + f.dial : '');
    f.$input.attr('placeholder', placeholder(f.dial));
  }

  /** Şehir listesini seçili ülkeye göre yeniden kurar; seçili şehir o ülkeye aitse korunur */
  function filterCities($form) {
    var $city = $form.find('select.js-city');
    if (!$city.length) return;
    var all = $city.data('allOptions');
    if (!all) {
      all = $city.find('option[data-country]').clone();
      $city.data('allOptions', all);
    }
    var iso = String($form.find('select.js-country').val() || '');
    var current = $city.val();
    var $matching = all.filter(function () { return $(this).attr('data-country') === iso; }).clone();

    $city.find('option[data-country]').remove();
    $city.append($matching);
    $city.val($matching.filter(function () { return this.value === current; }).length ? current : '');
    $city.prop('disabled', !$matching.length);
    $form.find('.js-city-empty').toggle(!$matching.length);
  }

  $(document).on('change', 'select.js-country', function () {
    var $form = scope(this);
    filterCities($form);
    refreshPrefix($form);
    normalize($form, true);
  });

  $(document).on('input', 'input.js-national-phone', function () {
    normalize(scope(this));
  });

  $(function () {
    $('select.js-country').each(function () {
      var $form = scope(this);
      filterCities($form);
      refreshPrefix($form);
      normalize($form);
    });
  });
})(jQuery);
