<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TiendasPortadaPlanesTest extends TestCase
{
    use RefreshDatabase;

    private function tienda(string $nombre, string $plan = 'semilla', bool $activa = true): array
    {
        $artesano = User::factory()->create(['rol' => 'artesano']);
        $tienda = Tienda::create([
            'user_id' => $artesano->id,
            'nombre' => $nombre,
            'slug' => 'tienda-'.$artesano->id,
            'descripcion' => 'Taller de prueba de '.$nombre.'.',
            'localidad' => 'Sevilla',
            'plan' => $plan,
            'activa' => $activa,
        ]);

        return [$artesano, $tienda];
    }

    private function producto(Tienda $tienda, string $nombre, bool $activo = true): Producto
    {
        $categoria = Categoria::firstOrCreate(
            ['slug' => 'ceramica'],
            ['nombre' => 'Cerámica', 'descripcion' => 'Piezas de barro.']
        );

        return Producto::create([
            'categoria_id' => $categoria->id,
            'tienda_id' => $tienda->id,
            'nombre' => $nombre,
            'descripcion' => 'Pieza de prueba.',
            'precio_centimos' => 1850,
            'existencias' => 5,
            'activo' => $activo,
        ]);
    }

    public function test_el_directorio_muestra_solo_tiendas_activas_con_sus_productos(): void
    {
        [, $visible] = $this->tienda('Alfarería Visible');
        $this->producto($visible, 'Cuenco visible');
        $this->producto($visible, 'Cuenco oculto', false);
        $this->tienda('Taller Inactivo', 'semilla', false);

        $respuesta = $this->get('/tiendas');

        $respuesta->assertOk();
        $respuesta->assertSee('Alfarería Visible');
        $respuesta->assertSee('Sevilla');
        $respuesta->assertSee('1 producto activo');
        $respuesta->assertDontSee('Taller Inactivo');
    }

    public function test_el_directorio_sin_tiendas_muestra_estado_vacio(): void
    {
        $this->get('/tiendas')->assertOk()->assertSee('Todavía no hay tiendas abiertas');
    }

    public function test_la_portada_de_invitado_muestra_planes_y_tiendas_destacadas(): void
    {
        [, $tienda] = $this->tienda('Alfarería Visible');
        $this->producto($tienda, 'Cuenco visible');

        $respuesta = $this->get('/');

        $respuesta->assertOk();
        $respuesta->assertSee('Precios claros, sin letra pequeña');
        $respuesta->assertSee('Talleres con nombre propio');
        $respuesta->assertSee('Alfarería Visible');
    }

    public function test_la_portada_autenticada_de_cliente_no_muestra_planes_y_da_accesos(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente', 'name' => 'Lucía']);

        $respuesta = $this->actingAs($cliente)->get('/');

        $respuesta->assertOk();
        $respuesta->assertSee('Hola, Lucía');
        $respuesta->assertSee('Tu carrito');
        $respuesta->assertSee('Ver mis direcciones');
        $respuesta->assertDontSee('Precios claros, sin letra pequeña');
        $respuesta->assertDontSee('Para artesanos');
    }

    public function test_la_portada_autenticada_de_artesano_muestra_su_tienda_y_plan(): void
    {
        [$artesano, $tienda] = $this->tienda('Alfarería Visible');
        $this->producto($tienda, 'Cuenco visible');

        $respuesta = $this->actingAs($artesano)->get('/');

        $respuesta->assertOk();
        $respuesta->assertSee('Alfarería Visible');
        $respuesta->assertSee('Plan Semilla');
        $respuesta->assertSee('1 de 10 productos de tu plan');
        $respuesta->assertSee('Ver mi página pública');
        $respuesta->assertDontSee('Precios claros, sin letra pequeña');
    }

    public function test_la_portada_autenticada_de_administrador_muestra_contadores(): void
    {
        $administrador = User::factory()->create(['rol' => 'administrador']);
        [, $tienda] = $this->tienda('Alfarería Visible');
        $this->producto($tienda, 'Cuenco visible');

        $respuesta = $this->actingAs($administrador)->get('/');

        $respuesta->assertOk();
        $respuesta->assertSee('Administración');
        $respuesta->assertSee('1 tiendas · 1 productos');
        $respuesta->assertDontSee('Precios claros, sin letra pequeña');
    }

    public function test_subir_de_plan_se_aplica_y_registra_la_fecha(): void
    {
        [$artesano, $tienda] = $this->tienda('Alfarería Visible');

        $respuesta = $this->actingAs($artesano)->patch('/mi-tienda/plan', ['plan' => 'taller']);

        $respuesta->assertRedirect(route('mi-tienda.plan.index'));
        $respuesta->assertSessionHas('mensaje');
        $tienda->refresh();
        $this->assertSame('taller', $tienda->plan);
        $this->assertNotNull($tienda->plan_actualizado_en);
    }

    public function test_bajar_de_plan_con_exceso_de_productos_se_bloquea_sin_borrar_nada(): void
    {
        [$artesano, $tienda] = $this->tienda('Alfarería Visible', 'taller');
        for ($numero = 1; $numero <= 11; $numero++) {
            $this->producto($tienda, 'Pieza '.$numero);
        }

        $respuesta = $this->actingAs($artesano)->patch('/mi-tienda/plan', ['plan' => 'semilla']);

        $respuesta->assertSessionHas('error');
        $this->assertSame('taller', $tienda->refresh()->plan);
        $this->assertSame(11, $tienda->productos()->count());
    }

    public function test_bajar_de_plan_dentro_del_limite_se_aplica(): void
    {
        [$artesano, $tienda] = $this->tienda('Alfarería Visible', 'taller');
        $this->producto($tienda, 'Cuenco visible');

        $respuesta = $this->actingAs($artesano)->patch('/mi-tienda/plan', ['plan' => 'semilla']);

        $respuesta->assertRedirect(route('mi-tienda.plan.index'));
        $this->assertSame('semilla', $tienda->refresh()->plan);
    }

    public function test_la_seccion_de_plan_muestra_los_tres_planes_y_el_actual(): void
    {
        [$artesano] = $this->tienda('Alfarería Visible');

        $respuesta = $this->actingAs($artesano)->get('/mi-tienda/plan');

        $respuesta->assertOk();
        $respuesta->assertSee('Semilla');
        $respuesta->assertSee('Taller');
        $respuesta->assertSee('Cooperativa');
        $respuesta->assertSee('Tu plan actual');
        $respuesta->assertSee('sin cobro');
    }
}
