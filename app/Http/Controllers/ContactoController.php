<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function formulario()
    {
        return view('contacto');
    }

    public function enviar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:150',
            'mensaje' => 'required|string|max:500'
        ]);

        return view('contacto', [
            'mensajeExito' => 'Gracias por contactarnos. Hemos recibido tu solicitud.'
        ]);
    }
}