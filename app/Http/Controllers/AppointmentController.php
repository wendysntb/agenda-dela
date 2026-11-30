
<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Client;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with('client')
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $total = Appointment::count();
        $scheduled = Appointment::where('status', 'Agendado')->count();
        $completed = Appointment::where('status', 'Concluído')->count();

        return view('appointments.index', compact(
            'appointments',
            'total',
            'scheduled',
            'completed'
        ));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();

        return view('appointments.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:Agendado,Concluído,Cancelado',
            'notes' => 'nullable|string',
        ]);

        Appointment::create($data);

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento criado com sucesso!');
    }

    public function edit(Appointment $appointment)
    {
        $clients = Client::orderBy('name')->get();

        return view('appointments.edit', compact('appointment', 'clients'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'service' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:Agendado,Concluído,Cancelado',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($data);

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento atualizado com sucesso!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Agendamento excluído com sucesso!');
    }
}
