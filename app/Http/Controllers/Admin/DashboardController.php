<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $isDown = file_exists(storage_path('framework/down'));
        return view('admin.dashboard', compact('isDown'));
    }
}
