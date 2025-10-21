<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AuthRequest;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{

    public function index(){

        // if (Auth::id() > 0) {
        //     toastr()->success('Đăng nhập thành công');
        //     return redirect()->route('dashboard.index');
        // } else {
            return view('backend.auth.login');
        //}
    }

    public function login(AuthRequest $request){
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ];
        if (Auth::attempt($credentials)) {
    
            $user = Auth::user();

            if ($user->publish === 1) {

                $request->session()->regenerate();
            
                toastr()->success('Đăng nhập thành công');
                return redirect()->route('dashboard.index');
            } else {
                // Đăng xuất người dùng nếu trường publish không bằng 1
                Auth::logout();
                toastr()->error('Tài khoản của bạn chưa được kích hoạt.');
                return redirect()->route('auth.admin');
            }
        }

        toastr()->error('Email hoặc Mật khẩu không chính xác');
        return redirect()->route('auth.admin');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        toastr()->info('Bạn đã đăng xuất khỏi hệ thống');
        return redirect()->route('auth.admin');
    }

 
}
