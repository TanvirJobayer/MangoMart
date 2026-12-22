<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mango extends Model
{
    protected $fillable = [
        'name',
        'quantity (Kg)',
        'price (Kg)',
    ];
}
