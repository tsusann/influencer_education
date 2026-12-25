<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TopController extends Controller
{
    // 管理者トップ画面を表示する
    public function index()
    {
        return view('admin.top');
    }
}