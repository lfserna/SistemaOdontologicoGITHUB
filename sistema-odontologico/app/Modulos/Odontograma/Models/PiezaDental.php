<?php

namespace App\Modulos\Odontograma\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiezaDental extends Model
{
    use HasFactory;

    protected $table = 'piezas_dentales';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
        'tipo_denticion',
        'cuadrante',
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
        return $this->hasMany(OdontogramaRegistro::class, 'pieza_dental_id');
    }
}