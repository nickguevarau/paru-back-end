<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\Mesa;

class ReservaController extends Controller
{
    public function index()
    {
        $objreserva = DB::select('CALL Listareservas()');
        return response()->json($objreserva, 200);
    }

    public function store(Request $request)
    {
        $fechasistema = date('Y-m-d');

        try {
            $request->validate([
                'nombres' => 'required|string|max:200',
                'telefono' => 'required|string|max:20',
                'idhorario' => 'required|integer|exists:horarios,idhorario',
                'fechareserva' => 'required|date',
                'horainicio' => 'required|string|max:20',
                'cantidadpersonas' => 'required|integer|min:1'
            ]);

            // 1. Busca si el cliente ya existe por DNI o teléfono; si no, lo crea en tabla `cliente`
            $cliente = Cliente::where('telefono', $request->telefono)
                ->when($request->filled('dni'), function ($q) use ($request) {
                    $q->orWhere('dni', $request->dni);
                })
                ->first();

            if (!$cliente) {
                $cliente = Cliente::create([
                    'dni' => $request->dni,
                    'nombres' => $request->nombres,
                    'telefono' => $request->telefono,
                    'correo' => $request->correo,
                    'fechasistema' => $fechasistema,
                    'estadocliente' => 1
                ]);
            }

            // 2. Guarda la reserva en tabla `reserva` enlazada con `idcliente`
            $objreserva = Reserva::create([
                'idcliente' => $cliente->idcliente,
                'idhorario' => $request->idhorario,
                'idmesa' => $request->idmesa,
                'fechareserva' => $request->fechareserva,
                'horainicio' => $request->horainicio,
                'cantidadpersonas' => $request->cantidadpersonas,
                'motivo' => $request->motivo ?? '',
                'tipopago' => $request->tipopago ?? 'Por definir',
                'fechasistema' => $fechasistema,
                'estadoreserva' => $request->estadoreserva ?? 'Pendiente'
            ]);

            // 3. Cambia el estado de la mesa en tabla `mesa`
            if ($request->filled('idmesa')) {
                Mesa::where('idmesa', $request->idmesa)->update(['estado' => 'Reservada']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Reserva registrada correctamente',
                'data' => $objreserva
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors(),
                'message' => 'Errores de validación'
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar la reserva',
                'error_detail' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        return response()->json($reserva, 200);
    }

    public function update(Request $request, $id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        $reserva->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Reserva actualizada correctamente',
            'data' => $reserva
        ], 200);
    }

    public function destroy(string $id)
    {
        $reserva = Reserva::find($id);

        if (!$reserva) {
            return response()->json(['message' => 'Reserva no encontrada'], 404);
        }

        $reserva->delete();

        return response()->json([
            'success' => true,
            'message' => 'Reserva eliminada correctamente'
        ], 200);
    }
}