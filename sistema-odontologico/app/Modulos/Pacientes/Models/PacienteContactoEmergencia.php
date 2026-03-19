<?php

namespace App\Modulos\Pacientes\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteContactoEmergencia extends Model
{
    use HasFactory;

    protected $table = 'paciente_contactos_emergencia';

    protected $fillable = [
        'paciente_id',
        'nombre',
        'telefono',
        'parentesco',
        'observaciones',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }
}
