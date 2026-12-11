<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_catalogo_muestra_los_productos_activos(): void
    {
        $categoria = Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica',
            'descripcion' => 'Piezas de barro hechas a mano.',
        ]);

        Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Cuenco de prueba',
            'descripcion' => 'Cuenco artesano para comprobar el catálogo.',
            'precio_centimos' => 1850,
            'existencias' => 5,
            'activo' => true,
        ]);

        Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Pieza oculta de prueba',
            'descripcion' => 'Producto inactivo que no debe aparecer.',
            'precio_centimos' => 9900,
            'existencias' => 1,
            'activo' => false,
        ]);

        $respuesta = $this->get('/catalogo');

        $respuesta->assertOk();
        $respuesta->assertSee('Cuenco de prueba');
        $respuesta->assertSee('18,50 €');
        $respuesta->assertDontSee('Pieza oculta de prueba');
    }

    public function test_el_catalogo_filtra_por_categoria(): void
    {
        $ceramica = Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica',
            'descripcion' => 'Piezas de barro hechas a mano.',
        ]);

        $textil = Categoria::create([
            'nombre' => 'Textil',
            'slug' => 'textil',
            'descripcion' => 'Tejidos hechos despacio.',
        ]);

        Producto::create([
            'categoria_id' => $ceramica->id,
            'nombre' => 'Jarrón de prueba',
            'descripcion' => 'Jarrón torneado a mano.',
            'precio_centimos' => 4200,
            'existencias' => 3,
            'activo' => true,
        ]);

        Producto::create([
            'categoria_id' => $textil->id,
            'nombre' => 'Manta de prueba',
            'descripcion' => 'Manta tejida en telar.',
            'precio_centimos' => 6800,
            'existencias' => 2,
            'activo' => true,
        ]);

        $respuesta = $this->get('/catalogo?categoria=textil');

        $respuesta->assertOk();
        $respuesta->assertSee('Manta de prueba');
        $respuesta->assertDontSee('Jarrón de prueba');
    }

    public function test_una_categoria_inexistente_devuelve_404(): void
    {
        $respuesta = $this->get('/catalogo?categoria=no-existe');

        $respuesta->assertNotFound();
    }
}
