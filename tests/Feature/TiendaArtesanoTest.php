<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendaArtesanoTest extends TestCase
{
    use RefreshDatabase;

    private function categoria(): Categoria
    {
        return Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica',
            'descripcion' => 'Piezas de barro y gres.',
        ]);
    }

    private function artesanoConTienda(string $plan = 'semilla'): array
    {
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = Tienda::create([
            'user_id' => $artesano->id,
            'nombre' => 'Alfarería de prueba',
            'slug' => 'alfareria-de-prueba-'.$artesano->id,
            'descripcion' => 'Taller de prueba.',
            'localidad' => 'Sevilla',
            'plan' => $plan,
            'activa' => true,
        ]);

        return [$artesano, $tienda];
    }

    private function producto(Categoria $categoria, ?Tienda $tienda, string $nombre, bool $activo = true): Producto
    {
        return Producto::create([
            'categoria_id' => $categoria->id,
            'tienda_id' => $tienda?->id,
            'nombre' => $nombre,
            'descripcion' => 'Pieza de prueba.',
            'precio_centimos' => 1850,
            'existencias' => 5,
            'activo' => $activo,
        ]);
    }

    public function test_un_cliente_crea_su_tienda_y_pasa_a_artesano(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $respuesta = $this->actingAs($cliente)->post('/mi-tienda', [
            'nombre' => 'Taller del Sur',
            'descripcion' => 'Piezas hechas a mano.',
            'localidad' => 'Sevilla',
        ]);

        $respuesta->assertRedirect(route('mi-tienda.resumen'));
        $this->assertDatabaseHas('tiendas', [
            'user_id' => $cliente->id,
            'nombre' => 'Taller del Sur',
            'slug' => 'taller-del-sur',
            'plan' => 'semilla',
            'activa' => true,
        ]);
        $this->assertDatabaseHas('users', ['id' => $cliente->id, 'rol' => 'artesano']);
    }

    public function test_un_usuario_solo_puede_tener_una_tienda(): void
    {
        [$artesano] = $this->artesanoConTienda();

        $respuesta = $this->actingAs($artesano)->post('/mi-tienda', [
            'nombre' => 'Segunda tienda',
        ]);

        $respuesta->assertRedirect(route('mi-tienda.resumen'));
        $respuesta->assertSessionHas('error');
        $this->assertSame(1, Tienda::where('user_id', $artesano->id)->count());
    }

    public function test_un_cliente_sin_tienda_no_entra_en_el_panel_y_un_artesano_sin_tienda_es_guiado(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente']);
        $this->actingAs($cliente)->get('/mi-tienda')->assertForbidden();

        $artesano = User::factory()->create(['rol' => 'artesano']);
        $this->actingAs($artesano)->get('/mi-tienda')->assertRedirect(route('mi-tienda.crear'));
    }

    public function test_el_artesano_gestiona_sus_productos(): void
    {
        $categoria = $this->categoria();
        [$artesano, $tienda] = $this->artesanoConTienda();

        $this->actingAs($artesano)->post('/mi-tienda/productos', [
            'nombre' => 'Cuenco propio',
            'descripcion' => 'Cuenco de mi taller.',
            'categoria_id' => $categoria->id,
            'precio' => '18,50',
            'existencias' => 7,
            'activo' => '1',
        ])->assertRedirect(route('mi-tienda.productos.index'));

        $producto = Producto::where('nombre', 'Cuenco propio')->firstOrFail();
        $this->assertSame($tienda->id, $producto->tienda_id);
        $this->assertSame(1850, $producto->precio_centimos);

        $this->actingAs($artesano)->patch('/mi-tienda/productos/'.$producto->id, [
            'nombre' => 'Cuenco propio grande',
            'categoria_id' => $categoria->id,
            'precio' => '21',
            'existencias' => 3,
            'activo' => '1',
        ])->assertRedirect(route('mi-tienda.productos.index'));
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Cuenco propio grande', 'precio_centimos' => 2100]);

        $this->actingAs($artesano)->post('/mi-tienda/productos/'.$producto->id.'/alternar')->assertRedirect();
        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'activo' => false]);

        $this->actingAs($artesano)->delete('/mi-tienda/productos/'.$producto->id)
            ->assertRedirect(route('mi-tienda.productos.index'));
        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_el_artesano_no_puede_tocar_productos_ajenos(): void
    {
        $categoria = $this->categoria();
        [$artesano] = $this->artesanoConTienda();
        [, $tiendaAjena] = $this->artesanoConTienda();
        $ajeno = $this->producto($categoria, $tiendaAjena, 'Pieza ajena');

        $this->actingAs($artesano)->get('/mi-tienda/productos/'.$ajeno->id.'/editar')->assertNotFound();
        $this->actingAs($artesano)->patch('/mi-tienda/productos/'.$ajeno->id, [
            'nombre' => 'Pieza robada',
            'categoria_id' => $categoria->id,
            'precio' => '10',
            'existencias' => 1,
        ])->assertNotFound();
        $this->actingAs($artesano)->post('/mi-tienda/productos/'.$ajeno->id.'/alternar')->assertNotFound();
        $this->actingAs($artesano)->delete('/mi-tienda/productos/'.$ajeno->id)->assertNotFound();
        $this->assertDatabaseHas('productos', ['id' => $ajeno->id, 'nombre' => 'Pieza ajena', 'activo' => true]);
    }

    public function test_el_plan_semilla_limita_a_diez_productos(): void
    {
        $categoria = $this->categoria();
        [$artesano, $tienda] = $this->artesanoConTienda('semilla');

        for ($numero = 1; $numero <= 10; $numero++) {
            $this->producto($categoria, $tienda, 'Pieza '.$numero);
        }

        $respuesta = $this->actingAs($artesano)->post('/mi-tienda/productos', [
            'nombre' => 'Pieza once',
            'categoria_id' => $categoria->id,
            'precio' => '10',
            'existencias' => 1,
            'activo' => '1',
        ]);

        $respuesta->assertRedirect(route('mi-tienda.productos.index'));
        $respuesta->assertSessionHas('error');
        $this->assertSame(10, $tienda->productos()->count());
        $this->actingAs($artesano)->get('/mi-tienda/productos')
            ->assertSee('límite de 10 productos')
            ->assertSee('/#planes', false);
    }

    public function test_el_plan_taller_permite_mas_de_diez_productos(): void
    {
        $categoria = $this->categoria();
        [$artesano, $tienda] = $this->artesanoConTienda('taller');

        for ($numero = 1; $numero <= 10; $numero++) {
            $this->producto($categoria, $tienda, 'Pieza '.$numero);
        }

        $this->actingAs($artesano)->post('/mi-tienda/productos', [
            'nombre' => 'Pieza once',
            'categoria_id' => $categoria->id,
            'precio' => '10',
            'existencias' => 1,
            'activo' => '1',
        ])->assertRedirect(route('mi-tienda.productos.index'));

        $this->assertSame(11, $tienda->productos()->count());
    }

    public function test_la_pagina_publica_muestra_solo_productos_activos_de_esa_tienda(): void
    {
        $categoria = $this->categoria();
        [, $tienda] = $this->artesanoConTienda();
        [, $otraTienda] = $this->artesanoConTienda();
        $this->producto($categoria, $tienda, 'Pieza visible');
        $this->producto($categoria, $tienda, 'Pieza oculta', false);
        $this->producto($categoria, $otraTienda, 'Pieza de otra tienda');

        $this->get('/tienda/'.$tienda->slug)
            ->assertOk()
            ->assertSee($tienda->nombre)
            ->assertSee('Pieza visible')
            ->assertDontSee('Pieza oculta')
            ->assertDontSee('Pieza de otra tienda');
    }

    public function test_una_tienda_inactiva_o_inexistente_devuelve_404(): void
    {
        [, $tienda] = $this->artesanoConTienda();
        $tienda->update(['activa' => false]);

        $this->get('/tienda/'.$tienda->slug)->assertNotFound();
        $this->get('/tienda/no-existe')->assertNotFound();
    }

    public function test_la_ficha_y_el_catalogo_muestran_la_tienda_vendedora(): void
    {
        $categoria = $this->categoria();
        [, $tienda] = $this->artesanoConTienda();
        $producto = $this->producto($categoria, $tienda, 'Pieza con taller');

        $this->get('/producto/'.$producto->id)
            ->assertOk()
            ->assertSee('Vendido por')
            ->assertSee($tienda->nombre);
        $this->get('/catalogo')
            ->assertOk()
            ->assertSee($tienda->nombre);
    }
}
