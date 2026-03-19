<?php

namespace App\Modulos\Odontograma\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoOdontograma extends Model
{
    use HasFactory;

    protected $table = 'estados_odontograma';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo',
        'color_hex',
        'simbolo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function registros()
    {
        return $this->hasMany(OdontogramaRegistro::class, 'estado_odontograma_id');
    }
}