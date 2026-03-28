<?php
namespace App\Http\Controllers\KetuaTim;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('ketua-tim.dashboard');
    }
}