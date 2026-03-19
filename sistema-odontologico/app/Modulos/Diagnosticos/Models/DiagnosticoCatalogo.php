<?php

namespace App\Modulos\Diagnosticos\Models;

use App\Modulos\Clientes\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiagnosticoCatalogo extends Model
{
    use HasFactory;

    protected $table = 'diagnosticos_catalogo';

    protected $fillable = [
        'cliente_id',
        'codigo',
        'nombre',
        'descripcion',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function diagnosticos()
    {
        return $this->hasMany(Diagnostico::class, 'diagnostico_catalogo_id');
    }
}