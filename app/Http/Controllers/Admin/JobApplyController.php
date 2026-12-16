<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobApply;
use App\Models\Theme;
use App\Support\CvFiles;

class JobApplyController extends Controller
{
    public function __construct()
    {
        return $this->middleware('adminauth:admin');
    }
    
    public function home()
    {
        $d['theme'] = Theme::where('id', 1)->first();
        $d['data'] = array(
            'button' => array(
                'route' => 'admin.jobapply.add',
                'title' => '#',
            ),
            'pagetitle' => 'İş Başvuruları',
            'records' => JobApply::count(),
            'has_search' => null
        );
        // Silinen başvurular listelenmez; en yeni başvuru en üstte
        $d['jobapplies'] = JobApply::with('job_detail.office')->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->paginate(10);
        return view('backend.pages.jobapply', $d);
    }
    /** CV'yi indirir. CV'ler korumalı klasörde olduğundan yalnızca admin girişiyle erişilebilir. */
    public function cv($ja_guid)
    {
        $apply = JobApply::where('ja_guid', $ja_guid)->firstOrFail();
        $path = CvFiles::path($apply->cv);
        abort_if(is_null($path), 404, 'CV dosyası bulunamadı.');

        $res = response()->download($path, CvFiles::downloadName($apply->fullname, $path), [
            'Content-Type' => CvFiles::mime($path),
            'X-Content-Type-Options' => 'nosniff',
        ]);
        // Kişisel veri: tarayıcı/proxy önbelleğinde tutulmasın
        $res->setPrivate();
        $res->headers->addCacheControlDirective('no-store');

        return $res;
    }

    public function delete($ja_guid)
    {
        $apply = JobApply::where('ja_guid', $ja_guid)->first();
        if (is_null($apply)) {
            return redirect()->back()->with('error', 'İş başvurusu daha önce silinmiş veya mevcut değil.');
        }

        // KVKK: silinen başvurunun CV dosyası da sunucudan kaldırılır
        $cvPath = CvFiles::path($apply->cv);
        if ($cvPath) {
            @unlink($cvPath);
        }
        $apply->delete();

        return redirect()->back()->with('success', 'İş başvurusu ve CV dosyası silindi.');
    }

    public function readed($ja_guid)
    {
        $apply = JobApply::where('ja_guid', $ja_guid)->first();
        if (is_null($apply)) {
            return redirect()->back()->with('error', 'İş başvurusu bulunamadı.');
        }
        $apply->readed = '1';
        $apply->update();

        return redirect()->back()->with('success', 'Başvuru okundu olarak işaretlendi.');
    }
}
