<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'n_documento',
        'email',
        'telefono',
        'celular',
        'web',
        'ciudad_id',
        'direccion',
        'ceo',
        'sector',
        'google_maps',
        'facebook',
        'twitter',
        'youtube',
        'instagram',
        'tiktok',
        'linkedin',
        'descripcion',
        'status',
        'user_create',
        'user_update'
    ];
}


            