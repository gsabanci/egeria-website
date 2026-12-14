{{--
    İlan detayı + başvuru formu.
    Formun alan adları, reCAPTCHA (jobCaptcha / careerCaptchaCallback) ve .careerButton davranışı değişmeden korunur.
--}}
@php
    $careerTitle = optional($static_texts->get('kariyer'))->value ?: 'Kariyer';
    $allOffices = optional($static_texts->get('kariyer-tum-ofisler'))->value ?: 'Tüm ofisler';
    $names = $job_detail->offices->map(function ($o) { return optional($o->office)->title; })->filter()->values();
    $where = $names->isEmpty() ? null : (($office_count > 1 && $names->count() >= $office_count) ? $allOffices : $names->implode(', '));

    // Panelden düz metin olarak girilen açıklamalar: "•" satırları listeye, büyük harfli kısa satırlar ara başlığa dönüşür
    $descHtml = (string) $job_detail->desc;
    if ($descHtml !== '' && strip_tags($descHtml) === $descHtml) {
        $html = '';
        $list = [];
        $flush = function () use (&$list, &$html) {
            if ($list) {
                $html .= '<ul>' . implode('', array_map(function ($li) { return '<li>' . e($li) . '</li>'; }, $list)) . '</ul>';
                $list = [];
            }
        };
        foreach (preg_split('/\r\n|\r|\n/', $descHtml) as $line) {
            $line = trim(preg_replace('/\s+/u', ' ', $line));
            if ($line === '') { $flush(); continue; }
            if (preg_match('/^[•\-\*·]\s*(.+)$/u', $line, $m)) { $list[] = $m[1]; continue; }
            $flush();
            $isHeading = mb_strlen($line) <= 60 && mb_strtoupper($line, 'UTF-8') === $line && preg_match('/\p{L}/u', $line);
            $html .= $isHeading ? '<h3>' . e($line) . '</h3>' : '<p>' . e($line) . '</p>';
        }
        $flush();
        $descHtml = $html;
    }
@endphp

<section class="c-page-hero c-hero c-job-hero">
    <div class="c-hero__glow c-hero__glow--1" aria-hidden="true"></div>
    <div class="c-hero__glow c-hero__glow--2" aria-hidden="true"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <nav class="c-breadcrumb" aria-label="breadcrumb" data-reveal="fade">
                    <div class="c-breadcrumb__item"><a href="/">Egeria</a> <span>/</span></div>
                    <div class="c-breadcrumb__item"><a href="{{ route('career') }}">{{ $careerTitle }}</a> <span>/</span></div>
                    <div class="c-breadcrumb__item c-breadcrumb__item--last">{{ $job_detail->title }}</div>
                </nav>
                <h1 class="c-article-hero__title" data-reveal>{{ $job_detail->title }}</h1>
                @if ($job_category || $where)
                    <div class="c-article-hero__meta" data-reveal data-reveal-delay="0.15">
                        @if ($job_category)
                            <span class="c-job-hero__chip">{{ $job_category->name }}</span>
                        @endif
                        @if ($where)
                            <span class="c-job__place">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
                                {{ $where }}
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="c-job-apply">
    <div class="container">
        <div class="c-job-apply__grid">
            <div class="c-job-apply__desc c-article__body c-prose">
                {!! $descHtml !!}
            </div>

            <aside class="c-apply-card" id="basvuru">
                <h2 class="c-apply-card__title">{{ optional($static_texts->get('basvuru-formu'))->value ?: 'Başvuru Formu' }}</h2>

                @if ($errors->any())
                    <div class="c-apply-card__alert" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('job_apply') }}" method="POST" enctype="multipart/form-data" class="c-apply-form">
                    @csrf
                    <input type="hidden" name="job_guid" value="{{ $job_detail->job_guid }}">

                    <div class="c-apply-form__row">
                        <div class="c-apply-form__field">
                            <label for="inputName">{{ optional($static_texts->get('isim'))->value }}</label>
                            <input type="text" id="inputName" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="given-name" required>
                        </div>
                        <div class="c-apply-form__field">
                            <label for="inputLastname">{{ optional($static_texts->get('soyisim'))->value }}</label>
                            <input type="text" id="inputLastname" name="surname" value="{{ old('surname') }}" maxlength="100" autocomplete="family-name" required>
                        </div>
                    </div>
                    <div class="c-apply-form__field">
                        <label for="inputEmail">{{ optional($static_texts->get('e-posta'))->value }}</label>
                        <input type="email" id="inputEmail" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" required>
                    </div>
                    <div class="c-apply-form__field">
                        <label for="inputPhone">{{ optional($static_texts->get('telefon'))->value }}</label>
                        <input type="tel" id="inputPhone" class="phone" name="phone" value="{{ old('phone') }}" maxlength="20" autocomplete="tel" required>
                    </div>
                    <div class="c-apply-form__field">
                        <label for="resume">CV <small>(PDF, DOC, DOCX · max 10 MB)</small></label>
                        <label class="c-apply-file" data-empty="PDF / DOC / DOCX">
                            <input type="file" id="resume" name="cv" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required
                                onchange="this.closest('.c-apply-file').querySelector('[data-file-name]').textContent = this.files.length ? this.files[0].name : this.closest('.c-apply-file').dataset.empty">
                            <span class="c-apply-file__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4M7 9l5-5 5 5" /><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" /></svg>
                            </span>
                            <span class="c-apply-file__name" data-file-name>PDF / DOC / DOCX</span>
                        </label>
                    </div>

                    <div class="c-apply-form__check">
                        <input type="checkbox" id="inputChck" checked required>
                        <label for="inputChck">
                            {!! \App\Support\PolicyText::render(optional($static_texts->get('gizlilik-metni'))->value, $policies) !!}
                        </label>
                    </div>
                    <div class="c-apply-form__captcha">
                        <div id="jobCaptcha" data-expired-callback="careerCaptchaCallback" data-callback="careerCaptchaCallback" class="g-recaptcha"></div>
                    </div>
                    <button type="button" class="c-career-btn c-career-btn--block careerButton">
                        {{ optional($static_texts->get('formu-gonder'))->value ?: 'Gönder' }}
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                    </button>
                </form>
            </aside>
        </div>
    </div>
</section>
