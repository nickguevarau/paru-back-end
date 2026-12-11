<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function index()
    {
        $objusuario = Usuario::all();
        return response()->json($objusuario, 200);
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|string',
            'password' => 'required|string'
        ]);

        $usuario = Usuario::where('correo', $request->correo)
            ->where('password', $request->password)
            ->where('estado', 'Activo')
            ->first();

        if (!$usuario) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales incorrectas o usuario inactivo'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bienvenido al panel de Parú',
            'data' => $usuario
        ], 200);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:100',
                'correo' => 'required|string|max:100|unique:usuarios,correo',
                'password' => 'required|string|max:255'
            ]);

            $objusuario = Usuario::create([
                'nombre' => $request->nombre,
                'correo' => $request->correo,
                'password' => $request->password,
                'rol' => $request->rol ?? 'Administrador',
                'estado' => $request->estado ?? 'Activo'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado correctamente',
                'data' => $objusuario,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Errores de validación',
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al registrar el usuario.',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($usuario, 200);
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuario->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado correctamente',
            'data' => $usuario
        ], 200);
    }

    public function destroy(string $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado correctamente'
        ], 200);
    }
}