@if(!empty($v['is_test']))[TEST] @endif Yeni İş Başvurusu (egeria.com.tr)

Pozisyon: {!! $v['job_title'] ?? '' !!}
Ad Soyad: {!! trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? '')) !!}
E-posta: {!! $v['email'] ?? '' !!}
Telefon: {!! $v['phone'] ?? '' !!}
@if(!empty($v['lang']))Dil: {!! $v['lang'] !!}
@endif
@if(!empty($v['date']))Başvuru Tarihi: {!! $v['date'] !!}
@endif
@if(!empty($v['apply_id']))Başvuru No: {!! $v['apply_id'] !!}
@endif
CV: {{ !empty($v['cv_attached']) ? 'Ekte' : 'Ek olarak gönderilemedi - yönetim panelinden indirebilirsiniz' }}

Bu maile "Yanıtla" dediğinizde yanıtınız adaya gider.
