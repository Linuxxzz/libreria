<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function registerForm() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // Validar los datos del formulario
        $validatedData = $request->validate([
            'name' => 'required',
            'email' => 'required|string|email|unique:users',
            'phone' => 'nullable',
            'password' => 'required|confirmed|min:8',
        ]);

        // Crear el usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin'),
        ]);
    
        // Iniciar sesión automáticamente después del registro
        Auth::login($user);

        return redirect()->route('libros.index')->with('success', 'Registro exitoso. ¡Bienvenido!');
    }

    // Metodo para regresar la vista de login
    public function loginForm() {
        return view('auth.login');
    }

    public function login(Request $request) {
        // Validar los datos del formulario
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Intentar iniciar sesión
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('libros.index')->with('success', 'Inicio de sesión exitoso. ¡Bienvenido!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no son correctas.',
        ]);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/acesso');
    }

    // Dashboard de administrador
    public function adminDashboard() {
        return view('admin.dashboard');
    }
}
