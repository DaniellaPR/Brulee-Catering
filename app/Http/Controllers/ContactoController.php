<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function index()
    {
        return view('contacto');
    }

    public function enviar(Request $request)
    {
        $data = $request->validate([
            'nombre'  => ['required', 'string', 'max:120'],
            'correo'  => ['required', 'email', 'max:150'],
            'mensaje' => ['required', 'string', 'max:2000'],
        ]);

        // Por ahora NO enviamos correo real (solo simulación)
        // Aquí podrías guardar en BD si quisieras.

        return redirect()
            ->route('contacto.index')
            ->with('contacto_ok', '¡Mensaje enviado! Pronto te responderemos al correo.');
    }
}
