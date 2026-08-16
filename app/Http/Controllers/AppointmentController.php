<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $appointments = Appointment::query()
            ->with(['patient', 'doctor.department'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->string('search');
                $q->whereHas('patient', fn ($p) => $p
                    ->where('name', 'ilike', "%{$term}%")
                    ->orWhere('phone', 'ilike', "%{$term}%"));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('doctor_id'), fn ($q) => $q->where('doctor_id', $request->doctor_id))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('appointment_at', $request->date))
            ->when($request->boolean('today'), fn ($q) => $q->whereDate('appointment_at', today()))
            ->orderByDesc('appointment_at')
            ->paginate(15)
            ->withQueryString();

        return view('appointments.index', [
            'appointments' => $appointments,
            'doctors' => Doctor::orderBy('name')->get(['id', 'name']),
            'statuses' => Appointment::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Appointment::STATUSES)],
        ]);

        $appointment->update(['status' => $validated['status']]);

        return back()->with('success', "Appointment marked as {$validated['status']}.");
    }
}
