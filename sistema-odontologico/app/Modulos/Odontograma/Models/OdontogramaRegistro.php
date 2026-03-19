<?php

namespace App\Modulos\Odontograma\Models;

use App\Modulos\Citas\Models\Doctor;
use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OdontogramaRegistro extends Model
{
    use HasFactory;

    protected $table = 'odontograma_registros';

    protected $fillable = [
        'cliente_id',
        'paciente_id',
        'consulta_id',
        'pieza_dental_id',
        'superficie_dental_id',
        'estado_odontograma_id',
        'tipo_registro',
        'descripcion',
        'fecha_registro',
        'doctor_id',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'fecha_registro' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'consulta_id');
    }

    public function piezaDental()
    {
        return $this->belongsTo(PiezaDental::class, 'pieza_dental_id');
    }

    public function superficieDental()
    {
        return $this->belongsTo(SuperficieDental::class, 'superficie_dental_id');
    }

    public function estadoOdontograma()
    {
        return $this->belongsTo(EstadoOdontograma::class, 'estado_odontograma_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}