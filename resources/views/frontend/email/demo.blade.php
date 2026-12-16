@php
    // Satır etiketi => değer. Boş değerler gösterilmez.
    $rows = [
        'Ad Soyad' => trim(($v['name'] ?? '') . ' ' . ($v['surname'] ?? '')),
        'E-posta'  => $v['email'] ?? '',
        'Telefon'  => $v['phone'] ?? '',
        'Dil'      => $v['lang'] ?? '',
        'Gönderildiği sayfa' => $v['page'] ?? '',
        'Talep Tarihi' => $v['date'] ?? '',
        'Talep No' => $v['req_id'] ?? '',
    ];
    $phoneHref = preg_replace('/[^0-9+]/', '', $v['phone'] ?? '');
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Yeni Demo Talebi</title>
</head>
<body style="margin:0;padding:0;background:#f3f1f7;font-family:Arial,Helvetica,sans-serif;color:#1f1a2b;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f1f7;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:12px;overflow:hidden;">
                <tr>
                    <td style="background:#1b1030;background-image:linear-gradient(135deg,#1b1030 0%,#5b21b6 100%);padding:28px 32px;">
                        <div style="font-size:12px;letter-spacing:1px;color:#c4b5fd;">egeria.com.tr</div>
                        <div style="font-size:22px;font-weight:bold;color:#ffffff;margin-top:6px;">
                            @if(!empty($v['is_test']))[TEST] @endif Yeni Demo Talebi
                        </div>
                        <div style="font-size:14px;color:rgba(255,255,255,.75);margin-top:6px;">Web sitesindeki “Demo Talep Et” formundan yeni bir başvuru geldi.</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:24px 32px 8px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                            @foreach($rows as $label => $value)
                                @if($value !== '' && $value !== null)
                                    <tr>
                                        <td style="padding:10px 12px;border-bottom:1px solid #ece8f3;color:#6b6380;width:160px;vertical-align:top;">{{ $label }}</td>
                                        <td style="padding:10px 12px;border-bottom:1px solid #ece8f3;font-weight:bold;vertical-align:top;word-break:break-word;">
                                            @if($label === 'E-posta')
                                                <a href="mailto:{{ $value }}" style="color:#5b21b6;text-decoration:none;">{{ $value }}</a>
                                            @elseif($label === 'Telefon' && $phoneHref !== '')
                                                <a href="tel:{{ $phoneHref }}" style="color:#5b21b6;text-decoration:none;">{{ $value }}</a>
                                            @else
                                                {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </table>
                    </td>
                </tr>
                @if(!empty($v['msg']))
                    <tr>
                        <td style="padding:16px 32px 8px;">
                            <div style="font-size:13px;color:#6b6380;margin-bottom:8px;">Mesaj</div>
                            <div style="background:#f7f5fb;border-left:4px solid #7c3aed;border-radius:6px;padding:14px 16px;font-size:14px;line-height:1.6;white-space:normal;word-break:break-word;">{!! nl2br(e($v['msg'])) !!}</div>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td style="padding:20px 32px 28px;">
                        <div style="font-size:12px;color:#8a839b;line-height:1.5;">
                            Bu maile doğrudan “Yanıtla” dediğinizde yanıtınız müşteriye gider.<br>
                            Talep ayrıca yönetim panelindeki Demo Talepleri listesine kaydedildi.
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
