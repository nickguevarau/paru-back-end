<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesa;

class MesaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->filled('idhorario')) {
            $objmesa = Mesa::where('idhorario', $request->idhorario)->get();
        } else {
            $objmesa = Mesa::all();
        }

        return response()->json($objmesa, 200);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'idhorario' => 'required|integer|exists:horarios,idhorario',
                'codigo' => 'required|string|max:50',
                'zona' => 'required|string|max:80',
                'capacidad' => 'required|integer|min:1'
            ]);

            $objmesa = Mesa::create([
                'idhorario' => $request->idhorario,
                'codigo' => $request->codigo,
                'zona' => $request->zona,
                'capacidad' => $request->capacidad,
                'detalle_capacidad' => $request->detalle_capacidad ?? '',
                'estado' => $request->estado ?? 'Disponible'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Mesa registrada correctamente',
                'data' => $objmesa,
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
                'message' => 'Ocurrió un error al registrar la mesa.',
                'error_detail' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        $mesa = Mesa::find($id);

        if (!$mesa) {
            return response()->json(['message' => 'Mesa no encontrada'], 404);
        }

        return response()->json($mesa, 200);
    }

    public function update(Request $request, $id)
    {
        $mesa = Mesa::find($id);

        if (!$mesa) {
            return response()->json(['message' => 'Mesa no encontrada'], 404);
        }

        $mesa->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Mesa actualizada correctamente',
            'data' => $mesa
        ], 200);
    }

    public function destroy(string $id)
    {
        $mesa = Mesa::find($id);

        if (!$mesa) {
            return response()->json(['message' => 'Mesa no encontrada'], 404);
        }

        $mesa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Mesa eliminada correctamente'
        ], 200);
    }
}