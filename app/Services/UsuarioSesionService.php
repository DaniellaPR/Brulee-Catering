<?php

namespace App\Services;

use App\Models\UsuarioApp;

class UsuarioSesionService
{
    public function cedulaCliente(): ?string
    {
        $usrNombre = session('usuario_id');
        if (!$usrNombre) {
            return null;
        }

        $usuario = UsuarioApp::find($usrNombre);
        if (!$usuario) {
            return null;
        }

        return $usuario->CLI_CEDULA;
    }
}