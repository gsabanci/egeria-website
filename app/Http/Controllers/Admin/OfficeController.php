<?php

namespace App\Http\Controllers\Admin;

use App\Support\Countries;
use App\Support\Phone;
use Illuminate\Validation\Rule;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;
use App\Models\Office;
use App\Models\Theme;
use Str;

class OfficeController extends Controller
{
    public function __construct()
    {
        return $this->middleware('adminauth:admin');
    }
    
    public function home()
    {
        $d['theme'] = Theme::where('id',1)->first();
        $d['offices'] = Office::paginate(10);
        $d['offices_count']=Office::get()->count();
        $d['cities']=City::whereNotNull('country_code')->orderBy('country_code')->orderBy('id')->get();
        $d['countries']=Countries::all();
        $d['data'] = array(
            'button' => array(
                'title' => 'Ofis Ekle',
                'id' => 'ofisekle',
            ),
            'pagetitle' => 'Ofisler',
            'records' => $d['offices_count'],
            'has_search' => null
        );
        
        return view('backend.pages.office',$d);
    }
    public function office_add(Request $r)
    {
        // $check=office::where('title',$r->title)->first();
        // if (!is_null($check)) {
        // return redirect()->back()->with('error','Girdiğiniz isimde Ofisiniz bulunmaktadır.');
        // }
        $this->validateOffice($r);

        $office=new office();
        $office->office_guid=Str::uuid();
        $office->title=$r->title;
        $office->address=$r->address;
        $office->city_guid=$r->city_guid;
        $office->country_code=strtoupper($r->country_code);
        $office->phone=Phone::forCountry($r->phone, $office->country_code);
        $office->email=$r->email;
        $office->queue=$r->queue;
        $office->is_active=$r->is_active;
        $office->lang_code=$r->lang_code;
        $office->save();

        return redirect()->back()->with('success', 'Ofis başarıyla eklendi.');
    }
    public function office_edit(Request $r)
    {
        $this->validateOffice($r);

        $office=Office::where('office_guid',$r->office_guid)->firstOrFail();
        $office->title=$r->title;
        $office->address=$r->address;
        $office->city_guid=$r->city_guid;
        $office->country_code=strtoupper($r->country_code);
        $office->phone=Phone::forCountry($r->phone, $office->country_code);
        $office->email=$r->email;
        $office->queue=$r->queue;
        $office->is_active=$r->is_active;
        $office->update();
        return redirect()->back()->with('success','Başarıyla Düzenlendi');
    }
    private function validateOffice(Request $r): void
    {
        $r->validate([
            'country_code' => ['required', Rule::in(array_keys(Countries::all()))],
            'city_guid' => [
                'required',
                Rule::exists('cities', 'city_guid')
                    ->where('country_code', strtoupper((string) $r->country_code))
                    ->whereNull('deleted_at'),
            ],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s-]*$/'],
        ], [
            'country_code.required' => 'Lütfen ülke seçin.',
            'country_code.in' => 'Geçersiz ülke seçimi.',
            'city_guid.required' => 'Lütfen şehir seçin.',
            'city_guid.exists' => 'Seçilen şehir bu ülkeye ait değil.',
            'phone.regex' => 'Telefon numarası yalnızca rakam içermelidir.',
        ]);
    }

    public function office_delete($office_guid)
    {
       
        $office=Office::where('office_guid',$office_guid)->first();
        $office->delete();
        return redirect()->back()->with('success','Ofis başarıyla silindi.');
    }
}
