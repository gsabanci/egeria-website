<?php

namespace App\Http\Controllers\Site;

use App\Models\Library;
use App\Support\LibraryFiles;
use App\Models\Setting;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Models\LibraryCategory;
use App\Http\Controllers\Controller;

class LibraryController extends Controller
{
    private const PER_PAGE = 12;

    public function home()
    {
        $lang = App::getLocale();

        $d = $this->listData($lang);
        $d['libs'] = $this->published($lang)
            ->orderBy('order', 'asc')->orderBy('created_at', 'DESC')
            ->paginate(self::PER_PAGE)->withQueryString();
        $d['page_title'] = $this->listTitle($lang);
        $d['is_main'] = true;
        $d['library_category_guid'] = null;

        return view('frontend.page.library', $d);
    }

    public function category($slug)
    {
        $lang = App::getLocale();

        $category = LibraryCategory::where('lang_code', $lang)->where('slug', $slug)->first();
        if (is_null($category)) {
            return redirect()->route('libraries');
        }

        $d = $this->listData($lang);
        $d['libs'] = $this->published($lang)->where('library_category_slug', $slug)
            ->orderBy('order', 'asc')->orderBy('created_at', 'DESC')
            ->paginate(self::PER_PAGE)->withQueryString();
        $d['page_title'] = $category->title . ' - ' . $this->listTitle($lang);
        $d['is_main'] = false;
        $d['libs_cat_title'] = $category->title;
        $d['library_category_guid'] = $category->library_category_guid;

        return view('frontend.page.library', $d);
    }

    public function detail($slug)
    {
        $lang = App::getLocale();

        $lib = $this->published($lang)->where('slug', $slug)->first();
        if (is_null($lib)) {
            return $this->missingTranslation($lang, $slug);
        }
        $categories = $this->categoriesBySlug($lang);

        // Önce aynı kategoriden, eksik kalırsa diğer dokümanlardan; yalnızca aynı dil ve yayında olanlar
        $other = $this->published($lang)->where('id', '<>', $lib->id)
            ->where('library_category_slug', $lib->library_category_slug)
            ->orderBy('order', 'asc')->orderBy('created_at', 'DESC')->limit(3)->get();
        if ($other->count() < 3) {
            $other = $other->concat(
                $this->published($lang)->where('id', '<>', $lib->id)->whereNotIn('id', $other->pluck('id'))
                    ->orderBy('created_at', 'DESC')->limit(3 - $other->count())->get()
            );
        }

        $d['lib_detail'] = $lib;
        $d['lib_category'] = $categories->get($lib->library_category_slug);
        $d['categories_by_slug'] = $categories;
        $d['other_libs'] = $other;
        $d['page_title'] = $lib->title;
        $d['shortlink_title'] = $lib->title;
        $d['shortlink_subtitle'] = $lib->short_desc;
        $d['shortlink_image'] = asset('/storage/library/cover/' . $lib->image);

        return view('frontend.page.library_detail', $d);
    }

    /**
     * Doküman dosyasını verir. Pasif ya da silinmiş dokümanlar için 404 döner;
     * dosyalar herkese açık klasörde olmadığından adresi bilen biri de pasif dosyaya ulaşamaz.
     */
    public function file($library_guid)
    {
        $lib = Library::where('is_active', '1')->where('library_guid', $library_guid)->first();
        abort_if(is_null($lib), 404);

        return LibraryFiles::response($lib);
    }

    /**
     * Eski doküman linkleri (/storage/library/file/{dosya-adı}) müşterilere gönderildiği için çalışmaya devam eder:
     * 1) Bu dosya adına sahip aktif doküman varsa yeni adresine kalıcı yönlendirilir.
     * 2) Doküman admin panelden yeniden yüklendiyse dosya adı "orijinal-ad-{16 karakter}.uzantı" olur;
     *    eski adın bu biçimine uyan aktif doküman varsa ona yönlendirilir.
     * 3) Dosya adı pasif/silinmiş bir dokümana aitse açılmaz (404).
     * 4) Hiçbir dokümana ait olmayan, klasöre elle konmuş dosyalar (ör. KVKK başvuru formu) eskisi gibi verilir.
     */
    public function legacyFile($docname)
    {
        $docname = basename((string) $docname);

        $lib = Library::where('is_active', '1')->where('docname', $docname)->first()
            ?? $this->reuploadedOf($docname);
        if ($lib) {
            return redirect()->route('lib_file', $lib->library_guid, 301);
        }

        abort_if(Library::withTrashed()->where('docname', $docname)->exists(), 404);

        return LibraryFiles::looseFileResponse($docname);
    }

    /**
     * Eski dosya adına karşılık gelen aktif doküman (yeniden yüklendiyse dosya adı değişmiş olur).
     * Karşılaştırma tire, boşluk, alt çizgi, Türkçe karakter ve büyük/küçük harf farkı gözetmeden yapılır;
     * ör. "TurkiyeReferanslar.pdf" şunlarla eşleşir:
     *   - "turkiye-referanslar-{16 rastgele karakter}.pdf" (dosya "Türkiye Referanslar.pdf" adıyla yüklenmiş)
     *   - sayfa adresi "turkiye-referanslar" olan doküman
     * Önce dosya adı, sonra sayfa adresi eşleşmesine bakılır; birden çok varsa Türkçe ve en son güncellenen seçilir.
     */
    private function reuploadedOf(string $docname): ?Library
    {
        $key = $this->matchKey(pathinfo($docname, PATHINFO_FILENAME));
        if ($key === '') {
            return null;
        }

        $libs = Library::where('is_active', '1')
            ->whereNotNull('docname')
            ->orderByRaw("lang_code = 'tr' DESC")
            ->orderByDesc('updated_at')
            ->get();

        return $libs->first(function ($l) use ($key) {
            $base = preg_replace('/-[A-Za-z0-9]{16}$/', '', pathinfo((string) $l->docname, PATHINFO_FILENAME));
            return $this->matchKey($base) === $key;
        }) ?? $libs->first(function ($l) use ($key) {
            return $this->matchKey((string) $l->slug) === $key;
        });
    }

    /** "Türkiye Referanslar", "TurkiyeReferanslar", "turkiye-referanslar" => "turkiyereferanslar" */
    private function matchKey(string $name): string
    {
        return str_replace('-', '', \Illuminate\Support\Str::slug($name));
    }

    /**
     * Doküman bu dilde yoksa (ör. dil değiştirilince) 404 yerine listeye yönlendirilir:
     * aynı kategoride bu dilde doküman varsa o kategoriye, yoksa kütüphane ana sayfasına.
     * Hiçbir dilde olmayan adres 404 olarak kalır.
     */
    private function missingTranslation(string $lang, string $slug)
    {
        $other = Library::where('is_active', '1')->where('slug', $slug)->first();
        abort_if(is_null($other), 404);

        $catSlug = $other->library_category_slug;
        if ($catSlug && $this->published($lang)->where('library_category_slug', $catSlug)->exists()) {
            return redirect()->route('lib_category', $catSlug);
        }

        return redirect()->route('libraries');
    }

    private function published(string $lang)
    {
        return Library::where('is_active', '1')->where('lang_code', $lang);
    }

    /** Listeleme sayfalarının ortak verisi: dilin kategorileri ve dolu olanların doküman sayıları */
    private function listData(string $lang): array
    {
        $counts = $this->published($lang)
            ->select('library_category_slug', DB::raw('count(*) as total'))
            ->groupBy('library_category_slug')->pluck('total', 'library_category_slug');

        $categories = LibraryCategory::where('lang_code', $lang)->orderBy('order')->get();

        return [
            'lib_categories' => $categories->filter(function ($c) use ($counts) {
                return (int) $counts->get($c->slug, 0) > 0;
            })->each(function ($c) use ($counts) {
                $c->libs_total = (int) $counts->get($c->slug, 0);
            })->values(),
            'libs_total' => (int) $counts->sum(),
            'categories_by_slug' => $categories->keyBy('slug'),
        ];
    }

    private function categoriesBySlug(string $lang)
    {
        return LibraryCategory::where('lang_code', $lang)->get()->keyBy('slug');
    }

    private function listTitle(string $lang): string
    {
        return (string) (Setting::where('slug', 'kutuphane-detay-baslik')->where('lang_code', $lang)->value('text') ?: 'Kütüphane');
    }
}
