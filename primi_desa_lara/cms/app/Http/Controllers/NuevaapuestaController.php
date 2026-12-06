<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nuevaapuesta;

class NuevaapuestaController extends Controller
{
    //
        public function index()
    {
        $nuevaapuesta = Nuevaapuesta::all();
        return view('paginas.nuevaapuesta', compact('nuevaapuesta'));
    }
    
}
