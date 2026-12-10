<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

// Práctica 5: prueba el flujo carrito -> compra -> pago (simulado). Usa BBDD en memoria.
class CompraTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();                                  // clientes, vendedores, productos...
        config(['services.paypal.mode' => 'simulado']);
    }

    public function test_paginas_legales_y_footer(): void
    {
        foreach (['/aviso-legal', '/privacidad', '/cookies', '/condiciones-de-compra'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/miPortal')->assertSee('Aviso legal')->assertSee('Condiciones de compra');
    }

    public function test_compra_completa_con_pago_simulado(): void
    {
        $sesion = ['cliente_id' => 1, 'nombre_usuario' => 'Ana'];

        // producto 1 del puesto 1
        $this->withSession($sesion)->post('/carrito/anadir', ['vendedor_id' => 1, 'producto_id' => 1, 'cantidad' => 2])
            ->assertSessionHas('carrito.lineas.1', 2);

        $this->post('/compra', [
            'nombre' => 'Ana García', 'direccion' => 'Calle 1', 'codigo_postal' => '35001',
            'ciudad' => 'Las Palmas', 'telefono' => '600000000', 'acepta' => '1',
        ])->assertRedirect('/compra/resumen');

        $this->get('/compra/resumen')->assertOk()->assertSee('Resumen de la compra');
        $this->post('/compra/confirmar');

        $pedido = Pedido::latest('id')->first();
        $this->assertSame('pendiente', $pedido->estado_pago);
        $this->assertSame(1, $pedido->detalles()->count());
        $this->assertEquals(4.40, $pedido->total);

        $this->post('/pedidos/' . $pedido->id . '/pagar');
        $pedido->refresh();
        $this->assertSame('pagado', $pedido->estado_pago);
        $this->assertSame('EUR', $pedido->moneda);
        $this->assertStringStartsWith('SIMULADO', $pedido->paypal_id);
        $this->assertNull(session('carrito'));
        $this->get('/pedidos/' . $pedido->id)->assertOk()->assertSee('Pago completado')->assertSee('SIMULADO');
        $this->get('/carrito')->assertOk();
        $this->get('/puestos/1')->assertOk()->assertSee('Añadir');
        $this->get('/productos/1')->assertOk()->assertSee('Añadir');
    }

    public function test_no_se_puede_comprar_en_el_propio_puesto(): void
    {
        // Cliente con el mismo email que el vendedor 1
        $cliente = Cliente::create(['nif' => '99999999Z', 'email' => 'lahuerta@example.com', 'password' => 'secreto1', 'nombre' => 'Dueño']);

        $this->withSession(['cliente_id' => $cliente->id])
            ->post('/carrito/anadir', ['vendedor_id' => 1, 'producto_id' => 1, 'cantidad' => 1])
            ->assertSessionHas('problema')
            ->assertSessionMissing('carrito');
    }

    public function test_carrito_de_un_solo_puesto(): void
    {
        $this->withSession(['cliente_id' => 1])
            ->post('/carrito/anadir', ['vendedor_id' => 1, 'producto_id' => 1, 'cantidad' => 1]);
        $this->post('/carrito/anadir', ['vendedor_id' => 2, 'producto_id' => 7, 'cantidad' => 1])
            ->assertSessionHas('problema');
        $this->assertSame(1, session('carrito.vendedor_id'));
    }

    public function test_login_registro_y_acceso_restringido(): void
    {
        $this->get('/carrito')->assertRedirect('/login');
        $this->get('/login')->assertOk();
        $this->get('/registro')->assertOk();

        $this->post('/login', ['tipo' => 'cliente', 'email' => 'ana.garcia@example.com', 'password' => 'password'])
            ->assertSessionHas('cliente_id', 1);

        $this->post('/logout');
        $this->post('/registro', [
            'nif' => '11111111H', 'email' => 'nuevo@example.com', 'password' => 'abc123',
            'password_confirmation' => 'abc123', 'nombre' => 'Nuevo',
        ])->assertSessionHas('cliente_id');
    }

    // Flujo PayPal sandbox con respuestas FALSAS de PayPal (Http::fake): no usa claves ni red
    public function test_flujo_paypal_sandbox_con_respuestas_simuladas(): void
    {
        config(['services.paypal.mode' => 'sandbox', 'services.paypal.client_id' => 'x', 'services.paypal.secret' => 'y']);
        $pedido = Pedido::create(['cliente_id' => 1, 'vendedor_id' => 1, 'fecha' => now(), 'total' => 4.40, 'estado_pago' => 'pendiente']);

        Http::fake([
            '*/v1/oauth2/token' => Http::response(['access_token' => 'tok']),
            '*/v2/checkout/orders' => Http::response(['id' => 'ORDEN1', 'links' => [['rel' => 'payer-action', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=ORDEN1']]]),
            '*/v2/checkout/orders/ORDEN1/capture' => Http::response(['status' => 'COMPLETED', 'purchase_units' => [['payments' => ['captures' => [['id' => 'CAP123', 'amount' => ['value' => '4.40', 'currency_code' => 'EUR']]]]]]]),
        ]);

        $this->withSession(['cliente_id' => 1])->post('/pedidos/' . $pedido->id . '/pagar')
            ->assertRedirect('https://www.sandbox.paypal.com/checkoutnow?token=ORDEN1');

        // El importe y las URL absolutas viajan en la orden
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/v2/checkout/orders')
            && $r['purchase_units'][0]['amount']['value'] === '4.40'
            && $r['purchase_units'][0]['amount']['currency_code'] === 'EUR'
            && str_starts_with($r['payment_source']['paypal']['experience_context']['return_url'], 'http'));

        // Token distinto -> no se marca pagado
        $this->get('/pedidos/' . $pedido->id . '/paypal/retorno?token=OTRO');
        $this->assertSame('pendiente', $pedido->fresh()->estado_pago);

        $this->get('/pedidos/' . $pedido->id . '/paypal/retorno?token=ORDEN1');
        $pedido->refresh();
        $this->assertSame('pagado', $pedido->estado_pago);
        $this->assertSame('CAP123', $pedido->paypal_id);
        $this->assertSame('EUR', $pedido->moneda);
        $this->assertNotNull($pedido->fecha_pago);
    }

    public function test_paypal_cancelado_y_error_dejan_el_pedido_pendiente(): void
    {
        config(['services.paypal.mode' => 'sandbox', 'services.paypal.client_id' => 'x', 'services.paypal.secret' => 'y']);
        $pedido = Pedido::create(['cliente_id' => 1, 'vendedor_id' => 1, 'fecha' => now(), 'total' => 4.40, 'estado_pago' => 'pendiente']);

        $this->withSession(['cliente_id' => 1])->get('/pedidos/' . $pedido->id . '/paypal/cancelado')->assertSessionHas('problema');

        Http::fake(['*' => Http::response(['error' => 'x'], 401)]);
        $this->post('/pedidos/' . $pedido->id . '/pagar')->assertSessionHas('problema');
        $this->assertSame('pendiente', $pedido->fresh()->estado_pago);
    }
}
