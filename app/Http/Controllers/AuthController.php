<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegistro() { return view('auth.registro'); }

    public function register(Request $request) {
        $response = Http::post('http://127.0.0.1:8888/api/cliente/register', [
            'nombres'  => $request->name,
            'correo'   => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            return redirect()->route('login')->with('success', '¡Registro exitoso!');
        }
        return back()->withErrors(['error' => 'Error al registrar.']);
    }

    public function login(Request $request) {
        $response = Http::post('http://127.0.0.1:8888/api/cliente/login', [
            'correo'   => $request->email,
            'password' => $request->password
        ]);

        $data = $response->json();

        if ($response->successful() && isset($data['token'])) {
            session(['user_token' => $data['token']]);
            session(['user_data'  => $data['cliente']]);
            session()->save(); 
            return redirect('/')->with('success', '¡Bienvenido!');
        }
        return back()->withErrors(['error' => 'Credenciales incorrectas.']);
    }

    public function logout() {
        session()->forget(['user_token', 'user_data']);
        return redirect()->route('login');
    }

    public function perfil() {
        if (!session()->has('user_token')) return redirect()->route('login');
        $user = session('user_data');
        return view('auth.perfil', compact('user'));
    }

    // --- ACTUALIZAR FOTO ---
    public function updateAvatar(Request $request) {
    if (!$request->hasFile('avatar')) return back();

    $sessionToken = session('user_token');
    // Extraemos el string del token correctamente
    $token = is_array($sessionToken) ? ($sessionToken['accessToken'] ?? $sessionToken['token'] ?? null) : $sessionToken;

    $foto = $request->file('avatar');

    $response = Http::withToken((string)$token)
        ->attach('imagen', file_get_contents($foto), 'perfil.jpg') // Forzamos nombre simple
        ->attach('_method', 'PUT') 
        ->post('http://127.0.0.1:8888/api/cliente/update-profile');

    if ($response->successful()) {
        $data = $response->json();
        session(['user_data' => $data['data']]);
        session()->save();
        return back()->with('success', '¡Imagen actualizada!');
    }

    return back()->withErrors(['error' => 'La API rechazó la imagen. Intenta con una más pequeña.']);
}

    // --- ACTUALIZAR DATOS (NOMBRE) ---
    public function updateGeneral(Request $request) {
        $token = session('user_token');
        
        $response = Http::withToken((string)$token)
            ->put('http://127.0.0.1:8888/api/cliente/update-profile', [
                'nombres' => $request->name // 'nombres' es como lo pide tu API
            ]);

        if ($response->successful()) {
            $data = $response->json();
            session(['user_data' => $data['data']]);
            return back()->with('success', 'Datos actualizados.');
        }
        return back()->withErrors(['error' => 'No se pudieron actualizar los datos.']);
    }

    // --- ACTUALIZAR CONTRASEÑA ---
    public function updatePassword(Request $request) {
        $token = session('user_token');

        $response = Http::withToken((string)$token)
            ->post('http://127.0.0.1:8888/api/cliente/change-password', [
                'password' => $request->password,
                'password_confirmation' => $request->password_confirmation
            ]);

        if ($response->successful()) {
            return back()->with('success', 'Contraseña cambiada.');
        }
        return back()->withErrors(['error' => 'Error al cambiar contraseña.']);
    }
}