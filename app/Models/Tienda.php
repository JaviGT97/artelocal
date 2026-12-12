<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tienda extends Model
{
    protected $table = 'tiendas';

    protected $fillable = [
        'user_id',
        'nombre',
        'slug',
        'descripcion',
        'localidad',
        'plan',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function limiteProductos(): ?int
    {
        return match ($this->plan) {
            'taller' => 100,
            'cooperativa' => null,
            default => 10,
        };
    }

    public function puedeAnadirProducto(): bool
    {
        $limite = $this->limiteProductos();

        return $limite === null || $this->productos()->count() < $limite;
    }

    protected function planFormateado(): Attribute
    {
        return Attribute::get(fn (): string => ucfirst($this->plan));
    }

    public static function slugUnico(string $nombre, ?int $ignorarId = null): string
    {
        $base = Str::slug($nombre);
        $base = $base !== '' ? $base : 'tienda';
        $slug = $base;
        $numero = 2;

        while (self::where('slug', $slug)
            ->when($ignorarId !== null, fn ($consulta) => $consulta->whereKeyNot($ignorarId))
            ->exists()) {
            $slug = $base.'-'.$numero;
            $numero++;
        }

        return $slug;
    }
}
