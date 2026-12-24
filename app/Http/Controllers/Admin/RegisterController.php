<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;

class RegisterController extends Controller
{
    // 新規登録画面を表示する
    public function showRegisterForm()
    {
        return view('admin.register');
    }

    // 管理者情報を登録する
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        Admin::registerAdmin($validated);
        return redirect()->route('admin.login');
    }
}
