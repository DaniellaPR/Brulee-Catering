<?php
namespace App\Http\Controllers;
use App\Services\CarritoService;
use App\Services\UsuarioSesionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class CarritoController extends Controller
{
     public function __construct(
        private CarritoService $carritoService,
        private UsuarioSesionService $usuarioSesionService
    ) {}

    private function cedulaCliente(): ?string
    {
        return $this->usuarioSesionService->cedulaCliente();
    }

    public function items()
    {
        $ced = $this->cedulaCliente();
        if (!$ced) return response()->json(['error' => 'No autenticado'], 401);

        return response()->json(
            $this->carritoService->obtenerItems($ced)
        );
    }

    public function agregar(Request $request)   
    {
        try {
            $ced = $this->cedulaCliente();
            if (!$ced) {
                return response()->json(['error' => 'No autenticado'], 401);
            }

            $data = $request->validate([
                'pro_codigo' => 'required|string',
                'cantidad'   => 'required|integer|min:1|max:99',
            ]);

            $resultado = $this->carritoService->agregarProducto(
                $ced,
                strtoupper(trim($data['pro_codigo'])),
                (int) $data['cantidad']
            );

            return response()->json([
                'success' => true,
                'items'   => $resultado['items'],
                'total'   => $resultado['total']
            ]);

        } catch (\Throwable $e) {

            \Log::error('Error al agregar producto al carrito', [
                'mensaje' => $e->getMessage(),
                'archivo' => $e->getFile(),
                'linea'   => $e->getLine(),
            ]);

            return response()->json([
                'error' => $e->getMessage(), // 👈 CLAVE
            ], 500);
        }
    }


    public function eliminar(Request $request)
    {
        $ced = $this->cedulaCliente();
        if (!$ced) return response()->json(['error' => 'No autenticado'], 401);

        $data = $request->validate(['pro_codigo' => 'required|string']);

        $resultado = $this->carritoService->eliminarProducto(
            $ced,
            strtoupper(trim($data['pro_codigo']))
        );

        return response()->json([
            'success' => true,
            'items'   => $resultado['items'],
            'total'   => $resultado['total']
        ]);
    }

    public function vaciar()
    {
        $ced = $this->cedulaCliente();
        if (!$ced) return response()->json(['error' => 'No autenticado'], 401);

        $this->carritoService->vaciarCarrito($ced);

        return response()->json(['success' => true, 'total' => 0]);
    }
}
