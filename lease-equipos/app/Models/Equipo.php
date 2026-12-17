<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Equipo extends Model
{
    protected $fillable = [
        'codigo',
        'tipo',
        'cliente',
        'estado',
        'fecha_entrega',
    ];

    protected function casts(): array
    {
        return [
            'fecha_entrega' => 'date:Y-m-d',
        ];
    }


    protected function codigo(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtoupper(trim($value)),
        );
    }
}
