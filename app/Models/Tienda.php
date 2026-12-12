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
        'plan_actualizado_en',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
            'plan_actualizado_en' => 'datetime',
        ];
    }

    public static function planes(): array
    {
        return [
            'semilla' => ['nombre' => 'Semilla', 'precio' => 0, 'limite' => 10, 'descripcion' => 'Para dar el primer paso y probar la venta en línea sin coste fijo.'],
            'taller' => ['nombre' => 'Taller', 'precio' => 12, 'limite' => 100, 'descripcion' => 'Para talleres que ya venden y quieren crecer con su propia marca.'],
            'cooperativa' => ['nombre' => 'Cooperativa', 'precio' => 29, 'limite' => null, 'descripcion' => 'Para equipos y colectivos que venden juntos bajo un mismo techo.'],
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
        return self::planes()[$this->plan]['limite'] ?? 10;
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
