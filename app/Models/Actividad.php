<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Actividad extends Model
{
    use HasFactory;

    protected $table = 'actividades';

    protected $fillable = [
        'recordatorio_id',
        'descripcion',
        'estado',
        'nota'
    ];

    public function recordatorio()
    {
        return $this->belongsTo(\App\Models\Recordatorio::class);
    }

    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    protected function descripcion(): Attribute
    {
        return Attribute::make(
            set: fn($value) => ucfirst(strtolower($value))
        );
    }
}
