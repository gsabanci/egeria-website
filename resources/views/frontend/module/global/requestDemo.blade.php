@php
    $dt = function ($key, $fallback) use ($static_texts) {
        return trim(strip_tags((string) optional($static_texts->get($key))->value)) ?: $fallback;
    };
@endphp
<div class="modal fade c-demo" id="modalComponent" tabindex="-1" role="dialog" aria-labelledby="demoTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl c-demo__dialog" role="document">
        <div class="modal-content c-demo__content">
            <button type="button" class="c-demo__close" data-dismiss="modal" aria-label="{{ $dt('kapat', 'Kapat') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
            </button>
            <div class="c-demo__grid">
                <div class="c-demo__form">
                    <h2 class="c-demo__title" id="demoTitle">{{ $dt('demo-talep-et', 'Demo Talep Et') }}</h2>
                    <p class="c-demo__lead">{{ $dt('demo-aciklama', 'Bilgilerinizi bırakın, ekibimiz demo için sizinle iletişime geçsin.') }}</p>

                    <form id="demoForm" class="c-apply-form" novalidate
                        data-url="{{ route('send_req') }}"
                        data-msg-fields="{{ $dt('demo-hata-alanlar', 'Lütfen tüm alanları doldurun.') }}"
                        data-msg-email="{{ $dt('demo-hata-eposta', 'Lütfen geçerli bir e-posta adresi girin.') }}"
                        data-msg-consent="{{ $dt('demo-hata-onay', 'Devam etmek için aydınlatma metnini onaylayın.') }}"
                        data-msg-captcha="{{ $dt('demo-hata-robot', 'Lütfen “Ben robot değilim” kutusunu işaretleyin.') }}"
                        data-msg-error="{{ $dt('demo-hata-genel', 'İşlem sırasında bir sorun oluştu. Lütfen daha sonra tekrar deneyin.') }}">
                        <div class="c-demo__alert" role="alert" aria-live="polite" hidden></div>

                        <div class="c-apply-form__row">
                            <div class="c-apply-form__field">
                                <label for="demoInputName">{{ $dt('isim', 'İsim') }}</label>
                                <input type="text" id="demoInputName" name="name" maxlength="100" autocomplete="given-name" required>
                            </div>
                            <div class="c-apply-form__field">
                                <label for="demoInputLastname">{{ $dt('soyisim', 'Soyisim') }}</label>
                                <input type="text" id="demoInputLastname" name="surname" maxlength="100" autocomplete="family-name" required>
                            </div>
                        </div>
                        <div class="c-apply-form__row">
                            <div class="c-apply-form__field">
                                <label for="demoInputEmail">{{ $dt('e-posta', 'E-posta') }}</label>
                                <input type="email" id="demoInputEmail" name="email" maxlength="150" autocomplete="email" required>
                            </div>
                            <div class="c-apply-form__field">
                                <label for="demoInputPhone">{{ $dt('telefon', 'Telefon') }}</label>
                                <input type="tel" id="demoInputPhone" class="phone" name="phone" maxlength="20" autocomplete="tel" required>
                            </div>
                        </div>
                        <div class="c-apply-form__field">
                            <label for="demoInputMsg">{{ $dt('mesaj', 'Mesaj') }}</label>
                            <textarea id="demoInputMsg" name="msg" rows="4" maxlength="5000" required></textarea>
                        </div>

                        <div class="c-apply-form__check">
                            <input type="checkbox" id="inputChckC" onclick="checkC()" checked required>
                            <label for="inputChckC">
                                {!! \App\Support\PolicyText::render(optional($static_texts->get('gizlilik-metni'))->value, $policies) !!}
                            </label>
                        </div>
                        <div class="c-apply-form__captcha">
                            <div class="g-recaptcha" id="demoReq" data-theme="dark"></div>
                        </div>
                        <button type="submit" id="sendFormC" class="c-career-btn c-career-btn--block demoReqButton">
                            {{ $dt('formu-gonder', 'Gönder') }}
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </button>
                    </form>
                </div>

                <aside class="c-demo__panel" aria-hidden="true">
                    <div class="c-demo__lines"></div>
                    <div class="c-demo__emblem">
                        <span class="c-demo__ring c-demo__ring--3"></span>
                        <span class="c-demo__ring c-demo__ring--2"></span>
                        <span class="c-demo__ring c-demo__ring--1"></span>
                        <img src="{{ asset('frontend/assets/images/ifs-specialized-partner.png') }}" alt="" width="150" height="150" loading="lazy">
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
