<?php

namespace App\Services;
use App\Services\PerfilService;

use App\Models\UsuarioApp;
use Illuminate\Support\Facades\DB;

class PerfilService
{
    public function obtenerPerfil(string $usuarioNombre): array
    {
        $usuario = UsuarioApp::find($usuarioNombre);

        if (!$usuario) {
            throw new \Exception('Usuario no encontrado');
        }

        $cliCedula = $usuario->CLI_CEDULA ?? $usuario->cli_cedula ?? null;
        if (!$cliCedula) {
            throw new \Exception('Perfil incompleto');
        }

        $row = DB::connection('oracle')
            ->table('CLIENTE')
            ->select('CLI_CORREO')
            ->where('CLI_CEDULA', (string)$cliCedula)
            ->first();

        return [
            'nombre' => (string) ($usuario->USR_NOMBRE ?? ''),
            'correo' => (string) ($row?->CLI_CORREO ?? ''),
        ];
    }

    public function eliminarCuenta(string $usuarioNombre): void
    {
        $usuario = UsuarioApp::find($usuarioNombre);
        if (!$usuario) {
            throw new \Exception('Usuario no encontrado');
        }

        $cliCedula = $usuario->CLI_CEDULA ?? null;
        if (!$cliCedula) {
            throw new \Exception('Perfil incompleto');
        }

        DB::connection('oracle')->transaction(function () use ($usuario, $cliCedula) {
            UsuarioApp::where('USR_NOMBRE', $usuario->USR_NOMBRE)->delete();

            DB::connection('oracle')->table('CLIENTE')
                ->where('CLI_CEDULA', (string)$cliCedula)
                ->delete();
        });
    }

    public function actualizarPerfil(array $data): void
    {
        if (!session()->has('usuario_id')) {
            throw new \Exception('No autenticado');
        }

        $usrNombre = session('usuario_id');

        $u = DB::connection('oracle')
            ->table('USUARIO_APP')
            ->select('CLI_CEDULA')
            ->where('USR_NOMBRE', $usrNombre)
            ->first();

        if (!$u) {
            throw new \Exception('Usuario no encontrado');
        }

        $cedulaRaw = $u->CLI_CEDULA ?? $u->cli_cedula ?? null;

        $cedula = $cedulaRaw !== null
            ? strtoupper(trim((string) $cedulaRaw))
            : null;

        if ($cedula === null || $cedula === '') {
            throw new \Exception('No se encontró la cédula asociada al usuario.');
        }


        if (!$cedula) {
            throw new \Exception('No se encontró la cédula asociada al usuario.');
        }

        DB::connection('oracle')->beginTransaction();

        try {
            $updated = DB::connection('oracle')
                ->table('CLIENTE')
                ->whereRaw('TRIM(CLI_CEDULA) = ?', [$cedula])
                ->update([
                    'CLI_CORREO'   => $data['correo'],
                    'CLI_TELEFONO' => $data['telefono'] ?? null,
                ]);

            if ($updated === 0) {
                throw new \Exception("Cliente no encontrado para actualizar.");
            }

            DB::connection('oracle')->commit();

        } catch (\Throwable $e) {
            DB::connection('oracle')->rollBack();
            throw $e;
        }
    }

}
