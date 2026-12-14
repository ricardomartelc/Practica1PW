<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Práctica 6: muro de vendedores y muro de usuarios (una sola URL, /muro).
class MuroTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();   // cliente 1 = Ana, vendedor 1 = La Huerta Verde
    }

    public function test_visitante_es_redirigido_al_login(): void
    {
        $this->get('/muro')->assertRedirect('/login');
        $this->post('/muro', ['titulo' => 'a', 'cuerpo' => 'b'])->assertRedirect('/login');
    }

    public function test_cliente_ve_y_publica_en_el_muro_de_usuarios(): void
    {
        $this->withSession(['cliente_id' => 1])->get('/muro')
            ->assertOk()->assertSee('Muro de usuarios');

        $this->post('/muro', ['titulo' => 'Hola', 'cuerpo' => 'Mi primer mensaje'])
            ->assertRedirect('/muro');
        $this->get('/muro')->assertSee('Mi primer mensaje');
    }

    public function test_vendedor_ve_y_publica_en_el_muro_de_vendedores(): void
    {
        $this->withSession(['vendedor_id' => 1])->get('/muro')
            ->assertOk()->assertSee('Muro de vendedores');

        $this->post('/muro', ['titulo' => 'Oferta', 'cuerpo' => 'Hoy hay tomates'])
            ->assertRedirect('/muro');
        $this->get('/muro')->assertSee('Hoy hay tomates');
    }

    public function test_cada_muro_solo_muestra_sus_mensajes(): void
    {
        $this->withSession(['vendedor_id' => 1])
            ->post('/muro', ['titulo' => 'Solo vendedores', 'cuerpo' => 'Privado del gremio']);

        $this->flushSession();
        $this->withSession(['cliente_id' => 1])->get('/muro')
            ->assertDontSee('Privado del gremio');
    }

    public function test_titulo_y_cuerpo_demasiado_largos_se_rechazan(): void
    {
        $this->withSession(['cliente_id' => 1]);

        $this->post('/muro', ['titulo' => str_repeat('a', 65), 'cuerpo' => 'ok'])
            ->assertSessionHasErrors('titulo');
        $this->post('/muro', ['titulo' => 'ok', 'cuerpo' => str_repeat('a', 256)])
            ->assertSessionHasErrors('cuerpo');
        $this->post('/muro', ['titulo' => '', 'cuerpo' => ''])
            ->assertSessionHasErrors(['titulo', 'cuerpo']);

        // Los límites exactos sí valen
        $this->post('/muro', ['titulo' => str_repeat('a', 64), 'cuerpo' => str_repeat('b', 255)])
            ->assertSessionHasNoErrors();
    }

    public function test_guarda_el_user_id_de_la_sesion_y_muestra_el_nombre(): void
    {
        // Aunque el formulario intente colar otro user_id, se usa el de la sesión (cliente 1 = Ana)
        $this->withSession(['cliente_id' => 1])
            ->post('/muro', ['titulo' => 'Test', 'cuerpo' => 'Autor', 'user_id' => 3]);

        $mensaje = Mensaje::where('titulo', 'Test')->first();
        $this->assertSame(1, (int) $mensaje->user_id);
        $this->assertSame('usuarios', $mensaje->muro);
        $this->get('/muro')->assertSee('Ana');

        // Muro de vendedores: se muestra el nombre del puesto
        $this->flushSession();
        $this->withSession(['vendedor_id' => 2])
            ->post('/muro', ['titulo' => 'Queso', 'cuerpo' => 'Nuevo']);
        $this->assertSame(2, (int) Mensaje::where('titulo', 'Queso')->first()->user_id);
        $this->get('/muro')->assertSee('Lácteos y Quesos Artesanos');
    }
}
