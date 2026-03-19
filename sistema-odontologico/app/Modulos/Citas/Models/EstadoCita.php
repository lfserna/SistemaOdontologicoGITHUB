<?php

namespace App\Modulos\Citas\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCita extends Model
{
    use HasFactory;

    protected $table = 'estados_cita';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'codigo',
        'color',
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'estado_cita_id');
    }
}
