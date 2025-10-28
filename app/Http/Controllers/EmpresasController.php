<?php

namespace App\Http\Controllers;

use App\Models\Empresas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;


class EmpresasController extends Controller
{
/*
|--------------------------------------------------------------------------
| index
|--------------------------------------------------------------------------
|
*/

    public function index()
    {

        $data = DB::table('empresas')
                ->leftJoin('ciudades', 'empresas.ciudad_id', '=', 'ciudades.id')
                ->leftJoin('departamentos', 'ciudades.departamento_id', '=', 'departamentos.id')
                ->leftJoin('paises', 'departamentos.pais_id', '=', 'paises.id')
                ->select(
                    'empresas.*',
                    'ciudades.nombre AS nom_ciudad',
                    'departamentos.nombre AS nom_departamento',
                    'paises.nombre AS nom_pais',
                    DB::raw('(CASE WHEN empresas.status = 1 THEN "Activo" ELSE "Inactivo" END) AS estado_elemento'))
                ->where('empresas.status', '<>', 3 )
                ->orderByRaw('empresas.id ASC')
                ->get();

        $titulo = 'Empresas';
        

        return view('empresas.index', compact('data', 'titulo'));
    }


/*
|--------------------------------------------------------------------------
| create
|--------------------------------------------------------------------------
|
*/

    public function create()
    {
        $titulo = 'Empresas';

        $paises = DB::table('paises')->where('status', 1 )->where('empresa_id', Auth::user()->empresa_id)->get();

        return view('empresas.create', compact('titulo', 'paises'));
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
        $data = Empresas::create($request->all());

        return redirect ('admin/empresas')->with('success', 'Registro creado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| edit
|--------------------------------------------------------------------------
|
*/

    public function edit($id)
    {

        $data = Empresas::find($id);

        $paises = DB::table('paises')->where('status', 1 )->where('empresa_id', Auth::user()->empresa_id)->get();
        $departamentos = DB::table('departamentos')->where('status', 1 )->get();

        $titulo = 'Empresas';

        return view ('empresas.edit')->with (compact('data', 'titulo', 'departamentos', 'paises'));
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

        $datos = Empresas::find($id)->update($request->all());
        
        return redirect ('admin/empresas')->with('success', 'Registro actualizado exitosamente');
    }



/*
|--------------------------------------------------------------------------
| destroy
|--------------------------------------------------------------------------
|
*/

    public function destroy($id)
    {
        $data = Empresas::find($id);
        $data->status = 3;
        $data->user_update = Auth::id();
        $data->save();
    
        return redirect ('admin/empresas');
    }


/*
|--------------------------------------------------------------------------
| Activar publicación
|--------------------------------------------------------------------------
|
*/

    public function active($id)
    {

        $data = Empresas::find($id);
        $data->status = 1;
        $data->user_update = Auth::id();
        $data->save();
    
        return redirect ('admin/empresas');
    }


/*
|--------------------------------------------------------------------------
| Desactivar publicación
|--------------------------------------------------------------------------
|
*/

    public function inactive($id)
    {
        $data = Empresas::find($id);
        $data->status = 2;
        $data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/empresas');
    }
}