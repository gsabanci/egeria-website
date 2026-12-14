<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Release;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * IFS Cloud sürümleri (site: /ifs-cloud-surumleri). Her dil ayrı kayıttır;
 * aynı sürümün dilleri aynı bağlantıyı (slug) kullanır.
 */
class ReleaseController extends Controller
{
    private const MAX_HIGHLIGHTS = 24;

    public function __construct()
    {
        return $this->middleware('adminauth:admin');
    }

    public function index(Request $r)
    {
        $q = Release::query()->orderBy('lang_code')->orderBy('queue')->orderByDesc('id');
        if ($r->filled('lang')) {
            $q->where('lang_code', $r->lang);
        }

        $d['theme'] = Theme::where('id', 1)->first();
        $d['releases'] = $q->get();
        $d['languages'] = Language::where('is_active', 1)->get();
        $d['data'] = [
            'button' => ['title' => 'Sürüm Ekle', 'id' => null, 'url' => route('admin.release_create')],
            'pagetitle' => 'IFS Cloud Sürümleri',
            'records' => $d['releases']->count(),
            'has_search' => null,
        ];

        return view('backend.pages.releases', $d);
    }

    public function create(Request $r)
    {
        $release = new Release(['is_active' => true, 'queue' => 0, 'highlights' => []]);

        // "Başka dile kopyala": mevcut kaydın içeriği forma ön doldurulur
        if ($r->filled('from')) {
            $src = Release::where('release_guid', $r->from)->first();
            if ($src) {
                $release->fill($src->only(['version', 'slug', 'title', 'release_label', 'summary', 'intro',
                    'highlights', 'factsheet_url', 'queue', 'is_active']));
                $release->image = $src->image;
            }
        }

        return $this->form($release);
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);

        $release = new Release();
        $release->release_guid = (string) Str::uuid();
        $release->lang_code = $data['lang_code'];
        $this->fill($release, $data, $r);
        // kopyalanan kayıttaki görsel yeni görsel yüklenmediyse korunur
        if (!$r->hasFile('image') && $r->filled('copy_image')) {
            $src = Release::where('image', $r->copy_image)->first();
            $release->image = $src ? $src->image : null;
        }
        $release->save();

        return redirect()->route('admin.release_edit', $release->release_guid)
            ->with('success', 'Sürüm eklendi.');
    }

    public function edit($guid)
    {
        return $this->form(Release::where('release_guid', $guid)->firstOrFail());
    }

    public function update(Request $r, $guid)
    {
        $release = Release::where('release_guid', $guid)->firstOrFail();
        $data = $this->validated($r, $release);
        $release->lang_code = $data['lang_code'];
        $this->fill($release, $data, $r);
        $release->save();

        return redirect()->back()->with('success', 'Sürüm güncellendi.');
    }

    public function delete($guid)
    {
        Release::where('release_guid', $guid)->firstOrFail()->delete();

        return redirect()->route('admin.releases')->with('success', 'Sürüm silindi.');
    }

    private function form(Release $release)
    {
        $d['theme'] = Theme::where('id', 1)->first();
        $d['release'] = $release;
        $d['languages'] = Language::where('is_active', 1)->get();
        $d['data'] = [
            'button' => ['title' => null, 'id' => null],
            'pagetitle' => 'IFS Cloud Sürümleri',
            'records' => null,
            'has_search' => false,
        ];

        return view('backend.pages.release_form', $d);
    }

    private function validated(Request $r, ?Release $current = null): array
    {
        // bağlantı küçük harfe çevrilir; boşsa sürüm adından üretilir (ör. 26R2 → ifs-cloud-26r2)
        $slug = Str::slug((string) ($r->input('slug') ?: 'ifs-cloud-' . $r->input('version')));
        $r->merge(['slug' => $slug]);

        $unique = Rule::unique('releases', 'slug')
            ->where(function ($q) use ($r) {
                return $q->where('lang_code', $r->input('lang_code'))->whereNull('deleted_at');
            });
        if ($current) {
            $unique->ignore($current->id);
        }

        return $r->validate([
            'lang_code' => ['required', 'string', Rule::exists('languages', 'code')],
            'version' => 'required|string|max:30',
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9-]+$/', $unique],
            'title' => 'required|string|max:255',
            'release_label' => 'nullable|string|max:60',
            'summary' => 'nullable|string|max:600',
            'intro' => 'nullable|string|max:4000',
            'factsheet_url' => ['nullable', 'string', 'max:500', 'regex:#^(https?://|/)#i'],
            'queue' => 'nullable|integer|min:0|max:9999',
            'highlights' => 'nullable|array|max:' . self::MAX_HIGHLIGHTS,
            'highlights.*.area' => 'nullable|string|max:80',
            'highlights.*.title' => 'nullable|string|max:160',
            'highlights.*.text' => 'nullable|string|max:600',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'slug.unique' => 'Bu dilde aynı bağlantıya sahip bir sürüm zaten var.',
            'slug.regex' => 'Bağlantı yalnızca küçük harf, rakam ve tire içerebilir.',
            'factsheet_url.regex' => 'IFS bülten bağlantısı https:// ya da / ile başlamalıdır.',
            'lang_code.exists' => 'Geçerli bir dil seçin.',
            'image.image' => 'Yüklenen dosya bir görsel olmalıdır.',
            'image.mimes' => 'Görsel JPG, PNG ya da WebP olmalıdır.',
            'image.max' => 'Görsel en fazla 5 MB olabilir.',
            'highlights.max' => 'En fazla ' . self::MAX_HIGHLIGHTS . ' yenilik eklenebilir.',
        ], [
            'version' => 'Sürüm', 'title' => 'Başlık', 'lang_code' => 'Dil', 'slug' => 'Bağlantı',
        ]);
    }

    private function fill(Release $release, array $data, Request $r): void
    {
        $release->version = trim($data['version']);
        $release->slug = $data['slug'];
        $release->title = $data['title'];
        $release->release_label = $data['release_label'] ?? null;
        $release->summary = $data['summary'] ?? null;
        $release->intro = $data['intro'] ?? null;
        $release->factsheet_url = $data['factsheet_url'] ?? null;
        $release->queue = (int) ($data['queue'] ?? 0);
        $release->is_active = $r->boolean('is_active');

        // başlığı boş satırlar atlanır, sıra formdaki gibi korunur
        $release->highlights = collect($data['highlights'] ?? [])
            ->map(function ($h) {
                return [
                    'area' => trim((string) ($h['area'] ?? '')),
                    'title' => trim((string) ($h['title'] ?? '')),
                    'text' => trim((string) ($h['text'] ?? '')),
                ];
            })
            ->filter(function ($h) { return $h['title'] !== ''; })
            ->values()->all();

        if ($r->boolean('remove_image')) {
            $release->image = null;
        }
        if ($r->hasFile('image')) {
            $release->image = $this->storeUpload($r->file('image'), 'industry_photos');
        }
    }
}
