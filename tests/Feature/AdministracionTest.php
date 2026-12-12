<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministracionTest extends TestCase
{
    use RefreshDatabase;

    private function administrador(): User
    {
        return User::factory()->create(['rol' => 'administrador']);
    }

    private function categoriaConProducto(): array
    {
        $categoria = Categoria::create([
            'nombre' => 'Cerámica',
            'slug' => 'ceramica',
            'descripcion' => 'Piezas de barro y gres.',
        ]);

        $producto = Producto::create([
            'categoria_id' => $categoria->id,
            'nombre' => 'Cuenco de prueba',
            'descripcion' => 'Cuenco para los tests.',
            'precio_centimos' => 1850,
            'existencias' => 10,
            'activo' => true,
        ]);

        return [$categoria, $producto];
    }

    public function test_un_invitado_en_administracion_es_redirigido_al_acceso(): void
    {
        $respuesta = $this->get('/administracion');

        $respuesta->assertRedirect(route('acceso'));
    }

    public function test_un_cliente_recibe_403_en_administracion(): void
    {
        $cliente = User::factory()->create(['rol' => 'cliente']);

        $respuesta = $this->actingAs($cliente)->get('/administracion');

        $respuesta->assertForbidden();
    }

    public function test_un_artesano_recibe_403_en_administracion(): void
    {
        $artesano = User::factory()->create(['rol' => 'artesano']);

        $respuesta = $this->actingAs($artesano)->get('/administracion');

        $respuesta->assertForbidden();
    }

    public function test_un_administrador_ve_el_panel(): void
    {
        $this->categoriaConProducto();

        $respuesta = $this->actingAs($this->administrador())->get('/administracion');

        $respuesta->assertOk();
        $respuesta->assertSee('Resumen de la tienda');
        $respuesta->assertSee('Productos');
        $respuesta->assertSee('Usuarios por rol');
    }

    public function test_crear_producto_convierte_euros_a_centimos(): void
    {
        [$categoria] = $this->categoriaConProducto();

        $respuesta = $this->actingAs($this->administrador())->post('/administracion/productos', [
            'nombre' => 'Jarrón nuevo',
            'descripcion' => 'Jarrón de gres.',
            'categoria_id' => $categoria->id,
            'precio' => '18,50',
            'existencias' => 7,
            'activo' => '1',
        ]);

        $respuesta->assertRedirect(route('administracion.productos.index'));
        $this->assertDatabaseHas('productos', [
            'nombre' => 'Jarrón nuevo',
            'precio_centimos' => 1850,
            'existencias' => 7,
            'activo' => true,
        ]);
    }

    public function test_crear_producto_con_precio_de_un_decimal_convierte_bien(): void
    {
        [$categoria] = $this->categoriaConProducto();

        $this->actingAs($this->administrador())->post('/administracion/productos', [
            'nombre' => 'Taza sencilla',
            'categoria_id' => $categoria->id,
            'precio' => '7.5',
            'existencias' => 3,
        ]);

        $this->assertDatabaseHas('productos', [
            'nombre' => 'Taza sencilla',
            'precio_centimos' => 750,
            'activo' => false,
        ]);
    }

    public function test_desactivar_producto_lo_oculta_del_catalogo(): void
    {
        [, $producto] = $this->categoriaConProducto();

        $respuesta = $this->actingAs($this->administrador())
            ->post('/administracion/productos/'.$producto->id.'/alternar');

        $respuesta->assertRedirect();
        $this->assertDatabaseHas('productos', [
            'id' => $producto->id,
            'activo' => false,
        ]);

        $this->get('/catalogo')->assertDontSee('Cuenco de prueba');
    }

    public function test_una_categoria_con_productos_no_se_puede_eliminar(): void
    {
        [$categoria] = $this->categoriaConProducto();

        $respuesta = $this->actingAs($this->administrador())
            ->delete('/administracion/categorias/'.$categoria->id);

        $respuesta->assertRedirect();
        $respuesta->assertSessionHas('error');
        $this->assertDatabaseHas('categorias', ['id' => $categoria->id]);
    }

    public function test_crear_categoria_genera_slug_unico(): void
    {
        $this->categoriaConProducto();

        $this->actingAs($this->administrador())->post('/administracion/categorias', [
            'nombre' => 'Cerámica',
            'descripcion' => 'Otra cerámica.',
        ]);

        $this->assertDatabaseHas('categorias', [
            'nombre' => 'Cerámica',
            'slug' => 'ceramica-2',
        ]);
    }

    public function test_el_cambio_de_rol_funciona(): void
    {
        $artesano = User::factory()->create(['rol' => 'artesano']);

        $respuesta = $this->actingAs($this->administrador())
            ->patch('/administracion/usuarios/'.$artesano->id.'/rol', ['rol' => 'cliente']);

        $respuesta->assertRedirect();
        $this->assertDatabaseHas('users', [
            'id' => $artesano->id,
            'rol' => 'cliente',
        ]);
    }

    public function test_un_administrador_no_puede_degradarse_a_si_mismo(): void
    {
        $administrador = $this->administrador();

        $respuesta = $this->actingAs($administrador)
            ->patch('/administracion/usuarios/'.$administrador->id.'/rol', ['rol' => 'cliente']);

        $respuesta->assertRedirect();
        $respuesta->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id' => $administrador->id,
            'rol' => 'administrador',
        ]);
    }
}
