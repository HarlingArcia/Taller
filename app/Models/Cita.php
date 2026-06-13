<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    // Aquí autorizamos qué columnas se pueden llenar desde el formulario
    protected $fillable = [
        'nombre_cliente',
        'telefono',
        'vehiculo',
        'fecha_cita',
        'falla_descripcion',
        'estado'
    ];
}