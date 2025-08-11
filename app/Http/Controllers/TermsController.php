<?php

namespace App\Http\Controllers;

class TermsController extends Controller
{
    /**
     * Tampilkan halaman Syarat & Ketentuan.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('terms');
    }
}
