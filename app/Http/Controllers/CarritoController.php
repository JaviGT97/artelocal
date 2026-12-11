<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function index(Request $peticion): View
    {
        $carrito = $this->obtenerCarrito($peticion);
        $productos = Producto::with('categoria')
            ->whereIn('id', array_keys($carrito))
            ->get()
            ->keyBy('id');

        $lineas = [];
        $avisos = [];
        $carritoLimpio = [];
        $totalCentimos = 0;

        foreach ($carrito as $productoId => $cantidad) {
            $producto = $productos->get($productoId);

            if ($producto === null || ! $producto->activo || $producto->existencias === 0) {
                $avisos[] = 'Hemos retirado de tu carrito un producto que ya no está disponible.';

                continue;
            }

            if ($cantidad > $producto->existencias) {
                $cantidad = $producto->existencias;
                $avisos[] = 'Hemos ajustado la cantidad de «'.$producto->nombre.'» a las existencias disponibles.';
            }

            $carritoLimpio[$producto->id] = $cantidad;
            $subtotalCentimos = $producto->precio_centimos * $cantidad;
            $totalCentimos += $subtotalCentimos;

            $lineas[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'subtotalFormateado' => $this->formatearCentimos($subtotalCentimos),
            ];
        }

        if ($carritoLimpio !== $carrito) {
            $peticion->session()->put('carrito', $carritoLimpio);
        }

        return view('carrito.index', [
            'lineas' => $lineas,
            'avisos' => array_unique($avisos),
            'totalFormateado' => $this->formatearCentimos($totalCentimos),
        ]);
    }

    public function anadir(Request $peticion, Producto $producto): RedirectResponse
    {
        $datos = $peticion->validate([
            'cantidad' => ['nullable', 'integer', 'min:1'],
        ], [
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad debe ser al menos 1.',
        ]);

        if (! $producto->activo || $producto->existencias === 0) {
            return back()->with('aviso', '«'.$producto->nombre.'» está agotado y no se puede añadir al carrito.');
        }

        $carrito = $this->obtenerCarrito($peticion);
        $cantidadPedida = ($carrito[$producto->id] ?? 0) + ($datos['cantidad'] ?? 1);
        $cantidadFinal = min($cantidadPedida, $producto->existencias);
        $carrito[$producto->id] = $cantidadFinal;
        $peticion->session()->put('carrito', $carrito);

        if ($cantidadFinal < $cantidadPedida) {
            return back()->with('aviso', 'Solo quedan '.$producto->existencias.' unidades de «'.$producto->nombre.'» en el taller; hemos dejado tu carrito en ese máximo.');
        }

        return back()->with('mensaje', '«'.$producto->nombre.'» se ha añadido a tu carrito.');
    }

    public function actualizar(Request $peticion, Producto $producto): RedirectResponse
    {
        $datos = $peticion->validate([
            'cantidad' => ['required', 'integer', 'min:0'],
        ], [
            'cantidad.required' => 'Indica la cantidad que quieres.',
            'cantidad.integer' => 'La cantidad debe ser un número entero.',
            'cantidad.min' => 'La cantidad no puede ser negativa.',
        ]);

        $carrito = $this->obtenerCarrito($peticion);

        if ($datos['cantidad'] === 0 || ! $producto->activo || $producto->existencias === 0) {
            unset($carrito[$producto->id]);
            $peticion->session()->put('carrito', $carrito);

            return back()->with('mensaje', '«'.$producto->nombre.'» se ha retirado de tu carrito.');
        }

        $cantidadFinal = min($datos['cantidad'], $producto->existencias);
        $carrito[$producto->id] = $cantidadFinal;
        $peticion->session()->put('carrito', $carrito);

        if ($cantidadFinal < $datos['cantidad']) {
            return back()->with('aviso', 'Solo quedan '.$producto->existencias.' unidades de «'.$producto->nombre.'» en el taller; hemos dejado tu carrito en ese máximo.');
        }

        return back()->with('mensaje', 'Cantidad de «'.$producto->nombre.'» actualizada.');
    }

    public function quitar(Request $peticion, Producto $producto): RedirectResponse
    {
        $carrito = $this->obtenerCarrito($peticion);
        unset($carrito[$producto->id]);
        $peticion->session()->put('carrito', $carrito);

        return back()->with('mensaje', '«'.$producto->nombre.'» se ha retirado de tu carrito.');
    }

    public function vaciar(Request $peticion): RedirectResponse
    {
        $peticion->session()->forget('carrito');

        return back()->with('mensaje', 'Tu carrito se ha vaciado.');
    }

    private function obtenerCarrito(Request $peticion): array
    {
        $carrito = $peticion->session()->get('carrito', []);

        return is_array($carrito) ? $carrito : [];
    }

    private function formatearCentimos(int $centimos): string
    {
        return number_format($centimos / 100, 2, ',', '.').' €';
    }
}
