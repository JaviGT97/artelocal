<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Direccion extends Model
{
    protected $table = 'direcciones';

    protected $fillable = [
        'user_id',
        'nombre_completo',
        'calle',
        'numero',
        'piso',
        'codigo_postal',
        'localidad',
        'provincia',
        'telefono',
        'predeterminada',
    ];

    protected function casts(): array
    {
        return [
            'predeterminada' => 'boolean',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function direccionCompleta(): Attribute
    {
        return Attribute::get(function (): string {
            $partes = array_filter([
                $this->calle.' '.$this->numero,
                $this->piso,
                $this->codigo_postal.' '.$this->localidad,
                '('.$this->provincia.')',
            ]);

            return implode(', ', $partes);
        });
    }
}
