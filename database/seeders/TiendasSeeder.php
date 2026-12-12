<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Tienda;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TiendasSeeder extends Seeder
{
    public function run(): void
    {
        $tiendas = [
            [
                'usuario' => ['name' => 'Carmen Vega', 'email' => 'alfareria@artelocal.local'],
                'tienda' => [
                    'nombre' => 'Alfarería La Vega',
                    'slug' => 'alfareria-la-vega',
                    'descripcion' => 'Barro, torno y esmaltes hechos despacio en el taller. Cada pieza sale distinta porque la hacen unas manos, no un molde.',
                    'localidad' => 'Sevilla',
                    'plan' => 'semilla',
                    'activa' => true,
                ],
                'productos' => [
                    'Cuenco de barro vidriado',
                    'Jarrón de torno con esmalte verde',
                    'Maceta de terracota con plato',
                    'Colgante de cerámica esmaltada',
                ],
            ],
            [
                'usuario' => ['name' => 'Lucía Huerta', 'email' => 'hilos@artelocal.local'],
                'tienda' => [
                    'nombre' => 'Hilos y Huerta',
                    'slug' => 'hilos-y-huerta',
                    'descripcion' => 'Textil tejido en telar y cosmética natural en pequeños lotes, con ingredientes cercanos y fórmulas sencillas.',
                    'localidad' => 'Córdoba',
                    'plan' => 'taller',
                    'activa' => true,
                ],
                'productos' => [
                    'Manta de lana tejida en telar',
                    'Bolso de algodón con bordado floral',
                    'Camino de mesa de lino bordado',
                    'Jabón de aceite de oliva y lavanda',
                    'Aceite corporal de almendras dulces',
                    'Bálsamo labial de cera de abeja',
                ],
            ],
            [
                'usuario' => ['name' => 'Manuel Olivo', 'email' => 'olivo@artelocal.local'],
                'tienda' => [
                    'nombre' => 'Olivo y Plata',
                    'slug' => 'olivo-y-plata',
                    'descripcion' => 'Madera de olivo, despensa artesana y plata trabajada a mano: oficios de la tierra reunidos en un mismo taller.',
                    'localidad' => 'Jaén',
                    'plan' => 'cooperativa',
                    'activa' => true,
                ],
                'productos' => [
                    'Tabla de olivo para quesos',
                    'Caja de pino con tapa corredera',
                    'Peonza de madera torneada',
                    'Aceite de oliva virgen extra 500 ml',
                    'Mermelada de naranja amarga',
                    'Pestiños de miel',
                    'Pendientes de plata con forma de hoja',
                    'Anillo de plata martillada',
                ],
            ],
        ];

        foreach ($tiendas as $datos) {
            $usuario = User::updateOrCreate(
                ['email' => $datos['usuario']['email']],
                [
                    'name' => $datos['usuario']['name'],
                    'password' => Hash::make('password'),
                    'rol' => 'artesano',
                ]
            );

            $tienda = Tienda::updateOrCreate(
                ['slug' => $datos['tienda']['slug']],
                array_merge($datos['tienda'], ['user_id' => $usuario->id])
            );

            Producto::whereIn('nombre', $datos['productos'])
                ->update(['tienda_id' => $tienda->id]);
        }
    }
}
