<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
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

    private function productoDePrueba(): Producto
    {
        $categoria = Categoria::create(['nombre' => 'Cerámica', 'slug' => 'ceramica']);

        return Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Cuenco de prueba',
            'descripcion' => 'Cuenco artesano.',
            'precio_centimos' => 1250,
            'existencias' => 5,
            'activo' => true,
        ]);
    }

    public function test_el_carrito_queda_registrado_para_cliente_e_invitado(): void
    {
        $producto = $this->productoDePrueba();
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía Cliente']);

        $this->actingAs($cliente)->post('/carrito/anadir/'.$producto->id, ['cantidad' => 2]);
        $this->actingAs($cliente)->patch('/carrito/actualizar/'.$producto->id, ['cantidad' => 3]);
        $this->actingAs($cliente)->post('/carrito/quitar/'.$producto->id);
        $this->actingAs($cliente)->post('/carrito/anadir/'.$producto->id, ['cantidad' => 1]);
        $this->actingAs($cliente)->post('/carrito/vaciar');

        $this->assertDatabaseHas('registros_actividad', [
            'user_id' => $cliente->id,
            'accion' => 'anadir_carrito',
            'entidad' => 'carrito',
            'descripcion' => 'Lucía Cliente añadió 2 unidades de «Cuenco de prueba» al carrito.',
        ]);
        $this->assertDatabaseHas('registros_actividad', [
            'accion' => 'actualizar_carrito',
            'descripcion' => 'Lucía Cliente cambió la cantidad de «Cuenco de prueba» en el carrito de 2 a 3.',
        ]);
        $this->assertDatabaseHas('registros_actividad', [
            'accion' => 'quitar_carrito',
            'descripcion' => 'Lucía Cliente quitó «Cuenco de prueba» del carrito.',
        ]);
        $this->assertDatabaseHas('registros_actividad', [
            'accion' => 'vaciar_carrito',
            'descripcion' => 'Lucía Cliente vació el carrito con 1 unidad.',
        ]);

        $this->post('/salir');
        $this->post('/carrito/anadir/'.$producto->id, ['cantidad' => 1]);

        $this->assertDatabaseHas('registros_actividad', [
            'user_id' => null,
            'accion' => 'anadir_carrito',
            'descripcion' => 'Un invitado añadió 1 unidad de «Cuenco de prueba» al carrito.',
        ]);
    }

    public function test_perfil_contrasena_y_direccion_quedan_registrados_sin_datos_sensibles(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía Cliente', 'email' => 'lucia@ejemplo.es']);

        $this->actingAs($cliente)->patch('/cuenta/perfil', [
            'nombre' => 'Lucía Nueva',
            'email' => 'lucia@ejemplo.es',
        ]);
        $this->actingAs($cliente)->patch('/cuenta/contrasena', [
            'contrasena_actual' => 'password',
            'contrasena_nueva' => 'clave-nueva-123',
            'contrasena_nueva_confirmation' => 'clave-nueva-123',
        ]);
        $this->actingAs($cliente)->post('/cuenta/direcciones', [
            'nombre_completo' => 'Lucía Nueva',
            'calle' => 'Calle Secreta',
            'numero' => '7',
            'codigo_postal' => '41001',
            'localidad' => 'Sevilla',
            'provincia' => 'Sevilla',
            'telefono' => '600123456',
        ]);

        $this->assertDatabaseHas('registros_actividad', [
            'accion' => 'editar',
            'entidad' => 'perfil',
            'descripcion' => 'Lucía Nueva actualizó su perfil (nombre).',
        ]);
        $registroContrasena = RegistroActividad::where('accion', 'cambiar_contrasena')->first();
        $this->assertNotNull($registroContrasena);
        $this->assertSame('Lucía Nueva cambió su contraseña.', $registroContrasena->descripcion);
        $this->assertStringNotContainsString('clave-nueva-123', json_encode($registroContrasena->datos));
        $this->assertStringNotContainsString('password', json_encode($registroContrasena->datos));

        $registroDireccion = RegistroActividad::where('entidad', 'direccion')->where('accion', 'crear')->first();
        $this->assertNotNull($registroDireccion);
        $this->assertSame('Lucía Nueva creó una dirección de entrega en Sevilla.', $registroDireccion->descripcion);
        $this->assertStringNotContainsString('Calle Secreta', json_encode($registroDireccion->datos));
        $this->assertStringNotContainsString('600123456', json_encode($registroDireccion->datos));
    }

    public function test_iniciar_y_cerrar_sesion_queda_registrado(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía Cliente', 'email' => 'lucia@ejemplo.es']);

        $this->post('/acceso', ['email' => 'lucia@ejemplo.es', 'contrasena' => 'password'])
            ->assertRedirect(route('cuenta'));
        $this->post('/salir')->assertRedirect('/');

        $this->assertDatabaseHas('registros_actividad', [
            'user_id' => $cliente->id,
            'accion' => 'iniciar_sesion',
            'entidad' => 'sesion',
            'descripcion' => 'Lucía Cliente inició sesión en ArteLocal.',
        ]);
        $this->assertDatabaseHas('registros_actividad', [
            'user_id' => $cliente->id,
            'accion' => 'cerrar_sesion',
            'entidad' => 'sesion',
            'descripcion' => 'Lucía Cliente cerró sesión en ArteLocal.',
        ]);

        $this->post('/acceso', ['email' => 'lucia@ejemplo.es', 'contrasena' => 'incorrecta']);
        $this->assertSame(1, RegistroActividad::where('accion', 'iniciar_sesion')->count());
    }

    public function test_los_textos_de_catalogo_y_registros_concuerdan(): void
    {
        $this->productoDePrueba();

        $this->get('/catalogo')->assertOk()->assertSee('1 producto encontrado en el catálogo');

        RegistroActividad::create(['accion' => 'crear', 'entidad' => 'tienda', 'descripcion' => 'Registro único de prueba.']);

        $this->actingAs($this->administrador())->get('/administracion/registros')
            ->assertOk()
            ->assertSee('Página 1 de 1 · 1 registro')
            ->assertDontSee('1 registros');
    }
}
