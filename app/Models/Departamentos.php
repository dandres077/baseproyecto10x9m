<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamentos extends Model
{
    use HasFactory;

    protected $fillable = [
        'pais_id',
        'nombre', 
        'status', 
        'user_create', 
        'user_update'
    ];
}
