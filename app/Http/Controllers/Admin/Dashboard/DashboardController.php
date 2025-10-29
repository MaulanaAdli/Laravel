<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    // Tampilkan halaman dashboard admin
    public function index()
    {
        // Akan menampilkan view resources/views/admin/dashboard.blade.php
        return view('admin.index');
    }
}
