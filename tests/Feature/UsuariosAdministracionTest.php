<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsuariosAdministracionTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): User
    {
        return User::factory()->create(['rol' => 'administrador']);
    }

    public function test_el_administrador_crea_un_usuario(): void
    {
        $administrador = $this->administrador();

        $respuesta = $this->actingAs($administrador)->post('/administracion/usuarios', [
            'nombre' => 'Lucía Artesana',
            'correo' => 'lucia@ejemplo.es',
            'rol' => 'artesano',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ]);

        $respuesta->assertRedirect(route('administracion.usuarios.index'));
        $usuario = User::where('email', 'lucia@ejemplo.es')->first();
        $this->assertNotNull($usuario);
        $this->assertSame('artesano', $usuario->rol);
        $this->assertTrue(Hash::check('secreto123', $usuario->password));
    }

    public function test_crear_usuario_con_correo_duplicado_falla_la_validacion(): void
    {
        $administrador = $this->administrador();
        User::factory()->create(['email' => 'repetido@ejemplo.es', 'rol' => 'cliente']);

        $respuesta = $this->actingAs($administrador)->post('/administracion/usuarios', [
            'nombre' => 'Otra Persona',
            'correo' => 'repetido@ejemplo.es',
            'rol' => 'cliente',
            'contrasena' => 'secreto123',
            'contrasena_confirmation' => 'secreto123',
        ]);

        $respuesta->assertSessionHasErrors('correo');
    }

    public function test_el_administrador_edita_un_usuario_sin_tocar_su_contrasena(): void
    {
        $administrador = $this->administrador();
        $cliente = User::factory()->create(['rol' => 'cliente']);
        $hashOriginal = $cliente->password;

        $respuesta = $this->actingAs($administrador)->patch('/administracion/usuarios/'.$cliente->id, [
            'nombre' => 'Nombre Cambiado',
            'correo' => 'cambiado@ejemplo.es',
            'rol' => 'artesano',
            'contrasena' => '',
            'contrasena_confirmation' => '',
        ]);

        $respuesta->assertRedirect(route('administracion.usuarios.index'));
        $cliente->refresh();
        $this->assertSame('Nombre Cambiado', $cliente->name);
        $this->assertSame('cambiado@ejemplo.es', $cliente->email);
        $this->assertSame('artesano', $cliente->rol);
        $this->assertSame($hashOriginal, $cliente->password);
    }

    public function test_el_administrador_cambia_la_contrasena_al_editar(): void
    {
        $administrador = $this->administrador();
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $this->actingAs($administrador)->patch('/administracion/usuarios/'.$cliente->id, [
            'nombre' => $cliente->name,
            'correo' => $cliente->email,
            'rol' => 'cliente',
            'contrasena' => 'nueva-clave-123',
            'contrasena_confirmation' => 'nueva-clave-123',
        ])->assertRedirect(route('administracion.usuarios.index'));

        $this->assertTrue(Hash::check('nueva-clave-123', $cliente->refresh()->password));
    }

    public function test_el_administrador_elimina_un_usuario(): void
    {
        $administrador = $this->administrador();
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $respuesta = $this->actingAs($administrador)->delete('/administracion/usuarios/'.$cliente->id);

        $respuesta->assertRedirect(route('administracion.usuarios.index'));
        $this->assertDatabaseMissing('users', ['id' => $cliente->id]);
    }

    public function test_un_administrador_no_puede_eliminarse_a_si_mismo(): void
    {
        $administrador = $this->administrador();
        User::factory()->create(['rol' => 'administrador']);

        $respuesta = $this->actingAs($administrador)->delete('/administracion/usuarios/'.$administrador->id);

        $respuesta->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $administrador->id]);
    }

    public function test_no_se_puede_eliminar_al_ultimo_administrador(): void
    {
        $administrador = $this->administrador();

        $respuesta = $this->actingAs($administrador)->delete('/administracion/usuarios/'.$administrador->id);

        $respuesta->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $administrador->id]);
    }

    public function test_cliente_y_artesano_no_acceden_al_crud_de_usuarios(): void
    {
        $objetivo = User::factory()->create(['rol' => 'cliente']);

        foreach (['cliente', 'artesano'] as $rol) {
            $usuario = User::factory()->create(['rol' => $rol]);
            $this->actingAs($usuario)->get('/administracion/usuarios/crear')->assertForbidden();
            $this->actingAs($usuario)->post('/administracion/usuarios', [
                'nombre' => 'Intruso',
                'correo' => 'intruso-'.$rol.'@ejemplo.es',
                'rol' => 'cliente',
                'contrasena' => 'secreto123',
                'contrasena_confirmation' => 'secreto123',
            ])->assertForbidden();
            $this->actingAs($usuario)->get('/administracion/usuarios/'.$objetivo->id.'/editar')->assertForbidden();
            $this->actingAs($usuario)->delete('/administracion/usuarios/'.$objetivo->id)->assertForbidden();
        }

        $this->assertDatabaseHas('users', ['id' => $objetivo->id]);
    }
}
