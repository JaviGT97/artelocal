<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroActividad extends Model
{
    protected $table = 'registros_actividad';

    protected $fillable = [
        'user_id',
        'accion',
        'entidad',
        'entidad_id',
        'descripcion',
        'datos',
        'direccion_ip',
    ];

    protected function casts(): array
    {
        return [
            'datos' => 'array',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function acciones(): array
    {
        return [
            'crear' => 'Creación',
            'editar' => 'Edición',
            'eliminar' => 'Eliminación',
            'activar' => 'Activación',
            'desactivar' => 'Desactivación',
            'cambiar_plan' => 'Cambio de plan',
            'cambiar_rol' => 'Cambio de rol',
            'registrar_usuario' => 'Registro de usuario',
        ];
    }

    public static function entidades(): array
    {
        return [
            'usuario' => 'Usuario',
            'tienda' => 'Tienda',
            'producto' => 'Producto',
            'categoria' => 'Categoría',
        ];
    }

    public function accionFormateada(): string
    {
        return self::acciones()[$this->accion] ?? ucfirst(str_replace('_', ' ', $this->accion));
    }

    public function entidadFormateada(): string
    {
        return self::entidades()[$this->entidad] ?? ucfirst($this->entidad);
    }
}
