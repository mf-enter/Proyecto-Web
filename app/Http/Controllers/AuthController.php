<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Usuario;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        $login = $data['login'];
        $password = $data['password'];

        // Si parece un email, intentamos con el modelo User (tabla users)
        if (str_contains($login, '@')) {
            if (Auth::guard('web')->attempt(['email' => $login, 'password' => $password])) {
                $request->session()->regenerate();
                return redirect()->intended(route('productos.index'));
            }

            // Intento fallback: comprobar si el usuario existe y la contraseña coincide
            $user = User::where('email', $login)->first();
            if ($user) {
                if (is_string($user->password) && preg_match('/^\$(2y|2a|2b)\$/', $user->password)) {
                    if (Hash::check($password, $user->password)) {
                        Auth::guard('web')->login($user);
                        $request->session()->regenerate();
                        return redirect()->intended(route('productos.index'));
                    }
                } else {
                    // Si la contraseña en DB no está hasheada, comparar en claro (solo pruebas)
                    if (hash_equals((string)$user->password, (string)$password)) {
                        Auth::guard('web')->login($user);
                        $request->session()->regenerate();
                        return redirect()->intended(route('productos.index'));
                    }
                }
            }
        } else {
            // Intentamos con la tabla `usuarios` usando el modelo Usuario
            $usuario = Usuario::where('usuario', $login)->first();
            if ($usuario) {
                // Soportar contraseñas hasheadas (bcrypt) o en texto (entorno legacy).
                $ok = false;
                $stored = $usuario->password;

                // Detectar si el valor almacenado parece un hash bcrypt (comienza con $2y$, $2a$ o $2b$)
                if (is_string($stored) && preg_match('/^\$(2y|2a|2b)\$/', $stored)) {
                    // Usar Hash::check solo cuando es un hash bcrypt
                    if (Hash::check($password, $stored)) {
                        $ok = true;
                    }
                } else {
                    // Fallback para contraseñas en texto plano en la base de datos (solo para entornos de prueba)
                    if (hash_equals((string) $stored, (string) $password)) {
                        $ok = true;
                    }
                }

                if ($ok) {
                    // Loguear con el guard 'usuarios' para que la sesión sea recuperable
                    Auth::guard('usuarios')->login($usuario);
                    $request->session()->regenerate();

                    // Redirigir según rol
                    $rol = strtolower($usuario->rol ?? '');
                    if ($rol === 'admin') {
                        return redirect()->intended(route('productos.index'));
                    }
                    // empleado u otros roles -> redirigir al dashboard de empleado
                    return redirect()->intended(route('empleado.home'));
                }
            }
        }

        return back()->withErrors(['login' => 'Credenciales inválidas.']);
    }

    public function logout(Request $request)
    {
        // Logout both guards to ensure user is fully logged out regardless of which table was used
        Auth::guard('web')->logout();
        Auth::guard('usuarios')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('login'));
    }
}
