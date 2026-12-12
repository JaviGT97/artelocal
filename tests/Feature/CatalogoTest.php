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

    private function crearCategoria(string $nombre, string $slug): Categoria
    {
        return Categoria::create([
            'nombre' => $nombre,
            'slug' => $slug,
            'descripcion' => 'Categoría de prueba.',
        ]);
    }

    private function crearProducto(Categoria $categoria, string $nombre, string $descripcion, int $precioCentimos): Producto
    {
        return Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'precio_centimos' => $precioCentimos,
            'existencias' => 4,
            'activo' => true,
        ]);
    }

    public function test_el_buscador_encuentra_por_nombre_sin_acentos_ni_mayusculas(): void
    {
        $ceramica = $this->crearCategoria('Cerámica', 'ceramica');
        $this->crearProducto($ceramica, 'Jarrón de torno', 'Pieza torneada a mano.', 4200);
        $this->crearProducto($ceramica, 'Cuenco de barro', 'Cuenco vidriado.', 1850);

        $respuesta = $this->get('/catalogo?buscar=JARRON');

        $respuesta->assertOk();
        $respuesta->assertSee('Jarrón de torno');
        $respuesta->assertDontSee('Cuenco de barro');
        $respuesta->assertSee('1 producto encontrado');
    }

    public function test_el_buscador_encuentra_por_descripcion_y_categoria(): void
    {
        $cosmetica = $this->crearCategoria('Cosmética natural', 'cosmetica-natural');
        $this->crearProducto($cosmetica, 'Jabón artesano', 'Elaborado con lavanda de la sierra.', 650);

        $this->get('/catalogo?buscar=lavanda')->assertOk()->assertSee('Jabón artesano');
        $this->get('/catalogo?buscar=cosmetica')->assertOk()->assertSee('Jabón artesano');
    }

    public function test_el_buscador_sin_resultados_muestra_el_estado_vacio(): void
    {
        $ceramica = $this->crearCategoria('Cerámica', 'ceramica');
        $this->crearProducto($ceramica, 'Cuenco de barro', 'Cuenco vidriado.', 1850);

        $respuesta = $this->get('/catalogo?buscar=inexistente');

        $respuesta->assertOk();
        $respuesta->assertSee('Sin resultados para «inexistente»');
        $respuesta->assertSee('Limpiar y ver todo el catálogo');
        $respuesta->assertDontSee('Cuenco de barro');
    }

    public function test_la_busqueda_se_combina_con_la_categoria(): void
    {
        $ceramica = $this->crearCategoria('Cerámica', 'ceramica');
        $textil = $this->crearCategoria('Textil', 'textil');
        $this->crearProducto($ceramica, 'Manta de barro decorativa', 'Pieza de cerámica con forma de manta.', 3000);
        $this->crearProducto($textil, 'Manta de lana', 'Tejida en telar.', 6800);

        $respuesta = $this->get('/catalogo?categoria=textil&buscar=manta');

        $respuesta->assertOk();
        $respuesta->assertSee('Manta de lana');
        $respuesta->assertDontSee('Manta de barro decorativa');
    }

    public function test_el_catalogo_ordena_por_precio(): void
    {
        $ceramica = $this->crearCategoria('Cerámica', 'ceramica');
        $this->crearProducto($ceramica, 'Pieza cara', 'La de mayor precio.', 9000);
        $this->crearProducto($ceramica, 'Pieza barata', 'La de menor precio.', 1000);
        $this->crearProducto($ceramica, 'Pieza media', 'Precio intermedio.', 5000);

        $ascendente = $this->get('/catalogo?orden=precio-menor')->assertOk()->getContent();
        $descendente = $this->get('/catalogo?orden=precio-mayor')->assertOk()->getContent();

        $this->assertLessThan(strpos($ascendente, 'Pieza media'), strpos($ascendente, 'Pieza barata'));
        $this->assertLessThan(strpos($ascendente, 'Pieza cara'), strpos($ascendente, 'Pieza media'));
        $this->assertLessThan(strpos($descendente, 'Pieza media'), strpos($descendente, 'Pieza cara'));
        $this->assertLessThan(strpos($descendente, 'Pieza barata'), strpos($descendente, 'Pieza media'));
    }
}
