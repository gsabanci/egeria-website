<div class="c-copyright">
    <div class="container">
        <div class="c-copyright__row">
            <div class="c-copyright__left">
                @foreach($policies as $pol)
                    <a href="{{ route('policy_detail', ['slug' => $pol->slug]) }}">{{ $pol->title }}</a>
                @endforeach
            </div>
            <div class="c-copyright__right">
                @foreach ($socials as $s)
                    <a href="{{ $s->link }}" target="_blank" aria-label="{{($s->title)}}">
                        <svg class="c-icon__svg c-icon--sm">
                            <use xlink:href="{{ asset('frontend/assets/images/sprite.svg#' . Str::lower($s->title)) }}">
                            </use>
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
