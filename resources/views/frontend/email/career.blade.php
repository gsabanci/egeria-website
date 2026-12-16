@include('frontend.email.layouts.form', [
    'isTest' => !empty($v['is_test']),
    'heading' => 'Yeni İş Başvurusu',
    'intro' => 'Web sitesindeki kariyer sayfasından yeni bir başvuru geldi.',
    'rows' => [
        'Pozisyon' => $v['job_title'] ?? '',
        'Ad Soyad' => trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? '')),
        'E-posta' => $v['email'] ?? '',
        'Telefon' => $v['phone'] ?? '',
        'Dil' => $v['lang'] ?? '',
        'Başvuru Tarihi' => $v['date'] ?? '',
        'Başvuru No' => $v['apply_id'] ?? '',
        'CV' => !empty($v['cv_attached']) ? 'Ekte' : 'Ek olarak gönderilemedi – yönetim panelinden indirebilirsiniz',
    ],
    'links' => ['E-posta' => 'mailto', 'Telefon' => 'tel'],
    'notes' => [
        'Bu maile doğrudan “Yanıtla” dediğinizde yanıtınız adaya gider.',
        'Başvuru ve CV ayrıca yönetim panelindeki İş Başvuruları listesinde yer alır.',
        'CV kişisel veri içerir; KVKK gereği yalnızca ilgili kişilerle paylaşınız.',
    ],
])
