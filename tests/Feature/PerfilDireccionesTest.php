<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PerfilDireccionesTest extends TestCase
{
    use RefreshDatabase;

    private function datosDireccion(array $cambios = []): array
    {
        return [
            'nombre_completo' => 'Lucía Artesana',
            'calle' => 'Calle de las Flores',
            'numero' => '12',
            'piso' => '3º A',
            'codigo_postal' => '41001',
            'localidad' => 'Sevilla',
            'provincia' => 'Sevilla',
            'telefono' => '600123123',
            ...$cambios,
        ];
    }

    public function test_un_invitado_en_perfil_y_direcciones_es_redirigido_al_acceso(): void
    {
        $this->get('/cuenta/perfil')->assertRedirect(route('acceso'));
        $this->get('/cuenta/direcciones')->assertRedirect(route('acceso'));
    }

    public function test_editar_el_perfil_correctamente(): void
    {
        $usuario = User::factory()->create(['name' => 'Lucía', 'email' => 'lucia@ejemplo.es']);

        $respuesta = $this->actingAs($usuario)->patch('/cuenta/perfil', [
            'nombre' => 'Lucía Artesana',
            'email' => 'lucia.nueva@ejemplo.es',
        ]);

        $respuesta->assertRedirect(route('cuenta.perfil'));
        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'name' => 'Lucía Artesana',
            'email' => 'lucia.nueva@ejemplo.es',
            'email_verified_at' => null,
        ]);
    }

    public function test_el_perfil_con_email_duplicado_falla_la_validacion(): void
    {
        User::factory()->create(['email' => 'otra@ejemplo.es']);
        $usuario = User::factory()->create(['email' => 'lucia@ejemplo.es']);

        $respuesta = $this->actingAs($usuario)->patch('/cuenta/perfil', [
            'nombre' => 'Lucía Artesana',
            'email' => 'otra@ejemplo.es',
        ]);

        $respuesta->assertSessionHasErrors('email');
        $this->assertDatabaseHas('users', ['id' => $usuario->id, 'email' => 'lucia@ejemplo.es']);
    }

    public function test_cambiar_la_contrasena_con_la_actual_correcta(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->patch('/cuenta/contrasena', [
            'contrasena_actual' => 'password',
            'contrasena_nueva' => 'nueva-contrasena-segura',
            'contrasena_nueva_confirmation' => 'nueva-contrasena-segura',
        ]);

        $respuesta->assertRedirect(route('cuenta.perfil'));
        $this->assertTrue(Hash::check('nueva-contrasena-segura', $usuario->fresh()->password));
    }

    public function test_cambiar_la_contrasena_con_la_actual_incorrecta_falla(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->patch('/cuenta/contrasena', [
            'contrasena_actual' => 'no-es-esta',
            'contrasena_nueva' => 'nueva-contrasena-segura',
            'contrasena_nueva_confirmation' => 'nueva-contrasena-segura',
        ]);

        $respuesta->assertSessionHasErrors('contrasena_actual');
        $this->assertTrue(Hash::check('password', $usuario->fresh()->password));
    }

    public function test_crear_una_direccion_y_la_primera_queda_predeterminada(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->post('/cuenta/direcciones', $this->datosDireccion());

        $respuesta->assertRedirect(route('cuenta.direcciones.index'));
        $this->assertDatabaseHas('direcciones', [
            'user_id' => $usuario->id,
            'codigo_postal' => '41001',
            'predeterminada' => true,
        ]);
    }

    public function test_solo_una_direccion_es_predeterminada(): void
    {
        $usuario = User::factory()->create();
        $primera = $usuario->direcciones()->create($this->datosDireccion(['predeterminada' => true]));
        $segunda = $usuario->direcciones()->create($this->datosDireccion(['calle' => 'Calle del Olivo']));

        $respuesta = $this->actingAs($usuario)->post('/cuenta/direcciones/'.$segunda->id.'/predeterminada');

        $respuesta->assertRedirect(route('cuenta.direcciones.index'));
        $this->assertFalse($primera->fresh()->predeterminada);
        $this->assertTrue($segunda->fresh()->predeterminada);
        $this->assertSame(1, $usuario->direcciones()->where('predeterminada', true)->count());
    }

    public function test_no_se_puede_editar_ni_borrar_una_direccion_ajena(): void
    {
        $propietaria = User::factory()->create();
        $direccion = $propietaria->direcciones()->create($this->datosDireccion(['predeterminada' => true]));
        $intruso = User::factory()->create();

        $this->actingAs($intruso)->get('/cuenta/direcciones/'.$direccion->id.'/editar')->assertNotFound();
        $this->actingAs($intruso)->patch('/cuenta/direcciones/'.$direccion->id, $this->datosDireccion(['calle' => 'Calle Robada']))->assertNotFound();
        $this->actingAs($intruso)->post('/cuenta/direcciones/'.$direccion->id.'/predeterminada')->assertNotFound();
        $this->actingAs($intruso)->delete('/cuenta/direcciones/'.$direccion->id)->assertNotFound();

        $this->assertDatabaseHas('direcciones', ['id' => $direccion->id, 'calle' => 'Calle de las Flores']);
    }

    public function test_eliminar_la_predeterminada_promueve_otra(): void
    {
        $usuario = User::factory()->create();
        $primera = $usuario->direcciones()->create($this->datosDireccion(['predeterminada' => true]));
        $segunda = $usuario->direcciones()->create($this->datosDireccion(['calle' => 'Calle del Olivo']));

        $respuesta = $this->actingAs($usuario)->delete('/cuenta/direcciones/'.$primera->id);

        $respuesta->assertRedirect(route('cuenta.direcciones.index'));
        $this->assertDatabaseMissing('direcciones', ['id' => $primera->id]);
        $this->assertTrue($segunda->fresh()->predeterminada);
    }

    public function test_el_codigo_postal_debe_ser_espanol(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->post('/cuenta/direcciones', $this->datosDireccion(['codigo_postal' => '123']));

        $respuesta->assertSessionHasErrors('codigo_postal');
        $this->assertDatabaseCount('direcciones', 0);
    }

    public function test_crear_direccion_muestra_mapa_con_consentimiento_y_ubicacion_opcional(): void
    {
        $usuario = User::factory()->create();

        $respuesta = $this->actingAs($usuario)->get('/cuenta/direcciones/crear');

        $respuesta->assertOk();
        $respuesta->assertSee('Mostrar mapa');
        $respuesta->assertSee('Usar mi ubicación');
        $respuesta->assertSee('Google Maps');
        $respuesta->assertSee('cookies de terceros');
        $respuesta->assertDontSee('<iframe', false);
    }
}
