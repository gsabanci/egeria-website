<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\NewsController;
use App\Http\Controllers\Site\PageController;
use App\Http\Controllers\Site\LaborController;
use App\Http\Controllers\Site\CareerController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Controllers\Site\IndustryController;
use App\Http\Controllers\Site\LibraryController;
use App\Http\Controllers\Site\ReferenceController;
use App\Http\Controllers\Site\CorporateController;
use App\Http\Controllers\Site\PolicyController;
use App\Http\Controllers\Site\ReleaseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::any('/', [HomeController::class, 'index'])->name('homepage');

Route::any('/kurumsal/{slug}',[CorporateController::class,'corporate_detail'])->name('corporate_detail');
Route::any('/cozumler/{slug}',[ServiceController::class,'service_detail'])->name('service_detail');
Route::any('/sektorler/{slug}',[IndustryController::class,'industry_detail'])->name('industry_detail');
Route::get('/hizmetler/{slug}', [LaborController::class, 'labor_detail'])->name('labor_detail');

// IFS Cloud sürümleri
Route::get('/ifs-cloud-surumleri', [ReleaseController::class, 'index'])->name('releases');
Route::get('/ifs-cloud-surumleri/{slug}', [ReleaseController::class, 'detail'])->name('release_detail');

Route::get('/sss', [HomeController::class, 'faqs'])->name('faqs');


//HABERLER
Route::get('/haberler',[NewsController::class,'home'])->name('news');
Route::get('/haberler/{slug}', [NewsController::class, 'category'])->name('news_category');
Route::any('/haber-detay/{slug}',[NewsController::class,'detail'])->name('news_detail');

//Kütüphane
Route::get('/kutuphane', [LibraryController::class, 'home'])->name('libraries');
Route::get('/kutuphane/{slug}', [LibraryController::class, 'category'])->name('lib_category');
Route::any('/kutuphane/dokuman/{slug}', [LibraryController::class, 'detail'])->name('lib_detail');
// Doküman dosyası: yalnızca yayındaki (aktif) dokümanlar verilir
Route::get('/kutuphane/dosya/{library_guid}', [LibraryController::class, 'file'])->name('lib_file');
// Eski doküman linkleri (daha önce müşterilere gönderildi) yeni adrese yönlendirilir
Route::get('/storage/library/file/{docname}', [LibraryController::class, 'legacyFile'])
    ->where('docname', '[^/]+')
    ->withoutMiddleware([\App\Http\Middleware\SetLanguage::class])
    ->name('lib_file_legacy');

Route::get('/bize-ulasin',[ContactController::class,'home'])->name('contact');

Route::get('/referanslarimiz',[ReferenceController::class,'home'])->name('references');

Route::get('/kurumsal',[PageController::class,'aboutus'])->name('aboutus');

Route::get('/kariyer',[CareerController::class,'home'])->name('career');
Route::get('/kariyer-detay/{slug}',[CareerController::class,'filter'])->name('filter');

Route::get('/sozlesme/{slug}',[PolicyController::class,'policy_detail'])->name('policy_detail');

Route::get('/is-basvuru-formu/{slug}',[CareerController::class,'detail'])->name('job_detail');

Route::post('/is-basvuru-formu-gonder',[CareerController::class,'job_apply'])->middleware('throttle:5,1')->name('job_apply');

//Talep Formu

Route::post('/talep-form-gonder',[ContactController::class,'send_form'])->middleware('throttle:5,1')->name('send_form');

Route::post('/demo-talep-form-gonder',[ContactController::class,'send_req'])->middleware('throttle:5,1')->name('send_req');

Route::post('/homepage-filter',[HomeController::class,'index'])->name('homepage_filter');

//Subscription FOOTER

Route::post('/subscription',[HomeController::class,'subscription'])->middleware('throttle:5,1')->name('subscription');

// Sadece yerel geliştirme: bilgisayarda olmayan yüklenmiş görselleri canlı siteden göster.
// Yerelde var olan dosyalar her zaman önce yerelden gelir (bu rotaya hiç düşmez).
// CV'ler kişisel veri olduğu için canlıdan çekilmez.
if (app()->environment('local')) {
    Route::get('storage/{path}', function (string $path) {
        abort_if(str_starts_with($path, 'cv/') || str_contains($path, '..'), 404);

        return redirect()->away(rtrim(config('app.live_site_url'), '/') . '/storage/' . $path);
    })->where('path', '.*')->withoutMiddleware([\App\Http\Middleware\SetLanguage::class]);
}

Route::get('{any}', function () {
    return redirect()->route('homepage');
});