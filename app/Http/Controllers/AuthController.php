<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function mostrarLogin()
    {
        return view('auth.login');
    }

    public function mostrarRegistro()
    {
        return view('auth.registro');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|min:3|max:50',
            'contrasena' => 'required|string|min:6|max:50',
        ]);

        try {
            $usr = $this->authService->intentarLogin($request->nombre, $request->contrasena);

            // Guardar usuario en sesión
            $usrNombre = (string) (($usr->USR_NOMBRE ?? $usr->usr_nombre) ?? $request->nombre);
            session(['usuario_id' => $usrNombre]);

            return redirect()->route('home')->with('success', '¡Bienvenido/a!');

        } catch (\Throwable $e) {
            return back()
                ->withErrors(['auth' => $e->getMessage()])
                ->withInput();
        }
    }

    public function registro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|min:3|max:50',
            'cedula' => 'required|digits:10',
            'correo' => [
                'required',
                'email',
                'max:320',
                'regex:/@(gmail\.com|hotmail\.com|outlook\.com)$/i',
            ],
            'telefono' => 'nullable|string|max:14',
            'contrasena' => 'required|string|min:6|max:50|confirmed',
        ]);

        try {
            $usrNombre = $this->authService->registrarUsuario($request->all());

            session(['usuario_id' => $usrNombre]);

            return redirect()->route('home')->with('success', 'REGISTRO EXITOSO. ¡BIENVENIDO/A!');

        } catch (\Throwable $e) {
            $msg = 'Lo sentimos, hubo un problema técnico al crear tu cuenta. Por favor intenta nuevamente más tarde.';
            if (str_contains($e->getMessage(), 'ORA-00001')) {
                $msg = 'Ya existe una cuenta registrada con estos datos.';
            }

            return back()
                ->withErrors(['general' => $e->getMessage() ?: $msg])
                ->withInput();
        }
    }

    public function logout(Request $request)
    {
        $request->session()->forget('usuario_id');

        return redirect()
            ->route('home')
            ->with('success', 'Sesión cerrada.');
    }
}

