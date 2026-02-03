<?php

namespace App\Services;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;


class ProductoService
{
    public function catalogoAgrupado(): Collection
    {
        // 1️⃣ Productos (BD local)
        $productos = DB::connection('oracle')
            ->table('PRODUCTO')
            ->orderBy('pro_nombre') // Minúsculas
            ->get()
            ->groupBy('cat_codigo'); // CAMBIO: Usar minúsculas para agrupar

        if ($productos->isEmpty()) {
            return collect();
        }

        // 2️⃣ Categorías (BD remota vía DB LINK)
        $categorias = DB::connection('oracle')
            ->table(DB::raw('CATEGORIA@link_ad'))
            ->get()
            ->keyBy('cat_codigo'); // CAMBIO: Usar minúsculas para indexar

        // 3️⃣ Armar estructura FINAL
        return $productos->map(function ($items, $catCodigo) use ($categorias) {

            // Buscamos en la colección indexada por el código de categoría
            $cat = $categorias->get($catCodigo);

            return (object) [
                'codigo'      => (string) $catCodigo,
                // Si $cat existe, usamos su descripción, si no, 'Sin categoría'
                'nombre'      => $cat->cat_descripcion ?? 'Sin categoría', 
                'descripcion' => $cat->cat_descripcion ?? '', 
                'productos'   => $items->map(function ($p) {
                    return (object) [
                        'id'          => $p->pro_codigo,
                        'nombre'      => $p->pro_nombre,
                        'descripcion' => $p->pro_descripcion,
                        'precio'      => (float) $p->pro_precio_venta,
                        'imagen_url'  => $p->pro_imagen
                            ? (str_starts_with($p->pro_imagen, 'http') ? $p->pro_imagen : asset(ltrim($p->pro_imagen, '/')))
                            : asset('img/no-image.png'),
                        'alt_imagen'  => $p->pro_alt_imagen,
                    ];
                })->values(),
            ];

        })->values();
    }
    public function detalleProducto(string|int $id): Producto
    {
        return Producto::with('categoria')->findOrFail($id);
    }

    public function productosPorCategoria(string|int $categoriaId): object
    {
        $categoria = Categoria::with('productos')->find($categoriaId);

        if ($categoria) {
            return $categoria;
        }

        $productos = Producto::where('CAT_CODIGO', (string) $categoriaId)
            ->activos()
            ->get();

        if ($productos->isEmpty()) {
            throw new \RuntimeException('No hay productos para mostrar.');
        }

        return (object) [
            'id' => (string) $categoriaId,
            'nombre' => (string) $categoriaId,
            'descripcion' => null,
            'productos' => $productos,
        ];
    }

    public function productosSimilares(Producto $producto)
    {
        return Producto::where('CAT_CODIGO', $producto->CAT_CODIGO)
            ->where('PRO_CODIGO', '!=', $producto->PRO_CODIGO)
            ->activos()
            ->get();
    }
}
