@include('frontend.email.layouts.form', [
    'isTest' => !empty($v['is_test']),
    'heading' => 'Yeni Demo Talebi',
    'intro' => 'Web sitesindeki “Demo Talep Et” formundan yeni bir başvuru geldi.',
    'rows' => [
        'Ad Soyad' => trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? '')),
        'E-posta' => $v['email'] ?? '',
        'Telefon' => $v['phone'] ?? '',
        'Dil' => $v['lang'] ?? '',
        'Gönderildiği sayfa' => $v['page'] ?? '',
        'Talep Tarihi' => $v['date'] ?? '',
        'Talep No' => $v['req_id'] ?? '',
    ],
    'links' => ['E-posta' => 'mailto', 'Telefon' => 'tel'],
    'msg' => $v['msg'] ?? '',
    'notes' => [
        'Bu maile doğrudan “Yanıtla” dediğinizde yanıtınız müşteriye gider.',
        'Talep ayrıca yönetim panelindeki Demo Talepleri listesine kaydedildi.',
    ],
])
