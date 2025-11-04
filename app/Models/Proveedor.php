<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    
    protected $fillable = [
        'nombre',
        'contacto',
        'imagen'
    ];

    public function computadoras()
    {
        return $this->hasMany(Computadora::class);
    }
}