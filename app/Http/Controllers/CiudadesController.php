<?php

namespace App\Http\Controllers;

use App\Models\ciudades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CiudadesRequest;
use DB;

class CiudadesController extends Controller
{
    /*
}
|--------------------------------------------------------------------------
| index
|--------------------------------------------------------------------------
|
*/

    public function index()
    {
        $data = DB::table('ciudades')
            ->leftJoin('users', 'ciudades.user_create', '=', 'users.id')
            ->leftJoin('departamentos', 'ciudades.departamento_id', '=', 'departamentos.id')
            ->leftJoin('paises', 'ciudades.pais_id', '=', 'paises.id')
            ->select(
                'ciudades.*',
                'departamentos.nombre AS nom_departamento',
                'paises.nombre AS nom_pais')
            ->where('ciudades.status', '<>', 3 )
            ->orderByRaw('ciudades.id ASC')
            ->get();

        $titulo = 'Ciudades';

        return view('ciudades.index', compact('data', 'titulo'));
    }


/*
|--------------------------------------------------------------------------
| create
|--------------------------------------------------------------------------
|
*/

    public function create()
    {
        $departamentos = DB::table('departamentos')->where('status', 1 )->get();
        $titulo = 'Ciudades';

        return view('ciudades.create', compact('titulo', 'departamentos'));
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
        $data = Ciudades::create($request->all());

        return redirect ('admin/ciudades')->with('success', 'Registro creado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| edit
|--------------------------------------------------------------------------
|
*/

    public function edit($id)
    {

        $data = Ciudades::find($id); 
        $paises = DB::table('paises')->where('status', 1 )->get();      
        $departamentos = DB::table('departamentos')->where('status', 1 )->get();      
        $titulo = 'Ciudades';

        return view ('ciudades.edit')->with (compact('data', 'titulo', 'paises', 'departamentos'));
    }



/*
|--------------------------------------------------------------------------
| update
|--------------------------------------------------------------------------
|
*/
    public function update(Request $request, $id)
    {

        $data = Ciudades::find($id);
        $data->pais_id = $request->input('pais_id');
        $data->departamento_id = $request->input('departamento_id');
        $data->nombre = $request->input('nombre');
        $data->user_update = Auth::id();
        $data->save();

        
        return redirect ('admin/ciudades')->with('success', 'Registro actualizado exitosamente');
    }



/*
|--------------------------------------------------------------------------
| destroy
|--------------------------------------------------------------------------
|
*/

    public function destroy($id)
    {
        $data = Ciudades::find($id);
        $data->status = 3;
        $data->user_update = Auth::id();
        $data->save();
  
        // Agregar mensaje de sesión para indicar la eliminación exitosa
        return redirect('admin/ciudades')->with('eliminar', 'ok');
    }


/*
|--------------------------------------------------------------------------
| Activar publicación
|--------------------------------------------------------------------------
|
*/

    public function active($id)
    {

        $data = Ciudades::find($id);
        $data->status = 1;
        $data->user_update = Auth::id();
        $data->save();
  
        return redirect ('admin/ciudades')->with('success', 'Registro activado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| Desactivar publicación
|--------------------------------------------------------------------------
|
*/

    public function inactive($id)
    {
        $data = Ciudades::find($id);
        $data->status = 2;
        $data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/ciudades')->with('success', 'Registro inactivado exitosamente');
    }

/*
|--------------------------------------------------------------------------
| API municipios por departamento
|--------------------------------------------------------------------------
|
*/

    public function municipios($departamento_id)
    {
        $municipios = DB::table('ciudades')
                        ->where('departamento_id', $departamento_id )
                        ->where('status', 1 )
                        ->get();

        return $municipios;
    }

/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
|
*/

    public function ciudades($ciudades)
    {
        $ciudades = DB::table('ciudades')->where('departamento_id', $ciudades)->get();   

        return $ciudades;
    }

}