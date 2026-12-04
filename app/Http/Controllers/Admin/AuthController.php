<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Validator;


class AuthController extends Controller
{
    public function __construct()
    {
        return $this->middleware('guest:admin')->except('logout');
    }

    public function login()
    {
        return view('backend.modules.auth.login');
    }

    public function do_login(Request $r)
    {
        $rules = [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
        $validate =  Validator::make($r->all(), $rules);
        if ($validate->fails()) {
            return redirect()->route('admin.login')->with('error', 'Gerekli alanları boş bırakmayınız.');
        }

        // Kullanıcının var olup olmadığı ayrıca belirtilmez (kayıtlı e-postaların tahmin edilmesini önlemek için)
        if (Auth::guard('admin')->attempt(['email' => $r->email, 'password' => $r->password], true)) {
            $r->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('successLogin', 'Başarıyla giriş yaptınız.');
        }

        return redirect()->route('admin.login')->with('error', 'E-posta adresi veya şifre hatalı.');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flush();
        return redirect()->route('admin.login');
    }
}
