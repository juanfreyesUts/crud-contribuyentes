<?php

namespace App\Http\Controllers;
use App\Models\Contribuyente;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Helpers\StringHelper;

class ContribuyenteController extends Controller
{
    public function index()
    {
        return view('contribuyentes.index'); 
    }
    public function ListarContribuyentes() {
        $contribuyentes = "";
        try {
            $contribuyentes =  DB::table('contribuyentes')
                ->select('contribuyentes.*', 'tipo_documentos.nombre as nom_tipo_documento')
                ->leftJoin('tipo_documentos', 'contribuyentes.tipo_documento', '=', 'tipo_documentos.id')
                ->get();
            $tipo_user = Auth::user()->role;
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "La información fue encontrada satisfatoriamente.", "Tipo" => "success", "contribuyentes" => $contribuyentes, "tipo_user" => $tipo_user];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salio mal contacte con al administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }
    public function GuardarContribuyente() {
        $datos = json_decode($_POST['data']);
        try {
            // Verificar si ya existe un contribuyente con la misma identificación
            $contribuyente = Contribuyente::where('documento', $datos->documento)->first();
            if ($contribuyente) {
                $mensaje = [
                    "Titulo" => "Error", 
                    "Respuesta" => "La identificación proporcionada ya existe.", 
                    "Tipo" => "error"
                ];
                return json_encode($mensaje);
            }
            $existe_email = Contribuyente::where('email', $datos->email)->first();
            if ($existe_email) {
                $mensaje = [
                    "Titulo" => "Error",
                    "Respuesta" => "El correo electrónico proporcionado ya existe.",
                    "Tipo" => "error"
                ];
                return json_encode($mensaje);
            }
            // Crear nuevo contribuyente
            $contribuyente = new Contribuyente();
            $contribuyente->tipo_documento = $datos->tipo_documento;
            $contribuyente->documento = $datos->documento;
            $contribuyente->nombres = $datos->nombres;
            $contribuyente->apellidos = $datos->apellidos;
            $contribuyente->telefono = $datos->telefono;
            $contribuyente->celular = $datos->celular;
            $contribuyente->email = $datos->email;
            $contribuyente->direccion = $datos->direccion;
            $contribuyente->save();
            
            $cadena = $contribuyente->nombres . $contribuyente->apellidos;
            $resultado = StringHelper::contarLetras($cadena);
            session()->flash('frecuencia_letras', $resultado);
            $mensaje = [
                "Titulo" => "Éxito", 
                "Respuesta" => "Se guardó de manera correcta.", 
                "Tipo" => "success"
            ]; 
            return json_encode($mensaje);
        } catch (\Exception $e) {
            $mensaje = [
                "Titulo" => "Error", 
                "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", 
                "Tipo" => "error"
            ];
            return json_encode($mensaje);
        }
    }
    
    public function EliminarContribuyente() {
        $datos=json_decode($_POST['data']);
        try{
            $flight = Contribuyente::find($datos->id);
            $flight->delete();
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se eliminó el registro de manera correcta","Tipo"=>"success"];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"Algo salio mal contacte con al administrador del sistema.","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function MostrarContribuyente() {
        $datos=json_decode($_POST['data']);
        $contribuyente="";
        try{
            $contribuyente=Contribuyente::find($datos->id);
            $mensaje = ["Titulo"=>"Éxito","Respuesta"=>"Se creó el registro de manera correcta","Tipo"=>"success","contribuyente"=>$contribuyente];
        }catch(\Exception $e){
            $mensaje = ["Titulo"=>"Error","Respuesta"=>"No se creó el registro de manera correcta","Tipo"=>"error"];
        }
        return json_encode($mensaje);
    }
    public function ActualizarContribuyente() {
        $datos = json_decode($_POST['data']);
        try {
            $contribuyente = Contribuyente::find($datos->id);
            $contribuyente->tipo_documento = $datos->tipo_documento;
            $contribuyente->documento = $datos->documento;
            $contribuyente->nombres = $datos->nombres;
            $contribuyente->apellidos = $datos->apellidos;
            $contribuyente->telefono = $datos->telefono;
            $contribuyente->celular = $datos->celular;
            $contribuyente->email = $datos->email;
            $contribuyente->direccion = $datos->direccion;
            $contribuyente->save();

            $cadena = $contribuyente->nombres . $contribuyente->apellidos;
            $resultado = StringHelper::contarLetras($cadena);
            session()->flash('frecuencia_letras', $resultado);
            $mensaje = ["Titulo" => "Éxito", "Respuesta" => "Se guardó de manera correcta.", "Tipo" => "success"];
        } catch (\Exception $e) {
            $mensaje = ["Titulo" => "Error", "Respuesta" => "Algo salió mal, contacte con el administrador del sistema.", "Tipo" => "error"];
        }
        return json_encode($mensaje);
    }

}
