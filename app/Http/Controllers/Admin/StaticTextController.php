<?php

namespace App\Http\Controllers\Admin;

use App\Models\Theme;
use App\Models\StaticText;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

class StaticTextController extends Controller
{
  public function __construct()
  {
    $this->middleware('adminauth:admin');
  }

  public function home()
  {
    $d['page_title'] = 'Statik Metinler';
    $d['theme'] = Theme::where('id', 1)->first();

    // arama: anahtar, tanım veya değerde geçen metin; dil filtresi isteğe bağlı
    $q = trim((string) request('q'));
    $lang = request('lang');
    $d['static_texts'] = StaticText::when($q !== '', function ($query) use ($q) {
        $query->where(function ($w) use ($q) {
          $w->where('key', 'like', '%' . $q . '%')
            ->orWhere('label', 'like', '%' . $q . '%')
            ->orWhere('value', 'like', '%' . $q . '%');
        });
      })
      ->when($lang, function ($query) use ($lang) {
        $query->where('lang_code', $lang);
      })
      ->orderBy('key')->orderBy('lang_code')
      ->paginate(25)->withQueryString();

    $d['data'] = array(
      'button' => array(
        'title' => 'Metin Ekle',
        'id' => 'metinekle'
      ),
      'pagetitle' => 'Statik Metinler',
      'records' => null,
      'has_search' => null
    );
    return view('backend.pages.static_texts', $d);
  }

  public function add(Request $r)
  {
    $check = StaticText::where('key', $r->key)->where('lang_code', $r->lang_code)->first();
    if (!is_null($check)) {
      return redirect()->back()->with('error', 'Girdiğiniz isimde metin bulunmaktadır.');
    }
    $text = new StaticText();
    $text->key = $r->key;
    $text->label = $r->label;
    $text->value = self::cleanValue($r->value);
    $text->lang_code = $r->lang_code;
    $text->save();

    return redirect()->back();
  }

  public function update(Request $r)
  { {
      $update = StaticText::where('id', $r->id)->first();
      $update->label = $r->label;
      $update->value = self::cleanValue($r->value);
      $update->update();
      return redirect()->back()->with('success', 'Metin başarıyla güncellendi.');
    }
  }

  public function delete(Request $r)
  {
    StaticText::findOrFail($r->id)->delete();
    return redirect()->back()->with('success', 'Metin silindi.');
  }

  /**
   * Editör tek satırlık düz metni bile <p>...</p> içine alıyor; sitede bu metinler düz yazı
   * olarak basıldığından etiketler görünüyordu. İçinde başka etiket olmayan tek paragraf açılır,
   * bağlantı/biçim içeren metinlere dokunulmaz.
   */
  private static function cleanValue($value)
  {
    $value = trim((string) $value);
    if ($value === '<p><br></p>') {
      return '';
    }
    if (preg_match('#^<p>(.*)</p>$#s', $value, $m) && strpos($m[1], '<') === false) {
      return trim(html_entity_decode(str_replace('&nbsp;', ' ', $m[1]), ENT_QUOTES, 'UTF-8'));
    }
    return $value;
  }
}
