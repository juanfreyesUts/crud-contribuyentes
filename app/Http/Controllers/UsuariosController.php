<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\contribuyentes;

class UsuariosController extends Controller
{
    public function index() {
        return view('usuarios.index');
    }
    
    public function Listar() {
        $usuarios = "";
        try {
            $usuarios = User::all();
            $tipo_user = Auth::user()->role;
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "la informaci&oacuten satisfatoria", "Tipo" => "success", "usuarios" => $usuarios, "tipo_user" => $tipo_user];
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"
            ];
        }
        return json_encode($mensaje);
    }
    public function Eliminar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $flight = User::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se eliminó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function Crear() 
    {
        $datos = json_decode($_POST['data']);
        try {
            $existingEmail = User::where('email', '=', $datos->email)->first();
            if ($existingEmail) {
                $mensaje = [ "Titulo" => "Alerta", "Respuesta" => "Este correo ya está registrado.", "Tipo" => "error", ];
                return json_encode($mensaje);
            }
            $user = User::create([
                'name' => $datos->name,
                'email' => $datos->email,
                'password' => $datos->password,
                'role' => $datos->role,
            ]);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error"];
            
        }
        return json_encode($mensaje);
    }

    public function Mostrar()
    {
        $datos = json_decode($_POST['data']);
        $usuario = "";
        try {
            $usuario = User::find($datos->id);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se creó el registro de manera correcta", "Tipo" => "success", "usuario" => $usuario];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se creó el registro de manera correcta", "Tipo" => "error", "usuario" => $usuario];
        }
        return json_encode($mensaje);
    }
    public function Actualizar()
    {
        $datos = json_decode($_POST['data']);
        try {
            $usuario = User::find($datos->id);
            if ($usuario) {
                $usuario->name = $datos->name;
                $usuario->email = $datos->email;
                $usuario->password = $datos->password;
                $usuario->role = $datos->role;
                $usuario->save();
            }
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se actualizó el registro de manera correcta", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "No se actualizó el registro de manera correcta", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
}