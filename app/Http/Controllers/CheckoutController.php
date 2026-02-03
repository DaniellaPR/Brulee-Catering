<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PedidoNotaVentaService;

class CheckoutController extends Controller
{
    protected PedidoNotaVentaService $pedidoService;

    public function __construct(PedidoNotaVentaService $pedidoService)
    {
        $this->pedidoService = $pedidoService;
    }

    public function index()
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login')
                ->withErrors(['general' => 'Debes iniciar sesión para finalizar la compra.']);
        }

        try {
            $cliCedula = $this->pedidoService->obtenerCedulaPorUsuario(session('usuario_id'));
            $row = $this->pedidoService->obtenerDatosFactura($cliCedula);

            $aceptaPrevio = false;
            if ($row) {
                $flag = $row->DCF_ACEPTA_TERMINOS ?? $row->dcf_acepta_terminos ?? null;
                $aceptaPrevio = (strtoupper(trim((string) $flag)) === 'S');
            }

            return view('checkout.index', [
                'cliCedula' => $cliCedula,
                'datosFactura' => $row,
                'aceptaPrevio' => $aceptaPrevio,
            ]);
        } catch (\Throwable $e) {
            return redirect()->route('home')->with('error', 'Error al cargar el checkout: ' . $e->getMessage());
        }
    }

    public function procesar(Request $request)
    {
        if (!session()->has('usuario_id')) {
            return redirect()->route('login')
                ->withErrors(['general' => 'Debes iniciar sesión para finalizar la compra.']);
        }

        try {
            $cliCedulaSesion = $this->pedidoService->obtenerCedulaPorUsuario(session('usuario_id'));
            $dcfExistente = $this->pedidoService->obtenerDatosFactura($cliCedulaSesion);

            $aceptaPrevio = false;
            if ($dcfExistente) {
                $flag = $dcfExistente->DCF_ACEPTA_TERMINOS ?? $dcfExistente->dcf_acepta_terminos ?? null;
                $aceptaPrevio = (strtoupper(trim((string) $flag)) === 'S');
            }

            $rules = [
                'nombre' => 'required|string|max:120',
                'cedula' => 'required|digits:10',
                'direccion' => 'required|string|max:200',
                'metodo_pago' => 'required|string|max:50',
            ];

            if ($aceptaPrevio) {
                $rules = array_merge($rules, [
                    'numero_tarjeta' => 'nullable|digits:16',
                    'mes_caducidad' => 'nullable|integer|min:1|max:12',
                    'year_caducidad' => 'nullable|integer|min:1999',
                    'codigo_seguridad' => 'nullable|digits:3',
                ]);
            } else {
                $rules = array_merge($rules, [
                    'numero_tarjeta' => 'required|digits:16',
                    'mes_caducidad' => 'required|integer|min:1|max:12',
                    'year_caducidad' => 'required|integer|min:' . date('Y'),
                    'codigo_seguridad' => 'required|digits:3',
                ]);
            }

            $request->validate($rules);

            if (strtoupper(trim((string) $request->cedula)) !== $cliCedulaSesion) {
                return back()->withErrors(['cedula' => 'La cédula no coincide con tu cuenta.'])->withInput();
            }

            // Datos de tarjeta (si están vacíos, reusar guardados si existe aceptación previa)
            $tarjetaData = [
                'nombre'           => $request->nombre,
                'direccion'        => $request->direccion,
                'metodo_pago'      => $request->metodo_pago,
                'numero_tarjeta'   => $request->numero_tarjeta,
                'mes_caducidad'    => $request->mes_caducidad,
                'year_caducidad'   => $request->year_caducidad,
                'codigo_seguridad' => $request->codigo_seguridad,
            ];

            if ($aceptaPrevio && !$request->numero_tarjeta) {
                $tarjetaData['numero_tarjeta']   = $dcfExistente->DCF_NUMERO_TARJETA ?? $dcfExistente->dcf_numero_tarjeta;
                $tarjetaData['mes_caducidad']    = $dcfExistente->DCF_MES_CADUCIDAD ?? $dcfExistente->dcf_mes_caducidad;
                $tarjetaData['year_caducidad']   = $dcfExistente->DCF_YEAR_CADUCIDAD ?? $dcfExistente->dcf_year_caducidad;
                $tarjetaData['codigo_seguridad'] = $dcfExistente->DCF_CODIGO_SEGURIDAD ?? $dcfExistente->dcf_codigo_seguridad;

                if (!$tarjetaData['numero_tarjeta']) {
                    return back()->withErrors(['general' => 'Debes ingresar los datos de tu tarjeta al menos una vez.'])->withInput();
                }
            }

            DB::connection('oracle')->beginTransaction();

            $carCodigo = $this->pedidoService->obtenerCarritoCodigo($cliCedulaSesion);
            if (!$carCodigo) {
                throw new \Exception('Tu carrito está vacío.');
            }

            // Guardar/Actualizar datos de factura
            $aceptaAhora = $request->has('acepta_terminos');
            $aceptaFinal = $aceptaAhora ? 'S' : 'N';

            $this->pedidoService->guardarOActualizarDatosFactura($cliCedulaSesion, $tarjetaData, $aceptaFinal);

            // Crear Pedido y Nota de Venta
            $ndvNumero = $this->pedidoService->crearDesdeCarrito(
                $carCodigo,
                $cliCedulaSesion,
                $request->direccion,
                $request->input('comentario')
            );

            // Vaciar carrito
            DB::connection('oracle')->table('DETALLE_CARRITO')->where('CAR_CODIGO', $carCodigo)->delete();
            DB::connection('oracle')->table('CARRITO')->where('CAR_CODIGO', $carCodigo)->update(['CAR_MONTO_TOTAL' => 0]);

            // Si no aceptó términos de guardado, eliminar los datos de factura (limpieza post-compra)
            if (!$aceptaAhora) {
                $this->pedidoService->eliminarDatosFactura($cliCedulaSesion);
            }

            DB::connection('oracle')->commit();

            return redirect()->route('notaventa.show', $ndvNumero)
                ->with('purchase_success', '¡Compra realizada con éxito! N° Nota de venta: ' . $ndvNumero);

        } catch (\Throwable $e) {
            DB::connection('oracle')->rollBack();
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }
}
