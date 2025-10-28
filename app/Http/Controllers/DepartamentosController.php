<?php

namespace App\Http\Controllers;

use App\Models\Departamentos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\DepartamentosRequest;
use DB;

class DepartamentosController extends Controller
{
/*
|--------------------------------------------------------------------------
| index
|--------------------------------------------------------------------------
|
*/

    public function index()
    {
        $data = DB::table('departamentos')
            ->leftJoin('paises', 'departamentos.pais_id', '=', 'paises.id')
            ->select(
                'departamentos.*',
                'paises.nombre as nom_pais',
                DB::raw('(CASE WHEN departamentos.status = 1 THEN "Activo" ELSE "Inactivo" END) AS estado_elemento'))
            ->where('departamentos.status', '<>', 3 )
            ->orderByRaw('departamentos.id ASC')
            ->get();

        $titulo = 'Departamentos';

        return view('departamentos.index', compact('data', 'titulo'));
    }


/*
|--------------------------------------------------------------------------
| create
|--------------------------------------------------------------------------
|
*/

    public function create()
    {
        $paises = DB::table('paises')->where('status', 1 )->get();
        $titulo = 'Departamentos';
        return view('departamentos.create', compact('titulo', 'paises'));
    }


/*
|--------------------------------------------------------------------------
| store
|--------------------------------------------------------------------------
|
*/
    public function store(Request $request)
    {

        $request['user_create'] = Auth::id();
        $request['empresa_id'] = Auth::user()->empresa_id;
        $data = Departamentos::create($request->all());

        return redirect ('admin/departamentos')->with('success', 'Registro creado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| edit
|--------------------------------------------------------------------------
|
*/

    public function edit($id)
    {

        $data = Departamentos::find($id);
        $paises = DB::table('paises')->where('status', 1 )->get();        
        $titulo = 'Departamentos';

        return view ('departamentos.edit')->with (compact('data', 'titulo', 'paises'));
    }



/*
|--------------------------------------------------------------------------
| update
|--------------------------------------------------------------------------
|
*/
    public function update(Request $request, $id)
    {

        $data = Departamentos::find($id);
        $data->pais_id = $request->input('pais_id');
        $data->nombre = $request->input('nombre');
        $data->user_update = Auth::id();
        $data->save();

        
        return redirect ('admin/departamentos')->with('success', 'Registro actualizado exitosamente');
    }



/*
|--------------------------------------------------------------------------
| destroy
|--------------------------------------------------------------------------
|
*/

    public function destroy($id)
    {
        $data = Departamentos::find($id);
        $data->status = 3;
        $data->user_update = Auth::id();
        $data->save();
  
        return redirect ('admin/departamentos')->with('eliminar', 'ok');
    }


/*
|--------------------------------------------------------------------------
| Activar publicación
|--------------------------------------------------------------------------
|
*/

    public function active($id)
    {

        $data = Departamentos::find($id);
        $data->status = 1;
        $data->user_update = Auth::id();
        $data->save();
  
        return redirect ('admin/departamentos')->with('success', 'Registro activado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| Desactivar publicación
|--------------------------------------------------------------------------
|
*/

    public function inactive($id)
    {
        $data = Departamentos::find($id);
        $data->status = 2;
        $data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/departamentos')->with('success', 'Registro inactivado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
|
*/

    public function departamentos($pais_id)
    {

        $departamentos = DB::table('departamentos')->select('id', 'nombre')->where('pais_id', $pais_id)->get();   

        return $departamentos;
    }
}
