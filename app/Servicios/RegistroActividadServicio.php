<?php

namespace App\Servicios;

use App\Models\RegistroActividad;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegistroActividadServicio
{
    public static function registrar(string $accion, string $entidad, ?int $entidadId, string $descripcion, array $datos = [], ?User $usuario = null): RegistroActividad
    {
        $autor = $usuario ?? Auth::user();

        return RegistroActividad::create([
            'user_id' => $autor?->id,
            'accion' => $accion,
            'entidad' => $entidad,
            'entidad_id' => $entidadId,
            'descripcion' => $descripcion,
            'datos' => self::datosSeguros($datos),
            'direccion_ip' => request()->ip(),
        ]);
    }

    public static function nombreAutor(?User $usuario = null): string
    {
        $autor = $usuario ?? Auth::user();

        return $autor?->name ?? 'El sistema';
    }

    private static function datosSeguros(array $datos): ?array
    {
        $seguros = [];

        foreach ($datos as $clave => $valor) {
            $claveTexto = mb_strtolower((string) $clave);

            foreach (['contrasena', 'password', 'token', 'secret', 'tarjeta', 'card', 'cvv'] as $prohibida) {
                if (str_contains($claveTexto, $prohibida)) {
                    continue 2;
                }
            }

            $seguros[$clave] = is_array($valor) ? self::datosSeguros($valor) : $valor;
        }

        return $seguros === [] ? null : $seguros;
    }
}
