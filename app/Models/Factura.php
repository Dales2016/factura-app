<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente',
        'producto',
        'cantidad',
        'precio',
        'iva',
        'subtotal',
        'monto_iva',
        'total',
    ];
}