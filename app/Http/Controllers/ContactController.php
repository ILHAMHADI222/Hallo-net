<?php

namespace App\Http\Controllers;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman Kontak.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('contact');
    }
}
