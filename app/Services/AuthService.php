<?php

namespace App\Services;

use App\Models\Cliente;
use App\Models\UsuarioApp;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Intenta autenticar a un usuario por nombre y contraseña.
     * Lanzará una excepción si las credenciales son inválidas.
     */
    public function intentarLogin(string $nombre, string $contrasena): object
    {
        $usr = UsuarioApp::query()
            ->where('USR_NOMBRE', $nombre)
            ->first();

        if (!$usr) {
            throw new \Exception('No existe una cuenta con ese usuario. Regístrate primero.');
        }

        $hash = sha1((string) $contrasena);
        $guardada = trim((string) (($usr->USR_CONTRASENA ?? $usr->usr_contrasena) ?? ''));

        if (!hash_equals($guardada, $hash)) {
            throw new \Exception('Contraseña incorrecta.');
        }

        return $usr;
    }

    /**
     * Realiza el registro completo de un nuevo usuario, incluyendo la sincronización
     * de datos de cliente entre la base de datos local y la administrativa.
     */
    public function registrarUsuario(array $data): string
    {
        $usrNombre = trim((string) $data['nombre']);
        $cliCedula = strtoupper(trim((string) $data['cedula']));
        $cliCorreo = trim((string) $data['correo']);
        $cliTelefono = isset($data['telefono']) ? trim((string) $data['telefono']) : null;
        $contrasena = $data['contrasena'];

        // 1) Verificar si el usuario ya existe
        $existeUsuario = DB::connection('oracle')
            ->table('USUARIO_APP')
            ->whereRaw('TRIM(USR_NOMBRE) = ?', [$usrNombre])
            ->exists();

        if ($existeUsuario) {
            throw new \Exception('ESE NOMBRE DE USUARIO YA ESTÁ EN USO.');
        }

        // 2) Obtener empresa configurada
        $empCedulaRuc = Cliente::obtenerEmpresaCedulaRuc();
        if (!$empCedulaRuc) {
            throw new \Exception('NO EXISTE UNA EMPRESA CONFIGURADA EN LA BASE DE DATOS.');
        }
        $empCedulaRuc = strtoupper(trim((string) $empCedulaRuc));

        DB::connection('oracle')->beginTransaction();

        try {
            // 3) Asegurar CLIENTE en base de datos administrativa (remota)
            $this->asegurarClienteRemoto($cliCedula, $empCedulaRuc, $cliCorreo, $cliTelefono);

            // 4) Asegurar CLIENTE en base de datos local (ecommerce)
            $this->asegurarClienteLocal($cliCedula, $empCedulaRuc, $cliCorreo, $cliTelefono);

            // 5) Insertar USUARIO_APP
            DB::connection('oracle')->table('USUARIO_APP')->insert([
                'USR_NOMBRE'     => $usrNombre,
                'CLI_CEDULA'     => $cliCedula,
                'USR_CONTRASENA' => sha1((string) $contrasena),
            ]);

            DB::connection('oracle')->commit();

            return $usrNombre;

        } catch (\Throwable $e) {
            DB::connection('oracle')->rollBack();
            throw $e;
        }
    }

    /**
     * Asegura que el cliente exista en la base de datos administrativa usando un MERGE.
     */
    private function asegurarClienteRemoto(string $cedula, string $empresa, string $correo, ?string $telefono): void
    {
        try {
            DB::connection('oracle')->statement("
                MERGE INTO CLIENTE@LINK_AD C
                USING (SELECT ? AS CLI_CEDULA FROM DUAL) S
                ON (TRIM(C.CLI_CEDULA) = TRIM(S.CLI_CEDULA))
                WHEN NOT MATCHED THEN
                INSERT (CLI_CEDULA, EMP_CEDULA_RUC, CLI_CORREO, CLI_TELEFONO)
                VALUES (?, ?, ?, ?)
            ", [$cedula, $cedula, $empresa, $correo, $telefono]);
        } catch (\Throwable $e) {
            $raw = (string) $e->getMessage();
            // Si ya existe por una carrera de condiciones u otra razón, ignoramos si es error de PK
            if (!str_contains($raw, 'ORA-00001')) {
                throw $e;
            }
        }
    }

    /**
     * Asegura que el cliente exista localmente.
     */
    private function asegurarClienteLocal(string $cedula, string $empresa, string $correo, ?string $telefono): void
    {
        try {
            DB::connection('oracle')->table('CLIENTE')->insert([
                'CLI_CEDULA'     => $cedula,
                'EMP_CEDULA_RUC' => $empresa,
                'CLI_CORREO'     => $correo,
                'CLI_TELEFONO'   => $telefono,
            ]);
        } catch (\Throwable $e) {
            $raw = (string) $e->getMessage();

            // Si ya existe (PK_CLIENTE), está bien.
            if (str_contains($raw, 'ORA-00001') && str_contains($raw, 'PK_CLIENTE')) {
                return;
            }

            // Si es otro error, verificamos si realmente existe localmente
            $existeLocal = DB::connection('oracle')
                ->table('CLIENTE')
                ->whereRaw('TRIM(CLI_CEDULA) = ?', [$cedula])
                ->exists();

            if (!$existeLocal) {
                throw $e;
            }
        }
    }
}
