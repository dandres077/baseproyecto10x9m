<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::middleware(['auth'])->group(function(){

    Route::get('home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('admin/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Roles
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/roles/store', [App\Http\Controllers\RoleController::class,'store'])->middleware('permiso:roles.store'); 
    Route::get('admin/roles', [App\Http\Controllers\RoleController::class,'index'])->middleware('permiso:roles.index'); 
    Route::get('admin/roles/create', [App\Http\Controllers\RoleController::class,'create'])->middleware('permiso:roles.create'); 
    Route::post('admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class,'update'])->middleware('permiso:roles.update'); 
    Route::get('admin/roles/{id}', [App\Http\Controllers\RoleController::class,'show'])->middleware('permiso:roles.show'); 
    Route::delete('admin/roles/{id}', [App\Http\Controllers\RoleController::class,'destroy'])->middleware('permiso:roles.destroy'); 
    Route::get('admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class,'edit'])->middleware('permiso:roles.edit'); 


/*
|--------------------------------------------------------------------------
| Permisos
|--------------------------------------------------------------------------
|
*/

    Route::get('admin/permisos', [App\Http\Controllers\PermisosController::class,'index'])->middleware('permiso:permisos.index'); 


/*
|--------------------------------------------------------------------------
| Usuarios
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/usuarios/store', [App\Http\Controllers\UserController::class,'store'])->middleware('permiso:usuarios.store'); 
    Route::get('admin/usuarios', [App\Http\Controllers\UserController::class,'index'])->middleware('permiso:usuarios.index'); 
    Route::get('admin/usuarios/create', [App\Http\Controllers\UserController::class,'create'])->middleware('permiso:usuarios.create'); 
    Route::post('admin/usuarios/{id}/edit', [App\Http\Controllers\UserController::class,'update'])->middleware('permiso:usuarios.update'); 
    Route::get('admin/usuarios/{role}', [App\Http\Controllers\UserController::class,'show'])->middleware('permiso:usuarios.show'); 
    Route::delete('admin/usuarios/{id}', [App\Http\Controllers\UserController::class,'destroy'])->middleware('permiso:usuarios.destroy'); 
    Route::get('admin/usuarios/{id}/edit', [App\Http\Controllers\UserController::class,'edit'])->middleware('permiso:usuarios.edit'); 
    Route::get('admin/usuarios/{id}/active', [App\Http\Controllers\UserController::class,'active'])->middleware('permiso:usuarios.active'); 
    Route::get('admin/usuarios/{id}/inactive', [App\Http\Controllers\UserController::class,'inactive'])->middleware('permiso:usuarios.inactive'); 
    Route::post('admin/usuarios/pwd', [App\Http\Controllers\UserController::class,'pwd'])->name('usuarios.pwd'); 

    Route::get('admin/perfil', [App\Http\Controllers\UserController::class,'show'])->middleware('permiso:usuarios.show'); 
    Route::get('admin/perfil/{id}/edit', [App\Http\Controllers\UserController::class,'editarperfil'])->middleware('permiso:usuarios.editarperfil'); 
    Route::post('admin/perfil/{id}/edit', [App\Http\Controllers\UserController::class,'updateperfil'])->middleware('permiso:usuarios.updateperfil'); 


/*
|--------------------------------------------------------------------------
| Departamentos
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/departamentos/store', [App\Http\Controllers\DepartamentosController::class, 'store'])->middleware('permiso:departamentos.store'); 
    Route::get('admin/departamentos', [App\Http\Controllers\DepartamentosController::class, 'index'])->middleware('permiso:departamentos.index'); 
    Route::get('admin/departamentos/create', [App\Http\Controllers\DepartamentosController::class, 'create'])->middleware('permiso:departamentos.create'); 
    Route::post('admin/departamentos/{id}/edit', [App\Http\Controllers\DepartamentosController::class, 'update'])->middleware('permiso:departamentos.update'); 
    Route::get('admin/departamentos/{id}', [App\Http\Controllers\DepartamentosController::class, 'show'])->middleware('permiso:departamentos.show'); 
    Route::delete('admin/departamentos/{id}', [App\Http\Controllers\DepartamentosController::class, 'destroy'])->middleware('permiso:departamentos.destroy'); 
    Route::get('admin/departamentos/{id}/edit', [App\Http\Controllers\DepartamentosController::class, 'edit'])->middleware('permiso:departamentos.edit'); 
    Route::get('admin/departamentos/{id}/active', [App\Http\Controllers\DepartamentosController::class, 'active'])->middleware('permiso:departamentos.active'); 
    Route::get('admin/departamentos/{id}/inactive', [App\Http\Controllers\DepartamentosController::class, 'inactive'])->middleware('permiso:departamentos.inactive'); 


/*
|--------------------------------------------------------------------------
| Ciudades
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/ciudades/store', [App\Http\Controllers\CiudadesController::class, 'store'])->middleware('permiso:ciudades.store'); 
    Route::get('admin/ciudades', [App\Http\Controllers\CiudadesController::class, 'index'])->middleware('permiso:ciudades.index'); 
    Route::get('admin/ciudades/create', [App\Http\Controllers\CiudadesController::class, 'create'])->middleware('permiso:ciudades.create'); 
    Route::post('admin/ciudades/{id}/edit', [App\Http\Controllers\CiudadesController::class, 'update'])->middleware('permiso:ciudades.update'); 
    Route::get('admin/ciudades/{id}', [App\Http\Controllers\CiudadesController::class, 'show'])->middleware('permiso:ciudades.show'); 
    Route::delete('admin/ciudades/{id}', [App\Http\Controllers\CiudadesController::class, 'destroy'])->middleware('permiso:ciudades.destroy'); 
    Route::get('admin/ciudades/{id}/edit', [App\Http\Controllers\CiudadesController::class, 'edit'])->middleware('permiso:ciudades.edit'); 
    Route::get('admin/ciudades/{id}/active', [App\Http\Controllers\CiudadesController::class, 'active'])->middleware('permiso:ciudades.active'); 
    Route::get('admin/ciudades/{id}/inactive', [App\Http\Controllers\CiudadesController::class, 'inactive'])->middleware('permiso:ciudades.inactive'); 


/*
|--------------------------------------------------------------------------
| Paises
|--------------------------------------------------------------------------
|
*/

    Route::post('admin/paises/store', [App\Http\Controllers\PaisesController::class, 'store'])->middleware('permiso:paises.store'); 
    Route::get('admin/paises', [App\Http\Controllers\PaisesController::class, 'index'])->middleware('permiso:paises.index');
    Route::get('admin/paises/create', [App\Http\Controllers\PaisesController::class, 'create'])->middleware('permiso:paises.create'); 
    Route::post('admin/paises/{id}/edit', [App\Http\Controllers\PaisesController::class, 'update'])->middleware('permiso:paises.update'); 
    Route::get('admin/paises/{id}/edit', [App\Http\Controllers\PaisesController::class, 'edit'])->middleware('permiso:paises.edit'); 
    Route::get('admin/paises/{id}/active', [App\Http\Controllers\PaisesController::class, 'active'])->middleware('permiso:paises.active'); 
    Route::get('admin/paises/{id}/inactive', [App\Http\Controllers\PaisesController::class, 'inactive'])->middleware('permiso:paises.inactive');
    Route::delete('admin/paises/{id}', [App\Http\Controllers\PaisesController::class, 'destroy'])->middleware('permiso:paises.destroy');  

/*
|--------------------------------------------------------------------------
| Catálogos
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/catalogos/store', 'CatalogosController@store')->middleware('permiso:catalogos.store'); 
    Route::get('admin/catalogos', 'CatalogosController@index')->middleware('permiso:catalogos.index'); 
    Route::get('admin/catalogos/create', 'CatalogosController@create')->middleware('permiso:catalogos.create'); 
    Route::post('admin/catalogos/{id}/edit', 'CatalogosController@update')->middleware('permiso:catalogos.update'); 
    Route::delete('admin/catalogos/{id}', 'CatalogosController@destroy')->middleware('permiso:catalogos.destroy'); 
    Route::get('admin/catalogos/{id}/edit', 'CatalogosController@edit')->middleware('permiso:catalogos.edit'); 
    Route::post('admin/catalogos/{id}/active', 'CatalogosController@active')->middleware('permiso:catalogos.active'); 
    Route::post('admin/catalogos/{id}/inactive', 'CatalogosController@inactive')->middleware('permiso:catalogos.inactive'); 

/*
|--------------------------------------------------------------------------
| Empresas
|--------------------------------------------------------------------------
|
*/

    Route::post('admin/empresas/store', [App\Http\Controllers\EmpresasController::class, 'store'])->middleware('permiso:empresas.store'); 
    Route::get('admin/empresas', [App\Http\Controllers\EmpresasController::class, 'index'])->middleware('permiso:empresas.index');
    Route::get('admin/empresas/create', [App\Http\Controllers\EmpresasController::class, 'create'])->middleware('permiso:empresas.create'); 
    Route::post('admin/empresas/{id}/edit', [App\Http\Controllers\EmpresasController::class, 'update'])->middleware('permiso:empresas.update'); 
    Route::get('admin/empresas/{id}/edit', [App\Http\Controllers\EmpresasController::class, 'edit'])->middleware('permiso:empresas.edit'); 
    Route::get('admin/empresas/{id}/active', [App\Http\Controllers\EmpresasController::class, 'active'])->middleware('permiso:empresas.active'); 
    Route::get('admin/empresas/{id}/inactive', [App\Http\Controllers\EmpresasController::class, 'inactive'])->middleware('permiso:empresas.inactive');
    Route::delete('admin/empresas/{id}', [App\Http\Controllers\EmpresasController::class, 'destroy'])->middleware('permiso:empresas.destroy');  


/*
|--------------------------------------------------------------------------
| Listas Select
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/listas/store', [App\Http\Controllers\ListasController::class, 'store'])->middleware('permiso:listas.store');
    Route::get('admin/listas', [App\Http\Controllers\ListasController::class, 'index'])->middleware('permiso:listas.index');
    Route::get('admin/listas/create', [App\Http\Controllers\ListasController::class, 'create'])->middleware('permiso:listas.create');
    Route::post('admin/listas/{id}/edit', [App\Http\Controllers\ListasController::class, 'update'])->middleware('permiso:listas.update');
    Route::get('admin/listas/{id}/edit', [App\Http\Controllers\ListasController::class, 'edit'])->middleware('permiso:listas.edit');
    Route::get('admin/listas/{id}/active', [App\Http\Controllers\ListasController::class, 'active'])->middleware('permiso:listas.active');
    Route::get('admin/listas/{id}/inactive', [App\Http\Controllers\ListasController::class, 'inactive'])->middleware('permiso:listas.inactive');
    Route::delete('admin/listas/{id}', [App\Http\Controllers\ListasController::class, 'destroy'])->middleware('permiso:listas.destroy');


/*
|--------------------------------------------------------------------------
| Opciones Select
|--------------------------------------------------------------------------
|
*/
    Route::post('admin/opciones/store', [App\Http\Controllers\OpcionesController::class, 'store'])->middleware('permiso:opciones.store');
    Route::get('admin/opciones', [App\Http\Controllers\OpcionesController::class, 'index'])->middleware('permiso:opciones.index');
    Route::get('admin/opciones/create', [App\Http\Controllers\OpcionesController::class, 'create'])->middleware('permiso:opciones.create');
    Route::post('admin/opciones/{id}/edit', [App\Http\Controllers\OpcionesController::class, 'update'])->middleware('permiso:opciones.update');
    Route::get('admin/opciones/{id}/edit', [App\Http\Controllers\OpcionesController::class, 'edit'])->middleware('permiso:opciones.edit');
    Route::get('admin/opciones/{id}/active', [App\Http\Controllers\OpcionesController::class, 'active'])->middleware('permiso:opciones.active');
    Route::get('admin/opciones/{id}/inactive', [App\Http\Controllers\OpcionesController::class, 'inactive'])->middleware('permiso:opciones.inactive');
    Route::delete('admin/opciones/{id}', [App\Http\Controllers\OpcionesController::class, 'destroy'])->middleware('permiso:opciones.destroy');

});