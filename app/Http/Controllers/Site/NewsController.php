<?php

namespace App\Http\Controllers\Site;

use App\Models\News;
use App\Models\Setting;
use App\Models\NewsCategory;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class NewsController extends Controller
{
    private const PER_PAGE = 12;

    public function home()
    {
        $lang = App::getLocale();

        $d = $this->listData($lang);
        $d['news'] = News::published()->where('lang_code', $lang)
            ->orderBy('queue', 'asc')->orderBy('created_at', 'DESC')
            ->paginate(self::PER_PAGE)->withQueryString();
        $d['page_title'] = $this->listTitle($lang);
        $d['is_main'] = true;
        $d['nc_guid'] = null;

        return view('frontend.page.news', $d);
    }

    public function category($slug)
    {
        $lang = App::getLocale();

        $category = NewsCategory::where('slug', $slug)->where('lang_code', $lang)->first();
        if (is_null($category)) {
            return redirect()->route('news');
        }

        $d = $this->listData($lang);
        $d['news'] = News::published()->where('lang_code', $lang)
            ->where('nc_guid', $category->nc_guid)
            ->orderBy('queue', 'asc')->orderBy('created_at', 'DESC')
            ->paginate(self::PER_PAGE)->withQueryString();
        $d['page_title'] = $category->name . ' - ' . $this->listTitle($lang);
        $d['is_main'] = false;
        $d['news_cat_title'] = $category->name;
        $d['nc_guid'] = $category->nc_guid;

        return view('frontend.page.news', $d);
    }

    public function detail($slug)
    {
        $lang = App::getLocale();

        $news = News::published()->where('lang_code', $lang)->where('slug', $slug)->first();
        if (is_null($news)) {
            // Haber bu dilde yoksa (ör. dil değiştirilince) 404 yerine haber listesine; hiçbir dilde yoksa 404
            abort_unless(News::published()->where('slug', $slug)->exists(), 404);

            return redirect()->route('news');
        }

        // Önce aynı kategoriden en yeni haberler, eksik kalırsa diğerleri
        $other = collect();
        if ($news->nc_guid) {
            $other = News::published()->where('lang_code', $lang)->where('id', '<>', $news->id)
                ->where('nc_guid', $news->nc_guid)
                ->orderBy('created_at', 'DESC')->limit(3)->get();
        }
        if ($other->count() < 3) {
            $other = $other->concat(
                News::published()->where('lang_code', $lang)->where('id', '<>', $news->id)
                    ->whereNotIn('id', $other->pluck('id'))
                    ->orderBy('created_at', 'DESC')->limit(3 - $other->count())->get()
            );
        }

        $d['news_detail'] = $news;
        $d['other_news'] = $other;
        $d['categories_by_guid'] = $this->categoriesByGuid($lang);
        $d['news_category'] = $news->nc_guid ? $d['categories_by_guid']->get($news->nc_guid) : null;
        $words = preg_split('/\s+/u', trim(html_entity_decode(strip_tags((string) $news->detail), ENT_QUOTES, 'UTF-8')), -1, PREG_SPLIT_NO_EMPTY);
        $d['read_minutes'] = max(1, (int) ceil(count($words) / 200));
        $d['page_title'] = $news->title;
        $d['shortlink_title'] = $news->title;
        $d['shortlink_subtitle'] = $news->short_desc;
        $d['shortlink_image'] = asset('/storage/news_photos/' . ($news->coverimage ?: $news->image));

        return view('frontend.page.news_detail', $d);
    }

    /** Listeleme sayfalarının ortak verisi: dilin kategorileri ve dolu olanların haber sayıları */
    private function listData(string $lang): array
    {
        $counts = News::published()->where('lang_code', $lang)->whereNotNull('nc_guid')
            ->select('nc_guid', DB::raw('count(*) as total'))->groupBy('nc_guid')
            ->pluck('total', 'nc_guid');

        $categories = NewsCategory::where('lang_code', $lang)->where('slug', '<>', 'tum-haberler')
            ->orderBy('queue')->get()
            ->filter(function ($c) use ($counts) {
                return (int) $counts->get($c->nc_guid, 0) > 0;
            })
            ->each(function ($c) use ($counts) {
                $c->news_total = (int) $counts->get($c->nc_guid, 0);
            })
            ->values();

        return [
            'news_categories' => $categories,
            'news_total' => News::published()->where('lang_code', $lang)->count(),
            'categories_by_guid' => $this->categoriesByGuid($lang),
        ];
    }

    private function categoriesByGuid(string $lang)
    {
        return NewsCategory::where('lang_code', $lang)->where('slug', '<>', 'tum-haberler')->get()->keyBy('nc_guid');
    }

    private function listTitle(string $lang): string
    {
        return (string) (Setting::where('slug', 'haberler-detay-baslik')->where('lang_code', $lang)->value('text') ?: 'Haberler');
    }
}
