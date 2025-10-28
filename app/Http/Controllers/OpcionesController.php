<?php

namespace App\Http\Controllers;

use App\Models\Opciones;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class OpcionesController extends Controller
{
/*
|--------------------------------------------------------------------------
| index
|--------------------------------------------------------------------------
|
*/

    public function index()
    {

        $data = DB::table('opciones')
                ->leftJoin('listas', 'opciones.lista_id', '=', 'listas.id')
                ->select(
                    'opciones.*',
                    'listas.nombre as nom_tipo',
                    DB::raw('(CASE WHEN opciones.status = 1 THEN "Activo" ELSE "Inactivo" END) AS estado_elemento'))
                ->where('opciones.status', '<>', 3 )
                ->where('listas.status', 1 )
                ->orderByRaw('opciones.id ASC')
                ->get();
        
        $titulo = 'Opciones';

        return view('opciones.index', compact('data', 'titulo'));
    }


/*
|--------------------------------------------------------------------------
| create
|--------------------------------------------------------------------------
|
*/

    public function create()
    {

        $listas = DB::table('listas')->where('status', 1 )->get();

        $titulo = 'Opciones';

        return view('opciones.create', compact('titulo', 'listas'));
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
        $data = Opciones::create($request->all());

        return redirect ('admin/opciones')->with('success', 'Registro creado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| edit
|--------------------------------------------------------------------------
|
*/

    public function edit($id)
    {

        $data = Opciones::find($id);         

        $listas = DB::table('listas')->where('status', 1 )->get();

        $titulo = 'Opciones';

        return view ('opciones.edit')->with (compact('data', 'titulo', 'listas'));
    }



/*
|--------------------------------------------------------------------------
| update
|--------------------------------------------------------------------------
|
*/
    public function update(Request $request, $id)
    {
       
        $request['user_update'] = Auth::id();

        $datos = Opciones::find($id)->update($request->all());

        return redirect ('admin/opciones')->with('success', 'Registro actualizado exitosamente');
    }



/*
|--------------------------------------------------------------------------
| Activar publicaci贸n
|--------------------------------------------------------------------------
|
*/

    public function active($id)
    {

        $data = Opciones::find($id);
        $data->status = 1;
        $data->user_update = Auth::id();
        $data->save();
  
        return redirect ('admin/opciones')->with('success', 'Registro activado exitosamente');;;
    }


/*
|--------------------------------------------------------------------------
| Desactivar publicaci贸n
|--------------------------------------------------------------------------
|
*/

    public function inactive($id)
    {       

        $data = Opciones::find($id);
        $data->status = 2;
        $data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/opciones')->with('success', 'Registro inactivado exitosamente');;;
    }

/*
|--------------------------------------------------------------------------
| destroy
|--------------------------------------------------------------------------
|
*/

    public function destroy($id)
    {
        $data = Opciones::find($id);
        $data->status = 3;
        $data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/opciones')->with('eliminar', 'ok');
    }
}
