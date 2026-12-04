<!-- title -->
<section class="c-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-11 offset-lg-1">
            <div class="c-breadcrumb">
                <div class="c-breadcrumb__item">
                    <a href="/">Egeria</a> <span>/</span>
                </div>  
                <div class="c-breadcrumb__item">
                     {{ optional($static_texts->get('kurumsal'))->value }}<span>/</span> 
                </div>  
                <div class="c-breadcrumb__item c-breadcrumb__item--last">
                    {{ $corporate_detail->title }}
                </div>
            </div>
            <div class="c title">
                <h1 class="c-title__heading h2">{{ $corporate_detail->title }}</h1>
            </div>
            </div>
        </div>
    </div>
</section>