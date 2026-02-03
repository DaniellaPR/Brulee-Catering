<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CarritoService
{
    public function obtenerItems(string $cliCedula): array
    {
        $car = $this->obtenerCarrito($cliCedula);

        if (!$car) {
            return ['items' => [], 'total' => 0];
        }

        $rows = DB::connection('oracle')
            ->table('DETALLE_CARRITO D')
            ->join('PRODUCTO P', 'P.PRO_CODIGO', '=', 'D.PRO_CODIGO')
            ->where('D.CAR_CODIGO', $car['codigo'])
            ->select([
                'P.PRO_CODIGO AS id',
                'P.PRO_NOMBRE AS nombre',
                'P.PRO_PRECIO_VENTA AS precio',
                'D.DCT_CANTIDAD AS cantidad',
                'P.PRO_IMAGEN AS imagen',
                'P.PRO_ALT_IMAGEN AS alt_imagen',
            ])
            ->get();

        $items = $rows->map(fn ($r) => [
            'id'         => (string)($r->id ?? ''),
            'nombre'     => (string)($r->nombre ?? ''),
            'precio'     => (float)($r->precio ?? 0),
            'cantidad'   => (int)($r->cantidad ?? 0),
            'monto'      => (float)(($r->precio ?? 0) * ($r->cantidad ?? 0)),
            'imagen'     => $this->normalizarImagen($r->imagen ?? ''),
            'alt_imagen' => (string)($r->alt_imagen ?? ''),
        ])->values();

        $total = $this->recalcularTotal($car['codigo']);

        return ['items' => $items, 'total' => $total];
    }

    public function agregarProducto(string $cliCedula, string $proCodigo, int $cantidad): array
    {
        return DB::connection('oracle')->transaction(function () use ($cliCedula, $proCodigo, $cantidad) {

            // 1️⃣ Buscar el producto
            $producto = DB::connection('oracle')->table('PRODUCTO')
                ->where('PRO_CODIGO', $proCodigo)
                ->first();

            if (!$producto) {
                throw new \Exception('Producto no encontrado');
            }

            $precio = (float)($producto->PRO_PRECIO_VENTA ?? 0);
            $carCodigo = $this->obtenerOCrearCarrito($cliCedula);

            // 2️⃣ Buscar si el producto ya está en el carrito usando alias en mayúsculas
            $det = DB::connection('oracle')->table('DETALLE_CARRITO')
                ->where('CAR_CODIGO', $carCodigo)
                ->where('PRO_CODIGO', $proCodigo)
                ->select(
                    'DCT_CANTIDAD as CANTIDAD',
                    'DCT_MONTO as MONTO'
                )
                ->first();

            if ($det) {
                $cantActual = (int)($det->CANTIDAD ?? $det->cantidad ?? 0);
                $nuevaCant = $cantActual + $cantidad;

                DB::connection('oracle')->table('DETALLE_CARRITO')
                    ->where('CAR_CODIGO', $carCodigo)
                    ->where('PRO_CODIGO', $proCodigo)
                    ->update([
                        'DCT_CANTIDAD' => $nuevaCant,
                        'DCT_MONTO'    => $precio * $nuevaCant,
                    ]);
            } else {
                DB::connection('oracle')->table('DETALLE_CARRITO')->insert([
                    'CAR_CODIGO'   => $carCodigo,
                    'PRO_CODIGO'   => $proCodigo,
                    'DCT_CANTIDAD' => $cantidad,
                    'DCT_MONTO'    => $precio * $cantidad,
                ]);
            }

            // 3️⃣ Recalcular total del carrito
            $total = $this->recalcularTotal($carCodigo);

            // 4️⃣ Traer items actualizados para JS
            $items = DB::connection('oracle')->table('DETALLE_CARRITO as d')
            ->join('PRODUCTO as p', 'd.PRO_CODIGO', '=', 'p.PRO_CODIGO')
            ->where('d.CAR_CODIGO', $carCodigo)
            ->select(
                'd.PRO_CODIGO as id',
                'p.PRO_NOMBRE as nombre',
                DB::raw('d.DCT_CANTIDAD as cantidad'), // ⚠ alias en minúscula
                DB::raw('d.DCT_MONTO as monto'),
                DB::raw('p.PRO_PRECIO_VENTA as precio'),
                'p.PRO_IMAGEN as imagen',
                'p.PRO_ALT_IMAGEN as alt_imagen'
            )
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'nombre' => $item->nombre,
                    'cantidad' => (int)($item->cantidad ?? 0), // ahora sí existe
                    'precio' => (float)($item->precio ?? 0),
                    'monto' => (float)($item->monto ?? 0),
                    'imagen' => $item->imagen,
                    'alt_imagen' => $item->alt_imagen,
                ];
            });


            // 5️⃣ Devolver estructura que espera JS
            return [
                'items' => $items,
                'total' => (float)$total,
            ];
        });
    }


    public function eliminarProducto(string $cliCedula, string $proCodigo): array
    {
        $car = $this->obtenerCarrito($cliCedula);
        if (!$car) return ['items' => [], 'total' => 0];

        DB::connection('oracle')->table('DETALLE_CARRITO')
            ->where('CAR_CODIGO', $car['codigo'])
            ->where('PRO_CODIGO', $proCodigo)
            ->delete();

        return $this->obtenerItems($cliCedula);
    }

    public function vaciarCarrito(string $cliCedula): void
    {
        $car = $this->obtenerCarrito($cliCedula);
        if (!$car) return;

        DB::connection('oracle')->table('DETALLE_CARRITO')
            ->where('CAR_CODIGO', $car['codigo'])
            ->delete();

        DB::connection('oracle')->table('CARRITO')
            ->where('CAR_CODIGO', $car['codigo'])
            ->update(['CAR_MONTO_TOTAL' => 0]);
    }

    /* ================== PRIVADOS ================== */

    private function obtenerCarrito(string $cliCedula): ?array
    {
        $car = DB::connection('oracle')
            ->table('CARRITO')
            ->where('CLI_CEDULA', $cliCedula)
            ->orderByDesc('CAR_CODIGO')
            ->first();

        if (!$car) return null;

        return ['codigo' => (string)($car->CAR_CODIGO ?? $car->car_codigo ?? '')];
    }

    private function obtenerOCrearCarrito(string $cliCedula): string
    {
        $car = DB::connection('oracle')
            ->table('CARRITO')
            ->where('CLI_CEDULA', $cliCedula)
            ->orderByDesc('CAR_CODIGO')
            ->first();

        if ($car) {
            return (string)($car->CAR_CODIGO ?? $car->car_codigo ?? '');
        }

        // Crear nuevo carrito
        $rowMax = DB::connection('oracle')
            ->table('CARRITO')
            ->selectRaw("NVL(MAX(TO_NUMBER(CAR_CODIGO)), 0) AS MAX_NUM")
            ->whereRaw("REGEXP_LIKE(CAR_CODIGO, '^[0-9]+$')")
            ->first();

        $maxNum = (int)($rowMax->MAX_NUM ?? $rowMax->max_num ?? 0);

        $nuevo = str_pad((string)($maxNum + 1), 10, '0', STR_PAD_LEFT);

        DB::connection('oracle')->table('CARRITO')->insert([
            'CAR_CODIGO' => $nuevo,
            'CLI_CEDULA' => $cliCedula,
            'CAR_MONTO_TOTAL' => 0,
        ]);

        return $nuevo;
    }


    private function recalcularTotal(string $carCodigo): float
    {
        $row = DB::connection('oracle')
            ->table('DETALLE_CARRITO')
            ->where('CAR_CODIGO', $carCodigo)
            ->selectRaw('NVL(SUM(DCT_MONTO),0) TOTAL')
            ->first();

        $total = (float)($row->TOTAL ?? $row->total ?? 0);

        DB::connection('oracle')->table('CARRITO')
            ->where('CAR_CODIGO', $carCodigo)
            ->update(['CAR_MONTO_TOTAL' => $total]);

        return $total;
    }

    private function normalizarImagen(string $img): string
    {
        $img = trim($img);
        if ($img && !preg_match('/^https?:\/\//i', $img)) {
            return asset(ltrim($img, '/'));
        }
        return $img;
    }
}
