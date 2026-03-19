<?php

namespace App\Modulos\Odontograma\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuperficieDental extends Model
{
    use HasFactory;

    protected $table = 'superficies_dentales';

    public $timestamps = false;

    protected $fillable = [
        'codigo',
        'nombre',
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
        return $this->hasMany(OdontogramaRegistro::class, 'superficie_dental_id');
    }
}