<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_registro_correcto_crea_un_cliente_y_autentica(): void
    {
        $respuesta = $this->post('/registro', [
            'nombre' => 'Lucía Artesana',
            'email' => 'lucia@ejemplo.es',
            'contrasena' => 'contrasena-segura',
            'contrasena_confirmation' => 'contrasena-segura',
        ]);

        $respuesta->assertRedirect(route('cuenta'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'lucia@ejemplo.es',
            'rol' => 'cliente',
        ]);
    }

    public function test_el_registro_con_email_duplicado_falla_la_validacion(): void
    {
        User::factory()->create(['email' => 'lucia@ejemplo.es']);

        $respuesta = $this->post('/registro', [
            'nombre' => 'Otra Lucía',
            'email' => 'lucia@ejemplo.es',
            'contrasena' => 'contrasena-segura',
            'contrasena_confirmation' => 'contrasena-segura',
        ]);

        $respuesta->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_el_acceso_correcto_autentica(): void
    {
        $usuario = User::factory()->create(['email' => 'lucia@ejemplo.es']);

        $respuesta = $this->post('/acceso', [
            'email' => 'lucia@ejemplo.es',
            'contrasena' => 'password',
        ]);

        $respuesta->assertRedirect(route('cuenta'));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_el_acceso_con_contrasena_incorrecta_no_autentica(): void
    {
        User::factory()->create(['email' => 'lucia@ejemplo.es']);

        $respuesta = $this->post('/acceso', [
            'email' => 'lucia@ejemplo.es',
            'contrasena' => 'no-es-esta',
        ]);

        $respuesta->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_un_invitado_en_cuenta_es_redirigido_al_acceso(): void
    {
        $respuesta = $this->get('/cuenta');

        $respuesta->assertRedirect(route('acceso'));
    }

    public function test_un_usuario_autenticado_ve_su_cuenta(): void
    {
        $usuario = User::factory()->create(['name' => 'Lucía Artesana']);

        $respuesta = $this->actingAs($usuario)->get('/cuenta');

        $respuesta->assertOk();
        $respuesta->assertSee('Lucía Artesana');
    }

    public function test_salir_cierra_la_sesion(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->post('/salir');

        $respuesta->assertRedirect('/');
        $this->assertGuest();
    }
}
