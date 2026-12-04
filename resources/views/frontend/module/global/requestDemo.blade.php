<div class="modal fade" id="modalComponent" tabindex="-1" role="dialog" aria-labelledby="modalComponent"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl c-modal" role="document">
        <div class="modal-content c-modal__content">
            <div class="modal-header c-modal__header">
                <div class="c-modal__close" data-dismiss="modal" aria-label="Close">
                    <svg class="c-icon__svg c-icon--sm">
                        <use xlink:href="{{ asset('frontend/assets/images/sprite.svg#close') }}"></use>
                    </svg>
                    <span>{{ optional($static_texts->get('kapat'))->value }}</span>
                </div>
            </div>
            <div class="modal-body c-modal__body">
                <div class="row">
                    <div class="col-lg-6">
                        <div id="recap">
                            <div class="c-title">
                                <h4 class="c-title__heading c-title__heading--medium">
                                    {{ optional($static_texts->get('demo-talep-et'))->value }}
                                </h4>
                            </div>
                            <div class="alert alert-success" role="alert" v-if="hasAlert && alertType == 'success'">
                                @{{ alertMsg }}
                            </div>
                            <div class="alert alert-danger" role="alert" v-if="hasAlert && alertType == 'error'">
                                @{{ alertMsg }}
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="c-input__label"
                                        for="demoInputName">{{ optional($static_texts->get('isim'))->value }}</label>
                                    <input type="text" class="form-control c-input" name="name" id="demoInputName"
                                        @keyup="setName($event)" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="c-input__label"
                                        for="demoInputLastname">{{ optional($static_texts->get('soyisim'))->value }}</label>
                                    <input type="text" class="form-control c-input" name="surname" id="demoInputLastname"
                                        @keyup="setSurname($event)" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="c-input__label"
                                    for="inputPhone">{{ optional($static_texts->get('telefon'))->value }}</label>
                                <input type="tel" class="form-control c-input phone" maxlength="20" name="phone"
                                    @keyup="setPhone($event)" required>
                            </div>
                            <div class="form-group">
                                <label class="c-input__label"
                                    for="demoInputEmail">{{ optional($static_texts->get('e-posta'))->value }}</label>
                                <input type="email" class="form-control c-input" id="demoInputEmail" name="email"
                                    @keyup="setMail($event)" required>
                            </div>

                            <div class="form-group">
                                <label class="c-input__label"
                                    for="demoInputMsg">{{ optional($static_texts->get('mesaj'))->value }}</label>
                                <textarea type="tel" class="form-control c-input c-input--textarea" id="demoInputMsg"
                                    name="msg" @keyup="setMsg($event)" required></textarea>
                            </div>

                            <div class="form-group  u-mg-y-20">
                                <input type="checkbox" class="c-checkbox" onclick="checkC()" id="inputChckC"
                                    @click="setCheckbox($event)" checked required>
                                <label class="c-input__label" for="inputChckC">
                                    {!! \App\Support\PolicyText::render(optional($static_texts->get('gizlilik-metni'))->value, $policies) !!}
                                </label>
                            </div>
                            <div class="form-group u-mg-b-20">
                                <input type="hidden" id="recapVal" @click="setRecaptcha($event)" value="error">
                                <div class="g-recaptcha mbl" data-expired-callback="demoCaptchaCallback"
                                    data-callback="demoCaptchaCallback" id="demoReq"></div>
                            </div>
                            <button type="button" id="sendFormC"
                                class="c-button c-button--elevate-primary c-button--sm-w c-button--sm demoReqButton"
                                @click="submitRequestForm()">
                                {{ optional($static_texts->get('formu-gonder'))->value }}
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="c-modal__right">
                            <img class="lazyload" data-src="{{ asset('frontend/assets/images/about-us-img.png') }}"
                                alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>