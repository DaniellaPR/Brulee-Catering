<?php

namespace App\Http\Controllers;

use App\Models\NotaDeVenta;

class NotaVentaController extends Controller
{
    public function comprobante($ndvNumero)
    {
        $ndvNumero = trim((string) $ndvNumero);

        $nota = NotaDeVenta::buscarPorNumero($ndvNumero);

        if (!$nota) {
            return redirect()->route('home')
                ->withErrors(['general' => 'No se encontró la nota de venta solicitada.']);
        }

        return view('notaventa', [
            'nota' => $nota
        ]);
    }


}
