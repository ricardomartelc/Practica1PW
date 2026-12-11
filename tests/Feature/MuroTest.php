<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Práctica 6: muros de vendedores y usuarios.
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
        $this->get('/muro/usuarios')->assertRedirect('/login');
        $this->get('/muro/vendedores')->assertRedirect('/login');
        $this->post('/muro/usuarios', ['titulo' => 'a', 'cuerpo' => 'b'])->assertRedirect('/login');
    }

    public function test_cliente_ve_y_publica_en_el_muro_de_usuarios(): void
    {
        $this->withSession(['cliente_id' => 1])->get('/muro/usuarios')
            ->assertOk()->assertSee('Muro de usuarios');

        $this->post('/muro/usuarios', ['titulo' => 'Hola', 'cuerpo' => 'Mi primer mensaje'])
            ->assertRedirect('/muro/usuarios');
        $this->get('/muro/usuarios')->assertSee('Mi primer mensaje');
    }

    public function test_vendedor_ve_y_publica_en_el_muro_de_vendedores(): void
    {
        $this->withSession(['vendedor_id' => 1])->get('/muro/vendedores')
            ->assertOk()->assertSee('Muro de vendedores');

        $this->post('/muro/vendedores', ['titulo' => 'Oferta', 'cuerpo' => 'Hoy hay tomates'])
            ->assertRedirect('/muro/vendedores');
        $this->get('/muro/vendedores')->assertSee('Hoy hay tomates');
    }

    public function test_cada_usuario_solo_entra_en_su_muro(): void
    {
        $this->withSession(['cliente_id' => 1])->get('/muro/vendedores')->assertRedirect('/muro/usuarios');
        $this->post('/muro/vendedores', ['titulo' => 'x', 'cuerpo' => 'y'])->assertRedirect('/muro/usuarios');
        $this->assertSame(0, Mensaje::where('titulo', 'x')->count());

        $this->flushSession();
        $this->withSession(['vendedor_id' => 1])->get('/muro/usuarios')->assertRedirect('/muro/vendedores');
    }

    public function test_titulo_y_cuerpo_demasiado_largos_se_rechazan(): void
    {
        $this->withSession(['cliente_id' => 1]);

        $this->post('/muro/usuarios', ['titulo' => str_repeat('a', 65), 'cuerpo' => 'ok'])
            ->assertSessionHasErrors('titulo');
        $this->post('/muro/usuarios', ['titulo' => 'ok', 'cuerpo' => str_repeat('a', 256)])
            ->assertSessionHasErrors('cuerpo');
        $this->post('/muro/usuarios', ['titulo' => '', 'cuerpo' => ''])
            ->assertSessionHasErrors(['titulo', 'cuerpo']);

        // Los límites exactos sí valen
        $this->post('/muro/usuarios', ['titulo' => str_repeat('a', 64), 'cuerpo' => str_repeat('b', 255)])
            ->assertSessionHasNoErrors();
    }

    public function test_guarda_el_user_id_de_la_sesion_y_muestra_el_nombre(): void
    {
        // Aunque el formulario intente colar otro user_id, se usa el de la sesión (cliente 1 = Ana)
        $this->withSession(['cliente_id' => 1])
            ->post('/muro/usuarios', ['titulo' => 'Test', 'cuerpo' => 'Autor', 'user_id' => 3]);

        $mensaje = Mensaje::where('titulo', 'Test')->first();
        $this->assertSame(1, $mensaje->user_id);
        $this->assertSame('usuarios', $mensaje->muro);
        $this->get('/muro/usuarios')->assertSee('Ana');

        // Muro de vendedores: se muestra el nombre del puesto
        $this->flushSession();
        $this->withSession(['vendedor_id' => 2])
            ->post('/muro/vendedores', ['titulo' => 'Queso', 'cuerpo' => 'Nuevo']);
        $this->assertSame(2, Mensaje::where('titulo', 'Queso')->first()->user_id);
        $this->get('/muro/vendedores')->assertSee('Lácteos y Quesos Artesanos');
    }
}
