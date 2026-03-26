<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class AuthLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'NumeroDoc' => 'required',
            'Contrasena' => 'required'
        ]);

        $NumeroDoc = $request->NumeroDoc;
        $Contrasena = $request->Contrasena;

        // 🔥 AQUÍ ESTÁ LA BÚSQUEDA EN TODAS LAS TABLAS
        $modelos = [
            'aprendices' => AprendicesController::class,
            'instructor' => InstructorController::class,
            'administrativos' => AdministrativosController::class,
            'ente' => EnteconformadoController::class,
        ];

        $usuario = null;
        $rol = null;

        foreach ($modelos as $tipo => $modelo) {

            $encontrado = $modelo::where('cedula', $NumeroDoc)->first();

            if ($encontrado) {
                $usuario = $encontrado;
                $rol = $tipo; // 👈 aquí definimos el rol automáticamente
                break;
            }
        }

        // ❌ Si no existe en ninguna tabla
        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado');
        }

        // 🔐 Validar contraseña
        if (!Hash::check($Contrasena, $usuario->Contrasena)) {
            return back()->with('error', 'Contraseña incorrecta');
        }

        // 👤 Guardar en users (cedula → email)
        $user = User::updateOrCreate(
            ['email' => $NumeroDoc],
            [
                'password' => $usuario->Contrasena,
                'rol' => $rol
            ]
        );

        // ✅ Login
        Auth::login($user);

    }
}
