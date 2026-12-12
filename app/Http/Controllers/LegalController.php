<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function avisoLegal(): View
    {
        return view('legal.aviso-legal');
    }

    public function privacidad(): View
    {
        return view('legal.privacidad');
    }

    public function terminos(): View
    {
        return view('legal.terminos');
    }

    public function cookies(): View
    {
        return view('legal.cookies');
    }
}
