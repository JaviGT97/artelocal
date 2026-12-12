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
            'anadir_carrito' => 'Añadir al carrito',
            'quitar_carrito' => 'Quitar del carrito',
            'actualizar_carrito' => 'Actualizar carrito',
            'vaciar_carrito' => 'Vaciar carrito',
            'cambiar_contrasena' => 'Cambio de contraseña',
            'marcar_predeterminada' => 'Dirección predeterminada',
            'iniciar_sesion' => 'Inicio de sesión',
            'cerrar_sesion' => 'Cierre de sesión',
        ];
    }

    public static function entidades(): array
    {
        return [
            'usuario' => 'Usuario',
            'tienda' => 'Tienda',
            'producto' => 'Producto',
            'categoria' => 'Categoría',
            'carrito' => 'Carrito',
            'perfil' => 'Perfil',
            'direccion' => 'Dirección',
            'sesion' => 'Sesión',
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
