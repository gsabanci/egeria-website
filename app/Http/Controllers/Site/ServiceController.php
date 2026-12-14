<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class ServiceController extends Controller
{
    public function service_detail($slug, Request $r)
    {
        // Dil, SetLanguage ara katmanının belirlediği etkin dil (sektör sayfalarıyla aynı)
        $lang = App::getLocale();

        $officeGuid = $r->has('office_guid') ? $r->office_guid : null;
        $staff = Staff::where('is_active', '1')->orderBy('queue', 'ASC');
        if ($officeGuid && $officeGuid !== 'all') {
            $staff->where('office_guid', $officeGuid);
        }

        $d['o_guid'] = $officeGuid;
        $d['staff'] = $staff->get();
        $d['offices'] = Office::where('is_active', '1')->orderBy('queue', 'ASC')->get();
        $d['service_detail'] = Service::where('slug', $slug)->where('lang_code', $lang)
            ->where('is_active', '1')->with('content')->firstOrFail();
        $d['page_title'] = $d['service_detail']->name;
        $d['shortlink_title'] = $d['service_detail']->first_title;
        $d['shortlink_subtitle'] = strip_tags((string) $d['service_detail']->first_title_subtitle);
        $d['shortlink_image'] = asset('/storage/industry_photos/' . $d['service_detail']->image);

        // Yeni bölümlü düzen: özellik slaytındaki bağlantılı çözümler
        $sections = $d['service_detail']->sections;
        if (!empty($sections['features'])) {
            $linked = collect($sections['features']['items'] ?? [])->pluck('service')->filter()->unique()->values();
            $d['linked_services'] = $linked->isEmpty() ? collect() : Service::whereIn('slug', $linked)
                ->where('lang_code', $lang)->where('is_active', '1')->get()->keyBy('slug');
        }

        return view('frontend.page.service_detail', $d);
    }
}
