@extends('frontend.layouts.master')
@section('title', $page_title)

@section('content')
    @php
        $sectionLabel = optional($static_texts->get('cozumler'))->value;
        $sec = $service_detail->sections ?? [];
        // "Yenilikler" tek başına doldurulmuşsa sayfa eski düzende kalır; yeni düzen ana bölümlerle açılır
        $isRich = !empty($sec['lead']) || !empty($sec['why']) || !empty($sec['features'])
            || !empty($sec['how']) || !empty($sec['capabilities']);
    @endphp

    @if ($isRich)
        {{-- Yeni bölümlü düzen (içerik: services.sections) --}}
        @include('frontend.module.detail.hero', ['item' => $service_detail])
        @include('frontend.module.detail.rich.sections', ['item' => $service_detail])
    @else
        @include('frontend.module.detail.hero', ['item' => $service_detail])
        @include('frontend.module.detail.intro', ['item' => $service_detail])
        @include('frontend.module.detail.tabs', ['item' => $service_detail])
        @include('frontend.module.detail.whats_new', ['item' => $service_detail])
        @include('frontend.module.detail.related', [
            'linkText' => optional($static_texts->get('daha-fazla-metin'))->value,
        ])
    @endif
@endsection
