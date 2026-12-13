<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nuevaapuesta;
use App\Models\Blog;

class NuevaapuestaController extends Controller
{
    //
        public function index()
    {
        $nuevaapuesta = Nuevaapuesta::all();
        $blog = Blog::all();
        
        return view('paginas.nuevaapuesta', compact('nuevaapuesta', 'blog'));
    }
    
}
