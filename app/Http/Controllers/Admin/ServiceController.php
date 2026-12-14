<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;
use App\Models\Theme;
use App\Models\Service;
use App\Models\ServiceContent;
use App\Models\Language;
use Str;

class ServiceController extends Controller
{
    public function __construct()
    {
        return $this->middleware('adminauth:admin');
    }

    public function home()
    {
        $d['theme'] = Theme::where('id', 1)->first();
        $d['services'] = Service::orderBy('queue', 'ASC')->paginate(10);
        $d['services_count'] = Service::get()->count();

        $d['languages'] = Language::where('is_active', 1)->get();

        $d['data'] = array(
            'button' => array(
                'title' => 'Çözüm Ekle',
                'id' => 'cozumekle',
            ),
            'pagetitle' => 'Çözümler',
            'records' => $d['services_count'],
            'has_search' => null
        );
        return view('backend.pages.services', $d);
    }
    public function service_add(Request $r)
    {
        $check = Service::where('name', $r->name)->where('lang_code', $r->lang_code)->first();
        if (!is_null($check)) {
            return redirect()->back()->with('error', 'Girdiğiniz isimde servisiniz bulunmaktadır.');
        }
        $service = new Service();
        $service->services_guid = Str::uuid();
        $service->name = $r->name;
        $service->slug = $r->slug;
        $service->lang_code = $r->lang_code;
        $service->queue = $r->queue;
        $service->is_active = $r->is_active;
        $service->save();

        return redirect()->back();
    }
    public function service_edit(Request $r)
    {
        $service = Service::where('services_guid', $r->services_guid)->first();
        $service->name = $r->name;
        $service->slug = $r->slug;
        $service->queue = $r->queue;
        $service->is_active = $r->is_active;
        $service->update();
        return redirect()->back()->with('success', 'Başarıyla Düzenlendi');
    }
    public function service_delete($services_guid)
    {

        $service = Service::where('services_guid', $services_guid)->first();
        $service->delete();
        return redirect()->back()->with('success', 'Servis başarıyla silindi.');
    }
    public function service_detail($services_guid)
    {
        $d['data'] = array(
            'button' => array(
                'title' => null,
                'id' => null,
            ),
            'pagetitle' => 'Çözümler',
            'records' => null,
            'has_search' => false,
        );
        $d['theme'] = Theme::where('id', 1)->first();
        $d['service'] = Service::where('services_guid', $services_guid)->first();
        $d['services_content'] = ServiceContent::where('services_guid', $services_guid)->get();
        // "Sayfa Bölümleri" sekmesindeki çözüm seçimi için aynı dildeki çözümler
        $d['same_lang_services'] = $d['service']
            ? Service::where('lang_code', $d['service']->lang_code)->orderBy('queue')->get(['slug', 'name'])
            : collect();
        return view('backend.pages.service_detail', $d);
    }
    public function service_detail_update(Request $r)
    {
        $update = Service::where('services_guid', $r->services_guid)->first();
        $update->first_title = $r->first_title;
        $update->first_title_subtitle = $r->first_title_subtitle;
        $update->second_title = $r->second_title;
        $update->second_title_subtitle = $r->second_title_subtitle;
        $update->content_area_title = $r->content_area_title;
        if ($r->hasFile('image')) {
            $image_name = $this->storeUpload($r->file('image'), 'industry_photos');
            $update->image = $image_name;
        }
        $update->update();
        return redirect()->back()->with('success', 'Servis başarıyla güncellendi.');
        ;
    }
    /**
     * "Yenilikler" bölümü (ör. IFS Cloud'daki Yenilikler). Her dil kaydı ayrı düzenlenir;
     * veri services.sections['whats_new'] içinde saklanır.
     */
    public function service_whats_new_update(Request $r)
    {
        $data = $r->validate([
            'services_guid' => 'required|string|exists:services,services_guid',
            'heading' => 'nullable|string|max:255',
            'version' => 'nullable|string|max:30',
            'release_label' => 'nullable|string|max:60',
            'highlights' => 'nullable|string|max:3000',
            'title' => 'nullable|string|max:255',
            'text' => 'nullable|string|max:2000',
            'button_text' => 'nullable|string|max:100',
            'button_url' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/)#i'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'button_url.regex' => 'Buton bağlantısı https:// ya da / ile başlamalıdır.',
            'image.image' => 'Yüklenen dosya bir görsel olmalıdır.',
            'image.mimes' => 'Görsel JPG, PNG ya da WebP olmalıdır.',
            'image.max' => 'Görsel en fazla 5 MB olabilir.',
        ]);

        $service = Service::where('services_guid', $data['services_guid'])->firstOrFail();
        $sections = $service->sections ?? [];
        $current = $sections['whats_new'] ?? [];

        $whatsNew = [
            'is_active' => $r->boolean('is_active'),
            'heading' => $data['heading'] ?? null,
            'version' => $data['version'] ?? null,
            'release_label' => $data['release_label'] ?? null,
            // her satır bir madde; boş satırlar atlanır, en fazla 8 madde
            'highlights' => collect(preg_split('/\R/', (string) ($data['highlights'] ?? '')))
                ->map(function ($l) { return trim(preg_replace('/^[\s\-•*]+/u', '', $l)); })->filter()->take(8)->values()->all(),
            'title' => $data['title'] ?? null,
            'text' => $data['text'] ?? null,
            'button_text' => $data['button_text'] ?? null,
            'button_url' => $data['button_url'] ?? null,
            'image' => $current['image'] ?? null,
        ];
        if ($r->boolean('remove_image')) {
            $whatsNew['image'] = null;
        }
        if ($r->hasFile('image')) {
            $whatsNew['image'] = $this->storeUpload($r->file('image'), 'industry_photos');
        }

        $sections['whats_new'] = $whatsNew;
        $service->sections = $sections;
        $service->save();

        return redirect()->back()->with('success', 'Yenilikler bölümü güncellendi.')->with('tab', 'whatsnew');
    }

    /** "Nasıl çalışır?" kartlarında kullanılabilecek simgeler */
    public const CAPABILITY_ICONS = [
        'content' => 'İçerik / kalem',
        'recommend' => 'Öneri / ampul',
        'knowledge' => 'Bilgi / arama',
        'anomaly' => 'Anomali / nabız',
        'optimize' => 'Optimizasyon / ayar',
        'forecast' => 'Tahmin / grafik',
    ];

    /**
     * Sayfa bölümleri: giriş, nasıl çalışır, yetenekler, neden, öne çıkan çözümler.
     * Boş bırakılan satırlar atlanır, tamamen boş bölüm kaldırılır (sayfada görünmez).
     * "Yenilikler" ve geri alma için saklanan alanlar (_ ile başlayanlar) korunur.
     */
    public function service_sections_update(Request $r)
    {
        $t = 'nullable|string|max:160';
        $x = 'nullable|string|max:800';
        $r->validate([
            'services_guid' => 'required|string|exists:services,services_guid',
            'lead' => 'nullable|string|max:2000',
            'how.title' => $t, 'how.intro' => $x, 'how.rail' => 'nullable|string|max:40',
            'how.layers' => 'nullable|array|max:5',
            'how.layers.*.title' => $t, 'how.layers.*.text' => $x, 'how.layers.*.tags' => 'nullable|string|max:300',
            'how.outcome.title' => $t, 'how.outcome.text' => $x,
            'capabilities.title' => $t, 'capabilities.example_label' => 'nullable|string|max:40',
            'capabilities.items' => 'nullable|array|max:12',
            'capabilities.items.*.icon' => 'nullable|string|in:' . implode(',', array_keys(self::CAPABILITY_ICONS)),
            'capabilities.items.*.title' => $t, 'capabilities.items.*.text' => $x,
            'capabilities.items.*.example' => 'nullable|string|max:120',
            'why.title' => $t,
            'why.items' => 'nullable|array|max:8',
            'why.items.*.title' => $t, 'why.items.*.text' => $x,
            'features.title' => $t, 'features.link_text' => 'nullable|string|max:60',
            'features.items' => 'nullable|array|max:8',
            'features.items.*.service' => 'nullable|string|max:120',
            'features.items.*.title' => $t, 'features.items.*.text' => $x,
        ], [
            'max' => ['string' => ':attribute en fazla :max karakter olabilir.', 'array' => ':attribute en fazla :max satır olabilir.'],
            'capabilities.items.*.icon.in' => 'Geçersiz simge seçimi.',
        ], [
            'lead' => 'Giriş paragrafı',
            'how.title' => '"Nasıl çalışır" başlığı', 'how.intro' => '"Nasıl çalışır" açıklaması', 'how.rail' => 'Yan şerit yazısı',
            'how.layers' => 'Katmanlar', 'how.layers.*.title' => 'Katman adı', 'how.layers.*.text' => 'Katman açıklaması',
            'how.layers.*.tags' => 'Katman etiketleri', 'how.outcome.title' => 'Sonuç başlığı', 'how.outcome.text' => 'Sonuç metni',
            'capabilities.title' => 'Yetenekler başlığı', 'capabilities.example_label' => '"Örnek" etiketi',
            'capabilities.items' => 'Yetenek kartları', 'capabilities.items.*.title' => 'Kart başlığı',
            'capabilities.items.*.text' => 'Kart açıklaması', 'capabilities.items.*.example' => 'Kart örneği',
            'why.title' => 'Maddeler başlığı', 'why.items' => 'Maddeler', 'why.items.*.title' => 'Madde başlığı',
            'why.items.*.text' => 'Madde açıklaması',
            'features.title' => 'Slayt başlığı', 'features.link_text' => 'Slayt buton yazısı', 'features.items' => 'Slaytlar',
            'features.items.*.title' => 'Slayt başlığı', 'features.items.*.text' => 'Slayt açıklaması',
        ]);

        $service = Service::where('services_guid', $r->services_guid)->firstOrFail();
        $sections = $service->sections ?? [];

        $clean = function ($v) { return trim((string) $v); };
        // satırları temizler; başlığı boş satır atlanır
        $rows = function ($items, array $fields) use ($clean) {
            $out = [];
            foreach ((array) $items as $item) {
                $row = [];
                foreach ($fields as $f) {
                    $row[$f] = $clean($item[$f] ?? '');
                }
                if ($row['title'] !== '') {
                    $out[] = $row;
                }
            }
            return $out;
        };
        $set = function ($key, $value, $hasContent) use (&$sections) {
            if ($hasContent) {
                $sections[$key] = $value;
            } else {
                unset($sections[$key]);
            }
        };

        // giriş
        $lead = $clean($r->input('lead'));
        $set('lead', $lead, $lead !== '');

        // nasıl çalışır
        $layers = array_map(function ($l) use ($clean) {
            $l['tags'] = array_values(array_filter(array_map($clean, explode(',', $l['tags']))));
            return $l;
        }, $rows($r->input('how.layers'), ['title', 'text', 'tags']));
        $set('how', [
            'title' => $clean($r->input('how.title')),
            'intro' => $clean($r->input('how.intro')),
            'rail' => $clean($r->input('how.rail')),
            'layers' => $layers,
            'outcome' => ['title' => $clean($r->input('how.outcome.title')), 'text' => $clean($r->input('how.outcome.text'))],
        ], count($layers) > 0);

        // yetenekler
        $caps = $rows($r->input('capabilities.items'), ['icon', 'title', 'text', 'example']);
        $set('capabilities', [
            'title' => $clean($r->input('capabilities.title')),
            'example_label' => $clean($r->input('capabilities.example_label')),
            'items' => $caps,
        ], count($caps) > 0);

        // neden
        $why = $rows($r->input('why.items'), ['title', 'text']);
        $set('why', ['title' => $clean($r->input('why.title')), 'items' => $why], count($why) > 0);

        // öne çıkan çözümler
        $features = $rows($r->input('features.items'), ['service', 'title', 'text']);
        $set('features', [
            'title' => $clean($r->input('features.title')),
            'link_text' => $clean($r->input('features.link_text')),
            'items' => $features,
        ], count($features) > 0);

        $service->sections = $sections ?: null;
        $service->save();

        return redirect()->back()->with('success', 'Sayfa bölümleri güncellendi.')->with('tab', 'sections');
    }

    public function service_content_add(Request $r)
    {
        $new = new ServiceContent();
        $new->services_guid = $r->services_guid;
        $new->content_guid = Str::uuid();
        $new->content_title = $r->content_title;
        $new->content = $r->content;
        $new->queue = $r->queue;
        $new->is_active = $r->is_active;
        $new->save();
        return redirect()->back()->with('success', 'Servis içeriği başarıyla eklendi');
    }
    public function service_content_update(Request $r)
    {
        $update = ServiceContent::where('content_guid', $r->content_guid)->first();
        $update->content_title = $r->content_title;
        $update->content = $r->content;
        $update->queue = $r->queue;
        $update->is_active = $r->is_active;
        $update->update();
        return redirect()->back()->with('success', 'Servis içeriği başarıyla güncellendi.');

    }
    public function service_content_delete(Request $r)
    {
        $delete = ServiceContent::where('content_guid', $r->content_guid)->first();
        $delete->delete();

        return redirect()->back()->with('success', 'Servis içeriği başarıyla silindi.');
    }
}
