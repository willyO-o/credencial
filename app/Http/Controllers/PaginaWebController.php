<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaWebController extends Controller
{
    public function index()
    {
        return view('public.index');
    }

    public function velzon(string $file = 'index')
    {
        return view('velzon.' . $file);
    }

    public function horarios()
    {
        return view('public.horarios');
    }

    public function quienesSomos()
    {
        return view('public.quienes-somos');
    }

    public function contacto()
    {
        return view('public.contacto');
    }

    public function reglamento()
    {
        return view('public.reglamento');
    }

    public function inscripciones()
    {
        return view('public.inscripciones');
    }

}
