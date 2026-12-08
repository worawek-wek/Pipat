<?php

namespace App\Http\Controllers;

use App\Http\Request\LoginRequest;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    /**
     * Show specified view.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function loginView()
    {
        return view('login.main', [
            'layout' => 'login'
        ]);
    }

    /**
     * Authenticate login user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login(LoginRequest $request)
    {
        if (!\Auth::attempt([
            'email' => $request->email,
            'password' => $request->password
        ])) {
            throw new \Exception('Wrong email or password.');
        }

        // ล็อกอินใหม่ทุกครั้งให้โหมดข้อมูลทดสอบเริ่มที่ "ปิด" เสมอ
        session()->forget('test_data_mode');
    }

    /**
     * Logout user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        \Auth::logout();
        // ล้าง session ทั้งหมด (เช่น branch_id) ไม่ให้ค้างไปถึงคนที่ login ต่อบนเบราว์เซอร์เดียวกัน
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('login');
    }
}
