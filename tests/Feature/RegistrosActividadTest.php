<?php

namespace Tests\Feature;

use App\Models\RegistroActividad;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrosActividadTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): User
    {
        return User::factory()->create(['rol' => 'administrador', 'name' => 'Javier Administrador']);
    }

    public function test_las_acciones_importantes_crean_registro_con_descripcion(): void
    {
        $administrador = $this->administrador();
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía']);

        $this->actingAs($administrador)->post('/administracion/tiendas', [
            'usuario_id' => $cliente->id,
            'nombre' => 'Alfarería La Vega',
            'descripcion' => 'Cerámica.',
            'localidad' => 'Sevilla',
            'plan' => 'semilla',
            'activa' => '1',
        ])->assertRedirect(route('administracion.tiendas.index'));

        $tienda = Tienda::firstOrFail();

        $this->actingAs($administrador)->patch('/administracion/tiendas/'.$tienda->id, [
            'usuario_id' => $cliente->id,
            'nombre' => 'Alfarería La Vega',
            'descripcion' => 'Cerámica.',
            'localidad' => 'Sevilla',
            'plan' => 'taller',
            'activa' => '1',
        ])->assertRedirect(route('administracion.tiendas.index'));

        $this->assertDatabaseHas('registros_actividad', [
            'user_id' => $administrador->id,
            'accion' => 'crear',
            'entidad' => 'tienda',
            'entidad_id' => $tienda->id,
        ]);
        $this->assertDatabaseHas('registros_actividad', [
            'accion' => 'cambiar_plan',
            'entidad' => 'tienda',
            'descripcion' => 'Javier Administrador cambió el plan de Alfarería La Vega de Semilla a Taller.',
        ]);
    }

    public function test_el_registro_de_usuario_queda_registrado_sin_contrasena(): void
    {
        $this->post('/registro', [
            'nombre' => 'Persona Nueva',
            'email' => 'nueva@ejemplo.es',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ]);

        $registro = RegistroActividad::where('accion', 'registrar_usuario')->first();
        $this->assertNotNull($registro);
        $this->assertStringContainsString('Persona Nueva se registró', $registro->descripcion);
        $this->assertStringNotContainsString('secreto123', json_encode($registro->datos));
        $this->assertStringNotContainsString('secreto123', $registro->descripcion);
    }

    public function test_crear_usuario_en_administracion_no_registra_la_contrasena(): void
    {
        $administrador = $this->administrador();

        $this->actingAs($administrador)->post('/administracion/usuarios', [
            'nombre' => 'Usuario Creado',
            'correo' => 'creado@ejemplo.es',
            'rol' => 'cliente',
            'contrasena' => 'clave-secreta-123',
            'contrasena_confirmation' => 'clave-secreta-123',
        ])->assertRedirect(route('administracion.usuarios.index'));

        $registro = RegistroActividad::where('entidad', 'usuario')->where('accion', 'crear')->first();
        $this->assertNotNull($registro);
        $this->assertStringNotContainsString('clave-secreta-123', json_encode($registro->datos));
        $this->assertStringNotContainsString('clave-secreta-123', $registro->descripcion);
    }

    public function test_los_registros_solo_son_visibles_para_el_administrador(): void
    {
        $registro = RegistroActividad::create([
            'accion' => 'crear',
            'entidad' => 'tienda',
            'descripcion' => 'Registro de prueba.',
        ]);

        foreach (['cliente', 'artesano'] as $rol) {
            $usuario = User::factory()->create(['rol' => $rol]);
            $this->actingAs($usuario)->get('/administracion/registros')->assertForbidden();
            $this->actingAs($usuario)->get('/administracion/registros/'.$registro->id)->assertForbidden();
        }

        $this->actingAs($this->administrador())->get('/administracion/registros')
            ->assertOk()
            ->assertSee('Registros de actividad')
            ->assertSee('Registro de prueba.');
        $this->actingAs($this->administrador())->get('/administracion/registros/'.$registro->id)
            ->assertOk()
            ->assertSee('Detalle del registro');
    }

    public function test_los_filtros_de_registros_funcionan(): void
    {
        RegistroActividad::create(['accion' => 'crear', 'entidad' => 'tienda', 'descripcion' => 'Se creó Alfarería La Vega.']);
        RegistroActividad::create(['accion' => 'eliminar', 'entidad' => 'producto', 'descripcion' => 'Se eliminó un cuenco.']);

        $this->actingAs($this->administrador())
            ->get('/administracion/registros?accion=crear&entidad=tienda&buscar=Alfarería')
            ->assertOk()
            ->assertSee('Se creó Alfarería La Vega.')
            ->assertDontSee('Se eliminó un cuenco.');
    }
}
