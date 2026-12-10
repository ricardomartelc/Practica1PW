<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

// Pago del pedido con PayPal (API REST con el cliente HTTP de Laravel, sin SDK).
// Flujo: pagar() crea la orden en PayPal -> el usuario paga en PayPal -> retorno() captura el pago.
// Si PAYPAL_MODE no es "sandbox" (o faltan claves) se usa una SIMULACIÓN, que NO es PayPal real.
class PagoController extends Controller
{
    // Dirección de la API de PayPal en modo pruebas (sandbox)
    private const BASE = 'https://api-m.sandbox.paypal.com';

    // El pedido solo lo puede ver/pagar su cliente
    private function propio(Pedido $pedido)
    {
        abort_unless($pedido->cliente_id == session('cliente_id'), 403, 'Este pedido no es tuyo.');
    }

    private function esSimulado(): bool
    {
        return config('services.paypal.mode') !== 'sandbox'
            || ! config('services.paypal.client_id')
            || ! config('services.paypal.secret');
    }

    // Pantalla del pedido: datos, estado del pago y botón de pagar
    public function show(Pedido $pedido)
    {
        $this->propio($pedido);

        return view('pedidos.show', [
            'pedido' => $pedido->load('detalles.producto', 'vendedor'),
            'simulado' => $this->esSimulado(),
        ]);
    }

    // Botón "Pagar"
    public function pagar(Pedido $pedido)
    {
        $this->propio($pedido);

        if ($pedido->estado_pago === 'pagado') {
            return redirect()->route('pedidos.show', $pedido);
        }

        // --- Modo simulado: marcamos el pedido como pagado con un id falso ---
        if ($this->esSimulado()) {
            $this->marcarPagado($pedido, 'SIMULADO-' . strtoupper(substr(md5(uniqid()), 0, 12)), $pedido->total, 'EUR');

            return redirect()->route('pedidos.show', $pedido)
                ->with('aviso', 'Pago SIMULADO: no se ha usado PayPal real.');
        }

        // --- Modo sandbox ---
        // Cualquier fallo (sin conexión, certificado SSL, error de PayPal) se captura
        // para mostrar un mensaje claro en vez de romper la página.
        try {
            // 1) pedimos un token de acceso a PayPal
            $token = $this->token();

            // 2) creamos la orden de pago con el importe del pedido
            $respuesta = Http::withToken($token)->timeout(20)->post(self::BASE . '/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => 'pedido-' . $pedido->id,
                    'amount' => ['currency_code' => 'EUR', 'value' => number_format($pedido->total, 2, '.', '')],
                ]],
                'payment_source' => ['paypal' => ['experience_context' => [
                    'return_url' => route('pago.retorno', $pedido),   // URL absoluta
                    'cancel_url' => route('pago.cancelado', $pedido),
                    'user_action' => 'PAY_NOW',
                ]]],
            ]);

            // 3) buscamos el enlace al que hay que mandar al usuario para que pague
            $enlace = collect($respuesta->json('links', []))
                ->first(fn ($l) => in_array($l['rel'], ['payer-action', 'approve']));
            if (! $respuesta->successful() || ! $enlace) {
                Log::error('PayPal: no se pudo crear la orden', ['status' => $respuesta->status(), 'body' => $respuesta->body()]);

                return back()->with('problema', 'PayPal no ha podido crear la orden de pago. Inténtalo de nuevo más tarde.');
            }
        } catch (\Throwable $e) {
            Log::error('PayPal: error al crear la orden: ' . $e->getMessage());

            return back()->with('problema', 'No se pudo conectar con PayPal. Inténtalo de nuevo más tarde o revisa la configuración.');
        }

        // Guardamos el id de la orden en sesión para comprobarlo al volver
        session(['paypal_orden_' . $pedido->id => $respuesta->json('id')]);

        return redirect()->away($enlace['href']);
    }

    // PayPal devuelve aquí al usuario tras aprobar el pago: capturamos (cobramos) la orden
    public function retorno(Request $request, Pedido $pedido)
    {
        $this->propio($pedido);

        // Si se recarga esta URL con el pedido ya pagado, no se vuelve a capturar
        if ($pedido->estado_pago === 'pagado') {
            return redirect()->route('pedidos.show', $pedido);
        }

        $ordenId = session('paypal_orden_' . $pedido->id);
        if (! $ordenId || $request->query('token') !== $ordenId) {
            return redirect()->route('pedidos.show', $pedido)->with('problema', 'No se pudo verificar el pago. El pedido sigue pendiente.');
        }

        try {
            $captura = Http::withToken($this->token())->timeout(20)->withBody('', 'application/json')
                ->post(self::BASE . '/v2/checkout/orders/' . $ordenId . '/capture');
        } catch (\Throwable $e) {
            Log::error('PayPal: error al capturar: ' . $e->getMessage());

            return redirect()->route('pedidos.show', $pedido)->with('problema', 'No se pudo confirmar el pago con PayPal. El pedido sigue pendiente; si te han cobrado, contacta con nosotros.');
        }

        $pago = $captura->json('purchase_units.0.payments.captures.0');
        if ($captura->json('status') !== 'COMPLETED' || ! $pago) {
            Log::error('PayPal: captura no completada', ['status' => $captura->status(), 'body' => $captura->body()]);

            return redirect()->route('pedidos.show', $pedido)->with('problema', 'PayPal no ha completado el pago. El pedido sigue pendiente.');
        }

        // paypal_id = id de la captura (la transacción)
        $this->marcarPagado($pedido, $pago['id'], $pago['amount']['value'], $pago['amount']['currency_code']);
        session()->forget('paypal_orden_' . $pedido->id);

        return redirect()->route('pedidos.show', $pedido)->with('aviso', 'Pago completado con PayPal.');
    }

    // El usuario cancela en PayPal: el pedido queda pendiente
    public function cancelado(Pedido $pedido)
    {
        $this->propio($pedido);

        return redirect()->route('pedidos.show', $pedido)
            ->with('problema', 'Has cancelado el pago. El pedido sigue pendiente y puedes pagarlo cuando quieras.');
    }

    // Pide a PayPal un token de acceso con el client_id y el secret (lanza excepción si falla)
    private function token()
    {
        $respuesta = Http::withBasicAuth(config('services.paypal.client_id'), config('services.paypal.secret'))
            ->timeout(20)
            ->asForm()
            ->post(self::BASE . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        return $respuesta->throw()->json('access_token');
    }

    // Guarda el pago en el pedido y vacía el carrito
    private function marcarPagado(Pedido $pedido, $transaccion, $importe, $moneda)
    {
        $pedido->update([
            'estado_pago' => 'pagado',
            'paypal_id' => $transaccion,
            'importe_pagado' => $importe,
            'moneda' => $moneda,
            'fecha_pago' => now(),
        ]);

        session()->forget(['carrito', 'datos_envio']);
    }
}
