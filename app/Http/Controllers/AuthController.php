<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Cliente;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; 

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required'
        ]);

        // Buscar usuario por correo
        $usuario = Usuario::where('correo', $request->correo)->first();

        if ($usuario && Hash::check($request->contrasena, $usuario->contrasena)) {
            // Autenticar manualmente
            session(['usuario' => $usuario]);
            return redirect()->route('home')->with('success', '¡Bienvenido ' . $usuario->nombre . '!');
        }

        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ]);
    }

    // Mostrar formulario de registro
 // Procesar registro
    public function register(Request $request)
    {
        $request->validate([
        'numIde' => 'required|integer|unique:usuarios,numIde',
        'name' => 'required|string|max:50',
        'apellidos' => 'required|string|max:50',
        'fechaNacimiento' => 'required|date',
        'direccion' => 'required|string|max:25',
        'telefono' => 'required|integer',
        'email' => 'required|email|unique:usuarios,correo',
        'password' => 'required|string|min:6|confirmed',
        ]);

    // Calcular edad
    $fechaNacimiento = Carbon::parse($request->fechaNacimiento);
    $edad = $fechaNacimiento->age;

    // Crear usuario
    $usuario = Usuario::create([
        'numIde' => $request->numIde,
        'nombre' => $request->name,
        'apellidos' => $request->apellidos,
        'fechaNacimiento' => $request->fechaNacimiento,
        'edad' => $edad,
        'direccion' => $request->direccion,
        'telefono' => $request->telefono,
        'correo' => $request->email,
        'contrasena' => Hash::make($request->password),
    ]);
    
    // Crear cliente asociado
    Cliente::create([
        'fk_idusuario' => $usuario->pk_idusuario,
        'tipodeusuario' => 'cliente',
        'cli_fecharegistro' => now(),
    ]);

    return redirect()->route('login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
    }
    // Procesar logout
    public function logout(Request $request)
    {
        $request->session()->forget('usuario');
        return redirect()->route('home')->with('success', 'Has cerrado sesión correctamente.');
    }
}
