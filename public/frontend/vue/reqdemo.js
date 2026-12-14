/**
 * Demo talep formu (modal). Değerler gönderim anında alanlardan okunur
 * (tarayıcının otomatik doldurduğu / yapıştırılan bilgiler de algılansın diye).
 * reCAPTCHA yanıtı sunucuya gönderilir ve orada doğrulanır.
 */
(function ($) {
    'use strict';

    var $form = $('#demoForm');
    if (!$form.length) return;

    var $alert = $form.find('.c-demo__alert');
    var $btn = $form.find('.demoReqButton');

    function show(type, msg) {
        $alert.removeClass('is-error is-success').addClass(type === 'success' ? 'is-success' : 'is-error').text(msg).prop('hidden', false);
    }
    function hide() { $alert.prop('hidden', true).text(''); }
    function val(name) { return $.trim($form.find('[name="' + name + '"]').val() || ''); }

    function captchaWidget() {
        var el = document.getElementById('demoReq');
        return el ? el.getAttribute('data-widget-id') : null;
    }
    function captchaToken() {
        var id = captchaWidget();
        if (window.grecaptcha && id !== null) {
            try { return window.grecaptcha.getResponse(+id); } catch (e) { /* yoksay */ }
        }
        return $form.find('[name="g-recaptcha-response"]').val() || '';
    }
    function captchaReset() {
        var id = captchaWidget();
        if (window.grecaptcha && id !== null) {
            try { window.grecaptcha.reset(+id); } catch (e) { /* yoksay */ }
        }
    }

    $form.on('submit', function (e) {
        e.preventDefault();
        hide();

        var data = { name: val('name'), surname: val('surname'), phone: val('phone'), email: val('email'), msg: val('msg') };
        if (!data.name || !data.surname || !data.phone || !data.email || !data.msg) return show('error', $form.data('msg-fields'));
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) return show('error', $form.data('msg-email'));
        if (!document.getElementById('inputChckC').checked) return show('error', $form.data('msg-consent'));

        var token = captchaToken();
        if (!token) return show('error', $form.data('msg-captcha'));

        data._token = $('meta[name="csrf-token"]').attr('content');
        data['g-recaptcha-response'] = token;

        $btn.prop('disabled', true);
        $.post($form.data('url'), data)
            .done(function (res) {
                if (res && res.result == 200) {
                    show('success', res.msg);
                    $form[0].reset();
                    document.getElementById('inputChckC').checked = true;
                    captchaReset();
                    setTimeout(function () { hide(); $('#modalComponent').modal('hide'); }, 2200);
                } else {
                    show('error', (res && res.msg) || $form.data('msg-error'));
                    captchaReset();
                }
            })
            .fail(function () {
                show('error', $form.data('msg-error'));
                captchaReset();
            })
            .always(function () { $btn.prop('disabled', false); });
    });
})(jQuery);
