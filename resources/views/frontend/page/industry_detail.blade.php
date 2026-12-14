@extends('frontend.layouts.master')
@section('title', $page_title)

@section('content')
    @include('frontend.module.detail.hero', [
        'item' => $industry_detail,
        'sectionLabel' => optional($static_texts->get('sektorler'))->value,
    ])
    @include('frontend.module.detail.intro', ['item' => $industry_detail])
    @include('frontend.module.detail.tabs', ['item' => $industry_detail])
    @include('frontend.module.detail.related', [
        'linkText' => optional($static_texts->get('bilgi-metni'))->value,
    ])
@endsection
