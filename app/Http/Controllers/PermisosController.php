<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DB;

class PermisosController extends Controller
{
/*
|--------------------------------------------------------------------------
| index
|--------------------------------------------------------------------------
|
*/

    public function index()
    {
        $data = DB::table('permissions')
                ->orderByRaw('permissions.name ASC')
                ->get();

        $titulo = 'Permisos';


        return view ('permisos.index')->with (compact('data', 'titulo'));
    }
}
