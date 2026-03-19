<?php

namespace App\Modulos\Diagnosticos\Models;

use App\Modulos\Clientes\Models\Cliente;
use App\Modulos\Consultas\Models\Consulta;
use App\Modulos\Odontograma\Models\PiezaDental;
use App\Modulos\Pacientes\Models\Paciente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    use HasFactory;

    protected $table = 'diagnosticos';

    protected $fillable = [
        'cliente_id',
        'consulta_id',
        'paciente_id',
        'diagnostico_catalogo_id',
        'pieza_dental_id',
        'descripcion',
        'tipo',
        'observaciones',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'consulta_id');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'paciente_id');
    }

    public function diagnosticoCatalogo()
    {
        return $this->belongsTo(DiagnosticoCatalogo::class, 'diagnostico_catalogo_id');
    }

    public function piezaDental()
    {
        return $this->belongsTo(PiezaDental::class, 'pieza_dental_id');
    }
}