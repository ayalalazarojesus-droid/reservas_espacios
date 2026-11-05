<?php

namespace App\Http\Controllers;

class ClienteController extends Controller
{
    public function dashboard()
    {
        return view('cliente.dashboard');
    }

    public function espacios()
    {
        return view('cliente.espacios');
    }

    public function reservar()
    {
        return view('cliente.reservar');
    }

    public function reservas()
    {
        return view('cliente.reservas');
    }
}