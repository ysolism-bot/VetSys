<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Pet;
use App\Models\Client;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['pet', 'client'])->get();
        return response()->json($appointments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id'           => 'required|exists:pets,id',
            'client_id'        => 'required|exists:clients,id',
            'appointment_date' => 'required|date',
            'reason'           => 'nullable|string',
            'status'           => 'nullable|in:pendiente,completada,cancelada',
        ]);

        $appointment = Appointment::create($validated);
        return response()->json($appointment, 201);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'pet_id'           => 'sometimes|required|exists:pets,id',
            'client_id'        => 'sometimes|required|exists:clients,id',
            'appointment_date' => 'sometimes|required|date',
            'reason'           => 'nullable|string',
            'status'           => 'nullable|in:pendiente,completada,cancelada',
        ]);

        $appointment->update($validated);
        return response()->json($appointment);
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->json(['message' => 'Cita eliminada']);
    }
}