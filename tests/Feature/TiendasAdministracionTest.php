<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendasAdministracionTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): User
    {
        return User::factory()->create(['rol' => 'administrador', 'name' => 'Javier Administrador']);
    }

    private function tienda(User $dueno, array $datos = []): Tienda
    {
        return Tienda::create(array_merge([
            'user_id' => $dueno->id,
            'nombre' => 'Alfarería La Vega',
            'slug' => Tienda::slugUnico($datos['nombre'] ?? 'Alfarería La Vega'),
            'descripcion' => 'Cerámica hecha a mano.',
            'localidad' => 'Sevilla',
            'plan' => 'semilla',
            'activa' => true,
        ], $datos));
    }

    private function productos(Tienda $tienda, int $cantidad): void
    {
        $categoria = Categoria::create(['nombre' => 'Cerámica', 'slug' => 'ceramica-'.$tienda->id]);

        for ($numero = 1; $numero <= $cantidad; $numero++) {
            Producto::create([
                'categoria_id' => $categoria->id,
                'tienda_id' => $tienda->id,
                'nombre' => 'Pieza '.$numero,
                'precio_centimos' => 1000,
                'existencias' => 3,
                'activo' => true,
            ]);
        }
    }

    public function test_el_administrador_crea_una_tienda_para_un_cliente_y_pasa_a_artesano(): void
    {
        $administrador = $this->administrador();
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía']);

        $respuesta = $this->actingAs($administrador)->post('/administracion/tiendas', [
            'usuario_id' => $cliente->id,
            'nombre' => 'Taller de Lucía',
            'descripcion' => 'Textil artesano.',
            'localidad' => 'Córdoba',
            'plan' => 'taller',
            'activa' => '1',
        ]);

        $respuesta->assertRedirect(route('administracion.tiendas.index'));
        $this->assertDatabaseHas('tiendas', ['user_id' => $cliente->id, 'nombre' => 'Taller de Lucía', 'plan' => 'taller', 'activa' => true]);
        $this->assertSame('artesano', $cliente->refresh()->rol);
    }

    public function test_el_administrador_edita_desactiva_y_reactiva_una_tienda(): void
    {
        $administrador = $this->administrador();
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = $this->tienda($artesano);

        $this->actingAs($administrador)->patch('/administracion/tiendas/'.$tienda->id, [
            'usuario_id' => $artesano->id,
            'nombre' => 'Alfarería Renovada',
            'descripcion' => 'Nueva descripción.',
            'localidad' => 'Huelva',
            'plan' => 'taller',
            'activa' => '1',
        ])->assertRedirect(route('administracion.tiendas.index'));

        $tienda->refresh();
        $this->assertSame('Alfarería Renovada', $tienda->nombre);
        $this->assertSame('alfareria-renovada', $tienda->slug);
        $this->assertSame('taller', $tienda->plan);

        $this->actingAs($administrador)->post('/administracion/tiendas/'.$tienda->id.'/alternar')->assertRedirect();
        $this->assertFalse($tienda->refresh()->activa);
        $this->actingAs($administrador)->get('/tienda/'.$tienda->slug)->assertNotFound();

        $this->actingAs($administrador)->post('/administracion/tiendas/'.$tienda->id.'/alternar')->assertRedirect();
        $this->assertTrue($tienda->refresh()->activa);
    }

    public function test_el_administrador_elimina_una_tienda_con_sus_productos(): void
    {
        $administrador = $this->administrador();
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = $this->tienda($artesano);
        $this->productos($tienda, 2);

        $this->actingAs($administrador)->get('/administracion/tiendas')
            ->assertOk()
            ->assertSee('también sus 2 productos', false);

        $this->actingAs($administrador)->delete('/administracion/tiendas/'.$tienda->id)
            ->assertRedirect(route('administracion.tiendas.index'));

        $this->assertDatabaseMissing('tiendas', ['id' => $tienda->id]);
        $this->assertDatabaseMissing('productos', ['tienda_id' => $tienda->id]);
    }

    public function test_bajar_el_plan_con_exceso_de_productos_se_bloquea_sin_borrar_nada(): void
    {
        $administrador = $this->administrador();
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = $this->tienda($artesano, ['plan' => 'taller']);
        $this->productos($tienda, 11);

        $respuesta = $this->actingAs($administrador)->patch('/administracion/tiendas/'.$tienda->id, [
            'usuario_id' => $artesano->id,
            'nombre' => $tienda->nombre,
            'descripcion' => $tienda->descripcion,
            'localidad' => $tienda->localidad,
            'plan' => 'semilla',
            'activa' => '1',
        ]);

        $respuesta->assertSessionHas('error');
        $this->assertSame('taller', $tienda->refresh()->plan);
        $this->assertSame(11, $tienda->productos()->count());
    }

    public function test_el_listado_filtra_por_busqueda_plan_y_estado(): void
    {
        $administrador = $this->administrador();
        $this->tienda(User::factory()->create(['rol' => 'artesano']));
        $this->tienda(User::factory()->create(['rol' => 'artesano']), [
            'nombre' => 'Hilos del Sur',
            'slug' => 'hilos-del-sur',
            'localidad' => 'Jaén',
            'plan' => 'cooperativa',
            'activa' => false,
        ]);

        $this->actingAs($administrador)->get('/administracion/tiendas?buscar=Jaén&plan=cooperativa&estado=inactivas')
            ->assertOk()
            ->assertSee('Hilos del Sur')
            ->assertDontSee('Alfarería La Vega');
    }

    public function test_cliente_y_artesano_no_acceden_al_crud_de_tiendas(): void
    {
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = $this->tienda($artesano);

        foreach (['cliente', 'artesano'] as $rol) {
            $usuario = User::factory()->create(['rol' => $rol]);
            $this->actingAs($usuario)->get('/administracion/tiendas')->assertForbidden();
            $this->actingAs($usuario)->get('/administracion/tiendas/crear')->assertForbidden();
            $this->actingAs($usuario)->get('/administracion/tiendas/'.$tienda->id.'/editar')->assertForbidden();
            $this->actingAs($usuario)->delete('/administracion/tiendas/'.$tienda->id)->assertForbidden();
        }

        $this->assertDatabaseHas('tiendas', ['id' => $tienda->id]);
    }
}
