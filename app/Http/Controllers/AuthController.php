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

    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('auth.register');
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
            // Autenticar con Laravel Auth
            Auth::login($usuario);

            $allowedAdmins = [
                'nicolas@skatelife.com',
                'angel@skatelife.com',
                'juanestaban@skatelife.com',
            ];

            if (in_array($usuario->correo, $allowedAdmins)) {
                return redirect()->route('admin.dashboard')->with('success', '¡Bienvenido ' . $usuario->nombre . '!');
            } else {
                return redirect('/')->with('success', '¡Bienvenido ' . $usuario->nombre . '!');
            }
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
            'numIde' => 'required|digits_between:1,10|unique:usuarios,numIde',
            'name' => 'required|string|max:50',
            'apellidos' => 'required|string|max:50',
            'fechaNacimiento' => 'required|date',
            'direccion' => 'required|string|max:25',
            'telefono' => 'required|digits_between:1,10',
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

        return redirect()->route('login')->with('success', '¡Registro exitoso! Ahora puedes iniciar sesión.');
    }

    // Procesar logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente.');
    }
}
