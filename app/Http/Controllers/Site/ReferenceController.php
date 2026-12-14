<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use App\Models\Reference;
use App\Models\ReferencePage;
use App\Models\StaticText;

class ReferenceController extends Controller
{
    public function home()
    {
        $lang = App::getLocale();
        $page = ReferencePage::where('lang_code', $lang)->first();

        $d['references'] = Reference::orderBy('queue')->where('is_active', '1')->get();
        $d['title'] = optional($page)->first_title;
        // panelden gelen metin satır içi stil taşıyor; sayfada düz metin olarak gösterilir
        $d['subtitle'] = trim(html_entity_decode(strip_tags((string) optional($page)->first_title_subtitle), ENT_QUOTES, 'UTF-8'));
        $d['page_title'] = optional(StaticText::where('key', 'referanslarimiz')->where('lang_code', $lang)->first())->value ?: 'Referanslarımız';
        $d['shortlink_title'] = $d['page_title'];

        return view('frontend.page.references', $d);
    }
}
