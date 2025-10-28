<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
//use App\Traits\Funciones;
use App\Models\User;
use DB;

class UserController extends Controller
{
    //use Funciones;  

/*-- ----------------------------
-- Index
-- ----------------------------*/

     public function index() 
    {

        //$data = User::all();

        $data = DB::table('users')
                    ->select('users.*',
                             DB::raw('(CASE WHEN status = 1 THEN "Activo" ELSE "Inactivo" END) AS estado_elemento'))
                    ->where('empresa_id', Auth::user()->empresa_id )
                    ->where('status', '<>', 3 )
                ->orderByRaw('id ASC')
                ->get();

        $titulo = 'Usuarios';

        return view ('usuarios.index')->with (compact('data', 'titulo'));

    }


/*-- ----------------------------
-- Create
-- ----------------------------*/

    public function create() 
    {

        $roles = Role::get();
        $titulo = 'Usuarios';

        return view ('usuarios.create')->with (compact('roles', 'titulo'));

    }

/*-- ----------------------------
-- Store
-- ----------------------------*/
    public function store(Request $request) 
    {

        $user = new User();
        $user->empresa_id = Auth::user()->empresa_id;
        $user->name = $request->input('name');
        $user->last = $request->input('last');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->imagen = 'https://cdn2.iconfinder.com/data/icons/ios-7-icons/50/user_male-128.png';
        $user->save();

        $user->roles()->sync($request->get('roles'));        

        return redirect ('admin/usuarios')->with('success', 'Registro creado exitosamente');
    }


/*-- ----------------------------
-- Edit
-- ----------------------------*/
    public function edit($id) 
    {
        $data = User::find($id);        
        $roles = Role::get();
        $rol_user = DB::table('model_has_roles')
            ->select('model_has_roles.*')
            ->where('model_id', '=', $id)
            ->get();

        $titulo = 'Usuarios';

        return view ('usuarios.edit')->with(compact('data', 'roles', 'rol_user', 'id', 'titulo'));
    }


/*-- ----------------------------
-- Update
-- ----------------------------*/
    public function update(Request $request, $id)
    {

        $user = User::find($id);
        $user->name = $request->input('name');
        $user->last = $request->input('last');
        $user->email = $request->input('email');
        $user->password = bcrypt($request->input('password'));
        $user->save();

        $user->roles()->sync($request->get('roles'));        

        return redirect ('admin/usuarios')->with('success', 'Registro creado exitosamente');
    }



/*-- ----------------------------
-- Destroy
-- ----------------------------*/
    public function destroy($id) 
    {
        $user = User::find($id);
        $user->status = 3;
        $user->save();

        // Agregar mensaje de sesión para indicar la eliminación exitosa
        return redirect('admin/usuarios')->with('eliminar', 'ok');

    }


/*-- ----------------------------
-- Show
-- ----------------------------*/

     public function show() 
    {
        $data = DB::table('users')
                ->select('users.*', 'empresas.nombre AS nom_empresa')
                ->leftJoin('empresas', 'users.empresa_id', '=', 'empresas.id')
                ->where('users.id', Auth::id())
                ->first();

        $titulo = 'Usuarios';

        return view ('usuarios.show')->with (compact('data', 'titulo'));
    }


/*-- ----------------------------
    -- Edit Perfil
    -- ----------------------------*/
    public function editarperfil($id) 
    {
        if ($id != Auth::id())
        return redirect('perfil');

        $data = DB::table('users')
                ->select('users.*', 'empresas.nombre AS nom_empresa')
                ->leftJoin('empresas', 'users.empresa_id', '=', 'empresas.id')
                ->where('users.id', Auth::id())
                ->first();

        $titulo = 'Usuarios';

        return view ('usuarios.editarperfil')->with(compact('data', 'titulo'));
    }


/*-- ----------------------------
-- Update Perfil
-- ----------------------------*/
    public function updateperfil(Request $request, $id)
    {      

        if ($id != Auth::id())
        return redirect('perfil');    

        $user = User::find($id);
        $user->name = $request->input('name');
        $user->last = $request->input('last');
        $user->save();
        
        if ($request->file('imagen')) {
            $path = Storage::disk('public')->put('img/users',$request->file('imagen'));
            $user->fill(['imagen'=>asset($path)])->save();
        }

        //$idioma = session(['lang' => Auth::user()->lang]);

        return redirect ('admin/perfil')->with('success', 'Perfil actualizado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| Activar publicación
|--------------------------------------------------------------------------
|
*/

    public function active($id)
    {

        $data = User::find($id);
        $data->status = 1;
        //$data->user_update = Auth::id();
        $data->save();
  
        return redirect ('admin/usuarios')->with('success', 'Registro activado exitosamente');
    }


/*
|--------------------------------------------------------------------------
| Desactivar publicación
|--------------------------------------------------------------------------
|
*/

    public function inactive($id)
    {
        $data = User::find($id);
        $data->status = 2;
        //$data->user_update = Auth::id();
        $data->save();

        return redirect ('admin/usuarios')->with('success', 'Registro inactivado exitosamente');
    }

/*-- ----------------------------
-- Cambio de contraseña
-- ----------------------------*/
    public function pwd(Request $request)
    {

        $user = User::find($request->input('user_id'));
        $user->password = bcrypt($request->input('password'));
        $user->save();


        return redirect ('admin/usuarios')->with('success', 'Contraseña actualizada exitosamente');
    }
}