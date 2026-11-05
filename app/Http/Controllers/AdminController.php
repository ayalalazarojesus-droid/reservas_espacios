<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function espacios()
    {
        return view('admin.espacios');
    }

    public function crearEspacio()
    {
        return view('admin.crear-espacio');
    }

    public function reservas()
    {
        return view('admin.reservas');
    }
}