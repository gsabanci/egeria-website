<?php

namespace App\Http\Controllers\Admin;

use Str;
use App\Models\Theme;
use App\Models\Library;
use App\Support\LibraryFiles;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\LibraryCategory;
use Illuminate\Support\Facades\Validator;

class LibraryController extends Controller
{
    public function __construct()
    {
        return $this->middleware('adminauth:admin');
    }
    public function home()
    {
        $d['library_categories'] = LibraryCategory::where('lang_code', 'tr')->get();
        // En son eklenen doküman en üstte
        $d['libraries'] = Library::with("category")->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->paginate(10);
        $d['theme'] = Theme::where('id', 1)->first();
        $d['library_count'] = Library::count();
        $d['max_mb'] = LibraryFiles::maxMb();
        $d['data'] = array(
            'button' => array(
                'id' => 'addDoc',
                'title' => 'Döküman Ekle',
            ),
            'pagetitle' => 'Kütüphane',
            'records' => $d['library_count'],
            'has_search' => null
        );

        return view('backend.pages.libraries', $d);
    }

    public function add(Request $r)
    {
        $v = $this->validator($r, true);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        $lib = new Library();
        $lib->library_guid = Str::uuid();
        $lib->lang_code = $r->lang_code;
        $this->fill($lib, $r);

        $lib->image = $this->storeUpload($r->file('image'), 'library/cover', ['jpg', 'jpeg', 'png', 'webp']);
        $lib->docname = LibraryFiles::store($r->file('docname'));

        $lib->save();

        return redirect()->back()->with('success', 'Döküman başarıyla eklendi.');
    }

    public function update(Request $r)
    {
        $lib = Library::where("library_guid", $r->library_guid)->first();
        if (is_null($lib)) {
            return redirect()->back()->with('error', 'Döküman daha önce silinmiş veya mevcut değil.');
        }

        $v = $this->validator($r, false);
        if ($v->fails()) {
            return redirect()->back()->withErrors($v)->withInput();
        }

        $this->fill($lib, $r);

        if ($r->hasFile('image')) {
            $lib->image = $this->storeUpload($r->file('image'), 'library/cover', ['jpg', 'jpeg', 'png', 'webp']);
        }

        if ($r->hasFile('docname')) {
            $old = $lib->docname;
            $lib->docname = LibraryFiles::store($r->file('docname'));
            // Eski dosyayı yalnızca başka bir kayıt (ör. diğer dildeki aynı doküman) kullanmıyorsa sil
            if ($old && !Library::withTrashed()->where('id', '<>', $lib->id)->where('docname', $old)->exists()) {
                LibraryFiles::delete($old);
            }
        }

        $lib->update();

        return redirect()->back()->with('success', 'Döküman başarıyla güncellendi.');
    }

    public function delete(Request $r)
    {
        $lib = Library::where("library_guid", $r->library_guid)->first();
        if (is_null($lib)) {
            return redirect()->back()->with('error', 'Döküman daha önce silinmiş veya mevcut değil.');
        }
        $lib->delete();

        return redirect()->back()->with('success', 'Döküman başarıyla silindi.');
    }

    /** Admin önizlemesi: pasif dokümanlar da açılabilir */
    public function file($library_guid)
    {
        $lib = Library::where('library_guid', $library_guid)->firstOrFail();
        return LibraryFiles::response($lib);
    }

    private function fill(Library $lib, Request $r): void
    {
        $lib->title = $r->title;
        $lib->slug = $r->slug;
        $lib->short_desc = $r->short_desc;
        $lib->long_desc = $r->long_desc;
        $lib->is_active = $r->is_active;
        $lib->order = $r->order;

        // Site kategoriyi slug ile okur; guid dokümanın dilindeki kategoriden doldurulur
        $lib->library_category_slug = $r->library_category_slug ?: null;
        $lib->library_category_guid = $r->library_category_slug
            ? LibraryCategory::where('slug', $r->library_category_slug)->where('lang_code', $lib->lang_code)->value('library_category_guid')
            : null;
    }

    private function validator(Request $r, bool $isNew)
    {
        $v = Validator::make($r->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:191',
            'library_category_slug' => 'nullable|string|exists:library_categories,slug',
            'lang_code' => $isNew ? 'required|string|exists:languages,code' : 'nullable',
            'is_active' => 'required|in:0,1',
            'order' => 'nullable|integer|min:0|max:10000',
            'image' => ($isNew ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:5120',
            'docname' => ($isNew ? 'required' : 'nullable') . '|file',
        ], [
            'title.required' => 'Döküman başlığı zorunludur.',
            'slug.required' => 'Tanımlayıcı (URL başlığı) zorunludur.',
            'image.required' => 'Kapak resmi seçiniz.',
            'image.image' => 'Kapak resmi JPG, PNG ya da WebP olmalıdır.',
            'image.mimes' => 'Kapak resmi JPG, PNG ya da WebP olmalıdır.',
            'image.max' => 'Kapak resmi en fazla 5 MB olabilir.',
            'image.uploaded' => 'Kapak resmi yüklenemedi (en fazla 5 MB).',
            'docname.required' => 'Döküman dosyası seçiniz.',
            'docname.uploaded' => 'Döküman yüklenemedi. Dosya en fazla ' . LibraryFiles::maxMb() . ' MB olabilir.',
        ]);

        $v->after(function ($v) use ($r) {
            if ($r->hasFile('docname') && !$v->errors()->has('docname')) {
                $err = LibraryFiles::validationError($r->file('docname'));
                if ($err) {
                    $v->errors()->add('docname', $err);
                }
            }
        });

        return $v;
    }
}
