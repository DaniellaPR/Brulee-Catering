<?php

namespace App\Http\Controllers;

use App\Services\PerfilService;
use App\Models\UsuarioApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerfilController extends Controller
{
    public function __construct(private PerfilService $perfilService)
    {}

    public function obtenerPerfil()
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        try {
            return response()->json(
                $this->perfilService->obtenerPerfil(session('usuario_id'))
            );
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function eliminarCuenta()
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        try {
            $this->perfilService->eliminarCuenta(session('usuario_id'));
            return response()->json([
                'success' => true,
                'mensaje' => 'Tu cuenta ha sido eliminada exitosamente.',
            ]);
        } catch (\Throwable $e) {            
            return response()->json([
                'mensaje' => 'Error al eliminar la cuenta. Por favor, inténtalo de nuevo.',
            ], 500);
        }
    }   


    public function actualizarNombre(Request $request)
    {
        // Mantener el botón, pero NO cambiar username (PK en Oracle)
        return response()->json([
            'success' => false,
            'message' => 'Por seguridad, el nombre de usuario no se puede cambiar.',
        ], 422);
    }

    public function verificarPedidos()
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['error' => 'No autenticado'], 401);
        }

        return response()->json([
            'success' => true,
            'tienePedidos' => false,
        ]);
    }

    
    public function datos()
    {
        if (!session()->has('usuario_id')) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        try {
            return response()->json(
                $this->perfilService->obtenerPerfil(session('usuario_id'))
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function actualizar(Request $request)
    {
        $data = $request->validate([
            'correo'   => ['required', 'email', 'max:320'],
            'telefono' => ['nullable', 'regex:/^\d{7,14}$/'],
        ], [
            'correo.required' => 'El correo es obligatorio.',
            'correo.email'    => 'Ingresa un correo válido.',
            'correo.max'      => 'El correo es demasiado largo.',
            'telefono.regex'  => 'El teléfono debe tener entre 7 y 14 dígitos.',
        ]);

        try {
            $this->perfilService->actualizarPerfil($data);
            return response()->json(['success' => true]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
