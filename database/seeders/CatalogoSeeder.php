<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $catalogo = [
            'ceramica' => [
                'nombre' => 'Cerámica',
                'descripcion' => 'Barro, torno y horno con raíz andaluza: cada pieza sale distinta porque la hacen unas manos, no un molde industrial.',
                'productos' => [
                    ['nombre' => 'Cuenco de barro vidriado', 'descripcion' => 'Cuenco torneado a mano con vidriado interior, ideal para sopas, ensaladas y desayunos con calma.', 'precio_centimos' => 1850, 'existencias' => 14, 'imagen' => 'images/productos/cuenco-barro-vidriado.svg'],
                    ['nombre' => 'Jarrón de torno con esmalte verde', 'descripcion' => 'Jarrón de gres esmaltado en tonos verdes, cocido en horno de taller. Ninguno sale igual que otro.', 'precio_centimos' => 4200, 'existencias' => 6, 'imagen' => 'images/productos/jarron-torno-esmalte-verde.svg'],
                    ['nombre' => 'Maceta de terracota con plato', 'descripcion' => 'Maceta clásica de barro cocido con plato a juego, para hierbas aromáticas en la ventana o el patio.', 'precio_centimos' => 1600, 'existencias' => 22, 'imagen' => 'images/productos/maceta-terracota-plato.svg'],
                ],
            ],
            'textil' => [
                'nombre' => 'Textil',
                'descripcion' => 'Tejidos y prendas hechos despacio, lejos de la moda de usar y tirar, pensados para durar años en casa.',
                'productos' => [
                    ['nombre' => 'Manta de lana tejida en telar', 'descripcion' => 'Manta gruesa de lana tejida en telar tradicional, con flecos rematados a mano.', 'precio_centimos' => 6800, 'existencias' => 4, 'imagen' => 'images/productos/manta-lana-telar.svg'],
                    ['nombre' => 'Bolso de algodón con bordado floral', 'descripcion' => 'Bolso de algodón resistente con bordado floral hecho a mano y forro interior con bolsillo.', 'precio_centimos' => 3450, 'existencias' => 9, 'imagen' => 'images/productos/bolso-algodon-bordado-floral.svg'],
                    ['nombre' => 'Camino de mesa de lino bordado', 'descripcion' => 'Camino de mesa de lino natural con bordado en los extremos, para mesas de diario y de domingo.', 'precio_centimos' => 2900, 'existencias' => 0, 'imagen' => 'images/productos/camino-mesa-lino-bordado.svg'],
                ],
            ],
            'madera' => [
                'nombre' => 'Madera',
                'descripcion' => 'Olivo y otras maderas cercanas trabajadas a mano, con vetas que hacen única cada pieza que sale del banco.',
                'productos' => [
                    ['nombre' => 'Tabla de olivo para quesos', 'descripcion' => 'Tabla maciza de madera de olivo con la veta vista, tratada con aceite alimentario.', 'precio_centimos' => 3200, 'existencias' => 11, 'imagen' => 'images/productos/tabla-olivo-quesos.svg'],
                    ['nombre' => 'Caja de pino con tapa corredera', 'descripcion' => 'Caja artesana de pino para guardar cartas, hilos o recuerdos, con tapa que desliza suave.', 'precio_centimos' => 2400, 'existencias' => 7, 'imagen' => 'images/productos/caja-pino-tapa-corredera.svg'],
                    ['nombre' => 'Peonza de madera torneada', 'descripcion' => 'Peonza clásica torneada y pintada a mano, como las de antes, con su cuerda incluida.', 'precio_centimos' => 950, 'existencias' => 30, 'imagen' => 'images/productos/peonza-madera-torneada.svg'],
                ],
            ],
            'cosmetica-natural' => [
                'nombre' => 'Cosmética natural',
                'descripcion' => 'Elaborada en pequeños lotes con ingredientes cercanos y fórmulas sencillas, sin prisa y sin artificios.',
                'productos' => [
                    ['nombre' => 'Jabón de aceite de oliva y lavanda', 'descripcion' => 'Pastilla de jabón artesano con aceite de oliva y flores de lavanda, curada durante semanas.', 'precio_centimos' => 750, 'existencias' => 40, 'imagen' => 'images/productos/jabon-aceite-oliva-lavanda.svg'],
                    ['nombre' => 'Aceite corporal de almendras dulces', 'descripcion' => 'Aceite corporal ligero de almendras dulces prensadas en frío, para después de la ducha.', 'precio_centimos' => 1450, 'existencias' => 18, 'imagen' => 'images/productos/aceite-corporal-almendras-dulces.svg'],
                    ['nombre' => 'Bálsamo labial de cera de abeja', 'descripcion' => 'Bálsamo labial con cera de abeja y aceite de oliva, en latita reutilizable.', 'precio_centimos' => 550, 'existencias' => 3, 'imagen' => 'images/productos/balsamo-labial-cera-abeja.svg'],
                ],
            ],
            'alimentacion-artesana' => [
                'nombre' => 'Alimentación artesana',
                'descripcion' => 'Productos de despensa hechos como antes, en obradores y almazaras de la tierra, con nombre y apellidos.',
                'productos' => [
                    ['nombre' => 'Aceite de oliva virgen extra 500 ml', 'descripcion' => 'Aceite de oliva virgen extra de cosecha temprana, en botella de medio litro.', 'precio_centimos' => 1190, 'existencias' => 25, 'imagen' => 'images/productos/aceite-oliva-virgen-extra.svg'],
                    ['nombre' => 'Mermelada de naranja amarga', 'descripcion' => 'Mermelada de naranja amarga cocida a fuego lento, con el punto justo de amargor.', 'precio_centimos' => 620, 'existencias' => 16, 'imagen' => 'images/productos/mermelada-naranja-amarga.svg'],
                    ['nombre' => 'Pestiños de miel', 'descripcion' => 'Pestiños tradicionales bañados en miel, de obrador pequeño y receta de siempre.', 'precio_centimos' => 890, 'existencias' => 2, 'imagen' => 'images/productos/pestinos-miel.svg'],
                ],
            ],
            'joyeria' => [
                'nombre' => 'Joyería',
                'descripcion' => 'Piezas de autor diseñadas y acabadas en el taller, en plata y otros materiales nobles, una a una.',
                'productos' => [
                    ['nombre' => 'Pendientes de plata con forma de hoja', 'descripcion' => 'Pendientes de plata de ley con forma de hoja, ligeros y acabados a mano.', 'precio_centimos' => 3800, 'existencias' => 5, 'imagen' => 'images/productos/pendientes-plata-hoja.svg'],
                    ['nombre' => 'Colgante de cerámica esmaltada', 'descripcion' => 'Colgante de cerámica esmaltada en tonos tierra con cordón de cuero ajustable.', 'precio_centimos' => 2650, 'existencias' => 8, 'imagen' => 'images/productos/colgante-ceramica-esmaltada.svg'],
                    ['nombre' => 'Anillo de plata martillada', 'descripcion' => 'Anillo ancho de plata con textura martillada, hecho a medida en el taller.', 'precio_centimos' => 4500, 'existencias' => 4, 'imagen' => 'images/productos/anillo-plata-martillada.svg'],
                ],
            ],
        ];

        foreach ($catalogo as $slug => $datosCategoria) {
            $categoria = Categoria::updateOrCreate(
                ['slug' => $slug],
                ['nombre' => $datosCategoria['nombre'], 'descripcion' => $datosCategoria['descripcion']]
            );

            foreach ($datosCategoria['productos'] as $datosProducto) {
                Producto::updateOrCreate(
                    ['categoria_id' => $categoria->id, 'nombre' => $datosProducto['nombre']],
                    [
                        'descripcion' => $datosProducto['descripcion'],
                        'precio_centimos' => $datosProducto['precio_centimos'],
                        'existencias' => $datosProducto['existencias'],
                        'activo' => true,
                        'imagen' => $datosProducto['imagen'],
                    ]
                );
            }
        }
    }
}
