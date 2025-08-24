<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthCTRL extends Controller
{
    public function register()
    {
        return view('auth.register');
    }
    public function create(Request $request)
    {
        $dataform = $request->all();

        $dataform['password'] = Hash::make($request->password);
        User::create($dataform);
    }
    public function login()
    {
        return view('auth.login');
    }
    public function enter(Request $request)
    {
        // اعتبارسنجی داده‌های ورودی
        $user = User::where('phone', $request->phone)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            return redirect()->route('home.page');
        }

        // در صورت عدم موفقیت در ورود
        else {
            return back()->withErrors([
                'phone' => 'شماره تلفن یا رمز عبور وارد شده صحیح نیست.',
            ])->onlyInput('phone');
        }
    }
    // خروج کاربر
    public function logout(Request $request)
    {
        Auth::logout();

        // باطل کردن session و بازسازی token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }




}
