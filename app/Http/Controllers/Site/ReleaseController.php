<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Release;
use Illuminate\Support\Facades\App;

/**
 * IFS Cloud sürüm sayfaları: liste ve sürüm detayı. Her dil ayrı kayıttır.
 */
class ReleaseController extends Controller
{
    public function index()
    {
        $d['releases'] = $this->releases()->get();
        $d['page_title'] = optional(view()->shared('static_texts')->get('surumler-baslik'))->value ?: 'IFS Cloud';

        return view('frontend.page.releases', $d);
    }

    public function detail($slug)
    {
        $release = $this->releases()->where('slug', $slug)->firstOrFail();

        $d['release'] = $release;
        // zaman çizelgesi: eskiden yeniye (sıra numarası küçük olan en yeni)
        $d['timeline'] = Release::active()->where('lang_code', App::getLocale())
            ->orderByDesc('queue')->orderBy('id')->get();
        $d['page_title'] = $release->title;
        $d['shortlink_title'] = $release->title;
        $d['shortlink_subtitle'] = $release->summary;
        if ($release->image) {
            $d['shortlink_image'] = asset('/storage/industry_photos/' . $release->image);
        }

        return view('frontend.page.release_detail', $d);
    }

    private function releases()
    {
        return Release::active()->where('lang_code', App::getLocale())
            ->orderBy('queue')->orderByDesc('id');
    }
}
