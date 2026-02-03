<?php

namespace App\Http\Controllers;

use App\Services\ProductoService;

class ProductoController extends Controller
{
    public function __construct(
        private ProductoService $productoService
    ) {}

    public function index()
    {
        $categorias = $this->productoService->catalogoAgrupado();
        return view('productos.index', compact('categorias'));
    }


    public function show($id)
    {
        $producto = $this->productoService->detalleProducto($id);
        $productosSimilares = $this->productoService->productosSimilares($producto);

        return view('productos.show', compact('producto', 'productosSimilares'));
    }


    public function porCategoria($id)
    {
        $categoria = $this->productoService->productosPorCategoria($id);
        return view('productos.categoria', compact('categoria'));
    }
}
