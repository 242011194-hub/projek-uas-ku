<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashController extends Controller
{
    // Fungsi khusus untuk mengatur halaman utama admin
    public function index()
    {
        return view('layouts.partials.isi');
    }

    public function LandingPage()
{
    // WAJIB sama persis dengan nama file: LandingPage.blade.php
    return view('LandingPage'); 
}
}