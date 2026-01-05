<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalData' => 10245,
            'akurasi' => 95,
            'mitra' => 50
        ]);
    }
}
