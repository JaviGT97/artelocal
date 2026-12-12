<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'categoria_id',
        'tienda_id',
        'nombre',
        'descripcion',
        'precio_centimos',
        'existencias',
        'activo',
        'imagen',
    ];

    protected function casts(): array
    {
        return [
            'precio_centimos' => 'integer',
            'existencias' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function tienda(): BelongsTo
    {
        return $this->belongsTo(Tienda::class);
    }

    protected function precioFormateado(): Attribute
    {
        return Attribute::get(fn (): string => number_format($this->precio_centimos / 100, 2, ',', '.').' €');
    }
}
