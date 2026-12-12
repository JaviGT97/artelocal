<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CuentaController extends Controller
{
    public function index(Request $peticion): View
    {
        $usuario = $peticion->user();
        $usuario->load('tienda');

        return view('cuenta.index', ['usuario' => $usuario]);
    }
}
