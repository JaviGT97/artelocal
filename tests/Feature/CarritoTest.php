<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarritoTest extends TestCase
{
    use RefreshDatabase;

    private function crearProducto(array $atributos = []): Producto
    {
        $categoria = Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica-'.uniqid(),
            'descripcion' => 'Piezas de barro hechas a mano.',
        ]);

        return Producto::create(array_merge([
            'categoria_id' => $categoria->id,
            'nombre' => 'Cuenco de prueba',
            'descripcion' => 'Cuenco artesano para comprobar el carrito.',
            'precio_centimos' => 1850,
            'existencias' => 5,
            'activo' => true,
        ], $atributos));
    }

    public function test_la_ficha_de_un_producto_activo_responde_y_muestra_nombre_y_precio(): void
    {
        $producto = $this->crearProducto();

        $respuesta = $this->get(route('producto.mostrar', $producto));

        $respuesta->assertOk();
        $respuesta->assertSee('Cuenco de prueba');
        $respuesta->assertSee('18,50 €');
    }

    public function test_la_ficha_de_un_producto_inactivo_devuelve_404(): void
    {
        $producto = $this->crearProducto(['activo' => false]);

        $respuesta = $this->get(route('producto.mostrar', $producto));

        $respuesta->assertNotFound();
    }

    public function test_anadir_guarda_el_producto_en_sesion_y_avisa(): void
    {
        $producto = $this->crearProducto();

        $respuesta = $this->from(route('producto.mostrar', $producto))
            ->post(route('carrito.anadir', $producto), ['cantidad' => 2]);

        $respuesta->assertRedirect(route('producto.mostrar', $producto));
        $respuesta->assertSessionHas('carrito', [$producto->id => 2]);
        $respuesta->assertSessionHas('mensaje');
    }

    public function test_no_se_puede_superar_las_existencias(): void
    {
        $producto = $this->crearProducto(['existencias' => 3]);

        $this->post(route('carrito.anadir', $producto), ['cantidad' => 2]);
        $respuesta = $this->post(route('carrito.anadir', $producto), ['cantidad' => 5]);

        $respuesta->assertSessionHas('carrito', [$producto->id => 3]);
        $respuesta->assertSessionHas('aviso');
    }

    public function test_un_producto_agotado_no_se_puede_anadir(): void
    {
        $producto = $this->crearProducto(['existencias' => 0]);

        $respuesta = $this->post(route('carrito.anadir', $producto), ['cantidad' => 1]);

        $respuesta->assertSessionMissing('carrito');
        $respuesta->assertSessionHas('aviso');
    }

    public function test_actualizar_a_cero_quita_la_linea(): void
    {
        $producto = $this->crearProducto();

        $respuesta = $this->withSession(['carrito' => [$producto->id => 2]])
            ->patch(route('carrito.actualizar', $producto), ['cantidad' => 0]);

        $respuesta->assertSessionHas('carrito', []);
    }

    public function test_quitar_elimina_la_linea_del_carrito(): void
    {
        $producto = $this->crearProducto();

        $respuesta = $this->withSession(['carrito' => [$producto->id => 2]])
            ->post(route('carrito.quitar', $producto));

        $respuesta->assertSessionHas('carrito', []);
        $respuesta->assertSessionHas('mensaje');
    }

    public function test_el_carrito_muestra_el_total_correcto_en_euros(): void
    {
        $cuenco = $this->crearProducto();
        $jarron = $this->crearProducto([
            'nombre' => 'Jarrón de prueba',
            'precio_centimos' => 4200,
        ]);

        $respuesta = $this->withSession(['carrito' => [$cuenco->id => 2, $jarron->id => 1]])
            ->get(route('carrito.index'));

        $respuesta->assertOk();
        $respuesta->assertSee('Cuenco de prueba');
        $respuesta->assertSee('Jarrón de prueba');
        $respuesta->assertSee('79,00 €');
    }
}
