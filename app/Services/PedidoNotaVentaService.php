<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class PedidoNotaVentaService
{
    /* =====================================================
     * MÉTODOS DE NEGOCIO (MVC)
     * ===================================================== */

    /**
     * Obtiene la cédula del cliente dado su nombre de usuario de sesión.
     */
    public function obtenerCedulaPorUsuario(string $usrNombre): string
    {
        $row = DB::connection('oracle')->table('USUARIO_APP')
            ->where('USR_NOMBRE', $usrNombre)
            ->first();

        $ced = $row->CLI_CEDULA ?? $row->cli_cedula ?? null;

        if (!$ced) {
            throw new \Exception('No se pudo identificar al cliente.');
        }

        return strtoupper(trim((string) $ced));
    }

    /**
     * Obtiene los últimos datos de factura guardados para un cliente.
     */
    public function obtenerDatosFactura(string $cliCedula): ?object
    {
        return DB::connection('oracle')->table('DATOS_CLI_FACTURA')
            ->whereRaw('TRIM(CLI_CEDULA) = ?', [$cliCedula])
            ->orderByDesc('DCF_CODIGO')
            ->first();
    }

    /**
     * Guarda o actualiza los datos de facturación del cliente.
     */
    public function guardarOActualizarDatosFactura(string $cliCedula, array $data, string $aceptaTerminos): string
    {
        $existente = $this->obtenerDatosFactura($cliCedula);

        $payload = [
            'CLI_CEDULA'           => $cliCedula,
            'DCF_NOMBRE'           => $data['nombre'],
            'DCF_DIRECCION'        => $data['direccion'],
            'DCF_METODO_PAGO'      => $data['metodo_pago'],
            'DCF_NUMERO_TARJETA'   => $data['numero_tarjeta'],
            'DCF_MES_CADUCIDAD'    => (int) $data['mes_caducidad'],
            'DCF_YEAR_CADUCIDAD'   => (int) $data['year_caducidad'],
            'DCF_CODIGO_SEGURIDAD' => $data['codigo_seguridad'],
            'DCF_ACEPTA_TERMINOS'  => $aceptaTerminos,
        ];

        if ($existente) {
            $dcfCodigo = $existente->DCF_CODIGO ?? $existente->dcf_codigo;
            DB::connection('oracle')->table('DATOS_CLI_FACTURA')
                ->where('DCF_CODIGO', $dcfCodigo)
                ->update($payload);
        } else {
            $dcfCodigo = $this->generarCodigoSeguro10();
            $payload['DCF_CODIGO'] = $dcfCodigo;
            DB::connection('oracle')->table('DATOS_CLI_FACTURA')->insert($payload);
        }

        return $dcfCodigo;
    }

    /**
     * Elimina los datos de factura si el usuario no aceptó términos de guardado.
     */
    public function eliminarDatosFactura(string $cliCedula): void
    {
        DB::connection('oracle')->table('DATOS_CLI_FACTURA')
            ->whereRaw('TRIM(CLI_CEDULA) = ?', [$cliCedula])
            ->delete();
    }

    /**
     * Obtiene el código del carrito activo para un cliente.
     */
    public function obtenerCarritoCodigo(string $cliCedula): ?string
    {
        $car = DB::connection('oracle')->table('CARRITO')
            ->whereRaw('TRIM(CLI_CEDULA) = ?', [$cliCedula])
            ->orderByDesc('CAR_CODIGO')
            ->first();

        return $car ? (string) ($car->CAR_CODIGO ?? $car->car_codigo) : null;
    }

    public function crearDesdeCarrito(
        string $carCodigo,
        string $cliCedula,
        ?string $ubicacion = null,
        ?string $comentario = null
    ): string {

        // 0) Obtener carrito e ítems
        $items = DB::connection('oracle')
            ->table('DETALLE_CARRITO')
            ->where('CAR_CODIGO', $carCodigo)
            ->selectRaw('
                PRO_CODIGO   as pro_codigo,
                DCT_CANTIDAD as cantidad,
                DCT_MONTO    as monto
            ')
            ->get();

        if ($items->count() <= 0) {
            throw new \Exception('Tu carrito está vacío.');
        }

        /* =====================================================
         * PASO 1: CREAR PEDIDO (A)
         * ===================================================== */

        $pddCodigo = $this->generarCodigoSeguro10();

        $this->insertRemote('PEDIDO', [
            'PDD_CODIGO'      => $pddCodigo,
            'CLI_CEDULA'      => $cliCedula,
            'PDD_COMENTARIO'  => $comentario ?? 'Pedido desde ecommerce',
            'PDD_ESTADO'      => 'A',
            'PDD_UBICACION'   => $ubicacion ?? 'NO DEFINIDA',
            'PDD_MONTO_TOTAL' => 0,
            'PDD_ABONO'       => 0,
        ]);

        /* =====================================================
         * PASO 2: DETALLES DEL PEDIDO
         * ===================================================== */

        foreach ($items as $it) {
            $proCodigo = trim($it->pro_codigo);
            $cantidad  = (int) $it->cantidad;
            $monto     = (float) $it->monto;

            if (!$proCodigo || $cantidad <= 0) {
                throw new \Exception('Detalle de carrito inválido');
            }

            $this->insertRemote('DETALLE_PEDIDO', [
                'PRO_CODIGO'   => $proCodigo,
                'PDD_CODIGO'   => $pddCodigo,
                'DPP_CANTIDAD' => $cantidad,
                'DPP_MONTO'    => $monto,
            ]);

            usleep(10000);
        }

        /* =====================================================
         * PASO 3: FINALIZAR PEDIDO
         * ===================================================== */

        $this->updateRemote('PEDIDO', ['PDD_ESTADO' => 'I'], $pddCodigo);

        /* =====================================================
         * PASO 4: NOTA DE VENTA
         * ===================================================== */

        $ndvNumero = $this->generarCodigoSeguro10();
        $sucCodigo = $this->obtenerSucursalCodigo();

        $this->insertRemote('NOTA_VENTA', [
            'NDV_NUMERO'        => $ndvNumero,
            'SUC_CODIGO'        => $sucCodigo,
            'PDD_CODIGO'        => $pddCodigo,
            'NDV_FECHA_EMISION' => DB::raw('SYSDATE'),
            'NDV_MONTO_TOTAL'   => 0,
            'NDV_RESPONSABLE'   => $cliCedula,
            'NDV_DESCRIPCION'   => 'E',
        ]);

        usleep(5000);
        DB::connection('oracle')->commit();

        foreach ($items as $it) {
            $this->insertRemote('DETALLE_NOTA_VENTA', [
                'NDV_NUMERO'   => $ndvNumero,
                'PRO_CODIGO'   => trim($it->pro_codigo),
                'DNV_CANTIDAD' => (int)$it->cantidad,
                'DNV_MONTO'    => (float)$it->monto,
            ]);

            usleep(5000);
        }

        return $ndvNumero;
    }

    /* =====================================================
     * HELPERS REMOTOS
     * ===================================================== */

    private function insertRemote(string $table, array $data): void
    {
        $tryTables = [$table, $table . '@LINK_AD'];

        $cols = [];
        $vals = [];
        $bindings = [];

        foreach ($data as $col => $val) {
            $cols[] = $col;
            if ($val instanceof \Illuminate\Database\Query\Expression) {
                $vals[] = $val->getValue(DB::connection('oracle')->getQueryGrammar());
            } else {
                $vals[] = '?';
                $bindings[] = $val;
            }
        }

        $sqlBase = "INSERT INTO %s (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")";

        foreach ($tryTables as $t) {
            try {
                $sql = sprintf($sqlBase, $t);
                DB::connection('oracle')->statement($sql, $bindings);
                return;
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), 'ORA-00942')) {
                    continue;
                }
                throw $e;
            }
        }
    }

    private function updateRemote(string $table, array $data, string $pkValue): void
    {
        $pk = $this->getPrimaryKeyColumn($table);
        $tryTables = [$table, $table . '@LINK_AD'];

        $sets = [];
        $bindings = [];

        foreach ($data as $col => $val) {
            if ($val instanceof \Illuminate\Database\Query\Expression) {
                $sets[] = "$col = " . $val->getValue(DB::connection('oracle')->getQueryGrammar());
            } else {
                $sets[] = "$col = ?";
                $bindings[] = $val;
            }
        }

        $bindings[] = $pkValue;
        $sqlBase = "UPDATE %s SET " . implode(', ', $sets) . " WHERE $pk = ?";

        foreach ($tryTables as $t) {
            try {
                $sql = sprintf($sqlBase, $t);
                DB::connection('oracle')->statement($sql, $bindings);
                return;
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), 'ORA-00942')) {
                    continue;
                }
                throw $e;
            }
        }

        throw new \Exception("No se pudo actualizar $table");
    }

    public function selectRemote(string $table, string $pkValue)
    {
        $pk = $this->getPrimaryKeyColumn($table);
        $tryTables = [$table, $table . '@LINK_AD'];

        foreach ($tryTables as $t) {
            try {
                return DB::connection('oracle')->table($t)
                    ->where($pk, $pkValue)
                    ->first();
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), 'ORA-00942')) {
                    continue;
                }
                throw $e;
            }
        }
        return null;
    }

    private function obtenerSucursalCodigo(): string
    {
        try {
            $val = DB::connection('oracle')->table('SUCURSAL')
                ->value('SUC_CODIGO');
            if ($val) return (string)$val;
        } catch (\Throwable $e) {
            if (!str_contains($e->getMessage(), 'ORA-00942')) {
                throw $e;
            }
        }

        try {
            $row = DB::connection('oracle')
                ->selectOne('SELECT SUC_CODIGO FROM SUCURSAL@LINK_AD FETCH FIRST 1 ROWS ONLY');
            
            $suc = $row->SUC_CODIGO ?? $row->suc_codigo ?? null;
            if ($suc) return (string)$suc;
        } catch (\Throwable $e) {
            // Ignorar errores de tabla no encontrada en el link y pasar al fallback
        }

        // Fallback: Si no se encuentra ninguna sucursal, usamos una por defecto (ej: 'S001')
        // esto evita el error ORA-01400 que bloquea la compra.
        return 'S001';
    }

    private function generarCodigoSeguro10(): string
    {
        return substr(
            date('ymdHis') . random_int(100, 999),
            0,
            10
        );
    }

    private function getPrimaryKeyColumn(string $table): string
    {
        return [
            'PEDIDO'             => 'PDD_CODIGO',
            'DETALLE_PEDIDO'     => 'PDD_CODIGO',
            'NOTA_VENTA'         => 'NDV_NUMERO',
            'DETALLE_NOTA_VENTA' => 'NDV_NUMERO',
            'SUCURSAL'           => 'SUC_CODIGO',
            'DATOS_CLI_FACTURA'  => 'DCF_CODIGO',
        ][$table] ?? 'ID';
    }
}
