<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    /**
     * Autentica al usuario y devuelve un token Sanctum + sus datos.
     *
     * No diferenciamos entre "email no existe" y "contraseña incorrecta"
     * en el mensaje de error para no revelar qué emails están registrados.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        // Hash::check compara la contraseña en texto plano con el hash almacenado
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciales incorrectas.'],
            ]);
        }

        // 'angular-app' es el nombre del token; se puede usar para identificarlo en sanctum_personal_access_tokens
        $token = $user->createToken('angular-app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user, // el campo 'password' viene oculto por $hidden en User
        ]);
    }

    /**
     * Registra un nuevo usuario, hace login automático y devuelve el token.
     *
     * La validación 'confirmed' exige que el campo password_confirmation coincida con password.
     * La contraseña se hashea con Bcrypt (configurado en config/hashing.php).
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email', // unique evita cuentas duplicadas
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']), // nunca guardamos la contraseña en texto plano
        ]);

        // Creamos el token de inmediato para que el frontend no tenga que hacer un segundo login
        $token = $user->createToken('angular-app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => $user,
        ], 201); // 201 Created para indicar que se creó un recurso nuevo
    }

    /**
     * Devuelve los datos del usuario autenticado por el token actual.
     * Usado por el frontend al recargar la página para restaurar la sesión.
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Invalida el token actual (logout).
     * Solo borra el token usado en esta petición, no todos los del usuario.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada']);
    }
}
