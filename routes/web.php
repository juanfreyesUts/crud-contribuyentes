<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\ContribuyenteController;

use App\Models\Contribuyente;

Route::get('/', function () {
    return view('signin');
});

Route::get('signin', [CustomAuthController::class, 'index'])->name('signin');
Route::post('custom-login', [CustomAuthController::class, 'customSignin'])->name('signin.custom'); 
Route::get('register', [CustomAuthController::class, 'registration'])->name('register');
Route::post('custom-register', [CustomAuthController::class, 'customRegister'])->name('register.custom'); 
Route::get('signout', [CustomAuthController::class, 'signOut'])->name('signout');

// Usuarios
Route::get('usuarios', [UsuariosController::class, 'index'])->middleware('auth');
Route::post('ListarUsuarios', [UsuariosController::class,'Listar'])->middleware('auth');
Route::post('EliminarUsuario', [UsuariosController::class,'Eliminar'])->middleware('auth');
Route::post('CrearUsuario', [UsuariosController::class,'Crear'])->middleware('auth');
Route::post('MostrarUsuario', [UsuariosController::class,'Mostrar'])->middleware('auth');
Route::post('ActualizarUsuario', [UsuariosController::class,'Actualizar'])->middleware('auth');

// Contribuyentes
Route::get('contribuyentes', [ContribuyenteController::class,'index'])->middleware('auth');
Route::post('ListarContribuyentes', [ContribuyenteController::class,'ListarContribuyentes'])->middleware('auth');
Route::post('GuardarContribuyente', [ContribuyenteController::class,'GuardarContribuyente'])->middleware('auth');
Route::post('EliminarContribuyente', [ContribuyenteController::class,'EliminarContribuyente'])->middleware('auth');
Route::post('MostrarContribuyente', [ContribuyenteController::class,'MostrarContribuyente'])->middleware('auth');
Route::post('ActualizarContribuyente', [ContribuyenteController::class,'ActualizarContribuyente'])->middleware('auth');