{{--
    Web sitesi formlarından ekibe giden maillerin ortak tasarımı.
    Parametreler: $heading (başlık), $intro (alt başlık), $rows ([etiket => değer], boşlar gösterilmez),
    $links ([etiket => 'mailto'|'tel']), $msgLabel/$msg (isteğe bağlı mesaj), $notes (alt bilgi satırları), $isTest
--}}
@php
    $links = $links ?? [];
    $notes = $notes ?? [];
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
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
                            @if(!empty($isTest))[TEST] @endif{{ $heading }}
                        </div>
                        <div style="font-size:14px;color:rgba(255,255,255,.75);margin-top:6px;">{{ $intro }}</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:24px 32px 8px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:14px;">
                            @foreach($rows as $label => $value)
                                @if($value !== '' && $value !== null)
                                    @php $link = $links[$label] ?? null; @endphp
                                    <tr>
                                        <td style="padding:10px 12px;border-bottom:1px solid #ece8f3;color:#6b6380;width:160px;vertical-align:top;">{{ $label }}</td>
                                        <td style="padding:10px 12px;border-bottom:1px solid #ece8f3;font-weight:bold;vertical-align:top;word-break:break-word;">
                                            @if($link === 'mailto')
                                                <a href="mailto:{{ $value }}" style="color:#5b21b6;text-decoration:none;">{{ $value }}</a>
                                            @elseif($link === 'tel' && preg_replace('/[^0-9+]/', '', $value) !== '')
                                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $value) }}" style="color:#5b21b6;text-decoration:none;">{{ $value }}</a>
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
                @if(!empty($msg))
                    <tr>
                        <td style="padding:16px 32px 8px;">
                            <div style="font-size:13px;color:#6b6380;margin-bottom:8px;">{{ $msgLabel ?? 'Mesaj' }}</div>
                            <div style="background:#f7f5fb;border-left:4px solid #7c3aed;border-radius:6px;padding:14px 16px;font-size:14px;line-height:1.6;word-break:break-word;">{!! nl2br(e($msg)) !!}</div>
                        </td>
                    </tr>
                @endif
                <tr>
                    <td style="padding:20px 32px 28px;">
                        <div style="font-size:12px;color:#8a839b;line-height:1.5;">
                            @foreach($notes as $note){{ $note }}@if(!$loop->last)<br>@endif @endforeach
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
