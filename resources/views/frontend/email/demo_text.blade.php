@if(!empty($v['is_test']))[TEST] @endif Yeni Demo Talebi (egeria.com.tr)

Ad Soyad: {!! trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? '')) !!}
E-posta: {!! $v['email'] ?? '' !!}
Telefon: {!! $v['phone'] ?? '' !!}
@if(!empty($v['lang']))Dil: {!! $v['lang'] !!}
@endif
@if(!empty($v['page']))Gönderildiği sayfa: {!! $v['page'] !!}
@endif
@if(!empty($v['date']))Talep Tarihi: {!! $v['date'] !!}
@endif
@if(!empty($v['req_id']))Talep No: {!! $v['req_id'] !!}
@endif

Mesaj:
{!! $v['msg'] ?? '' !!}

Bu maile "Yanıtla" dediğinizde yanıtınız müşteriye gider.
