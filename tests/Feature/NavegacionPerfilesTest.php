<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavegacionPerfilesTest extends TestCase
{
    use RefreshDatabase;

    private function productoConTienda(): Producto
    {
        $categoria = Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica',
            'descripcion' => 'Piezas de barro y gres.',
        ]);
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = Tienda::create([
            'user_id' => $artesano->id,
            'nombre' => 'Alfarería de prueba',
            'slug' => 'alfareria-de-prueba',
            'descripcion' => 'Taller de prueba.',
            'localidad' => 'Sevilla',
            'plan' => 'semilla',
            'activa' => true,
        ]);

        return Producto::create([
            'categoria_id' => $categoria->id,
            'tienda_id' => $tienda->id,
            'nombre' => 'Cuenco de prueba',
            'descripcion' => 'Pieza de prueba.',
            'precio_centimos' => 1850,
            'existencias' => 5,
            'activo' => true,
        ]);
    }

    public function test_el_invitado_ve_carrito_y_compra(): void
    {
        $producto = $this->productoConTienda();

        $this->get('/catalogo')->assertOk()->assertSee('/carrito')->assertSee('Añadir al carrito');
        $this->get('/producto/'.$producto->id)->assertOk()->assertSee('Añadir al carrito');
        $this->post('/carrito/anadir/'.$producto->id)->assertRedirect();
        $this->get('/carrito')->assertOk();
    }

    public function test_el_cliente_ve_carrito_y_compra(): void
    {
        $producto = $this->productoConTienda();
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $this->actingAs($cliente)->get('/catalogo')->assertOk()->assertSee('/carrito')->assertSee('Añadir al carrito');
        $this->actingAs($cliente)->get('/producto/'.$producto->id)->assertOk()->assertSee('Añadir al carrito');
        $this->actingAs($cliente)->post('/carrito/anadir/'.$producto->id)->assertRedirect();
        $this->actingAs($cliente)->get('/carrito')->assertOk();
    }

    public function test_el_artesano_no_ve_carrito_ni_compra(): void
    {
        $producto = $this->productoConTienda();
        $artesano = User::factory()->create(['rol' => 'artesano']);

        $this->actingAs($artesano)->get('/catalogo')->assertOk()->assertDontSee('/carrito')->assertDontSee('Añadir al carrito');
        $this->actingAs($artesano)->get('/producto/'.$producto->id)->assertOk()->assertDontSee('/carrito')->assertDontSee('Añadir al carrito');
        $this->actingAs($artesano)->get('/tienda/alfareria-de-prueba')->assertOk()->assertDontSee('/carrito')->assertDontSee('Añadir al carrito');
    }

    public function test_el_administrador_no_ve_carrito_ni_compra(): void
    {
        $producto = $this->productoConTienda();
        $administrador = User::factory()->create(['rol' => 'administrador']);

        $this->actingAs($administrador)->get('/catalogo')->assertOk()->assertDontSee('/carrito')->assertDontSee('Añadir al carrito');
        $this->actingAs($administrador)->get('/producto/'.$producto->id)->assertOk()->assertDontSee('/carrito')->assertDontSee('Añadir al carrito');
    }

    public function test_artesano_y_administrador_no_pueden_usar_el_carrito(): void
    {
        $producto = $this->productoConTienda();

        foreach (['artesano', 'administrador'] as $rol) {
            $usuario = User::factory()->create(['rol' => $rol]);
            $this->actingAs($usuario)->post('/carrito/anadir/'.$producto->id)->assertForbidden();
            $this->actingAs($usuario)->get('/carrito')->assertForbidden();
        }
    }

    public function test_la_portada_autenticada_no_enlaza_a_anclas_de_invitado(): void
    {
        foreach (['cliente', 'artesano', 'administrador'] as $rol) {
            $usuario = User::factory()->create(['rol' => $rol]);
            $this->actingAs($usuario)->get('/')
                ->assertOk()
                ->assertDontSee('#artesanos')
                ->assertDontSee('#planes')
                ->assertDontSee('#categorias');
        }
    }

    public function test_las_paginas_publicas_autenticadas_no_enlazan_a_anclas_de_invitado(): void
    {
        $this->productoConTienda();
        $artesano = User::factory()->create(['rol' => 'artesano']);

        foreach (['/catalogo', '/tiendas', '/tienda/alfareria-de-prueba'] as $ruta) {
            $this->actingAs($artesano)->get($ruta)
                ->assertOk()
                ->assertDontSee('/#artesanos')
                ->assertDontSee('/#planes')
                ->assertDontSee('/#categorias');
        }
    }
}
