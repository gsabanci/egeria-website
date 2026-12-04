<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
    <meta name="format-detection" content="telephone=no" />
    <meta name="google" content="notranslate" />
    <title>{{ isset($page_title) ? $page_title . ' - ' : null }}IFS ERP | Egeria Yazılım ve Danışmanlık</title>
    <meta name="description" content="IFS Türkiye Çözüm Ortağı" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title"
        content="{{ isset($shortlink_title) ? $shortlink_title : 'Egeria' }} - IFS ERP | Egeria Yazılım ve Danışmanlık" />
    <meta name="twitter:description"
        content="{{ isset($shortlink_subtitle) && !is_null($shortlink_subtitle) ? $shortlink_subtitle : 'IFS Türkiye Çözüm Ortağı' }}" />
    <meta name="twitter:url" content="{{ Request::url() }}" />
    <meta name="twitter:image"
        content="{{ isset($shortlink_image) ? $shortlink_image : asset('frontend/assets/images/sharelogo.jpeg') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="{{ isset($shortlink_title) ? $shortlink_title : 'Egeria' }} - IFS ERP | Egeria Yazılım ve Danışmanlık" />
    <meta property="og:description"
        content="{{ isset($shortlink_subtitle) && !is_null($shortlink_subtitle) ? $shortlink_subtitle : 'IFS Türkiye Çözüm Ortağı' }}" />
    <meta property="og:image"
        content="{{ isset($shortlink_image) ? $shortlink_image : asset('frontend/assets/images/sharelogo.jpeg') }}" />
    <meta property="og:url" content="{{ Request::url() }}" />
    <link rel="icon" href="{{ asset('frontend/assets/images/Egeria-Favicon.ico') }}" type="image/x-icon" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link href="{{ asset('frontend/assets/css/aos.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/scripts/owl-carousel/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/scripts/owl-carousel/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/scripts/bootstrap/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/scripts/toastr/toastr.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/slick.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/slick-theme.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/index.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/custom.css') }}" rel="stylesheet" />
    <link href="{{ asset('frontend/assets/css/motion.css') }}?v=3" rel="stylesheet" />
    <script>
        // Kaydırınca beliren öğeler ilk boyamada gizli başlasın (titreme olmasın).
        // motion.js yüklenemezse 2.5 sn sonra her şey normal görünür.
        document.documentElement.classList.add('js-motion');
        setTimeout(function () {
            if (!document.documentElement.classList.contains('motion-ready')) {
                document.documentElement.classList.remove('js-motion');
            }
        }, 2500);
    </script>
    <link href="{{ asset('frontend/assets/css/cookie-consent.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/select2.min.css') }}" rel="stylesheet" />
    <!-- <link rel="stylesheet" type="text/css" href="http://kenwheeler.github.io/slick/slick/slick-theme.css"/> -->
    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-BT5RMVK453"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-BT5RMVK453');
    </script> -->
</head>

<body>

    @include('frontend.module.global.header')

    @include('frontend.module.global.mobilemenu')

    @yield('content')

    @include('frontend.module.global.footer')
    @include('frontend.module.global.copyright')
    @include('frontend.module.global.policyModals')


    @include('frontend.module.global.gototop')

    {{-- İletişim sayfasında form zaten sayfada; ikinci kopya (aynı id'ler) basılmasın --}}
    @unless (request()->routeIs('contact'))
        @include('frontend.module.global.contactModal')
    @endunless


    <script src="{{ asset('frontend/scripts/jquery/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('frontend/scripts/lazy-load/jquery.lazy.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/slick.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/jarallax/jarallax.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/jarallax/jarallax-element.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/jquery-input-mask-phone-number.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/aos.js') }}"></script>
    <script src="{{ asset('frontend/scripts/toastr/toastr.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/lazysizes.min.js') }}" async></script>
    <script src="{{ asset('frontend/scripts/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/select2/select2.full.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/script.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/phone-format.js') }}?v=2"></script>
    <script src="{{ asset('frontend/assets/js/motion.js') }}?v=1"></script>
    <script src="{{ asset('frontend/scripts/general/vue.min.js') }}"></script>
    <script src="{{ asset('frontend/scripts/general/axios.js') }}"></script>
    <script src="{{ asset('frontend/vue/reqdemo.js') }}"></script>
    <script>
        // reCAPTCHA Site Key
        var RECAPTCHA_SITE_KEY = '{{ config("app.google_recaptcha_key") }}';
    </script>
    {{-- reCAPTCHA artık sadece bir form açıldığında / görünür olduğunda yükleniyor --}}
    <script src="{{ asset('frontend/assets/js/lazy-recaptcha.js') }}?v=1"></script>

    <script>
        $('.jarallax').jarallax({
            type: 'scroll',
        });
    </script>
    <script>
        // Onay kutusu işaretli değilse gönder butonunu kilitle (iletişim formu: check, demo formu: checkC)
        function toggleSubmitByCheckbox(checkboxId, buttonSelector) {
            var box = document.getElementById(checkboxId);
            if (!box) return;
            if (box.checked) {
                $(buttonSelector).removeAttr('disabled');
            } else {
                $(buttonSelector).attr('disabled', 'disabled');
            }
        }
        function check() { toggleSubmitByCheckbox('inputChck', '#sendForm'); }
        function checkC() { toggleSubmitByCheckbox('inputChckC', '#sendFormC'); }
    </script>
    @yield('js')
    <script>
        var demoCaptchaCallback = function (d) {
            if (d == undefined) {
                $('#recapVal').val("error").click();
            } else if (d.length != 0) {
                $('#recapVal').val("success").click();
            } else {
                $('#recapVal').val("error").click();
            }
        }

        var contactCaptchaCallback = function (d) {
            if (d == undefined) {
                $('.contactButton').attr('type', 'button');
            } else if (d.length != 0) {
                $('.contactButton').attr('type', 'submit');
            } else {
                $('.contactButton').attr('type', 'button');
            }
        }

        var careerCaptchaCallback = function (d) {
            if (d == undefined) {
                $('.contactButton').attr('type', 'button');
            } else if (d.length != 0) {
                $('.careerButton').attr('type', 'submit');
            } else {
                $('.careerButton').attr('type', 'button');
            }
        }

        var successAlert = "{{ session()->has('success') ? session('success') : '' }}";
        var errorAlert = "{{ session()->has('error') ? session('error') : '' }}";

        toastr.options = {
            closeButton: true,
            newestOnTop: true,
            positionClass: "toast-bottom-full-width",
            timeOut: 10000
        }

        if (successAlert != '') {
            toastr.success(successAlert)
        }

        if (errorAlert != '') {
            toastr.error(errorAlert)
        }
    </script>
    <script>
        window.cookieConsentConfig = {
            gaMeasurementId: "G-BT5RMVK453"
        };
    </script>

    @include('partials.cookie-consent')

    <script src="{{ asset('frontend/assets/js/cookie-consent.js') }}"></script>
</body>

</html>