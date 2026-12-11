<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class HorarioController extends Controller
{
    public function index()
    {
        $objhorario = Horario::all();
        return response()->json($objhorario, 200);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'slug' => 'required|string|max:30|unique:horarios,slug',
                'sede' => 'required|string|max:100',
                'apertura' => 'required|string|max:10',
                'cierre' => 'required|string|max:10'
            ]);

            $objhorario = Horario::create([
                'slug' => $request->slug,
                'sede' => $request->sede,
                'apertura' => $request->apertura,
                'cierre' => $request->cierre,
                'abierto' => $request->abierto ?? 1
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sede registrada correctamente',
                'data' => $objhorario,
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
                'message' => 'Ocurrió un error al registrar la sede.',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json(['message' => 'Sede no encontrada'], 404);
        }

        return response()->json($horario, 200);
    }

    public function update(Request $request, $id)
    {
        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json(['message' => 'Sede no encontrada'], 404);
        }

        $horario->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Horario de sede actualizado correctamente',
            'data' => $horario
        ], 200);
    }

    public function destroy(string $id)
    {
        $horario = Horario::find($id);

        if (!$horario) {
            return response()->json(['message' => 'Sede no encontrada'], 404);
        }

        $horario->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sede eliminada correctamente'
        ], 200);
    }
}