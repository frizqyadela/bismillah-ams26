<?php
namespace App\Http\Controllers\TimKeuangan;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return redirect()->route('tim-keuangan.dashboard');
    }
}